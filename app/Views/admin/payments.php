<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-money-bill-wave mr-3"></i>
                    Payment Management
                </h1>
                <p class="mt-2 text-gray-300">Monitor and manage member payments</p>
            </div>
        </div>
    </div>

    <!-- Payment Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-600 bg-opacity-20">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Successful</p>
                    <p class="text-2xl font-bold text-white"><?= $stats['successful'] ?? '0' ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-600 bg-opacity-20">
                    <i class="fas fa-clock text-yellow-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Pending</p>
                    <p class="text-2xl font-bold text-white"><?= $stats['pending'] ?? '0' ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-600 bg-opacity-20">
                    <i class="fas fa-times-circle text-red-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Failed</p>
                    <p class="text-2xl font-bold text-white"><?= $stats['failed'] ?? '0' ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gym-gold bg-opacity-20">
                    <i class="fas fa-dollar-sign text-gym-gold text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-white">$<?= number_format($stats['total_revenue'] ?? 0, 2) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-gym-gray rounded-lg p-6 mb-6 shadow-lg border border-gym-gray-light">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="<?= esc($search ?? '') ?>" 
                       placeholder="Search by member name or transaction ID..."
                       class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
            </div>
            <div>
                <select name="status" class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                    <option value="">All Status</option>
                    <option value="completed" <?= ($status ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="pending" <?= ($status ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="failed" <?= ($status ?? '') === 'failed' ? 'selected' : '' ?>>Failed</option>
                    <option value="refunded" <?= ($status ?? '') === 'refunded' ? 'selected' : '' ?>>Refunded</option>
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="<?= esc($date_from ?? '') ?>" 
                       class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
            </div>
            <div>
                <input type="date" name="date_to" value="<?= esc($date_to ?? '') ?>" 
                       class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
            </div>
            <button type="submit" class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-2 rounded-md font-medium transition-colors">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
        </form>
    </div>

    <!-- Payments Table -->
    <div class="bg-gym-gray rounded-lg shadow-lg border border-gym-gray-light overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gym-gray-light">
                <thead class="bg-gym-black">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Transaction
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Member
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Plan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Amount
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Date
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-gym-gray divide-y divide-gym-gray-light">
                    <?php if (isset($payments) && !empty($payments)): ?>
                        <?php foreach ($payments as $payment): ?>
                        <tr class="hover:bg-gym-gray-light">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-white">
                                    <?= esc($payment['transaction_id']) ?>
                                </div>
                                <div class="text-sm text-gray-400">
                                    <?= ucfirst($payment['payment_method']) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-gym-gold flex items-center justify-center">
                                        <i class="fas fa-user text-gym-black"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">
                                            <?= esc($payment['member_name']) ?>
                                        </div>
                                        <div class="text-sm text-gray-400">
                                            <?= esc($payment['member_email']) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white"><?= esc($payment['plan_name']) ?></div>
                                <div class="text-sm text-gray-400"><?= esc($payment['plan_duration']) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-lg font-semibold text-gym-gold">
                                    $<?= number_format($payment['amount'], 2) ?>
                                </div>
                                <?php if ($payment['discount_amount'] > 0): ?>
                                <div class="text-sm text-green-400">
                                    -$<?= number_format($payment['discount_amount'], 2) ?> discount
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusClass = match($payment['status']) {
                                    'completed' => 'bg-green-100 text-green-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                    'refunded' => 'bg-blue-100 text-blue-800',
                                    default => 'bg-gray-100 text-gray-800'
                                };
                                ?>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?= $statusClass ?>">
                                    <?= ucfirst($payment['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                <div><?= date('M d, Y', strtotime($payment['created_at'])) ?></div>
                                <div><?= date('g:i A', strtotime($payment['created_at'])) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="<?= base_url('/admin/payments/view/' . $payment['id']) ?>" 
                                       class="text-gym-gold hover:text-gym-gold-light">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($payment['status'] === 'pending'): ?>
                                    <button onclick="updatePaymentStatus(<?= $payment['id'] ?>, 'completed')" 
                                            class="text-green-400 hover:text-green-300">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="updatePaymentStatus(<?= $payment['id'] ?>, 'failed')" 
                                            class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <?php endif; ?>
                                    <?php if ($payment['status'] === 'completed'): ?>
                                    <button onclick="processRefund(<?= $payment['id'] ?>)" 
                                            class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button onclick="downloadReceipt(<?= $payment['id'] ?>)" 
                                            class="text-purple-400 hover:text-purple-300">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="text-gray-400">
                                    <i class="fas fa-money-bill-wave text-4xl mb-4"></i>
                                    <p class="text-lg">No payments found</p>
                                    <p class="text-sm">Payment transactions will appear here</p>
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

<script>
function updatePaymentStatus(paymentId, newStatus) {
    const action = newStatus === 'completed' ? 'approve' : 'reject';
    if (confirm(`Are you sure you want to ${action} this payment?`)) {
        fetch('<?= base_url('/admin/payments/update-status/') ?>' + paymentId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update payment status');
            }
        });
    }
}

function processRefund(paymentId) {
    if (confirm('Are you sure you want to process a refund for this payment?')) {
        fetch('<?= base_url('/admin/payments/refund/') ?>' + paymentId, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Refund processed successfully');
                location.reload();
            } else {
                alert('Failed to process refund');
            }
        });
    }
}

function downloadReceipt(paymentId) {
    window.open('<?= base_url('/admin/payments/receipt/') ?>' + paymentId, '_blank');
}
</script>
<?= $this->endSection() ?>