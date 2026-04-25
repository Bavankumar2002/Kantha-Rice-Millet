<?php
require_once 'auth.php';

$range = $_GET['range'] ?? '6m';
$type  = $_GET['type']  ?? 'inquiries'; // 'inquiries' or 'views'

$table   = ($type === 'views') ? 'product_views' : 'contact_messages';
$dateCol = ($type === 'views') ? 'viewed_at' : 'created_at';

$labels = [];
$values = [];

// Prepare the statement once outside the loop for efficiency
$sql = "SELECT COUNT(*) FROM $table WHERE $dateCol BETWEEN ? AND ?";

switch ($range) {
    case '1d':
        for ($i = 23; $i >= 0; $i--) {
            $hour = date('H:00', strtotime("-$i hours"));
            $labels[] = $hour;
            $start = date('Y-m-d H:00:00', strtotime("-$i hours"));
            $end   = date('Y-m-d H:59:59', strtotime("-$i hours"));
            $stmt  = $conn->prepare($sql);
            $stmt->bind_param('ss', $start, $end);
            $stmt->execute();
            $values[] = (int)$stmt->get_result()->fetch_row()[0];
        }
        break;

    case '1m':
        for ($i = 29; $i >= 0; $i--) {
            $date = date('d M', strtotime("-$i days"));
            $labels[] = $date;
            $start = date('Y-m-d 00:00:00', strtotime("-$i days"));
            $end   = date('Y-m-d 23:59:59', strtotime("-$i days"));
            $stmt  = $conn->prepare($sql);
            $stmt->bind_param('ss', $start, $end);
            $stmt->execute();
            $values[] = (int)$stmt->get_result()->fetch_row()[0];
        }
        break;

    case '6m':
        for ($i = 5; $i >= 0; $i--) {
            $month = date('M Y', strtotime("-$i months"));
            $labels[] = $month;
            $start = date('Y-m-01 00:00:00', strtotime("-$i months"));
            $end   = date('Y-m-t 23:59:59', strtotime("-$i months"));
            $stmt  = $conn->prepare($sql);
            $stmt->bind_param('ss', $start, $end);
            $stmt->execute();
            $values[] = (int)$stmt->get_result()->fetch_row()[0];
        }
        break;

    case '1y':
        for ($i = 11; $i >= 0; $i--) {
            $month = date('M Y', strtotime("-$i months"));
            $labels[] = $month;
            $start = date('Y-m-01 00:00:00', strtotime("-$i months"));
            $end   = date('Y-m-t 23:59:59', strtotime("-$i months"));
            $stmt  = $conn->prepare($sql);
            $stmt->bind_param('ss', $start, $end);
            $stmt->execute();
            $values[] = (int)$stmt->get_result()->fetch_row()[0];
        }
        break;

    case 'all':
        $res = $conn->query("SELECT DATE_FORMAT($dateCol, '%b %Y') as m, COUNT(*) as c FROM $table GROUP BY m ORDER BY $dateCol ASC");
        while ($row = $res->fetch_assoc()) {
            $labels[] = $row['m'];
            $values[] = (int)$row['c'];
        }
        break;
}

header('Content-Type: application/json');
echo json_encode([
    'labels' => $labels,
    'data' => $values
]);
