<?php
/**
 * Kadence Pro Elements override provider.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates\Overrides;

/**
 * Detects Kadence Elements that replace the single content. Kadence has no
 * element that replaces a whole archive, only the items inside its loop.
 */
class KadencePro extends PostTypeProvider {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug() {
		return 'kadence_pro';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_name() {
		return 'Kadence Elements';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_template_post_type() {
		return 'kadence_element';
	}

	/**
	 * {@inheritdoc}
	 */
	protected function overrides( $template_id, $post_type, $location ) {
		if ( 'single' !== $location || 'replace_single_content' !== get_post_meta( $template_id, '_kad_element_hook', true ) ) {
			return false;
		}

		// Stored as a JSON list of objects, each with a "rule" such as "singular|gd_place".
		$conditions = json_decode( (string) get_post_meta( $template_id, '_kad_element_show_conditionals', true ), true );
		$rules      = is_array( $conditions ) ? wp_list_pluck( $conditions, 'rule' ) : array();

		return $this->has_rule( $rules, array( 'general|site', 'general|singular', 'singular|' . $post_type ) );
	}
}
