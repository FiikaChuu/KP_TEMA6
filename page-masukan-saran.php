<?php
/**
 * Template Name: Halaman Masukan & Saran (02-P25)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Masukan & Saran',
	'subtitle'   => 'Kanal aspirasi resmi bagi orang tua, peserta didik, alumni & masyarakat umum.',
	'group'      => 'lainnya',
	'active'     => 'masukan-saran',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Lainnya', 'url' => '/berita' ),
		array( 'label' => 'Masukan & Saran' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid" style="grid-template-columns:minmax(0, 1.4fr) minmax(0, 1fr);">
			<div class="ws-card reveal-up">
				<h2 style="font-size:22px; margin-bottom:6px;">Form Aspirasi, Masukan &amp; Saran</h2>
				<p style="font-size:13.5px; color:var(--text-secondary); margin-bottom:20px;">Sampaikan kritik konstruktif, usulan peningkatan layanan, atau laporan kendala sekolah.</p>

				<form id="ws-masukan-form">
					<div class="ws-grid-2" style="gap:14px;">
						<div class="ws-form-group">
							<label class="ws-form-label" for="ms-nama">Nama Pengirim</label>
							<input type="text" id="ms-nama" class="ws-form-control" placeholder="Hendro Wijaya" required>
						</div>
						<div class="ws-form-group">
							<label class="ws-form-label" for="ms-email">Email / WhatsApp</label>
							<input type="email" id="ms-email" class="ws-form-control" placeholder="hendro@email.id" required>
						</div>
					</div>

					<div class="ws-form-group">
						<label class="ws-form-label" for="ms-kat">Kategori Aspirasi</label>
						<select id="ms-kat" class="ws-form-control" required>
							<option value="Fasilitas & Perpustakaan">Fasilitas &amp; Perpustakaan</option>
							<option value="Kurikulum & Pembelajaran">Kurikulum &amp; Pembelajaran</option>
							<option value="Layanan Tata Usaha & PPDB">Layanan Tata Usaha &amp; PPDB</option>
							<option value="Kesiswaan & Ekstrakurikuler">Kesiswaan &amp; Ekstrakurikuler</option>
						</select>
					</div>

					<div class="ws-form-group">
						<label class="ws-form-label" for="ms-pesan">Pesan / Saran</label>
						<textarea id="ms-pesan" class="ws-form-control" placeholder="Mohon perpanjangan jam perpustakaan hingga 17.00 WIB menjelang UTBK." required></textarea>
					</div>

					<button type="submit" class="ws-btn ws-btn-primary" style="width:100%;">Kirim Masukan &rarr;</button>
				</form>

				<div id="ws-masukan-ok" class="ws-alert ws-alert-success" style="margin-top:16px;">
					<strong>Terima kasih!</strong> Masukan Anda telah diteruskan ke Wakasek Humas untuk ditindaklanjuti dalam maksimal 2&times;24 jam kerja.
				</div>
			</div>

			<div style="display:flex; flex-direction:column; gap:18px;" class="reveal-up">
				<div class="ws-stat-box ws-stat-box-dark" style="padding:28px;">
					<span class="ws-chip ws-chip-accent" style="align-self:flex-start; margin-bottom:10px;">TRANSPARANSI LAYANAN</span>
					<h3 style="color:#ffffff; font-size:20px; margin-bottom:8px;">Tindak Lanjut Maksimal 2&times;24 Jam Kerja</h3>
					<p style="font-size:13.5px; color:#cbd5e1; line-height:1.65;">Setiap aspirasi dicatat dan ditelaah langsung oleh tim Wakasek Humas dengan jaminan kerahasiaan identitas pelapor.</p>
				</div>

				<div class="ws-card-soft">
					<h3 style="font-size:16.5px; margin-bottom:8px;">Butuh Respon Cepat?</h3>
					<p style="font-size:13px; color:var(--text-secondary); margin-bottom:14px;">Hubungi layanan informasi resmi pada hari Senin&ndash;Jumat pukul 07.00&ndash;15.30 WIB.</p>
					<a href="<?php echo sman1_url( '/kontak' ); ?>" class="ws-btn ws-btn-outline ws-btn-sm">Lihat Kontak &amp; Peta Kampus &rarr;</a>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
	var form = document.getElementById('ws-masukan-form');
	if (!form) return;
	form.addEventListener('submit', function(e) {
		e.preventDefault();
		document.getElementById('ws-masukan-ok').classList.add('is-visible');
		if (window.wsShowToast) window.wsShowToast('Masukan & saran Anda berhasil dikirim.');
		form.reset();
	});
});
</script>

<?php
get_footer();
