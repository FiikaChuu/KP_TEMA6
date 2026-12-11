<?php
/**
 * Template Name: Halaman Staf Tenaga Kependidikan (02-P07)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Staf Tenaga Kependidikan',
	'subtitle'   => 'Tim tata usaha, laboran, pustakawan digital & operator data sekolah.',
	'group'      => 'profil',
	'active'     => 'staf-tendik',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Profil Kami', 'url' => '/profil' ),
		array( 'label' => 'Staf Tendik' ),
	),
) );

$tendik = array(
	array( 'name' => 'H. Dedi Kurniawan, S.AP', 'role' => 'Kepala Tata Usaha', 'meta' => 'III/d · NIP 19760211 200112 1 003', 'cat' => 'tu', 'img' => 'img/kepala-sekolah.png' ),
	array( 'name' => 'Siti Nurhaliza, S.Kom', 'role' => 'Koordinator Lab TIK & Dapodik', 'meta' => 'III/c · NIP 19881110 201402 2 003', 'cat' => 'tik', 'img' => 'img/guru-dinda.png' ),
	array( 'name' => 'Yulianti Lestari, S.IP', 'role' => 'Pustakawan Perpustakaan Digital', 'meta' => 'III/b · NIP 19900422 201503 2 006', 'cat' => 'perpus', 'img' => 'img/guru-dian.png' ),
	array( 'name' => 'Rizky Hermawan, A.Md', 'role' => 'Teknisi Jaringan & Proktor CBT', 'meta' => 'II/d · NIP 19950920 202011 1 004', 'cat' => 'tik', 'img' => 'img/staf-rizky.png' ),
	array( 'name' => 'Dewi Anggraeni, S.E', 'role' => 'Bendahara BOS & Keuangan', 'meta' => 'III/c · NIP 19840718 201001 2 005', 'cat' => 'tu', 'img' => 'img/guru-dian.png' ),
	array( 'name' => 'Asep Supriatna', 'role' => 'Laboran Sains Terpadu', 'meta' => 'II/c · NIP 19870309 201408 1 002', 'cat' => 'lab', 'img' => 'img/staf-rizky.png' ),
);
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-tendik">
				<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-pill-btn ws-pill-btn-white">Staf Pengajar (75 Guru)</a>
				<a href="<?php echo sman1_url( '/staf-tendik' ); ?>" class="ws-pill-btn is-active">Staf Tendik (18 Pegawai)</a>
			</div>

			<div class="ws-search-field">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				<input type="search" placeholder="Cari staf tata usaha atau laboran..." data-search-target="grid-tendik" aria-label="Cari tenaga kependidikan">
			</div>
		</div>

		<div class="ws-grid-3 reveal-up" id="grid-tendik">
			<?php foreach ( $tendik as $st ) : ?>
				<div class="ws-card" data-cat="<?php echo esc_attr( $st['cat'] ); ?>" style="display:flex; align-items:center; gap:16px; padding:20px;">
					<img src="<?php echo sman1_asset( $st['img'] ); ?>" alt="<?php echo esc_attr( $st['name'] ); ?>" class="ws-staff-avatar" style="width:68px; height:68px;">
					<div>
						<h3 style="font-size:15.5px; margin-bottom:4px;"><?php echo esc_html( $st['name'] ); ?></h3>
						<span class="ws-staff-role" style="margin-bottom:3px;"><?php echo esc_html( $st['role'] ); ?></span>
						<span class="ws-staff-nip"><?php echo esc_html( $st['meta'] ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div id="grid-tendik-empty" class="ws-card-soft" style="display:none; text-align:center; margin-top:20px;">Data tenaga kependidikan tidak ditemukan.</div>
	</div>
</section>

<?php
get_footer();
