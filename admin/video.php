<?php
require_once '../common/config.php';
requireAdminLogin();

$chapterId = $_GET['chapter_id'] ?? 0;

// Get chapter and course details
$stmt = $pdo->prepare("
    SELECT c.*, co.title as course_title, co.id as course_id 
    FROM chapters c 
    JOIN courses co ON c.course_id = co.id 
    WHERE c.id = ?
");
$stmt->execute([$chapterId]);
$chapter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$chapter) {
    header('Location: course.php');
    exit;
}

$pageTitle = 'Manage Videos - ' . $chapter['title'];
$success = '';
$error = '';

// Handle AJAX video upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_video') {
    header('Content-Type: application/json');
    
    $title = trim($_POST['title']);
    
    if (empty($title)) {
        echo json_encode(['success' => false, 'message' => 'Video title is required']);
        exit;
    }
    
    if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Please select a video file']);
        exit;
    }
    
    $file = $_FILES['video'];
    $allowedTypes = ['video/mp4'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Only MP4 files are allowed']);
        exit;
    }
    
    // Generate unique filename
    $uploadDir = '../uploads/videos/';
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    $uploadPath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $stmt = $pdo->prepare("INSERT INTO videos (chapter_id, title, filename) VALUES (?, ?, ?)");
        if ($stmt->execute([$chapterId, $title, $filename])) {
            echo json_encode(['success' => true, 'message' => 'Video uploaded successfully']);
        } else {
            unlink($uploadPath); // Delete uploaded file if database insert fails
            echo json_encode(['success' => false, 'message' => 'Failed to save video information']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload video file']);
    }
    exit;
}

// Handle video deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_video') {
    $videoId = $_POST['video_id'];
    
    // Get video filename
    $stmt = $pdo->prepare("SELECT filename FROM videos WHERE id = ? AND chapter_id = ?");
    $stmt->execute([$videoId, $chapterId]);
    $video = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($video) {
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
        if ($stmt->execute([$videoId])) {
            // Delete video file
            $videoPath = '../uploads/videos/' . $video['filename'];
            if (file_exists($videoPath)) {
                unlink($videoPath);
            }
            $success = 'Video deleted successfully';
        } else {
            $error = 'Failed to delete video';
        }
    }
}

// Get all videos for this chapter
$stmt = $pdo->prepare("SELECT * FROM videos WHERE chapter_id = ? ORDER BY id ASC");
$stmt->execute([$chapterId]);
$videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

 Chapter Info 
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800"><?php echo htmlspecialchars($chapter['title']); ?></h1>
            <p class="text-gray-600">Course: <?php echo htmlspecialchars($chapter['course_title']); ?></p>
        </div>
        <a href="chapter.php?course_id=<?php echo $chapter['course_id']; ?>" 
           class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Chapters
        </a>
    </div>
</div>

 Upload Video Form 
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Upload New Video</h2>
    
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
    
    <form id="videoUploadForm" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Video Title</label>
            <input type="text" name="title" required 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Video File (MP4 only)</label>
            <input type="file" name="video" accept="video/mp4" required 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <button type="submit" id="uploadBtn" 
                class="bg-sky-600 text-white px-6 py-3 rounded-lg hover:bg-sky-700 transition-colors">
            Upload Video
        </button>
    </form>
    
     Upload Progress 
    <div id="uploadProgress" class="hidden mt-4">
        <div class="bg-gray-200 rounded-full h-2">
            <div id="progressBar" class="bg-sky-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
        </div>
        <p id="progressText" class="text-sm text-gray-600 mt-2">Uploading...</p>
    </div>
</div>

 Videos List 
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">Chapter Videos</h2>
    </div>
    
    <?php if (empty($videos)): ?>
        <div class="p-6 text-center text-gray-500">
            <i class="fas fa-video text-3xl mb-3"></i>
            <p>No videos uploaded yet</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-gray-200">
            <?php foreach ($videos as $index => $video): ?>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900">
                                Video <?php echo $index + 1; ?>: <?php echo htmlspecialchars($video['title']); ?>
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                File: <?php echo htmlspecialchars($video['filename']); ?>
                            </p>
                        </div>
                        <div class="flex space-x-3">
                            <button onclick="deleteVideo(<?php echo $video['id']; ?>)" 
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
document.getElementById('videoUploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'upload_video');
    
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadProgress = document.getElementById('uploadProgress');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    
    uploadBtn.disabled = true;
    uploadBtn.textContent = 'Uploading...';
    uploadProgress.classList.remove('hidden');
    
    const xhr = new XMLHttpRequest();
    
    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            const percentComplete = (e.loaded / e.total) * 100;
            progressBar.style.width = percentComplete + '%';
            progressText.textContent = `Uploading... ${Math.round(percentComplete)}%`;
        }
    });
    
    xhr.addEventListener('load', function() {
        try {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                alert(response.message);
                location.reload();
            } else {
                alert('Upload failed: ' + response.message);
            }
        } catch (e) {
            alert('Upload failed: Invalid response');
        }
        
        uploadBtn.disabled = false;
        uploadBtn.textContent = 'Upload Video';
        uploadProgress.classList.add('hidden');
        progressBar.style.width = '0%';
    });
    
    xhr.addEventListener('error', function() {
        alert('Upload failed: Network error');
        uploadBtn.disabled = false;
        uploadBtn.textContent = 'Upload Video';
        uploadProgress.classList.add('hidden');
        progressBar.style.width = '0%';
    });
    
    xhr.open('POST', 'video.php?chapter_id=<?php echo $chapterId; ?>');
    xhr.send(formData);
});

function deleteVideo(videoId) {
    if (confirm('Are you sure you want to delete this video?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_video">
            <input type="hidden" name="video_id" value="${videoId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once 'common/bottom.php'; ?>
