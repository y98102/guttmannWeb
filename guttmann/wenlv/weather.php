<!---------------------------- .BMap_cpyCtrl{display:none;}     .anchorBL {display: none;} 清除百度左下角图标和文字------------------------------->
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />


<?php


    $url = "https://restapi.amap.com/v3/weather/weatherInfo";
    $key = '5fcc669289ea6c6678fea195b6e8bc09';
    $data = array('key' => $key, "city" => 440605);
    
    $options = array(
        'http' => array(
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data),
        ),
    );
    
    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    
    if ($result === FALSE) { 
        die('Error fetching weather data');
    }
    
    $info = json_decode($result, true);
    
    print_r($info);
    
    $newInfo = $info['lives'][0];
    
    echo "你查询的当地天气信息如下：\n";
    echo "省市：".$newInfo['province'].$newInfo['city']."\n";
    echo "城市：".$newInfo['city']."\n";
    echo "编码：".$newInfo['adcode']."\n";
    echo "天气：".$newInfo['weather']."\n";
    echo "气温：".$newInfo['temperature'].'℃'."\n";
    echo "风向：".$newInfo['winddirection']."\n";
    echo "风力：".$newInfo['windpower']."\n";
    echo "湿度：".$newInfo['humidity']."\n";
    echo "报告时间：".$newInfo['reporttime']."\n";


?>

