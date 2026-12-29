<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="py-4 bg-light border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('berita') ?>" class="text-success text-decoration-none">Berita</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= character_limiter(esc($post['title']), 30) ?></li>
            </ol>
        </nav>
        <span class="badge bg-success mb-2"><?= esc($post['category']) ?></span>
        <h2 class="fw-bold text-dark font-serif mb-2"><?= esc($post['title']) ?></h2>
        <div class="text-muted small">
            <span><i class="bi bi-calendar3 me-1 text-warning"></i> <?= date('d F Y, H:i', strtotime($post['published_at'])) ?> WITA</span>
            <span class="mx-2">&bull;</span>
            <span><i class="bi bi-eye me-1 text-warning"></i> <?= $post['views'] ?> Kali Dibaca</span>
            <span class="mx-2">&bull;</span>
            <span><i class="bi bi-person-fill me-1 text-warning"></i> Tim Humas PA Polewali</span>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
                <!-- Audio TTS Screen Reader Tombol Lokal untuk Artikel Ini -->
                <div class="p-3 bg-light rounded border mb-4 d-flex align-items-center justify-content-between">
                    <span class="small text-muted"><i class="bi bi-headphones me-2 text-success fs-5"></i> Dengarkan isi berita ini (Audio Disabilitas):</span>
                    <button class="btn btn-outline-success btn-sm" onclick="speakArticle()"><i class="bi bi-play-circle-fill me-1"></i> Putar Suara</button>
                </div>

                <div class="article-content leading-relaxed" id="article-body" style="font-size: 0.95rem; line-height: 1.8;">
                    <?= $post['content'] ?>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="<?= base_url('berita') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Kembali ke Berita</a>
                    <div>
                        <span class="small text-muted me-2">Bagikan:</span>
                        <a href="https://wa.me/?text=<?= urlencode($post['title'] . ' ' . current_url()) ?>" target="_blank" class="btn btn-success btn-sm btn-xs" title="Share WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 80px; border-radius: 12px;">
                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-newspaper text-success me-2"></i> Berita Terkini Lainnya</h6>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentPosts as $r): ?>
                        <a href="<?= base_url('berita/' . $r['slug']) ?>" class="list-group-item list-group-item-action px-0 py-2 border-0">
                            <small class="text-muted d-block" style="font-size: 0.72rem;"><?= date('d M Y', strtotime($r['published_at'])) ?></small>
                            <span class="fw-semibold small text-dark hover-primary"><?= esc($r['title']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function speakArticle() {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
        const text = document.getElementById('article-body').innerText;
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = 'id-ID';
        window.speechSynthesis.speak(utterance);
    } else {
        alert('Browser Anda tidak mendukung fitur Text-to-Speech.');
    }
}
</script>
<?= $this->endSection() ?>
