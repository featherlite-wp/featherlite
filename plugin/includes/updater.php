<?php
/**
 * Updates from GitHub releases, for sites that install Featherlite from
 * GitHub instead of WordPress.org. The WordPress.org packages leave this
 * file out.
 *
 * The theme and the plugin ship the same file; whichever loads first
 * defines the class.
 *
 * Turn it off with: add_filter( 'featherlite_github_updates', '__return_false' );
 *
 * @package FeatherliteBlocks
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Featherlite_GitHub_Updater' ) ) {

	/**
	 * Offers the latest GitHub release as a normal WordPress update.
	 */
	class Featherlite_GitHub_Updater {

		/**
		 * GitHub repository, "owner/name".
		 *
		 * @var string
		 */
		const REPO = 'featherlite-wp/featherlite';

		/**
		 * Settings: type (theme|plugin), slug, basename, version, asset, name.
		 *
		 * @var array
		 */
		private $args;

		/**
		 * Set up the hooks.
		 *
		 * @param array $args Settings.
		 */
		public function __construct( array $args ) {
			$this->args = $args;
			if ( 'plugin' === $args['type'] ) {
				add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'check' ) );
				add_filter( 'plugins_api', array( $this, 'details' ), 20, 3 );
			} else {
				add_filter( 'pre_set_site_transient_update_themes', array( $this, 'check' ) );
			}
			add_action( 'upgrader_process_complete', array( __CLASS__, 'forget' ) );
		}

		/**
		 * The latest release, cached for six hours (one hour after an error).
		 *
		 * @return array|null version, package, url, notes, date.
		 */
		public static function release() {
			$key    = 'featherlite_release';
			$cached = get_site_transient( $key );
			if ( is_array( $cached ) ) {
				return empty( $cached['version'] ) ? null : $cached;
			}
			$response = wp_remote_get(
				'https://api.github.com/repos/' . self::REPO . '/releases/latest',
				array(
					'timeout' => 10,
					'headers' => array(
						'Accept'     => 'application/vnd.github+json',
						'User-Agent' => 'Featherlite-Updater',
					),
				)
			);
			$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
			if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) || empty( $data['tag_name'] ) ) {
				set_site_transient( $key, array(), HOUR_IN_SECONDS );
				return null;
			}
			$assets = array();
			foreach ( (array) ( $data['assets'] ?? array() ) as $asset ) {
				if ( ! empty( $asset['name'] ) && ! empty( $asset['browser_download_url'] ) ) {
					$assets[ $asset['name'] ] = $asset['browser_download_url'];
				}
			}
			$release = array(
				'version' => ltrim( (string) $data['tag_name'], 'vV' ),
				'assets'  => $assets,
				'url'     => (string) ( $data['html_url'] ?? '' ),
				'notes'   => (string) ( $data['body'] ?? '' ),
				'date'    => (string) ( $data['published_at'] ?? '' ),
			);
			set_site_transient( $key, $release, 6 * HOUR_IN_SECONDS );
			return $release;
		}

		/**
		 * Forget the cached release after an update.
		 */
		public static function forget() {
			delete_site_transient( 'featherlite_release' );
		}

		/**
		 * Add the update (or "no update", which enables the auto-update
		 * toggle) to WordPress's update list.
		 *
		 * @param object $transient Update transient.
		 * @return object
		 */
		public function check( $transient ) {
			if ( ! is_object( $transient ) || empty( $transient->checked ) || ! apply_filters( 'featherlite_github_updates', true ) ) {
				return $transient;
			}
			$release = self::release();
			if ( ! $release || empty( $release['assets'][ $this->args['asset'] ] ) ) {
				return $transient;
			}
			$newer = version_compare( $release['version'], $this->args['version'], '>' );
			$item  = array(
				'new_version' => $newer ? $release['version'] : $this->args['version'],
				'url'         => $release['url'],
				'package'     => $newer ? $release['assets'][ $this->args['asset'] ] : '',
			);
			if ( 'plugin' === $this->args['type'] ) {
				$item = (object) array_merge(
					$item,
					array(
						'id'     => 'github.com/' . self::REPO . '/' . $this->args['slug'],
						'slug'   => $this->args['slug'],
						'plugin' => $this->args['basename'],
					)
				);
				$key  = $this->args['basename'];
			} else {
				$item['theme'] = $this->args['slug'];
				$key           = $this->args['slug'];
			}
			if ( $newer ) {
				$transient->response[ $key ] = $item;
			} else {
				$transient->no_update[ $key ] = $item;
			}
			return $transient;
		}

		/**
		 * The "View details" popup for the plugin.
		 *
		 * @param false|object $result Result.
		 * @param string       $action API action.
		 * @param object       $args   Request.
		 * @return false|object
		 */
		public function details( $result, $action, $args ) {
			if ( 'plugin_information' !== $action || ( $args->slug ?? '' ) !== $this->args['slug'] ) {
				return $result;
			}
			$release = self::release();
			if ( ! $release ) {
				return $result;
			}
			return (object) array(
				'name'          => $this->args['name'],
				'slug'          => $this->args['slug'],
				'version'       => $release['version'],
				'author'        => '<a href="https://github.com/featherlite-wp">Featherlite contributors</a>',
				'homepage'      => 'https://github.com/' . self::REPO,
				'last_updated'  => $release['date'],
				'download_link' => $release['assets'][ $this->args['asset'] ] ?? '',
				'sections'      => array(
					'changelog' => wpautop( esc_html( $release['notes'] ) ),
				),
			);
		}
	}
}
