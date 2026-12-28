# Status

Version 5.5 is published on the WordPress.org plugin directory (SVN r3899108, `tags/5.5`; git tag `v5.5`): new look and fixes for the social sharing buttons, a review of every Optimization option, new options for self-pingbacks and the REST API and oEmbed discovery links, and `?ver=` hashed instead of removed. It requires PHP 8.2 and WordPress 6.1, and is tested up to 7.2; the directory preview blueprint uses the latest WordPress. Next: the items in `BACKLOG.md` (ideas for 5.6 and the Spanish screenshots). The plugin website is a one-page static site in `docs/`, deployed by `.github/workflows/pages.yml` to GitHub Pages at https://machete.nilovelez.com/ whenever `docs/` changes on master (machetewp.com is being retired). Still pending: enable Enforce HTTPS in the Pages settings (needs a repo admin).

Notes:

- Translations come only from the WordPress.org language packs; the plugin bundles no `languages/` folder.
- `changelog.md` keeps the full history and is left out of the release zip; `readme.txt` keeps only the 5.x entries and links it.

## Log

Newest entries first. One per work session, brief.

- 2026-12-29: Released 5.5 to WordPress.org (SVN r3899108) and tagged `v5.5`. The published zip matches the tag. Retook the Optimization and Social screenshots, updated the preview blueprint and the website.

- 2026-12-28: Finished 5.5 and merged it into `master`: social sharing module, review of the Optimization options, two ideas taken from DietPress (self-pingbacks, hashed `?ver=`). Tested on WordPress 6.1 to 7.2 (multisite not tested). Plugin Check: no errors, the same 20 warnings. Known limit: `install.php` and `upgrade.php` still show versions, as WordPress loads no plugins there. To be decided for 5.6: silencing automatic emails and removing dashboard widgets.

- 2026-12-22: Checked Machete against the WordPress 7.2 change to SVG icons in the admin bar and menu (make.wordpress.org/core, 2026-11-05). On 7.2 the base64 SVG menu icon, the Clone node icon and the maintenance status dot render as before; no change needed. Also committed the 5.4.1 entry of `changelog.md`, which had been left out of the release commit by a case mismatch in `git add`.

- 2026-12-20: Released 5.4.1 to WordPress.org (SVN r3880242) and tagged `v5.4.1` in git. The local `svn ci` hung on "Committing transaction..." but the commit had gone through; `svn update` brought the working copy up to date.

- 2026-12-19: Tested on WordPress 7.2 (no regressions). Cloned posts get numbered slugs, so the draft copy no longer hides the original. "Defer all scripts" limited to the frontend. Rewrote every Machete admin script in plain JavaScript; WordPress core handles the check-all boxes, and the cookie default texts are JSON encoded (fixes translations with apostrophes). Prepared 5.4.1 and merged it into master. Still open: a core ticket to drop jQuery and underscore from `wp.codeEditor`.

- 2026-11-19: Website review: Modules dropdown in the menu, rewritten module descriptions, full option lists with safety badges for Optimization, WooCommerce and PowerTools, new 1280x720 screenshots on WordPress 7.1, WTFPL footer.
- 2026-11-19: Built the one-page plugin website in `docs/` (sticky header, hero with the install form, philosophy, the eight modules with screenshots, testimonials) and published it on GitHub Pages at machete.nilovelez.com. Copied the WordPress.org `assets/` folder into git and added `BACKLOG.md`.
- 2026-11-19: Released 5.4 to WordPress.org (SVN r3811543) and tagged `v5.4` in git. Checked the Spanish translations on a test site: they come from the WordPress.org language pack and still work.
- 2026-11-19: Prepared 5.4: PHP 8.2 and WordPress 5.9 minimums, WPCS cleanup of `inc/powertools/`, cookie bar script generation reworked (settings now need `unfiltered_html`), gtag guard, `/random/` option, plugin website moved to machete.nilovelez.com and the Analytics article link to nilovelez.com, version bump, tested up to 7.1, removed the unused `languages/` folder. Plugin Check: no errors, 20 direct-query warnings in the PowerTools purges. Checked out the WordPress.org SVN repo.
- 2026-11-18: guppy/STATUS.md created. Added the development setup (Playground blueprint, Composer with WPCS 3, `.gitattributes` and `.gitignore`) and registered the project in Guppy. Pending: 22 PHPCS errors and 11 warnings in `inc/powertools/`, ruleset minimum versions, and whether `changelog.md`, `credits.txt` and `license.txt` go in the release zip.
