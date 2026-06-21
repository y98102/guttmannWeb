<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写
@session_start();
include '../../opendb.php';
include '../../test/限制ip.php';
/*$rs=mysql_query("SELECT map村居262.bsName, 防疫.cntNoFy, map村居262.bdjd, map村居262.bdwd, map村居262.id
FROM  `map村居262` 
JOIN  `防疫` ON map村居262.bsName = 防疫.bsName",$link);*/
if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}
if($_GET['pq']<>""){$pq=$_GET['pq'];}else{$pq="桂城";}
$rs=mysql_query("select bsName,cntNo,bdjd,bdwd,id from `map佛山基站20210614` where zhen = '".$pq."'",$link);
$rsCnt=mysql_num_rows($rs);




?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=3.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <script type="text/javascript" src="http://api.map.baidu.com/library/Heatmap/2.0/src/Heatmap_min.js"></script>
   <!--加载鼠标绘制工具-->
<script type="text/javascript" src="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.css" />

    <title>根据基站分布动态分解栅格</title>
    <style type="text/css">
		ul,li{list-style: none;margin:0;padding:0;float:left;}
		html{height:100%}
		body{height:100%;margin:0px;padding:0px;font-family:"微软雅黑";}
        #container{margin-right: 300px;height: 100%;overflow: hidden;}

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
</head>
<body onload="openHeatmap();">
	<div id="container"></div>
<div id="result">
     <form  id="form1" name="form1" action="栅格新增写入数据.php" method="post">
                    <!--未知原因导致选镇区失败-->
                        区域：<br>
                          <table border='0'><tr><td>
                        <a href='根据基站分解栅格.php?pq=桂城'>桂城</a></td><td>
                    <a href='根据基站分解栅格.php?pq=大沥&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='根据基站分解栅格.php?pq=狮山&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='根据基站分解栅格.php?pq=里水&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='根据基站分解栅格.php?pq=西樵&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='根据基站分解栅格.php?pq=九江&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='根据基站分解栅格.php?pq=丹灶&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
                        </table>
         
         <textarea id="poit1" name="poit1" style="width:200px;height:100px;margin-right:10px;resize:none;" readonly></textarea ><br>
                         <input type='text' id="poit" name="poit" >
         <dd>
            <ul>
                <li>
                     <label><input type="radio" name="selectTu" id="wx" onclick="xuanTu('wx')"/>卫星图</label>                                                                        
 					 <label><input type="radio" name="selectTu" id="dt" onclick="xuanTu('dt')"/>地图</label>    
                  
                        <br>
                    
                     <input id="region" name="region" type="hidden" value="<?=$pq?>" style="width:200px; margin-right:10px;"  />
                        坐标极位置：<br><input id="estnth" name="estnth" value="" type="text" style="width:200px; margin-right:10px;"  /><br>
                        东西距离：<br><input id="ewst" name="ewst" value=""  type="text" style="width:200px; margin-right:10px;"  /><br>
                    	南北距离：<br><input id="snth" name="snth" value="" type="text" style="width:200px; margin-right:10px;"  /><br>
                        分解东西：<br><input id="spew" name="spew" type="text" style="width:200px; margin-right:10px;"  /><br>
                        分解南北：<br><input id="spsn" name="spsn" type="text" style="width:200px; margin-right:10px;"  /><br>
                    
                    	
                        
		
                       
         
                    <input type="button" value="保存新数据" onclick="submitForm()"/>
                    
                     <!-- <input type="button" value="获取绘制的覆盖物个数" onclick="alert(overlays.length)"/>-->
                        
                </li>
            </ul>
        </dd>
              </form>
</div>
</body>
</html>
<script type="text/javascript">
    
    //-----------------------------------------------------------------------------------初始化地图----------------------------------------------------------------------
    
    var map = new BMap.Map("container",{enableMapClick: false});          // 创建地图实例，禁止百度自己的InfoWindow
    var point = new BMap.Point(<?=$jd?>,<?=$wd?>);//
    map.centerAndZoom(point, 12);             // 初始化地图，设置中心点坐标和地图级别
    map.enableScrollWheelZoom(); // 允许滚轮缩放



               //-----------------------------------------------------------南海行政区---------------------------------------------------
    var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
		
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "green", fillOpacity: 0.1, fillColor: "#ffffff"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
			}    
			             
		});      
    
        
    //绘制的样式
var styleOptions = {
        strokeColor:"red",    //边线颜色。
        fillColor:"red",      //填充颜色。当参数为空时，圆形将没有填充效果。
        strokeWeight: 1,       //边线的宽度，以像素为单位。
        strokeOpacity: 0.8,	   //边线透明度，取值范围0 - 1。
        fillOpacity: 0.6,      //填充的透明度，取值范围0 - 1。
        strokeStyle: 'solid' //边线的样式，solid或dashed。
}


    
     //----------------------------------------------------------根据数据库生成points数组，内含title、count、lng、lat属性----------------------------------------------------------------------
    var points=new Array();
    est = 0;
    wst = 114;
    nth = 0;
    sth = 24;

    
     //【开始】--------------------------------------------------------------------------------var Bpoints = [];  // 添加基站海量点数据--------------------------------
    <?
    $i=0;
   
    while ($rows = mysql_fetch_array($rs)) {?>    
    points[<?=$i?>] ={ title: '<?=$rows[0]?>',ID:'<?=$rows[4]?>',lng:'<?=$rows[2]?>',lat:'<?=$rows[3]?>'}; 

    
   //--------------------------------------------------------------获取最东、西、南、北点-----------------------------------------------
    
    if (est<<?=$rows[2]?>) {est=<?=$rows[2]?>}//获取最东基站坐标
    if (wst><?=$rows[2]?>) {wst=<?=$rows[2]?>}//获取最西基站坐标 
    if (nth<<?=$rows[3]?>) {nth=<?=$rows[3]?>}//获取最南基站坐标     
    if (sth><?=$rows[3]?>) {sth=<?=$rows[3]?>}//获取最北基站坐标
    
     document.getElementById("estnth").value=est+"|"+wst+"|"+nth+"|"+sth
   // Bpoints.push(new BMap.Point(<=$rows[2].",".$rows[3]?>)); 
                            
 

<?   $i=$i+1;}?>  
   
                            
//【结束】--------------------------------------------------------------------------------var Bpoints = [];  // 添加基站海量点数据------------结束--------------------       


//-------------------------------------------------------------------------------------计算东西南北距离--------------------------------------------------------------------                            
        estnth=new BMap.Point(est,nth)
        wstnth=new BMap.Point(wst,nth)
        eststh=new BMap.Point(est,sth)
        wststh=new BMap.Point(wst,sth)    
        
                            
        /*-------------------------------------------------------------------------------画出坐标轴,并计算最东最西、最南最北精确距离-----------------------------------------
             var polylineew = new BMap.Polyline(
            	[
            		estnth,wstnth
            		
            	],
                {strokeColor:"blue", strokeWeight:6, strokeOpacity:0.5}
            );
                            
              map.addOverlay(polylineew);      
                            
             var polylinesn = new BMap.Polyline(
            	[
            		wstnth,wststh
            		
            	],
                {strokeColor:"blue", strokeWeight:6, strokeOpacity:0.5}
            );
            //添加折线
            map.addOverlay(polylinesn);   
            
          //document.getElementById("ewst").value=map.getDistance(estnth,wstnth).toFixed(2)+'米';
           //document.getElementById("snth").value=map.getDistance(wstnth,wststh).toFixed(2)+'米';      
         */                   
                            
                            
   		 var cellarea=1000 //每个栅格边长
         var cellew=Math.ceil(map.getDistance(estnth,wstnth)/cellarea);
         var cellsn=Math.ceil(map.getDistance(wstnth,wststh)/cellarea);                       
          document.getElementById("spew").value=(est-wst)/cellew         
          document.getElementById("spsn").value=(nth-sth)/cellsn

                            
		var celloptions = {//---------------------------------------------设置点样式-------------------------------------------------------------------
        strokeColor:"red",    //边线颜色。
        fillColor:"white",      //填充颜色。当参数为空时，圆形将没有填充效果。
        strokeWeight: 1,       //边线的宽度，以像素为单位。
        strokeOpacity: 0.8,	   //边线透明度，取值范围0 - 1。
        fillOpacity: 0,      //填充的透明度，取值范围0 - 1。
        strokeStyle: 'solid' //边线的样式，solid或dashed。
         
        }        
	 	
                            
         var polygon1 = new BMap.Polygon([
  	  		  new BMap.Point(est,nth),
  	  		  new BMap.Point(wst,nth),
              new BMap.Point(wst,sth),
  	  		  new BMap.Point(est,sth)
		  ], celloptions);  //创建多边形
  		map.addOverlay(polygon1);   //增加多边形                          
                            
                            
 //---------------------------------------------------------------------------------------------加载基站点--------------------------------------------                          
            var options = {//---------------------------------------------设置点样式-------------------------------------------------------------------
            size: BMAP_POINT_SIZE_NORMAL,
            shape: BMap_Symbol_SHAPE_BACKWARD_CLOSED_ARROW,
            color: '#FF6666',
            opacity: 0,
           //'rgb(100, 0, 255)'
         
        }        

    
        
        var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
           
           
        pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
        // var infoWindow = new BMap.InfoWindow(" 基站名称：" + e.point.title + '<br>坐标为：' + e.point.lng + ',' + e.point.lat + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
              var infoWindow = new BMap.InfoWindow(" 基站名称：" + e.point.title + '<br>坐标为：' + e.point.lng + ',' + e.point.lat + "<br>ID：" + e.point.ID );  // 创建信息窗口对象 
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
        
        pointCollection.addEventListener('mouseout', function (e) { map.closeInfoWindow() });   
        
       
            map.addOverlay(pointCollection)
       
           
           
           //显示基站
           
           function hideBs(){
            map.addOverlay(pointCollection)
           }
       
           //隐藏基站
           
           function hideBs(){
            map.removeOverlay(pointCollection)
           }
          
           
           

           
           
           
           
   function attribute(e){
		var p = e.target;
		alert("marker的位置是" + p.getPosition().lng + "," + p.getPosition().lat);    
	}	 
	closeHeatmap();
           
           
           
   
    
</script>