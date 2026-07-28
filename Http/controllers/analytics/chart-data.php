<?php

use Core\App;
use Core\Database;

header('Content-Type: application/json');

// Redirect non-admins
if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] !== 1) {
  http_response_code(403);
  echo json_encode([
    'success' => false,
    'message' => 'Unauthorized access'
  ]);
  exit();
}

$db = App::resolve(Database::class);

try {
  $period = $_GET['period'] ?? 'daily';
  $date = $_GET['date'] ?? date('Y-m-d');

  $labels = [];
  $data = [];
  $counts = [];

  switch ($period) {
    case 'daily':
      // Get data for the selected date, grouped by hour
      $sql = '
                SELECT 
                    HOUR(time_in) as hour,
                    COALESCE(SUM(amount), 0) as total_revenue,
                    COUNT(*) as transaction_count
                FROM transactions
                WHERE date = :date
                GROUP BY HOUR(time_in)
                ORDER BY hour
            ';
      $results = $db->query($sql, ['date' => $date])->get();

      // Create full 24-hour array
      $hourlyData = array_fill(0, 24, ['total_revenue' => 0, 'transaction_count' => 0]);
      foreach ($results as $row) {
        $hour = intval($row['hour']);
        $hourlyData[$hour] = [
          'total_revenue' => floatval($row['total_revenue']),
          'transaction_count' => intval($row['transaction_count'])
        ];
      }

      for ($i = 0; $i < 24; $i++) {
        $labels[] = sprintf('%02d:00', $i);
        $data[] = $hourlyData[$i]['total_revenue'];
        $counts[] = $hourlyData[$i]['transaction_count'];
      }
      break;

    case 'weekly':
      // Get data for the current week (7 days)
      $sql = '
                SELECT 
                    date,
                    COALESCE(SUM(amount), 0) as total_revenue,
                    COUNT(*) as transaction_count
                FROM transactions
                WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY date
                ORDER BY date
            ';
      $results = $db->query($sql)->get();

      // Create full 7-day array
      $weeklyData = [];
      for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $weeklyData[$d] = ['total_revenue' => 0, 'transaction_count' => 0];
      }
      foreach ($results as $row) {
        $weeklyData[$row['date']] = [
          'total_revenue' => floatval($row['total_revenue']),
          'transaction_count' => intval($row['transaction_count'])
        ];
      }

      foreach ($weeklyData as $dateStr => $row) {
        $labels[] = date('D, M d', strtotime($dateStr));
        $data[] = $row['total_revenue'];
        $counts[] = $row['transaction_count'];
      }
      break;

    case 'monthly':
      // Get data for the current month
      $sql = '
                SELECT 
                    DAY(date) as day,
                    COALESCE(SUM(amount), 0) as total_revenue,
                    COUNT(*) as transaction_count
                FROM transactions
                WHERE MONTH(date) = MONTH(CURDATE())
                    AND YEAR(date) = YEAR(CURDATE())
                GROUP BY DAY(date)
                ORDER BY day
            ';
      $results = $db->query($sql)->get();

      // Get days in current month
      $daysInMonth = date('t');
      $monthlyData = array_fill(1, $daysInMonth, ['total_revenue' => 0, 'transaction_count' => 0]);
      foreach ($results as $row) {
        $day = intval($row['day']);
        $monthlyData[$day] = [
          'total_revenue' => floatval($row['total_revenue']),
          'transaction_count' => intval($row['transaction_count'])
        ];
      }

      for ($i = 1; $i <= $daysInMonth; $i++) {
        $labels[] = date('M d', strtotime(date('Y-m-') . $i));
        $data[] = $monthlyData[$i]['total_revenue'];
        $counts[] = $monthlyData[$i]['transaction_count'];
      }
      break;
  }

  echo json_encode([
    'success' => true,
    'labels' => $labels,
    'data' => $data,
    'counts' => $counts,
    'period' => $period,
    'date' => $date
  ]);
} catch (Exception $e) {
  http_response_code(400);
  echo json_encode([
    'success' => false,
    'message' => $e->getMessage()
  ]);
}