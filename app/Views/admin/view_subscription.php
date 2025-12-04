<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="<?= base_url('/admin/subscriptions') ?>" 
           class="inline-flex items-center text-gym-gold hover:text-gym-gold-light transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Subscriptions
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Subscription Details -->
        <div class="lg:col-span-2">
            <div class="bg-gym-gray rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold text-gym-gold mb-6">
                    <i class="fas fa-file-invoice mr-2"></i>Subscription Details
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Member Name</label>
                        <p class="text-white font-medium"><?= esc($subscription['first_name'] . ' ' . $subscription['last_name']) ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Email</label>
                        <p class="text-white font-medium"><?= esc($subscription['email']) ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Plan</label>
                        <p class="text-white font-medium"><?= esc($subscription['plan_name']) ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Price</label>
                        <p class="text-gym-gold font-bold">₱<?= number_format($subscription['price'], 2) ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Duration</label>
                        <p class="text-white font-medium"><?= esc($subscription['duration_months']) ?> month(s)</p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Status</label>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            <?php
                                switch($subscription['status']) {
                                    case 'active': echo 'bg-green-600 text-white'; break;
                                    case 'pending': echo 'bg-yellow-600 text-white'; break;
                                    case 'expired': echo 'bg-red-600 text-white'; break;
                                    case 'cancelled': echo 'bg-gray-600 text-white'; break;
                                    default: echo 'bg-gray-600 text-white';
                                }
                            ?>">
                            <?= ucfirst(esc($subscription['status'])) ?>
                        </span>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Start Date</label>
                        <p class="text-white font-medium"><?= date('M d, Y', strtotime($subscription['start_date'])) ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">End Date</label>
                        <p class="text-white font-medium"><?= date('M d, Y', strtotime($subscription['end_date'])) ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Payment Method</label>
                        <p class="text-white font-medium">
                            <i class="fas fa-<?= $subscription['payment_method'] === 'gcash' ? 'mobile-alt' : 'credit-card' ?> mr-2"></i>
                            <?= ucfirst(esc($subscription['payment_method'] ?? 'N/A')) ?>
                        </p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Payment Status</label>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            <?php
                                switch($subscription['payment_status']) {
                                    case 'paid': echo 'bg-green-600 text-white'; break;
                                    case 'pending': echo 'bg-yellow-600 text-white'; break;
                                    case 'failed': echo 'bg-red-600 text-white'; break;
                                    default: echo 'bg-gray-600 text-white';
                                }
                            ?>">
                            <?= ucfirst(esc($subscription['payment_status'])) ?>
                        </span>
                    </div>

                    <?php if (isset($subscription['reference_number']) && $subscription['reference_number']): ?>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Reference Number</label>
                        <p class="text-white font-medium"><?= esc($subscription['reference_number']) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if (isset($subscription['sender_number']) && $subscription['sender_number']): ?>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Sender Number</label>
                        <p class="text-white font-medium"><?= esc($subscription['sender_number']) ?></p>
                    </div>
                    <?php endif; ?>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Auto Renew</label>
                        <p class="text-white font-medium">
                            <?= $subscription['auto_renew'] ? 'Yes' : 'No' ?>
                        </p>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Created At</label>
                        <p class="text-white font-medium"><?= date('M d, Y H:i', strtotime($subscription['created_at'])) ?></p>
                    </div>
                </div>

                <?php if (isset($subscription['payment_proof']) && $subscription['payment_proof']): ?>
                <div class="mt-6 pt-6 border-t border-gym-gray-light">
                    <label class="block text-gray-400 text-sm mb-2">Payment Proof</label>
                    <img src="<?= base_url('/admin/payment-proof/' . $subscription['id']) ?>" 
                         alt="Payment Proof" 
                         class="max-w-md rounded-lg shadow-lg cursor-pointer hover:opacity-90 transition-opacity"
                         onclick="this.classList.toggle('max-w-md'); this.classList.toggle('max-w-full');">
                    <p class="text-xs text-gray-400 mt-2">Click image to toggle size</p>
                </div>
                <?php endif; ?>

                <div class="mt-6 flex gap-4">
                    <a href="<?= base_url('/admin/subscriptions/edit/' . $subscription['id']) ?>" 
                       class="px-6 py-2 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-medium rounded-md transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Subscription
                    </a>
                </div>
            </div>
        </div>

        <!-- Payment History -->
        <div class="lg:col-span-1">
            <div class="bg-gym-gray rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gym-gold mb-4">
                    <i class="fas fa-history mr-2"></i>Payment History
                </h3>

                <?php if (!empty($payments)): ?>
                    <div class="space-y-4">
                        <?php foreach ($payments as $payment): ?>
                        <div class="bg-gym-black rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-white font-medium">₱<?= number_format($payment['amount'], 2) ?></span>
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    <?php
                                        switch($payment['status']) {
                                            case 'completed': echo 'bg-green-600 text-white'; break;
                                            case 'pending': echo 'bg-yellow-600 text-white'; break;
                                            case 'failed': echo 'bg-red-600 text-white'; break;
                                            default: echo 'bg-gray-600 text-white';
                                        }
                                    ?>">
                                    <?= ucfirst(esc($payment['status'])) ?>
                                </span>
                            </div>
                            <p class="text-gray-400 text-sm">
                                <i class="fas fa-<?= $payment['payment_method'] === 'gcash' ? 'mobile-alt' : 'credit-card' ?> mr-1"></i>
                                <?= ucfirst(esc($payment['payment_method'])) ?>
                            </p>
                            <p class="text-gray-400 text-xs mt-2">
                                <?= date('M d, Y H:i', strtotime($payment['payment_date'])) ?>
                            </p>
                            <?php if (isset($payment['transaction_id']) && $payment['transaction_id']): ?>
                            <p class="text-gray-400 text-xs mt-1">
                                TXN: <?= esc($payment['transaction_id']) ?>
                            </p>
                            <?php endif; ?>
                            <?php if (isset($payment['reference_number']) && $payment['reference_number']): ?>
                            <p class="text-gray-400 text-xs mt-1">
                                Ref: <?= esc($payment['reference_number']) ?>
                            </p>
                            <?php endif; ?>
                            <?php if (isset($payment['notes']) && $payment['notes']): ?>
                            <p class="text-gray-300 text-sm mt-2 italic">
                                <?= esc($payment['notes']) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center text-gray-400 py-8">
                        <i class="fas fa-file-invoice-dollar text-4xl mb-2"></i>
                        <p>No payment records found</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
