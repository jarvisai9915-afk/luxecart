<?php
require_once 'common/config.php';
requireLogin();

$pageTitle = 'My Courses';

// Get user's purchased courses
$stmt = $pdo->prepare("
    SELECT c.*, o.created_at as purchase_date 
    FROM courses c 
    JOIN orders o ON c.id = o.course_id 
    WHERE o.user_id = ? AND o.status = 'completed' 
    ORDER BY o.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

<div class="p-4 pb-20">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">My Courses</h1>
    
    <?php if (empty($courses)): ?>
        <div class="text-center py-12">
            <i class="fas fa-graduation-cap text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-600 mb-2">No Courses Yet</h3>
            <p class="text-gray-500 mb-6">Start learning by purchasing your first course!</p>
            <a href="course.php" class="bg-sky-600 text-white px-6 py-3 rounded-lg hover:bg-sky-700 transition-colors">
                Browse Courses
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($courses as $course): ?>
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-20 h-20 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                            <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($course['title']); ?>" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p class="text-sm text-gray-500 mb-3">Purchased on <?php echo date('M j, Y', strtotime($course['purchase_date'])); ?></p>
                            <a href="watch.php?course_id=<?php echo $course['id']; ?>" 
                               class="bg-sky-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-sky-700 transition-colors">
                                Start Learning
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'common/bottom.php'; ?>
