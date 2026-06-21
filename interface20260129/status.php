<?php
header("Content-Type: application/json; charset=utf-8");

$COMFY = "http://36.133.109.183:7722";
$prompt_id = $_GET["prompt_id"] ?? "";

/* ==============================
 * 1. 查询队列
 * ============================== */
$queueRes = @file_get_contents("$COMFY/queue");
$queueData = $queueRes ? json_decode($queueRes, true) : [];

$running = count($queueData["queue_running"] ?? []);
$pending = count($queueData["queue_pending"] ?? []);

/* ==============================
 * 2. 查询任务状态
 * ============================== */
$taskStatus = "waiting";
$taskResult = null;

if ($prompt_id) {
    $historyRes = @file_get_contents("$COMFY/history/$prompt_id");

    if ($historyRes === false) {
        // history 里还没有 → 排队 or 执行中
        $taskStatus = ($running > 0) ? "running" : "waiting";
    } else {
        $taskStatus = "done";
        $taskResult = json_decode($historyRes, true);
    }
}

/* ==============================
 * 3. 输出统一结果
 * ============================== */
echo json_encode([
    "status" => "ok",

    // 队列信息
    "queue" => [
        "running" => $running,
        "pending" => $pending,
        "total"   => $running + $pending
    ],

    // 当前任务
    "task" => [
        "prompt_id" => $prompt_id,
        "state"     => $taskStatus,
        "done"      => $taskStatus === "done",
        "result"    => $taskResult
    ]
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
