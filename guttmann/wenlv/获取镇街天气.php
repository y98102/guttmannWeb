<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    </head>
    <body>
         
   
<?
$url = array("https://www.tianqi.com/guangdong-xiqiaozhen/2845/",
       		 "https://www.tianqi.com/guangdong-shishanzhen/2846/",
            "https://www.tianqi.com/guangdong-lishuizhen/2847/",
             "https://www.tianqi.com/guangdong-jiujiangzhen/2848/",
             "https://www.tianqi.com/guangdong-guichengjiedao/2849/",
             "https://www.tianqi.com/guangdong-danzaozhen/2850/",
             "https://www.tianqi.com/guangdong-dalizhen/2851/"
            );
    $st="【南海";
    $ed="天气预报】";
    $cnt=6;
                 
for ($i=0; $i<7; $i++){            
$contents = file_get_contents($url[$i]);


$zhen=substr(cut($contents,$st,$ed ),0, $cnt);
$wd=cut($contents, '<p class="now"><b>', "</b>");
$tq=cut($contents, "<span><b>", "</b>");
echo $zhen.$tq.$wd."<br>";
}
             
function cut($file,$from,$end){
$message=explode($from,$file);
$message=explode($end,$message[1]);
return $message[0];
}     
        
             
     
        ?>
 
    </body>
 
            
   