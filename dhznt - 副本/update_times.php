<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../php/open172db.php';
include 'sqls.php';
header('Content-Type: application/json; charset=UTF-8');

if (isset($_POST['action']) && $_POST['action'] === 'updateTimes') {
    $instanceNo = $_POST['instanceNo'] ?? '';
    $times = $_POST['times'] ?? 1;
    
    $result = updateTimes($pdo, $instanceNo, $times);
    if ($result['success']) {
        echo json_encode(['status' => 'success', 'message' => $result['message']]);
    } else {
        echo json_encode(['status' => 'error', 'message' => $result['error']]);
    }
    exit;
}
?>