# Testing to do

Checks that have not been run yet. Tick each one off against a real install.

## Theme builder override providers

Astra Pro, Kadence Pro, GeneratePress Premium, Beaver Themer and Oxygen were
written from each builder's known storage format, without the plugin installed
to read or run against. The first check for each is that the post type and meta
keys in the provider match what the current version of the builder saves.

For every builder below, on a classic theme with GeoDirectory active:

1. Create the builder template described and apply it to the listing post type.
2. Appearance > Templates: the row shows the builder as the source, with its template title.
3. Open the matching GD page in the editor: the notice names the builder and template, and the button opens it in the builder.
4. Unpublish the builder template: the row and the editor go back to normal.

- [ ] **Astra Pro** (`AstraPro`): Site Builder, Single template for all listings. Then an Archive template.
- [ ] **Kadence Pro** (`KadencePro`): Element with the "Replace Single Post Content" placement, shown on all listings. Single only, Kadence has no whole archive replacement.
- [ ] **GeneratePress Premium** (`GeneratePress`): Block Element of type Content Template on all listings. Then a Loop Template on the listing archive.
- [ ] **Beaver Themer** (`BeaverThemer`): Singular layout on all listings. Then an Archive layout. Check the button opens the Beaver Builder editor.
- [ ] **Oxygen** (`Oxygen`): template applied to singular listings. Then one applied to the listing archive.

Also for each: a template applied to one category or one listing only must not be reported as an override.

## Existing providers

- [ ] **Elementor Pro**: Theme Builder single and archive templates. Not installed on the dev site.
- [ ] **Bricks** and **Divi**: confirm the override wording and button in the editor notice for each.

### Known detection bugs to fix

These give the wrong label and the wrong Edit link. Nothing is lost or overwritten.

- [ ] **Elementor Pro** and **Divi**: a template for one category (`include/archive/gd_placecategory/12`, `archive:taxonomy:gd_placecategory:term:id:12`) is reported as replacing the whole archive.
- [ ] **Elementor Pro** and **Bricks**: exclude conditions are ignored, so "all singular except Places" is still reported as overriding Places.
- [ ] **Bricks**: a page designed in Bricks reports as Default, because the design is in post meta and only the page content is hashed. Restore is therefore never offered. Breakdance stores its design the same way and needs checking.

## Block theme with a builder (decide during builder testing)

On a block theme the package always reports the block template as the design.
Check what actually renders in these two cases, then decide the rule:

- [ ] A theme builder template targets listings (for example an Elementor Pro single template). `Overrides\Manager::find_for_template()` skips detection on block themes, so the builder is never reported.
- [ ] The GD page itself was built with a page builder (for example GD Details edited in Elementor). Does GeoDirectory render the page or the block template?

## Editor notice

- [ ] Editor role (no `edit_theme_options`) on a block theme: the notice shows with no button.
- [ ] Add a Post Content block to the Add Listing block template: the notice on the Add Listing page disappears.
- [ ] Add Listing page on a block theme: click the button and confirm it opens the Add Listing template.

## GetPaid

GetPaid only registers its pages, it does not implement the other callbacks yet.

- [ ] Untouched pages report as Customized, and Restore fails with "No default content is available". GetPaid needs to answer `ayecode_template_default_content`.
- [ ] Assigning a different page reports success but saves nothing. GetPaid needs to handle `ayecode_template_assigned`.
- [ ] Decide what this package should show when a product supplies no default content: hide Restore, and possibly report a neutral state instead of Customized.
