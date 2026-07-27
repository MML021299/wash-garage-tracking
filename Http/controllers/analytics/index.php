<?php

use Core\App;
use Core\Database;

// Redirect non-admins
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] !== true) {
  header('Location: /transactions');
  exit();
}

$db = App::resolve(Database::class);

// Fetch total transactions count
$totalTransactions = $db->query('SELECT COUNT(*) as count FROM transactions')->find();

// Fetch total revenue
$totalRevenue = $db->query('SELECT COALESCE(SUM(amount), 0) as total FROM transactions')->find();

// Fetch completed transactions count
$completedTransactions = $db->query('SELECT COUNT(*) as count FROM transactions WHERE status = :status', ['status' => 'Completed'])->find();

// Fetch in-progress transactions count
$inProgressTransactions = $db->query('SELECT COUNT(*) as count FROM transactions WHERE status = :status', ['status' => 'In Progress'])->find();

// Fetch paid vs unpaid
$paidTransactions = $db->query('SELECT COUNT(*) as count FROM transactions WHERE paid = :paid', ['paid' => 'Yes'])->find();
$unpaidTransactions = $db->query('SELECT COUNT(*) as count FROM transactions WHERE paid = :paid', ['paid' => 'No'])->find();

// Fetch revenue by bay
$revenueByBay = $db->query('
    SELECT bay, COALESCE(SUM(amount), 0) as total_revenue, COUNT(*) as transaction_count
    FROM transactions
    GROUP BY bay
    ORDER BY bay
')->get();

// Fetch most popular services
$popularServices = $db->query('
    SELECT s.name as service_name, COUNT(t.id) as count, COALESCE(SUM(t.amount), 0) as total_revenue
    FROM transactions t
    JOIN services s ON t.service_id = s.id
    GROUP BY s.name
    ORDER BY count DESC
    LIMIT 5
')->get();

// Fetch paid revenue
$paidRevenue = $db->query('SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE paid = :paid', ['paid' => 'Yes'])->find();

// Fetch unpaid revenue
$unpaidRevenue = $db->query('SELECT COALESCE(SUM(amount), 0) as total FROM transactions WHERE paid = :paid', ['paid' => 'No'])->find();

// Fetch monthly revenue trend (last 12 months)
$monthlyRevenue = $db->query('
    SELECT 
        TO_CHAR(DATE_TRUNC(\'month\', date), \'YYYY-MM\') as month,
        COALESCE(SUM(amount), 0) as total_revenue,
        COUNT(*) as transaction_count
    FROM transactions
    WHERE date >= CURRENT_DATE - INTERVAL \'12 months\'
    GROUP BY DATE_TRUNC(\'month\', date)
    ORDER BY DATE_TRUNC(\'month\', date) DESC
')->get();

// Format monthly revenue for the chart
$monthlyLabels = [];
$monthlyData = [];
$monthlyCounts = [];

foreach (array_reverse($monthlyRevenue) as $row) {
  $dateObj = DateTime::createFromFormat('Y-m', $row['month']);
  $monthlyLabels[] = $dateObj ? $dateObj->format('M Y') : $row['month'];
  $monthlyData[] = floatval($row['total_revenue']);
  $monthlyCounts[] = intval($row['transaction_count']);
}

// Calculate additional stats
$total = $completedTransactions['count'] + $inProgressTransactions['count'];
$completionRate = $total > 0 ? ($completedTransactions['count'] / $total) * 100 : 0;
$avgRevenue = $totalTransactions['count'] > 0 ? $totalRevenue['total'] / $totalTransactions['count'] : 0;

view("user/analytics/index.view.php", [
  'heading' => 'Analytics Dashboard',
  'currentPage' => 'analytics',
  'stats' => [
    'total_transactions' => $totalTransactions['count'],
    'total_revenue' => $totalRevenue['total'],
    'completed' => $completedTransactions['count'],
    'in_progress' => $inProgressTransactions['count'],
    'paid' => $paidTransactions['count'],
    'unpaid' => $unpaidTransactions['count'],
    'completion_rate' => $completionRate,
    'avg_revenue' => $avgRevenue,
    'paid_revenue' => $paidRevenue['total'],
    'unpaid_revenue' => $unpaidRevenue['total'],
  ],
  'revenueByBay' => $revenueByBay,
  'popularServices' => $popularServices,
  'monthlyLabels' => $monthlyLabels,
  'monthlyData' => $monthlyData,
  'monthlyCounts' => $monthlyCounts,
]);