
<?

include '../../opendb.php';

$lnglat=$_POST['lnglat'];
$cellId=$_POST['cellId'];
$disNS=$_POST['disNS'];
$disEW=$_POST['disEW'];


$arr = explode('|',$lnglat);
//echo "东".$arr[0]."西".$arr[1]."南".$arr[2]."北".$arr[3];
//UPDATE Person SET Address = 'Zhongshan 23', City = 'Nanjing' WHERE LastName = 'Wilson'
//echo  $cellId.":select * from `baseStation栅格归属` where bdjd between ".$arr[1]." and ".$arr[0]." and bdwd between ".$arr[3]." and ".$arr[2]

$rs=mysql_query("select * from `baseStation栅格归属4平方` where bdjd between ".$arr[1]." and ".$arr[0]." and bdwd between ".$arr[3]." and ".$arr[2],$link);


while ($rows = mysql_fetch_array($rs)) {

$bst = $bst.$rows[0];

mysql_query("update`baseStation栅格归属4平方` set  cell='".$cellId."', disNS='".$disNS."', disEW='".$disEW."', lnglat='".$lnglat."' where bsid = '".$rows[0]."'",$link);    
    
}
echo $cellId.":".$bst;
/*(echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
$rs=mysql_query("select * from `map南海栅格时间人口` where id='NH0004' and time='".$time."'",$link);
$rows = mysql_fetch_row($rs);

echo $rows[0];
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;*/
?>


