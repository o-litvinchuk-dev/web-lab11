<?php
require_once '_db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    $data = $_POST;
}

$name = $data['name'] ?? '';
$start = $data['start'] ?? '';
$end = $data['end'] ?? '';
$room = $data['room'] ?? ($data['room_id'] ?? '');

$stmt = $db->prepare("INSERT INTO reservations (name, start, end, room_id, status, paid)
VALUES (:name, :start, :end, :room, 'New', 0)");

$stmt->bindParam(':name', $name);
$stmt->bindParam(':start', $start);
$stmt->bindParam(':end', $end);
$stmt->bindParam(':room', $room);
$stmt->execute();

header('Content-Type: application/json');
echo json_encode([
    "result" => "OK",
    "id" => $db->lastInsertId()
]);
