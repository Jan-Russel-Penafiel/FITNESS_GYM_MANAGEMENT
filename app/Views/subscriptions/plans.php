<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="text-center mb-12">
        <div class="mb-6">
            <a href="<?= base_url('/') ?>" 
               class="inline-flex items-center text-gym-gold hover:text-gym-gold-light transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </div>
        <h1 class="text-4xl font-bold text-gym-gold mb-4">
            <i class="fas fa-dumbbell mr-3"></i>
            Choose Your Plan
        </h1>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
            Select the perfect membership plan that fits your fitness goals and lifestyle. 
            All plans include access to our state-of-the-art equipment and facilities.
        </p>
    </div>

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
        <?php if (isset($plans) && !empty($plans)): ?>
            <?php foreach ($plans as $index => $plan): ?>
            <?php 
            $isPopular = $index === 1; // Make middle plan popular
            $features = is_string($plan['features']) ? json_decode($plan['features'], true) : $plan['features'];
            ?>
            <div class="bg-gym-gray rounded-xl p-8 shadow-lg border <?= $isPopular ? 'border-gym-gold scale-105 relative' : 'border-gym-gray-light' ?> transition-transform hover:scale-105">
                <?php if ($isPopular): ?>
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-gym-gold text-gym-black px-4 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-star mr-1"></i>Most Popular
                    </span>
                </div>
                <?php endif; ?>
                
                <!-- Plan Header -->
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-white mb-2"><?= esc($plan['name']) ?></h3>
                    <div class="text-4xl font-bold text-gym-gold mb-2">
                        ₱<?= number_format($plan['price'], 0) ?>
                        <span class="text-lg text-gray-400 font-normal">/ <?= esc($plan['duration_type'] ?? $plan['duration'] ?? 'month') ?></span>
                    </div>
                    <p class="text-gray-400"><?= esc($plan['description']) ?></p>
                </div>

                <!-- Plan Features -->
                <div class="mb-8">
                    <ul class="space-y-3">
                        <?php if ($features): ?>
                            <?php foreach ($features as $feature): ?>
                            <li class="flex items-center text-gray-300">
                                <i class="fas fa-check text-gym-gold mr-3 flex-shrink-0"></i>
                                <span><?= esc($feature) ?></span>
                            </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Plan CTA -->
                <div class="text-center">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <a href="<?= base_url('/subscriptions/subscribe/' . $plan['id']) ?>" 
                           class="w-full inline-flex justify-center items-center px-6 py-3 <?= $isPopular ? 'bg-gym-gold hover:bg-gym-gold-dark text-gym-black' : 'bg-white hover:bg-gray-100 text-gym-black' ?> rounded-lg font-semibold transition-colors">
                            <i class="fas fa-credit-card mr-2"></i>
                            Choose This Plan
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/auth/register') ?>" 
                           class="w-full inline-flex justify-center items-center px-6 py-3 <?= $isPopular ? 'bg-gym-gold hover:bg-gym-gold-dark text-gym-black' : 'bg-white hover:bg-gray-100 text-gym-black' ?> rounded-lg font-semibold transition-colors">
                            <i class="fas fa-user-plus mr-2"></i>
                            Get Started
                        </a>
                    <?php endif; ?>
                </div>
                
                <?php if (isset($plan['savings']) && $plan['savings']): ?>
                <div class="mt-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 text-sm font-medium bg-green-100 text-green-800 rounded-full">
                        <i class="fas fa-tag mr-1"></i>
                        Save <?= esc($plan['savings']) ?>%
                    </span>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-12">
                <i class="fas fa-clipboard-list text-6xl text-gray-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-white mb-2">No Plans Available</h3>
                <p class="text-gray-400">We're setting up our membership plans. Please check back soon!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Features Comparison -->
    <div class="bg-gym-gray rounded-lg p-8 shadow-lg border border-gym-gray-light">
        <h2 class="text-2xl font-bold text-white text-center mb-8">What's Included</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="p-4 rounded-full bg-gym-gold bg-opacity-20 w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-dumbbell text-gym-gold text-2xl"></i>
                </div>
                <h3 class="text-white font-semibold mb-2">Premium Equipment</h3>
                <p class="text-gray-400 text-sm">Access to top-tier fitness equipment and machines</p>
            </div>
            <div class="text-center">
                <div class="p-4 rounded-full bg-blue-600 bg-opacity-20 w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-swimming-pool text-blue-400 text-2xl"></i>
                </div>
                <h3 class="text-white font-semibold mb-2">Swimming Pool</h3>
                <p class="text-gray-400 text-sm">Olympic-size pool for swimming and water aerobics</p>
            </div>
            <div class="text-center">
                <div class="p-4 rounded-full bg-green-600 bg-opacity-20 w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-green-400 text-2xl"></i>
                </div>
                <h3 class="text-white font-semibold mb-2">Group Classes</h3>
                <p class="text-gray-400 text-sm">Join energizing group fitness classes and programs</p>
            </div>
            <div class="text-center">
                <div class="p-4 rounded-full bg-purple-600 bg-opacity-20 w-16 h-16 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-tie text-purple-400 text-2xl"></i>
                </div>
                <h3 class="text-white font-semibold mb-2">Personal Training</h3>
                <p class="text-gray-400 text-sm">One-on-one sessions with certified trainers</p>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-white text-center mb-8">Frequently Asked Questions</h2>
        <div class="max-w-4xl mx-auto space-y-4">
            <div class="bg-gym-gray rounded-lg border border-gym-gray-light">
                <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFaq(1)">
                    <div class="flex items-center justify-between">
                        <h3 class="text-white font-semibold">Can I change my plan anytime?</h3>
                        <i class="fas fa-chevron-down text-gym-gold transform transition-transform" id="faq-icon-1"></i>
                    </div>
                </button>
                <div class="hidden px-6 pb-6 text-gray-400" id="faq-content-1">
                    Yes, you can upgrade or downgrade your plan at any time. Changes will take effect at your next billing cycle.
                </div>
            </div>
            
            <div class="bg-gym-gray rounded-lg border border-gym-gray-light">
                <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFaq(2)">
                    <div class="flex items-center justify-between">
                        <h3 class="text-white font-semibold">Is there a cancellation fee?</h3>
                        <i class="fas fa-chevron-down text-gym-gold transform transition-transform" id="faq-icon-2"></i>
                    </div>
                </button>
                <div class="hidden px-6 pb-6 text-gray-400" id="faq-content-2">
                    No, there are no cancellation fees. You can cancel your membership at any time with 30 days notice.
                </div>
            </div>
            
            <div class="bg-gym-gray rounded-lg border border-gym-gray-light">
                <button class="w-full text-left p-6 focus:outline-none" onclick="toggleFaq(3)">
                    <div class="flex items-center justify-between">
                        <h3 class="text-white font-semibold">Do you offer guest passes?</h3>
                        <i class="fas fa-chevron-down text-gym-gold transform transition-transform" id="faq-icon-3"></i>
                    </div>
                </button>
                <div class="hidden px-6 pb-6 text-gray-400" id="faq-content-3">
                    Yes, all members receive guest passes each month. Premium and Elite members get additional guest privileges.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFaq(id) {
    const content = document.getElementById(`faq-content-${id}`);
    const icon = document.getElementById(`faq-icon-${id}`);
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}
</script>
<?= $this->endSection() ?>