<?php
/**
 * Main loader class for the WP AyeCode Template Manager plugin.
 *
 * Orchestrates the initialization of all plugin components and settings framework integration.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates;

/**
 * Loader class.
 *
 * Main plugin initialization and component orchestration.
 */
class Loader {

	/**
	 * Constructor.
	 *
	 * Registers all hooks for the package. No logic is executed here directly;
	 * everything is delegated to other classes via WordPress hooks.
	 */
	public function __construct() {

		// Flag the layout page list for a rebuild when the pages behind it change.
		// Registered for every request: block editor saves arrive over REST.
		add_action( 'save_post_page', [ 'AyeCode\Templates\LayoutPages', 'on_page_change' ] );
		add_action( 'trashed_post', [ 'AyeCode\Templates\LayoutPages', 'on_page_change' ] );
		add_action( 'untrashed_post', [ 'AyeCode\Templates\LayoutPages', 'on_page_change' ] );
		add_action( 'before_delete_post', [ 'AyeCode\Templates\LayoutPages', 'on_page_change' ] );

		foreach ( [ 'ayecode_template_created', 'ayecode_template_restored', 'ayecode_template_recreated', 'ayecode_template_assigned', 'ayecode_template_override_created', 'ayecode_template_override_deleted' ] as $lifecycle_hook ) {
			add_action( $lifecycle_hook, [ 'AyeCode\Templates\LayoutPages', 'mark_stale' ], 10, 0 );
		}

		// Hide layout pages from visitors. Needs only the autoloaded list, so it
		// does not wait for the Settings Framework.
		if ( ! is_admin() ) {
			add_filter( 'get_pages_query_args', [ 'AyeCode\Templates\PublicVisibility', 'filter_get_pages' ] );
			add_filter( 'wp_sitemaps_posts_query_args', [ 'AyeCode\Templates\PublicVisibility', 'filter_core_sitemap' ], 10, 2 );
			add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', [ 'AyeCode\Templates\PublicVisibility', 'filter_seo_sitemap' ] );
			add_filter( 'rank_math/sitemap/posts_to_exclude', [ 'AyeCode\Templates\PublicVisibility', 'filter_seo_sitemap' ] );
			// Late: some host plugins replace post__not_in on search rather than add to it.
			add_action( 'pre_get_posts', [ 'AyeCode\Templates\PublicVisibility', 'filter_search' ], 99 );
			add_action( 'wp', [ 'AyeCode\Templates\PublicVisibility', 'block_direct_view' ], 10, 0 );
		}

		if ( ! class_exists( '\AyeCode\SettingsFramework\Settings_Framework' ) ) {
			add_action( 'admin_notices', [ $this, 'missing_framework_notice' ] );
			return;
		}

		// Boot at priority 11 so both singletons initialise after this Loader
		// runs at priority 10, but before `init` fires.
		add_action( 'plugins_loaded', [ 'AyeCode\Templates\TemplateManager', 'instance' ], 11 );

		if ( is_admin() ) {
			add_action( 'plugins_loaded', [ 'AyeCode\Templates\Settings', 'instance' ], 11 );
			add_action( 'plugins_loaded', [ 'AyeCode\Templates\PagesList', 'instance' ], 11 );
			add_action( 'plugins_loaded', [ 'AyeCode\Templates\EditorNotice', 'instance' ], 11 );

			// Late, so host plugins have registered their templates.
			add_action( 'admin_init', [ 'AyeCode\Templates\LayoutPages', 'maybe_rebuild' ], 99 );
		}
	}

	/**
	 * Display an admin notice when the AyeCode Settings Framework is missing.
	 */
	public function missing_framework_notice() {
		?>
		<div class="notice notice-error">
			<p>
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: plugin name */
						__( '<strong>%s</strong> requires the AyeCode Settings Framework to be installed and activated.', 'ayecode-connect' ),
						'WP AyeCode Template Manager'
					)
				);
				?>
			</p>
		</div>
		<?php
	}
}
