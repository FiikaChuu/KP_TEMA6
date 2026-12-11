<?php
/**
 * Template Name: Halaman Staf Pengajar (02-P06)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Staf Pengajar',
	'subtitle'   => 'Direktori 75 guru profesional tersertifikasi lengkap mata pelajaran, golongan & NIP.',
	'group'      => 'profil',
	'active'     => 'staf-pengajar',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Profil Kami', 'url' => '/profil' ),
		array( 'label' => 'Staf Pengajar' ),
	),
) );

$teachers = array(
	array( 'name' => 'Dra. Hj. Ratna Kusuma, M.Pd', 'role' => 'Matematika · Wakasek Kurikulum', 'meta' => 'IV/a · NIP 19740819 199903 2 004', 'cat' => 'mipa', 'img' => 'img/guru-dian.png' ),
	array( 'name' => 'Budi Santoso, S.Pd., M.Si', 'role' => 'Fisika · Wakasek Kesiswaan', 'meta' => 'III/d · NIP 19810325 200604 1 009', 'cat' => 'mipa', 'img' => 'img/kepala-sekolah.png' ),
	array( 'name' => 'Dian Sulastri, M.Pd', 'role' => 'Seni Budaya · Wali Kelas XI MIPA 1', 'meta' => 'III/d · NIP 19820304 200904 2 001', 'cat' => 'bahasa', 'img' => 'img/guru-dian.png' ),
	array( 'name' => 'Fadli Ramadhan, S.Pd', 'role' => 'Bahasa Inggris · Pembina NSDC', 'meta' => 'IV/a · NIP 19790817 200501 1 002', 'cat' => 'bahasa', 'img' => 'img/kepala-sekolah.png' ),
	array( 'name' => 'Dr. Nining Marlina, M.Si', 'role' => 'Biologi · Pembina OSN IPA', 'meta' => 'IV/b · NIP 19721102 199702 2 001', 'cat' => 'mipa', 'img' => 'img/guru-dinda.png' ),
	array( 'name' => 'Rina Puspitasari, M.Pd', 'role' => 'Koordinator Bimbingan Konseling', 'meta' => 'III/c · NIP 19860514 201101 2 007', 'cat' => 'ips', 'img' => 'img/guru-dinda.png' ),
	array( 'name' => 'Dinda Oktaviani, M.Pd', 'role' => 'Matematika · Pembina Olimpiade', 'meta' => 'III/b · NIP 19830512 201001 2 003', 'cat' => 'mipa', 'img' => 'img/guru-dinda.png' ),
	array( 'name' => 'Hendra Kusuma, S.E., M.Pd', 'role' => 'Ekonomi · Wali Kelas XI IPS 1', 'meta' => 'III/d · NIP 19800419 200801 1 006', 'cat' => 'ips', 'img' => 'img/staf-rizky.png' ),
	array( 'name' => 'Agung Prabowo, S.Pd', 'role' => 'Sejarah Indonesia · Wali Kelas X-2', 'meta' => 'III/c · NIP 19870911 201212 1 002', 'cat' => 'ips', 'img' => 'img/staf-rizky.png' ),
);
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-guru">
				<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-pill-btn is-active">Staf Pengajar (75 Guru)</a>
				<a href="<?php echo sman1_url( '/staf-tendik' ); ?>" class="ws-pill-btn ws-pill-btn-white">Staf Tendik (18 Pegawai)</a>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="all">Semua Mapel</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="mipa">MIPA</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="ips">IPS &amp; BK</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="bahasa">Bahasa &amp; Seni</button>
			</div>

			<div class="ws-search-field">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				<input type="search" placeholder="Cari nama guru atau mapel..." data-search-target="grid-guru" aria-label="Cari staf pengajar">
			</div>
		</div>

		<div class="ws-grid-3 reveal-up" id="grid-guru">
			<?php foreach ( $teachers as $t ) : ?>
				<div class="ws-card" data-cat="<?php echo esc_attr( $t['cat'] ); ?>" style="display:flex; align-items:center; gap:16px; padding:20px;">
					<img src="<?php echo sman1_asset( $t['img'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" class="ws-staff-avatar" style="width:68px; height:68px;">
					<div>
						<h3 style="font-size:15.5px; margin-bottom:4px;"><?php echo esc_html( $t['name'] ); ?></h3>
						<span class="ws-staff-role" style="margin-bottom:3px;"><?php echo esc_html( $t['role'] ); ?></span>
						<span class="ws-staff-nip"><?php echo esc_html( $t['meta'] ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div id="grid-guru-empty" class="ws-card-soft" style="display:none; text-align:center; margin-top:20px;">Data guru tidak ditemukan.</div>
	</div>
</section>

<?php
get_footer();
