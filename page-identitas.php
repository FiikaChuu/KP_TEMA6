<?php
/**
 * Template Name: Halaman Identitas Sekolah (02-P02)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Identitas Sekolah',
	'subtitle'   => 'Data pokok resmi Kemendikbudristek, NPSN 20219304, status negeri & akreditasi A.',
	'group'      => 'profil',
	'active'     => 'identitas',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Profil Kami', 'url' => '/profil' ),
		array( 'label' => 'Identitas Sekolah' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid">
			<div class="ws-card reveal-up" style="padding:0; overflow:hidden;">
				<table class="ws-spec-table">
					<tbody>
						<tr><th>Nama Sekolah</th><td>SMA Negeri 1 Namakota</td></tr>
						<tr><th>NPSN / NSS</th><td>20219304 / 301026001001</td></tr>
						<tr><th>Status &amp; Akreditasi</th><td>Negeri &middot; Akreditasi A (Nilai 96 &middot; BAN-SM)</td></tr>
						<tr><th>SK Pendirian</th><td>No. 0219/O/1985 &middot; 17 Juli 1985</td></tr>
						<tr><th>Kurikulum</th><td>Kurikulum Merdeka (Peminatan MIPA, IPS &amp; Bahasa)</td></tr>
						<tr><th>Luas Lahan / Kelas</th><td>14.200 m&sup2; &middot; 45 Ruang Kelas Interaktif</td></tr>
						<tr><th>Alamat Kampus</th><td>Jl. Pendidikan No. 123, Kel. Cerdas, Kota Namakota, Jawa Barat 12345</td></tr>
						<tr><th>Kontak Resmi</th><td>(021) 1234-5678 &middot; admin@namasekolah.sch.id</td></tr>
					</tbody>
				</table>
			</div>

			<div style="display:flex; flex-direction:column; gap:20px;" class="reveal-up">
				<div class="ws-stat-box ws-stat-box-dark" style="padding:28px;">
					<span class="ws-chip ws-chip-accent" style="align-self:flex-start; margin-bottom:10px;">AKREDITASI A &middot; UNGGUL</span>
					<h2 style="color:#ffffff; font-size:24px; margin-bottom:8px;">Nilai Akreditasi 96 / 100</h2>
					<p style="color:#cbd5e1; font-size:13.5px; line-height:1.6;">Terdaftar resmi pada Dapodik Kemendikbudristek dan ditetapkan sebagai Sekolah Rujukan Kurikulum Merdeka dengan tata kelola layanan publik digital.</p>
				</div>

				<div class="ws-card-soft">
					<h3 style="font-size:17px; margin-bottom:10px;">Rincian Wilayah Administratif</h3>
					<ul style="display:flex; flex-direction:column; gap:8px; font-size:13.5px; color:var(--text-secondary);">
						<li><strong>Kelurahan:</strong> Cerdas &middot; Kecamatan Pintar</li>
						<li><strong>Kabupaten / Kota:</strong> Kota Namakota</li>
						<li><strong>Provinsi:</strong> Jawa Barat &middot; Kode Pos 12345</li>
						<li><strong>Koordinat:</strong> -6.914744, 107.609810</li>
					</ul>
					<div style="margin-top:16px;">
						<a href="<?php echo sman1_url( '/kontak' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">Lihat Peta &amp; Kontak &rarr;</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
