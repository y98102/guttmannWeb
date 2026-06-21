<?

include '../../opendb.php';
$bsn=$_POST['bsn'];
$nameAndId = explode('-',$bsn);

$bdjd=$_POST['bdjd'];
$bdwd=$_POST['bdwd'];



mysql_query("update `20200504JJ84toBd09` set bdjd='".$bdjd."', bdwd='".$bdwd."' where Name='".$nameAndId[0]."' and ptid='".$nameAndId[1]."'" ,$link); //


//echo $nameAndId[0].",".$nameAndId[1];
echo "update `20200504JJ84toBd09` set bdjd='".$bdjd."', bdwd='".$bdwd."' where Name='".$nameAndId[0]."' and ptid='".$nameAndId[1]."'" ;
//mysql_close;
?>
