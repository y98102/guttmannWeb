<?



include '../../opendb.php';

$time=$_POST['time'];

//echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
$myquery="select id,count from `map南海栅格时间人口` where time='".$time."'";
$rs=mysql_query($myquery,$link);
$countPp="";
while ($rows = mysql_fetch_array($rs)) {
$countPp=$countPp."|".$rows[0].":".$rows[1];
}
echo $countPp;
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;
?>

