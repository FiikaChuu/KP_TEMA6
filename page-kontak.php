<?php
/**
 * Template Name: Halaman Kontak & Peta Lokasi (02-P26)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Kontak & Peta Lokasi',
	'subtitle'   => 'Alamat kampus, telepon/WhatsApp layanan, email resmi, jam operasional & navigasi Maps.',
	'group'      => 'lainnya',
	'active'     => 'kontak',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Lainnya', 'url' => '/berita' ),
		array( 'label' => 'Kontak & Lokasi' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid">
			<div class="ws-grid-2 reveal-up" style="gap:16px;">
				<div class="ws-card" style="padding:22px;">
					<span class="ws-chip" style="margin-bottom:10px;">ALAMAT KAMPUS</span>
					<h3 style="font-size:16.5px; margin-bottom:6px;">SMA Negeri 1 Namakota</h3>
					<p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6;">Jl. Pendidikan No. 123, Kel. Cerdas, Kec. Pintar, Kota Namakota, Jawa Barat 12345</p>
				</div>

				<div class="ws-card" style="padding:22px;">
					<span class="ws-chip" style="margin-bottom:10px;">TELEPON &amp; WHATSAPP</span>
					<h3 style="font-size:16.5px; margin-bottom:6px;">(021) 1234-5678</h3>
					<p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6;">WhatsApp Humas &amp; PPDB:<br>0812-3456-1985</p>
				</div>

				<div class="ws-card" style="padding:22px;">
					<span class="ws-chip" style="margin-bottom:10px;">EMAIL RESMI</span>
					<h3 style="font-size:16.5px; margin-bottom:6px;">admin@namasekolah.sch.id</h3>
					<p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6;">info@sman1namakota.sch.id<br>ppdb@sman1namakota.sch.id</p>
				</div>

				<div class="ws-card" style="padding:22px;">
					<span class="ws-chip" style="margin-bottom:10px;">JAM LAYANAN</span>
					<h3 style="font-size:16.5px; margin-bottom:6px;">Senin &ndash; Jumat</h3>
					<p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6;">07.00 &ndash; 15.30 WIB<br>Sabtu: Kegiatan Ekstrakurikuler</p>
				</div>
			</div>

			<div class="ws-card reveal-up" style="padding:0; overflow:hidden; display:flex; flex-direction:column;">
				<div style="position:relative; min-height:280px; flex:1; background:var(--bg-dark);">
					<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Lokasi Kampus SMAN 1 Namakota" style="width:100%; height:100%; min-height:280px; object-fit:cover; opacity:0.65;">
					<div style="position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:24px; text-align:center; background:rgba(7,27,46,0.45);">
						<div style="background:#ffffff; border-radius:16px; padding:20px 26px; max-width:340px; box-shadow:var(--shadow-lg);">
							<span class="ws-chip ws-chip-primary" style="margin-bottom:8px;">LOKASI KAMPUS</span>
							<h3 style="font-size:18px; margin-bottom:4px;">SMA Negeri 1 Namakota</h3>
							<p style="font-size:12px; color:var(--text-secondary); margin-bottom:14px;">Koordinat: -6.914744, 107.609810</p>
							<a href="https://maps.google.com/?q=-6.914744,107.609810" target="_blank" rel="noopener" class="ws-btn ws-btn-primary ws-btn-sm">Buka Google Maps &rarr;</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
