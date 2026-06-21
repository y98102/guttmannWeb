<!DOCTYPE html>
<?php
//include './invsb/fill.php';//************************************************上传代码必须删除
include 'opendb.php';
$tot_anls=$tot_suc=0;//分析总数
$llyd=$hdimg=$hdiper=$sktit=$skval=$sftit=$sfval="";


//------------------------------------------------------来源地
while ($row_lyd = mysqli_fetch_row($rs_lyd)) {
	//$llyd=$llyd."{name:'".$row_lyd[0]."',value:".number_format($row_lyd[1]*100, 2) . "},";}//生成echart的data
	$llyd=$llyd."{name:'".$row_lyd[0]."',value:".$row_lyd[1] . "},";}//生成echart的data

	
//---------------------------------------------------年龄性别---------------------------
while ($rsgdr = mysqli_fetch_row($gdrsql)) {
    if($rsgdr[1]=="女"){
    	 $ladyData=$ladyData."'".-$rsgdr[2]."',";}//生成echart的女人数量
    else
       {$manData=$manData."'".round($rsgdr[2],2)."',";}//生成echart的男人数量
        }//生成echart的男人数量

//---------------------------------------------------头像---------------------------
while ($hdi2 = mysqli_fetch_row($hdi1)) {
   	//echo $hdi2[0].$hdi2[1];
   	$hdimg=$hdimg."'".$hdi2[0]."',";
   	$hdiper=$hdiper."'".round($hdi2[1],2)."',";
   	}


//---------------------------------------------------刷卡----------------------------------------
while ($sk2 = mysqli_fetch_row($sk1)) {
   	$sktit=$sktit."'".$sk2[0]."',";
   	$skval=$skval."'".$sk2[1]."',";	
}//生成echart的data   	


//---------------------------------------------------身份----------------------------------------
while ($sf2 = mysqli_fetch_row($sf1)) {
   	$sftit=$sftit."'".$sf2[0]."',";
   	$sfval=$sfval."'".round($sf2[1]/10000,2)."',";	
}//生成echart的data   	

?>
<html>
  <head>
    <meta charset="utf-8" />
   
    <title>客群智能化分析和触达服务</title>
    <script type="text/javascript" src="gf/js/jquery.js"></script>
    <script type="text/javascript" src="gf/js/echarts.min.js"></script>
    <script type="text/javascript" src="gf/js/china.js"></script>

    <script type="text/javascript" src="gf/js/js.js"></script>
    <script type="text/javascript" src="gf/js/Bubble.js"></script>
    <link rel="stylesheet" href="gf/css/style.css" />
  </head>
  <style>
  	#tablebody tbody {
  animation: scroll-up 100s infinite linear;
}

@keyframes scroll-up {
  0% {
    transform: translateY(0);
  }
  100% {
    transform: translateY(-100%);
  }
}

  </style>
  <body>
    <div class="" style='border:0px solid white;text-align:center'>
      <h1>客群智能化分析和触达服务</h1>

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
            y + '/' + mt + '/' + day + ' ' + h + ':' + m + ':' + s + ''
          t = setTimeout(time, 1000) //设定定时器，循环运行
        }
      </script>
    </div>
    <div class="mainbox">
      <ul class="clearfix nav1">
        <li style="width: 22%">
          <div class="box">
            <div class="tit">每日分析</div>
            
              <table
                class="table1"
                width="100%"
                border="0"
                cellspacing="0"
                cellpadding="0"
                
               
              >
                <tbody>
                  <tr>
                    <th  style="text-align:center; width:40%">日期</th>
                    <th  style="text-align:center; width:18%">总量</th>
                    <th  style="text-align:center; width:22%">成功数</th>
                    <th  style="text-align:center;">成功率</th>
                  </tr>
              	</tbody>
              </table>
              <div class="boxnav" style="height: 200px;overflow: hidden;">
              <table
                class="table1"
                width="100%"
                border="0"
                cellspacing="0"
                cellpadding="0"
                id="tablebody"
              >
                <tbody>
                 
                 	<?php
                 	while ($row_rz = mysqli_fetch_row($rs_rz)) {
                 		$tot_anls+=$row_rz[1];//分析总数
                 		$tot_suc+=$row_rz[2];//成功总数
                 		?>
                 	<tr>
                    <td><?php echo $row_rz[0]?></td>
                    <td><span class="text-w"><?php echo $row_rz[1]?></span></td>
                    <td><span class="text-b"><?php echo $row_rz[2]?></span></td>
                    <td><div class="text-d"><?php echo round($row_rz[2]/$row_rz[1],2)?></div></td>
                  </tr>
                 <?php }?>
                
		
		

                </tbody>
              </table>
            </div>
          </div>
          <div class="box">
            <div class="tit">头像提取</div>
            <div class="boxnav" style="height: 250px">
              <div class="" style="height: 250px" id="echart11"></div>
              
            </div>
          </div>
        </li>
        <li style="width: 56%">
          <div class="box">
            <div class="boxnav mapc" style="height: 550px; position: relative">
              <div class="mapnav">
                <ul>
                  <li>
                    <div>
                      <span>总分析数</span>
                      <p><?php echo $tot_anls;?></p>
                    </div>
                  </li>
                  <li>
                    <div>
                      <span>总成功数</span>
                      <p><?php echo $tot_suc;?></p>
                    </div>
                  </li>
                  <li>
                    <div>
                      <span>总成功率</span>
                      <p><?php echo round($tot_suc/$tot_anls*100,2).'%';?></p>
                    </div>
                  </li>
                  
                </ul>
              </div>
              <!--
              <div class="mapnav2">
                <div class="box">
                  <div class="tit">版块标题</div>
                  <div class="boxnav" style="height: 130px" id="sysx"></div>
                  <div class="leidanav leidanav3" style="margin-bottom: 15px">
                    <ul class="clearfix">
                      <li>
                        <span>业务笔数</span>
                        <p>128</p>
                      </li>
                      <li>
                        <span>业务收益</span>
                        <p>100</p>
                      </li>
                      <li>
                        <span>业务笔数</span>
                        <p>28</p>
                      </li>
                      <li>
                        <span>业务收益</span>
                        <p>28</p>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              -->
              <div class="map" id="map"></div>

              <script>
                $('.mapbtn a').hover(function () {
                  var ind = $(this).index()
                  $('.mapnav ul').eq(ind).show().siblings().hide()
                })
              </script>
            </div>
          </div>
        </li>
        <li style="width: 22%">
          <div class="box">
            <div class="tit">年龄性别</div>
            <div class="boxnav" id="nlxb" style="height: 200px"></div>
          </div>
          <div class="box">
            <div class="tit">性格聚类</div>
            <div class="boxnav" style="height: 250px">


              <div style="height: 250px; float:center; width: 100%">
                 <div class="tagcloud">
                  <!-- bo大小 co颜色 -->
                 
                 <?php while ($xg2 = mysqli_fetch_row($xg1)) { ?>
                	
                  <a  href="" style="border: 2px solid <?php echo $xg2[1];?>; box-shadow: inset 0 0 20px  <?php echo $xg2[2];?>; 
                  	width:<?php echo round($xg2[3]*3,0);?>px;   height:<?php echo round($xg2[3]*3,0);?>px;">
                  	 <?php echo $xg2[0];?><br><?php echo round($xg2[3],2);?>万人</a>
                 
								 <?php  }?>

                </div>
                <script type="text/javascript">
                  /*3D标签云*/
                  tagcloud({
                    selector: '.tagcloud', //元素选择器
                    fontsize: 6, //基本字体大小, 单位px
                    radius: 70, //滚动半径, 单位px 页面宽度和高度的五分之一
                    mspeed: 'slow', //滚动最大速度, 取值: slow, normal(默认), fast
                    ispeed: 'slow', //滚动初速度, 取值: slow, normal(默认), fast
                    direction: 30, //初始滚动方向, 取值角度(顺时针360): 0对应top, 90对应left, 135对应right-bottom(默认)...
                    keep: false //鼠标移出组件后是否继续随鼠标滚动, 取值: false, true(默认) 对应 减速至初速度滚动, 随鼠标滚动
                  })
                </script>
              </div>
            </div>
          </div>
        </li>
      </ul>

      <div class="box" style="padding: 20px 0;border:0px solid white;">
        <ul class="clearfix nav2">
          <li style="width: 50%">
            <div class="tit01">刷卡消费</div>
            <div class="ftechart" style="border:0px solid white;"  id="myChartSk">
             
            </div>
            <div class="leidanav leidanav2">
                     </div>
          </li>

             
          <li style="width: 50%">
            <div class="tit01">身份评估</div>
            <div class="ftechart" id="sfpg">
             
            </div>
                  
               
          </li>
            </ul>
      </div>
    </div>
  </body>
</html>

<script>
	年龄性别()
	来源地()
	头像条图() 
	刷卡消费()
	身份评估()
	
function 来源地(){
        // 基于准备好的dom，初始化echarts实例  -------------------------------------------------------------国内来源地地图-------------------------------------------------  

    var myChart = echarts.init(document.getElementById('map'));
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
            textStyle: {"fontSize":15,},
            formatter: "{b}:{c}",
        },
       
        visualMap: {//颜色的设置  dataRange
                        
						show: false,
            x: 'left',
            y: 'center',        
						min: 0,
            max: 2000000,
            calculable : true,//颜色呈条状
            text:['高','低'],// 文本，默认为数值文本
            color: [ 'rgb(84,112,198)',  'rgb(189,215,238)'],
             textStyle: {
             color: 'white',
        },
        },
     
       
        series : [
            {
                name: '人数',
                type: 'map',
                mapType: 'china',
                 zoom:1.2,
                roam: false,//是否开启鼠标缩放和平移漫游
                itemStyle:{//地图区域的多边形 图形样式
                   
                    emphasis:{//是图形在高亮状态下的样式,比如在鼠标悬浮或者图例联动高亮时
                        label:{show:true}
                    }
                },

                top:"10%",//组件距离容器的距离
                left:"10%",
                data:[<?php echo $llyd;?>
                 
                ],
              	
            }
        ]
    };
     myChart.setOption(option);
   }
    
//---------------------------------------------------------------年龄性别()-----------------------
function 年龄性别(){     // 基于准备好的dom，初始化echarts实例
var myChart = echarts.init(document.getElementById('nlxb'), null, {height: '180px'});

option = {
  
    
  tooltip: {
        trigger: 'item',
        formatter: "{b}岁{a}: <br/>{c}万人",
		position:function(p){   //其中p为当前鼠标的位置
            return [p[0] + 10, p[1] - 10];
        }
    },
    
    
  legend: {
    top:'90%',
    itemWidth: 10,
    itemHeight: 10,
    data: ['女', '男'],
    textStyle: {
    color: 'rgba(255,255,255)',
	fontSize:'12',
        }
    },

    
  
        
  xAxis: [
    {
      type: 'value',
        

	  axisLine: {
                show: true,
                lineStyle: {
                    color: "#fff",
                    width: 0,
                    type: "solid"
                }
            },
        
          
      axisLabel: {//x轴文字的配置
                show: true,
                textStyle: {
                color: "#fff",},
          			formatter: (value) => {return Math.abs(value); }// 将x轴的刻度显示为正数  },
            },         
    }
  ],
  yAxis: [
    {
      type: 'category',
      axisTick: {
        show: false
      },

      data: ["20以下","20到30","30到40","40到50","50到60","60以上"],
      axisLine: {
                show: true,
                lineStyle: {
                    color: "#fff",
                    width: 0,
                    type: "solid",
                			},
            	 },
          
      axisLabel: {//x轴文字的配置
                show: true,
                textStyle: {color: "#fff",},	
      				}, 
   	 }		],
    
    grid: {//------------------------------------绘图区---------------------

    left: '3%',
    right: '4%',
    bottom: '8%',
    top:'5%',
    containLabel: true
 	 },  
    
  series: [
    {
      name: '女',
      type: 'bar',
      stack: 'Total',
      emphasis: {focus: 'series'},
      color: '#2f89cf',
      data: [<?=$ladyData?>]
    },
      
    {
      name: '男',
      type: 'bar',
      stack: 'Total',
      emphasis: {focus: 'series'},
      color: '#62c98d',
      data: [<?=$manData?>]
    }
  ]
};
// 使用刚指定的配置项和数据显示图表。
myChart.setOption(option);  	
}

//-----------------------------------------------------------------------------------头像条图()
function 头像条图() {
				  var dtNam=[<?php echo $hdimg?>]  
				  var dtVal=[<?php echo $hdiper?>]  
				
				  var currentIndex = 0; // 当前页码
				  var pageSize = 5; // 每页显示的条目数
				  var totalPage = Math.ceil(dtVal.length / pageSize); // 总页数
				
				// 定义定时器
				  var timer = setInterval(function() {
				  // 更新当前页码
				  currentIndex = (currentIndex + 1) % totalPage;
				  // 计算需要显示的数据
				  var start = currentIndex * pageSize;
				  var end = start + pageSize;
				  var showData = dtVal.slice(start, end);
				  var showName = dtNam.slice(start, end);    
				  // 更新图表数据
				  myChart.setOption({
				    yAxis: {
						data: showName
				    },
				    series: [{
				      data: showData
				    }]
				  });
				}, 8000); // 每10秒钟切换一页
				
				  var stdt = dtVal.slice(0, pageSize-1);
				  var stY = dtNam.slice(0, pageSize-1);    
				    
				    
				  var myChart = echarts.init(document.getElementById('echart11'));
				
				   var lightBlue = {
					type: 'linear',
					x: 0,
					y: 0,
					x2: 0,
					y2: 1,
					colorStops: [{
						offset: 0,
						color: 'rgba(41, 121, 255, 1)'
					}, {
						offset: 1,
						color: 'rgba(0, 192, 255, 1)'
					}],
					globalCoord: false
				}
				
				var option = {
					tooltip: {
						show: false
					},
				  
					grid: {
						top: '0%',
						left: '40',
						right: '50',
						bottom: '0%',
					},
					xAxis: {
						min: 0,
						//max: 12000,
						splitLine: {
							show: false
						},
						axisTick: {
							show: false
						},
						axisLine: {
							show: false
						
						},
						axisLabel: {
							show: false
						}
					},
					yAxis: {
						data: stY,
						//offset: 15,
						inverse: true,
				        axisTick: {
							show: false
						},
						axisLine: {
							show: false
						},
						axisLabel: {
							color: 'rgb(255,255,255)',
							fontSize: 15,
								
							
						}
					},
				    
				  
				    
					series: [{
						type: 'bar',
						label: {
							show: true,
							zlevel: 10000,
							position: 'right',
							padding: 6,
							color: '#4e84a1',
							fontSize: 15,
							formatter: '{c}'
							
						},
						itemStyle: {
							  barBorderRadius: 25,
							color:'#3facff'
						},
						barWidth: '15',
				       
						data:stdt,
						z: 6
					}
						],
				};
		
      
        // 使用刚指定的配置项和数据显示图表。
        myChart.setOption(option);
 
    }    	      


//------------------------------------------------------------------身份评估----------------
function 身份评估(){
					
		var sfpg= echarts.init(document.getElementById('sfpg'));
		   var option = {
		
		     color:['#5bc0de'],
		     grid:{
		         left: '5%',
		         right: '5%',
		         bottom: '3%',
		         top:'8%',
		         containLabel: true
		     },
		     tooltip : {
		        trigger: 'item',
		        formatter: "{b}<br/>{c}万人"
		    },
		     calculable : true,
		     xAxis : [
		         {
		             type : 'category',
		             data : [<?php echo $sftit;?>],
		             axisLine:{
		                  lineStyle:{
		                      color: '#5bc0de'
		                  },
		              },
		              axisLabel : {
		                interval:0,
		                rotate:40,
		                  textStyle: {
		                      color: '#fff'
		                  }
		              }
		         }
		     ],
		     yAxis : [
		         {
		             type : 'value',
		             axisLine:{
		                 lineStyle:{
		                     color: '#5bc0de'
		                 },
		             },
		             splitLine: {
		                 "show": false
		             },
		             axisLabel: {
		                 textStyle: {
		                     color: '#fff'
		                 },
		                 formatter: function (value) {
		                     return value + ""
		                 },
		             },
		         }
		     ],
		     series : [
		         {
		             name:'数值',
		             type:'bar',
		             barWidth : 20,
		             data:[<?php echo $sfval;?>],
		         },
		     ]
		   }
			sfpg.setOption(option);
		}	 
//--------------------------------------------------------------------刷卡消费()--------------------------------------------------
function 刷卡消费(){
					
		var myChartSk = echarts.init(document.getElementById('myChartSk'));
		   var option = {
		
		     color:['#5bc0de'],
		     grid:{
		         left: '5%',
		         right: '5%',
		         bottom: '3%',
		         top:'8%',
		         containLabel: true
		     },
		     tooltip : {
		        trigger: 'item',
		        formatter: "{b}<br/>{c}人次"
		    },
		     calculable : true,
		     xAxis : [
		         {
		             type : 'category',
		             data : [<?php echo $sktit;?>],
		             axisLine:{
		                  lineStyle:{
		                      color: '#5bc0de'
		                  },
		              },
		              axisLabel : {
		                interval:0,
		                rotate:40,
		                  textStyle: {
		                      color: '#fff'
		                  }
		              }
		         }
		     ],
		     yAxis : [
		         {
		             type : 'value',
		             axisLine:{
		                 lineStyle:{
		                     color: '#5bc0de'
		                 },
		             },
		             splitLine: {
		                 "show": false
		             },
		             axisLabel: {
		                 textStyle: {
		                     color: '#fff'
		                 },
		                 formatter: function (value) {
		                     return value + ""
		                 },
		             },
		         }
		     ],
		     series : [
		         {
		             name:'',
		             type:'bar',
		             barWidth : 20,
		             data:[<?php echo $skval;?>],
		         },
		     ]
		   }
			 myChartSk.setOption(option);
		}	 		
	</script>