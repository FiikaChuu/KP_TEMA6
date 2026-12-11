<?php
/**
 * Template Name: Halaman Agenda & Kalender Akademik (02-P14)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Agenda & Kalender Akademik',
	'subtitle'   => 'Jadwal kegiatan resmi sekolah, kalender semester ganjil 2026/2027 & cetak agenda.',
	'group'      => 'standalone',
	'active'     => 'agenda',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Agenda & Kalender Akademik' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="agenda-full-list">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua Agenda</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="kegiatan">Kegiatan</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="ujian">Ujian</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="libur">Libur Nasional</button>
			</div>

			<div style="display:flex; gap:10px; flex-wrap:wrap;">
				<a href="<?php echo sman1_url( '/dokumen' ); ?>" class="ws-btn ws-btn-outline ws-btn-sm ws-btn-print-hide">Unduh PDF Kalender &darr;</a>
				<button type="button" class="ws-btn ws-btn-primary ws-btn-sm ws-btn-print-hide" onclick="window.print()">Cetak Agenda</button>
			</div>
		</div>

		<div class="ws-agenda-layout">
			<div class="ws-agenda-list reveal-up" id="agenda-full-list">
				<div class="ws-agenda-row" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">13</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info">
						<h3>Hari Pertama Masuk Sekolah TP 2026/2027</h3>
						<p>Lapangan Utama &middot; 07.00&ndash;12.00 WIB &middot; Seluruh Kelas X, XI, XII</p>
					</div>
					<span class="ws-chip">Kegiatan</span>
				</div>

				<div class="ws-agenda-row" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">13&ndash;15</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info">
						<h3>MPLS Siswa Baru Tahun Pelajaran 2026/2027</h3>
						<p>Lapangan Utama &amp; Auditorium &middot; 07.00&ndash;13.00 WIB &middot; Kelas X</p>
					</div>
					<span class="ws-chip">Kegiatan</span>
				</div>

				<div class="ws-agenda-row" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">22</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info">
						<h3>Rapat Pleno Komite &amp; Orang Tua Siswa</h3>
						<p>Auditorium SMAN 1 &middot; 08.30&ndash;11.30 WIB</p>
					</div>
					<span class="ws-chip">Kegiatan</span>
				</div>

				<div class="ws-agenda-row" data-cat="libur">
					<div class="ws-agenda-date is-holiday"><span class="ws-agenda-day">27</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info">
						<h3>Libur Tahun Baru Islam 1448 H</h3>
						<p>Hari Libur Nasional &middot; Kegiatan KBM ditiadakan</p>
					</div>
					<span class="ws-chip ws-chip-holiday">Libur</span>
				</div>

				<div class="ws-agenda-row" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">05</span><span class="ws-agenda-mon">AGU</span></div>
					<div class="ws-agenda-info">
						<h3>Seleksi Internal OSN MIPA &amp; IPS</h3>
						<p>Lab IPA &amp; Lab Komputer CBT &middot; 08.00 WIB</p>
					</div>
					<span class="ws-chip">Kegiatan</span>
				</div>

				<div class="ws-agenda-row" data-cat="libur">
					<div class="ws-agenda-date is-holiday"><span class="ws-agenda-day">17</span><span class="ws-agenda-mon">AGU</span></div>
					<div class="ws-agenda-info">
						<h3>Upacara &amp; Peringatan HUT Kemerdekaan RI ke-81</h3>
						<p>Lapangan Upacara SMAN 1 Namakota &middot; 07.00 WIB</p>
					</div>
					<span class="ws-chip ws-chip-holiday">Libur</span>
				</div>

				<div class="ws-agenda-row" data-cat="ujian">
					<div class="ws-agenda-date"><span class="ws-agenda-day">21&ndash;26</span><span class="ws-agenda-mon">SEP</span></div>
					<div class="ws-agenda-info">
						<h3>Penilaian Tengah Semester (PTS) Ganjil</h3>
						<p>Ruang Kelas &amp; Lab Komputer CBT &middot; 07.30 WIB</p>
					</div>
					<span class="ws-chip">Ujian</span>
				</div>

				<div class="ws-agenda-row" data-cat="ujian">
					<div class="ws-agenda-date"><span class="ws-agenda-day">30</span><span class="ws-agenda-mon">NOV</span></div>
					<div class="ws-agenda-info">
						<h3>Penilaian Akhir Semester (PAS) Ganjil 2026/2027</h3>
						<p>30 November &ndash; 9 Desember 2026 &middot; Kelas X, XI, XII</p>
					</div>
					<span class="ws-chip">Ujian</span>
				</div>
			</div>

			<div class="ws-calendar-card reveal-up">
				<div class="ws-calendar-title">Juli 2026 &middot; Kalender Akademik</div>
				<div class="ws-cal-weekdays">
					<span class="ws-cal-weekday">Sn</span><span class="ws-cal-weekday">Sl</span><span class="ws-cal-weekday">Rb</span>
					<span class="ws-cal-weekday">Km</span><span class="ws-cal-weekday">Jm</span><span class="ws-cal-weekday">Sb</span><span class="ws-cal-weekday">Mg</span>
				</div>
				<div class="ws-cal-grid">
					<span class="ws-cal-cell is-muted">29</span>
					<span class="ws-cal-cell is-muted">30</span>
					<?php
					$notes = array(
						13 => '13 Jul: Hari Pertama Masuk Sekolah & Pembukaan MPLS.',
						14 => '14 Jul: MPLS Hari ke-2 (Pengenalan Kurikulum Merdeka).',
						15 => '15 Jul: MPLS Hari ke-3 & Pengukuhan Siswa Baru.',
						22 => '22 Jul: Rapat Pleno Komite & Orang Tua di Auditorium.',
						27 => '27 Jul: Libur Nasional Tahun Baru Islam 1448 H.',
					);
					for ( $d = 1; $d <= 31; $d++ ) :
						$cls = 'ws-cal-cell';
						if ( in_array( $d, array( 13, 14, 15, 22 ), true ) ) {
							$cls .= ' is-event';
						} elseif ( $d === 27 ) {
							$cls .= ' is-holiday';
						}
						$attr = isset( $notes[ $d ] ) ? ' data-cal-note="' . esc_attr( $notes[ $d ] ) . '"' : '';
						?>
						<span class="<?php echo esc_attr( $cls ); ?>"<?php echo $attr; ?>><?php echo esc_html( $d ); ?></span>
					<?php endfor; ?>
					<span class="ws-cal-cell is-muted">1</span>
					<span class="ws-cal-cell is-muted">2</span>
				</div>
				<div class="ws-cal-note" id="ws-cal-note-text">Klik tanggal bertanda biru atau oranye untuk melihat detail kegiatan.</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
