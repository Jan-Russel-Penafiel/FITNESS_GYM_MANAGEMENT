<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center">
            <a href="<?= base_url('/admin/users') ?>" class="text-gym-gold hover:text-gym-gold-light mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-user-plus mr-3"></i>
                    Add New Member
                </h1>
                <p class="mt-2 text-gray-300">Create a new gym member account</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
        <form method="POST" action="<?= base_url('/admin/users/store') ?>" class="space-y-6">
            <?= csrf_field() ?>
            
            <!-- Personal Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="first_name" class="block text-sm font-medium text-white mb-2">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none"
                           value="<?= old('first_name') ?>">
                </div>
                <div>
                    <label for="last_name" class="block text-sm font-medium text-white mb-2">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none"
                           value="<?= old('last_name') ?>">
                </div>
            </div>

            <!-- Contact Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-white mb-2">Email Address *</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none"
                           value="<?= old('email') ?>">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-white mb-2">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none"
                           value="<?= old('phone') ?>">
                </div>
            </div>

            <!-- Account Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-sm font-medium text-white mb-2">Password *</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
                </div>
                <div>
                    <label for="password_confirm" class="block text-sm font-medium text-white mb-2">Confirm Password *</label>
                    <input type="password" id="password_confirm" name="password_confirm" required
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
                </div>
            </div>

            <!-- Additional Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="date_of_birth" class="block text-sm font-medium text-white mb-2">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none"
                           value="<?= old('date_of_birth') ?>">
                </div>
                <div>
                    <label for="gender" class="block text-sm font-medium text-white mb-2">Gender</label>
                    <select id="gender" name="gender" class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                        <option value="">Select Gender</option>
                        <option value="male" <?= old('gender') === 'male' ? 'selected' : '' ?>>Male</option>
                        <option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>Female</option>
                        <option value="other" <?= old('gender') === 'other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="block text-sm font-medium text-white mb-2">Address</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none"><?= old('address') ?></textarea>
            </div>

            <!-- Emergency Contact -->
            <div class="border-t border-gym-gray-light pt-6">
                <h3 class="text-lg font-semibold text-white mb-4">Emergency Contact</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="emergency_contact_name" class="block text-sm font-medium text-white mb-2">Contact Name</label>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name"
                               class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none"
                               value="<?= old('emergency_contact_name') ?>">
                    </div>
                    <div>
                        <label for="emergency_contact_phone" class="block text-sm font-medium text-white mb-2">Contact Phone</label>
                        <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone"
                               class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none"
                               value="<?= old('emergency_contact_phone') ?>">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gym-gray-light">
                <a href="<?= base_url('/admin/users') ?>" 
                   class="px-6 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-gym-gold hover:bg-gym-gold-dark text-gym-black rounded-md font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Create Member
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>