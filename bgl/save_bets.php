<?php
// save_bets.php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['bets']) || !is_array($data['bets'])) {
    echo json_encode(['error' => '参数格式错误']);
    exit;
}

$conn = new mysqli('localhost', 'root', 'Yy139231', 'bgl');
if ($conn->connect_error) {
    echo json_encode(['error' => '数据库连接失败']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO bglbets (game_id, table_number, usr_id, result, bet_item, bet_amount, win_amount) VALUES (?, ?, ?, ?, ?, ?, ?)");

foreach ($data['bets'] as $bet) {
    $game_id = strval($bet['game_id']);
    $table_number = strval($bet['table_number']);
    $usr_id = strval($bet['usr_id']);
    $result = strval($bet['result']);
    $bet_item = strval($bet['bet_item']);
    $bet_amount = strval($bet['bet_amount']);
    $win_amount = strval($bet['win_amount']);

    $stmt->bind_param("sssssss", $game_id, $table_number, $usr_id, $result, $bet_item, $bet_amount, $win_amount);
    $stmt->execute();
}

$stmt->close();
$conn->close();

echo json_encode(['message' => '投注记录已保存']);
?>
