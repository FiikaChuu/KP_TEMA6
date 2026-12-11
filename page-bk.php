<?php
/**
 * Template Name: Halaman Bimbingan Konseling (02-P13)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Bimbingan Konseling (BK)',
	'subtitle'   => 'Layanan konseling akademik, pemetaan SNBP/SNBT, psikologi siswa & janji temu.',
	'group'      => 'unit',
	'active'     => 'bk',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Unit Kerja', 'url' => '/kurikulum' ),
		array( 'label' => 'Bimbingan Konseling' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid">
			<div style="display:flex; flex-direction:column; gap:18px;" class="reveal-up">
				<div class="ws-card-soft" style="display:flex; align-items:center; gap:18px;">
					<img src="<?php echo sman1_asset( 'img/guru-dinda.png' ); ?>" alt="Rina Puspitasari, M.Pd" class="ws-staff-avatar" style="width:74px; height:74px;">
					<div>
						<span class="ws-chip ws-chip-primary" style="margin-bottom:6px;">KOORDINATOR BK</span>
						<h2 style="font-size:20px;">Rina Puspitasari, M.Pd</h2>
						<p style="font-size:12.5px; color:var(--text-secondary);">III/c &middot; NIP 19860514 201101 2 007 &middot; Ruang BK Gedung A Lantai 1</p>
					</div>
				</div>

				<div class="ws-grid-2">
					<div class="ws-card" style="padding:20px;">
						<h3 style="font-size:16px; margin-bottom:6px;">Konseling Akademik</h3>
						<p style="font-size:13px; color:var(--text-secondary);">Pendampingan pemilihan mata pelajaran peminatan Fase F (MIPA, IPS &amp; Bahasa).</p>
					</div>
					<div class="ws-card" style="padding:20px;">
						<h3 style="font-size:16px; margin-bottom:6px;">Pemetaan SNBP &amp; SNBT</h3>
						<p style="font-size:13px; color:var(--text-secondary);">Analisis tren nilai rapor semester 1&ndash;5 dan simulasi daya tampung PTN pilihan.</p>
					</div>
					<div class="ws-card" style="padding:20px;">
						<h3 style="font-size:16px; margin-bottom:6px;">Konseling Psikologis</h3>
						<p style="font-size:13px; color:var(--text-secondary);">Sesi privat yang aman dan terjaga kerahasiaannya bersama konselor bersertifikat.</p>
					</div>
					<div class="ws-card" style="padding:20px;">
						<h3 style="font-size:16px; margin-bottom:6px;">Konsultasi Orang Tua</h3>
						<p style="font-size:13px; color:var(--text-secondary);">Kolaborasi aktif antara wali murid, wali kelas, dan guru BK untuk perkembangan siswa.</p>
					</div>
				</div>
			</div>

			<div class="ws-card reveal-up">
				<h2 style="font-size:21px; margin-bottom:6px;">Ajukan Jadwal Konseling BK</h2>
				<p style="font-size:13px; color:var(--text-secondary); margin-bottom:20px;">Tentukan jadwal sesi tatap muka atau daring bersama tim konselor sekolah.</p>

				<form id="ws-bk-form">
					<div class="ws-form-group">
						<label class="ws-form-label" for="bk-nama">Nama Siswa &amp; Kelas</label>
						<input type="text" id="bk-nama" class="ws-form-control" placeholder="Contoh: Rania Putri · XII MIPA 1" required>
					</div>
					<div class="ws-form-group">
						<label class="ws-form-label" for="bk-topik">Topik Konseling</label>
						<select id="bk-topik" class="ws-form-control" required>
							<option value="Pemetaan Jurusan SNBP & UTBK 2026">Pemetaan Jurusan SNBP &amp; UTBK 2026</option>
							<option value="Pemilihan Peminatan Fase F">Pemilihan Peminatan Fase F (MIPA/IPS/Bahasa)</option>
							<option value="Konseling Pribadi & Belajar">Konseling Pribadi &amp; Strategi Belajar</option>
							<option value="Konsultasi Orang Tua">Konsultasi Orang Tua / Wali Murid</option>
						</select>
					</div>
					<div class="ws-form-group">
						<label class="ws-form-label" for="bk-waktu">Pilihan Hari &amp; Jam</label>
						<input type="text" id="bk-waktu" class="ws-form-control" value="Kamis, 13.30 WIB · Ruang BK 1" required>
					</div>
					<button type="submit" class="ws-btn ws-btn-primary" style="width:100%;">Konfirmasi Jadwal Konseling &rarr;</button>
				</form>

				<div id="ws-bk-success" class="ws-alert ws-alert-success" style="margin-top:16px;">
					<strong>Permohonan Jadwal Diterima!</strong>
					<p id="ws-bk-summary" style="font-size:13px; margin-top:4px;"></p>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var form = document.getElementById('ws-bk-form');
	if (!form) return;
	form.addEventListener('submit', function(e) {
		e.preventDefault();
		var nama = document.getElementById('bk-nama').value.trim();
		var topik = document.getElementById('bk-topik').value;
		var waktu = document.getElementById('bk-waktu').value.trim();
		var box = document.getElementById('ws-bk-success');
		document.getElementById('ws-bk-summary').textContent = nama + ' — ' + topik + ' (' + waktu + '). Guru BK akan mengonfirmasi via WhatsApp/Email.';
		box.classList.add('is-visible');
		if (window.wsShowToast) window.wsShowToast('Jadwal konseling BK berhasil diajukan.');
		form.reset();
	});
});
</script>

<?php
get_footer();
