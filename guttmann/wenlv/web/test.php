<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
      		 <script type="text/javascript" src="js/echarts.min.js"></script>
        <script type="text/javascript" src="js/jquery.js"></script>
         <script type="text/javascript" src="../../echarts/china.js"></script>
         <script type="text/javascript" src="../../echarts/guangdong.js"></script>
<title>test</title>
<style>
  

.trapezoid-container {
  position: relative;
  width: 300px;
  height: 200px;
  overflow: hidden;
}

.trapezoid-container:before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  transform: perspective(400px) rotateX(15deg);
  transform-origin: bottom center;
  background-color: #50a3ba; /* 梯形的背景颜色 */
  z-index: -1;
}

.content {
  position: relative;
  transform: perspective(400px) rotateX(-15deg);
  transform-origin: bottom center;
  text-align: center;
  padding: 20px;
  color: #fff; /* 内容的颜色 */
}
</style>
</head>
<body>
<div id="container" class="trapezoid-container">
  <div class="content" id="content">
    <!-- 在这里放置您的内容 -->
    <h3>Title</h3>
    <p>Content goes here</p>
  </div>
</div>

<script>
  $.get('../mobile/svg/nh.json', function (cZjson) {
        echarts.registerMap('南海', cZjson);
        var chart = echarts.init(document.getElementById('content'));
        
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
		        name: "南海湾森林生态园",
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
</script>
</body>
</html>
