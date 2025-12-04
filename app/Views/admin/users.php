<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-users mr-3"></i>
                    Member Management
                </h1>
                <p class="mt-2 text-gray-300">Manage gym members, their profiles, and subscriptions</p>
            </div>
            <a href="<?= base_url('/admin/users/create') ?>" 
               class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-4 py-2 rounded-md font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Add New Member
            </a>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="bg-gym-gray rounded-lg p-6 mb-6 shadow-lg border border-gym-gray-light">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="<?= esc($search ?? '') ?>" 
                       placeholder="Search members by name or email..."
                       class="w-full px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white placeholder-gray-400 focus:border-gym-gold focus:outline-none">
            </div>
            <div>
                <select name="status" class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                    <option value="">All Status</option>
                    <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= ($status ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    <option value="suspended" <?= ($status ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                </select>
            </div>
            <button type="submit" class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-2 rounded-md font-medium transition-colors">
                <i class="fas fa-search mr-2"></i>Search
            </button>
        </form>
    </div>

    <!-- Members Table -->
    <div class="bg-gym-gray rounded-lg shadow-lg border border-gym-gray-light overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gym-gray-light">
                <thead class="bg-gym-black">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Member
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Contact
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Subscription
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Join Date
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-gym-gray divide-y divide-gym-gray-light">
                    <?php if (isset($users) && !empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-gym-gray-light">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-gym-gold flex items-center justify-center">
                                        <i class="fas fa-user text-gym-black"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">
                                            <?= esc($user['first_name'] . ' ' . $user['last_name']) ?>
                                        </div>
                                        <div class="text-sm text-gray-400">
                                            ID: <?= esc($user['id']) ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white"><?= esc($user['email']) ?></div>
                                <?php if (isset($user['phone'])): ?>
                                <div class="text-sm text-gray-400"><?= esc($user['phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if (isset($user['subscription_plan'])): ?>
                                <div class="text-sm text-white"><?= esc($user['subscription_plan']) ?></div>
                                <div class="text-sm text-gray-400">
                                    Expires: <?= date('M d, Y', strtotime($user['subscription_end_date'])) ?>
                                </div>
                                <?php else: ?>
                                <span class="text-sm text-gray-400">No active subscription</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    <?= ($user['status'] ?? 'active') === 'active' ? 'bg-green-100 text-green-800' : 
                                        (($user['status'] ?? 'active') === 'suspended' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') ?>">
                                    <?= ucfirst($user['status'] ?? 'active') ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                <?= date('M d, Y', strtotime($user['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="<?= base_url('/admin/users/view/' . $user['id']) ?>" 
                                       class="text-gym-gold hover:text-gym-gold-light">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('/admin/users/edit/' . $user['id']) ?>" 
                                       class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?= $user['id'] ?>, '<?= esc($user['first_name'] . ' ' . $user['last_name']) ?>')" 
                                            class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-gray-400">
                                    <i class="fas fa-users text-4xl mb-4"></i>
                                    <p class="text-lg">No members found</p>
                                    <p class="text-sm">Start by adding your first gym member</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if (isset($pager)): ?>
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

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-gym-gray rounded-lg p-6 max-w-md mx-4">
        <div class="flex items-center mb-4">
            <div class="p-3 rounded-full bg-red-600 bg-opacity-20">
                <i class="fas fa-exclamation-triangle text-red-400 text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-white">Delete Member</h3>
                <p class="text-gray-400">This action cannot be undone</p>
            </div>
        </div>
        <p class="text-white mb-6">Are you sure you want to delete <span id="memberName" class="font-semibold text-gym-gold"></span>?</p>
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
function confirmDelete(userId, userName) {
    document.getElementById('memberName').textContent = userName;
    document.getElementById('deleteLink').href = '<?= base_url('/admin/users/delete/') ?>' + userId;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function hideDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}
</script>
<?= $this->endSection() ?>