<?php
    echo "总参数数量: " . count($_POST) . "<br><br>";

    // 特别检查 image_paths
    if (isset($_POST['image_paths'])) {
        echo "image_paths 是数组，元素数: " . count($_POST['image_paths']) . "<br>";
        foreach ($_POST['image_paths'] as $i => $v) {
            echo "  [" . $i . "]: " . htmlspecialchars($v) . "<br>";
        }
        echo "<br>";
    }

    foreach ($_POST as $key => $value) {
        if ($key === 'image_paths') continue; // 已经处理过
        echo htmlspecialchars($key) . ": ";
        if (is_array($value)) {
            echo "(数组, " . count($value) . " 个元素)<br>";
            foreach ($value as $i => $v) {
                echo "  [" . $i . "]: " . htmlspecialchars($v) . "<br>";
            }
        } else {
            echo htmlspecialchars($value) . "<br>";
        }
    }
    ?>
