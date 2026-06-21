<?

include '../opendb.php';


$bsn=$_POST['bsn'];
$addrs=$_POST['addrs'];


//echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
mysql_query("update `baseStation` set addr='".$addrs."' where bsName='".$bsn."'",$link); //


echo $bsn.",".$addrs;
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;
?>
