<?php
/**
 * Template Name: Detail Berita & Artikel (Child Page of P15 Berita)
 *
 * @package SMAN_1_Namakota
 */

get_header();

$all_news = sman1_get_news();
$slug     = isset( $_GET['b'] ) ? sanitize_key( wp_unslash( $_GET['b'] ) ) : 'osn-fisika-2026';
$article  = isset( $all_news[ $slug ] ) ? $all_news[ $slug ] : $all_news['osn-fisika-2026'];

sman1_render_inner_hero( array(
	'title'      => $article['title'],
	'subtitle'   => $article['cat_label'] . ' · ' . $article['date'] . ' · ' . $article['read_time'] . ' · Oleh ' . $article['author'],
	'group'      => 'child',
	'active'     => 'berita',
	'back_label' => '← Kembali ke Berita & Artikel',
	'back_url'   => '/berita',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Berita & Artikel', 'url' => '/berita' ),
		array( 'label' => $article['cat_label'] ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid" style="grid-template-columns:minmax(0, 1.85fr) minmax(0, 1fr);">
			<article class="ws-card reveal-up" style="display:flex; flex-direction:column; gap:20px;">
				<img src="<?php echo sman1_asset( $article['img'] ); ?>" alt="<?php echo esc_attr( $article['title'] ); ?>" style="width:100%; height:390px; object-fit:cover; border-radius:14px;">

				<div style="display:flex; flex-direction:column; gap:16px; font-size:15.5px; line-height:1.8; color:var(--text-primary);">
					<p style="font-weight:600; color:var(--brand-primary); font-size:16.5px;"><?php echo esc_html( $article['excerpt'] ); ?></p>
					<?php foreach ( $article['body'] as $para ) : ?>
						<p style="color:var(--text-secondary);"><?php echo esc_html( $para ); ?></p>
					<?php endforeach; ?>
				</div>

				<div style="padding-top:16px; border-top:1px solid var(--border-light); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
					<span style="font-size:12.5px; color:var(--text-muted);">Dipublikasikan oleh <?php echo esc_html( $article['author'] ); ?> &middot; <?php echo esc_html( $article['date'] ); ?></span>
					<a href="<?php echo sman1_url( '/berita' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">&larr; Semua Berita &amp; Artikel</a>
				</div>
			</article>

			<aside style="display:flex; flex-direction:column; gap:16px;" class="reveal-up">
				<div class="ws-card-soft">
					<h3 style="font-size:18px; margin-bottom:14px;">Publikasi Terkait</h3>
					<div style="display:flex; flex-direction:column; gap:12px;">
						<?php
						$count = 0;
						foreach ( $all_news as $other ) :
							if ( $other['slug'] === $article['slug'] || $count >= 4 ) {
								continue;
							}
							$count++;
							?>
							<a href="<?php echo sman1_url( '/berita-detail/?b=' . rawurlencode( $other['slug'] ) ); ?>" class="ws-subcard" style="padding:14px;">
								<span style="font-size:11px; color:var(--text-muted);"><?php echo esc_html( $other['cat_label'] ); ?> &middot; <?php echo esc_html( $other['date'] ); ?></span>
								<strong style="font-size:14px; color:var(--text-primary);"><?php echo esc_html( $other['title'] ); ?></strong>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</aside>
		</div>
	</div>
</section>

<?php
get_footer();
