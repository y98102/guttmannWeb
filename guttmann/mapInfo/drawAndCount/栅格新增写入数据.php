<?@session_start();

$poi=$_POST['poit'];
include '../../opendb.php';

$rs=mysql_query("select id from map南海栅格 order by id desc limit 0,1",$link);

$rows=mysql_fetch_row($rs);

$newId="NH".sprintf('%04s', substr($rows[0], -4)+1);

mysql_query("insert into map南海栅格 (id,city,qu,zhen,xiaoqu,lnglat,area,updateTime,updateMan) values ('".$newId."','".$_POST['city']."','".$_POST['qu']."','".$_POST['zhen']."','".$_POST['xiaoqu']."','".$poi."','".$_POST['area']."','".date("Y-m-d")."/".date("H-i-s")."','".$_SESSION['man']."')",$link);


$arr = explode("|",$poi);
$jwd = explode(",",$arr[0]);

?>


<script>

//alert("<=$arr[0]?>")
    
    window.location.href ="sgxzjg.php?jd=<?=$jwd[0]?>&wd=<?=$jwd[1]?>"
</script>


