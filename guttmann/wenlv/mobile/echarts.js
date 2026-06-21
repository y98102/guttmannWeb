
//-------------------------------------------------------------5分钟客流量面积图-------------------------------------------------  
 
function get5m(dt){

var ch = new Array;
var ctg = new Array;    //category
var vue= new Array;    //value
ch = dt.split(",|");
ctg = ch[0].split(",");
vue = ch[1].split(",");
var ctgg1=ctg[0]
var vlue=vue[0]    
    
    
var dom = document.getElementById("now");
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
                    //fontSize: '35',
                },
  },
 
     tooltip: {
    trigger: 'item',
    formatter: '{a} <br/>{b} : {c} ({d}%)'
  },  
    
  xAxis: {
    type: 'category',
    boundaryGap: false,
    inverse: true,//倒叙  
    data:  ctg,
    

      
	axisLabel:  {
                interval: 0,
               // rotate:50,
                show: true,
                splitNumber: 15,
                textStyle: {
 					color: "rgba(255,255,255,1)",
                    //fontSize: '20',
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
                    //fontSize: '20',
                		},
       					 },
   		splitLine: {
            lineStyle: {
               color: "rgba(255,255,255,.1)",
            }
        }
 },
    
  
    
    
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
      data: vue,
    }
  ]
    
    
};

if (option && typeof option === 'object') {
    myChart.setOption(option);
}

}    
    
