<?php
/**
 * Menu walker that outputs Bootstrap 5 navbar markup (one dropdown level).
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bootstrap 5 navbar walker.
 */
class Shipa_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Start a submenu.
	 *
	 * @param string   $output Output HTML.
	 * @param int      $depth  Depth of the menu.
	 * @param stdClass $args   wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="dropdown-menu">';
	}

	/**
	 * End a submenu.
	 *
	 * @param string   $output Output HTML.
	 * @param int      $depth  Depth of the menu.
	 * @param stdClass $args   wp_nav_menu() arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Start a menu item.
	 *
	 * @param string   $output            Output HTML.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth of the item.
	 * @param stdClass $args              wp_nav_menu() arguments.
	 * @param int      $current_object_id Current item ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item         = $data_object;
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_current   = (bool) array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current_page_item' ), $classes );

		$li_classes = array( 'menu-item-' . $item->ID );
		if ( 0 === $depth ) {
			$li_classes[] = 'nav-item';
			if ( $has_children ) {
				$li_classes[] = 'dropdown';
			}
		}
		$li_classes = array_merge( $li_classes, array_diff( $classes, array( 'menu-item', 'menu-item-has-children' ) ) );
		$li_classes = apply_filters( 'nav_menu_css_class', array_filter( $li_classes ), $item, $args, $depth );

		$output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

		$atts = array(
			'href'   => ! empty( $item->url ) ? $item->url : '',
			'target' => ! empty( $item->target ) ? $item->target : '',
			'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
			'title'  => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'class'  => 0 === $depth ? 'nav-link' : 'dropdown-item',
		);
		if ( '_blank' === $atts['target'] && '' === $atts['rel'] ) {
			$atts['rel'] = 'noopener';
		}
		if ( $is_current ) {
			$atts['class']       .= ' active';
			$atts['aria-current'] = in_array( 'current-menu-item', $classes, true ) ? 'page' : '';
		}
		if ( 0 === $depth && $has_children ) {
			$atts['class']         .= ' dropdown-toggle';
			$atts['role']           = 'button';
			$atts['data-bs-toggle'] = 'dropdown';
			$atts['aria-expanded']  = 'false';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $name => $value ) {
			if ( '' === $value || null === $value ) {
				continue;
			}
			$value       = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
			$attributes .= ' ' . $name . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$item_output  = isset( $args->before ) ? $args->before : '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= ( isset( $args->link_before ) ? $args->link_before : '' ) . $title . ( isset( $args->link_after ) ? $args->link_after : '' );
		$item_output .= '</a>';
		$item_output .= isset( $args->after ) ? $args->after : '';

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}
