<?@session_start();

$qddm=$_POST['dm'];
$poi=$_POST['poit'];
//$poi=str_replace(";","|",$_POST['poit']);
//$poi=str_replace("\n","",$poi);
$stat=$_POST['relation'];
$info="楼盘类型：".$_POST['lx']."|楼盘结构：".$_POST['jg']."|覆盖户数：".$_POST['hs']."|覆盖栋数：".$_POST['ds'];

include '../../opendb.php';

$rs=mysql_query("select id from mapLoupan order by id desc limit 0,1",$link);

$rows=mysql_fetch_row($rs);

$newId="NH".sprintf('%04s', substr($rows[0], -4)+1);

mysql_query("insert into mapLoupan (id,region,status,premises,info,lnglat,wg,updateTime,updateMan) values ('".$newId."','".$_POST['region']."','".$stat."','".$qddm."','".$info."','".$poi."','".$_POST['wg']."','".date("Y-m-d")."/".date("H-i-s")."','".$_SESSION['man']."')",$link);


$arr=explode('|',$poi);
$jwd=explode(',',$arr[0]);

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
<script>window.location ="index2.php?pq=<?=$_POST['region']?>&jd=<?=$jwd[0]?>&wd=<?=$jwd[1]?>"</script>


    </body>
</html>