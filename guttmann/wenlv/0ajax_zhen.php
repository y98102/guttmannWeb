<?
include '../opendb.php';

$id=$_POST['id'];

$mn=$_POST['mn'];
if($mn==""){$mn="3";}

$type=$_POST['type'];
if($type==""){$type=0;}
if($mn==""){$mn="3";};

switch ($type)
{
//--------------------------------------------------------------------------------case0---------------------------------------------        
 case 0:
 
//echo "update `MDL` set 微信号='".$WxName."', 抽奖日期='".date("Y-m-d")."', 抽奖时间='".date("H-i-s")."' where id='".$zhizhen."'";
$myquery="select time,count from `map经促栅格时间人口` where id='".$id."' and time like '%20180".$mn."%'";
$rs=mysql_query($myquery,$link);
$countPp="";
$gettime="";
while ($rows = mysql_fetch_array($rs)) {
     if($gettime==""){$gettime=$rows[0];}
    else {$gettime=$gettime.",".$rows[0];}
    
    if($countPp==""){$countPp=$rows[1];}
    else {$countPp=$countPp.",".$rows[1];}
    
}

$getMaxMin="select max(count),min(count) from `map经促栅格时间人口` where id='".$id."'";
$MaxMin=mysql_fetch_row(mysql_query($getMaxMin,$link));
echo $gettime."-".$countPp."-".$MaxMin[0]."-".$MaxMin[1];
 break;

        
        
        
   
 case 1://--------------------------------------------------------------------------------case1---------------------------------------------     
        //-------------------------------------------------------------------------------男女比例---------------------------------------------     
   $myquery="SELECT `特征`,`市场商圈标签`,`人数` FROM `map经促画像` WHERE `id`='".$id."' and `归类`='性别' and `月`='".$mn."月'";
    $rs=mysql_query($myquery,$link); 
    while ($cntPeo = mysql_fetch_array($rs)) {
       $getpeo=$getpeo."|".$cntPeo[0]."-".$cntPeo[1]."-".$cntPeo[2];
        
    }
        
        echo $getpeo;
 break;
        
        
//--------------------------------------------------------------------------------case2---------------------------------------------           
 case 2:
 echo "i equals 2";
 break;
}

//echo " update `baseStation1` set bdjd='".$bdjd."' , bdwd='".$bdwd."' where bsName='".$bsn."'";
//mysql_close;
?>

