<?@session_start();
include '../../opendb.php';

if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}
if($_GET['pq']<>""){$pq=$_GET['pq'];}else{$pq="桂城街道";}
//if($pq="南海"){$rs=mysql_query("select * from `mapLoupan`",$link);}
//else{
   
    $rs=mysql_query("select * from `mapLoupan` where region='".$pq."' and status='已覆盖' LIMIT 1,50",$link);
//}
$jz=mysql_query("select id,cntNo,bdjd,bdwd from `baseStation201805` where zhen='桂城'",$link);
$rsCnt=mysql_num_rows($rs);


?>

<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
        #allmap {margin-right: 300px;height: 100%;overflow: hidden;}
#result {border-left:1px dotted #999;height:100%;width:295px;position:absolute;top:0px;right:0px;font-size:12px;overflow-y:scroll;}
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
	<title>南海定位系统</title>
</head>
<body>
	<div id="allmap"></div>
	<div id="result">
        
        <dt>搜索功能</dt>
        <dd>
            <ul>
                <li>
		搜索周边地标：<input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  value="南海大道"/>
       <input type="button" value="搜索" onclick="sousuo()" /><br>
                </li>
            
            </ul>
        </dd>
    <dt>数据操作</dt>
         <dd>
            <ul>
                <li>
                    <table border='0'><tr><td>
                        <a href='index.php?pq=桂城街道'>桂城</a></td><td>
                    <a href='index.php?pq=大沥镇&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='index.php?pq=狮山镇&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='index.php?pq=里水镇&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='index.php?pq=西樵镇&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='index.php?pq=九江镇&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='index.php?pq=丹灶镇&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
                        </table>
                    
                    <table border='0'><tr>
                        <td><a href='http://1.guttmann.sinaapp.com/mapInfo/comunity/0insertNewLoupan.php'>新增楼盘</a></td>
                        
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
    //  if($rows[7]<>""){$color = "blue";}
           
    ?>


<script>
  //----------------------------------------------------------根据数据库生成points数组，内含title、count、lng、lat属性----------------------------------------------------------------------
    var jzpoints=new Array();
     var Bpoints = [];  // 添加基站海量点数据
    <?
    $i=0;
    while ($jzrows = mysql_fetch_array($jz)) {?>
    jzpoints[<?=$i?>] ={ title: '<?=$jzrows[0]?>',count:'<?=$jzrows[1]?>',lng:'<?=$jzrows[2]?>',lat:'<?=$jzrows[3]?>'};   
    Bpoints.push(new BMap.Point(<?=$jzrows[2].",".$jzrows[3]?>));           

<?   $i=$i+1;}?> 
    
       var options = {
            size: BMAP_POINT_SIZE_NORMAL,
            shape: BMap_Symbol_SHAPE_BACKWARD_CLOSED_ARROW,
            color: '#FF6666',
            opacity:0,
           //'rgb(100, 0, 255)'
         
        }
        var pointCollection1 = new BMap.PointCollection(jzpoints, options);  // 初始化PointCollection
         map.addOverlay(pointCollection1)

    
        
     
var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          
                                                                                                                                              
    <? for($i=0;$i<count($arr)-1;$i++){?>                                                                                                     
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'<?=$color?>', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'<?=$color?>'});                                     
                                                                                                                                              
   map.addOverlay(<?=$rows[0]?>);                                                                                                                        
                                                                                                                                              
var  <?=$rows[0]?>info='<?=$rows[1].$rows[3]."<br>".str_replace("|","<br>",$rows[4])?>';
                                                                                                                                              
<?=$rows[0]?>.addEventListener('click', function(e){                                                                                                  
 var infoWindow = new BMap.InfoWindow(<?=$rows[0]?>info);                                                                                             
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });                                                                                                                                          
              <?=$rows[0]?>.addEventListener('rightclick', function(e){                                                                                                  
    var infoWindow1 = new BMap.InfoWindow("包含基站：<?=$i?>");                                                                                             
  map.openInfoWindow(infoWindow1,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });                                                                                                                                   

                                                                                                                                  
</script>        
	<?
	}
	//---------------------------------------------------------------------------------------------------------------------------------
   
//while ($rows = mysql_fetch_array($rs)) {echo $rows[0].$rows[1].$rows[2].$rows[3].$rows[5];}
    
    ?>