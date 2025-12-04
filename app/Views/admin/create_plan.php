<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="min-h-screen bg-gym-black py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white">Create Subscription Plan</h1>
                    <p class="mt-2 text-gray-400">Add a new membership plan to the system</p>
                </div>
                <a href="<?= base_url('admin/plans') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Plans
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

        <!-- Create Plan Form -->
        <div class="bg-gym-gray rounded-lg shadow-xl overflow-hidden">
            <form action="<?= base_url('admin/plans/store') ?>" method="POST" class="p-6 space-y-6">
                <?= csrf_field() ?>
                
                <!-- Plan Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-white mb-2">Plan Name</label>
                    <input type="text" id="name" name="name" 
                           value="<?= old('name') ?>"
                           class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                           required placeholder="e.g., Basic Membership, Premium Plan">
                </div>

                <!-- Plan Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-white mb-2">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                              placeholder="Describe what this plan includes..."><?= old('description') ?></textarea>
                </div>

                <!-- Price and Duration -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-medium text-white mb-2">Price ($)</label>
                        <input type="number" id="price" name="price" step="0.01" min="0"
                               value="<?= old('price') ?>"
                               class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                               required placeholder="29.99">
                    </div>
                    <div>
                        <label for="duration_months" class="block text-sm font-medium text-white mb-2">Duration (Months)</label>
                        <input type="number" id="duration_months" name="duration_months" min="1" max="120"
                               value="<?= old('duration_months') ?>"
                               class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                               required placeholder="1">
                        <p class="mt-1 text-sm text-gray-400">Enter duration in months (e.g., 1 for 1 month, 12 for 1 year)</p>
                    </div>
                </div>

                <!-- Plan Features -->
                <div>
                    <label for="features" class="block text-sm font-medium text-white mb-2">Features</label>
                    <textarea id="features" name="features" rows="6"
                              class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                              placeholder="Enter one feature per line:&#10;• Access to gym equipment&#10;• Group classes included&#10;• Personal trainer consultation&#10;• Locker room access"><?= old('features') ?></textarea>
                    <p class="mt-1 text-sm text-gray-400">Enter one feature per line. Use • or - for bullet points.</p>
                </div>

                <!-- Plan Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-white mb-2">Status</label>
                    <select id="status" name="status" 
                            class="w-full px-3 py-2 bg-gym-black border border-gym-gray-light rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-gym-gold" 
                            required>
                        <option value="active" <?= old('status') == 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= old('status') == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gym-gray-light">
                    <a href="<?= base_url('admin/plans') ?>" 
                       class="px-6 py-2 text-gray-400 hover:text-white transition-colors">Cancel</a>
                    <button type="submit" 
                            class="bg-gym-gold hover:bg-yellow-500 text-black px-6 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>