<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="mb-6">
            <a href="<?= base_url('/subscriptions/plans') ?>" 
               class="inline-flex items-center text-gym-gold hover:text-gym-gold-light transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Plans
            </a>
        </div>
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gym-gold mb-4">
                <i class="fas fa-credit-card mr-3"></i>
                Complete Your Subscription
            </h1>
            <p class="text-xl text-gray-300">
                You're one step away from joining John's Gym!
            </p>
        </div>
    </div>

    <?php if (isset($plan)): ?>
    <!-- Selected Plan Summary -->
    <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gym-gold bg-opacity-20 mr-4">
                    <i class="fas fa-star text-gym-gold text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-white"><?= esc($plan['name']) ?></h3>
                    <p class="text-gray-400"><?= esc($plan['description']) ?></p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold text-gym-gold">
                    ₱<?= number_format($plan['price'], 2) ?>
                </div>
                <p class="text-gray-400">per <?= esc($plan['duration_type'] ?? $plan['duration'] ?? 'month') ?></p>
            </div>
        </div>
        
        <!-- Plan Features -->
        <?php if (!empty($plan['features'])): ?>
        <div class="mt-6 pt-6 border-t border-gym-gray-light">
            <h4 class="text-white font-medium mb-3">What's included:</h4>
            <?php $features = is_string($plan['features']) ? json_decode($plan['features'], true) : $plan['features']; ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                <?php foreach ($features as $feature): ?>
                <div class="flex items-center text-gray-300">
                    <i class="fas fa-check text-gym-gold mr-2"></i>
                    <span><?= esc($feature) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Error Messages -->
    <?php if (session()->has('errors')): ?>
        <div class="bg-red-600 bg-opacity-20 border border-red-600 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-400 text-xl mr-3 mt-1"></i>
                <div>
                    <h4 class="text-white font-semibold mb-2">Please correct the following errors:</h4>
                    <ul class="text-red-200 text-sm space-y-1">
                        <?php foreach (session('errors') as $error): ?>
                            <li>• <?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->has('error')): ?>
        <div class="bg-red-600 bg-opacity-20 border border-red-600 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-400 text-xl mr-3 mt-1"></i>
                <div>
                    <p class="text-red-200"><?= esc(session('error')) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Subscription Form -->
    <form method="POST" action="<?= base_url('/subscriptions/process') ?>" enctype="multipart/form-data" class="space-y-6">
        <?= csrf_field() ?>
        <input type="hidden" name="plan_id" value="<?= esc($plan['id']) ?>">
        <input type="hidden" name="payment_method" value="gcash">
        
        <!-- GCash Payment Information -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h3 class="text-lg font-semibold text-white mb-6">
                <i class="fas fa-mobile-alt mr-2 text-gym-gold"></i>GCash Payment
            </h3>
            
            <!-- GCash Instructions -->
            <div class="bg-blue-600 bg-opacity-20 border border-blue-600 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-400 text-xl mr-3 mt-1"></i>
                    <div>
                        <h4 class="text-white font-semibold mb-2">Payment Instructions:</h4>
                        <ol class="text-blue-200 text-sm space-y-1 list-decimal list-inside">
                            <li>Send ₱<?= number_format($plan['price'], 2) ?> to GCash number: <strong class="text-white">0917-123-4567</strong></li>
                            <li>Use "<?= esc($plan['name']) ?> Subscription" as the message</li>
                            <li>Take a screenshot of your payment confirmation</li>
                            <li>Upload the screenshot and enter your reference number below</li>
                        </ol>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-white mb-2">GCash Reference Number *</label>
                    <input type="text" name="reference_number" 
                           placeholder="e.g. 1234567890123"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none"
                           required>
                    <p class="text-xs text-gray-400 mt-1">Found in your GCash transaction details</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-white mb-2">Your GCash Number</label>
                    <input type="text" name="sender_number" 
                           placeholder="09XX-XXX-XXXX"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none"
                           required>
                    <p class="text-xs text-gray-400 mt-1">The number you sent payment from</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-white mb-2">Proof of Payment *</label>
                    <div class="border-2 border-dashed border-gym-gray-light rounded-lg p-6 text-center">
                        <input type="file" name="payment_proof" id="payment_proof" accept="image/*" class="hidden" required>
                        <label for="payment_proof" class="cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gym-gold mb-2 block"></i>
                            <p class="text-white font-medium">Click to upload payment screenshot</p>
                            <p class="text-gray-400 text-sm mt-1">PNG, JPG up to 5MB</p>
                        </label>
                        <div id="file-preview" class="hidden mt-4">
                            <img id="preview-image" class="max-w-xs mx-auto rounded-lg" alt="Payment proof preview">
                            <p id="file-name" class="text-gym-gold mt-2"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- Subscription Options -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h3 class="text-lg font-semibold text-white mb-6">Subscription Options</h3>
            
            <div class="space-y-4">
                <div class="flex items-center">
                    <input type="checkbox" name="auto_renew" value="1" 
                           class="h-4 w-4 text-gym-gold bg-gym-black border-gym-gray-light rounded focus:ring-gym-gold focus:ring-2"
                           checked>
                    <label class="ml-3 text-white">
                        Auto-renew subscription
                        <span class="block text-sm text-gray-400">Automatically renew your subscription to avoid interruption</span>
                    </label>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" name="terms_accepted" value="1" 
                           class="h-4 w-4 text-gym-gold bg-gym-black border-gym-gray-light rounded focus:ring-gym-gold focus:ring-2"
                           required>
                    <label class="ml-3 text-white">
                        I agree to the <a href="#" class="text-gym-gold hover:text-gym-gold-light">Terms of Service</a> and <a href="#" class="text-gym-gold hover:text-gym-gold-light">Privacy Policy</a>
                    </label>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-gym-black rounded-lg p-6 shadow-lg border border-gym-gold">
            <h3 class="text-lg font-semibold text-white mb-4">Order Summary</h3>
            
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-gray-300">
                    <span><?= esc($plan['name']) ?> Plan</span>
                    <span>₱<?= number_format($plan['price'], 2) ?></span>
                </div>
                <div class="flex justify-between text-gray-300">
                    <span>Processing Fee</span>
                    <span>₱0.00</span>
                </div>
                <hr class="border-gym-gray-light">
                <div class="flex justify-between text-white font-semibold text-lg">
                    <span>Total</span>
                    <span class="text-gym-gold">₱<?= number_format($plan['price'], 2) ?></span>
                </div>
            </div>
            
            <p class="text-sm text-gray-400 mb-6">
                You will be charged ₱<?= number_format($plan['price'], 2) ?> today and then every <?= esc($plan['duration_type'] ?? $plan['duration'] ?? 'month') ?> thereafter.
            </p>
        </div>

        <!-- Form Actions -->
        <div class="flex flex-col sm:flex-row gap-4 justify-end">
            <a href="<?= base_url('/subscriptions/plans') ?>" 
               class="px-6 py-3 bg-gray-600 hover:bg-gray-500 text-white rounded-md font-medium transition-colors text-center">
                Cancel
            </a>
            <button type="submit" 
                    class="px-8 py-3 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-bold rounded-md transition-colors">
                <i class="fas fa-lock mr-2"></i>
                Complete Subscription
            </button>
        </div>
    </form>

    <?php else: ?>
    <!-- No Plan Selected -->
    <div class="bg-gym-gray rounded-lg p-12 text-center shadow-lg border border-gym-gray-light">
        <i class="fas fa-exclamation-triangle text-6xl text-yellow-500 mb-4"></i>
        <h3 class="text-xl font-semibold text-white mb-2">No Plan Selected</h3>
        <p class="text-gray-400 mb-6">Please select a subscription plan to continue</p>
        <a href="<?= base_url('/subscriptions/plans') ?>" 
           class="inline-flex items-center px-6 py-3 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-medium rounded-md transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Choose a Plan
        </a>
    </div>
    <?php endif; ?>
</div>

<script>
(function() {
    'use strict';
    
    function initializeFormHandlers() {
        try {
            // Format GCash number input
            const senderNumberInput = document.querySelector('input[name="sender_number"]');
            if (senderNumberInput) {
                senderNumberInput.addEventListener('input', function(e) {
                    try {
                        let value = e.target.value.replace(/\D/g, '');
                        if (value.length > 4 && value.length <= 7) {
                            value = value.substring(0, 4) + '-' + value.substring(4);
                        } else if (value.length > 7) {
                            value = value.substring(0, 4) + '-' + value.substring(4, 7) + '-' + value.substring(7, 11);
                        }
                        e.target.value = value;
                    } catch (error) {
                        console.error('Error formatting sender number:', error);
                    }
                });
            }

            // Allow only numbers in reference number
            const referenceNumberInput = document.querySelector('input[name="reference_number"]');
            if (referenceNumberInput) {
                referenceNumberInput.addEventListener('input', function(e) {
                    try {
                        e.target.value = e.target.value.replace(/[^0-9]/g, '');
                    } catch (error) {
                        console.error('Error formatting reference number:', error);
                    }
                });
            }

            // File upload preview
            const paymentProofInput = document.getElementById('payment_proof');
            if (paymentProofInput) {
                paymentProofInput.addEventListener('change', function(e) {
                    try {
                        const file = e.target.files[0];
                        if (file) {
                            const previewImage = document.getElementById('preview-image');
                            const fileName = document.getElementById('file-name');
                            const filePreview = document.getElementById('file-preview');
                            
                            if (previewImage && fileName && filePreview) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    try {
                                        previewImage.src = e.target.result;
                                        fileName.textContent = file.name;
                                        filePreview.classList.remove('hidden');
                                    } catch (error) {
                                        console.error('Error displaying file preview:', error);
                                    }
                                };
                                reader.readAsDataURL(file);
                            }
                        }
                    } catch (error) {
                        console.error('Error handling file upload:', error);
                    }
                });
            }

            // Form validation
            const form = document.querySelector('form[action*="subscriptions/process"]');
            if (form) {
                form.addEventListener('submit', function(e) {
                    try {
                        const referenceNumber = document.querySelector('input[name="reference_number"]');
                        const paymentProof = document.getElementById('payment_proof');
                        const termsAccepted = document.querySelector('input[name="terms_accepted"]');

                        // Validate reference number
                        if (referenceNumber && referenceNumber.value.length < 10) {
                            e.preventDefault();
                            alert('Please enter a valid GCash reference number (at least 10 digits)');
                            if (referenceNumber.focus) referenceNumber.focus();
                            return false;
                        }

                        // Validate payment proof
                        if (paymentProof && (!paymentProof.files || paymentProof.files.length === 0)) {
                            e.preventDefault();
                            alert('Please upload your payment proof screenshot');
                            if (paymentProof.focus) paymentProof.focus();
                            return false;
                        }

                        // Validate terms acceptance
                        if (termsAccepted && !termsAccepted.checked) {
                            e.preventDefault();
                            alert('Please accept the Terms of Service and Privacy Policy to continue');
                            if (termsAccepted.focus) termsAccepted.focus();
                            return false;
                        }
                    } catch (error) {
                        console.error('Error in form validation:', error);
                        return true; // Allow form submission if validation fails
                    }
                });
            }
        } catch (error) {
            console.error('Error initializing form handlers:', error);
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeFormHandlers);
    } else {
        initializeFormHandlers();
    }
})();
</script>
<?= $this->endSection() ?>