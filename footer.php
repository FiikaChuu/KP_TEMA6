<?php
/**
 * Site Footer & Shared Modals — Tema 06 Aero-Prism 3D Spatial Campus
 *
 * @package SMAN_1_Namakota
 */

$current_slug = sman1_current_slug();
?>
</main>

<!-- DARK OCEANIC FOOTER (4173:640 — zero child detail links) -->
<footer class="ws-footer">
	<div class="ws-container">
		<div class="ws-footer-grid">
			<div>
				<div class="ws-footer-brand">SMA Negeri 1 Namakota</div>
				<p class="ws-footer-addr">
					Jl. Pendidikan No. 123, Kota Namakota, Jawa Barat 12345 &middot; (021) 1234-5678<br>
					NPSN 20219304 &middot; Akreditasi A (Unggul)
				</p>
				<?php if ( $current_slug !== 'beranda' ) : ?>
					<a href="<?php echo sman1_url( '/' ); ?>" class="ws-btn ws-btn-accent ws-btn-sm">&larr; Kembali ke Beranda</a>
				<?php endif; ?>
			</div>

			<div class="ws-footer-col">
				<h4>Profil &amp; Unit Kerja</h4>
				<ul class="ws-footer-links">
					<li><a href="<?php echo sman1_url( '/profil' ); ?>">Profil Sekolah</a></li>
					<li><a href="<?php echo sman1_url( '/identitas' ); ?>">Identitas &amp; Visi Misi</a></li>
					<li><a href="<?php echo sman1_url( '/sejarah' ); ?>">Sejarah &amp; Struktur Organisasi</a></li>
					<li><a href="<?php echo sman1_url( '/kurikulum' ); ?>">Wakasek Kurikulum &amp; Kesiswaan</a></li>
					<li><a href="<?php echo sman1_url( '/humas' ); ?>">Wakasek Humas &amp; Sarpras</a></li>
					<li><a href="<?php echo sman1_url( '/staf-pengajar' ); ?>">Staf Pengajar, Tendik, Wali Kelas &amp; BK</a></li>
				</ul>
			</div>

			<div class="ws-footer-col">
				<h4>Akademik &amp; Layanan Portal</h4>
				<ul class="ws-footer-links">
					<li><a href="<?php echo sman1_url( '/ppdb' ); ?>">PPDB 2026/2027</a></li>
					<li><a href="<?php echo sman1_url( '/kelulusan' ); ?>">Cek Kelulusan NISN</a></li>
					<li><a href="<?php echo sman1_url( '/agenda' ); ?>">Agenda &amp; Kalender Akademik</a></li>
					<li><a href="<?php echo sman1_url( '/berita' ); ?>">Berita, Artikel &amp; Informasi</a></li>
					<li><a href="<?php echo sman1_url( '/fasilitas' ); ?>">Fasilitas Kampus &amp; Ekstrakurikuler</a></li>
					<li><a href="<?php echo sman1_url( '/galeri' ); ?>">Galeri, Alumni, Dokumen &amp; Kontak</a></li>
				</ul>
			</div>

			<div class="ws-footer-col">
				<h4>Tautan Dinas &amp; Statistik</h4>
				<ul class="ws-footer-links">
					<li><a href="https://dapo.kemdikbud.go.id" target="_blank" rel="noopener">Dapodikdasmen &middot; Kemendikbud</a></li>
					<li><a href="https://info.gtk.kemdikbud.go.id" target="_blank" rel="noopener">Informasi GTK &middot; Verval PTK</a></li>
					<li><a href="https://nisn.data.kemdikbud.go.id" target="_blank" rel="noopener">Informasi NISN &middot; Verval PD</a></li>
					<li>Users Online: 5 &middot; Visitors Hari Ini: 39</li>
					<li>Total Visitors: 5.001 &middot; Views: 15.348</li>
				</ul>
			</div>
		</div>

		<div class="ws-footer-bottom">
			<span>&copy; 2026 SMA Negeri 1 Namakota &mdash; Websekolah.co.id</span>
			<span>Aero-Prism 3D Spatial Campus &middot; Akreditasi A</span>
		</div>
	</div>
</footer>

<!-- SHARED VIDEO PROFIL MODAL -->
<div class="ws-modal" id="ws-video-modal" role="dialog" aria-modal="true" aria-labelledby="ws-video-modal-title" aria-hidden="true">
	<div class="ws-modal-dialog">
		<div class="ws-modal-head">
			<h3 id="ws-video-modal-title">Video Profil SMA Negeri 1 Namakota (04:18)</h3>
			<button type="button" class="ws-modal-close" data-modal-close aria-label="Tutup Video">
				<i class="fa-solid fa-xmark" aria-hidden="true"></i>
			</button>
		</div>
		<div class="ws-modal-body">
			<div style="position:relative; border-radius:12px; overflow:hidden; background:#031220;">
				<img src="<?php echo sman1_asset( 'img/video-profil.png' ); ?>" alt="Cuplikan Video Profil Sekolah" style="width:100%; height:380px; object-fit:cover; opacity:0.85;">
				<div style="position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; background:rgba(7,27,46,0.45); padding:24px; text-align:center;">
					<span class="ws-chip ws-chip-accent">HD 1080p &middot; Liputan Resmi Kampus</span>
					<p style="max-width:460px; color:#e2e8f0; font-size:14px;">Menampilkan fasilitas 45 ruang kelas interaktif, 3 laboratorium sains SNI, Lab CBT 120 PC, Perpustakaan Digital, dan prestasi siswa tingkat nasional.</p>
					<a href="<?php echo sman1_url( '/galeri' ); ?>" class="ws-btn ws-btn-accent ws-btn-sm">Buka Arsip Galeri &amp; Dokumentasi &rarr;</a>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- SHARED PHOTO LIGHTBOX MODAL -->
<div class="ws-modal" id="ws-lightbox-modal" role="dialog" aria-modal="true" aria-labelledby="ws-lb-title" aria-hidden="true">
	<div class="ws-modal-dialog">
		<div class="ws-modal-head">
			<h3 id="ws-lb-title">Pratinjau Album Galeri</h3>
			<button type="button" class="ws-modal-close" data-modal-close aria-label="Tutup Galeri">
				<i class="fa-solid fa-xmark" aria-hidden="true"></i>
			</button>
		</div>
		<div class="ws-modal-body">
			<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Pratinjau Album Galeri" id="ws-lb-img" class="ws-lightbox-img">
			<p id="ws-lb-caption" style="font-size:13.5px; color:#cbd5e1;"></p>
			<div class="ws-lightbox-nav">
				<button type="button" class="ws-btn ws-btn-dark ws-btn-sm" id="ws-lb-prev">&larr; Sebelumnya</button>
				<span id="ws-lb-counter" style="font-size:12px; color:#94a3b8; font-weight:600;">1 / 1</span>
				<button type="button" class="ws-btn ws-btn-accent ws-btn-sm" id="ws-lb-next">Berikutnya &rarr;</button>
			</div>
		</div>
	</div>
</div>

<!-- TOAST FEEDBACK -->
<div class="ws-toast" id="ws-toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
