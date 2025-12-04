<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto py-4 px-4 sm:py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gym-gold">
            <i class="fas fa-user mr-2 sm:mr-3"></i>
            My Profile
        </h1>
        <p class="mt-1 sm:mt-2 text-sm sm:text-base text-gray-300">Manage your personal information and account settings</p>
    </div>

    <!-- Profile Form -->
    <div class="bg-gym-gray rounded-lg p-4 sm:p-6 shadow-lg border border-gym-gray-light">
        <form method="POST" action="<?= base_url('/user/profile/update') ?>" class="space-y-4 sm:space-y-6">
            <?= csrf_field() ?>
            
            <!-- Profile Picture Section -->
            <div class="text-center">
                <div class="h-24 w-24 sm:h-32 sm:w-32 rounded-full bg-gym-gold flex items-center justify-center mx-auto mb-3 sm:mb-4">
                    <i class="fas fa-user text-gym-black text-2xl sm:text-4xl"></i>
                </div>
                <button type="button" class="text-gym-gold hover:text-gym-gold-light text-sm">
                    <i class="fas fa-camera mr-2"></i>Change Photo
                </button>
            </div>

            <!-- Personal Information -->
            <div class="border-t border-gym-gray-light pt-4 sm:pt-6">
                <h3 class="text-base sm:text-lg font-semibold text-white mb-3 sm:mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-white mb-2">First Name *</label>
                        <input type="text" id="first_name" name="first_name" required
                               class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none text-base sm:text-sm"
                               value="<?= esc($user['first_name'] ?? session()->get('first_name')) ?>">
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-white mb-2">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" required
                               class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none text-base sm:text-sm"
                               value="<?= esc($user['last_name'] ?? session()->get('last_name')) ?>">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mt-4 sm:mt-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-white mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" required
                               class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none text-base sm:text-sm"
                               value="<?= esc($user['email'] ?? session()->get('email')) ?>">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-white mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none text-base sm:text-sm"
                               value="<?= esc($user['phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mt-4 sm:mt-6">
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-white mb-2">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth"
                               class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none text-base sm:text-sm"
                               value="<?= esc($user['date_of_birth'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="gender" class="block text-sm font-medium text-white mb-2">Gender</label>
                        <select id="gender" name="gender" class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none text-base sm:text-sm">
                            <option value="">Select Gender</option>
                            <option value="male" <?= ($user['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= ($user['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                            <option value="other" <?= ($user['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 sm:mt-6">
                    <label for="address" class="block text-sm font-medium text-white mb-2">Address</label>
                    <textarea id="address" name="address" rows="3"
                              class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none text-base sm:text-sm"><?= esc($user['address'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Emergency Contact -->
            <div class="border-t border-gym-gray-light pt-4 sm:pt-6">
                <h3 class="text-base sm:text-lg font-semibold text-white mb-3 sm:mb-4">Emergency Contact</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-white mb-2">Contact Name</label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name"
                               class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none text-base sm:text-sm"
                               value="<?= esc($user['emergency_contact_name'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-white mb-2">Contact Phone</label>
                        <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone"
                               class="w-full px-3 sm:px-4 py-3 sm:py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none text-base sm:text-sm"
                               value="<?= esc($user['emergency_contact_phone'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Account Security -->
            <div class="border-t border-gym-gray-light pt-6">
                <h3 class="text-lg font-semibold text-white mb-4">Change Password</h3>
                <div class="space-y-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-white mb-2">Current Password</label>
                        <input type="password" id="current_password" name="current_password"
                               class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-white mb-2">New Password</label>
                            <input type="password" id="new_password" name="new_password"
                                   class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
                        </div>
                        <div>
                            <label for="confirm_password" class="block text-sm font-medium text-white mb-2">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password"
                                   class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="border-t border-gym-gray-light pt-4 sm:pt-6">
                <h3 class="text-base sm:text-lg font-semibold text-white mb-3 sm:mb-4">Account Information</h3>
                <div class="bg-gym-black rounded-lg p-3 sm:p-4 space-y-2 sm:space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Member ID:</span>
                        <span class="text-white"><?= esc(session()->get('user_id')) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Member Since:</span>
                        <span class="text-white"><?= date('F j, Y', strtotime(session()->get('created_at'))) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Account Status:</span>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                            Active
                        </span>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 sm:gap-0 pt-4 sm:pt-6 border-t border-gym-gray-light">
                <button type="button" onclick="confirmDelete()" 
                        class="text-red-400 hover:text-red-300 text-sm py-2 sm:py-0">
                    <i class="fas fa-trash mr-2"></i>Delete Account
                </button>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 w-full sm:w-auto">
                    <a href="<?= base_url('/user/dashboard') ?>" 
                       class="w-full sm:w-auto text-center px-4 sm:px-6 py-3 sm:py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md transition-colors">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="w-full sm:w-auto px-4 sm:px-6 py-3 sm:py-2 bg-gym-gold hover:bg-gym-gold-dark text-gym-black rounded-md font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-gym-gray rounded-lg p-4 sm:p-6 max-w-md w-full">
        <div class="flex items-start sm:items-center mb-4">
            <div class="p-2 sm:p-3 rounded-full bg-red-600 bg-opacity-20 flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-red-400 text-lg sm:text-xl"></i>
            </div>
            <div class="ml-3 sm:ml-4">
                <h3 class="text-base sm:text-lg font-semibold text-white">Delete Account</h3>
                <p class="text-sm text-gray-400">This action cannot be undone</p>
            </div>
        </div>
        <p class="text-sm sm:text-base text-white mb-4 sm:mb-6">
            Are you sure you want to permanently delete your account? 
            This will remove all your data including subscription history.
        </p>
        <div class="flex flex-col sm:flex-row justify-end gap-3 sm:gap-4">
            <button onclick="hideDeleteModal()" class="w-full sm:w-auto px-4 py-3 sm:py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md transition-colors order-2 sm:order-1">
                Cancel
            </button>
            <a href="<?= base_url('/user/delete-account') ?>" class="w-full sm:w-auto text-center px-4 py-3 sm:py-2 bg-red-600 hover:bg-red-500 text-white rounded-md transition-colors order-1 sm:order-2">
                Delete Account
            </a>
        </div>
    </div>
</div>

<script>
function confirmDelete() {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function hideDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}

// Password strength indicator
document.getElementById('new_password')?.addEventListener('input', function() {
    const password = this.value;
    const strength = calculatePasswordStrength(password);
    // Add password strength indicator logic here
});

function calculatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    return strength;
}
</script>
<?= $this->endSection() ?>