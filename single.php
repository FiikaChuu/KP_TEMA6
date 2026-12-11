<?php
/**
 * Single Post Template — News & Articles
 *
 * @package SMAN_1_Namakota
 */

get_header();

$post_title = function_exists( 'get_the_title' ) && get_the_title() ? get_the_title() : 'Artikel Sekolah';

sman1_render_inner_hero( array(
	'title'      => $post_title,
	'subtitle'   => 'Publikasi resmi SMA Negeri 1 Namakota.',
	'group'      => 'child',
	'active'     => 'berita',
	'back_label' => '← Kembali ke Berita & Artikel',
	'back_url'   => '/berita',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Berita & Artikel', 'url' => '/berita' ),
		array( 'label' => $post_title ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container" style="max-width:920px;">
		<article class="ws-card reveal-up">
			<?php if ( function_exists( 'have_posts' ) && have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php if ( function_exists( 'has_post_thumbnail' ) && has_post_thumbnail() ) : ?>
						<div style="margin-bottom:22px; border-radius:14px; overflow:hidden;">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
					<?php endif; ?>
					<div style="font-size:15.5px; line-height:1.8; color:var(--text-secondary);">
						<?php the_content(); ?>
					</div>
				<?php endwhile; ?>
			<?php else : ?>
				<p style="color:var(--text-secondary);">Artikel tidak ditemukan.</p>
			<?php endif; ?>
		</article>
	</div>
</section>

<?php
get_footer();
