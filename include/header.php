<?php
// Start session if needed by other parts
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Include connection to fetch categories
include_once(__DIR__ . '/connection.php'); // Use absolute path

// Fetch all categories for the dropdown
$categories_nav = [];
if (isset($con)) { // Check if connection exists
    $category_nav_query = "SELECT * FROM course_categories ORDER BY category_name ASC";
    $category_nav_result = $con->query($category_nav_query);
    if ($category_nav_result && $category_nav_result->num_rows > 0) {
        while ($row = $category_nav_result->fetch_assoc()) {
            $categories_nav[] = $row;
        }
    }
    // We don't close $con here, as the page including this header will close it
}

$site_seasonal_settings = [
    'active_season' => 'off',
    'animation_enabled' => 1,
    'popup_enabled' => 0,
    'popup_title' => '',
    'popup_message' => '',
    'popup_button_text' => '',
    'popup_button_url' => '',
    'popup_image' => null,
    'popup_delay' => 1200,
    'popup_frequency' => 'session',
    'updated_at' => '',
];
if (isset($con) && $con instanceof mysqli) {
    $seasonal_result = $con->query('SELECT active_season, animation_enabled, popup_enabled, popup_title, popup_message, popup_button_text, popup_button_url, popup_image, popup_delay, popup_frequency, updated_at FROM site_seasonal_settings WHERE id = 1 LIMIT 1');
    if ($seasonal_result && ($seasonal_row = $seasonal_result->fetch_assoc())) {
        $site_seasonal_settings = array_merge($site_seasonal_settings, $seasonal_row);
    }
}
$site_seasonal_settings['active_season'] = in_array($site_seasonal_settings['active_season'], ['christmas', 'new_year', 'avurudu', 'deepawali'], true) ? $site_seasonal_settings['active_season'] : 'off';
$christmas_nav_active = $site_seasonal_settings['active_season'] === 'christmas' && (int)$site_seasonal_settings['animation_enabled'] === 1;
?>
  







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NVTI Baddegama | Vocational Training & Courses</title>
    <meta name="description"
        content="Explore accredited vocational training programs at NVTI Baddegama. We offer courses in IT, Engineering, Hospitality, and more. Start your skilled career path today.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Merriweather:wght@400;700;800&display=swap" rel="stylesheet">

    <link rel="icon" href="../images/favicon.png" type="image/png">

    <link rel="apple-touch-icon" href="../apple-touch-icon.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="../css/style.css">

    <script src="../js/staff_script.js" defer></script>
    <link rel="icon" href="../images/favicon.png" type="image/png">
    
    
     <!-- Tailwind CSS CDN -->
    <!--<script src="https://cdn.tailwindcss.com"></script>-->
    <!--<script>-->
    <!--    tailwind.config = {-->
    <!--        theme: {-->
    <!--            extend: {-->
    <!--                colors: {-->
    <!--                    primary: '#7c1c20',-->
    <!--                    brandBlue: '#1e40af'-->
    <!--                }-->
    <!--            }-->
    <!--        }-->
    <!--    }-->
    <!--</script>-->
    <!-- Flowbite CSS -->
    <!--<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />-->
    <!-- FontAwesome for icons -->
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">-->
    <!-- Custom site styling -->
    <link rel="stylesheet" href="../css/event_style.css">
    <script>try{var t=localStorage.getItem("sactd-theme");if(t!=="dark"&&t!=="light"){t=(window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches)?"dark":"light";}document.documentElement.dataset.theme=t;}catch(e){}</script>
    <link rel="stylesheet" href="../css/theme.css">
    <?php if (($site_seasonal_settings['active_season'] !== 'off' && (int)$site_seasonal_settings['animation_enabled'] === 1) || (int)$site_seasonal_settings['popup_enabled'] === 1): ?>
        <link rel="stylesheet" href="../css/seasonal-effects.css?v=<?php echo (int) @filemtime(__DIR__ . '/../css/seasonal-effects.css'); ?>">
    <?php endif; ?>
    <script src="../js/theme.js" defer></script>


</head>

<body>
    <div class="site-utility-bar">
        <div class="site-utility-inner">
            <span class="site-utility-name">National Vocational Training Institute <span aria-hidden="true">·</span> Baddegama</span>
            <div class="site-utility-links">
                <a href="../docs/index.php">Downloads</a>
                <a href="../pages/events.php">Events</a>
                <a href="tel:+94912293119">+94 91 229 3119</a>
            </div>
        </div>
    </div>
    <nav class="nav-bg border-gray-200 sticky top-0 z-50 shadow-lg<?php echo $christmas_nav_active ? ' xmas' : ''; ?>">
        <!--<div class="max-w-screen-xl width-full flex flex-wrap items-center justify-between mx-auto p-2">-->
        <div class="w-full max-w-screen-2xl flex flex-wrap xl:flex-nowrap items-center justify-between mx-auto px-4 py-2">
            <a href="../pages/index.php" class="brand-lockup" aria-label="NVTI Baddegama home">
                <span class="brand-mark"><img src="../images/logo/NVTI_logo.png" alt="NVTI" /></span>
                <span class="brand-name">Baddegama</span>
            </a>

            <a href="../pages/register.php" class="mobile-apply-cta">Apply Now</a>

            <button data-collapse-toggle="navbar-dropdown" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-100 rounded-lg xl:hidden hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-200"
                aria-controls="navbar-dropdown" aria-expanded="false">
                <span class="sr-only">Toggle main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>

            <div class="hidden w-full xl:block xl:w-auto" id="navbar-dropdown">
                <!--<ul-->
                <!--    class="flex flex-col font-medium p-4 md:p-0 mt-4 md:flex-row md:space-x-6 rtl:space-x-reverse md:mt-0 md:border-0">-->
                <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 md:mt-0 xl:flex-row xl:flex-nowrap xl:items-center xl:space-x-2 rtl:space-x-reverse xl:whitespace-nowrap">
                    <li>
                        <a href="../pages/index.php"
                            class="block py-2 px-3 text-white rounded nav-hover-border nav-link-with-border xl:p-0 transition duration-300">Home</a>
                    </li>
                    <li>
                        <a href="../pages/about.php" class="block py-2 px-3 rounded nav-hover-border nav-link-with-border xl:p-0">About</a>
                    </li>
                    <li>
                        <a href="../pages/staff.php" class="block py-2 px-3 rounded nav-hover-border nav-link-with-border xl:p-0">Staff</a>
                    </li>

                    <li class="nav-menu-group nav-courses-group">
                        <details>
                            <summary class="nav-group-trigger">Courses <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg></summary>
                            <ul class="nav-group-panel nav-course-panel">
                                <?php if (!empty($categories_nav)): ?>
                                    <?php foreach ($categories_nav as $category): ?>
                                        <li><a href="../pages/all_course.php?category_id=<?php echo (int)$category['id']; ?>"><?php echo htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li><span class="nav-empty-state" role="status">No categories found</span></li>
                                <?php endif; ?>
                                <li class="nav-course-all"><a href="../pages/all_course.php">View all courses</a></li>
                            </ul>
                        </details>
                    </li>
                    <li>
                        <a href="../pages/success_stories.php" class="block py-2 px-3 rounded nav-hover-border nav-link-with-border xl:p-0">Success Stories</a>
                    </li>
                    <li>
                        <a href="../pages/events.php" class="block py-2 px-3 rounded nav-hover-border nav-link-with-border xl:p-0">Events</a>
                    </li>
                    <li>
                        <a href="../pages/gallery.php" class="block py-2 px-3 rounded nav-hover-border nav-link-with-border xl:p-0">Gallery</a>
                    </li>
                    <li>
                        <a href="../docs/index.php" class="block py-2 px-3 rounded nav-hover-border nav-link-with-border xl:p-0">Downloads</a>
                    </li>
                    <li class="xl:ml-1">
                        <button type="button" id="themeToggle" class="theme-switch" role="switch" aria-checked="false" aria-label="Toggle dark mode">
                            <span class="switch-track" aria-hidden="true">
                                <svg class="icon sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41-1.41"></path></svg>
                                <svg class="icon moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
                                <span class="switch-thumb"></span>
                            </span>
                        </button>
                    </li>
                    <li>
                        <a href="../pages/register.php"
                            class="block py-2 px-3 rounded bg-white text-primary nav-hover-border nav-link-with-border md:border-0 md:p-0 transition duration-300 xl:ml-2 register-cta">
                            Apply Now
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- 
    
-->

