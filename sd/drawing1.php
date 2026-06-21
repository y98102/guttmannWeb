<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
    
// API endpoint
$url = "http://127.0.0.1:7860/sdapi/v1/txt2img";

// Request headers
$headers = [
    "Content-Type: application/json",
];

$data = [
    "denoising_strength" =>  $_POST["denoising_strength"],
    "prompt" => $_POST["prompt"],
    "negative_prompt" => $_POST["negative_prompt"],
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
        //"sd_model_checkpoint" => "sd_xl_base_1.0_0.9vae.safetensors [81c4daebb6]",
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

// Convert data to JSON
$json_data = json_encode($data);

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Execute cURL session and get the response
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Close cURL session
curl_close($ch);

// Check if the request was successful (status code 200)
if ($httpCode == 200) {
    // Parse the response JSON
    $response_data = json_decode($response, true);

    // Extract and decode the base64-encoded image
    $images_base64 = $response_data["images"] ?? [];

    // Create a directory for saving images
    $saveDirectory = "generated_images";


    foreach ($images_base64 as $i => $image_base64) {
        $imageData = base64_decode($image_base64);

        // Display base64 content with HTML line breaks
        //echo "Base64 Content for Image " . ($i + 1) . ": " . nl2br($image_base64) . "\n";

        // Display the image (HTML)
        echo "<img src='data:image/png;base64," . base64_encode($imageData) . "' alt='Generated Image " . ($i + 1) . "' />\n";

        // Save the image to the specified directory
        imagepng(imagecreatefromstring($imageData), "$saveDirectory/generated_image_" . ($i + 1) . ".png");
    }

    echo "Generated " . count($images_base64) . " image(s) successfully.\n";
} else {
    echo "Error: $httpCode, $response\n";
}
    

    /* 打印表单数据
    echo "Denoising Strength: $denoising_strength<br>";
    echo "Prompt: $prompt<br>";
    echo "Negative Prompt: $negative_prompt<br>";
    echo "Seed: $seed<br>";
    echo "Batch Size: $batch_size<br>";
    echo "Number of Iterations: $n_iter<br>";
    echo "Steps: $steps<br>";
    echo "CFG Scale: $cfg_scale<br>";
    echo "Width: $width<br>";
    echo "Height: $height<br>";
    echo "Restore Faces: $restore_faces<br>";
    echo "Tiling: $tiling<br>";
    echo "SD Model Checkpoint: $sd_model_checkpoint<br>";
    echo "LoRA: $LoRA<br>";
    echo "Sampler Index: $sampler_index<br>";
} else {
    echo "Invalid request method";
}*/


?>
