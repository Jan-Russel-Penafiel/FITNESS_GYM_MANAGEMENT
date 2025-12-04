<?php 
// Helper function to check if current route is active
function isActiveRoute($route, $exact = false) {
    $currentUri = uri_string();
    if ($exact) {
        return $currentUri === $route;
    }
    return strpos($currentUri, $route) === 0;
}

// Get user info for cleaner code
$isLoggedIn = session()->get('isLoggedIn');
$userRole = session()->get('role_name');
$userName = session()->get('first_name');
$userFullName = session()->get('first_name') . ' ' . session()->get('last_name');
$userEmail = session()->get('email');
$isAdmin = $userRole === 'admin';
?>

<nav class="bg-gym-gray shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo and Brand -->
            <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?= base_url('/') ?>" class="text-gym-gold font-bold text-xl">
                        <i class="fas fa-dumbbell mr-2"></i>
                        John's Gym
                    </a>
                </div>
                
                <!-- Desktop Navigation Menu -->
                <?php if ($isLoggedIn): ?>
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                    <?php if ($isAdmin): ?>
                        <!-- Admin Navigation Menu -->
                        <a href="<?= base_url('/admin/dashboard') ?>" 
                           class="<?= isActiveRoute('admin/dashboard', true) ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-tachometer-alt mr-1"></i>
                            Dashboard
                        </a>
                        <a href="<?= base_url('/admin/users') ?>" 
                           class="<?= isActiveRoute('admin/users') ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-users mr-1"></i>
                            Members
                        </a>
                        <a href="<?= base_url('/admin/plans') ?>" 
                           class="<?= isActiveRoute('admin/plans') ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-clipboard-list mr-1"></i>
                            Subscription Plans
                        </a>
                        <a href="<?= base_url('/admin/subscriptions') ?>" 
                           class="<?= isActiveRoute('admin/subscriptions') ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-credit-card mr-1"></i>
                            Member Subscriptions
                        </a>
                        <a href="<?= base_url('/admin/payments') ?>" 
                           class="<?= isActiveRoute('admin/payments') ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-money-bill-wave mr-1"></i>
                            Payments
                        </a>
                        <a href="<?= base_url('/admin/reports') ?>" 
                           class="<?= isActiveRoute('admin/reports') ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-chart-bar mr-1"></i>
                            Reports
                        </a>
                    <?php else: ?>
                        <!-- User Navigation Menu -->
                        <a href="<?= base_url('/user/dashboard') ?>" 
                           class="<?= isActiveRoute('user/dashboard', true) ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-tachometer-alt mr-1"></i>
                            Dashboard
                        </a>
                        <a href="<?= base_url('/subscriptions/plans') ?>" 
                           class="<?= isActiveRoute('subscriptions/plans') ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-clipboard-list mr-1"></i>
                            Available Plans
                        </a>
                        <a href="<?= base_url('/user/subscriptions') ?>" 
                           class="<?= isActiveRoute('user/subscriptions', true) ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-credit-card mr-1"></i>
                            My Subscription
                        </a>
                        <a href="<?= base_url('/user/profile') ?>" 
                           class="<?= isActiveRoute('user/profile', true) ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-user mr-1"></i>
                            Profile
                        </a>
                        <a href="<?= base_url('/user/payments') ?>" 
                           class="<?= isActiveRoute('user/payments', true) ? 'border-gym-gold text-gym-gold' : 'border-transparent text-white hover:border-gym-gold hover:text-gym-gold' ?> inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">
                            <i class="fas fa-receipt mr-1"></i>
                            My Payments
                        </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- User Profile Section -->
            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                <?php if ($isLoggedIn): ?>
                    <!-- User Role Badge (Optional) -->
                    <?php if ($isAdmin): ?>
                    <span class="mr-3 px-2 py-1 text-xs font-medium bg-red-600 text-white rounded-full">
                        ADMIN
                    </span>
                    <?php endif; ?>
                    
                    <!-- Profile Dropdown -->
                    <div class="relative ml-3">
                        <div>
                            <button class="bg-gym-gray-light flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gym-gold transition-all" 
                                    onclick="toggleDropdown()" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                <span class="sr-only">Open user menu</span>
                                <div class="h-8 w-8 rounded-full bg-gym-gold flex items-center justify-center">
                                    <i class="fas fa-user text-gym-black text-sm"></i>
                                </div>
                                <span class="ml-2 text-white font-medium"><?= esc($userName) ?></span>
                                <i class="fas fa-chevron-down ml-2 text-white text-xs transform transition-transform" id="dropdown-icon"></i>
                            </button>
                        </div>
                        
                        <div id="profile-dropdown" class="hidden origin-top-right absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                            <div class="py-1">
                                <!-- User Info Header -->
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900"><?= esc($userFullName) ?></p>
                                    <p class="text-sm text-gray-500"><?= esc($userEmail) ?></p>
                                    <p class="text-xs text-gray-400 mt-1 capitalize"><?= esc($userRole) ?> Account</p>
                                </div>
                                
                                <!-- Menu Items -->
                                <?php if (!$isAdmin): ?>
                                <a href="<?= base_url('/user/profile') ?>" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-user mr-2 text-gray-400"></i>
                                    Your Profile
                                </a>
                                <a href="<?= base_url('/user/subscriptions') ?>" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-credit-card mr-2 text-gray-400"></i>
                                    My Subscriptions
                                </a>
                                <?php else: ?>
                                <a href="<?= base_url('/admin/dashboard') ?>" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-tachometer-alt mr-2 text-gray-400"></i>
                                    Admin Dashboard
                                </a>
                                <?php endif; ?>
                                
                                <div class="border-t border-gray-100"></div>
                                
                                <a href="<?= base_url('/auth/logout') ?>" 
                                   class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Sign Out
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Guest User Actions -->
                    <div class="flex items-center space-x-4">
                        <a href="<?= base_url('/auth/login') ?>" 
                           class="text-white hover:text-gym-gold transition-colors font-medium">
                            Login
                        </a>
                        <a href="<?= base_url('/auth/register') ?>" 
                           class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-md">
                            Join Now
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Mobile Menu Button -->
            <div class="sm:hidden flex items-center">
                <button onclick="toggleMobileMenu()" 
                        class="text-white hover:text-gym-gold focus:outline-none focus:text-gym-gold transition-colors" 
                        id="mobile-menu-button" aria-expanded="false" aria-controls="mobile-menu">
                    <span class="sr-only">Open main menu</span>
                    <i class="fas fa-bars text-xl" id="mobile-menu-icon"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden sm:hidden bg-gym-gray border-t border-gym-gray-light">
        <div class="pt-2 pb-3 space-y-1">
            <?php if ($isLoggedIn): ?>
                <!-- Mobile User Info Header -->
                <div class="px-4 py-3 border-b border-gym-gray-light">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-gym-gold flex items-center justify-center">
                                <i class="fas fa-user text-gym-black"></i>
                            </div>
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-white">
                                <?= esc($userFullName) ?>
                            </div>
                            <div class="text-sm font-medium text-gray-400">
                                <?= esc($userEmail) ?>
                            </div>
                            <div class="text-xs text-gym-gold capitalize mt-1">
                                <?= esc($userRole) ?> Account
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Navigation Links -->
                <?php if ($isAdmin): ?>
                    <!-- Admin Mobile Menu -->
                    <a href="<?= base_url('/admin/dashboard') ?>" 
                       class="<?= isActiveRoute('admin/dashboard', true) ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                    </a>
                    <a href="<?= base_url('/admin/users') ?>" 
                       class="<?= isActiveRoute('admin/users') ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-users mr-3"></i>Members
                    </a>
                    <a href="<?= base_url('/admin/plans') ?>" 
                       class="<?= isActiveRoute('admin/plans') ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-clipboard-list mr-3"></i>Subscription Plans
                    </a>
                    <a href="<?= base_url('/admin/subscriptions') ?>" 
                       class="<?= isActiveRoute('admin/subscriptions') ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-credit-card mr-3"></i>Member Subscriptions
                    </a>
                    <a href="<?= base_url('/admin/payments') ?>" 
                       class="<?= isActiveRoute('admin/payments') ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-money-bill-wave mr-3"></i>Payments
                    </a>
                    <a href="<?= base_url('/admin/reports') ?>" 
                       class="<?= isActiveRoute('admin/reports') ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-chart-bar mr-3"></i>Reports
                    </a>
                <?php else: ?>
                    <!-- User Mobile Menu -->
                    <a href="<?= base_url('/user/dashboard') ?>" 
                       class="<?= isActiveRoute('user/dashboard', true) ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                    </a>
                    <a href="<?= base_url('/subscriptions/plans') ?>" 
                       class="<?= isActiveRoute('subscriptions/plans') ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-clipboard-list mr-3"></i>Available Plans
                    </a>
                    <a href="<?= base_url('/user/subscriptions') ?>" 
                       class="<?= isActiveRoute('user/subscriptions', true) ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-credit-card mr-3"></i>My Subscription
                    </a>
                    <a href="<?= base_url('/user/profile') ?>" 
                       class="<?= isActiveRoute('user/profile', true) ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-user mr-3"></i>Profile
                    </a>
                    <a href="<?= base_url('/user/payments') ?>" 
                       class="<?= isActiveRoute('user/payments', true) ? 'bg-gym-gold bg-opacity-10 border-gym-gold text-gym-gold' : 'border-transparent text-white hover:text-gym-gold hover:border-gym-gold' ?> block pl-3 pr-4 py-3 border-l-4 text-base font-medium transition-colors">
                        <i class="fas fa-receipt mr-3"></i>My Payments
                    </a>
                <?php endif; ?>
                
                <!-- Mobile Logout -->
                <div class="border-t border-gym-gray-light mt-3 pt-3">
                    <a href="<?= base_url('/auth/logout') ?>" 
                       class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-red-400 hover:text-red-300 hover:border-red-300 text-base font-medium transition-colors">
                        <i class="fas fa-sign-out-alt mr-3"></i>Sign Out
                    </a>
                </div>
            <?php else: ?>
                <!-- Guest Mobile Menu -->
                <a href="<?= base_url('/auth/login') ?>" 
                   class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-white hover:text-gym-gold hover:border-gym-gold text-base font-medium transition-colors">
                    <i class="fas fa-sign-in-alt mr-3"></i>Login
                </a>
                <a href="<?= base_url('/auth/register') ?>" 
                   class="block pl-3 pr-4 py-3 border-l-4 border-transparent text-gym-gold hover:text-white hover:border-gym-gold text-base font-medium transition-colors">
                    <i class="fas fa-user-plus mr-3"></i>Join Now
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
// Profile Dropdown Toggle
function toggleDropdown() {
    const dropdown = document.getElementById('profile-dropdown');
    const button = document.getElementById('user-menu-button');
    const icon = document.getElementById('dropdown-icon');
    
    const isHidden = dropdown.classList.contains('hidden');
    
    if (isHidden) {
        dropdown.classList.remove('hidden');
        button.setAttribute('aria-expanded', 'true');
        icon.style.transform = 'rotate(180deg)';
    } else {
        dropdown.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
        icon.style.transform = 'rotate(0deg)';
    }
}

// Mobile Menu Toggle
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    const button = document.getElementById('mobile-menu-button');
    const icon = document.getElementById('mobile-menu-icon');
    
    const isHidden = mobileMenu.classList.contains('hidden');
    
    if (isHidden) {
        mobileMenu.classList.remove('hidden');
        button.setAttribute('aria-expanded', 'true');
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
    } else {
        mobileMenu.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
    }
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const profileDropdown = document.getElementById('profile-dropdown');
    const profileButton = document.getElementById('user-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileButton = document.getElementById('mobile-menu-button');
    
    // Close profile dropdown if clicking outside
    if (profileDropdown && profileButton) {
        const isClickInsideProfile = profileButton.contains(event.target) || profileDropdown.contains(event.target);
        if (!isClickInsideProfile && !profileDropdown.classList.contains('hidden')) {
            profileDropdown.classList.add('hidden');
            profileButton.setAttribute('aria-expanded', 'false');
            document.getElementById('dropdown-icon').style.transform = 'rotate(0deg)';
        }
    }
    
    // Close mobile menu if clicking outside
    if (mobileMenu && mobileButton) {
        const isClickInsideMobile = mobileButton.contains(event.target) || mobileMenu.contains(event.target);
        if (!isClickInsideMobile && !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.add('hidden');
            mobileButton.setAttribute('aria-expanded', 'false');
            const mobileIcon = document.getElementById('mobile-menu-icon');
            mobileIcon.classList.remove('fa-times');
            mobileIcon.classList.add('fa-bars');
        }
    }
});

// Close mobile menu on window resize (when switching to desktop view)
window.addEventListener('resize', function() {
    if (window.innerWidth >= 640) { // sm breakpoint in Tailwind
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileButton = document.getElementById('mobile-menu-button');
        const mobileIcon = document.getElementById('mobile-menu-icon');
        
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.add('hidden');
            if (mobileButton) mobileButton.setAttribute('aria-expanded', 'false');
            if (mobileIcon) {
                mobileIcon.classList.remove('fa-times');
                mobileIcon.classList.add('fa-bars');
            }
        }
    }
});
</script>