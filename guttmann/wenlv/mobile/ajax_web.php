<?

include '../../open33db.php';
//--------------------------------------------------------------------提取5分钟数据---------------------------------------------------------------------------------------------
    $rs5m=mysql_query("select * from 5m10156 order by time desc limit 10",$link);

    while ($rows5m = mysql_fetch_array($rs5m)) {
       $tme=explode(" ",$rows5m[2]);	
   	   $x5m=$x5m.substr($tme[1],0,5).",";
       $cnt5m=$cnt5m.$rows5m[3].",";
       $last=$rows5m[3];
         } 
echo $x5m."|".$cnt5m."|".$last;
?>
