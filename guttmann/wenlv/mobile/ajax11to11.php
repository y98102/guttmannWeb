<?

include '../../opendb.php';
$type=$_POST['type'];
$time1=$_POST['time'];

$rq1=substr($time1,0,4).substr($time1,4,2).substr($time1,6,2);






if ($type=="rkl"){
    $rs=mysql_query("select area,getday,tim,45m+1hour+2hour+3hour from 文旅报数 where vday='".$rq1."' and  tim like '%24%' and area<>'梦里水乡' order by area, tim",$link);
	
}

if ($type=="ykl"){
    $rs=mysql_query("select * from 文旅小时报数 where vday='".$rq1."' and  area <> '梦里水乡' order by tim desc",$link);
}

while ($rows = mysql_fetch_array($rs)) {
          $data =  $data ."<tr><td>".$rows[0]."</td><td>".$rows[1]."</td><td>".$rows[2]."</td><td>".$rows[3]."</td></tr>";
} 
echo "<tr><td width=20%>景区</td><td width=20%>取数日</td><td width=20%>时段</td><td width=10%>客流数</td></tr>".$data;

/*
echo  "select * from 文旅报数 where vday='".$rq1."' and  tim like '%11%'";*/
?>
