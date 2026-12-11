<?php
/**
 * Template Name: Halaman Sejarah Singkat (02-P04)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Sejarah Singkat',
	'subtitle'   => 'Perjalanan empat dekade pengabdian pendidikan sejak berdiri 17 Juli 1985.',
	'group'      => 'profil',
	'active'     => 'sejarah',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Profil Kami', 'url' => '/profil' ),
		array( 'label' => 'Sejarah Singkat' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-detail-grid">
			<div class="ws-timeline reveal-up">
				<?php
				$milestones = array(
					array( 'year' => '1985', 'title' => 'Pendirian SMA Negeri 1 Namakota', 'desc' => 'Dibuka secara resmi pada 17 Juli 1985 melalui SK No. 0219/O/1985 dengan 6 rombongan belajar perdana dan 18 tenaga pendidik.' ),
					array( 'year' => '1998', 'title' => 'Akreditasi A & Perluasan Lab IPA', 'desc' => 'Perluasan area kampus menjadi 14.200 m² disertai pembangunan gedung laboratorium Fisika, Kimia, dan Biologi standar nasional.' ),
					array( 'year' => '2010', 'title' => 'Sekolah Rujukan Olimpiade Sains', 'desc' => 'Konsisten meloloskan siswa ke babak nasional OSN Matematika, Fisika, dan Informatika serta meraih penghargaan Sekolah Adiwiyata.' ),
					array( 'year' => '2020', 'title' => 'Digitalisasi CBT & Perpustakaan', 'desc' => 'Peluncuran 3 ruang Lab Komputer 120 PC berjaringan fiber optik 1 Gbps dan sistem katalog Perpustakaan Digital OPAC.' ),
					array( 'year' => '2026', 'title' => 'Kurikulum Merdeka & Portal Terpadu', 'desc' => 'Melayani 45 rombongan belajar, 1.250 siswa aktif, 75 guru tersertifikasi, dan jejaring lebih dari 18.400 alumni di seluruh dunia.' ),
				);
				foreach ( $milestones as $ms ) :
					?>
					<div class="ws-timeline-item">
						<span class="ws-timeline-year"><?php echo esc_html( $ms['year'] ); ?></span>
						<div>
							<h3 style="font-size:18px; margin-bottom:6px;"><?php echo esc_html( $ms['title'] ); ?></h3>
							<p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6;"><?php echo esc_html( $ms['desc'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div style="display:flex; flex-direction:column; gap:20px;" class="reveal-up">
				<img src="<?php echo sman1_asset( 'img/hero-campus.png' ); ?>" alt="Gedung Bersejarah SMAN 1 Namakota" style="width:100%; height:240px; object-fit:cover; border-radius:16px; border:1px solid var(--border-subtle);">
				<div class="ws-card">
					<h3 style="font-size:19px; margin-bottom:14px;">Kepala Sekolah Terdahulu</h3>
					<ul style="display:flex; flex-direction:column; gap:12px;">
						<li style="padding-bottom:10px; border-bottom:1px solid var(--border-light);">
							<strong style="display:block; color:var(--brand-primary); font-size:12px;">1985 &ndash; 1996</strong>
							<span style="font-weight:600;">Drs. H. Soedjatmoko</span>
						</li>
						<li style="padding-bottom:10px; border-bottom:1px solid var(--border-light);">
							<strong style="display:block; color:var(--brand-primary); font-size:12px;">1996 &ndash; 2007</strong>
							<span style="font-weight:600;">Dra. Kartini Wibowo, M.Pd</span>
						</li>
						<li style="padding-bottom:10px; border-bottom:1px solid var(--border-light);">
							<strong style="display:block; color:var(--brand-primary); font-size:12px;">2007 &ndash; 2018</strong>
							<span style="font-weight:600;">H. Rachmat Hakim, M.Si</span>
						</li>
						<li>
							<strong style="display:block; color:var(--brand-accent); font-size:12px;">2018 &ndash; Kini</strong>
							<span style="font-weight:700;">Ahmad Hidayat Ali, M.Pd</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
