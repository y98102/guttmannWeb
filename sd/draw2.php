<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$url = "http://127.0.0.1:7860/sdapi/v1/txt2img";

$headers = [
  "Content-Type: application/json",
];

$data = [
  "denoising_strength" => $_POST["denoising_strength"],
  "prompt" => "((masterpiece,bestquality,4k,ultra detailed))" . $_POST["prompt"],
  "negative_prompt" => "lowers,low quality, bad quality" . $_POST["negative_prompt"],
  "seed" => $_POST["seed"],
  "batch_size" => $_POST["batch_size"],
  "n_iter" => $_POST["n_iter"],
  "steps" => $_POST["steps"],
  "cfg_scale" => $_POST["cfg_scale"],
  "width" => $_POST["width"],
  "height" => $_POST["height"],
  "restore_faces" => isset($_POST["restore_faces"]) ? "true" : "false",
  "tiling" => isset($_POST["tiling"]) ? "true" : "false",
  "override_settings" => [
    "sd_model_checkpoint" => $_POST["sd_model_checkpoint"],
  ],
  "script_args" => [
    0,
    true,
    true,
    "LoRA",
    $_POST["LoRA"],
    1,
    1,
  ],
  "sampler_index" => $_POST["sampler_index"],
];

$json_data = json_encode($data);

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($httpCode == 200) {
  $response_data = json_decode($response, true);

  $images_base64 = $response_data["images"] ?? [];

  foreach ($images_base64 as $i => $image_base64) {
    echo $image_base64 . '|';
  }

  echo '`' . $_POST["sd_model_checkpoint"];
} else {
  echo "Error: $httpCode, $response\n";
}

?>
