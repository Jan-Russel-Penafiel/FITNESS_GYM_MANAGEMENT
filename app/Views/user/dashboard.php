<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-4 px-4 sm:py-6 sm:px-6 lg:px-8">
    <!-- Welcome Header -->
    <div class="mb-6 sm:mb-8">
        <div class="bg-gradient-to-r from-gym-gold to-gym-gold-dark rounded-lg p-4 sm:p-6 lg:p-8 text-gym-black">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold mb-1 sm:mb-2">
                        Welcome back, <?= esc(session()->get('first_name')) ?>!
                    </h1>
                    <p class="text-sm sm:text-base text-gym-black opacity-80">
                        Ready to crush your fitness goals today?
                    </p>
                </div>
                <div class="hidden sm:block">
                    <i class="fas fa-dumbbell text-3xl sm:text-4xl lg:text-6xl opacity-20"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <!-- Current Subscription -->
        <div class="bg-gym-gray rounded-lg p-4 sm:p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-2 sm:p-3 rounded-full bg-green-600 bg-opacity-20 flex-shrink-0">
                    <i class="fas fa-credit-card text-green-400 text-lg sm:text-xl"></i>
                </div>
                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                    <p class="text-gray-400 text-xs sm:text-sm">Current Plan</p>
                    <p class="text-sm sm:text-lg font-bold text-white truncate"><?= $subscription['plan_name'] ?? 'No Active Plan' ?></p>
                    <?php if (isset($subscription['end_date'])): ?>
                    <p class="text-xs sm:text-sm text-gray-400">Expires: <?= date('M d, Y', strtotime($subscription['end_date'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Days Remaining -->
        <div class="bg-gym-gray rounded-lg p-4 sm:p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-2 sm:p-3 rounded-full bg-gym-gold bg-opacity-20 flex-shrink-0">
                    <i class="fas fa-calendar-alt text-gym-gold text-lg sm:text-xl"></i>
                </div>
                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                    <p class="text-gray-400 text-xs sm:text-sm">Days Remaining</p>
                    <?php 
                    $daysLeft = isset($subscription['end_date']) ? 
                        max(0, (strtotime($subscription['end_date']) - time()) / (60 * 60 * 24)) : 0;
                    ?>
                    <p class="text-2xl font-bold text-white"><?= (int)$daysLeft ?></p>
                    <?php if ($daysLeft <= 7 && $daysLeft > 0): ?>
                    <p class="text-sm text-red-400">Renew soon!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Member Since -->
        <div class="bg-gym-gray rounded-lg p-4 sm:p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-2 sm:p-3 rounded-full bg-blue-600 bg-opacity-20 flex-shrink-0">
                    <i class="fas fa-user-clock text-blue-400 text-lg sm:text-xl"></i>
                </div>
                <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                    <p class="text-gray-400 text-xs sm:text-sm">Member Since</p>
                    <p class="text-sm sm:text-lg font-bold text-white">
                        <?= date('M Y', strtotime(session()->get('created_at'))) ?>
                    </p>
                    <p class="text-sm text-gray-400">
                        <?php 
                        $memberSince = time() - strtotime(session()->get('created_at'));
                        $years = floor($memberSince / (365 * 24 * 60 * 60));
                        $months = floor(($memberSince % (365 * 24 * 60 * 60)) / (30 * 24 * 60 * 60));
                        
                        if ($years > 0) {
                            echo $years . ' year' . ($years > 1 ? 's' : '');
                            if ($months > 0) echo ', ' . $months . ' month' . ($months > 1 ? 's' : '');
                        } else {
                            echo $months . ' month' . ($months > 1 ? 's' : '');
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
        <!-- Subscription Status -->
        <div class="bg-gym-gray rounded-lg p-4 sm:p-6 shadow-lg border border-gym-gray-light">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0 mb-4 sm:mb-6">
                <h2 class="text-lg sm:text-xl font-semibold text-white">Subscription Status</h2>
                <a href="<?= base_url('/user/subscriptions') ?>" class="text-gym-gold hover:text-gym-gold-light text-sm w-fit">
                    View Details <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <?php if (isset($subscription) && $subscription): ?>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gym-black rounded-lg">
                        <div class="flex items-center">
                            <div class="h-12 w-12 rounded-full bg-gym-gold flex items-center justify-center">
                                <i class="fas fa-star text-gym-black"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-semibold text-white"><?= esc($subscription['plan_name']) ?></h3>
                                <p class="text-sm text-gray-400">
                                    <?= date('M d, Y', strtotime($subscription['start_date'])) ?> - 
                                    <?= date('M d, Y', strtotime($subscription['end_date'])) ?>
                                </p>
                            </div>
                        </div>
                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                            Active
                        </span>
                    </div>
                    
                    <?php if ($daysLeft <= 30): ?>
                    <div class="bg-yellow-600 bg-opacity-20 border border-yellow-600 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-3"></i>
                            <div>
                                <p class="text-white font-medium">Renewal Reminder</p>
                                <p class="text-yellow-200 text-sm">
                                    Your subscription expires in <?= (int)$daysLeft ?> day<?= $daysLeft != 1 ? 's' : '' ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="<?= base_url('/subscriptions/plans') ?>" 
                               class="bg-yellow-600 hover:bg-yellow-500 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                Renew Now
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-credit-card text-4xl text-gray-500 mb-4"></i>
                    <h3 class="text-lg font-semibold text-white mb-2">No Active Subscription</h3>
                    <p class="text-gray-400 mb-6">Choose a plan to start your fitness journey</p>
                    <a href="<?= base_url('/subscriptions/plans') ?>" 
                       class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-3 rounded-md font-medium transition-colors">
                        View Plans
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h2 class="text-xl font-semibold text-white mb-6">Quick Actions</h2>
            
            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                <a href="<?= base_url('/user/profile') ?>" 
                   class="flex flex-col items-center p-4 sm:p-6 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors group min-h-[100px] sm:min-h-[120px]">
                    <div class="p-2 sm:p-3 rounded-full bg-blue-600 bg-opacity-20 group-hover:bg-opacity-30 transition-all mb-2 sm:mb-3">
                        <i class="fas fa-user text-blue-400 text-xl sm:text-2xl"></i>
                    </div>
                    <span class="text-white text-xs sm:text-sm text-center font-medium leading-tight">Update Profile</span>
                </a>
                
                <a href="<?= base_url('/user/payments') ?>" 
                   class="flex flex-col items-center p-4 sm:p-6 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors group min-h-[100px] sm:min-h-[120px]">
                    <div class="p-2 sm:p-3 rounded-full bg-green-600 bg-opacity-20 group-hover:bg-opacity-30 transition-all mb-2 sm:mb-3">
                        <i class="fas fa-receipt text-green-400 text-xl sm:text-2xl"></i>
                    </div>
                    <span class="text-white text-xs sm:text-sm text-center font-medium leading-tight">Payment History</span>
                </a>
                
                <a href="<?= base_url('/subscriptions/plans') ?>" 
                   class="flex flex-col items-center p-4 sm:p-6 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors group min-h-[100px] sm:min-h-[120px]">
                    <div class="p-2 sm:p-3 rounded-full bg-gym-gold bg-opacity-20 group-hover:bg-opacity-30 transition-all mb-2 sm:mb-3">
                        <i class="fas fa-clipboard-list text-gym-gold text-xl sm:text-2xl"></i>
                    </div>
                    <span class="text-white text-xs sm:text-sm text-center font-medium leading-tight">Browse Plans</span>
                </a>
                
                <a href="<?= base_url('/user/subscriptions') ?>" 
                   class="flex flex-col items-center p-4 sm:p-6 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors group min-h-[100px] sm:min-h-[120px]">
                    <div class="p-2 sm:p-3 rounded-full bg-purple-600 bg-opacity-20 group-hover:bg-opacity-30 transition-all mb-2 sm:mb-3">
                        <i class="fas fa-cog text-purple-400 text-xl sm:text-2xl"></i>
                    </div>
                    <span class="text-white text-xs sm:text-sm text-center font-medium leading-tight">Manage Subscription</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="mt-6 sm:mt-8">
        <div class="bg-gym-gray rounded-lg p-4 sm:p-6 shadow-lg border border-gym-gray-light">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0 mb-4 sm:mb-6">
                <h2 class="text-lg sm:text-xl font-semibold text-white">Recent Activity</h2>
                <a href="<?= base_url('/user/payments') ?>" class="text-gym-gold hover:text-gym-gold-light text-sm w-fit">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <?php if (isset($recent_payments) && !empty($recent_payments)): ?>
                <div class="space-y-4">
                    <?php foreach ($recent_payments as $payment): ?>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0 p-3 sm:p-4 bg-gym-black rounded-lg">
                        <div class="flex items-center flex-1 min-w-0">
                            <div class="p-2 rounded-full <?= $payment['status'] === 'completed' ? 'bg-green-600' : 'bg-yellow-600' ?> bg-opacity-20 flex-shrink-0">
                                <i class="fas fa-<?= $payment['status'] === 'completed' ? 'check' : 'clock' ?> 
                                   text-<?= $payment['status'] === 'completed' ? 'green' : 'yellow' ?>-400 text-sm sm:text-base"></i>
                            </div>
                            <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                                <p class="text-white font-medium text-sm sm:text-base truncate">
                                    Payment for <?= esc($payment['plan_name']) ?>
                                </p>
                                <p class="text-gray-400 text-xs sm:text-sm">
                                    <?= date('M d, Y g:i A', strtotime($payment['created_at'])) ?>
                                </p>
                            </div>
                        </div>
                        <div class="text-left sm:text-right flex-shrink-0">
                            <p class="text-gym-gold font-semibold text-sm sm:text-base">₱<?= number_format($payment['amount'], 2) ?></p>
                            <p class="text-xs sm:text-sm text-<?= $payment['status'] === 'completed' ? 'green' : 'yellow' ?>-400">
                                <?= ucfirst($payment['status']) ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-8">
                    <i class="fas fa-history text-4xl text-gray-500 mb-4"></i>
                    <p class="text-gray-400">No recent activity</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>