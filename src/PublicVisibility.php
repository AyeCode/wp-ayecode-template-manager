<?php
/**
 * Keeps layout pages away from visitors.
 *
 * Layout pages only store the design a product renders somewhere else, so on
 * the front end they are left out of page lists, menus built from pages,
 * sitemaps and search, and a direct visit is a 404 for anyone who cannot edit
 * the page. Reads the autoloaded list from LayoutPages only, never the registry.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates;

/**
 * PublicVisibility class.
 */
class PublicVisibility {

	/**
	 * Leave layout pages out of get_pages(): the Page List block,
	 * wp_list_pages() and the fallback wp_page_menu().
	 *
	 * Skipped in REST requests, so editor and settings dropdowns still list them.
	 *
	 * @param array $query_args WP_Query arguments.
	 * @return array
	 */
	public static function filter_get_pages( $query_args ) {
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return $query_args;
		}

		return self::exclude_ids( $query_args );
	}

	/**
	 * Leave layout pages out of the core page sitemap.
	 *
	 * @param array  $args      WP_Query arguments.
	 * @param string $post_type Post type.
	 * @return array
	 */
	public static function filter_core_sitemap( $args, $post_type ) {
		if ( 'page' !== $post_type ) {
			return $args;
		}

		return self::exclude_ids( $args );
	}

	/**
	 * Leave layout pages out of the Yoast SEO and Rank Math sitemaps.
	 *
	 * @param array $ids Post IDs already excluded.
	 * @return array
	 */
	public static function filter_seo_sitemap( $ids ) {
		$layout_ids = LayoutPages::get_ids();

		if ( ! $layout_ids ) {
			return $ids;
		}

		return array_merge( (array) $ids, $layout_ids );
	}

	/**
	 * Leave layout pages out of the main search query.
	 *
	 * @param \WP_Query $query The query.
	 * @return void
	 */
	public static function filter_search( $query ) {
		if ( ! $query->is_main_query() || ! $query->is_search() ) {
			return;
		}

		$layout_ids = LayoutPages::get_ids();

		if ( $layout_ids ) {
			$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), $layout_ids ) );
		}
	}

	/**
	 * Answer a direct visit to a layout page with a 404, unless the visitor
	 * can edit it.
	 *
	 * Checks the main query's own page only, so a product that loads a layout
	 * page's content while rendering another URL is not affected.
	 *
	 * @return void
	 */
	public static function block_direct_view() {
		global $wp_query;

		if ( ! $wp_query instanceof \WP_Query || ! $wp_query->is_page() ) {
			return;
		}

		$layout_ids = LayoutPages::get_ids();

		if ( ! $layout_ids ) {
			return;
		}

		$page_id = (int) $wp_query->get_queried_object_id();

		if ( ! $page_id || ! in_array( $page_id, $layout_ids, true ) || current_user_can( 'edit_post', $page_id ) ) {
			return;
		}

		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}

	/**
	 * Add the layout page IDs to a query's post__not_in.
	 *
	 * @param array $args WP_Query arguments.
	 * @return array
	 */
	private static function exclude_ids( $args ) {
		$layout_ids = LayoutPages::get_ids();

		if ( ! $layout_ids ) {
			return $args;
		}

		$existing             = ! empty( $args['post__not_in'] ) ? wp_parse_id_list( $args['post__not_in'] ) : [];
		$args['post__not_in'] = array_merge( $existing, $layout_ids );

		return $args;
	}
}
