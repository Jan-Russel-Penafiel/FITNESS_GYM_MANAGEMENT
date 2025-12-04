<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto py-4 px-4 sm:py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gym-gold">
            <i class="fas fa-credit-card mr-2 sm:mr-3"></i>
            My Subscription
        </h1>
        <p class="mt-1 sm:mt-2 text-sm sm:text-base text-gray-300">Manage your gym membership and subscription details</p>
    </div>

    <!-- Current Subscription -->
    <?php if (isset($subscription) && $subscription): ?>
    <div class="bg-gym-gray rounded-lg p-4 sm:p-6 shadow-lg border border-gym-gray-light mb-6 sm:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0 mb-4 sm:mb-6">
            <h2 class="text-lg sm:text-xl font-semibold text-white">Current Plan</h2>
            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full w-fit
                <?= $subscription['status'] === 'active' ? 'bg-green-100 text-green-800' : 
                    ($subscription['status'] === 'expired' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                <?= ucfirst($subscription['status']) ?>
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
            <!-- Plan Details -->
            <div>
                <div class="bg-gym-black rounded-lg p-4 sm:p-6">
                    <div class="flex items-center mb-4">
                        <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-full bg-gym-gold flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-star text-gym-black text-sm sm:text-base"></i>
                        </div>
                        <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                            <h3 class="text-lg sm:text-xl font-bold text-white truncate"><?= esc($subscription['plan_name']) ?></h3>
                            <p class="text-sm sm:text-base text-gym-gold font-semibold">₱<?= number_format($subscription['plan_price'], 2) ?> / <?= esc($subscription['plan_duration']) ?></p>
                        </div>
                    </div>
                    
                    <?php if (!empty($subscription['plan_features'])): ?>
                    <div class="mt-4">
                        <h4 class="text-white font-medium mb-3">Plan Features:</h4>
                        <ul class="space-y-2">
                            <?php 
                            $features = is_string($subscription['plan_features']) ? 
                                json_decode($subscription['plan_features'], true) : $subscription['plan_features'];
                            foreach ($features as $feature): 
                            ?>
                            <li class="flex items-center text-gray-300 text-sm">
                                <i class="fas fa-check text-gym-gold mr-2"></i>
                                <?= esc($feature) ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Subscription Timeline -->
            <div>
                <div class="space-y-3 sm:space-y-4">
                    <div class="bg-gym-black rounded-lg p-3 sm:p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-sm sm:text-base">Start Date</span>
                            <span class="text-white font-medium text-sm sm:text-base"><?= date('M d, Y', strtotime($subscription['start_date'])) ?></span>
                        </div>
                    </div>
                    <div class="bg-gym-black rounded-lg p-3 sm:p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-sm sm:text-base">End Date</span>
                            <span class="text-white font-medium text-sm sm:text-base"><?= date('M d, Y', strtotime($subscription['end_date'])) ?></span>
                        </div>
                    </div>
                    <div class="bg-gym-black rounded-lg p-3 sm:p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-sm sm:text-base">Days Remaining</span>
                            <?php 
                            $daysLeft = max(0, (strtotime($subscription['end_date']) - time()) / (60 * 60 * 24));
                            ?>
                            <span class="text-white font-medium text-sm sm:text-base"><?= (int)$daysLeft ?> days</span>
                        </div>
                    </div>
                    <div class="bg-gym-black rounded-lg p-3 sm:p-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 text-sm sm:text-base">Next Payment</span>
                            <span class="text-white font-medium text-sm sm:text-base"><?= date('M d, Y', strtotime($subscription['next_payment_date'])) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4 sm:mt-6 space-y-3">
                    <?php if ($daysLeft <= 30 && $subscription['status'] === 'active'): ?>
                    <a href="<?= base_url('/subscriptions/plans') ?>" 
                       class="w-full bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-4 py-3 rounded-md font-medium text-center block transition-colors text-sm sm:text-base">
                        <i class="fas fa-refresh mr-2"></i>
                        Renew Subscription
                    </a>
                    <?php endif; ?>
                    
                    <a href="<?= base_url('/subscriptions/plans') ?>" 
                       class="w-full bg-blue-600 hover:bg-blue-500 text-white px-4 py-3 rounded-md font-medium text-center block transition-colors">
                        <i class="fas fa-arrow-up mr-2"></i>
                        Upgrade Plan
                    </a>
                    
                    <button onclick="showCancelModal()" 
                            class="w-full bg-red-600 hover:bg-red-500 text-white px-4 py-3 rounded-md font-medium transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        Cancel Subscription
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Bar for Active Subscription -->
    <?php if ($subscription['status'] === 'active'): ?>
    <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light mb-8">
        <div class="flex justify-between items-center mb-2">
            <h3 class="text-lg font-semibold text-white">Subscription Progress</h3>
            <span class="text-gym-gold font-medium"><?= (int)((1 - $daysLeft / ((strtotime($subscription['end_date']) - strtotime($subscription['start_date'])) / (60 * 60 * 24))) * 100) ?>% Complete</span>
        </div>
        <div class="w-full bg-gym-black rounded-full h-3">
            <div class="bg-gym-gold h-3 rounded-full transition-all" 
                 style="width: <?= (int)((1 - $daysLeft / ((strtotime($subscription['end_date']) - strtotime($subscription['start_date'])) / (60 * 60 * 24))) * 100) ?>%"></div>
        </div>
        <div class="flex justify-between text-sm text-gray-400 mt-2">
            <span>Started <?= date('M d', strtotime($subscription['start_date'])) ?></span>
            <span>Expires <?= date('M d', strtotime($subscription['end_date'])) ?></span>
        </div>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <!-- No Active Subscription -->
    <div class="bg-gym-gray rounded-lg p-12 shadow-lg border border-gym-gray-light mb-8 text-center">
        <i class="fas fa-credit-card text-6xl text-gray-500 mb-6"></i>
        <h2 class="text-2xl font-bold text-white mb-4">No Active Subscription</h2>
        <p class="text-gray-400 mb-8 max-w-md mx-auto">
            You don't have an active gym membership. Choose a plan to start your fitness journey with us.
        </p>
        <a href="<?= base_url('/subscriptions/plans') ?>" 
           class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-8 py-3 rounded-md font-medium transition-colors inline-block">
            <i class="fas fa-plus mr-2"></i>
            Choose a Plan
        </a>
    </div>
    <?php endif; ?>

    <!-- Subscription History -->
    <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
        <h2 class="text-xl font-semibold text-white mb-6">Subscription History</h2>
        
        <?php if (isset($subscription_history) && !empty($subscription_history)): ?>
        <div class="space-y-4">
            <?php foreach ($subscription_history as $history): ?>
            <div class="bg-gym-black rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-gym-gold flex items-center justify-center">
                        <i class="fas fa-history text-gym-black"></i>
                    </div>
                    <div class="ml-4">
                        <h4 class="text-white font-medium"><?= esc($history['plan_name']) ?></h4>
                        <p class="text-gray-400 text-sm">
                            <?= date('M d, Y', strtotime($history['start_date'])) ?> - 
                            <?= date('M d, Y', strtotime($history['end_date'])) ?>
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                        <?= $history['status'] === 'completed' ? 'bg-blue-100 text-blue-800' : 
                            ($history['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') ?>">
                        <?= ucfirst($history['status']) ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-8">
            <i class="fas fa-history text-4xl text-gray-500 mb-4"></i>
            <p class="text-gray-400">No subscription history available</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Cancel Subscription Modal -->
<div id="cancelModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-gym-gray rounded-lg p-4 sm:p-6 max-w-md w-full">
        <div class="flex items-start sm:items-center mb-4">
            <div class="p-2 sm:p-3 rounded-full bg-red-600 bg-opacity-20 flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-red-400 text-lg sm:text-xl"></i>
            </div>
            <div class="ml-3 sm:ml-4">
                <h3 class="text-base sm:text-lg font-semibold text-white">Cancel Subscription</h3>
                <p class="text-sm text-gray-400">Are you sure?</p>
            </div>
        </div>
        <p class="text-sm sm:text-base text-white mb-4 sm:mb-6">
            Your subscription will remain active until <?= isset($subscription) ? date('M d, Y', strtotime($subscription['end_date'])) : 'the end date' ?>, 
            but it won't auto-renew. You can reactivate anytime before it expires.
        </p>
        <div class="flex flex-col sm:flex-row justify-end gap-3 sm:gap-4">
            <button onclick="hideCancelModal()" class="w-full sm:w-auto px-4 py-3 sm:py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md transition-colors order-2 sm:order-1">
                Keep Subscription
            </button>
            <a href="<?= base_url('/subscriptions/cancel/' . ($subscription['id'] ?? '0')) ?>" class="w-full sm:w-auto text-center px-4 py-3 sm:py-2 bg-red-600 hover:bg-red-500 text-white rounded-md transition-colors order-1 sm:order-2">
                Cancel Subscription
            </a>
        </div>
    </div>
</div>

<script>
function showCancelModal() {
    document.getElementById('cancelModal').classList.remove('hidden');
    document.getElementById('cancelModal').classList.add('flex');
}

function hideCancelModal() {
    document.getElementById('cancelModal').classList.add('hidden');
    document.getElementById('cancelModal').classList.remove('flex');
}
</script>
<?= $this->endSection() ?>