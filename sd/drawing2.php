<?php
// 获取POST请求中的数据
$denoising_strength = isset($_POST['denoising_strength']) ? $_POST['denoising_strength'] : '';
$prompt = isset($_POST['prompt']) ? $_POST['prompt'] : '';
$negative_prompt = isset($_POST['negative_prompt']) ? $_POST['negative_prompt'] : '';
$seed = isset($_POST['seed']) ? $_POST['seed'] : '';
$batch_size = isset($_POST['batch_size']) ? $_POST['batch_size'] : '';
$n_iter = isset($_POST['n_iter']) ? $_POST['n_iter'] : '';
$steps = isset($_POST['steps']) ? $_POST['steps'] : '';
$cfg_scale = isset($_POST['cfg_scale']) ? $_POST['cfg_scale'] : '';
$width = isset($_POST['width']) ? $_POST['width'] : '';
$height = isset($_POST['height']) ? $_POST['height'] : '';
$sampler_index = isset($_POST['sampler_index']) ? $_POST['sampler_index'] : '';
$sd_model_checkpoint = isset($_POST['sd_model_checkpoint']) ? $_POST['sd_model_checkpoint'] : '';
$LoRA = isset($_POST['LoRA']) ? $_POST['LoRA'] : '';
$restore_faces = isset($_POST['restore_faces']) ? $_POST['restore_faces'] : '';
$tiling = isset($_POST['tiling']) ? $_POST['tiling'] : '';

// 拼接返回的信息
$response = "Denoising Strength: $denoising_strength\n";
$response .= "Prompt: $prompt\n";
$response .= "Negative Prompt: $negative_prompt\n";
$response .= "Seed: $seed\n";
$response .= "Batch Size: $batch_size\n";
$response .= "Number of Iterations: $n_iter\n";
$response .= "Steps: $steps\n";
$response .= "CFG Scale: $cfg_scale\n";
$response .= "Width: $width\n";
$response .= "Height: $height\n";
$response .= "Sampler Index: $sampler_index\n";
$response .= "Checkpoint: $sd_model_checkpoint\n";
$response .= "LoRA: $LoRA\n";
$response .= "Restore Faces: $restore_faces\n";
$response .= "Tiling: $tiling\n";

// 将信息返回给客户端
echo $response;
?>
