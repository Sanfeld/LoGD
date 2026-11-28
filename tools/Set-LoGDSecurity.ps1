#Requires -RunAsAdministrator
<#
    Turns on HSTS and proxy trust in the game's dbconnect.php, which clears the
    two Admin Recommendations about them.

    - HSTS: browsers that have visited lotgd.sanfeld.com refuse plain HTTP for it
      for a year. Only this host name; other sanfeld.com names are not affected.
    - Proxy trust: cloudflared on this machine is the only thing that can reach
      the site (it is bound to 127.0.0.1), so loopback is the trusted proxy.

    A dated backup of dbconnect.php is kept in data\private (outside the web folder). Safe to run again.
#>
param(
    [string]$GameRoot = 'C:\inetpub\lotgd\game',
    [string]$PhpExe   = 'C:\PHP\lotgd\php.exe',
    [string]$AppPool  = 'LoGD',
    [string]$HostName = 'lotgd.sanfeld.com'
)

$ErrorActionPreference = 'Stop'
$file = Join-Path $GameRoot 'dbconnect.php'
if (-not (Test-Path $file)) { throw "Not found: $file" }

# Keep the backup out of the web folder: it contains the database password.
$privateDir = Join-Path (Split-Path $GameRoot -Parent) 'data\private'
New-Item -ItemType Directory -Path $privateDir -Force | Out-Null
$backup = Join-Path $privateDir "dbconnect.php.bak-$(Get-Date -Format yyyyMMdd-HHmmss)"
Copy-Item $file $backup
Write-Host "Backup: $backup"

$text = [IO.File]::ReadAllText($file)

$settings = [ordered]@{
    'SECURITY_HSTS_ENABLED'          = 'true'
    'SECURITY_HSTS_MAX_AGE'          = '31536000'
    'SECURITY_TRUST_FORWARDED_PROTO' = 'true'
    'SECURITY_TRUSTED_PROXIES'       = "'127.0.0.1, ::1'"
}

foreach ($key in $settings.Keys) {
    $value = $settings[$key]
    $pattern = "('$key'\s*=>\s*)('[^']*'|[^,\r\n]+)(\s*,)"
    if ([regex]::IsMatch($text, $pattern)) {
        $text = [regex]::Replace($text, $pattern, { param($m) $m.Groups[1].Value + $value + $m.Groups[3].Value })
    } else {
        # Older dbconnect.php without the line: add it before the closing ];
        $text = [regex]::Replace($text, '\];\s*$', "    '$key' => $value,`r`n];`r`n")
    }
    Write-Host ("  {0,-32} = {1}" -f $key, $value)
}

# Write without a BOM (a BOM would break the game's headers).
[IO.File]::WriteAllText($file, $text, (New-Object System.Text.UTF8Encoding($false)))

$lint = & $PhpExe -l $file 2>&1
if ($LASTEXITCODE -ne 0) {
    Copy-Item $backup $file -Force
    throw "dbconnect.php did not pass the PHP syntax check, the backup was restored:`n$lint"
}
Write-Host 'Syntax check: OK'

Import-Module WebAdministration
Restart-WebAppPool $AppPool
Write-Host "App pool $AppPool restarted."

Start-Sleep -Seconds 2
$headers = & curl.exe -s -D - -o NUL "https://$HostName/home.php"
$hsts = $headers | Select-String -Pattern '^Strict-Transport-Security:' -CaseSensitive:$false
if ($hsts) {
    Write-Host "Check: $($hsts.Line.Trim())" -ForegroundColor Green
} else {
    Write-Host 'Check: no Strict-Transport-Security header seen yet. Reload the game once and run:' -ForegroundColor Yellow
    Write-Host "  curl.exe -sI https://$HostName/home.php | findstr /i strict"
}
