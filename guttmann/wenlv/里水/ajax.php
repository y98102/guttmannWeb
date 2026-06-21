<?

include '../../open33db.php';
$type=$_POST['type'];
$time1=$_POST['time'];
$time2=$_POST['time2'];
$rq1=substr($time1,0,4)."-".substr($time1,4,2)."-".substr($time1,6,2);
$rq2=substr($time2,0,4)."-".substr($time2,4,2)."-".substr($time2,6,2);

/*(echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
$rs=mysql_query("select * from `map南海栅格时间人口` where id='NH0004' and time='".$time."'",$link);
$rows = mysql_fetch_row($rs);

echo $rows[0];
//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;
*/


if ($type=="rkl"){
    $rs=mysql_query("select time, cnt from 1hcnt where areaid='10156'and date(time) between '".$rq1."' and '".$rq2."' and  hour(time) between '07' and '22'",$link);
	
}

if ($type=="ykl"){
    $rs=mysql_query("select time, sum(cnt) from 1dstay where areaid='10156'and date(time) between '".$rq1."' and '".$rq2."' and  stayTimeSpan between '0' and '4' group by time",$link);
	
}

while ($rows = mysql_fetch_array($rs)) {
      $data =  $data . $rows[0]."	".$rows[1]."<br>";
   	  
         } 
echo $data;
?>
