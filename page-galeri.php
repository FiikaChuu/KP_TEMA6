<?php
/**
 * Template Name: Halaman Galeri Foto Sekolah (02-P21 — Matching p21_t02.png)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Galeri Foto Sekolah',
	'subtitle'   => 'Dokumentasi visual lingkungan belajar, wisuda, praktikum & acara resmi sekolah.',
	'group'      => 'lainnya',
	'active'     => 'galeri',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Lainnya', 'url' => '/berita' ),
		array( 'label' => 'Galeri Foto' ),
	),
) );

$albums = sman1_get_gallery_albums();
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<!-- 1. Category Filter & Archive Counter -->
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-galeri">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua (24)</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="kegiatan">Kegiatan (9)</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="fasilitas">Fasilitas (8)</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="prestasi">Prestasi (7)</button>
			</div>

			<div class="ws-archive-counter">
				<img src="<?php echo sman1_asset( 'icons/icon-grid.svg' ); ?>" alt="" width="14" height="14">
				<span>8 Album Pilihan &middot; 200+ Dokumentasi Resmi</span>
			</div>
		</div>

		<!-- 2. Dark Curated Exhibition Showcase + 3-Thumbnail Filmstrip -->
		<section class="ws-gallery-cinema reveal-up">
			<div class="ws-gallery-cinema-photo">
				<img src="<?php echo sman1_asset( 'img/ekstrakurikuler.png' ); ?>" alt="Wisuda Purnawiyata Kelas XII 2026" class="ws-bg-img">
				<div class="ws-cinema-badges">
					<span class="ws-chip ws-chip-primary">ALBUM UTAMA &middot; KEGIATAN</span>
					<span class="ws-chip-count">
						<img src="<?php echo sman1_asset( 'icons/icon-camera.svg' ); ?>" alt="" width="12" height="12">
						<span>42 Foto HD</span>
					</span>
				</div>
			</div>

			<div class="ws-gallery-cinema-panel">
				<div>
					<span class="ws-cinema-kicker">SOROTAN DOKUMENTASI &middot; 18 MEI 2026</span>
					<h2>Wisuda Purnawiyata &amp; Pengukuhan Lulusan Kelas XII 2026</h2>
					<p>Rangkaian dokumentasi resmi pelepasan 360 siswa lulusan angkatan 2026, penyerahan penghargaan siswa teladan, dan konser paduan suara di Auditorium Utama.</p>
				</div>

				<div class="ws-filmstrip">
					<button type="button" class="ws-filmstrip-item"
						data-lightbox-src="<?php echo sman1_asset( 'img/ekstrakurikuler.png' ); ?>"
						data-lightbox-title="Wisuda Purnawiyata Kelas XII 2026"
						data-lightbox-caption="Prosesi pengukuhan 360 lulusan angkatan 2026 di Auditorium Utama SMAN 1 Namakota.">
						<img src="<?php echo sman1_asset( 'img/perpustakaan.png' ); ?>" alt="Pratinjau Album 1">
					</button>
					<button type="button" class="ws-filmstrip-item"
						data-lightbox-src="<?php echo sman1_asset( 'img/berita-utama.png' ); ?>"
						data-lightbox-title="Sesi Apresiasi Siswa Teladan 2026"
						data-lightbox-caption="Penyerahan medali penghargaan siswa berprestasi akademik & non-akademik.">
						<img src="<?php echo sman1_asset( 'img/berita-utama.png' ); ?>" alt="Pratinjau Album 2">
					</button>
					<button type="button" class="ws-filmstrip-item"
						data-lightbox-src="<?php echo sman1_asset( 'img/olahraga-gor.png' ); ?>"
						data-lightbox-title="Konser Paduan Suara & Porseni 2026"
						data-lightbox-caption="Dokumentasi rangkaian acara perpisahan dan pentas seni angkatan 2026.">
						<img src="<?php echo sman1_asset( 'img/olahraga-gor.png' ); ?>" alt="Pratinjau Album 3">
						<span class="ws-filmstrip-more">+39 Foto</span>
					</button>
				</div>

				<div class="ws-featured-news-foot" style="padding-top:4px;">
					<span style="font-size:12px; color:#94a3b8;">Oleh Tim Dokumentasi OSIS &amp; Humas</span>
					<button type="button" class="ws-btn ws-btn-accent ws-btn-sm"
						data-lightbox-src="<?php echo sman1_asset( 'img/ekstrakurikuler.png' ); ?>"
						data-lightbox-title="Wisuda Purnawiyata & Pengukuhan Lulusan Kelas XII 2026"
						data-lightbox-caption="Album utama dokumentasi resmi kelulusan angkatan 2026 (42 Foto HD).">
						<span>Buka Galeri</span>
						<img src="<?php echo sman1_asset( 'icons/icon-arrow-up-right.svg' ); ?>" alt="" width="13" height="13">
					</button>
				</div>
			</div>
		</section>

		<!-- 3. Collection Sub-Header -->
		<div class="ws-toolbar reveal-up" style="margin-bottom:20px;">
			<div>
				<h2 style="font-size:20px; font-weight:700;">Koleksi Album &amp; Dokumentasi Terbaru</h2>
				<p style="font-size:13px; color:var(--text-secondary);">Dokumentasi kegiatan akademik, fasilitas unggulan, dan pencapaian siswa SMAN 1 Namakota.</p>
			</div>
			<button type="button" class="ws-pill-btn ws-pill-btn-white" data-toast="Menampilkan album terbaru terlebih dahulu (2026).">
				<span>Urutkan: Terbaru</span>
				<img src="<?php echo sman1_asset( 'icons/icon-chevron-down.svg' ); ?>" alt="" width="13" height="13">
			</button>
		</div>

		<!-- 4. 3x2 Full-Bleed Immersive Photo Cards -->
		<div class="ws-grid-3 reveal-up" id="grid-galeri">
			<?php foreach ( $albums as $al ) : ?>
				<article class="ws-gallery-overlay-card" data-cat="<?php echo esc_attr( $al['cat'] ); ?>"
					data-lightbox-src="<?php echo sman1_asset( $al['img'] ); ?>"
					data-lightbox-title="<?php echo esc_attr( $al['title'] ); ?>"
					data-lightbox-caption="<?php echo esc_attr( $al['desc'] . ' (' . $al['count'] . ' · ' . $al['date'] . ')' ); ?>">
					<img src="<?php echo sman1_asset( $al['img'] ); ?>" alt="<?php echo esc_attr( $al['title'] ); ?>" class="ws-card-photo">

					<div class="ws-gallery-card-top">
						<span class="ws-chip-glass"><?php echo esc_html( $al['tag'] ); ?></span>
						<span class="ws-chip-count">
							<img src="<?php echo sman1_asset( 'icons/icon-camera.svg' ); ?>" alt="" width="12" height="12">
							<span><?php echo esc_html( $al['count'] ); ?></span>
						</span>
					</div>

					<div class="ws-gallery-card-bottom">
						<h3><?php echo esc_html( $al['title'] ); ?></h3>
						<p><?php echo esc_html( $al['desc'] ); ?></p>
						<div class="ws-gallery-card-foot">
							<span><?php echo esc_html( $al['date'] ); ?> &middot; SMAN 1 Namakota</span>
							<span class="ws-pill-glass-btn">Lihat &nearr;</span>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<!-- 5. Video Archive Banner -->
		<div class="ws-video-banner reveal-up">
			<div class="ws-video-banner-left">
				<span class="ws-play-badge">
					<img src="<?php echo sman1_asset( 'icons/icon-play-white.svg' ); ?>" alt="" width="18" height="18">
				</span>
				<div>
					<h3 style="font-size:16px; margin-bottom:2px;">Arsip Video Profil &amp; Liputan Kegiatan Sekolah</h3>
					<p style="font-size:12.5px; color:var(--text-secondary);">14 video dokumentasi HD 1080p: profil kampus, wisuda angkatan, OSN, dan tur fasilitas laboratorium.</p>
				</div>
			</div>
			<button type="button" class="ws-btn ws-btn-primary ws-btn-sm" data-open-video>Lihat Arsip Video &nearr;</button>
		</div>

		<!-- 6. Pagination -->
		<div class="ws-pagination reveal-up">
			<span>Menampilkan 1&ndash;9 dari 24 album dokumentasi resmi</span>
			<div class="ws-pag-btns">
				<button type="button" class="ws-pag-btn" data-toast="Anda berada di halaman pertama galeri.">&larr; Sebelumnya</button>
				<button type="button" class="ws-pag-btn is-active" aria-current="page">1</button>
				<button type="button" class="ws-pag-btn" data-toast="Halaman 2 album dokumentasi tersedia pada arsip WordPress.">2</button>
				<button type="button" class="ws-pag-btn" data-toast="Halaman 3 album dokumentasi tersedia pada arsip WordPress.">3</button>
				<button type="button" class="ws-pag-btn" data-toast="Halaman berikutnya tersedia pada arsip WordPress.">Berikutnya &rarr;</button>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
