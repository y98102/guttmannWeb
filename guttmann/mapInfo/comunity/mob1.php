<?@session_start();

include '../../opendb.php';
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.158331";}
if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.05471";}
if($_GET['pq']<>""){$pq=$_GET['pq'];}else{$pq="灯湖";}
//if($pq="南海"){$rs=mysql_query("select * from `mapLoupan`",$link);}
//else{
 $rs=mysql_query("select * from `mapLoupan` where wg='".$pq."'",$link);
//}
?>

<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
        #allmap {height:85%;overflow: hidden;}
#result {border-left:1px dotted #999;height:15%;width:100%;position:absolute;top:85%;right:0px;font-size:5px;}
		dl,dt,dd,ul,li{
    margin:0;
    padding:0;
    list-style:none;
}
p{font-size:12px;}
dt{
    font-size:14px;
    font-family:"微软雅黑";
    font-weight:bold;
    border-bottom:1px dotted #000;
    padding:5px 0 5px 5px;
    margin:5px 0;
}
dd{
    padding:5px 0 0 5px;
}
li{
    line-height:28px;
}
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
	<title>南海家宽定位系统</title>
</head>
<body>
	<div id="allmap"></div>
	<div id="result">
       
        <dd>
            <ul>
                <li>
		搜索周边地标：<input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  value="南海大道"/>
       <input type="button" value="搜索" onclick="sousuo()" /><br>
                </li>
            
            </ul>
        </dd>
 
         <dd>
            <ul>
                <li>
                    <table border='0'><tr><td>
        
<a href='mob1.php?pq=大沥&jd=113.09039361918313&wd=23.23078147271529'>大沥网格</a></td><td>
<a href='mob1.php?pq=丹灶&jd=112.89801877599355&wd=23.09361884971542'>丹灶网格</a></td><td>
<a href='mob1.php?pq=灯湖&jd=113.15833159417812&wd=23.054714178158946'>灯湖网格</a></td><td>
                        <a href='mob1.php?pq=官窑&jd=113.08861599827696&wd=23.218614064428433'>官窑网格</a></td></tr><tr><td>
<a href='mob1.php?pq=桂城&jd=113.19374675612686&wd=23.037803393620052'>桂城网格</a></td><td>
<a href='mob1.php?pq=桂平&jd=113.17652687882702&wd=23.018908412206336'>桂平网格</a></td><td>
<a href='mob1.php?pq=和顺&jd=113.12596928840472&wd=23.293505459592776'>和顺网格</a></td><td>
<a href='mob1.php?pq=黄岐&jd=113.20912276444626&wd=23.123126961892034'>黄岐网格</a></td></tr><tr><td>
<a href='mob1.php?pq=九江&jd=113.02111285191162&wd=22.91939529614321'>九江网格</a></td><td>
<a href='mob1.php?pq=里水&jd=113.19326317864466&wd=23.22115480039343'>里水网格</a></td><td>
<a href='mob1.php?pq=罗村1&jd=113.03039360808728&wd=23.067925405684406'>罗村1网格</a></td><td>
<a href='mob1.php?pq=罗村2&jd=113.05715398236322&wd=23.06758705969933'>罗村2网格</a></td></tr><tr><td>
<a href='mob1.php?pq=平洲&jd=113.0872370423139&wd=23.239012906931535'>平洲网格</a></td><td>
<a href='mob1.php?pq=狮山&jd=113.01010882741568&wd=23.083502609186784'>狮山网格</a></td><td>
<a href='mob1.php?pq=松岗&jd=113.10719884048054&wd=23.148765676832245'>松岗网格</a></td><td>
<a href='mob1.php?pq=西樵&jd=112.98009951480539&wd=22.946985669487525'>西樵网格</a></td></tr><tr><td>
<a href='mob1.php?pq=夏平&jd=113.14099293207505&wd=23.12460257375215'>夏平网格</a></td><td>
<a href='mob1.php?pq=盐步&jd=113.10563729625329&wd=23.076703981212088'>盐步网格</a></td><td>
</tr>
                    </table>
                </li>
                
            </ul>
        </dd>
	</div>
</body>
</html>


<script type="text/javascript">
	// 百度地图API功能
	var map = new BMap.Map("allmap");
	map.centerAndZoom(new BMap.Point(<?=$jd.",".$wd?>), 15);
	map.enableScrollWheelZoom();


		var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
		
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "#ff0000",fillOpacity: 0.0, fillColor: "none"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
			}    
		             
		});  
		
		
		    
   //----------------------------------------------------------搜索功能---------------------------------------------------  
    function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    }

	//---------------------------------------------------------------------------------------------------------------------------------
    
    </script>




<?
//-------------------------------------------------------------提取数据库数据,并处理------------------------------------------------------
    while ($rows = mysql_fetch_array($rs)) {
       
       $arr = explode("|",$rows[5]);
       
    switch ($rows[2])
{
case "已覆盖":
  $color = "green";
  break;  
case "未覆盖":
  $color = "red";
  break;
      default:
       $color = "blue";
       break;
}
    if($rows[7]<>""){$color = "blue";}
           
    ?>


<script>
var <?=$rows[0]?>mk = new BMap.Marker(new BMap.Point(<?=$arr[0]?>));
    map.addOverlay(<?=$rows[0]?>mk);   
    
var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          
                                                                                                                                              
    <? for($i=0;$i<count($arr)-1;$i++){?>                                                                                                     
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'<?=$color?>', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'<?=$color?>'});                                     
                                                                                                                                              
   map.addOverlay(<?=$rows[0]?>);                                                                                                                        
                                                                                                                                              
var  <?=$rows[0]?>info='<?=$rows[1].$rows[3]."<br>".$rows[4]?>';
                                                                                                                                              
    <?=$rows[0]?>mk.addEventListener("click",attribute);

	function attribute(){
		var p =<?=$rows[0]?>mk.getPosition();  //获取marker的位置
    alert("楼盘：<?=$rows[1].$rows[3]?>\n<?=str_replace('<br>', '\n', $rows[4])?>");    
	}                                                                                                                                

    <?=$rows[0]?>.addEventListener('mouseout', function (e) {                                                                                             
           map.closeInfoWindow()                                                                                                              
  });                                                                                                                                         
</script>        
	<?
	}
	//---------------------------------------------------------------------------------------------------------------------------------
   
//while ($rows = mysql_fetch_array($rs)) {echo $rows[0].$rows[1].$rows[2].$rows[3].$rows[5];}
    
    ?>