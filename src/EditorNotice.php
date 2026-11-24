<?php
/**
 * Editor notice.
 *
 * A managed template page always opens in the editor, even when something else
 * supplies the design: a block template on block themes, or a theme builder
 * template that takes over the location. Editing the page then changes nothing
 * on the site, so the editor says so and links to where the design lives.
 *
 * @package AyeCode\Templates
 */

namespace AyeCode\Templates;

/**
 * EditorNotice class.
 */
class EditorNotice {

	const SCRIPT_HANDLE = 'ayecode-template-editor-notice';

	/**
	 * Single instance of the class.
	 *
	 * @var EditorNotice
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return EditorNotice
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_block_editor_notice' ) );
		add_action( 'admin_notices', array( $this, 'render_classic_notice' ) );
	}

	/**
	 * Work out the notice for a page, if it needs one.
	 *
	 * A notice is only returned when the page is not the live design. A page
	 * that renders its own content, in whichever builder, gets none.
	 *
	 * @param int $post_id Page ID.
	 * @return array|null Array with 'message', 'url' and 'label', or null.
	 */
	public static function get_notice( $post_id ) {
		$post_id    = absint( $post_id );
		$registered = Registry::instance()->find_by_post_id( $post_id );

		if ( ! $registered ) {
			return null;
		}

		$template_data = $registered['data'];
		$environment   = Environment::get();
		$groups        = Registry::instance()->get_registered_templates();
		$group_data    = isset( $groups[ $registered['product'] ] ) ? $groups[ $registered['product'] ] : array();
		$override      = Overrides\Manager::find_for_template( $template_data, $group_data, $environment );

		if ( ! empty( $override ) ) {
			$notice = self::get_override_notice( $override );
		} elseif ( ! empty( $environment['block_theme'] ) && ! empty( $template_data['fse_slug'] ) ) {
			$notice = self::get_fse_notice( $template_data );
		} else {
			$notice = null;
		}

		/**
		 * Filter the editor notice shown on a template page that is not the live design.
		 *
		 * Return null (or any empty value) to show no notice.
		 *
		 * @param array|null $notice      Array with 'message', 'url' and 'label', or null for no notice.
		 * @param int        $post_id     Page ID.
		 * @param array      $registered  Array with 'product', 'key' and 'data' from the Registry.
		 * @param array      $environment Environment array.
		 * @param array|null $override    Theme builder override, if any.
		 */
		$notice = apply_filters( 'ayecode_template_editor_notice', $notice, $post_id, $registered, $environment, $override );

		if ( empty( $notice ) || ! is_array( $notice ) || empty( $notice['message'] ) ) {
			return null;
		}

		return array(
			'message' => (string) $notice['message'],
			'url'     => ! empty( $notice['url'] ) ? (string) $notice['url'] : '',
			'label'   => ! empty( $notice['label'] ) ? (string) $notice['label'] : '',
		);
	}

	/**
	 * Notice for a template a theme builder has taken over.
	 *
	 * @param array $override Override from Overrides\Manager.
	 * @return array
	 */
	private static function get_override_notice( $override ) {
		$builder = Router::get_builder_label( $override['builder'] );
		$title   = ! empty( $override['title'] ) ? $override['title'] : $override['label'];

		return array(
			'message' => sprintf(
				/* translators: 1: theme builder name, 2: theme builder template title */
				__( 'This page is not used. The %1$s template "%2$s" controls this layout, so changes made here will not show on your site.', 'ayecode-connect' ),
				$builder,
				$title
			),
			'url'     => ! empty( $override['edit_url'] ) ? $override['edit_url'] : '',
			/* translators: %s: theme builder name */
			'label'   => sprintf( __( 'Edit in %s', 'ayecode-connect' ), $builder ),
		);
	}

	/**
	 * Notice for a template the block theme renders from a block template.
	 *
	 * @param array $template_data Validated template data.
	 * @return array|null
	 */
	private static function get_fse_notice( $template_data ) {
		$template = Fse::find_template( $template_data['fse_slug'], $template_data['fse_type'] );

		// Nothing to point at, the Templates screen reports this as missing.
		if ( ! $template ) {
			return null;
		}

		$is_page = 'page' === $template_data['type'];
		$is_part = 'wp_template_part' === $template_data['fse_type'];

		// A Post Content block in the template puts this page's content back on the site.
		if ( $is_page && has_block( 'core/post-content', $template->content ) ) {
			return null;
		}

		if ( $is_page ) {
			$message = __( 'This page only sets the title and address. The layout comes from a block template, so content added here will not show on your site.', 'ayecode-connect' );
		} elseif ( $is_part ) {
			$message = __( 'This page is not used with the current theme. The layout comes from a block template part, so changes made here will not show on your site.', 'ayecode-connect' );
		} else {
			$message = __( 'This page is not used with the current theme. The layout comes from a block template, so changes made here will not show on your site.', 'ayecode-connect' );
		}

		// The Site Editor is closed to users who cannot edit the theme, so they get the explanation only.
		$can_edit = current_user_can( 'edit_theme_options' );

		return array(
			'message' => $message,
			'url'     => $can_edit ? Fse::get_edit_url( $template_data['fse_slug'], $template_data['fse_type'] ) : '',
			'label'   => $is_part ? __( 'Edit template part', 'ayecode-connect' ) : __( 'Edit template', 'ayecode-connect' ),
		);
	}

	/**
	 * The post being edited on the post edit screen.
	 *
	 * @return \WP_Post|null
	 */
	private function get_edited_post() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen || 'post' !== $screen->base ) {
			return null;
		}

		$post = get_post();

		return $post && current_user_can( 'edit_post', $post->ID ) ? $post : null;
	}

	/**
	 * Add the notice to the block editor through the core notices store.
	 */
	public function enqueue_block_editor_notice() {
		$post   = $this->get_edited_post();
		$notice = $post ? self::get_notice( $post->ID ) : null;

		if ( ! $notice ) {
			return;
		}

		$options = array(
			'id'            => self::SCRIPT_HANDLE,
			// The page stays inert, so the notice stays too.
			'isDismissible' => false,
		);

		if ( $notice['url'] && $notice['label'] ) {
			$options['actions'] = array(
				array(
					'label' => $notice['label'],
					'url'   => esc_url_raw( $notice['url'] ),
				),
			);
		}

		wp_register_script( self::SCRIPT_HANDLE, false, array( 'wp-data', 'wp-notices', 'wp-dom-ready' ), '1', true );
		wp_enqueue_script( self::SCRIPT_HANDLE );
		wp_add_inline_script(
			self::SCRIPT_HANDLE,
			sprintf(
				'wp.domReady( function() { wp.data.dispatch( "core/notices" ).createNotice( "warning", %s, %s ); } );',
				wp_json_encode( $notice['message'] ),
				wp_json_encode( $options )
			)
		);
	}

	/**
	 * Show the same notice on the classic editor screen.
	 */
	public function render_classic_notice() {
		$post = $this->get_edited_post();

		if ( ! $post || get_current_screen()->is_block_editor() ) {
			return;
		}

		$notice = self::get_notice( $post->ID );

		if ( ! $notice ) {
			return;
		}
		?>
		<div class="notice notice-warning">
			<p>
				<?php echo esc_html( $notice['message'] ); ?>
				<?php if ( $notice['url'] && $notice['label'] ) : ?>
					<a class="button button-secondary" href="<?php echo esc_url( $notice['url'] ); ?>"><?php echo esc_html( $notice['label'] ); ?></a>
				<?php endif; ?>
			</p>
		</div>
		<?php
	}
}
