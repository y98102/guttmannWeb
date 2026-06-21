<?@session_start();
include '../drawAndCount/1auth2.php';
include '../../opendb.php';

if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.185";}


//----------------------------------------------判断访问设备是手机还是电脑----------------------------------------------------
    $regex_match="/(nokia|iphone|android|motorola|^mot\-|softbank|foma|docomo|kddi|up\.browser|up\.link|";
    $regex_match.="htc|dopod|blazer|netfront|helio|hosin|huawei|novarra|CoolPad|webos|techfaith|palmsource|";
    $regex_match.="blackberry|alcatel|amoi|ktouch|nexian|samsung|^sam\-|s[cg]h|^lge|ericsson|philips|sagem|wellcom|bunjalloo|maui|";
    $regex_match.="symbian|smartphone|midp|wap|phone|windows ce|iemobile|^spice|^bird|^zte\-|longcos|pantech|gionee|^sie\-|portalmmm|";
    $regex_match.="jig\s browser|hiptop|^ucweb|^benq|haier|^lct|opera\s*mobi|opera\*mini|320x320|240x320|176x220";
    $regex_match.=")/i";

    $state=preg_match($regex_match, strtolower($_SERVER['HTTP_USER_AGENT']));
 
    //--------------------------------------------------pc$state返回0,手机$state=返回1----------------------------------------------
    /*
	if($state==0){
	echo "00000000000000000000000000";}else{echo "11111111111111111111";}
*/

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
<style type="text/css">
body, html{width: 100%;height: 100%;overflow: hidden;margin:0;}

#allmap {margin-right: 300px;margin-right: 0px;height: 100%;overflow: hidden;}
#result {border-left:1px dotted #999;height:100%;width:295px;width: 0px;position:absolute;top:0px;right:0px;font-size:12px;overflow-y:scroll;}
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

<title>封闭小区
    <?if($state==0){echo "PC版";}else{echo "手机版";}?>
    
    </title>
</head>
<body onload="drawingManager.enableCalculate()">
 <div id="result">
     <form  id="form1" name="form1" action="栅格新增写入数据.php" method="post">
                    <!--未知原因导致选镇区失败-->
                        区域：<br>
                          <table border='0'><tr><td>
                        <a href='栅格调整工具.php?pq=桂城街道'>桂城</a></td><td>
                    <a href='栅格调整工具.php?pq=大沥镇&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='栅格调整工具.php?pq=狮山镇&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='栅格调整工具.php?pq=里水镇&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='栅格调整工具.php?pq=西樵镇&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='栅格调整工具.php?pq=九江镇&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='栅格调整工具.php?pq=丹灶镇&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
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
                        城市：<br><input id="city" name="city" value="" type="text" style="width:200px; margin-right:10px;"  /><br>
                        行政区：<br><input id="qu" name="qu" value=""  type="text" style="width:200px; margin-right:10px;"  /><br>
                    	镇：<br><input id="zhen" name="zhen" value="" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区名称：<br><input id="xiaoqu" name="xiaoqu" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区面积：<br><input id="area" name="area" type="text" style="width:200px; margin-right:10px;"  /><br>
                    
                    	
                        
		
                       
         
                    <input type="button" value="保存新数据" onclick="submitForm()"/>
                    
                     <!-- <input type="button" value="获取绘制的覆盖物个数" onclick="alert(overlays.length)"/>-->
                        
                </li>
            </ul>
        </dd>
              </form>
</div>
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
		<div id="map" style="height:100%;-webkit-transition: all 0.5s ease-in-out;transition: all 0.5s ease-in-out;"></div>
	</div>
	
    
    
	<script type="text/javascript">

    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
	map.centerAndZoom(new BMap.Point(<?=$jd.",".$wd?>), 13);
   // map.addControl(new BMap.MapTypeControl());
	map.enableScrollWheelZoom();
    var overlays = [];
    var Editable=0;
  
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
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "#ff0000",fillOpacity: 0.01, fillColor: "none"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
              
			}    
		             
		});  
                


        
<?
$aaaa=5;
$rs=mysql_query("select * from `map南海栅格` where updateTime between '2021-06-01' and '2021-06-10'",$link);
//-------------------------------------------------------------提取数据库数据,并处理------------------------------------------------------
    while ($rows = mysql_fetch_array($rs)) {
        
       $info = explode("|",$rows[8]);
       $arr = explode("|",$rows[5]);    //分解坐标                    
          $aaaa=$aaaa+1;    
        
    
//-------------------------------------------------------------根据ID号与4的余数切换种颜色------------------------------------------------------       
    switch ($aaaa%5)
{
case "1":
  $color = "green";
  break;  
case "2":
  $color = "red";
  break;
case "3":
  $color = "yellow";
  break;
case "4":
  $color = "pink";
  break;
      default:
       $color = "blue";
       break;
}
    //  if($rows[7]<>""){$color = "blue";}
           
    ?>

         
//-------------------------------------------------根据坐标点画出多边形-----------------------------------------------
var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          

    
    <? for($i=0;$i<count($arr)-1;$i++){?>    
  
   
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'black', strokeWeight:3, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'<?=$color?>'});                                     

    
        
   map.addOverlay(<?=$rows[0]?>);   
        

      
      
//-----------------------------------------------左键点击鼠标，显示信息--------------------------------------       
var  <?=$rows[0]?>info='<?="地点：".$rows[1].$rows[2].$rows[3]."<br>小区名称：".$rows[4]."<br>面积：".round($rows[6],2)."平方公里"."<br>".$info[0]."<br>".$info[1]."<br>".$info[2];?>'

/* 
var infoWindow = new BMap.InfoWindow(<=$rows[0]?>info);                                                                                             
map.openInfoWindow(infoWindow,new BMap.Point(<=$arr[0]?>));   

var marker = new BMapGL.Marker(113.197238,23.06339);
map.addOverlay(marker);
   */       


		var marker<?=$rows[0]?> = new BMap.Marker(new BMap.Point(<?=$arr[0]?>));     

      
        label<?=$rows[0]?> = new BMap.Label('<?=$rows[4]."<br>".$info[0]."<br>".$info[2];?>',{
        	offset: new BMap.Size(-150, 0)
        });                
        

        label<?=$rows[0]?>.setStyle({
        	border: "1px solid #FF6A00",
        	borderRadius: "5px",
        	padding: "5px",
        	color: "#333",
            width: "150",            
        	backgroundColor: "white",
           
        });
        
 //---------------------------------------------------------如果是手机版，就显示label-----------------------------------       
     <? if($state==1){?>
		marker<?=$rows[0]?>.setLabel(label<?=$rows[0]?>);
        <?;}?>
                 
 
        map.addOverlay(marker<?=$rows[0]?>); 


        
        
<?=$rows[0]?>.addEventListener('click', function(e){
      
 var infoWindow = new BMap.InfoWindow(<?=$rows[0]?>info);                                                                                             
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });     
          


/*-----------------------------------------------右键点击鼠标，进入编辑状态--------------------------------------        
?=$rows[0]?>.addEventListener('rightclick', function(e){ 
   var mianji = e.calculate/1000000
    var infoWindow1 = new BMap.InfoWindow("<a href='0insertNewLoupan.php'>新增楼盘</a><br>"                                      
     +"<a href='javascript:void(0);' onclick='EditPol(?=$rows[0]?>,\"?=$rows[1]?>|?=$rows[2]?>|?=$rows[3]?>|?=$rows[4]?>|" + mianji +"\")'>调整楼盘数据</a><br>" 
     //当"和'用完后需要使用第三层或第四层，可使用\"或\'转义字符
     +"<a href='javascript:void(0);' onclick='SavePol(?=$rows[0]?>)'>保存楼盘数据</a><br>");     
                  
                 
  map.openInfoWindow(infoWindow1,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });                                                                                                                                   
   
        
/*        
<=$rows[0]?>.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
          });                                                                                                                                 
  */    
	<?
    }   
    ?>
    
        
        
/*   
 //-------------------------------------------------------初始化画图工具栏---------------------------------------------------------       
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
          for(var j = 0; j < e.overlay.getPath().length; j++){
              document.getElementById("poit1").value+=e.overlay.getPath()[j].lng+","+e.overlay.getPath()[j].lat+"\n";
                 document.getElementById("poit").value+=e.overlay.getPath()[j].lng+","+e.overlay.getPath()[j].lat+"|";}
                
                //------------------------------------------------------获得多边形面积代码------------------------------------------------------
  					 document.getElementById("area").value=(e.calculate/1000000);
            }
            
    };
    
        
     
        
        
    var styleOptions = {
        strokeColor:"red",    //边线颜色。
        fillColor:"red",      //填充颜色。当参数为空时，圆形将没有填充效果。
        strokeWeight: 3,       //边线的宽度，以像素为单位。
        strokeOpacity: 0.8,	   //边线透明度，取值范围0 - 1。
        fillOpacity: 0.6,      //填充的透明度，取值范围0 - 1。
        strokeStyle: 'solid' //边线的样式，solid或dashed。
    }
    
    //实例化鼠标绘制工具-------------------------------------------------设置工具栏----------------------------------------------------------------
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
             //BMAP_DRAWING_CIRCLE,
            BMAP_DRAWING_RECTANGLE,
	         BMAP_DRAWING_POLYGON	
             
	     ]
        },
        //circleOptions: styleOptions, //圆的样式
        polylineOptions: styleOptions, //线的样式
        polygonOptions: styleOptions, //多边形的样式
        rectangleOptions: styleOptions //矩形的样式
    });  
       
        //drawingManager.setDrawingMode(BMAP_DRAWING_POLYGON);
      
      
	 //添加鼠标绘制工具监听事件，用于获取绘制结果
    drawingManager.addEventListener('overlaycomplete', overlaycomplete);
        

        
  */
  
      
        
        
//-----------------------------------------------------其他函数--------------------------------------------------------------------------------      
        
    function clearAll() {
		for(var j = 0; j < overlays.length; j++){
            map.removeOverlay(overlays[j]);
        }
        overlays.length = 0   
    }
        
    
        function submitForm(){
            if(document.getElementById("xiaoqu").value==""){
                   alert("请输入名称");
                   document.getElementById("xiaoqu").focus()    
                                                        }
            else{document.getElementById('form1').submit();}
        
        }
 

     function clearAllthing(){
       // for(var i = 0; i < overlays.length; i++){
         //   map.removeOverlay(overlays[i]);
       // }
        overlays.length = 0
             document.getElementById("poit").value="";
          document.getElementById("poit1").value="";
        }
        
         function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    drawingManager.close()
         }
        
</script>
   
</body>
</html>
