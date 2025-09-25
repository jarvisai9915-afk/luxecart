<?php
require_once '../common/config.php';
requireAdminLogin();

$pageTitle = 'Manage Banners';
$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $link = trim($_POST['link']);
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../uploads/banners/';
                
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0755, true)) {
                        $error = 'Failed to create upload directory';
                    }
                }
                
                if (empty($error)) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $maxSize = 10 * 1024 * 1024; // 10MB for banners
                    
                    if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                        $error = 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.';
                    } elseif ($_FILES['image']['size'] > $maxSize) {
                        $error = 'File size too large. Maximum size is 10MB.';
                    } else {
                        $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                        $imageName = time() . '_' . uniqid() . '.' . $fileExtension;
                        $uploadPath = $uploadDir . $imageName;
                        
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                            $stmt = $pdo->prepare("INSERT INTO banners (image, link) VALUES (?, ?)");
                            if ($stmt->execute([$imageName, $link])) {
                                $success = 'Banner added successfully';
                            } else {
                                $error = 'Failed to add banner';
                            }
                        } else {
                            $error = 'Failed to upload image. Please check directory permissions.';
                        }
                    }
                }
            } else {
                switch ($_FILES['image']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $error = 'File size exceeds the maximum allowed size.';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $error = 'File was only partially uploaded. Please try again.';
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $error = 'Banner image is required';
                        break;
                    case UPLOAD_ERR_NO_TMP_DIR:
                        $error = 'Temporary folder is missing. Please contact administrator.';
                        break;
                    case UPLOAD_ERR_CANT_WRITE:
                        $error = 'Failed to write file to disk. Please contact administrator.';
                        break;
                    default:
                        $error = 'Unknown upload error occurred.';
                        break;
                }
            }
        } elseif ($_POST['action'] === 'delete') {
            $bannerId = $_POST['banner_id'];
            
            // Get banner image to delete file
            $stmt = $pdo->prepare("SELECT image FROM banners WHERE id = ?");
            $stmt->execute([$bannerId]);
            $banner = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($banner) {
                // Delete from database
                $stmt = $pdo->prepare("DELETE FROM banners WHERE id = ?");
                if ($stmt->execute([$bannerId])) {
                    // Delete image file
                    $imagePath = '../uploads/banners/' . $banner['image'];
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    $success = 'Banner deleted successfully';
                } else {
                    $error = 'Failed to delete banner';
                }
            }
        }
    }
}

// Get all banners
$banners = $pdo->query("SELECT * FROM banners ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

 Add Banner Form 
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Add New Banner</h2>
    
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
    
    <form method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="action" value="add">
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Banner Image (16:9 ratio recommended)</label>
            <input type="file" name="image" accept="image/*" required 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
            <p class="text-sm text-gray-500 mt-1">Recommended size: 1920x1080 pixels</p>
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Link (Optional)</label>
            <input type="url" name="link" placeholder="https://example.com" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <button type="submit" class="bg-sky-600 text-white px-6 py-3 rounded-lg hover:bg-sky-700 transition-colors">
            Add Banner
        </button>
    </form>
</div>

 Banners List 
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">All Banners</h2>
    </div>
    
    <?php if (empty($banners)): ?>
        <div class="p-6 text-center text-gray-500">
            <i class="fas fa-image text-3xl mb-3"></i>
            <p>No banners added yet</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
            <?php foreach ($banners as $banner): ?>
                <div class="border border-gray-200 rounded-lg overflow-hidden">
                    <div class="aspect-video bg-gray-200">
                        <img src="../uploads/banners/<?php echo htmlspecialchars($banner['image']); ?>" 
                             alt="Banner" class="w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <?php if ($banner['link']): ?>
                            <p class="text-sm text-gray-600 mb-3">
                                <i class="fas fa-link mr-1"></i>
                                <a href="<?php echo htmlspecialchars($banner['link']); ?>" target="_blank" 
                                   class="text-sky-600 hover:text-sky-700 break-all">
                                    <?php echo htmlspecialchars($banner['link']); ?>
                                </a>
                            </p>
                        <?php else: ?>
                            <p class="text-sm text-gray-500 mb-3">No link attached</p>
                        <?php endif; ?>
                        
                        <button onclick="deleteBanner(<?php echo $banner['id']; ?>)" 
                                class="w-full bg-red-600 text-white py-2 px-4 rounded hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteBanner(bannerId) {
    if (confirm('Are you sure you want to delete this banner?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="banner_id" value="${bannerId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once 'common/bottom.php'; ?>
