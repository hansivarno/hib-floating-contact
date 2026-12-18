<?php
/**
 * Remove settings on deletion only when the administrator opted in.
 *
 * @package HIB_Essentials
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
if ( ! empty( get_option( 'hib_floating_contact_options_preferences', array() )['purge'] ) ) {
	delete_option( 'hib_floating_contact_options_site_share' );
	delete_option( 'hib_floating_contact_options' );
	delete_option( 'hib_floating_contact_options_preferences' );
	if ( 'hib-last-updated' === 'hib-floating-contact' ) {
		delete_post_meta_by_key( '_hibe_last_updated_at' );
	}
}
