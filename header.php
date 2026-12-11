<?php
/**
 * Site Header — Tema 06 Aero-Prism 3D Spatial Campus (Desktop + Mobile App Header & Drawer)
 *
 * @package SMAN_1_Namakota
 */

$current_slug = sman1_current_slug();
$active_top   = sman1_active_top_nav( $current_slug );
$sub_groups   = sman1_subnav_groups();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Portal Resmi SMA Negeri 1 Namakota — Informasi Akademik, Profil, Berita, Galeri, Kelulusan NISN & PPDB 2026/2027.">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ws-theme-3d' ); ?>>
<?php wp_body_open(); ?>

<!-- 1. TOP UTILITY BAR (Desktop) -->
<div class="ws-topbar">
	<div class="ws-container ws-topbar-inner">
		<span>07&deg;15&prime;S 112&deg;45&prime;E &middot; DIGITAL TWIN PORTAL &middot; NPSN 20219304 &middot; AKREDITASI A</span>
		<span>(021) 1234-5678 &middot; admin@namasekolah.sch.id &middot; Senin&ndash;Jumat 07.00&ndash;15.00</span>
	</div>
</div>

<!-- 2. STICKY MAIN HEADER -->
<header class="ws-header" id="ws-header">
	<div class="ws-container ws-header-inner">
		<a href="<?php echo sman1_url( '/' ); ?>" class="ws-brand" aria-label="Beranda SMA Negeri 1 Namakota">
			<span class="ws-brand-badge">
				<img src="<?php echo sman1_asset( 'icons/frame0.svg' ); ?>" alt="" width="20" height="20">
			</span>
			<span>
				<span class="ws-brand-name">SMAN 1 NAMAKOTA</span>
				<span class="ws-brand-sub">Aero-Prism 3D Spatial Campus</span>
			</span>
		</a>

		<!-- Desktop Primary Navigation (Professional IA — zero child detail items) -->
		<nav class="ws-nav" aria-label="Navigasi Utama">
			<div class="ws-nav-item">
				<a href="<?php echo sman1_url( '/' ); ?>" class="ws-nav-link<?php echo $active_top === 'beranda' ? ' is-active' : ''; ?>">Beranda</a>
			</div>

			<div class="ws-nav-item" data-dropdown>
				<button type="button" class="ws-nav-link<?php echo $active_top === 'profil' ? ' is-active-pill' : ''; ?>" aria-expanded="false" aria-haspopup="true">
					<span>Profil Kami</span>
					<span class="ws-icon-slot ws-nav-chev"><img src="<?php echo sman1_asset( 'icons/frame1.svg' ); ?>" alt="" width="12" height="12"></span>
				</button>
				<div class="ws-dropdown" role="menu">
					<?php foreach ( $sub_groups['profil'] as $item ) : ?>
						<a href="<?php echo sman1_url( $item['url'] ); ?>" class="ws-dropdown-link<?php echo $current_slug === $item['slug'] ? ' is-active' : ''; ?>" role="menuitem">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ws-nav-item" data-dropdown>
				<button type="button" class="ws-nav-link<?php echo $active_top === 'unit' ? ' is-active-pill' : ''; ?>" aria-expanded="false" aria-haspopup="true">
					<span>Unit Kerja</span>
					<span class="ws-icon-slot ws-nav-chev"><img src="<?php echo sman1_asset( 'icons/frame1.svg' ); ?>" alt="" width="12" height="12"></span>
				</button>
				<div class="ws-dropdown" role="menu">
					<?php foreach ( $sub_groups['unit'] as $item ) : ?>
						<a href="<?php echo sman1_url( $item['url'] ); ?>" class="ws-dropdown-link<?php echo $current_slug === $item['slug'] ? ' is-active' : ''; ?>" role="menuitem">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ws-nav-item">
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-nav-link<?php echo $active_top === 'agenda' ? ' is-active-pill' : ''; ?>">Agenda</a>
			</div>

			<div class="ws-nav-item">
				<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ws-nav-link<?php echo $active_top === 'fasilitas' ? ' is-active-pill' : ''; ?>">Fasilitas</a>
			</div>

			<div class="ws-nav-item">
				<a href="<?php echo sman1_url( '/alumni' ); ?>" class="ws-nav-link<?php echo $active_top === 'alumni' ? ' is-active-pill' : ''; ?>">Alumni</a>
			</div>

			<div class="ws-nav-item">
				<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ws-nav-link<?php echo $active_top === 'prestasi' ? ' is-active-pill' : ''; ?>">Prestasi</a>
			</div>

			<div class="ws-nav-item" data-dropdown>
				<button type="button" class="ws-nav-link<?php echo $active_top === 'lainnya' ? ' is-active-pill' : ''; ?>" aria-expanded="false" aria-haspopup="true">
					<span>Lainnya</span>
					<span class="ws-icon-slot ws-nav-chev"><img src="<?php echo sman1_asset( 'icons/frame1.svg' ); ?>" alt="" width="12" height="12"></span>
				</button>
				<div class="ws-dropdown" role="menu">
					<?php foreach ( $sub_groups['lainnya'] as $item ) : ?>
						<a href="<?php echo sman1_url( $item['url'] ); ?>" class="ws-dropdown-link<?php echo $current_slug === $item['slug'] ? ' is-active' : ''; ?>" role="menuitem">
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</nav>

		<!-- Desktop Actions -->
		<div class="ws-header-actions">
			<form role="search" method="get" action="<?php echo sman1_url( '/' ); ?>" class="ws-search-pill">
				<button type="submit" class="ws-search-btn" aria-label="Cari">
					<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				</button>
				<input type="search" name="s" class="ws-search-input" placeholder="Cari..." value="<?php echo esc_attr( function_exists( 'get_search_query' ) ? get_search_query() : '' ); ?>" aria-label="Cari di portal sekolah">
			</form>

			<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-btn ws-btn-primary">
				<span>PPDB 2026/2027</span>
				<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame3.svg' ); ?>" alt="" width="15" height="15"></span>
			</a>
		</div>

		<!-- Mobile Header Triggers (M1) -->
		<div class="ws-mobile-actions">
			<a href="<?php echo sman1_url( '/?s=' ); ?>" class="ws-circle-btn ws-circle-btn-soft" aria-label="Pencarian">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
			</a>
			<button type="button" class="ws-circle-btn ws-circle-btn-primary" data-drawer-open aria-label="Buka Menu Sekolah" aria-controls="ws-mobile-drawer">
				<img src="<?php echo sman1_asset( 'icons/icon-menu.svg' ); ?>" alt="" width="16" height="16">
			</button>
		</div>
	</div>
</header>

<!-- 3. MOBILE OFF-CANVAS DRAWER (M2 — 4173:955) -->
<div class="ws-drawer-backdrop" id="ws-drawer-backdrop" data-drawer-close></div>
<aside class="ws-drawer" id="ws-mobile-drawer" aria-label="Menu Sekolah Mobile" aria-hidden="true">
	<div class="ws-drawer-menu-sec">
		<div class="ws-drawer-head">
			<span class="ws-drawer-title">Menu Sekolah</span>
			<button type="button" class="ws-circle-btn ws-circle-btn-soft" data-drawer-close aria-label="Tutup Menu">
				<img src="<?php echo sman1_asset( 'icons/icon-close.svg' ); ?>" alt="" width="15" height="15">
			</button>
		</div>

		<a href="<?php echo sman1_url( '/' ); ?>" class="ws-drawer-link<?php echo $active_top === 'beranda' ? ' is-active' : ''; ?>">Beranda</a>

		<div class="ws-drawer-acc<?php echo $active_top === 'profil' ? ' is-open' : ''; ?>">
			<button type="button" class="ws-drawer-link<?php echo $active_top === 'profil' ? ' is-active' : ''; ?>" data-acc-toggle>
				<span>Profil Kami (7 Halaman)</span>
				<img src="<?php echo sman1_asset( 'icons/frame1.svg' ); ?>" alt="" width="12" height="12">
			</button>
			<div class="ws-drawer-acc-panel">
				<?php foreach ( $sub_groups['profil'] as $item ) : ?>
					<a href="<?php echo sman1_url( $item['url'] ); ?>" class="ws-drawer-sublink<?php echo $current_slug === $item['slug'] ? ' is-active' : ''; ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="ws-drawer-acc<?php echo $active_top === 'unit' ? ' is-open' : ''; ?>">
			<button type="button" class="ws-drawer-link<?php echo $active_top === 'unit' ? ' is-active' : ''; ?>" data-acc-toggle>
				<span>Unit Kerja (6 Halaman)</span>
				<img src="<?php echo sman1_asset( 'icons/frame1.svg' ); ?>" alt="" width="12" height="12">
			</button>
			<div class="ws-drawer-acc-panel">
				<?php foreach ( $sub_groups['unit'] as $item ) : ?>
					<a href="<?php echo sman1_url( $item['url'] ); ?>" class="ws-drawer-sublink<?php echo $current_slug === $item['slug'] ? ' is-active' : ''; ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>

		<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-drawer-link<?php echo $active_top === 'agenda' ? ' is-active' : ''; ?>">Agenda &amp; Kalender</a>
		<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ws-drawer-link<?php echo $active_top === 'fasilitas' ? ' is-active' : ''; ?>">Fasilitas Kampus</a>
		<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ws-drawer-link<?php echo $active_top === 'prestasi' ? ' is-active' : ''; ?>">Prestasi Siswa</a>
		<a href="<?php echo sman1_url( '/alumni' ); ?>" class="ws-drawer-link<?php echo $active_top === 'alumni' ? ' is-active' : ''; ?>">Direktori Alumni</a>

		<div class="ws-drawer-acc<?php echo $active_top === 'lainnya' ? ' is-open' : ''; ?>">
			<button type="button" class="ws-drawer-link<?php echo $active_top === 'lainnya' ? ' is-active' : ''; ?>" data-acc-toggle>
				<span>Lainnya (Berita, Galeri, Dokumen, Kontak)</span>
				<img src="<?php echo sman1_asset( 'icons/frame1.svg' ); ?>" alt="" width="12" height="12">
			</button>
			<div class="ws-drawer-acc-panel">
				<?php foreach ( $sub_groups['lainnya'] as $item ) : ?>
					<a href="<?php echo sman1_url( $item['url'] ); ?>" class="ws-drawer-sublink<?php echo $current_slug === $item['slug'] ? ' is-active' : ''; ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<!-- Drawer Quick NISN Checker -->
	<div class="ws-drawer-nisn">
		<h3>Cek Kelulusan NISN</h3>
		<form class="ws-drawer-nisn-form" id="ws-drawer-nisn-form">
			<input type="text" class="ws-drawer-nisn-input" id="ws-drawer-nisn-val" value="0084512930" maxlength="10" pattern="[0-9]{10}" aria-label="Masukkan 10 digit NISN">
			<button type="submit" class="ws-btn ws-btn-accent ws-btn-sm">Cek</button>
		</form>
		<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ws-drawer-nisn-result" id="ws-drawer-nisn-out">
			<img src="<?php echo sman1_asset( 'icons/icon-check.svg' ); ?>" alt="" width="15" height="15">
			<span>LULUS TP 2025/2026 &middot; Unduh SKL &darr;</span>
		</a>
	</div>

	<!-- Drawer PPDB & Shortcuts -->
	<div class="ws-drawer-services">
		<h3>PPDB 2026/2027 &amp; Layanan Cepat</h3>
		<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-btn ws-btn-primary" style="width:100%;">
			<span>Daftar PPDB 2026/2027</span>
			<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame3.svg' ); ?>" alt="" width="15" height="15"></span>
		</a>
		<a href="<?php echo sman1_url( '/galeri' ); ?>" class="ws-drawer-card">
			<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame4.svg' ); ?>" alt="" width="16" height="16"></span>
			<span>
				<strong>Direktori Alumni &amp; Galeri</strong>
				<span>Album kegiatan &amp; jejaring 2020&ndash;2024</span>
			</span>
		</a>
		<a href="<?php echo sman1_url( '/dokumen' ); ?>" class="ws-drawer-card">
			<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame6.svg' ); ?>" alt="" width="16" height="16"></span>
			<span>
				<strong>Dokumen Resmi PDF/DOCX</strong>
				<span>PPDB, Kalender, Ekskul, Tata Tertib</span>
			</span>
		</a>
		<a href="<?php echo sman1_url( '/kontak' ); ?>" class="ws-drawer-card">
			<span class="ws-icon-slot"><img src="<?php echo sman1_asset( 'icons/frame5.svg' ); ?>" alt="" width="16" height="16"></span>
			<span>
				<strong>Masukan &amp; Saran &middot; Kontak &amp; Peta</strong>
				<span>(021) 1234-5678 &middot; Google Maps</span>
			</span>
		</a>
	</div>
</aside>

<!-- 4. STICKY MOBILE BOTTOM APP BAR (M1) -->
<nav class="ws-bottom-bar" aria-label="Navigasi Bawah Mobile">
	<a href="<?php echo sman1_url( '/' ); ?>" class="ws-bottom-tab<?php echo $active_top === 'beranda' ? ' is-active' : ''; ?>">
		<i class="fa-solid fa-house" aria-hidden="true"></i>
		<span>Beranda</span>
	</a>
	<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-bottom-tab<?php echo $active_top === 'agenda' ? ' is-active' : ''; ?>">
		<i class="fa-regular fa-calendar" aria-hidden="true"></i>
		<span>Agenda</span>
	</a>
	<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-bottom-tab<?php echo $active_top === 'ppdb' ? ' is-active' : ''; ?>">
		<i class="fa-solid fa-user-graduate" aria-hidden="true"></i>
		<span>PPDB</span>
	</a>
	<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-bottom-tab<?php echo ( $current_slug === 'staf-pengajar' || $current_slug === 'staf-tendik' ) ? ' is-active' : ''; ?>">
		<i class="fa-solid fa-users" aria-hidden="true"></i>
		<span>Staf</span>
	</a>
	<button type="button" class="ws-bottom-tab" data-drawer-open aria-controls="ws-mobile-drawer">
		<i class="fa-solid fa-bars" aria-hidden="true"></i>
		<span>Menu</span>
	</button>
</nav>

<main id="ws-main">
