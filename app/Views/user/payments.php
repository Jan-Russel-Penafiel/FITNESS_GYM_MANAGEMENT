<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto py-4 px-4 sm:py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gym-gold">
            <i class="fas fa-receipt mr-2 sm:mr-3"></i>
            Payment History
        </h1>
        <p class="mt-1 sm:mt-2 text-sm sm:text-base text-gray-300">View and manage your payment transactions and receipts</p>
    </div>

    <!-- Payment Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-6 sm:mb-8">
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-600 bg-opacity-20">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Total Paid</p>
                    <p class="text-2xl font-bold text-white">$<?= number_format($summary['total_paid'] ?? 0, 2) ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-600 bg-opacity-20">
                    <i class="fas fa-credit-card text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Successful Payments</p>
                    <p class="text-2xl font-bold text-white"><?= $summary['successful_payments'] ?? '0' ?></p>
                </div>
            </div>
        </div>
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gym-gold bg-opacity-20">
                    <i class="fas fa-calendar-alt text-gym-gold text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Next Payment</p>
                    <p class="text-lg font-bold text-white">
                        <?= isset($summary['next_payment_date']) ? date('M d, Y', strtotime($summary['next_payment_date'])) : 'N/A' ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Options -->
    <div class="bg-gym-gray rounded-lg p-4 sm:p-6 mb-4 sm:mb-6 shadow-lg border border-gym-gray-light">
        <form method="GET" class="flex flex-col sm:flex-row gap-3 sm:gap-4">
            <div class="flex-1 sm:min-w-0">
                <select name="status" class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none text-sm sm:text-base">
                    <option value="">All Status</option>
                    <option value="completed" <?= ($status ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="pending" <?= ($status ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="failed" <?= ($status ?? '') === 'failed' ? 'selected' : '' ?>>Failed</option>
                    <option value="refunded" <?= ($status ?? '') === 'refunded' ? 'selected' : '' ?>>Refunded</option>
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="<?= esc($date_from ?? '') ?>" 
                       class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none text-sm sm:text-base"
                       placeholder="From Date">
            </div>
            <div>
                <input type="date" name="date_to" value="<?= esc($date_to ?? '') ?>" 
                       class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none text-sm sm:text-base"
                       placeholder="To Date">
            </div>
            <button type="submit" class="w-full sm:w-auto bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-4 sm:px-6 py-2 sm:py-3 rounded-md font-medium transition-colors text-sm sm:text-base">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </form>
    </div>

    <!-- Payments List -->
    <div class="bg-gym-gray rounded-lg shadow-lg border border-gym-gray-light">
        <?php if (isset($payments) && !empty($payments)): ?>
            <div class="divide-y divide-gym-gray-light">
                <?php foreach ($payments as $payment): ?>
                <div class="p-4 sm:p-6 hover:bg-gym-gray-light transition-colors">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <!-- Payment Info -->
                        <div class="flex items-start sm:items-center flex-1 min-w-0">
                            <div class="p-2 sm:p-3 rounded-full flex-shrink-0
                                <?= $payment['status'] === 'completed' ? 'bg-green-600' : 
                                    ($payment['status'] === 'pending' ? 'bg-yellow-600' : 
                                    ($payment['status'] === 'failed' ? 'bg-red-600' : 'bg-blue-600')) ?> bg-opacity-20">
                                <i class="fas fa-<?= $payment['status'] === 'completed' ? 'check' : 
                                    ($payment['status'] === 'pending' ? 'clock' : 
                                    ($payment['status'] === 'failed' ? 'times' : 'undo')) ?> 
                                   text-<?= $payment['status'] === 'completed' ? 'green' : 
                                    ($payment['status'] === 'pending' ? 'yellow' : 
                                    ($payment['status'] === 'failed' ? 'red' : 'blue')) ?>-400 text-lg sm:text-xl"></i>
                            </div>
                            <div class="ml-3 sm:ml-4 min-w-0 flex-1">
                                <h3 class="text-base sm:text-lg font-semibold text-white truncate">
                                    <?= esc($payment['plan_name']) ?> Subscription
                                </h3>
                                <div class="flex flex-col sm:flex-row sm:items-center text-gray-400 text-xs sm:text-sm mt-1 gap-1 sm:gap-0">
                                    <span class="truncate">Transaction ID: <?= esc($payment['transaction_id']) ?></span>
                                    <span class="hidden sm:inline mx-2">•</span>
                                    <span class="text-xs sm:text-sm"><?= date('M d, Y g:i A', strtotime($payment['created_at'])) ?></span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center mt-2 gap-2 sm:gap-0">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full w-fit
                                        <?= $payment['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                            ($payment['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                            ($payment['status'] === 'failed' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) ?>">
                                        <?= ucfirst($payment['status']) ?>
                                    </span>
                                    <span class="sm:ml-2 text-xs sm:text-sm text-gray-400">
                                        via <?= ucfirst($payment['payment_method']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Amount & Actions -->
                        <div class="text-left sm:text-right flex-shrink-0">
                            <div class="text-xl sm:text-2xl font-bold text-gym-gold mb-1 sm:mb-2">
                                $<?= number_format($payment['amount'], 2) ?>
                            </div>
                            <?php if (isset($payment['discount_amount']) && $payment['discount_amount'] > 0): ?>
                            <div class="text-xs sm:text-sm text-green-400 mb-1 sm:mb-2">
                                -$<?= number_format($payment['discount_amount'], 2) ?> discount applied
                            </div>
                            <?php endif; ?>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:space-x-2 sm:gap-0">
                                <?php if ($payment['status'] === 'completed'): ?>
                                <button onclick="downloadReceipt(<?= $payment['id'] ?>)" 
                                        class="text-blue-400 hover:text-blue-300 text-sm py-1 sm:py-0">
                                    <i class="fas fa-download mr-1"></i>Receipt
                                </button>
                                <?php endif; ?>
                                <button onclick="viewPaymentDetails(<?= $payment['id'] ?>)" 
                                        class="text-gym-gold hover:text-gym-gold-light text-sm py-1 sm:py-0">
                                    <i class="fas fa-eye mr-1"></i>Details
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details (expandable) -->
                    <div id="payment-details-<?= $payment['id'] ?>" class="hidden mt-4 pt-4 border-t border-gym-gray-light">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                            <div>
                                <h4 class="text-white font-medium mb-2 sm:mb-3 text-sm sm:text-base">Payment Information</h4>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Subtotal:</span>
                                        <span class="text-white">$<?= number_format($payment['amount'] + ($payment['discount_amount'] ?? 0), 2) ?></span>
                                    </div>
                                    <?php if (isset($payment['discount_amount']) && $payment['discount_amount'] > 0): ?>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Discount:</span>
                                        <span class="text-green-400">-$<?= number_format($payment['discount_amount'], 2) ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if (isset($payment['tax_amount']) && $payment['tax_amount'] > 0): ?>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Tax:</span>
                                        <span class="text-white">$<?= number_format($payment['tax_amount'], 2) ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="flex justify-between font-semibold">
                                        <span class="text-white">Total:</span>
                                        <span class="text-gym-gold">$<?= number_format($payment['amount'], 2) ?></span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-white font-medium mb-3">Subscription Period</h4>
                                <div class="space-y-2 text-sm">
                                    <?php if (isset($payment['subscription_start'])): ?>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Start Date:</span>
                                        <span class="text-white"><?= date('M d, Y', strtotime($payment['subscription_start'])) ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if (isset($payment['subscription_end'])): ?>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">End Date:</span>
                                        <span class="text-white"><?= date('M d, Y', strtotime($payment['subscription_end'])) ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if (isset($payment['plan_duration'])): ?>
                                    <div class="flex justify-between">
                                        <span class="text-gray-400">Duration:</span>
                                        <span class="text-white"><?= esc($payment['plan_duration']) ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if ($payment['status'] === 'failed' && isset($payment['failure_reason'])): ?>
                        <div class="mt-4 p-4 bg-red-600 bg-opacity-20 border border-red-600 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-400 mr-2"></i>
                                <span class="text-red-200 font-medium">Payment Failed</span>
                            </div>
                            <p class="text-red-200 text-sm mt-1"><?= esc($payment['failure_reason']) ?></p>
                            <div class="mt-3">
                                <a href="<?= base_url('/subscriptions/retry-payment/' . $payment['id']) ?>" 
                                   class="bg-red-600 hover:bg-red-500 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                                    <i class="fas fa-retry mr-2"></i>Retry Payment
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-12 text-center">
                <i class="fas fa-receipt text-6xl text-gray-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-white mb-2">No Payment History</h3>
                <p class="text-gray-400 mb-6">Your payment transactions will appear here once you make a subscription payment</p>
                <a href="<?= base_url('/subscriptions/plans') ?>" 
                   class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-3 rounded-md font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>Subscribe to a Plan
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (isset($pager) && $pager->getTotal() > $pager->getPerPage()): ?>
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
function viewPaymentDetails(paymentId) {
    const details = document.getElementById(`payment-details-${paymentId}`);
    if (details.classList.contains('hidden')) {
        details.classList.remove('hidden');
    } else {
        details.classList.add('hidden');
    }
}

function downloadReceipt(paymentId) {
    // Fetch payment details via AJAX
    fetch(`<?= base_url('/user/payments/receipt-data/') ?>${paymentId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            generatePDFReceipt(data.payment);
        } else {
            alert('Error: ' + (data.message || 'Failed to load payment data'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while loading payment data');
    });
}

function generatePDFReceipt(payment) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Header
    doc.setFillColor(212, 175, 55);
    doc.rect(0, 0, 210, 40, 'F');
    
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(24);
    doc.setFont(undefined, 'bold');
    doc.text("John's Gym", 105, 20, { align: 'center' });
    
    doc.setFontSize(14);
    doc.setFont(undefined, 'normal');
    doc.text('Payment Receipt', 105, 30, { align: 'center' });
    
    // Receipt Details
    doc.setTextColor(26, 26, 26);
    let yPos = 55;
    
    // Receipt Number
    doc.setFontSize(10);
    doc.setFont(undefined, 'bold');
    doc.text('Receipt #:', 20, yPos);
    doc.setFont(undefined, 'normal');
    doc.text(String(payment.id), 60, yPos);
    
    yPos += 10;
    doc.setFont(undefined, 'bold');
    doc.text('Date:', 20, yPos);
    doc.setFont(undefined, 'normal');
    doc.text(payment.payment_date, 60, yPos);
    
    yPos += 10;
    doc.setFont(undefined, 'bold');
    doc.text('Status:', 20, yPos);
    doc.setFont(undefined, 'normal');
    if (payment.status === 'completed') {
        doc.setTextColor(34, 197, 94);
    } else {
        doc.setTextColor(234, 179, 8);
    }
    doc.text(payment.status.toUpperCase(), 60, yPos);
    
    // Separator line
    yPos += 15;
    doc.setDrawColor(128, 128, 128);
    doc.line(20, yPos, 190, yPos);
    
    // Payment Information
    yPos += 15;
    doc.setTextColor(26, 26, 26);
    doc.setFontSize(12);
    doc.setFont(undefined, 'bold');
    doc.text('Payment Information', 20, yPos);
    
    yPos += 10;
    doc.setFontSize(10);
    doc.setFont(undefined, 'normal');
    
    if (payment.plan_name) {
        doc.setFont(undefined, 'bold');
        doc.text('Plan:', 20, yPos);
        doc.setFont(undefined, 'normal');
        doc.text(payment.plan_name, 60, yPos);
        yPos += 8;
    }
    
    doc.setFont(undefined, 'bold');
    doc.text('Payment Method:', 20, yPos);
    doc.setFont(undefined, 'normal');
    doc.text(payment.payment_method.toUpperCase(), 60, yPos);
    
    yPos += 8;
    if (payment.transaction_id) {
        doc.setFont(undefined, 'bold');
        doc.text('Transaction ID:', 20, yPos);
        doc.setFont(undefined, 'normal');
        doc.text(payment.transaction_id, 60, yPos);
        yPos += 8;
    }
    
    if (payment.reference_number) {
        doc.setFont(undefined, 'bold');
        doc.text('Reference #:', 20, yPos);
        doc.setFont(undefined, 'normal');
        doc.text(payment.reference_number, 60, yPos);
        yPos += 8;
    }
    
    // Separator line
    yPos += 10;
    doc.setDrawColor(128, 128, 128);
    doc.line(20, yPos, 190, yPos);
    
    // Amount
    yPos += 15;
    doc.setFontSize(14);
    doc.setFont(undefined, 'bold');
    doc.setTextColor(26, 26, 26);
    doc.text('Total Amount:', 20, yPos);
    doc.setTextColor(212, 175, 55);
    doc.setFontSize(18);
    doc.text('₱' + parseFloat(payment.amount).toFixed(2), 190, yPos, { align: 'right' });
    
    // Footer
    doc.setTextColor(128, 128, 128);
    doc.setFontSize(9);
    doc.setFont(undefined, 'normal');
    doc.text('Thank you for your payment!', 105, 270, { align: 'center' });
    doc.text('This is a computer-generated receipt.', 105, 277, { align: 'center' });
    
    // Save PDF
    doc.save(`receipt_${payment.id}.pdf`);
}
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<?= $this->endSection() ?>