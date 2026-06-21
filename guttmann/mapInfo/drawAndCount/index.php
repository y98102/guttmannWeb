<?@session_start();
//include '1auth2.php';




?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
<style type="text/css">
body, html{width: 100%;height: 100%;overflow: hidden;margin:0;}
#allmap {width:100%;height: 100%;overflow: hidden;}
#result {background:rgba(0,0,0,0.8);position:absolute;top:2%;right:20px;color:white;border-left:1px dotted #999;height:65%;width:15%;font-size:12px;border-radius: 15px 15px 15px 15px;z-index:50;}
#tubiao {background:rgba(0,0,0,0.6);border-left:1px dotted #999;height:30%;position:absolute;left:300px;right:20px;bottom:0px;font-size:12px;border-radius: 15px 15px 15px 15px;display:none;z-index:50;}

#china{background:rgba(0,0,0,0.8);position:absolute;top:20px;left:300px;color:white;border-left:1px dotted #999;height:260px;width:450px;font-size:12px;border-radius: 15px 15px 15px 15px;display:none;z-index:50;}
#hx3 {background:rgba(0,0,0,0.8);position:absolute;top:20px;left:20px;color:white;border-left:1px dotted #999;height:260px;width:240px;font-size:12px;border-radius: 15px 15px 15px 15px;display:none;z-index:50;}
#hx2 {background:rgba(0,0,0,0.8);position:absolute;top:300px;left:20px;color:white;border-left:1px dotted #999;height:260px;width:240px;font-size:12px;border-radius: 15px 15px 15px 15px;display:none;z-index:50;}    
#hx1 {background:rgba(0,0,0,0.8);position:absolute;top:600px;left:20px;color:white;border-left:1px dotted #999;height:260px;width:240px;font-size:12px;border-radius: 15px 15px 15px 15px;display:none;z-index:50;}    
dl,dt,dd,ul,li{
    margin:0;
    padding:0;
    list-style:none;
}
p{font-size:12px;}
dt{
    font-size:14px;
    font-family:"微软雅黑";
    font-weight:bold;
    border-bottom:1px dotted #000;
    padding:5px 0 5px 5px;
    margin:5px 0;
}
dd{
    padding:5px 0 0 5px;
}
li{
    line-height:28px;
}

    
</style>
    	<script type="text/javascript" src="http://api.map.baidu.com/api?v=1.5&ak=t6rUlKe9YWfuo4Zvh2TlBoQxrutKjH9h"></script>
    

<!--加载检索信息窗口-->
<script type="text/javascript" src="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.css" />
     <script type="text/javascript" src="../../jqurey/jquery-2.1.1.min.js"></script>
   
       <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
       <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/echarts-gl/dist/echarts-gl.min.js"></script>
       <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/echarts-stat/dist/ecStat.min.js"></script>
       <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/echarts/dist/extension/dataTool.min.js"></script>
       <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/echarts/map/js/china.js"></script>
       <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/echarts/map/js/world.js"></script>
       <script type="text/javascript" src="https://api.map.baidu.com/api?v=2.0&ak=xfhhaTThl11qYVrqLZii6w8qE5ggnhrY&__ec_v__=20190126"></script>
       <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/echarts/dist/extension/bmap.min.js"></script>
     
       
<title>南海人口热力图</title>
</head>
<body onload="drawingManager.enableCalculate()">
    
      
    <div id="result">
    <dl style="position:absolute;left:10px;">
              
       
    	
  
                
                <dt>
       查找地标： </dt>
                <input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  />
                <input type="button" value="搜索" onclick="sousuo()" />
       
        
         <form  id="form1" name="form1" action="0inserDb.php" method="post">
                    
             <input type="hidden" id="outputgpsX" >   <br>   
      <input type="hidden" id="outputgpsY" >   <br>              
       
        
    	<dt>选择时间：</dt>
        <dd>
            <ul>
                <li>
    
                       
  <label><input type="radio" name="selectT"  id="500"  onclick="sendAjax('5:00')"/>5:00</label> 
  <label><input type="radio" name="selectT"  id="800"  onclick="sendAjax('8:00')"/>8:00</label> 
  <label><input type="radio" name="selectT" id="1000" onclick="sendAjax('10:00')"/>10:00</label>
  <label><input type="radio" name="selectT" id="1300" onclick="sendAjax('13:00')"/>13:00</label>  <br>                    
  <label><input type="radio" name="selectT" id="1500" onclick="sendAjax('15:00')"/>15:00</label>                                                                       
  <label><input type="radio" name="selectT" id="1800" onclick="sendAjax('18:00')"/>18:00</label>                                                                         
  <label><input type="radio" name="selectT" id="2000" onclick="sendAjax('20:00')"/>20:00</label>                                                                        
  <label><input type="radio" name="selectT" id="2200" onclick="sendAjax('22:00')"/>22:00</label> <br>     
                    
         </li>
            </ul>
        </dd>            
                    
<dt>选择地图：</dt>
        <dd>
            <ul>
                <li>

   <label><input type="radio" name="selectTu" id="wx" onclick="xuanTu('wx')"/>卫星图</label>                                                                        
  <label><input type="radio" name="selectTu" id="dt" onclick="xuanTu('dt')"/>地图</label>                   
          <div>
        <div style="font-size:25px"><!--<br>代码提供:  <br><br>    佛山移动(南海分公司)--></div>    </div>
                 
                       
        
                   
                     <!-- <input type="button" value="获取绘制的覆盖物个数" onclick="alert(overlays.length)"/>-->
                       
                </li>
            </ul>
        </dd>
              </form>
    </dl>
        
</div>
    <div id="china"></div>
    <div id="hx1"></div>
      <div id="hx2"></div>
      <div id="hx3"></div>
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
		<div id="map" style="height:100%;-webkit-transition: all 0.5s ease-in-out;transition: all 0.5s ease-in-out;"></div>
	</div>
       
    <div id="tubiao">
    
    
    </div>
	</body>
</html>
    
    
	<script type="text/javascript">

    var jsons;
        
    //--------------------------------------------------------------------------初始化百度地图----------------------------------------------
	var map = new BMap.Map("allmap",{mapType: BMAP_HYBRID_MAP});//调用卫星图
    //var map = new BMap.Map("allmap");  //调用地图
	map.centerAndZoom(new BMap.Point(113.0620035,23.1025009), 12);
    map.addControl(new BMap.MapTypeControl({
		mapTypes:[
            BMAP_NORMAL_MAP,
            BMAP_HYBRID_MAP,
            
        ]}));	  
	map.setCurrentCity("佛山");          // 设置地图显示的城市 此项是必须设置的       
	map.enableScrollWheelZoom();
    var overlays = [];

        
//------------------------------------------------------------------------------画出南海地图--------------------------------------------------------------------------        
		var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
		
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "white",fillOpacity: 0.0, fillColor: "none"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
                
         
			}    
		             
		});  
        
        
        
<?
        include '../../opendb.php';
$rs=mysql_query("select map南海栅格.id, map南海栅格.zhen, map南海栅格.xiaoqu, map南海栅格.lnglat, map南海栅格.area, map南海栅格时间人口.count
from map南海栅格 inner join map南海栅格时间人口 on map南海栅格.id = map南海栅格时间人口.ID
where map南海栅格时间人口.time='10:00'",$link);     
 
//-------------------------------------------------------------提取数据库数据,并处理------------------------------------------------------
    while ($rows = mysql_fetch_array($rs)) {
       
       $arr = explode("|",$rows[3]);    //分解坐标                    
                


        
//-------------------------------------------------------------根据人口密度切换种颜色------------------------------------------------------       
?>
        
var midu=<?=$rows[5]?>/<?=$rows[4];?>
    
 var bcolor;  
        

  
if(midu>10000){
          // bcolor = "#FF0000";
    bcolor = "red";
         }
else if( midu<10000 &&  midu>=4001){
            bcolor = "#FF3300";
         }
else if( midu<4000 &&  midu>=3001){
           bcolor = "yellow";
         }
else if( midu<3000 &&  midu>=2001){
           bcolor = "green";
         }
else if( midu<2000 &&  midu>=1401){
           bcolor =  "#6699FF";
         }
else if( midu<1400 &&  midu>=1001){
           bcolor = "blue";
         }  
else if( midu<1000 &&  midu>=501){
           bcolor = "#6600FF";
         }          
        else{
         bcolor = "white";
         }
        
        
        
var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          
                                                                                                                                              
    <? for($i=0;$i<count($arr)-1;$i++){?>                                                                                                     
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'white', strokeWeight:2, strokeOpacity:1,fillOpacity: 0.6,fillColor:bcolor});                                     
                                                                                                                                              
   map.addOverlay(<?=$rows[0]?>);                                                                                                                        
      
       
var  <?=$rows[0]?>info='<?=$rows[0]."<br>地点：".$rows[2]."<br>人口：".$rows[5]."人"."<br>面积：".round($rows[4],2)."平方公里"."<br>密度："?>'+midu.toFixed(2)  +'人/平方公里'
        
                    
        
<?=$rows[0]?>.addEventListener('click', function(e){                                                                                                  
 var infoWindow = new BMap.InfoWindow(<?=$rows[0]?>info);                                                                                             
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));
   tubiao('<?=$rows[0]?>')  
   //document.getElementById('china').style.display="block";
   document.getElementById('hx1').style.display="block";    
   document.getElementById('hx2').style.display="block";
   document.getElementById('hx3').style.display="block";          
 });                                                                                                                                          
             

        map.addEventListener('rightclick', function(){ 
                         document.getElementById('tubiao').style.display="none"  
             document.getElementById('china').style.display="none"  ;
                           //变更颜色事例=$rows[0]?>.setFillColor("yellow");                                      
 });                                                                                                                                   
   
        
	<?
	}
	  
    ?>
        
    
//------------------------------------------------------------------------------------ajax传递数据,查询某个时间全城人数----------------------------------------------------------------------------------------------------------
             
function sendAjax(time){
		 
                $.ajax({ 
         url:"0ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
          data:"time="+time,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                    //data: "{bsn:'" + bsn + "',jwd:'" + jwd + "'}", 
        
         success: function(data) 
          { //请求成功时执行操作 
                    
              ch = new Array;
              ch = data.split("-");
                            
            document.getElementById('outputgpsY').value =data;
              
          }
              
           });
            }     
     
 
      
// --------------------------------------制作图表----------------------------------------------------       
function tubiao(id){ //制作图表
	 document.getElementById('tubiao').style.display="block";	 
  $.ajax({ 
         url:"0ajax_zhen.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
          data:"id="+id,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                    //data: "{bsn:'" + bsn + "',jwd:'" + jwd + "'}", 
        
         success: function(data) {
         
         var ch = new Array;
        var ctg = new Array;    //category
        var vue= new Array;    //value
         ch = data.split("-");
          ctg = ch[0].split(",");
          vue=  ch[1].split(",");
          var ctgg1=ctg[0]
          var vlue=vue[0]
          
           document.getElementById('outputgpsX').value ="max"+ch[2]+"kd"+Math.ceil(ch[2]/1000)*1000+id;
          document.getElementById('outputgpsY').value ="min"+ch[3]+"kd"+Math.floor(ch[3]/1000)*1000;
           //  alert(ctg[0])
           
             
                 var dom = document.getElementById("tubiao");
	var myChart = echarts.init(dom);
	var app = {};
	option = null;
             
 //------------------------------------------------------刻度控制参数-----------------------------------------------------------------------------------             
	  var maxx= Math.ceil(ch[2]/1000)*1000
      var minn= Math.floor(ch[3]/1000)*1000
      var chaMxMn=maxx-minn
      
             
  option = {
      //------------------------------------------------------鼠标悬浮显示数据-----------------------------------------------------------------------------------
       tooltip : {         
        trigger: 'axis',
        //show: true,   //default true
        showDelay: 0,
        hideDelay: 50,
        transitionDuration:0,
        backgroundColor : 'rgba(255,0,255,0.7)',
        borderColor : '#f50',
        borderRadius : 8,
        borderWidth: 2,
        padding: 10,    // [5, 10, 15, 20]
        position : function(p) {
            // 位置回调
            // console.log && console.log(p);
            return [p[0] + 10, p[1] - 10];
        },
           
           
        textStyle : {
            color: 'yellow',
            decoration: 'none',
            fontFamily: 'Verdana, sans-serif',
            fontSize: 15,
            fontStyle: '微软雅黑',
            fontWeight: 'bold'
        },
           
           
        formatter: function (params,ticket,callback) {
            console.log(params)
            var res = '时间：' + params[0].name;
            for (var i = 0, l = params.length; i < l; i++) {
                res += '<br/>人数：'+ params[i].value;
            }
            
            
            setTimeout(function (){
                // 仅为了模拟异步回调
                callback(ticket, res);
            }, 100)      
            
            return 'loading';
        }
        //formatter: "Template formatter: <br/>{b}<br/>{a}:{c}<br/>{a1}:{c1}"
    },
    toolbox: {
        show : true,
        feature : {
            mark : {show: true},
            dataView : {show: true, readOnly: false},
            magicType : {show: true, type: ['line', 'bar', 'stack', 'tiled']},
            restore : {show: true},
            saveAsImage : {show: true}
        }
    },
    calculable : true,
      
      
      
     //------------------------------------------------------设置柱子颜色-----------------------------------------------------------------------------------   
      color: ['#3398DB'],
      
        //------------------------------------------------------设置X轴-----------------------------------------------------------------------------------
    xAxis: {
        type: 'category',
        name:'时间',
        data: ctg,
        //设置数值颜色
        axisLabel: {
            textStyle: {
                                color: '#fff'
                       }
                    },
        
         //设置轴颜色
         axisLine:{
             lineStyle:{
                    color:'#fff'
                		}
          		  },
    },
      
   //-----------------------------------------------------设置Y轴-----------------------------------------------------------------------------------   
    
    yAxis: {
        type: 'value', 
		name:'数量',
        shadowColor: 'rgba(0, 0, 0, 0.5)',
    shadowBlur: 10,
      
        max: maxx,
        min: minn,
        
        type:"log",
        axisLabel: {color: "#fff"  //刻度线标签颜色
					},
         axisLine:{
                  lineStyle:{
                    color:'#fff'
                }
          },
    },
    series: [{
        data: vue,
        type: 'bar'
    }]
};
;
if (option && typeof option === "object") {
    myChart.setOption(option, true);
}
             
         }
         
         });
    

    
                       }//制作图表             
        
 //-----------------------------------------------------画图--------------------------------------------------------------------------------  
        
        
// --------------------------------------生成地理画像数据----------------------------------------------------

     
     
var dom = document.getElementById("china");
var myChart = echarts.init(dom);
var app = {};
option = null;
var data = [
   
    {name: '瓦房店', value: 30},
    {name: '佛山', value: 3},
  
];

var geoCoordMap = {
   '海门':[121.15,31.89],
   '鄂尔多斯':[109.781327,39.608266],
   '招远':[120.38,37.35],
   '舟山':[122.207216,29.985295],
   '齐齐哈尔':[123.97,47.33],
   '盐城':[120.13,33.38],
   '赤峰':[118.87,42.28],
   '青岛':[120.33,36.07],
   '乳山':[121.52,36.89],
   '金昌':[102.188043,38.520089],
   '泉州':[118.58,24.93],
   '莱西':[120.53,36.86],
   '日照':[119.46,35.42],
   '胶南':[119.97,35.88],
   '南通':[121.05,32.08],
   '拉萨':[91.11,29.97],
   '云浮':[112.02,22.93],
   '梅州':[116.1,24.55],
   '文登':[122.05,37.2],
   '上海':[121.48,31.22],
   '攀枝花':[101.718637,26.582347],
   '威海':[122.1,37.5],
   '承德':[117.93,40.97],
   '厦门':[118.1,24.46],
   '汕尾':[115.375279,22.786211],
   '潮州':[116.63,23.68],
   '丹东':[124.37,40.13],
   '太仓':[121.1,31.45],
   '曲靖':[103.79,25.51],
   '烟台':[121.39,37.52],
   '福州':[119.3,26.08],
   '瓦房店':[121.979603,39.627114],
   '即墨':[120.45,36.38],
   '抚顺':[123.97,41.97],
   '玉溪':[102.52,24.35],
   '张家口':[114.87,40.82],
   '阳泉':[113.57,37.85],
   '莱州':[119.942327,37.177017],
   '湖州':[120.1,30.86],
   '汕头':[116.69,23.39],
   '昆山':[120.95,31.39],
   '宁波':[121.56,29.86],
   '湛江':[110.359377,21.270708],
   '揭阳':[116.35,23.55],
   '荣成':[122.41,37.16],
   '连云港':[119.16,34.59],
   '葫芦岛':[120.836932,40.711052],
   '常熟':[120.74,31.64],
   '东莞':[113.75,23.04],
   '河源':[114.68,23.73],
   '淮安':[119.15,33.5],
   '泰州':[119.9,32.49],
   '南宁':[108.33,22.84],
   '营口':[122.18,40.65],
   '惠州':[114.4,23.09],
   '江阴':[120.26,31.91],
   '蓬莱':[120.75,37.8],
   '韶关':[113.62,24.84],
   '嘉峪关':[98.289152,39.77313],
   '广州':[113.23,23.16],
   '延安':[109.47,36.6],
   '太原':[112.53,37.87],
   '清远':[113.01,23.7],
   '中山':[113.38,22.52],
   '昆明':[102.73,25.04],
   '寿光':[118.73,36.86],
   '盘锦':[122.070714,41.119997],
   '长治':[113.08,36.18],
   '深圳':[114.07,22.62],
   '珠海':[113.52,22.3],
   '宿迁':[118.3,33.96],
   '咸阳':[108.72,34.36],
   '铜川':[109.11,35.09],
   '平度':[119.97,36.77],
   '佛山':[113.11,23.05],
   '海口':[110.35,20.02],
   '江门':[113.06,22.61],
   '章丘':[117.53,36.72],
   '肇庆':[112.44,23.05],
   '大连':[121.62,38.92],
   '临汾':[111.5,36.08],
   '吴江':[120.63,31.16],
   '石嘴山':[106.39,39.04],
   '沈阳':[123.38,41.8],
   '苏州':[120.62,31.32],
   '茂名':[110.88,21.68],
   '嘉兴':[120.76,30.77],
   '长春':[125.35,43.88],
   '胶州':[120.03336,36.264622],
   '银川':[106.27,38.47],
   '张家港':[120.555821,31.875428],
   '三门峡':[111.19,34.76],
   '锦州':[121.15,41.13],
   '南昌':[115.89,28.68],
   '柳州':[109.4,24.33],
   '三亚':[109.511909,18.252847],
   '自贡':[104.778442,29.33903],
   '吉林':[126.57,43.87],
   '阳江':[111.95,21.85],
   '泸州':[105.39,28.91],
   '西宁':[101.74,36.56],
   '宜宾':[104.56,29.77],
   '呼和浩特':[111.65,40.82],
   '成都':[104.06,30.67],
   '大同':[113.3,40.12],
   '镇江':[119.44,32.2],
   '桂林':[110.28,25.29],
   '张家界':[110.479191,29.117096],
   '宜兴':[119.82,31.36],
   '北海':[109.12,21.49],
   '西安':[108.95,34.27],
   '金坛':[119.56,31.74],
   '东营':[118.49,37.46],
   '牡丹江':[129.58,44.6],
   '遵义':[106.9,27.7],
   '绍兴':[120.58,30.01],
   '扬州':[119.42,32.39],
   '常州':[119.95,31.79],
   '潍坊':[119.1,36.62],
   '重庆':[106.54,29.59],
   '台州':[121.420757,28.656386],
   '南京':[118.78,32.04],
   '滨州':[118.03,37.36],
   '贵阳':[106.71,26.57],
   '无锡':[120.29,31.59],
   '本溪':[123.73,41.3],
   '克拉玛依':[84.77,45.59],
   '渭南':[109.5,34.52],
   '马鞍山':[118.48,31.56],
   '宝鸡':[107.15,34.38],
   '焦作':[113.21,35.24],
   '句容':[119.16,31.95],
   '北京':[116.46,39.92],
   '徐州':[117.2,34.26],
   '衡水':[115.72,37.72],
   '包头':[110,40.58],
   '绵阳':[104.73,31.48],
   '乌鲁木齐':[87.68,43.77],
   '枣庄':[117.57,34.86],
   '杭州':[120.19,30.26],
   '淄博':[118.05,36.78],
   '鞍山':[122.85,41.12],
   '溧阳':[119.48,31.43],
   '库尔勒':[86.06,41.68],
   '安阳':[114.35,36.1],
   '开封':[114.35,34.79],
   '济南':[117,36.65],
   '德阳':[104.37,31.13],
   '温州':[120.65,28.01],
   '九江':[115.97,29.71],
   '邯郸':[114.47,36.6],
   '临安':[119.72,30.23],
   '兰州':[103.73,36.03],
   '沧州':[116.83,38.33],
   '临沂':[118.35,35.05],
   '南充':[106.110698,30.837793],
   '天津':[117.2,39.13],
   '富阳':[119.95,30.07],
   '泰安':[117.13,36.18],
   '诸暨':[120.23,29.71],
   '郑州':[113.65,34.76],
   '哈尔滨':[126.63,45.75],
   '聊城':[115.97,36.45],
   '芜湖':[118.38,31.33],
   '唐山':[118.02,39.63],
   '平顶山':[113.29,33.75],
   '邢台':[114.48,37.05],
   '德州':[116.29,37.45],
   '济宁':[116.59,35.38],
   '荆州':[112.239741,30.335165],
   '宜昌':[111.3,30.7],
   '义乌':[120.06,29.32],
   '丽水':[119.92,28.45],
   '洛阳':[112.44,34.7],
   '秦皇岛':[119.57,39.95],
   '株洲':[113.16,27.83],
   '石家庄':[114.48,38.03],
   '莱芜':[117.67,36.19],
   '常德':[111.69,29.05],
   '保定':[115.48,38.85],
   '湘潭':[112.91,27.87],
   '金华':[119.64,29.12],
   '岳阳':[113.09,29.37],
   '长沙':[113,28.21],
   '衢州':[118.88,28.97],
   '廊坊':[116.7,39.53],
   '菏泽':[115.480656,35.23375],
   '合肥':[117.27,31.86],
   '武汉':[114.31,30.52],
   '大庆':[125.03,46.58]
};

function convertData(data) {
   var res = [];
   for (var i = 0; i < data.length; i++) {
       var geoCoord = geoCoordMap[data[i].name];
       if (geoCoord) {
           res.push({
               name: data[i].name,
               value: geoCoord.concat(data[i].value)
           });
       }
   }
   return res;
};

function randomValue() {
    return Math.round(Math.random()*1000);
}



option = {
    tooltip: {},
    visualMap: {
        min: 0,
        max: 1500,
        left: 'left',
        top: 'bottom',
        text: ['High','Low'],
        //seriesIndex: [1],
        inRange: {
            color: ['#e0ffff', '#006edd']
        },
        calculable : true
    },
    geo: {
        map: 'china',
        roam: true,
        label: {
            normal: {
                show: false, //默认不显示省名字
                textStyle: {
                    color: 'rgba(0,0,0,0.4)'
                }
            }
        },
        itemStyle: {
            normal:{
                borderColor: 'rgba(0, 0, 0, 0.2)'
            },
            emphasis:{
                areaColor: null,
                shadowOffsetX: 0,
                shadowOffsetY: 0,
                shadowBlur: 20,
                borderWidth: 0,
                shadowColor: 'rgba(0, 0, 0, 0.5)'
            }
        }
    },
    series : [
       {
           type: 'scatter',
           coordinateSystem: 'geo',
           data: convertData(data),
           //symbolSize: 20,
           //symbol: 'path://M1705.06,1318.313v-89.254l-319.9-221.799l0.073-208.063c0.521-84.662-26.629-121.796-63.961-121.491c-37.332-0.305-64.482,36.829-63.961,121.491l0.073,208.063l-319.9,221.799v89.254l330.343-157.288l12.238,241.308l-134.449,92.931l0.531,42.034l175.125-42.917l175.125,42.917l0.531-42.034l-134.449-92.931l12.238-241.308L1705.06,1318.313z',
           //symbolRotate: 0,
           label: {
               normal: {
                   formatter: '{b}',
                   position: 'center',
                   show: false
               },
               emphasis: {
                   show: true
               }
           },
           itemStyle: {
               normal: {
                    color: '#F06C00'
               }
           }
        },
        {
            //name: 'categoryA',
            type: 'map',
            geoIndex: 0,
            // tooltip: {show: false},
            data:[
                {name: '北京', value: randomValue()},
                {name: '天津', value: randomValue()},
                {name: '上海', value: randomValue()},
                {name: '重庆', value: randomValue()},
                {name: '河北', value: randomValue()},
                {name: '河南', value: randomValue()},
                {name: '云南', value: randomValue()},
                {name: '辽宁', value: randomValue()},
                {name: '黑龙江', value: randomValue()},
                {name: '湖南', value: randomValue()},
                {name: '安徽', value: randomValue()},
                {name: '山东', value: randomValue()},
                {name: '新疆', value: randomValue()},
                {name: '江苏', value: randomValue()},
                {name: '浙江', value: randomValue()},
                {name: '江西', value: randomValue()},
                {name: '湖北', value: randomValue()},
                {name: '广西', value: randomValue()},
                {name: '甘肃', value: randomValue()},
                {name: '山西', value: randomValue()},
                {name: '内蒙古', value: randomValue()},
                {name: '陕西', value: randomValue()},
                {name: '吉林', value: randomValue()},
                {name: '福建', value: randomValue()},
                {name: '贵州', value: randomValue()},
                {name: '广东', value: 3350},
                {name: '青海', value: randomValue()},
                {name: '西藏', value: randomValue()},
                {name: '四川', value: randomValue()},
                {name: '宁夏', value: randomValue()},
                {name: '海南', value: randomValue()},
                {name: '台湾', value: randomValue()},
                {name: '香港', value: randomValue()},
                {name: '澳门', value: randomValue()}
            ]
        }
    ]
};
if (option && typeof option === "object") {
    myChart.setOption(option, true);
}

//----------------------------------------------------------年龄比例---------------------------------------------------------------------------
       

     
     
var dom = document.getElementById("hx2");
var myChart = echarts.init(dom);
var app = {};
var data = [{
    "name": ">10",
    "value": 80
}, {
    "name": "11-20",
    "value": 87.8
}, {
    "name": "21-30",
    "value": 82
}, {
    "name": "31-40",
    "value": 80
}, {
    "name": "41-50",
    "value": 70
}, {
    "name": "51-67",
    "value": 67
}, {
    "name": ">60",
    "value": 63
}];
var xData = [],
    yData = [];
var min = 50; 
data.map(function(a, b) {
    xData.push(a.name);
    if (a.value === 0) {
        yData.push(a.value + min);
    } else {
        yData.push(a.value);
    }
});
option = {
    backgroundColor:"#111c4e",
    color: ['#3398DB'],
    tooltip: {
        trigger: 'axis',
        axisPointer: {
            type: 'line',
            lineStyle: {
                opacity: 0
            }
        },
        formatter: function(prams) {
            if (prams[0].data === min) {
                return "合格率：0%"
            } else {
                return "指数：" + prams[0].data 
            }
        }
    },
    legend: {
        data: ['直接访问', '背景'],
        show: false
    },
    grid: {
        left: '0%',
        right: '0%',
        bottom: '5%',
        top: '7%',
        height: '85%',
        containLabel: true,
        z: 22
    },
    xAxis: [{
        type: 'category',
        gridIndex: 0,
        data: xData,
        axisTick: {
            alignWithLabel: true
        },
        axisLine: {
            lineStyle: {
                color: '#0c3b71'
            }
        },
        axisLabel: {
            show: true,
             color: 'rgb(170,170,170)',
             fontSize:16
        }
    }],
    yAxis: [{
            type: 'value',
            gridIndex: 0,
            splitLine: {
                show: false
            },
            axisTick: {
                show: false
            },
            min: min,
            max: 100,
            axisLine: {
                lineStyle: {
                    color: '#0c3b71'
                }
            },
            axisLabel: {
                color: 'rgb(170,170,170)',
                formatter: '{value} %'
            }
        },
        {
            type: 'value',
            gridIndex: 0,
            min: min,
            max: 100,
            splitNumber: 12,
            splitLine: {
                show: false
            },
            axisLine: {
                show: false
            },
            axisTick: {
                show: false
            },
            axisLabel: {
                show: false
            },
            splitArea: {
                show: true,
                areaStyle: {
                    color: ['rgba(250,250,250,0.0)', 'rgba(250,250,250,0.05)']
                }
            }
        }
    ],
    series: [{
            name: '合格率',
            type: 'bar',
            barWidth: '30%',
            xAxisIndex: 0,
            yAxisIndex: 0,
            itemStyle: {
                normal: {
                    barBorderRadius: 30,
                    color: new echarts.graphic.LinearGradient(
                        0, 0, 0, 1, [{
                                offset: 0,
                                color: '#00feff'
                            },
                            {
                                offset: 0.5,
                                color: '#027eff'
                            },
                            {
                                offset: 1,
                                color: '#0286ff'
                            }
                        ]
                    )
                }
            },
            data: yData,
            zlevel: 11

        },
        {
            name: '背景',
            type: 'bar',
            barWidth: '50%',
            xAxisIndex: 0,
            yAxisIndex: 1,
            barGap: '-135%',
            data: [100, 100, 100, 100, 100, 100, 100],
            itemStyle: {
                normal: {
                    color: 'rgba(255,255,255,0.1)'
                }
            },
            zlevel: 9
        },
      
    ]
};       
if (option && typeof option === "object") {
    myChart.setOption(option, true);
}
   
    
     
var dom = document.getElementById("hx3");
var myChart = echarts.init(dom);
var app = {};
option = {
    backgroundColor: '#2c343c',

    title: {
        text: '用户画像',
        left: 'center',
        top: 20,
        textStyle: {
            color: '#ccc'
        }
    },

    tooltip : {
        trigger: 'item',
        formatter: "{a} <br/>{b} : {c} ({d}%)"
    },

    visualMap: {
        show: false,
        min: 80,
        max: 600,
        inRange: {
            colorLightness: [0, 1]
        }
    },
    series : [
        {
            name:'用户画像',
            type:'pie',
            radius : '55%',
            center: ['50%', '50%'],
            data:[
                {value:335, name:'男性'},
                {value:320, name:'女性'},
                
            ].sort(function (a, b) { return a.value - b.value; }),
            roseType: 'radius',
            label: {
                normal: {
                    textStyle: {
                        color: 'rgba(255, 255, 255, 0.3)'
                    }
                }
            },
            labelLine: {
                normal: {
                    lineStyle: {
                        color: 'rgba(255, 255, 255, 0.3)'
                    },
                    smooth: 0.2,
                    length: 10,
                    length2: 20
                }
            },
            itemStyle: {
                normal: {
                    color: '#c23531',
                    shadowBlur: 200,
                    shadowColor: 'rgba(0, 0, 0, 0.5)'
                }
            },

            animationType: 'scale',
            animationEasing: 'elasticOut',
            animationDelay: function (idx) {
                return Math.random() * 200;
            }
        }
    ]
};     
if (option && typeof option === "object") {
    myChart.setOption(option, true);
}       
        
        
 //----------------------------------------------------------行业比例---------------------------------------------------------------------------       
        
var dom = document.getElementById("hx1");
var myChart = echarts.init(dom);
var app = {};        
        
 data = [{
    "value": 17.6,
    "name": "电信"
}, {
    "value": 16.5,
    "name": "金融"
}, {
    "value": 16.5,
    "name": "政府"
}, {
    "value": 15.5,
    "name": "饮食"
}, {
    "value": 14.8,
    "name": "IT"
}, {
    "value": 13.6,
    "name": "科技"
}, {
    "value": 13.4,
    "name": "教育"
}, {
    "value": 13.1,
    "name": "外贸"
}, ]

for (var n in data) {
    data[n]['name'] = data[n]['name'] + ' ' + data[n]['value'] + '%'
}

option = {
    /* backgroundColor: "#000",
    title: {
        text: '',
       // subtext: '',
        left: '50%',
        top: '30',
        textAlign: 'center',
        textStyle: {
            color: "#000",
            fontWeight: 'normal',
        }
    },*/
    tooltip: {
        trigger: 'item',
        formatter: "{b}"
    },
    series: [{
        type: 'treemap',
        width: '100%',
        height: '85%',
        top: '15%',
        roam: false, //是否开启拖拽漫游（移动和缩放）
        nodeClick: false, //点击节点后的行为,false无反应
        breadcrumb: {
            show: false
        },
        label: { //描述了每个矩形中，文本标签的样式。
            normal: {
                show: true,
                position: ['10%', '40%']
            }
        },
        itemStyle: {
            normal: {
                show: true,
                textStyle: {
                    color: '#fff',
                    fontSize: 16,
                },
                borderWidth: 1,
                borderColor: '#fff',
            },

            emphasis: {
                label: {
                    show: true
                }
            }
        },
        data: data
    }]
};       
        
if (option && typeof option === "object") {
    myChart.setOption(option, true);
}          
        
        
        
        
//-----------------------------------------------------其他函数--------------------------------------------------------------------------------      
        

   function xuanTu(dt){
      if (dt=="wx"){map.setMapType(BMAP_SATELLITE_MAP)} else { map.setMapType(BMAP_NORMAL_MAP)};//切换地图种类
   } 

        
         function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    drawingManager.close()
         }
        
</script>
   

