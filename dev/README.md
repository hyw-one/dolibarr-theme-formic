# Local Dolibarr environment

These tools download Dolibarr 23.0.0, mirror the `formic/` directory into its theme directory and create sample data. Use a disposable local database server. Keep the test web server on loopback. The default credentials are for local testing only.

## Requirements

- PHP CLI 8.1 or newer with `curl`, `gd`, `intl`, `mbstring`, `mysqli`, `xml` and `zip`
- Bash, curl, tar, Perl, rsync and a MySQL-compatible server with the `mysql` client
- An administrative account with database, user and grant privileges for initial installation

## Install and start

```bash
./dev/setup-test-env.sh
./dev/start-test-env.sh
```

Open [the local test site](http://127.0.0.1:18090) and sign in with `admin` / `admin` by default. Review the [order list](http://127.0.0.1:18090/commande/list.php?mainmenu=commercial&leftmenu=orders). Append `&THEME_DARKMODEENABLED=2&dol_resetcache=1&dol_nocache=1` to force dark mode. Use `1` to follow the browser.

| Environment variables | Defaults |
| --- | --- |
| `DOLIBARR_VERSION` | `23.0.0` |
| `FORMIC_DB_HOST`, `FORMIC_DB_PORT` | `127.0.0.1`, `3306` via TCP for both accounts |
| `FORMIC_DB_NAME`, `FORMIC_DB_USER`, `FORMIC_DB_PASSWORD` | `formic_dolibarr_test`, `formic_test`, `formic_test` |
| `FORMIC_DB_ROOT_USER`, `FORMIC_DB_ROOT_PASSWORD` | `root`, empty |
| `FORMIC_ADMIN_LOGIN`, `FORMIC_ADMIN_PASSWORD` | `admin`, `admin` |
| `FORMIC_TEST_URL`, `FORMIC_TEST_LISTEN` | `http://127.0.0.1:18090`, `127.0.0.1:18090` |

Export overrides before running the scripts. Use `127.0.0.1` for TCP. The server's reported port must match. Initial setup creates the database and local application user if missing and grants access to the test schema. It does not change existing account passwords. Use a dedicated account. The installer writes credentials to the ignored local configuration. Keep `.test-env/` private.

### Repeated runs and older installations

- The first installation requires an empty schema. It writes a random ID to `.test-env/dolibarr-23.0.0/.formic-test-id` and the `formic_test_identity` table. The fixture script checks the configured host, port, name, user and prefix, then verifies the database identity and entity 1 before seeding.
- Setup refuses unmarked or mismatched installations. For a pre-marker installation, preserve the old directory and database. Use a fresh checkout and a new empty database name. For theme changes alone, `./dev/sync-test-theme.sh` works without seeding.
- Repeating setup verifies existing orders and creates missing samples. Unexpected rows, amounts, statuses or shipment data stop the script. Each order and its related records are created in a transaction. Earlier verified orders remain available after a failure.
- First installation sets the test company, country, CNY, Chinese, Formic, light mode and `ALLOW_THEME_JS=1`. It enables third parties, products, services, customer orders, shipping and invoices before reloading Dolibarr to seed records. To deliberately reapply these settings, run `FORMIC_RESET_SETTINGS=1 ./dev/setup-test-env.sh`.
- Setup and startup both run `./dev/sync-test-theme.sh`. It uses `rsync --delete` inside the installed theme copy. Edit the repository's `formic/` directory and run the sync script again to preview changes.

## Sample data

The sample customer is 蚁巢科技（上海）有限公司. The draft, closed and canceled orders contain the support service. The validated order and the order in progress contain a physical kit. Dolibarr validates a linked shipment of one kit for the three-kit order, leaving two unshipped. No invoice, payment or inventory posting is needed for these checks.

## Regression checks

Keep the local server running with the default sample data and theme settings. In a second terminal, use PHP and Node.js 22 or newer.

```bash
php dev/test-palette.php
npm install --prefix .test-env/browser playwright@1.56.1
.test-env/browser/node_modules/.bin/playwright install chromium
NODE_PATH="$PWD/.test-env/browser/node_modules" node dev/test-theme.cjs
```

The browser check uses a fresh Chromium profile and signs in to the loopback URL. It checks rendered colors, order controls, selection, clipboard feedback, charts, editors and mobile layout. It simulates clipboard success and failure, and does not save edited content. Node and Playwright are development dependencies only.

## Component gallery

The sync script copies `dev/formic-preview.html` into the local test site only. Open [the gallery](http://127.0.0.1:18090/formic-preview.html) on the running fixture, using the configured port if different. Switch the browser's color scheme, try keyboard focus and toggle the density and filter buttons. The gallery contains sample markup and does not submit data.

The browser test checks the gallery with reduced motion. It compares decoded pixels after a light → dark → light round trip. Dimensions must match on restoration and fewer than 0.01% of pixels may change by more than two channel levels. This catches incomplete palette restoration. Cross-version review uses the [before/after report](../docs/ant-design-2026-12-13/comparison.html). Set `FORMIC_SCREENSHOT_DIR` to save all three captures. The workflow uploads them as `formic-gallery`.
