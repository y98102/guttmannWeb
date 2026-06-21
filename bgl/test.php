<?php
// getGroups.php
$pdo = new PDO("mysql:host=localhost;dbname=bgl;charset=utf8mb4", "root", "Yy139231");
$sql = "SELECT left(result,1) FROM bglresults ORDER BY game_id ASC limit 400";  // 根据 game_id 顺序读取
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_COLUMN);

$groups = [];
$prev = null;
$currentGroup = [];

foreach ($rows as $r) {
    $r = trim($r);
    if ($r === $prev || $prev === null) {
        $currentGroup[] = $r;
    } else {
        $groups[] = $currentGroup;
        if (count($groups) >= 20) break;
        $currentGroup = [$r];
    }
    $prev = $r;
}
if (count($groups) < 20 && !empty($currentGroup)) {
    $groups[] = $currentGroup; // 加入最后一组
}

echo json_encode($groups, JSON_UNESCAPED_UNICODE);
?>