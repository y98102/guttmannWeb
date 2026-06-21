<?@session_start();

include '../../opendb.php';

if($_GET['jq']<>""){
    $wjq=" where area='".$_GET['jq']."'";
    $ajq=" and area='".$_GET['jq']."'";
                   }
	else {
    $wjq="";
    $ajq="";
                   }
//if($jq<10154||$jq>10165){$jq="";}

//获取最新月份
$i=0;
$result = mysql_query("SELECT DISTINCT ym FROM 文旅客流画像 ORDER BY ym DESC limit 3");
 while ($rs = mysql_fetch_array($result)) {
     $thisMon[$i]=$rs[0];
 	$i++;
 }   


//-------------------------------------------------客流数
$sql="SELECT sum(cnt), ym FROM 文旅客流量 where ym=".$thisMon[0].$ajq;
      // echo $sql;
   $ykl = mysql_query($sql);
	$ykl1 = mysql_fetch_row($ykl);
       
$sql1="SELECT sum(cnt), ym FROM 文旅客流量".$wjq;
 
   $zkl = mysql_query($sql1);
	$zkl1 = mysql_fetch_row($zkl);

?>
<html>
  <head>
    <meta charset="utf-8" />
    <title>南海旅游每月数据</title>
    <script type="text/javascript" src="js/jquery.js"></script>
	 <script type="text/javascript" src="js/jquery.countup.min.js"></script><!--走马灯-->
    <link rel="stylesheet" href="css/comon0.css" />
      	 <link rel="stylesheet" href="css/liMarquee.css" /><!----------------动态圆环图文件-------------------->
     <script src=" js/jquery.liMarquee.js "></script><!----------------动态圆环图文件-------------------->
      
       <style>
        .tbl {
            width: 90%;
            margin: 5px auto;
                       }
        .tbl td {
            width: 30%;
            font-size: 14px;
            color:white;
            text-align:center;
                       }
           
           
        .abc {
            width: 90%;
            height:90%;
            margin: 5px auto;
            font-size: 14px;
        }
        
        .abc ul {
            margin: 0;
            line-height: 30px;
        }
        
        .abc td{
            color: white;
            text-decoration: none;
            width: 30%;
            text-align:center;
        }
        
        .abc a:hover {
            text-decoration: underline;
        }
    </style>
  </head>
  <script>
      
    $(window).load(function () {
      $('.loading').fadeOut()
    })

    /****/
    $(document).ready(function () {
      var whei = $(window).width()
      $('html').css({ fontSize: whei / 20 })
      $(window).resize(function () {
        var whei = $(window).width()
        $('html').css({ fontSize: whei / 20 })
      })
    })
    $(function() {
            $('.abc').liMarquee({
                direction: 'up',
                scrollamount:10, // 滚动速度
                runshort: false, // 内容不足时不滚动
                drag: false, //鼠标可拖动
                circular: true//是否无缝滚动
            });
        });  
      
  </script>
  <script type="text/javascript" src="js/echarts.min.js"></script>
         <script type="text/javascript" src="../../echarts/china.js"></script>
         <script type="text/javascript" src="../../echarts/guangdong.js"></script>
  <body>
    <div class="canvas" style="opacity: 0.2">
      <iframe
        frameborder="0"
        src="js/index.html"
        style="width: 100%; height: 100%"
      ></iframe>
    </div>
    <div class="loading">
      <div class="loadbox"><img src="picture/loading.gif" /> 页面加载中...</div>
    </div>
    <div class="head">
      <h1><a href="" style="color: white">南海旅游每月数据</a></h1><br>
   
      <div class="weather">
        <img src="picture/weather.png" /><span id="wder"></span><span id="showTime"></span>
      </div>

      <script>
        var t = null
        t = setTimeout(time, 1000) //開始运行
        function time() {
          clearTimeout(t) //清除定时器
          dt = new Date()
          var y = dt.getFullYear()
          var mt = dt.getMonth() + 1
          var day = dt.getDate()
          var h = dt.getHours() //获取时
          var m = dt.getMinutes() //获取分
          var s = dt.getSeconds() //获取秒
          document.getElementById('showTime').innerHTML =
            y + '年' + mt + '月' + day + '-' + h + '时' + m + '分' + s + '秒'
          t = setTimeout(time, 1000) //设定定时器，循环运行
        }
           document.getElementById('showTime').innerHTML =  y + '年' + mt + '月'
      </script>
    </div>
    <div class="mainbox">
      <ul class="clearfix">
        <li>
          <div class="boxall" style="height: 3.2rem">
            <div class="alltitle">国内来源地</div>
            <div class="allnav" id="echart1"></div>
            <div class="boxfoot"></div>
          </div>
          <div class="boxall" style="height: 3.2rem">
            <div class="alltitle">省内来源地</div>
            <div class="allnav" id="echart2"></div>
            <div class="boxfoot"></div>
          </div>
          <div class="boxall" style="height: 3.2rem">
            <div style="height: 100%; width: 100%">
              <div class="sy" id="fb1"></div>
              <div class="sy" id="fb2"></div>
                 <div class="sy" id="fb3" style="z-index:10"></div> 
            </div>
            <div class="boxfoot"></div>
          </div>
        </li>
        <li>
          <div class="bar">
            <div class="barbox">
              <ul class="clearfix">
                <li class="pulll_left counter" id="cntYear"><?=$zkl1[0];?></li>
                <li class="pulll_left counter"  id="cntMonth"><?=$ykl1[0];?></li>
              </ul>
            </div>
            <div class="barbox2">
              <ul class="clearfix">
                <li class="pulll_left">总客流（人次）</li>
                <li class="pulll_left">2月客流量（人次）</li>
              </ul>
            </div>
          </div>
          
          <div class="map">
            
            <div class="map1"><img src="picture/lbx.png" /></div>
            <div class="map2"><img src="picture/jt.png" /></div>
            <div class="map3"><img src="picture/map.png" /></div>
            
            <div class="map4" id="map_1"> </div>
              
          </div>
        </li>
        <li>
          <div class="boxall" style="height: 3.4rem">
            <div class="alltitle">每日客流量</div>
            <div class="allnav" id="echart4"></div>
            <div class="boxfoot"></div>
          </div>
          <div class="boxall" style="height: 3.2rem">
            <div class="alltitle">各月客流</div>
            <div class="allnav" id="echart5"></div>
            <div class="boxfoot"></div>
          </div>
          <div class="boxall" style="height: 3rem">
            <div class="alltitle">跨景区客流</div>
            <div class="allnav" id="echart6">
            <table class="tbl"><tr><td> 景区1</td><td>景区2</td><td>客流数</td></tr>  </table>         
            <div class="abc">
        <ul>
		<table>
       <?
     $kjq="SELECT * FROM 文旅跨景区 where ym=".$thisMon[0]." order by cnt desc";
     //echo  $kjq."<br>";
	$kjq = mysql_query($kjq);
	while ($rskjq = mysql_fetch_array($kjq)) {
       echo "<tr><td>".$rskjq[0]."</td><td>".$rskjq[1]."</td><td>".$rskjq[5]."</td></tr>";
          }  
            ?>
            </table>
        </ul>
    </div>
              </div>
            <div class="boxfoot"></div>
          </div>
        </li>
      </ul>
    </div>
    <div class="back"></div>

 
  </body>
</html>


<?

  //-------------------------------------------------每月客流数
$sql2="SELECT ym,month,sum(cnt) FROM 文旅客流量 ".$wjq." group by month order by ym";
     // echo $sql2."<br>";
	$klMon = mysql_query($sql2);
	while ($rsklMon = mysql_fetch_array($klMon)) {
        $zxny= $zxny."'".$rsklMon[1]."',"; //柱形月份
        $zxy= $zxy."'".intval($rsklMon[1])."月',"; //柱形月份
        $zxkl= $zxkl.$rsklMon[2].","; //柱形客流 
          }   

  //-------------------------------------------------每日客流数	

	$mjby= "'".intval(substr($thisMon[2],4,2))."月','".intval(substr($thisMon[1],4,2))."月',".intval(substr($thisMon[0],4,2))."月'"; //面积本月
	
	for($i=2; $i>-1; $i--)
    {
		$sqlmj="SELECT ym,date,type,sum(cnt) FROM 文旅客流量 where ym=".$thisMon[$i].$ajq." group by date order by date";
		$klDay = mysql_query($sqlmj);
			while ($rsklDay = mysql_fetch_array($klDay)) {
     		  $mjbykl[$i] = $mjbykl[$i]."{value:".$rsklDay[3].",datyp:'".$rsklDay[2]."'},"; //面积本月客流
              //$datyp[$i]=$datyp[$i].$rsklDay[3].",";//节日周末工作日
          	}   
    }

  //-------------------------------------------------国内来源 
$gnly="SELECT source, cnt FROM `文旅客流来源地` where ym=".$thisMon[0].$ajq." and sce_typ='国内' order by cnt desc";
    	$gnly1 = mysql_query($gnly);
	while ($rsgnly = mysql_fetch_array($gnly1)) {
		$gnlyData=$gnlyData."{name:'".$rsgnly[0]."',value:".$rsgnly[1]."},";//生成echart的data
                if($max<$rsgnly[1]){$max=$rsgnly[1];}//取最大数
        
     }


  //-------------------------------------------------省内来源 
$snly="SELECT source, cnt FROM `文旅客流来源地` where ym=".$thisMon[0].$ajq." and sce_typ='省内' order by cnt desc";
    	$snly1 = mysql_query($snly);
	while ($rssnly = mysql_fetch_array($snly1)) {
		$snlyData=$snlyData."{name:'".$rssnly[0]."市',value:".$rssnly[1]."},";//生成echart的data
                if($maxsn<$rssnly[1]){$maxsn=$rssnly[1];}//取最大数
     }

  //-------------------------------------------------来源综合  
$zhly="SELECT sce_typ, cnt FROM `文旅客流来源地` where ym=".$thisMon[0].$ajq." group by  sce_typ  order by cnt desc";
    	$zhly1 = mysql_query($zhly);
	while ($rszhly = mysql_fetch_array($zhly1)) {
		$zhlyData=$zhlyData."{name:'".$rszhly[0]."',value:".$rszhly[1]."},";//生成echart的data
              
     }

$gdr="SELECT `gdr`,sum(cnt) FROM `文旅客流画像` WHERE `ym`=".$thisMon[0].$ajq." group by gdr";

   $gdrsql = mysql_query($gdr);
	while ($rsgdr = mysql_fetch_array($gdrsql)) {
    $gdrData=$gdrData."{name:'".$rsgdr[0]."',value:".$rsgdr[1]."},";//生成echart的data
    }

$age="SELECT `age`,sum(cnt) FROM `文旅客流画像` WHERE `ym`=".$thisMon[0].$ajq." group by age";
   $agesql = mysql_query($age);
	while ($rsage = mysql_fetch_array($agesql)) {
    $ageData=$ageData."{name:'".$rsage[0]."',value:".$rsage[1]."},";//生成echart的data
    }

    ?>


<script>

       
$(function () {

国内来源地() 
省内来源地();
日客流面积() ;
年龄();
来源地分布() ;
性别();
每月客流对比();
//echarts_6();
echarts_nanhai();  })

function 日客流面积() {
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('echart4'));

    option = {
	    tooltip: {
        trigger: 'axis',
        formatter: function (params) {
      	var result = params[0].axisValueLabel;
      	params.forEach(function (item) {
        result += '<br/>' + 
            '<span style="display:inline-block;margin-right:5px;border-radius:10px;width:9px;height:9px;background-color:' + item.color + ';"></span>'
            +item.seriesName + ': ' + item.value + '（' + item.data.datyp + '）';
     	 });
      	return result;
   		 },
            
        axisPointer: {
            lineStyle: {
                color: '#dddc6b'
            }
        }
    },
		    legend: {
    top:'0%',
        data:['2','1','12'],
                textStyle: {
           color: 'rgba(255,255,255,.5)',
			fontSize:'12',
        }
    },
    grid: {
        left: '10',
		top: '30',
        right: '10',
        bottom: '10',
        containLabel: true
    },

    xAxis: [{
        type: 'category',
        boundaryGap: false,
axisLabel:  {
                textStyle: {
 					color: "rgba(255,255,255,.6)",
					fontSize:12,
                },
            },
        axisLine: {
			lineStyle: { 
				color: 'rgba(255,255,255,.2)'
			}

        },

   data: ['1号', '2号', '3号', '4号', '5号', '6号', '7号', '8号', '9号', '11号', '12号', '13号', '14号', '15号', '16号', '17号', '18号', '19号', '20号', '21号', '22号', '23号', '24号', '25号', '26号', '27号', '28号', '29号', '30号', '31号',]

    }, {

        axisPointer: {show: false},
        axisLine: {  show: false},
        position: 'bottom',
        offset: 20,

       

    }],

    yAxis: [{
        type: 'value',
        axisTick: {show: false},
        axisLine: {
            lineStyle: {
                color: 'rgba(255,255,255,.1)'
            }
        },
       axisLabel:  {
                textStyle: {
 					color: "rgba(255,255,255,.6)",
					fontSize:12,
                },
            },

        splitLine: {
            lineStyle: {
                 color: 'rgba(255,255,255,.1)'
            }
        }
    }],
    series: [
		{
        name: '<?=intval(substr($thisMon[0],4,2)).'月'?>',
       
        type: 'line',
        smooth: true,
        symbol: 'circle',
        symbolSize: 5,
        showSymbol: false,
        lineStyle: {
			
            normal: {
				color: '#0184d5',
                width: 2
            }
        },
        areaStyle: {
            normal: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: 'rgba(1, 132, 213, 0.4)'
                }, {
                    offset: 0.8,
                    color: 'rgba(1, 132, 213, 0.1)'
                }], false),
                shadowColor: 'rgba(0, 0, 0, 0.1)',
            }
        },
			itemStyle: {
			normal: {
				color: '#0184d5',
				borderColor: 'rgba(221, 220, 107, .1)',
				borderWidth: 12
			},

                
		},
          
        data: [<?=$mjbykl[0]?>],

    }, 
	{	
        name: '<?=intval(substr($thisMon[1],4,2)).'月'?>',
        type: 'line',
        smooth: true,
        symbol: 'circle',
        symbolSize: 5,
        showSymbol: false,
        lineStyle: {
			
            normal: {
				color: '#00d887',
                width: 2
            }
        },
        areaStyle: {
            normal: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: 'rgba(0, 216, 135, 0.4)'
                }, {
                    offset: 0.8,
                    color: 'rgba(0, 216, 135, 0.1)'
                }], false),
                shadowColor: 'rgba(0, 0, 0, 0.1)',
            }
        },
			itemStyle: {
			normal: {
				color: '#00d887',
				borderColor: 'rgba(221, 220, 107, .1)',
				borderWidth: 12
			}
		},
         data: [<?= $mjbykl[1]?>]

    }, 
	{	
        name: '<?=intval(substr($thisMon[2],4,2)).'月'?>',
        type: 'line',
        smooth: true,
        symbol: 'circle',
        symbolSize: 5,
        showSymbol: false,
        lineStyle: {
			
            normal: {
				color: '#fff',
                width: 2
            }
        },
        areaStyle: {
            normal: {
                color: new echarts.graphic.LinearGradient(0, 0, 0, 1, [{
                    offset: 0,
                    color: 'rgba(255, 255,255, 0.4)'
                }, {
                    offset: 0.8,
                    color: 'rgba(255,255,255, 0.1)'
                }], false),
                shadowColor: 'rgba(0, 0, 0, 0.1)',
            }
        },
			itemStyle: {
			normal: {
				color: '#fff',
				borderColor: 'rgba(221, 220, 107, .1)',
				borderWidth: 12
                
			}
		},
         data: [<?= $mjbykl[2]?>]

    }, 
		 ]

};
      
        // 使用刚指定的配置项和数据显示图表。----------------------------------------------------------------------
        myChart.setOption(option);
        window.addEventListener("resize",function(){
            myChart.resize();
        });
    }    
    
function 每月客流对比() {

        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('echart5'));

       option = {
  //  backgroundColor: '#00265f',
    tooltip: {
        trigger: 'axis',
        axisPointer: {
            type: 'shadow'
        }
    },
    grid: {
        left: '0%',
		top:'10px',
        right: '0%',
        bottom: '4%',
       containLabel: true
    },
    xAxis: [{
        type: 'category',
      		data: [<?=$zxy?>],
        axisLine: {
            show: true,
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
                    fontSize: '12',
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
                    fontSize: '12',
                },
        },
        axisTick: {
            show: false,
        },
        axisLine: {
            show: true,
            lineStyle: {
                color: "rgba(255,255,255,.1	)",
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
    series: [
		{
        type: 'bar',
        data: [<?=$zxkl?>],
        barWidth:'35%', //柱子宽度
       // barGap: 1, //柱子之间间距
        itemStyle: {
            normal: {
                color:'#2f89cf',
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
    }


    
    
function 性别 () {
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('fb2'));


// 圆环图的配置项
var option = {
   
	    title: [{
        text: '性别分布',
        left: 'center',
        textStyle: {
            color: '#fff',
			fontSize:'16'
        }

    }],
    
     
    
    legend: {
        
	top:'90%',
       itemWidth: 10,
        itemHeight: 10,
        data:['男','女',],
                textStyle: {
            color: 'rgba(255,255,255,.5)',
			fontSize:'12',
        }
    },
    series: [
        {
        	name:'性别分布',
            type:'pie',
			center: ['50%', '42%'],
            radius: ['60%', '80%'],
                  color: ['#065aab','#06f0ab'],	
            
            label: {
       			 show: false,
        		 position: 'center'
     				 },
     			 emphasis: {
       				 label: {
         				 show: true,
                         formatter: "{b}{c}\n({d}%)",
         				 fontSize: '15',
          				 fontWeight: 'bold'
       						 }
     						 },
      			labelLine: {
      			  show: false
      		}, 
            
            data:[<?=$gdrData?>],
          
   
    }
  ]
};
//------------------------------------------------------动态圆环图代码-----------------------------------------
// 使用刚指定的配置项和数据显示图表。
myChart.setOption(option);

// 动态更新圆环图的数据
var currentIndex = -1;
setInterval(function() {
  var dataLen = option.series[0].data.length;
  // 取消之前高亮的图形
  myChart.dispatchAction({
    type: 'downplay',
    seriesIndex: 0,
    dataIndex: currentIndex
  });
  currentIndex = (currentIndex + 1) % dataLen;
  // 高亮当前图形
  myChart.dispatchAction({
    type: 'highlight',
    seriesIndex: 0,
    dataIndex: currentIndex
  });
  // 显示 tooltip
  myChart.dispatchAction({
    type: 'showTip',
    seriesIndex: 0,
    dataIndex: currentIndex
  });
}, 2000);    	
    }
	    
    
function 年龄() {
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('fb1')); 
// 圆环图的配置项
var option = {
   
	    title: [{
        text: '年龄分布',
        left: 'center',
        textStyle: {
            color: '#fff',
			fontSize:'16'
        }

    }],
    
     
    
  
    series: [
        {
        	name:'年龄分布',
            type:'pie',
			center: ['50%', '42%'],
            radius: ['60%', '80%'],
            color: ['#065aab', '#0682ab', '#0696ab', '#06b4ab','#06c8ab','#06f0ab'],	
                    label: {
       			 show: false,
        		 position: 'center'
     				 },
     			 emphasis: {
       				 label: {
         				 show: true,
                         formatter: "{b}{c}\n({d}%)",
         				 fontSize: '15',
          				 fontWeight: 'bold'
       						 }
     						 },
      			labelLine: {
      			  show: false
      		}, 
               data:[<?=$ageData?>]
        }
    ]
};
      
        // 使用刚指定的配置项和数据显示图表。
        myChart.setOption(option);
        // 动态更新圆环图的数据
var currentIndex = -1;
setInterval(function() {
  var dataLen = option.series[0].data.length;
  // 取消之前高亮的图形
  myChart.dispatchAction({
    type: 'downplay',
    seriesIndex: 0,
    dataIndex: currentIndex
  });
  currentIndex = (currentIndex + 1) % dataLen;
  // 高亮当前图形
  myChart.dispatchAction({
    type: 'highlight',
    seriesIndex: 0,
    dataIndex: currentIndex
  });
  // 显示 tooltip
  myChart.dispatchAction({
    type: 'showTip',
    seriesIndex: 0,
    dataIndex: currentIndex
  });
}, 2000);    
    }
    
function 来源地分布() {
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('fb3'));
option = {
   
	    title: [{
        text: '来源地分布',
        left: 'center',
        textStyle: {
            color: '#fff',
			fontSize:'16'
        }

    }],
    tooltip: {
        trigger: 'item',
        formatter: "{a} <br/>{b}: {c} ({d}%)",
position:function(p){   //其中p为当前鼠标的位置
            return [p[0] + 10, p[1] - 10];
        }
    },
    legend: {
        
    top:'70%',
       itemWidth: 10,
        itemHeight: 10,
        data:["本地","省内","国内","国际"],
                textStyle: {
           color: 'rgba(255,255,255,.5)',
			fontSize:'12',
        }
    },
    series: [
        {
        	name:'来源地分布',
            type:'pie',
			center: ['50%', '42%'],
            radius: ['40%', '60%'],
            color: ['#065aab', '#066eab', '#0682ab', '#0696ab', '#06a0ab','#06b4ab','#06c8ab','#06dcab','#06f0ab'],	
            label: {show:false},
			labelLine: {show:false},
           data:[<?=$zhlyData?>]
            
        }
    ]
};
      
        // 使用刚指定的配置项和数据显示图表。
        myChart.setOption(option);
        window.addEventListener("resize",function(){
            myChart.resize();
        });
    }
    
    
    
  			
  
function 国内来源地(){
        // 基于准备好的dom，初始化echarts实例 // -------------------------------------------------------------省内来源地地图-------------------------------------------------  
      // -------------------------------------------------------------国内来源地地图-------------------------------------------------  
        var myChart = echarts.init(document.getElementById('echart1'));
    var option = {
        
        title : {
               show:false,
            text: '省际来源',
             subtext:'取数日期：',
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
            max: <?=$max;?>,
            calculable : true,//颜色呈条状
            text:['高','低'],// 文本，默认为数值文本
            color: [ 'rgb(84,112,198)',  'rgb(189,215,238)'],
             textStyle: {
            "fontSize":15,
             color: 'white',
        },
        },
     
       
        series : [
            {
                name: '人数',
                type: 'map',
                mapType: 'china',
                 zoom:1,
                roam: false,//是否开启鼠标缩放和平移漫游
                itemStyle:{//地图区域的多边形 图形样式
                   
                    emphasis:{//是图形在高亮状态下的样式,比如在鼠标悬浮或者图例联动高亮时
                        label:{show:true}
                    }
                },
                top:"5%",//组件距离容器的距离
                //left:"5%",
                data:[<?=$gnlyData?>
                ]
            }
        ]
    };
     myChart.setOption(option);
    myChart.resize();
}    
    
    

      
    
function 省内来源地() {
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('echart2'));


         
      
    var option = {
        
        title : {
            show:false,
            text: '',
            
            subtext:'取数日期：',
            x:'center',
            textStyle: {
            "fontSize":15,
             color: 'white',
        },
          
        },
        tooltip : {//提示框组件。
            trigger: 'item',//数据项图形触发，主要在散点图，饼图等无类目轴的图表中使用。
            textStyle: {
            "fontSize":15,
        }
        },
       

        visualMap: {//颜色的设置  dataRange------------------------------值域
                        
			 show: true,
            x: 'left',
            y: 'center',        
            min: 0,
            max:<?=$maxsn?>,
            calculable : true,//颜色呈条状
            text:['高','低'],// 文本，默认为数值文本
            color: [ 'rgb(84,112,198)', 'rgb(255,255,255)'],
            textStyle: {
            "fontSize":15,
             color: 'white',
            
        },
        },
     
       
        series : [
            {
                name: '人数',
                type: 'map',
                mapType: '广东',
                roam: true,//是否开启鼠标缩放和平移漫游
                zoom:1.3,
                itemStyle:{//地图区域的多边形 图形样式
                   
                    emphasis:{//是图形在高亮状态下的样式,比如在鼠标悬浮或者图例联动高亮时
                        label:{show:true}
                    }
                },
                top:"10%",//组件距离容器的距离
                left:"40%",
                data:[<?=$snlyData;?>],
                
                
            }
        ]
    };
    myChart.setOption(option);
    myChart.resize();
       
    }
	

function echarts_6() {
        // 基于准备好的dom，初始化echarts实例
        var myChart = echarts.init(document.getElementById('echart6'));

       
          option = {
  tooltip: {
    trigger: 'axis',
    formatter: function(params) {
      var name = params[0].name;
      var html = '<div style="font-weight: bold;">' + name + '</div><br>';
      for (var i = 0; i < params.length; i++) {
        var seriesName = params[i].seriesName;
        var value = params[i].value;
        html += '<span style="display:inline-block;margin-right:5px;border-radius:10px;width:10px;height:10px;background-color:' + params[i].color + '"></span>' + seriesName + '：' + value + '<br>';
      }
      return html;
    }
  },
  xAxis: {
    type: 'category',
    data: ['周一', '周二', '周三', '周四', '周五', '周六', '周日']
  },
  yAxis: {
    type: 'value'
  },
  series: [{
    name: '数据1',
    type: 'line',
    data: [120, 132, 101, 134, 90, 230, 210]
  }, {
    name: '数据2',
    type: 'line',
    data: [220, 182, 191, 234, 290, 330, 310]
  }, {
    name: '数据3',
    type: 'line',
    data: [150, 232, 201, 154, 190, 330, 410]
  }]
};

        myChart.setOption(option);
}
    
    
    

    
function echarts_nanhai() {    
 $.get('../mobile/svg/nh.json', function (cZjson) {
        echarts.registerMap('南海', cZjson);
        var chart = echarts.init(document.getElementById('map_1'));
        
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
           {
		        name: "南海影视城",
		        value: [113.103,23.1904, 100],              
		    },            
            {
		        name: "佛罗伦萨小镇",
                 label: {//--------------------------------单独设置佛罗伦萨名称在坐标点右边
		                normal: {
                           position: 'right',
                        }
                   			},   //--------------------------------单独设置佛罗伦萨名称在坐标点右边    
		        value: [113.232,23.011, 100],
		    },
            {
		        name: "平洲玉器街",
		        value: [113.204,23.026],
		    },                
		    {
		        name: "南海森林生态园",
                label: {//--------------------------------单独设置名称在坐标点右边
		                normal: {
                           position: 'right',
                        }
                   			},   //--------------------------------单独设置名称在坐标点右边  
		        value: [112.887947,22.864851],
		    },
			{
		        name: "西樵山",
		        value: [112.972,22.9211],
		    },
            {
		        name: "九江双蒸博物馆",
		        value: [113.022,22.815],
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
          {
		    name: "南海影视城",
		    coords: [
		        [113.103,23.1904, 100],
		        [113.003,23.1324, 100]
		    ], // 线条位置[开始位置，结束位置]
		    value: [1021, 120],           
			},
            {
		    name: "佛罗伦萨小镇",
		    coords: [
		        [113.232,23.011, 100],
		        [113.272,23.081, 100]
		    ], // 线条位置[开始位置，结束位置]
		    value: [1021, 120],
           
		},
            {
             name: "平洲玉器街",
		    coords: [
		        [113.204,23.026, 100],
		        [113.004,23.076, 100]
		    ],
                 value: [1021, 120],
        },
		{
		   name: "南海湾",
		    coords: [
		        [112.887947,22.864851],
		        [112.777947,22.974851]
		    ], // 线条位置[开始位置，结束位置]
		    value: [1021, 120],
            
		},
             {
             name: "西樵山",
		    coords: [
		        [112.972,22.9211, 100],
		        [113.122,22.974851, 100]
		    ],
                 value: [1021, 120],
        },
              {
             name: "九江双蒸博物馆",
		    coords: [
		        [113.022,22.815, 100],
		        [113.122,22.815, 100]
		    ],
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
		                    fontSize: 20,
                            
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
     
     chart.on('click', (param) => {
    
    // x轴值: param.name
    // y轴值: param.data
    // console.log(param)

    // test
   window.location.href = 'http://www.yamain.cn/wenlv/web/index.php?jq='+param.name

});

});
    
}	
 
</script>