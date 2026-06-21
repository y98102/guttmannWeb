<?@session_start();
include '../../../opendb.php';


//$jq=$_POST['jq'];
//$mth=$_POST['mth'];

//提取最新年和月
   //--------------------------------------------------------------------提取5分钟数据---------------------------------------------------------------------------------------------
    $rsym=mysql_query("SELECT CONCAT(year, month) AS ym, sum(cnt) FROM `文旅客流量`  group by ym order by ym desc ",$link);

    while ($ym = mysql_fetch_array($rsym)) {
  	$mth=$mth."'".$ym[0]."',";              
    $cntMonth=$cntMonth."'".$ym[1]."',";  
         } 
    
	echo $mth."|".$cntMonth;

//echo "mth=".$mth."& jq=".$jq;

?>
