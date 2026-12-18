# Changelog

All notable changes to the AyeCode Template Manager will be documented in this file.

## [3.0.7-beta] - 2026-12-18
- Layout pages are hidden from visitors: left out of page lists and the Page List block, the core, Yoast SEO and Rank Math sitemaps and search, and a 404 on a direct visit for anyone who cannot edit them - ADDED
- `LayoutPages::mark_stale()` for host plugins to report changed template pages, and the `ayecode_template_layout_page_ids` filter - ADDED

## [3.0.6-beta] - 2026-12-16
- Template state is derived (content hash on classic themes, customized block template on block themes); custom post statuses removed - CHANGED
- Rows answer "what renders this": Site Editor, page builder, or a detected Elementor Pro / Bricks / Divi Theme Builder override - ADDED
- Missing pages shown with a Recreate action instead of disappearing - ADDED
- Restore default, assign a different page, change slug and per post type overrides (Add Template) - ADDED
- Pages list: layout pages hidden from All, "Templates" view and post state labels - ADDED
- Editor notice on template pages that are not the live design, with a link to the block template or theme builder template that is - ADDED
- Theme builder override detection for Astra Site Builder, Kadence Elements, GeneratePress Elements, Beaver Themer and Oxygen - ADDED
- Bulk actions and Delete on core templates removed - CHANGED
- Bricks edit URL corrected to ?bricks=run - FIXED
- Debug output left in the update handler - FIXED
- Add Template, Restore and Recreate stripped backslashes, breaking Elementor data and block attributes - FIXED
- Deleting a per post type template moves its page to the trash instead of deleting it permanently - CHANGED
- Restore default no longer deletes per post type block templates - FIXED
- Deleting a per post type page on a block theme no longer resets the main block template - FIXED
- Minimum WordPress version raised to 6.0 - CHANGED
- Developer files excluded from release archives - CHANGED

## [3.0.4-beta] - 2026-04-TBD
- Fatal error if loaded twice - FIXED
- Implemented AyeCode Package Loader - ADDED

## [3.0.2-beta] - 2026-04-09
- composer package type wrong - FIXED
- Not auto-loading - FIXED

## [3.0.0-beta] - 2026-04-07
- Initial beta release
