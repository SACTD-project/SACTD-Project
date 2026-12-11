<?php include_once('../include/header.php'); ?>

<main class="container mx-auto px-4 py-10 md:py-16">
    <header class="mx-auto mb-10 max-w-3xl text-center">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-primary">NVTI Baddegama</p>
        <h1 class="mb-4 text-4xl font-bold text-primary-blue md:text-5xl">Explore the Institute</h1>
        <p class="text-lg text-secondary-gray">Quick links to courses, institute information, student stories and resources.</p>
    </header>

    <div class="mx-auto grid max-w-5xl gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Discover NVTI</h2>
            <ul class="space-y-2">
                <li><a class="site-map-link" href="index.php">Home</a></li>
                <li><a class="site-map-link" href="about.php">About the Institute</a></li>
                <li><a class="site-map-link" href="staff.php">Our Staff</a></li>
                <li><a class="site-map-link" href="events.php">Events</a></li>
            </ul>
        </section>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Courses &amp; admissions</h2>
            <ul class="space-y-2">
                <li><a class="site-map-link" href="all_course.php">All Courses</a></li>
                <li><a class="site-map-link" href="register.php">Apply / Register</a></li>
            </ul>
        </section>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-xl font-bold text-gray-900">Stories &amp; resources</h2>
            <ul class="space-y-2">
                <li><a class="site-map-link" href="gallery.php">Gallery</a></li>
                <li><a class="site-map-link" href="success_stories.php">Success Stories</a></li>
                <li><a class="site-map-link" href="submit_story.php">Share Your Story</a></li>
                <li><a class="site-map-link" href="../docs/index.php">Documents</a></li>
            </ul>
        </section>
    </div>
</main>

<style>
    .site-map-link { display: inline-flex; min-height: 44px; align-items: center; color: var(--color-primary); font-weight: 600; text-decoration: underline; text-decoration-color: transparent; text-underline-offset: 4px; transition: text-decoration-color .18s ease; }
    .site-map-link:hover, .site-map-link:focus-visible { text-decoration-color: currentColor; }
    .site-map-link:focus-visible { outline: 2px solid var(--color-accent); outline-offset: 3px; }
</style>

<?php include_once('../include/footer.php'); ?>
