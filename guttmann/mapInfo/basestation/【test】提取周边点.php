<?@session_start();



if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}
if($_GET['pq']<>""){$pq=$_GET['pq'];}else{$pq="桂城街道";}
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
    	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    
<!--加载鼠标绘制工具-->
<script type="text/javascript" src="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.css" />
<!--加载检索信息窗口-->
<script type="text/javascript" src="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.css" />
    
<!--加载GeoUtils,用来判断点是否在面里面-->    
<script type="text/javascript" src="http://api.map.baidu.com/library/GeoUtils/1.2/src/GeoUtils_min.js"></script>  

<!--加载jquery-->    
<script src="/jqurey/jquery-2.1.1.min.js" type="text/javascript"></script>  
    
    
    
<title>基站搜索工具</title>
</head>
<body onload="drawingManager.enableCalculate()">

    
    <div id="result">
    <dl>
          <dt>
       查找地标： </dt>
       
                <input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  />
                <input type="button" value="搜索" onclick="sousuo()" />
        坐标：（不用填写，只需在地图点击）<br>
        
         <form  id="form1" name="form1" action="栅格新增写入数据.php" method="post">
                    <!--未知原因导致选镇区失败-->
                        区域：<br>
                    <input id="alllng" name="alllng" type="hidden" style="width:100px; margin-right:10px;"  />
					<input id="alllat" name="alllat" type="hidden" style="width:100px; margin-right:10px;"  />     
					
					东<input id="est" name="est" type="text" style="width:100px; margin-right:10px;"  />                    
					西<input id="wst" name="wst" type="text" style="width:100px; margin-right:10px;"  />     <br>                  
					南<input id="sth" name="sth" type="text" style="width:100px; margin-right:10px;"  />
             		北<input id="nth" name="nth" type="text" style="width:100px; margin-right:10px;"  />
             
                          <table border='0'><tr><td>
                        <a href='栅格新增工具.php?pq=桂城街道'>桂城</a></td><td>
                    <a href='栅格新增工具.php?pq=大沥镇&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='栅格新增工具.php?pq=狮山镇&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='栅格新增工具.php?pq=里水镇&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='栅格新增工具.php?pq=西樵镇&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='栅格新增工具.php?pq=九江镇&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='栅格新增工具.php?pq=丹灶镇&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
                        </table>
          	<dt>绘制功能</dt>
        <dd>
           
                    <label><input type="radio" name="drawmode" id="drawmode" onclick="drawingManager.close()"/>拖动模式</label>
                
                <li>
                    <label><input type="radio" name="drawmode" onclick="drawingManager.open();drawingManager.setDrawingMode(BMAP_DRAWING_POLYGON)"/>画多边形</label>
                </li>
 <textarea id="poit1" name="poit1" style="width:200px;height:100px;margin-right:10px;resize:none;" readonly></textarea ><br>
                         <input type='text' id="poit" name="poit" >
    	<dt>小区数据：</dt>
        <dd>
            <ul>
                <li>
                     <label><input type="radio" name="selectTu" id="wx" onclick="xuanTu('wx')"/>卫星图</label>                                                                        
 					 <label><input type="radio" name="selectTu" id="dt" onclick="xuanTu('dt')"/>地图</label>    
                  
                        <br>
                    
                     <input id="region" name="region" type="hidden" value="<?=$pq?>" style="width:200px; margin-right:10px;"  />
                        城市：<br><input id="city" name="city" value="佛山" type="text" style="width:200px; margin-right:10px;"  /><br>
                        行政区：<br><input id="qu" name="qu" value="南海"  type="text" style="width:200px; margin-right:10px;"  /><br>
                    	镇：<br><input id="zhen" name="zhen" value="<?=$pq?>" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区名称：<br><input id="xiaoqu" name="xiaoqu" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区面积：<br><input id="area" name="area" type="text" style="width:200px; margin-right:10px;"  /><br>
                    
                    	

                    
                    
                    <input type="button" value="提交" onclick="submitForm()"/>
                    <input type="button" value="清除所有覆盖物" onclick="clearAllthing()"/>
                     <!-- <input type="button" value="获取绘制的覆盖物个数" onclick="alert(overlays.length)"/>-->
                       
                </li>
            </ul>
        </dd>
              </form>
    </dl>
</div>
    
    
    <div id="rss1" style="visibility:hidden;overflow:hidden;zoom:1;position:absolute;z-index:10;left:10%;top:10%;width:50%;height:80%;background-color:white;">r</div>
    
    
    
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
		<div id="map" style="height:100%;-webkit-transition: all 0.5s ease-in-out;transition: all 0.5s ease-in-out;"></div>
	</div>
	
    
    
	<script type="text/javascript">

    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
	//map.centerAndZoom(new BMap.Point(113.147238,23.06339), 10);
    map.centerAndZoom(new BMap.Point(<?=$jd.",".$wd?>), 15);
	map.enableScrollWheelZoom();
    var overlays = [];

        
//------------------------------------------------------------------------------画出南海地图--------------------------------------------------------------------------        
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
        
        
        
<?
//-------------------------------------------------------------提取数据库数据已有栅格记录,并显示，如要干净底图，屏蔽这里------------------------------------------------------

	//---------------------------------------------------------------------------------------------------------------------------------
   
//while ($rows = mysql_fetch_array($rs)) {echo $rows[0].$rows[1].$rows[2].$rows[3].$rows[5];}
    
    ?>
        
       var overlaycomplete = function(e){
           
	//--------------------------------------------------------------画点-------------------------------------------------------------------           
        overlays.push(e.overlay);
           
            if (e.drawingMode == BMAP_DRAWING_MARKER) {
                document.getElementById("poit").value="";
                document.getElementById("poit").value+= e.overlay.getPosition().lng + ',' + e.overlay.getPosition().lat;
            }
           
   	//--------------------------------------------------------------画面-------------------------------------------------------------------        
            if (e.drawingMode == BMAP_DRAWING_POLYLINE || e.drawingMode == BMAP_DRAWING_POLYGON || e.drawingMode == BMAP_DRAWING_RECTANGLE) {
                  document.getElementById("poit").value="";
          
       
	    //------------------------------------------获取多边形坐标，以及最北，最南，最东，最西的点--------------------------------------------
			var lngs=[];
            var lats=[];

            for(var j = 0; j < e.overlay.getPath().length; j++){
              	document.getElementById("poit1").value+=e.overlay.getPath()[j].lng+","+e.overlay.getPath()[j].lat+"\n";
             	document.getElementById("poit").value+=e.overlay.getPath()[j].lng+","+e.overlay.getPath()[j].lat+"|";
                
                if(j==e.overlay.getPath().length-1){
          		document.getElementById("alllng").value+=e.overlay.getPath()[j].lng
                document.getElementById("alllat").value+=e.overlay.getPath()[j].lat
                }
                else
                {
          		document.getElementById("alllng").value+=e.overlay.getPath()[j].lng+"," 
                document.getElementById("alllat").value+=e.overlay.getPath()[j].lat+","                    
                 }//if(j==e.overlay.getPath().length)
                
                lngs=document.getElementById("alllng").value.split(",")
                lats=document.getElementById("alllat").value.split(",")
                
                
                
                document.getElementById("est").value=Math.max.apply(null, lngs)//-----------------------------最东、西、南、北点
          		document.getElementById("wst").value=Math.min.apply(null, lngs)                 
                
          		document.getElementById("sth").value=Math.min.apply(null, lats)
                document.getElementById("nth").value=Math.max.apply(null, lats)//-----------------------------最东、西、南、北点
         
          }//  for(var j = 0; j < e.overlay.getPath().length; j++)
             
              
                //------------------------------------------------------获得多边形面积代码------------------------------------------------------
  					 document.getElementById("area").value=(e.calculate/1000000);
           
           			  ajaxSend()
            }
            
    };
    
        
  function ajaxSend(){
		 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
     
                $.ajax({ 
         url:"0ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
         data:"lnglat="+document.getElementById('est').value+","+ document.getElementById('wst').value+","+ document.getElementById('sth').value+","+document.getElementById('nth').value,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                  
                    //data: "{bsn:'" + bsn + "',jwd:'" + jwd + "'}", 
           
         success: function(data) 
          { 
            document.getElementById('rss1').style.visibility="visible"
            document.getElementById('rss1').innerHTML =data;
            showBs(data)  //-----------------------------------------------------------------返回数据显示在地图上
          }
              
           });
            }    
                       
  //-------------------------------------------------把ajax返回的基站显示在地图上----------------------------------------------------------------        
                   
  function showBs(data){
    var points=new Array();
    var marker = [];  // 添加基站海量点数据
  	bsts=data.split("~")//分解范围内的基站
  	//document.getElementById('rss1').innerHTML = "" 
  	
    for(var i = 0; i < bsts.length; i++){
      	
        bstinfo=bsts[i].split("|")
 		points[i]=new BMap.Point(bstinfo[1], bstinfo[2])
        
       
                 
        var options = {
            size: BMAP_POINT_SIZE_NORMAL,
            shape: BMap_Symbol_SHAPE_BACKWARD_CLOSED_ARROW,
            color: '#FF6666',
            opacity:0,
           
        		}//var options = {
        /*         
        var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
           
           
        pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
        // var infoWindow = new BMap.InfoWindow(" 基站名称：" + e.point.title + '<br>坐标为：' + e.point.lng + ',' + e.point.lat + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
              var infoWindow = new BMap.InfoWindow(" 基站名称：" + e.point.title + '<br>坐标为：' + e.point.lng + ',' + e.point.lat + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
       
        pointCollection.addEventListener('mouseout', function (e) {
           map.closeInfoWindow()          
          });   //pointCollection.addEventListener
         
       
            map.addOverlay(pointCollection)
             */    
        
      marker[i] = new BMap.Marker(points[i], options);
      map.addOverlay(marker[i]) 
        
        
    //  map.addOverlay(marker1);
        
 	 }//for(var i = 0; i < bsts.length; i++)
      
  }//function showBs(data)
        
  
        
        
        
        
        
        
        
        
        
        
        
        
        
        
    //实例化鼠标绘制工具-------------------------------------------------设置工具栏----------------------------------------------------------------        
        
    var styleOptions = {
        strokeColor:"red",    //边线颜色。
        fillColor:"red",      //填充颜色。当参数为空时，圆形将没有填充效果。
        strokeWeight: 3,       //边线的宽度，以像素为单位。
        strokeOpacity: 0.8,	   //边线透明度，取值范围0 - 1。
        fillOpacity: 0.6,      //填充的透明度，取值范围0 - 1。
        strokeStyle: 'solid' //边线的样式，solid或dashed。
    }
    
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
             BMAP_DRAWING_CIRCLE,
            BMAP_DRAWING_RECTANGLE,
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
        

        
  
        
        
 
         function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    drawingManager.close()
         }
        
   function xuanTu(dt){
   if (dt=="wx"){       map.setMapType(BMAP_SATELLITE_MAP)} else { map.setMapType(BMAP_NORMAL_MAP)};
   
   
   } 


        
</script>
   
</body>
</html>
