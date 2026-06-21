<?@session_start();

$poi=$_POST['poit'];
include '../../opendb.php';

$rs=mysql_query("select id from mapXiaoQu order by id desc limit 0,1",$link);

$rows=mysql_fetch_row($rs);

$newId="NH".sprintf('%04s', substr($rows[0], -4)+1);

mysql_query("insert into mapXiaoQu (id,city,qu,zhen,xiaoqu,lnglat,area,updateTime,updateMan) values ('".$newId."','".$_POST['city']."','".$_POST['qu']."','".$_POST['zhen']."','".$_POST['xiaoqu']."','".$poi."','".$_POST['area']."','".date("Y-m-d")."/".date("H-i-s")."','".$_SESSION['man']."')",$link);



?>


<script>window.location ="test_insertLp.php>"</script>


