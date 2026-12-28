=== Machete ===
Contributors: nilovelez
Donate link: https://ko-fi.com/nilovelez
Tags: optimization, cookies, analytics, maintenance, clone
Requires PHP: 8.2
Requires at least: 6.1
Tested up to: 7.2
Stable tag: 5.5
License: WTFPL
License URI: http://www.wtfpl.net/txt/copying/

Machete is a lean and simple suite of tools that solve common WordPress annoyances: cookie bar, tracking codes, header cleanup, social sharing

== Description ==

Machete is a simple suite of tools that solves common WordPress annoyances using as few resources as possible. Machete doesn't cover every single use case, but there is a huge amount of sites that would require less plugins if they used Machete.

All Machete tools have two things in common: they solve problems faced by many web developers and they do it using as few server resources as possible.

So far, Machete includes the following tools:

= WordPress Optimization =
WordPress places a lot of code inside the `<head>` tag just to keep backward compatibility or to enable optional features. You can disable most of it and save some time from each page request while making your installation safer.

= Cookies & GDPR Warning =
We know you hate cookie warning bars. Well, this is the least hateable cookie bar you'll find. It is really light, doesn't affect your PageSpeed score and plays well with static cache plugins.

= Analytics and custom code =
You don't need a zillion plugins to perform easy tasks like inserting a verification meta tag (Google Search Console, Bing, Pinterest), a json-ld snippet or a custom stylesheet (Google Fonts, Print Styles, accessibility tweaks...).

The Google Analytics and Google Tag Manager tracking codes are PageSpeed optimized, GPDR friendly.

= Maintenance mode =
The maintenance mode that ships with WordPress is just a basic lock-down that is activated whenever you do a major update. With machete Maintenance Mode you can hide your unfinished page from visitors and search engines, give your clients a secure temporary access and lock your site without affecting your SEO.

= Post & Page cloner =
Adds a "duplicate" link to post, page and most post types lists. Also adds "copy to new draft" function to the post editor.

= Social Sharing Buttons =
Social sharing done the Machete way. The icons are inline SVG, with no icon font and no JavaScript. The sharing actions use each platform's native share URL.

= WooCommerce Utils =
WooCommerce was designed to work for every possible use case, but that often leads to unexpected behavior. These simple fixes can improve the WooCommerce user experience by making it behave as clients expect.

== Installation ==
1. Upload the plugin files to the `/wp-content/plugins/machete` directory, or install the plugin through the WordPress plugins screen directly
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Configure each tool using the corresponding link on the **Machete** side menu

== Frequently Asked Questions ==

= Doesn't plugin X do that better? =

Yes, but Machete does it well enough and is probably much lighter.

= Is there any set-it-and-forget-it alternative to Machete? =

Machete is meant to be used as a development suite. If you are looking for a simpler solution to cut out WordPress bloat, you should have a look at WordPress [WPO Tweaks & Optimizations by Fernando Tellado](https://wordpress.org/plugins/wpo-tweaks/ "WPO Tweaks & Optimizations").

= Why does WordFence show a warning when I save my options? =

Machete caches some of its options to files located in `wp-content\uploads\machete\` to speed up loading. This is completely safe, but it's not a normal WordPress behaviour and it might make plugins like WordFence raise a warning. Just whitelist the action, save again and you'll be fine.

= Why doesn't Machete have an option to disable Gutenberg? =

Like it or not, the WordPress Block Editor (codenamed Gutenberg) is here to stay. Instead of disabling Gutenberg, you should be focusing on updating you workflow to use it. If you need to disable Gutenberg during the transition, you should use the official [Classic Editor plugin](https://wordpress.org/plugins/classic-editor/).

== Screenshots ==

1. Machete Welcome screen
2. WordPress Optimization. Cleanup time!
3. Cookie bar configuration. Simple and sweet
4. Analytics 4 and Google tag Manager
5. Coming soon module with magic link to show your work
6. Lightest ever social sharing buttons
7. Options WooCommerce should have

== Changelog ==

= 5.5 =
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

= 5.4.1 =
* Checked for compatibility with WordPress 7.2
* Fix: Cloned posts get a numbered slug (post-1, post-2…), so the draft copy no longer hides the original
* Fix: "Defer all scripts" now only applies to the frontend, not to the admin or the login page
* Fix: The cookie bar settings page no longer breaks when a translated default text has an apostrophe
* Improvement: The Machete admin pages no longer use jQuery

= 5.4 =
* New: WordPress Optimization option to disable the WordPress core AI support features
* New: Feature Cleanup option to disable the /random/ content redirect added in WordPress 7.2
* Security fix: Escape the cookie bar texts in the generated JavaScript
* Change: Machete now requires PHP 8.2 or later
* Change: The cookie bar settings now require the `unfiltered_html` capability (Editors and Administrators)
* Fix: Saving the cookie bar settings no longer triggers a PHP warning when the selected theme is not valid
* Fix: The cookie bar no longer throws a JavaScript error when no Google tag is loaded

= 5.3 =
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

= 5.2 =
* Checked for compatibility with WordPress 7.0
* Updated minimum WordPress version to 5.9
* Fix: Admin menu icon color now matches WordPress sidebar icons
* Social module: Added missing text domain to share button label
* Improvement: Use random_bytes() for generated filenames and tokens
* Fix: Refactored module translations with a centralized load_i18n() method
* Fix: Load translations for inactive modules on the modules admin page

= 5.1 =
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

= 5.0.1 = 
* Update: Updated translation files
* Update: Social share module: Updated x.com url for sharing
* Improvement: Manteintenance mode: Added compatibility with custom password recovery URLs

= 5.0 = 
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

[View the complete changelog](https://github.com/nilovelez/machete/blob/master/changelog.md)
