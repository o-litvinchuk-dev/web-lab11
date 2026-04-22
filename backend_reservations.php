<?php
require_once "db.php";

$capacity = isset($_GET['capacity']) ? (int)$_GET['capacity'] : 0;

$sql = "
    SELECT r.id, r.name, r.start, r.end, r.room_id, r.status, r.paid
    FROM reservations r
    INNER JOIN rooms rm ON r.room_id = rm.id
";

$params = [];

if ($capacity > 0) {
    $sql .= " WHERE rm.capacity = ?";
    $params[] = $capacity;
}

$sql .= " ORDER BY r.start";

$stmt = $db->prepare($sql);
$stmt->execute($params);

$events = [];

function eventColor($status) {
    switch ($status) {
        case "New":
            return "#f39c12";
        case "Confirmed":
            return "#2ecc71";
        case "Arrived":
            return "#3498db";
        case "CheckedOut":
            return "#7f8c8d";
        case "Expired":
            return "#e74c3c";
        default:
            return "#95a5a6";
    }
}

while ($row = $stmt->fetch()) {
    $events[] = [
        "id" => (string)$row["id"],
        "text" => $row["name"] . " (" . date("j/n/Y", strtotime($row["start"])) . " - " . date("j/n/Y", strtotime($row["end"])) . ")\n" . $row["status"],
        "start" => $row["start"],
        "end" => $row["end"],
        "resource" => (string)$row["room_id"],
        "barColor" => eventColor($row["status"]),
        "paid" => (int)$row["paid"],
        "status" => $row["status"],
        "name" => $row["name"]
    ];
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($events, JSON_UNESCAPED_UNICODE);