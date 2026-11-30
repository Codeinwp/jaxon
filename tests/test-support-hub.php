<?php
/**
 * Support Hub metadata test.
 *
 * @package jaxon
 */

class Test_Support_Hub extends WP_UnitTestCase {
	/**
	 * The Support Hub opt-in wires jaxon_support_hub_metadata and returns the
	 * expected is_pro flag and the exact Help-form links, in order.
	 */
	public function test_support_hub_metadata_is_registered_and_complete() {
		new \Jaxon\Admin(); // Registers the filter in its constructor.

		$meta = apply_filters( 'jaxon_support_hub_metadata', array() );

		$this->assertFalse( $meta['is_pro'], 'Jaxon is a free theme with no Pro tier.' );
		$this->assertSame(
			array(
				array(
					'icon' => 'book-alt',
					'text' => 'Documentation',
					'url'  => 'https://docs.themeisle.com/fse-themes/jaxon-fse-theme',
				),
				array(
					'icon' => 'groups',
					'text' => 'Community Forum',
					'url'  => 'https://wordpress.org/support/theme/jaxon/',
				),
			),
			$meta['links']
		);
	}

	/**
	 * The Help button is dropped on the core Dashboard and Themes screens, where the theme fires
	 * themeisle_internal_page for its survey, and kept on any other screen.
	 */
	public function test_support_hub_launcher_is_hidden_on_core_screens() {
		$admin = new \Jaxon\Admin();

		$this->assertSame( 1, has_action( 'admin_print_footer_scripts', array( $admin, 'hide_support_hub_launcher' ) ) );

		foreach ( array( 'dashboard' => false, 'themes' => false, 'edit-post' => true ) as $screen => $kept ) {
			set_current_screen( $screen );
			wp_enqueue_script( 'themeisle-sdk-support-hub', 'https://example.org/support-hub.js', array(), '1', true );

			$admin->hide_support_hub_launcher();

			$this->assertSame( $kept, wp_script_is( 'themeisle-sdk-support-hub', 'enqueued' ), $screen );
			wp_dequeue_script( 'themeisle-sdk-support-hub' );
		}
		set_current_screen( 'front' );
	}
}
