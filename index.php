<?php
require_once 'common/config.php';
$pageTitle = 'Home';

// Get banners
$bannerStmt = $pdo->query("SELECT * FROM banners ORDER BY id DESC");
$banners = $bannerStmt->fetchAll(PDO::FETCH_ASSOC);

// Get latest courses
$latestStmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC LIMIT 10");
$latestCourses = $latestStmt->fetchAll(PDO::FETCH_ASSOC);

// Get top courses (by purchase count)
$topStmt = $pdo->query("
    SELECT c.*, COUNT(o.id) as purchase_count 
    FROM courses c 
    LEFT JOIN orders o ON c.id = o.course_id AND o.status = 'completed'
    GROUP BY c.id 
    ORDER BY purchase_count DESC 
    LIMIT 8
");
$topCourses = $topStmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

<div class="p-4">
    <div class="relative">
        <input type="text" placeholder="Search courses..." 
               class="w-full px-4 py-4 pl-12 glass rounded-xl border border-white/20 text-white placeholder-purple-200 focus:outline-none focus:border-purple-400 focus:bg-white/20 transition-all duration-300">
        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-purple-300"></i>
    </div>
</div>

<?php if (!empty($banners)): ?>
<div class="px-4 mb-6">
    <div class="relative overflow-hidden rounded-2xl card-3d" style="aspect-ratio: 16/9;">
        <div id="bannerSlider" class="flex transition-transform duration-500">
            <?php foreach ($banners as $index => $banner): ?>
                <div class="w-full flex-shrink-0">
                    <img src="uploads/banners/<?php echo htmlspecialchars($banner['image']); ?>" 
                         alt="Banner" class="w-full h-full object-cover">
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (count($banners) > 1): ?>
        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
            <?php foreach ($banners as $index => $banner): ?>
                <button onclick="goToSlide(<?php echo $index; ?>)" 
                        class="w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-100 transition-all glow-purple"
                        id="indicator-<?php echo $index; ?>"></button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($latestCourses)): ?>
<div class="px-4 mb-6">
    <h2 class="text-2xl font-bold text-white mb-6 drop-shadow-lg">Latest Courses</h2>
    <div class="flex space-x-4 overflow-x-auto pb-2">
        <?php foreach ($latestCourses as $course): ?>
            <div class="flex-shrink-0 w-64 card-3d rounded-2xl overflow-hidden">
                <a href="course_detail.php?id=<?php echo $course['id']; ?>">
                    <div class="aspect-video bg-gradient-to-br from-purple-400 to-violet-600 overflow-hidden">
                        <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                             alt="<?php echo htmlspecialchars($course['title']); ?>" 
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-white mb-3 line-clamp-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="text-lg font-bold text-purple-300"><?php echo formatPrice($course['price']); ?></span>
                                <?php if ($course['mrp'] > $course['price']): ?>
                                    <span class="text-sm text-purple-200 line-through"><?php echo formatPrice($course['mrp']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (getDiscountPercentage($course['mrp'], $course['price']) > 0): ?>
                                <span class="bg-green-500/20 text-green-300 text-xs px-2 py-1 rounded-lg border border-green-400/30">
                                    <?php echo getDiscountPercentage($course['mrp'], $course['price']); ?>% OFF
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($topCourses)): ?>
<div class="px-4 mb-20">
    <h2 class="text-2xl font-bold text-white mb-6 drop-shadow-lg">Top Courses</h2>
    <div class="grid grid-cols-2 gap-4">
        <?php foreach ($topCourses as $course): ?>
            <div class="card-3d rounded-2xl overflow-hidden">
                <a href="course_detail.php?id=<?php echo $course['id']; ?>">
                    <div class="aspect-video bg-gradient-to-br from-purple-400 to-violet-600 overflow-hidden">
                        <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                             alt="<?php echo htmlspecialchars($course['title']); ?>" 
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                    </div>
                </a>
                <div class="p-3">
                    <h3 class="font-semibold text-white mb-2 text-sm line-clamp-2"><?php echo htmlspecialchars($course['title']); ?></h3>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-1">
                            <span class="text-sm font-bold text-purple-300"><?php echo formatPrice($course['price']); ?></span>
                            <?php if ($course['mrp'] > $course['price']): ?>
                                <span class="text-xs text-purple-200 line-through"><?php echo formatPrice($course['mrp']); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (getDiscountPercentage($course['mrp'], $course['price']) > 0): ?>
                            <span class="bg-green-500/20 text-green-300 text-xs px-1 py-0.5 rounded border border-green-400/30">
                                <?php echo getDiscountPercentage($course['mrp'], $course['price']); ?>% OFF
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="addToCart(<?php echo $course['id']; ?>, '<?php echo htmlspecialchars($course['title']); ?>', <?php echo $course['price']; ?>, '<?php echo htmlspecialchars($course['image']); ?>')" 
                                class="flex-1 bg-purple-600/80 hover:bg-purple-600 text-white text-xs py-2 px-3 rounded-lg transition-all duration-300 backdrop-blur-sm border border-purple-400/30">
                            <i class="fas fa-cart-plus mr-1"></i> Add to Cart
                        </button>
                        <a href="buy.php?course_id=<?php echo $course['id']; ?>" 
                           class="flex-1 bg-green-600/80 hover:bg-green-600 text-white text-xs py-2 px-3 rounded-lg transition-all duration-300 backdrop-blur-sm border border-green-400/30 text-center">
                            <i class="fas fa-bolt mr-1"></i> Buy Now
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<script>
// Banner slider functionality
let currentSlide = 0;
const totalSlides = <?php echo count($banners); ?>;

function goToSlide(index) {
    currentSlide = index;
    const slider = document.getElementById('bannerSlider');
    slider.style.transform = `translateX(-${currentSlide * 100}%)`;
    
    // Update indicators
    for (let i = 0; i < totalSlides; i++) {
        const indicator = document.getElementById(`indicator-${i}`);
        if (indicator) {
            indicator.classList.toggle('bg-opacity-100', i === currentSlide);
            indicator.classList.toggle('bg-opacity-50', i !== currentSlide);
        }
    }
}

// Auto-slide banners
if (totalSlides > 1) {
    setInterval(() => {
        currentSlide = (currentSlide + 1) % totalSlides;
        goToSlide(currentSlide);
    }, 5000);
}

// Initialize first indicator
if (totalSlides > 0) {
    goToSlide(0);
}

function addToCart(courseId, title, price, image) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    // Check if course already in cart
    const existingItem = cart.find(item => item.id === courseId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: courseId,
            title: title,
            price: price,
            image: image,
            quantity: 1
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartBadge();
    
    // Show success message
    showToast('Course added to cart!', 'success');
}

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed top-20 right-4 z-50 px-4 py-2 rounded-lg text-white text-sm transition-all duration-300 transform translate-x-full ${
        type === 'success' ? 'bg-green-500/90' : 'bg-blue-500/90'
    } backdrop-blur-sm border border-white/20`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        toast.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const totalQuantity = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartBadge = document.getElementById('cartBadge');
    if (cartBadge) {
        cartBadge.textContent = totalQuantity;
    }
}
</script>

<?php require_once 'common/bottom.php'; ?>
