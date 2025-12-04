<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="<?= base_url('/admin/subscriptions') ?>" 
           class="inline-flex items-center text-gym-gold hover:text-gym-gold-light transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Subscriptions
        </a>
    </div>

    <div class="bg-gym-gray rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gym-gold mb-6">
            <i class="fas fa-edit mr-2"></i>Edit Subscription
        </h2>

        <form method="POST" action="<?= base_url('/admin/subscriptions/update-status/' . $subscription['id']) ?>">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-white font-medium mb-2">Member</label>
                    <input type="text" 
                           value="<?= esc($subscription['first_name'] . ' ' . $subscription['last_name']) ?>"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-gray-400"
                           readonly>
                </div>

                <div>
                    <label class="block text-white font-medium mb-2">Email</label>
                    <input type="text" 
                           value="<?= esc($subscription['email']) ?>"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-gray-400"
                           readonly>
                </div>

                <div>
                    <label class="block text-white font-medium mb-2">Plan</label>
                    <input type="text" 
                           value="<?= esc($subscription['plan_name']) ?>"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-gray-400"
                           readonly>
                </div>

                <div>
                    <label class="block text-white font-medium mb-2">Status *</label>
                    <select name="status" 
                            class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none"
                            required>
                        <option value="active" <?= $subscription['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="pending" <?= $subscription['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="expired" <?= $subscription['status'] === 'expired' ? 'selected' : '' ?>>Expired</option>
                        <option value="cancelled" <?= $subscription['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-white font-medium mb-2">Start Date</label>
                    <input type="text" 
                           value="<?= esc($subscription['start_date']) ?>"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-gray-400"
                           readonly>
                </div>

                <div>
                    <label class="block text-white font-medium mb-2">End Date</label>
                    <input type="text" 
                           value="<?= esc($subscription['end_date']) ?>"
                           class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-gray-400"
                           readonly>
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <a href="<?= base_url('/admin/subscriptions') ?>" 
                   class="px-6 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-gym-gold hover:bg-gym-gold-dark text-gym-black font-medium rounded-md transition-colors">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
