<?php
define('SACTD_BASE', '../');
require_once __DIR__ . '/../includes/config.php';

$PAGE_TITLE = 'About SACTD';
$PAGE_DESC  = 'The South Asian Centre for Teacher Development (SACTD) is a UNESCO Category 2 Centre in Meepe, Sri Lanka, dedicated to transforming teacher education across South Asia.';
$ACTIVE     = 'about';
$PAGE_HEAD  = page_banner(
    'About SACTD',
    'A UNESCO Category 2 Centre dedicated to transforming teacher education across South Asia.',
    [['Home', url('index.php')], ['About', null]]
);

$FOCUS = [
    ['title' => 'Inclusive, equitable quality education', 'text' => 'Contributing to Sustainable Development Goal 4 by promoting inclusive, equitable and high-quality education for every learner.'],
    ['title' => 'Teacher professionalisation', 'text' => 'Building the knowledge, skills and practices teachers need to be effective educators across the SAARC region.'],
    ['title' => 'Regional collaboration', 'text' => 'Working with eight member countries to share expertise, resources and good practice across South Asia.'],
    ['title' => 'Centre of excellence', 'text' => 'Strengthening institutional capacity, infrastructure and partnerships to become a regional centre of excellence.'],
];

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="detail-grid">
            <div class="prose">
                <span class="eyebrow">Who we are</span>
                <h2>Transforming teacher education across South Asia</h2>
                <p>The South Asian Centre for Teacher Development (SACTD) is a UNESCO Category 2 Centre located in Meepe, Sri Lanka. Established through the partnership between UNESCO and the Government of Sri Lanka, SACTD contributes to achieving Sustainable Development Goal 4 by promoting inclusive, equitable and high-quality education.</p>
                <p>With about 12.9 million teachers in SAARC countries &mdash; a significant proportion of them untrained &mdash; SACTD provides training and advisory services to transform the entire community of teachers across the region and to support teacher professionalisation.</p>

                <h2>Our focus areas</h2>
                <?php foreach ($FOCUS as $item): ?>
                    <h3 style="margin-top:1.4em;"><?= e($item['title']) ?></h3>
                    <p><?= e($item['text']) ?></p>
                <?php endforeach; ?>

                <h2>A decade of expertise</h2>
                <p>SACTD has built a decade of expertise in teacher development, regional partnerships and educational research. Through its digital learning space, SACTD empowers South Asian teachers with resource sharing, professional networking and open discussions on teaching practice and policy.</p>
                <p>SACTD fosters regional collaboration by offering localised, high-quality teacher training that is accessible, interactive and multilingual.</p>
            </div>

            <aside>
                <div class="side-card">
                    <h3 style="margin-top:0;">At a glance</h3>
                    <div class="fact-row"><span>Type</span><span>UNESCO Category 2 Centre</span></div>
                    <div class="fact-row"><span>Location</span><span><?= e(SITE_ADDRESS) ?></span></div>
                    <div class="fact-row"><span>Established by</span><span>UNESCO &amp; Govt. of Sri Lanka</span></div>
                    <div class="fact-row"><span>Member countries</span><span><?= count($COUNTRIES) ?></span></div>
                    <div class="fact-row"><span>Phone</span><span><?= e(SITE_PHONE) ?></span></div>
                </div>
                <div class="side-card" style="margin-top:20px;">
                    <h3 style="margin-top:0;">Member countries</h3>
                    <div class="chips">
                        <?php foreach ($COUNTRIES as $country): ?>
                            <span class="chip"><?= e($country) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-band">
            <div>
                <h2>Partner with SACTD</h2>
                <p>We welcome collaborations with institutions, researchers, policymakers and development partners.</p>
            </div>
            <div class="cta-actions">
                <a class="btn btn-light" href="<?= e(url('pages/contact.php')) ?>">Get in touch</a>
            </div>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
