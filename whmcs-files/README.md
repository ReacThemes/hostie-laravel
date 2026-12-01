# Files installed on the WHMCS portal (portal.hostixe.com)

Copies kept here for reference; WHMCS itself is not in this repository.

| File | Installed at (WHMCS root) | Purpose |
|---|---|---|
| `hostixe_domain_check.php` | `hostixe_domain_check.php` | Read-only JSON endpoint used by `public/assets/js/domain-search.js`: domain availability and BDT prices. Uses WHMCS `localAPI`, no API keys. CORS allows only hostixe.com; 40 checks per IP per 10 minutes. |
| `resources/domains/whois.json` | `resources/domains/whois.json` | Overrides WHMCS's outdated built-in WHOIS servers for .online .site .store .tech .press .space .website .host .blog .mobi .info (without it these show wrong Available/Taken results, also in the WHMCS cart). |

Deleting `hostixe_domain_check.php` turns the live search off; the site's search forms then open the WHMCS cart as before.
