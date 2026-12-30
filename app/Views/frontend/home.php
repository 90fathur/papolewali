<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>

<!-- 1. HERO SLIDER BANNER DIGITAL (MAKSIMAL 3-5 SLIDES RINGAN - SK DIRJEN BADILAG) -->
<section class="hero-slider-section">
    <div id="courtHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <?php foreach ($sliders as $index => $slide): ?>
                <button type="button" data-bs-target="#courtHeroCarousel" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>" aria-label="Slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($sliders as $index => $slide): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" style="background: linear-gradient(135deg, rgba(5,110,79,0.92) 0%, rgba(3,67,48,0.95) 100%), #056e4f; min-height: 400px; display: flex; align-items: center;">
                    <div class="container py-5 text-white">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <span class="badge bg-warning text-dark mb-2 px-3 py-2 fw-bold text-uppercase"><i class="bi bi-star-fill me-1"></i> Pelayanan Prima & Akuntabel</span>
                                <h2 class="display-6 fw-bold mb-3 font-serif"><?= esc($slide['title']) ?></h2>
                                <p class="lead mb-4 opacity-90" style="font-size: 1.1rem;"><?= esc($slide['subtitle']) ?></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php
                                        $slideUrl = trim((string) ($slide['link_url'] ?? ''));
                                        $slideIsExt = (bool) preg_match('/^https?:\/\//i', $slideUrl);
                                        $slideHref = $slideUrl === '' ? base_url('layanan/jadwal-sidang') : ($slideIsExt ? $slideUrl : base_url($slideUrl));
                                    ?>
                                    <a href="<?= esc($slideHref) ?>" <?= $slideIsExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="btn btn-warning fw-bold px-4 py-2 text-dark shadow-sm">
                                        <i class="bi bi-arrow-right-circle-fill me-1"></i> Akses Layanan
                                    </a>
                                    <a href="<?= base_url('layanan/ecourt') ?>" class="btn btn-outline-light px-4 py-2">
                                        <i class="bi bi-laptop me-1"></i> e-Court Mahkamah Agung
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-4 d-none d-lg-block text-center">
                                <div class="p-4 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-25 shadow">
                                    <i class="bi bi-shield-check text-warning display-1 mb-2"></i>
                                    <h5 class="fw-bold text-white mb-1">Zona Integritas</h5>
                                    <p class="small text-light opacity-75 mb-0">Wilayah Bebas dari Korupsi (WBK) & Wilayah Birokrasi Bersih Melayani (WBBM)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#courtHeroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#courtHeroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Selanjutnya</span>
        </button>
    </div>
</section>

<!-- 2. PINTASAN SHORTCUT 6 LAYANAN PRIORITAS (SK DIRJEN BADILAG BAB III POIN F.1) -->
<section class="py-4 bg-white shadow-sm">
    <div class="container">
        <div class="row g-3">
            <!-- SIPP -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="<?= base_url('layanan/sipp') ?>" class="shortcut-card">
                    <div class="shortcut-icon" style="background: linear-gradient(135deg, #056e4f 0%, #034330 100%);">
                        <i class="bi bi-search"></i>
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">SIPP Perkara</h6>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Penelusuran Perkara</small>
                </a>
            </div>
            <!-- e-Court -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="<?= base_url('layanan/ecourt') ?>" class="shortcut-card">
                    <div class="shortcut-icon" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">e-Court MA RI</h6>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Daftar Sidang Online</small>
                </a>
            </div>
            <!-- Jadwal Sidang -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="<?= base_url('layanan/jadwal-sidang') ?>" class="shortcut-card">
                    <div class="shortcut-icon" style="background: linear-gradient(135deg, #ff9900 0%, #d97706 100%);">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Jadwal Sidang</h6>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Agenda Sidang Harian</small>
                </a>
            </div>
            <!-- Direktori Putusan -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="<?= base_url('layanan/putusan') ?>" class="shortcut-card">
                    <div class="shortcut-icon" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Direktori Putusan</h6>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Unduh Salinan Putusan</small>
                </a>
            </div>
            <!-- Panggilan Ghaib -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="<?= base_url('layanan/panggilan-ghaib') ?>" class="shortcut-card">
                    <div class="shortcut-icon" style="background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);">
                        <i class="bi bi-megaphone"></i>
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Panggilan Ghaib</h6>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Pengumuman Relaas</small>
                </a>
            </div>
            <!-- Gugatan Mandiri & Posbakum -->
            <div class="col-lg-2 col-md-4 col-6">
                <a href="<?= base_url('layanan/posbakum-prodeo') ?>" class="shortcut-card">
                    <div class="shortcut-icon" style="background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);">
                        <i class="bi bi-shield-heart"></i>
                    </div>
                    <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">Posbakum & Prodeo</h6>
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Bantuan Hukum Gratis</small>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 3. SAMBUTAN KETUA PA POLEWALI & AGENDA SIDANG HARI INI -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Kolom Kiri: Sambutan Ketua Pengadilan Agama Polewali -->
            <div class="col-lg-5">
                <div class="card h-100 border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
                    <div class="card-header bg-success text-white py-3 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-chat-quote-fill me-2 text-warning"></i> Sambutan Ketua Pengadilan</h6>
                        <span class="badge bg-warning text-dark">Kelas I B</span>
                    </div>
                    <div class="card-body p-4 text-center">
                        <div class="mb-3 position-relative d-inline-block">
                            <!-- Foto Resmi Ketua Representatif -->
                            <div style="width: 135px; height: 135px; border-radius: 50%; overflow: hidden; margin: 0 auto; border: 4px solid var(--pa-secondary); background: #e2e8f0; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                                <?php 
                                $ketuaFoto = !empty($settings['ketua_foto']) ? $settings['ketua_foto'] : 'uploads/settings/ketua.jpg';
                                ?>
                                <?php if (file_exists(FCPATH . $ketuaFoto)): ?>
                                    <img src="<?= base_url(esc($ketuaFoto)) ?>"
                                         alt="<?= esc($settings['ketua_nama'] ?? 'Akbar Ali, S.H.I.') ?>"
                                         title="Klik untuk memperbesar foto"
                                         role="button"
                                         data-bs-toggle="modal"
                                         data-bs-target="#modalZoomKetua"
                                         style="width: 100%; height: 100%; object-fit: cover; object-position: top center; cursor: zoom-in;">
                                <?php else: ?>
                                    <i class="bi bi-person-fill text-secondary display-1"></i>
                                <?php endif; ?>
                            </div>
                            <span class="position-absolute bottom-0 end-0 bg-success text-white p-1 rounded-circle border border-white" title="Ketua Pengadilan Agama Polewali">
                                <i class="bi bi-patch-check-fill text-warning"></i>
                            </span>
                        </div>
                        <?php if (file_exists(FCPATH . $ketuaFoto)): ?>
                            <div class="modal fade" id="modalZoomKetua" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content text-white position-relative p-3" style="background: rgba(15, 23, 42, 0.94); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 14px; backdrop-filter: blur(6px);">
                                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Tutup" style="z-index: 2;"></button>
                                        <div class="text-center pt-2">
                                            <img src="<?= base_url(esc($ketuaFoto)) ?>" alt="<?= esc($settings['ketua_nama'] ?? 'Akbar Ali, S.H.I.') ?>" class="shadow" style="max-height: 72vh; width: auto; max-width: 100%; object-fit: contain; border-radius: 10px;">
                                            <div class="mt-3">
                                                <h5 class="fw-bold mb-1"><?= esc($settings['ketua_nama'] ?? 'Akbar Ali, S.H.I.') ?></h5>
                                                <span class="badge bg-warning text-dark">Ketua Pengadilan Agama Polewali Kelas I B</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <h5 class="fw-bold text-dark mb-1 font-serif"><?= esc($settings['ketua_nama'] ?? 'Akbar Ali, S.H.I.') ?></h5>
                        <p class="text-success small fw-semibold mb-3">Ketua Pengadilan Agama Polewali Kelas I B</p>
                        
                        <div class="p-3 bg-light rounded text-start position-relative">
                            <i class="bi bi-quote text-success opacity-25 display-4 position-absolute top-0 start-0 ms-2 mt-0"></i>
                            <p class="small text-muted mb-0 ps-3 position-relative" style="font-style: italic;">
                                "<?= esc($settings['ketua_sambutan'] ?? 'Mewujudkan pelayanan prima, transparan, dan akuntabel di Bumi Mandar.') ?>"
                            </p>
                        </div>
                        <div class="mt-4 d-flex justify-content-center gap-2">
                            <a href="<?= base_url('profil/visi-misi') ?>" class="btn btn-outline-success btn-sm px-3">
                                <i class="bi bi-compass me-1"></i> Visi Misi
                            </a>
                            <a href="<?= base_url('profil/pegawai') ?>" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="bi bi-people me-1"></i> Profil Aparatur
                            </a>
                        </div>
                        <div class="mt-3 pt-2 border-top text-muted d-flex align-items-center justify-content-center gap-1" style="font-size: 10.5px;">
                            <i class="bi bi-diagram-3-fill text-success"></i>
                            <span>Didukung oleh <strong><?= count($pegawaiList ?? []) ?></strong> Hakim & Aparatur Peradilan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Jadwal Persidangan Hari Ini (SK Dirjen Badilag Kriteria 2.2) -->
            <div class="col-lg-7">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between border-bottom">
                        <div>
                            <h6 class="mb-0 fw-bold text-success"><i class="bi bi-calendar-week-fill me-2 text-warning"></i> Jadwal Sidang Hari Ini</h6>
                            <small class="text-muted">Tanggal: <?= date('d F Y') ?></small>
                        </div>
                        <a href="<?= base_url('layanan/jadwal-sidang') ?>" class="btn btn-outline-success btn-sm">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Perkara</th>
                                        <th>Ruang Sidang</th>
                                        <th>Jenis Perkara</th>
                                        <th>Agenda</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($jadwalHariIni)): ?>
                                        <?php foreach ($jadwalHariIni as $j): ?>
                                            <tr>
                                                <td class="fw-bold text-primary"><?= esc($j['nomor_perkara']) ?></td>
                                                <td><span class="badge bg-secondary-subtle text-secondary-emphasis"><?= esc($j['ruang_sidang']) ?></span></td>
                                                <td><?= esc($j['jenis_perkara']) ?></td>
                                                <td class="small text-muted"><?= esc($j['agenda']) ?></td>
                                                <td>
                                                    <?php if ($j['status'] === 'Sedang Sidang'): ?>
                                                        <span class="badge bg-danger animate-pulse"><i class="bi bi-record-circle me-1"></i> Sedang Sidang</span>
                                                    <?php elseif ($j['status'] === 'Selesai'): ?>
                                                        <span class="badge bg-success">Selesai</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning text-dark">Akan Sidang</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                                                Tidak ada agenda persidangan terjadwal untuk hari ini.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light p-3 small text-muted d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-info-circle me-1"></i> Data disinkronkan secara langsung dengan SIPP PA Polewali.</span>
                        <a href="<?= base_url('layanan/sipp') ?>" class="fw-semibold text-success text-decoration-none">Akses SIPP &raquo;</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- MARQUEE HAKIM & SELURUH APARATUR DI BAWAH KETUA (DINAMIS & REAL-TIME) -->
        <style>
            .marquee-container-custom {
                position: relative;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 14px 18px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.04);
                overflow: hidden;
            }
            .marquee-header-bar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 12px;
                padding-bottom: 8px;
                border-bottom: 1px solid #f1f5f9;
            }
            .marquee-track-wrapper {
                overflow: hidden;
                position: relative;
                width: 100%;
                mask-image: linear-gradient(to right, transparent 0%, black 3%, black 97%, transparent 100%);
                -webkit-mask-image: linear-gradient(to right, transparent 0%, black 3%, black 97%, transparent 100%);
            }
            .marquee-track {
                display: flex;
                gap: 14px;
                width: max-content;
                animation: scrollMarquee 38s linear infinite;
            }
            .marquee-track:hover {
                animation-play-state: paused;
            }
            @keyframes scrollMarquee {
                0% {
                    transform: translateX(0);
                }
                100% {
                    transform: translateX(-50%);
                }
            }
            .marquee-card {
                display: flex;
                align-items: center;
                gap: 10px;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 8px 14px;
                min-width: 220px;
                max-width: 240px;
                transition: all 0.25s cubic-bezier(0.165, 0.84, 0.44, 1);
                text-decoration: none;
                color: #1e293b;
                flex-shrink: 0;
            }
            .marquee-card:hover {
                background: #ffffff;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(5, 110, 79, 0.12);
                border-color: #056e4f;
                color: #056e4f;
            }
            .marquee-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                object-fit: cover;
                object-position: top center;
                flex-shrink: 0;
                border: 2px solid #cbd5e1;
            }
            .marquee-avatar-placeholder {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 15px;
                font-weight: 700;
                color: #ffffff;
                flex-shrink: 0;
            }
            .badge-role-pimpinan {
                background-color: #fef3c7;
                color: #92400e;
                font-size: 9.5px;
                font-weight: 600;
                padding: 2px 6px;
                border-radius: 4px;
            }
            .badge-role-hakim {
                background-color: #d1fae5;
                color: #065f46;
                font-size: 9.5px;
                font-weight: 600;
                padding: 2px 6px;
                border-radius: 4px;
            }
            .badge-role-kepaniteraan {
                background-color: #e0f2fe;
                color: #0369a1;
                font-size: 9.5px;
                font-weight: 600;
                padding: 2px 6px;
                border-radius: 4px;
            }
            .badge-role-kesekretariatan {
                background-color: #f3e8ff;
                color: #6b21a8;
                font-size: 9.5px;
                font-weight: 600;
                padding: 2px 6px;
                border-radius: 4px;
            }
        </style>

        <div class="row mt-4">
            <div class="col-12">
                <div class="marquee-container-custom">
                    <div class="marquee-header-bar">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 11px;">
                                <i class="bi bi-person-lines-fill me-1"></i> APARATUR
                            </span>
                            <h6 class="mb-0 fw-bold text-dark font-serif" style="font-size: 13px;">
                                Jajaran Hakim & Seluruh Pegawai Pengadilan Agama Polewali
                            </h6>
                            <span class="badge bg-light text-muted border d-none d-sm-inline" style="font-size: 10.5px;">
                                <?= count($pegawaiList ?? []) ?> Personel
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <small class="text-muted d-none d-md-inline" style="font-size: 11px;">
                                <i class="bi bi-cursor-fill text-success me-1"></i> Arahkan kursor untuk menjeda
                            </small>
                            <a href="<?= base_url('profil/pegawai') ?>" class="text-success text-decoration-none fw-semibold" style="font-size: 11.5px;">
                                Selengkapnya &raquo;
                            </a>
                        </div>
                    </div>

                    <!-- RUNNING MARQUEE TRACK (SEAMLESS INFINITE LOOP) -->
                    <div class="marquee-track-wrapper">
                        <div class="marquee-track">
                            <?php 
                            // Duplikasi array pegawai agar animasi infinite loop CSS (translateX -50%) looping tanpa jeda kosong
                            $loopPegawai = array_merge($pegawaiList ?? [], $pegawaiList ?? []);
                            ?>
                            <?php foreach ($loopPegawai as $idx => $p): ?>
                                <?php 
                                $catClass = 'badge-role-kepaniteraan';
                                if ($p['kategori'] === 'Pimpinan') $catClass = 'badge-role-pimpinan';
                                elseif ($p['kategori'] === 'Hakim') $catClass = 'badge-role-hakim';
                                elseif ($p['kategori'] === 'Kesekretariatan') $catClass = 'badge-role-kesekretariatan';

                                $hasPhoto = !empty($p['foto']) && file_exists(FCPATH . 'uploads/pegawai/' . $p['foto']);
                                $initial = mb_substr(trim(preg_replace('/^(Dra\.|Drs\.|H\.|Hj\.|Muh\.|M\.)\s*/i', '', $p['nama'])), 0, 1);
                                ?>
                                <a href="<?= base_url('profil/pegawai') ?>" class="marquee-card" title="<?= esc($p['nama']) ?> - <?= esc($p['jabatan']) ?>">
                                    <?php if ($hasPhoto): ?>
                                        <img src="<?= base_url('uploads/pegawai/' . esc($p['foto'])) ?>" alt="<?= esc($p['nama']) ?>" class="marquee-avatar">
                                    <?php else: ?>
                                        <div class="marquee-avatar-placeholder" style="<?= ($p['kategori'] === 'Hakim' || $p['kategori'] === 'Pimpinan') ? 'background: linear-gradient(135deg, #056e4f, #034330);' : (($p['kategori'] === 'Kepaniteraan') ? 'background: linear-gradient(135deg, #0284c7, #0369a1);' : 'background: linear-gradient(135deg, #d97706, #b45309);') ?>">
                                            <?= esc($initial ?: 'P') ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="overflow-hidden" style="line-height: 1.25;">
                                        <div class="fw-bold text-dark text-truncate" style="font-size: 11.5px; max-width: 155px;"><?= esc($p['nama']) ?></div>
                                        <div class="text-muted text-truncate" style="font-size: 10px; max-width: 155px;"><?= esc($p['jabatan']) ?></div>
                                        <span class="<?= $catClass ?> mt-1 d-inline-block"><?= esc($p['kategori']) ?></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. STATISTIK PERKARA BULANAN (GRAFIK INTERAKTIF - SK DIRJEN BADILAG KRITERIA 2.3) -->
<?php
    $statRows = $statistikPerkara ?? [];
    $statTahun = (int) ($statistikTahun ?? date('Y'));
    $statRingkas = $statistikRingkasan ?? [
        'total_masuk' => 0, 'total_putus' => 0, 'sisa_akhir' => 0,
        'rasio_total' => 0.0, 'rentang_bulan' => '-',
    ];
?>
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h3 class="section-title text-success font-serif">Statistik Keadaan Perkara Tahun <?= $statTahun ?></h3>
                <p class="text-muted small mb-0">Rekapitulasi sisa perkara bulan lalu, perkara masuk, perkara putus, dan sisa perkara saat ini di PA Polewali.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="badge bg-success py-2 px-3 fs-6">
                    <i class="bi bi-check2-circle me-1"></i> Rasio Penyelesaian: <?= number_format((float) $statRingkas['rasio_total'], 2) ?>%
                </span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="p-3 bg-light rounded border shadow-sm">
                    <canvas id="perkaraChart" style="height: 320px; width: 100%;"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-3 bg-success bg-opacity-10 rounded border border-success border-opacity-25 text-center">
                            <span class="text-success small fw-bold d-block text-uppercase">Perkara Masuk</span>
                            <h3 class="fw-bold text-success mt-1 mb-0"><?= number_format((int) $statRingkas['total_masuk']) ?></h3>
                            <small class="text-muted" style="font-size: 0.72rem;"><?= esc($statRingkas['rentang_bulan']) ?> <?= $statTahun ?></small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-primary bg-opacity-10 rounded border border-primary border-opacity-25 text-center">
                            <span class="text-primary small fw-bold d-block text-uppercase">Perkara Putus</span>
                            <h3 class="fw-bold text-primary mt-1 mb-0"><?= number_format((int) $statRingkas['total_putus']) ?></h3>
                            <small class="text-muted" style="font-size: 0.72rem;"><?= esc($statRingkas['rentang_bulan']) ?> <?= $statTahun ?></small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-warning bg-opacity-10 rounded border border-warning border-opacity-25 text-center">
                            <span class="text-warning-emphasis small fw-bold d-block text-uppercase">Sisa Perkara</span>
                            <h3 class="fw-bold text-dark mt-1 mb-0"><?= number_format((int) $statRingkas['sisa_akhir']) ?></h3>
                            <small class="text-muted" style="font-size: 0.72rem;">Bulan Terakhir</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-info bg-opacity-10 rounded border border-info border-opacity-25 text-center">
                            <span class="text-info-emphasis small fw-bold d-block text-uppercase">e-Court Aktif</span>
                            <h3 class="fw-bold text-dark mt-1 mb-0">94.2%</h3>
                            <small class="text-muted" style="font-size: 0.72rem;">Pendaftaran Daring</small>
                        </div>
                    </div>
                </div>

                <div class="mt-3 p-3 bg-light rounded border small">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-shield-check text-success me-1"></i> Asas Peradilan Sederhana</h6>
                    <p class="text-muted mb-0">
                        Pengadilan Agama Polewali senantiasa mengedepankan penyelesaian perkara tepat waktu (One Day Minutation & One Day Publish) sesuai arahan Yang Mulia Ketua Mahkamah Agung RI.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. INOVASI UNGGULAN PENGADILAN AGAMA POLEWALI (SICEKATAN, SIMODIS, SIAS, DLL) -->
<section class="py-5" style="background-color: #f1f8f5;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 fw-bold text-uppercase mb-2"><i class="bi bi-lightbulb-fill me-1"></i> Pelayanan Modern</span>
            <h3 class="section-title text-center text-success font-serif">Inovasi Pelayanan Publik PA Polewali</h3>
            <p class="text-muted small mx-auto" style="max-width: 650px;">Aplikasi dan layanan digital karya Tim IT Pengadilan Agama Polewali untuk memudahkan masyarakat pencari keadilan dan instansi mitra di Kabupaten Polewali Mandar.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($inovasiList as $ino): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm p-4 hover-lift" style="border-radius: 12px; transition: transform 0.25s;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle p-3 bg-success bg-opacity-10 text-success me-3 fs-3">
                                <i class="bi <?= esc($ino['icon']) ?>"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-success"><?= esc($ino['singkatan']) ?></h6>
                                <small class="text-muted"><?= esc($ino['nama_aplikasi']) ?></small>
                            </div>
                        </div>
                        <?php
                            $inoUrl = trim((string) ($ino['url_aplikasi'] ?? ''));
                            $inoIsExt = (bool) preg_match('/^https?:\/\//i', $inoUrl);
                            $inoHref = $inoIsExt ? $inoUrl : base_url($inoUrl);
                            $inoDesc = preg_replace(
                                '/(https?:\/\/[^\s<]+)/i',
                                '<a href="$1" target="_blank" rel="noopener noreferrer" class="text-success text-break">$1</a>',
                                esc($ino['deskripsi'])
                            );
                        ?>
                        <p class="small text-muted mb-3 flex-grow-1">
                            <?= nl2br($inoDesc) ?>
                        </p>
                        <div>
                            <a href="<?= esc($inoHref) ?>" <?= $inoIsExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="btn btn-outline-success btn-sm w-100 fw-semibold">
                                Akses Inovasi <i class="bi <?= $inoIsExt ? 'bi-box-arrow-up-right' : 'bi-arrow-right' ?> ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. KABAR BERITA & PENGUMUMAN RESMI TERKINI -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h3 class="section-title text-success font-serif">Kabar Berita & Publikasi</h3>
                <p class="text-muted small mb-0">Informasi kegiatan pelayanan peradilan, reformasi birokrasi, dan pengumuman resmi PA Polewali.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= base_url('berita') ?>" class="btn btn-outline-success btn-sm">
                    Indeks Berita Lengkap <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($beritaTerkini as $b): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden" style="border-radius: 10px;">
                        <div style="height: 160px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; position: relative;">
                            <i class="bi bi-newspaper fs-1 text-secondary opacity-50"></i>
                            <span class="position-absolute top-0 start-0 m-2 badge bg-success text-white">
                                <?= esc($b['category']) ?>
                            </span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <small class="text-muted mb-2" style="font-size: 0.75rem;">
                                <i class="bi bi-clock me-1"></i> <?= date('d M Y', strtotime($b['published_at'])) ?> &bull; <i class="bi bi-eye ms-1"></i> <?= $b['views'] ?>
                            </small>
                            <h6 class="fw-bold mb-2 text-dark" style="font-size: 0.92rem; line-height: 1.4;">
                                <a href="<?= base_url('berita/' . $b['slug']) ?>" class="text-dark text-decoration-none hover-primary">
                                    <?= character_limiter(esc($b['title']), 65) ?>
                                </a>
                            </h6>
                            <p class="text-muted small mb-3 flex-grow-1" style="font-size: 0.8rem;">
                                <?= character_limiter(strip_tags($b['content']), 85) ?>
                            </p>
                            <a href="<?= base_url('berita/' . $b['slug']) ?>" class="text-success fw-semibold small text-decoration-none">
                                Baca Selengkapnya &raquo;
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. SURVEI PELAYANAN PUBLIK & PETA YURISDIKSI 16 KECAMATAN -->
<section class="py-5" style="background-color: #f8fafc;">
    <div class="container">
        <div class="row g-4">
            <!-- Survei Indeks Kepuasan Masyarakat (SKM & SPAK) -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-4" style="border-radius: 12px;">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h5 class="fw-bold text-success mb-0"><i class="bi bi-award-fill text-warning me-2"></i> Survei Pelayanan Publik</h5>
                        <span class="badge bg-success">Periode Triwulan III 2026</span>
                    </div>
                    <p class="text-muted small">Penilaian mandiri masyarakat pencari keadilan terhadap integritas dan mutu pelayanan di PA Polewali.</p>
                    
                    <div class="row g-3 text-center my-2">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <span class="d-block small text-muted fw-bold">SKM</span>
                                <h3 class="fw-bold text-success my-1"><?= esc($settings['skm_nilai'] ?? '3.92') ?></h3>
                                <span class="badge bg-success-subtle text-success small" style="font-size: 0.7rem;">Sangat Baik</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <span class="d-block small text-muted fw-bold">SPAK</span>
                                <h3 class="fw-bold text-primary my-1"><?= esc($settings['spak_nilai'] ?? '3.96') ?></h3>
                                <span class="badge bg-primary-subtle text-primary small" style="font-size: 0.7rem;">Sangat Bersih</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <span class="d-block small text-muted fw-bold">SPKP</span>
                                <h3 class="fw-bold text-warning my-1"><?= esc($settings['spkp_nilai'] ?? '3.95') ?></h3>
                                <span class="badge bg-warning-subtle text-warning-emphasis small" style="font-size: 0.7rem;">Sangat Puas</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Bantu kami terus berbenah:</span>
                        <a href="<?= esc(!empty($settings['link_survei']) ? $settings['link_survei'] : 'https://survei.badilag.net/') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-warning btn-sm fw-bold text-dark">
                            <i class="bi bi-pencil-square me-1"></i> Isi Survei Kepuasan <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Peta Interaktif Wilayah Yurisdiksi Kab. Polewali Mandar (SK Dirjen Badilag Kriteria 1.3) -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm p-4" style="border-radius: 12px;">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h5 class="fw-bold text-success mb-0"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Wilayah Yurisdiksi</h5>
                        <span class="badge bg-secondary">16 Kecamatan Polman</span>
                    </div>
                    <?php
                        $wyTitle = $settings['site_title'] ?? 'Pengadilan Agama Polewali Kelas I B';
                        $wyJalan = trim($settings['alamat_jalan'] ?? 'Jl. H. Andi Depu No. 120');
                        $wyKel   = trim($settings['alamat_kelurahan'] ?? 'Takatidung');
                        $wyKec   = trim($settings['alamat_kecamatan'] ?? 'Kecamatan Polewali');
                        $wyKab   = trim($settings['alamat_kabupaten'] ?? 'Kabupaten Polewali Mandar');
                        $wyKecLabel = stripos($wyKec, 'kec') === 0 ? $wyKec : 'Kec. ' . $wyKec;
                        $wyAlamatRingkas = $wyJalan . ($wyKel !== '' ? ', Kel. ' . $wyKel : '') . ($wyKec !== '' ? ', ' . $wyKecLabel : '');
                        $wyLat = is_numeric($settings['map_lat'] ?? null) ? (float) $settings['map_lat'] : -3.4321;
                        $wyLng = is_numeric($settings['map_lng'] ?? null) ? (float) $settings['map_lng'] : 119.3456;
                    ?>
                    <p class="text-muted small mb-2">Peta lokasi kantor <?= esc($wyTitle) ?> di <?= esc($wyAlamatRingkas) ?> dan cakupan 16 kecamatan se-<?= esc($wyKab) ?>.</p>
                    <div id="jurisdictionMap" style="height: 230px; width: 100%; border-radius: 8px;" class="border"></div>
                    <div class="mt-3 text-end">
                        <a href="<?= base_url('profil/wilayah-yurisdiksi') ?>" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-map me-1"></i> Detail 16 Kecamatan & SK Radius
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // 1. Chart Statistik Perkara (Chart.js — Dinamis dari Database)
    const ctx = document.getElementById('perkaraChart');
    if (ctx) {
        const statLabels = <?= json_encode(array_map(static fn ($r) => mb_substr((string) ($r['bulan'] ?? ''), 0, 3), $statRows)) ?>;
        const statMasuk  = <?= json_encode(array_map(static fn ($r) => (int) ($r['masuk'] ?? 0), $statRows)) ?>;
        const statPutus  = <?= json_encode(array_map(static fn ($r) => (int) ($r['putus'] ?? 0), $statRows)) ?>;
        const statSisa   = <?= json_encode(array_map(static fn ($r) => (int) ($r['sisa_sekarang'] ?? 0), $statRows)) ?>;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: statLabels,
                datasets: [
                    {
                        label: 'Perkara Masuk',
                        data: statMasuk,
                        backgroundColor: '#056e4f',
                        borderRadius: 4,
                    },
                    {
                        label: 'Perkara Putus',
                        data: statPutus,
                        backgroundColor: '#ff9900',
                        borderRadius: 4,
                    },
                    {
                        label: 'Sisa Perkara',
                        data: statSisa,
                        backgroundColor: '#64748b',
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: { family: 'Inter', size: 12 }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // 2. Leaflet Map Wilayah Yurisdiksi PA Polewali (Dinamis dari Pengaturan Admin)
    const mapEl = document.getElementById('jurisdictionMap');
    if (mapEl) {
        const wyLat = <?= json_encode($wyLat) ?>;
        const wyLng = <?= json_encode($wyLng) ?>;
        const wyPopup = <?= json_encode('<b>Kantor ' . esc($wyTitle) . '</b><br>' . esc($wyAlamatRingkas . ($wyKab !== '' ? ', ' . $wyKab : ''))) ?>;
        const map = L.map('jurisdictionMap').setView([wyLat, wyLng], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([wyLat, wyLng]).addTo(map)
            .bindPopup(wyPopup)
            .openPopup();
    }
</script>
<?= $this->endSection() ?>
