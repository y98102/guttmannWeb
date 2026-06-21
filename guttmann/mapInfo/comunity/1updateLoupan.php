<?@session_start();
include '1auth2.php';
include '../../opendb.php';
$lpid=$_GET['lpid'];


//if($pq="南海"){$rs=mysql_query("select * from `mapLoupan`",$link);}
//else{
 $rs=mysql_query("select * from `mapLoupan` where id='".$lpid."'",$link);
  $rows = mysql_fetch_row($rs);
//}


//-------------------------------------------------------------提取数据库数据,并处理------------------------------------------------------
  
       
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
// if($rows[7]<>""){$color = "blue";}
           
    ?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
<style type="text/css">
body, html{width: 100%;height: 100%;overflow: hidden;margin:0;}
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
<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=472ef16d07e7b6c70b069ea3614318cd"></script>
<!--加载鼠标绘制工具-->
<script type="text/javascript" src="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.css" />
<!--加载检索信息窗口-->
<script type="text/javascript" src="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.css" />

<title>提交坐标</title>
</head>
<body onload="drawingManager.enableCalculate()">
    <div id="result">
        
        <?=$rows[1];?>
    <dl>
              
       
    	
  
                
                <dt>
       查找地标： </dt>
                <input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  />
                <input type="button" value="搜索" onclick="sousuo()" />
        
         
    	<dt>小区数据：</dt>
        <dd>
            <ul>
                <li>
                    
                    <form  id="form1" name="form1" action="0updateDb.php" method="post">
                    
                       
                       
<input type="hidden" id="lpid" name="lpid" value="<?=$_GET['lpid'];?>">
                        
归属区域： <select name="region" id="region">
    <option value="桂城街道">桂城</option>
    <option value="大沥镇">大沥</option>
	<option value="狮山镇">狮山</option>
	<option value="里水镇">里水</option>
	<option value="西樵镇">西樵</option>
	<option value="九江镇">九江</option>
	<option value="丹灶镇">丹灶</option>
  </select>

 归属网格： <select name="wg" id="wg">
    <option value="桂城">桂城</option>
    <option value="大沥">大沥</option>
	<option value="狮山">狮山</option>
    <option value="罗村1">罗村1</option>                    
    <option value="罗村2">罗村2</option>                    
    <option value="盐步">盐步</option>                    
    <option value="官窑">官窑</option>
    <option value="平洲">平洲</option>
    <option value="松岗">松岗</option>
    <option value="和顺">和顺</option>
    <option value="黄岐">黄岐</option>
    <option value="桂平">桂平</option>
    <option value="灯湖">灯湖</option>
    <option value="夏平">夏平</option>
    <option value="里水">里水</option>
	<option value="西樵">西樵</option>
	<option value="九江">九江</option>
	<option value="丹灶">丹灶</option>
  </select><br>
                        


                       
                        楼盘名称：<br><input id="premise" name="premise" type="text" style="width:200px; margin-right:10px;" value="<?=$rows[3]?>" /><br>
                        楼盘信息：<br><textarea id="lx" name="lx"  style="width:200px; margin-right:10px;" rows="9" ><?=str_replace("|","\n",$rows[4]);?></textarea><br>
                      
                     
                        状态：<br>
                           <select name="stat" id="stat">
    <option value="已覆盖">已覆盖</option>
    <option value="未覆盖">未覆盖</option>

                        </select>
 
                        <br>
                        
                        <script>
      //----------------------------------------设定镇区、网格和状态的option的默认选项--------------------------------------
  
    var str = "<?=$rows[1];?>"
	var obj = document.getElementById("region");
        
	for(i=0;i<obj.length;i++){
        if(obj[i].value==str){
			obj[i].selected = true;
	                         }
	}
        
    
     var satuation = "<?=$rows[2];?>"
	var relation = document.getElementById("stat");
        
	for(j=0;j<relation.length;j++){
        if(relation[j].value==satuation){
			relation[j].selected = true;
	                         }
	}                
                        
     var wg1= "<?=$rows[6];?>"
	var wg2 = document.getElementById("wg");
        
	for(k=0;k<wg2.length;k++){
        if(wg2[k].value==wg1){
			wg2[k].selected = true;
	                         }
	}               
       </script>
                        
                    坐标：（不用填写，只需在地图点击）<br>
		
                        <textarea id="poit1" name="poit1" style="width:200px;height:100px;margin-right:10px;resize:none;" readonly><?=str_replace("|","\n",$rows[5]);?></textarea ><br>
                     
                  
                    <input type="button" value="重新标记楼盘位置" onclick="clearAllthing()"/>
                        
                         
          
                
            <br>
             
 <input type="button" value="提交" onclick="submitForm()"/>
                        </form>
                </li>
            </ul>
        </dd>
    </dl>
</div>
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
		<div id="map" style="height:100%;-webkit-transition: all 0.5s ease-in-out;transition: all 0.5s ease-in-out;"></div>
	</div>
	
    
    
	<script type="text/javascript">
        
 
        
    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
	map.centerAndZoom(new BMap.Point(<?=$arr[0]?>), 17);
	map.enableScrollWheelZoom();
    var overlays = [];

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
        
         var overlaycomplete = function(e){
           
           
        overlays.push(e.overlay);
           
            if (e.drawingMode == BMAP_DRAWING_MARKER) {
           
                document.getElementById("poit1").value+= e.overlay.getPosition().lng + ',' + e.overlay.getPosition().lat;
            }
           
           
            if (e.drawingMode == BMAP_DRAWING_POLYLINE || e.drawingMode == BMAP_DRAWING_POLYGON || e.drawingMode == BMAP_DRAWING_RECTANGLE) {
             
          for(var j = 0; j < e.overlay.getPath().length; j++){
              document.getElementById("poit1").value+=e.overlay.getPath()[j].lng+","+e.overlay.getPath()[j].lat+"\n";
              }
            }
           //e.overlay.getPath()[0].lng+e.overlay.getPath()[0].lat
      
    };
    
        
     
        
        
    var styleOptions = {
        strokeColor:"red",    //边线颜色。
        fillColor:"red",      //填充颜色。当参数为空时，圆形将没有填充效果。
        strokeWeight: 3,       //边线的宽度，以像素为单位。
        strokeOpacity: 0.8,	   //边线透明度，取值范围0 - 1。
        fillOpacity: 0.6,      //填充的透明度，取值范围0 - 1。
        strokeStyle: 'solid' //边线的样式，solid或dashed。
    }
    //实例化鼠标绘制工具
    var drawingManager = new BMapLib.DrawingManager(map, {
        isOpen: false, //是否开启绘制模式
        enableDrawingTool: true, //是否显示工具栏
       
        drawingToolOptions: {
            anchor: BMAP_ANCHOR_TOP_RIGHT, //位置
            offset: new BMap.Size(5, 5), //偏离值
            scale: 0.8, //工具栏缩放比例
	     //工具栏显示数据
	     drawingModes:[
	         BMAP_DRAWING_MARKER,	
	         BMAP_DRAWING_POLYGON	
	     ]
        },
        circleOptions: styleOptions, //圆的样式
        polylineOptions: styleOptions, //线的样式
        polygonOptions: styleOptions, //多边形的样式
        rectangleOptions: styleOptions //矩形的样式
    });  
       
        //drawingManager.setDrawingMode(BMAP_DRAWING_POLYGON);
      
      
	 //添加鼠标绘制工具监听事件，用于获取绘制结果
    drawingManager.addEventListener('overlaycomplete', overlaycomplete);
        
        
        
    function clearAll() {
		for(var j = 0; j < overlays.length; j++){
            map.removeOverlay(overlays[j]);
        }
        overlays.length = 0   
    }
        
    
        function submitForm(){
            if(document.getElementById("premise").value==""){
                   alert("请输入名称");
                   document.getElementById("premise").focus()    
                                                        }
            else{document.getElementById('form1').submit();}
        
        }
 

     function clearAllthing(){
         
         map.removeOverlay(<?=$rows[0]?>)
         
         
        for(var i = 0; i < overlays.length; i++){
            map.removeOverlay(overlays[i]);
        }
        overlays.length = 0
        
        
          document.getElementById("poit1").value="";
         drawingManager.open();drawingManager.setDrawingMode(BMAP_DRAWING_POLYGON)
        }
        
        
         function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    drawingManager.close()
         }
      
      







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
    var infoWindow1 = new BMap.InfoWindow("<a href='0insertNewLoupan.php'>新增楼盘</a><br><a href='1updateLoupan.php?lpid=<?=$rows[0]?>'>调整楼盘数据</a><br><a href='0insertNewLoupan.php'>删除该楼盘数据</a>");                                                                                             
  map.openInfoWindow(infoWindow1,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });                                                                                                                                   

                                                                                                                                  
</script>        


   
</body>
</html>
