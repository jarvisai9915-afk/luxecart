<?php
require_once '../common/config.php';
requireAdminLogin();

$courseId = $_GET['course_id'] ?? 0;

// Get course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    header('Location: course.php');
    exit;
}

$pageTitle = 'Manage Chapters - ' . $course['title'];
$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add_chapter') {
            $title = trim($_POST['title']);
            
            if (empty($title)) {
                $error = 'Chapter title is required';
            } else {
                $stmt = $pdo->prepare("INSERT INTO chapters (course_id, title) VALUES (?, ?)");
                if ($stmt->execute([$courseId, $title])) {
                    $success = 'Chapter added successfully';
                } else {
                    $error = 'Failed to add chapter';
                }
            }
        } elseif ($_POST['action'] === 'delete_chapter') {
            $chapterId = $_POST['chapter_id'];
            
            // Delete all videos in this chapter first
            $stmt = $pdo->prepare("SELECT filename FROM videos WHERE chapter_id = ?");
            $stmt->execute([$chapterId]);
            $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($videos as $video) {
                $videoPath = '../uploads/videos/' . $video['filename'];
                if (file_exists($videoPath)) {
                    unlink($videoPath);
                }
            }
            
            // Delete chapter (videos will be deleted by foreign key constraint)
            $stmt = $pdo->prepare("DELETE FROM chapters WHERE id = ? AND course_id = ?");
            if ($stmt->execute([$chapterId, $courseId])) {
                $success = 'Chapter deleted successfully';
            } else {
                $error = 'Failed to delete chapter';
            }
        }
    }
}

// Get all chapters for this course
$stmt = $pdo->prepare("
    SELECT c.*, COUNT(v.id) as video_count 
    FROM chapters c 
    LEFT JOIN videos v ON c.id = v.chapter_id 
    WHERE c.course_id = ? 
    GROUP BY c.id 
    ORDER BY c.id ASC
");
$stmt->execute([$courseId]);
$chapters = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

 Course Info 
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($course['title']); ?></h1>
            <p class="text-gray-600">Manage chapters and videos for this course</p>
        </div>
        <a href="course.php" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Courses
        </a>
    </div>
</div>

 Add Chapter Form 
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Add New Chapter</h2>
    
    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" class="flex space-x-4">
        <input type="hidden" name="action" value="add_chapter">
        <input type="text" name="title" placeholder="Chapter title" required 
               class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        <button type="submit" class="bg-sky-600 text-white px-6 py-3 rounded-lg hover:bg-sky-700 transition-colors">
            Add Chapter
        </button>
    </form>
</div>

 Chapters List 
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">Course Chapters</h2>
    </div>
    
    <?php if (empty($chapters)): ?>
        <div class="p-6 text-center text-gray-500">
            <i class="fas fa-list text-3xl mb-3"></i>
            <p>No chapters added yet</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-200">
            <?php foreach ($chapters as $index => $chapter): ?>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900">
                                Chapter <?php echo $index + 1; ?>: <?php echo htmlspecialchars($chapter['title']); ?>
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                <?php echo $chapter['video_count']; ?> video(s)
                            </p>
                        </div>
                        <div class="flex space-x-3">
                            <a href="video.php?chapter_id=<?php echo $chapter['id']; ?>" 
                               class="bg-sky-600 text-white px-4 py-2 rounded hover:bg-sky-700 transition-colors">
                                <i class="fas fa-video mr-2"></i>Manage Videos
                            </a>
                            <button onclick="deleteChapter(<?php echo $chapter['id']; ?>)" 
                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition-colors">
                                <i class="fas fa-trash mr-2"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteChapter(chapterId) {
    if (confirm('Are you sure you want to delete this chapter? All videos in this chapter will also be deleted.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_chapter">
            <input type="hidden" name="chapter_id" value="${chapterId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once 'common/bottom.php'; ?>
