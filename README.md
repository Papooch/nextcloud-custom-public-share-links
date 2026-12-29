# Custom Public Share Links

A Nextcloud app to rewrite public share links to use a public address.

Made for people who use Nextcloud on a private address (LAN or VPN) and expose only the
share pages on a second, public one.

Nextcloud builds share links from the address shown in the browser. So a link copied at
`https://cloud.lan` starts with `https://cloud.lan`, and has to be edited before it is shared. This app rewrites all public share links to use the public address, so:

```text
https://cloud.lan/index.php/s/AbC123
```
becomes
```
https://share.example.com/index.php/s/AbC123
```
Optionally, public share links in QR codes and share emails can also be rewritten.

![The settings](docs/settings.png)

## Where the public address is used

| Where the link appears | Default |
|---|---|
| Copy button in Files, file request dialog | on |
| The prompt that Nextcloud shows when the browser refuses to copy | on |
| Mobile and desktop apps, and other clients of the share API | on |
| QR code in Files | off, experimental |
| Share emails | off, experimental |

> ⚠️ The experimental parts use Nextcloud internals, because there is no public API for them. An update
of Nextcloud may stop them from working.

Internal links, links to other servers and other copied text are never changed.

### Known limitations

- The new sharing dialog of Nextcloud 35, which is off unless `sharing.unified_api_enable` is set.
- The browser's own "Copy link address" on the copy button.
- Links that visitors see on a share page.

## Settings

The host of the public address (such as `share.example.com`) also has to be in Nextcloud's `trusted_domains`, otherwise visitors may see an "untrusted domain" error instead of the share.

### GUI
Under **Administration settings > Sharing**

### With `occ`:

```sh
occ config:app:set custom_public_share_links public_address --value=https://share.example.com
occ config:app:set custom_public_share_links rewrite_qr_codes --value=true --type=boolean
occ config:app:set custom_public_share_links rewrite_emails --value=true --type=boolean
```

### Config.php
Values in `config.php` take precedence over everything else and are read-only on the settings page:

```php
'custom_public_share_links.public_address' => 'https://share.example.com',
'custom_public_share_links.rewrite_qr_codes' => true,
'custom_public_share_links.rewrite_emails' => true,
```


## Alternatives

- [Custom Public Share Domain](https://github.com/lucashmsilva/custom_public_share) has the same goal
and supports Nextcloud 30 to 33. This app supports 34 and 35, and also covers QR codes and the share
API that the mobile and desktop apps use.

* An open PR to add this feature to Nextcloud itself ([nextcloud/server#62146](https://github.com/nextcloud/server/pull/62146)), if it gets implemented, this app will be retired.

## Development

Needs PHP 8.2 or newer, Composer, Node 24 or newer, and Docker with Compose.

```sh
composer install && npm ci

composer lint          # PHP syntax
composer cs:check      # Nextcloud coding standard (cs:fix repairs it)
composer psalm         # static analysis against Nextcloud's public API
composer test          # PHP unit tests
npm run lint           # ESLint
npm run typecheck      # types of the scripts and tests
npm run test:unit      # JavaScript unit tests
npm run test:store     # what the app store checks
npm run test:e2e -- 35 # a real browser against a throwaway Nextcloud 35
```

## Licence

[AGPL-3.0-or-later](LICENSE)
