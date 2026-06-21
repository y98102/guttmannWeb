<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    </head>
    <body>
       
   
<?
//----------------------------------------------获取天气---------------------------------
$url = "https://lishi.tianqi.com/nanhai/202206.html";
include '../jqurey/phpQuery-onefile.php'; 
phpQuery::newDocumentFile($url);         //抓取网址

             $arr=pq("ul.thrui> li");//pq类似于jquery的选择器$()，这里找到class为postTitle的元素
                // $var=explode("202",strval($arr[0]->html())); 
         		// echo $var[0];
        		foreach($arr as $div){
                    $arr1 = pq($div)->html();
                    
                    $arr1 = str_ireplace('<div class="th200">','|',$arr1);
                    $arr1 = str_ireplace('<div class="th140">',',',$arr1);
                    
                    $arr1 = str_ireplace(' 星',',星',$arr1);
                    $arr2 = explode("|",$arr1);
                    
                 for($ar=0;$ar<count($arr2);$ar++){ 
                    $arr3 = explode(",",$arr2[$ar]);
                    //$arr2 = str_ireplace("|",'',$arr1);
                    echo $arr3[0].$arr3[1].$arr3[2].$arr3[3]."<br>".$arr3[4]."<br>".$arr3[5]."<br>";
                }
                }
        
             	//echo strval($arr[0]->html());
                //echo pq("li > div")->html()."<br />"; //只拿取目标的innerHTML，相当于jquery的.html()
 
//---------------------------------------获取休假--------------------------------------------------    
        
    $date = date("Ymd",time());

$url = "http://api.goseek.cn/Tools/holiday?date=".$date;
echo $url;
$res = file_get_contents($url);    //json格式，前端需要直接提供

$res = json_decode($res,true);   //数组格式，方便后端判断
        
echo $res;
        
        ?>