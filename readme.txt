=== ClickHive Popup ===
Contributors: clickhivemarketing
Plugin URI: https://clickhivemarketing.com
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.6.0
License: GPLv2 or later

Popup element for Themeco Cornerstone / Pro. Build the popup visually (images, text, Cornerstone forms), then set triggers, cookies and targeting in the Inspector.

== Description ==

Adds a "ClickHive Popup" element to Cornerstone. Put any elements inside it, including a Cornerstone form with its own actions (e.g. a webhook to Make.com).

Inspector > Settings:

* Trigger - "Time delay OR scroll % (whichever first)" (default 8 s / 50 %), plus page load, delay, scroll, scroll-to-element, exit intent (desktop), click selector, custom JS event, WooCommerce add-to-cart and manual.
* Test Mode - enter e.g. popup=test and the popup only opens on its own when the URL contains ?popup=test. Leave blank to go live.
* Display Conditions - include/exclude pages, IDs, post types, terms; logged-in/logged-out visitors; user roles.
* Frequency & Close - every load, once per session, or once every N days; max displays; don't show again after closing.
* Signups - a submit with a valid email or phone number (10+ digits) inside the popup marks the visitor as signed up. "Hide After Signup" can cover all popups or only this one. "Other Forms" takes a CSS selector (e.g. #free-signup-modal form) so signups through other forms on the site also stop the popup.

== Dashboard ==

WP Admin > ClickHive Popup shows views, signups, closes, signup rate and close rate per popup (7 days / 30 days / all time), plus site-wide switches:

* Popups - master on/off for every popup.
* Signup Tracking - count views, closes and signups (aggregate daily counts only; no personal data, IPs or extra cookies).
* Exclude Team Visits - logged-in editors and admins are not counted.
* Hide for Members - never show popups to logged-in users.

Signups through "Other Forms" set the signed-up cookie but are not counted as popup signups.

== Signup confirmation ==

A submit inside a popup is only counted once success is confirmed:

* Cornerstone forms (AJAX): Cornerstone re-renders the page after submit. The popup re-opens instantly with the new content. Form gone = success; form shown again = error.
* Contact Form 7: wpcf7mailsent = success; wpcf7invalid / wpcf7mailfailed / wpcf7spam = error.
* Gravity Forms: gform_confirmation_loaded = success; validation errors after gform_post_render = error.
* WPForms: wpformsAjaxSubmitSuccess = success; wpformsAjaxSubmitFailed / wpformsAjaxSubmitError = error.
* Fluent Forms: fluentform_submission_success = success; fluentform_submission_failed = error.
* Any form replaced by a message inside the popup = success.
* "Signup Event" (Inspector) = success.

* Forms that redirect to a different address on this site = success, counted on the page the visitor lands on. A reload of the same address with the form still there = error. Redirects to another site can't be counted.

On error, or with no confirmation, the popup stays open and nothing is counted. Auto Close is paused while a signup is in progress. Close Delay counts from confirmation (0 = stay open).

== A popup that changes with each offer ==

Popup ID accepts Dynamic Content, for example offer-{{dc:acf:option_field field="offer_coupon"}}. Each offer then gets its own cookies and its own row on the dashboard. Set Hide to "This Popup Only", so someone who signed up for the last offer still sees the next one.

== Cookies ==

* chp_<popup-id> - shows, last shown, dismissed, signed up (1 year; 10 years after signup)
* chp_<popup-id>_s - session cookie, "shown in this browser session"
* chp_signed_up - visitor signed up through any tracked form (10 years). Every popup with Hide After Signup set to All Popups respects it. Not set when Hide is This Popup Only.
* chp_pending (session storage, not a cookie) - remembers a submit while the page redirects; removed on the next page

Add these to the site's cookie/consent policy if required.

== Testing ==

* ?chpopup_reset=1 - clears all ClickHive popup cookies in this browser
* ?chpopup_open=<popup-id> - force a popup open
* ?chpopup_debug=1 - log decisions to the browser console

External-form tracking only works on pages where the popup element is present. Place the popup in a global footer/layout (with Test mode on) to track the site-wide modal.

== Notes ==

* Requires Cornerstone (or Pro / X).
* Full-page caching: logged-in / role conditions are decided on the server. Logged-in users normally bypass the cache; check your cache plugin if they don't.
* Updates come from releases at github.com/vinwilli72/clickhive-popup. Set CLICKHIVE_POPUP_UPDATE_SOURCE to false in wp-config.php to turn them off. Never put tokens in plugin files.
* Dashboard counts only accept requests from this site, up to 60 a minute per visitor address. The address is only used as a salted hash that expires after a minute.

== Changelog ==

= 1.6.0 =
* Forms that ask for a phone number and no email now count as signups.
* Forms that redirect after submitting now count as signups.
* New: Hide After Signup can cover all popups (as before) or this popup only.
* Popup ID with Dynamic Content documented, for popups that change with each offer.
* Dashboard counts ignore requests from other sites and are rate limited.
* Updates now come from GitHub releases.

= 1.5.0 =
* Signups are counted only when success is confirmed (Cornerstone, CF7, Gravity Forms, WPForms, Fluent Forms, or form replaced by a message). Errors keep the popup open and are not counted.
* Cornerstone AJAX forms: the popup re-opens with the thank-you content after Cornerstone re-renders the page (it used to disappear).
* New: Close Delay (seconds after confirmation; 0 = stay open). Replaces the fixed 3 seconds.
* Auto Close no longer fires while a signup is in progress.

= 1.4.1 =
* Fix: admin menu icon now displays (SVG namespace added; filled icon so WordPress colours it on hover/active).

= 1.4.0 =
* New: Dashboard (WP Admin > ClickHive Popup) with popup stats and site-wide switches.
* New: lightweight daily counters (views, closes, signups) via a REST endpoint; stored in wp_clickhive_popup_stats.

= 1.3.2 =
* Editor: Modal Preview now renders in the page flow instead of a fixed top layer, so Cornerstone's hover outlines, selection boxes and element toolbar show on rows, columns and forms inside the popup. The live popup is unchanged.

= 1.3.1 =
* Inspector tidy-up: short Themeco-style labels, hints moved into field placeholders, On/Off settings use Cornerstone's switch.

= 1.3.0 =
* Fix: Cornerstone Global Colors now work for the close colour (base + interaction), backdrop, border and shadow colours.
* New: Close Margin control (responsive) to move the X away from the corner. Default 10px.

= 1.2.0 =
* Fix: Inspector style settings (Size, Close, Design) now apply on the live site. Cornerstone's generated style classes were missing from the popup.
* Size panel uses Cornerstone's slider + unit + keyword inputs (auto / none / calc), like the native Modal element.
* Backdrop & Close panel matches the native Modal: Backdrop colour, Close Enabled, Close Size, Dimensions (x1-x5), Location (4 corners), Color (base + interaction).
* New close options: Thickness (bold X) and Attach To (screen corner / popup corner).
* Background image settings moved to the Design panel.
* A wide popup now shrinks to fit small screens.

= 1.1.0 =
* Renamed to ClickHive Popup.
* New trigger: time delay OR scroll percentage, whichever comes first.
* Visitor state moved from localStorage to cookies; new site-wide chp_signed_up cookie.
* Detects Cornerstone (and any plain) form submissions inside the popup as signups; only counts forms with a valid email.
* "Also count forms elsewhere" selector for existing site forms/modals.
* Test mode query-string gate; ?chpopup_reset=1 for testers.
* Re-enabled Display Conditions and Signups settings.
* Clearer Frequency labels.
* Removed embedded GitHub token and default update source.

= 0.2.5 and earlier =
* Original DC Popup development builds.
