<?@session_start();

include '../../open33db.php';

if($_GET['jq']<>""){$jq=$_GET['jq'];}else{$jq="10164";}
if($jq<10154||$jq>10165){$jq="10161";}
//if($jq=="10140"){$sz=13;}else{$sz=14;}
if($_GET['getdate']==""){$getDate=date('Y-m-d');}else{$getDate=$_GET['getdate'];}

$ystDate=date("Y-m-d",strtotime("-1 day"));

switch ($jq) {
  case '10161':
    $jqn = '西樵山';
    break;
  case '10158':
    $jqn = '南海湾森林公园';
    break;
  case '10160':
    $jqn = '平洲玉器街';
    break;
  case '10159':
    $jqn = '南海影视城';
    break;
  case '10156':
    $jqn = '梦里水乡';
    break;
  case '10155':
    $jqn = '九江双蒸博物馆';
    break;
  case '10154':
    $jqn = '佛罗伦萨小镇';
    break;
  case '10164':
    $jqn = '听音湖';
    break;
  default:
    $jqn = '未知景区';
    break;
}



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
   	   $x1h=$x1h."'".(number_format(substr($t1h[1],0,2))-1)."-".number_format(substr($t1h[1],0,2))."点',";   	 
       $cnt1h=$cnt1h."'".$rows1h[3]."',";}
         $last1h=$rows1h[3];
         }   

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
 

?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title><?=$jqn?>景区客流</title>
    <script type="text/javascript" src="js/jquery.js"></script>
    
    <link rel="stylesheet" href="css/comon1.css" />
  </head>
    
  <style>
      .alltitle{ font-size:30px; color:#fff; text-align:center; line-height: .5rem;}
      .allnav{height:300px; border: 0px solid white;}
      .boxall{ border: 1px solid rgba(25,186,139,.17); padding:0 .2rem .4rem .15rem;  background: rgba(255,255,255,.04) url(../images/line.png); background-size: 100% auto;
    position: relative; margin-top: 3px; z-index: 10;}
    </style>
    
    
    
    
  <script>
    $(window).load(function () {
      $('.loading').fadeOut()
    })

    $(document).ready(function () {
      var whei = $(window).width()
      $('html').css({ fontSize: whei / 20 })
      $(window).resize(function () {
        var whei = $(window).width()
        $('html').css({ fontSize: whei / 20 })
      })
    })
  </script>
  <script type="text/javascript" src="js/echarts.min.js"></script>
  <script language="JavaScript" src=""></script>
      <script type="text/javascript" src="../../echarts/guangdong.js"></script>
    <script type="text/javascript" src="js/area_echarts.js"></script>  
    
    <style>
        .menu{background-color:black;color:white;position:absolute;bottom:5%;height:70%;overflow: hidden;text-align:center;opacity:0.8;color:white;z-index:1;}
		.nav{background-color: black;position:absolute;height:5%;top:95%;overflow: hidden;text-align:center;opacity:0.5;color:white;border: 3px solid white;}
        .tzrjq{height:20%;width:40%;border: 1px solid;
		  background-color: transparent;
		  text-transform: uppercase;
		  font-size: 14px;
          color:white;
		  padding: 10px 20px;
		  font-weight: 300;}
        
    	.tzrjq:hover {++
          color: white;
		  border: 0;
		  background-color: #b9e769;
		  -webkit-box-shadow: 10px 10px 99px 6px rgba(185, 231, 105, 1);
		  -moz-box-shadow: 10px 10px 99px 6px rgba(185, 231, 105, 1);
		  box-shadow: 10px 10px 99px 6px rgba(185, 231, 105, 1);}
    
    </style>
    
  <body>
    <div class="canvas" style="opacity: 0.2">
      <iframe
        frameborder="0"
        src="js/index.html"
        style="width: 100%; height: 100%" >
        </iframe>
    </div>
      
      
    <div class="loading">
      <div class="loadbox"><img src="images/loading.gif" /> 页面加载中...</div>
    </div>
      
   
    <div class="mainbox" style="">

           
         
          <div class="map">
            <div class="map1"><img src="images/lbx.png" /></div>
            <div class="map2"><img src="images/jt.png" /></div>
            <div class="map3"><img src="images/map.png" /> </div>
            <div class="map4" id="main">
               
              </div>
            <!--<div style="position:absolute;border: 3px solid white;width:100px;height:20px;left:50%;top:28%;z-index:100">
                  
                </div>-->
          </div>
        <br>  <br>  <br>  <br> <br>  <br>  <br>  <br>
       <div class="bar">
             <div class="barbox2">
              <ul class="clearfix">
                <li class="pulll_left" >实时客流</li>
                <li class="pulll_left" >近1小时客流</li>
              </ul>
            </div> 
                   <br>
           <div class="barbox">
              <ul class="clearfix">
                <li class="pulll_left counter"><?=$last?></li>
                <li class="pulll_left counter"><?=$last1h?></li>
              </ul>
            </div>
                  <br>
          </div>
        
          <div class="boxall" style="height: 7rem;">
            <div class="alltitle">5分钟客流</div>  
            <div class="allnav" id="5m"></div>
            <div class="boxfoot"></div>
          </div>
                <br>
          <div class="boxall" style="height:  7rem">
            <div class="alltitle">1小时客流</div>
            <div class="allnav" id="echart2" style=''></div>
            <div class="boxfoot"></div>
          </div>
                <br>
 <ul class="clearfix">
       <li>
          <div class="boxall" style="height: 7rem">
          
            <div class="allnav" style="position:absolute; left:0;width:50%" id="age"></div>
            <div class="allnav" style="position:absolute; left:50%;width:50%" id="gender"></div>
            <div class="boxfoot"></div>
          </div>
        </li>
       
         </ul>

         
    </div>
      
    <div class="nav" id="bt1" style="left:0;width:33%" onclick="showmenu(bt1,1)" >实时数据</div>
    <div class="nav" id="bt2" style="left:33%;width:34%"  onclick="showmenu(bt2,1)">日数据</div>
    <div class="nav" id="bt3" style="left:67%;width:33%"  onclick="showmenu(bt3,1)">报告数据</div> 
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



      
 <script type="text/javascript">
  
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
         window.location.href='./report/6月.pdf'
        break;           
    
		} 
     }

     
	function chooseDate(id){
       
        window.location.href='index_date.php?jq='+id+'&getdate='+document.getElementById("cdar").value
        document.getElementById("menu2").innerHTML="正在跳转，请稍候..."
        
    }    
var chartDom = document.getElementById("age");
var myChart = echarts.init(chartDom);
var option;

option = {
    title: [{
        text: '年龄分布',
        left: 'center',
        textStyle: {
            color: '#fff',
			fontSize:'25'
       }}],
    
    
    tooltip: {
    trigger: 'item',
    formatter: '{a} <br/>{b} : {c} ({d}%)',
    textStyle: {
            color: '#fff',
			fontSize:'25'
       }    
  },  
  
 
  series: [

    {
     label: {
        
        textStyle: {
            color: '#fff',
			fontSize:'20'},
           	},          
      name: '年龄统计',
      type: 'pie',
      radius: [30, 130],
      center: ['50%', '65%'],
      roseType: 'area',
      color: ['#065aab', '#066eab', '#0682ab', '#0696ab', '#06a0ab','#06b4ab','#06c8ab','#06dcab','#06f0ab'],	  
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
      ],
        
    }
  ]
};

option && myChart.setOption(option);
                

     
 
    

var chartDom = document.getElementById('gender');
var myChart = echarts.init(chartDom);
var option;

option = {

    title: [{
        text: '性别分布',
        left: 'center',
        textStyle: {
            color: '#fff',
			fontSize:'25'
       }}], 
    
   tooltip: {
    trigger: 'item',
    formatter: '{a} <br/>{b} : {c} ({d}%)',
    textStyle: {
            color: '#fff',
			fontSize:'25'
       }
  },  
  
 
  series: [
    {
      name: '性别统计',
      type: 'pie',
      radius: [30, 100],
      center: ['50%', '50%'],
      roseType: 'area',
      color: ['#065aab', '#066eab'],  
      itemStyle: {borderRadius: 8,},
      label: {
        textStyle: {
            color: '#fff',
			fontSize:'25'},
           	},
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
    
    grid: {           //-----------------------------------控制图例在DIV大小
        left: '2%',
		top:'10px',
        right: '5%',
        bottom: '2%',
       containLabel: true
    }, 
    
  tooltip: {
    trigger: 'axis',
    
  },
 
    
    
  xAxis: {
    type: 'category',
    boundaryGap: false,
    data:  [<?=$x5m;?>],
    

      
	axisLabel:  {
                interval: 0,
               // rotate:50,
                show: true,
                splitNumber: 15,
                textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '25',
                },
            },		  
  },
    
    
  yAxis: {
      axisLine: {
            show: true,
            lineStyle: {
                color: "rgba(255,255,255,0.1)",
                width: 1,
                type: "solid"
            },
        },
       axisLabel: {
           //formatter: '{value} %'
			show:true,
			 textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '25',
                		},
       					 },
   		splitLine: {
            lineStyle: {
               color: "rgba(255,255,255,.1)",
            }
        }
 },
    
  dataZoom: [
    {
      type: 'inside',
      start: 90,
      end: 100               //--------------------短X轴占长X轴比例
    },
    {
      borderColor:"rgba(84,112,198,0.1)",//---------------边框透明  
      start: 0,
      end: 100
    }
  ],
    
    
  series: [
    {
      name: '人数',
      type: 'line',
      color:'rgba(84,112,198,0.1)',
      
    	
      areaStyle: {
          
        color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [    //表格渐变色 方向从上到下
          {
            offset: 1,
            color: 'rgba(84,112,198,0)'
          },
          {
            offset: 0,
            color: 'rgba(84,112,198,1)'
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
      
                   
//--------------------------------------------------------------------------1小时客流-----------------------------------------------------        
 var myChart = echarts.init(document.getElementById('echart2'));

       option = {
      
  //  backgroundColor: '#00265f',
    tooltip: {
        trigger: 'axis',
        axisPointer: { type: 'shadow'},
        textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '35',
                },
    },
    grid: {
        left: '0%',
		top:'10px',
        right: '0%',
        bottom: '4%',
       containLabel: true
    },
    xAxis: [
        
        {type: 'category',
      	 data:  [<?=$x1h;?>],
         axisLine: {show: true,
           lineStyle: {
                color: "rgba(255,255,255,.1)",
                width: 1,
                type: "solid"
            },
        },
		
        axisTick: {
            show: false,
        },
		axisLabel:  {
                interval: 0,
               // rotate:50,
                show: true,
                splitNumber: 15,
                textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '25',
                },
            },
    }],
    yAxis: [{
        type: 'value',
        axisLabel: {
           //formatter: '{value} %'
			show:true,
			 textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '25',
                },
        },
        axisTick: {
            show: false,
        },
        axisLine: {
            show: true,
            lineStyle: {
                color: "rgba(255,255,255,0.1)",
                width: 1,
                type: "solid"
            },
        },
        splitLine: {
            lineStyle: {
               color: "rgba(255,255,255,.1)",
            }
        }
    }],
           
      dataZoom: [
        
    { 
      type: 'inside',
      start: 50,
      end: 100               //--------------------短X轴占长X轴比例
    },
    {borderColor:"rgba(84,112,198,0.1)",
      start: 0,
      end: 100
    },
   
  ],
    
           
    series: [
		{
       
        type: 'bar',
         data: [<?=$cnt1h;?>],
        barWidth:'50%', //柱子宽度
       // barGap: 1, //柱子之间间距
        itemStyle: {
            normal: {
                color:'#27d08a',
                opacity: 1,
				barBorderRadius: 5,
            }
        }
    }
		
	]
};
      
        // 使用刚指定的配置项和数据显示图表。
        myChart.setOption(option);
        window.addEventListener("resize",function(){
            myChart.resize();
        });
    //------------------------------------------------------地图-----------------------------------------
     
        $.get('./svg/nh.json', function (cZjson) {
        echarts.registerMap('南海', cZjson);
        var chart = echarts.init(document.getElementById('main'));
        
        let data = [
            {
		        name: "梦里水乡景区",
                label: {
                    normal: { position: 'right',},
                   
                       },   //--------------------------------单独设置梦里水乡名称在坐标点右边    
		        value: [113.158,23.1963, 100],  
                 event: {
      click: function() {
        window.location.href = "https://www.baidu.com";
      }
    },  
              	id:"10156",
		    },
           {
		        name: "南海影视城",
		        value: [113.103,23.1904, 100],
                id:"10159",
		    },            
            {
		        name: "佛罗伦萨",
                 label: {//--------------------------------单独设置佛罗伦萨名称在坐标点右边
		                normal: {
                           position: 'right',
                        }
                   			},   //--------------------------------单独设置佛罗伦萨名称在坐标点右边    
		        value: [113.232,23.011, 100],
                id:"10154",
		    },
            {
		        name: "平洲玉器街",
		        value: [113.204,23.026],
                id:"10160",
		    },                
		    {
		        name: "南海湾森林生态园",
		        value: [112.887947,22.864851],
                id:"10158",
		    },
			{
		        name: "西樵山",
		        value: [112.972,22.9211],
                id:"10161",
		    },
            {
		        name: "九江双蒸博物馆",
		        value: [113.022,22.815],
                id:"10155",
		    },   
                    
		]
		
		
        
        
        option = {
            title: {
                text: '',
                x:'center'
            },
            
               /*背景地图 backgroundColor: '#000f1e',*/
		    geo: {
		        map: '南海',
		        aspectScale: 0.85,
		        layoutCenter: ["50%", "50%"], //地图位置
		        layoutSize: '100%',
		        itemStyle: {
		            normal: {
		                shadowColor: '#276fce',
		                shadowOffsetX: 0,
		                shadowOffsetY: 15,
		                opacity: 0.5,
		            },
		            emphasis: {
		                areaColor: '#276fce',

		            }
		        },
		   

		    },
            series:[
            	 {
		            type: 'map',
		            mapType: '南海',
		            aspectScale: 0.85,
		            layoutCenter: ["50%", "50%"], //地图位置
		            layoutSize: '100%',
		            zoom: 1, //当前视角的缩放比例
		            // roam: true, //是否开启平游或缩放
		            scaleLimit: { //滚轮缩放的极限控制
		                min: 1,
		                max: 2
		            },
		            itemStyle: {
		                normal: {
		                    areaColor: '#0c274b',
		                    borderColor: '#1cccff',
		                    borderWidth: 1.5


		                },
		                emphasis: {
		                    areaColor: '#02102b',
		                    label: {
		                        color: "#fff"
		                    }

		                }
		            },


		        },
		        
		        // 区域散点图
		        {
		            type: 'effectScatter',
		            coordinateSystem: 'geo',
		            zlevel: 2,
		            symbolSize: 10,
		            rippleEffect: { //坐标点动画
		                period: 3,
		                scale: 5,
		                brushType: 'fill'
		            },
		            label: {
		                normal: {
		                    show: true,
		                    position: 'left',
		                    formatter: '{b}',
		                    color: '#b3e2f2',
		                    fontWeight: "bold",
		                    fontSize: 30,
                            
		                }
		            },

		            data: data,
		            itemStyle: { //坐标点颜色
		                normal: {
		                    show: true,
		                    color: '#ff8003',
		                    shadowBlur: 20,
		                    shadowColor: '#fff'
		                },
                        
		                emphasis: {
		                    areaColor: '#f00'
		                }
		            },

		        },
		        
		       
            ],
            
            
            
        };
    
        chart.setOption(option);
        chart.on('touchend', (param) => {
    
    // x轴值: param.name
    // y轴值: param.data
    // console.log(param)

    // test
   window.location.href = 'http://www.yamain.cn/wenlv/mobile/index.php?jq='+param.data.id

});
});

    </script>
  </body>
</html>
