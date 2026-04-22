<?php
require_once '_db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    $data = $_POST;
}

$id = $data['id'] ?? '';
$name = $data['name'] ?? '';
$start = $data['start'] ?? '';
$end = $data['end'] ?? '';
$room = $data['room'] ?? ($data['room_id'] ?? '');
$status = $data['status'] ?? 'New';
$paid = $data['paid'] ?? 0;

$stmt = $db->prepare("UPDATE reservations 
SET name = :name, start = :start, end = :end, room_id = :room, status = :status, paid = :paid 
WHERE id = :id");

$stmt->bindParam(':id', $id);
$stmt->bindParam(':name', $name);
$stmt->bindParam(':start', $start);
$stmt->bindParam(':end', $end);
$stmt->bindParam(':room', $room);
$stmt->bindParam(':status', $status);
$stmt->bindParam(':paid', $paid);
$stmt->execute();

header('Content-Type: application/json');
echo json_encode(["result" => "OK"]);
