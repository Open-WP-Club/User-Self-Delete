<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * This drops the deletion log and the archive of deleted accounts. Orders and posts are not touched.
 *
 * @package User_Self_Delete
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function user_self_delete_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'user_self_delete_keep_data' ) ) {
		return;
	}

	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}user_self_delete_log" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}user_self_delete_archive" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'user_self_delete_' ) . '%' ) );
	delete_transient( 'user_self_delete_activated' );
	wp_clear_scheduled_hook( 'user_self_delete_cleanup' );

	delete_option( 'user_self_delete_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $user_self_delete_site_id ) {
		switch_to_blog( $user_self_delete_site_id );
		user_self_delete_uninstall_site();
		restore_current_blog();
	}
} else {
	user_self_delete_uninstall_site();
}
