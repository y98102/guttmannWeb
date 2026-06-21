<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    </head>
    <body>
       
   
<?
             
             $url = array("http://forecast.weather.com.cn/town/weather1dn/101280803001.shtml",
       		 "http://forecast.weather.com.cn/town/weather1dn/101280803002.shtml",
             "http://forecast.weather.com.cn/town/weather1dn/101280803003.shtml",
             "http://forecast.weather.com.cn/town/weather1dn/101280803004.shtml",
             "http://forecast.weather.com.cn/town/weather1dn/101280803005.shtml",
             "http://forecast.weather.com.cn/town/weather1dn/101280803006.shtml",
             "http://forecast.weather.com.cn/town/weather1dn/101280803007.shtml",
            );
   			 $st='<title>【';
    			$ed="天气】";
   				 $cnt=6;
             
for ($i=0; $i<7; $i++){            
$contents = file_get_contents($url[$i]);


$zhen=substr(cut($contents,$st,$ed ),6, 6);
$dq=cut($contents, ' var forecast_default = {', '}');//当前
$wd=cut($dq, ',"temp":', ',"wind":');//温度
$tq=cut($dq, '"weather":"', '"');//温度    
//$tq=cut($contents, "<span><b>", "</b>");
echo $zhen.$tq.$wd."<br>";
}
             
function cut($file,$from,$end){
$message=explode($from,$file);
$message=explode($end,$message[1]);
return $message[0];
}      
             ?>