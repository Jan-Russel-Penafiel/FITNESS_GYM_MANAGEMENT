<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-clock mr-3"></i>
                    Pending GCash Payments
                </h1>
                <p class="mt-2 text-gray-300">Review and verify GCash payment submissions</p>
            </div>
            <a href="<?= base_url('/admin/subscriptions') ?>" 
               class="bg-gray-600 hover:bg-gray-500 text-white px-4 py-2 rounded-md font-medium transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Subscriptions
            </a>
        </div>
    </div>

    <!-- Pending Payments List -->
    <?php if (isset($pending_payments) && !empty($pending_payments)): ?>
        <div class="space-y-6">
            <?php foreach ($pending_payments as $payment): ?>
            <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
                <div class="flex items-start justify-between">
                    <!-- Member & Plan Info -->
                    <div class="flex-1">
                        <div class="flex items-center mb-4">
                            <div class="h-12 w-12 rounded-full bg-gym-gold flex items-center justify-center mr-4">
                                <i class="fas fa-user text-gym-black"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">
                                    <?= esc($payment['first_name'] . ' ' . $payment['last_name']) ?>
                                </h3>
                                <p class="text-gray-400"><?= esc($payment['email']) ?></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-gym-black rounded-lg p-4">
                                <p class="text-gray-400 text-sm">Plan</p>
                                <p class="text-white font-semibold"><?= esc($payment['plan_name']) ?></p>
                                <p class="text-gym-gold">₱<?= number_format($payment['plan_price'], 2) ?></p>
                            </div>
                            
                            <div class="bg-gym-black rounded-lg p-4">
                                <p class="text-gray-400 text-sm">Reference Number</p>
                                <p class="text-white font-mono"><?= esc($payment['reference_number']) ?></p>
                            </div>
                            
                            <div class="bg-gym-black rounded-lg p-4">
                                <p class="text-gray-400 text-sm">Sender Number</p>
                                <p class="text-white"><?= esc($payment['sender_number']) ?></p>
                            </div>
                            
                            <div class="bg-gym-black rounded-lg p-4">
                                <p class="text-gray-400 text-sm">Submitted</p>
                                <p class="text-white"><?= date('M d, Y', strtotime($payment['created_at'])) ?></p>
                                <p class="text-gray-400 text-xs"><?= date('g:i A', strtotime($payment['created_at'])) ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Proof & Actions -->
                    <div class="ml-6 flex flex-col items-center">
                        <?php if ($payment['payment_proof']): ?>
                        <div class="mb-4">
                            <img src="<?= base_url('/admin/payment-proof/' . $payment['id']) ?>" 
                                 alt="Payment Proof" 
                                 class="w-32 h-40 object-cover rounded-lg border border-gym-gray-light cursor-pointer"
                                 onclick="viewLargeImage('<?= base_url('/admin/payment-proof/' . $payment['id']) ?>')">
                            <p class="text-xs text-gray-400 text-center mt-1">Click to enlarge</p>
                        </div>
                        <?php endif; ?>

                        <div class="flex space-x-2">
                            <button onclick="verifyPayment(<?= $payment['id'] ?>)" 
                                    class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-md font-medium transition-colors">
                                <i class="fas fa-check mr-1"></i>Verify
                            </button>
                            <button onclick="rejectPayment(<?= $payment['id'] ?>)" 
                                    class="bg-red-600 hover:bg-red-500 text-white px-4 py-2 rounded-md font-medium transition-colors">
                                <i class="fas fa-times mr-1"></i>Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-gym-gray rounded-lg p-12 text-center shadow-lg border border-gym-gray-light">
            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
            <h3 class="text-xl font-semibold text-white mb-2">All Caught Up!</h3>
            <p class="text-gray-400 mb-6">No pending GCash payments to review</p>
            <a href="<?= base_url('/admin/subscriptions') ?>" 
               class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-3 rounded-md font-medium transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Subscriptions
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Image Viewer Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50">
    <div class="max-w-4xl max-h-[90vh] p-4">
        <div class="relative">
            <img id="modalImage" src="" alt="Payment Proof" class="max-w-full max-h-full rounded-lg">
            <button onclick="closeImageModal()" 
                    class="absolute top-2 right-2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-75">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
</div>

<script>
function verifyPayment(subscriptionId) {
    if (confirm('Are you sure you want to verify this payment? This will activate the subscription.')) {
        fetch(`<?= base_url('/admin/verify-payment/') ?>${subscriptionId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Payment verified successfully!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to verify payment'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while verifying payment');
        });
    }
}

function rejectPayment(subscriptionId) {
    if (confirm('Are you sure you want to reject this payment? This action cannot be undone.')) {
        fetch(`<?= base_url('/admin/reject-payment/') ?>${subscriptionId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Payment rejected successfully!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to reject payment'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while rejecting payment');
        });
    }
}

function viewLargeImage(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('imageModal').classList.add('flex');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.getElementById('imageModal').classList.remove('flex');
}

// Close modal when clicking outside the image
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});
</script>
<?= $this->endSection() ?>