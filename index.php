<?php
/**
 * Main Fallback Template
 *
 * @package SMAN_1_Namakota
 */

get_header();

$page_title = function_exists( 'get_the_title' ) && get_the_title() ? get_the_title() : 'Informasi Sekolah';

sman1_render_inner_hero( array(
	'title'      => $page_title,
	'subtitle'   => 'Portal Resmi SMA Negeri 1 Namakota — Modern Oceanic Sans.',
	'group'      => 'standalone',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => $page_title ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-card reveal-up">
			<?php if ( function_exists( 'have_posts' ) && have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<article style="margin-bottom:24px;">
						<h2 style="font-size:24px; margin-bottom:12px;"><?php the_title(); ?></h2>
						<div style="font-size:15px; line-height:1.75; color:var(--text-secondary);">
							<?php the_content(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p style="color:var(--text-secondary); margin-bottom:16px;">Konten tidak ditemukan pada halaman ini.</p>
				<a href="<?php echo sman1_url( '/' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">&larr; Kembali ke Beranda</a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
