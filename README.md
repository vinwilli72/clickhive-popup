# ClickHive Popup

A popup element for Cornerstone / Pro, used on Click Hive client sites. Build
the popup visually, including Cornerstone forms, and set triggers, targeting
and frequency in the Inspector. Built by Kazi. See `readme.txt` for every
setting and the changelog.

## Layout

- `clickhive-popup.php`: header, constants, hooks.
- `elements/clickhive-popup.php`: the Cornerstone element. Defaults, Inspector
  controls, styles and the public markup.
- `assets/js/clickhive-popup-frontend.js`: triggers, cookies, opening and
  closing, and deciding when a signup is confirmed.
- `assets/js/clickhive-popup-editor.js`: the preview inside Cornerstone.
- `includes/class-clickhive-popup-conditions.php`: where the popup shows.
- `includes/class-clickhive-popup-stats.php`: daily counters and the tracking
  address.
- `includes/class-clickhive-popup-settings.php` and `-admin.php`: the
  dashboard.
- `plugin-update-checker/`: third-party library, don't edit.

## Tests

`tests/lint.sh` runs `php -l` on every plugin file.

`node tests/popup.js` drives the real front-end script in a browser
(Playwright) against small test pages. It doesn't need WordPress, so it does
not cover the Inspector or the look of the popup in Cornerstone.

## Releasing

Update the version in the plugin header, the `CLICKHIVE_POPUP_VERSION`
constant and `readme.txt` (Stable tag and changelog), then publish a GitHub
release tagged with that version (`v1.6.0`). The release workflow builds
`clickhive-popup.zip` and attaches it. Sites pick it up as an update.
