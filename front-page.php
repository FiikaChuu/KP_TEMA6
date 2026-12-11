<?php
/**
 * Front Page Template — KP TEMA 6 · Aero-Prism 3D Spatial Campus (Out-of-the-Box 3D Masterpiece)
 *
 * @package SMAN_1_Namakota
 */

get_header();
?>

<!-- ========================================================================
     SECTION 1: INTERACTIVE 3D MULTI-PLANE SPATIAL CAMPUS DIORAMA HERO
     ======================================================================== -->
<section class="ap3d-hero">
	<div class="ap3d-hero-grid-bg" aria-hidden="true"></div>
	<div class="ap3d-orbital-ring" aria-hidden="true"></div>

	<div class="ws-container ap3d-hero-layout">
		<div class="ap3d-hero-left">
			<div class="ap3d-coord-pill">
				<span class="ap3d-pulse-dot" aria-hidden="true"></span>
				<span>07&deg;15&prime;S 112&deg;45&prime;E &middot; 3D DIGITAL TWIN &middot; EST. 1985</span>
			</div>

			<h1 class="ap3d-hero-h1">Arsitektur Sains &amp; Karakter dalam <span class="ap3d-grad-text">Dimensi Baru.</span></h1>
			<p class="ap3d-hero-desc">Gerakkan kursor untuk memutar panggung arsitektur 3D SMA Negeri 1 Namakota &mdash; portal sekolah terakreditasi A (96/100) dengan 1.250 siswa aktif, laboratorium riset SNI, dan layanan PPDB digital instan.</p>

			<div class="ap3d-hero-ctas">
				<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ap3d-btn-prism">
					<span>Daftar PPDB 2026/2027</span>
					<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
				</a>
				<a href="<?php echo sman1_url( '/kelulusan' ); ?>" class="ap3d-btn-glass">
					<i class="fa-solid fa-shield-check" aria-hidden="true"></i>
					<span>Cek Kelulusan NISN</span>
				</a>
			</div>

			<!-- ONE LIVE THING: Interactive 3D Campus Layer & Camera Explorer -->
			<div class="ap3d-explorer-bar" role="group" aria-label="Mode Eksplorasi 3D Kampus">
				<span class="ap3d-explorer-label">3D LAYER EXPLORER</span>
				<div class="ap3d-mode-pills">
					<button type="button" class="ap3d-mode-btn is-active"
						data-3d-mode="fasad"
						data-3d-img="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>"
						data-3d-tag="ZONE 01 · GEDUNG UTAMA"
						data-3d-metric="45 Ruang Kelas Interaktif · Est. 1985"
						data-3d-rx="9" data-3d-ry="-15">01 &middot; Fasad Utama</button>
					<button type="button" class="ap3d-mode-btn"
						data-3d-mode="lab"
						data-3d-img="<?php echo sman1_asset( 'img/lab-komputer.png' ); ?>"
						data-3d-tag="ZONE 02 · LAB CBT & SAINS SNI"
						data-3d-metric="120 PC Core i7 · 3 Lab IPA Standar SNI"
						data-3d-rx="13" data-3d-ry="14">02 &middot; Lab Sains &amp; CBT</button>
					<button type="button" class="ap3d-mode-btn"
						data-3d-mode="perpus"
						data-3d-img="<?php echo sman1_asset( 'img/perpustakaan.png' ); ?>"
						data-3d-tag="ZONE 03 · PERPUSTAKAAN DIGITAL"
						data-3d-metric="18.500+ Buku · 4.200 E-Book & OPAC"
						data-3d-rx="-6" data-3d-ry="-12">03 &middot; Perpustakaan</button>
					<button type="button" class="ap3d-mode-btn ap3d-mode-explode"
						data-3d-mode="exploded"
						data-3d-img="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>"
						data-3d-tag="Z-AXIS EXPLODED · 4 SPATIAL PLANES"
						data-3d-metric="Z: -70px / 0px / +85px / +135px"
						data-3d-rx="18" data-3d-ry="-22">04 &middot; Exploded 3D</button>
				</div>
			</div>
		</div>

		<!-- INTERACTIVE 3D MULTI-PLANE ARCHITECTURAL STAGE -->
		<div class="ap3d-stage-wrap" id="ap3d-stage-wrap">
			<div class="ap3d-stage" id="ap3d-stage">
				<!-- Layer Z -70px: CAD Blueprint Backplane -->
				<div class="ap3d-plane-back" aria-hidden="true">
					<div class="ap3d-cad-cross"></div>
					<span class="ap3d-cad-meta">BLUEPRINT GRID &middot; ELEV +42.0M &middot; Z-DEPTH -70PX</span>
				</div>

				<!-- Layer Z 0px: Extruded 3D Architectural Campus Monolith Slab -->
				<div class="ap3d-slab">
					<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Model 3D Kampus SMA Negeri 1 Namakota" id="ap3d-slab-img" loading="eager">
					<div class="ap3d-slab-glare" aria-hidden="true"></div>
					<div class="ap3d-slab-caption">
						<span class="ap3d-mono-tag" id="ap3d-slab-tag">ZONE 01 &middot; GEDUNG UTAMA</span>
						<strong id="ap3d-slab-metric">45 Ruang Kelas Interaktif &middot; Est. 1985</strong>
					</div>
				</div>

				<!-- Layer Z +60px: Floating 3D Glass Accreditation Telemetry -->
				<div class="ap3d-float-badge">
					<span class="ap3d-mono-tag" style="color:#f59e0b;">BAN-SM VERIFIED</span>
					<div class="ap3d-badge-score"><strong>A</strong><span>96 / 100<br><small>Unggul Nasional</small></span></div>
				</div>

				<!-- Layer Z +95px: Floating 3D Quick-Portal Prism Deck -->
				<div class="ap3d-float-deck">
					<a href="<?php echo sman1_url( '/ppdb' ); ?>" class="ap3d-deck-blade">
						<i class="fa-solid fa-compass-drafting" aria-hidden="true"></i>
						<div><strong>PPDB 2026/2027</strong><span>360 Kursi &middot; Zonasi &amp; Prestasi</span></div>
						<span>&rarr;</span>
					</a>
					<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ap3d-deck-blade">
						<i class="fa-solid fa-cubes" aria-hidden="true"></i>
						<div><strong>6 Fasilitas &amp; Lab SNI</strong><span>Jelajahi detail ruang &amp; alat</span></div>
						<span>&rarr;</span>
					</a>
					<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ap3d-deck-blade">
						<i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
						<div><strong>Kalender Juli 2026</strong><span>MPLS, Pleno &amp; Jadwal PTS</span></div>
						<span>&rarr;</span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 2: 4 REAL 3D ISOMETRIC EXTRUDED MONOLITH STATS + PRINCIPAL DOSSIER
     ======================================================================== -->
<section class="ws-section ap3d-light-sec">
	<div class="ws-container">
		<div class="ap3d-monolith-4 reveal-up">
			<div class="ap3d-mono-block ap3d-mono-cyan" data-tilt-3d>
				<span class="ap3d-mono-code">DIM // 01</span>
				<strong>1.250</strong>
				<span>Siswa Aktif</span>
				<small>Peminatan MIPA, IPS &amp; Bahasa</small>
			</div>
			<div class="ap3d-mono-block ap3d-mono-navy" data-tilt-3d>
				<span class="ap3d-mono-code">DIM // 02</span>
				<strong>75</strong>
				<span>Pendidik &amp; Tendik</span>
				<small>92% Tersertifikasi Profesional</small>
			</div>
			<div class="ap3d-mono-block ap3d-mono-royal" data-tilt-3d>
				<span class="ap3d-mono-code">DIM // 03</span>
				<strong>45</strong>
				<span>Rombel Belajar</span>
				<small>Kelas X, XI, XII Ber-AC &amp; Wi-Fi 6</small>
			</div>
			<div class="ap3d-mono-block ap3d-mono-gold" data-tilt-3d>
				<span class="ap3d-mono-code">DIM // 04</span>
				<strong>1985</strong>
				<span>Dedikasi 41 Tahun</span>
				<small>18.400+ Alumni PTN &amp; Global</small>
			</div>
		</div>

		<div class="ap3d-dossier-card reveal-up" data-tilt-3d>
			<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Ahmad Hidayat Ali, M.Pd" class="ap3d-dossier-img">
			<div class="ap3d-dossier-body">
				<span class="ap3d-mono-tag" style="color:var(--brand-primary);">SAMBUTAN KEPALA SEKOLAH &middot; ARSITEKTUR MUTU</span>
				<h2>&ldquo;Membangun nalar ilmiah yang presisi, karakter berintegritas, dan keterbukaan layanan digital tanpa sekat.&rdquo;</h2>
				<p>Ahmad Hidayat Ali, M.Pd &mdash; Kepala SMA Negeri 1 Namakota (Pembina Utama Muda IV/c)</p>
				<div class="ap3d-dossier-links">
					<a href="<?php echo sman1_url( '/identitas' ); ?>" class="ap3d-chip-link">01 &middot; Identitas Sekolah &rarr;</a>
					<a href="<?php echo sman1_url( '/visi-misi' ); ?>" class="ap3d-chip-link">02 &middot; Visi &amp; Misi &rarr;</a>
					<a href="<?php echo sman1_url( '/sejarah' ); ?>" class="ap3d-chip-link">03 &middot; Sejarah 1985 &rarr;</a>
					<a href="<?php echo sman1_url( '/struktur' ); ?>" class="ap3d-chip-link">04 &middot; Struktur Organisasi &rarr;</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 3: 3D PERSPECTIVE AMPHITHEATER STAGE (CINEMA + STEPPED PODIUM)
     ======================================================================== -->
<section class="ws-section ap3d-abyss-sec">
	<div class="ws-container">
		<div class="ap3d-amphi-grid">
			<div class="ap3d-cinema-wrap reveal-up">
				<button type="button" class="ap3d-cinema-3d" data-open-video aria-label="Putar Film Profil 3D Kampus">
					<img src="<?php echo sman1_asset( 'img/video-profil.png' ); ?>" alt="Film Profil Kampus SMAN 1 Namakota">
					<span class="ap3d-cinema-scrim" aria-hidden="true"></span>
					<span class="ap3d-play-orb-3d">
						<i class="fa-solid fa-play" aria-hidden="true"></i>
						<span>Putar Film Profil (04:18)</span>
					</span>
				</button>
			</div>

			<div class="ap3d-podium-col reveal-up">
				<span class="ap3d-mono-tag" style="color:#38bdf8;">SPATIAL HALL OF FAME &middot; 2025&ndash;2026</span>
				<h2 class="ws-section-title" style="color:#ffffff; margin-bottom:22px;">Podium Prestasi Tiga Dimensi</h2>

				<div class="ap3d-podium-stack">
					<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ap3d-podium-card ap3d-pod-1">
						<span class="ap3d-pod-rank">GOLD // 01</span>
						<div><strong>Medali Emas OSN Fisika &amp; Matematika</strong><span>Ahmad Fauzi &amp; M. Fajar Ramadhan &middot; Tingkat Nasional 2026</span></div>
					</a>
					<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ap3d-podium-card ap3d-pod-2">
						<span class="ap3d-pod-rank">SILVER // 02</span>
						<div><strong>Juara 2 Robotika &amp; AI Pelajar Nasional</strong><span>Tim KIR &amp; Computer Fan Club SMAN 1 &middot; 2025</span></div>
					</a>
					<a href="<?php echo sman1_url( '/prestasi' ); ?>" class="ap3d-podium-card ap3d-pod-3">
						<span class="ap3d-pod-rank">CHAMPION // 03</span>
						<div><strong>Juara 1 Debat NSDC &amp; Futsal Pelajar</strong><span>Nabila Azzahra dkk. &amp; Tim Putra SMAN 1 &middot; 2025</span></div>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 4: 3D POP-OUT CALENDAR MATRIX & INTERACTIVE AGENDA
     ======================================================================== -->
<section class="ws-section ap3d-light-sec">
	<div class="ws-container">
		<div class="ws-section-head reveal-up">
			<div>
				<span class="ap3d-mono-tag" style="color:var(--brand-primary);">CHRONOLOGY MATRIX &middot; SEMESTER GANJIL</span>
				<h2 class="ws-section-title">Agenda &amp; Kalender 3D Juli 2026</h2>
			</div>
			<div class="ws-filter-pills" data-filter-group="home-agenda-list">
				<button type="button" class="ws-pill-btn is-active" data-filter="all">Semua</button>
				<button type="button" class="ws-pill-btn" data-filter="kegiatan">Kegiatan</button>
				<button type="button" class="ws-pill-btn" data-filter="ujian">Ujian</button>
				<button type="button" class="ws-pill-btn" data-filter="libur">Libur</button>
			</div>
		</div>

		<div class="ws-agenda-layout">
			<div class="ws-agenda-list reveal-up" id="home-agenda-list">
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap3d-agenda-card" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">13</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info"><h3>Hari Pertama Masuk Sekolah TP 2026/2027</h3><p>Lapangan Utama &middot; Kelas X, XI, XII</p></div>
					<span class="ws-chip">Kegiatan</span>
				</a>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap3d-agenda-card" data-cat="kegiatan">
					<div class="ws-agenda-date"><span class="ws-agenda-day">13&ndash;15</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info"><h3>MPLS Peserta Didik Baru 2026</h3><p>Orientasi Kurikulum Merdeka &amp; Ekskul</p></div>
					<span class="ws-chip">Kegiatan</span>
				</a>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap3d-agenda-card" data-cat="libur">
					<div class="ws-agenda-date is-holiday"><span class="ws-agenda-day">27</span><span class="ws-agenda-mon">JUL</span></div>
					<div class="ws-agenda-info"><h3>Libur Nasional Tahun Baru Islam 1448 H</h3><p>Hari libur nasional &middot; KBM ditiadakan</p></div>
					<span class="ws-chip ws-chip-holiday">Libur</span>
				</a>
				<a href="<?php echo sman1_url( '/agenda' ); ?>" class="ws-agenda-row ap3d-agenda-card" data-cat="ujian">
					<div class="ws-agenda-date"><span class="ws-agenda-day">21&ndash;26</span><span class="ws-agenda-mon">SEP</span></div>
					<div class="ws-agenda-info"><h3>Penilaian Tengah Semester (PTS) Ganjil</h3><p>Lab Komputer CBT &amp; Ruang Kelas</p></div>
					<span class="ws-chip">Ujian</span>
				</a>
			</div>

			<div class="ap3d-cal-3d reveal-up" id="ws-home-calendar">
				<div style="display:flex; justify-content:space-between; align-items:center;">
					<span class="ws-calendar-title" style="color:#ffffff;">Juli 2026</span>
					<span class="ap3d-mono-tag" style="color:#38bdf8;">3D POP-OUT</span>
				</div>
				<div class="ws-cal-weekdays">
					<span class="ws-cal-weekday">Sn</span><span class="ws-cal-weekday">Sl</span><span class="ws-cal-weekday">Rb</span><span class="ws-cal-weekday">Km</span><span class="ws-cal-weekday">Jm</span><span class="ws-cal-weekday">Sb</span><span class="ws-cal-weekday">Mg</span>
				</div>
				<div class="ws-cal-grid ap3d-cal-grid">
					<span class="ws-cal-cell is-muted">29</span><span class="ws-cal-cell is-muted">30</span>
					<?php
					$cal_notes = array(
						13 => '13 Jul 2026: Hari Pertama Masuk Sekolah & Pembukaan MPLS Kelas X.',
						14 => '14 Jul 2026: MPLS Hari ke-2 — Pengenalan Kurikulum Merdeka & Ekskul.',
						15 => '15 Jul 2026: MPLS Hari ke-3 — Pengukuhan Peserta Didik Baru.',
						20 => '20 Jul 2026: Rapat Pleno Awal Tahun Pelajaran (Guru & Staf).',
						27 => '27 Jul 2026: Libur Nasional Tahun Baru Islam 1448 H.',
					);
					for ( $d = 1; $d <= 31; $d++ ) :
						$cls = 'ws-cal-cell';
						if ( in_array( $d, array( 13, 14, 15, 20 ), true ) ) {
							$cls .= ' is-event';
						} elseif ( $d === 27 ) {
							$cls .= ' is-holiday';
						}
						$note_attr = isset( $cal_notes[ $d ] ) ? ' data-cal-note="' . esc_attr( $cal_notes[ $d ] ) . '"' : '';
						?>
						<span class="<?php echo esc_attr( $cls ); ?>"<?php echo $note_attr; ?>><?php echo esc_html( $d ); ?></span>
					<?php endfor; ?>
				</div>
				<div class="ap3d-cal-note" id="ws-cal-note-text">Klik tanggal 3D yang mencuat (biru/emas) untuk melihat detail jadwal Juli 2026.</div>
			</div>
		</div>
	</div>
</section>

<!-- ========================================================================
     SECTION 5: 3D TILT SHOWCASE — BERITA, FASILITAS, UNIT KERJA & STAF
     ======================================================================== -->
<section class="ws-section ws-section-surface">
	<div class="ws-container">
		<div class="ws-section-head reveal-up">
			<div>
				<span class="ap3d-mono-tag" style="color:var(--brand-primary);">CAMPUS ECOSYSTEM &middot; 27 HALAMAN AKTIF</span>
				<h2 class="ws-section-title">Berita, Fasilitas, Unit Kerja &amp; Pendidik</h2>
			</div>
			<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ws-btn ws-btn-primary">Eksplorasi Semua Fasilitas &rarr;</a>
		</div>

		<div class="ws-grid-3 reveal-up" style="margin-bottom:28px;">
			<a href="<?php echo sman1_url( '/berita-detail/?b=osn-fisika-2026' ); ?>" class="ws-news-card" data-tilt-3d>
				<img src="<?php echo sman1_asset( 'img/ekstrakurikuler.png' ); ?>" alt="Tim Fisika OSN" class="ws-news-card-img">
				<div class="ws-news-card-body">
					<div class="ws-news-card-top">
						<div class="ws-news-meta-row"><span class="ws-chip">Prestasi</span><span>10 Jun 2026</span></div>
						<h3>Tim Fisika SMAN 1 Raih Emas OSN Provinsi 2026</h3>
						<p>Inovasi prototipe energi surya mengantar dua siswa kelas XI MIPA menuju tingkat nasional.</p>
					</div>
				</div>
			</a>
			<a href="<?php echo sman1_url( '/fasilitas-detail/?f=lab-komputer' ); ?>" class="ws-news-card" data-tilt-3d>
				<img src="<?php echo sman1_asset( 'img/lab-komputer.png' ); ?>" alt="Lab Komputer & CBT" class="ws-news-card-img">
				<div class="ws-news-card-body">
					<div class="ws-news-card-top">
						<div class="ws-news-meta-row"><span class="ws-chip">Fasilitas 3D</span><span>120 PC Core i7</span></div>
						<h3>Laboratorium Komputer Fiber 1 Gbps &amp; CBT</h3>
						<p>Klik untuk masuk ke spesifikasi detail kapasitas, peralatan, dan penanggung jawab lab.</p>
					</div>
				</div>
			</a>
			<a href="<?php echo sman1_url( '/galeri' ); ?>" class="ws-news-card" data-tilt-3d>
				<img src="<?php echo sman1_asset( 'img/berita-utama.png' ); ?>" alt="Galeri & Ekskul" class="ws-news-card-img">
				<div class="ws-news-card-body">
					<div class="ws-news-card-top">
						<div class="ws-news-meta-row"><span class="ws-chip">Galeri &amp; Ekskul</span><span>186+ Foto</span></div>
						<h3>Arsip Galeri Kegiatan &amp; 7 Ekstrakurikuler Aktif</h3>
						<p>Dokumentasi wisuda, pameran sains, robotika KIR, Paskibra, hingga pertukaran pelajar.</p>
					</div>
				</div>
			</a>
		</div>

		<div class="ws-unit-pills reveal-up">
			<a href="<?php echo sman1_url( '/kurikulum' ); ?>" class="ws-unit-pill">Wakasek Kurikulum</a>
			<a href="<?php echo sman1_url( '/kesiswaan' ); ?>" class="ws-unit-pill">Wakasek Kesiswaan</a>
			<a href="<?php echo sman1_url( '/humas' ); ?>" class="ws-unit-pill">Wakasek Humas</a>
			<a href="<?php echo sman1_url( '/sarpras' ); ?>" class="ws-unit-pill">Wakasek Sarpras</a>
			<a href="<?php echo sman1_url( '/walikelas' ); ?>" class="ws-unit-pill">Wali Kelas X&ndash;XII</a>
			<a href="<?php echo sman1_url( '/bk' ); ?>" class="ws-unit-pill">Bimbingan Konseling</a>
		</div>

		<div class="ws-staff-row-4 reveal-up">
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini" data-tilt-3d>
				<img src="<?php echo sman1_asset( 'img/guru-dian.png' ); ?>" alt="Dian Sulastri, M.Pd" class="ws-staff-avatar">
				<div><h3>Dian Sulastri, M.Pd</h3><span class="ws-staff-role">Seni Budaya &middot; Gol. III/D</span><span class="ws-staff-nip">NIP 198203042009042001</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini" data-tilt-3d>
				<img src="<?php echo sman1_asset( 'img/guru-dinda.png' ); ?>" alt="Dinda Oktaviani, M.Pd" class="ws-staff-avatar">
				<div><h3>Dinda Oktaviani, M.Pd</h3><span class="ws-staff-role">Matematika &middot; Gol. III/B</span><span class="ws-staff-nip">NIP 198305122010012003</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-pengajar' ); ?>" class="ws-staff-mini" data-tilt-3d>
				<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Fadli Ramadhan, S.Pd" class="ws-staff-avatar">
				<div><h3>Fadli Ramadhan, S.Pd</h3><span class="ws-staff-role">Bahasa Inggris &middot; Gol. IV/A</span><span class="ws-staff-nip">NIP 197808172005011002</span></div>
			</a>
			<a href="<?php echo sman1_url( '/staf-tendik' ); ?>" class="ws-staff-mini" data-tilt-3d>
				<img src="<?php echo sman1_asset( 'img/staf-rizky.png' ); ?>" alt="Rizky Hermawan" class="ws-staff-avatar">
				<div><h3>Rizky Hermawan</h3><span class="ws-staff-role">Operator (Tendik) &middot; Gol. II/D</span><span class="ws-staff-nip">NIP 199509202020111004</span></div>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
