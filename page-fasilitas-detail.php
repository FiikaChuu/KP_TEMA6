<?php
/**
 * Template Name: Detail Fasilitas (02-P17 — Child Page of P16 Fasilitas Kampus)
 *
 * @package SMAN_1_Namakota
 */

get_header();

$slug = isset( $_GET['f'] ) ? sanitize_key( wp_unslash( $_GET['f'] ) ) : 'lab-komputer';
$fac  = sman1_resolve_facility( $slug );
$all  = sman1_get_facilities();

sman1_render_inner_hero( array(
	'title'      => 'Detail Fasilitas · ' . $fac['title'],
	'subtitle'   => 'Spesifikasi teknis, kapasitas, jam operasional & penanggung jawab ' . $fac['title'] . '.',
	'group'      => 'child',
	'active'     => 'fasilitas',
	'back_label' => '← Kembali ke Fasilitas Kampus',
	'back_url'   => '/fasilitas',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Fasilitas Kampus', 'url' => '/fasilitas' ),
		array( 'label' => $fac['breadcrumb'] ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid reveal-up" style="margin-bottom:36px;">
			<div>
				<img src="<?php echo sman1_asset( $fac['img'] ); ?>" alt="<?php echo esc_attr( $fac['detail_h1'] ); ?>" class="ws-detail-main-img" id="ws-detail-main-img">
				<div class="ws-detail-thumbs">
					<?php foreach ( $fac['thumbs'] as $idx => $thumb ) : ?>
						<button type="button" class="ws-detail-thumb<?php echo $idx === 0 ? ' is-active' : ''; ?>" data-src="<?php echo sman1_asset( $thumb ); ?>" aria-label="Pratinjau foto <?php echo esc_attr( $idx + 1 ); ?>">
							<img src="<?php echo sman1_asset( $thumb ); ?>" alt="">
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ws-card" style="display:flex; flex-direction:column; gap:18px;">
				<span class="ws-chip ws-chip-primary" style="align-self:flex-start;"><?php echo esc_html( $fac['cat_label'] ); ?></span>
				<h2 style="font-size:26px; font-weight:800;"><?php echo esc_html( $fac['detail_h1'] ); ?></h2>
				<p style="font-size:14.5px; color:var(--text-secondary); line-height:1.68;"><?php echo esc_html( $fac['desc'] ); ?></p>

				<div style="border:1px solid var(--border-subtle); border-radius:12px; overflow:hidden;">
					<table class="ws-spec-table">
						<tbody>
							<?php foreach ( $fac['specs'] as $label => $val ) : ?>
								<tr>
									<th><?php echo esc_html( $label ); ?></th>
									<td><?php echo esc_html( $val ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<div style="display:flex; gap:12px; flex-wrap:wrap; padding-top:4px;">
					<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ws-btn ws-btn-primary">&larr; Kembali ke Semua Fasilitas</a>
					<a href="<?php echo sman1_url( '/sarpras' ); ?>" class="ws-btn ws-btn-outline">Hubungi Wakasek Sarpras</a>
				</div>
			</div>
		</div>

		<!-- Fasilitas Lainnya -->
		<div class="reveal-up">
			<h3 style="font-size:20px; margin-bottom:16px;">Jelajahi Fasilitas Kampus Lainnya</h3>
			<div class="ws-grid-3">
				<?php
				$shown = 0;
				foreach ( $all as $other ) :
					if ( $other['slug'] === $fac['slug'] || $shown >= 3 ) {
						continue;
					}
					$shown++;
					?>
					<a href="<?php echo sman1_url( '/fasilitas-detail/?f=' . rawurlencode( $other['slug'] ) ); ?>" class="ws-side-card" style="border:1px solid var(--border-subtle);">
						<img src="<?php echo sman1_asset( $other['img'] ); ?>" alt="<?php echo esc_attr( $other['title'] ); ?>" class="ws-side-card-img" style="width:96px; height:76px;">
						<div>
							<h3 style="font-size:15px;"><?php echo esc_html( $other['title'] ); ?></h3>
							<p style="font-size:12px;"><?php echo esc_html( $other['summary'] ); ?></p>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
