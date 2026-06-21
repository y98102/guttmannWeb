<?@session_start();

include '../open33db.php';

if($_GET['jq']<>""){$jq=$_GET['jq'];}else{$jq="10161";}
if($jq<10154||$jq>10165){$jq="10161";}
//if($jq=="10140"){$sz=13;}else{$sz=14;}
if($_GET['getdate']==""){$getDate=date('Y-m-d');}else{$getDate=$_GET['getdate'];}

$ystDate=date("Y-m-d",strtotime("-1 day"));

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
.menu{background-color:black;color:white;position:absolute;bottom:5%;height:70%;overflow: hidden;text-align:center;opacity:0.8;color:white;z-index:1;}
.echarts {border:1px dotted #999;width: 100%;height:300px;overflow-y:scroll;}
.nav{background-color: black;position:absolute;height:5%;top:95%;overflow: hidden;text-align:center;opacity:0.5;color:white;border-style:solid; border-width:2px; border-color:white;}
.keyton{position:relative; height:20%;width:100%;}  
.cdar{display: block;} 
    
.tzrjq{height:20%;width:40%;border: 1px solid;
		  background-color: transparent;
		  text-transform: uppercase;
		  font-size: 14px;
		  padding: 10px 20px;
		  font-weight: 300;
     	  color:#999;
    }
    
  
    .tzrjq:hover {
          color: white;
		  border: 0;
		  background-color: #b9e769;
		  -webkit-box-shadow: 10px 10px 99px 6px rgba(185, 231, 105, 1);
		  -moz-box-shadow: 10px 10px 99px 6px rgba(185, 231, 105, 1);
		  box-shadow: 10px 10px 99px 6px rgba(185, 231, 105, 1);
		}
    
    
</style>
    	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    	 <script type="text/javascript" src="../echarts/echarts.min.js"></script>
         <script type="text/javascript" src="../echarts/china.js"></script>
         <script type="text/javascript" src="../echarts/guangdong.js"></script>

<title>

   全域旅游（实时数据）
    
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
      <!--  <div id="tq" class="echarts" ></div>-->
        <div id="age" class="echarts" ></div>
         <div id="gender" class="echarts" ></div>
      
	</div>
    
    <div class="nav" id="bt1" style="left:0;width:49%" onclick="showmenu(bt1,1)" >实时数据</div>
   <!-- <div class="nav" id="bt2" style="left:33%;width:34%"  onclick="showmenu(bt2,1)">日数据</div>-->
    <div class="nav" id="bt3" style="left:50%;width:49%"  onclick="showmenu(bt3,1)">日阶段数据</div> 
    <div class="menu" id="menu1" style="left:0;width:33%;display:none;">
        <br>
 
         <div id="10161" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10161')">
           西樵山
           </div><br>
           <div id="10158" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10158')">
          南海湾森林公园
           </div><br>
   
     
       
           <div id="10160" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10160')">
          平洲玉器街
           </div><br>
        
          <div id="10159" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10159')">
          南海影视城
           </div><br>   
	       <div id="10156" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10156')">
           梦里水乡
           </div><br>
   
            <div id="10155" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10155')">
          九江双蒸博物馆
           </div><br>
            <div id="10154" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10154')">
           佛罗伦萨小镇
           </div><br>   
           <div id="10164" style="position:relative; height:5%;color:whtie;padding:10px;" onclick="clickmenu('10164')">
           听音湖
           </div><br>

    </div>
    
    <div class="menu" id="menu2" style="top:25%;height:50%;left:10%;width:80%;display:none;">
        
        <br>请选择日期：<input type="date" id="cdar" value="<?=date("Y-m-d",strtotime("-1 day"))?>"><br><br>
        
       
        
        
        <button id="xqs" class="tzrjq" onclick="chooseDate('10161')">西樵山</button> 
     	<button id="slw" class="tzrjq"  onclick="chooseDate('10158')">森林湾</button><br>
		<button id="yqj" class="tzrjq"  onclick="chooseDate('10160')">玉器街 </button>  
		<button id="ysc" class="tzrjq"  onclick="chooseDate('10159')">影视城</button> <br>
		<button id="mlsx"  class="tzrjq"  onclick="chooseDate('10156')">梦里水乡</button>
		<button id="jjsz"  class="tzrjq"  onclick="chooseDate('10155')">九江双蒸</button>  <br> 
		<button id="flls"  class="tzrjq"  onclick="chooseDate('10154')">佛罗伦萨</button> 
		<button id="yyh" class="tzrjq"  onclick="chooseDate('10164')">听音湖</button>  <br>
     
        
        
 
    
    </div>
    
    
    <div class="menu" id="menu3" style="left:20%;width:60%;display:none;"></div>

		
 <script>
     function clickmenu(id){
     document.getElementById(id).style.background="grey"
     window.location.href='index.php?jq='+id+ "&getdate="
     }
     
     function showmenu(dvid,mtype){
       // dvid.style.background = 'pink';  
                  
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
    case bt3:
         document.getElementById("menu1").style.display="none";
         document.getElementById("menu2").style.display="none"; 
         // if(document.getElementById("menu3").style.display=="none"){document.getElementById("menu3").style.display="block"}else{document.getElementById("menu3").style.display="none"}  
         window.location.href='mobile/11点到11点.php'
        break;           
    
		} 
     }

     
	function chooseDate(id){
       
        window.location.href='index_date.php?jq='+id+'&getdate='+document.getElementById("cdar").value
        document.getElementById("menu2").innerHTML="正在跳转，请稍候..."
        
    }
     
     
    </script>
 
	

        
<?

$rs=mysql_query("select * from `map` where id='qy".$jq."'",$link);
//--------------------------------------------------------------------提取数据库数据,提取坐标数据并绘制景区地图---------------------------------------------------------------------------------------------
    while ($rows = mysql_fetch_array($rs)) {
        
       //$info = explode("|",$rows[8]);
       $arr = explode("|",$rows[5]);    //分解坐标     
        
        
           //----------------------------------------------获取面积，并根据面积确定地图缩放级别-----------------------------------------------
switch ($rows[6])
	{
		case $rows[6]>=5:
        	$sz=13;
        	
 		break; 	
		case $rows[6]<5&&$rows[6]>=0.5:
        	$sz=14;
 		break;
		case $rows[6]<0.5&&$rows[6]>=0.05:
        	$sz=15;
 		break;        
		default:
 			$sz=17;
	} //switch ($rows[6])
        ?>
    
 
	<script type="text/javascript">
//------------------------------------------------------------------------------画出地图--------------------------------------------------------------------------        		
    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
    map.setMapType(BMAP_SATELLITE_MAP) //卫星图
	map.centerAndZoom(new BMap.Point(<?=$arr[0]?>), <?=$sz?>);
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
var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          

    
    <? for($i=0;$i<count($arr)-1;$i++){?>    
  
   
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'red', strokeWeight:3, strokeOpacity:0.5,fillOpacity: 0.2,fillColor:'white'});                                     
	
    
        
   map.addOverlay(<?=$rows[0]?>);   
	<?=$rows[0]?>.addEventListener('click', function(e){
      
 		var infoWindow = new BMap.InfoWindow(<?=$rows[0]?>info);                                                                                             
 		 map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
		 });     
          
		
	<?
        $lvjq=$rows[4];
    }//-------------------------------------------------------------完成提取数据库数据,提取坐标数据并绘制景区地图------------------------------------------------------
       
      
    
   //$cnt5m=array();
   //--------------------------------------------------------------------提取5分钟数据---------------------------------------------------------------------------------------------
    $rs5m=mysql_query("select * from 5m".$jq." where time between '".$getDate." 07:00:00' and '".$getDate." 22:00:00'",$link);

    while ($rows5m = mysql_fetch_array($rs5m)) {
       $tme=explode(" ",$rows5m[2]);	
   	   $x5m=$x5m."'".substr($tme[1],0,5)."',";
       $cnt5m=$cnt5m."'".$rows5m[3]."',";
       $last=$rows5m[3];
         } 
    
 //--------------------------------------------------------------------提取1小时数据---------------------------------------------------------------------------------------------   
    $rs1h=mysql_query("select * from 1hcnt where areaid='".$jq."'and time between '".$getDate." 07:00:00' and '".$getDate." 22:00:00'",$link);

    while ($rows1h = mysql_fetch_array($rs1h)) {
       $t1h=explode(" ",$rows1h[2]);
       if(substr($t1h[1],0,2)<>"00"){
   	   $x1h=$x1h."'".(number_format(substr($t1h[1],0,2))-1)."到".number_format(substr($t1h[1],0,2))."点',";   	 
       $cnt1h=$cnt1h."'".$rows1h[3]."',";}
         $last1h=$rows1h[3];
         }   
 /*-------------------------------------------------------------------提取天气数据-----------------------------------
  switch ($jq){
      case 10154||10160
          : $zhen="桂城";
  break;
      case 10155: $zhen="九江";     
  break; 
      case 10156||10159: $zhen="里水";
  break;     
      case 10158||10161||10164: $zhen="西樵";     
  break;       
  }
   $rstq=mysql_query("select * from 1hweather where zhenjie='".$zhen."'and time between '".$getDate." 08:00:00' and '".$getDate." 22:00:00'",$link);
       while ($rowstq = mysql_fetch_array($rstq)) {
           $tme=explode(" ",$rowstq[1]);
           if($sj==""){$sj="0,";}
           if($wd==""){$wd="0,";}
           if($wd==""){$wd="暂无,";}
           $sj=$sj ."'".substr($tme[1],0,5)."',";
           $wd=$wd ."'".$rowstq[3]."',";
           $tq=$tq ."'".$rowstq[4]."',";
       }*/
?>

        
       document.getElementById("cntnow").innerHTML=document.getElementById("cntnow").innerHTML + "<?=$lvjq."<br>日期：".$getDate."<br>实时人数：".$last."<br>近1小时客流：".$last1h?> "  
// -------------------------------------------------------------年龄统计-------------------------------------------------     


var chartDom = document.getElementById('age');
var myChart = echarts.init(chartDom);
var option;

option = {
   tooltip: {
    trigger: 'item',
    formatter: '{a} <br/>{b} : {c} ({d}%)'
  },  
  
  toolbox: {
    show: false,
    feature: {
      mark: { show: true },
      dataView: { show: true, readOnly: false },
      restore: { show: true },
      saveAsImage: { show: true }
    }
  },
  series: [
    {
      name: '年龄统计',
      type: 'pie',
      radius: [30, 130],
      center: ['50%', '50%'],
      roseType: 'area',
      itemStyle: {
        borderRadius: 8
      },
  <? 
    ?>
      data: [
      <? $rsage=mysql_query("select age, cnt from ageday where areaid='".$jq."' and time=(select time from ageday  where areaid='".$jq."' order by time desc limit 0,1) order by cnt desc",$link);    
         while ($rowsage = mysql_fetch_array($rsage)) {?>
        { value:<?=ceil($rowsage[1]*$last1h)?>, name: '<?=substr($rowsage[0],9,5)?>' },
        <? ;}?>
      ]
    }
  ]
};

option && myChart.setOption(option);
                
// -------------------------------------------------------------性别统计-------------------------------------------------     


var chartDom = document.getElementById('gender');
var myChart = echarts.init(chartDom);
var option;

option = {
   tooltip: {
    trigger: 'item',
    formatter: '{a} <br/>{b} : {c} ({d}%)'
  },  
  
  toolbox: {
    show: false,
    feature: {
      mark: { show: true },
      dataView: { show: true, readOnly: false },
      restore: { show: true },
      saveAsImage: { show: true }
    }
  },
  series: [
    {
      name: '性别统计',
      type: 'pie',
      radius: [30, 100],
      center: ['50%', '50%'],
      roseType: 'area',
      itemStyle: {
        borderRadius: 8
      },
  <? 
    ?>
      data: [
      <? $rsgender=mysql_query("select gender, cnt from genderday where areaid='".$jq."' order by time desc limit 0, 2",$link);    
         while ($rowsgend = mysql_fetch_array($rsgender)) {?>
        { value:<?=ceil($rowsgend[1]*$last1h)?>, name: '<?=$rowsgend[0]?>' },
        <? ;}?>
      ]
    }
  ]
};

option && myChart.setOption(option);
        
        
 // -------------------------------------------------------------5分钟客流量面积图-------------------------------------------------  
 

var dom = document.getElementById("5m");
var myChart = echarts.init(dom);
var app = {};

var option;




option = {
    
    
  tooltip: {
    trigger: 'axis',
    
  },
  title: {
    left: 'center',
    text: '5分钟客流量'
  },
  toolbox: {
     show:false,
    feature: {
      dataZoom: {
        yAxisIndex: 'none'
      },
      restore: {},
      saveAsImage: {}
    }
  },
    
  xAxis: {
    type: 'category',
    boundaryGap: false,
    data:  [<?=$x5m;?>],
  },
  yAxis: {
   
  },
    
  dataZoom: [
    {
      type: 'inside',
      start: 90,
      end: 100               //--------------------短X轴占长X轴比例
    },
    {
      start: 0,
      end: 100
    }
  ],
    
  series: [
    {
      name: '人数',
      type: 'line',
      
    
      areaStyle: {
        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [    //表格渐变色 方向从上到下
          {
            offset: 1,
            color: 'rgb(84,112,198)'
          },
          {
            offset: 0,
            color: 'rgb(189,215,238)'
          }
        ])
      },
      data: [<?=$cnt5m;?>],
    }
  ]
};

if (option && typeof option === 'object') {
    myChart.setOption(option);
}
 

 // -------------------------------------------------------------1小时客流量柱形图-------------------------------------------------
      var myChart = echarts.init(document.getElementById('1h'));

      // 指定图表的配置项和数据
      var option = {
        title: {
          left:"center",
          text: '1小时客流量'
        },

        tooltip: {
        },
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
       
 

 // -------------------------------------------------------------天气图-------------------------------------------------
      var myChart = echarts.init(document.getElementById('tq'));

      // 指定图表的配置项和数据
      var option = {
        title: {
          left:"center",
          text: '天气情况'
        },

        tooltip: { data:[<?=$tq;?>],
        },
       
        xAxis: {
          data: [<?=$sj;?>],
          
 		
        },
        yAxis: {},
        series: [
          {
            name: '温度',
            type: 'bar',
            data: [<?=$wd;?>]
          }
        
        ]
      };

      // 使用刚指定的配置项和数据显示图表。
      myChart.setOption(option);
       

        
         
        
</script>
 
</body>
</html>

  
 
