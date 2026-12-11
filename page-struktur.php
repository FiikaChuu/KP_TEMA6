<?php
/**
 * Template Name: Halaman Struktur Organisasi (02-P05)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Struktur Organisasi',
	'subtitle'   => 'Bagan tata kelola pimpinan, komite sekolah, 4 wakil kepala sekolah & unit pelaksana.',
	'group'      => 'profil',
	'active'     => 'struktur',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Profil Kami', 'url' => '/profil' ),
		array( 'label' => 'Struktur Organisasi' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-card-soft reveal-up">
			<!-- Tier 1: Pimpinan & Komite -->
			<div class="ws-org-tier">
				<div class="ws-org-box ws-org-box-top">
					<span class="ws-org-role">KEPALA SEKOLAH</span>
					<h3 style="font-size:19px;">Ahmad Hidayat Ali, M.Pd</h3>
					<span style="font-size:12px; color:#cbd5e1;">Pembina Utama Muda (IV/c)</span>
				</div>
				<div class="ws-org-box" style="max-width:340px;">
					<span class="ws-org-role">KOMITE SEKOLAH</span>
					<h3 style="font-size:18px;">Dr. Ir. Bambang Suryadi</h3>
					<span style="font-size:12px; color:var(--text-secondary);">Mitra Strategis &amp; Dewan Pertimbangan</span>
				</div>
			</div>

			<!-- Tier 2: 4 Wakasek (Clickable to Unit Kerja pages) -->
			<div class="ws-grid-4" style="margin-bottom:22px;">
				<a href="<?php echo sman1_url( '/kurikulum' ); ?>" class="ws-org-box">
					<span class="ws-org-role">WAKASEK KURIKULUM</span>
					<h3 style="font-size:16px;">Dra. Hj. Ratna Kusuma, M.Pd</h3>
					<span class="ws-link-arrow" style="justify-content:center; margin-top:6px;">Buka Unit &rarr;</span>
				</a>
				<a href="<?php echo sman1_url( '/kesiswaan' ); ?>" class="ws-org-box">
					<span class="ws-org-role">WAKASEK KESISWAAN</span>
					<h3 style="font-size:16px;">Budi Santoso, S.Pd., M.Si</h3>
					<span class="ws-link-arrow" style="justify-content:center; margin-top:6px;">Buka Unit &rarr;</span>
				</a>
				<a href="<?php echo sman1_url( '/humas' ); ?>" class="ws-org-box">
					<span class="ws-org-role">WAKASEK HUMAS</span>
					<h3 style="font-size:16px;">Drs. Hendra Wijaya, M.M</h3>
					<span class="ws-link-arrow" style="justify-content:center; margin-top:6px;">Buka Unit &rarr;</span>
				</a>
				<a href="<?php echo sman1_url( '/sarpras' ); ?>" class="ws-org-box">
					<span class="ws-org-role">WAKASEK SARPRAS</span>
					<h3 style="font-size:16px;">Ir. Agus Prasetyo, M.Pd</h3>
					<span class="ws-link-arrow" style="justify-content:center; margin-top:6px;">Buka Unit &rarr;</span>
				</a>
			</div>

			<!-- Tier 3: Unit Pelaksana -->
			<div class="ws-grid-4">
				<a href="<?php echo sman1_url( '/staf-tendik' ); ?>" class="ws-org-box">
					<span class="ws-org-role">TATA USAHA</span>
					<h3 style="font-size:15.5px;">H. Dedi Kurniawan, S.AP</h3>
					<span style="font-size:12px; color:var(--text-secondary);">18 Pegawai Tendik</span>
				</a>
				<a href="<?php echo sman1_url( '/walikelas' ); ?>" class="ws-org-box">
					<span class="ws-org-role">WALI KELAS X&ndash;XII</span>
					<h3 style="font-size:15.5px;">45 Wali Kelas Aktif</h3>
					<span style="font-size:12px; color:var(--text-secondary);">Pendampingan 45 Rombel</span>
				</a>
				<a href="<?php echo sman1_url( '/bk' ); ?>" class="ws-org-box">
					<span class="ws-org-role">KOORDINATOR BK</span>
					<h3 style="font-size:15.5px;">Rina Puspitasari, M.Pd</h3>
					<span style="font-size:12px; color:var(--text-secondary);">Konseling &amp; Pemetaan PTN</span>
				</a>
				<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-org-box">
					<span class="ws-org-role">DEWAN GURU</span>
					<h3 style="font-size:15.5px;">75 Guru Tersertifikasi</h3>
					<span style="font-size:12px; color:var(--text-secondary);">MIPA, IPS &amp; Bahasa</span>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
