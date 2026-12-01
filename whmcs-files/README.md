# Optional WHMCS add-ons for the Hostie website

These files go on your **WHMCS** installation, not on the Hostie website. They are optional.

## 1. Live domain search

Without these files, every domain search form on the website opens your WHMCS cart (this works out of the box).
With them, visitors see the result right under the search box: available or taken, the 1-year price from
your WHMCS domain pricing, five other extensions for the same name, and an **Add to cart** button that puts
the domain straight into the WHMCS cart.

| File | Upload to (your WHMCS root folder) |
|---|---|
| `hostie_domain_check.php` | `hostie_domain_check.php` |
| `hostie_domain_add.php` | `hostie_domain_add.php` |

Steps:

1. Open `hostie_domain_check.php` and set `ALLOWED_ORIGINS` to your website's address, for example
   `['https://example.com', 'https://www.example.com']`. Only these sites can use the search.
2. If your WHMCS has more than one currency, set `CURRENCY_ID` to the currency to show (1 = default).
3. Upload both files to the folder where WHMCS's `cart.php` is.
4. In the website admin go to **Site Settings > WHMCS / Billing Connection**, check **Your WHMCS URL**,
   and turn on **Live domain search**.

How it works: the files use WHMCS's own internal API (`localAPI`), so no API credentials are needed.
They only read availability and prices, return no WHOIS details, and allow 40 checks per visitor IP every
10 minutes (change `RATE_LIMIT` / `RATE_WINDOW` at the top of the file). To turn the feature off, switch it
off in the admin or delete the two files.

## 2. Up-to-date WHOIS servers (recommended)

WHMCS's built-in WHOIS list is out of date for some extensions, so its domain search can show a free
domain as taken (or a taken one as free). `resources/domains/whois.json` overrides the servers for
.online .site .store .tech .press .space .website .host .blog .mobi and .info.

Upload it to `resources/domains/whois.json` inside your WHMCS folder. If that file already exists, merge
the entries instead of replacing it. This also fixes the search inside WHMCS itself.
