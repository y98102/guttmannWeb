<html>
  <head>
    <meta charset="utf-8" />
<?php
$pythonScript = './gf/runpy.py';
$output = shell_exec("python $pythonScript");
echo $output;



?>
