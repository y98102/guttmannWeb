<?@session_start();

include '../../open33db.php';

$rs=mysql_query("select * from `map` where id='qy10156'",$link);
//--------------------------------------------------------------------提取数据库数据,提取坐标数据并绘制景区地图---------------------------------------------------------------------------------------------
    while ($rows = mysql_fetch_array($rs)) {
        
       //$info = explode("|",$rows[8]);
       $arr = explode("|",$rows[5]);    //分解坐标     
    }


?>

<html>
  <head>
    <meta charset="utf-8" />
    <title>梦里水乡客流</title>
    	<script type="text/javascript" src="js/jquery.js"></script>
    	<script type="text/javascript" src="../../jqurey/jquery-2.1.1.min.js"></script> 
		<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    	<script type="text/javascript" src="../../echarts/echarts.min.js"></script>
        <script type="text/javascript" src="../../echarts/china.js"></script>
        <script type="text/javascript" src="../../echarts/guangdong.js"></script>
    	<script type="text/javascript" src="echarts.js"></script>
    <link rel="stylesheet" href="css/comon1.css" />
    
  </head>
    
  <style>
      .data{top:15%; left:51%;width:49%;height:84%}
      .anchorBL{display:none;}     
      .box{position:absolute; color:white;border-style:solid; border-width:1px; border-color:white;}
      .ti{position:absolute;width:100%;top:3%;height:10%;text-align:center;color:white;font-size:30}
      .chartsL{left:4%;width:40%;height:25%}
      .chartsR{left:54%;width:40%;height:25%}
      #head{width:100%;height:13%;background-image: url("http://guttmann-pic.stor.sinaapp.com/banner2.png"); background-repeat:no-repeat;background-position:top center;background-size:50%;}
      #map{top:15%; width:50%;height:72%;
       -webkit-mask-image: -webkit-linear-gradient(right, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 5%);} 
      #cnt{top:30%; width:10%;height:15%;z-index:20}
      #now{top:89%; width:50%;height:10%}

  </style>
    
    <body style="background-color:black">
        <div id="head" class="box">
            <div id="tit" class="ti" >
            梦里水乡客流实时数据
            </div>  
             <div id="tim" class="ti" style="left:80%;width:20%;height:10%;top:20%;font-size:15">
              
            </div>  
        </div>
        <div id="map" > 

        </div>
        <div id="now" class="box"></div>
        <div id="data1" class="box data">
            <div id="charts1" class="box chartsL" style="top:5%;"></div>
            <div id="charts2" class="box chartsR" style="top:5%;"></div>
            <div id="charts3" class="box chartsL" style="top:35%;"></div>
            <div id="charts4" class="box chartsR" style="top:35%;"></div>  
            <div id="charts5" class="box chartsL" style="top:65%;"></div>
            <div id="charts6" class="box chartsR" style="top:65%;"></div> 
            <div id="charts7" class="box" style="top:92%;left:4%;width:70%;height:5%"></div>             
        </div>
    </body>
</html>

 
	<script type="text/javascript">
        
     
//------------------------------------------------------------------------------画出地图--------------------------------------------------------------------------        		
    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("map");
    //map.setMapType(BMAP_SATELLITE_MAP) //卫星图
	map.setMapStyle({style:'midnight'})
    
	map.centerAndZoom(new BMap.Point(<?=$arr[0]?>),16);
   // map.addControl(new BMap.MapTypeControl());
	map.enableScrollWheelZoom();
    var overlays = [];
    var Editable=0;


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
                
        // map.setMapType(BMAP_SATELLITE_MAP) //卫星图

        //-------------------------------------------------根据坐标点画出景区-----------------------------------------------
var qy10156=new BMap.Polygon([                                                                                                          

    
    <? for($i=0;$i<count($arr)-1;$i++){?>    
  
   
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'blue', strokeWeight:3, strokeOpacity:0.5,fillOpacity: 0.2,fillColor:'white'});                                     
	
    
        
   map.addOverlay(qy10156);   
	qy10156.addEventListener('click', function(e){
      
 		var infoWindow = new BMap.InfoWindow(qy10156info);                                                                                             
 		 map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
		 });     

//---------------------------------------------------------获取ajaxSend数据-------------------------------------        
ajaxSend()
   
  

        
//--------------------------------------------------------------------设置时钟------------------------------------
 setInterval(
     function() {
         
        var myDate = new Date;
        var year = myDate.getFullYear(); //获取当前年
        var mon = myDate.getMonth() + 1; //获取当前月
        if (mon < 10) {
            mon = "0" + mon
        }
        var date = myDate.getDate(); //获取当前日
        if (date < 10) {
            date = "0" + date
        }
        var h = myDate.getHours(); //获取当前小时数(0-23)
        if (h < 10) {
            h = "0" + h
        }
        var m = myDate.getMinutes(); //获取当前分钟数(0-59)
        if (m < 10) {
            m = "0" + m
        }
        var s = myDate.getSeconds(); //获取当前秒
        if (s < 10) {
            s = "0" + s
        }
        
        $("#tim").html(year + "年" + mon + "月" + date + "日    " + h + ":" + m );
    
     if(myDate.getSeconds()=="30"){  //每到0秒判断一次
         if(parseInt(myDate.getMinutes()% 10)== '01'|| parseInt(myDate.getMinutes()% 10)== '06'){ ajaxSend()}
     }
     
     },
     1000)


        
//----------------------------------------------------------------------ajax------------------------------------------------------------*/
  function ajaxSend(){
       
        $.ajax({ 
         url:"ajax_web.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
         
         success: function(data) 
          {	
              get5m(data)    
          }
              
           });
            }  
    	
    
    
        
             
</script>