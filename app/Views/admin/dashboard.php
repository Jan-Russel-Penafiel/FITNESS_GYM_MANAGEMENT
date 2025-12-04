<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Admin Dashboard
                </h1>
                <p class="mt-2 text-gray-300">
                    Welcome back, <?= esc(session()->get('first_name')) ?>! Here's what's happening at John's Gym today.
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-400">Last login</p>
                <p class="text-gym-gold font-medium"><?= date('M d, Y - g:i A') ?></p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Members -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-600 bg-opacity-20">
                    <i class="fas fa-users text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Total Members</p>
                    <p class="text-2xl font-bold text-white"><?= $total_members ?? '0' ?></p>
                </div>
            </div>
        </div>

        <!-- Active Subscriptions -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-600 bg-opacity-20">
                    <i class="fas fa-credit-card text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Active Subscriptions</p>
                    <p class="text-2xl font-bold text-white"><?= $active_subscriptions ?? '0' ?></p>
                </div>
            </div>
        </div>

        <!-- Monthly Revenue -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gym-gold bg-opacity-20">
                    <i class="fas fa-dollar-sign text-gym-gold text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Monthly Revenue</p>
                    <p class="text-2xl font-bold text-white">₱<?= number_format($monthly_revenue ?? 0, 2) ?></p>
                </div>
            </div>
        </div>

        <!-- Pending Payments -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-600 bg-opacity-20">
                    <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Pending Payments</p>
                    <p class="text-2xl font-bold text-white"><?= $pending_payments ?? '0' ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Recent Members -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-white">Recent Members</h2>
                <a href="<?= base_url('/admin/users') ?>" class="text-gym-gold hover:text-gym-gold-light text-sm">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <?php if (isset($recent_members) && !empty($recent_members)): ?>
                <div class="space-y-3">
                    <?php foreach ($recent_members as $member): ?>
                    <div class="flex items-center justify-between p-3 bg-gym-black rounded-lg">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-gym-gold flex items-center justify-center">
                                <i class="fas fa-user text-gym-black"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-white font-medium"><?= esc($member['first_name'] . ' ' . $member['last_name']) ?></p>
                                <p class="text-gray-400 text-sm"><?= esc($member['email']) ?></p>
                            </div>
                        </div>
                        <span class="text-xs text-gym-gold"><?= date('M d', strtotime($member['created_at'])) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-gray-400 text-center py-4">No recent members</p>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h2 class="text-xl font-semibold text-white mb-4">Quick Actions</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="<?= base_url('/admin/users/create') ?>" 
                   class="flex flex-col items-center p-4 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors">
                    <i class="fas fa-user-plus text-gym-gold text-2xl mb-2"></i>
                    <span class="text-white text-sm text-center">Add Member</span>
                </a>
                <a href="<?= base_url('/admin/plans/create') ?>" 
                   class="flex flex-col items-center p-4 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors">
                    <i class="fas fa-plus-circle text-gym-gold text-2xl mb-2"></i>
                    <span class="text-white text-sm text-center">Add Plan</span>
                </a>
                <a href="<?= base_url('/admin/reports') ?>" 
                   class="flex flex-col items-center p-4 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors">
                    <i class="fas fa-chart-bar text-gym-gold text-2xl mb-2"></i>
                    <span class="text-white text-sm text-center">View Reports</span>
                </a>
                <a href="<?= base_url('/admin/payments') ?>" 
                   class="flex flex-col items-center p-4 bg-gym-black rounded-lg hover:bg-gym-gray-light transition-colors">
                    <i class="fas fa-money-bill-wave text-gym-gold text-2xl mb-2"></i>
                    <span class="text-white text-sm text-center">Manage Payments</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
        <h2 class="text-xl font-semibold text-white mb-4">Recent Activity</h2>
        <?php if (isset($recent_activity) && !empty($recent_activity)): ?>
            <div class="space-y-3">
                <?php foreach ($recent_activity as $activity): ?>
                <div class="flex items-center p-3 bg-gym-black rounded-lg">
                    <div class="p-2 rounded-full <?= $activity['type'] === 'payment' ? 'bg-green-600' : ($activity['type'] === 'subscription' ? 'bg-blue-600' : 'bg-gym-gold') ?> bg-opacity-20">
                        <i class="fas <?= $activity['type'] === 'payment' ? 'fa-dollar-sign' : ($activity['type'] === 'subscription' ? 'fa-credit-card' : 'fa-user') ?> 
                           <?= $activity['type'] === 'payment' ? 'text-green-400' : ($activity['type'] === 'subscription' ? 'text-blue-400' : 'text-gym-gold') ?>"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-white"><?= esc($activity['description']) ?></p>
                        <p class="text-gray-400 text-sm"><?= date('M d, Y g:i A', strtotime($activity['created_at'])) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-400 text-center py-4">No recent activity</p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>