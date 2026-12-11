<?php
/**
 * Template Name: Halaman Dokumen Resmi Unduhan (02-P22)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Dokumen Resmi Unduhan',
	'subtitle'   => 'Pusat unduhan panduan PPDB, kalender akademik, tata tertib & formulir administrasi.',
	'group'      => 'lainnya',
	'active'     => 'dokumen',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Lainnya', 'url' => '/berita' ),
		array( 'label' => 'Dokumen Resmi' ),
	),
) );

$docs = array(
	array( 'title' => 'Panduan Lengkap PPDB TA 2026/2027.pdf', 'cat' => 'ppdb', 'meta' => 'PPDB · PDF · 2,4 MB · Diperbarui 15 Mei 2026', 'type' => 'PDF' ),
	array( 'title' => 'Kalender Akademik 2026/2027.pdf', 'cat' => 'akademik', 'meta' => 'Akademik · PDF · 1,1 MB · Diperbarui 10 Jul 2026', 'type' => 'PDF' ),
	array( 'title' => 'Buku Saku Tata Tertib Siswa.pdf', 'cat' => 'kesiswaan', 'meta' => 'Kesiswaan · PDF · 1,8 MB · Diperbarui 20 Jun 2026', 'type' => 'PDF' ),
	array( 'title' => 'Formulir Surat Keterangan Aktif.docx', 'cat' => 'administrasi', 'meta' => 'Tata Usaha · DOCX · 340 KB · Diperbarui 01 Agu 2026', 'type' => 'DOCX' ),
	array( 'title' => 'Struktur Kurikulum Merdeka SMA.pdf', 'cat' => 'akademik', 'meta' => 'Akademik · PDF · 1,6 MB · Diperbarui 05 Jul 2026', 'type' => 'PDF' ),
	array( 'title' => 'Prosedur Legalisir Ijazah Alumni.pdf', 'cat' => 'administrasi', 'meta' => 'Alumni & TU · PDF · 620 KB · Diperbarui 12 Agu 2026', 'type' => 'PDF' ),
);
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="list-dokumen">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua Dokumen (6)</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="ppdb">PPDB</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="akademik">Akademik</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="kesiswaan">Kesiswaan</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="administrasi">Administrasi</button>
			</div>

			<div class="ws-search-field">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				<input type="search" placeholder="Cari nama dokumen..." data-search-target="list-dokumen" aria-label="Cari dokumen">
			</div>
		</div>

		<div class="ws-doc-list reveal-up" id="list-dokumen">
			<?php foreach ( $docs as $doc ) : ?>
				<div class="ws-doc-row" data-cat="<?php echo esc_attr( $doc['cat'] ); ?>">
					<div class="ws-doc-left">
						<span class="ws-doc-icon <?php echo $doc['type'] === 'PDF' ? 'ws-doc-pdf' : 'ws-doc-docx'; ?>">
							<?php echo esc_html( $doc['type'] ); ?>
						</span>
						<div>
							<h3 style="font-size:16px; margin-bottom:3px;"><?php echo esc_html( $doc['title'] ); ?></h3>
							<p style="font-size:12.5px; color:var(--text-secondary);"><?php echo esc_html( $doc['meta'] ); ?></p>
						</div>
					</div>
					<a href="#" class="ws-btn ws-btn-soft ws-btn-sm" data-toast="Mengunduh <?php echo esc_attr( $doc['title'] ); ?>...">Unduh &darr;</a>
				</div>
			<?php endforeach; ?>
		</div>
		<div id="list-dokumen-empty" class="ws-card-soft" style="display:none; text-align:center; margin-top:20px;">Dokumen yang dicari tidak ditemukan.</div>
	</div>
</section>

<?php
get_footer();
