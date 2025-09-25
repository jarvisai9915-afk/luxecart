<?php
require_once 'common/config.php';

$courseId = $_GET['id'] ?? 0;

// Get course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    header('Location: course.php');
    exit;
}

$pageTitle = $course['title'];

// Check if user has purchased this course
$hasPurchased = false;
if (isLoggedIn()) {
    $hasPurchased = hasPurchasedCourse($_SESSION['user_id'], $courseId);
}

require_once 'common/header.php';
?>

<div class="aspect-video bg-gradient-to-br from-purple-400 to-violet-600 overflow-hidden rounded-2xl mx-4 mt-4 card-3d">
    <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
         alt="<?php echo htmlspecialchars($course['title']); ?>" 
         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
</div>

<div class="p-6 pb-24">
    <div class="flex items-start justify-between mb-6">
        <h1 class="text-3xl font-bold text-white flex-1 mr-4 drop-shadow-lg"><?php echo htmlspecialchars($course['title']); ?></h1>
        <?php if (getDiscountPercentage($course['mrp'], $course['price']) > 0): ?>
            <span class="bg-green-500/20 text-green-300 text-sm px-4 py-2 rounded-full border border-green-400/30 backdrop-blur-sm">
                <?php echo getDiscountPercentage($course['mrp'], $course['price']); ?>% OFF
            </span>
        <?php endif; ?>
    </div>
    
    <div class="flex items-center space-x-4 mb-8">
        <span class="text-3xl font-bold text-purple-300"><?php echo formatPrice($course['price']); ?></span>
        <?php if ($course['mrp'] > $course['price']): ?>
            <span class="text-xl text-purple-200 line-through"><?php echo formatPrice($course['mrp']); ?></span>
        <?php endif; ?>
    </div>
    
    <div class="card-3d rounded-2xl p-6">
        <h2 class="text-xl font-bold text-white mb-4 flex items-center">
            <i class="fas fa-info-circle mr-3 text-purple-300"></i>
            Description
        </h2>
        <div class="text-purple-100 leading-relaxed">
            <?php echo nl2br(htmlspecialchars($course['description'])); ?>
        </div>
    </div>
</div>

<div class="fixed bottom-0 left-0 right-0 glass border-t border-white/20 p-4 z-30 backdrop-blur-lg">
    <?php if (!isLoggedIn()): ?>
        <a href="login.php" class="block w-full btn-purple text-white text-center py-4 rounded-xl font-bold text-lg">
            Login to Purchase
        </a>
    <?php elseif ($hasPurchased): ?>
        <a href="watch.php?course_id=<?php echo $courseId; ?>" class="block w-full bg-gradient-to-r from-green-500 to-green-600 text-white text-center py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300 hover:from-green-600 hover:to-green-700">
            Start Course
        </a>
    <?php else: ?>
        <a href="buy.php?course_id=<?php echo $courseId; ?>" class="block w-full btn-purple text-white text-center py-4 rounded-xl font-bold text-lg">
            Buy Now - <?php echo formatPrice($course['price']); ?>
        </a>
    <?php endif; ?>
</div>

<?php require_once 'common/bottom.php'; ?>
