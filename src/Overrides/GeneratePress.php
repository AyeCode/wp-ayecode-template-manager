<?php
/**
 * GeneratePress Premium Elements override provider.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates\Overrides;

/**
 * Detects GeneratePress Block Elements of the Content Template type (single)
 * and the Loop Template type (archive).
 */
class GeneratePress extends PostTypeProvider {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug() {
		return 'gp_premium';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_name() {
		return 'GeneratePress Elements';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_template_post_type() {
		return 'gp_elements';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function overrides( $template_id, $post_type, $location ) {
		$block_type = 'archive' === $location ? 'loop-template' : 'content-template';

		if ( 'block' !== get_post_meta( $template_id, '_generate_element_type', true ) || get_post_meta( $template_id, '_generate_block_type', true ) !== $block_type ) {
			return false;
		}

		$conditions = get_post_meta( $template_id, '_generate_element_display_conditions', true );
		$rules      = array();

		foreach ( is_array( $conditions ) ? $conditions : array() as $condition ) {
			// A condition narrowed to one object does not cover the whole post type.
			if ( ! empty( $condition['rule'] ) && empty( $condition['object'] ) ) {
				$rules[] = $condition['rule'];
			}
		}

		$covering = 'archive' === $location
			? array( 'general:site', 'general:archive', 'archive:' . $post_type )
			: array( 'general:site', 'general:singular', 'post:' . $post_type );

		return $this->has_rule( $rules, $covering );
	}
}
