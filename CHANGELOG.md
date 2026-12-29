# Changelog

## 0.2.0

- Breaking: the setting `url` is now `public_address`, and `rewrite_qr_code` is now `rewrite_qr_codes`. Set them again after the update.
- Clearer texts on the settings page.

## 0.1.2

- Fixed: after an update of the app, browsers could keep using old copies of its scripts.

## 0.1.1

- Fixed: in Firefox, clicking a checkbox on the settings page scrolled the page out of view.
- The checkboxes look like the others on the page.

## 0.1.0

First release, for Nextcloud 34 and 35.

- The copy button, the file request dialog and the mobile and desktop apps give share links with your public address.
- Experimental, off by default: the public address in QR codes and in share emails.
- Settings under Administration settings > Sharing, or in `config.php`.
