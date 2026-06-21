<html>
  <head>
    <meta charset="utf-8" />
    <title>echart测试页面</title>
    <script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="../../echarts/china.js"></script>
    <script type="text/javascript" src="../../echarts/guangdong.js"></script>  
	<script type="text/javascript" src="js/jquery.countup.min.js"></script><!--走马灯-->

      	 <link rel="stylesheet" href="css/liMarquee.css" />
     <script src=" js/jquery.liMarquee.js "></script>
      
  </head>
    <script type="text/javascript" src="js/echarts.min.js"></script>
        
  <body>
                                 
                    
       
      <div style="height:5%"><center> 测试DIV  </center></div>
            <div id="echart1" style=" float:left;width:60%; border:1px solid black;height:calc(100% - 20px)" >11111111111111111111111111111111111111</div>

    </body>
</html>

<script>


  var myChart = echarts.init(document.getElementById('echart1'));
  // 基于准备好的dom，初始化echarts实例


// 指定图表的配置项和数据
var option = {
    title: {
        text: '关系图示例'
    },
    tooltip: {},
    animationDurationUpdate: 1500,
    animationEasingUpdate: 'quinticInOut',
    series: [{
        type: 'graph',
        layout: 'force',
        force: {
            repulsion: 100,
            edgeLength: [50, 100]
        },
        roam: true,
        label: {
            show: true
        },
        edgeSymbolSize: [2, 10],
        edgeLabel: {
            fontSize: 14
        },
        data: [{
            name: '节点1',
            x: 100,
            y: 100,
            value: 100
        }, {
            name: '节点2',
            x: 400,
            y: 100,
            value: 200
        }, {
            name: '节点3',
            x: 250,
            y: 250,
            value: 300
        }],
        links: [{
            source: '节点1',
            target: '节点2',
            value: 100
        }, {
            source: '节点1',
            target: '节点3',
            value: 200
        }, {
            source: '节点2',
            target: '节点3',
            value: 300
        }],
        lineStyle: {
            normal: {
                curveness: 0.2,
                width: function(params) {
                    return params.value / 100;
                }
            }
        }
    }]
};

// 使用刚指定的配置项和数据显示图表。
myChart.setOption(option);


  
</script>