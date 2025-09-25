<?php
require_once 'common/config.php';
$pageTitle = 'All Courses';

// Get filter parameters
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? 'latest';

// Build query
$query = "SELECT * FROM courses WHERE 1=1";
$params = [];

// Add sorting
switch ($sort) {
    case 'price_low':
        $query .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY price DESC";
        break;
    case 'latest':
    default:
        $query .= " ORDER BY created_at DESC";
        break;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

 Filters 
<div class="p-4 bg-white border-b">
    <div class="flex space-x-4">
        <select onchange="updateFilter('sort', this.value)" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
            <option value="latest" <?php echo $sort === 'latest' ? 'selected' : ''; ?>>Latest</option>
            <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
        </select>
    </div>
</div>

 Course Grid 
<div class="p-4 pb-20">
    <?php if (empty($courses)): ?>
        <div class="text-center py-12">
            <i class="fas fa-book text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-600 mb-2">No Courses Found</h3>
            <p class="text-gray-500">Check back later for new courses!</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 gap-4">
            <?php foreach ($courses as $course): ?>
                <div class="bg-white rounded-lg shadow-sm">
                    <a href="course_detail.php?id=<?php echo $course['id']; ?>">
                        <div class="aspect-video bg-gray-200 rounded-t-lg overflow-hidden">
                            <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($course['title']); ?>" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="p-3">
                            <h3 class="font-semibold text-gray-800 mb-2 text-sm line-clamp-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1">
                                    <span class="text-sm font-bold text-sky-600"><?php echo formatPrice($course['price']); ?></span>
                                    <?php if ($course['mrp'] > $course['price']): ?>
                                        <span class="text-xs text-gray-500 line-through"><?php echo formatPrice($course['mrp']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if (getDiscountPercentage($course['mrp'], $course['price']) > 0): ?>
                                    <span class="bg-green-100 text-green-800 text-xs px-1 py-0.5 rounded">
                                        <?php echo getDiscountPercentage($course['mrp'], $course['price']); ?>% OFF
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function updateFilter(type, value) {
    const url = new URL(window.location);
    url.searchParams.set(type, value);
    window.location.href = url.toString();
}
</script>

<?php require_once 'common/bottom.php'; ?>
