<?php
/**
 * Search Results Template
 *
 * @package SMAN_1_Namakota
 */

get_header();

$query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
if ( $query === '' && function_exists( 'get_search_query' ) ) {
	$query = get_search_query();
}

sman1_render_inner_hero( array(
	'title'      => $query !== '' ? 'Hasil Pencarian: "' . $query . '"' : 'Pencarian Portal Sekolah',
	'subtitle'   => 'Temukan halaman layanan, direktori, fasilitas, dokumen, dan berita SMA Negeri 1 Namakota.',
	'group'      => 'standalone',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Pencarian' ),
	),
) );

$all_pages = sman1_get_searchable_pages();
$all_news  = sman1_get_news();
$q_lower   = strtolower( trim( $query ) );
$results   = array();

foreach ( $all_pages as $p ) {
	if ( $q_lower === '' || strpos( strtolower( $p['title'] . ' ' . $p['desc'] ), $q_lower ) !== false ) {
		$results[] = array( 'type' => 'Halaman', 'title' => $p['title'], 'url' => $p['url'], 'desc' => $p['desc'] );
	}
}
foreach ( $all_news as $n ) {
	if ( $q_lower !== '' && strpos( strtolower( $n['title'] . ' ' . $n['excerpt'] ), $q_lower ) !== false ) {
		$results[] = array( 'type' => 'Berita', 'title' => $n['title'], 'url' => '/berita-detail/?b=' . rawurlencode( $n['slug'] ), 'desc' => $n['excerpt'] );
	}
}
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<form method="get" action="<?php echo sman1_url( '/' ); ?>" class="ws-toolbar reveal-up" style="margin-bottom:24px;">
			<div class="ws-search-field" style="flex:1; max-width:560px;">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				<input type="search" name="s" value="<?php echo esc_attr( $query ); ?>" placeholder="Cari PPDB, kelulusan, fasilitas, guru, berita..." aria-label="Kata kunci pencarian">
			</div>
			<button type="submit" class="ws-btn ws-btn-primary ws-btn-sm">Cari Sekarang &rarr;</button>
		</form>

		<?php if ( ! empty( $results ) ) : ?>
			<div class="ws-grid-3 reveal-up">
				<?php foreach ( $results as $r ) : ?>
					<a href="<?php echo sman1_url( $r['url'] ); ?>" class="ws-card" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
						<div>
							<span class="ws-chip" style="margin-bottom:8px;"><?php echo esc_html( $r['type'] ); ?></span>
							<h3 style="font-size:17px; margin-bottom:6px;"><?php echo esc_html( $r['title'] ); ?></h3>
							<p style="font-size:13px; color:var(--text-secondary);"><?php echo esc_html( $r['desc'] ); ?></p>
						</div>
						<span class="ws-link-arrow">Buka Halaman &rarr;</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="ws-card-soft" style="text-align:center; padding:40px 24px;">
				<h3 style="font-size:20px; margin-bottom:8px;">Tidak ditemukan hasil untuk &ldquo;<?php echo esc_html( $query ); ?>&rdquo;</h3>
				<p style="font-size:13.5px; color:var(--text-secondary); margin-bottom:18px;">Coba kata kunci lain seperti PPDB, Kelulusan, Fasilitas, Agenda, atau Staf.</p>
				<a href="<?php echo sman1_url( '/' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">&larr; Kembali ke Beranda</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
