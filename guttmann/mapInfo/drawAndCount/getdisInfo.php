<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写
@session_start();
include '../../opendb.php';
include '../../test/限制ip.php';
//$rs=mysql_query("select bsName,cntNo,bdjd,bdwd,qu,zhen from `baseStationNhPoint` where zhen like '%大沥%' or  zhen like '%桂城%' or zhen like '%罗村%' or zhen like '%里水%' ",$link);
$rs=mysql_query("select bsName,cntNo,bdjd,bdwd,qu,zhen from `baseStationNhPoint` where zhen like '%桂城%' or zhen like '%大沥%'  or zhen like '%里水%'",$link);
$rsCnt=mysql_num_rows($rs);

?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <script type="text/javascript" src="http://api.map.baidu.com/library/Heatmap/2.0/src/Heatmap_min.js"></script>
    <script type="text/javascript" src="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.js"></script>  
    <script type="text/javascript" src="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.js"></script>
    <title>站点融合热力图</title>
    <style type="text/css">
		ul,li{list-style: none;margin:0;padding:0;float:left;}
		html{height:100%}
		body{height:100%;margin:0px;padding:0px;font-family:"微软雅黑";}
        #container {margin-right: 300px;height: 100%;overflow: hidden;}
        #r-result{border-left:1px dotted #999;height:100%;width:295px;position:absolute;top:0px;right:0px;font-size:12px;overflow-y:scroll;}
    </style>	
</head>
<body onload="openHeatmap();">
	<div id="container"></div>
	<div id="r-result">
		<input type="button"  onclick="openHeatmap();" value="显示热力图"/><input type="button"  onclick="closeHeatmap();" value="关闭热力图"/>
        <input type="button"  onclick="showBs();" value="显示点"/><input type="button"  onclick="hideBs();" value="隐藏点"/>
        <input type="button"  value="画多边形" onclick="draw(BMAP_DRAWING_POLYGON)" />  
         <input type="button"  value="画矩形" onclick="draw(BMAP_DRAWING_RECTANGLE)" /> 
        <p id="test"></p>
	</div>
</body>
</html>
<script type="text/javascript">
    
    //-----------------------------------------------------------------------------------初始化地图----------------------------------------------------------------------
    
    var map = new BMap.Map("container",{enableMapClick: false});          // 创建地图实例，禁止百度自己的InfoWindow
    var point = new BMap.Point(113.1647542,23.0649616);
    map.centerAndZoom(point, 12);             // 初始化地图，设置中心点坐标和地图级别
    map.enableScrollWheelZoom(); // 允许滚轮缩放
    
    
     //----------------------------------------------------------根据数据库生成points数组，内含title、count、lng、lat属性----------------------------------------------------------------------
    var points=new Array();
     var Bpoints = [];  // 添加基站海量点数据
    <?
    $i=0;
    while ($rows = mysql_fetch_array($rs)) {?>
    points[<?=$i?>] ={ title: '<?=$rows[0]?>',count:'<?=$rows[1]?>',lng:'<?=$rows[2]?>',lat:'<?=$rows[3]?>',qu:'<?=$rows[4]?>',zhen:'<?=$rows[5]?>'};   
    Bpoints.push(new BMap.Point(<?=$rows[2].",".$rows[3]?>));           

<?   $i=$i+1;}?>
           
            var options = {
            size: BMAP_POINT_SIZE_BIG,
            shape:BMap_Symbol_SHAPE_RECTANGLE,
            color: '#FF6666',
            opacity:0,
           //'rgb(100, 0, 255)'
         
        }
        
        
	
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
		
    
        
        var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
           
           
        pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
         var infoWindow = new BMap.InfoWindow(" 小区名称：" + e.point.title  + "<br>行政区：" + e.point.qu  + "<br>小区：" + e.point.zhen  + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
        
        pointCollection.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
         
          });   
        
       
            map.addOverlay(pointCollection)
       
           
           
           //显示基站
           
           function hideBs(){
            map.addOverlay(pointCollection)
           }
       
           //隐藏基站
           
           function hideBs(){
            map.removeOverlay(pointCollection)
           }
          
           
           
           
    if(!isSupportCanvas()){alert('热力图目前只支持有canvas支持的浏览器,您所使用的浏览器不能使用热力图功能~')}
	//详细的参数,可以查看heatmap.js的文档 https://github.com/pa7/heatmap.js/blob/master/README.md
	//参数说明如下:
	/* visible 热力图是否显示,默认为true
     * opacity 热力的透明度,1-100
     * gradient  {JSON} 热力图的渐变区间 . gradient如下所示
     *	
		其中 key 表示插值的位置, 0~1. 
		    value 为颜色值. 
    
        {
			.2:'rgb(0, 255, 255)',
			.5:'rgb(0, 110, 255)',
			.8:'rgb(100, 0, 255)'
		} */
           heatmapOverlay = new BMapLib.HeatmapOverlay({"radius":80});//radius 热力图的每个点的半径大小
	       map.addOverlay(heatmapOverlay);
           heatmapOverlay.setDataSet({data:points,max:40000});
           
           heatmapOverlay.addEventListener("click",attribute);
           
	//是否显示热力图
    function openHeatmap(){
        heatmapOverlay.show();
    }
	function closeHeatmap(){
          heatmapOverlay.hide();
          
    }
           
           
           
           
   function attribute(e){
		var p = e.target;
		alert("marker的位置是" + p.getPosition().lng + "," + p.getPosition().lat);    
	}	 
	closeHeatmap();
           
           
           
           
           
   //-----------------------------------------------------------------------------------设置渐变点----------------------------------------------------------------------         
    function setGradient(){
     	var gradient = {};
     	var colors = document.querySelectorAll("input[type='color']");
     	colors = [].slice.call(colors,0);
     	colors.forEach(function(ele){
			gradient[ele.getAttribute("data-key")] = ele.value; 
     	});
        heatmapOverlay.setOptions({"gradient":gradient});
    }
    
     
    
	//--------------------------------------------------------------------------判断浏览区是否支持canvas-----------------------------------------------------------------
    function isSupportCanvas(){
        var elem = document.createElement('canvas');
        return !!(elem.getContext && elem.getContext('2d'));
    }
    
    
    //--------------------------多边形工具--------------------------
     var styleOptions = {  
        strokeColor:"green",    //边线颜色。  
       // fillColor:"green",      //填充颜色。当参数为空时，圆形将没有填充效果。  
        strokeWeight: 3,       //边线的宽度，以像素为单位。  
        strokeOpacity: 0.8,    //边线透明度，取值范围0 - 1。  
        fillOpacity: 0.6,      //填充的透明度，取值范围0 - 1。  
        strokeStyle: 'solid' //边线的样式，solid或dashed。  
    }  
      
    //实例化鼠标绘制工具  
    var drawingManager = new BMapLib.DrawingManager(map, {  
        isOpen: false, //是否开启绘制模式  
        //enableDrawingTool: true, //是否显示工具栏  
        drawingToolOptions: {  
            anchor: BMAP_ANCHOR_TOP_RIGHT, //位置  
            offset: new BMap.Size(5, 5), //偏离值  
        },  
        circleOptions: styleOptions, //圆的样式  
        polylineOptions: styleOptions, //线的样式  
        polygonOptions: styleOptions, //多边形的样式  
        rectangleOptions: styleOptions //矩形的样式  
    });    
      
     //添加鼠标绘制工具监听事件，用于获取绘制结果  
    drawingManager.addEventListener('overlaycomplete', overlaycomplete);  
      
    map.addEventListener("rightclick",function(e){  
        if(confirm(e.point.lng + "," + e.point.lat)){  
            $("shape").innerHTML=$("shape").innerHTML+" <br/>("+e.point.lng+","+e.point.lat+")";  
            }  
        });  
    function draw(type){  
        drawingManager.open();   
        drawingManager.setDrawingMode(type);  
    }     
          
    function clearAll() {  
        for(var i = 0; i < overlays.length; i++){  
            map.removeOverlay(overlays[i]);  
        }  
        overlays.length = 0     
    }  
    function getPoint(){  
        $("resultShape").innerHTML='';  
        for(var i = 0; i < overlays.length; i++){  
            var overlay=overlays[i].getPath();  
            $("resultShape").innerHTML=$("resultShape").innerHTML+overlay.length+'边形:<br/>';  
            for(var j = 0; j < overlay.length; j++){  
                var grid =overlay[j];  
                $("resultShape").innerHTML=$("resultShape").innerHTML+(j+1)+"个点:("+grid.lng+","+grid.lat+");<br/>";  
            }  
        }  
    }  
    function Editing(state){  
        for(var i = 0; i < overlays.length; i++){  
            state=='enable'?overlays[i].enableEditing():overlays[i].disableEditing();  
        }  
    }  
      
    function  showPolygon(btn){  
      var polygon = new BMap.Polygon([  
          new BMap.Point(113.941853,22.530777),  
          new BMap.Point(113.940487,22.527789),  
          new BMap.Point(113.94788,22.527597),  
          new BMap.Point(113.947925,22.530618)  
      ], styleOptions);  //创建多边形  
      map.addOverlay(polygon);   //增加多边形  
      // overlays.push(polygon); //是否把该图像加入到编辑和删除行列  
       btn.setAttribute('disabled','false');  
       showText();  
     }  

   
</script>