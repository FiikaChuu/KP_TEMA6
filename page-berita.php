<?php
/**
 * Template Name: Berita, Artikel & Informasi (02-P15 — Matching v3_t02_p15.png)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Berita, Artikel & Informasi',
	'subtitle'   => 'Warta prestasi, artikel ilmiah guru & pengumuman resmi sekolah terbaru.',
	'group'      => 'lainnya',
	'active'     => 'berita',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Lainnya', 'url' => '/berita' ),
		array( 'label' => 'Berita & Artikel' ),
	),
) );

$all_news = sman1_get_news();
$lead     = $all_news['osn-fisika-2026'];
$grid     = array_filter( $all_news, function( $item ) {
	return empty( $item['featured'] );
} );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<!-- Filter & Search Toolbar -->
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-berita">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua (12)</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="berita">Berita</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="informasi">Informasi</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="artikel">Artikel Guru</button>
			</div>

			<div class="ws-search-field">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				<input type="search" placeholder="Cari berita atau artikel..." data-search-target="grid-berita" aria-label="Cari berita atau artikel">
			</div>
		</div>

		<!-- Dark Oceanic Featured Lead Story Card -->
		<article class="ws-featured-news reveal-up">
			<img src="<?php echo sman1_asset( $lead['img'] ); ?>" alt="<?php echo esc_attr( $lead['title'] ); ?>" class="ws-featured-news-img">
			<div class="ws-featured-news-body">
				<div>
					<div class="ws-featured-news-meta" style="margin-bottom:14px;">
						<span class="ws-chip ws-chip-primary"><?php echo esc_html( $lead['cat_label'] ); ?></span>
						<span><?php echo esc_html( $lead['date'] ); ?> &middot; <?php echo esc_html( $lead['read_time'] ); ?></span>
					</div>
					<h2 style="margin-bottom:12px;"><?php echo esc_html( $lead['title'] ); ?></h2>
					<p><?php echo esc_html( $lead['excerpt'] ); ?></p>
				</div>

				<div class="ws-featured-news-foot">
					<span style="font-size:12.5px; color:#94a3b8;">Oleh <?php echo esc_html( $lead['author'] ); ?></span>
					<a href="<?php echo sman1_url( '/berita-detail/?b=' . rawurlencode( $lead['slug'] ) ); ?>" class="ws-btn ws-btn-accent ws-btn-sm">Baca Selengkapnya &rarr;</a>
				</div>
			</div>
		</article>

		<!-- Balanced 3x2 Equal-Height Editorial Card Grid -->
		<div class="ws-grid-3 reveal-up" id="grid-berita">
			<?php foreach ( $grid as $article ) : ?>
				<article class="ws-news-card" data-cat="<?php echo esc_attr( $article['cat'] ); ?>">
					<img src="<?php echo sman1_asset( $article['img'] ); ?>" alt="<?php echo esc_attr( $article['title'] ); ?>" class="ws-news-card-img">
					<div class="ws-news-card-body">
						<div class="ws-news-card-top">
							<div class="ws-news-meta-row">
								<span class="ws-chip"><?php echo esc_html( $article['cat_label'] ); ?></span>
								<span><?php echo esc_html( $article['date'] ); ?></span>
							</div>
							<h3><a href="<?php echo sman1_url( '/berita-detail/?b=' . rawurlencode( $article['slug'] ) ); ?>"><?php echo esc_html( $article['title'] ); ?></a></h3>
							<p><?php echo esc_html( $article['excerpt'] ); ?></p>
						</div>
						<div class="ws-news-card-foot">
							<span><?php echo esc_html( $article['author'] ); ?></span>
							<a href="<?php echo sman1_url( '/berita-detail/?b=' . rawurlencode( $article['slug'] ) ); ?>" class="ws-link-arrow">Baca Artikel &rarr;</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div id="grid-berita-empty" class="ws-card-soft" style="display:none; text-align:center; margin-top:20px;">Tidak ada berita atau artikel yang cocok dengan kata kunci Anda.</div>

		<!-- Pagination Bar -->
		<div class="ws-pagination reveal-up">
			<span>Menampilkan 1&ndash;7 dari 24 publikasi resmi sekolah</span>
			<div class="ws-pag-btns">
				<button type="button" class="ws-pag-btn" data-toast="Anda berada di halaman pertama publikasi.">&larr; Sebelumnya</button>
				<button type="button" class="ws-pag-btn is-active" aria-current="page">1</button>
				<button type="button" class="ws-pag-btn" data-toast="Halaman 2 arsip berita tersedia pada instalasi WordPress penuh.">2</button>
				<button type="button" class="ws-pag-btn" data-toast="Halaman 3 arsip berita tersedia pada instalasi WordPress penuh.">3</button>
				<button type="button" class="ws-pag-btn" data-toast="Halaman berikutnya tersedia pada arsip WordPress.">Berikutnya &rarr;</button>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
