<?@session_start();

include '../../open33db.php';

$jq="10156";
//if($jq=="10140"){$sz=13;}else{$sz=14;}
if($_GET['getdate']==""){$getDate=date('Y-m-d');}else{$getDate=$_GET['getdate'];}

$ystDate=date("Y-m-d",strtotime("-1 day"));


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

	


//--------------------------------------------------------------------提取景区一周人口数据---------------------------------------------------------------------------------------------   
     $queryCnt="select time, sum(cnt) from 1dstay where areaid='".$jq."' and time between '"
     .date("Y-m-d",strtotime(date($getDate) . " - 6 day"))."' and '".date("Y-m-d",strtotime(date($getDate) . " +1 day"))."' group by time";
                                                                             
            
    $cnt1d=mysql_query($queryCnt,$link);

   while ($rcnt1d = mysql_fetch_array($cnt1d)) {
        $days=explode(" ",$rcnt1d[0]);	
   	  	 $days1=$days1."'".$days[0]."',";   	
     	 $daycnts=$daycnts."'".ceil($rcnt1d[1]*0.95715)."',"; 
         $yedCnts=$rcnt1d[1]; //-------------全日stay人口总数
          }   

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
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>梦里水乡客流</title>
    <script type="text/javascript" src="js/jquery.js"></script>
    
    <link rel="stylesheet" href="css/comon1.css" />
  </head>
    
  <style>
      .alltitle{ font-size:30px; color:#fff; text-align:center; line-height: .5rem;}
      .allnav{height:400px; border: 0px solid white;}
      .nav{background-color: black;position:absolute;height:5%;top:0%;overflow: hidden;text-align:center;opacity:0.5;color:white;border-style:solid; border-width:2px; border-color:white;font-size:40px}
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
  <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>  
  <script type="text/javascript" src="js/echarts.min.js"></script>
  <script language="JavaScript" src=""></script>
      <script type="text/javascript" src="../../echarts/guangdong.js"></script>
    <script type="text/javascript" src="js/area_echarts.js"></script>  
    
    
    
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
            <div class="map3"><img src="images/map.png" /></div>
            <div class="map4" id="main"></div>
          </div>
        <br>
	 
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
        
          <div class="boxall" >
            <div class="alltitle">5分钟客流</div>  
            <div class="allnav" id="5m"></div>
            
          </div>
                <br>
          <div class="boxall" >
            <div class="alltitle">1小时客流</div>
            <div class="allnav" id="1h" style=''></div>
            
          </div>
                <br>
           <div class="boxall" style="height: 400px">
  		<ul class="clearfix" style="height:400px; border: 0px solid white;">
       <li>
       
          
            <div class="allnav" style="position:absolute; left:0;width:50%" id="age"></div>
            <div class="allnav" style="position:absolute; left:50%;width:50%" id="gender"></div>
          
         
        </li>

         </ul>
 </div>
          <div class="boxall" style="">
            <div class="alltitle">近一周客流量</div>
            <div class="allnav" id="weekstat"></div>
           
          </div>
         
         
    </div>
    
      </body>
</html>

 
	<script type="text/javascript">

 // ------------------------------------------------------------客流量条形图-------------------------------------------------
      var myChart = echarts.init(document.getElementById('weekstat'));

     

     option = {
         
   textStyle: {
            color: '#fff',
			fontSize:'30',
        },  
         
  tooltip: {
    trigger: 'axis',
     textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '35',
                },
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
    axisLabel: {fontSize:'20',},        
    type: 'value'
  },
         
  yAxis: {
    type: 'category',
    axisLabel: {fontSize:'20',},  
    data: [<?=$days1;?>]
  },
  series: {
		name: '',
		
		type: 'bar',
		stack: 'total',
		
      	label:{
            textStyle: {
            color: '#fff',
			fontSize:'30',
       					 },
        
            },
      
      	itemStyle: {
            normal: {
                color:'#27d08a',
                opacity: 1,
				barBorderRadius: 5,
            },
        },
      
		emphasis: {
        focus: 'series'
      },
      data: [<?=$daycnts;?>]
    },

};
     
        
      // 使用刚指定的配置项和数据显示图表。
      myChart.setOption(option);
       
 

  
//--------------------------------------------------------------------------年龄分布----------------------------------------------    
var dom = document.getElementById("age");
var myChart = echarts.init(dom);
var app = {};
var option;
     
 option = {
   
	    title: [{
        text: '年龄分布',
         left: 'center',
        textStyle: {
            color: '#fff',
			fontSize:'16'
        }
        }],
    tooltip: {
        trigger: 'item',
         textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '35',
                },
        formatter: "{a} <br/>{b}: {c} ({d}%)",
	position:function(p){   //其中p为当前鼠标的位置
            return [p[0] + 10, p[1] - 10];
        }
    },
     
    
    series: 
        {
        	name:'年龄分布',
            type:'pie',
			center: ['50%', '60%'],
            radius: ['40%', '70%'],
            color: ['#065aab', '#066eab', '#0682ab', '#0696ab', '#06a0ab','#06b4ab','#06c8ab','#06dcab','#06f0ab'],	
            data:[
               <? $rsage=mysql_query("select age, cnt from agehour where areaid='".$jq."' and time=(select time from agehour  where areaid='".$jq."' order by time desc limit 0,1) order by cnt desc",$link);    
         		while ($rowsage = mysql_fetch_array($rsage)) {?>
        		{ value:<?=ceil($rowsage[1]*$last1h)?>, name: '<?=substr($rowsage[0],9,5)?>' },
        		<? ;}?>
           		 ],
            
            label:{
            textStyle: {
            color: '#fff',
			fontSize:'20',
            
       					 },
            },
        }
    
};

if (option && typeof option === 'object') {
    myChart.setOption(option);
}

     
 
    
var dom = document.getElementById("gender");
var myChart = echarts.init(dom);
var app = {};
var option;
     
option = {
   
	    title: {
        text: '性别',
        left: 'center',
        textStyle: {
            color: '#fff',
			fontSize:'16'
        }

    },
    tooltip: {
        trigger: 'item',
        formatter: "{a} <br/>{b}: {c} ({d}%)",
         textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '35',
                },
		position:function(p){   //其中p为当前鼠标的位置
            return [p[0] + 10, p[1] - 10];
    	    }
   		 },
	
    
    series: [
        {
        	name:'年龄分布',
            type:'pie',
			center: ['50%', '60%'],
            radius: ['40%', '70%'],
            color: ['#065aab', '#066eab', '#0682ab', '#0696ab', '#06a0ab','#06b4ab','#06c8ab','#06dcab','#06f0ab'],	
			
			
            data:[
                <? $rsgender=mysql_query("select gender, cnt from genderhour where areaid='".$jq."' order by time desc limit 0, 2",$link);    
        			 while ($rowsgend = mysql_fetch_array($rsgender)) {?>
        	{ value:<?=ceil($rowsgend[1]*$last1h)?>, name: '<?=$rowsgend[0]?>' },
       		 <? ;}?>
          		  ],
            
            label:{
            textStyle: {
            color: '#fff',
			fontSize:'20',
       					 },
            },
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
    
    grid: {           //-----------------------------------控制图例在DIV大小
        left: '2%',
		top:'10px',
        right: '5%',
        bottom: '2%',
       containLabel: true
    }, 
    
  tooltip: {
    trigger: 'axis',
     textStyle: {
 					color: "rgba(255,255,255,.6)",
                    fontSize: '35',
                },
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
 					color: "rgba(255,255,255,1)",
                    fontSize: '20',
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
 					color: "rgba(255,255,255,1)",
                    fontSize: '20',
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
 var myChart = echarts.init(document.getElementById('1h'));

       option = {
      
  //  backgroundColor: '#00265f',
    tooltip: {
        trigger: 'axis',
        axisPointer: { type: 'shadow'},
        textStyle: {
 					color: "rgba(255,255,255,1)",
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
                color: "rgba(255,255,255,1)",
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
 					color: "rgba(255,255,255,1)",
                    fontSize: '20',
                },
            },
    }],
    yAxis: [{
        type: 'value',
        axisLabel: {
           //formatter: '{value} %'
			show:true,
			 textStyle: {
 					color: "rgba(255,255,255,1)",
                    fontSize: '20',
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
               color: "rgba(255,255,255,0.1)",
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
                 label: {//--------------------------------单独设置梦里水乡名称在坐标点右边
		                normal: {
                            position: 'right',
                        }
                   			},   //--------------------------------单独设置梦里水乡名称在坐标点右边    
		        value: [113.158,23.1963, 100],
		    },
          
                    
		]
		
		let LableData = [
		     {
		    name: "梦里水乡景区",
		    coords: [
		        [113.158,23.1963, 100],
		        [113.258,23.1743, 100]
		    ], // 线条位置[开始位置，结束位置]
		    value: [1021, 120],           
			},
           
		];
        
        
        option = {
            title: {
                text: '',
                x:'center'
            },
            
               /*背景地图 backgroundColor: '#000f1e',*/
		    geo: {
		        map: '南海',
		        aspectScale: 0.85,
		        layoutCenter: ["60%", "45%"], //地图位置
		        layoutSize: '90%',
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
		            layoutCenter: ["60%", "45%"], //地图位置
		            layoutSize: '90%',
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
		        
		        {

		            type: 'lines',
                    show: false,
		            zlevel: 3,
		            symbol: 'circle',
		            symbolSize: [5, 5],
		            color: '#ff8003',
		            opacity: 1,
		            label: {
		                show: false,  //-----------------------------------显示数据标签
		                padding: [10, 20],
		                color: '#fff',
		                backgroundColor: "#1a3961",
                         borderColor: '#aee9fb',
		                borderWidth: 1,
		                borderRadius: 6,
		                formatter(params) {

		                    //let arr = [params.name, "实时客流：" + params.value[1] + "人", "近一小时客流：" + params.value[0] + "人"];
                            arr = ["实时客流：" + params.value[1] + "人", "近一小时客流：" + params.value[0] + "人"];
		                    return arr.join("\n")
		                },
		                textStyle: {
                            
		                    align: 'left',
		                    lineHeight: 20,
                            fontSize:20,
		                    
		                }
		                /* normal: {

		                     textStyle: {
		                         color: '#fff',
		                         fontSize: 9,
		                     },
		                     formatter (value){
		                         return value.data.value[2]
		                     },

		                 }*/
		            },
		            lineStyle: {
		                type: 'solid',
		                color: '#fff',
		                width: 0.5,
		                opacity: 1,

		            },
		            data: [],//LableData,


		        },
            ],
            
            
            
        };
    
        chart.setOption(option);
});
                
    </script>
