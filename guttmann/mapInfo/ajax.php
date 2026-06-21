<?

include '../opendb.php';

$bdjd=$_POST['bdjd'];
$bdwd=$_POST['bdwd'];
$bsn=$_POST['bsn'];


//echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
mysql_query("update `baseStation` set bdjd='".$bdjd."', bdwd='".$bdwd."' where bsName='".$bsn."'",$link); //


echo $bsn.",".$bdjd.",".$bdwd;
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;
?>
