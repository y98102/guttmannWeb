<?

include '../../opendb.php';

$lnglat=$_POST['lnglat'];

$arr = explode(',',$lnglat);
//echo "东".$arr[0]."西".$arr[1]."南".$arr[2]."北".$arr[3];
//echo "select * from `map佛山基站20210614` where bdjd between ".$arr[1]." and ".$arr[0]." and bdwd between ".$arr[2]." and ".$arr[3]

$rs=mysql_query("select * from `map佛山基站20210614` where bdjd between ".$arr[1]." and ".$arr[0]." and bdwd between ".$arr[2]." and ".$arr[3],$link);


while ($rows = mysql_fetch_array($rs)) {
$bst = $bst.$rows[0]."|".$rows[3]."|".$rows[4]."|".$rows[1]."~";

 }
echo $bst;
/*(echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
$rs=mysql_query("select * from `map南海栅格时间人口` where id='NH0004' and time='".$time."'",$link);
$rows = mysql_fetch_row($rs);

echo $rows[0];
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;*/
?>
