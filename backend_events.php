<?php
require_once '_db.php';

$start = $_POST['start'] ?? $_GET['start'] ?? '2000-01-01 00:00:00';
$end = $_POST['end'] ?? $_GET['end'] ?? '2100-01-01 00:00:00';

$stmt = $db->prepare("
    SELECT id, name, start, end, room_id, status, paid
    FROM reservations
    WHERE NOT (`end` <= :start OR `start` >= :end)
    ORDER BY start
");
$stmt->bindValue(':start', $start);
$stmt->bindValue(':end', $end);
$stmt->execute();

$result = $stmt->fetchAll();

class Event {}
$events = array();

foreach($result as $row) {
    $e = new Event();
    $e->id = $row['id'];
    $e->text = $row['name'];
    $e->start = $row['start'];
    $e->end = $row['end'];
    $e->resource = $row['room_id'];
    $e->bubbleHtml = "Reservation details: " . $e->text;
    $e->status = $row['status'];
    $e->paid = $row['paid'];
    $events[] = $e;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($events, JSON_UNESCAPED_UNICODE);