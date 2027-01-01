# Changelog

## 0.2.0

First public release, for Nextcloud 34 and 35.

Features:

- The copy button, the file request dialog and the mobile and desktop apps give public share links with your public address.
- Experimental, off by default: the public address in QR codes and in share emails.
- Settings under Administration settings > Sharing, with `occ` or in `config.php`.

Fixes since the development versions:

- In Firefox, clicking a checkbox on the settings page no longer scrolls the page out of view.
- After an update of the app, browsers load its current scripts instead of old copies.
