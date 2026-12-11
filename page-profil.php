<?php
/**
 * Template Name: Halaman Profil Sekolah (02-P01)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Profil Sekolah',
	'subtitle'   => 'Ringkasan institusi, sambutan kepala sekolah, keunggulan akademik & navigasi profil resmi.',
	'group'      => 'profil',
	'active'     => 'profil',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Profil Kami', 'url' => '/profil' ),
		array( 'label' => 'Profil Sekolah' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-card reveal-up" style="margin-bottom:24px;">
			<div class="ws-detail-grid" style="align-items:center;">
				<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Kampus SMA Negeri 1 Namakota" style="width:100%; height:340px; object-fit:cover; border-radius:14px;">
				<div style="display:flex; flex-direction:column; gap:14px;">
					<span class="ws-chip ws-chip-primary" style="align-self:flex-start;">SAMBUTAN KEPALA SEKOLAH</span>
					<h2 style="font-size:26px; font-weight:800;">Ahmad Hidayat Ali, M.Pd &mdash; Generasi Ilmiah &amp; Berakhlak</h2>
					<p style="font-size:14.5px; color:var(--text-secondary); line-height:1.7;">
						&ldquo;Berdiri sejak 17 Juli 1985, SMA Negeri 1 Namakota menjalankan Kurikulum Merdeka dengan peminatan MIPA, IPS, dan Bahasa serta keterbukaan layanan digital terpadu untuk seluruh civitas akademika.&rdquo;
					</p>
					<p style="font-size:14px; color:var(--text-secondary); line-height:1.7;">
						Kami berkomitmen menyediakan lingkungan pembelajaran modern, fasilitas sains dan komputer berstandar tinggi, serta pendampingan karakter agar lulusan siap bersaing di perguruan tinggi terbaik nasional maupun global.
					</p>
				</div>
			</div>
		</div>

		<div class="ws-grid-4 reveal-up" style="margin-bottom:24px;">
			<div class="ws-stat-box ws-stat-box-primary">
				<span class="ws-stat-num">1.250</span>
				<span class="ws-stat-label">Siswa Aktif</span>
				<span class="ws-stat-sub">MIPA &middot; IPS &middot; Bahasa</span>
			</div>
			<div class="ws-stat-box">
				<span class="ws-stat-num">75</span>
				<span class="ws-stat-label">Pendidik</span>
				<span class="ws-stat-sub">92% bersertifikasi pendidik</span>
			</div>
			<div class="ws-stat-box">
				<span class="ws-stat-num">45</span>
				<span class="ws-stat-label">Rombel</span>
				<span class="ws-stat-sub">Kelas X, XI, XII aktif</span>
			</div>
			<div class="ws-stat-box ws-stat-box-dark">
				<span class="ws-stat-num">A (96)</span>
				<span class="ws-stat-label">Akreditasi Unggul</span>
				<span class="ws-stat-sub">BAN-SM Kemendikbudristek</span>
			</div>
		</div>

		<div class="ws-grid-4 reveal-up">
			<a href="<?php echo sman1_url( '/identitas' ); ?>" class="ws-card" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
				<div>
					<h3 style="font-size:17px; margin-bottom:6px;">Identitas Resmi</h3>
					<p style="font-size:13px; color:var(--text-secondary);">NPSN 20219304 &middot; SK 1985 &middot; Data pokok Kemendikbudristek.</p>
				</div>
				<span class="ws-link-arrow">Buka Halaman &rarr;</span>
			</a>

			<a href="<?php echo sman1_url( '/visi-misi' ); ?>" class="ws-card" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
				<div>
					<h3 style="font-size:17px; margin-bottom:6px;">Visi &amp; Misi</h3>
					<p style="font-size:13px; color:var(--text-secondary);">6 misi strategis pengembangan kualitas akademik &amp; karakter.</p>
				</div>
				<span class="ws-link-arrow">Buka Halaman &rarr;</span>
			</a>

			<a href="<?php echo sman1_url( '/sejarah' ); ?>" class="ws-card" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
				<div>
					<h3 style="font-size:17px; margin-bottom:6px;">Sejarah 1985</h3>
					<p style="font-size:13px; color:var(--text-secondary);">Linimasa 41 tahun pengabdian pendidikan di Namakota.</p>
				</div>
				<span class="ws-link-arrow">Buka Halaman &rarr;</span>
			</a>

			<a href="<?php echo sman1_url( '/struktur' ); ?>" class="ws-card" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
				<div>
					<h3 style="font-size:17px; margin-bottom:6px;">Struktur Organisasi</h3>
					<p style="font-size:13px; color:var(--text-secondary);">Tata kelola pimpinan, komite sekolah &amp; 4 Wakasek.</p>
				</div>
				<span class="ws-link-arrow">Buka Halaman &rarr;</span>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
