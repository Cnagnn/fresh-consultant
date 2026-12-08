<?php
/**
 * Customizer settings for contact and footer information.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function fc_customize_register( $wp_customize ) {
	$defaults = fc_defaults();

	$wp_customize->add_section(
		'fc_contact',
		array(
			'title'       => __( 'Fresh Consultant — Kontak & Footer', 'fresh-consultant' ),
			'priority'    => 30,
			'description' => __( 'Informasi ini tampil di footer, halaman kontak, dan tombol hubungi kami.', 'fresh-consultant' ),
		)
	);

	$text_settings = array(
		'company_name'    => array( 'label' => __( 'Nama Perusahaan', 'fresh-consultant' ), 'default' => $defaults['company_name'] ),
		'company_tagline' => array( 'label' => __( 'Tagline', 'fresh-consultant' ), 'default' => $defaults['company_tagline'] ),
		'phone'           => array( 'label' => __( 'Nomor Telepon (tampilan)', 'fresh-consultant' ), 'default' => $defaults['phone'] ),
		'phone_link'      => array( 'label' => __( 'Nomor Telepon (tautan)', 'fresh-consultant' ), 'default' => $defaults['phone_link'] ),
		'email'           => array( 'label' => __( 'Email', 'fresh-consultant' ), 'default' => $defaults['email'] ),
	);

	foreach ( $text_settings as $key => $setting ) {
		$wp_customize->add_setting(
			'fc_' . $key,
			array(
				'default'           => $setting['default'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'fc_' . $key,
			array(
				'label'   => $setting['label'],
				'section' => 'fc_contact',
				'type'    => 'text',
			)
		);
	}

	$wp_customize->add_setting(
		'fc_address',
		array(
			'default'           => $defaults['address'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'fc_address',
		array(
			'label'   => __( 'Alamat', 'fresh-consultant' ),
			'section' => 'fc_contact',
			'type'    => 'textarea',
		)
	);

	$socials = array(
		'linkedin'  => 'LinkedIn',
		'instagram' => 'Instagram',
		'facebook'  => 'Facebook',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
	);

	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			'fc_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'fc_' . $key,
			array(
				/* translators: %s: social network name. */
				'label'   => sprintf( __( 'URL %s', 'fresh-consultant' ), $label ),
				'section' => 'fc_contact',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_setting(
		'fc_registration_page',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'fc_registration_page',
		array(
			'label'       => __( 'Halaman Pendaftaran', 'fresh-consultant' ),
			'description' => __( 'Pilih halaman yang memakai template "Pendaftaran Pelatihan".', 'fresh-consultant' ),
			'section'     => 'fc_contact',
			'type'        => 'dropdown-pages',
		)
	);
}
add_action( 'customize_register', 'fc_customize_register' );
