<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="min-h-screen bg-gym-black py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">Edit User</h1>
                    <p class="mt-2 text-gray-400">Modify user information</p>
                </div>
                <a href="<?= base_url('admin/users') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Users
                </a>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-6 bg-red-600 text-white px-4 py-3 rounded-lg">
            <?= session()->getFlashdata('error') ?>
        </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
        <div class="mb-6 bg-red-600 text-white px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Edit User Form -->
        <div class="bg-gym-gray rounded-lg shadow-xl overflow-hidden">
            <form action="<?= base_url('admin/users/update/' . $user['id']) ?>" method="POST" class="p-6 space-y-6">
                <?= csrf_field() ?>
                
                <!-- Name Fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-white mb-2">First Name</label>
                        <input type="text" id="first_name" name="first_name" 
                               value="<?= old('first_name', $user['first_name']) ?>"
                               class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                               required>
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-white mb-2">Last Name</label>
                        <input type="text" id="last_name" name="last_name" 
                               value="<?= old('last_name', $user['last_name']) ?>"
                               class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                               required>
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-white mb-2">Email Address</label>
                    <input type="email" id="email" name="email" 
                           value="<?= old('email', $user['email']) ?>"
                           class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                           required>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-white mb-2">Password</label>
                    <input type="password" id="password" name="password" 
                           class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold">
                    <p class="mt-1 text-sm text-gray-400">Leave blank to keep current password</p>
                </div>

                <!-- Role -->
                <div>
                    <label for="role_id" class="block text-sm font-medium text-white mb-2">Role</label>
                    <select id="role_id" name="role_id" 
                            class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                            required>
                        <option value="">Select Role</option>
                        <option value="1" <?= old('role_id', $user['role_id']) == '1' ? 'selected' : '' ?>>Admin</option>
                        <option value="2" <?= old('role_id', $user['role_id']) == '2' ? 'selected' : '' ?>>Member</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gym-gray-light">
                    <a href="<?= base_url('admin/users') ?>" 
                       class="px-6 py-2 text-gray-400 hover:text-white transition-colors">Cancel</a>
                    <button type="submit" 
                            class="bg-gym-gold hover:bg-yellow-500 text-black px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i>Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>