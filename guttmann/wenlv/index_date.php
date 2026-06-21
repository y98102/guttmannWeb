<?@session_start();

include '../open33db.php';

if($_GET['jq']<>""){$jq=$_GET['jq'];}else{$jq="10164";}
if($jq<10154||$jq>10165){$jq="10164";}
//if($jq=="10140"){$sz=13;}else{$sz=14;}
if($_GET['getdate']==""){$getDate=date('Y-m-d');}else{$getDate=date($_GET['getdate']);}
$ystDate=date("Y-m-d",strtotime("-1 day"));
if($getDate>=date('Y-m-d')){$showDate=$ystDate;}else{$showDate=$getDate;}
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

   全域旅游每日数据
    
    </title>
</head>
<body>

    <div id="cntnow" style="position:absolute;top:30;width:150;left:30;z-index:20;text-align:center;background-color:white;border-radius:5px;border-style:solid; border-width:2px; border-color:red">
    </div>
    
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
        <div id="map" style=""></div>
	</div>
   
    <div id="result">     
	 	<div id="weekstat" class="echarts"></div>
     	<!--<div id="1h" class="echarts"></div>-->
        <div id="sjly" class="echarts" ></div>
         <div id="snly" class="echarts" ></div>
        <!--div id="lytj" class="echarts" > </div-->
	</div>
    
    <div class="nav" id="bt1" style="left:0;width:33%" onclick="showmenu(bt1,1)" >实时数据</div>
    <div class="nav" id="bt2" style="left:33%;width:34%"  onclick="showmenu(bt2,1)">日数据</div>
    <div class="nav" id="bt3" style="left:67%;width:33%"  onclick="showmenu(bt3,1)">日阶段数据</div> 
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
    <div class="menu" id="menu2" style="position:absolute;top:25%;height:50%;left:10%;width:80%;display:none;"><br>
        
        请选择日期：<input type="date" id="cdar" value="<?=date('Y-m-d',strtotime('-1 day'))?>"><br><br>
        
         
        
        
        <button id="xqs" class="tzrjq" onclick="chooseDate('10161')">西樵山</button>
        
     <button id="slw" class="tzrjq"  onclick="chooseDate('10158')">森林湾</button><br>
    
<button id="yqj" class="tzrjq"  onclick="chooseDate('10160')">玉器街 </button>  
<button id="ysc" class="tzrjq"  onclick="chooseDate('10159')">影视城</button> <br>
<button id="mlsx"  class="tzrjq"  onclick="chooseDate('10156')">梦里水乡</button>
<button id="jjsz"  class="tzrjq"  onclick="chooseDate('10155')">九江双蒸</button>  <br> 
     
<button id="flls"  class="tzrjq"  onclick="chooseDate('10154')">佛罗伦萨</button> 
     
<button id="yyh" class="tzrjq"  onclick="chooseDate('10164')">听音湖</button>  <br>
     
        
        
 
    <div class="menu" id="menu3" style="left:20%;width:60%;display:none;"></div>

		
 <script>
     function clickmenu(id){
     document.getElementById(id).style.background="grey"
     window.location.href='index.php?jq='+id+ "&getdate="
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
    case bt3:
         document.getElementById("menu1").style.display="none";
         document.getElementById("menu2").style.display="none"; 
         // if(document.getElementById("menu3").style.display=="none"){document.getElementById("menu3").style.display="block"}else{document.getElementById("menu3").style.display="none"}  
         window.location.href='mobile/11点到11点.php'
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
    

 //--------------------------------------------------------------------提取景区一周人口数据---------------------------------------------------------------------------------------------   
     $queryCnt="select time, sum(cnt) from 1dstay where areaid='".$jq."' and time between '"
     .date("Y-m-d",strtotime(date($getDate) . " - 6 day"))."' and '".date("Y-m-d",strtotime(date($getDate) . " +1 day"))."' group by time";
                                                                             
            
    $cnt1d=mysql_query($queryCnt,$link);

   while ($rcnt1d = mysql_fetch_array($cnt1d)) {
        $days=explode(" ",$rcnt1d[0]);	
   	  	 $days1=$days1."'".$days[0]."',";   	
     	 $daycnts=$daycnts."'".$rcnt1d[1]."',"; 
         $yedCnts=$rcnt1d[1]; //-------------全日stay人口总数
          }   
      
   //--------------------------------------------------------------------提取最新来源数据--------- $yedCnts stay总人数------------------------------------------------------------------------------------   
  	      $nday=mysql_query("select time from 1dsource where areaid='".$jq."' order by time desc limit 1",$link);//-------------------------------获取最新一天是今天、前天还是哪天
   	$nday1 = mysql_fetch_row($nday);
    $nday2=explode(" ",$nday1[0]);
      
 	if(strtotime($getDate)>=strtotime($nday2[0])){$sourceDate=$nday2[0];}else{$sourceDate=$getDate;}
     
        
    //--------------------------------------------------------------------提取省际来源数据----------------------$cntAllDay 总人数-----------------------------------------------------------------------       
    	$cntAllDay_qy="select sum(cnt) from 1dsource where areaid='".$jq."' and time like '%".$sourceDate."%'";
        $cntAllDay_rs=mysql_query($cntAllDay_qy,$link);
        $cntAllDay= mysql_fetch_array($cntAllDay_rs);    
        $bili=$yedCnts/$cntAllDay[0];                                                                                                                        
        
        $myquery="select * from 1dsource where areaid='".$jq."' and time like '%".$sourceDate."%'";
        $rssj=mysql_query($myquery,$link);
      	$sumgj=0;
         while ($rowsly = mysql_fetch_array($rssj)) {
        switch ($rowsly[4])
			{
            case $rowsly[4]==1||$rowsly[4]==5:
             
            $sumfs = $sumfs  + round($rowsly[5]*$bili,0);    
  			$gsblsn = $gsblsn . "{name:'佛山市',value:".$sumfs.",'color': '#f00',},";
        	 
 		 break;      
			case $rowsly[4]==2:
  			 if($snbigNo<round($rowsly[5]*$bili,0)){$snbigNo=round($rowsly[5]*$bili,0);}//获取省内人口最大值
        	$sumsn+= round($rowsly[5]*$bili,0);
             $gsblsn = $gsblsn . "{name:'".$rowsly[3]."市',value:".round($rowsly[5]*$bili,0)."},";
        	 
 		 break;  
                
              case 3:
  			if($sjbigNo<round($rowsly[5]*$bili,0)){$sjbigNo=round($rowsly[5]*$bili,0);}//获取省际人口最大值
            $sumsj+= (round($rowsly[5]*$bili,0));
        	$gsbl = $gsbl . "{name:'".$rowsly[3]."',value:".round($rowsly[5]*$bili,0)."},";
 		 break;    
		  
			case 4:
  			 if($gjbigNo<round($rowsly[5]*$bili,0)){$gjbigNo=round($rowsly[5]*$bili,0);}//获取国际人口最大值
                
        	 $sumgj += round($rowsly[5]*$bili,0);
        	 $gsblgj = $gsblgj . "{name:'".$rowsly[3]."',value:".round($rowsly[5]*$bili,0)."},";
 		 break;  
                
			} 
             //$sumfs = 1-$sumsn-$sumsj;
            // $cntAllDay=$cntAllDay+$rowsly[5];  //-----------------------source总人数
        }
   		  
    $gsbl  = $gsbl  . "{name:'广东',value:".$sumsn."},";

 ?>
        
       document.getElementById("cntnow").innerHTML=document.getElementById("cntnow").innerHTML + "<?=$lvjq."<br>日期：".$showDate."<br>全日客流：".  $yedCnts  ?> "  
        


 // ------------------------------------------------------------客流量条形图-------------------------------------------------
      var myChart = echarts.init(document.getElementById('weekstat'));

     

     option = {
         
     title : {
            text: '每日人数',
           
            x:'center',
            textStyle: {
            "fontSize":23,
        }
     },      
  tooltip: {
    trigger: 'axis',
    axisPointer: {
      // Use axis to trigger tooltip
      type: 'shadow' // 'shadow' as default; can also be 'line' or 'shadow'
    }
  },

  grid: {
    left: '3%',
    right: '4%',
    bottom: '3%',
    containLabel: true
  },
  xAxis: {
    type: 'value'
  },
  yAxis: {
    type: 'category',
    data: [<?=$days1;?>]
  },
  series: [
    {
      name: '',
      type: 'bar',
      stack: 'total',
      label: {
        show: false
      },
      emphasis: {
        focus: 'series'
      },
      data: [<?=$daycnts;?>]
    },
    
  ]
};
        
      // 使用刚指定的配置项和数据显示图表。
      myChart.setOption(option);
       
 

        
        /* -------------------------------------------------------------来源统计-------------------------------------------------     
        var myChart = echarts.init(document.getElementById('lytj'));        
        
       

var option;

option = {
  title: {
    text: '来源地统计',
    
    left: 'center'
  },

      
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
      name: '来源地统计',
      type: 'pie',
      radius: [20, 140],
      center: ['50%', '50%'],
      roseType: 'area',
      itemStyle: {
        borderRadius: 5
      },
        top:"20%",
      data: [
        { value: < ????????????=$sumfs?>, name: '本地' },
        { value: < ???????????=$sumsn?>, name: '省内' },
        { value: < ????????????=$sumsj?>, name: '省际' },
      
 
        
      ]
    }
  ]
};

option && myChart.setOption(option);
*/
        
 // -------------------------------------------------------------省内来源地地图-------------------------------------------------     
        var myChart = echarts.init(document.getElementById('snly'));
    var option = {
        
        title : {
            text: '省内来源',
            subtext:'取数日期：<?= $gshowDate?>',
            x:'center',
            textStyle: {
            "fontSize":28,
        }
          
        },
        tooltip : {//提示框组件。
            trigger: 'item',//数据项图形触发，主要在散点图，饼图等无类目轴的图表中使用。
            textStyle: {
            "fontSize":28,
        }
        },
       

        visualMap: {//颜色的设置  dataRange
                        
			 show: true,
            x: 'left',
            y: 'center',        
            min: 0,
            max: <?=$snbigNo?>,
            calculable : true,//颜色呈条状
            text:['高','低'],// 文本，默认为数值文本
            color: [ 'rgb(84,112,198)', 'rgb(255,255,255)']
        },
     
       
        series : [
            {
                name: '人数',
                type: 'map',
                mapType: '广东',
                roam: false,//是否开启鼠标缩放和平移漫游
                itemStyle:{//地图区域的多边形 图形样式
                   
                    emphasis:{//是图形在高亮状态下的样式,比如在鼠标悬浮或者图例联动高亮时
                        label:{show:true}
                    }
                },
                top:"20%",//组件距离容器的距离
                data:[
                  <?=$gsblsn?>
                ]
            }
        ]
    };
    myChart.setOption(option);
    myChart.resize();
   

      
 // -------------------------------------------------------------省级来源地地图-------------------------------------------------  
  var myChart = echarts.init(document.getElementById('sjly'));
    var option = {
        
        title : {
            text: '省际来源',
             subtext:'取数日期：<?= $showDate?>',
            x:'center',
            textStyle: {
            "fontSize":28,
        }
          
        },
        tooltip : {//提示框组件。
            trigger: 'item',//数据项图形触发，主要在散点图，饼图等无类目轴的图表中使用。
            textStyle: {
            "fontSize":28,
        }
        },
       
        visualMap: {//颜色的设置  dataRange
                        
			 show: true,
            x: 'left',
            y: 'center',        
            min: 0,
            max: <?=$sjbigNo?>,
            calculable : true,//颜色呈条状
            text:['高','低'],// 文本，默认为数值文本
            color: [ 'rgb(84,112,198)',  'rgb(189,215,238)']
        },
     
       
        series : [
            {
                name: '人数',
                type: 'map',
                mapType: 'china',
                roam: false,//是否开启鼠标缩放和平移漫游
                itemStyle:{//地图区域的多边形 图形样式
                   
                    emphasis:{//是图形在高亮状态下的样式,比如在鼠标悬浮或者图例联动高亮时
                        label:{show:true}
                    }
                },
                top:"5%",//组件距离容器的距离
                data:[
                  <?=$gsbl?>
                ]
            }
        ]
    };
    myChart.setOption(option);
    myChart.resize();
    myChart.on('mouseover', function (params) {
        var dataIndex = params.dataIndex;
        console.log(params);
    });
        
        

 
        
         
        
</script>
    </div>
</body>
</html>

  
 
