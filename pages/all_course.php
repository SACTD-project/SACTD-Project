<?php
// Header includes connection.php, so connection is already available
include_once('../include/header.php');

// Resolve and apply the optional category filter.
$category_id = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: 0;
$nvq_filter = filter_input(INPUT_GET, 'nvq', FILTER_VALIDATE_INT) ?: 0;
$duration_filter = filter_input(INPUT_GET, 'duration', FILTER_VALIDATE_INT) ?: 0;
$category_name = 'All Courses';
$course_query_error = false;
$course_search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$course_levels = [];
$course_durations = [];
$course_data_available = isset($con) && $con instanceof mysqli && !$con->connect_error;

if ($course_data_available && $category_id > 0) {
    $category_stmt = $con->prepare('SELECT category_name FROM course_categories WHERE id = ?');
    if ($category_stmt) {
        $category_stmt->bind_param('i', $category_id);
        if ($category_stmt->execute()) {
            $category_result = $category_stmt->get_result();
            if ($category_result && ($category_row = $category_result->fetch_assoc())) {
                $category_name = $category_row['category_name'];
            }
        } else {
            $course_query_error = true;
        }
        $category_stmt->close();
    } else {
        $course_query_error = true;
    }
}

$levels_result = $course_data_available ? $con->query("SELECT DISTINCT nvq_level FROM course WHERE status = 'active' ORDER BY nvq_level") : false;
if ($levels_result) {
    while ($level_row = $levels_result->fetch_assoc()) {
        $course_levels[] = (int)$level_row['nvq_level'];
    }
}
$durations_result = $course_data_available ? $con->query("SELECT DISTINCT course_duration FROM course WHERE status = 'active' ORDER BY course_duration") : false;
if ($durations_result) {
    while ($duration_row = $durations_result->fetch_assoc()) {
        $course_durations[] = (int)$duration_row['course_duration'];
    }
}

$query = "SELECT * FROM course WHERE status = 'active'
    AND (? = '' OR category = ?)
    AND (? = 0 OR nvq_level = ?)
    AND (? = 0 OR course_duration = ?)
    AND (? = '' OR course_name LIKE ? OR course_type LIKE ? OR course_no LIKE ?)
    ORDER BY nvq_level DESC, id ASC";
$search_pattern = '%' . $course_search . '%';
$stmt = $course_data_available ? $con->prepare($query) : false;
$result = false;
if (!$stmt) {
    $course_query_error = true;
} else {
    $category_value = $category_id > 0 ? (string)$category_id : '';
    $stmt->bind_param('ssiiiissss', $category_value, $category_value, $nvq_filter, $nvq_filter, $duration_filter, $duration_filter, $course_search, $search_pattern, $search_pattern, $search_pattern);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
    } else {
        $course_query_error = true;
    }
}
// --- END course filter logic ---
?>

    <main class="course-catalog-page container mx-auto px-4 py-12">
        
        <header class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-extrabold text-primary-blue mb-4 leading-tight">
                <?php echo htmlspecialchars($course_search !== '' ? 'Search results' : $category_name, ENT_QUOTES, 'UTF-8'); ?>
            </h1>
            <?php if ($course_search !== ''): ?>
                <p class="text-lg md:text-xl text-secondary-gray max-w-2xl mx-auto">Courses matching “<?php echo htmlspecialchars($course_search, ENT_QUOTES, 'UTF-8'); ?>”<?php echo $category_id > 0 ? ' in ' . htmlspecialchars($category_name, ENT_QUOTES, 'UTF-8') : ''; ?></p>
                <a href="all_course.php<?php echo $category_id > 0 ? '?category_id=' . (int)$category_id : ''; ?>" class="text-indigo-600 hover:underline">Clear search</a>
            <?php elseif ($category_id > 0): // Show 'Back' link if filtering ?>
                 <a href="all_course.php" class="text-indigo-600 hover:underline">&larr; Back to All Courses</a>
            <?php else: // Show default subtitle if NOT filtering ?>
                <p class="text-lg md:text-xl text-secondary-gray max-w-2xl mx-auto">
                    Find the perfect course to build your future.
                </p>
            <?php endif; ?>
        </header>

        <form class="course-filter-bar" action="all_course.php" method="get" aria-label="Filter course listings">
            <label class="course-filter-search">
                <span>Search courses</span>
                <input type="search" name="q" value="<?php echo htmlspecialchars($course_search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Course name or course number">
            </label>
            <label>
                <span>Study area</span>
                <select name="category_id">
                    <option value="0">All study areas</option>
                    <?php foreach (($categories_nav ?? []) as $nav_category): ?>
                        <option value="<?php echo (int)$nav_category['id']; ?>" <?php echo $category_id === (int)$nav_category['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($nav_category['category_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>NVQ level</span>
                <select name="nvq">
                    <option value="0">All levels</option>
                    <?php foreach ($course_levels as $level): ?>
                        <option value="<?php echo $level; ?>" <?php echo $nvq_filter === $level ? 'selected' : ''; ?>>NVQ Level <?php echo $level; ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>Duration</span>
                <select name="duration">
                    <option value="0">Any duration</option>
                    <?php foreach ($course_durations as $duration): ?>
                        <option value="<?php echo $duration; ?>" <?php echo $duration_filter === $duration ? 'selected' : ''; ?>><?php echo $duration; ?> <?php echo $duration > 24 ? 'hours' : 'months'; ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="course-filter-submit">Find courses <span aria-hidden="true">→</span></button>
            <?php if ($category_id > 0 || $nvq_filter > 0 || $duration_filter > 0 || $course_search !== ''): ?>
                <a class="course-filter-clear" href="all_course.php">Clear filters</a>
            <?php endif; ?>
        </form>

        <div class="course-catalog-grid grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">

            <?php
            // Check if there are any courses to display
            if ($result && $result->num_rows > 0) {
                
                // Loop through each course from the database
                while ($course = $result->fetch_assoc()) {
            ?>

            <article class="course-catalog-card flex flex-col bg-white border border-gray-200 rounded-2xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2 group">
                
                <div class="relative overflow-hidden">
                    <?php 
                        // --- ROBUST IMAGE HANDLING ---
                        $placeholder_text = !empty($course['course_name']) ? urlencode($course['course_name']) : 'Course';
                        $default_image_url = 'https://placehold.co/600x400/1e293b/9ca3af?text=' . $placeholder_text;
                        $image_src = $default_image_url;

                        if (!empty($course['course_image']) && file_exists('../uploads/course_images/' . $course['course_image'])) {
                            $image_path = '../uploads/course_images/' . $course['course_image'];
                             $image_src = $image_path;
                        }
                    ?>
                    <img src="<?php echo htmlspecialchars($image_src); ?>" 
                         alt="<?php echo htmlspecialchars($course['course_name']); ?>" 
                         class="w-full h-36 md:h-48 object-cover transition-transform duration-500 group-hover:scale-110">
                    
                    <span class="absolute top-2 right-2 inline-block rounded-md bg-green-600 px-2 py-1 text-xs font-semibold text-white shadow-md">
                        NVQ L  <?php echo htmlspecialchars($course['nvq_level']); ?>
                    </span>
                </div>

                <div class="p-4 md:p-5 flex flex-col flex-grow">
                    <p class="course-catalog-type text-xs md:text-sm font-medium text-indigo-600 mb-1">
                        <?php echo htmlspecialchars($course['course_type']); ?>
                    </p>
                    
                    <h2 class="course-catalog-title text-base md:text-lg font-bold text-gray-900 leading-tight mb-3">
                        <?php echo htmlspecialchars($course['course_name']); ?>
                    </h2>
                    
                    <div class="flex items-center gap-2 text-xs md:text-sm text-gray-600 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        <span> 
                        <?php if($course['course_duration']>24){ ?>
                             <?php echo htmlspecialchars($course['course_duration']); ?> Hrs</span>
                        <?php }else{ ?>
                             <?php echo htmlspecialchars($course['course_duration']); ?> Months</span>
                        <?php } ?>
                        
                        
                       <!--<?php echo htmlspecialchars($course['course_duration']); ?> Months</span>-->
                    </div>

                    <div class="mt-auto pt-4"> <a href="course_details.php?course_no=<?php echo htmlspecialchars($course['course_no']); ?>" 
                           class="block w-full rounded-lg bg-primary-blue text-white text-center font-semibold px-4 py-2.5 text-xs md:text-sm transition duration-300 hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transform hover:scale-105">View course details <span aria-hidden="true"></span></a>
                    </div>
                </div>
            </article>
            <?php
                } // End of the while loop
            } else {
                // Message to show if no courses are found
                $empty_message = $course_query_error
                    ? 'Course listings are temporarily unavailable. Please try again shortly.'
                    : ($course_search !== '' ? 'No active courses match your search.' : 'No courses found in this category.');
                echo '<p class="text-gray-600 col-span-full text-center py-10">' . htmlspecialchars($empty_message) . '</p>';
            }
            // Close statement and connection
            if ($stmt) {
                $stmt->close();
            }
            if(isset($con)) {
                $con->close();
            }
            ?>

        </div>
    </main>

<?php 
// Include the footer
include_once('../include/footer.php'); 
?>
