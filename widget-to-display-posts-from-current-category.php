<?php
// phpcs:disable Squiz.Commenting.FileComment.WrongStyle

/*
Plugin Name: Widget to Display Posts from Current Category
Description: This plugin allows you to display posts from the current category in the sidebar
Version: 0.3
Author: Alex Kadyrov
Author URI: https://alexkadyrov.com
Text Domain: widget-to-show-posts-in-current-category
License: MIT
License URI: https://github.com/gruz0/widget-to-display-posts-from-current-category/blob/master/LICENSE
*/

// phpcs:enable Squiz.Commenting.FileComment.WrongStyle

defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

function gruz0_subcategories_load_widget() {
	register_widget( 'Display_Posts_From_Current_Category' );
}

add_action( 'widgets_init', 'gruz0_subcategories_load_widget' );

class Display_Posts_From_Current_Category extends WP_Widget {
	const POSTS_PER_PAGE    = 10;
	const POST_TITLE_LENGTH = 30;
	const POST_ORDER        = 'oldest';

	public function __construct() {
		parent::__construct(
			'gruz0_posts_in_current_widget',
			__( 'Current Category Posts', 'widget-to-show-posts-in-current-category' ),
			array( 'description' => __( 'Display posts from the current category', 'widget-to-show-posts-in-current-category' ) )
		);
	}

	public function widget( $args, $instance ) {
		if ( ! is_category() && ! is_single() ) {
			return;
		}

		$instance = wp_parse_args( $instance, self::get_defaults() );

		if ( is_category() ) {
			$title         = $instance['category_title'];
			$subcategories = array();
			$cat           = get_query_var( 'cat' );
			$categories    = get_categories( 'child_of=' . $cat );

			if ( $categories ) {
				foreach ( $categories as $category ) {
					$subcategories[] = $category->term_id;
				}
			}

			$categories = array_unique( $subcategories );
			$categories = $categories ? implode( ',', $categories ) : $cat;
		} else {
			$title = apply_filters( 'widget_single_title', $instance['single_title'] );

			// In a single post, display the defined category.
			global $post;
			$categories = implode( ',', wp_get_post_categories( $post->ID ) );
		}

		// WordPress escapes the title in this filter.
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		// @todo: Display posts randomly
		$the_query = new WP_Query(
			array(
				'cat'            => $categories,
				'orderby'        => 'title' === $instance['post_order'] ? 'title' : 'date',
				'order'          => 'newest' === $instance['post_order'] ? 'DESC' : 'ASC',
				'posts_per_page' => $instance['posts_per_page'],
			)
		);

		if ( $the_query->have_posts() ) {
			// The theme provides the before and after markup, so it is printed as is.
			// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
			echo $args['before_widget'];

			if ( ! empty( $title ) ) {
				echo $args['before_title'] . wp_kses_post( $title ) . $args['after_title'];
			}
			// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped

			echo '<ul class="category-posts">';

			// @todo: Add some style capability
			while ( $the_query->have_posts() ) {
				$the_query->the_post();

				// Cut plain text, so a tag or an HTML entity is never cut in half.
				$plain_title = html_entity_decode( wp_strip_all_tags( get_the_title() ), ENT_QUOTES, 'UTF-8' );
				$short_title = ( mb_strlen( $plain_title ) > $instance['length'] )
					? esc_html( self::trim_text( mb_substr( $plain_title, 0, $instance['length'] ) ) ) . '...'
					: get_the_title();

				echo '<li><a href="' . esc_url( get_permalink() ) . '" title="' . esc_attr( $plain_title ) . '">' . wp_kses_post( $short_title ) . '</a></li>';
			}

			// Give the page its own post back.
			wp_reset_postdata();

			echo '</ul>';
			echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * Settings of a widget that has not been saved yet
	 */
	private static function get_defaults() {
		return array(
			'category_title' => __( 'From the same category', 'widget-to-show-posts-in-current-category' ),
			'single_title'   => __( 'More posts from this section', 'widget-to-show-posts-in-current-category' ),
			'posts_per_page' => self::POSTS_PER_PAGE,
			'length'         => self::POST_TITLE_LENGTH,
			'post_order'     => self::POST_ORDER,
		);
	}

	/**
	 * Trim whitespace, including multibyte spaces
	 */
	private static function trim_text( $text ) {
		return preg_replace( '/(^\s+)|(\s+$)/us', '', $text );
	}

	/**
	 * Widget Settings Form
	 */
	public function form( $instance ) {
		$instance = wp_parse_args( $instance, self::get_defaults() );

		$this->render_field( 'category_title', __( 'Category page widget title', 'widget-to-show-posts-in-current-category' ), $instance['category_title'] );
		$this->render_field( 'single_title', __( 'Single post widget title', 'widget-to-show-posts-in-current-category' ), $instance['single_title'] );
		$this->render_field( 'posts_per_page', __( 'Number of posts to display', 'widget-to-show-posts-in-current-category' ), absint( $instance['posts_per_page'] ), 2 );
		$this->render_field( 'length', __( 'Post title length', 'widget-to-show-posts-in-current-category' ), absint( $instance['length'] ), 3 );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'post_order' ) ); ?>"><?php esc_html_e( 'Post order', 'widget-to-show-posts-in-current-category' ); ?>:</label>
			<select
				class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'post_order' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'post_order' ) ); ?>">
				<option value="oldest" <?php selected( $instance['post_order'], 'oldest' ); ?>><?php esc_html_e( 'Oldest first', 'widget-to-show-posts-in-current-category' ); ?></option>
				<option value="newest" <?php selected( $instance['post_order'], 'newest' ); ?>><?php esc_html_e( 'Newest first', 'widget-to-show-posts-in-current-category' ); ?></option>
				<option value="title" <?php selected( $instance['post_order'], 'title' ); ?>><?php esc_html_e( 'By title', 'widget-to-show-posts-in-current-category' ); ?></option>
			</select>
		</p>
		<?php
	}

	/**
	 * Text field of the settings form
	 */
	private function render_field( $name, $label, $value, $maxlength = 0 ) {
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( $name ) ); ?>"><?php echo esc_html( $label ); ?>:</label>
			<input
				class="widefat" id="<?php echo esc_attr( $this->get_field_id( $name ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( $name ) ); ?>" type="text"
				value="<?php echo esc_attr( $value ); ?>"<?php echo $maxlength ? ' maxlength="' . absint( $maxlength ) . '"' : ''; ?> />
		</p>
		<?php
	}

	/**
	 * Save or Update old instances with new one
	 */
	public function update( $new_instance, $old_instance ) {
		$new_instance               = wp_parse_args(
			$new_instance,
			array(
				'category_title' => '',
				'single_title'   => '',
				'post_order'     => self::POST_ORDER,
			)
		);
		$instance                   = array();
		$instance['category_title'] = wp_strip_all_tags( self::trim_text( $new_instance['category_title'] ) );
		$instance['single_title']   = wp_strip_all_tags( self::trim_text( $new_instance['single_title'] ) );

		$posts_per_page             = isset( $new_instance['posts_per_page'] ) ? absint( $new_instance['posts_per_page'] ) : 0;
		$length                     = isset( $new_instance['length'] ) ? absint( $new_instance['length'] ) : 0;
		$instance['posts_per_page'] = $posts_per_page ? $posts_per_page : self::POSTS_PER_PAGE;
		$instance['length']         = $length ? $length : self::POST_TITLE_LENGTH;
		$instance['post_order']     = in_array( $new_instance['post_order'], array( 'oldest', 'newest', 'title' ), true ) ? $new_instance['post_order'] : self::POST_ORDER;

		return $instance;
	}
}
