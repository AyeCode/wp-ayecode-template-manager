<?php
/**
 * Layout page list.
 *
 * Keeps the IDs of every product's layout pages in one autoloaded option, so
 * the front end can hide them without loading the registry. The list is only
 * rebuilt in the admin, because host plugins register their templates there
 * and nowhere else: a rebuild during a front end, REST or WP-CLI request would
 * see an empty registry and save an empty list.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates;

/**
 * LayoutPages class.
 */
class LayoutPages {

	/**
	 * Option holding the list: [ 'ids' => int[], 'stale' => bool ].
	 */
	const OPTION = 'ayecode_template_layout_pages';

	/**
	 * Layout page IDs as last saved. Never queries: the option is autoloaded,
	 * and a site that has not built the list yet gets an empty array.
	 *
	 * @return int[]
	 */
	public static function get_ids(): array {
		$stored = get_option( self::OPTION );

		if ( ! is_array( $stored ) || empty( $stored['ids'] ) || ! is_array( $stored['ids'] ) ) {
			return [];
		}

		return array_map( 'intval', $stored['ids'] );
	}

	/**
	 * Flag the list for a rebuild on the next admin request.
	 *
	 * Safe to call from anywhere, including REST and WP-CLI. Host plugins call
	 * it when the pages they register change.
	 *
	 * @return void
	 */
	public static function mark_stale(): void {
		$stored = get_option( self::OPTION );

		// A missing option is rebuilt anyway, and a stale one is already flagged.
		if ( ! is_array( $stored ) || ! empty( $stored['stale'] ) ) {
			return;
		}

		$stored['stale'] = true;

		update_option( self::OPTION, $stored, true );
	}

	/**
	 * Rebuild the list if it is missing or flagged. Runs on admin_init.
	 *
	 * @return void
	 */
	public static function maybe_rebuild(): void {
		$stored = get_option( self::OPTION );

		if ( is_array( $stored ) && empty( $stored['stale'] ) ) {
			return;
		}

		$ids = self::collect_ids();
		$new = [
			'ids'   => $ids,
			'stale' => false,
		];

		if ( $stored === $new ) {
			return;
		}

		// Saved even when empty, so a site with no layout pages never misses
		// the autoload cache and queries for it.
		update_option( self::OPTION, $new, true );
	}

	/**
	 * Mark the list stale when a page it depends on is saved, trashed,
	 * restored or deleted.
	 *
	 * Only pages already in the list, or created by the Template Manager, count.
	 * A page newly assigned by a host plugin is reported by that plugin.
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	public static function on_page_change( $post_id ): void {
		$post_id = (int) $post_id;

		if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
			return;
		}

		if ( in_array( $post_id, self::get_ids(), true ) || get_post_meta( $post_id, '_ayecode_template_key', true ) ) {
			self::mark_stale();
		}
	}

	/**
	 * Layout page IDs from the registry, sorted so an unchanged list compares
	 * equal and skips the write.
	 *
	 * @return int[]
	 */
	private static function collect_ids(): array {
		$ids = [];

		foreach ( Registry::instance()->get_registered_templates( true ) as $product_data ) {
			foreach ( $product_data['items'] as $template_data ) {
				if ( 'layout' === $template_data['type'] && $template_data['post_id'] ) {
					$ids[] = (int) $template_data['post_id'];
				}
			}
		}

		/**
		 * Filter the IDs of layout pages hidden from visitors.
		 *
		 * Runs only when the list is rebuilt, in the admin.
		 *
		 * @param int[] $ids Page IDs.
		 */
		$ids = array_map( 'intval', (array) apply_filters( 'ayecode_template_layout_page_ids', $ids ) );
		$ids = array_values( array_unique( array_filter( $ids ) ) );
		sort( $ids );

		return $ids;
	}
}
