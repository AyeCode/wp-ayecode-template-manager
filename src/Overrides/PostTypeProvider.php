<?php
/**
 * Base for theme builders that store each template as a post with its display
 * rules in post meta.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates\Overrides;

/**
 * PostTypeProvider class.
 */
abstract class PostTypeProvider implements Provider {

	/**
	 * Display name of the builder feature, e.g. 'Beaver Themer'.
	 *
	 * @return string
	 */
	abstract protected function get_name();

	/**
	 * Post type the builder stores its templates in.
	 *
	 * @return string
	 */
	abstract protected function get_template_post_type();

	/**
	 * Whether a builder template replaces the whole location for a post type.
	 *
	 * @param int    $template_id Builder template ID.
	 * @param string $post_type   Post type slug.
	 * @param string $location    single or archive.
	 * @return bool
	 */
	abstract protected function overrides( $template_id, $post_type, $location );

	/**
	 * {@inheritdoc}
	 */
	public function is_available( $environment ) {
		return ! empty( $environment[ $this->get_slug() ] );
	}

	/**
	 * {@inheritdoc}
	 */
	public function find( $post_type, $location ) {
		$templates = get_posts(
			array(
				'post_type'      => $this->get_template_post_type(),
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);

		foreach ( $templates as $template_id ) {
			if ( $this->overrides( $template_id, $post_type, $location ) ) {
				return array(
					'builder'  => $this->get_slug(),
					'id'       => $template_id,
					'title'    => get_the_title( $template_id ),
					'label'    => sprintf( '%s: %s', $this->get_name(), get_the_title( $template_id ) ),
					'edit_url' => $this->get_template_edit_url( $template_id ),
				);
			}
		}

		return null;
	}

	/**
	 * Where a builder template is edited.
	 *
	 * @param int $template_id Builder template ID.
	 * @return string
	 */
	protected function get_template_edit_url( $template_id ) {
		return add_query_arg(
			array(
				'post'   => $template_id,
				'action' => 'edit',
			),
			admin_url( 'post.php' )
		);
	}

	/**
	 * Whether any of a template's rules is one that covers the location.
	 *
	 * @param mixed    $rules    Rules stored on the template.
	 * @param string[] $covering Rules that cover the location being checked.
	 * @return bool
	 */
	protected function has_rule( $rules, $covering ) {
		return is_array( $rules ) && array_intersect( array_filter( $rules, 'is_string' ), $covering );
	}
}
