<?php
/**
 * Beaver Themer override provider.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates\Overrides;

/**
 * Detects Beaver Themer Singular and Archive layouts.
 */
class BeaverThemer extends PostTypeProvider {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug() {
		return 'beaver_themer';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_name() {
		return 'Beaver Themer';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_template_post_type() {
		return 'fl-theme-layout';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function overrides( $template_id, $post_type, $location ) {
		$layout_type = 'archive' === $location ? 'archive' : 'singular';

		if ( get_post_meta( $template_id, '_fl_theme_layout_type', true ) !== $layout_type ) {
			return false;
		}

		$covering = 'archive' === $location
			? array( 'general:site', 'general:archive', 'archive:' . $post_type )
			: array( 'general:site', 'general:single', 'post:' . $post_type );

		return $this->has_rule( get_post_meta( $template_id, '_fl_theme_builder_locations', true ), $covering );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_template_edit_url( $template_id ) {
		return add_query_arg( 'fl_builder', '', get_permalink( $template_id ) );
	}
}
