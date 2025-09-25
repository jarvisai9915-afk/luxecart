<?php
require_once 'common/config.php';
requireLogin();

$courseId = $_GET['course_id'] ?? 0;
$videoId = $_GET['video_id'] ?? 0;

// Verify user has purchased this course
if (!hasPurchasedCourse($_SESSION['user_id'], $courseId)) {
    header('Location: course_detail.php?id=' . $courseId);
    exit;
}

// Get course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    header('Location: mycourses.php');
    exit;
}

// Get all chapters and videos for this course
$stmt = $pdo->prepare("
    SELECT c.id as chapter_id, c.title as chapter_title, 
           v.id as video_id, v.title as video_title, v.filename
    FROM chapters c 
    LEFT JOIN videos v ON c.id = v.chapter_id 
    WHERE c.course_id = ? 
    ORDER BY c.id ASC, v.id ASC
");
$stmt->execute([$courseId]);
$courseContent = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Organize content by chapters
$chapters = [];
foreach ($courseContent as $item) {
    $chapterId = $item['chapter_id'];
    if (!isset($chapters[$chapterId])) {
        $chapters[$chapterId] = [
            'id' => $chapterId,
            'title' => $item['chapter_title'],
            'videos' => []
        ];
    }
    
    if ($item['video_id']) {
        $chapters[$chapterId]['videos'][] = [
            'id' => $item['video_id'],
            'title' => $item['video_title'],
            'filename' => $item['filename']
        ];
    }
}

// Get current video details
$currentVideo = null;
if ($videoId) {
    $stmt = $pdo->prepare("
        SELECT v.*, c.title as chapter_title 
        FROM videos v 
        JOIN chapters c ON v.chapter_id = c.id 
        WHERE v.id = ? AND c.course_id = ?
    ");
    $stmt->execute([$videoId, $courseId]);
    $currentVideo = $stmt->fetch(PDO::FETCH_ASSOC);
}

// If no video selected, get first video
if (!$currentVideo && !empty($chapters)) {
    foreach ($chapters as $chapter) {
        if (!empty($chapter['videos'])) {
            $currentVideo = $chapter['videos'][0];
            $currentVideo['chapter_title'] = $chapter['title'];
            $videoId = $currentVideo['id'];
            break;
        }
    }
}

$pageTitle = $course['title'];
require_once 'common/header.php';
?>

<div class="flex flex-col lg:flex-row h-screen">
     Video Player Section 
    <div class="flex-1 bg-black">
        <?php if ($currentVideo): ?>
            <div class="relative h-full">
                <video id="courseVideo" class="w-full h-full" controls controlsList="nodownload" disablePictureInPicture>
                    <source src="uploads/videos/<?php echo htmlspecialchars($currentVideo['filename']); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
                 Video Info Overlay 
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-4">
                    <h2 class="text-white text-lg font-semibold"><?php echo htmlspecialchars($currentVideo['title']); ?></h2>
                    <p class="text-gray-300 text-sm"><?php echo htmlspecialchars($currentVideo['chapter_title']); ?></p>
                </div>
            </div>
        <?php else: ?>
            <div class="h-full flex items-center justify-center text-white">
                <div class="text-center">
                    <i class="fas fa-video text-4xl mb-4"></i>
                    <p class="text-lg">No videos available in this course yet</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
     Course Content Sidebar 
    <div class="w-full lg:w-96 bg-white border-l border-gray-200 overflow-y-auto">
        <div class="p-4 border-b border-gray-200">
            <h1 class="text-lg font-bold text-gray-800"><?php echo htmlspecialchars($course['title']); ?></h1>
            <p class="text-sm text-gray-600">Course Content</p>
        </div>
        
        <div class="divide-y divide-gray-200">
            <?php foreach ($chapters as $chapter): ?>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-3"><?php echo htmlspecialchars($chapter['title']); ?></h3>
                    
                    <?php if (empty($chapter['videos'])): ?>
                        <p class="text-sm text-gray-500">No videos in this chapter</p>
                    <?php else: ?>
                        <div class="space-y-2">
                            <?php foreach ($chapter['videos'] as $video): ?>
                                <a href="?course_id=<?php echo $courseId; ?>&video_id=<?php echo $video['id']; ?>" 
                                   class="block p-3 rounded-lg hover:bg-gray-50 transition-colors <?php echo $video['id'] == $videoId ? 'bg-sky-50 border border-sky-200' : 'border border-gray-200'; ?>">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-play-circle text-sky-600"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                <?php echo htmlspecialchars($video['title']); ?>
                                            </p>
                                        </div>
                                        <?php if ($video['id'] == $videoId): ?>
                                            <div class="flex-shrink-0">
                                                <i class="fas fa-volume-up text-sky-600"></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
         Back to Courses 
        <div class="p-4 border-t border-gray-200">
            <a href="mycourses.php" class="block w-full bg-gray-600 text-white text-center py-3 rounded-lg hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to My Courses
            </a>
        </div>
    </div>
</div>

<script>
// Disable video download and right-click
const video = document.getElementById('courseVideo');

if (video) {
    // Disable right-click on video
    video.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });
    
    // Disable keyboard shortcuts for downloading
    video.addEventListener('keydown', function(e) {
        // Disable Ctrl+S, Ctrl+A, etc.
        if (e.ctrlKey && (e.key === 's' || e.key === 'a')) {
            e.preventDefault();
        }
    });
    
    // Prevent drag and drop
    video.addEventListener('dragstart', function(e) {
        e.preventDefault();
    });
    
    // Additional security measures
    video.addEventListener('loadstart', function() {
        // Remove download attribute if present
        video.removeAttribute('download');
    });
}

// Disable text selection on video controls
document.addEventListener('selectstart', function(e) {
    if (e.target.closest('#courseVideo')) {
        e.preventDefault();
    }
});

// Disable F12 and other developer tools shortcuts
document.addEventListener('keydown', function(e) {
    // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
    if (e.key === 'F12' || 
        (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
        (e.ctrlKey && e.key === 'u')) {
        e.preventDefault();
    }
});
</script>

<style>
/* Hide video download button in Chrome */
video::-webkit-media-controls-download-button {
    display: none;
}

video::-webkit-media-controls-enclosure {
    overflow: hidden;
}

/* Additional video protection */
video {
    pointer-events: auto;
}

video::-webkit-media-controls-panel {
    background-color: rgba(0, 0, 0, 0.8);
}
</style>

<?php require_once 'common/bottom.php'; ?>
