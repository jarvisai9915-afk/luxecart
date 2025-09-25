<?php
require_once 'common/config.php';
$pageTitle = 'Help & Support';
$settings = getSettings();

require_once 'common/header.php';
?>

<div class="p-4 pb-20">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Help & Support</h1>
    
    <div class="space-y-6">
         Contact Information 
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Contact Us</h2>
            
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-envelope text-sky-600 text-xl"></i>
                    <div>
                        <p class="font-medium text-gray-800">Email Support</p>
                        <a href="mailto:<?php echo htmlspecialchars($settings['support_email']); ?>" 
                           class="text-sky-600 hover:text-sky-700">
                            <?php echo htmlspecialchars($settings['support_email']); ?>
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <i class="fas fa-phone text-sky-600 text-xl"></i>
                    <div>
                        <p class="font-medium text-gray-800">Phone Support</p>
                        <a href="tel:<?php echo htmlspecialchars($settings['support_phone']); ?>" 
                           class="text-sky-600 hover:text-sky-700">
                            <?php echo htmlspecialchars($settings['support_phone']); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
         FAQ Section 
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Frequently Asked Questions</h2>
            
            <div class="space-y-4">
                <div class="border-b border-gray-200 pb-4">
                    <h3 class="font-medium text-gray-800 mb-2">How do I purchase a course?</h3>
                    <p class="text-gray-600 text-sm">Browse our courses, select the one you want, and click "Buy Now". You'll be redirected to our secure payment gateway to complete the purchase.</p>
                </div>
                
                <div class="border-b border-gray-200 pb-4">
                    <h3 class="font-medium text-gray-800 mb-2">Can I access courses offline?</h3>
                    <p class="text-gray-600 text-sm">Currently, all courses require an internet connection to stream videos and access content.</p>
                </div>
                
                <div class="border-b border-gray-200 pb-4">
                    <h3 class="font-medium text-gray-800 mb-2">How do I reset my password?</h3>
                    <p class="text-gray-600 text-sm">Go to your Profile page and use the "Change Password" section to update your password.</p>
                </div>
                
                <div class="border-b border-gray-200 pb-4">
                    <h3 class="font-medium text-gray-800 mb-2">What payment methods do you accept?</h3>
                    <p class="text-gray-600 text-sm">We accept all major credit cards, debit cards, UPI, and net banking through our secure payment gateway.</p>
                </div>
                
                <div>
                    <h3 class="font-medium text-gray-800 mb-2">How long do I have access to a course?</h3>
                    <p class="text-gray-600 text-sm">Once purchased, you have lifetime access to the course content and can learn at your own pace.</p>
                </div>
            </div>
        </div>
        
         Support Hours 
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Support Hours</h2>
            <div class="text-gray-600">
                <p class="mb-2"><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
                <p class="mb-2"><strong>Saturday:</strong> 10:00 AM - 4:00 PM</p>
                <p><strong>Sunday:</strong> Closed</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'common/bottom.php'; ?>
