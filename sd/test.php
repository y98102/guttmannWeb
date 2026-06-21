<?php

// 定义要读取的文件夹
$dir = "D:\AI\stable-diffusion-webui-master\models\Stable-diffusion";

// 打开文件夹
$handle = opendir($dir);

// 创建一个空数组来存储包含特定字符串的文件名
$files = array();

// 遍历文件夹中的文件
while (false !== ($file = readdir($handle))) {

  // 检查文件名是否包含特定字符串
  if ((strpos($file, "xl") !== false) || (strpos($file, "XL") !== false)){

    // 将文件名添加到数组中
    $files[] = $file;
  }
}

// 关闭文件夹
closedir($handle);

// 创建一个下拉框
echo "<select>";

// 遍历包含特定字符串的文件名
foreach ($files as $file) {

  // 输出一个选项
  echo "<option value=\"$file\">$file</option>";
}

// 关闭下拉框
echo "</select>";

?>
