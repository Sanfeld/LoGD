#Requires -RunAsAdministrator
<#
.SYNOPSIS
    Installs (or updates) phpMyAdmin next to Legend of the Green Dragon.

.DESCRIPTION
    - Downloads the latest phpMyAdmin 5.2 (English) and checks its SHA-256.
    - Installs it to C:\inetpub\phpmyadmin\web, with its own data folder.
    - Own IIS site "phpMyAdmin" on http://127.0.0.1:8081 ONLY: it answers on
      this server and nowhere else (not the network, not Cloudflare).
      Use it on the server itself, e.g. over Remote Desktop.
    - Own app pool and its own PHP settings file (php-pma.ini) using the
      game's PHP: no game prepend file, larger uploads for SQL imports.
    - The setup/ folder is removed (not needed, and a known attack target).
    - Log in with the MariaDB root password from setup-secrets.txt,
      or with the game's own "lotgd" user.

    Run it again later to update phpMyAdmin; settings are kept.

.PARAMETER Version
    phpMyAdmin version to install. Default: the latest release.
#>
param(
    [string]$Version,
    [string]$InstallRoot = 'C:\inetpub\phpmyadmin',
    [string]$PhpDir      = 'C:\PHP\lotgd',
    [string]$GameData    = 'C:\inetpub\lotgd\data',
    [int]$Port           = 8081,
    [string]$SiteName    = 'phpMyAdmin',
    [string]$AppPoolName = 'phpMyAdmin'
)

$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'   # Invoke-WebRequest is very slow with the progress bar
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

$WebDir      = Join-Path $InstallRoot 'web'
$DataDir     = Join-Path $InstallRoot 'data'
$PhpCgi      = Join-Path $PhpDir 'php-cgi.exe'
$PhpCli      = Join-Path $PhpDir 'php.exe'
$GameIni     = Join-Path $PhpDir 'php.ini'
$PmaIni      = Join-Path $PhpDir 'php-pma.ini'
$FcgiArgs    = "-c $PmaIni"   # no spaces in the path, so no quotes needed
$PrivateDir  = Join-Path $GameData 'private'
$SecretsFile = Join-Path $PrivateDir 'setup-secrets.txt'
$DownloadDir = Join-Path $PrivateDir 'downloads'
$PoolAccount = "IIS AppPool\$AppPoolName"
$SID_ADMINS  = '*S-1-5-32-544'
$SID_SYSTEM  = '*S-1-5-18'

function Write-Step([string]$t) { Write-Host ''; Write-Host "==> $t" -ForegroundColor Cyan }
function Write-Ok([string]$t)   { Write-Host "    $t" -ForegroundColor Green }
function Write-Info([string]$t) { Write-Host "    $t" }

function Set-Acl2([string]$Path, [string[]]$Arguments) {
    $out = & icacls.exe $Path @Arguments 2>&1
    if ($LASTEXITCODE -ne 0) { throw "icacls $Path $($Arguments -join ' ') failed: $out" }
}

function New-RandomText([int]$Length) {
    $chars = [char[]]'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789'
    $bytes = New-Object byte[] $Length
    [Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($bytes)
    -join ($bytes | ForEach-Object { $chars[$_ % $chars.Length] })
}

function Get-Secret([string]$Key) {
    if (Test-Path $SecretsFile) {
        foreach ($line in Get-Content $SecretsFile) {
            if ($line -match "^\s*$Key\s*=\s*(.*)$") { return $Matches[1] }
        }
    }
    return $null
}

function Save-Secret([string]$Key, [string]$Value) {
    $lines = @()
    if (Test-Path $SecretsFile) { $lines = @(Get-Content $SecretsFile | Where-Object { $_ -notmatch "^\s*$Key\s*=" }) }
    $lines += "$Key=$Value"
    Set-Content -Path $SecretsFile -Value $lines -Encoding ASCII
}

foreach ($p in $PhpCgi, $GameIni) { if (-not (Test-Path $p)) { throw "Not found: $p (is the game installed?)" } }
Import-Module WebAdministration

# ---------------------------------------------------------------------------
Write-Step 'Downloading phpMyAdmin'
if (-not $Version) {
    $info = Invoke-RestMethod -Uri 'https://www.phpmyadmin.net/home_page/version.json' -UseBasicParsing
    $Version = $info.version
}
$zipName = "phpMyAdmin-$Version-english.zip"
$baseUrl = "https://files.phpmyadmin.net/phpMyAdmin/$Version"
New-Item -ItemType Directory -Force -Path $DownloadDir | Out-Null
$zip = Join-Path $DownloadDir $zipName
if (-not (Test-Path $zip)) {
    Write-Info "Downloading $baseUrl/$zipName"
    Invoke-WebRequest -Uri "$baseUrl/$zipName" -OutFile $zip -UseBasicParsing
}
$shaText = (Invoke-WebRequest -Uri "$baseUrl/$zipName.sha256" -UseBasicParsing).Content
if ($shaText -is [byte[]]) { $shaText = [Text.Encoding]::ASCII.GetString($shaText) }
$expected = ($shaText.Trim() -split '\s+')[0].ToUpperInvariant()
$actual = (Get-FileHash $zip -Algorithm SHA256).Hash
if ($actual -ne $expected) {
    Remove-Item $zip -Force
    throw "Checksum mismatch for $zipName (expected $expected, got $actual). The file was deleted; run the script again."
}
Write-Ok "phpMyAdmin $Version, checksum OK"

# ---------------------------------------------------------------------------
Write-Step 'Installing files'
foreach ($d in $InstallRoot, $DataDir, (Join-Path $DataDir 'tmp'), (Join-Path $DataDir 'sessions'), (Join-Path $DataDir 'logs')) {
    New-Item -ItemType Directory -Force -Path $d | Out-Null
}
if (Test-Path "IIS:\AppPools\$AppPoolName") {
    if ((Get-WebAppPoolState -Name $AppPoolName).Value -eq 'Started') { Stop-WebAppPool -Name $AppPoolName; Start-Sleep -Seconds 2 }
}
$tmp = Join-Path $env:TEMP "pma-$([guid]::NewGuid().ToString('N'))"
Expand-Archive -Path $zip -DestinationPath $tmp -Force
$src = Get-ChildItem $tmp -Directory | Select-Object -First 1
if (Test-Path $WebDir) { Remove-Item $WebDir -Recurse -Force }
Move-Item $src.FullName $WebDir
Remove-Item $tmp -Recurse -Force
# Not needed with a config file, and setup/validate.php is a known attack target.
Remove-Item (Join-Path $WebDir 'setup') -Recurse -Force -ErrorAction SilentlyContinue
Write-Ok "Files in $WebDir (setup folder removed)"

# ---------------------------------------------------------------------------
Write-Step 'Writing phpMyAdmin settings'
$secret = Get-Secret 'PMA_BLOWFISH_SECRET'
if (-not $secret -or $secret.Length -ne 32) {
    $secret = New-RandomText 32
    Save-Secret 'PMA_BLOWFISH_SECRET' $secret
}
$tmpDir = (Join-Path $DataDir 'tmp').Replace('\', '/')
$config = @"
<?php
/* Written by Install-PhpMyAdmin.ps1. Run the script again to rewrite it. */
declare(strict_types=1);

`$cfg['blowfish_secret'] = '$secret';   // 32 characters, encrypts the login cookie

`$i = 1;
`$cfg['Servers'][`$i]['verbose']         = 'MariaDB (Legend of the Green Dragon)';
`$cfg['Servers'][`$i]['auth_type']       = 'cookie';
`$cfg['Servers'][`$i]['host']            = '127.0.0.1';
`$cfg['Servers'][`$i]['port']            = '3306';
`$cfg['Servers'][`$i]['compress']        = false;
`$cfg['Servers'][`$i]['AllowNoPassword'] = false;
`$cfg['Servers'][`$i]['AllowRoot']       = true;

`$cfg['AllowArbitraryServer'] = false;   // only this server's MariaDB
`$cfg['LoginCookieValidity']  = 3600;    // log out after an hour idle
`$cfg['TempDir']              = '$tmpDir';
`$cfg['UploadDir']            = '';
`$cfg['SaveDir']              = '';
`$cfg['VersionCheck']         = true;
`$cfg['SendErrorReports']     = 'never';
`$cfg['ShowPhpInfo']          = false;
`$cfg['ThemeDefault']         = 'pmahomme';
`$cfg['MaxNavigationItems']   = 250;     // the game has ~100 tables
`$cfg['NavigationTreeEnableGrouping'] = false;
"@
[IO.File]::WriteAllText((Join-Path $WebDir 'config.inc.php'), $config, (New-Object Text.UTF8Encoding($false)))

$webConfig = @'
<?xml version="1.0" encoding="UTF-8"?>
<configuration>
  <system.webServer>
    <defaultDocument enabled="true">
      <files>
        <clear />
        <add value="index.php" />
      </files>
    </defaultDocument>
    <security>
      <requestFiltering>
        <hiddenSegments>
          <add segment="config.inc.php" />
          <add segment="composer.json" />
          <add segment="composer.lock" />
        </hiddenSegments>
        <requestLimits maxAllowedContentLength="134217728" />
      </requestFiltering>
    </security>
    <rewrite>
      <rules>
        <!-- Server-side folders, blocked only at the top level (js/vendor must stay reachable). -->
        <rule name="Block phpMyAdmin internals" stopProcessing="true">
          <match url="^(libraries|templates|vendor|sql|setup|tmp|test|doc/sphinx)(/|$)" ignoreCase="true" />
          <action type="CustomResponse" statusCode="404" statusReason="Not Found" statusDescription="Not Found" />
        </rule>
      </rules>
    </rewrite>
    <httpProtocol>
      <customHeaders>
        <add name="X-Robots-Tag" value="noindex, nofollow" />
      </customHeaders>
    </httpProtocol>
  </system.webServer>
</configuration>
'@
[IO.File]::WriteAllText((Join-Path $WebDir 'web.config'), $webConfig, (New-Object Text.UTF8Encoding($false)))
Write-Ok 'config.inc.php and web.config written'

# ---------------------------------------------------------------------------
Write-Step 'PHP settings for phpMyAdmin (php-pma.ini)'
# The game's php.ini, with phpMyAdmin's own folders and limits added at the
# end (in php.ini the last value of a setting wins). The game's prepend file
# is switched off: phpMyAdmin needs neither the Cloudflare IP fix nor the
# old-module compatibility layer.
$d = $DataDir
$overrides = @(
    '',
    '; ---------------------------------------------------------------',
    '; phpMyAdmin overrides (written by Install-PhpMyAdmin.ps1)',
    '; ---------------------------------------------------------------',
    '[PHP]',
    'auto_prepend_file = ""',
    "error_log = `"$d\logs\php-errors.log`"",
    "upload_tmp_dir = `"$d\tmp`"",
    "sys_temp_dir = `"$d\tmp`"",
    "session.save_path = `"$d\sessions`"",
    'session.cookie_secure = 0',
    'memory_limit = 512M',
    'max_execution_time = 300',
    'max_input_time = 300',
    'post_max_size = 128M',
    'upload_max_filesize = 128M',
    'max_input_vars = 10000'
)
$ini = @(Get-Content $GameIni) + $overrides
Set-Content -Path $PmaIni -Value $ini -Encoding ASCII
$check = & $PhpCli -c $PmaIni -r 'foreach ([''mysqli'',''mbstring'',''openssl'',''iconv'',''xml'',''ctype''] as $e) { if (!extension_loaded($e)) echo $e . '' ''; }' 2>&1
if ("$check".Trim()) { throw "PHP extensions phpMyAdmin needs are missing: $check" }
Write-Ok "$PmaIni (game's php.ini is unchanged)"

# ---------------------------------------------------------------------------
Write-Step 'IIS app pool, site and permissions'
$psPath = 'MACHINE/WEBROOT/APPHOST'

if (-not (Test-Path "IIS:\AppPools\$AppPoolName")) { New-WebAppPool -Name $AppPoolName | Out-Null }
Set-ItemProperty "IIS:\AppPools\$AppPoolName" -Name managedRuntimeVersion -Value ''
Set-ItemProperty "IIS:\AppPools\$AppPoolName" -Name processModel.identityType -Value 4   # ApplicationPoolIdentity
Set-ItemProperty "IIS:\AppPools\$AppPoolName" -Name processModel.idleTimeout -Value ([TimeSpan]::FromMinutes(20))

# Code: read only. Data: phpMyAdmin may write. No one else.
Set-Acl2 $InstallRoot @('/inheritance:r', '/grant:r', "${SID_ADMINS}:(OI)(CI)F", "${SID_SYSTEM}:(OI)(CI)F", "${PoolAccount}:(OI)(CI)RX")
Set-Acl2 $DataDir @('/grant:r', "${PoolAccount}:(OI)(CI)M")
Write-Ok "App pool '$AppPoolName' and permissions"

# A second FastCGI application: same php-cgi.exe, its own ini file.
$fcgiFilter = "system.webServer/fastCgi/application[@fullPath='$PhpCgi' and @arguments='$FcgiArgs']"
if (-not (Get-WebConfiguration -PSPath $psPath -Filter $fcgiFilter)) {
    Add-WebConfiguration -PSPath $psPath -Filter 'system.webServer/fastCgi' -Value @{
        fullPath = $PhpCgi; arguments = $FcgiArgs; maxInstances = 4; instanceMaxRequests = 10000
        activityTimeout = 600; requestTimeout = 600; idleTimeout = 300
    }
    Add-WebConfiguration -PSPath $psPath -Filter "$fcgiFilter/environmentVariables" -Value @{ name = 'PHP_FCGI_MAX_REQUESTS'; value = '10000' }
}
Write-Ok "FastCGI: $PhpCgi $FcgiArgs"

if (-not (Test-Path "IIS:\Sites\$SiteName")) {
    $id = ((Get-Website | Measure-Object -Property Id -Maximum).Maximum) + 1
    New-Website -Name $SiteName -Id $id -PhysicalPath $WebDir -ApplicationPool $AppPoolName -IPAddress '127.0.0.1' -Port $Port | Out-Null
} else {
    Set-ItemProperty "IIS:\Sites\$SiteName" -Name physicalPath -Value $WebDir
    Set-ItemProperty "IIS:\Sites\$SiteName" -Name applicationPool -Value $AppPoolName
}
# Exactly one binding: http on 127.0.0.1 only.
Get-WebBinding -Name $SiteName | Where-Object { $_.bindingInformation -ne "127.0.0.1:${Port}:" } | Remove-WebBinding
if (-not (Get-WebBinding -Name $SiteName)) { New-WebBinding -Name $SiteName -Protocol http -IPAddress '127.0.0.1' -Port $Port }

$handler = "system.webServer/handlers/add[@name='PHP_pma_FastCGI']"
if (Get-WebConfiguration -PSPath $psPath -Location $SiteName -Filter $handler) {
    Clear-WebConfiguration -PSPath $psPath -Location $SiteName -Filter $handler
}
Add-WebConfigurationProperty -PSPath $psPath -Location $SiteName -Filter 'system.webServer/handlers' -Name '.' -Value @{
    name = 'PHP_pma_FastCGI'; path = '*.php'; verb = 'GET,HEAD,POST'; modules = 'FastCgiModule'
    scriptProcessor = "$PhpCgi|$FcgiArgs"; resourceType = 'File'; requireAccess = 'Script'
}
Set-WebConfigurationProperty -PSPath $psPath -Location $SiteName -Filter 'system.webServer/security/authentication/anonymousAuthentication' -Name userName -Value ''

Start-WebAppPool -Name $AppPoolName -ErrorAction SilentlyContinue
if ((Get-WebsiteState -Name $SiteName).Value -ne 'Started') { Start-Website -Name $SiteName }
Write-Ok "Site '$SiteName' on http://127.0.0.1:$Port (this server only)"

# Shortcut on the desktop of every user who logs on to the server.
$lnk = Join-Path ([Environment]::GetFolderPath('CommonDesktopDirectory')) 'phpMyAdmin.url'
Set-Content -Path $lnk -Value @('[InternetShortcut]', "URL=http://127.0.0.1:$Port/") -Encoding ASCII
Write-Ok "Desktop shortcut: $lnk"

# ---------------------------------------------------------------------------
Write-Step 'Checking'
Start-Sleep -Seconds 1
$r = Invoke-WebRequest -Uri "http://127.0.0.1:$Port/" -UseBasicParsing
if ($r.StatusCode -eq 200 -and $r.Content -match 'phpMyAdmin') {
    Write-Ok "phpMyAdmin answers on http://127.0.0.1:$Port/"
} else {
    Write-Host "    Unexpected answer (HTTP $($r.StatusCode)). Look in $DataDir\logs\php-errors.log" -ForegroundColor Yellow
}
foreach ($blocked in 'libraries/classes/Config.php', 'vendor/autoload.php', 'config.inc.php', 'setup/') {
    try {
        $b = Invoke-WebRequest -Uri "http://127.0.0.1:$Port/$blocked" -UseBasicParsing
        Write-Host "    $blocked answered HTTP $($b.StatusCode) - it should be blocked!" -ForegroundColor Red
    } catch {
        Write-Ok "$blocked is blocked"
    }
}
$root = Get-Secret 'MARIADB_ROOT_PASSWORD'
Write-Host ''
Write-Host 'Log in with user "root" and the MariaDB root password from:' -ForegroundColor Cyan
Write-Host "    $SecretsFile"
if (-not $root) { Write-Host '    (no MARIADB_ROOT_PASSWORD line found there: use the password you chose at setup)' -ForegroundColor Yellow }
