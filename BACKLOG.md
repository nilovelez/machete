# Backlog

Pending work for Machete, newest ideas last.

## Machete 5.5: Social module and Social Share Block

Agreed with Nilo on 2026-12-26. Machete and [Machete Social Share Block](https://github.com/nilovelez/machete-share-block) stay independent and can both be active: Machete adds simple buttons automatically, and the block is the advanced option, placed by hand. Machete does not include the block, neither plugin turns the other off, and they share no settings.

**It can start:** Social Share Block 1.1.0, whose look Machete copies, was published on 2026-12-26 (tag `v1.1.0`). Its styles are in [`src/style.scss`](https://github.com/nilovelez/machete-share-block/blob/v1.1.0/src/style.scss) and the reasons in its [handoff](https://github.com/nilovelez/machete-share-block/blob/main/docs/HANDOFF.md#the-buttons-look-the-same-on-every-theme). Show Nilo a mockup before the look, the card and the notices, and wait for his approval.

Also decided with Nilo on 2026-12-26:

- WhatsApp gets the label "Send this", a new string (approved): sending fits WhatsApp better than sharing.
- Share the title as well as the URL on the networks that accept it, as the block does.
- No share popup, decided with Nilo: every network opens in a new tab, as the block already does, so neither plugin needs JavaScript for it. Remove `share.js` from Machete and give the links `target="_blank"` and `rel="nofollow noopener"` (without `noreferrer`, decided on 2026-12-27: `noopener` is enough).
- Share URLs reviewed on 2026-12-26: keep the current ones, nothing to change for now. No network has a newer plain link that avoids its full site: Facebook's documented `dialog/share` fails without an app ID, `share-offsite` (LinkedIn) redirects to `shareArticle`, `wa.me` redirects to `api.whatsapp.com`, X's documented `intent/tweet` behaves like `intent/post`, and Pinterest only documents its link together with its script. Not checked: what each one shows when logged in.
- Accessible name: keep the `title` of the links and repeat the same text as `aria-label`. No new strings.
- Measure the real minimum WordPress version of Machete, going down versions until something fails. The block needs WordPress 6.6, so the card has to explain it on the versions between Machete's minimum and 6.6.
- The card links to the block in the "Add Plugins" screen, where the user installs and activates it. No install or activate buttons of its own.
- The duplicate buttons notice is fixed text, shown whenever the block is active. Machete does not look for the block in templates or posts.

Decided with Nilo on the mockup:

- Buttons keep Machete's 40 px height (padding 8px 12px), not the block's 32 px. The block will move to 40 px: noted in its backlog. On mobile the bar stays 48 px high, with 24 px icons.
- Performance note in the format of the Cookies module: the size, with the gzipped size in an `<abbr title>`. Measure both on the plugin.
- The card is grey while the block is not active.
- Decided on 2026-12-27: the card goes in its own "External Modules" section below the modules, as the panel had until commit b4fcc7e, so it reads as a separate plugin. No generic `is_external` mechanism yet: build it when there is a second external plugin.
- The notice that recommends the block is only shown to who can follow it: WordPress 6.6 or later and permission to install or activate plugins.
- Decided: raise the minimum WordPress version from 5.9 to 6.1, the first one compatible with PHP 8.2 according to [the official table](https://make.wordpress.org/core/handbook/references/php-compatibility-and-wordpress-versions/). Say it in the changelog.

1. Fix these bugs, reproduced on 5.4.1 with WordPress 7.2:
   - "Sharing buttons status: Disabled" only turns off the shortcode. The automatic buttons still show: the `the_content` filter and the styles don't check `status`. Careful: `disabled` is the default value, so there are sites that show the buttons without having ever saved the settings. Proposal: make `enabled` the default and respect `disabled` only when it is saved. Sites that saved it and still see the buttons will lose them: say it in the changelog.
   - In a post with a loop that prints the content of other posts, every one of them gets its own buttons, with the same `id`. `is_main_query()` is not enough: compare the post with the queried object.
   - The shortcode prints the buttons without styles in post types that are not active in the settings (pages, by default).
   - In the Maintenance module, not in Social: with maintenance or coming soon active, `class-machete-maintenance-page.php` logs `preg_match(): Passing null to parameter #2` when `filter_input( INPUT_SERVER, 'REQUEST_URI' )` returns null (it does on Playground), and then the exceptions for `wp-login.php`, `wp-admin` and the lost password page don't work. Read `$_SERVER['REQUEST_URI']`, sanitized, in both places.
   - Not a bug here: the LinkedIn link that failed without JavaScript in the block. Machete's links are right without JavaScript.
2. Make the buttons look the same as the block's: official colors (Facebook `#0866ff`, LinkedIn `#0a66c2`, Pinterest `#e60023`; X and WhatsApp are already right), shape, spacing, hover, system font at 16px, and the block's inline SVG icons instead of the embedded icon font. Protect the text from the theme too: today weight, style and case are only set on the icon. Copy the keyboard focus as well (two rings, technique C40 of the W3C), and test it on Twenty Twenty-One, which changes the background of focused links. Keep the CSS classes, which people may use in their own styles, and the floating bar on mobile.
3. Always show WhatsApp, not only in the mobile bar, with the label "Send this", as in the block.
4. Change the strings that become false. They lose their translations; Nilo has approved it: the description of the module (icon font, 5.8KB), the performance note (6.1KB, measure it again) and "WhatsApp (only on mobile devices)".
5. Card for the block in the modules panel, with the real state of the plugin: install, activate or active, according to the user's permissions. Without a switch of its own. The block needs WordPress 6.6 and Machete 5.9: explain it on older versions.
6. Notices in the settings of the Social module: recommend the block or, when it is active, warn about duplicate buttons if it is used in the templates.
7. Test with both plugins active, on a classic and a block theme, on desktop and mobile, with the shortcode and with every state of the card.

### To do before publishing 5.5

Found on 2026-12-27 while making the same changes in Social Share Block:

- The Facebook icon looks smaller than the others: its drawing has a margin inside the 24 × 24 box, so at 16px it is 13.3px. In `inc/social/class-machete-social-module.php`, change its `viewBox` from `0 0 24 24` to `2 2 20 20`, as the block already does (approved by Nilo for the block). The drawing and the size of the button stay the same.
- The X icon has a margin too. In the same file, change its `viewBox` from `0 0 24 24` to `1.25 1.2 21.6 21.6`, as in the block (approved by Nilo for the block): at 16px it goes from 14.4 × 13 to 16 × 14.5px.
- X is not first until the settings of the module are saved: `default_settings` still lists `facebook` before `twitter`, so a site that never saved them shows Facebook first. Swap them, so that the order is the same as in the settings and in the block.

## Optimization options review

Started on 2026-12-27: go through the Optimization module and drop what WordPress no longer needs, checked on 6.1 to 7.2.

- Optimization Tweaks, done: removed "Disable Global CSS" (it never ran: it hooked `after_setup_theme` from `init`) and "Remove oEmbed Scripts" (WordPress loads `wp-embed.js` only where needed since 5.9); fixed "remove jQuery-migrate" on 6.5 or later. "Remove block editor CSS" is kept, but it only removes the general stylesheet, not per-block styles, and did not remove it with Twenty Twenty-Five on 7.2.
- Feature cleanup, done: removed "Slow Heartbeat" (the editor screens set their own interval) and "JS Comment reply" (it always dequeued the script; the 30 most popular themes and the latest default ones already load it only where needed). Fixed "Empty trash every week" (never applied) and "Limit Post Revisions" (only applied to admin requests) by defining the constants while plugins load, and PDF thumbnails for REST uploads. "Emojicons" is meant for the frontend only. Fixed "capital_P_dangit" on `document_title` and `widget_text_content`, and the PHP warning when saving an unknown option.
- Header cleanup, done: removed "WLW" (no longer printed since 6.3), "adjacent_posts" (not printed since 5.6) and "dns-prefetch" (it only removed hints added by themes and plugins). Added "rest_discovery" and "oembed_discovery", separate options for each kind of discovery link. Decided not to touch the `X-Powered-By` and `X-Redirect-By` headers.

## Publishing 5.5

Once Nilo has tested it:

1. Update the screenshots of the Social settings, on the website (`docs/`) and in the SVN `assets/` folder.
2. Merge `development` into `master`.
3. Copy the release to the SVN `trunk/` and `tags/5.5`, removing `inc/social/js/`. Nilo commits it.
4. Tag `v5.5` in git.
5. Update and test the blueprint of the plugin directory preview (`assets/blueprints/blueprint.json`): it still uses WordPress 6.5 and the `kitchen-sink` extension bundle. Bring it to current versions, test it on Playground, and upload it to the SVN `assets/` folder.
