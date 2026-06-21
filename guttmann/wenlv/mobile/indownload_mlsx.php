<?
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
      .nav{background-color: black;position:absolute;height:5%;top:0%;overflow: hidden;text-align:center;opacity:0.5;color:white;border-style:solid; border-width:2px; border-color:white;size:20px}
      .boxall{ border: 1px solid rgba(25,186,139,.17); padding:0 .2rem .4rem .15rem;  background: rgba(255,255,255,.04) url(../images/line.png); background-size: 100% auto;
       position: relative; margin-top: 3px; z-index: 10;}
      .rq{ border: 1px solid rgba(25,186,139,.17);border-radius:10px;text-align:center; height:50;width:200;font-size:35;}
      .bt{ background-color:rgb(255,127,3);border: 1px solid rgba(25,186,139,.17); border-radius:10px;text-align:center; color:white; height:50;width:150;font-size:35;}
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
                <li class="pulll_left" >请输入取数开始日 <br><input type="text" id="rq"  SIZE="29" class="rq" value=20220901 width=50><br> <br></li>
                <li class="pulll_left" >请输入取数结束日 <br><input type="text" id="rq2" SIZE="29" class="rq"  value=20220901 width=50><br> <br></li>
              </ul>
            </div> 
                   <br>
           	
             <div class="barbox">
              <ul class="clearfix">
                <li class="pulll_left counter"> <button id="rkl"  class="bt" > 小时客流 </button>
    	</li>
                <li class="pulll_left counter">  <button id="ykl"  class="bt" > 日客流数 </button></li>
              </ul>
          </div>
        </div>
         <br>
         <br>


        
          <div class="boxall" id='rs' style="display:none">
              <br>
              <div  id="download" style="text-align:center;height:50;width:100%;font-size:35;">
                <a id='save'  href="javascript:void(0)" style="color:white;background-color:rgb(255,127,3);width:150;border: 1px solid rgba(25,186,139,.17); ">下载数据</a>
              </div> 
              <br> 
              <br> 
            <div class="alltitle"  id="log" style="line-height:1.5"></div>
              
          
            
          </div>
       
         
    </div>

      </body>
</html>

<script>
    rkl.onclick= function(){ajaxSend("rkl")}
    
    ykl.onclick= function(){ajaxSend("ykl")}
	rq.onchange=function(){$("#rq2").val($("#rq").val())}
    //rq.onchange=function(){$("#rq2").val()
    
    function ajaxSend(type){
        $("#rs").css({"display":"block"})
       
		if($("#rq").val()<20220901){alert("对不起，日期在2022年9月前没有数据")}
       	 else
        if($("#rq").val()>$("#rq2").val()){alert("对不起，结束日期早于开始日期，无法提取数据")}
       	 else
        if($("#rq2").val()-$("#rq").val()>31){alert("对不起，数据提取日数不能多于31天")} 
     	 else{
        $.ajax({ 
         url:"ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
         data:"time="+$("#rq").val()+ "&time2=" + $("#rq2").val() + "&type=" + type,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                    //data: "{bsn:'" + bsn + "',jwd:'" + jwd + "'}", 
           
         success: function(data) 
          { 
               $("#log").html(data)                
            //document.getElementById('result').value =data;
              
          }
              
           });
            }  
    	}
    
    
    
    
    
    save.onclick = function() {
        var state= "<?=$state?>"
        if(state=="1"){
        alert("抱歉，手机版暂时只能观看，下载数据请用电脑版<br>wenlv/mobile/indownload_mlsx.php")}
        else
        {
        
        // 使用outerHTML属性获取整个table元素的HTML代码（包括<table>标签），然后包装成一个完整的HTML文档，设置charset为urf-8以防止中文乱码
        //var html = "<html><head><meta charset='utf-8' /></head><body>" + document.getElementsByTagName("table")[0].outerHTML + "</body></html>";
        var jg =  document.getElementById("log").innerHTML ;
        jg = jg.replace(/<br>/g, "\r\n"); //把所有的br替换成换行符
        // 实例化一个Blob对象，其构造函数的第一个参数是包含文件内容的数组，第二个参数是包含文件类型属性的对象
        var blob = new Blob([jg], { type: "application/vnd.ms-excel" });
        var a = document.getElementById("save");
        // 利用URL.createObjectURL()方法为a元素生成blob URL
        a.href = URL.createObjectURL(blob);
        // 设置文件名
        a.download = "梦里水乡数据提取.xlsx";
        }  };

    
    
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