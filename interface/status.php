<?php
header("Content-Type: application/json; charset=utf-8");

$COMFY = "http://36.133.109.183:7722";
// 接收外部传入的prompt_id（无参数则为空，正常逻辑）
$prompt_id = $_GET["prompt_id"] ?? "";

/* ==============================
 * 1. 查询队列（提取运行中任务ID+统计数量）
 * ============================== */
$queueRes = @file_get_contents("$COMFY/queue");
$queueData = $queueRes ? json_decode($queueRes, true) : [];

$running = count($queueData["queue_running"] ?? []);
$pending = count($queueData["queue_pending"] ?? []);
$running_task_id = null;
if (!empty($queueData["queue_running"][0])) {
    $running_task_id = $queueData["queue_running"][0][1] ?? null;
}

/* ==============================
 * 2. 初始化状态+精简进度数据（无步骤字段）
 * ============================== */
$taskStatus = "waiting";
$taskResult = null;
$progress_data = [
    "current_node" => null,
    "progress"     => 0
];

/* ==============================
 * 3. 全局进度查询（核心优化：兼容/progress接口空数据）
 * ============================== */
if ($running > 0) {
    $progressRes = @file_get_contents("{$COMFY}/progress");
    if ($progressRes) {
        $progressInfo = json_decode($progressRes, true);
        // 优化：即使接口返回空，也保留解析逻辑，无数据则维持默认值
        $progress_data["current_node"] = $progressInfo["current_node"] ?? null;
        // 兼容：进度值为0-1浮点型，无数据则维持0
        $progress_data["progress"] = isset($progressInfo["progress"]) ? (float)$progressInfo["progress"] * 100 : 0;
    }
    // 关键补充：只要队列显示运行中，强制将进度置为>0的最小有效值（区分纯等待状态）
    if ($progress_data["progress"] === 0) {
        $progress_data["progress"] = 0.1;
    }
}

/* ==============================
 * 4. 精准判定任务状态（保留原有核心逻辑）
 * ============================== */
if ($prompt_id) {
    $historyRes = @file_get_contents("$COMFY/history/$prompt_id");
    if ($historyRes !== false) {
        $taskResult = json_decode($historyRes, true);
        $is_task_done = !empty($taskResult);
        if ($is_task_done) {
            $taskStatus = "done";
            $progress_data["progress"] = 100;
        } else {
            $taskStatus = "running";
            $taskResult = null;
        }
    } else {
        $taskStatus = "waiting";
    }
} else {
    // 无参数时：根据队列运行状态直接判定，prompt_id保持空值（正常）
    $taskStatus = $running > 0 ? "running" : "waiting";
}

/* ==============================
 * 5. 输出结果（prompt_id空值为正常设计，running_task_id正常返回）
 * ============================== */
echo json_encode([
    "status" => "ok",
    "queue" => [
        "running" => $running,
        "pending" => $pending,
        "total"   => $running + $pending,
        "running_task_id" => $running_task_id // 核心：即使无参数，此ID仍正常返回
    ],
    "task" => [
        "prompt_id" => $prompt_id, // 无参数则为空，合理设计，无需修改
        "state"     => $taskStatus,
        "done"      => $taskStatus === "done",
        "result"    => $taskResult,
        "progress"  => $progress_data
    ]
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);