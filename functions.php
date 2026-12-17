<?php
/**
 * Shaili functions and definitions.
 *
 * @package Shaili
 */

if ( ! function_exists( 'shaili_setup' ) ) :
	/**
	 * Sets up theme defaults.
	 *
	 * Block themes get most theme supports automatically, so only the
	 * stylesheets for the editor and the sidebar menu location are added
	 * here. A classic menu assigned to that location fills the sidebar
	 * until a menu is made in the Site Editor, and WordPress maps the
	 * previous theme's main menu to it on theme switch.
	 */
	function shaili_setup() {
		add_editor_style( array( 'assets/css/theme.css', 'assets/css/editor.css' ) );

		register_nav_menus(
			array(
				'primary' => __( 'Sidebar menu', 'shaili' ),
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'shaili_setup' );

if ( ! function_exists( 'shaili_navigation_fallback' ) ) :
	/**
	 * Lets the sidebar menu fall back to the site's pages.
	 *
	 * With no menu made in the Site Editor, WordPress copies a classic menu
	 * into the Navigation block: the one in the primary location, or else
	 * the most recently created one, which may be any leftover menu. This
	 * copies a classic menu only when one is assigned to the Sidebar menu
	 * location; otherwise the block lists the site's pages.
	 *
	 * @param bool $should_create Whether WordPress may create a fallback menu.
	 * @return bool
	 */
	function shaili_navigation_fallback( $should_create ) {
		return $should_create && has_nav_menu( 'primary' );
	}
endif;
add_filter( 'wp_navigation_should_create_fallback', 'shaili_navigation_fallback' );

if ( ! function_exists( 'shaili_enqueue_assets' ) ) :
	/**
	 * Enqueues the theme styles and the colour mode script on the front end.
	 */
	function shaili_enqueue_assets() {
		$version = wp_get_theme()->get( 'Version' );

		wp_enqueue_style(
			'shaili-style',
			get_template_directory_uri() . '/assets/css/theme.css',
			array(),
			$version
		);

		wp_enqueue_style(
			'shaili-dark',
			get_template_directory_uri() . '/assets/css/dark.css',
			array( 'shaili-style' ),
			$version
		);

		wp_enqueue_script(
			'shaili-theme',
			get_template_directory_uri() . '/assets/js/theme.js',
			array(),
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_localize_script(
			'shaili-theme',
			'shailiToggle',
			array(
				'name'  => __( 'Dark mode', 'shaili' ),
				'dark'  => __( 'Switch to dark mode', 'shaili' ),
				'light' => __( 'Switch to light mode', 'shaili' ),
			)
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'shaili_enqueue_assets' );

if ( ! function_exists( 'shaili_color_mode_head_script' ) ) :
	/**
	 * Applies the visitor's saved colour mode before the page paints, so a
	 * dark-mode visitor never sees a flash of the light palette.
	 */
	function shaili_color_mode_head_script() {
		$script = "(function(){var d=document.documentElement;d.classList.add('shaili-js');try{var t=localStorage.getItem('shaili-theme');if(t==='dark'||t==='light'){d.setAttribute('data-theme',t);}}catch(e){}})();";
		wp_print_inline_script_tag( $script );
	}
endif;
add_action( 'wp_head', 'shaili_color_mode_head_script', 1 );

if ( ! function_exists( 'shaili_register_block_styles' ) ) :
	/**
	 * Registers the theme's block style variations. Their CSS is in
	 * assets/css/theme.css.
	 */
	function shaili_register_block_styles() {
		$styles = array(
			'core/paragraph'    => array(
				'shaili-eyebrow' => _x( 'Eyebrow', 'Block style', 'shaili' ),
				'shaili-pill'    => _x( 'Pill', 'Block style', 'shaili' ),
				'shaili-badge'   => _x( 'Badge', 'Block style', 'shaili' ),
			),
			'core/group'        => array(
				'shaili-card' => _x( 'Card', 'Block style', 'shaili' ),
				'shaili-rows' => _x( 'Rows', 'Block style', 'shaili' ),
			),
			'core/list'         => array(
				'shaili-dash' => _x( 'Dash', 'Block style', 'shaili' ),
			),
			'core/separator'    => array(
				'shaili-dashed' => _x( 'Dashed', 'Block style', 'shaili' ),
			),
			'core/social-links' => array(
				'shaili-boxed' => _x( 'Boxed', 'Block style', 'shaili' ),
			),
		);

		foreach ( $styles as $block => $variations ) {
			foreach ( $variations as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'shaili_register_block_styles' );

if ( ! function_exists( 'shaili_register_pattern_categories' ) ) :
	/**
	 * Registers the block pattern categories used by the theme's patterns.
	 */
	function shaili_register_pattern_categories() {
		register_block_pattern_category(
			'shaili-sections',
			array(
				'label'       => _x( 'Shaili: Sections', 'Block pattern category', 'shaili' ),
				'description' => __( 'Hero, services, outcomes, talks, posts and call-to-action sections.', 'shaili' ),
			)
		);

		register_block_pattern_category(
			'shaili-pages',
			array(
				'label'       => _x( 'Shaili: Pages', 'Block pattern category', 'shaili' ),
				'description' => __( 'Complete pages: home, work, speaking and now.', 'shaili' ),
			)
		);

		register_block_pattern_category(
			'shaili-sidebar',
			array(
				'label'       => _x( 'Shaili: Sidebar', 'Block pattern category', 'shaili' ),
				'description' => __( 'Small blocks for the sidebar, such as an availability card.', 'shaili' ),
			)
		);
	}
endif;
add_action( 'init', 'shaili_register_pattern_categories' );

if ( ! function_exists( 'shaili_mark_current_post' ) ) :
	/**
	 * Marks the post being read in the reader pane's post list.
	 *
	 * A Post Title whose post is the single post being viewed gets a class,
	 * and its link gets aria-current, so the reader pane's list can
	 * highlight it. The main title has no link and the class is unstyled
	 * outside the list, so marking it too is harmless.
	 *
	 * @param string   $block_content The rendered Post Title block.
	 * @param array    $block         The parsed block (unused).
	 * @param WP_Block $instance      The block instance.
	 * @return string
	 */
	function shaili_mark_current_post( $block_content, $block, $instance ) {
		if ( ! is_singular() ) {
			return $block_content;
		}

		if ( (int) ( $instance->context['postId'] ?? 0 ) !== get_queried_object_id() ) {
			return $block_content;
		}

		$processor = new WP_HTML_Tag_Processor( $block_content );

		if ( $processor->next_tag() ) {
			$processor->add_class( 'is-current-post' );
		}

		if ( $processor->next_tag( 'a' ) ) {
			$processor->set_attribute( 'aria-current', 'page' );
		}

		return $processor->get_updated_html();
	}
endif;
add_filter( 'render_block_core/post-title', 'shaili_mark_current_post', 10, 3 );

if ( ! function_exists( 'shaili_post_page_links' ) ) :
	/**
	 * Adds page links below a post split with page breaks.
	 *
	 * Block themes have no Page Links block, so a post split with the
	 * Page Break block (<!--nextpage-->) would show page 1 only. The links
	 * are added to the main post's content on single posts and pages.
	 *
	 * @param string   $block_content The rendered Post Content block.
	 * @param array    $block         The parsed block (unused).
	 * @param WP_Block $instance      The block instance.
	 * @return string
	 */
	function shaili_post_page_links( $block_content, $block, $instance ) {
		if ( ! is_singular() ) {
			return $block_content;
		}

		if ( (int) ( $instance->context['postId'] ?? 0 ) !== get_queried_object_id() ) {
			return $block_content;
		}

		$links = wp_link_pages(
			array(
				'before'      => '<nav class="shaili-page-links" aria-label="' . esc_attr__( 'Post pages', 'shaili' ) . '"><span class="shaili-page-links__label">' . esc_html__( 'Pages:', 'shaili' ) . '</span>',
				'after'       => '</nav>',
				'link_before' => '',
				'link_after'  => '',
				'echo'        => 0,
			)
		);

		return $block_content . $links;
	}
endif;
add_filter( 'render_block_core/post-content', 'shaili_post_page_links', 10, 3 );
