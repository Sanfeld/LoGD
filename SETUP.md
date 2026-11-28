# Legend of the Green Dragon on IIS + Cloudflare Tunnel

The setup part of this repository:

| Item | What it is |
|---|---|
| `game\` | NB-Core LoGD, commit `cf2e6c4` (25 Nov 2026), with production dependencies already in `vendor\`. Tests, Docker files and dev tooling have been removed. The Apache `.htaccess` files stay because the installer checks for them; IIS ignores them and `web.config` blocks them. |
| `game\web.config` | IIS version of the game's `.htaccess` rules |
| `support\cloudflare-real-ip.php` | Gives PHP the player's real IP instead of cloudflared's 127.0.0.1 |
| `Setup-LoGD.ps1` | Installs and configures everything |

## How the pieces fit

```
Player ──HTTPS──▶ Cloudflare ──tunnel (outbound from the server)──▶ cloudflared
                                                                       │ HTTPS, loopback only
                                                                       ▼
                                               IIS  https://127.0.0.1:8443  (site "LoGD")
                                                 └─ PHP 8.4 FastCGI ─▶ MariaDB 127.0.0.1:3306
```

* No ports are opened or forwarded on the UCG Max. The game, PHP and MariaDB
  only listen on 127.0.0.1.
* Cloudflare provides the public certificate for `lotgd.sanfeld.com`, and there
  is nothing to renew.
* cloudflared reaches IIS over HTTPS with a self-signed certificate. That hop
  never leaves the server.

## The order matters

The game only goes public once it's installed and locked down. Until then
nothing outside the server can reach it, so no stranger can open your
installer before you do.

1. Run the setup script (installs IIS, PHP, MariaDB and the site).
2. Run the web installer **on the server itself**.
3. Lock it down and publish it through the tunnel (one command).

## 1. Run the setup script

Copy this repository to the server (download it as a ZIP from GitHub, or `git clone` it), for example to `C:\Install\LoGD`, and open **PowerShell as Administrator** in it:

```powershell
Get-ChildItem -Recurse | Unblock-File
Set-ExecutionPolicy -Scope Process Bypass
.\Setup-LoGD.ps1
```

Defaults (all can be changed with parameters, see `Get-Help .\Setup-LoGD.ps1 -Full`):

| Parameter | Default |
|---|---|
| `-HostName` | `lotgd.sanfeld.com` |
| `-SiteRoot` | `C:\inetpub\lotgd\game` |
| `-DataRoot` | `C:\inetpub\lotgd\data` (cache, sessions, logs, secrets) |
| `-PhpDir` | `C:\PHP\lotgd` |
| `-PhpBranch` | `8.4` (latest patch release, checksum-verified) |
| `-MariaDbBranch` | `11.4` LTS (latest patch release, checksum-verified) |
| `-HttpsPort` | `8443` (loopback only, so it does not clash with anything) |

If MariaDB is already installed on the server, the script uses it. It asks
for the root password, creates the `lotgd` database and user, and makes sure
MariaDB only listens on 127.0.0.1.

At the end, the script runs a local check: the front page should answer, and
`cron.php`, `vendor\`, `README.md` and similar should be refused.

## 2. Run the web installer on the server

In a browser **on the server**, open **https://127.0.0.1:8443/installer.php**.
Accept the certificate warning: that's the self-signed loopback certificate.
Then use these values:

| Installer field | Value |
|---|---|
| Database host | `127.0.0.1` (**not** `localhost`, which can resolve to IPv6 `::1` while MariaDB listens on IPv4 only) |
| Database name / user | `lotgd` / `lotgd` |
| Database password | `LOTGD_DB_PASSWORD` in `C:\inetpub\lotgd\data\private\setup-secrets.txt` |
| Data cache | on, directory `C:\inetpub\lotgd\data\cache` |

You can leave the session and security settings at their defaults. The site is
HTTPS end to end, so the game marks its cookies Secure by itself, and you don't
need "trust forwarded proto".

When the installer finishes, skip its **Delete installer.php** button. The
lock-down step moves the file out of the web root itself.

## 3. Create the tunnel in Cloudflare (about 5 minutes)

Cloudflare sometimes moves menus around, so the exact names below may differ slightly.

1. Open **Cloudflare dashboard → Zero Trust → Networks → Tunnels → Create a tunnel**.
2. Choose **Cloudflared**, and name it after the server (for example `rockmark`).
3. On the install screen, pick **Windows** and copy the long token from the
   command shown (the part after `service install`). **Don't** run the
   command yourself; the script does that.
4. Under **Public hostname**, add:
   * Subdomain `lotgd`, Domain `sanfeld.com`
   * Service type **HTTPS**, URL `127.0.0.1:8443`
   * **Additional application settings → TLS**:
     * Origin Server Name: `lotgd.sanfeld.com`
     * **No TLS Verify: On** (the loopback certificate is self-signed)
5. Save. Cloudflare creates the DNS record for `lotgd.sanfeld.com` automatically.
6. Under **SSL/TLS → Edge Certificates** for sanfeld.com, make sure **Always Use HTTPS** is on.

## 4. Lock it down and go public

```powershell
.\Setup-LoGD.ps1 -LockDown -TunnelToken 'eyJhIjoi...'
```

This step:

* moves `installer.php` out of the web root, which also locks the `install\` folder via `web.config`
* removes the web server's write access to the game folder and makes `dbconnect.php` read-only
* turns on the hourly **LoGD maintenance (cron.php)** task, which runs as NETWORK SERVICE
* installs cloudflared as a Windows service, which publishes https://lotgd.sanfeld.com

Then, from another machine:

* Check that https://lotgd.sanfeld.com/cron.php answers **403**.
* Log in as the admin and go to **Superuser → Game Settings**. Set the
  **Server URL** to `https://lotgd.sanfeld.com/`, which is used in emails and links.

## Security summary

* **Network:** nothing is reachable from the LAN or the internet except through
  Cloudflare. MariaDB is bound to 127.0.0.1.
* **Isolation from the rest of the server:** the site runs as its own app pool
  identity (`IIS AppPool\LoGD`), and shell functions (`exec`, `system`, ...)
  are disabled. To keep it away from private folders (the photo library, say),
  deny that identity on them: `icacls "D:\Photos" /deny "IIS AppPool\LoGD:(OI)(CI)F"`.
  PHP's `open_basedir` is deliberately not used: on Windows it made every page
  about a second slower.
* **Files:** the game folder has no inherited permissions. After lock-down the
  web server can only write to `logs\`, the cache, sessions and temp. Secrets
  are readable by Administrators only.
* **Database:** the `lotgd` user only has rights on the `lotgd` database.
* **Real IPs:** bans and multi-account detection see the player's real address
  (`CF-Connecting-IP`), and that header is only trusted from loopback.

Optional extras in Cloudflare:

* **Rate limiting:** a WAF rate-limiting rule on `/login.php` and `/create.php`.
* **HSTS:** enable it in Cloudflare (SSL/TLS → Edge Certificates), or set
  `SECURITY_HSTS_ENABLED` to `true` in `dbconnect.php`.

## Updating later

* **Game:** replace the `game\` folder in this package with a newer NB-Core
  checkout (keep this `web.config`), then run `.\Setup-LoGD.ps1` again. It keeps
  `dbconnect.php` and the lock-down. Then open the game as an admin; NB-Core
  runs database migrations when needed (see `UPGRADING.md`).
* **PHP:** run `.\Setup-LoGD.ps1` again. It fetches the latest release of the
  branch, stops the app pool while copying, and rewrites `php.ini`.
* **Modules:** put them in `C:\inetpub\lotgd\game\modules\`. Old DragonPrime
  modules usually need PHP 8 fixes first; I can do those.
