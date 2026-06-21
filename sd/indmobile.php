<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Generator</title>
    <link rel="stylesheet" href="css.css">
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: #333;
        }

        /* Header Styles */
        header {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 1.5rem;
        }

        /* Form Styles */
        form {
            background-color: white;
            padding: 20px;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Image Container Styles */
        #imageContainer {
            margin-top: 20px;
            text-align: center;
        }

        /* Media Queries for Responsive Design */
        @media only screen and (max-width: 600px) {
            form {
                margin: 10px;
            }

            input[type="text"],
            input[type="number"],
            textarea,
            select {
                font-size: 0.9rem;
            }

            header {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <header>Image Generator (By DouDou's Owner)</header>

    <form id="parameterForm">
        <label for="prompt">Prompt:</label>
        <textarea id="prompt" name="prompt" class='pmt'>A beautiful Chinese girl, 15 years old, smiling facing the viewer, in a yellow skirt</textarea>

        <label for="negative_prompt">Negative Prompt:</label>
        <textarea id="negative_prompt"  name="negative_prompt" class='pmt'></textarea>

        <label for="sd_model_checkpoint">Large Model:</label>  
        <select id="sd_model_checkpoint" name="sd_model_checkpoint">
            <option value="dynavisionXLAllInOneStylized_releaseV0610Bakedvae.safetensors">3D Half-Comic Style</option>
            <option value="bluePencilXL_v401.safetensors">Pencil Drawing</option>           
        </select>    

        <label for="LoRA">LoRA Model:</label>  
        <input type="text" id="LoRA" name="LoRA" value="1410.safetensors">  

        <div id='secondDiv'>
            <label for="denoising_strength">Denoising Strength:</label>
            <input type="number" id="denoising_strength" name="denoising_strength" value="0" required>
        
            <label for="seed">Seed:</label>
            <input type="number" id="seed" name="seed" value="-1" required>
        </div>
                
        <button type="button" onclick="toggleSecondDiv()">Generate New Image</button>
    </form>

    <div id="imageContainer"></div>   

    <script>
        function toggleSecondDiv() {
            var secondDiv = document.getElementById('secondDiv');
            if (secondDiv.style.height === '10px') {
                secondDiv.style.height = 'auto'; // Show all content
            } else {
                secondDiv.style.height = '10px'; // Hide content
            }
        }
    </script>
</body>
</html>
