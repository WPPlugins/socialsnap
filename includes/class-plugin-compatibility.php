<?php
/**
 * Handles compatibiliy with other plugins.
 *
 * @package    Social Snap
 * @author     Social Snap
 * @since      1.0.0
 * @license    GPL-2.0+
 * @copyright  Copyright (c) 2018, Social Snap LLC
*/
class SocialSnap_Plugin_Compatibility {
	
	/**
	 * Primary class constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {

		// Check if Floating Social Bar is installed.
		if ( class_exists( 'floating_social_bar' ) ) {

			// Add admin notice.
			add_action( 'admin_notices', array( $this, 'fsb_notice' ) );

			// Filter default settings from Floating Social Bar.
			add_filter( 'socialsnap_default_settings', array( $this, 'fsb_settings' ), 10, 1 );

			// Remove Floating Social Bar shortcode.
			add_action( 'init', array( $this, 'remove_fsb_shortcode' ), 999 );

			// Remove Floating Social Bar hooks.
			add_action( 'init', array( $this, 'remove_fsb_hooks' ) );
		}
	}

	/**
	 * Populates Social Snap default settings from Floating Social Bar settings.
	 *
	 * @since 1.0.0
	 */
	public function fsb_settings( $settings ) {

		$fsb_options = get_option( 'fsb_global_option' );

		// Get default social networks.
		$default = array();

		if ( isset( $fsb_options['services'] ) && is_array( $fsb_options['services'] ) && ! empty( $fsb_options['services' ] ) ) {
			foreach ( $fsb_options['services'] as $network => $network_settings ) {
				if ( $network_settings['on'] ) {

					if ( 'google' == $network ) {
						$network = 'googleplus';
					}

					$default[ $network ] = array( 
						'text' 					=> socialsnap_get_network_name( $network ),
						'desktop_visibility' 	=> 'on',
						'mobile_visibility' 	=> 'on',
					);
					$default['order'] .= $network . ',';
				}
			}
			$default['order'] = trim( $default['order'], ',' );

			$settings['ss_social_share_networks'] = $default;
		}

		// Get default post types.
		$default_post_types = array();

		if ( isset( $fsb_options['show_on'] ) && is_array( $fsb_options['show_on'] ) && ! empty( $fsb_options['show_on' ] ) ) {
			foreach ( $fsb_options['show_on'] as $key => $value ) {
				
				if ( $value != 'media' ) {
					$default_post_types[ $value ] = 'on';
				} else {
					$settings['ss_ss_on_media_enabled'] = true;
				}
			}
			
			$settings['ss_ss_inline_content_post_types'] = $default_post_types;
		}

		// Get Twitter username.
		if ( isset( $fsb_options['twitter'] ) && $fsb_options['twitter'] ) {
			$settings['ss_twitter_username'] = $fsb_options['twitter'];
		}

		// Get share label.
		if ( isset( $fsb_options['label'] ) && $fsb_options['label'] ) {
			$settings['ss_ss_inline_content_share_label'] = $fsb_options['label'];
		}

		// Return the filtered default settings.
		return $settings;
	}

	/**
	 * Remove Floating Social Bar shortcode and replace it with our own.
	 * 
	 */
	public function remove_fsb_shortcode() {
		remove_shortcode( 'fsb-social-bar' );
	}

	/**
	 * Remove Floating Social Bar hooks.
	 * 
	 */
	public function remove_fsb_hooks() {
		$fsb = floating_social_bar::get_instance();
		remove_action( 'pre_get_posts', array( $fsb, 'maybe_do_social_bar' ), 10 );
	}

	/**
	 * Display Floating Social Bar compatibility notice.
	 * 
	 */
	public function fsb_notice() {

		$plugin_file = 'floating-social-bar/floating-social-bar.php';

		$deactivate_url = admin_url() . wp_nonce_url( 'plugins.php?action=deactivate&amp;plugin=floating-social-bar%2Ffloating-social-bar.php&amp;plugin_status=all&amp;paged=1&amp;s', 'deactivate-plugin_' . $plugin_file );

		echo '<div class="notice notice-info is-dismissible"><p>' . sprintf( __( '<strong>Social Snap</strong> plugin is the official replacement for Floating Social Bar plugin. Please %1$sdeactivate Floating Social Bar%2$s plugin. No worries, your settings are saved in Social Snap settings.', 'socialsnap' ), '<a href="'. $deactivate_url .'">', '</a>' ) . '</p></div>';
		
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}
	}

}
new SocialSnap_Plugin_Compatibility;