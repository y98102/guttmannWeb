<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../php/open172db.php';


// 查询 instance 表的所有数据
function getInstanceData($pdo) {
    $sql = "SELECT * FROM instance_sty where uid = '{$_SESSION['username']}'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 插入新实例
function insertInstance($pdo) {
    try {
        $uid = $_SESSION['username'];
        $instanceNo = $_SESSION['username'] ."_" .date('YmdHis');
        $permissions = 3;
        $times = 10;
        
        $sql = "INSERT INTO instance_sty (uid, instanceNo, permissions, times) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$uid, $instanceNo, $permissions, $times]);
        
        return ['success' => true, 'instanceNo' => $instanceNo];
    } catch (PDOException $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// 更新实例
function updateInstance($pdo, $instanceNo, $permissions, $times) {
    try {
        $uid = $_SESSION['username'];
        
        $sql = "UPDATE instance_sty SET permissions = ?, times = times - ? WHERE instanceNo = ? AND uid = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$permissions, $times, $instanceNo, $uid]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => '更新成功'];
        } else {
            return ['success' => false, 'error' => '未找到匹配的记录或无更新'];
        }
    } catch (PDOException $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// 更新次数
function updateTimes($pdo, $instanceNo, $times) {
    try {
        $sql = "UPDATE instance_sty SET  times = times - ? WHERE instanceNo = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$times, $instanceNo]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => '更新成功'];
        } else {
            return ['success' => false, 'error' => '未找到匹配的记录或无更新'];
        }
    } catch (PDOException $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}
?>