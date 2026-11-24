<?php
/**
 * Oxygen override provider.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates\Overrides;

/**
 * Detects Oxygen templates applied to a post type's singular or archive views.
 */
class Oxygen extends PostTypeProvider {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug() {
		return 'oxygen';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_name() {
		return 'Oxygen';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_template_post_type() {
		return 'ct_template';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function overrides( $template_id, $post_type, $location ) {
		$template_type = get_post_meta( $template_id, 'ct_template_type', true );

		if ( 'single' === $location ) {
			return 'single_post' === $template_type && (
				$this->is_on( $template_id, 'ct_template_single_all' )
				|| in_array( $post_type, (array) get_post_meta( $template_id, 'ct_template_post_types', true ), true )
			);
		}

		return 'archive' === $template_type && (
			$this->is_on( $template_id, 'ct_template_all_archives' )
			|| $this->is_on( $template_id, 'ct_template_archive_post_types_all' )
			|| in_array( $post_type, (array) get_post_meta( $template_id, 'ct_template_archive_post_types', true ), true )
		);
	}

	/**
	 * Whether an Oxygen checkbox meta is ticked. Oxygen stores these as the string "true".
	 *
	 * @param int    $template_id Template ID.
	 * @param string $key         Meta key.
	 * @return bool
	 */
	private function is_on( $template_id, $key ) {
		return 'true' === get_post_meta( $template_id, $key, true );
	}
}
