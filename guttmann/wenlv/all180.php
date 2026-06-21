<?@session_start();

include '../openyddb.php';

if($_GET['jq']<>""){$jq=$_GET['jq'];}else{$jq="10164";}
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

#allmap {margin-right: 300px;margin-right: 0px;height: 0%;overflow: hidden;}
#result {position:absolute;top:0%;height:100% ;width:100%;overflow-x: hidden; overflow-y: auto;border-style:solid; border-width:1px; border-color:white}
.BMap_cpyCtrl{display:none;}     .anchorBL {display: none;} 
.menu{background-color:black;color:white;position:absolute;bottom:5%;height:70%;overflow: hidden;text-align:center;opacity:0.8;color:white;z-index:1;}
.echarts {border:1px dotted #999;width: 100%;height:300px;overflow-y:scroll;}
.nav{background-color: black;position:absolute;height:5%;top:95%;overflow: hidden;text-align:center;opacity:0.5;color:white;border-style:solid; border-width:2px; border-color:white;}
.keyton{position:relative; height:20%;width:100%;}  
.cdar{display: block;} 

    
</style>
    	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    	 <script type="text/javascript" src="../echarts/echarts.min.js"></script>
         <script type="text/javascript" src="../echarts/china.js"></script>
         <script type="text/javascript" src="../echarts/guangdong.js"></script>

<title>

   全域旅游（180）
    
    </title>
</head>
<body>

 
 
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
        <div id="map" style=""></div>
	</div>
 
    <div id="result">     
	 	<div id="5m" class="echarts"></div>
     	<div id="1h" class="echarts"></div>
        <div id="age" class="echarts" ></div>
       <div id="gender" class="echarts" ></div>
      
	</div>
    
    <div class="nav" id="bt1" style="left:0;width:33%" onclick="showmenu(bt1,1)" ontouchend="recovermenu(this)">实时数据</div>
    <div class="nav" id="bt2" style="left:33%;width:34%" onclick="showmenu(bt2,1)" ontouchend="recovermenu(this)">日数据</div>
    <div class="nav" id="bt3" style="left:67%;width:33%" ontouchstart="showmenu(bt3,1)"ontouchend="recovermenu(this)">报告数据</div> 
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
    <div class="menu" id="menu2" style="top:25%;height:20%;left:10%;width:80%;display:none;"><br>请选择日期：<input type="date" id="cdar" value="<?=date('Y-m-d')?>"><br><br>
    <input type="button" id="chooseDate" value="确定"  style="height:20%;width:40%" onclick="chooseDate()"></div>
    <div class="menu" id="menu3" style="left:20%;width:60%;display:none;"></div>

		
 <script>
     function clickmenu(id){
     document.getElementById(id).style.background="grey"
     window.location.href='all180.php?jq='+id+ "&getdate="
     }
     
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
        window.location.href='index_date.php?jq=<?=$jq?>&getdate='+document.getElementById("cdar").value
        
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
  
          
		
	<?
        $lvjq=$rows[4];
    }//-------------------------------------------------------------完成提取数据库数据,提取坐标数据并绘制景区地图------------------------------------------------------
    
    
   //$cnt5m=array();
   //--------------------------------------------------------------------提取5分钟数据---------------------------------------------------------------------------------------------
    $rs5m=mysql_query("select * from 5m".$jq." where  month(time)> 5  and hour(time) between '07' and '21'",$link);

    while ($rows5m = mysql_fetch_array($rs5m)) {
       
   	   $x5m=$x5m."'".$rows5m[2]."',";
       $cnt5m=$cnt5m."'".$rows5m[3]."',";
       $last=$rows5m[3];
         } 
    
 //--------------------------------------------------------------------提取1小时数据---------------------------------------------------------------------------------------------   
    $rs1h=mysql_query("select * from 1hcnt where areaid='".$jq."'and month(time)> 5 and hour(time) between '07' and '22'",$link);

    while ($rows1h = mysql_fetch_array($rs1h)) {
      
     
   	   $x1h=$x1h."'".$rows1h[2]."',";   	 
       $cnt1h=$cnt1h."'".$rows1h[3]."',";}
         $last1h=$rows1h[3];
   
                                                                                                              
     //--------------------------------------------------------------------提取景区日人口数据---------------------------------------------------------------------------------------------   
     $queryCnt="select time, sum(cnt) from 1dstay where areaid='".$jq."' and month(time)> 5 and stayTimeSpan between '1' and '5' group by time";
                                                                             
            
    $cnt1d=mysql_query($queryCnt,$link);

   while ($rcnt1d = mysql_fetch_array($cnt1d)) {
        $days=explode(" ",$rcnt1d[0]);	
   	  	 $days1=$days1."'".$days[0]."',";   	
     	 $daycnts=$daycnts."'".$rcnt1d[1]."',"; 
         $yedCnts=$rcnt1d[1]; //-------------全日stay人口总数
          }   
                                                                                                                
        
?>

        
                
// -------------------------------------------------------------全日统计-------------------------------------------------     



var dom = document.getElementById("age");
var myChart = echarts.init(dom);
var app = {};

var option;




option = {
    
    
  tooltip: {
    trigger: 'axis',
    
  },
  title: {
    left: 'center',
    text: '全日客流量'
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
    data: [<?=$days1;?>],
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
      data: [<?=$daycnts;?>],
    }
  ]
};

if (option && typeof option === 'object') {
    myChart.setOption(option);
}
 
        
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
    text: '<?=$lvjq?>5分钟客流量'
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
     
 
var dom = document.getElementById("1h");
var myChart = echarts.init(dom);
var app = {};

var option;




option = {
    
    
  tooltip: {
    trigger: 'axis',
    
  },
  title: {
    left: 'center',
    text: '1小时客流量'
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
    data: [<?=$x1h;?>],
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
      data:  [<?=$cnt1h;?>],
    }
  ]
};

if (option && typeof option === 'object') {
    myChart.setOption(option);
}
 

        
         
        
</script>
 
</body>
</html>

  
 
