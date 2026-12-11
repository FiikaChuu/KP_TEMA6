<?php
/**
 * Template Name: Halaman PPDB Online 2026/2027 (02-P24)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'PPDB Online 2026/2027',
	'subtitle'   => 'Informasi jalur zonasi, prestasi, afirmasi, daya tampung 360 kursi & formulir pendaftaran resmi.',
	'group'      => 'standalone',
	'active'     => 'ppdb',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'PPDB Online 2026/2027' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid">
			<div class="ws-card reveal-up">
				<h2 style="font-size:22px; margin-bottom:6px;">Formulir Pendaftaran PPDB 2026/2027</h2>
				<p style="font-size:13.5px; color:var(--text-secondary); margin-bottom:22px;">Lengkapi data calon peserta didik SMA Negeri 1 Namakota sesuai ijazah SMP/MTs.</p>

				<form id="ws-ppdb-form">
					<div class="ws-form-group">
						<label class="ws-form-label" for="ppdb-nama">Nama Lengkap</label>
						<input type="text" id="ppdb-nama" class="ws-form-control" placeholder="Contoh: Dimas Pratama Putra" required>
					</div>

					<div class="ws-grid-2" style="gap:14px;">
						<div class="ws-form-group">
							<label class="ws-form-label" for="ppdb-nisn">NISN (10 Digit)</label>
							<input type="text" id="ppdb-nisn" class="ws-form-control" placeholder="0098412755" pattern="[0-9]{10}" maxlength="10" required>
						</div>
						<div class="ws-form-group">
							<label class="ws-form-label" for="ppdb-jalur">Jalur Pendaftaran</label>
							<select id="ppdb-jalur" class="ws-form-control" required>
								<option value="Zonasi (50%)">Jalur Zonasi (50%)</option>
								<option value="Prestasi Rapor & OSN (30%)">Jalur Prestasi Rapor &amp; OSN (30%)</option>
								<option value="Afirmasi & Mutasi (20%)">Jalur Afirmasi &amp; Mutasi (20%)</option>
							</select>
						</div>
					</div>

					<div class="ws-form-group">
						<label class="ws-form-label" for="ppdb-asal">Asal Sekolah (SMP/MTs)</label>
						<input type="text" id="ppdb-asal" class="ws-form-control" placeholder="Contoh: SMP Negeri 2 Namakota" required>
					</div>

					<div class="ws-form-group">
						<label class="ws-form-label" for="ppdb-minat">Peminatan SMA (Kurikulum Merdeka)</label>
						<select id="ppdb-minat" class="ws-form-control" required>
							<option value="MIPA (Matematika & Ilmu Pengetahuan Alam)">MIPA (Matematika &amp; Ilmu Pengetahuan Alam)</option>
							<option value="IPS (Ilmu Pengetahuan Sosial)">IPS (Ilmu Pengetahuan Sosial)</option>
							<option value="Bahasa & Budaya">Bahasa &amp; Budaya</option>
						</select>
					</div>

					<button type="submit" class="ws-btn ws-btn-primary" style="width:100%;">Kirim Pendaftaran PPDB &rarr;</button>
				</form>

				<div id="ws-ppdb-receipt" class="ws-alert ws-alert-success" style="margin-top:18px;">
					<strong>Pendaftaran PPDB Berhasil Tercatat!</strong>
					<p id="ws-ppdb-receipt-text" style="font-size:13px; margin-top:6px;"></p>
				</div>
			</div>

			<div style="display:flex; flex-direction:column; gap:18px;" class="reveal-up">
				<div class="ws-stat-box ws-stat-box-dark" style="padding:28px;">
					<span class="ws-chip ws-chip-accent" style="align-self:flex-start; margin-bottom:10px;">KUOTA TOTAL &middot; 360 KURSI</span>
					<h2 style="color:#ffffff; font-size:22px; margin-bottom:14px;">Jalur &amp; Kuota PPDB 2026/2027</h2>

					<div style="display:flex; flex-direction:column; gap:12px;">
						<div class="ws-prestasi-item" style="justify-content:space-between;">
							<div>
								<span class="ws-prestasi-meta">Zonasi (50%)</span>
								<span class="ws-prestasi-name">180 Kursi &middot; 15&ndash;22 Jun 2026</span>
							</div>
							<span class="ws-chip ws-chip-accent">50%</span>
						</div>
						<div class="ws-prestasi-item" style="justify-content:space-between;">
							<div>
								<span class="ws-prestasi-meta">Prestasi (30%)</span>
								<span class="ws-prestasi-name">108 Kursi &middot; Rapor &amp; Sertifikat OSN</span>
							</div>
							<span class="ws-chip">30%</span>
						</div>
						<div class="ws-prestasi-item" style="justify-content:space-between;">
							<div>
								<span class="ws-prestasi-meta">Afirmasi &amp; Mutasi (20%)</span>
								<span class="ws-prestasi-name">72 Kursi &middot; KIP/PKH &amp; Tugas Orang Tua</span>
							</div>
							<span class="ws-chip">20%</span>
						</div>
					</div>
				</div>

				<div class="ws-card-soft" style="display:flex; flex-direction:column; gap:12px;">
					<h3 style="font-size:17px;">Berkas &amp; Panduan Resmi PPDB</h3>
					<p style="font-size:13px; color:var(--text-secondary);">Siapkan scan Kartu Keluarga, Rapor Semester 1&ndash;5, Akta Kelahiran, dan Surat Keterangan Lulus SMP/MTs sebelum verifikasi berkas.</p>
					<div style="display:flex; gap:10px; flex-wrap:wrap;">
						<a href="<?php echo sman1_url( '/dokumen' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">Unduh Panduan PPDB &rarr;</a>
						<a href="<?php echo sman1_url( '/kontak' ); ?>" class="ws-btn ws-btn-outline ws-btn-sm">Tanya Panitia PPDB</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var form = document.getElementById('ws-ppdb-form');
	if (!form) return;
	form.addEventListener('submit', function(e) {
		e.preventDefault();
		var nama = document.getElementById('ppdb-nama').value.trim();
		var nisn = document.getElementById('ppdb-nisn').value.trim();
		var jalur = document.getElementById('ppdb-jalur').value;
		var minat = document.getElementById('ppdb-minat').value;
		var noReg = 'PPDB-2026-' + Math.floor(10000 + Math.random() * 89999);
		document.getElementById('ws-ppdb-receipt-text').textContent = 'Nomor Registrasi: ' + noReg + ' · ' + nama + ' (NISN ' + nisn + ') · ' + jalur + ' · Peminatan ' + minat + '.';
		document.getElementById('ws-ppdb-receipt').classList.add('is-visible');
		if (window.wsShowToast) window.wsShowToast('Pendaftaran ' + noReg + ' berhasil dikirim!');
		form.reset();
	});
});
</script>

<?php
get_footer();
