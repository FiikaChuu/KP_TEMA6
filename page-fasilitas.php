<?php
/**
 * Template Name: Halaman Fasilitas Kampus (02-P16)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Fasilitas Kampus',
	'subtitle'   => 'Sarana pembelajaran modern pendukung sains, literasi digital, olahraga & ibadah.',
	'group'      => 'standalone',
	'active'     => 'fasilitas',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Fasilitas Kampus' ),
	),
) );

$facilities = sman1_get_facilities();
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-fasilitas">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua Fasilitas (6)</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="akademik">Akademik &amp; Sains</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="olahraga">Olahraga</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="umum">Umum &amp; Ibadah</button>
			</div>
			<span style="font-size:13px; color:var(--text-secondary);">Klik kartu fasilitas untuk melihat spesifikasi lengkap &amp; jadwal pemakaian.</span>
		</div>

		<div class="ws-grid-3 reveal-up" id="grid-fasilitas">
			<?php foreach ( $facilities as $fac ) : ?>
				<a href="<?php echo sman1_url( '/fasilitas-detail/?f=' . rawurlencode( $fac['slug'] ) ); ?>" class="ws-news-card" data-cat="<?php echo esc_attr( $fac['category'] ); ?>">
					<img src="<?php echo sman1_asset( $fac['img'] ); ?>" alt="<?php echo esc_attr( $fac['title'] ); ?>" class="ws-news-card-img">
					<div class="ws-news-card-body">
						<div class="ws-news-card-top">
							<span class="ws-chip" style="align-self:flex-start;"><?php echo esc_html( $fac['cat_label'] ); ?></span>
							<h3><?php echo esc_html( $fac['title'] ); ?></h3>
							<p><?php echo esc_html( $fac['summary'] ); ?></p>
						</div>
						<div class="ws-news-card-foot">
							<span>Standar SNI &middot; Aktif</span>
							<span class="ws-link-arrow">Lihat Detail Fasilitas &rarr;</span>
						</div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
