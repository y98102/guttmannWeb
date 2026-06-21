<?@session_start();

include '../openyddb.php';

if($_GET['jq']<>""){$jq=$_GET['jq'];}else{$jq="10140";}
if($_GET['getdate']==""){$getDate=date('Y-m-d');}else{$getDate=$_GET['getdate'];}



//if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
//if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.075";}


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
<!---------------------------- .BMap_cpyCtrl{display:none;}     .anchorBL {display: none;} 清除百度左下角图标和文字------------------------------->
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
<script type="text/javascript" src="../jqurey/jquery-2.1.1.min.js"></script>
<style type="text/css">
    
body, html{width: 100%;height: 100%;margin:0;overflow: hidden;}

#allmap {margin-right: 300px;margin-right: 0px;height: 30%;overflow: hidden;}
#result {position:absolute;top:30%;height:63% ;width:100%;overflow-x: hidden; overflow-y: auto;border-style:solid; border-width:1px; border-color:white}
.BMap_cpyCtrl{display:none;}     .anchorBL {display: none;} 
.menu{background-color:black;color:white;position:absolute;bottom:5%;height:50%;overflow: hidden;text-align:center;opacity:0.8;color:white;z-index:1;display:none;}
.echarts {border:1px dotted #999;width: 100%;height:300px;overflow-y:scroll;}
.nav{background-color: black;position:absolute;height:5%;top:95%;overflow: hidden;text-align:center;opacity:0.5;color:white;border-style:solid; border-width:2px; border-color:white;}
.keyton{position:relative; height:20%;width:100%;}  
.cdar{display: block;} 

    
</style>
    	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    	 <script src="../echarts/echarts.js"></script>

<title>全域旅游
    <?if($state==0){echo "PC版";}else{echo "手机版";}?>
    
    </title>
</head>
<body>

    <div id="cntnow" style="position:absolute;top:30;width:150;left:30;z-index:20;text-align:center;background-color:white;border-radius:5px;border-style:solid; border-width:2px; border-color:red">
    </div>
    
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
        <div id="map" style=""></div>
	</div>
   
    <div id="result">     
	 	<div id="5m" class="echarts"></div>
     	<div id="1h" class="echarts"></div>
	</div>
    
    <div class="nav" id="bt1" style="left:0;width:33%" ontouchstart="showmenu(bt1,1)" ontouchend="recovermenu(this)">景点</div>
    <div class="nav" id="bt2" style="left:33%;width:34%" ontouchstart="showmenu(bt2,1)" ontouchend="recovermenu(this)">日期</div>
    <div class="nav" id="bt3" style="left:67%;width:33%" ontouchstart="showmenu(bt3,1)"ontouchend="recovermenu(this)">报告</div> 
    <div class="menu" id="menu1" style="left:0;width:33%">
        <br>
         <div style="position:relative; height:5%;color:whtie;padding:10px;" onclick="window.location.href='mobile.php?jq=10136'">
           千灯湖
           </div><br>
         <div style="position:relative; height:5%;color:whtie;padding:10px;" onclick="window.location.href='mobile.php?jq=10137'">
           佛罗伦萨小镇
           </div><br>   
       <div style="position:relative; height:5%;color:whtie;padding:10px;" onclick="window.location.href='mobile.php?jq=10138'">
           南国桃园
           </div><br>
       
          <div style="position:relative; height:5%;color:whtie;padding:10px;" onclick="window.location.href='mobile.php?jq=10140'">
           西樵山
           </div><br>
          <div style="position:relative; height:5%;color:whtie;padding:10px;" onclick="window.location.href='mobile.php?jq=10141'">
           梦里水乡
           </div><br>

    </div>
    <div class="menu" id="menu2" style="top:30%;height:20%;left:10%;width:80%"><br>请选择日期：<input type="date" id="cdar" value="2022-04-03"><br><br>
        <input type="button" id="chooseDate" value="确定"  style="height:20%;width:40%" onclick="chooseDate()"></div>
    <div class="menu" id="menu3" style="left:20%;width:60%"></div>

		
 <script>
     function showmenu(dvid,mtype){
        dvid.style.background = 'pink';  
                  
		switch(dvid) {
     case bt1:
         if(document.getElementById("menu1").style.display=="none"){document.getElementById("menu1").style.display="block"}else{document.getElementById("menu1").style.display="none"}
         document.getElementById("menu2").style.display="none"; 
         document.getElementById("menu3").style.display="none";              
                  //document.getElementById("cntnow").innerHTML="bt1"
        break;
    case bt2:
         document.getElementById("menu1").style.display="none";
         if(document.getElementById("menu2").style.display=="none"){document.getElementById("menu2").style.display="block"}else{document.getElementById("menu2").style.display="none"}
         document.getElementById("menu3").style.display="none";   
        break;
    case bt2:
         document.getElementById("menu1").style.display="none";
         document.getElementById("menu2").style.display="none"; 
          if(document.getElementById("menu3").style.display=="none"){document.getElementById("menu3").style.display="block"}else{document.getElementById("menu3").style.display="none"}  
        break;           
    
		} 
     }
     
      function recovermenu(dvid){
           dvid.style.background = 'black';  
           dvid.filter = "alpha(opacity=0.5)";
      }
     
     function recovermenu(dvid){
           dvid.style.background = 'black';  
           dvid.filter = "alpha(opacity=0.5)";
      }
     
	function chooseDate(){
        //document.getElementById("cntnow").innerHTML= 'mobile.php?jq=<?=$jq?>&getdate='+document.getElementById("cdar").value
        window.location.href='per.php?jq=<?=$jq?>&getdate='+document.getElementById("cdar").value
        
    }
     
     
    </script>
 
	

        
<?

$rs=mysql_query("select * from `map` where id='qy".$jq."'",$link);
//--------------------------------------------------------------------提取数据库数据,提取坐标数据并绘制景区地图---------------------------------------------------------------------------------------------
    while ($rows = mysql_fetch_array($rs)) {
        
       //$info = explode("|",$rows[8]);
       $arr = explode("|",$rows[5]);    //分解坐标                    

        
    ?>
 
	<script type="text/javascript">
		
    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
    
	map.centerAndZoom(new BMap.Point(<?=$arr[0]?>), 13);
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
                
         
//-------------------------------------------------根据坐标点画出多边形-----------------------------------------------
var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          

    
    <? for($i=0;$i<count($arr)-1;$i++){?>    
  
   
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'black', strokeWeight:3, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:''});                                     

    
        
   map.addOverlay(<?=$rows[0]?>);   
        

      
      
//-----------------------------------------------左键点击鼠标，显示信息--------------------------------------       
var  <?=$rows[0]?>info='<?="地点：".$rows[1].$rows[2].$rows[3]."<br>小区名称：".$rows[4]."<br>面积：".round($rows[6],2)."平方公里"."<br>".$info[0]."<br>".$info[1]."<br>".$info[2];?>'

/* 
var infoWindow = new BMap.InfoWindow(<=$rows[0]?>info);                                                                                             
map.openInfoWindow(infoWindow,new BMap.Point(<=$arr[0]?>));   

var marker = new BMapGL.Marker(113.197238,23.06339);
map.addOverlay(marker);
   */       



        
        
		<?=$rows[0]?>.addEventListener('click', function(e){
      
 		var infoWindow = new BMap.InfoWindow(<?=$rows[0]?>info);                                                                                             
 		 map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
		 });     
          
		
	<?
        $lvjq=$rows[4];
    }//-------------------------------------------------------------完成提取数据库数据,提取坐标数据并绘制景区地图------------------------------------------------------
    
    
   //$cnt5m=array();
   //--------------------------------------------------------------------提取5分钟数据---------------------------------------------------------------------------------------------
    $rs5m=mysql_query("select * from 5m".$jq." where time like '%".$getDate."%'",$link);

    while ($rows5m = mysql_fetch_array($rs5m)) {
     
   	   $x5m=$x5m."'".$rows5m[2]."',";
       $cnt5m=$cnt5m."'".$rows5m[3]."',";
       $last="实时人数：".$rows5m[3];
         } 
    
 //--------------------------------------------------------------------提取1小时数据---------------------------------------------------------------------------------------------   
    $rs1h=mysql_query("select * from 1h".$jq." where time like '%".$getDate."%'",$link);

    while ($rows1h = mysql_fetch_array($rs1h)) {
     
   	   $x1h=$x1h."'".$rows1h[2]."',";
       $cnt1h=$cnt1h."'".$rows1h[3]."',";
    
         }   
        ?>
          document.getElementById("cntnow").innerHTML=document.getElementById("cntnow").innerHTML + "<?=$lvjq."<br>".$last?> "
        
        
 // -------------------------------------------------------------5分钟客流量面积图-------------------------------------------------  
 
  var chartDom = document.getElementById('5m');
var myChart = echarts.init(chartDom);
var option;

option = {
  title: {
    text: '5分钟客流量'
  },
  tooltip: {
    trigger: 'axis',
    axisPointer: {
      type: 'cross',
      label: {
        backgroundColor: '#6a7985'
      }
    }
  },
  legend: {
    data: []
  },
  toolbox: {
    feature: {
      saveAsImage: {}
    }
  },
  grid: {
    left: '3%',
    right: '4%',
    bottom: '3%',
    containLabel: true
  },
  xAxis: [
    {
      type: 'category',
      boundaryGap: false,
      data: [<?=$x5m;?>],
    }
  ],
  yAxis: [
    {
      type: 'value'
    }
  ],
  series: [
    {
      name: '人数',
      type: 'line',
      stack: 'Total',
      areaStyle: {},
      emphasis: {
        focus: 'series'
      },
      data: [<?=$cnt5m;?>],
    },
    
  ]
};

option && myChart.setOption(option);


      // 使用刚指定的配置项和数据显示图表。
      myChart.setOption(option);
       
 
 
 /* -------------------------------------------------------------5分钟客流量面积图-------------------------------------------------   
	var chartDom = document.getElementById('5m');
	var myChart = echarts.init(chartDom);
	var option5m;

	option5m = {
 		 xAxis: {
    		type: 'category',
    		boundaryGap: false,
    		data: [<=$x5m?>],
             axisLabel:{show:false},//---------------------隐藏X轴标签
  			},
 	 	yAxis: {
   			type: 'value',
         	
  		},
 		 series: [
   		 {
    		  data: [<=$cnt5m?>],
     		 type: 'line',
    		  areaStyle: {}
   		 }
  		]
		};

		myChart.setOption(option5m);
        */
 // -------------------------------------------------------------1小时客流量柱形图-------------------------------------------------
      var myChart = echarts.init(document.getElementById('1h'));

      // 指定图表的配置项和数据
      var option = {
        title: {
          text: '1小时客流量'
        },

        tooltip: {},
        legend: {
          data: ['1小时客流量']
        },
        xAxis: {
          data: [<?=$x1h;?>],
          
 		
        },
        yAxis: {},
        series: [
          {
            name: '客流量',
            type: 'bar',
            data: [<?=$cnt1h;?>]
          }
        ]
      };

      // 使用刚指定的配置项和数据显示图表。
      myChart.setOption(option);
       
 

        
         
        
</script>
   
</body>
</html>
