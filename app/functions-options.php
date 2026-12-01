<?php
/**
 * Default options
 *
 * @package   Backdrop Custom Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2023. Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://github.com/benlumia007/backdrop-custom-portfolio
 */

/**
 * Returns the portfolio title.
 *
 * @since  1.0.0
 * @access public
 * @return string
 */
function bcp_get_portfolio_title(): string {
	return apply_filters( 'bcp_get_portfolio_title', bcp_get_setting( 'portfolio_title' ) );
}

/**
 * Returns the portfolio description.
 *
 * @since  1.0.0
 * @access public
 * @return string
 */
function bcp_get_portfolio_description(): string {
	return apply_filters( 'bcp_get_portfolio_description', bcp_get_setting( 'portfolio_description' ) );
}

/**
 * Returns the portfolio rewrite base. Used for the project archive and as a prefix for taxonomy,
 * author, and any other slugs.
 *
 * @since  1.0.0
 * @access public
 * @return string
 */
function bcp_get_portfolio_rewrite_base(): string {

	return apply_filters( 'bcp_get_portfolio_rewrite_base', bcp_get_setting( 'portfolio_rewrite_base' ) );
}

/**
 * Returns all plugin settings merged with the defaults.
 *
 * @since  1.1.0
 * @access public
 * @return array
 */
function bcp_get_settings(): array {

	$defaults = bcp_get_default_settings();
	$settings = get_option( 'bcp_settings', $defaults );

	return wp_parse_args( is_array( $settings ) ? $settings : [], $defaults );
}

/**
 * Returns a plugin setting.
 *
 * @since  1.0.0
 * @access public
 * @param  string  $setting
 * @return string
 */
function bcp_get_setting( string $setting ): string {

	$settings = bcp_get_settings();

	return isset( $settings[ $setting ] ) && is_scalar( $settings[ $setting ] ) ? (string) $settings[ $setting ] : '';
}

/**
 * Returns the default settings for the plugin.
 *
 * @since  0.1.0
 * @access public
 * @return array
 */
function bcp_get_default_settings(): array {

	return [
		'portfolio_title'			=> esc_html__( 'Portfolio', 'backdrop-custom-portfolio' ),
		'portfolio_description'		=> '',
		'portfolio_rewrite_base'	=> 'portfolio',
		'portfolio_type' 			=> 'backdrop-portfolio',
		'portfolio_category'		=> 'portfolio-category',
		'portfolio_tag'				=> 'portfolio-tag',
	];
}

/**
 * Slugs that can't be used for the portfolio rewrite base because ClassicPress
 * already uses them.
 *
 * @since  1.1.0
 * @access public
 * @return array
 */
function bcp_get_reserved_slugs(): array {

	return apply_filters( 'bcp_get_reserved_slugs', [
		'post', 'posts', 'page', 'pages', 'category', 'tag', 'author', 'attachment', 'feed',
		'search', 'comments', 'embed', 'wp-admin', 'wp-content', 'wp-includes', 'wp-json'
	] );
}

/**
 * Returns every portfolio post type, keyed by post type name. The first one is
 * always the main portfolio. Use the `bcp/post_types` filter to add more from code.
 *
 * Each entry has `singular`, `plural` and `rewrite` keys.
 *
 * @since  1.1.0
 * @access public
 * @return array
 */
function bcp_get_post_types(): array {

	$main = bcp_get_setting( 'portfolio_type' );
	$base = bcp_get_portfolio_rewrite_slug();

	$types = [
		$main => [
			'singular' => esc_html__( 'Portfolio',  'backdrop-custom-portfolio' ),
			'plural'   => esc_html__( 'Portfolios', 'backdrop-custom-portfolio' ),
			'rewrite'  => $base,
			'main'     => true,
		],
	];

	return apply_filters( 'bcp/post_types', $types );
}
