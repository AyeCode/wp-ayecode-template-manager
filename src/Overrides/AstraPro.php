<?php
/**
 * Astra Pro Site Builder override provider.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates\Overrides;

/**
 * Detects Astra Pro Site Builder single and archive templates. Hooked custom
 * layouts add to a page without replacing it, so they are not overrides.
 */
class AstraPro extends PostTypeProvider {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug() {
		return 'astra_pro';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_name() {
		return 'Astra Site Builder';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_template_post_type() {
		return 'astra-advanced-hook';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function overrides( $template_id, $post_type, $location ) {
		if ( 'template' !== get_post_meta( $template_id, 'ast-advanced-hook-layout', true ) ) {
			return false;
		}

		if ( get_post_meta( $template_id, 'ast-advanced-hook-template-type', true ) !== $location ) {
			return false;
		}

		$display  = get_post_meta( $template_id, 'ast-advanced-hook-location', true );
		$rules    = isset( $display['rule'] ) ? $display['rule'] : array();
		$covering = 'archive' === $location
			? array( 'basic-global', 'basic-archives', $post_type . '|all|archive' )
			: array( 'basic-global', 'basic-singulars', $post_type . '|all' );

		return $this->has_rule( $rules, $covering );
	}
}
