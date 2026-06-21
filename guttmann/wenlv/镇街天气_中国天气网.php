<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    </head>
    <body>
         <div id="1dsource" class="echarts">
   
<?
$url = array("https://m.weathercn.com/zh/cn/xiqiao-town/82466/current-weather/82466?lang=zh-cn&partner=1000001071_hfaw",
"https://m.weathercn.com/zh/cn/lishui-town/77299/current-weather/77299?lang=zh-cn&partner=1000001071_hfaw",
"https://m.weathercn.com/zh/cn/dali-town/77557/current-weather/77557?lang=zh-cn&partner=1000001071_hfaw",
"https://m.weathercn.com/zh/cn/guicheng-subdistrict/2592098/current-weather/2592098?lang=zh-cn&partner=1000001071_hfaw",
"https://m.weathercn.com/zh/cn/danzao-town/77180/current-weather/77180?lang=zh-cn&partner=1000001071_hfaw",
"https://m.weathercn.com/zh/cn/shishan-town/2592099/current-weather/2592099?lang=zh-cn&partner=1000001071_hfaw",
"https://m.weathercn.com/zh/cn/jiujiang-town/58323/current-weather/58323?lang=zh-cn&partner=1000001071_hfaw"
            );
    $st="<title>";
    $ed="</title>";
    $cnt=6;
                 
for ($i=0; $i<6; $i++){            
$contents = file_get_contents($url[$i]);


$zhen=substr(cut($contents,$st,$ed ),0, $cnt);

echo $zhen."<br>";
}
             
function cut($file,$from,$end){
$message=explode($from,$file);
$message=explode($end,$message[1]);
return $message[0];
}     
        
             
     
        ?>
       </div>
    </body>