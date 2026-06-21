

 // ------------------------------------------------------------客流量条形图-------------------------------------------------
     
function klltxt(day,dt){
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
    data: [day]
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
      data: [dt],
    },

};
     
        
      // 使用刚指定的配置项和数据显示图表。
      myChart.setOption(option);
       
}