<?

include '../../opendb.php';

$name=$_POST['name'];
$addr=$_POST['addr'];
$phoneNumber=$_POST['phoneNumber'];
$lat=$_POST['lat'];
$lng=$_POST['lng'];
$zhenqu=$_POST['zhenqu'];

//echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
mysql_query("insert into `baiduResult` (name,addr,phoneNumber,lat,lng,zhenqu) values ('".$name."','".$addr."','".$phoneNumber."','".$lat."','".$lng."','".$zhenqu."')",$link); //


//echo $bsn.",".$bdjd.",".$bdwd;
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
mysql_close;
?>