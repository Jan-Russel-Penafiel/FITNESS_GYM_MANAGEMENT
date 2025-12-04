<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gym-gold">
                    <i class="fas fa-chart-bar mr-3"></i>
                    Reports & Analytics
                </h1>
                <p class="mt-2 text-gray-300">Business insights and performance metrics</p>
            </div>
            <div class="flex space-x-3">
                <div class="relative">
                    <select id="reportType" class="bg-gym-black border border-gym-gray-light rounded-md px-3 py-2 text-white focus:border-gym-gold focus:outline-none">
                        <option value="revenue">Revenue Report</option>
                        <option value="members">Members Report</option>
                    </select>
                </div>
                <button onclick="exportReport('pdf')" class="bg-red-600 hover:bg-red-500 text-white px-4 py-2 rounded-md font-medium transition-colors">
                    <i class="fas fa-file-pdf mr-2"></i>Export PDF
                </button>
                <button onclick="exportReport('excel')" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-md font-medium transition-colors">
                    <i class="fas fa-file-excel mr-2"></i>Export Excel
                </button>
                <button onclick="exportReport('csv')" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-md font-medium transition-colors">
                    <i class="fas fa-file-csv mr-2"></i>Export CSV
                </button>
            </div>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="bg-gym-gray rounded-lg p-6 mb-8 shadow-lg border border-gym-gray-light">
        <form method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-white mb-2">Date Range</label>
                <div class="grid grid-cols-2 gap-4">
                    <input type="date" name="date_from" value="<?= esc($date_from ?? date('Y-m-01')) ?>" 
                           class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                    <input type="date" name="date_to" value="<?= esc($date_to ?? date('Y-m-d')) ?>" 
                           class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-white mb-2">Quick Select</label>
                <select name="period" onchange="setQuickPeriod(this.value)" class="px-4 py-2 bg-gym-black border border-gym-gray-light rounded-md text-white focus:border-gym-gold focus:outline-none">
                    <option value="">Custom Range</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="quarter">This Quarter</option>
                    <option value="year">This Year</option>
                </select>
            </div>
            <button type="submit" class="bg-gym-gold hover:bg-gym-gold-dark text-gym-black px-6 py-2 rounded-md font-medium transition-colors">
                <i class="fas fa-search mr-2"></i>Generate Report
            </button>
        </form>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-gym-gold bg-opacity-20">
                    <i class="fas fa-dollar-sign text-gym-gold text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Total Revenue</p>
                    <p class="text-2xl font-bold text-white">₱<?= number_format($total_revenue ?? 0, 2) ?></p>
                    <p class="text-sm <?= ($revenue_growth ?? 0) >= 0 ? 'text-green-400' : 'text-red-400' ?>">
                        <i class="fas fa-<?= ($revenue_growth ?? 0) >= 0 ? 'arrow-up' : 'arrow-down' ?> mr-1"></i>
                        <?= abs($revenue_growth ?? 0) ?>% vs last period
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-600 bg-opacity-20">
                    <i class="fas fa-users text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">New Members</p>
                    <p class="text-2xl font-bold text-white"><?= $new_members ?? 0 ?></p>
                    <p class="text-sm <?= ($member_growth ?? 0) >= 0 ? 'text-green-400' : 'text-red-400' ?>">
                        <i class="fas fa-<?= ($member_growth ?? 0) >= 0 ? 'arrow-up' : 'arrow-down' ?> mr-1"></i>
                        <?= abs($member_growth ?? 0) ?>% vs last period
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-600 bg-opacity-20">
                    <i class="fas fa-credit-card text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Active Subscriptions</p>
                    <p class="text-2xl font-bold text-white"><?= $active_subscriptions ?? 0 ?></p>
                    <p class="text-sm text-gray-400">
                        <?= number_format(($retention_rate ?? 0), 1) ?>% retention rate
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-600 bg-opacity-20">
                    <i class="fas fa-chart-line text-purple-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-400 text-sm">Avg Revenue/Member</p>
                    <p class="text-2xl font-bold text-white">₱<?= number_format($avg_revenue_per_member ?? 0, 2) ?></p>
                    <p class="text-sm <?= ($arpu_growth ?? 0) >= 0 ? 'text-green-400' : 'text-red-400' ?>">
                        <i class="fas fa-<?= ($arpu_growth ?? 0) >= 0 ? 'arrow-up' : 'arrow-down' ?> mr-1"></i>
                        <?= abs($arpu_growth ?? 0) ?>% vs last period
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Revenue Chart -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h3 class="text-lg font-semibold text-white mb-4">Revenue Trend</h3>
            <div class="h-80 flex items-center justify-center">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Member Growth Chart -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h3 class="text-lg font-semibold text-white mb-4">Member Growth</h3>
            <div class="h-80 flex items-center justify-center">
                <canvas id="memberChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Plan Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Plan Revenue Breakdown -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h3 class="text-lg font-semibold text-white mb-4">Revenue by Plan</h3>
            <?php if (isset($plan_revenue) && !empty($plan_revenue)): ?>
            <div class="space-y-4">
                <?php foreach ($plan_revenue as $plan): ?>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="h-4 w-4 rounded-full bg-gym-gold mr-3"></div>
                        <span class="text-white"><?= esc($plan['plan_name']) ?></span>
                    </div>
                    <div class="text-right">
                        <div class="text-gym-gold font-semibold">₱<?= number_format($plan['revenue'], 2) ?></div>
                        <div class="text-sm text-gray-400"><?= $plan['percentage'] ?>%</div>
                    </div>
                </div>
                <div class="w-full bg-gym-black rounded-full h-2">
                    <div class="bg-gym-gold h-2 rounded-full" style="width: <?= $plan['percentage'] ?>%"></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-8">
                <i class="fas fa-chart-pie text-4xl text-gray-500 mb-4"></i>
                <p class="text-gray-400">No plan revenue data available</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Payment Status -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h3 class="text-lg font-semibold text-white mb-4">Payment Status</h3>
            <div class="h-64 flex items-center justify-center">
                <canvas id="paymentStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Top Performing Plans -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <h3 class="text-lg font-semibold text-white mb-4">Top Performing Plans</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gym-gray-light">
                            <th class="text-left text-gray-400 pb-2">Plan</th>
                            <th class="text-right text-gray-400 pb-2">Members</th>
                            <th class="text-right text-gray-400 pb-2">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gym-gray-light">
                        <?php if (isset($top_plans) && !empty($top_plans)): ?>
                            <?php foreach ($top_plans as $plan): ?>
                            <tr>
                                <td class="py-3 text-white font-medium"><?= esc($plan['name']) ?></td>
                                <td class="py-3 text-right text-white"><?= $plan['member_count'] ?></td>
                                <td class="py-3 text-right text-gym-gold font-semibold">$<?= number_format($plan['revenue'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="py-8 text-center text-gray-400">No data available</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-gym-gray rounded-lg p-6 shadow-lg border border-gym-gray-light">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-white">Recent Transactions</h3>
                <a href="<?= base_url('/admin/payments') ?>" class="text-gym-gold hover:text-gym-gold-light text-sm">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-3">
                <?php if (isset($recent_transactions) && !empty($recent_transactions)): ?>
                    <?php foreach ($recent_transactions as $transaction): ?>
                    <div class="flex items-center justify-between p-3 bg-gym-black rounded-lg">
                        <div class="flex items-center">
                            <div class="h-8 w-8 rounded-full bg-gym-gold flex items-center justify-center">
                                <i class="fas fa-user text-gym-black text-xs"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-white text-sm font-medium"><?= esc($transaction['member_name']) ?></p>
                                <p class="text-gray-400 text-xs"><?= esc($transaction['plan_name']) ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-gym-gold font-semibold">₱<?= number_format($transaction['amount'], 2) ?></p>
                            <p class="text-gray-400 text-xs"><?= date('M d', strtotime($transaction['created_at'])) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-receipt text-4xl text-gray-500 mb-4"></i>
                        <p class="text-gray-400">No recent transactions</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Chart configurations
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            labels: {
                color: '#fff'
            }
        }
    },
    scales: {
        x: {
            ticks: {
                color: '#9ca3af'
            },
            grid: {
                color: '#374151'
            }
        },
        y: {
            ticks: {
                color: '#9ca3af'
            },
            grid: {
                color: '#374151'
            }
        }
    }
};

// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($revenue_chart_labels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']) ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?= json_encode($revenue_chart_data ?? [1200, 1900, 3000, 5000, 2000, 3000]) ?>,
            borderColor: '#d4af37',
            backgroundColor: 'rgba(212, 175, 55, 0.1)',
            tension: 0.4
        }]
    },
    options: chartOptions
});

// Member Growth Chart
const memberCtx = document.getElementById('memberChart').getContext('2d');
new Chart(memberCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($member_chart_labels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']) ?>,
        datasets: [{
            label: 'New Members',
            data: <?= json_encode($member_chart_data ?? [12, 19, 30, 50, 20, 30]) ?>,
            backgroundColor: '#3b82f6'
        }]
    },
    options: chartOptions
});

// Payment Status Chart
const paymentCtx = document.getElementById('paymentStatusChart').getContext('2d');
new Chart(paymentCtx, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'Pending', 'Failed'],
        datasets: [{
            data: <?= json_encode($payment_status_data ?? [85, 10, 5]) ?>,
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#fff'
                }
            }
        }
    }
});

// Utility functions
function setQuickPeriod(period) {
    const today = new Date();
    let startDate, endDate = today;

    switch(period) {
        case 'today':
            startDate = today;
            break;
        case 'week':
            startDate = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
            break;
        case 'month':
            startDate = new Date(today.getFullYear(), today.getMonth(), 1);
            break;
        case 'quarter':
            const quarter = Math.floor(today.getMonth() / 3);
            startDate = new Date(today.getFullYear(), quarter * 3, 1);
            break;
        case 'year':
            startDate = new Date(today.getFullYear(), 0, 1);
            break;
        default:
            return;
    }

    document.querySelector('input[name="date_from"]').value = startDate.toISOString().split('T')[0];
    document.querySelector('input[name="date_to"]').value = endDate.toISOString().split('T')[0];
}

function exportReport(format) {
    const reportType = document.getElementById('reportType').value;
    const params = new URLSearchParams(window.location.search);
    params.set('format', format);
    params.set('type', reportType);
    window.open('<?= base_url('/admin/reports/export') ?>?' + params.toString(), '_blank');
}
</script>
<?= $this->endSection() ?>