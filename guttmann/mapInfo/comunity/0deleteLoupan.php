<?@session_start();
$lpid=$_GET['lpid'];


include '../../opendb.php';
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

<?
$rs=mysql_query("select id from mapLoupan order by id desc limit 0,1",$link);

$rows=mysql_fetch_row($rs);

$updateSql="update mapLoupan set status='已删除',updateTime='".date("Y-m-d")."/".date("H-i-s")."',updateMan='".$_SESSION['man']."' where id='".$_GET['lpid']."'";
// echo $updateSql;
mysql_query("$updateSql",$link);

//echo $_GET['region']."<br>".$_GET['jd']."<br>".$_GET['wd']

$rs=mysql_query("select * from mapLoupan where id='".$lpid."'",$link);

$rows=mysql_fetch_row($rs);

$arr=explode("|",$rows[5]);
$jwd=explode(',',$arr[0]);

?>

<script>window.location ="index.php?pq=<?=$rows[1]?>&jd=<?=$jwd[0]?>&wd=<?=$jwd[1]?>"</script>
</html>