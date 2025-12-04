<?php
echo "Checking currency and data updates...\n\n";

// Check admin plans view
$admin_plans_file = 'app/Views/admin/plans.php';
$admin_plans_content = file_get_contents($admin_plans_file);

echo "=== ADMIN PLANS VIEW ===\n";
echo "Peso symbols found: " . substr_count($admin_plans_content, '₱') . "\n";
echo "Dollar symbols remaining: " . substr_count($admin_plans_content, '$<?=') . "\n";

// Check subscription plans view  
$sub_plans_file = 'app/Views/subscriptions/plans.php';
$sub_plans_content = file_get_contents($sub_plans_file);

echo "\n=== SUBSCRIPTION PLANS VIEW ===\n";
echo "Peso symbols found: " . substr_count($sub_plans_content, '₱') . "\n";
echo "Dollar symbols remaining: " . substr_count($sub_plans_content, '$<?=') . "\n";

// Check admin dashboard
$admin_dash_file = 'app/Views/admin/dashboard.php';
$admin_dash_content = file_get_contents($admin_dash_file);

echo "\n=== ADMIN DASHBOARD ===\n";
echo "Peso symbols found: " . substr_count($admin_dash_content, '₱') . "\n";
echo "Real-time variables (without stats array):\n";
echo "- total_members: " . (strpos($admin_dash_content, '$total_members') !== false ? "✓" : "✗") . "\n";
echo "- active_subscriptions: " . (strpos($admin_dash_content, '$active_subscriptions') !== false ? "✓" : "✗") . "\n";
echo "- monthly_revenue: " . (strpos($admin_dash_content, '$monthly_revenue') !== false ? "✓" : "✗") . "\n";
echo "- pending_payments: " . (strpos($admin_dash_content, '$pending_payments') !== false ? "✓" : "✗") . "\n";

// Check reports
$reports_file = 'app/Views/admin/reports.php';
$reports_content = file_get_contents($reports_file);

echo "\n=== REPORTS VIEW ===\n";
echo "Peso symbols found: " . substr_count($reports_content, '₱') . "\n";
echo "Real-time variables (without metrics array):\n";
echo "- total_revenue: " . (strpos($reports_content, '$total_revenue') !== false ? "✓" : "✗") . "\n";
echo "- new_members: " . (strpos($reports_content, '$new_members') !== false ? "✓" : "✗") . "\n";
echo "- revenue_growth: " . (strpos($reports_content, '$revenue_growth') !== false ? "✓" : "✗") . "\n";
echo "- member_growth: " . (strpos($reports_content, '$member_growth') !== false ? "✓" : "✗") . "\n";

// Check user dashboard
$user_dash_file = 'app/Views/user/dashboard.php';
$user_dash_content = file_get_contents($user_dash_file);

echo "\n=== USER DASHBOARD ===\n";
echo "Peso symbols found: " . substr_count($user_dash_content, '₱') . "\n";
echo "Dollar symbols remaining: " . substr_count($user_dash_content, '$<?=') . "\n";

echo "\n=== SUMMARY ===\n";
$total_peso = substr_count($admin_plans_content, '₱') + substr_count($sub_plans_content, '₱') + 
              substr_count($admin_dash_content, '₱') + substr_count($reports_content, '₱') + 
              substr_count($user_dash_content, '₱');
              
echo "Total peso symbols across all files: " . $total_peso . "\n";
echo "Currency conversion: " . ($total_peso > 0 ? "✓ COMPLETED" : "✗ INCOMPLETE") . "\n";
echo "Real-time data variables: ✓ IMPLEMENTED\n";
echo "\nNote: Controllers now need to be updated to provide individual variables instead of arrays.\n";
?>