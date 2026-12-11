<?php
/**
 * KP TEMA 6 - Aero-Prism 3D Spatial Campus Theme Functions
 *
 * @package SMAN_1_Namakota
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SMAN1_THEME_VERSION', '2.0.0' );

require_once get_template_directory() . '/inc/template-helpers.php';

/**
 * Theme setup and WordPress feature support.
 */
function sman1_namakota_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 120,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'sman1-namakota' ),
	) );
}
add_action( 'after_setup_theme', 'sman1_namakota_setup' );

/**
 * Enqueue fonts, styles, and scripts.
 */
function sman1_namakota_scripts() {
	wp_enqueue_style(
		'sman1-google-fonts',
		'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	wp_enqueue_style(
		'sman1-namakota-style',
		get_stylesheet_uri(),
		array( 'sman1-google-fonts' ),
		SMAN1_THEME_VERSION
	);

	wp_enqueue_script(
		'sman1-namakota-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		SMAN1_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sman1_namakota_scripts' );

/**
 * Automatically register all 27 internal pages and assign templates.
 */
function sman1_namakota_create_pages() {
	$pages = array(
		'profil'           => array( 'title' => 'Profil Sekolah', 'template' => 'page-profil.php' ),
		'identitas'        => array( 'title' => 'Identitas Sekolah', 'template' => 'page-identitas.php' ),
		'visi-misi'        => array( 'title' => 'Visi & Misi', 'template' => 'page-visi-misi.php' ),
		'sejarah'          => array( 'title' => 'Sejarah Singkat', 'template' => 'page-sejarah.php' ),
		'struktur'         => array( 'title' => 'Struktur Organisasi', 'template' => 'page-struktur.php' ),
		'staf-pengajar'    => array( 'title' => 'Staf Pengajar', 'template' => 'page-staf.php' ),
		'staf-tendik'      => array( 'title' => 'Staf Tenaga Kependidikan', 'template' => 'page-staf-tendik.php' ),
		'kurikulum'        => array( 'title' => 'Wakasek Kurikulum', 'template' => 'page-kurikulum.php' ),
		'kesiswaan'        => array( 'title' => 'Wakasek Kesiswaan', 'template' => 'page-kesiswaan.php' ),
		'humas'            => array( 'title' => 'Wakasek Humas', 'template' => 'page-humas.php' ),
		'sarpras'          => array( 'title' => 'Wakasek Sarpras', 'template' => 'page-sarpras.php' ),
		'walikelas'        => array( 'title' => 'Direktori Wali Kelas', 'template' => 'page-walikelas.php' ),
		'bk'               => array( 'title' => 'Bimbingan Konseling', 'template' => 'page-bk.php' ),
		'agenda'           => array( 'title' => 'Agenda & Kalender Akademik', 'template' => 'page-agenda.php' ),
		'berita'           => array( 'title' => 'Berita, Artikel & Informasi', 'template' => 'page-berita.php' ),
		'berita-detail'    => array( 'title' => 'Detail Berita', 'template' => 'page-berita-detail.php' ),
		'fasilitas'        => array( 'title' => 'Fasilitas Kampus', 'template' => 'page-fasilitas.php' ),
		'fasilitas-detail' => array( 'title' => 'Detail Fasilitas', 'template' => 'page-fasilitas-detail.php' ),
		'ekskul'           => array( 'title' => 'Ekstrakurikuler', 'template' => 'page-ekskul.php' ),
		'prestasi'         => array( 'title' => 'Prestasi Siswa & Sekolah', 'template' => 'page-prestasi.php' ),
		'alumni'           => array( 'title' => 'Direktori Alumni', 'template' => 'page-alumni.php' ),
		'galeri'           => array( 'title' => 'Galeri Foto Sekolah', 'template' => 'page-galeri.php' ),
		'dokumen'          => array( 'title' => 'Dokumen Resmi Unduhan', 'template' => 'page-dokumen.php' ),
		'kelulusan'        => array( 'title' => 'Cek Status Kelulusan NISN', 'template' => 'page-kelulusan.php' ),
		'ppdb'             => array( 'title' => 'PPDB Online 2026/2027', 'template' => 'page-ppdb.php' ),
		'masukan-saran'    => array( 'title' => 'Masukan & Saran', 'template' => 'page-masukan-saran.php' ),
		'kontak'           => array( 'title' => 'Kontak & Peta Lokasi', 'template' => 'page-kontak.php' ),
	);

	foreach ( $pages as $slug => $page_data ) {
		$existing = get_page_by_path( $slug );
		if ( ! isset( $existing->ID ) ) {
			$page_id = wp_insert_post( array(
				'post_type'   => 'page',
				'post_title'  => $page_data['title'],
				'post_name'   => $slug,
				'post_status' => 'publish',
				'post_author' => 1,
			) );
			if ( $page_id && ! is_wp_error( $page_id ) ) {
				update_post_meta( $page_id, '_wp_page_template', $page_data['template'] );
			}
		} else {
			update_post_meta( $existing->ID, '_wp_page_template', $page_data['template'] );
		}
	}
}
add_action( 'after_switch_theme', 'sman1_namakota_create_pages' );
add_action( 'init', 'sman1_namakota_create_pages' );
