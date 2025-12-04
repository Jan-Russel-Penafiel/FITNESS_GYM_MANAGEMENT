<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="min-h-screen bg-gym-black py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">User Details</h1>
                    <p class="mt-2 text-gray-400">View user information and subscription history</p>
                </div>
                <div class="flex space-x-3">
                    <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" 
                       class="bg-gym-gold hover:bg-yellow-500 text-black px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit User
                    </a>
                    <a href="<?= base_url('admin/users') ?>" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Users
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- User Information -->
            <div class="lg:col-span-2">
                <div class="bg-gym-gray rounded-lg shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gym-gray-light">
                        <h2 class="text-xl font-semibold text-white">User Information</h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400">First Name</label>
                                <p class="mt-1 text-white"><?= esc($user['first_name']) ?></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400">Last Name</label>
                                <p class="mt-1 text-white"><?= esc($user['last_name']) ?></p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-400">Email Address</label>
                            <p class="mt-1 text-white"><?= esc($user['email']) ?></p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400">Role</label>
                                <p class="mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $user['role_name'] === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' ?>">
                                        <?= ucfirst(esc($user['role_name'])) ?>
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400">Member Since</label>
                                <p class="mt-1 text-white"><?= date('F j, Y', strtotime($user['created_at'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Subscription History -->
                <div class="mt-8 bg-gym-gray rounded-lg shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gym-gray-light">
                        <h2 class="text-xl font-semibold text-white">Subscription History</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gym-gray-light">
                            <thead class="bg-gym-black">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Plan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Start Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">End Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Price</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gym-gray-light">
                                <?php if (!empty($subscriptions)): ?>
                                    <?php foreach ($subscriptions as $subscription): ?>
                                    <tr class="hover:bg-gym-black transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-white"><?= esc($subscription['plan_name']) ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-300"><?= date('M j, Y', strtotime($subscription['start_date'])) ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-300"><?= date('M j, Y', strtotime($subscription['end_date'])) ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                <?php 
                                                switch($subscription['status']) {
                                                    case 'active': echo 'bg-green-100 text-green-800'; break;
                                                    case 'expired': echo 'bg-red-100 text-red-800'; break;
                                                    case 'cancelled': echo 'bg-gray-100 text-gray-800'; break;
                                                    default: echo 'bg-yellow-100 text-yellow-800';
                                                }
                                                ?>">
                                                <?= ucfirst(esc($subscription['status'])) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gym-gold">$<?= number_format($subscription['price'], 2) ?></div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-400">No subscriptions found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="lg:col-span-1">
                <div class="bg-gym-gray rounded-lg shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gym-gray-light">
                        <h2 class="text-xl font-semibold text-white">Quick Actions</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" 
                           class="w-full bg-gym-gold hover:bg-yellow-500 text-black px-4 py-2 rounded-lg transition-colors flex items-center justify-center">
                            <i class="fas fa-edit mr-2"></i>Edit User
                        </a>
                        
                        <?php if ($user['role_name'] !== 'admin'): ?>
                        <a href="<?= base_url('admin/users/delete/' . $user['id']) ?>" 
                           class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center justify-center"
                           onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                            <i class="fas fa-trash mr-2"></i>Delete User
                        </a>
                        <?php endif; ?>
                        
                        <a href="mailto:<?= esc($user['email']) ?>" 
                           class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors flex items-center justify-center">
                            <i class="fas fa-envelope mr-2"></i>Send Email
                        </a>
                    </div>
                </div>

                <!-- User Statistics -->
                <div class="mt-6 bg-gym-gray rounded-lg shadow-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gym-gray-light">
                        <h2 class="text-xl font-semibold text-white">Statistics</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Total Subscriptions</span>
                            <span class="text-white font-semibold"><?= count($subscriptions) ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Active Subscriptions</span>
                            <span class="text-white font-semibold">
                                <?= count(array_filter($subscriptions, function($s) { return $s['status'] === 'active'; })) ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Total Spent</span>
                            <span class="text-gym-gold font-semibold">
                                $<?= number_format(array_sum(array_column($subscriptions, 'price')), 2) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>