<?

include '../../opendb.php';
$bsn=trim($_POST['bsn']);//202203在bsn框中产生未知空格，此处去除
$bdjd=$_POST['bdjd'];
$bdwd=$_POST['bdwd'];



mysql_query("update `202202坐标转换` set bdjd='".$bdjd."', bdwd='".$bdwd."' where id='".$bsn."'" ,$link); //


//echo $nameAndId[0].",".$nameAndId[1];
echo "update `202202坐标转换` set bdjd='".$bdjd."', bdwd='".$bdwd."' where id='".$bsn."'" ;
//mysql_close;
?>
