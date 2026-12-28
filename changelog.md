# Changelog

## 5.5
* New: The social sharing buttons have a new look, the same as the Machete Social Share Block plugin, with inline SVG icons instead of the icon font. If your own CSS changes the icons through `a:before`, or selects the links by `data-network`, you will need to update it
* New: The sharing buttons share the post title on X, WhatsApp and Pinterest
* New: A card in the modules panel and a notice in the Social settings point to the Machete Social Share Block plugin
* New: Header cleanup options to remove the REST API and the oEmbed discovery links without disabling the REST API
* New: Feature cleanup option to stop WordPress from sending pingbacks to your own site
* Change: Machete now requires WordPress 6.1 or later, the first version compatible with PHP 8.2
* Change: WhatsApp is shown on every screen size, not only on mobile, with the label "Send this"
* Change: The share links open in a new tab instead of a popup window, without JavaScript
* Change: On sites that never saved the Social settings, the X button now comes before Facebook, as in the settings screen
* Change: The "version" option now replaces the number in `?ver=` with a hash instead of removing it, so browsers get the new files after an update. It also covers script modules and the admin
* Change: The "JSON API" option is now called "REST API", and logged in users keep its links in the page header
* Fix: Setting the sharing buttons to "Disabled" now also turns off the automatic buttons. If you had saved it as disabled and still saw the buttons, you will no longer see them
* Fix: The `[mct-social-share]` shortcode now works on sites that never saved the Social settings
* Fix: Posts that print other posts in a loop show a single set of sharing buttons
* Fix: The shortcode is styled wherever it is used
* Fix: The maintenance and coming soon modes no longer log a PHP deprecation notice, and keep the admin and lost password pages open on servers where `filter_input()` can't read the request
* Fix: The Machete icon in the admin menu no longer shows black while the page loads
* Fix: The option to remove jQuery Migrate works again on WordPress 6.5 or later
* Fix: "Empty trash every week" now works. If you had it enabled, items that have been in the trash for more than 7 days will be permanently deleted
* Fix: "Limit Post Revisions" now also applies when saving from the block editor, and no longer overrides your own `WP_POST_REVISIONS` value
* Fix: The PDF thumbnails option now also applies to uploads from the block editor
* Fix: The capital_P_dangit option now also applies to the browser tab title and to text widgets
* Fix: Saving the optimization options with an unknown value no longer logs a PHP warning
* Removed: The "Disable Global CSS" option, which had no effect
* Removed: The "Remove oEmbed Scripts" option. Since WordPress 5.9 the script is only loaded on pages that embed a WordPress post
* Removed: The "Slow Heartbeat" option, which had no effect: the editor screens set their own interval
* Removed: The "JS Comment reply" option, which removed the script even when it was needed. Themes already load it only when needed
* Removed: The "WLW" option, as WordPress no longer adds that link since 6.3
* Removed: The "adjacent_posts" option, which had no effect
* Removed: The "dns-prefetch" option, which only removed the hints added by themes and plugins, and could make pages slower

## 5.4.1
* Checked for compatibility with WordPress 7.2
* Fix: Cloned posts get a numbered slug (post-1, post-2…), so the draft copy no longer hides the original
* Fix: "Defer all scripts" now only applies to the frontend, not to the admin or the login page
* Fix: The cookie bar settings page no longer breaks when a translated default text has an apostrophe
* Improvement: The Machete admin pages no longer use jQuery

## 5.4
* New: WordPress Optimization option to disable the WordPress core AI support features
* New: Feature Cleanup option to disable the /random/ content redirect added in WordPress 7.2
* Security fix: Escape the cookie bar texts in the generated JavaScript
* Change: Machete now requires PHP 8.2 or later
* Change: The cookie bar settings now require the `unfiltered_html` capability (Editors and Administrators)
* Fix: Saving the cookie bar settings no longer triggers a PHP warning when the selected theme is not valid
* Fix: The cookie bar no longer throws a JavaScript error when no Google tag is loaded

## 5.3
* Security fix: Sanitize cookie bar accent color to prevent stored XSS in generated JavaScript
* New: PowerTools is now a built-in module, disabled by default
* Change: Module storage migrated from `machete_disabled_modules` to `machete_enabled_modules` on upgrade
* New: PowerTools maintenance actions to purge post revisions, orphaned postmeta, expired cron events, and expired transients with live counters
* New: PowerTools options to show admin list IDs and hide the frontend admin bar for non-administrators
* Improvement: PowerTools maintenance UI redesign with clearer action labels and descriptions
* Fix: PowerTools post revision purge SQL and toolbox select-all checkbox
* Improvement: RSS thumbnails fall back to the first attached image when no featured image is set
* Fix: Disable search option now only affects the frontend main query
* New: Modal confirmation before activating modules marked with a warning
* Improvement: About page warning styling for risky modules and admin notice for the legacy PowerTools activator plugin

## 5.2
* Checked for compatibility with WordPress 7.0
* Updated minimum WordPress version to 5.9
* Fix: Admin menu icon color now matches WordPress sidebar icons
* Social module: Added missing text domain to share button label
* Improvement: Use random_bytes() for generated filenames and tokens
* Fix: Refactored module translations with a centralized load_i18n() method
* Fix: Load translations for inactive modules on the modules admin page

## 5.1
* Checked for compatibility with WordPress 6.9
* Cleanup module: Relaxed the function to block the rest-api so it works better with the site editor
* Cleanup module: Added the option to remove the 1536x1536, 2048x2048 thumbnails and big image scaling
* Social module: Replaced the method of getting the share url for a more robust one
* Social module: Shortcode can be used in block templates
* Social module: Accessibility improvements
* Fix: Refactored the plugin modules to avoid triggering the translation checks introduced in WordPress 6.7
* Fix: Minor fixes following Plugin Check Plugin report
* Enhacement: Minor CSS fixes in the plugin backend
* Fix: Enhanced the remove extra sizes function
* Minor changes to adhere to WPCS

## 5.0.1
* Update: Updated translation files
* Update: Social share module: Updated x.com url for sharing
* Improvement: Manteintenance mode: Added compatibility with custom password recovery URLs

## 5.0
* Checked for compatibility with WordPress 6.5.x
* Checked for compatibility with WooCommerce 9.0.x
* New: Cookie bar module: accent color option
* Improvement: Cookie bar module: modified the stylesheet to make them easier to override
* New: Maintenance module: added button to copy the magic link
* Update: Analytics and code module: Removed Universal Analytics tracking
* New: Clone module: added clone button to block editor
* Fix: Clone module: fixed loop check for block themes
* Fix: Clone module: added function to fix cloned post title
* Update: Social share module: replaced Twitter with X
* Fix: Social share module: force remove of underline in share buttons
* Fix: Fixed 'body_class undefined' warning
* Fix: Fixed some escape functions
* Fix: Added class property declaration to prevent deprecation notice in PHP >8.2
* Fix: Minor coding standards fixes

## 4.0.3
* Added SVG icon to the maintenance page, just for the looks
* Changed the Pinterest share URL to prevent redirects
* Cleanup: Removed the option to disable the Contact Form 7 refill (no longer used)
* Cleanup: removed te option to disable the '.recentcomments a' output
* Fix: declared $machete as global to prevent WP-CLI errors (props Armando Lüscher)

## 4.0.2
* Checked for compatibility with WordPress 6.1
* Added option to disable WooCommerce SKUs
* Added option to disable WooCommerce duplicate SKU check
* Fix: Corrected WooCommerce Settings bug

## 4.0.1
Fix: Corrected the bug that prevented the obsolete tracking code warning to be dismissed.

## 4.0
* Checked for compatibility with WordPress 6.0
* Cleanup module: Added option to disable WordPress search functions
* Cookies module: Complete rework to comply with GDPR. New styles and scripts.
* Tracking & code: Added Analytics 4 and Google Tag Manager support
* New WooCommerce module!
* Import/export module removed
* Powertools: Removed option to save with keyboard
* Tracking & code: Removed option to track CF7 forms

## 3.5.1
* Checked for compatibility with WordPress 5.5

## 3.5
* Changes to improve render on RTL languages
* Typo and grammar fixes, general proofreading of the English language (kudos @noplanman)
* Updated language files
* Fixed: minor javascript bug
* Tweak: prevented LastPass from loading on code fields (kudos @noplanman)
* Fixed: Fix HTML layout errors (kudos @noplanman)
* Style changes to adhere to WP Coding Style 

## 3.4.2
* Fixed: social share links didn't work on pages (kudos @davizoco for the heads up)
* Fixed: content of the individual post was returned empty if the social share module was active but no position was selected
* Fixed: Bundled translations weren't being loaded

## 3.4.1
* Version push to include a file left out in the 3.4 commit (sorry)

## 3.4
* Complete rework of the social share module
* Added shortcode for the social share buttons
* Updated WhatsApp share URL
* Updated the option to remove the medium_large thumbnail size
* New share JS without jQuery
* New custom code editor interface (with tabs!)
* Refactored the import/export module
* Minor WordPress Coding standards fixes

## 3.3.3
* Fixed social share title that disappears if no placeholder

## 3.3.2
* Minor CSS fix

## 3.3.1
* New: remove generator tag from RSS feeds
* Fixed social share WhatsApp URL
* Updated description wp_generator also removes WooCommerce generator tag

## 3.3
* New Social Sharing Buttons module
* Lots of tiny changes to adhere to WordPress Coding standards
* Minor Gutenberg compatibility fixes
* Fixed the position of the admin notices on Machete admin pages
* Fixed WP-CLI Warnings (finally). Props to @angelfplaza and @oterox

## 3.2.3
* Improved Clone Module to make it work better with Gutenberg and complex page builders
* Fix: In some cases the clone module didn't copy the featured image.
* Fix: In some cases the clone module could break the post metas.

## 3.2.2
* Maintenance URL whitelist made more restrictive by request. Only 'wp-login.php' and 'wp-admin' accepted now
* Changed the admin stylesheet handle to prevent HUGE SVG icons on update

## 3.2.1
* Urgent fix: Fixes typo that prevented the maintenance page from working properly.

## 3.2
* Improved the compliance of the code with the WordPress Coding Standards
* Made some interface changes. The redundant tab menu is gone, navigation is now made using the admin sidebar menu.
* Dropped the use of PHP sessions in the maintenance page. It uses session cookies now.
* New: New 'Clone item' button on the back-end admin bar to make the admin bar compatible with the Gutenberg interface.
* New: Added option to PowerTools to enable upload of SVG images
* Fix: Fixed ampersand escaping error in the code editor
* Fix: Typo in the Disabled REST API notice (props @carloslongarela)
* Fix: PHP 5.4 empty() syntax error. Do you realize Machete only supports PHP 5.6+? (props @luisrull and @Selupress)

## 3.1.2
* Added option to reduce Thumbnail JPEG quality
* Fix to allow HTML in the cookie warning text
* Added option to PowerTools to disable RSS feeds
* PowerTools fix

## 3.1.1
* Fixed a stupid PHP 5.4 bug (props @cheteronda)

## 3.1
Machete 3.1 is a completely new beast. Almost all the code has been rewritten, taking great care not to break existing sites. That is the reason version 3.0 wasn't pushed to the WordPress directory, everything had to be tested thoroughly first.

## 3.0.5
* Added Contact Form 7 tracking to the Analytics & Code module
* Updated machete PowerTools
* Added option to Machete PowerTools to disable RSS feeds
* Refactor of Optimization module. Code is now lighter and faster.

## 3.0.4
* Added native WordPress code editor to the custom code module
* Added new designs for the cookie bar warning
* Deleted old icons
* Added option to remove Contact Form 7 refill scripts
* Fixed option to remove jquery-migrate to reduce compatibility issues

## 3.0
* New module structure, modules are lighter and more isolated now.
* New import-export module to backup and restore machete settings
* Huge code refactor
* Huge module cleanup
* Fix module management issues in about tab
* Fixed false ‘error saving to database’ notice

# Upgrade Notice

## 4.0
Machete 4.0 is a major upgrade. Re-save your cookie bar, and tracking code settings to regenerate the static files.

## 3.4
Some fixes and lots or refinements. Enjoy!

## 1.5.2
Fixes maintenance module content issue.

## 1.5
¡New module! Maintenance and coming soon mode.

## 1.4.6
Cookie bar has been (slightly) redesigned. Re-save your cookie bar settings to regenerate the static files.

## 1.1
Some image paths were broken