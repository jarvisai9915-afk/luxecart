<?php
require_once '../common/config.php';
requireAdminLogin();

$pageTitle = 'Manage Courses';
$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $title = trim($_POST['title']);
            $mrp = floatval($_POST['mrp']);
            $price = floatval($_POST['price']);
            $description = trim($_POST['description']);
            $courseId = $_POST['course_id'] ?? null;
            
            if (empty($title) || $mrp <= 0 || $price <= 0) {
                $error = 'Please fill all required fields with valid values';
            } else {
                // Handle image upload
                $imageName = '';
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = '../uploads/courses/';
                    
                    if (!is_dir($uploadDir)) {
                        if (!mkdir($uploadDir, 0755, true)) {
                            $error = 'Failed to create upload directory';
                        }
                    }
                    
                    if (empty($error)) {
                        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                        $maxSize = 5 * 1024 * 1024; // 5MB
                        
                        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                            $error = 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.';
                        } elseif ($_FILES['image']['size'] > $maxSize) {
                            $error = 'File size too large. Maximum size is 5MB.';
                        } else {
                            $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                            $imageName = time() . '_' . uniqid() . '.' . $fileExtension;
                            $uploadPath = $uploadDir . $imageName;
                            
                            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                                $error = 'Failed to upload image. Please check directory permissions.';
                            }
                        }
                    }
                } elseif ($_POST['action'] === 'add') {
                    $error = 'Course image is required';
                }
                
                if (empty($error)) {
                    if ($_POST['action'] === 'add') {
                        $stmt = $pdo->prepare("INSERT INTO courses (title, mrp, price, description, image) VALUES (?, ?, ?, ?, ?)");
                        if ($stmt->execute([$title, $mrp, $price, $description, $imageName])) {
                            $success = 'Course added successfully';
                        } else {
                            $error = 'Failed to add course';
                        }
                    } else {
                        // Edit course
                        if ($imageName) {
                            $stmt = $pdo->prepare("SELECT image FROM courses WHERE id = ?");
                            $stmt->execute([$courseId]);
                            $oldCourse = $stmt->fetch(PDO::FETCH_ASSOC);
                            if ($oldCourse && $oldCourse['image']) {
                                $oldImagePath = '../uploads/courses/' . $oldCourse['image'];
                                if (file_exists($oldImagePath)) {
                                    unlink($oldImagePath);
                                }
                            }
                            
                            $stmt = $pdo->prepare("UPDATE courses SET title = ?, mrp = ?, price = ?, description = ?, image = ? WHERE id = ?");
                            $stmt->execute([$title, $mrp, $price, $description, $imageName, $courseId]);
                        } else {
                            $stmt = $pdo->prepare("UPDATE courses SET title = ?, mrp = ?, price = ?, description = ? WHERE id = ?");
                            $stmt->execute([$title, $mrp, $price, $description, $courseId]);
                        }
                        $success = 'Course updated successfully';
                    }
                }
            }
        } elseif ($_POST['action'] === 'delete') {
            $courseId = $_POST['course_id'];
            
            $stmt = $pdo->prepare("SELECT image FROM courses WHERE id = ?");
            $stmt->execute([$courseId]);
            $course = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
            if ($stmt->execute([$courseId])) {
                // Delete image file
                if ($course && $course['image']) {
                    $imagePath = '../uploads/courses/' . $course['image'];
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
                $success = 'Course deleted successfully';
            } else {
                $error = 'Failed to delete course';
            }
        }
    }
}

// Get all courses
$courses = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

 Add Course Form 
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">Add New Course</h2>
    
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
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">Course Title</label>
                <input type="text" name="title" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">Course Image</label>
                <input type="file" name="image" accept="image/*" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">MRP (₹)</label>
                <input type="number" name="mrp" step="0.01" min="0" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">Selling Price (₹)</label>
                <input type="number" name="price" step="0.01" min="0" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
            </div>
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Description</label>
            <textarea name="description" rows="4" 
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600"></textarea>
        </div>
        
        <button type="submit" class="bg-sky-600 text-white px-6 py-3 rounded-lg hover:bg-sky-700 transition-colors">
            Add Course
        </button>
    </form>
</div>

 Courses List 
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">All Courses</h2>
    </div>
    
    <?php if (empty($courses)): ?>
        <div class="p-6 text-center text-gray-500">
            <i class="fas fa-book text-3xl mb-3"></i>
            <p>No courses added yet</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 flex-shrink-0">
                                        <img class="h-12 w-12 rounded-lg object-cover" 
                                             src="../uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($course['title']); ?>">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($course['title']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?php echo formatPrice($course['price']); ?></div>
                                <?php if ($course['mrp'] > $course['price']): ?>
                                    <div class="text-sm text-gray-500 line-through"><?php echo formatPrice($course['mrp']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M j, Y', strtotime($course['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="chapter.php?course_id=<?php echo $course['id']; ?>" 
                                   class="text-sky-600 hover:text-sky-900 mr-3">Chapters</a>
                                <button onclick="deleteCourse(<?php echo $course['id']; ?>)" 
                                        class="text-red-600 hover:text-red-900">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteCourse(courseId) {
    if (confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="course_id" value="${courseId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once 'common/bottom.php'; ?>
