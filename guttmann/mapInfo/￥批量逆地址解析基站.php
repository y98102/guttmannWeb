<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写

include '../opendb.php';

$selectSQl="select bsName,bdjd,bdwd from `tb33`";
//echo $selectSQl;
$rs=mysql_query($selectSQl,$link);




?>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<title>批量反地址解析+商圈</title>
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#l-map{height:300px;width:100%;}
		#r-result{width:100%; font-size:14px;line-height:20px;}
	</style>
 <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
</head>
<body>
	<div id="l-map"></div>
	<div id="r-result">
	<input type="text" id="addrs">
        <input type="text" id="addrs2">
		<div id="result"></div>
	</div>
</body>
</html>
<script type="text/javascript">
	// 百度地图API功能
	var map = new BMap.Map("l-map");
	map.centerAndZoom(new BMap.Point(113.0647542,23.0649616), 13);
	map.enableScrollWheelZoom(true);
	var index = 0;
	var myGeo = new BMap.Geocoder();
    
    var adds=new Array();
    <?
    $i=0;
    while ($rows = mysql_fetch_array($rs)) {?>
    adds[<?=$i?>] = new BMap.Point(<?=$rows[1]?>,<?=$rows[2]?>);   
                

		var marker = new BMap.Marker(adds[<?=$i?>]);
		map.addOverlay(marker);
		marker.setLabel(new BMap.Label("<?=$rows[0]?>",{offset:new BMap.Size(20,-10)}));
        myGeo.getLocation(adds[<?=$i?>], function(rs){
		var addComp = rs.addressComponents;
        document.getElementById('addrs').value = addComp.province + ", " + addComp.city + ", " + addComp.district + ", " + addComp.street + ", " + addComp.streetNumber;
        document.getElementById("result").innerHTML += "<?=$rows[0]?>" + "：" +  document.getElementById('addrs').value  + "<br/>";
		});        
                         
	
    
<?  
        
        $i=$i+1;}?>
    
   
	


	
	
</script>
