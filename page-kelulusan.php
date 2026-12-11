<?php
/**
 * Template Name: Halaman Cek Status Kelulusan NISN (02-P23)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Cek Status Kelulusan NISN',
	'subtitle'   => 'Verifikasi kelulusan peserta didik kelas XII secara daring & unduh SKL resmi.',
	'group'      => 'lainnya',
	'active'     => 'kelulusan',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Lainnya', 'url' => '/berita' ),
		array( 'label' => 'Cek Kelulusan' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container" style="max-width:780px;">
		<div class="ws-card reveal-up">
			<div style="text-align:center; margin-bottom:24px;">
				<span class="ws-chip ws-chip-primary" style="margin-bottom:10px;">TAHUN PELAJARAN 2025/2026</span>
				<h2 style="font-size:24px; margin-bottom:6px;">Verifikasi Kelulusan Kelas XII</h2>
				<p style="font-size:13.5px; color:var(--text-secondary);">Masukkan 10 digit NISN resmi Kemendikbudristek untuk menampilkan Surat Keterangan Lulus (SKL).</p>
			</div>

			<form id="ws-kelulusan-form">
				<div class="ws-grid-2" style="gap:16px;">
					<div class="ws-form-group">
						<label class="ws-form-label" for="kel-nisn">NISN (10 Digit)</label>
						<input type="text" id="kel-nisn" class="ws-form-control" value="0084921034" pattern="[0-9]{10}" maxlength="10" required style="letter-spacing:1.5px; font-weight:700;">
					</div>
					<div class="ws-form-group">
						<label class="ws-form-label" for="kel-tgl">Tanggal Lahir</label>
						<input type="text" id="kel-tgl" class="ws-form-control" value="14 / 08 / 2008" required>
					</div>
				</div>

				<button type="submit" class="ws-btn ws-btn-primary" style="width:100%;">Periksa Hasil Verifikasi &rarr;</button>
			</form>

			<div id="ws-kel-loading" style="display:none; text-align:center; padding:28px 0; color:var(--brand-primary); font-weight:600;">
				<i class="fa-solid fa-circle-notch fa-spin" style="font-size:28px; margin-bottom:10px; display:block;" aria-hidden="true"></i>
				Memeriksa basis data kelulusan SMAN 1 Namakota...
			</div>

			<div id="ws-kel-result" class="ws-alert ws-alert-success is-visible" style="margin-top:22px;">
				<div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
					<img src="<?php echo sman1_asset( 'icons/icon-check.svg' ); ?>" alt="" width="18" height="18">
					<strong style="font-family:var(--font-heading); font-size:14px; letter-spacing:0.03em;">HASIL VERIFIKASI RESMI &middot; DINYATAKAN LULUS</strong>
				</div>
				<p id="ws-kel-name" style="font-size:15px; font-weight:700; color:#14532d; margin-bottom:4px;">Rania Putri Maharani &middot; XII MIPA 1 &middot; NISN 0084921034</p>
				<p style="font-size:13px; color:#166534; margin-bottom:14px;">No. SKL: 421.3/118/SMAN1/2026 &middot; Rata-Rata Nilai Ijazah: 92,40</p>
				<div style="display:flex; gap:10px; flex-wrap:wrap;">
					<button type="button" class="ws-btn ws-btn-primary ws-btn-sm" onclick="window.print()">Unduh / Cetak SKL Resmi &darr;</button>
					<a href="<?php echo sman1_url( '/dokumen' ); ?>" class="ws-btn ws-btn-outline ws-btn-sm">Prosedur Legalisir Ijazah</a>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var form = document.getElementById('ws-kelulusan-form');
	if (!form) return;
	form.addEventListener('submit', function(e) {
		e.preventDefault();
		var nisn = document.getElementById('kel-nisn').value.trim();
		var load = document.getElementById('ws-kel-loading');
		var res = document.getElementById('ws-kel-result');
		var nameEl = document.getElementById('ws-kel-name');
		res.classList.remove('is-visible');
		load.style.display = 'block';
		setTimeout(function() {
			load.style.display = 'none';
			var siswa = nisn === '0084921034' ? 'Rania Putri Maharani · XII MIPA 1' : 'Peserta Didik Terverifikasi · Kelas XII';
			nameEl.textContent = siswa + ' · NISN ' + nisn;
			res.classList.add('is-visible');
			if (window.wsShowToast) window.wsShowToast('Verifikasi NISN ' + nisn + ' berhasil.');
		}, 450);
	});
});
</script>

<?php
get_footer();
