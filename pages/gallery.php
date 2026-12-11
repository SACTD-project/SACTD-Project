<?php
include_once('../include/header.php');

$gallery_images = [];
$gallery_data_available = isset($con) && $con instanceof mysqli && !$con->connect_error;

if ($gallery_data_available) {
    $gallery_result = $con->query(
        'SELECT id, image_name, image_path, created_at FROM gallery ORDER BY created_at DESC'
    );

    if ($gallery_result) {
        while ($row = $gallery_result->fetch_assoc()) {
            $stored_path = str_replace('\\', '/', trim((string)($row['image_path'] ?? '')));
            $file_name = basename($stored_path);

            if ($file_name === '' || $file_name === '.' || $file_name === '/') {
                continue;
            }

            $gallery_images[] = [
                'id' => (int)$row['id'],
                'name' => trim((string)($row['image_name'] ?? '')) ?: 'NVTI Baddegama',
                'src' => '/admin/uploads/gallery/' . rawurlencode($file_name),
            ];
        }
    } else {
        $gallery_data_available = false;
    }
}

$featured_images = array_slice($gallery_images, 0, min(5, count($gallery_images)));
?>

<main id="main-content" class="nvti-gallery-page">
    <section class="gallery-hero" aria-labelledby="gallery-title">
        <div class="gallery-hero-slides" aria-hidden="true">
            <?php foreach ($featured_images as $index => $image): ?>
                <div class="gallery-feature-slide<?php echo $index === 0 ? ' is-active' : ''; ?>">
                    <img src="<?php echo htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8'); ?>"
                         alt="" <?php echo $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="gallery-hero-shade" aria-hidden="true"></div>
        <div class="gallery-hero-glow gallery-hero-glow-one" aria-hidden="true"></div>
        <div class="gallery-hero-glow gallery-hero-glow-two" aria-hidden="true"></div>

        <div class="gallery-container gallery-hero-content">
            <p class="gallery-kicker"><span></span> NVTI Baddegama · Institute life</p>
            <h1 id="gallery-title">Life at NVTI,<br><span>in every frame.</span></h1>
            <p class="gallery-hero-copy">A look at the people, practical learning and shared moments that make our institute.</p>

            <div class="gallery-hero-bottom">
                <div class="gallery-feature-caption" aria-live="polite">
                    <span>Featured moments</span>
                    <strong id="gallery-feature-title"><?php echo !empty($featured_images) ? htmlspecialchars($featured_images[0]['name'], ENT_QUOTES, 'UTF-8') : 'A glimpse of institute life'; ?></strong>
                    <small><?php echo count($gallery_images); ?> photographs from NVTI Baddegama</small>
                </div>
                <div class="gallery-feature-controls" role="group" aria-label="Featured gallery photos">
                    <?php if (count($featured_images) > 1): ?>
                        <div class="gallery-feature-dots" aria-label="Choose featured photo">
                            <?php foreach ($featured_images as $index => $image): ?>
                                <button type="button" class="gallery-feature-dot<?php echo $index === 0 ? ' is-active' : ''; ?>" data-gallery-slide="<?php echo $index; ?>" aria-label="Show featured photo <?php echo $index + 1; ?>" aria-pressed="<?php echo $index === 0 ? 'true' : 'false'; ?>"></button>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="gallery-feature-arrow" data-gallery-previous aria-label="Previous featured photo">←</button>
                        <button type="button" class="gallery-feature-arrow" data-gallery-next aria-label="Next featured photo">→</button>
                    <?php endif; ?>
                    <a class="gallery-explore-link" href="#gallery-collection">Explore collection <span aria-hidden="true">↓</span></a>
                </div>
            </div>
        </div>
    </section>

    <section class="gallery-collection" id="gallery-collection" aria-labelledby="gallery-collection-title">
        <div class="gallery-container">
            <div class="gallery-toolbar">
                <span class="gallery-filter-label"><span aria-hidden="true">✦</span> All photographs</span>
                <p class="gallery-photo-count"><strong><?php echo count($gallery_images); ?></strong> photos</p>
            </div>

            <div class="gallery-section-heading">
                <div>
                    <p class="gallery-section-kicker">Moments worth remembering</p>
                    <h2 id="gallery-collection-title">Our institute, in focus.</h2>
                </div>
                <p>Training days, celebrations and the everyday life of our learning community.</p>
            </div>

            <?php if (!empty($gallery_images)): ?>
                <div class="gallery-photo-grid">
                    <?php foreach ($gallery_images as $index => $image): ?>
                        <?php
                        $safe_name = htmlspecialchars($image['name'], ENT_QUOTES, 'UTF-8');
                        $safe_src = htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8');
                        ?>
                        <button type="button" class="gallery-photo-card" data-gallery-image="<?php echo $index; ?>" data-image-src="<?php echo $safe_src; ?>" data-image-title="<?php echo $safe_name; ?>" aria-label="View photo: <?php echo $safe_name; ?>">
                            <img src="<?php echo $safe_src; ?>" alt="<?php echo $safe_name; ?>" loading="lazy">
                            <span class="gallery-photo-zoom" aria-hidden="true">↗</span>
                            <span class="gallery-photo-caption"><strong><?php echo $safe_name; ?></strong><small>NVTI Baddegama</small></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php elseif (!$gallery_data_available): ?>
                <div class="gallery-empty-state">
                    <span aria-hidden="true">▧</span>
                    <h3>Gallery is temporarily unavailable</h3>
                    <p>We could not load the photo collection just now. Please check back soon.</p>
                </div>
            <?php else: ?>
                <div class="gallery-empty-state">
                    <span aria-hidden="true">▧</span>
                    <h3>New moments are on the way</h3>
                    <p>There are no photographs in the gallery yet. Please visit again soon.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <dialog class="gallery-viewer" id="gallery-viewer" aria-label="Gallery photo viewer">
        <button type="button" class="gallery-viewer-close" data-viewer-close aria-label="Close photo viewer">×</button>
        <button type="button" class="gallery-viewer-arrow gallery-viewer-previous" data-viewer-previous aria-label="Previous photo">←</button>
        <figure>
            <img src="" alt="" id="gallery-viewer-image">
            <figcaption><strong id="gallery-viewer-title"></strong><span id="gallery-viewer-position"></span></figcaption>
        </figure>
        <button type="button" class="gallery-viewer-arrow gallery-viewer-next" data-viewer-next aria-label="Next photo">→</button>
    </dialog>
</main>

<script>
(() => {
    const featureSlides = Array.from(document.querySelectorAll('.gallery-feature-slide'));
    const featureDots = Array.from(document.querySelectorAll('.gallery-feature-dot'));
    const featureTitle = document.getElementById('gallery-feature-title');
    const photos = Array.from(document.querySelectorAll('.gallery-photo-card'));
    const viewer = document.getElementById('gallery-viewer');
    const viewerImage = document.getElementById('gallery-viewer-image');
    const viewerTitle = document.getElementById('gallery-viewer-title');
    const viewerPosition = document.getElementById('gallery-viewer-position');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const hero = document.querySelector('.gallery-hero');
    let activeSlide = 0;
    let activePhoto = 0;
    let slideshowTimer;

    const showFeature = (index) => {
        if (!featureSlides.length) return;
        activeSlide = (index + featureSlides.length) % featureSlides.length;
        featureSlides.forEach((slide, position) => slide.classList.toggle('is-active', position === activeSlide));
        featureDots.forEach((dot, position) => {
            const isActive = position === activeSlide;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-pressed', String(isActive));
        });
        const image = featureSlides[activeSlide].querySelector('img');
        if (image && featureTitle) featureTitle.textContent = photos.find((photo) => photo.dataset.imageSrc === image.getAttribute('src'))?.dataset.imageTitle || 'Institute life at NVTI';
    };

    const restartSlideshow = () => {
        window.clearInterval(slideshowTimer);
        if (!reduceMotion && featureSlides.length > 1 && !document.hidden && !hero?.matches(':hover') && !hero?.contains(document.activeElement)) {
            slideshowTimer = window.setInterval(() => showFeature(activeSlide + 1), 6500);
        }
    };

    document.querySelector('[data-gallery-previous]')?.addEventListener('click', () => { showFeature(activeSlide - 1); restartSlideshow(); });
    document.querySelector('[data-gallery-next]')?.addEventListener('click', () => { showFeature(activeSlide + 1); restartSlideshow(); });
    featureDots.forEach((dot) => dot.addEventListener('click', () => { showFeature(Number(dot.dataset.gallerySlide)); restartSlideshow(); }));
    hero?.addEventListener('pointerenter', () => window.clearInterval(slideshowTimer));
    hero?.addEventListener('pointerleave', restartSlideshow);
    hero?.addEventListener('focusin', () => window.clearInterval(slideshowTimer));
    hero?.addEventListener('focusout', (event) => { if (!hero.contains(event.relatedTarget)) restartSlideshow(); });
    document.addEventListener('visibilitychange', restartSlideshow);
    restartSlideshow();

    const showPhoto = (index) => {
        if (!photos.length) return;
        activePhoto = (index + photos.length) % photos.length;
        const photo = photos[activePhoto];
        viewerImage.src = photo.dataset.imageSrc;
        viewerImage.alt = photo.dataset.imageTitle;
        viewerTitle.textContent = photo.dataset.imageTitle;
        viewerPosition.textContent = `${activePhoto + 1} / ${photos.length}`;
    };

    photos.forEach((photo, index) => photo.addEventListener('click', () => {
        showPhoto(index);
        if (!viewer.open) viewer.showModal();
    }));
    document.querySelector('[data-viewer-close]')?.addEventListener('click', () => viewer.close());
    document.querySelector('[data-viewer-previous]')?.addEventListener('click', () => showPhoto(activePhoto - 1));
    document.querySelector('[data-viewer-next]')?.addEventListener('click', () => showPhoto(activePhoto + 1));
    viewer.addEventListener('click', (event) => { if (event.target === viewer) viewer.close(); });
    viewer.addEventListener('close', () => { viewerImage.src = ''; });
    document.addEventListener('keydown', (event) => {
        if (!viewer.open) return;
        if (event.key === 'ArrowLeft') showPhoto(activePhoto - 1);
        if (event.key === 'ArrowRight') showPhoto(activePhoto + 1);
    });
})();
</script>

<?php include_once('../include/footer.php'); ?>
