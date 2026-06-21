<?php
session_start();

$host = "localhost";
$dbname = "bgl";
$user = "root";
$pass = "Yy139231";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
} catch (PDOException $e) {
    die("数据库连接失败: " . $e->getMessage());
}

// 获取表名和数据
$iq = $_POST['iq'];
$table = $_POST['table'];
$dataStr = $_POST['data'];
$values = explode('|', $dataStr);

if ($iq=="i") { //操作参数为i时，执行插入操作
    // 获取目标表的字段（去除自增主键列）
    $sql = "SHOW COLUMNS FROM `$table`";
    $stmt = $pdo->query($sql);
    $columns = [];
    foreach ($stmt as $row) {
        if (stripos($row['Extra'], 'auto_increment') === false) {
            $columns[] = $row['Field'];
        }
    }

    // 校验字段数是否匹配
    if (count($columns) !== count($values)) {
        die("字段数量不匹配（表字段:" . count($columns) . "，数据字段:" . count($values) . "）");
    }

    // 构造 SQL 插入语句
    $placeholders = implode(',', array_fill(0, count($columns), '?'));
    $fieldList = implode(',', $columns);
    $sql = "INSERT INTO `$table` ($fieldList) VALUES ($placeholders)";

    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute($values);

    echo $success ? "OK" : "FAIL";
}

else if ($iq=="out") {
    session_unset();
    session_destroy();
    echo "LOGOUT_OK";
}

else if ($iq == "q" && $table == "bglresults") {
    $sql = "SELECT left(result,1) FROM bglresults ORDER BY game_id DESC limit 400";  // 根据 game_id 顺序读取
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

    echo "bglresults".json_encode($groups, JSON_UNESCAPED_UNICODE);
        } 
else if ($iq == "q" && $table == "bglbets") {
    $sql = "SELECT 
                SUBSTRING(game_id,5,8)                
                ,result
                ,bet_amount
                ,bet_item
                ,win_amount
                ,Balance 
            FROM bglbets where usr_id = '".$_SESSION['id']."' ORDER BY game_id DESC";  // 根据 game_id 顺序读取
    $stmt = $pdo->query($sql);
    //$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);  // ✅ 返回每行是关联数组（列名 => 值）
    $rows = $stmt->fetchAll(PDO::FETCH_NUM);  // ✅ 每行是索引数组（仅值，无列名）
    echo "bglbets".json_encode($rows, JSON_UNESCAPED_UNICODE);  // ✅ 返回整表数据
    }    
else {
            echo "未知查询类型";
        }

        
?>
