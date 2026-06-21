<html>
<head>
        
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
		<meta name="viewport" content="width=device-width,height=device-height,inital-scale=1.0,maximum-scale=1.0,user-scalable=no;">
		<meta name="apple-mobile-web-app-capable" content="yes">
		<meta name="apple-mobile-web-app-status-bar-style" content="black">
		<meta name="format-detection" content="telephone=no">
		
		</head>
		
		<body>
<?php
include '../../opendb.php';


// 处理表单提交

$type = $_POST['tp'];
           


    $data = $_POST['message']; // 获取前端传输的数据
    $lines = explode("\n", $data); // 按行拆分数据
    
    // 移除第一行数据
    array_shift($lines);
            
if ($type=="1"){    
    foreach ($lines as $line) {
        $fields = explode("\t", $line); // 按制表符拆分每行数据        
        // 从数组中获取每个字段的值
        $area = $fields[0];
        $vday = $fields[1];
        $getday = $fields[2];
        $tim = $fields[3];
        $a45m = $fields[4];
        $a1hour = $fields[5];
        $a2hour = $fields[6];
        $a3hour = $fields[7];
                
        
        //echo $name.$duration. $date.$value."<br>";
        //执行插入操作将记录保存到数据库表
        $sql = "INSERT INTO 文旅报数  VALUES ('".$area.$getday.$tim."','".$area."','".$vday."','".$getday."','".$tim."','".$a45m."','".$a1hour."','".$a2hour."','".$a3hour."')";
        
		mysql_query($sql,$link);        
		//echo $sql."<br>";			
       
    }// foreach ($lines as $line)
     }//  if ($type==""){
    
if ($type=="2"){
    foreach ($lines as $line) {
        $fields = explode("\t", $line); // 按制表符拆分每行数据        
        // 从数组中获取每个字段的值
        $area = $fields[0];
        $vday = $fields[1];
        $tim = ($fields[2]-1)."点到".($fields[2])."点";
        $cnt = $fields[3];

                
        
        //echo $name.$duration. $date.$value."<br>";
        //执行插入操作将记录保存到数据库表
        $sql = "INSERT INTO 文旅小时报数  VALUES ('".$area.$vday.$tim."','".$area."','".$vday."','".$tim."','".$cnt."')";
        
		mysql_query($sql,$link);
	} 
    
        }//  if ($type==""){
    echo "数据保存  <img src='http://guttmann-pic.stor.sinaapp.com/%E6%88%90%E5%8A%9F.png'>！";
        


    
?>
</body>
</html>