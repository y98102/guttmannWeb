<?
include '../../opendb.php';

$id=$_POST['id'];

//echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
$myquery="select time,count from `map南海栅格时间人口` where id='".$id."'";
$rs=mysql_query($myquery,$link);
$countPp="";
$gettime="";
while ($rows = mysql_fetch_array($rs)) {
     if($gettime==""){$gettime=$rows[0];}
    else {$gettime=$gettime.",".$rows[0];}
    
    if($countPp==""){$countPp=$rows[1];}
    else {$countPp=$countPp.",".$rows[1];}
    
}

$getMaxMin="select max(count),min(count) from `map南海栅格时间人口` where id='".$id."'";
$MaxMin=mysql_fetch_row(mysql_query($getMaxMin,$link));

echo $gettime."-".$countPp."-".$MaxMin[0]."-".$MaxMin[1];
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;
?>

