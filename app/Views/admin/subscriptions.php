<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-credit-card mr-3"></i>
                    Member Subscriptions
                </h1>
                <p class="mt-2 text-gray-300">Manage and monitor member subscription status</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?= base_url('/admin/pending-payments') ?>" 
                   class="bg-orange-600 hover:bg-orange-500 text-white px-4 py-2 rounded-md font-medium transition-colors">
                    <i class="fas fa-clock mr-2"></i>Pending Payments
                    <?php if (isset($pending_count) && $pending_count > 0): ?>
                        <span class="ml-2 bg-red-500 text-white text-xs rounded-full px-2 py-1"><?= $pending_count ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-600 bg-opacity-20">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Active</p>
                    <p class="text-2xl font-bold text-white"><?= $stats['active'] ?? '0' ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-600 bg-opacity-20">
                    <i class="fas fa-clock text-yellow-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Expiring Soon</p>
                    <p class="text-2xl font-bold text-white"><?= $stats['expiring'] ?? '0' ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-600 bg-opacity-20">
                    <i class="fas fa-times-circle text-red-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Expired</p>
                    <p class="text-2xl font-bold text-white"><?= $stats['expired'] ?? '0' ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-600 bg-opacity-20">
                    <i class="fas fa-pause-circle text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Suspended</p>
                    <p class="text-2xl font-bold text-white"><?= $stats['suspended'] ?? '0' ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-gym-gray rounded-lg p-6 mb-6 shadow-lg border border-gym-gray-light">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="<?= esc($search ?? '') ?>" 
                       placeholder="Search by member name or plan..."
                       class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
            </div>
            <div>
                <select name="status" class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                    <option value="">All Status</option>
                    <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="expired" <?= ($status ?? '') === 'expired' ? 'selected' : '' ?>>Expired</option>
                    <option value="suspended" <?= ($status ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                </select>
            </div>
            <div>
                <select name="plan" class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                    <option value="">All Plans</option>
                    <?php if (isset($available_plans)): ?>
                        <?php foreach ($available_plans as $available_plan): ?>
                        <option value="<?= $available_plan['id'] ?>" <?= ($plan ?? '') == $available_plan['id'] ? 'selected' : '' ?>>
                            <?= esc($available_plan['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <button type="submit" class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-2 rounded-md font-medium transition-colors">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
        </form>
    </div>

    <!-- Subscriptions Table -->
    <div class="bg-gym-gray rounded-lg shadow-lg border border-gym-gray-light overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gym-gray-light">
                <thead class="bg-gym-black">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Member
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Plan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Duration
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Payment Details
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-gym-gray divide-y divide-gym-gray-light">
                    <?php if (isset($subscriptions) && !empty($subscriptions)): ?>
                        <?php foreach ($subscriptions as $subscription): ?>
                        <tr class="hover:bg-gym-gray-light">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-gym-gold flex items-center justify-center">
                                        <i class="fas fa-user text-gym-black"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">
                                            <?= esc($subscription['member_name']) ?>
                                        </div>
                                        <div class="text-sm text-gray-400">
                                            <?= esc($subscription['member_email']) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white font-medium"><?= esc($subscription['plan_name']) ?></div>
                                <div class="text-sm text-gray-400">₱<?= number_format($subscription['plan_price'], 2) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white">
                                    <?= date('M d, Y', strtotime($subscription['start_date'])) ?>
                                </div>
                                <div class="text-sm text-gray-400">
                                    to <?= date('M d, Y', strtotime($subscription['end_date'])) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusClass = match($subscription['status']) {
                                    'active' => 'bg-green-100 text-green-800',
                                    'expired' => 'bg-red-100 text-red-800',
                                    'suspended' => 'bg-yellow-100 text-yellow-800',
                                    default => 'bg-gray-100 text-gray-800'
                                };
                                ?>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?= $statusClass ?>">
                                    <?= ucfirst($subscription['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white">
                                    <?php if (isset($subscription['payment_method']) && $subscription['payment_method'] === 'gcash'): ?>
                                        <i class="fas fa-mobile-alt text-green-400 mr-1"></i>GCash
                                    <?php else: ?>
                                        <i class="fas fa-credit-card text-blue-400 mr-1"></i>Card
                                    <?php endif; ?>
                                </div>
                                <div class="text-sm text-gray-400">
                                    Status: <?= ucfirst($subscription['payment_status']) ?>
                                </div>
                                <?php if (isset($subscription['reference_number'])): ?>
                                <div class="text-xs text-gym-gold">
                                    Ref: <?= esc($subscription['reference_number']) ?>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="<?= base_url('/admin/subscriptions/view/' . $subscription['id']) ?>" 
                                       class="text-gym-gold hover:text-gym-gold-light" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if (isset($subscription['payment_proof']) && $subscription['payment_proof']): ?>
                                    <button onclick="viewPaymentProof(<?= $subscription['id'] ?>)" 
                                            class="text-green-400 hover:text-green-300" title="View Payment Proof">
                                        <i class="fas fa-receipt"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button onclick="updateStatus(<?= $subscription['id'] ?>, '<?= $subscription['status'] ?>')" 
                                            class="text-blue-400 hover:text-blue-300" title="Edit Status">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-gray-400">
                                    <i class="fas fa-credit-card text-4xl mb-4"></i>
                                    <p class="text-lg">No subscriptions found</p>
                                    <p class="text-sm">Member subscriptions will appear here</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if (isset($pager)): ?>
    <div class="mt-6 flex items-center justify-between">
        <div class="text-sm text-gray-400">
            <?php
            $currentPage = $pager->getCurrentPage();
            $perPage = $pager->getPerPage();
            $total = $pager->getPageCount() > 0 ? (($currentPage - 1) * $perPage + 1) : 0;
            $lastItem = min($currentPage * $perPage, $pager->getTotal());
            ?>
            Showing <?= $total ?> to <?= $lastItem ?> of <?= $pager->getTotal() ?> results
        </div>
        <div class="flex space-x-2">
            <?= $pager->links() ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Payment Proof Modal -->
<div id="paymentProofModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-gym-gray rounded-lg p-6 max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Payment Proof</h3>
            <button onclick="closePaymentProof()" class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="text-center">
            <img id="proofImage" src="" alt="Payment Proof" class="max-w-full rounded-lg">
        </div>
    </div>
</div>

<script>
function updateStatus(subscriptionId, currentStatus) {
    // Show modal or redirect to edit page
    window.location.href = '<?= base_url('/admin/subscriptions/edit/') ?>' + subscriptionId;
}



function viewPaymentProof(subscriptionId) {
    document.getElementById('proofImage').src = '<?= base_url('/admin/payment-proof/') ?>' + subscriptionId;
    document.getElementById('paymentProofModal').classList.remove('hidden');
    document.getElementById('paymentProofModal').classList.add('flex');
}

function closePaymentProof() {
    document.getElementById('paymentProofModal').classList.add('hidden');
    document.getElementById('paymentProofModal').classList.remove('flex');
}
</script>
<?= $this->endSection() ?>