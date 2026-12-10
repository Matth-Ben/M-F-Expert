<?php
/**
 * Hides user accounts from anonymous visitors.
 *
 * WordPress exposes login slugs through the REST API (/wp/v2/users), author archives
 * (?author=1 → /author/<login>/) and oEmbed (author name). The site shows no authors,
 * so all three are closed to visitors; logged-in users (block editor) keep the endpoint.
 *
 * @package WPGutenberg
 */

namespace WPGutenberg\Core;

/**
 * User enumeration protection.
 */
final class Security {

	/**
	 * Hooks into WordPress.
	 */
	public function register(): void {
		add_filter( 'rest_endpoints', array( $this, 'hide_users_endpoints' ) );
		// Priority 1: before redirect_canonical (10), which would reveal the login in its Location header.
		add_action( 'template_redirect', array( $this, 'redirect_author_archives' ), 1 );
		add_filter( 'oembed_response_data', array( $this, 'strip_oembed_author' ) );
	}

	/**
	 * Removes /wp/v2/users routes for visitors who are not logged in.
	 *
	 * @param array<string, mixed> $endpoints REST routes.
	 * @return array<string, mixed>
	 */
	public function hide_users_endpoints( array $endpoints ): array {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( str_starts_with( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}

	/**
	 * Sends author archives (and ?author=N) to the home page.
	 */
	public function redirect_author_archives(): void {
		if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}

	/**
	 * Drops the author name and URL from oEmbed responses.
	 *
	 * @param array<string, mixed> $data oEmbed data.
	 * @return array<string, mixed>
	 */
	public function strip_oembed_author( array $data ): array {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}
}
