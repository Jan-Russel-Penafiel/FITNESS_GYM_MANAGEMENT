<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-clipboard-list mr-3"></i>
                    Subscription Plans
                </h1>
                <p class="mt-2 text-gray-300">Manage gym membership plans and pricing</p>
            </div>
            <a href="<?= base_url('/admin/plans/create') ?>" 
               class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-4 py-2 rounded-md font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Add New Plan
            </a>
        </div>
    </div>

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php if (isset($plans) && !empty($plans)): ?>
            <?php foreach ($plans as $plan): ?>
            <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light relative">
                <!-- Plan Header -->
                <div class="text-center mb-6">
                    <h3 class="text-xl font-bold text-white mb-2"><?= esc($plan['name']) ?></h3>
                    <div class="text-3xl font-bold text-gym-gold mb-2">
                        ₱<?= number_format($plan['price'], 2) ?>
                        <span class="text-sm text-gray-400">/ <?= $plan['duration_months'] == 1 ? 'month' : $plan['duration_months'] . ' months' ?></span>
                    </div>
                    <p class="text-gray-400 text-sm"><?= esc($plan['description']) ?></p>
                </div>

                <!-- Plan Features -->
                <div class="mb-6">
                    <h4 class="text-white font-medium mb-3">Features:</h4>
                    <?php if (!empty($plan['features'])): ?>
                        <?php $features = is_string($plan['features']) ? json_decode($plan['features'], true) : $plan['features']; ?>
                        <ul class="space-y-2">
                            <?php foreach ($features as $feature): ?>
                            <li class="flex items-center text-gray-300 text-sm">
                                <i class="fas fa-check text-gym-gold mr-2"></i>
                                <?= esc($feature) ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Plan Stats -->
                <div class="bg-gym-black rounded p-4 mb-4">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-gym-gold"><?= $plan['active_subscriptions'] ?? '0' ?></p>
                            <p class="text-xs text-gray-400">Active Members</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gym-gold">₱<?= number_format($plan['monthly_revenue'] ?? 0, 0) ?></p>
                            <p class="text-xs text-gray-400">Monthly Revenue</p>
                        </div>
                    </div>
                </div>

                <!-- Status Badge -->
                <div class="absolute top-4 right-4">
                    <?php $status = $plan['status'] ?? 'active'; ?>
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                        <?= $status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                        <?= ucfirst($status) ?>
                    </span>
                </div>

                <!-- Plan Actions -->
                <div class="flex justify-between items-center">
                    <div class="text-sm text-gray-400">
                        Created: <?= date('M d, Y', strtotime($plan['created_at'])) ?>
                    </div>
                    <div class="flex space-x-2">
                        <a href="<?= base_url('/admin/plans/edit/' . $plan['id']) ?>" 
                           class="text-blue-400 hover:text-blue-300 p-2">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php $status = $plan['status'] ?? 'active'; ?>
                        <button onclick="togglePlanStatus(<?= $plan['id'] ?>, '<?= $status ?>')" 
                                class="text-<?= $status === 'active' ? 'red' : 'green' ?>-400 hover:text-<?= $status === 'active' ? 'red' : 'green' ?>-300 p-2">
                            <i class="fas fa-<?= $status === 'active' ? 'ban' : 'check' ?>"></i>
                        </button>
                        <button onclick="confirmDelete(<?= $plan['id'] ?>, '<?= esc($plan['name']) ?>')" 
                                class="text-red-400 hover:text-red-300 p-2">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full">
                <div class="bg-gym-gray rounded-lg p-12 text-center border border-gym-gray-light">
                    <i class="fas fa-clipboard-list text-6xl text-gray-500 mb-4"></i>
                    <h3 class="text-xl font-semibold text-white mb-2">No Subscription Plans</h3>
                    <p class="text-gray-400 mb-6">Start by creating your first subscription plan</p>
                    <a href="<?= base_url('/admin/plans/create') ?>" 
                       class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-3 rounded-md font-medium transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create First Plan
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-gym-gray rounded-lg p-6 max-w-md mx-4">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-full bg-red-600 bg-opacity-20">
                <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-white">Delete Plan</h3>
                <p class="text-gray-400">This action cannot be undone</p>
            </div>
        </div>
        <p class="text-white mb-6">Are you sure you want to delete the <span id="planName" class="font-semibold text-gym-gold"></span> plan?</p>
        <div class="flex justify-end space-x-4">
            <button onclick="hideDeleteModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-500 text-white rounded-md transition-colors">
                Cancel
            </button>
            <a id="deleteLink" href="#" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white rounded-md transition-colors">
                Delete
            </a>
        </div>
    </div>
</div>

<script>
function confirmDelete(planId, planName) {
    document.getElementById('planName').textContent = planName;
    document.getElementById('deleteLink').href = '<?= base_url('/admin/plans/delete/') ?>' + planId;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function hideDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}

function togglePlanStatus(planId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    const action = newStatus === 'active' ? 'activate' : 'deactivate';
    
    if (confirm(`Are you sure you want to ${action} this plan?`)) {
        // Here you would make an AJAX call to update the plan status
        window.location.href = '<?= base_url('/admin/plans/toggle-status/') ?>' + planId;
    }
}
</script>
<?= $this->endSection() ?>