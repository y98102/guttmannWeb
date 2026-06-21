<?
$qddm=$_POST['dm'];
$poi=$_POST['poit'];

include '../opendb.php';


$rs=mysql_query("insert into toolwy values ('".$qddm."','".$poi."','".date("Y-m-d")."/".date("H-i-s")."','"."无"."')",$link);


?>


<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#allmap{height:90%;width:100%;}
		#r-result{width:100%; font-size:14px;}
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
	<title>确认位置</title>
</head>
<body>
	已录入<?=$qddm?>，位置<?=$lon?>,<?=$lat?>谢谢
    <a href="toolwy.php">返回</a>
    </body>
</html>