<?php
/**
 * 404 Not Found Template
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Halaman Tidak Ditemukan (404)',
	'subtitle'   => 'Tautan yang Anda tuju tidak tersedia atau telah dipindahkan.',
	'group'      => 'standalone',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => '404' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container" style="max-width:680px; text-align:center;">
		<div class="ws-card reveal-up" style="padding:44px 32px;">
			<div style="font-family:var(--font-heading); font-weight:800; font-size:64px; color:var(--brand-primary); line-height:1; margin-bottom:12px;">404</div>
			<h2 style="font-size:24px; margin-bottom:10px;">Maaf, halaman tidak ditemukan</h2>
			<p style="font-size:14px; color:var(--text-secondary); margin-bottom:24px;">Silakan kembali ke Beranda atau jelajahi layanan utama SMA Negeri 1 Namakota di bawah ini.</p>
			<div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
				<a href="<?php echo sman1_url( '/' ); ?>" class="ws-btn ws-btn-primary">&larr; Kembali ke Beranda</a>
				<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ws-btn ws-btn-outline">PPDB 2026/2027</a>
				<a href="<?php echo sman1_url( '/kontak' ); ?>" class="ws-btn ws-btn-outline">Kontak Sekolah</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
