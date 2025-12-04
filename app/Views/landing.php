<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<div class="relative bg-gradient-to-br from-gym-black via-gym-gray to-gym-black min-h-screen flex items-center">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <div class="flex items-center justify-center mb-8">
                <i class="fas fa-dumbbell text-gym-gold text-6xl mr-4"></i>
                <h1 class="text-6xl font-bold text-white">
                    John's <span class="text-gym-gold">Gym</span>
                </h1>
            </div>
            <p class="text-2xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Transform your body, elevate your mind, and achieve your fitness goals with our 
                state-of-the-art facilities and expert guidance.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php if (session()->get('role_name') === 'admin'): ?>
                        <a href="<?= base_url('/admin/dashboard') ?>" 
                           class="inline-flex items-center px-8 py-4 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-bold text-lg rounded-lg transition-colors">
                            <i class="fas fa-tachometer-alt mr-3"></i>Admin Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/user/dashboard') ?>" 
                           class="inline-flex items-center px-8 py-4 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-bold text-lg rounded-lg transition-colors">
                            <i class="fas fa-user mr-3"></i>My Dashboard
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('/subscriptions/plans') ?>" 
                       class="inline-flex items-center px-8 py-4 bg-transparent border-2 border-gym-gold text-gym-gold hover:bg-gym-gold hover:text-gym-black font-bold text-lg rounded-lg transition-colors">
                        <i class="fas fa-credit-card mr-3"></i>View Plans
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('/auth/register') ?>" 
                       class="inline-flex items-center px-8 py-4 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-bold text-lg rounded-lg transition-colors">
                        <i class="fas fa-user-plus mr-3"></i>Join Now
                    </a>
                    <a href="<?= base_url('/subscriptions/plans') ?>" 
                       class="inline-flex items-center px-8 py-4 bg-transparent border-2 border-gym-gold text-gym-gold hover:bg-gym-gold hover:text-gym-black font-bold text-lg rounded-lg transition-colors">
                        <i class="fas fa-eye mr-3"></i>View Plans
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-24 bg-gym-gray">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white mb-4">Why Choose John's Gym?</h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                We provide everything you need to reach your fitness goals in a supportive, 
                motivating environment with cutting-edge equipment and expert trainers.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="text-center bg-gym-black rounded-xl p-8 shadow-lg border border-gym-gray-light hover:border-gym-gold transition-colors">
                <div class="p-4 rounded-full bg-gym-gold bg-opacity-20 w-20 h-20 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-dumbbell text-gym-gold text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Premium Equipment</h3>
                <p class="text-gray-400">
                    Access to the latest fitness equipment from leading brands. Our machines are regularly 
                    maintained and updated to ensure optimal performance.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="text-center bg-gym-black rounded-xl p-8 shadow-lg border border-gym-gray-light hover:border-gym-gold transition-colors">
                <div class="p-4 rounded-full bg-blue-600 bg-opacity-20 w-20 h-20 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-user-tie text-blue-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Expert Trainers</h3>
                <p class="text-gray-400">
                    Our certified personal trainers are here to guide you through your fitness journey 
                    with personalized workout plans and nutrition advice.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="text-center bg-gym-black rounded-xl p-8 shadow-lg border border-gym-gray-light hover:border-gym-gold transition-colors">
                <div class="p-4 rounded-full bg-green-600 bg-opacity-20 w-20 h-20 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-green-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Group Classes</h3>
                <p class="text-gray-400">
                    Join our energizing group fitness classes including yoga, spinning, HIIT, 
                    and more. Perfect for all fitness levels.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="text-center bg-gym-black rounded-xl p-8 shadow-lg border border-gym-gray-light hover:border-gym-gold transition-colors">
                <div class="p-4 rounded-full bg-purple-600 bg-opacity-20 w-20 h-20 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-swimming-pool text-purple-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Aquatic Center</h3>
                <p class="text-gray-400">
                    Olympic-size swimming pool with lanes for serious swimmers and areas for 
                    water aerobics and leisure swimming.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="text-center bg-gym-black rounded-xl p-8 shadow-lg border border-gym-gray-light hover:border-gym-gold transition-colors">
                <div class="p-4 rounded-full bg-red-600 bg-opacity-20 w-20 h-20 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clock text-red-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">24/7 Access</h3>
                <p class="text-gray-400">
                    Work out on your schedule with our 24/7 access. Whether you're an early bird 
                    or night owl, we're always open for you.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="text-center bg-gym-black rounded-xl p-8 shadow-lg border border-gym-gray-light hover:border-gym-gold transition-colors">
                <div class="p-4 rounded-full bg-yellow-600 bg-opacity-20 w-20 h-20 flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart text-yellow-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">Wellness Programs</h3>
                <p class="text-gray-400">
                    Comprehensive wellness programs including nutrition counseling, health 
                    assessments, and lifestyle coaching.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Membership Plans Section -->
<div class="py-24 bg-gym-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-white mb-4">
                <i class="fas fa-credit-card mr-3 text-gym-gold"></i>
                Membership Plans
            </h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto mb-8">
                Choose the perfect plan that fits your lifestyle and fitness goals. 
                All plans include access to our premium facilities and equipment.
            </p>
            <a href="<?= base_url('/subscriptions/plans') ?>" 
               class="inline-flex items-center px-6 py-3 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-semibold rounded-lg transition-colors">
                <i class="fas fa-arrow-right mr-2"></i>View All Plans
            </a>
        </div>

        <!-- Featured Plans Preview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Basic Plan -->
            <div class="bg-gym-gray rounded-xl p-8 shadow-lg border border-gym-gray-light">
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold text-white mb-2">Basic Plan</h3>
                    <div class="text-3xl font-bold text-gym-gold mb-2">
                        $29<span class="text-lg text-gray-400 font-normal">/month</span>
                    </div>
                    <p class="text-gray-400">Perfect for getting started</p>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Access to gym equipment</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Locker room access</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Free fitness assessment</span>
                    </li>
                </ul>
            </div>

            <!-- Premium Plan -->
            <div class="bg-gym-gray rounded-xl p-8 shadow-lg border-2 border-gym-gold relative">
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-gym-gold text-gym-black px-4 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-star mr-1"></i>Most Popular
                    </span>
                </div>
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold text-white mb-2">Premium Plan</h3>
                    <div class="text-3xl font-bold text-gym-gold mb-2">
                        $59<span class="text-lg text-gray-400 font-normal">/month</span>
                    </div>
                    <p class="text-gray-400">Everything you need</p>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>All Basic features</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Group classes included</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Swimming pool access</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>2 guest passes/month</span>
                    </li>
                </ul>
            </div>

            <!-- Elite Plan -->
            <div class="bg-gym-gray rounded-xl p-8 shadow-lg border border-gym-gray-light">
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold text-white mb-2">Elite Plan</h3>
                    <div class="text-3xl font-bold text-gym-gold mb-2">
                        $99<span class="text-lg text-gray-400 font-normal">/month</span>
                    </div>
                    <p class="text-gray-400">The ultimate experience</p>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>All Premium features</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Personal training sessions</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Nutrition counseling</span>
                    </li>
                    <li class="flex items-center text-gray-300">
                        <i class="fas fa-check text-gym-gold mr-3"></i>
                        <span>Priority class booking</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="py-24 bg-gradient-to-r from-gym-gold to-gym-gold-dark">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-gym-black mb-4">Ready to Start Your Fitness Journey?</h2>
        <p class="text-xl text-gym-black mb-8 opacity-90">
            Join John's Gym today and take the first step towards a healthier, stronger you.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <?php if (!session()->get('isLoggedIn')): ?>
                <a href="<?= base_url('/auth/register') ?>" 
                   class="inline-flex items-center px-8 py-4 bg-gym-black hover:bg-gray-800 text-white font-bold text-lg rounded-lg transition-colors">
                    <i class="fas fa-user-plus mr-3"></i>Join Now
                </a>
                <a href="<?= base_url('/subscriptions/plans') ?>" 
                   class="inline-flex items-center px-8 py-4 bg-transparent border-2 border-gym-black text-gym-black hover:bg-gym-black hover:text-white font-bold text-lg rounded-lg transition-colors">
                    <i class="fas fa-eye mr-3"></i>View Plans
                </a>
            <?php else: ?>
                <a href="<?= base_url('/subscriptions/plans') ?>" 
                   class="inline-flex items-center px-8 py-4 bg-gym-black hover:bg-gray-800 text-white font-bold text-lg rounded-lg transition-colors">
                    <i class="fas fa-credit-card mr-3"></i>Upgrade Your Plan
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>