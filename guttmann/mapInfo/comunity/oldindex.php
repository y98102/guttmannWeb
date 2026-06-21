<?include '../../test/限制ip.php';?>
<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#allmap {height:100%; width: 100%;}
		#control{width:100%;}
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
	<title>南海家宽图层</title>
</head>
<body>
	<div id="allmap"></div>
	<div id="control">
		搜索周边地标：<input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  value="南海大道"/>
       <input type="button" value="搜索" onclick="sousuo()" /><br>
	</div>
</body>
</html>
<script type="text/javascript">
	// 百度地图API功能
	var map = new BMap.Map("allmap");
	map.centerAndZoom(new BMap.Point(113.164876,23.042025), 15);
	map.enableScrollWheelZoom();


		var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
		
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "#ff0000",fillOpacity: 0.0, fillColor: "none"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
			}    
		             
		});  
		
		
		    
   //----------------------------------------------------------搜索功能---------------------------------------------------  
    function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    }
	
	//---------------------------------------------------------------------------------------------------------------------------------
		
var NH001=new BMap.Polygon([new BMap.Point(113.125969,23.293505),
new BMap.Point(113.126325,23.293707),
new BMap.Point(113.126503,23.293631),
new BMap.Point(113.126573,23.293376),
new BMap.Point(113.126988,23.290788),
new BMap.Point(113.127378,23.289423),
new BMap.Point(113.12819,23.288608),
new BMap.Point(113.127939,23.28847),
new BMap.Point(113.127264,23.288452),
new BMap.Point(113.126392,23.28883),
new BMap.Point(113.12626,23.290049),
new BMap.Point(113.125969,23.293505),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH001);  
var  NH001info='里水区域中信山语湖<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 11<br>覆盖户数: 1110<br>入户方式:暗管';
NH001.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH001info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH001.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH002=new BMap.Polygon([new BMap.Point(113.13023,23.248707),
new BMap.Point(113.132786,23.249818),
new BMap.Point(113.133323,23.24786),
new BMap.Point(113.130805,23.246795),
new BMap.Point(113.13023,23.248707),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH002);  
var  NH002info='里水区域佛山市豹王滤芯制造有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数: 153<br>入户方式:';
NH002.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH002info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH002.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH003=new BMap.Polygon([new BMap.Point(113.193389,23.221296),
new BMap.Point(113.194312,23.221021),
new BMap.Point(113.194831,23.219789),
new BMap.Point(113.194784,23.219073),
new BMap.Point(113.193415,23.219847),
new BMap.Point(113.193389,23.221296),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH003);  
var  NH003info='里水区域河塱沙公寓二期<br>楼盘类型:低层小区<br>楼盘结构:低层<br>覆盖栋数: 15<br>覆盖户数: 2208<br>入户方式:';
NH003.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH003info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH003.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH004=new BMap.Polygon([new BMap.Point(113.133166,23.243764),
new BMap.Point(113.134296,23.243998),
new BMap.Point(113.13451,23.243072),
new BMap.Point(113.133393,23.242825),
new BMap.Point(113.133166,23.243764),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH004);  
var  NH004info='里水区域佛山市南海区里水王居门厂<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 136<br>入户方式:';
NH004.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH004info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH004.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH005=new BMap.Polygon([new BMap.Point(113.197858,23.193828),
new BMap.Point(113.199497,23.192622),
new BMap.Point(113.19899,23.191579),
new BMap.Point(113.19713,23.192239),
new BMap.Point(113.197858,23.193828),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH005);  
var  NH005info='里水区域糖果社区<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 22<br>覆盖户数: 1900<br>入户方式:暗管';
NH005.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH005info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH005.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH006=new BMap.Polygon([new BMap.Point(113.198745,23.196011),
new BMap.Point(113.200544,23.194297),
new BMap.Point(113.199317,23.19355),
new BMap.Point(113.197846,23.194634),
new BMap.Point(113.198745,23.196011),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH006);  
var  NH006info='里水区域时代糖果<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 18<br>覆盖户数: 1500<br>入户方式:暗管';
NH006.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH006info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH006.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH007=new BMap.Polygon([new BMap.Point(113.203349,23.189692),
new BMap.Point(113.20683,23.18483),
new BMap.Point(113.204992,23.183133),
new BMap.Point(113.203418,23.185119),
new BMap.Point(113.202577,23.185871),
new BMap.Point(113.201159,23.185351),
new BMap.Point(113.200864,23.186417),
new BMap.Point(113.20155,23.187413),
new BMap.Point(113.201356,23.18845),
new BMap.Point(113.203349,23.189692),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH007);  
var  NH007info='里水区域洲村村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 215<br>覆盖户数: 728<br>入户方式:';
NH007.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH007info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH007.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH008=new BMap.Polygon([new BMap.Point(113.205484,23.205371),
new BMap.Point(113.206325,23.205135),
new BMap.Point(113.206441,23.205538),
new BMap.Point(113.207146,23.205382),
new BMap.Point(113.207113,23.204055),
new BMap.Point(113.206273,23.20408),
new BMap.Point(113.206258,23.204342),
new BMap.Point(113.20527,23.204621),
new BMap.Point(113.205484,23.205371),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH008);  
var  NH008info='里水区域草场村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 130<br>覆盖户数: 550<br>入户方式:';
NH008.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH008info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH008.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH009=new BMap.Polygon([new BMap.Point(113.164223,23.171912),
new BMap.Point(113.164369,23.172012),
new BMap.Point(113.165269,23.171848),
new BMap.Point(113.165371,23.171484),
new BMap.Point(113.164868,23.17009),
new BMap.Point(113.163592,23.16943),
new BMap.Point(113.162763,23.170862),
new BMap.Point(113.164223,23.171912),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH009);  
var  NH009info='里水区域万科金色溪谷花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 12<br>覆盖户数: 780<br>入户方式:';
NH009.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH009info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH009.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH010=new BMap.Polygon([new BMap.Point(113.174201,23.152751),
new BMap.Point(113.173492,23.152409),
new BMap.Point(113.172357,23.153113),
new BMap.Point(113.17271,23.154419),
new BMap.Point(113.173691,23.154871),
new BMap.Point(113.174387,23.154916),
new BMap.Point(113.174568,23.155702),
new BMap.Point(113.174318,23.156244),
new BMap.Point(113.173778,23.157038),
new BMap.Point(113.173198,23.157199),
new BMap.Point(113.172528,23.157195),
new BMap.Point(113.172292,23.157286),
new BMap.Point(113.171887,23.157946),
new BMap.Point(113.172326,23.159168),
new BMap.Point(113.174193,23.158479),
new BMap.Point(113.174526,23.157662),
new BMap.Point(113.175247,23.156792),
new BMap.Point(113.175609,23.155745),
new BMap.Point(113.175557,23.155066),
new BMap.Point(113.175397,23.154374),
new BMap.Point(113.174201,23.152751),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH010);  
var  NH010info='里水区域南海里水沙涌村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 158<br>覆盖户数:800<br>入户方式:';
NH010.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH010info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH010.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH011=new BMap.Polygon([new BMap.Point(113.167832,23.20217),
new BMap.Point(113.17005,23.202025),
new BMap.Point(113.170233,23.201915),
new BMap.Point(113.170248,23.201106),
new BMap.Point(113.167784,23.200595),
new BMap.Point(113.167832,23.20217),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH011);  
var  NH011info='里水区域里水第一城<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 15<br>覆盖户数: 808<br>入户方式:暗管';
NH011.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH011info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH011.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH012=new BMap.Polygon([new BMap.Point(113.186334,23.195878),
new BMap.Point(113.186923,23.19571),
new BMap.Point(113.18739,23.195763),
new BMap.Point(113.188007,23.196238),
new BMap.Point(113.18812,23.196119),
new BMap.Point(113.188215,23.195321),
new BMap.Point(113.187654,23.194933),
new BMap.Point(113.186749,23.194843),
new BMap.Point(113.18627,23.195034),
new BMap.Point(113.186334,23.195878),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH012);  
var  NH012info='里水区域志高花园二期<br>楼盘类型:低层小区<br>楼盘结构:低层<br>覆盖栋数: 15<br>覆盖户数: 1366<br>入户方式:';
NH012.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH012info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH012.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH013=new BMap.Polygon([new BMap.Point(113.187597,23.193613),
new BMap.Point(113.187292,23.193489),
new BMap.Point(113.187287,23.193501),
new BMap.Point(113.187111,23.193892),
new BMap.Point(113.187428,23.194333),
new BMap.Point(113.188328,23.194669),
new BMap.Point(113.188598,23.194575),
new BMap.Point(113.18866,23.194376),
new BMap.Point(113.188457,23.194269),
new BMap.Point(113.187908,23.194073),
new BMap.Point(113.187767,23.193878),
new BMap.Point(113.187553,23.193795),
new BMap.Point(113.187597,23.193613),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH013);  
var  NH013info='里水区域三头岗公寓二期<br>楼盘类型:低层小区<br>楼盘结构:低层<br>覆盖栋数: 7<br>覆盖户数: 744<br>入户方式:';
NH013.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH013info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH013.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH014=new BMap.Polygon([new BMap.Point(113.143454,23.179303),
new BMap.Point(113.143491,23.179412),
new BMap.Point(113.143849,23.179587),
new BMap.Point(113.145022,23.179886),
new BMap.Point(113.145108,23.179789),
new BMap.Point(113.145015,23.17936),
new BMap.Point(113.145118,23.176923),
new BMap.Point(113.145449,23.176218),
new BMap.Point(113.143498,23.176209),
new BMap.Point(113.143303,23.176429),
new BMap.Point(113.143454,23.179303),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH014);  
var  NH014info='里水区域南海里水海逸锦绣蓝湾<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 21<br>覆盖户数: 1166<br>入户方式:';
NH014.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH014info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH014.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH015=new BMap.Polygon([new BMap.Point(113.171837,23.152766),
new BMap.Point(113.172298,23.152992),
new BMap.Point(113.173021,23.152502),
new BMap.Point(113.172469,23.151393),
new BMap.Point(113.172596,23.150552),
new BMap.Point(113.172583,23.150507),
new BMap.Point(113.172195,23.15014),
new BMap.Point(113.17218,23.150133),
new BMap.Point(113.172539,23.14986),
new BMap.Point(113.171452,23.148269),
new BMap.Point(113.170761,23.1486),
new BMap.Point(113.170316,23.148964),
new BMap.Point(113.170206,23.149457),
new BMap.Point(113.171152,23.149989),
new BMap.Point(113.171232,23.150371),
new BMap.Point(113.1705,23.151148),
new BMap.Point(113.170354,23.151928),
new BMap.Point(113.170359,23.152086),
new BMap.Point(113.171482,23.152349),
new BMap.Point(113.171837,23.152766),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH015);  
var  NH015info='里水区域里水沙涌下沙村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 550<br>覆盖户数: 1160<br>入户方式:飞线';
NH015.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH015info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH015.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH016=new BMap.Polygon([new BMap.Point(113.14259,23.225091),
new BMap.Point(113.143771,23.225116),
new BMap.Point(113.143979,23.22547),
new BMap.Point(113.145669,23.22541),
new BMap.Point(113.146241,23.225167),
new BMap.Point(113.146164,23.224702),
new BMap.Point(113.147196,23.224538),
new BMap.Point(113.147023,23.223664),
new BMap.Point(113.143725,23.224187),
new BMap.Point(113.142626,23.224207),
new BMap.Point(113.14259,23.225091),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH016);  
var  NH016info='里水区域南海里水宏岗村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 560<br>覆盖户数: 627<br>入户方式:';
NH016.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH016info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH016.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH017=new BMap.Polygon([new BMap.Point(113.160747,23.140944),
new BMap.Point(113.160974,23.141058),
new BMap.Point(113.161631,23.140542),
new BMap.Point(113.16183,23.140725),
new BMap.Point(113.162115,23.141665),
new BMap.Point(113.16264,23.141989),
new BMap.Point(113.163016,23.141885),
new BMap.Point(113.163099,23.142239),
new BMap.Point(113.162998,23.142533),
new BMap.Point(113.163026,23.142985),
new BMap.Point(113.163468,23.142954),
new BMap.Point(113.164484,23.142541),
new BMap.Point(113.16528,23.143156),
new BMap.Point(113.166677,23.141653),
new BMap.Point(113.164834,23.140376),
new BMap.Point(113.164553,23.139587),
new BMap.Point(113.165108,23.139446),
new BMap.Point(113.165126,23.138014),
new BMap.Point(113.165137,23.138014),
new BMap.Point(113.165827,23.13794),
new BMap.Point(113.165901,23.13749),
new BMap.Point(113.165305,23.137043),
new BMap.Point(113.163069,23.137796),
new BMap.Point(113.163309,23.13803),
new BMap.Point(113.163185,23.138974),
new BMap.Point(113.162571,23.13956),
new BMap.Point(113.160616,23.139516),
new BMap.Point(113.159813,23.139228),
new BMap.Point(113.159422,23.139556),
new BMap.Point(113.160747,23.140944),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH017);  
var  NH017info='里水区域南海里水沙涌大步村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 950<br>覆盖户数: 1344<br>入户方式:';
NH017.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH017info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH017.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH018=new BMap.Polygon([new BMap.Point(113.184127,23.203754),
new BMap.Point(113.185975,23.20361),
new BMap.Point(113.186826,23.204209),
new BMap.Point(113.190661,23.203714),
new BMap.Point(113.1903,23.202888),
new BMap.Point(113.190498,23.200093),
new BMap.Point(113.18979,23.199852),
new BMap.Point(113.189269,23.199261),
new BMap.Point(113.187602,23.199357),
new BMap.Point(113.187461,23.202567),
new BMap.Point(113.184134,23.202832),
new BMap.Point(113.184127,23.203754),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH018);  
var  NH018info='里水区域南海里水胜利社区五一村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 190<br>覆盖户数: 754<br>入户方式:';
NH018.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH018info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH018.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH019=new BMap.Polygon([new BMap.Point(113.163183,23.204465),
new BMap.Point(113.163885,23.204704),
new BMap.Point(113.164142,23.204085),
new BMap.Point(113.163503,23.203829),
new BMap.Point(113.163183,23.204465),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH019);  
var  NH019info='里水区域星御名都<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 4<br>覆盖户数: 224<br>入户方式:暗管';
NH019.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH019info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH019.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH020=new BMap.Polygon([new BMap.Point(113.118489,23.241326),
new BMap.Point(113.119161,23.241543),
new BMap.Point(113.119949,23.241441),
new BMap.Point(113.120011,23.240882),
new BMap.Point(113.119735,23.240628),
new BMap.Point(113.118865,23.240904),
new BMap.Point(113.118479,23.241046),
new BMap.Point(113.118489,23.241326),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH020);  
var  NH020info='里水区域海纳公馆<br>楼盘类型:成熟社区<br>楼盘结构:高层<br>覆盖栋数: 8<br>覆盖户数: 1204<br>入户方式:';
NH020.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH020info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH020.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH021=new BMap.Polygon([new BMap.Point(113.146271,23.14673),
new BMap.Point(113.147971,23.150669),
new BMap.Point(113.149023,23.15149),
new BMap.Point(113.151201,23.150692),
new BMap.Point(113.152558,23.150201),
new BMap.Point(113.153602,23.148948),
new BMap.Point(113.153902,23.147479),
new BMap.Point(113.152567,23.1451),
new BMap.Point(113.151337,23.145667),
new BMap.Point(113.148807,23.145503),
new BMap.Point(113.146838,23.145496),
new BMap.Point(113.144153,23.146136),
new BMap.Point(113.146271,23.14673),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH021);  
var  NH021info='里水区域南海碧桂园<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数: 43<br>覆盖户数: 1680<br>入户方式:';
NH021.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH021info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH021.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH022=new BMap.Polygon([new BMap.Point(113.133479,23.262067),
new BMap.Point(113.134307,23.261103),
new BMap.Point(113.132091,23.260168),
new BMap.Point(113.131756,23.260633),
new BMap.Point(113.132323,23.261057),
new BMap.Point(113.132771,23.26141),
new BMap.Point(113.133251,23.261818),
new BMap.Point(113.133479,23.262067),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH022);  
var  NH022info='里水区域海畔花园<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数: 42<br>覆盖户数: 424<br>入户方式:暗管';
NH022.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH022info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH022.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH023=new BMap.Polygon([new BMap.Point(113.121685,23.243068),
new BMap.Point(113.121479,23.245162),
new BMap.Point(113.1228,23.245467),
new BMap.Point(113.12303,23.243594),
new BMap.Point(113.12255,23.24317),
new BMap.Point(113.121685,23.243068),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH023);  
var  NH023info='里水区域钡特集团<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 156<br>入户方式:';
NH023.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH023info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH023.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH024=new BMap.Polygon([new BMap.Point(113.199598,23.115123),
new BMap.Point(113.199577,23.113998),
new BMap.Point(113.199035,23.113985),
new BMap.Point(113.199097,23.11738),
new BMap.Point(113.200079,23.117304),
new BMap.Point(113.200093,23.115162),
new BMap.Point(113.199598,23.115123),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH024);  
var  NH024info='黄岐区域明珠广场<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:60<br>覆盖户数:1992<br>入户方式:穿孔、原已入户、FTTH+POE';
NH024.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH024info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH024.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH025=new BMap.Polygon([new BMap.Point(113.199126,23.117989),
new BMap.Point(113.200545,23.118569),
new BMap.Point(113.200541,23.118093),
new BMap.Point(113.200362,23.117513),
new BMap.Point(113.199132,23.117588),
new BMap.Point(113.199126,23.117989),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH025);  
var  NH025info='黄岐区域富景大厦<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:6<br>覆盖户数:462<br>入户方式:穿孔、原已入户';
NH025.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH025info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH025.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH026=new BMap.Polygon([new BMap.Point(113.198711,23.117648),
new BMap.Point(113.198747,23.114007),
new BMap.Point(113.196732,23.114064),
new BMap.Point(113.196634,23.11625),
new BMap.Point(113.198711,23.117648),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH026);  
var  NH026info='黄岐区域中南花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:57<br>覆盖户数:2180<br>入户方式:穿管、穿孔';
NH026.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH026info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH026.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH027=new BMap.Polygon([new BMap.Point(113.19115,23.114946),
new BMap.Point(113.192811,23.114892),
new BMap.Point(113.192832,23.114059),
new BMap.Point(113.191144,23.114129),
new BMap.Point(113.19115,23.114946),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH027);  
var  NH027info='黄岐区域怡富广场<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:8<br>覆盖户数:1210<br>入户方式:穿孔';
NH027.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH027info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH027.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH028=new BMap.Polygon([new BMap.Point(113.190662,23.113946),
new BMap.Point(113.191848,23.113902),
new BMap.Point(113.191865,23.113629),
new BMap.Point(113.191426,23.113222),
new BMap.Point(113.190676,23.113235),
new BMap.Point(113.190662,23.113946),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH028);  
var  NH028info='黄岐区域怡丰新村<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:7<br>覆盖户数:432<br>入户方式:穿孔';
NH028.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH028info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH028.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH029=new BMap.Polygon([new BMap.Point(113.200136,23.121988),
new BMap.Point(113.20132,23.121724),
new BMap.Point(113.201209,23.120858),
new BMap.Point(113.199959,23.121033),
new BMap.Point(113.200136,23.121988),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH029);  
var  NH029info='黄岐区域东苑小区<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:16<br>覆盖户数:985<br>入户方式:穿孔';
NH029.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH029info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH029.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH030=new BMap.Polygon([new BMap.Point(113.199306,23.121975),
new BMap.Point(113.200007,23.121907),
new BMap.Point(113.199868,23.121075),
new BMap.Point(113.199228,23.121167),
new BMap.Point(113.199306,23.121975),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH030);  
var  NH030info='黄岐区域中环广场<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:9<br>覆盖户数:400<br>入户方式:穿管、穿孔';
NH030.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH030info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH030.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH031=new BMap.Polygon([new BMap.Point(113.194664,23.122466),
new BMap.Point(113.19588,23.122403),
new BMap.Point(113.195875,23.121957),
new BMap.Point(113.194655,23.121992),
new BMap.Point(113.194664,23.122466),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH031);  
var  NH031info='黄岐区域西苑大厦<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:8<br>覆盖户数:560<br>入户方式:穿孔';
NH031.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH031info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH031.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH032=new BMap.Polygon([new BMap.Point(113.194618,23.121884),
new BMap.Point(113.196013,23.121868),
new BMap.Point(113.196008,23.121179),
new BMap.Point(113.194649,23.121222),
new BMap.Point(113.194618,23.121884),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH032);  
var  NH032info='黄岐区域岐丰广场<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:12<br>覆盖户数:616<br>入户方式:穿孔';
NH032.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH032info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH032.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH033=new BMap.Polygon([new BMap.Point(113.19696,23.125255),
new BMap.Point(113.1968,23.124478),
new BMap.Point(113.194886,23.124692),
new BMap.Point(113.19509,23.12603),
new BMap.Point(113.195895,23.126789),
new BMap.Point(113.196761,23.126309),
new BMap.Point(113.196422,23.125443),
new BMap.Point(113.19696,23.125255),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH033);  
var  NH033info='黄岐区域瑞丽花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:33<br>覆盖户数:1120<br>入户方式:穿孔、明线、线槽、原已入户';
NH033.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH033info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH033.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH034=new BMap.Polygon([new BMap.Point(113.200008,23.126317),
new BMap.Point(113.199148,23.122478),
new BMap.Point(113.198791,23.122811),
new BMap.Point(113.199643,23.126357),
new BMap.Point(113.200008,23.126317),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH034);  
var  NH034info='黄岐区域黄岐商业街<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:14<br>覆盖户数:2197<br>入户方式:穿孔';
NH034.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH034info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH034.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH035=new BMap.Polygon([new BMap.Point(113.193853,23.121157),
new BMap.Point(113.193647,23.118684),
new BMap.Point(113.19312,23.118697),
new BMap.Point(113.193115,23.121189),
new BMap.Point(113.193853,23.121157),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH035);  
var  NH035info='黄岐区域怡海花园<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:27<br>覆盖户数:588<br>入户方式:穿孔';
NH035.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH035info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH035.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH036=new BMap.Polygon([new BMap.Point(113.192791,23.122355),
new BMap.Point(113.19279,23.121124),
new BMap.Point(113.19136,23.120105),
new BMap.Point(113.19069,23.120136),
new BMap.Point(113.190669,23.122453),
new BMap.Point(113.192791,23.122355),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH036);  
var  NH036info='黄岐区域嘉乐花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:69<br>覆盖户数:1817<br>入户方式:穿管、穿孔、明线、线槽、FTTH+POE';
NH036.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH036info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH036.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH037=new BMap.Polygon([new BMap.Point(113.190611,23.124427),
new BMap.Point(113.191625,23.124299),
new BMap.Point(113.191573,23.122953),
new BMap.Point(113.190569,23.12301),
new BMap.Point(113.190611,23.124427),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH037);  
var  NH037info='黄岐区域华侨花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:18<br>覆盖户数:744<br>入户方式:穿管、穿孔、原已入户';
NH037.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH037info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH037.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH038=new BMap.Polygon([new BMap.Point(113.189036,23.124365),
new BMap.Point(113.189175,23.123089),
new BMap.Point(113.188144,23.123111),
new BMap.Point(113.188175,23.123827),
new BMap.Point(113.188585,23.124258),
new BMap.Point(113.189036,23.124365),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH038);  
var  NH038info='黄岐区域福盛花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:7<br>覆盖户数:708<br>入户方式:穿孔';
NH038.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH038info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH038.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH039=new BMap.Polygon([new BMap.Point(113.190677,23.126527),
new BMap.Point(113.192762,23.126512),
new BMap.Point(113.192775,23.124855),
new BMap.Point(113.190674,23.124875),
new BMap.Point(113.190677,23.126527),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH039);  
var  NH039info='黄岐区域河畔花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:48<br>覆盖户数:1822<br>入户方式:穿管、穿孔、原已入户';
NH039.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH039info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH039.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH040=new BMap.Polygon([new BMap.Point(113.193322,23.12677),
new BMap.Point(113.193318,23.125195),
new BMap.Point(113.193077,23.125207),
new BMap.Point(113.193136,23.126965),
new BMap.Point(113.19369,23.128078),
new BMap.Point(113.193859,23.127931),
new BMap.Point(113.193322,23.12677),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH040);  
var  NH040info='黄岐区域江滨大厦<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:16<br>覆盖户数:768<br>入户方式:穿孔';
NH040.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH040info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH040.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH041=new BMap.Polygon([new BMap.Point(113.206628,23.123311),
new BMap.Point(113.207699,23.122565),
new BMap.Point(113.206401,23.122174),
new BMap.Point(113.206628,23.123311),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH041);  
var  NH041info='黄岐区域黄岐花园<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:15<br>覆盖户数:322<br>入户方式:明线、线槽';
NH041.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH041info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH041.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH042=new BMap.Polygon([new BMap.Point(113.209503,23.123197),
new BMap.Point(113.21064,23.123441),
new BMap.Point(113.21081,23.122931),
new BMap.Point(113.20968,23.122591),
new BMap.Point(113.209503,23.123197),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH042);  
var  NH042info='黄岐区域银海花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数:3<br>覆盖户数:725<br>入户方式:穿管、穿孔';
NH042.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH042info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH042.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH043=new BMap.Polygon([new BMap.Point(113.184952,23.122675),
new BMap.Point(113.186011,23.12242),
new BMap.Point(113.187184,23.122469),
new BMap.Point(113.187032,23.12108),
new BMap.Point(113.18479,23.121495),
new BMap.Point(113.184952,23.122675),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH043);  
var  NH043info='黄岐区域嘉洲花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:41<br>覆盖户数:1604<br>入户方式:穿管、穿孔、原已入户';
NH043.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH043info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH043.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH044=new BMap.Polygon([new BMap.Point(113.18272,23.122948),
new BMap.Point(113.183907,23.122698),
new BMap.Point(113.183814,23.121565),
new BMap.Point(113.181782,23.122031),
new BMap.Point(113.18272,23.122948),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH044);  
var  NH044info='黄岐区域丽新怡苑<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:11<br>覆盖户数:491<br>入户方式:穿孔';
NH044.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH044info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH044.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH045=new BMap.Polygon([new BMap.Point(113.1883,23.131991),
new BMap.Point(113.189649,23.131734),
new BMap.Point(113.191634,23.13004),
new BMap.Point(113.18935,23.129627),
new BMap.Point(113.188629,23.13015),
new BMap.Point(113.188096,23.131024),
new BMap.Point(113.1883,23.131991),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH045);  
var  NH045info='黄岐区域黄岐第一城<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:20<br>覆盖户数:1600<br>入户方式:穿孔';
NH045.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH045info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH045.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH046=new BMap.Polygon([new BMap.Point(113.186802,23.136155),
new BMap.Point(113.189536,23.135486),
new BMap.Point(113.19051,23.133435),
new BMap.Point(113.190319,23.133323),
new BMap.Point(113.189939,23.133532),
new BMap.Point(113.188007,23.134122),
new BMap.Point(113.187909,23.134382),
new BMap.Point(113.186389,23.134858),
new BMap.Point(113.186802,23.136155),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH046);  
var  NH046info='黄岐区域半岛花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:62<br>覆盖户数:1892<br>入户方式:穿管、穿孔、原已入户';
NH046.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH046info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH046.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH047=new BMap.Polygon([new BMap.Point(113.195894,23.130989),
new BMap.Point(113.197035,23.132368),
new BMap.Point(113.198424,23.132363),
new BMap.Point(113.196753,23.130286),
new BMap.Point(113.195894,23.130989),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH047);  
var  NH047info='黄岐区域新荔湾花苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:44<br>覆盖户数:2464<br>入户方式:穿管、穿孔';
NH047.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH047info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH047.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH048=new BMap.Polygon([new BMap.Point(113.196835,23.133399),
new BMap.Point(113.195376,23.131411),
new BMap.Point(113.193773,23.134024),
new BMap.Point(113.194397,23.135724),
new BMap.Point(113.197748,23.135686),
new BMap.Point(113.196835,23.133399),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH048);  
var  NH048info='黄岐区域沙面新城<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:46<br>覆盖户数:2026<br>入户方式:穿管、穿孔';
NH048.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH048info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH048.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH049=new BMap.Polygon([new BMap.Point(113.209613,23.146892),
new BMap.Point(113.21767,23.146935),
new BMap.Point(113.217794,23.145692),
new BMap.Point(113.215696,23.145531),
new BMap.Point(113.216018,23.143027),
new BMap.Point(113.215003,23.142419),
new BMap.Point(113.213028,23.142576),
new BMap.Point(113.212549,23.144301),
new BMap.Point(113.209644,23.144537),
new BMap.Point(113.209613,23.146892),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH049);  
var  NH049info='黄岐区域中海金沙湾<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数:50<br>覆盖户数:7538<br>入户方式:穿管、穿孔、明线、线槽、原已入户';
NH049.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH049info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH049.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH050=new BMap.Polygon([new BMap.Point(113.19679,23.113803),
new BMap.Point(113.198756,23.113761),
new BMap.Point(113.198702,23.112014),
new BMap.Point(113.196793,23.112022),
new BMap.Point(113.19679,23.113803),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH050);  
var  NH050info='黄岐区域中南海晖园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:25<br>覆盖户数:1177<br>入户方式:穿管、穿孔';
NH050.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH050info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH050.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH051=new BMap.Polygon([new BMap.Point(113.205395,23.126083),
new BMap.Point(113.206815,23.125866),
new BMap.Point(113.206676,23.124574),
new BMap.Point(113.205251,23.12477),
new BMap.Point(113.205395,23.126083),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH051);  
var  NH051info='黄岐区域龙城小区<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:26<br>覆盖户数:714<br>入户方式:穿孔';
NH051.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH051info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH051.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH052=new BMap.Polygon([new BMap.Point(113.199875,23.120248),
new BMap.Point(113.199784,23.118897),
new BMap.Point(113.199027,23.11866),
new BMap.Point(113.199122,23.120305),
new BMap.Point(113.199875,23.120248),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH052);  
var  NH052info='黄岐区域宏威中心<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数:20<br>覆盖户数:610<br>入户方式:穿孔';
NH052.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH052info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH052.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH053=new BMap.Polygon([new BMap.Point(113.184168,23.099365),
new BMap.Point(113.18435,23.098665),
new BMap.Point(113.183969,23.098603),
new BMap.Point(113.183762,23.099199),
new BMap.Point(113.184168,23.099365),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH053);  
var  NH053info='黄岐区域富景花园<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:9<br>覆盖户数:108<br>入户方式:';
NH053.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH053info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH053.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH054=new BMap.Polygon([new BMap.Point(113.202697,23.124472),
new BMap.Point(113.202649,23.124989),
new BMap.Point(113.202399,23.125157),
new BMap.Point(113.202672,23.125855),
new BMap.Point(113.203583,23.125658),
new BMap.Point(113.203454,23.124349),
new BMap.Point(113.202697,23.124472),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH054);  
var  NH054info='黄岐区域顺景花园<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:5<br>覆盖户数:149<br>入户方式:';
NH054.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH054info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH054.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH055=new BMap.Polygon([new BMap.Point(113.193149,23.114574),
new BMap.Point(113.193131,23.118592),
new BMap.Point(113.194452,23.11841),
new BMap.Point(113.194837,23.117614),
new BMap.Point(113.196325,23.11786),
new BMap.Point(113.196291,23.116801),
new BMap.Point(113.193648,23.114547),
new BMap.Point(113.193149,23.114574),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH055);  
var  NH055info='黄岐区域怡和新村<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:9<br>覆盖户数:389<br>入户方式:';
NH055.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH055info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH055.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH056=new BMap.Polygon([new BMap.Point(113.196561,23.122761),
new BMap.Point(113.196897,23.124341),
new BMap.Point(113.198108,23.124119),
new BMap.Point(113.19804,23.123361),
new BMap.Point(113.198522,23.123287),
new BMap.Point(113.198899,23.122584),
new BMap.Point(113.196561,23.122761),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH056);  
var  NH056info='黄岐区域恒福花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:10<br>覆盖户数:568<br>入户方式:穿孔';
NH056.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH056info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH056.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH057=new BMap.Polygon([new BMap.Point(113.198906,23.122538),
new BMap.Point(113.198834,23.122358),
new BMap.Point(113.19655,23.122586),
new BMap.Point(113.196575,23.122714),
new BMap.Point(113.198906,23.122538),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH057);  
var  NH057info='黄岐区域岐苑大厦<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:5<br>覆盖户数:254<br>入户方式:';
NH057.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH057info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH057.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH058=new BMap.Polygon([new BMap.Point(113.196446,23.116834),
new BMap.Point(113.196456,23.119989),
new BMap.Point(113.198804,23.11977),
new BMap.Point(113.198666,23.118459),
new BMap.Point(113.196446,23.116834),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH058);  
var  NH058info='黄岐区域裕丰楼小区<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:10<br>覆盖户数:217<br>入户方式:';
NH058.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH058info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH058.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH059=new BMap.Polygon([new BMap.Point(113.19466,23.118209),
new BMap.Point(113.194588,23.11971),
new BMap.Point(113.196263,23.119517),
new BMap.Point(113.196251,23.117953),
new BMap.Point(113.194915,23.117831),
new BMap.Point(113.19466,23.118209),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH059);  
var  NH059info='黄岐区域怡福新村<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:11<br>覆盖户数:143<br>入户方式:';
NH059.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH059info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH059.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH060=new BMap.Polygon([new BMap.Point(113.196076,23.122245),
new BMap.Point(113.194599,23.121167),
new BMap.Point(113.196179,23.121132),
new BMap.Point(113.196217,23.119577),
new BMap.Point(113.195957,23.119582),
new BMap.Point(113.195334,23.120018),
new BMap.Point(113.194617,23.120023),
new BMap.Point(113.196076,23.122245),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH060);  
var  NH060info='黄岐区域安利阁小区<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:5<br>覆盖户数:115<br>入户方式:';
NH060.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH060info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH060.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH061=new BMap.Polygon([new BMap.Point(113.164639,23.115315),
new BMap.Point(113.164557,23.115801),
new BMap.Point(113.164982,23.115857),
new BMap.Point(113.165055,23.115365),
new BMap.Point(113.164639,23.115315),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH061);  
var  NH061info='盐步区域高力集团宿舍<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:325<br>入户方式:穿孔';
NH061.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH061info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH061.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH062=new BMap.Polygon([new BMap.Point(113.180952,23.111071),
new BMap.Point(113.18211,23.111628),
new BMap.Point(113.185667,23.110792),
new BMap.Point(113.185594,23.109679),
new BMap.Point(113.181997,23.109656),
new BMap.Point(113.181455,23.110065),
new BMap.Point(113.180952,23.111071),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH062);  
var  NH062info='盐步区域御景名门<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数:11<br>覆盖户数:1550<br>入户方式:穿孔';
NH062.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH062info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH062.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH063=new BMap.Polygon([new BMap.Point(113.168883,23.087201),
new BMap.Point(113.168929,23.086712),
new BMap.Point(113.16833,23.084709),
new BMap.Point(113.166816,23.085003),
new BMap.Point(113.166916,23.086481),
new BMap.Point(113.165786,23.086916),
new BMap.Point(113.165932,23.087778),
new BMap.Point(113.167345,23.088159),
new BMap.Point(113.168655,23.088213),
new BMap.Point(113.168629,23.087291),
new BMap.Point(113.168883,23.087201),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH063);  
var  NH063info='盐步区域河西村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 213<br>覆盖户数: 862<br>入户方式:穿孔';
NH063.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH063info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH063.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH064=new BMap.Polygon([new BMap.Point(113.180952,23.102607),
new BMap.Point(113.182873,23.103075),
new BMap.Point(113.183213,23.102234),
new BMap.Point(113.181229,23.101706),
new BMap.Point(113.180952,23.102607),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH064);  
var  NH064info='盐步区域皇朝广场<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数:4<br>覆盖户数:739<br>入户方式:穿管、穿孔、原已入户';
NH064.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH064info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH064.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH065=new BMap.Polygon([new BMap.Point(113.177479,23.098543),
new BMap.Point(113.1787,23.098781),
new BMap.Point(113.179034,23.097748),
new BMap.Point(113.177717,23.097785),
new BMap.Point(113.177479,23.098543),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH065);  
var  NH065info='盐步区域骏景豪庭<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:16<br>覆盖户数:232<br>入户方式:穿管、穿孔、原已入户';
NH065.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH065info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH065.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH066=new BMap.Polygon([new BMap.Point(113.191954,23.095385),
new BMap.Point(113.192235,23.095827),
new BMap.Point(113.192844,23.095904),
new BMap.Point(113.193559,23.095474),
new BMap.Point(113.193938,23.095531),
new BMap.Point(113.194304,23.095231),
new BMap.Point(113.194044,23.094808),
new BMap.Point(113.192779,23.093808),
new BMap.Point(113.192379,23.093877),
new BMap.Point(113.191846,23.095008),
new BMap.Point(113.191954,23.095385),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH066);  
var  NH066info='盐步区域领地海纳天河花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:15<br>覆盖户数:1224<br>入户方式:穿管、穿孔';
NH066.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH066info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH066.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH067=new BMap.Polygon([new BMap.Point(113.197183,23.105302),
new BMap.Point(113.200959,23.105013),
new BMap.Point(113.200999,23.104648),
new BMap.Point(113.200848,23.104321),
new BMap.Point(113.200746,23.103481),
new BMap.Point(113.197286,23.103858),
new BMap.Point(113.197183,23.105302),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH067);  
var  NH067info='盐步区域雅居蓝湾<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数:55<br>覆盖户数:2006<br>入户方式:穿孔、原已入户';
NH067.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH067info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH067.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH068=new BMap.Polygon([new BMap.Point(113.196784,23.10337),
new BMap.Point(113.203141,23.102784),
new BMap.Point(113.204065,23.101968),
new BMap.Point(113.205928,23.101389),
new BMap.Point(113.206272,23.100905),
new BMap.Point(113.206954,23.100381),
new BMap.Point(113.207215,23.099597),
new BMap.Point(113.20679,23.098795),
new BMap.Point(113.206958,23.097344),
new BMap.Point(113.203421,23.096425),
new BMap.Point(113.20084,23.095842),
new BMap.Point(113.200543,23.098417),
new BMap.Point(113.199959,23.099747),
new BMap.Point(113.198898,23.100985),
new BMap.Point(113.197667,23.101146),
new BMap.Point(113.197148,23.101652),
new BMap.Point(113.196784,23.10337),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH068);  
var  NH068info='盐步区域雍景豪园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:62<br>覆盖户数:5742<br>入户方式:穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH068.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH068info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH068.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH069=new BMap.Polygon([new BMap.Point(113.197108,23.091085),
new BMap.Point(113.196809,23.092559),
new BMap.Point(113.199354,23.092751),
new BMap.Point(113.199426,23.09236),
new BMap.Point(113.198322,23.092012),
new BMap.Point(113.198523,23.09139),
new BMap.Point(113.197108,23.091085),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH069);  
var  NH069info='盐步区域河东南井<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:0<br>覆盖户数:0<br>入户方式:';
NH069.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH069info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH069.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH070=new BMap.Polygon([new BMap.Point(113.183578,23.086828),
new BMap.Point(113.183112,23.085587),
new BMap.Point(113.182214,23.085871),
new BMap.Point(113.182034,23.086521),
new BMap.Point(113.183241,23.087156),
new BMap.Point(113.18518,23.089891),
new BMap.Point(113.185726,23.08986),
new BMap.Point(113.185667,23.089258),
new BMap.Point(113.186466,23.088766),
new BMap.Point(113.186253,23.088045),
new BMap.Point(113.186506,23.087594),
new BMap.Point(113.185336,23.085688),
new BMap.Point(113.18431,23.085891),
new BMap.Point(113.184499,23.086487),
new BMap.Point(113.183578,23.086828),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH070);  
var  NH070info='盐步区域华圣新村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:0<br>覆盖户数:0<br>入户方式:';
NH070.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH070info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH070.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH071=new BMap.Polygon([new BMap.Point(113.177045,23.094639),
new BMap.Point(113.178464,23.094721),
new BMap.Point(113.178404,23.095722),
new BMap.Point(113.179053,23.096254),
new BMap.Point(113.180727,23.096292),
new BMap.Point(113.181497,23.095671),
new BMap.Point(113.180911,23.095057),
new BMap.Point(113.180563,23.094421),
new BMap.Point(113.179833,23.094383),
new BMap.Point(113.179502,23.093944),
new BMap.Point(113.178909,23.09334),
new BMap.Point(113.176833,23.093868),
new BMap.Point(113.177045,23.094639),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH071);  
var  NH071info='盐步区域沙涌社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:0<br>覆盖户数:0<br>入户方式:';
NH071.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH071info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH071.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH072=new BMap.Polygon([new BMap.Point(113.215303,23.092897),
new BMap.Point(113.215231,23.094136),
new BMap.Point(113.216127,23.094637),
new BMap.Point(113.216119,23.095193),
new BMap.Point(113.21469,23.095074),
new BMap.Point(113.214428,23.094881),
new BMap.Point(113.213896,23.094965),
new BMap.Point(113.213795,23.095459),
new BMap.Point(113.213654,23.096637),
new BMap.Point(113.215776,23.096999),
new BMap.Point(113.215949,23.09632),
new BMap.Point(113.216622,23.096164),
new BMap.Point(113.217239,23.096488),
new BMap.Point(113.218406,23.096533),
new BMap.Point(113.21877,23.095514),
new BMap.Point(113.217877,23.0952),
new BMap.Point(113.217314,23.094616),
new BMap.Point(113.217056,23.093843),
new BMap.Point(113.216299,23.093046),
new BMap.Point(113.215303,23.092897),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH072);  
var  NH072info='盐步区域东秀南<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:0<br>覆盖户数:0<br>入户方式:';
NH072.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH072info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH072.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH073=new BMap.Polygon([new BMap.Point(113.184062,23.100681),
new BMap.Point(113.182773,23.104588),
new BMap.Point(113.185916,23.105505),
new BMap.Point(113.187019,23.105748),
new BMap.Point(113.188891,23.105573),
new BMap.Point(113.189923,23.104465),
new BMap.Point(113.190315,23.102992),
new BMap.Point(113.189033,23.102118),
new BMap.Point(113.188005,23.102925),
new BMap.Point(113.187283,23.101968),
new BMap.Point(113.186108,23.10109),
new BMap.Point(113.184062,23.100681),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH073);  
var  NH073info='盐步区域虎榜社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:0<br>覆盖户数:0<br>入户方式:';
NH073.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH073info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH073.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH074=new BMap.Polygon([new BMap.Point(113.185648,23.098989),
new BMap.Point(113.185485,23.09994),
new BMap.Point(113.186367,23.100018),
new BMap.Point(113.186295,23.099118),
new BMap.Point(113.185648,23.098989),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH074);  
var  NH074info='盐步区域晖景楼<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:6<br>覆盖户数:173<br>入户方式:';
NH074.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH074info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH074.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH075=new BMap.Polygon([new BMap.Point(113.184666,23.098703),
new BMap.Point(113.184248,23.099844),
new BMap.Point(113.184447,23.099899),
new BMap.Point(113.184817,23.098723),
new BMap.Point(113.184666,23.098703),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH075);  
var  NH075info='盐步区域裕景花园<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:9<br>覆盖户数:108<br>入户方式:';
NH075.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH075info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH075.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH076=new BMap.Polygon([new BMap.Point(113.198666,23.040526),
new BMap.Point(113.19985,23.040841),
new BMap.Point(113.200697,23.037789),
new BMap.Point(113.198999,23.037438),
new BMap.Point(113.198485,23.040058),
new BMap.Point(113.198666,23.040526),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH076);  
var  NH076info='平洲区域康怡花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:29<br>覆盖户数:1619<br>入户方式:穿孔';
NH076.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH076info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH076.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH077=new BMap.Polygon([new BMap.Point(113.199909,23.04082),
new BMap.Point(113.201401,23.0413),
new BMap.Point(113.201363,23.040416),
new BMap.Point(113.200086,23.040174),
new BMap.Point(113.199909,23.04082),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH077);  
var  NH077info='平洲区域南港明轩<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:6<br>覆盖户数:440<br>入户方式:穿孔';
NH077.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH077info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH077.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH078=new BMap.Polygon([new BMap.Point(113.211856,23.043839),
new BMap.Point(113.212353,23.044248),
new BMap.Point(113.214404,23.044018),
new BMap.Point(113.214624,23.043072),
new BMap.Point(113.214919,23.042743),
new BMap.Point(113.21462,23.042222),
new BMap.Point(113.215466,23.041106),
new BMap.Point(113.212752,23.038228),
new BMap.Point(113.21171,23.03888),
new BMap.Point(113.21119,23.039638),
new BMap.Point(113.210787,23.040942),
new BMap.Point(113.211225,23.042266),
new BMap.Point(113.210563,23.042504),
new BMap.Point(113.21117,23.043042),
new BMap.Point(113.211856,23.043839),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH078);  
var  NH078info='平洲区域平洲平北村委二期南港江左村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:210<br>覆盖户数:4200<br>入户方式:穿孔';
NH078.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH078info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH078.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH079=new BMap.Polygon([new BMap.Point(113.205262,23.02714),
new BMap.Point(113.201458,23.026378),
new BMap.Point(113.199697,23.026972),
new BMap.Point(113.197591,23.026696),
new BMap.Point(113.197163,23.026823),
new BMap.Point(113.196837,23.027827),
new BMap.Point(113.199696,23.028464),
new BMap.Point(113.200029,23.02804),
new BMap.Point(113.200394,23.027482),
new BMap.Point(113.201333,23.027323),
new BMap.Point(113.204985,23.028085),
new BMap.Point(113.205366,23.027947),
new BMap.Point(113.205262,23.02714),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH079);  
var  NH079info='平洲区域平洲平南村委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:33<br>覆盖户数:660<br>入户方式:穿管、穿孔、原已入户';
NH079.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH079info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH079.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH080=new BMap.Polygon([new BMap.Point(113.21609,23.029067),
new BMap.Point(113.216726,23.029013),
new BMap.Point(113.216713,23.028623),
new BMap.Point(113.216063,23.028663),
new BMap.Point(113.21609,23.029067),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH080);  
var  NH080info='平洲区域平洲玉器街<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:8<br>覆盖户数:500<br>入户方式:穿孔';
NH080.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH080info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH080.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH081=new BMap.Polygon([new BMap.Point(113.207003,23.046109),
new BMap.Point(113.208196,23.046297),
new BMap.Point(113.20785,23.044941),
new BMap.Point(113.20799,23.044334),
new BMap.Point(113.20703,23.044254),
new BMap.Point(113.207003,23.046109),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH081);  
var  NH081info='平洲区域碧湖花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:16<br>覆盖户数:624<br>入户方式:穿孔、明线、线槽';
NH081.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH081info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH081.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH082=new BMap.Polygon([new BMap.Point(113.18936,23.054893),
new BMap.Point(113.192983,23.054676),
new BMap.Point(113.192889,23.053424),
new BMap.Point(113.189162,23.05404),
new BMap.Point(113.18936,23.054893),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH082);  
var  NH082info='平洲区域夏东村委涌口村<br>楼盘类型:城中村<br>楼盘结构:中层<br>覆盖栋数:60<br>覆盖户数:180<br>入户方式:穿孔';
NH082.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH082info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH082.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH083=new BMap.Polygon([new BMap.Point(113.214047,23.039474),
new BMap.Point(113.215529,23.040991),
new BMap.Point(113.217778,23.039047),
new BMap.Point(113.219323,23.039167),
new BMap.Point(113.21894,23.037835),
new BMap.Point(113.217272,23.036645),
new BMap.Point(113.215753,23.036124),
new BMap.Point(113.21413,23.036495),
new BMap.Point(113.212796,23.035744),
new BMap.Point(113.212299,23.036313),
new BMap.Point(113.212939,23.036583),
new BMap.Point(113.212904,23.038178),
new BMap.Point(113.214047,23.039474),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH083);  
var  NH083info='平洲区域大圩居委一期<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:200<br>覆盖户数:1212<br>入户方式:穿孔';
NH083.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH083info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH083.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH084=new BMap.Polygon([new BMap.Point(113.248065,23.035406),
new BMap.Point(113.24634,23.03509),
new BMap.Point(113.246882,23.035889),
new BMap.Point(113.24767,23.035978),
new BMap.Point(113.248065,23.035406),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH084);  
var  NH084info='平洲区域集晟物业管理有限公司集嘉广场<br>楼盘类型:商业广场<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:60<br>入户方式:';
NH084.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH084info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH084.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH085=new BMap.Polygon([new BMap.Point(113.18472,23.046243),
new BMap.Point(113.18471,23.045255),
new BMap.Point(113.1841,23.04531),
new BMap.Point(113.18411,23.046306),
new BMap.Point(113.18472,23.046243),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH085);  
var  NH085info='平洲区域方舟一号<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:418<br>入户方式:';
NH085.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH085info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH085.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH086=new BMap.Polygon([new BMap.Point(113.213287,23.102896),
new BMap.Point(113.212939,23.100609),
new BMap.Point(113.210267,23.10104),
new BMap.Point(113.210257,23.103056),
new BMap.Point(113.213287,23.102896),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH086);  
var  NH086info='平洲区域东秀北<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:0<br>覆盖户数:0<br>入户方式:';
NH086.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH086info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH086.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH087=new BMap.Polygon([new BMap.Point(113.188119,23.056637),
new BMap.Point(113.188118,23.058248),
new BMap.Point(113.189663,23.058361),
new BMap.Point(113.19027,23.057762),
new BMap.Point(113.19079,23.057387),
new BMap.Point(113.190745,23.056698),
new BMap.Point(113.188119,23.056637),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH087);  
var  NH087info='平洲区域佛山市建准电子有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:1584<br>入户方式:';
NH087.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH087info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH087.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH088=new BMap.Polygon([new BMap.Point(113.130657,23.119915),
new BMap.Point(113.131452,23.120041),
new BMap.Point(113.131518,23.119287),
new BMap.Point(113.130708,23.119169),
new BMap.Point(113.130657,23.119915),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH088);  
var  NH088info='大沥区域竹冠花园<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数: 10<br>覆盖户数: 280<br>入户方式:穿孔';
NH088.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH088info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH088.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH089=new BMap.Polygon([new BMap.Point(113.143594,23.110435),
new BMap.Point(113.14495,23.110372),
new BMap.Point(113.144888,23.108344),
new BMap.Point(113.143937,23.108325),
new BMap.Point(113.143951,23.1076),
new BMap.Point(113.143485,23.107615),
new BMap.Point(113.143594,23.110435),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH089);  
var  NH089info='大沥区域蛇北村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 100<br>覆盖户数: 360<br>入户方式:穿孔';
NH089.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH089info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH089.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH090=new BMap.Polygon([new BMap.Point(113.132969,23.120546),
new BMap.Point(113.132936,23.122637),
new BMap.Point(113.133144,23.122678),
new BMap.Point(113.133547,23.120653),
new BMap.Point(113.132969,23.120546),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH090);  
var  NH090info='大沥区域沥苑居委体育路46号<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数: 16<br>覆盖户数: 326<br>入户方式:穿孔';
NH090.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH090info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH090.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH091=new BMap.Polygon([new BMap.Point(113.150218,23.094803),
new BMap.Point(113.150778,23.094734),
new BMap.Point(113.150982,23.094473),
new BMap.Point(113.150778,23.094058),
new BMap.Point(113.150066,23.0938),
new BMap.Point(113.150204,23.092541),
new BMap.Point(113.150649,23.091583),
new BMap.Point(113.151774,23.091406),
new BMap.Point(113.152076,23.090551),
new BMap.Point(113.151262,23.089556),
new BMap.Point(113.150392,23.089278),
new BMap.Point(113.149473,23.090668),
new BMap.Point(113.149482,23.09173),
new BMap.Point(113.149,23.093788),
new BMap.Point(113.150181,23.094311),
new BMap.Point(113.150218,23.094803),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH091);  
var  NH091info='大沥区域奇槎社区邝边村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 342<br>覆盖户数: 1026<br>入户方式:穿孔';
NH091.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH091info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH091.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH092=new BMap.Polygon([new BMap.Point(113.139472,23.090597),
new BMap.Point(113.139384,23.089436),
new BMap.Point(113.138989,23.089223),
new BMap.Point(113.138561,23.089703),
new BMap.Point(113.138874,23.09018),
new BMap.Point(113.1378,23.09093),
new BMap.Point(113.138517,23.091832),
new BMap.Point(113.139472,23.090597),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH092);  
var  NH092info='大沥区域奇槎社区奇槎村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 166<br>覆盖户数: 498<br>入户方式:穿孔';
NH092.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH092info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH092.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH093=new BMap.Polygon([new BMap.Point(113.146668,23.109699),
new BMap.Point(113.147075,23.109695),
new BMap.Point(113.147058,23.109335),
new BMap.Point(113.147313,23.109282),
new BMap.Point(113.147287,23.109035),
new BMap.Point(113.146625,23.10908),
new BMap.Point(113.146668,23.109699),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH093);  
var  NH093info='大沥区域天伦华府<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 121<br>入户方式:穿孔';
NH093.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH093info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH093.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH094=new BMap.Polygon([new BMap.Point(113.151864,23.09432),
new BMap.Point(113.152567,23.094489),
new BMap.Point(113.152988,23.093572),
new BMap.Point(113.15348,23.092735),
new BMap.Point(113.153645,23.091837),
new BMap.Point(113.153199,23.091665),
new BMap.Point(113.153209,23.090965),
new BMap.Point(113.152745,23.090978),
new BMap.Point(113.15227,23.092042),
new BMap.Point(113.152262,23.092882),
new BMap.Point(113.151864,23.09432),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH094);  
var  NH094info='大沥区域奇槎社区仇边村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 151<br>覆盖户数: 453<br>入户方式:穿孔';
NH094.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH094info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH094.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH095=new BMap.Polygon([new BMap.Point(113.137869,23.085186),
new BMap.Point(113.139157,23.085593),
new BMap.Point(113.139619,23.085394),
new BMap.Point(113.140456,23.085024),
new BMap.Point(113.141283,23.084538),
new BMap.Point(113.141209,23.083715),
new BMap.Point(113.137933,23.083849),
new BMap.Point(113.137869,23.085186),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH095);  
var  NH095info='大沥区域奇槎社区罗田村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 200<br>覆盖户数: 708<br>入户方式:穿孔';
NH095.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH095info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH095.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH096=new BMap.Polygon([new BMap.Point(113.140444,23.087215),
new BMap.Point(113.141394,23.085516),
new BMap.Point(113.141295,23.08544),
new BMap.Point(113.13989,23.085497),
new BMap.Point(113.139543,23.085974),
new BMap.Point(113.140244,23.087049),
new BMap.Point(113.140284,23.087188),
new BMap.Point(113.139491,23.087239),
new BMap.Point(113.139217,23.088912),
new BMap.Point(113.14033,23.089145),
new BMap.Point(113.14072,23.088942),
new BMap.Point(113.140745,23.088314),
new BMap.Point(113.140444,23.087215),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH096);  
var  NH096info='大沥区域奇槎社区东村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 126<br>覆盖户数: 378<br>入户方式:穿孔';
NH096.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH096info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH096.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH097=new BMap.Polygon([new BMap.Point(113.124635,23.121765),
new BMap.Point(113.125685,23.121718),
new BMap.Point(113.126651,23.121766),
new BMap.Point(113.126597,23.122022),
new BMap.Point(113.126833,23.122109),
new BMap.Point(113.126862,23.12262),
new BMap.Point(113.128442,23.122615),
new BMap.Point(113.128459,23.121317),
new BMap.Point(113.127289,23.121294),
new BMap.Point(113.127351,23.121),
new BMap.Point(113.126871,23.120984),
new BMap.Point(113.125754,23.120894),
new BMap.Point(113.125669,23.121214),
new BMap.Point(113.124425,23.121245),
new BMap.Point(113.124361,23.121563),
new BMap.Point(113.124635,23.121765),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH097);  
var  NH097info='大沥区域大沥沥中村委二期江步新村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 51<br>覆盖户数: 1018<br>入户方式:穿管、穿孔';
NH097.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH097info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH097.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH098=new BMap.Polygon([new BMap.Point(113.132653,23.10812),
new BMap.Point(113.132923,23.107352),
new BMap.Point(113.130986,23.107157),
new BMap.Point(113.130854,23.107616),
new BMap.Point(113.131167,23.10816),
new BMap.Point(113.132653,23.10812),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH098);  
var  NH098info='大沥区域沥兴花苑<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 70<br>覆盖户数: 410<br>入户方式:穿孔';
NH098.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH098info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH098.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH099=new BMap.Polygon([new BMap.Point(113.14515,23.109812),
new BMap.Point(113.146564,23.109745),
new BMap.Point(113.146515,23.107186),
new BMap.Point(113.14504,23.107305),
new BMap.Point(113.14515,23.109812),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH099);  
var  NH099info='大沥区域金碧华庭<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 7<br>覆盖户数: 896<br>入户方式:穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH099.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH099info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH099.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH100=new BMap.Polygon([new BMap.Point(113.11407,23.083305),
new BMap.Point(113.1144,23.081947),
new BMap.Point(113.114338,23.081947),
new BMap.Point(113.113928,23.081831),
new BMap.Point(113.111723,23.082113),
new BMap.Point(113.112107,23.083899),
new BMap.Point(113.112831,23.084483),
new BMap.Point(113.113176,23.084727),
new BMap.Point(113.114449,23.084556),
new BMap.Point(113.114676,23.083459),
new BMap.Point(113.11407,23.083305),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH100);  
var  NH100info='大沥区域谢边石头桥村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 100 <br>覆盖户数: 300<br>入户方式:穿孔';
NH100.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH100info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH100.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH101=new BMap.Polygon([new BMap.Point(113.127485,23.082035),
new BMap.Point(113.13006,23.082347),
new BMap.Point(113.130221,23.08115),
new BMap.Point(113.127619,23.080699),
new BMap.Point(113.127485,23.082035),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH101);  
var  NH101info='大沥区域奇槎社区铺前村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 200<br>覆盖户数: 660<br>入户方式:穿孔';
NH101.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH101info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH101.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH102=new BMap.Polygon([new BMap.Point(113.106626,23.080139),
new BMap.Point(113.107197,23.080333),
new BMap.Point(113.11032,23.079532),
new BMap.Point(113.109753,23.078903),
new BMap.Point(113.106462,23.079569),
new BMap.Point(113.106626,23.080139),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH102);  
var  NH102info='大沥区域谢边东义村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 100<br>覆盖户数: 300<br>入户方式:穿管、穿孔';
NH102.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH102info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH102.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH103=new BMap.Polygon([new BMap.Point(113.108172,23.084961),
new BMap.Point(113.10906,23.084601),
new BMap.Point(113.108792,23.083782),
new BMap.Point(113.108216,23.08336),
new BMap.Point(113.108899,23.082915),
new BMap.Point(113.108514,23.08212),
new BMap.Point(113.108155,23.082261),
new BMap.Point(113.107411,23.082226),
new BMap.Point(113.107668,23.083251),
new BMap.Point(113.107243,23.083632),
new BMap.Point(113.108172,23.084961),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH103);  
var  NH103info='大沥区域谢边社区白坭坎村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 116 <br>覆盖户数: 464<br>入户方式:穿孔';
NH103.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH103info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH103.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH104=new BMap.Polygon([new BMap.Point(113.116824,23.075456),
new BMap.Point(113.117644,23.07566),
new BMap.Point(113.118465,23.075041),
new BMap.Point(113.119687,23.075047),
new BMap.Point(113.119829,23.074634),
new BMap.Point(113.117675,23.074157),
new BMap.Point(113.116441,23.074608),
new BMap.Point(113.116824,23.075456),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH104);  
var  NH104info='大沥区域谢边社区横滘村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 150<br>覆盖户数: 500<br>入户方式:穿孔';
NH104.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH104info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH104.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH105=new BMap.Polygon([new BMap.Point(113.117064,23.106379),
new BMap.Point(113.117622,23.106278),
new BMap.Point(113.117658,23.106039),
new BMap.Point(113.118229,23.105925),
new BMap.Point(113.118307,23.105576),
new BMap.Point(113.119067,23.104995),
new BMap.Point(113.11868,23.103779),
new BMap.Point(113.117343,23.104039),
new BMap.Point(113.117456,23.104565),
new BMap.Point(113.11673,23.104692),
new BMap.Point(113.117064,23.106379),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH105);  
var  NH105info='大沥区域钟边社区潘谢村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 210 <br>覆盖户数: 653<br>入户方式:穿孔';
NH105.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH105info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH105.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH106=new BMap.Polygon([new BMap.Point(113.131888,23.121188),
new BMap.Point(113.132812,23.121209),
new BMap.Point(113.132927,23.119762),
new BMap.Point(113.132634,23.119678),
new BMap.Point(113.132587,23.120725),
new BMap.Point(113.13192,23.120714),
new BMap.Point(113.131843,23.12119),
new BMap.Point(113.131888,23.121188),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH106);  
var  NH106info='大沥区域沥苑居委嘉豪大厦<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数: 50<br>覆盖户数: 286<br>入户方式:穿孔';
NH106.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH106info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH106.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH107=new BMap.Polygon([new BMap.Point(113.126771,23.080019),
new BMap.Point(113.12709,23.079022),
new BMap.Point(113.126041,23.078752),
new BMap.Point(113.126131,23.078039),
new BMap.Point(113.124342,23.078043),
new BMap.Point(113.124764,23.079733),
new BMap.Point(113.126771,23.080019),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH107);  
var  NH107info='大沥区域谢边社区西滘村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 150<br>覆盖户数: 500<br>入户方式:穿孔';
NH107.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH107info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH107.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH108=new BMap.Polygon([new BMap.Point(113.131869,23.12167),
new BMap.Point(113.131827,23.12265),
new BMap.Point(113.132836,23.122686),
new BMap.Point(113.132865,23.121276),
new BMap.Point(113.131841,23.121244),
new BMap.Point(113.131717,23.12138),
new BMap.Point(113.131013,23.1213),
new BMap.Point(113.130999,23.1212),
new BMap.Point(113.130623,23.121165),
new BMap.Point(113.130609,23.121266),
new BMap.Point(113.130511,23.121293),
new BMap.Point(113.130522,23.121503),
new BMap.Point(113.131746,23.12165),
new BMap.Point(113.131869,23.12167),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH108);  
var  NH108info='大沥区域沥苑居委荔新楼<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数: 46<br>覆盖户数: 742<br>入户方式:穿孔';
NH108.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH108info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH108.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH109=new BMap.Polygon([new BMap.Point(113.132836,23.123664),
new BMap.Point(113.13296,23.123725),
new BMap.Point(113.133042,23.122968),
new BMap.Point(113.132064,23.12292),
new BMap.Point(113.132061,23.123141),
new BMap.Point(113.13285,23.123172),
new BMap.Point(113.132836,23.123664),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH109);  
var  NH109info='大沥区域沥苑居委黄约楼及嘉惠楼<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 238<br>入户方式:穿孔';
NH109.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH109info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH109.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH110=new BMap.Polygon([new BMap.Point(113.111452,23.087238),
new BMap.Point(113.112427,23.087401),
new BMap.Point(113.113247,23.08587),
new BMap.Point(113.113137,23.085115),
new BMap.Point(113.112335,23.085175),
new BMap.Point(113.112115,23.085711),
new BMap.Point(113.11098,23.086053),
new BMap.Point(113.111452,23.087238),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH110);  
var  NH110info='大沥区域谢边梁边村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 100 <br>覆盖户数: 300<br>入户方式:穿管、穿孔';
NH110.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH110info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH110.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH111=new BMap.Polygon([new BMap.Point(113.109256,23.114767),
new BMap.Point(113.109523,23.115266),
new BMap.Point(113.111861,23.116596),
new BMap.Point(113.113813,23.11649),
new BMap.Point(113.114184,23.11384),
new BMap.Point(113.112018,23.113782),
new BMap.Point(113.111908,23.11298),
new BMap.Point(113.109791,23.112187),
new BMap.Point(113.109256,23.114767),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH111);  
var  NH111info='大沥区域太平社区冲表村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 320<br>覆盖户数: 1680<br>入户方式:穿孔';
NH111.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH111info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH111.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH112=new BMap.Polygon([new BMap.Point(113.136037,23.121436),
new BMap.Point(113.136052,23.120309),
new BMap.Point(113.134062,23.120205),
new BMap.Point(113.134123,23.120664),
new BMap.Point(113.134772,23.120768),
new BMap.Point(113.134745,23.121183),
new BMap.Point(113.135469,23.121276),
new BMap.Point(113.135389,23.122397),
new BMap.Point(113.13563,23.122412),
new BMap.Point(113.135688,23.121397),
new BMap.Point(113.136037,23.121436),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH112);  
var  NH112info='大沥区域沥苑居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 53<br>覆盖户数: 556<br>入户方式:穿管、穿孔';
NH112.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH112info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH112.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH113=new BMap.Polygon([new BMap.Point(113.131788,23.117211),
new BMap.Point(113.132561,23.117349),
new BMap.Point(113.132786,23.11651),
new BMap.Point(113.132929,23.116462),
new BMap.Point(113.13293,23.115652),
new BMap.Point(113.131813,23.116265),
new BMap.Point(113.131788,23.117163),
new BMap.Point(113.131788,23.117211),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH113);  
var  NH113info='大沥区域沥苑居委省铝宿舍<br>楼盘类型:开放式楼盘<br>楼盘结构:低层<br>覆盖栋数: 100<br>覆盖户数: 590<br>入户方式:穿孔';
NH113.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH113info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH113.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH114=new BMap.Polygon([new BMap.Point(113.14582,23.135904),
new BMap.Point(113.145793,23.135115),
new BMap.Point(113.146837,23.135202),
new BMap.Point(113.14687,23.136077),
new BMap.Point(113.14861,23.136356),
new BMap.Point(113.150952,23.136185),
new BMap.Point(113.15105,23.13543),
new BMap.Point(113.144359,23.134981),
new BMap.Point(113.144764,23.136045),
new BMap.Point(113.14582,23.135904),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH114);  
var  NH114info='大沥区域太平社区雅瑶大亨村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 421<br>覆盖户数: 868<br>入户方式:穿孔';
NH114.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH114info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH114.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH115=new BMap.Polygon([new BMap.Point(113.130437,23.118957),
new BMap.Point(113.131597,23.119128),
new BMap.Point(113.131767,23.116691),
new BMap.Point(113.131255,23.116657),
new BMap.Point(113.131139,23.118176),
new BMap.Point(113.130429,23.118136),
new BMap.Point(113.130437,23.118957),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH115);  
var  NH115info='大沥区域沥苑居委园东路社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 100<br>覆盖户数: 416<br>入户方式:穿孔';
NH115.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH115info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH115.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH116=new BMap.Polygon([new BMap.Point(113.11475,23.074789),
new BMap.Point(113.115104,23.074418),
new BMap.Point(113.11476,23.07404),
new BMap.Point(113.114308,23.074331),
new BMap.Point(113.113158,23.075853),
new BMap.Point(113.114443,23.077879),
new BMap.Point(113.115917,23.077483),
new BMap.Point(113.115859,23.076699),
new BMap.Point(113.116614,23.076233),
new BMap.Point(113.115925,23.075095),
new BMap.Point(113.115375,23.075363),
new BMap.Point(113.11475,23.074789),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH116);  
var  NH116info='大沥区域谢边社区谢边村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 280 <br>覆盖户数: 750<br>入户方式:穿孔';
NH116.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH116info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH116.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH117=new BMap.Polygon([new BMap.Point(113.122873,23.124095),
new BMap.Point(113.122447,23.126123),
new BMap.Point(113.123306,23.126305),
new BMap.Point(113.123762,23.124275),
new BMap.Point(113.122873,23.124095),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH117);  
var  NH117info='大沥区域大沥沥中村委一期邓南新村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 27<br>覆盖户数: 532<br>入户方式:穿孔';
NH117.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH117info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH117.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH118=new BMap.Polygon([new BMap.Point(113.136175,23.122703),
new BMap.Point(113.136049,23.123634),
new BMap.Point(113.136802,23.123667),
new BMap.Point(113.136873,23.12303),
new BMap.Point(113.136872,23.122964),
new BMap.Point(113.137313,23.122823),
new BMap.Point(113.137337,23.122458),
new BMap.Point(113.136378,23.122398),
new BMap.Point(113.136379,23.121712),
new BMap.Point(113.136732,23.12173),
new BMap.Point(113.136727,23.121451),
new BMap.Point(113.136438,23.121423),
new BMap.Point(113.136478,23.120963),
new BMap.Point(113.136174,23.120952),
new BMap.Point(113.136175,23.122703),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH118);  
var  NH118info='大沥区域联滘村委水头何村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 92<br>覆盖户数: 460<br>入户方式:穿孔';
NH118.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH118info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH118.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH119=new BMap.Polygon([new BMap.Point(113.110185,23.107088),
new BMap.Point(113.11292,23.106934),
new BMap.Point(113.112835,23.106415),
new BMap.Point(113.112066,23.106377),
new BMap.Point(113.112224,23.105494),
new BMap.Point(113.11261,23.105513),
new BMap.Point(113.112891,23.105143),
new BMap.Point(113.11282,23.104845),
new BMap.Point(113.111361,23.104427),
new BMap.Point(113.111512,23.103821),
new BMap.Point(113.110689,23.103431),
new BMap.Point(113.110435,23.10305),
new BMap.Point(113.109576,23.103112),
new BMap.Point(113.109811,23.103976),
new BMap.Point(113.110207,23.104968),
new BMap.Point(113.10948,23.10528),
new BMap.Point(113.110185,23.107088),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH119);  
var  NH119info='大沥区域太平社区石步村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 210 <br>覆盖户数: 1092<br>入户方式:穿孔';
NH119.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH119info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH119.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH120=new BMap.Polygon([new BMap.Point(113.138332,23.125486),
new BMap.Point(113.140304,23.125298),
new BMap.Point(113.140157,23.124105),
new BMap.Point(113.139575,23.124003),
new BMap.Point(113.139639,23.123495),
new BMap.Point(113.139056,23.123451),
new BMap.Point(113.138923,23.124684),
new BMap.Point(113.138332,23.124695),
new BMap.Point(113.138332,23.125486),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH120);  
var  NH120info='大沥区域联滘村委上漖村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 89<br>覆盖户数: 445<br>入户方式:穿孔';
NH120.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH120info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH120.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH121=new BMap.Polygon([new BMap.Point(113.142719,23.129086),
new BMap.Point(113.143954,23.129064),
new BMap.Point(113.143997,23.128443),
new BMap.Point(113.143459,23.128424),
new BMap.Point(113.143434,23.12777),
new BMap.Point(113.142812,23.127732),
new BMap.Point(113.142719,23.129086),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH121);  
var  NH121info='大沥区域联滘村委上漖村南区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 104<br>覆盖户数: 312<br>入户方式:穿孔';
NH121.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH121info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH121.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH122=new BMap.Polygon([new BMap.Point(113.145386,23.124384),
new BMap.Point(113.14544,23.12482),
new BMap.Point(113.146678,23.125005),
new BMap.Point(113.146899,23.123974),
new BMap.Point(113.146452,23.123836),
new BMap.Point(113.146431,23.121954),
new BMap.Point(113.144416,23.122038),
new BMap.Point(113.144643,23.123621),
new BMap.Point(113.144697,23.123975),
new BMap.Point(113.14497,23.124355),
new BMap.Point(113.145386,23.124384),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH122);  
var  NH122info='大沥区域联滘村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 50<br>覆盖户数: 312<br>入户方式:穿管、穿孔';
NH122.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH122info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH122.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH123=new BMap.Polygon([new BMap.Point(113.140986,23.12266),
new BMap.Point(113.141101,23.124474),
new BMap.Point(113.142135,23.124637),
new BMap.Point(113.142249,23.124321),
new BMap.Point(113.142137,23.122963),
new BMap.Point(113.142414,23.122767),
new BMap.Point(113.142474,23.122816),
new BMap.Point(113.142506,23.122646),
new BMap.Point(113.142303,23.122585),
new BMap.Point(113.142349,23.121888),
new BMap.Point(113.142342,23.121318),
new BMap.Point(113.142192,23.121158),
new BMap.Point(113.141529,23.121101),
new BMap.Point(113.141518,23.121818),
new BMap.Point(113.141642,23.122527),
new BMap.Point(113.141517,23.122659),
new BMap.Point(113.140986,23.12266),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH123);  
var  NH123info='大沥区域联滘村二期<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 266<br>覆盖户数: 554<br>入户方式:穿孔';
NH123.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH123info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH123.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH124=new BMap.Polygon([new BMap.Point(113.068269,23.107081),
new BMap.Point(113.072442,23.106975),
new BMap.Point(113.072148,23.104212),
new BMap.Point(113.070361,23.105129),
new BMap.Point(113.070166,23.106201),
new BMap.Point(113.068303,23.106835),
new BMap.Point(113.068269,23.107081),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH124);  
var  NH124info='大沥区域金棕榈湾<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 11<br>覆盖户数: 462<br>入户方式:穿管、穿孔、原已入户';
NH124.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH124info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH124.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH125=new BMap.Polygon([new BMap.Point(113.105476,23.118514),
new BMap.Point(113.10847,23.118677),
new BMap.Point(113.108457,23.116889),
new BMap.Point(113.105377,23.116755),
new BMap.Point(113.105476,23.118514),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH125);  
var  NH125info='大沥区域万科金域华庭<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 26<br>覆盖户数: 1428<br>入户方式:穿管、穿孔';
NH125.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH125info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH125.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH126=new BMap.Polygon([new BMap.Point(113.12549,23.119593),
new BMap.Point(113.126145,23.119146),
new BMap.Point(113.126222,23.11846),
new BMap.Point(113.127156,23.118487),
new BMap.Point(113.128552,23.117464),
new BMap.Point(113.128626,23.116882),
new BMap.Point(113.125552,23.116276),
new BMap.Point(113.12549,23.119593),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH126);  
var  NH126info='大沥区域沥雄居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 141<br>覆盖户数: 430<br>入户方式:穿孔';
NH126.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH126info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH126.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH127=new BMap.Polygon([new BMap.Point(113.11319,23.097433),
new BMap.Point(113.113169,23.098474),
new BMap.Point(113.113821,23.098967),
new BMap.Point(113.11436,23.098848),
new BMap.Point(113.114704,23.098037),
new BMap.Point(113.115203,23.098041),
new BMap.Point(113.115359,23.097659),
new BMap.Point(113.114912,23.097435),
new BMap.Point(113.11481,23.096409),
new BMap.Point(113.113156,23.096512),
new BMap.Point(113.11319,23.097433),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH127);  
var  NH127info='大沥区域钟边社区良豪村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 120 <br>覆盖户数: 440<br>入户方式:穿孔';
NH127.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH127info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH127.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH128=new BMap.Polygon([new BMap.Point(113.120228,23.097642),
new BMap.Point(113.121577,23.098047),
new BMap.Point(113.124205,23.098185),
new BMap.Point(113.123929,23.096506),
new BMap.Point(113.122963,23.096381),
new BMap.Point(113.122662,23.097396),
new BMap.Point(113.122962,23.098091),
new BMap.Point(113.121624,23.097969),
new BMap.Point(113.121859,23.096429),
new BMap.Point(113.12083,23.095999),
new BMap.Point(113.120228,23.097642),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH128);  
var  NH128info='大沥区域钟边社区镇南村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 230<br>覆盖户数: 852<br>入户方式:穿孔';
NH128.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH128info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH128.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH129=new BMap.Polygon([new BMap.Point(113.116344,23.099328),
new BMap.Point(113.117506,23.099778),
new BMap.Point(113.117132,23.101075),
new BMap.Point(113.117859,23.101003),
new BMap.Point(113.118121,23.100166),
new BMap.Point(113.119028,23.100601),
new BMap.Point(113.119427,23.10026),
new BMap.Point(113.120059,23.100317),
new BMap.Point(113.120111,23.10083),
new BMap.Point(113.120788,23.100719),
new BMap.Point(113.120894,23.099601),
new BMap.Point(113.120684,23.099518),
new BMap.Point(113.120739,23.099023),
new BMap.Point(113.120582,23.098598),
new BMap.Point(113.120685,23.097889),
new BMap.Point(113.120168,23.097705),
new BMap.Point(113.117099,23.097777),
new BMap.Point(113.116344,23.099328),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH129);  
var  NH129info='大沥区域钟边西华村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 400<br>覆盖户数: 1012<br>入户方式:穿孔';
NH129.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH129info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH129.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH130=new BMap.Polygon([new BMap.Point(113.115252,23.110603),
new BMap.Point(113.118424,23.110994),
new BMap.Point(113.11871,23.109635),
new BMap.Point(113.115231,23.10931),
new BMap.Point(113.115296,23.110596),
new BMap.Point(113.115252,23.110603),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH130);  
var  NH130info='大沥区域钟边铁村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 100<br>覆盖户数: 400<br>入户方式:穿管、穿孔、FTTH+POE';
NH130.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH130info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH130.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH131=new BMap.Polygon([new BMap.Point(113.129487,23.111838),
new BMap.Point(113.129314,23.110728),
new BMap.Point(113.12832,23.110755),
new BMap.Point(113.128472,23.111916),
new BMap.Point(113.129487,23.111838),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH131);  
var  NH131info='大沥区域海琴轩<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 12<br>覆盖户数: 361<br>入户方式:穿孔';
NH131.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH131info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH131.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH132=new BMap.Polygon([new BMap.Point(113.120699,23.103735),
new BMap.Point(113.122792,23.104141),
new BMap.Point(113.124786,23.103773),
new BMap.Point(113.123744,23.102126),
new BMap.Point(113.124332,23.101679),
new BMap.Point(113.124341,23.101199),
new BMap.Point(113.122507,23.101447),
new BMap.Point(113.12233,23.101832),
new BMap.Point(113.121094,23.101834),
new BMap.Point(113.120718,23.1037),
new BMap.Point(113.120699,23.103735),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH132);  
var  NH132info='大沥区域钟边社区胜南村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 135<br>覆盖户数: 560<br>入户方式:穿孔';
NH132.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH132info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH132.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH133=new BMap.Polygon([new BMap.Point(113.122111,23.113459),
new BMap.Point(113.123196,23.113539),
new BMap.Point(113.123289,23.112748),
new BMap.Point(113.123925,23.112835),
new BMap.Point(113.124016,23.112182),
new BMap.Point(113.12223,23.11204),
new BMap.Point(113.122111,23.113459),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH133);  
var  NH133info='大沥区域城南新区<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 7<br>覆盖户数: 377<br>入户方式:穿管、穿孔、FTTH+POE';
NH133.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH133info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH133.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH134=new BMap.Polygon([new BMap.Point(113.125475,23.105448),
new BMap.Point(113.125556,23.102947),
new BMap.Point(113.125238,23.102945),
new BMap.Point(113.125149,23.103787),
new BMap.Point(113.124714,23.104334),
new BMap.Point(113.122997,23.104453),
new BMap.Point(113.120978,23.104079),
new BMap.Point(113.120975,23.104841),
new BMap.Point(113.121302,23.105429),
new BMap.Point(113.120371,23.105569),
new BMap.Point(113.120422,23.106736),
new BMap.Point(113.121249,23.106878),
new BMap.Point(113.121403,23.105665),
new BMap.Point(113.122607,23.105521),
new BMap.Point(113.124109,23.105702),
new BMap.Point(113.125233,23.105776),
new BMap.Point(113.125209,23.108179),
new BMap.Point(113.125374,23.108215),
new BMap.Point(113.125475,23.105448),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH134);  
var  NH134info='大沥区域钟边社区北一北二村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 220 <br>覆盖户数: 848<br>入户方式:穿孔';
NH134.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH134info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH134.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH135=new BMap.Polygon([new BMap.Point(113.119976,23.070979),
new BMap.Point(113.121927,23.071464),
new BMap.Point(113.120032,23.066494),
new BMap.Point(113.11982,23.066483),
new BMap.Point(113.119976,23.070979),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH135);  
var  NH135info='大沥区域谢边社区瓜步逊村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 300 <br>覆盖户数: 929<br>入户方式:穿孔';
NH135.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH135info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH135.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH136=new BMap.Polygon([new BMap.Point(113.12547,23.122972),
new BMap.Point(113.12555,23.121752),
new BMap.Point(113.12299,23.121995),
new BMap.Point(113.122676,23.122873),
new BMap.Point(113.123114,23.123056),
new BMap.Point(113.12547,23.122972),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH136);  
var  NH136info='大沥区域大沥沥中村委三期邓西新村及邓南村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 200<br>覆盖户数: 685<br>入户方式:穿管、穿孔';
NH136.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH136info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH136.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH137=new BMap.Polygon([new BMap.Point(113.123754,23.084325),
new BMap.Point(113.124385,23.086196),
new BMap.Point(113.127074,23.086166),
new BMap.Point(113.125943,23.084352),
new BMap.Point(113.123754,23.084325),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH137);  
var  NH137info='大沥区域大镇社区新三村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 136<br>覆盖户数: 408<br>入户方式:';
NH137.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH137info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH137.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH138=new BMap.Polygon([new BMap.Point(113.122377,23.083879),
new BMap.Point(113.119682,23.0853),
new BMap.Point(113.120134,23.086221),
new BMap.Point(113.1234,23.085435),
new BMap.Point(113.122377,23.083879),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH138);  
var  NH138info='大沥区域大镇社区点头村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 124<br>覆盖户数: 372<br>入户方式:';
NH138.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH138info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH138.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH139=new BMap.Polygon([new BMap.Point(113.126973,23.086271),
new BMap.Point(113.124559,23.086933),
new BMap.Point(113.125613,23.08787),
new BMap.Point(113.127572,23.087105),
new BMap.Point(113.126973,23.086271),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH139);  
var  NH139info='大沥区域大镇社区新联村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 116<br>覆盖户数: 348<br>入户方式:';
NH139.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH139info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH139.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH140=new BMap.Polygon([new BMap.Point(113.132954,23.142281),
new BMap.Point(113.130458,23.141759),
new BMap.Point(113.130443,23.143537),
new BMap.Point(113.132677,23.143822),
new BMap.Point(113.132954,23.142281),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH140);  
var  NH140info='大沥区域沥北居委坎南村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 88<br>覆盖户数: 264<br>入户方式:';
NH140.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH140info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH140.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH141=new BMap.Polygon([new BMap.Point(113.131334,23.144007),
new BMap.Point(113.13123,23.144727),
new BMap.Point(113.131738,23.14474),
new BMap.Point(113.131768,23.14454),
new BMap.Point(113.132082,23.144543),
new BMap.Point(113.132178,23.145027),
new BMap.Point(113.132903,23.145073),
new BMap.Point(113.132992,23.146402),
new BMap.Point(113.133744,23.146444),
new BMap.Point(113.13386,23.145079),
new BMap.Point(113.132833,23.145046),
new BMap.Point(113.132758,23.143965),
new BMap.Point(113.131334,23.144007),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH141);  
var  NH141info='大沥区域沥北居委坎头村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 166<br>覆盖户数: 498<br>入户方式:';
NH141.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH141info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH141.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH142=new BMap.Polygon([new BMap.Point(113.187224,23.094337),
new BMap.Point(113.185786,23.094787),
new BMap.Point(113.186098,23.095429),
new BMap.Point(113.187389,23.094924),
new BMap.Point(113.187224,23.094337),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH142);  
var  NH142info='大沥区域富逸居<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:7<br>覆盖户数:72<br>入户方式:';
NH142.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH142info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH142.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH143=new BMap.Polygon([new BMap.Point(113.164186,23.202516),
new BMap.Point(113.16384,23.203129),
new BMap.Point(113.164395,23.203333),
new BMap.Point(113.164727,23.20271),
new BMap.Point(113.164186,23.202516),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH143);  
var  NH143info='大沥区域星辉苑<br>楼盘类型:成熟社区<br>楼盘结构:低层<br>覆盖栋数:9<br>覆盖户数:90<br>入户方式:';
NH143.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH143info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH143.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH144=new BMap.Polygon([new BMap.Point(113.114736,23.119753),
new BMap.Point(113.113763,23.121397),
new BMap.Point(113.11304,23.122512),
new BMap.Point(113.116626,23.122128),
new BMap.Point(113.117078,23.119894),
new BMap.Point(113.116404,23.119828),
new BMap.Point(113.114736,23.119753),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH144);  
var  NH144info='大沥区域华星华府<br>楼盘类型:成熟社区<br>楼盘结构:中层<br>覆盖栋数: 30<br>覆盖户数: 2026<br>入户方式:';
NH144.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH144info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH144.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH145=new BMap.Polygon([new BMap.Point(113.065035,23.100711),
new BMap.Point(113.064697,23.101727),
new BMap.Point(113.069116,23.101819),
new BMap.Point(113.069071,23.100678),
new BMap.Point(113.065035,23.100711),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH145);  
var  NH145info='大沥区域金棕榈湾二期<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 12<br>覆盖户数: 1673<br>入户方式:穿管、穿孔、原已入户';
NH145.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH145info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH145.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH146=new BMap.Polygon([new BMap.Point(113.130569,23.12016),
new BMap.Point(113.130668,23.119162),
new BMap.Point(113.128757,23.119207),
new BMap.Point(113.12871,23.120844),
new BMap.Point(113.129211,23.121356),
new BMap.Point(113.130114,23.121725),
new BMap.Point(113.130432,23.121728),
new BMap.Point(113.130478,23.121341),
new BMap.Point(113.130642,23.121091),
new BMap.Point(113.131052,23.121149),
new BMap.Point(113.131693,23.121298),
new BMap.Point(113.131807,23.1208),
new BMap.Point(113.131862,23.120347),
new BMap.Point(113.131139,23.120256),
new BMap.Point(113.130569,23.12016),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH146);  
var  NH146info='大沥区域沥北居委大沥表村新区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 230<br>覆盖户数: 690<br>入户方式:穿孔';
NH146.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH146info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH146.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH147=new BMap.Polygon([new BMap.Point(113.072065,23.125461),
new BMap.Point(113.072074,23.127888),
new BMap.Point(113.074665,23.127799),
new BMap.Point(113.074628,23.125571),
new BMap.Point(113.072065,23.125461),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH147);  
var  NH147info='大沥区域佛山维尚家具制造有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 840<br>入户方式:穿孔';
NH147.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH147info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH147.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH148=new BMap.Polygon([new BMap.Point(113.14614,23.067359),
new BMap.Point(113.143456,23.067449),
new BMap.Point(113.14356,23.069155),
new BMap.Point(113.146237,23.069111),
new BMap.Point(113.14614,23.067359),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH148);  
var  NH148info='桂城区域兴业新村<br>楼盘类型:封闭式楼盘<br>楼盘结构:小高层<br>覆盖栋数: 49 <br>覆盖户数: 1183<br>入户方式:穿管、穿孔';
NH148.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH148info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH148.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH149=new BMap.Polygon([new BMap.Point(113.162402,23.069224),
new BMap.Point(113.162423,23.071112),
new BMap.Point(113.16599,23.07112),
new BMap.Point(113.16596,23.069136),
new BMap.Point(113.162402,23.069224),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH149);  
var  NH149info='桂城区域万达广场<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：5<br>覆盖户数：1304<br>入户方式：穿孔';
NH149.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH149info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH149.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH150=new BMap.Polygon([new BMap.Point(113.162595,23.038874),
new BMap.Point(113.166023,23.03885),
new BMap.Point(113.166009,23.036595),
new BMap.Point(113.162418,23.036586),
new BMap.Point(113.162595,23.038874),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH150);  
var  NH150info='桂城区域鹿璟村<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：13<br>覆盖户数：1720<br>入户方式：穿管、穿孔';
NH150.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH150info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH150.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH151=new BMap.Polygon([new BMap.Point(113.173184,23.018203),
new BMap.Point(113.174267,23.019217),
new BMap.Point(113.177952,23.020389),
new BMap.Point(113.178381,23.01989),
new BMap.Point(113.178059,23.018215),
new BMap.Point(113.1742,23.015791),
new BMap.Point(113.173184,23.018203),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH151);  
var  NH151info='桂城区域万科金域蓝湾<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：41<br>覆盖户数：3631<br>入户方式：穿管、穿孔';
NH151.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH151info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH151.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH152=new BMap.Polygon([new BMap.Point(113.129181,23.060717),
new BMap.Point(113.129389,23.061471),
new BMap.Point(113.131646,23.061542),
new BMap.Point(113.131874,23.058315),
new BMap.Point(113.132095,23.058045),
new BMap.Point(113.130217,23.057331),
new BMap.Point(113.130046,23.060866),
new BMap.Point(113.129181,23.060717),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH152);  
var  NH152info='桂城区域茶基新村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：21<br>覆盖户数：900<br>入户方式：穿孔';
NH152.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH152info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH152.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH153=new BMap.Polygon([new BMap.Point(113.170979,23.042672),
new BMap.Point(113.17441,23.042171),
new BMap.Point(113.174536,23.038214),
new BMap.Point(113.170921,23.038811),
new BMap.Point(113.170979,23.042672),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH153);  
var  NH153info='桂城区域桂城颐景园<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：42<br>覆盖户数：3445<br>入户方式：穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH153.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH153info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH153.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH154=new BMap.Polygon([new BMap.Point(113.158274,23.01807),
new BMap.Point(113.16057,23.018051),
new BMap.Point(113.160615,23.015784),
new BMap.Point(113.158249,23.015607),
new BMap.Point(113.158274,23.01807),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH154);  
var  NH154info='桂城区域怡翠世嘉<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：16<br>覆盖户数：2480<br>入户方式：穿管、穿孔、原已入户';
NH154.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH154info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH154.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH155=new BMap.Polygon([new BMap.Point(113.162251,23.034122),
new BMap.Point(113.162403,23.036402),
new BMap.Point(113.165958,23.036428),
new BMap.Point(113.165985,23.033862),
new BMap.Point(113.162251,23.034122),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH155);  
var  NH155info='桂城区域东怡花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：60<br>覆盖户数：1616<：br>入户方式：穿孔、明线、线槽';
NH155.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH155info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH155.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH156=new BMap.Polygon([new BMap.Point(113.175399,23.034406),
new BMap.Point(113.178452,23.034541),
new BMap.Point(113.178471,23.031868),
new BMap.Point(113.17535,23.032567),
new BMap.Point(113.175399,23.034406),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH156);  
var  NH156info='桂城区域怡翠馨园<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：59<br>覆盖户数：2415<br>入户方式：穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH156.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH156info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH156.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH157=new BMap.Polygon([new BMap.Point(113.14249,23.041282),
new BMap.Point(113.142463,23.041537),
new BMap.Point(113.142748,23.041578),
new BMap.Point(113.142793,23.041309),
new BMap.Point(113.14249,23.041282),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH157);  
var  NH157info='桂城区域桂二社区安监局<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：60<br>入户方式：穿孔';
NH157.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH157info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH157.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH158=new BMap.Polygon([new BMap.Point(113.175077,23.03631),
new BMap.Point(113.176028,23.037054),
new BMap.Point(113.178438,23.036768),
new BMap.Point(113.17851,23.034731),
new BMap.Point(113.175334,23.034685),
new BMap.Point(113.175453,23.035022),
new BMap.Point(113.174988,23.035142),
new BMap.Point(113.175077,23.03631),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH158);  
var  NH158info='桂城区域万科金色家园<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：31<br>覆盖户数：1646<br>入户方式：穿孔、原已入户';
NH158.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH158info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH158.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH159=new BMap.Polygon([new BMap.Point(113.164876,23.042025),
new BMap.Point(113.16493,23.043755),
new BMap.Point(113.166107,23.043646),
new BMap.Point(113.16609,23.042039),
new BMap.Point(113.164876,23.042025),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH159);  
var  NH159info='桂城区域御景城市花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：中层<br>覆盖栋数：12<br>覆盖户数：652<br>入户方式：穿孔';
NH159.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH159info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH159.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH160=new BMap.Polygon([new BMap.Point(113.16726,23.038362),
new BMap.Point(113.170507,23.037773),
new BMap.Point(113.170623,23.035851),
new BMap.Point(113.168722,23.035813),
new BMap.Point(113.168615,23.034733),
new BMap.Point(113.167315,23.034737),
new BMap.Point(113.16726,23.038362),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH160);  
var  NH160info='桂城区域万科金御华府<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：9<br>覆盖户数：1400<br>入户方式：原已入户';
NH160.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH160info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH160.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH161=new BMap.Polygon([new BMap.Point(113.167115,23.043227),
new BMap.Point(113.170586,23.042753),
new BMap.Point(113.170595,23.038862),
new BMap.Point(113.167059,23.039416),
new BMap.Point(113.167115,23.043227),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH161);  
var  NH161info='桂城区域怡翠花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：76<br>覆盖户数：2593<br>入户方式：穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH161.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH161info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH161.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH162=new BMap.Polygon([new BMap.Point(113.148148,23.031751),
new BMap.Point(113.147828,23.033294),
new BMap.Point(113.148893,23.0334),
new BMap.Point(113.149295,23.031889),
new BMap.Point(113.148148,23.031751),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH162);  
var  NH162info='桂城区域百合村小区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：44<br>覆盖户数：820<br>入户方式：穿管、穿孔、原已入户';
NH162.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH162info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH162.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH163=new BMap.Polygon([new BMap.Point(113.166412,23.062242),
new BMap.Point(113.166322,23.062916),
new BMap.Point(113.16746,23.062938),
new BMap.Point(113.167435,23.061929),
new BMap.Point(113.166412,23.062242),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH163);  
var  NH163info='桂城区域保利澳尔公寓<br>楼盘类型：封闭式楼盘<br>楼盘结构：中层<br>覆盖栋数：6<br>覆盖户数：220<br>入户方式：穿管、穿孔、原已入户';
NH163.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH163info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH163.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH164=new BMap.Polygon([new BMap.Point(113.165143,23.054242),
new BMap.Point(113.165093,23.0565),
new BMap.Point(113.165966,23.056514),
new BMap.Point(113.166042,23.05425),
new BMap.Point(113.165143,23.054242),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH164);  
var  NH164info='桂城区域依云天汇<br>楼盘类型：封闭式楼盘<br>楼盘结构：中层<br>覆盖栋数：6<br>覆盖户数：1253<br>入户方式：穿孔';
NH164.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH164info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH164.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH165=new BMap.Polygon([new BMap.Point(113.133969,23.063508),
new BMap.Point(113.133978,23.063962),
new BMap.Point(113.134414,23.063962),
new BMap.Point(113.134418,23.063525),
new BMap.Point(113.133969,23.063508),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH165);  
var  NH165info='桂城区域金叶花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：1<br>覆盖户数：168<br>入户方式：穿孔';
NH165.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH165info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH165.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH166=new BMap.Polygon([new BMap.Point(113.170985,23.045679),
new BMap.Point(113.170884,23.047182),
new BMap.Point(113.17267,23.047164),
new BMap.Point(113.172379,23.045609),
new BMap.Point(113.170985,23.045679),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH166);  
var  NH166info='桂城区域保利星座<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：12<br>覆盖户数：868<br>入户方式：穿孔、明线、线槽、原已入户';
NH166.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH166info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH166.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH167=new BMap.Polygon([new BMap.Point(113.14244,23.0412),
new BMap.Point(113.143274,23.041302),
new BMap.Point(113.143345,23.040785),
new BMap.Point(113.144382,23.040881),
new BMap.Point(113.144482,23.040533),
new BMap.Point(113.142476,23.040397),
new BMap.Point(113.14244,23.0412),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH167);  
var  NH167info='桂城区域桂二社区科技大楼及食品公司丹桂苑<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：6<br>覆盖户数：216<br>入户方式：穿孔';
NH167.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH167info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH167.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH168=new BMap.Polygon([new BMap.Point(113.162658,23.054288),
new BMap.Point(113.162522,23.054823),
new BMap.Point(113.163434,23.05482),
new BMap.Point(113.16358,23.05429),
new BMap.Point(113.162658,23.054288),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH168);  
var  NH168info='桂城区域亿能国际大厦<br>楼盘类型：封闭式楼盘<br>楼盘结构：中层<br>覆盖栋数：2<br>覆盖户数：400<br>入户方式：穿孔';
NH168.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH168info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH168.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH169=new BMap.Polygon([new BMap.Point(113.172967,23.043667),
new BMap.Point(113.17336,23.04601),
new BMap.Point(113.174114,23.045889),
new BMap.Point(113.173744,23.043543),
new BMap.Point(113.172967,23.043667),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH169);  
var  NH169info='桂城区域紫金城国际茶都<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：5<br>覆盖户数：400<br>入户方式：穿孔';
NH169.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH169info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH169.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH170=new BMap.Polygon([new BMap.Point(113.146045,23.037022),
new BMap.Point(113.145957,23.03737),
new BMap.Point(113.146632,23.037504),
new BMap.Point(113.146711,23.037171),
new BMap.Point(113.146045,23.037022),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH170);  
var  NH170info='桂城区域美邦公寓<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：33<br>入户方式：穿孔、原已入户';
NH170.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH170info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH170.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH171=new BMap.Polygon([new BMap.Point(113.144532,23.040831),
new BMap.Point(113.144418,23.041967),
new BMap.Point(113.145645,23.042072),
new BMap.Point(113.145781,23.040949),
new BMap.Point(113.144532,23.040831),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH171);  
var  NH171info='桂城区域牡丹村小区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：29<br>覆盖户数：442<br>入户方式：穿管、穿孔、原已入户';
NH171.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH171info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH171.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH172=new BMap.Polygon([new BMap.Point(113.141641,23.040015),
new BMap.Point(113.141595,23.040181),
new BMap.Point(113.143403,23.040349),
new BMap.Point(113.143558,23.039093),
new BMap.Point(113.142009,23.039861),
new BMap.Point(113.141641,23.040015),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH172);  
var  NH172info='桂城区域玫瑰村小区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：25<br>覆盖户数：294<br>入户方式：穿管、穿孔、原已入户';
NH172.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH172info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH172.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH173=new BMap.Polygon([new BMap.Point(113.139488,23.068384),
new BMap.Point(113.139146,23.073841),
new BMap.Point(113.142013,23.07366),
new BMap.Point(113.14165,23.068312),
new BMap.Point(113.139488,23.068384),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH173);  
var  NH173info='桂城区域江南名居<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 39 <br>覆盖户数: 3500<br>入户方式:穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH173.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH173info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH173.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH174=new BMap.Polygon([new BMap.Point(113.144603,23.038556),
new BMap.Point(113.144534,23.040787),
new BMap.Point(113.145784,23.040851),
new BMap.Point(113.146348,23.038531),
new BMap.Point(113.144918,23.038301),
new BMap.Point(113.144603,23.038556),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH174);  
var  NH174info='桂城区域玉兰村小区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：49<br>覆盖户数：666<br>入户方式：穿管、穿孔、原已入户';
NH174.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH174info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH174.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH175=new BMap.Polygon([new BMap.Point(113.145745,23.071007),
new BMap.Point(113.142349,23.071137),
new BMap.Point(113.142555,23.073318),
new BMap.Point(113.144882,23.073046),
new BMap.Point(113.145743,23.072205),
new BMap.Point(113.145745,23.071007),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH175);  
var  NH175info='桂城区域景裕豪园<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：4 <br>覆盖户数：464<br>入户方式：';
NH175.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH175info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH175.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH176=new BMap.Polygon([new BMap.Point(113.142902,23.064594),
new BMap.Point(113.14288,23.065141),
new BMap.Point(113.143296,23.065142),
new BMap.Point(113.143237,23.06458),
new BMap.Point(113.142902,23.064594),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH176);  
var  NH176info='桂城区域市政宿舍楼<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：2 <br>覆盖户数：64<br>入户方式：穿孔';
NH176.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH176info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH176.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH177=new BMap.Polygon([new BMap.Point(113.145125,23.064475),
new BMap.Point(113.146006,23.064471),
new BMap.Point(113.146022,23.061921),
new BMap.Point(113.145035,23.061969),
new BMap.Point(113.145125,23.064475),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH177);  
var  NH177info='桂城区域和基花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：10 <br>覆盖户数：528<br>入户方式：穿孔';
NH177.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH177info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH177.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH178=new BMap.Polygon([new BMap.Point(113.140564,23.065282),
new BMap.Point(113.141616,23.065377),
new BMap.Point(113.141545,23.063157),
new BMap.Point(113.141262,23.063172),
new BMap.Point(113.141284,23.063761),
new BMap.Point(113.14061,23.063891),
new BMap.Point(113.140701,23.064447),
new BMap.Point(113.140398,23.064624),
new BMap.Point(113.140547,23.064877),
new BMap.Point(113.140564,23.065282),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH178);  
var  NH178info='桂城区域时代名轩<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：24<br>覆盖户数：1094<br>入户方式：穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH178.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH178info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH178.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH179=new BMap.Polygon([new BMap.Point(113.14947,23.064702),
new BMap.Point(113.149613,23.06645),
new BMap.Point(113.152127,23.066409),
new BMap.Point(113.152076,23.064539),
new BMap.Point(113.14947,23.064702),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH179);  
var  NH179info='桂城区域海景花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：66<br>覆盖户数：1094<br>入户方式：穿孔';
NH179.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH179info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH179.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH180=new BMap.Polygon([new BMap.Point(113.14185,23.061992),
new BMap.Point(113.14192,23.064548),
new BMap.Point(113.145091,23.064469),
new BMap.Point(113.144906,23.061941),
new BMap.Point(113.14185,23.061992),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH180);  
var  NH180info='桂城区域俊雅花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：61 <br>覆盖户数：1534<br>入户方式：穿管、穿孔';
NH180.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH180info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH180.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH181=new BMap.Polygon([new BMap.Point(113.148594,23.064615),
new BMap.Point(113.148627,23.065887),
new BMap.Point(113.149285,23.065888),
new BMap.Point(113.149244,23.064633),
new BMap.Point(113.148594,23.064615),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH181);  
var  NH181info='桂城区域御景苑<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：3<br>覆盖户数：245<br>入户方式：穿孔';
NH181.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH181info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH181.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH182=new BMap.Polygon([new BMap.Point(113.147503,23.067321),
new BMap.Point(113.147467,23.069103),
new BMap.Point(113.148282,23.069062),
new BMap.Point(113.148305,23.067556),
new BMap.Point(113.148577,23.066944),
new BMap.Point(113.149247,23.066439),
new BMap.Point(113.149177,23.066014),
new BMap.Point(113.148589,23.066012),
new BMap.Point(113.147999,23.066814),
new BMap.Point(113.147503,23.067321),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH182);  
var  NH182info='桂城区域东海花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：11<br>覆盖户数：556<br>入户方式：穿孔、明线、线槽、原已入户';
NH182.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH182info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH182.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH183=new BMap.Polygon([new BMap.Point(113.148787,23.066923),
new BMap.Point(113.148629,23.067149),
new BMap.Point(113.148574,23.068721),
new BMap.Point(113.148998,23.068984),
new BMap.Point(113.150646,23.068979),
new BMap.Point(113.150564,23.066636),
new BMap.Point(113.148787,23.066923),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH183);  
var  NH183info='桂城区域水韵尚都<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：4<br>覆盖户数：714<br>入户方式：穿孔';
NH183.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH183info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH183.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH184=new BMap.Polygon([new BMap.Point(113.15214,23.069382),
new BMap.Point(113.14736,23.069627),
new BMap.Point(113.147411,23.070849),
new BMap.Point(113.147865,23.071151),
new BMap.Point(113.148944,23.071172),
new BMap.Point(113.149912,23.071664),
new BMap.Point(113.151908,23.071597),
new BMap.Point(113.152126,23.071141),
new BMap.Point(113.15214,23.069382),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH184);  
var  NH184info='桂城区域千灯湖一号<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：26<br>覆盖户数：2435<br>入户方式：穿孔';
NH184.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH184info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH184.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH185=new BMap.Polygon([new BMap.Point(113.152606,23.062137),
new BMap.Point(113.152744,23.06402),
new BMap.Point(113.153735,23.063956),
new BMap.Point(113.153587,23.062016),
new BMap.Point(113.152606,23.062137),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH185);  
var  NH185info='桂城区域保利1号公馆<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：4<br>覆盖户数：624<br>入户方式：穿孔';
NH185.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH185info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH185.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH186=new BMap.Polygon([new BMap.Point(113.158531,23.066252),
new BMap.Point(113.158768,23.072867),
new BMap.Point(113.160705,23.072804),
new BMap.Point(113.161223,23.072202),
new BMap.Point(113.161287,23.066147),
new BMap.Point(113.158531,23.066252),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH186);  
var  NH186info='桂城区域保利花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：49<br>覆盖户数：3232<br>入户方式：穿管、穿孔、原已入户';
NH186.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH186info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH186.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH187=new BMap.Polygon([new BMap.Point(113.1473,23.044855),
new BMap.Point(113.147296,23.045277),
new BMap.Point(113.147658,23.045286),
new BMap.Point(113.147664,23.04489),
new BMap.Point(113.1473,23.044855),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH187);  
var  NH187info='桂城区域俊琴轩<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：3<br>覆盖户数：90<br>入户方式：穿孔';
NH187.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH187info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH187.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH188=new BMap.Polygon([new BMap.Point(113.151478,23.036424),
new BMap.Point(113.151158,23.037961),
new BMap.Point(113.152681,23.038066),
new BMap.Point(113.152687,23.038042),
new BMap.Point(113.152763,23.037593),
new BMap.Point(113.154171,23.037702),
new BMap.Point(113.154184,23.036554),
new BMap.Point(113.151478,23.036424),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH188);  
var  NH188info='桂城区域桂花园东及西区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：66<br>覆盖户数：1848<br>入户方式：穿孔';
NH188.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH188info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH188.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH189=new BMap.Polygon([new BMap.Point(113.151679,23.03581),
new BMap.Point(113.151597,23.036249),
new BMap.Point(113.152946,23.036354),
new BMap.Point(113.152962,23.035957),
new BMap.Point(113.151679,23.03581),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH189);  
var  NH189info='桂城区域十六街区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：10<br>覆盖户数：141<br>入户方式：穿孔';
NH189.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH189info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH189.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH190=new BMap.Polygon([new BMap.Point(113.153355,23.034221),
new BMap.Point(113.153076,23.036351),
new BMap.Point(113.15427,23.036459),
new BMap.Point(113.154448,23.034234),
new BMap.Point(113.153355,23.034221),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH190);  
var  NH190info='桂城区域十七街区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：40<br>覆盖户数：589<br>入户方式：穿孔';
NH190.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH190info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH190.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH191=new BMap.Polygon([new BMap.Point(113.157018,23.038451),
new BMap.Point(113.155376,23.038106),
new BMap.Point(113.155339,23.038785),
new BMap.Point(113.158077,23.03868),
new BMap.Point(113.158067,23.038652),
new BMap.Point(113.161105,23.038765),
new BMap.Point(113.161074,23.038765),
new BMap.Point(113.161589,23.038738),
new BMap.Point(113.161488,23.036643),
new BMap.Point(113.160255,23.036637),
new BMap.Point(113.156912,23.036792),
new BMap.Point(113.157018,23.038451),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH191);  
var  NH191info='桂城区域花苑广场<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：65<br>覆盖户数：2400<br>入户方式：穿孔';
NH191.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH191info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH191.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH192=new BMap.Polygon([new BMap.Point(113.150104,23.032022),
new BMap.Point(113.149714,23.033674),
new BMap.Point(113.150028,23.033745),
new BMap.Point(113.150515,23.032091),
new BMap.Point(113.150104,23.032022),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH192);  
var  NH192info='桂城区域十街区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：17<br>覆盖户数：422<br>入户方式：穿孔';
NH192.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH192info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH192.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH193=new BMap.Polygon([new BMap.Point(113.151601,23.032241),
new BMap.Point(113.151075,23.032202),
new BMap.Point(113.151039,23.032548),
new BMap.Point(113.152268,23.032816),
new BMap.Point(113.152437,23.032251),
new BMap.Point(113.15167,23.032103),
new BMap.Point(113.151601,23.032241),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH193);  
var  NH193info='桂城区域十一街区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：11<br>覆盖户数：192<br>入户方式：穿孔';
NH193.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH193info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH193.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH194=new BMap.Polygon([new BMap.Point(113.153302,23.028813),
new BMap.Point(113.153233,23.029228),
new BMap.Point(113.15363,23.029261),
new BMap.Point(113.153692,23.029455),
new BMap.Point(113.154003,23.02947),
new BMap.Point(113.154065,23.029121),
new BMap.Point(113.154623,23.0291),
new BMap.Point(113.154676,23.028958),
new BMap.Point(113.153302,23.028813),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH194);  
var  NH194info='桂城区域南师小区<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：8<br>覆盖户数：214<br>入户方式：穿孔';
NH194.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH194info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH194.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH195=new BMap.Polygon([new BMap.Point(113.153058,23.030448),
new BMap.Point(113.152822,23.032011),
new BMap.Point(113.154551,23.032115),
new BMap.Point(113.154711,23.030351),
new BMap.Point(113.153058,23.030448),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH195);  
var  NH195info='桂城区域七街区<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：25<br>覆盖户数：504<br>入户方式：穿孔';
NH195.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH195info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH195.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH196=new BMap.Polygon([new BMap.Point(113.155506,23.030768),
new BMap.Point(113.155374,23.031513),
new BMap.Point(113.156145,23.031624),
new BMap.Point(113.156267,23.030863),
new BMap.Point(113.156364,23.030532),
new BMap.Point(113.155623,23.030414),
new BMap.Point(113.155506,23.030768),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH196);  
var  NH196info='桂城区域桂华花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：6<br>覆盖户数：326<br>入户方式：穿孔';
NH196.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH196info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH196.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH197=new BMap.Polygon([new BMap.Point(113.156429,23.03055),
new BMap.Point(113.156337,23.031586),
new BMap.Point(113.15768,23.031797),
new BMap.Point(113.157644,23.031493),
new BMap.Point(113.157936,23.031465),
new BMap.Point(113.158049,23.030646),
new BMap.Point(113.156429,23.03055),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH197);  
var  NH197info='桂城区域清华园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：12<br>覆盖户数：830<br>入户方式：穿孔、明线、线槽';
NH197.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH197info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH197.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH198=new BMap.Polygon([new BMap.Point(113.158504,23.029223),
new BMap.Point(113.155647,23.028967),
new BMap.Point(113.15554,23.029583),
new BMap.Point(113.156573,23.029764),
new BMap.Point(113.156595,23.030264),
new BMap.Point(113.158315,23.03037),
new BMap.Point(113.158504,23.029223),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH198);  
var  NH198info='桂城区域富豪花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：37<br>覆盖户数：825<br>入户方式：穿管、穿孔、明线、线槽、原已入户';
NH198.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH198info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH198.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH199=new BMap.Polygon([new BMap.Point(113.157595,23.029064),
new BMap.Point(113.158518,23.029128),
new BMap.Point(113.158506,23.028111),
new BMap.Point(113.158098,23.027902),
new BMap.Point(113.157667,23.027978),
new BMap.Point(113.157595,23.029064),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH199);  
var  NH199info='桂城区域育才社区桂华教师楼<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：26<br>覆盖户数：360<br>入户方式：穿孔';
NH199.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH199info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH199.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH200=new BMap.Polygon([new BMap.Point(113.158788,23.028605),
new BMap.Point(113.158648,23.030259),
new BMap.Point(113.159995,23.030394),
new BMap.Point(113.16001,23.029529),
new BMap.Point(113.159399,23.029216),
new BMap.Point(113.159254,23.028827),
new BMap.Point(113.158788,23.028605),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH200);  
var  NH200info='桂城区域民园<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：10<br>覆盖户数：536<br>入户方式：穿孔';
NH200.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH200info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH200.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH201=new BMap.Polygon([new BMap.Point(113.147797,23.045317),
new BMap.Point(113.148265,23.04533),
new BMap.Point(113.148266,23.044081),
new BMap.Point(113.147833,23.04409),
new BMap.Point(113.147797,23.045317),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH201);  
var  NH201info='桂城区域桂一社区桂南住宅<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：12<br>覆盖户数：216<br>入户方式：穿孔';
NH201.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH201info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH201.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH202=new BMap.Polygon([new BMap.Point(113.149044,23.045646),
new BMap.Point(113.149046,23.046585),
new BMap.Point(113.149567,23.046551),
new BMap.Point(113.149535,23.045969),
new BMap.Point(113.149322,23.045948),
new BMap.Point(113.149322,23.045665),
new BMap.Point(113.149044,23.045646),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH202);  
var  NH202info='桂城区域桂一社区富华街住宅<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：8<br>覆盖户数：175<br>入户方式：穿孔';
NH202.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH202info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH202.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH203=new BMap.Polygon([new BMap.Point(113.151822,23.038879),
new BMap.Point(113.151756,23.039214),
new BMap.Point(113.152546,23.039309),
new BMap.Point(113.152603,23.038958),
new BMap.Point(113.151822,23.038879),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH203);  
var  NH203info='桂城区域桂二社区农行及防疫站及惠雅楼<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：6<br>覆盖户数：133<br>入户方式：穿孔';
NH203.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH203info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH203.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH204=new BMap.Polygon([new BMap.Point(113.154118,23.039119),
new BMap.Point(113.153208,23.039029),
new BMap.Point(113.153169,23.039397),
new BMap.Point(113.154082,23.039487),
new BMap.Point(113.154118,23.039119),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH204);  
var  NH204info='桂城区域桂东花园<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：4<br>覆盖户数：172<br>入户方式：穿孔、原已入户';
NH204.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH204info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH204.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH205=new BMap.Polygon([new BMap.Point(113.160833,23.041453),
new BMap.Point(113.15963,23.04116),
new BMap.Point(113.159651,23.044729),
new BMap.Point(113.160364,23.044676),
new BMap.Point(113.161084,23.04347),
new BMap.Point(113.161162,23.041808),
new BMap.Point(113.160833,23.041453),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH205);  
var  NH205info='桂城区域万科广场<br>楼盘类型：封闭式楼盘<br>楼盘结构：高层<br>覆盖栋数：5<br>覆盖户数：775<br>入户方式：穿孔';
NH205.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH205info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH205.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH206=new BMap.Polygon([new BMap.Point(113.153331,23.038713),
new BMap.Point(113.154089,23.038769),
new BMap.Point(113.154184,23.038678),
new BMap.Point(113.154243,23.038446),
new BMap.Point(113.154039,23.038404),
new BMap.Point(113.154014,23.038614),
new BMap.Point(113.153338,23.038548),
new BMap.Point(113.153331,23.038713),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH206);  
var  NH206info='桂城区域东区综合楼<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：4<br>覆盖户数：147<br>入户方式：穿孔';
NH206.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH206info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH206.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH207=new BMap.Polygon([new BMap.Point(113.154688,23.034205),
new BMap.Point(113.154637,23.035241),
new BMap.Point(113.154972,23.034855),
new BMap.Point(113.155568,23.034668),
new BMap.Point(113.155574,23.034223),
new BMap.Point(113.154688,23.034205),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH207);  
var  NH207info='桂城区域育才社区桂兴住宅群<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：39<br>覆盖户数：353<br>入户方式：穿孔';
NH207.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH207info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH207.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH208=new BMap.Polygon([new BMap.Point(113.128521,23.066385),
new BMap.Point(113.128283,23.067666),
new BMap.Point(113.128885,23.06767),
new BMap.Point(113.130883,23.067363),
new BMap.Point(113.131442,23.067426),
new BMap.Point(113.131535,23.065494),
new BMap.Point(113.130689,23.065499),
new BMap.Point(113.130508,23.06577),
new BMap.Point(113.128521,23.066385),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH208);  
var  NH208info='桂城区域星晖园叠翠新城<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：33<br>覆盖户数：1836<br>入户方式：穿管、穿孔';
NH208.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH208info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH208.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH209=new BMap.Polygon([new BMap.Point(113.132159,23.066973),
new BMap.Point(113.133411,23.066953),
new BMap.Point(113.133393,23.066381),
new BMap.Point(113.133254,23.066025),
new BMap.Point(113.132792,23.06554),
new BMap.Point(113.132102,23.065551),
new BMap.Point(113.132159,23.066973),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH209);  
var  NH209info='桂城区域星晖园<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：11<br>覆盖户数：700<br>入户方式：穿管、穿孔、原已入户';
NH209.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH209info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH209.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH210=new BMap.Polygon([new BMap.Point(113.140325,23.05412),
new BMap.Point(113.134217,23.054202),
new BMap.Point(113.134424,23.054611),
new BMap.Point(113.140326,23.054515),
new BMap.Point(113.140325,23.05412),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH210);  
var  NH210info='桂城区域骏成花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：19<br>覆盖户数：1169<br>入户方式：穿孔';
NH210.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH210info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH210.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH211=new BMap.Polygon([new BMap.Point(113.140108,23.056057),
new BMap.Point(113.139347,23.056265),
new BMap.Point(113.139411,23.058041),
new BMap.Point(113.14154,23.058164),
new BMap.Point(113.141643,23.056153),
new BMap.Point(113.140108,23.056057),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH211);  
var  NH211info='桂城区域名苑小区<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：26<br>覆盖户数：539<br>入户方式：穿孔';
NH211.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH211info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH211.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH212=new BMap.Polygon([new BMap.Point(113.141458,23.059356),
new BMap.Point(113.140483,23.059545),
new BMap.Point(113.140437,23.060234),
new BMap.Point(113.140766,23.060434),
new BMap.Point(113.140898,23.061398),
new BMap.Point(113.141416,23.061375),
new BMap.Point(113.141458,23.059356),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH212);  
var  NH212info='桂城区域时代名轩<br>楼盘类型：封闭式楼盘<br>楼盘结构：小高层<br>覆盖栋数：24<br>覆盖户数：1094<br>入户方式：穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH212.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH212info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH212.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH213=new BMap.Polygon([new BMap.Point(113.142696,23.057442),
new BMap.Point(113.141945,23.057439),
new BMap.Point(113.141952,23.05771),
new BMap.Point(113.142701,23.057786),
new BMap.Point(113.142696,23.057442),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH213);  
var  NH213info='桂城区域富泽楼<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：2<br>覆盖户数：90<br>入户方式：穿孔';
NH213.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH213info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH213.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH214=new BMap.Polygon([new BMap.Point(113.145984,23.052988),
new BMap.Point(113.146205,23.052974),
new BMap.Point(113.146227,23.051535),
new BMap.Point(113.146021,23.051532),
new BMap.Point(113.145984,23.052988),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH214);  
var  NH214info='桂城区域桂雅社区机床厂宿舍<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：12<br>覆盖户数：274<br>入户方式：穿孔';
NH214.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH214info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH214.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH215=new BMap.Polygon([new BMap.Point(113.145775,23.046568),
new BMap.Point(113.144799,23.046496),
new BMap.Point(113.144763,23.046953),
new BMap.Point(113.145277,23.046996),
new BMap.Point(113.145282,23.047036),
new BMap.Point(113.145758,23.047103),
new BMap.Point(113.145775,23.046568),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH215);  
var  NH215info='桂城区域星琴花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：6<br>覆盖户数：155<br>入户方式：穿孔';
NH215.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH215info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH215.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH216=new BMap.Polygon([new BMap.Point(113.149789,23.056722),
new BMap.Point(113.148454,23.056686),
new BMap.Point(113.148414,23.057515),
new BMap.Point(113.149772,23.057574),
new BMap.Point(113.149789,23.056722),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH216);  
var  NH216info='桂城区域灯湖社区桂华邨<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：13<br>覆盖户数：462<br>入户方式：穿孔';
NH216.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH216info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH216.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH217=new BMap.Polygon([new BMap.Point(113.150614,23.05678),
new BMap.Point(113.149849,23.056748),
new BMap.Point(113.149829,23.057587),
new BMap.Point(113.150595,23.057628),
new BMap.Point(113.150614,23.05678),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH217);  
var  NH217info='桂城区域灯湖社区丽景花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：9<br>覆盖户数：236<br>入户方式：穿孔';
NH217.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH217info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH217.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH218=new BMap.Polygon([new BMap.Point(113.148454,23.054504),
new BMap.Point(113.148052,23.054454),
new BMap.Point(113.148077,23.054765),
new BMap.Point(113.148471,23.054808),
new BMap.Point(113.148454,23.054504),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH218);  
var  NH218info='桂城区域灯湖社区黄洞小区<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：60<br>入户方式：穿孔';
NH218.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH218info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH218.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH219=new BMap.Polygon([new BMap.Point(113.148853,23.05518),
new BMap.Point(113.148497,23.055227),
new BMap.Point(113.148497,23.055669),
new BMap.Point(113.148732,23.0557),
new BMap.Point(113.148775,23.055399),
new BMap.Point(113.148859,23.055276),
new BMap.Point(113.148853,23.05518),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH219);  
var  NH219info='桂城区域灯湖社区金华居<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：49<br>入户方式：穿管';
NH219.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH219info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH219.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH220=new BMap.Polygon([new BMap.Point(113.149014,23.054786),
new BMap.Point(113.148623,23.054803),
new BMap.Point(113.148623,23.055035),
new BMap.Point(113.149062,23.055031),
new BMap.Point(113.149014,23.054786),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH220);  
var  NH220info='桂城区域泽景苑家和居<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：48<br>入户方式：穿孔';
NH220.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH220info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH220.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH221=new BMap.Polygon([new BMap.Point(113.149797,23.054051),
new BMap.Point(113.149535,23.054159),
new BMap.Point(113.149516,23.054469),
new BMap.Point(113.149854,23.054329),
new BMap.Point(113.150099,23.054108),
new BMap.Point(113.150096,23.053987),
new BMap.Point(113.149797,23.054051),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH221);  
var  NH221info='桂城区域灯湖社区金穗楼<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：48<br>入户方式：穿孔';
NH221.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH221info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH221.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH222=new BMap.Polygon([new BMap.Point(113.146803,23.048923),
new BMap.Point(113.146812,23.051355),
new BMap.Point(113.148635,23.051482),
new BMap.Point(113.148672,23.048951),
new BMap.Point(113.146803,23.048923),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH222);  
var  NH222info='桂城区域海棠村小区<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：80<br>覆盖户数：1116<br>入户方式：穿管、穿孔、原已入户';
NH222.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH222info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH222.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH223=new BMap.Polygon([new BMap.Point(113.150305,23.050232),
new BMap.Point(113.149831,23.050261),
new BMap.Point(113.149809,23.050818),
new BMap.Point(113.150201,23.050877),
new BMap.Point(113.150378,23.050983),
new BMap.Point(113.150805,23.051154),
new BMap.Point(113.151028,23.051164),
new BMap.Point(113.151031,23.051044),
new BMap.Point(113.150794,23.051042),
new BMap.Point(113.15022,23.05084),
new BMap.Point(113.150146,23.050645),
new BMap.Point(113.150318,23.050629),
new BMap.Point(113.150305,23.050232),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH223);  
var  NH223info='桂城区域桂一社区中医院宿舍及干休所<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：6<br>覆盖户数：146<br>入户方式：穿孔';
NH223.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH223info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH223.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH224=new BMap.Polygon([new BMap.Point(113.148829,23.047805),
new BMap.Point(113.148784,23.048913),
new BMap.Point(113.149237,23.04894),
new BMap.Point(113.149256,23.048746),
new BMap.Point(113.148836,23.048727),
new BMap.Point(113.148824,23.048372),
new BMap.Point(113.148857,23.047949),
new BMap.Point(113.149254,23.047953),
new BMap.Point(113.149267,23.047832),
new BMap.Point(113.148829,23.047805),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH224);  
var  NH224info='桂城区域桂一社区南五路6及12号住宅<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：3<br>覆盖户数：104<br>入户方式：穿管、穿孔';
NH224.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH224info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH224.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH225=new BMap.Polygon([new BMap.Point(113.183059,23.026202),
new BMap.Point(113.185695,23.025032),
new BMap.Point(113.185167,23.024372),
new BMap.Point(113.182869,23.024814),
new BMap.Point(113.183059,23.026202),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH225);  
var  NH225info='桂城区域碧海湾<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：22<br>覆盖户数：717<br>入户方式：穿管、穿孔、明线、线槽、原已入户';
NH225.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH225info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH225.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH226=new BMap.Polygon([new BMap.Point(113.181837,23.024821),
new BMap.Point(113.183683,23.024292),
new BMap.Point(113.184928,23.023839),
new BMap.Point(113.184678,23.022984),
new BMap.Point(113.181703,23.023736),
new BMap.Point(113.181837,23.024821),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH226);  
var  NH226info='桂城区域海逸城市花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：中层<br>覆盖栋数：32<br>覆盖户数：1493<br>入户方式：穿管、穿孔、明线、线槽、原已入户、FTTH+POE';
NH226.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH226info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH226.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH227=new BMap.Polygon([new BMap.Point(113.143606,23.039174),
new BMap.Point(113.143594,23.039277),
new BMap.Point(113.143602,23.039277),
new BMap.Point(113.144159,23.039325),
new BMap.Point(113.144162,23.039239),
new BMap.Point(113.143606,23.039174),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH227);  
var  NH227info='桂城区域桂二社区南兴一路2号<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：2<br>覆盖户数：42<br>入户方式：穿孔';
NH227.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH227info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH227.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH228=new BMap.Polygon([new BMap.Point(113.14586,23.042332),
new BMap.Point(113.146004,23.042355),
new BMap.Point(113.14602,23.042248),
new BMap.Point(113.146367,23.042296),
new BMap.Point(113.146369,23.04214),
new BMap.Point(113.145867,23.042109),
new BMap.Point(113.14586,23.042332),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH228);  
var  NH228info='桂城区域桂二社区广发宿舍<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：2<br>覆盖户数：35<br>入户方式：穿孔';
NH228.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH228info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH228.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH229=new BMap.Polygon([new BMap.Point(113.146247,23.04033),
new BMap.Point(113.146159,23.040579),
new BMap.Point(113.146554,23.040652),
new BMap.Point(113.146609,23.040424),
new BMap.Point(113.146247,23.04033),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH229);  
var  NH229info='桂城区域桂二社区建行宿舍<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：28<br>入户方式：穿孔';
NH229.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH229info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH229.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH230=new BMap.Polygon([new BMap.Point(113.144762,23.042839),
new BMap.Point(113.145493,23.04294),
new BMap.Point(113.145527,23.042834),
new BMap.Point(113.144786,23.042696),
new BMap.Point(113.144764,23.042828),
new BMap.Point(113.144762,23.042839),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH230);  
var  NH230info='桂城区域桂二社区东骏大楼<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：1<br>覆盖户数：130<br>入户方式：穿孔、明线、线槽';
NH230.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH230info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH230.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH231=new BMap.Polygon([new BMap.Point(113.140545,23.042358),
new BMap.Point(113.141388,23.042464),
new BMap.Point(113.141477,23.041881),
new BMap.Point(113.140802,23.041702),
new BMap.Point(113.140545,23.042358),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH231);  
var  NH231info='桂城区域桂二社区交通大院<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：5<br>覆盖户数：152<br>入户方式：穿孔';
NH231.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH231info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH231.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH232=new BMap.Polygon([new BMap.Point(113.145858,23.041981),
new BMap.Point(113.146493,23.042065),
new BMap.Point(113.14632,23.042747),
new BMap.Point(113.146496,23.042791),
new BMap.Point(113.146809,23.041909),
new BMap.Point(113.145864,23.041778),
new BMap.Point(113.145858,23.041981),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH232);  
var  NH232info='桂城区域桂二社区农行及防疫站及惠雅楼<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：6<br>覆盖户数：133<br>入户方式：穿孔';
NH232.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH232info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH232.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH233=new BMap.Polygon([new BMap.Point(113.146136,23.040166),
new BMap.Point(113.145906,23.041677),
new BMap.Point(113.14689,23.041811),
new BMap.Point(113.147143,23.040779),
new BMap.Point(113.146029,23.040588),
new BMap.Point(113.146133,23.03997),
new BMap.Point(113.147277,23.040238),
new BMap.Point(113.147214,23.040503),
new BMap.Point(113.146136,23.040166),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH233);  
var  NH233info='桂城区域桂二社区工行及粮食局及卫生局及东方商业城<br>楼盘类型：开放式楼盘<br>楼盘结构：低层<br>覆盖栋数：9<br>覆盖户数：170<br>入户方式：穿孔、明线、线槽';
NH233.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH233info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH233.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH234=new BMap.Polygon([new BMap.Point(113.146547,23.05685),
new BMap.Point(113.147167,23.056938),
new BMap.Point(113.147156,23.057388),
new BMap.Point(113.148192,23.057439),
new BMap.Point(113.14838,23.055447),
new BMap.Point(113.146803,23.055585),
new BMap.Point(113.146765,23.055989),
new BMap.Point(113.146589,23.056011),
new BMap.Point(113.146547,23.05685),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH234);  
var  NH234info='桂城区域金菊邨<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：15<br>覆盖户数：792<br>入户方式：穿孔';
NH234.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH234info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH234.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH235=new BMap.Polygon([new BMap.Point(113.155946,23.011351),
new BMap.Point(113.156328,23.013965),
new BMap.Point(113.158112,23.013941),
new BMap.Point(113.158664,23.012198),
new BMap.Point(113.155946,23.011351),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH235);  
var  NH235info='桂城区域石口肯社区霍村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：288<br>覆盖户数：640<br>入户方式：';
NH235.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH235info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH235.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH236=new BMap.Polygon([new BMap.Point(113.142089,23.067592),
new BMap.Point(113.146133,23.067359),
new BMap.Point(113.146172,23.066689),
new BMap.Point(113.142074,23.066676),
new BMap.Point(113.142089,23.067592),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH236);  
var  NH236info='桂城区域兴业新村二期<br>楼盘类型:成熟社区<br>楼盘结构:小高层<br>覆盖栋数: 23 <br>覆盖户数: 422<br>入户方式:';
NH236.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH236info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH236.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH237=new BMap.Polygon([new BMap.Point(113.16426,23.013458),
new BMap.Point(113.164429,23.01609),
new BMap.Point(113.166593,23.015995),
new BMap.Point(113.166685,23.01429),
new BMap.Point(113.16426,23.013458),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH237);  
var  NH237info='桂城区域石口肯社区中村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：253<br>覆盖户数：636<br>入户方式：';
NH237.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH237info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH237.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH238=new BMap.Polygon([new BMap.Point(113.141861,23.05086),
new BMap.Point(113.14186,23.048061),
new BMap.Point(113.140378,23.048605),
new BMap.Point(113.140758,23.050933),
new BMap.Point(113.141861,23.05086),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH238);  
var  NH238info='桂城区域叠二社区桂乐新村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：180<br>覆盖户数：744<br>入户方式：';
NH238.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH238info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH238.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH239=new BMap.Polygon([new BMap.Point(113.160267,23.01557),
new BMap.Point(113.159723,23.013509),
new BMap.Point(113.158348,23.013611),
new BMap.Point(113.158554,23.015378),
new BMap.Point(113.160267,23.01557),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH239);  
var  NH239info='桂城区域石肯社区黄洞村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：200<br>覆盖户数：424<br>入户方式：';
NH239.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH239info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH239.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH240=new BMap.Polygon([new BMap.Point(113.158332,23.009645),
new BMap.Point(113.159525,23.008296),
new BMap.Point(113.15909,23.007091),
new BMap.Point(113.1574,23.008355),
new BMap.Point(113.158332,23.009645),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH240);  
var  NH240info='桂城区域社区石肯花社村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：336<br>户数覆盖：964<br>入户方式：';
NH240.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH240info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH240.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH241=new BMap.Polygon([new BMap.Point(113.168264,23.011208),
new BMap.Point(113.167836,23.01391),
new BMap.Point(113.169219,23.013935),
new BMap.Point(113.169666,23.011164),
new BMap.Point(113.168264,23.011208),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH241);  
var  NH241info='桂城区域石肯社区环堤新村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：244<br>覆盖户数：632<br>入户方式：';
NH241.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH241info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH241.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH242=new BMap.Polygon([new BMap.Point(113.166972,23.015235),
new BMap.Point(113.166888,23.01691),
new BMap.Point(113.170264,23.016131),
new BMap.Point(113.168998,23.014804),
new BMap.Point(113.166972,23.015235),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH242);  
var  NH242info='桂城区域石肯社区巷口新村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：100<br>覆盖户数：496<br>入户方式：';
NH242.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH242info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH242.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH243=new BMap.Polygon([new BMap.Point(113.163873,23.019211),
new BMap.Point(113.163713,23.021625),
new BMap.Point(113.165417,23.022219),
new BMap.Point(113.165658,23.019272),
new BMap.Point(113.163873,23.019211),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH243);  
var  NH243info='桂城区域石肯社区桂业村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：309<br>覆盖户数：1215<br>入户方式：';
NH243.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH243info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH243.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH244=new BMap.Polygon([new BMap.Point(113.166074,23.019174),
new BMap.Point(113.166073,23.020902),
new BMap.Point(113.167375,23.02101),
new BMap.Point(113.168115,23.019322),
new BMap.Point(113.166074,23.019174),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH244);  
var  NH244info='桂城区域石肯社区隔墩村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：200<br>覆盖户数：788<br>入户方式：';
NH244.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH244info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH244.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH245=new BMap.Polygon([new BMap.Point(113.166088,23.021193),
new BMap.Point(113.165919,23.023326),
new BMap.Point(113.167197,23.023159),
new BMap.Point(113.167303,23.021179),
new BMap.Point(113.166088,23.021193),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH245);  
var  NH245info='桂城区域石肯社区东成新村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：106<br>覆盖户数：526<br>入户方式：';
NH245.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH245info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH245.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH246=new BMap.Polygon([new BMap.Point(113.151413,23.01211),
new BMap.Point(113.151171,23.014007),
new BMap.Point(113.152732,23.014561),
new BMap.Point(113.153489,23.012202),
new BMap.Point(113.151413,23.01211),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH246);  
var  NH246info='桂城区域石肯社区西华村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：229<br>覆盖户数：633<br>入户方式：';
NH246.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH246info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH246.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH247=new BMap.Polygon([new BMap.Point(113.161029,23.006554),
new BMap.Point(113.161579,23.009731),
new BMap.Point(113.161329,23.01039),
new BMap.Point(113.16251,23.010571),
new BMap.Point(113.163875,23.01103),
new BMap.Point(113.164013,23.009893),
new BMap.Point(113.163975,23.008991),
new BMap.Point(113.163839,23.00809),
new BMap.Point(113.163487,23.006838),
new BMap.Point(113.162165,23.006271),
new BMap.Point(113.161029,23.006554),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH247);  
var  NH247info='桂城区域石肯社区中二村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：310<br>覆盖户数：3596<br>入户方式：';
NH247.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH247info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH247.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH248=new BMap.Polygon([new BMap.Point(113.164038,23.011013),
new BMap.Point(113.165116,23.011064),
new BMap.Point(113.165636,23.010337),
new BMap.Point(113.165557,23.009931),
new BMap.Point(113.165515,23.007795),
new BMap.Point(113.165492,23.006883),
new BMap.Point(113.163908,23.007016),
new BMap.Point(113.164014,23.008204),
new BMap.Point(113.164135,23.009436),
new BMap.Point(113.164038,23.011013),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH248);  
var  NH248info='桂城区域石肯社区石三村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：225<br>覆盖户数：1352<br>入户方式：';
NH248.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH248info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH248.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH249=new BMap.Polygon([new BMap.Point(113.217712,23.030449),
new BMap.Point(113.217974,23.036215),
new BMap.Point(113.218263,23.036361),
new BMap.Point(113.21892,23.036076),
new BMap.Point(113.218487,23.03413),
new BMap.Point(113.219722,23.031847),
new BMap.Point(113.220225,23.030976),
new BMap.Point(113.218954,23.030827),
new BMap.Point(113.217712,23.030449),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH249);  
var  NH249info='桂城区域石肯社区东村<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：234<br>覆盖户数：470<br>入户方式：';
NH249.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH249info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH249.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH250=new BMap.Polygon([new BMap.Point(113.1309,23.056699),
new BMap.Point(113.130994,23.057335),
new BMap.Point(113.132833,23.056864),
new BMap.Point(113.132463,23.055864),
new BMap.Point(113.12994,23.0552),
new BMap.Point(113.129898,23.055538),
new BMap.Point(113.131048,23.05612),
new BMap.Point(113.1309,23.056699),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH250);  
var  NH250info='桂城区域叠二社区叠翠花园<br>楼盘类型：成熟社区<br>楼盘结构：低层<br>覆盖栋数：17<br>覆盖户数：330<br>入户方式：';
NH250.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH250info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH250.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH251=new BMap.Polygon([new BMap.Point(113.193779,23.036948),
new BMap.Point(113.192813,23.037022),
new BMap.Point(113.192514,23.038223),
new BMap.Point(113.191021,23.038445),
new BMap.Point(113.191012,23.039927),
new BMap.Point(113.193076,23.039721),
new BMap.Point(113.193779,23.036948),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH251);  
var  NH251info='桂城区域嘉邦国金中心一期<br>楼盘类型：商务楼宇<br>楼盘结构：低层<br>覆盖栋数：2<br>覆盖户数：420<br>入户方式：';
NH251.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH251info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH251.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH252=new BMap.Polygon([new BMap.Point(113.135282,23.052911),
new BMap.Point(113.135329,23.051786),
new BMap.Point(113.134188,23.051729),
new BMap.Point(113.134214,23.052965),
new BMap.Point(113.135282,23.052911),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH252);  
var  NH252info='桂城区域叠二社区豪贤花园<br>楼盘类型：成熟社区<br>楼盘结构：低层<br>覆盖栋数：12<br>覆盖户数：360<br>入户方式：';
NH252.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH252info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH252.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH253=new BMap.Polygon([new BMap.Point(113.158236,23.039318),
new BMap.Point(113.16152,23.039431),
new BMap.Point(113.16161,23.038871),
new BMap.Point(113.15829,23.03889),
new BMap.Point(113.158236,23.039318),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH253);  
var  NH253info='桂城区域桂南名都<br>楼盘类型：封闭式楼盘<br>楼盘结构：低层<br>覆盖栋数：8<br>覆盖户数：1027<br>入户方式：穿孔';
NH253.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH253info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH253.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH254=new BMap.Polygon([new BMap.Point(113.131748,23.071858),
new BMap.Point(113.13167,23.073008),
new BMap.Point(113.133223,23.073073),
new BMap.Point(113.133397,23.071934),
new BMap.Point(113.131748,23.071858),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH254);  
var  NH254info='桂城区域俊怡花园<br>楼盘类型：封闭式楼盘<br>楼盘结构：中层<br>覆盖栋数：33<br>覆盖户数：681<br>入户方式：穿孔';
NH254.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH254info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH254.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH255=new BMap.Polygon([new BMap.Point(113.13148,23.051674),
new BMap.Point(113.131472,23.053935),
new BMap.Point(113.133891,23.053992),
new BMap.Point(113.133945,23.051768),
new BMap.Point(113.13148,23.051674),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH255);  
var  NH255info='桂城区域锦绣花园<br>楼盘类型：城中村<br>楼盘结构：低层<br>覆盖栋数：56<br>覆盖户数：1214<br>入户方式：穿孔';
NH255.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH255info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH255.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH256=new BMap.Polygon([new BMap.Point(113.194523,23.035338),
new BMap.Point(113.193224,23.039864),
new BMap.Point(113.194908,23.040022),
new BMap.Point(113.19681,23.038328),
new BMap.Point(113.194523,23.035338),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH256);  
var  NH256info='桂城区域富丰新城3A<br>楼盘类型：封闭式楼盘<br>楼盘结构：中层<br>覆盖栋数：5<br>覆盖户数：930<br>入户方式：穿管';
NH256.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH256info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH256.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH257=new BMap.Polygon([new BMap.Point(112.913273,23.034335),
new BMap.Point(112.913266,23.035564),
new BMap.Point(112.914042,23.035517),
new BMap.Point(112.913967,23.034301),
new BMap.Point(112.913273,23.034335),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH257);  
var  NH257info='丹灶区域南海丹灶烨明灯饰厂宿舍楼A区<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数: 124<br>入户方式:穿孔、明线+线槽、其他';
NH257.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH257info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH257.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH258=new BMap.Polygon([new BMap.Point(112.914404,23.035474),
new BMap.Point(112.914573,23.036278),
new BMap.Point(112.915768,23.036019),
new BMap.Point(112.915855,23.035748),
new BMap.Point(112.916121,23.035689),
new BMap.Point(112.916002,23.035157),
new BMap.Point(112.914404,23.035474),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH258);  
var  NH258info='丹灶区域南海丹灶烨明灯饰厂宿舍楼B区<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数: 78<br>入户方式:明线';
NH258.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH258info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH258.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH259=new BMap.Polygon([new BMap.Point(112.888035,23.111912),
new BMap.Point(112.888024,23.112375),
new BMap.Point(112.890359,23.112275),
new BMap.Point(112.890964,23.111899),
new BMap.Point(112.890878,23.111791),
new BMap.Point(112.889884,23.111872),
new BMap.Point(112.888035,23.111912),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH259);  
var  NH259info='丹灶区域生态工业园金石员工村<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:6<br>覆盖户数:846<br>入户方式:穿孔、明线+线槽、FTTH+POE';
NH259.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH259info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH259.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH260=new BMap.Polygon([new BMap.Point(112.877333,23.101459),
new BMap.Point(112.877574,23.102664),
new BMap.Point(112.879592,23.102375),
new BMap.Point(112.879252,23.101111),
new BMap.Point(112.877333,23.101459),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH260);  
var  NH260info='丹灶区域佛山市南海祥盛建筑材料有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:78<br>入户方式:穿孔、明线+线槽';
NH260.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH260info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH260.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH261=new BMap.Polygon([new BMap.Point(112.89797,23.093895),
new BMap.Point(112.898115,23.094584),
new BMap.Point(112.89914,23.094377),
new BMap.Point(112.899,23.093726),
new BMap.Point(112.89797,23.093895),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH261);  
var  NH261info='丹灶区域丹灶生态工业园出租公寓<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:180<br>入户方式:穿孔、明线+线槽';
NH261.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH261info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH261.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH262=new BMap.Polygon([new BMap.Point(112.887239,23.09695),
new BMap.Point(112.887637,23.099214),
new BMap.Point(112.889701,23.098869),
new BMap.Point(112.889141,23.096615),
new BMap.Point(112.887239,23.09695),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH262);  
var  NH262info='丹灶区域广东奥尔斯电梯有限公司员工宿舍区<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:204<br>入户方式:穿管';
NH262.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH262info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH262.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH263=new BMap.Polygon([new BMap.Point(112.897606,23.091575),
new BMap.Point(112.897767,23.092358),
new BMap.Point(112.899236,23.092127),
new BMap.Point(112.899285,23.091319),
new BMap.Point(112.897606,23.091575),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH263);  
var  NH263info='丹灶区域生态工业园保障性住房<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:280<br>入户方式:穿孔、明线+线槽、其他';
NH263.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH263info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH263.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH264=new BMap.Polygon([new BMap.Point(112.887281,23.08814),
new BMap.Point(112.887673,23.088505),
new BMap.Point(112.888087,23.088177),
new BMap.Point(112.888393,23.088487),
new BMap.Point(112.888707,23.088256),
new BMap.Point(112.888108,23.087549),
new BMap.Point(112.887281,23.08814),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH264);  
var  NH264info='丹灶区域梅庄员工村<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:13<br>覆盖户数:235<br>入户方式:穿孔、明线+线槽';
NH264.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH264info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH264.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH265=new BMap.Polygon([new BMap.Point(112.915488,23.097853),
new BMap.Point(112.914777,23.099594),
new BMap.Point(112.916153,23.100014),
new BMap.Point(112.916741,23.098244),
new BMap.Point(112.915488,23.097853),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH265);  
var  NH265info='丹灶区域广东新劲钢超硬材料有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:4<br>覆盖户数: 96<br>入户方式:穿管、穿孔、明线+线槽、原已入户';
NH265.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH265info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH265.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH266=new BMap.Polygon([new BMap.Point(112.91022,23.106062),
new BMap.Point(112.910977,23.10627),
new BMap.Point(112.911292,23.105824),
new BMap.Point(112.911481,23.105352),
new BMap.Point(112.911252,23.104926),
new BMap.Point(112.910851,23.105055),
new BMap.Point(112.910574,23.105123),
new BMap.Point(112.910466,23.105163),
new BMap.Point(112.910331,23.10562),
new BMap.Point(112.910227,23.105961),
new BMap.Point(112.91022,23.106062),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH266);  
var  NH266info='丹灶区域南海丹灶金爵士广场<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:4<br>覆盖户数:752<br>入户方式:穿孔、明线+线槽、其他';
NH266.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH266info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH266.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH267=new BMap.Polygon([new BMap.Point(112.918591,23.062695),
new BMap.Point(112.918422,23.063154),
new BMap.Point(112.918852,23.063307),
new BMap.Point(112.919066,23.06287),
new BMap.Point(112.918591,23.062695),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH267);  
var  NH267info='丹灶区域佛山市南海建泰铝制品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数: 120<br>入户方式:穿孔、明线+线槽、其他';
NH267.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH267info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH267.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH268=new BMap.Polygon([new BMap.Point(112.919302,23.046563),
new BMap.Point(112.918426,23.048629),
new BMap.Point(112.919333,23.048886),
new BMap.Point(112.920183,23.046883),
new BMap.Point(112.919302,23.046563),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH268);  
var  NH268info='丹灶区域云山峰境二期<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 12<br>覆盖户数: 782<br>入户方式:穿管、原已入户、FTTH+POE';
NH268.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH268info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH268.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH269=new BMap.Polygon([new BMap.Point(112.920073,23.044842),
new BMap.Point(112.919327,23.046531),
new BMap.Point(112.92067,23.046959),
new BMap.Point(112.921745,23.045603),
new BMap.Point(112.921786,23.044942),
new BMap.Point(112.920073,23.044842),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH269);  
var  NH269info='丹灶区域丹灶云山锋境<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 16<br>覆盖户数: 1236<br>入户方式:穿管、原已入户、FTTH+POE';
NH269.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH269info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH269.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH270=new BMap.Polygon([new BMap.Point(112.95469,23.06557),
new BMap.Point(112.959022,23.067065),
new BMap.Point(112.959042,23.066847),
new BMap.Point(112.958594,23.063513),
new BMap.Point(112.955926,23.063115),
new BMap.Point(112.95469,23.06557),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH270);  
var  NH270info='丹灶区域桂丹颐景园<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 15<br>覆盖户数: 1924<br>入户方式:穿管、暗管、FTTH+POE';
NH270.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH270info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH270.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH271=new BMap.Polygon([new BMap.Point(112.93998,23.054161),
new BMap.Point(112.939771,23.054546),
new BMap.Point(112.940612,23.054756),
new BMap.Point(112.940706,23.05434),
new BMap.Point(112.93998,23.054161),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH271);  
var  NH271info='丹灶区域南海丹灶三力重型钢构有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:6<br>覆盖户数: 180<br>入户方式:穿孔、明线+线槽';
NH271.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH271info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH271.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH272=new BMap.Polygon([new BMap.Point(112.954258,23.066403),
new BMap.Point(112.953663,23.067643),
new BMap.Point(112.956823,23.068502),
new BMap.Point(112.957183,23.067361),
new BMap.Point(112.954258,23.066403),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH272);  
var  NH272info='丹灶区域桂丹颐景园C区<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 11<br>覆盖户数: 1410<br>入户方式:穿管、暗管、FTTH+POE';
NH272.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH272info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH272.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH273=new BMap.Polygon([new BMap.Point(112.980675,23.040625),
new BMap.Point(112.981031,23.040157),
new BMap.Point(112.979942,23.039388),
new BMap.Point(112.97961,23.039924),
new BMap.Point(112.980675,23.040625),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH273);  
var  NH273info='丹灶区域广东新力欧菲尔电梯有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:133<br>入户方式:穿孔、明线+线槽、其他';
NH273.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH273info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH273.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH274=new BMap.Polygon([new BMap.Point(112.972447,23.043895),
new BMap.Point(112.972369,23.044451),
new BMap.Point(112.972538,23.044467),
new BMap.Point(112.972594,23.043927),
new BMap.Point(112.972447,23.043895),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH274);  
var  NH274info='丹灶区域南海丹灶金利轩家具有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数: 144<br>入户方式:';
NH274.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH274info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH274.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH275=new BMap.Polygon([new BMap.Point(112.971755,23.066075),
new BMap.Point(112.971457,23.067752),
new BMap.Point(112.972142,23.067855),
new BMap.Point(112.972418,23.066129),
new BMap.Point(112.971755,23.066075),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH275);  
var  NH275info='丹灶区域澳锦名苑小区<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 9<br>覆盖户数: 268<br>入户方式:穿管、穿孔、明线+线槽、FTTH+POE';
NH275.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH275info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH275.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH276=new BMap.Polygon([new BMap.Point(112.967278,23.062135),
new BMap.Point(112.967065,23.063534),
new BMap.Point(112.968595,23.063699),
new BMap.Point(112.968835,23.06225),
new BMap.Point(112.967278,23.062135),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH276);  
var  NH276info='丹灶区域锦逸豪庭<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 10<br>覆盖户数: 596<br>入户方式:穿孔、明线+线槽、FTTH+POE';
NH276.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH276info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH276.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH277=new BMap.Polygon([new BMap.Point(112.967823,23.059977),
new BMap.Point(112.967745,23.060981),
new BMap.Point(112.968369,23.061034),
new BMap.Point(112.968511,23.060045),
new BMap.Point(112.967823,23.059977),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH277);  
var  NH277info='丹灶区域上林一品二期<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 272<br>入户方式:穿管、FTTH+POE';
NH277.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH277info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH277.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH278=new BMap.Polygon([new BMap.Point(112.965916,23.060926),
new BMap.Point(112.965782,23.061595),
new BMap.Point(112.968091,23.061768),
new BMap.Point(112.968109,23.061113),
new BMap.Point(112.965916,23.060926),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH278);  
var  NH278info='丹灶区域上林一品<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 404<br>入户方式:穿管、FTTH+POE';
NH278.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH278info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH278.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH279=new BMap.Polygon([new BMap.Point(112.971692,23.048987),
new BMap.Point(112.971345,23.051216),
new BMap.Point(112.973737,23.051314),
new BMap.Point(112.974359,23.049311),
new BMap.Point(112.971692,23.048987),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH279);  
var  NH279info='丹灶区域广东西屋康达空调设备有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数: 144<br>入户方式:穿孔、明线+线槽、其他';
NH279.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH279info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH279.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH280=new BMap.Polygon([new BMap.Point(112.955043,23.086203),
new BMap.Point(112.955653,23.086524),
new BMap.Point(112.956615,23.08528),
new BMap.Point(112.955937,23.085132),
new BMap.Point(112.955043,23.086203),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH280);  
var  NH280info='丹灶区域佛山市南海区金沙达成弦乐制造厂<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数: 39<br>入户方式:穿孔、明线+线槽、其他';
NH280.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH280info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH280.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH281=new BMap.Polygon([new BMap.Point(112.947396,23.094639),
new BMap.Point(112.94694,23.095228),
new BMap.Point(112.947238,23.095408),
new BMap.Point(112.947713,23.094796),
new BMap.Point(112.947396,23.094639),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH281);  
var  NH281info='丹灶区域南海丹灶锐麟铝制品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数: 104<br>入户方式:穿孔、明线+线槽、其他';
NH281.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH281info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH281.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH282=new BMap.Polygon([new BMap.Point(112.964299,23.07848),
new BMap.Point(112.96492,23.078535),
new BMap.Point(112.964928,23.078483),
new BMap.Point(112.965016,23.077446),
new BMap.Point(112.965042,23.077213),
new BMap.Point(112.96492,23.076516),
new BMap.Point(112.964199,23.076627),
new BMap.Point(112.964299,23.07848),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH282);  
var  NH282info='丹灶区域佛山市南海鹏成五金塑料有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数: 166<br>入户方式:穿孔、明线+线槽、其他';
NH282.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH282info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH282.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH283=new BMap.Polygon([new BMap.Point(112.952841,23.012353),
new BMap.Point(112.955005,23.012632),
new BMap.Point(112.955233,23.011063),
new BMap.Point(112.953211,23.010539),
new BMap.Point(112.952841,23.012353),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH283);  
var  NH283info='西樵区域崇北综合市场<br>楼盘类型:集团宿舍	<br>楼盘结构:底层<br>覆盖栋数: 6<br>覆盖户数: 82<br>入户方式:""穿孔、明线+线槽""';
NH283.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH283info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH283.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH284=new BMap.Polygon([new BMap.Point(112.934595,22.961076),
new BMap.Point(112.935027,22.960973),
new BMap.Point(112.934955,22.960539),
new BMap.Point(112.934494,22.9606),
new BMap.Point(112.934595,22.961076),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH284);  
var  NH284info='西樵区域意大宏利公寓<br>楼盘类型:集团宿舍	<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 88<br>入户方式:穿孔、明线+线槽、其他';
NH284.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH284info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH284.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH285=new BMap.Polygon([new BMap.Point(112.942218,22.95417),
new BMap.Point(112.942043,22.955802),
new BMap.Point(112.942578,22.955782),
new BMap.Point(112.942492,22.954238),
new BMap.Point(112.942218,22.95417),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH285);  
var  NH285info='西樵区域致兴路公寓<br>楼盘类型:集团宿舍	<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 102<br>入户方式:穿孔、明线+线槽、其他';
NH285.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH285info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH285.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH286=new BMap.Polygon([new BMap.Point(112.981406,22.946338),
new BMap.Point(112.98141,22.947517),
new BMap.Point(112.982705,22.947319),
new BMap.Point(112.982535,22.945969),
new BMap.Point(112.981406,22.946338),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH286);  
var  NH286info='西樵区域西樵樵园社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 46<br>覆盖户数: 484<br>入户方式:""穿孔、明线+线槽""';
NH286.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH286info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH286.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH287=new BMap.Polygon([new BMap.Point(112.987086,22.946331),
new BMap.Point(112.987704,22.94645),
new BMap.Point(112.98783,22.945969),
new BMap.Point(112.987171,22.945874),
new BMap.Point(112.987086,22.946331),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH287);  
var  NH287info='西樵区域景泰楼<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 7<br>覆盖户数: 464<br>入户方式:明线';
NH287.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH287info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH287.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH288=new BMap.Polygon([new BMap.Point(112.988013,22.945947),
new BMap.Point(112.987795,22.946507),
new BMap.Point(112.989295,22.947835),
new BMap.Point(112.990186,22.946368),
new BMap.Point(112.988013,22.945947),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH288);  
var  NH288info='西樵区域西樵樵生综合市场<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 46<br>覆盖户数: 508<br>入户方式:明线';
NH288.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH288info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH288.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH289=new BMap.Polygon([new BMap.Point(112.990587,22.946792),
new BMap.Point(112.990108,22.947615),
new BMap.Point(112.991684,22.948828),
new BMap.Point(112.992716,22.947005),
new BMap.Point(112.990587,22.946792),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH289);  
var  NH289info='西樵区域西樵官山金花街<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 214<br>覆盖户数: 1220<br>入户方式:穿孔、明线+线槽、其他';
NH289.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH289info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH289.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH290=new BMap.Polygon([new BMap.Point(112.984908,22.948659),
new BMap.Point(112.986128,22.94912),
new BMap.Point(112.986298,22.94869),
new BMap.Point(112.985383,22.948042),
new BMap.Point(112.984908,22.948659),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH290);  
var  NH290info='西樵区域周家村保障房<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 5<br>覆盖户数: 372<br>入户方式:穿孔、明线+线槽、其他';
NH290.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH290info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH290.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH291=new BMap.Polygon([new BMap.Point(112.987243,22.94876),
new BMap.Point(112.987525,22.948853),
new BMap.Point(112.987728,22.948234),
new BMap.Point(112.987481,22.948159),
new BMap.Point(112.987243,22.94876),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH291);  
var  NH291info='西樵区域西樵中心小学教师楼<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 5<br>覆盖户数: 108<br>入户方式:明线';
NH291.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH291info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH291.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH292=new BMap.Polygon([new BMap.Point(112.993903,22.95611),
new BMap.Point(112.993995,22.956117),
new BMap.Point(112.994366,22.954961),
new BMap.Point(112.994198,22.954904),
new BMap.Point(112.993903,22.95611),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH292);  
var  NH292info='西樵区域解放村保障性住房<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 248<br>入户方式:穿孔、明线+线槽、其他';
NH292.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH292info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH292.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH293=new BMap.Polygon([new BMap.Point(112.986879,22.958788),
new BMap.Point(112.988193,22.959343),
new BMap.Point(112.988332,22.959066),
new BMap.Point(112.987051,22.958497),
new BMap.Point(112.986877,22.958761),
new BMap.Point(112.986879,22.958788),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH293);  
var  NH293info='西樵区域永利花苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 8<br>覆盖户数: 434<br>入户方式:';
NH293.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH293info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH293.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH294=new BMap.Polygon([new BMap.Point(112.995864,22.966771),
new BMap.Point(112.998138,22.966896),
new BMap.Point(112.999739,22.962686),
new BMap.Point(112.99777,22.962091),
new BMap.Point(112.995932,22.966668),
new BMap.Point(112.995864,22.966771),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH294);  
var  NH294info='西樵区域凰樵圣堡<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 29<br>覆盖户数: 1476<br>入户方式:穿孔、明线+线槽、原已入户';
NH294.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH294info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH294.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH295=new BMap.Polygon([new BMap.Point(113.000486,22.966082),
new BMap.Point(113.002126,22.966413),
new BMap.Point(113.002581,22.964607),
new BMap.Point(113.001024,22.964332),
new BMap.Point(113.000486,22.966082),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH295);  
var  NH295info='西樵区域滨城珑湾<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 6<br>覆盖户数: 1002<br>入户方式:暗管';
NH295.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH295info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH295.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH296=new BMap.Polygon([new BMap.Point(112.988022,22.961883),
new BMap.Point(112.988084,22.962997),
new BMap.Point(112.989161,22.962842),
new BMap.Point(112.989087,22.961737),
new BMap.Point(112.988022,22.961883),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH296);  
var  NH296info='西樵区域崇南村<br>楼盘类型:城中村	<br>楼盘结构:低层<br>覆盖栋数: 55<br>覆盖户数: 292<br>入户方式:穿孔、明线+线槽、FTTH+POE';
NH296.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH296info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH296.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH297=new BMap.Polygon([new BMap.Point(112.986528,22.962892),
new BMap.Point(112.986938,22.964605),
new BMap.Point(112.988697,22.964408),
new BMap.Point(112.98741,22.96284),
new BMap.Point(112.986528,22.962892),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH297);  
var  NH297info='西樵区域西樵崇南碧霞村<br>楼盘类型:城中村	<br>楼盘结构:低层<br>覆盖栋数: 154<br>覆盖户数: 616<br>入户方式:明线';
NH297.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH297info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH297.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH298=new BMap.Polygon([new BMap.Point(112.988319,22.964661),
new BMap.Point(112.988203,22.964943),
new BMap.Point(112.990141,22.964945),
new BMap.Point(112.990145,22.964274),
new BMap.Point(112.988319,22.964661),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH298);  
var  NH298info='西樵区域西樵瑞龙国际<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 5<br>覆盖户数: 200<br>入户方式:穿孔、明线+线槽、FTTH+POE';
NH298.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH298info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH298.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH299=new BMap.Polygon([new BMap.Point(112.99262,22.964031),
new BMap.Point(112.992578,22.964803),
new BMap.Point(112.993215,22.964857),
new BMap.Point(112.993269,22.964085),
new BMap.Point(112.99262,22.964031),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH299);  
var  NH299info='西樵区域崇南保障房<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 3<br>覆盖户数: 396<br>入户方式:穿孔、明线+线槽、其他';
NH299.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH299info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH299.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH300=new BMap.Polygon([new BMap.Point(112.984585,22.967482),
new BMap.Point(112.982884,22.967012),
new BMap.Point(112.982305,22.969011),
new BMap.Point(112.984324,22.969056),
new BMap.Point(112.984585,22.967482),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH300);  
var  NH300info='西樵区域佛山南海西樵睿高广场本期编制<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 390<br>入户方式:穿孔、明线+线槽、其他';
NH300.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH300info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH300.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH301=new BMap.Polygon([new BMap.Point(112.991039,22.953618),
new BMap.Point(112.989946,22.953201),
new BMap.Point(112.989375,22.954388),
new BMap.Point(112.99056,22.954638),
new BMap.Point(112.991039,22.953618),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH301);  
var  NH301info='西樵区域新城广场本期编制<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 130<br>入户方式:""穿孔、明线+线槽、FTTH+POE""';
NH301.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH301info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH301.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH302=new BMap.Polygon([new BMap.Point(112.99509,22.94819),
new BMap.Point(112.99725,22.94939),
new BMap.Point(112.997397,22.948889),
new BMap.Point(112.995493,22.947791),
new BMap.Point(112.99509,22.94819),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH302);  
var  NH302info='西樵区域坑边村本期编制<br>楼盘类型:城中村	<br>楼盘结构:低层<br>覆盖栋数: 55<br>覆盖户数: 400<br>入户方式:穿孔、明线+线槽';
NH302.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH302info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH302.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH303=new BMap.Polygon([new BMap.Point(112.98386,22.95792),
new BMap.Point(112.985822,22.958607),
new BMap.Point(112.987157,22.955882),
new BMap.Point(112.985523,22.95538),
new BMap.Point(112.98386,22.95792),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH303);  
var  NH303info='西樵区域中坊村本期编制<br>楼盘类型:城中村	<br>楼盘结构:低层<br>覆盖栋数: 70<br>覆盖户数:500<br>入户方式:穿孔、明线+线槽';
NH303.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH303info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH303.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH304=new BMap.Polygon([new BMap.Point(112.997697,22.94828),
new BMap.Point(112.997824,22.945755),
new BMap.Point(112.996219,22.945379),
new BMap.Point(112.993947,22.944839),
new BMap.Point(112.993598,22.946244),
new BMap.Point(112.996149,22.947144),
new BMap.Point(112.997697,22.94828),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH304);  
var  NH304info='西樵区域东碧社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 200<br>覆盖户数: 888<br>入户方式:""穿孔、明线+线槽、原已入户、FTTH+POE<br>""';
NH304.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH304info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH304.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH305=new BMap.Polygon([new BMap.Point(112.907581,22.969158),
new BMap.Point(112.907827,22.969434),
new BMap.Point(112.908078,22.969238),
new BMap.Point(112.90787,22.968933),
new BMap.Point(112.907581,22.969158),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH305);  
var  NH305info='西樵区域佛山市宝利美童车有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 8<br>覆盖户数: 178<br>入户方式:明线';
NH305.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH305info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH305.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH306=new BMap.Polygon([new BMap.Point(112.903411,22.962305),
new BMap.Point(112.905738,22.960064),
new BMap.Point(112.904579,22.959484),
new BMap.Point(112.90258,22.960712),
new BMap.Point(112.903411,22.962305),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH306);  
var  NH306info='西樵区域河溪村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 78<br>覆盖户数: 832<br>入户方式:穿孔、明线+线槽';
NH306.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH306info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH306.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH307=new BMap.Polygon([new BMap.Point(112.906941,22.959685),
new BMap.Point(112.907066,22.959763),
new BMap.Point(112.907268,22.959617),
new BMap.Point(112.907217,22.959519),
new BMap.Point(112.906941,22.959685),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH307);  
var  NH307info='西樵区域新元素板业集团宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 1<br>覆盖户数: 48<br>入户方式:穿孔、明线+线槽、其他';
NH307.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH307info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH307.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH308=new BMap.Polygon([new BMap.Point(112.91666,22.951085),
new BMap.Point(112.917588,22.951838),
new BMap.Point(112.918605,22.950872),
new BMap.Point(112.918037,22.950105),
new BMap.Point(112.91666,22.951085),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH308);  
var  NH308info='西樵区域今易德市场<br>楼盘类型:城中村<br>楼盘结构:中层<br>覆盖栋数: 5<br>覆盖户数: 197<br>入户方式:穿孔、明线+线槽';
NH308.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH308info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH308.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH309=new BMap.Polygon([new BMap.Point(112.921347,22.946648),
new BMap.Point(112.921074,22.946986),
new BMap.Point(112.921313,22.947187),
new BMap.Point(112.921648,22.946863),
new BMap.Point(112.921347,22.946648),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH309);  
var  NH309info='西樵区域佛山南海西樵合兴纺织宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 173<br>入户方式:穿孔、明线+线槽、其他';
NH309.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH309info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH309.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH310=new BMap.Polygon([new BMap.Point(112.909342,22.940613),
new BMap.Point(112.915116,22.943917),
new BMap.Point(112.915734,22.939277),
new BMap.Point(112.911183,22.937227),
new BMap.Point(112.909342,22.940613),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH310);  
var  NH310info='西樵区域景隆员工宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 58<br>覆盖户数: 1392<br>入户方式:穿孔、明线+线槽';
NH310.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH310info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH310.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH311=new BMap.Polygon([new BMap.Point(112.912312,22.968498),
new BMap.Point(112.912701,22.968174),
new BMap.Point(112.911836,22.966822),
new BMap.Point(112.911256,22.967231),
new BMap.Point(112.912312,22.968498),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH311);  
var  NH311info='西樵区域佛山市南海冠旺龙纺织有限公司宿舍本期制作<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 4<br>覆盖户数: 432<br>入户方式:""穿孔、明线+线槽、原已入户<br>""';
NH311.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH311info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH311.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH312=new BMap.Polygon([new BMap.Point(112.908037,22.960038),
new BMap.Point(112.907388,22.960423),
new BMap.Point(112.907957,22.961152),
new BMap.Point(112.908519,22.960844),
new BMap.Point(112.908037,22.960038),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH312);  
var  NH312info='西樵区域南海德耀翔胜纺织有限公司宿舍楼本期制作<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数:152<br>入户方式:穿管、穿孔、明线+线槽';
NH312.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH312info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH312.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH313=new BMap.Polygon([new BMap.Point(112.936814,22.931844),
new BMap.Point(112.936161,22.932076),
new BMap.Point(112.936585,22.93363),
new BMap.Point(112.938638,22.932703),
new BMap.Point(112.936814,22.931844),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH313);  
var  NH313info='西樵区域大墩村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 147<br>覆盖户数: 588<br>入户方式:穿孔、明线+线槽、其他';
NH313.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH313info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH313.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH314=new BMap.Polygon([new BMap.Point(112.936694,22.933753),
new BMap.Point(112.936581,22.933798),
new BMap.Point(112.936875,22.935227),
new BMap.Point(112.937725,22.935077),
new BMap.Point(112.936694,22.933753),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH314);  
var  NH314info='西樵区域大墩村二期<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 33<br>覆盖户数: 186<br>入户方式:明线';
NH314.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH314info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH314.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH315=new BMap.Polygon([new BMap.Point(112.93317,22.927094),
new BMap.Point(112.932595,22.930339),
new BMap.Point(112.933087,22.930371),
new BMap.Point(112.933563,22.927168),
new BMap.Point(112.93317,22.927094),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH315);  
var  NH315info='西樵区域新润城员工宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 166<br>入户方式:""穿孔、明线+线槽、其他<br>""';
NH315.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH315info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH315.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH316=new BMap.Polygon([new BMap.Point(112.93927,22.928339),
new BMap.Point(112.939819,22.929662),
new BMap.Point(112.940677,22.929352),
new BMap.Point(112.940291,22.92817),
new BMap.Point(112.93927,22.928339),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH316);  
var  NH316info='西樵区域南海蒙娜丽莎文化创意设计有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数: 78<br>入户方式:""穿孔、明线+线槽<br>""';
NH316.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH316info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH316.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH317=new BMap.Polygon([new BMap.Point(112.931482,22.916478),
new BMap.Point(112.936993,22.917576),
new BMap.Point(112.937084,22.917086),
new BMap.Point(112.931809,22.915819),
new BMap.Point(112.931482,22.916478),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH317);  
var  NH317info='西樵区域海舟开发区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 34<br>覆盖户数: 426<br>入户方式:';
NH317.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH317info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH317.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH318=new BMap.Polygon([new BMap.Point(112.936763,22.917749),
new BMap.Point(112.936601,22.918178),
new BMap.Point(112.936896,22.918234),
new BMap.Point(112.937015,22.917823),
new BMap.Point(112.936763,22.917749),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH318);  
var  NH318info='西樵区域蒙娜丽莎宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 1<br>覆盖户数: 104<br>入户方式:';
NH318.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH318info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH318.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH319=new BMap.Polygon([new BMap.Point(112.931313,22.917501),
new BMap.Point(112.932304,22.917703),
new BMap.Point(112.931309,22.917496),
new BMap.Point(112.932305,22.917681),
new BMap.Point(112.932354,22.917572),
new BMap.Point(112.932349,22.916737),
new BMap.Point(112.931435,22.916633),
new BMap.Point(112.931313,22.917501),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH319);  
var  NH319info='西樵区域港明彩印有限公司宿舍备本期编制<br>楼盘类型:宿舍楼<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数: 59<br>入户方式:穿孔、明线+线槽、FTTH+POE';
NH319.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH319info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH319.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH320=new BMap.Polygon([new BMap.Point(112.971244,22.946513),
new BMap.Point(112.970978,22.947555),
new BMap.Point(112.972205,22.94756),
new BMap.Point(112.972411,22.946528),
new BMap.Point(112.971244,22.946513),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH320);  
var  NH320info='西樵区域西樵樵山美地<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 12<br>覆盖户数: 408<br>入户方式:穿管、穿孔、明线+线槽、原已入户';
NH320.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH320info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH320.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH321=new BMap.Polygon([new BMap.Point(113.013544,22.925613),
new BMap.Point(113.014071,22.926349),
new BMap.Point(113.014383,22.926054),
new BMap.Point(113.013848,22.925458),
new BMap.Point(113.013544,22.925613),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH321);  
var  NH321info='西樵区域佛山南海西樵宜奥科技实业有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 480<br>入户方式:穿孔、明线+线槽、其他';
NH321.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH321info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH321.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH322=new BMap.Polygon([new BMap.Point(112.976011,22.878202),
new BMap.Point(112.976189,22.878867),
new BMap.Point(112.976693,22.878619),
new BMap.Point(112.976281,22.877994),
new BMap.Point(112.976011,22.878202),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH322);  
var  NH322info='西樵区域佛山市南海家美佳家具厂<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 133<br>入户方式:穿管、穿孔、明线+线槽、原已入户';
NH322.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH322info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH322.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH323=new BMap.Polygon([new BMap.Point(112.931377,22.914732),
new BMap.Point(112.930409,22.914401),
new BMap.Point(112.929982,22.915143),
new BMap.Point(112.931002,22.915645),
new BMap.Point(112.931377,22.914732),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH323);  
var  NH323info='西樵区域顺兴隆公寓本期编制<br>楼盘类型:宿舍楼<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:128<br>入户方式:';
NH323.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH323info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH323.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH324=new BMap.Polygon([new BMap.Point(112.986737,22.879298),
new BMap.Point(112.986639,22.878174),
new BMap.Point(112.985267,22.878387),
new BMap.Point(112.985912,22.879581),
new BMap.Point(112.986737,22.879298),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH324);  
var  NH324info='西樵区域佛山市南海大昌电器<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 95<br>入户方式:穿孔、明线+线槽、其他';
NH324.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH324info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH324.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH325=new BMap.Polygon([new BMap.Point(113.00028,22.901387),
new BMap.Point(113.000081,22.901568),
new BMap.Point(113.000225,22.901744),
new BMap.Point(113.00044,22.901578),
new BMap.Point(113.00028,22.901387),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH325);  
var  NH325info='西樵区域显岗公寓<br>显岗公寓<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 62<br>入户方式:穿孔、明线+线槽、FTTH+POE';
NH325.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH325info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH325.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH326=new BMap.Polygon([new BMap.Point(112.976157,22.947259),
new BMap.Point(112.975784,22.949039),
new BMap.Point(112.977864,22.948943),
new BMap.Point(112.978072,22.947152),
new BMap.Point(112.976157,22.947259),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH326);  
var  NH326info='西樵区域凰樵假日一期<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 13<br>覆盖户数: 497<br>入户方式:穿孔、明线+线槽、原已入户、FTTH+POE';
NH326.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH326info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH326.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH327=new BMap.Polygon([new BMap.Point(112.978783,22.947205),
new BMap.Point(112.97893,22.947978),
new BMap.Point(112.980727,22.947808),
new BMap.Point(112.980042,22.946976),
new BMap.Point(112.978783,22.947205),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH327);  
var  NH327info='西樵区域樵园社区二期<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 15<br>覆盖户数: 310<br>入户方式:明线';
NH327.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH327info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH327.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH328=new BMap.Polygon([new BMap.Point(112.918312,22.939414),
new BMap.Point(112.917835,22.939287),
new BMap.Point(112.917696,22.939498),
new BMap.Point(112.917863,22.939602),
new BMap.Point(112.917656,22.94008),
new BMap.Point(112.917888,22.940209),
new BMap.Point(112.918312,22.939414),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH328);  
var  NH328info='西樵区域佛山南海西樵景隆消防宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 256<br>入户方式:';
NH328.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH328info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH328.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH329=new BMap.Polygon([new BMap.Point(113.007076,22.933272),
new BMap.Point(113.006641,22.934409),
new BMap.Point(113.00718,22.934559),
new BMap.Point(113.007504,22.934335),
new BMap.Point(113.007631,22.933763),
new BMap.Point(113.008226,22.933658),
new BMap.Point(113.008165,22.933183),
new BMap.Point(113.007076,22.933272),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH329);  
var  NH329info='西樵区域山根出租屋<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 6<br>覆盖户数: 252<br>入户方式:';
NH329.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH329info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH329.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH330=new BMap.Polygon([new BMap.Point(112.941491,22.95729),
new BMap.Point(112.942492,22.959394),
new BMap.Point(112.943616,22.958999),
new BMap.Point(112.942581,22.957148),
new BMap.Point(112.941491,22.95729),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH330);  
var  NH330info='西樵区域西樵致兴纺织厂宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 16<br>覆盖户数: 834<br>入户方式:穿孔、明线+线槽';
NH330.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH330info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH330.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH331=new BMap.Polygon([new BMap.Point(112.924052,22.983604),
new BMap.Point(112.924044,22.983846),
new BMap.Point(112.924316,22.983899),
new BMap.Point(112.924514,22.983516),
new BMap.Point(112.92442,22.983389),
new BMap.Point(112.924293,22.983379),
new BMap.Point(112.924144,22.983354),
new BMap.Point(112.923877,22.983355),
new BMap.Point(112.923839,22.983511),
new BMap.Point(112.924052,22.983604),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH331);  
var  NH331info='西樵区域南海卫校教师楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数: 168<br>入户方式:穿孔、明线+线槽';
NH331.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH331info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH331.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH332=new BMap.Polygon([new BMap.Point(112.923086,22.983931),
new BMap.Point(112.923509,22.9839),
new BMap.Point(112.923499,22.983521),
new BMap.Point(112.92317,22.98349),
new BMap.Point(112.922887,22.983378),
new BMap.Point(112.922729,22.983471),
new BMap.Point(112.923086,22.983931),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH332);  
var  NH332info='西樵区域南海卫校学生宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数: 636<br>入户方式:穿孔、明线+线槽';
NH332.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH332info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH332.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH333=new BMap.Polygon([new BMap.Point(112.977577,22.970489),
new BMap.Point(112.978283,22.969617),
new BMap.Point(112.976345,22.968831),
new BMap.Point(112.975773,22.969884),
new BMap.Point(112.977577,22.970489),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH333);  
var  NH333info='西樵区域崇南综合市场<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 152<br>入户方式:穿孔、明线+线槽';
NH333.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH333info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH333.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH334=new BMap.Polygon([new BMap.Point(113.061553,23.063856),
new BMap.Point(113.06161,23.06652),
new BMap.Point(113.06401,23.066431),
new BMap.Point(113.063968,23.064357),
new BMap.Point(113.063918,23.063831),
new BMap.Point(113.062866,23.063844),
new BMap.Point(113.061927,23.063855),
new BMap.Point(113.061553,23.063856),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH334);  
var  NH334info='罗村区域罗湖花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:底层<br>覆盖栋数: 175<br>覆盖户数: 1843<br>入户方式:穿管、穿孔、明线+线槽';
NH334.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH334info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH334.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH335=new BMap.Polygon([new BMap.Point(113.060448,23.063686),
new BMap.Point(113.060478,23.063726),
new BMap.Point(113.062544,23.063695),
new BMap.Point(113.063349,23.063637),
new BMap.Point(113.063239,23.06234),
new BMap.Point(113.063273,23.061849),
new BMap.Point(113.06212,23.062024),
new BMap.Point(113.061644,23.062158),
new BMap.Point(113.061324,23.062678),
new BMap.Point(113.061019,23.062841),
new BMap.Point(113.060658,23.062957),
new BMap.Point(113.060463,23.063234),
new BMap.Point(113.060448,23.063686),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH335);  
var  NH335info='罗村区域罗村花苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 160<br>覆盖户数: 960<br>入户方式:穿管、穿孔';
NH335.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH335info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH335.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH336=new BMap.Polygon([new BMap.Point(113.061387,23.06542),
new BMap.Point(113.056115,23.062627),
new BMap.Point(113.055283,23.063079),
new BMap.Point(113.055348,23.065491),
new BMap.Point(113.05611,23.065507),
new BMap.Point(113.056164,23.066767),
new BMap.Point(113.057844,23.06657),
new BMap.Point(113.057852,23.06557),
new BMap.Point(113.057949,23.064013),
new BMap.Point(113.058931,23.064253),
new BMap.Point(113.059138,23.064915),
new BMap.Point(113.059027,23.065592),
new BMap.Point(113.059107,23.066667),
new BMap.Point(113.061317,23.066394),
new BMap.Point(113.061387,23.06542),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH336);  
var  NH336info='罗村区域南海罗村罗湖居委会南湖社区<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:230<br>覆盖户数: 3143<br>入户方式:穿管、穿孔';
NH336.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH336info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH336.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH337=new BMap.Polygon([new BMap.Point(113.058093,23.06659),
new BMap.Point(113.058228,23.066619),
new BMap.Point(113.058255,23.066619),
new BMap.Point(113.058986,23.066616),
new BMap.Point(113.058956,23.066387),
new BMap.Point(113.058959,23.065928),
new BMap.Point(113.058933,23.065508),
new BMap.Point(113.058259,23.065529),
new BMap.Point(113.058149,23.06553),
new BMap.Point(113.05814,23.066087),
new BMap.Point(113.058472,23.066132),
new BMap.Point(113.05851,23.066387),
new BMap.Point(113.058298,23.066411),
new BMap.Point(113.058149,23.066431),
new BMap.Point(113.058098,23.066505),
new BMap.Point(113.058093,23.06659),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH337);  
var  NH337info='罗村区域怡佳名苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 8 <br>覆盖户数: 208<br>入户方式:穿管、穿孔';
NH337.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH337info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH337.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH338=new BMap.Polygon([new BMap.Point(113.064247,23.067537),
new BMap.Point(113.064214,23.067569),
new BMap.Point(113.064169,23.068564),
new BMap.Point(113.064797,23.068605),
new BMap.Point(113.065473,23.068537),
new BMap.Point(113.065606,23.068159),
new BMap.Point(113.065428,23.067504),
new BMap.Point(113.064247,23.067537),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH338);  
var  NH338info='罗村区域俊雅名园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 39 <br>覆盖户数: 804<br>入户方式:穿孔';
NH338.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH338info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH338.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH339=new BMap.Polygon([new BMap.Point(113.065618,23.068712),
new BMap.Point(113.065603,23.069041),
new BMap.Point(113.065578,23.069742),
new BMap.Point(113.065855,23.069815),
new BMap.Point(113.066533,23.069741),
new BMap.Point(113.066584,23.0692),
new BMap.Point(113.066585,23.068996),
new BMap.Point(113.066536,23.068678),
new BMap.Point(113.066246,23.068664),
new BMap.Point(113.065756,23.068685),
new BMap.Point(113.065618,23.068712),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH339);  
var  NH339info='罗村区域湖景苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 16<br>覆盖户数: 310<br>入户方式:穿孔';
NH339.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH339info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH339.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH340=new BMap.Polygon([new BMap.Point(113.059962,23.067779),
new BMap.Point(113.05988,23.067776),
new BMap.Point(113.059883,23.06805),
new BMap.Point(113.059908,23.068933),
new BMap.Point(113.05989,23.069589),
new BMap.Point(113.059909,23.070095),
new BMap.Point(113.060451,23.070038),
new BMap.Point(113.060445,23.068338),
new BMap.Point(113.060412,23.067771),
new BMap.Point(113.059962,23.067779),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH340);  
var  NH340info='罗村区域南海罗村城区北湖社区<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 28 <br>覆盖户数: 500<br>入户方式:穿管、穿孔、原已入户';
NH340.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH340info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH340.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH341=new BMap.Polygon([new BMap.Point(113.058498,23.067669),
new BMap.Point(113.058276,23.067749),
new BMap.Point(113.058308,23.068119),
new BMap.Point(113.058327,23.069125),
new BMap.Point(113.058351,23.070071),
new BMap.Point(113.058484,23.070112),
new BMap.Point(113.059755,23.070131),
new BMap.Point(113.059762,23.069435),
new BMap.Point(113.059719,23.067618),
new BMap.Point(113.058498,23.067669),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH341);  
var  NH341info='罗村区域碧翠豪城<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 43<br>覆盖户数: 780<br>入户方式:穿管、穿孔、明线+线槽、原已入户、其他';
NH341.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH341info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH341.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH342=new BMap.Polygon([new BMap.Point(113.0585,23.072624),
new BMap.Point(113.058461,23.072716),
new BMap.Point(113.058479,23.072876),
new BMap.Point(113.058543,23.072942),
new BMap.Point(113.05934,23.072913),
new BMap.Point(113.059354,23.072631),
new BMap.Point(113.058526,23.072619),
new BMap.Point(113.0585,23.072624),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH342);  
var  NH342info='罗村区域时尚金都<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 6 <br>覆盖户数: 297<br>入户方式:穿孔、明线+线槽、原已入户';
NH342.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH342info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH342.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH343=new BMap.Polygon([new BMap.Point(113.053595,23.067824),
new BMap.Point(113.053614,23.068436),
new BMap.Point(113.054125,23.068569),
new BMap.Point(113.054896,23.068897),
new BMap.Point(113.055294,23.069094),
new BMap.Point(113.055432,23.06952),
new BMap.Point(113.05551,23.069953),
new BMap.Point(113.057789,23.070035),
new BMap.Point(113.057899,23.068831),
new BMap.Point(113.057076,23.068816),
new BMap.Point(113.057063,23.067667),
new BMap.Point(113.053595,23.067824),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH343);  
var  NH343info='罗村区域时代倾城<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 54<br>覆盖户数: 1899<br>入户方式:穿孔、原已入户';
NH343.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH343info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH343.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH344=new BMap.Polygon([new BMap.Point(113.061507,23.08471),
new BMap.Point(113.061534,23.084854),
new BMap.Point(113.061564,23.084836),
new BMap.Point(113.061701,23.084832),
new BMap.Point(113.061965,23.084806),
new BMap.Point(113.062099,23.084814),
new BMap.Point(113.062079,23.084893),
new BMap.Point(113.06206,23.08499),
new BMap.Point(113.062045,23.085086),
new BMap.Point(113.062182,23.085113),
new BMap.Point(113.062223,23.085015),
new BMap.Point(113.062223,23.085011),
new BMap.Point(113.062268,23.084813),
new BMap.Point(113.062268,23.084811),
new BMap.Point(113.062233,23.08468),
new BMap.Point(113.06211,23.084652),
new BMap.Point(113.061507,23.08471),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH344);  
var  NH344info='罗村区域天顺公寓<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 2 <br>覆盖户数: 408<br>入户方式:穿孔、原已入户';
NH344.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH344info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH344.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH345=new BMap.Polygon([new BMap.Point(113.053934,23.078909),
new BMap.Point(113.053872,23.079784),
new BMap.Point(113.054139,23.079798),
new BMap.Point(113.054169,23.078913),
new BMap.Point(113.053934,23.078909),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH345);  
var  NH345info='罗村区域长盈广场<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2 <br>覆盖户数: 600<br>入户方式:穿孔、原已入户';
NH345.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH345info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH345.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH346=new BMap.Polygon([new BMap.Point(113.054296,23.079216),
new BMap.Point(113.054249,23.080241),
new BMap.Point(113.054574,23.080251),
new BMap.Point(113.054581,23.079199),
new BMap.Point(113.054296,23.079216),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH346);  
var  NH346info='罗村区域长盈广场B栋<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1 <br>覆盖户数:198<br>入户方式:穿孔、原已入户';
NH346.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH346info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH346.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH347=new BMap.Polygon([new BMap.Point(113.05656,23.059809),
new BMap.Point(113.055998,23.060114),
new BMap.Point(113.056699,23.061025),
new BMap.Point(113.057116,23.060822),
new BMap.Point(113.05656,23.059809),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH347);  
var  NH347info='罗村区域长信花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:11<br>覆盖户数: 543<br>入户方式:穿孔';
NH347.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH347info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH347.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH348=new BMap.Polygon([new BMap.Point(113.060511,23.067572),
new BMap.Point(113.060527,23.070112),
new BMap.Point(113.061589,23.07011),
new BMap.Point(113.061532,23.067575),
new BMap.Point(113.061498,23.067521),
new BMap.Point(113.060511,23.067572),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH348);  
var  NH348info='罗村区域俊雅苑小区<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 22<br>覆盖户数:804<br>入户方式:穿管、穿孔、明线+线槽、原已入户';
NH348.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH348info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH348.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH349=new BMap.Polygon([new BMap.Point(113.038535,23.058265),
new BMap.Point(113.038479,23.058407),
new BMap.Point(113.039112,23.058472),
new BMap.Point(113.039553,23.058262),
new BMap.Point(113.040042,23.057722),
new BMap.Point(113.040335,23.057285),
new BMap.Point(113.040346,23.056612),
new BMap.Point(113.04016,23.056385),
new BMap.Point(113.039651,23.056228),
new BMap.Point(113.039372,23.056184),
new BMap.Point(113.039342,23.056469),
new BMap.Point(113.039455,23.056635),
new BMap.Point(113.039507,23.05686),
new BMap.Point(113.039468,23.05714),
new BMap.Point(113.039039,23.057799),
new BMap.Point(113.038535,23.058265),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH349);  
var  NH349info='罗村区域罗村长信银湾一及二期<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 18 <br>覆盖户数: 1283<br>入户方式:穿管、穿孔';
NH349.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH349info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH349.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH350=new BMap.Polygon([new BMap.Point(113.057154,23.067587),
new BMap.Point(113.057169,23.068701),
new BMap.Point(113.057987,23.068697),
new BMap.Point(113.057928,23.067547),
new BMap.Point(113.057154,23.067587),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH350);  
var  NH350info='罗村区域雅居豪庭<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 4<br>覆盖户数: 200<br>入户方式:';
NH350.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH350info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH350.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH351=new BMap.Polygon([new BMap.Point(113.061636,23.068266),
new BMap.Point(113.061709,23.070102),
new BMap.Point(113.063477,23.069984),
new BMap.Point(113.063347,23.068231),
new BMap.Point(113.061636,23.068266),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH351);  
var  NH351info='罗村区域豪景花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数:144<br>入户方式:穿管、穿孔';
NH351.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH351info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH351.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH352=new BMap.Polygon([new BMap.Point(113.027197,23.050878),
new BMap.Point(113.027076,23.051),
new BMap.Point(113.027079,23.051101),
new BMap.Point(113.027091,23.051207),
new BMap.Point(113.027259,23.051282),
new BMap.Point(113.027986,23.05147),
new BMap.Point(113.028087,23.051167),
new BMap.Point(113.027224,23.050886),
new BMap.Point(113.027201,23.050878),
new BMap.Point(113.027197,23.050878),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH352);  
var  NH352info='罗村区域务庄二十二号员工村<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数: 2 <br>覆盖户数: 175<br>入户方式:穿管、穿孔';
NH352.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH352info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH352.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH353=new BMap.Polygon([new BMap.Point(113.056996,23.062086),
new BMap.Point(113.056539,23.062189),
new BMap.Point(113.057134,23.062935),
new BMap.Point(113.058753,23.063471),
new BMap.Point(113.059448,23.062971),
new BMap.Point(113.058942,23.062507),
new BMap.Point(113.057762,23.062182),
new BMap.Point(113.056996,23.062086),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH353);  
var  NH353info='罗村区域罗村甘坑片区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:98<br>覆盖户数: 398<br>入户方式:穿管、穿孔';
NH353.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH353info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH353.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH354=new BMap.Polygon([new BMap.Point(113.054076,23.062546),
new BMap.Point(113.054377,23.063115),
new BMap.Point(113.056228,23.061916),
new BMap.Point(113.055061,23.06072),
new BMap.Point(113.05447,23.061673),
new BMap.Point(113.054322,23.061977),
new BMap.Point(113.054076,23.062546),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH354);  
var  NH354info='罗村区域外滩社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:53<br>覆盖户数:721<br>入户方式:穿孔、明线+线槽';
NH354.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH354info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH354.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH355=new BMap.Polygon([new BMap.Point(113.053127,23.084703),
new BMap.Point(113.053187,23.085124),
new BMap.Point(113.054061,23.08488),
new BMap.Point(113.053916,23.084536),
new BMap.Point(113.053127,23.084703),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH355);  
var  NH355info='罗村区域佛山鋐利电子有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1 <br>覆盖户数:206<br>入户方式:穿管、穿孔';
NH355.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH355info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH355.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH356=new BMap.Polygon([new BMap.Point(113.028665,23.049347),
new BMap.Point(113.028691,23.049366),
new BMap.Point(113.02907,23.049537),
new BMap.Point(113.029203,23.049274),
new BMap.Point(113.029181,23.049219),
new BMap.Point(113.028934,23.049119),
new BMap.Point(113.028864,23.049108),
new BMap.Point(113.028687,23.049279),
new BMap.Point(113.028665,23.049347),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH356);  
var  NH356info='罗村区域务庄综合楼员工村<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数: 3 <br>覆盖户数: 143<br>入户方式:穿孔';
NH356.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH356info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH356.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH357=new BMap.Polygon([new BMap.Point(113.029699,23.05008),
new BMap.Point(113.029467,23.050522),
new BMap.Point(113.029606,23.050604),
new BMap.Point(113.029753,23.050186),
new BMap.Point(113.029847,23.050019),
new BMap.Point(113.029765,23.049958),
new BMap.Point(113.029699,23.05008),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH357);  
var  NH357info='罗村区域华兴玻璃宿舍<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数: 1 <br>覆盖户数: 80<br>入户方式:穿管、穿孔';
NH357.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH357info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH357.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH358=new BMap.Polygon([new BMap.Point(113.022872,23.066839),
new BMap.Point(113.023122,23.066836),
new BMap.Point(113.023188,23.068265),
new BMap.Point(113.023172,23.068266),
new BMap.Point(113.023448,23.068319),
new BMap.Point(113.023337,23.066085),
new BMap.Point(113.022919,23.066144),
new BMap.Point(113.022872,23.066839),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH358);  
var  NH358info='罗村区域台日电梯厂区宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 228<br>入户方式:原已入户';
NH358.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH358info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH358.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH359=new BMap.Polygon([new BMap.Point(113.010685,23.041798),
new BMap.Point(113.010753,23.041825),
new BMap.Point(113.011063,23.04205),
new BMap.Point(113.011336,23.042145),
new BMap.Point(113.011652,23.042083),
new BMap.Point(113.011738,23.041984),
new BMap.Point(113.011472,23.041761),
new BMap.Point(113.011326,23.041657),
new BMap.Point(113.011005,23.041505),
new BMap.Point(113.010867,23.041469),
new BMap.Point(113.010797,23.041504),
new BMap.Point(113.010735,23.041591),
new BMap.Point(113.0107,23.041703),
new BMap.Point(113.010685,23.041798),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH359);  
var  NH359info='罗村区域罗村务庄二号员工村<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数: 10 <br>覆盖户数: 220<br>入户方式:穿管、穿孔';
NH359.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH359info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH359.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH360=new BMap.Polygon([new BMap.Point(113.029073,23.044415),
new BMap.Point(113.02904,23.044584),
new BMap.Point(113.029699,23.04473),
new BMap.Point(113.029784,23.044556),
new BMap.Point(113.029073,23.044415),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH360);  
var  NH360info='罗村区域南海罗村美东金属有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 128<br>入户方式:穿孔';
NH360.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH360info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH360.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH361=new BMap.Polygon([new BMap.Point(113.032038,23.050801),
new BMap.Point(113.031912,23.050996),
new BMap.Point(113.032154,23.051164),
new BMap.Point(113.032259,23.051063),
new BMap.Point(113.032317,23.05109),
new BMap.Point(113.032358,23.051009),
new BMap.Point(113.032038,23.050801),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH361);  
var  NH361info='罗村区域务庄十六号员工村<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2 <br>覆盖户数: 206<br>入户方式:穿孔、明线+线槽';
NH361.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH361info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH361.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH362=new BMap.Polygon([new BMap.Point(113.031586,23.051183),
new BMap.Point(113.031392,23.051603),
new BMap.Point(113.031643,23.051727),
new BMap.Point(113.031829,23.051309),
new BMap.Point(113.031586,23.051183),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH362);  
var  NH362info='罗村区域务庄五号员工村<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 150<br>入户方式:穿孔';
NH362.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH362info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH362.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH363=new BMap.Polygon([new BMap.Point(113.015537,23.052499),
new BMap.Point(113.015479,23.052976),
new BMap.Point(113.015843,23.053015),
new BMap.Point(113.015869,23.052762),
new BMap.Point(113.016073,23.052745),
new BMap.Point(113.016088,23.052572),
new BMap.Point(113.015537,23.052499),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH363);  
var  NH363info='罗村区域键铧玻璃公司旁出租屋<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数:98<br>入户方式:穿孔';
NH363.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH363info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH363.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH364=new BMap.Polygon([new BMap.Point(113.036992,23.069823),
new BMap.Point(113.037067,23.070374),
new BMap.Point(113.037834,23.070258),
new BMap.Point(113.037776,23.070135),
new BMap.Point(113.037235,23.070175),
new BMap.Point(113.037139,23.06981),
new BMap.Point(113.036992,23.069823),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH364);  
var  NH364info='罗村区域下柏手套厂<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 284<br>入户方式:穿孔';
NH364.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH364info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH364.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH365=new BMap.Polygon([new BMap.Point(113.036184,23.07274),
new BMap.Point(113.036346,23.073387),
new BMap.Point(113.037126,23.073305),
new BMap.Point(113.036973,23.07261),
new BMap.Point(113.036184,23.07274),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH365);  
var  NH365info='罗村区域佛山市树来五金制品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 120<br>入户方式:穿管、穿孔';
NH365.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH365info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH365.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH366=new BMap.Polygon([new BMap.Point(113.032104,23.063291),
new BMap.Point(113.031942,23.063588),
new BMap.Point(113.032107,23.063657),
new BMap.Point(113.032229,23.063334),
new BMap.Point(113.032104,23.063291),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH366);  
var  NH366info='罗村区域南海罗村邦诚针织有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 120<br>入户方式:穿管、穿孔';
NH366.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH366info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH366.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH367=new BMap.Polygon([new BMap.Point(113.033963,23.071109),
new BMap.Point(113.033994,23.071536),
new BMap.Point(113.034234,23.071509),
new BMap.Point(113.034176,23.071065),
new BMap.Point(113.033963,23.071109),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH367);  
var  NH367info='罗村区域佛山市南海区泰和洁具制品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 126<br>入户方式:穿孔、明线+线槽';
NH367.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH367info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH367.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH368=new BMap.Polygon([new BMap.Point(113.088361,23.081887),
new BMap.Point(113.088299,23.082278),
new BMap.Point(113.08841,23.082457),
new BMap.Point(113.088702,23.082509),
new BMap.Point(113.088854,23.082411),
new BMap.Point(113.088873,23.082045),
new BMap.Point(113.088896,23.081499),
new BMap.Point(113.088898,23.080776),
new BMap.Point(113.088907,23.080016),
new BMap.Point(113.088616,23.079928),
new BMap.Point(113.087839,23.079955),
new BMap.Point(113.087982,23.080163),
new BMap.Point(113.08808,23.080491),
new BMap.Point(113.087918,23.080673),
new BMap.Point(113.087775,23.080765),
new BMap.Point(113.08777,23.081081),
new BMap.Point(113.087933,23.081291),
new BMap.Point(113.087918,23.08144),
new BMap.Point(113.087853,23.081635),
new BMap.Point(113.087917,23.081792),
new BMap.Point(113.088154,23.081819),
new BMap.Point(113.088361,23.081887),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH368);  
var  NH368info='罗村区域七星工业区集团宿舍<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数: 30<br>覆盖户数: 200<br>入户方式:穿孔';
NH368.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH368info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH368.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH369=new BMap.Polygon([new BMap.Point(113.105638,23.076704),
new BMap.Point(113.105429,23.07742),
new BMap.Point(113.105971,23.077543),
new BMap.Point(113.106051,23.077307),
new BMap.Point(113.106257,23.07728),
new BMap.Point(113.106366,23.076744),
new BMap.Point(113.105638,23.076704),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH369);  
var  NH369info='罗村区域富景花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 11 <br>覆盖户数: 213<br>入户方式:穿孔';
NH369.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH369info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH369.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH370=new BMap.Polygon([new BMap.Point(113.106999,23.072887),
new BMap.Point(113.107164,23.075796),
new BMap.Point(113.107181,23.075796),
new BMap.Point(113.107773,23.075799),
new BMap.Point(113.107762,23.074731),
new BMap.Point(113.107806,23.074606),
new BMap.Point(113.107809,23.07419),
new BMap.Point(113.107852,23.073844),
new BMap.Point(113.107902,23.073655),
new BMap.Point(113.108645,23.073636),
new BMap.Point(113.108783,23.073198),
new BMap.Point(113.108772,23.072667),
new BMap.Point(113.108753,23.072309),
new BMap.Point(113.108025,23.072294),
new BMap.Point(113.10737,23.072348),
new BMap.Point(113.107049,23.072404),
new BMap.Point(113.106999,23.072887),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH370);  
var  NH370info='罗村区域富安花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 71 <br>覆盖户数:1055<br>入户方式:穿管、穿孔、原已入户';
NH370.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH370info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH370.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH371=new BMap.Polygon([new BMap.Point(113.107702,23.076336),
new BMap.Point(113.107734,23.076461),
new BMap.Point(113.108034,23.076467),
new BMap.Point(113.108485,23.076476),
new BMap.Point(113.108529,23.076403),
new BMap.Point(113.108494,23.075989),
new BMap.Point(113.108473,23.075962),
new BMap.Point(113.108296,23.075967),
new BMap.Point(113.107994,23.075982),
new BMap.Point(113.107786,23.075998),
new BMap.Point(113.107707,23.076011),
new BMap.Point(113.107702,23.076336),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH371);  
var  NH371info='罗村区域鸿安庭苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 9 <br>覆盖户数:216<br>入户方式:穿孔';
NH371.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH371info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH371.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH372=new BMap.Polygon([new BMap.Point(113.108512,23.074198),
new BMap.Point(113.108568,23.074227),
new BMap.Point(113.108917,23.074215),
new BMap.Point(113.108896,23.073821),
new BMap.Point(113.108498,23.07382),
new BMap.Point(113.108527,23.074082),
new BMap.Point(113.108512,23.074198),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH372);  
var  NH372info='罗村区域盛丰花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数:87<br>入户方式:穿孔';
NH372.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH372info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH372.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH373=new BMap.Polygon([new BMap.Point(113.109057,23.074609),
new BMap.Point(113.109082,23.074618),
new BMap.Point(113.109367,23.074588),
new BMap.Point(113.109459,23.074151),
new BMap.Point(113.109496,23.073889),
new BMap.Point(113.109412,23.073854),
new BMap.Point(113.109182,23.073841),
new BMap.Point(113.109087,23.073827),
new BMap.Point(113.109032,23.074106),
new BMap.Point(113.109035,23.074523),
new BMap.Point(113.109057,23.074609),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH373);  
var  NH373info='罗村区域恒富嘉庭<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 6<br>覆盖户数:165<br>入户方式:穿孔';
NH373.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH373info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH373.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH374=new BMap.Polygon([new BMap.Point(113.106095,23.077365),
new BMap.Point(113.105993,23.0776),
new BMap.Point(113.105956,23.077602),
new BMap.Point(113.105428,23.07754),
new BMap.Point(113.105293,23.078419),
new BMap.Point(113.105285,23.078898),
new BMap.Point(113.105424,23.078993),
new BMap.Point(113.105969,23.078837),
new BMap.Point(113.106174,23.078135),
new BMap.Point(113.106174,23.07811),
new BMap.Point(113.106288,23.077395),
new BMap.Point(113.106095,23.077365),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH374);  
var  NH374info='罗村区域同乐花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 10<br>覆盖户数: 1144<br>入户方式:穿管、穿孔';
NH374.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH374info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH374.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH375=new BMap.Polygon([new BMap.Point(113.052446,23.047905),
new BMap.Point(113.052222,23.048047),
new BMap.Point(113.052275,23.048225),
new BMap.Point(113.052557,23.048503),
new BMap.Point(113.052798,23.048708),
new BMap.Point(113.052877,23.048748),
new BMap.Point(113.053102,23.048452),
new BMap.Point(113.052446,23.047905),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH375);  
var  NH375info='罗村区域新光源产业基地D宿舍<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:高层<br>覆盖栋数: 1<br>覆盖户数:300<br>入户方式:穿管、穿孔';
NH375.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH375info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH375.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH376=new BMap.Polygon([new BMap.Point(113.038537,23.058738),
new BMap.Point(113.037908,23.059394),
new BMap.Point(113.040145,23.060544),
new BMap.Point(113.041953,23.058562),
new BMap.Point(113.040478,23.057838),
new BMap.Point(113.039298,23.058928),
new BMap.Point(113.038537,23.058738),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH376);  
var  NH376info='罗村区域长信银湾三期<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 13<br>覆盖户数: 1058<br>入户方式:穿孔、原已入户';
NH376.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH376info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH376.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH377=new BMap.Polygon([new BMap.Point(113.078257,23.068835),
new BMap.Point(113.078311,23.07018),
new BMap.Point(113.079143,23.07013),
new BMap.Point(113.078867,23.067976),
new BMap.Point(113.078632,23.065936),
new BMap.Point(113.078053,23.065974),
new BMap.Point(113.077579,23.066223),
new BMap.Point(113.077399,23.066338),
new BMap.Point(113.077303,23.068061),
new BMap.Point(113.076833,23.068336),
new BMap.Point(113.076739,23.069026),
new BMap.Point(113.078257,23.068835),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH377);  
var  NH377info='罗村区域华南装饰城<br>楼盘类型:商务楼宇<br>楼盘结构:低层<br>覆盖栋数:30<br>覆盖户数:1290<br>入户方式:穿管、穿孔';
NH377.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH377info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH377.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH378=new BMap.Polygon([new BMap.Point(113.084154,23.07182),
new BMap.Point(113.08596,23.079477),
new BMap.Point(113.085977,23.079469),
new BMap.Point(113.086316,23.079414),
new BMap.Point(113.086286,23.079055),
new BMap.Point(113.086102,23.078299),
new BMap.Point(113.086021,23.07735),
new BMap.Point(113.086661,23.077241),
new BMap.Point(113.08664,23.076163),
new BMap.Point(113.085987,23.073696),
new BMap.Point(113.08536,23.073755),
new BMap.Point(113.084938,23.071401),
new BMap.Point(113.084481,23.071435),
new BMap.Point(113.084154,23.07182),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH378);  
var  NH378info='罗村区域七星工业区集团宿舍2<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数: 70<br>覆盖户数:400<br>入户方式:穿孔';
NH378.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH378info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH378.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH379=new BMap.Polygon([new BMap.Point(113.074363,23.062449),
new BMap.Point(113.074304,23.062644),
new BMap.Point(113.075417,23.062791),
new BMap.Point(113.075501,23.062594),
new BMap.Point(113.074363,23.062449),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH379);  
var  NH379info='罗村区域雷达部队<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数:120<br>入户方式:原已入户';
NH379.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH379info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH379.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH380=new BMap.Polygon([new BMap.Point(113.073866,23.077366),
new BMap.Point(113.073774,23.078078),
new BMap.Point(113.075978,23.077088),
new BMap.Point(113.076002,23.076498),
new BMap.Point(113.076955,23.076247),
new BMap.Point(113.076887,23.074923),
new BMap.Point(113.076448,23.074663),
new BMap.Point(113.076146,23.073531),
new BMap.Point(113.075432,23.07336),
new BMap.Point(113.074313,23.073503),
new BMap.Point(113.073036,23.074223),
new BMap.Point(113.072731,23.076635),
new BMap.Point(113.073004,23.077194),
new BMap.Point(113.073866,23.077366),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH380);  
var  NH380info='罗村区域沙坑村委社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:560<br>覆盖户数:1381<br>入户方式:穿管、穿孔';
NH380.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH380info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH380.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH381=new BMap.Polygon([new BMap.Point(113.024704,23.068555),
new BMap.Point(113.024826,23.069163),
new BMap.Point(113.025779,23.069425),
new BMap.Point(113.025902,23.069997),
new BMap.Point(113.02588,23.070553),
new BMap.Point(113.026313,23.07127),
new BMap.Point(113.025958,23.071631),
new BMap.Point(113.026069,23.071819),
new BMap.Point(113.027329,23.071792),
new BMap.Point(113.028487,23.071304),
new BMap.Point(113.029267,23.071735),
new BMap.Point(113.029654,23.071645),
new BMap.Point(113.029525,23.070705),
new BMap.Point(113.027202,23.068329),
new BMap.Point(113.025679,23.068457),
new BMap.Point(113.024704,23.068555),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH381);  
var  NH381info='罗村区域下柏村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:753<br>覆盖户数: 1633<br>入户方式:';
NH381.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH381info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH381.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH382=new BMap.Polygon([new BMap.Point(113.021685,23.052675),
new BMap.Point(113.021259,23.053667),
new BMap.Point(113.021499,23.053761),
new BMap.Point(113.022125,23.052851),
new BMap.Point(113.021685,23.052675),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH382);  
var  NH382info='罗村区域大丰田路28号出租屋<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数: 90<br>入户方式:';
NH382.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH382info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH382.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH383=new BMap.Polygon([new BMap.Point(113.03105,23.050676),
new BMap.Point(113.030941,23.050925),
new BMap.Point(113.031543,23.051138),
new BMap.Point(113.031626,23.050908),
new BMap.Point(113.03105,23.050676),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH383);  
var  NH383info='罗村区域罗务路91号出租屋<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:183 <br>入户方式:';
NH383.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH383info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH383.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH384=new BMap.Polygon([new BMap.Point(113.046826,23.065918),
new BMap.Point(113.043338,23.069119),
new BMap.Point(113.042178,23.069159),
new BMap.Point(113.041344,23.06948),
new BMap.Point(113.040267,23.070309),
new BMap.Point(113.041176,23.071615),
new BMap.Point(113.047904,23.066928),
new BMap.Point(113.046826,23.065918),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH384);  
var  NH384info='罗村区域翠湖绿洲二期<br>楼盘类型:成熟社区<br>楼盘结构:高层<br>覆盖栋数:12<br>覆盖户数:1700<br>入户方式:';
NH384.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH384info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH384.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH385=new BMap.Polygon([new BMap.Point(113.053479,23.069627),
new BMap.Point(113.055182,23.0701),
new BMap.Point(113.055144,23.069558),
new BMap.Point(113.05491,23.069222),
new BMap.Point(113.053447,23.068709),
new BMap.Point(113.052714,23.068506),
new BMap.Point(113.052855,23.067881),
new BMap.Point(113.052347,23.06801),
new BMap.Point(113.051995,23.06883),
new BMap.Point(113.051079,23.069558),
new BMap.Point(113.052699,23.070444),
new BMap.Point(113.053479,23.069627),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH385);  
var  NH385info='罗村区域时代倾城四期<br>楼盘类型:成熟社区<br>楼盘结构:高层<br>覆盖栋数:14<br>覆盖户数:1255<br>入户方式:';
NH385.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH385info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH385.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH386=new BMap.Polygon([new BMap.Point(113.063868,23.070132),
new BMap.Point(113.061706,23.070267),
new BMap.Point(113.061666,23.071679),
new BMap.Point(113.063766,23.071676),
new BMap.Point(113.063868,23.070132),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH386);  
var  NH386info='罗村区域君湖天下花园<br>楼盘类型:成熟社区<br>楼盘结构:高层<br>覆盖栋数:10<br>覆盖户数:685<br>入户方式:';
NH386.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH386info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH386.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH387=new BMap.Polygon([new BMap.Point(113.107349,23.062661),
new BMap.Point(113.107425,23.063962),
new BMap.Point(113.109324,23.063956),
new BMap.Point(113.109121,23.061883),
new BMap.Point(113.107349,23.062661),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH387);  
var  NH387info='罗村区域乐陶苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:6<br>覆盖户数:144<br>入户方式:穿孔';
NH387.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH387info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH387.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH388=new BMap.Polygon([new BMap.Point(113.10529,23.063459),
new BMap.Point(113.106402,23.0628),
new BMap.Point(113.105621,23.060854),
new BMap.Point(113.104271,23.061427),
new BMap.Point(113.104638,23.062742),
new BMap.Point(113.10529,23.063459),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH388);  
var  NH388info='罗村区域南海罗村星辰花苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:4<br>覆盖户数:484<br>入户方式:穿孔';
NH388.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH388info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH388.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH389=new BMap.Polygon([new BMap.Point(113.107472,23.064884),
new BMap.Point(113.107437,23.066018),
new BMap.Point(113.10865,23.066003),
new BMap.Point(113.108617,23.064832),
new BMap.Point(113.107472,23.064884),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH389);  
var  NH389info='罗村区域嘉乐楼<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:4<br>覆盖户数:144<br>入户方式:穿孔、明线+线槽';
NH389.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH389info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH389.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH390=new BMap.Polygon([new BMap.Point(113.107436,23.064165),
new BMap.Point(113.10748,23.064741),
new BMap.Point(113.109324,23.064785),
new BMap.Point(113.109314,23.064188),
new BMap.Point(113.107436,23.064165),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH390);  
var  NH390info='罗村区域泰安楼<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:56<br>入户方式:穿孔';
NH390.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH390info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH390.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH391=new BMap.Polygon([new BMap.Point(113.018045,23.057701),
new BMap.Point(113.016737,23.057556),
new BMap.Point(113.016352,23.057058),
new BMap.Point(113.015093,23.057448),
new BMap.Point(113.015344,23.058488),
new BMap.Point(113.017904,23.058625),
new BMap.Point(113.018045,23.057701),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH391);  
var  NH391info='罗村区域南海罗村务庄1号员工村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:4<br>覆盖户数:164<br>入户方式:穿管、穿孔';
NH391.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH391info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH391.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH392=new BMap.Polygon([new BMap.Point(113.10876,23.065943),
new BMap.Point(113.109516,23.065954),
new BMap.Point(113.109417,23.064885),
new BMap.Point(113.108748,23.064913),
new BMap.Point(113.10876,23.065943),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH392);  
var  NH392info='罗村区域乐城花苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:10<br>覆盖户数:288<br>入户方式:穿孔、原已入户';
NH392.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH392info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH392.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH393=new BMap.Polygon([new BMap.Point(113.029361,23.049219),
new BMap.Point(113.028838,23.050214),
new BMap.Point(113.029379,23.050478),
new BMap.Point(113.029889,23.04944),
new BMap.Point(113.029361,23.049219),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH393);  
var  NH393info='罗村区域务庄十一号员工村<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:5<br>覆盖户数:331<br>入户方式:穿管、穿孔、原已入户';
NH393.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH393info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH393.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH394=new BMap.Polygon([new BMap.Point(113.024492,23.049942),
new BMap.Point(113.024761,23.050121),
new BMap.Point(113.025196,23.049861),
new BMap.Point(113.025323,23.049583),
new BMap.Point(113.024792,23.04956),
new BMap.Point(113.02462,23.049392),
new BMap.Point(113.024451,23.04957),
new BMap.Point(113.024318,23.049738),
new BMap.Point(113.024492,23.049942),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH394);  
var  NH394info='罗村区域华兴公司家属区<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:7<br>覆盖户数:222<br>入户方式:飞线';
NH394.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH394info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH394.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH395=new BMap.Polygon([new BMap.Point(113.015749,23.051114),
new BMap.Point(113.014659,23.05098),
new BMap.Point(113.014528,23.05132),
new BMap.Point(113.014046,23.051442),
new BMap.Point(113.013999,23.051906),
new BMap.Point(113.01563,23.052038),
new BMap.Point(113.015749,23.051114),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH395);  
var  NH395info='罗村区域务庄二十五号员工村<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:105<br>入户方式:飞线';
NH395.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH395info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH395.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH396=new BMap.Polygon([new BMap.Point(113.019183,23.058543),
new BMap.Point(113.018932,23.058512),
new BMap.Point(113.018947,23.059293),
new BMap.Point(113.019201,23.059279),
new BMap.Point(113.019183,23.058543),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH396);  
var  NH396info='罗村区域超速化工有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:88<br>入户方式:飞线';
NH396.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH396info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH396.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH397=new BMap.Polygon([new BMap.Point(113.052752,23.047522),
new BMap.Point(113.053248,23.048068),
new BMap.Point(113.053839,23.047404),
new BMap.Point(113.053374,23.046997),
new BMap.Point(113.052752,23.047522),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH397);  
var  NH397info='罗村区域新光源产业基地E2<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数:459<br>入户方式:飞线';
NH397.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH397info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH397.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH398=new BMap.Polygon([new BMap.Point(112.991243,23.154279),
new BMap.Point(112.991228,23.154791),
new BMap.Point(112.991428,23.154797),
new BMap.Point(112.991424,23.154274),
new BMap.Point(112.991268,23.154279),
new BMap.Point(112.991246,23.154279),
new BMap.Point(112.991243,23.154279),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH398);  
var  NH398info='狮山区域顺兴针织起毛定型厂宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:250<br>入户方式:穿孔';
NH398.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH398info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH398.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH399=new BMap.Polygon([new BMap.Point(112.987845,23.148316),
new BMap.Point(112.98813,23.149783),
new BMap.Point(112.98964,23.149878),
new BMap.Point(112.989369,23.148336),
new BMap.Point(112.988284,23.148249),
new BMap.Point(112.987845,23.148316),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH399);  
var  NH399info='狮山区域新达高梵实业有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:4<br>覆盖户数:562<br>入户方式:明线入户';
NH399.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH399info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH399.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH400=new BMap.Polygon([new BMap.Point(112.99767,23.162962),
new BMap.Point(112.997824,23.163857),
new BMap.Point(112.997856,23.163856),
new BMap.Point(112.999167,23.163814),
new BMap.Point(112.998729,23.163218),
new BMap.Point(112.997851,23.162918),
new BMap.Point(112.99767,23.162962),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH400);  
var  NH400info='狮山区域南海狮山王氏车灯制造公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:214<br>入户方式:明线入户';
NH400.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH400info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH400.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH401=new BMap.Polygon([new BMap.Point(112.99381,23.196918),
new BMap.Point(112.993995,23.195673),
new BMap.Point(112.99402,23.194077),
new BMap.Point(112.993422,23.194293),
new BMap.Point(112.993364,23.194292),
new BMap.Point(112.993174,23.194884),
new BMap.Point(112.992518,23.195015),
new BMap.Point(112.992476,23.195016),
new BMap.Point(112.992116,23.195067),
new BMap.Point(112.991513,23.194872),
new BMap.Point(112.991489,23.194873),
new BMap.Point(112.990842,23.195149),
new BMap.Point(112.990485,23.195916),
new BMap.Point(112.992469,23.196613),
new BMap.Point(112.99381,23.196918),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH401);  
var  NH401info='狮山区域南坑村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:110<br>覆盖户数:700<br>入户方式:穿孔';
NH401.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH401info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH401.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH402=new BMap.Polygon([new BMap.Point(112.992639,23.170587),
new BMap.Point(112.992521,23.170807),
new BMap.Point(112.992517,23.170829),
new BMap.Point(112.992522,23.170847),
new BMap.Point(112.992536,23.170869),
new BMap.Point(112.992782,23.171236),
new BMap.Point(112.993214,23.171192),
new BMap.Point(112.993241,23.170781),
new BMap.Point(112.993241,23.17075),
new BMap.Point(112.993089,23.170552),
new BMap.Point(112.992639,23.170587),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH402);  
var  NH402info='狮山区域捷成工机械有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:562<br>入户方式:明线入户';
NH402.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH402info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH402.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH403=new BMap.Polygon([new BMap.Point(112.991675,23.178403),
new BMap.Point(112.992183,23.178452),
new BMap.Point(112.992131,23.178396),
new BMap.Point(112.99231,23.177932),
new BMap.Point(112.9923,23.177903),
new BMap.Point(112.992024,23.177614),
new BMap.Point(112.99167,23.177711),
new BMap.Point(112.991675,23.178403),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH403);  
var  NH403info='狮山区域珠江减速机有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:6<br>覆盖户数:601<br>入户方式:明线入户';
NH403.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH403info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH403.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH404=new BMap.Polygon([new BMap.Point(112.98962,23.178691),
new BMap.Point(112.988292,23.179847),
new BMap.Point(112.989857,23.180358),
new BMap.Point(112.991191,23.180214),
new BMap.Point(112.992111,23.179886),
new BMap.Point(112.991863,23.179441),
new BMap.Point(112.990372,23.178883),
new BMap.Point(112.98962,23.178691),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH404);  
var  NH404info='狮山区域狮北新村<br>楼盘类型:自然村（农村）<br>楼盘结构:低层<br>覆盖栋数: 1500<br>覆盖户数:100<br>入户方式:FTTH';
NH404.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH404info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH404.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH405=new BMap.Polygon([new BMap.Point(113.011371,23.1525),
new BMap.Point(113.011284,23.152709),
new BMap.Point(113.015362,23.153085),
new BMap.Point(113.015357,23.152789),
new BMap.Point(113.011371,23.1525),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH405);  
var  NH405info='狮山区域明智兴实业有限公司集团宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:552<br>入户方式:穿孔';
NH405.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH405info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH405.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH406=new BMap.Polygon([new BMap.Point(113.038236,23.126817),
new BMap.Point(113.039391,23.126493),
new BMap.Point(113.039763,23.126169),
new BMap.Point(113.039618,23.125163),
new BMap.Point(113.039143,23.124658),
new BMap.Point(113.037956,23.124804),
new BMap.Point(113.038236,23.126817),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH406);  
var  NH406info='狮山区域狮山旭板玻璃有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:120<br>入户方式:明线入户';
NH406.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH406info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH406.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH407=new BMap.Polygon([new BMap.Point(113.037949,23.123359),
new BMap.Point(113.037669,23.124604),
new BMap.Point(113.038438,23.124497),
new BMap.Point(113.039628,23.124415),
new BMap.Point(113.039524,23.124237),
new BMap.Point(113.039272,23.124084),
new BMap.Point(113.039378,23.123676),
new BMap.Point(113.039378,23.123635),
new BMap.Point(113.039259,23.123319),
new BMap.Point(113.039244,23.123278),
new BMap.Point(113.037949,23.123359),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH407);  
var  NH407info='狮山区域宝捷精密机械有限公司宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:120<br>入户方式:明线入户';
NH407.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH407info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH407.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH408=new BMap.Polygon([new BMap.Point(113.032879,23.111526),
new BMap.Point(113.032842,23.111788),
new BMap.Point(113.033352,23.111701),
new BMap.Point(113.033317,23.111478),
new BMap.Point(113.032879,23.111526),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH408);  
var  NH408info='狮山区域联塑万嘉新卫材有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:85<br>入户方式:';
NH408.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH408info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH408.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH409=new BMap.Polygon([new BMap.Point(113.024365,23.127371),
new BMap.Point(113.022604,23.129656),
new BMap.Point(113.024425,23.131473),
new BMap.Point(113.027008,23.131358),
new BMap.Point(113.027883,23.129162),
new BMap.Point(113.02677,23.127363),
new BMap.Point(113.024365,23.127371),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH409);  
var  NH409info='狮山区域狮山穆院<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:200<br>覆盖户数:850<br>入户方式:明线入户';
NH409.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH409info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH409.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH410=new BMap.Polygon([new BMap.Point(113.000568,23.111686),
new BMap.Point(113.000223,23.113099),
new BMap.Point(113.00127,23.113091),
new BMap.Point(113.001278,23.113085),
new BMap.Point(113.001772,23.11277),
new BMap.Point(113.00178,23.112749),
new BMap.Point(113.00178,23.112719),
new BMap.Point(113.001823,23.112205),
new BMap.Point(113.001823,23.112168),
new BMap.Point(113.00184,23.111844),
new BMap.Point(113.00184,23.111807),
new BMap.Point(113.00184,23.111793),
new BMap.Point(113.001432,23.111668),
new BMap.Point(113.001407,23.111667),
new BMap.Point(113.000888,23.111661),
new BMap.Point(113.000856,23.111661),
new BMap.Point(113.00084,23.11166),
new BMap.Point(113.000568,23.111686),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH410);  
var  NH410info='狮山区域实达科技有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:522<br>入户方式:明线入户';
NH410.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH410info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH410.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH411=new BMap.Polygon([new BMap.Point(113.011604,23.082812),
new BMap.Point(113.009642,23.08552),
new BMap.Point(113.011527,23.087006),
new BMap.Point(113.012798,23.086962),
new BMap.Point(113.01285,23.086914),
new BMap.Point(113.013417,23.08542),
new BMap.Point(113.013626,23.08426),
new BMap.Point(113.013159,23.082844),
new BMap.Point(113.011604,23.082812),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH411);  
var  NH411info='狮山区域中恒海晖城<br>楼盘类型:封闭式楼盘,开放式楼盘（旧）<br>楼盘结构:低层<br>覆盖栋数: 40<br>覆盖户数:4000<br>入户方式:原有暗管入户';
NH411.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH411info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH411.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH412=new BMap.Polygon([new BMap.Point(112.991703,23.098554),
new BMap.Point(112.990301,23.100236),
new BMap.Point(112.991736,23.100793),
new BMap.Point(112.992851,23.100197),
new BMap.Point(112.993059,23.099306),
new BMap.Point(112.992618,23.098605),
new BMap.Point(112.991703,23.098554),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH412);  
var  NH412info='狮山区域嘉庆花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 12<br>覆盖户数:150<br>入户方式:';
NH412.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH412info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH412.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH413=new BMap.Polygon([new BMap.Point(112.993413,23.092908),
new BMap.Point(112.993128,23.093677),
new BMap.Point(112.993921,23.09436),
new BMap.Point(112.994719,23.094037),
new BMap.Point(112.994731,23.094002),
new BMap.Point(112.99537,23.092757),
new BMap.Point(112.99537,23.092746),
new BMap.Point(112.994969,23.092187),
new BMap.Point(112.994944,23.092164),
new BMap.Point(112.994315,23.092063),
new BMap.Point(112.993413,23.092908),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH413);  
var  NH413info='狮山区域上林苑一期<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 20<br>覆盖户数: 1050<br>入户方式:';
NH413.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH413info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH413.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH414=new BMap.Polygon([new BMap.Point(113.00313,23.110839),
new BMap.Point(113.003057,23.111123),
new BMap.Point(113.003293,23.111316),
new BMap.Point(113.003638,23.111341),
new BMap.Point(113.003878,23.111188),
new BMap.Point(113.003888,23.111178),
new BMap.Point(113.003753,23.110848),
new BMap.Point(113.003566,23.110813),
new BMap.Point(113.003548,23.110814),
new BMap.Point(113.003546,23.110815),
new BMap.Point(113.00313,23.110839),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH414);  
var  NH414info='狮山区域加大实业有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:100<br>入户方式:明线入户';
NH414.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH414info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH414.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH415=new BMap.Polygon([new BMap.Point(112.993345,23.09045),
new BMap.Point(112.990297,23.092423),
new BMap.Point(112.991222,23.092843),
new BMap.Point(112.991272,23.092821),
new BMap.Point(112.992396,23.092371),
new BMap.Point(112.992446,23.092325),
new BMap.Point(112.99372,23.091462),
new BMap.Point(112.993819,23.091349),
new BMap.Point(112.994818,23.090601),
new BMap.Point(112.994893,23.090533),
new BMap.Point(112.995389,23.0899),
new BMap.Point(112.995188,23.089603),
new BMap.Point(112.993345,23.09045),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH415);  
var  NH415info='狮山区域西堤国际花园<br>楼盘类型:集团（宿舍）/公寓楼<br>楼盘结构:低层<br>覆盖栋数: 30<br>覆盖户数:1500<br>入户方式:FTTH';
NH415.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH415info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH415.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH416=new BMap.Polygon([new BMap.Point(112.988429,23.099877),
new BMap.Point(112.988008,23.10112),
new BMap.Point(112.988615,23.101383),
new BMap.Point(112.989219,23.101362),
new BMap.Point(112.989626,23.100768),
new BMap.Point(112.98963,23.10076),
new BMap.Point(112.989647,23.100742),
new BMap.Point(112.989782,23.100337),
new BMap.Point(112.989075,23.100053),
new BMap.Point(112.989069,23.100045),
new BMap.Point(112.989055,23.100033),
new BMap.Point(112.988514,23.099881),
new BMap.Point(112.988429,23.099877),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH416);  
var  NH416info='狮山区域小塘尚东豪庭<br>楼盘类型:中型小区<br>楼盘结构:低层<br>覆盖栋数:7<br>覆盖户数:250<br>入户方式:明线入户';
NH416.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH416info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH416.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH417=new BMap.Polygon([new BMap.Point(112.980819,23.10444),
new BMap.Point(112.98081,23.105026),
new BMap.Point(112.981726,23.105093),
new BMap.Point(112.982008,23.104697),
new BMap.Point(112.982007,23.104676),
new BMap.Point(112.981985,23.104319),
new BMap.Point(112.981528,23.104224),
new BMap.Point(112.980819,23.10444),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH417);  
var  NH417info='狮山区域南海狮山恒骏服饰有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:180<br>入户方式:明线入户';
NH417.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH417info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH417.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH418=new BMap.Polygon([new BMap.Point(112.979577,23.106092),
new BMap.Point(112.979667,23.106415),
new BMap.Point(112.980177,23.10625),
new BMap.Point(112.980071,23.105969),
new BMap.Point(112.979577,23.106092),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH418);  
var  NH418info='狮山区域摩德娜有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:438<br>入户方式:明线入户';
NH418.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH418info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH418.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH419=new BMap.Polygon([new BMap.Point(112.982885,23.097557),
new BMap.Point(112.982816,23.097837),
new BMap.Point(112.982872,23.097876),
new BMap.Point(112.986556,23.101262),
new BMap.Point(112.987054,23.101163),
new BMap.Point(112.987429,23.099884),
new BMap.Point(112.987428,23.099808),
new BMap.Point(112.987768,23.097945),
new BMap.Point(112.988363,23.097324),
new BMap.Point(112.988614,23.095997),
new BMap.Point(112.988614,23.095972),
new BMap.Point(112.988015,23.09495),
new BMap.Point(112.987762,23.094248),
new BMap.Point(112.982885,23.097557),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH419);  
var  NH419info='狮山区域小塘塘中社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:200<br>覆盖户数:4000<br>入户方式:FTTH';
NH419.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH419info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH419.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH420=new BMap.Polygon([new BMap.Point(112.968638,23.108783),
new BMap.Point(112.968413,23.109664),
new BMap.Point(112.969433,23.11006),
new BMap.Point(112.970206,23.109143),
new BMap.Point(112.969575,23.1086),
new BMap.Point(112.968638,23.108783),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH420);  
var  NH420info='狮山区域广东时利和汽车实业集团有限公司员工宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:374<br>入户方式:明线入户';
NH420.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH420info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH420.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH421=new BMap.Polygon([new BMap.Point(112.977738,23.111462),
new BMap.Point(112.977821,23.111786),
new BMap.Point(112.978068,23.11169),
new BMap.Point(112.978044,23.111543),
new BMap.Point(112.978456,23.111441),
new BMap.Point(112.978441,23.111256),
new BMap.Point(112.977738,23.111462),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH421);  
var  NH421info='狮山区域宇诚装饰材料有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:196<br>入户方式:穿孔';
NH421.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH421info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH421.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH422=new BMap.Polygon([new BMap.Point(112.969851,23.142176),
new BMap.Point(112.969996,23.142736),
new BMap.Point(112.971566,23.142132),
new BMap.Point(112.971872,23.141896),
new BMap.Point(112.971872,23.141872),
new BMap.Point(112.971802,23.141591),
new BMap.Point(112.970705,23.141989),
new BMap.Point(112.969851,23.142176),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH422);  
var  NH422info='狮山区域阳光嘉园<br>楼盘类型:成熟小区<br>楼盘结构:中层<br>覆盖栋数:5<br>覆盖户数:135<br>入户方式:原有暗管入户';
NH422.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH422info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH422.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH423=new BMap.Polygon([new BMap.Point(113.013029,23.134923),
new BMap.Point(113.01624,23.134391),
new BMap.Point(113.016269,23.133542),
new BMap.Point(113.016243,23.133448),
new BMap.Point(113.015934,23.131765),
new BMap.Point(113.0154,23.131729),
new BMap.Point(113.013504,23.132119),
new BMap.Point(113.012261,23.13212),
new BMap.Point(113.012265,23.132207),
new BMap.Point(113.013029,23.134923),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH423);  
var  NH423info='狮山区域水晶湾<br>楼盘类型:成熟小区<br>楼盘结构:中层<br>覆盖栋数:8<br>覆盖户数:602<br>入户方式:原有暗管入户';
NH423.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH423info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH423.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH424=new BMap.Polygon([new BMap.Point(113.009619,23.131194),
new BMap.Point(113.010081,23.132953),
new BMap.Point(113.010094,23.133136),
new BMap.Point(113.010246,23.133225),
new BMap.Point(113.011678,23.13309),
new BMap.Point(113.011265,23.131059),
new BMap.Point(113.009619,23.131194),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH424);  
var  NH424info='狮山区域凤凰庭<br>楼盘类型:成熟小区<br>楼盘结构:中层<br>覆盖栋数:12<br>覆盖户数:1257<br>入户方式:原有暗管入户';
NH424.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH424info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH424.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH425=new BMap.Polygon([new BMap.Point(113.007589,23.131406),
new BMap.Point(113.007687,23.132171),
new BMap.Point(113.007698,23.132181),
new BMap.Point(113.008019,23.132392),
new BMap.Point(113.008052,23.132387),
new BMap.Point(113.00892,23.132307),
new BMap.Point(113.009428,23.132224),
new BMap.Point(113.009439,23.132204),
new BMap.Point(113.009473,23.132184),
new BMap.Point(113.009629,23.131867),
new BMap.Point(113.009629,23.131841),
new BMap.Point(113.009629,23.131825),
new BMap.Point(113.009361,23.13109),
new BMap.Point(113.008431,23.131127),
new BMap.Point(113.007589,23.131406),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH425);  
var  NH425info='狮山区域俊博苑<br>楼盘类型:成熟小区<br>楼盘结构:中层<br>覆盖栋数:10<br>覆盖户数:568<br>入户方式:原有暗管入户';
NH425.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH425info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH425.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH426=new BMap.Polygon([new BMap.Point(113.011837,23.133569),
new BMap.Point(113.012005,23.134145),
new BMap.Point(113.01187,23.134495),
new BMap.Point(113.012088,23.134816),
new BMap.Point(113.012104,23.134817),
new BMap.Point(113.012466,23.134763),
new BMap.Point(113.012588,23.134611),
new BMap.Point(113.012588,23.134596),
new BMap.Point(113.012588,23.134592),
new BMap.Point(113.012571,23.134188),
new BMap.Point(113.012563,23.13417),
new BMap.Point(113.012563,23.134166),
new BMap.Point(113.012342,23.133727),
new BMap.Point(113.012221,23.133434),
new BMap.Point(113.011837,23.133569),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH426);  
var  NH426info='狮山区域朗晴居<br>楼盘类型:成熟小区<br>楼盘结构:中层<br>覆盖栋数:12<br>覆盖户数:298<br>入户方式:原有暗管入户';
NH426.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH426info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH426.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH427=new BMap.Polygon([new BMap.Point(113.009699,23.134628),
new BMap.Point(113.009726,23.134689),
new BMap.Point(113.009748,23.134706),
new BMap.Point(113.009768,23.13472),
new BMap.Point(113.010254,23.135411),
new BMap.Point(113.010538,23.135278),
new BMap.Point(113.009997,23.1347),
new BMap.Point(113.009823,23.134577),
new BMap.Point(113.009699,23.134628),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH427);  
var  NH427info='狮山区域宏佳铝业宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:95<br>入户方式:明线入户';
NH427.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH427info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH427.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH428=new BMap.Polygon([new BMap.Point(113.005572,23.131424),
new BMap.Point(113.005441,23.132139),
new BMap.Point(113.006477,23.132284),
new BMap.Point(113.007212,23.132182),
new BMap.Point(113.007189,23.1317),
new BMap.Point(113.007187,23.131675),
new BMap.Point(113.007111,23.13136),
new BMap.Point(113.00606,23.131382),
new BMap.Point(113.005572,23.131424),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH428);  
var  NH428info='狮山区域奥米茄花园<br>楼盘类型:成熟小区<br>楼盘结构:中层<br>覆盖栋数:2<br>覆盖户数:408<br>入户方式:原有暗管入户';
NH428.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH428info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH428.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH429=new BMap.Polygon([new BMap.Point(113.006947,23.101396),
new BMap.Point(113.007385,23.101492),
new BMap.Point(113.007594,23.101054),
new BMap.Point(113.007139,23.100907),
new BMap.Point(113.006947,23.101396),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH429);  
var  NH429info='狮山区域佛山市小灵通电器有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:91<br>入户方式:';
NH429.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH429info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH429.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH430=new BMap.Polygon([new BMap.Point(112.993116,23.215336),
new BMap.Point(112.993103,23.216082),
new BMap.Point(112.999059,23.216005),
new BMap.Point(112.99911,23.214724),
new BMap.Point(112.993116,23.215336),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH430);  
var  NH430info='狮山区域海念沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:120<br>覆盖户数:393<br>入户方式:';
NH430.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH430info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH430.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH431=new BMap.Polygon([new BMap.Point(113.025433,23.213158),
new BMap.Point(113.024356,23.213158),
new BMap.Point(113.024374,23.215237),
new BMap.Point(113.025457,23.215062),
new BMap.Point(113.025433,23.213158),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH431);  
var  NH431info='狮山区域佛山五合机械设备有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:93<br>入户方式:';
NH431.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH431info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH431.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH432=new BMap.Polygon([new BMap.Point(112.995501,23.092294),
new BMap.Point(112.997326,23.091303),
new BMap.Point(112.996402,23.09035),
new BMap.Point(112.994786,23.091403),
new BMap.Point(112.995501,23.092294),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH432);  
var  NH432info='狮山区域上林苑二期<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数: 14<br>覆盖户数: 1338<br>入户方式:';
NH432.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH432info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH432.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH433=new BMap.Polygon([new BMap.Point(113.019564,23.106418),
new BMap.Point(113.018886,23.10652),
new BMap.Point(113.019116,23.107119),
new BMap.Point(113.019628,23.107004),
new BMap.Point(113.019564,23.106418),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH433);  
var  NH433info='狮山区域佛山市和阳精密金属制品有限公司员工宿舍楼<br>楼盘类型:集体宿舍<br>楼盘结构:高层<br>覆盖栋数: 1<br>覆盖户数: 150<br>入户方式:';
NH433.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH433info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH433.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH434=new BMap.Polygon([new BMap.Point(113.014929,23.101413),
new BMap.Point(113.014086,23.101535),
new BMap.Point(113.01412,23.101927),
new BMap.Point(113.015082,23.101553),
new BMap.Point(113.014929,23.101413),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH434);  
var  NH434info='狮山区域黄焰金工业大楼<br>楼盘类型:集体宿舍<br>楼盘结构:高层<br>覆盖栋数: 1<br>覆盖户数: 40<br>入户方式:';
NH434.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH434info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH434.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH435=new BMap.Polygon([new BMap.Point(112.999131,23.216832),
new BMap.Point(112.9951,23.216612),
new BMap.Point(112.994863,23.217556),
new BMap.Point(112.998153,23.217849),
new BMap.Point(112.999131,23.216832),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH435);  
var  NH435info='狮山区域文聪沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:330<br>覆盖户数:1150<br>入户方式:';
NH435.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH435info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH435.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH436=new BMap.Polygon([new BMap.Point(112.999329,23.216872),
new BMap.Point(112.998261,23.217882),
new BMap.Point(112.999605,23.218393),
new BMap.Point(113.001059,23.218316),
new BMap.Point(112.999329,23.216872),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH436);  
var  NH436info='狮山区域文智沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:330<br>覆盖户数:870<br>入户方式:';
NH436.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH436info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH436.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH437=new BMap.Polygon([new BMap.Point(112.97259,23.185686),
new BMap.Point(112.97254,23.182714),
new BMap.Point(112.970961,23.183799),
new BMap.Point(112.97151,23.185977),
new BMap.Point(112.97259,23.185686),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH437);  
var  NH437info='狮山区域华东新村出租屋员工宿舍3<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:20<br>覆盖户数:606<br>入户方式:';
NH437.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH437info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH437.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH438=new BMap.Polygon([new BMap.Point(113.031046,23.155163),
new BMap.Point(113.031227,23.15289),
new BMap.Point(113.031017,23.152626),
new BMap.Point(113.030324,23.152668),
new BMap.Point(113.029872,23.153052),
new BMap.Point(113.029852,23.154926),
new BMap.Point(113.031046,23.155163),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH438);  
var  NH438info='狮山区域佛山市南海慧泉投资有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:54<br>入户方式:';
NH438.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH438info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH438.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH439=new BMap.Polygon([new BMap.Point(112.94478,22.931874),
new BMap.Point(112.946105,22.932783),
new BMap.Point(112.946479,22.932381),
new BMap.Point(112.944369,22.92926),
new BMap.Point(112.943705,22.929488),
new BMap.Point(112.943616,22.93016),
new BMap.Point(112.943702,22.930569),
new BMap.Point(112.944293,22.931348),
new BMap.Point(112.94478,22.931874),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH439);  
var  NH439info='狮山区域佛山美乐宝玩具有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:中层<br>覆盖栋数: 1<br>覆盖户数: 144<br>入户方式:';
NH439.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH439info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH439.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH440=new BMap.Polygon([new BMap.Point(113.024767,23.115179),
new BMap.Point(113.026792,23.119195),
new BMap.Point(113.028484,23.11958),
new BMap.Point(113.02965,23.117727),
new BMap.Point(113.030278,23.117412),
new BMap.Point(113.030244,23.114406),
new BMap.Point(113.028771,23.113284),
new BMap.Point(113.029472,23.111869),
new BMap.Point(113.029155,23.109868),
new BMap.Point(113.027893,23.109472),
new BMap.Point(113.026855,23.108167),
new BMap.Point(113.023615,23.108237),
new BMap.Point(113.024005,23.112177),
new BMap.Point(113.024767,23.115179),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH440);  
var  NH440info='狮山区域佛山市南海区狮山北区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 300<br>覆盖户数:900<br>入户方式:穿孔';
NH440.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH440info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH440.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH441=new BMap.Polygon([new BMap.Point(113.173224,23.157432),
new BMap.Point(113.172512,23.157392),
new BMap.Point(113.172216,23.158186),
new BMap.Point(113.172113,23.158594),
new BMap.Point(113.172551,23.159156),
new BMap.Point(113.172999,23.159142),
new BMap.Point(113.173594,23.158704),
new BMap.Point(113.174196,23.158416),
new BMap.Point(113.174394,23.157783),
new BMap.Point(113.174837,23.157175),
new BMap.Point(113.175143,23.156462),
new BMap.Point(113.175196,23.156116),
new BMap.Point(113.175403,23.155772),
new BMap.Point(113.175415,23.155177),
new BMap.Point(113.175246,23.154885),
new BMap.Point(113.174676,23.154988),
new BMap.Point(113.174569,23.155865),
new BMap.Point(113.174244,23.156177),
new BMap.Point(113.174035,23.156554),
new BMap.Point(113.173945,23.156805),
new BMap.Point(113.173888,23.157037),
new BMap.Point(113.173652,23.157296),
new BMap.Point(113.173224,23.157432),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH441);  
var  NH441info='狮山区域上沙村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 120<br>覆盖户数:600<br>入户方式:飞线';
NH441.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH441info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH441.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH442=new BMap.Polygon([new BMap.Point(112.991274,23.15719),
new BMap.Point(112.991139,23.158538),
new BMap.Point(112.99578,23.158369),
new BMap.Point(112.996041,23.156287),
new BMap.Point(112.991274,23.15719),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH442);  
var  NH442info='狮山区域南海狮山卓尔文仪家具有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:240<br>入户方式:穿孔';
NH442.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH442info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH442.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH443=new BMap.Polygon([new BMap.Point(112.993708,23.178963),
new BMap.Point(112.995785,23.178136),
new BMap.Point(112.995643,23.177209),
new BMap.Point(112.99563,23.17722),
new BMap.Point(112.993184,23.177351),
new BMap.Point(112.993274,23.178534),
new BMap.Point(112.993708,23.178963),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH443);  
var  NH443info='狮山区域佛山市溢钜鼎丰珠宝有限公司员工宿舍楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数:462<br>入户方式:穿孔';
NH443.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH443info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH443.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH444=new BMap.Polygon([new BMap.Point(113.083058,23.161186),
new BMap.Point(113.083195,23.161305),
new BMap.Point(113.083596,23.160827),
new BMap.Point(113.083393,23.160714),
new BMap.Point(113.083058,23.161186),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH444);  
var  NH444info='松岗官窑区域诚而惠五金制品公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1 <br>覆盖户数:150<br>入户方式:穿孔';
NH444.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH444info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH444.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH445=new BMap.Polygon([new BMap.Point(113.093505,23.17061),
new BMap.Point(113.093774,23.170876),
new BMap.Point(113.09419,23.170526),
new BMap.Point(113.093822,23.170279),
new BMap.Point(113.093505,23.17061),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH445);  
var  NH445info='松岗官窑区域自生电力器材股份有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2 <br>覆盖户数:250<br>入户方式:穿孔、明线+线槽';
NH445.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH445info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH445.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH446=new BMap.Polygon([new BMap.Point(113.107352,23.158281),
new BMap.Point(113.107291,23.159451),
new BMap.Point(113.108005,23.158631),
new BMap.Point(113.109482,23.159633),
new BMap.Point(113.109779,23.157266),
new BMap.Point(113.109219,23.156372),
new BMap.Point(113.110116,23.155462),
new BMap.Point(113.108426,23.154511),
new BMap.Point(113.108828,23.153962),
new BMap.Point(113.107447,23.153128),
new BMap.Point(113.106427,23.154699),
new BMap.Point(113.106237,23.156435),
new BMap.Point(113.106892,23.157823),
new BMap.Point(113.107352,23.158281),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH446);  
var  NH446info='松岗官窑区域联表社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:820 <br>覆盖户数:3280<br>入户方式:穿孔';
NH446.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH446info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH446.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH447=new BMap.Polygon([new BMap.Point(113.094619,23.162502),
new BMap.Point(113.097829,23.160357),
new BMap.Point(113.099533,23.160444),
new BMap.Point(113.099968,23.158315),
new BMap.Point(113.099571,23.156941),
new BMap.Point(113.097459,23.157637),
new BMap.Point(113.096573,23.157956),
new BMap.Point(113.096218,23.1575),
new BMap.Point(113.096044,23.15598),
new BMap.Point(113.095013,23.156259),
new BMap.Point(113.092201,23.156758),
new BMap.Point(113.091113,23.157799),
new BMap.Point(113.091101,23.159797),
new BMap.Point(113.093282,23.162583),
new BMap.Point(113.094619,23.162502),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH447);  
var  NH447info='松岗官窑区域松岗石碣<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:200 <br>覆盖户数:800<br>入户方式:穿孔';
NH447.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH447info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH447.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH448=new BMap.Polygon([new BMap.Point(113.126551,23.174623),
new BMap.Point(113.125478,23.174902),
new BMap.Point(113.125489,23.17494),
new BMap.Point(113.125566,23.175589),
new BMap.Point(113.125584,23.175605),
new BMap.Point(113.125858,23.175864),
new BMap.Point(113.126228,23.175915),
new BMap.Point(113.126344,23.175687),
new BMap.Point(113.126911,23.175747),
new BMap.Point(113.12707,23.175265),
new BMap.Point(113.127283,23.174734),
new BMap.Point(113.127679,23.174746),
new BMap.Point(113.127905,23.175141),
new BMap.Point(113.128265,23.174887),
new BMap.Point(113.127892,23.172758),
new BMap.Point(113.127197,23.172711),
new BMap.Point(113.127057,23.172485),
new BMap.Point(113.126297,23.172101),
new BMap.Point(113.125376,23.172633),
new BMap.Point(113.125484,23.173609),
new BMap.Point(113.125926,23.173542),
new BMap.Point(113.126235,23.173587),
new BMap.Point(113.12658,23.173783),
new BMap.Point(113.126482,23.174473),
new BMap.Point(113.126551,23.174623),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH448);  
var  NH448info='松岗官窑区域沙水社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:600<br>覆盖户数:3220<br>入户方式:穿孔';
NH448.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH448info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH448.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH449=new BMap.Polygon([new BMap.Point(113.12545,23.181888),
new BMap.Point(113.125845,23.182118),
new BMap.Point(113.126695,23.179573),
new BMap.Point(113.126461,23.178539),
new BMap.Point(113.125621,23.178511),
new BMap.Point(113.125246,23.179163),
new BMap.Point(113.125724,23.179567),
new BMap.Point(113.12545,23.181888),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH449);  
var  NH449info='松岗官窑区域上沙水<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:188<br>覆盖户数:810<br>入户方式:穿孔';
NH449.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH449info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH449.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH450=new BMap.Polygon([new BMap.Point(113.132739,23.180384),
new BMap.Point(113.132332,23.181088),
new BMap.Point(113.132462,23.181363),
new BMap.Point(113.132919,23.18158),
new BMap.Point(113.133006,23.181852),
new BMap.Point(113.133559,23.18174),
new BMap.Point(113.133743,23.180998),
new BMap.Point(113.133256,23.180841),
new BMap.Point(113.133182,23.180396),
new BMap.Point(113.132739,23.180384),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH450);  
var  NH450info='松岗官窑区域官窑潭边<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:70<br>覆盖户数:400<br>入户方式:穿孔';
NH450.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH450info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH450.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH451=new BMap.Polygon([new BMap.Point(113.098813,23.178171),
new BMap.Point(113.098648,23.178308),
new BMap.Point(113.099178,23.17884),
new BMap.Point(113.099332,23.178712),
new BMap.Point(113.098813,23.178171),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH451);  
var  NH451info='松岗官窑区域显子岗市场综合楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:94<br>入户方式:穿孔';
NH451.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH451info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH451.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH452=new BMap.Polygon([new BMap.Point(113.110166,23.188635),
new BMap.Point(113.11025,23.189028),
new BMap.Point(113.111732,23.188571),
new BMap.Point(113.111768,23.188187),
new BMap.Point(113.111261,23.188189),
new BMap.Point(113.110337,23.188574),
new BMap.Point(113.110166,23.188635),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH452);  
var  NH452info='松岗官窑区域枫丹白鹭酒店员工宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数: 380<br>入户方式:穿孔';
NH452.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH452info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH452.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH453=new BMap.Polygon([new BMap.Point(113.096771,23.230484),
new BMap.Point(113.096551,23.230924),
new BMap.Point(113.099975,23.230403),
new BMap.Point(113.0995,23.22739),
new BMap.Point(113.098519,23.225919),
new BMap.Point(113.099837,23.224815),
new BMap.Point(113.098616,23.223552),
new BMap.Point(113.097565,23.223828),
new BMap.Point(113.097904,23.224706),
new BMap.Point(113.097054,23.225152),
new BMap.Point(113.095736,23.226547),
new BMap.Point(113.094911,23.227682),
new BMap.Point(113.096419,23.228311),
new BMap.Point(113.098229,23.227247),
new BMap.Point(113.098461,23.22789),
new BMap.Point(113.098127,23.228832),
new BMap.Point(113.096771,23.230484),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH453);  
var  NH453info='松岗官窑区域官窑群岗村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:1150<br>覆盖户数:2300<br>入户方式:穿管、穿孔、明线+线槽、原已入户';
NH453.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH453info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH453.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH454=new BMap.Polygon([new BMap.Point(113.089874,23.238509),
new BMap.Point(113.093522,23.240028),
new BMap.Point(113.096904,23.240933),
new BMap.Point(113.098998,23.242049),
new BMap.Point(113.100079,23.240681),
new BMap.Point(113.097636,23.240363),
new BMap.Point(113.097513,23.239123),
new BMap.Point(113.097591,23.239185),
new BMap.Point(113.096579,23.238977),
new BMap.Point(113.096356,23.23939),
new BMap.Point(113.095867,23.23929),
new BMap.Point(113.095676,23.237931),
new BMap.Point(113.094315,23.237774),
new BMap.Point(113.09406,23.237252),
new BMap.Point(113.090677,23.23673),
new BMap.Point(113.089874,23.238509),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH454);  
var  NH454info='松岗官窑区域官窑七甫村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:600<br>覆盖户数:1200<br>入户方式:穿孔';
NH454.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH454info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH454.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH455=new BMap.Polygon([new BMap.Point(113.091769,23.234111),
new BMap.Point(113.091445,23.235093),
new BMap.Point(113.091907,23.23521),
new BMap.Point(113.092231,23.234244),
new BMap.Point(113.091769,23.234111),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH455);  
var  NH455info='松岗官窑区域官窑教师楼<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:6<br>覆盖户数:120<br>入户方式:穿孔';
NH455.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH455info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH455.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH456=new BMap.Polygon([new BMap.Point(113.065691,23.224828),
new BMap.Point(113.068641,23.225595),
new BMap.Point(113.068848,23.225475),
new BMap.Point(113.068908,23.22502),
new BMap.Point(113.069234,23.224962),
new BMap.Point(113.06924,23.224775),
new BMap.Point(113.069237,23.224765),
new BMap.Point(113.068839,23.224828),
new BMap.Point(113.068817,23.224832),
new BMap.Point(113.068798,23.22483),
new BMap.Point(113.068676,23.224562),
new BMap.Point(113.068329,23.224388),
new BMap.Point(113.067166,23.224209),
new BMap.Point(113.065595,23.224326),
new BMap.Point(113.065691,23.224828),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH456);  
var  NH456info='松岗官窑区域官窑新东官窑居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:243<br>覆盖户数:812<br>入户方式:穿孔';
NH456.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH456info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH456.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH457=new BMap.Polygon([new BMap.Point(113.075295,23.226579),
new BMap.Point(113.075139,23.227076),
new BMap.Point(113.075568,23.227378),
new BMap.Point(113.075597,23.227373),
new BMap.Point(113.076901,23.227537),
new BMap.Point(113.077457,23.227561),
new BMap.Point(113.078257,23.227123),
new BMap.Point(113.078271,23.22698),
new BMap.Point(113.077392,23.226931),
new BMap.Point(113.077506,23.226024),
new BMap.Point(113.075757,23.225683),
new BMap.Point(113.075641,23.225876),
new BMap.Point(113.076951,23.226224),
new BMap.Point(113.076932,23.226631),
new BMap.Point(113.076871,23.226785),
new BMap.Point(113.075295,23.226579),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH457);  
var  NH457info='松岗官窑区域官窑鱼布官窑居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:200<br>覆盖户数:570<br>入户方式:穿孔';
NH457.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH457info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH457.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH458=new BMap.Polygon([new BMap.Point(113.090386,23.230745),
new BMap.Point(113.089251,23.232391),
new BMap.Point(113.091883,23.233334),
new BMap.Point(113.092503,23.231612),
new BMap.Point(113.091803,23.231358),
new BMap.Point(113.092091,23.230609),
new BMap.Point(113.091871,23.230398),
new BMap.Point(113.091521,23.231091),
new BMap.Point(113.090386,23.230745),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH458);  
var  NH458info='松岗官窑区域官窑市场<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:150<br>覆盖户数:784<br>入户方式:穿管、穿孔';
NH458.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH458info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH458.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH459=new BMap.Polygon([new BMap.Point(113.10146,23.234354),
new BMap.Point(113.101899,23.234644),
new BMap.Point(113.102193,23.234267),
new BMap.Point(113.10172,23.233992),
new BMap.Point(113.10146,23.234354),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH459);  
var  NH459info='松岗官窑区域佛山市南海浩达精密玩具有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:234<br>入户方式:穿孔';
NH459.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH459info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH459.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH460=new BMap.Polygon([new BMap.Point(113.089677,23.226393),
new BMap.Point(113.091074,23.225896),
new BMap.Point(113.090779,23.225261),
new BMap.Point(113.089415,23.225791),
new BMap.Point(113.089677,23.226393),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH460);  
var  NH460info='松岗官窑区域佛山市南海鹰发建材塑胶有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:120<br>入户方式:穿孔';
NH460.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH460info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH460.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH461=new BMap.Polygon([new BMap.Point(113.088353,23.225131),
new BMap.Point(113.088902,23.226596),
new BMap.Point(113.08926,23.226503),
new BMap.Point(113.088609,23.225024),
new BMap.Point(113.088353,23.225131),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH461);  
var  NH461info='松岗官窑区域佛山市南海芭芭拉鞋业有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:120<br>入户方式:穿孔';
NH461.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH461info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH461.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH462=new BMap.Polygon([new BMap.Point(113.079531,23.226889),
new BMap.Point(113.079729,23.22896),
new BMap.Point(113.08223,23.228589),
new BMap.Point(113.082022,23.227171),
new BMap.Point(113.081885,23.226867),
new BMap.Point(113.079531,23.226889),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH462);  
var  NH462info='松岗官窑区域豪景新城<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:12<br>覆盖户数:1300<br>入户方式:穿孔、明线+线槽';
NH462.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH462info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH462.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH463=new BMap.Polygon([new BMap.Point(113.083032,23.236921),
new BMap.Point(113.082953,23.237135),
new BMap.Point(113.085073,23.237989),
new BMap.Point(113.08511,23.237736),
new BMap.Point(113.083032,23.236921),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH463);  
var  NH463info='松岗官窑区域官窑公安分局大楼宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:5<br>覆盖户数:228<br>入户方式:穿孔';
NH463.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH463info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH463.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH464=new BMap.Polygon([new BMap.Point(113.080952,23.234803),
new BMap.Point(113.080983,23.235053),
new BMap.Point(113.085134,23.236111),
new BMap.Point(113.085315,23.23574),
new BMap.Point(113.083593,23.235162),
new BMap.Point(113.08136,23.234584),
new BMap.Point(113.080952,23.234803),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH464);  
var  NH464info='松岗官窑区域官窑医院宿舍<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:50<br>覆盖户数:348<br>入户方式:穿孔';
NH464.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH464info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH464.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH465=new BMap.Polygon([new BMap.Point(113.089511,23.238654),
new BMap.Point(113.090387,23.236839),
new BMap.Point(113.089551,23.236855),
new BMap.Point(113.086687,23.235747),
new BMap.Point(113.08628,23.236247),
new BMap.Point(113.086013,23.23679),
new BMap.Point(113.086348,23.237005),
new BMap.Point(113.086302,23.237231),
new BMap.Point(113.086715,23.237365),
new BMap.Point(113.08664,23.237692),
new BMap.Point(113.089511,23.238654),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH465);  
var  NH465info='松岗官窑区域官窑旧墟<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:450<br>覆盖户数:1120<br>入户方式:穿孔';
NH465.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH465info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH465.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH466=new BMap.Polygon([new BMap.Point(113.087828,23.234239),
new BMap.Point(113.086795,23.235631),
new BMap.Point(113.08955,23.236729),
new BMap.Point(113.090428,23.236755),
new BMap.Point(113.090701,23.236029),
new BMap.Point(113.09029,23.235507),
new BMap.Point(113.089918,23.235412),
new BMap.Point(113.089472,23.23524),
new BMap.Point(113.08869,23.234833),
new BMap.Point(113.088494,23.234718),
new BMap.Point(113.088662,23.234401),
new BMap.Point(113.087828,23.234239),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH466);  
var  NH466info='松岗官窑区域官窑新街<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:300<br>覆盖户数:1200<br>入户方式:穿孔';
NH466.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH466info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH466.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH467=new BMap.Polygon([new BMap.Point(113.087237,23.239013),
new BMap.Point(113.084955,23.238611),
new BMap.Point(113.084917,23.238802),
new BMap.Point(113.085264,23.238929),
new BMap.Point(113.085305,23.239339),
new BMap.Point(113.087292,23.239877),
new BMap.Point(113.088848,23.240505),
new BMap.Point(113.090544,23.240808),
new BMap.Point(113.090834,23.240418),
new BMap.Point(113.089281,23.239486),
new BMap.Point(113.087237,23.239013),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH467);  
var  NH467info='松岗官窑区域三洲村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:118<br>覆盖户数:722<br>入户方式:穿孔';
NH467.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH467info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH467.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH468=new BMap.Polygon([new BMap.Point(113.086071,23.236887),
new BMap.Point(113.085859,23.237419),
new BMap.Point(113.086566,23.237718),
new BMap.Point(113.086651,23.237373),
new BMap.Point(113.08617,23.237268),
new BMap.Point(113.086281,23.236982),
new BMap.Point(113.086071,23.236887),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH468);  
var  NH468info='松岗官窑区域海滨花园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:120<br>入户方式:明线+线槽';
NH468.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH468info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH468.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH469=new BMap.Polygon([new BMap.Point(113.08085,23.231128),
new BMap.Point(113.080161,23.231876),
new BMap.Point(113.081978,23.232351),
new BMap.Point(113.083077,23.232286),
new BMap.Point(113.083956,23.23243),
new BMap.Point(113.083684,23.231071),
new BMap.Point(113.0832,23.230879),
new BMap.Point(113.08271,23.230758),
new BMap.Point(113.08085,23.231128),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH469);  
var  NH469info='松岗官窑区域厚东官窑居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:380<br>覆盖户数:1200<br>入户方式:穿孔';
NH469.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH469info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH469.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH470=new BMap.Polygon([new BMap.Point(113.071292,23.234606),
new BMap.Point(113.073524,23.234636),
new BMap.Point(113.078078,23.23428),
new BMap.Point(113.078038,23.2333),
new BMap.Point(113.077283,23.23295),
new BMap.Point(113.076633,23.232095),
new BMap.Point(113.076591,23.232088),
new BMap.Point(113.074895,23.232093),
new BMap.Point(113.074412,23.232279),
new BMap.Point(113.074392,23.232288),
new BMap.Point(113.074057,23.232881),
new BMap.Point(113.072704,23.23331),
new BMap.Point(113.069796,23.233664),
new BMap.Point(113.069762,23.234082),
new BMap.Point(113.071292,23.234606),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH470);  
var  NH470info='松岗官窑区域南海街头官窑居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:300<br>覆盖户数:1500<br>入户方式:穿孔';
NH470.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH470info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH470.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH471=new BMap.Polygon([new BMap.Point(113.080088,23.220813),
new BMap.Point(113.080396,23.220918),
new BMap.Point(113.080375,23.22023),
new BMap.Point(113.079901,23.220284),
new BMap.Point(113.07945,23.220467),
new BMap.Point(113.078633,23.22085),
new BMap.Point(113.078286,23.221277),
new BMap.Point(113.078122,23.221323),
new BMap.Point(113.077944,23.221212),
new BMap.Point(113.077942,23.220967),
new BMap.Point(113.077757,23.220825),
new BMap.Point(113.077294,23.220057),
new BMap.Point(113.076979,23.219973),
new BMap.Point(113.075725,23.22),
new BMap.Point(113.075819,23.220328),
new BMap.Point(113.076154,23.220625),
new BMap.Point(113.076145,23.22118),
new BMap.Point(113.07617,23.221431),
new BMap.Point(113.07732,23.222119),
new BMap.Point(113.078052,23.222192),
new BMap.Point(113.078006,23.221578),
new BMap.Point(113.078658,23.22115),
new BMap.Point(113.079847,23.220572),
new BMap.Point(113.080088,23.220813),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH471);  
var  NH471info='松岗官窑区域南海松岗永安社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:300<br>覆盖户数:2000<br>入户方式:穿孔';
NH471.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH471info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH471.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH472=new BMap.Polygon([new BMap.Point(113.094283,23.208921),
new BMap.Point(113.094444,23.20968),
new BMap.Point(113.096261,23.209538),
new BMap.Point(113.09756,23.207974),
new BMap.Point(113.097204,23.206973),
new BMap.Point(113.097109,23.206647),
new BMap.Point(113.096325,23.206036),
new BMap.Point(113.095194,23.205934),
new BMap.Point(113.095589,23.206209),
new BMap.Point(113.095195,23.206722),
new BMap.Point(113.094661,23.207741),
new BMap.Point(113.094283,23.208921),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH472);  
var  NH472info='松岗官窑区域黎岗社区<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:600<br>覆盖户数:2200<br>入户方式:穿孔';
NH472.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH472info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH472.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH473=new BMap.Polygon([new BMap.Point(113.079004,23.224483),
new BMap.Point(113.078873,23.225233),
new BMap.Point(113.082174,23.225623),
new BMap.Point(113.082316,23.224772),
new BMap.Point(113.08098,23.224643),
new BMap.Point(113.08011,23.224595),
new BMap.Point(113.079004,23.224483),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH473);  
var  NH473info='松岗官窑区域沥紫水<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:70<br>覆盖户数:700<br>入户方式:穿孔';
NH473.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH473info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH473.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH474=new BMap.Polygon([new BMap.Point(113.088616,23.218614),
new BMap.Point(113.088842,23.21831),
new BMap.Point(113.088519,23.217477),
new BMap.Point(113.088244,23.217227),
new BMap.Point(113.086503,23.217612),
new BMap.Point(113.086699,23.218507),
new BMap.Point(113.088616,23.218614),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH474);  
var  NH474info='松岗官窑区域官窑益北村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:140<br>覆盖户数:705<br>入户方式:穿孔、明线+线槽';
NH474.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH474info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH474.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH475=new BMap.Polygon([new BMap.Point(113.081258,23.214101),
new BMap.Point(113.08158,23.213392),
new BMap.Point(113.081521,23.213393),
new BMap.Point(113.08043,23.213261),
new BMap.Point(113.079684,23.215433),
new BMap.Point(113.080525,23.216011),
new BMap.Point(113.080808,23.216089),
new BMap.Point(113.081612,23.216098),
new BMap.Point(113.082752,23.216072),
new BMap.Point(113.083583,23.216081),
new BMap.Point(113.083435,23.215452),
new BMap.Point(113.08355,23.215138),
new BMap.Point(113.084183,23.215084),
new BMap.Point(113.084365,23.214184),
new BMap.Point(113.082609,23.213881),
new BMap.Point(113.08236,23.214504),
new BMap.Point(113.081417,23.214193),
new BMap.Point(113.081258,23.214101),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH475);  
var  NH475info='松岗官窑区域官窑谭村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:330<br>覆盖户数:2200<br>入户方式:穿孔';
NH475.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH475info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH475.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH476=new BMap.Polygon([new BMap.Point(113.087329,23.213149),
new BMap.Point(113.086379,23.213798),
new BMap.Point(113.087711,23.214647),
new BMap.Point(113.088465,23.213746),
new BMap.Point(113.087329,23.213149),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH476);  
var  NH476info='松岗官窑区域牛益山<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:80<br>覆盖户数:660<br>入户方式:明线+线槽';
NH476.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH476info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH476.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH477=new BMap.Polygon([new BMap.Point(113.08682,23.197771),
new BMap.Point(113.087262,23.194965),
new BMap.Point(113.087075,23.194633),
new BMap.Point(113.086004,23.194398),
new BMap.Point(113.085335,23.194586),
new BMap.Point(113.084879,23.194609),
new BMap.Point(113.084424,23.194487),
new BMap.Point(113.083636,23.193666),
new BMap.Point(113.082718,23.193711),
new BMap.Point(113.082531,23.194213),
new BMap.Point(113.082659,23.194721),
new BMap.Point(113.082116,23.194958),
new BMap.Point(113.081969,23.195606),
new BMap.Point(113.082812,23.196793),
new BMap.Point(113.083336,23.197854),
new BMap.Point(113.084782,23.198269),
new BMap.Point(113.08682,23.197771),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH477);  
var  NH477info='松岗官窑区域保利东湖林语<br>楼盘类型:封闭式楼盘<br>楼盘结构:高层<br>覆盖栋数:18<br>覆盖户数:1915<br>入户方式:穿孔、原已入户';
NH477.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH477info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH477.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH478=new BMap.Polygon([new BMap.Point(113.059059,23.222944),
new BMap.Point(113.059135,23.224006),
new BMap.Point(113.059722,23.224035),
new BMap.Point(113.059811,23.223727),
new BMap.Point(113.059962,23.223644),
new BMap.Point(113.059893,23.223224),
new BMap.Point(113.061393,23.223096),
new BMap.Point(113.061257,23.222586),
new BMap.Point(113.059059,23.222944),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH478);  
var  NH478info='松岗官窑区域新南官窑居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:48<br>覆盖户数:280<br>入户方式:穿孔';
NH478.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH478info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH478.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH479=new BMap.Polygon([new BMap.Point(113.06067,23.225111),
new BMap.Point(113.060437,23.225726),
new BMap.Point(113.062192,23.226186),
new BMap.Point(113.062389,23.225576),
new BMap.Point(113.06067,23.225111),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH479);  
var  NH479info='松岗官窑区域新北官窑居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:80<br>覆盖户数:450<br>入户方式:穿孔';
NH479.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH479info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH479.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH480=new BMap.Polygon([new BMap.Point(113.055032,23.188298),
new BMap.Point(113.055364,23.189417),
new BMap.Point(113.055806,23.189161),
new BMap.Point(113.055457,23.188176),
new BMap.Point(113.055379,23.1882),
new BMap.Point(113.055032,23.188298),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH480);  
var  NH480info='松岗官窑区域宏陶陶瓷有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:7<br>覆盖户数:270<br>入户方式:穿孔';
NH480.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH480info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH480.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH481=new BMap.Polygon([new BMap.Point(113.048934,23.195611),
new BMap.Point(113.048764,23.195712),
new BMap.Point(113.049254,23.196383),
new BMap.Point(113.049389,23.196247),
new BMap.Point(113.048934,23.195611),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH481);  
var  NH481info='松岗官窑区域南海狮山宏陶陶瓷有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:90<br>入户方式:穿孔、明线+线槽';
NH481.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH481info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH481.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH482=new BMap.Polygon([new BMap.Point(113.050628,23.191295),
new BMap.Point(113.050688,23.191631),
new BMap.Point(113.051079,23.191451),
new BMap.Point(113.051058,23.191105),
new BMap.Point(113.051478,23.190989),
new BMap.Point(113.051431,23.190818),
new BMap.Point(113.050861,23.190992),
new BMap.Point(113.050757,23.190798),
new BMap.Point(113.050608,23.190814),
new BMap.Point(113.050613,23.19087),
new BMap.Point(113.050435,23.190931),
new BMap.Point(113.050462,23.191024),
new BMap.Point(113.050652,23.190997),
new BMap.Point(113.050706,23.191239),
new BMap.Point(113.050628,23.191295),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH482);  
var  NH482info='松岗官窑区域佛山市和美陶瓷有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:5<br>覆盖户数:167<br>入户方式:穿孔';
NH482.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH482info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH482.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH483=new BMap.Polygon([new BMap.Point(113.02869,23.189617),
new BMap.Point(113.028801,23.189962),
new BMap.Point(113.02966,23.189615),
new BMap.Point(113.029614,23.189477),
new BMap.Point(113.02869,23.189617),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH483);  
var  NH483info='松岗官窑区域南海狮山冠业塑料五金有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:95<br>入户方式:穿孔';
NH483.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH483info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH483.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH484=new BMap.Polygon([new BMap.Point(113.065305,23.17563),
new BMap.Point(113.065007,23.176845),
new BMap.Point(113.066549,23.177176),
new BMap.Point(113.06714,23.175517),
new BMap.Point(113.068446,23.175172),
new BMap.Point(113.068843,23.174603),
new BMap.Point(113.067071,23.173268),
new BMap.Point(113.06622,23.174476),
new BMap.Point(113.065728,23.175023),
new BMap.Point(113.065305,23.17563),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH484);  
var  NH484info='松岗官窑区域塘联村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:150<br>覆盖户数:300<br>入户方式:穿孔';
NH484.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH484info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH484.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH485=new BMap.Polygon([new BMap.Point(113.006921,23.171409),
new BMap.Point(113.006907,23.171784),
new BMap.Point(113.008848,23.171974),
new BMap.Point(113.008912,23.171661),
new BMap.Point(113.006921,23.171409),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH485);  
var  NH485info='松岗官窑区域黄志铭厂区宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:128<br>入户方式:穿孔、原已入户';
NH485.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH485info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH485.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH486=new BMap.Polygon([new BMap.Point(113.094439,23.151725),
new BMap.Point(113.094628,23.151964),
new BMap.Point(113.095531,23.152878),
new BMap.Point(113.096283,23.153028),
new BMap.Point(113.098012,23.152246),
new BMap.Point(113.099043,23.1518),
new BMap.Point(113.099172,23.150971),
new BMap.Point(113.099001,23.150884),
new BMap.Point(113.097882,23.151143),
new BMap.Point(113.097731,23.150224),
new BMap.Point(113.095658,23.150526),
new BMap.Point(113.094439,23.151725),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH486);  
var  NH486info='松岗官窑区域锦绣桃园<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:9<br>覆盖户数:1840<br>入户方式:穿孔';
NH486.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH486info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH486.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH487=new BMap.Polygon([new BMap.Point(113.105887,23.145572),
new BMap.Point(113.10598,23.146531),
new BMap.Point(113.106528,23.146599),
new BMap.Point(113.107205,23.146048),
new BMap.Point(113.107103,23.145556),
new BMap.Point(113.106516,23.145637),
new BMap.Point(113.106483,23.145464),
new BMap.Point(113.105887,23.145572),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH487);  
var  NH487info='松岗官窑区域松岗新城区园丁村<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:8<br>覆盖户数:400<br>入户方式:穿孔';
NH487.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH487info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH487.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH488=new BMap.Polygon([new BMap.Point(113.10886,23.146933),
new BMap.Point(113.108736,23.147617),
new BMap.Point(113.109527,23.147571),
new BMap.Point(113.10957,23.14704),
new BMap.Point(113.10886,23.146933),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH488);  
var  NH488info='松岗官窑区域江南小区<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:7<br>覆盖户数:139<br>入户方式:穿管、穿孔';
NH488.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH488info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH488.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH489=new BMap.Polygon([new BMap.Point(113.103856,23.150347),
new BMap.Point(113.103745,23.150569),
new BMap.Point(113.105435,23.151453),
new BMap.Point(113.105987,23.150514),
new BMap.Point(113.105158,23.150153),
new BMap.Point(113.104684,23.150712),
new BMap.Point(113.103856,23.150347),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH489);  
var  NH489info='松岗官窑区域盛世桃园<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:384<br>入户方式:穿孔、原已入户';
NH489.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH489info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH489.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH490=new BMap.Polygon([new BMap.Point(113.107315,23.148809),
new BMap.Point(113.106784,23.149614),
new BMap.Point(113.107768,23.150141),
new BMap.Point(113.108262,23.149327),
new BMap.Point(113.107315,23.148809),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH490);  
var  NH490info='松岗官窑区域松岗松涛苑<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:40<br>入户方式:穿孔';
NH490.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH490info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH490.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH491=new BMap.Polygon([new BMap.Point(113.109576,23.142161),
new BMap.Point(113.109603,23.142638),
new BMap.Point(113.110119,23.142651),
new BMap.Point(113.110052,23.142142),
new BMap.Point(113.109576,23.142161),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH491);  
var  NH491info='松岗官窑区域盛世雅居<br>楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:1<br>覆盖户数:350<br>入户方式:穿孔';
NH491.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH491info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH491.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH492=new BMap.Polygon([new BMap.Point(113.112127,23.14601),
new BMap.Point(113.111136,23.147435),
new BMap.Point(113.111754,23.146943),
new BMap.Point(113.112497,23.147024),
new BMap.Point(113.114392,23.14874),
new BMap.Point(113.115028,23.149586),
new BMap.Point(113.116953,23.150424),
new BMap.Point(113.117485,23.150146),
new BMap.Point(113.117131,23.149023),
new BMap.Point(113.11712,23.148982),
new BMap.Point(113.116267,23.148344),
new BMap.Point(113.113684,23.147304),
new BMap.Point(113.113101,23.146939),
new BMap.Point(113.11268,23.146118),
new BMap.Point(113.112127,23.14601),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH492);  
var  NH492info='松岗官窑区域南海狮山山南社区出租屋<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:500<br>覆盖户数:1350<br>入户方式:';
NH492.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH492info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH492.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH493=new BMap.Polygon([new BMap.Point(113.111459,23.138269),
new BMap.Point(113.111154,23.13986),
new BMap.Point(113.112749,23.140996),
new BMap.Point(113.113627,23.139993),
new BMap.Point(113.111459,23.138269),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH493);  
var  NH493info='松岗官窑区域嘉景华庭<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:16<br>覆盖户数:1162<br>入户方式:穿管、穿孔';
NH493.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH493info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH493.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH494=new BMap.Polygon([new BMap.Point(113.125915,23.146203),
new BMap.Point(113.125313,23.149423),
new BMap.Point(113.126342,23.149652),
new BMap.Point(113.126758,23.146325),
new BMap.Point(113.125915,23.146203),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH494);  
var  NH494info='松岗官窑区域南海市亚泰服装有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:336<br>入户方式:';
NH494.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH494info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH494.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH495=new BMap.Polygon([new BMap.Point(113.091639,23.17136),
new BMap.Point(113.092213,23.170723),
new BMap.Point(113.091711,23.170164),
new BMap.Point(113.091883,23.169739),
new BMap.Point(113.091571,23.169147),
new BMap.Point(113.090206,23.170006),
new BMap.Point(113.091133,23.171452),
new BMap.Point(113.091639,23.17136),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH495);  
var  NH495info='松岗官窑区域佛山市南海欧帝饰品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:5<br>覆盖户数:181<br>入户方式:';
NH495.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH495info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH495.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH496=new BMap.Polygon([new BMap.Point(113.06393,23.16631),
new BMap.Point(113.065993,23.167889),
new BMap.Point(113.067652,23.16691),
new BMap.Point(113.068859,23.165531),
new BMap.Point(113.06663,23.16501),
new BMap.Point(113.06572,23.164511),
new BMap.Point(113.06393,23.16631),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH496);  
var  NH496info='松岗官窑区域佛山善熙包装制品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:238<br>入户方式:明线';
NH496.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH496info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH496.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH497=new BMap.Polygon([new BMap.Point(113.062475,23.167205),
new BMap.Point(113.063801,23.168378),
new BMap.Point(113.064582,23.168996),
new BMap.Point(113.065709,23.168007),
new BMap.Point(113.063567,23.166394),
new BMap.Point(113.062475,23.167205),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH497);  
var  NH497info='松岗官窑区域再辉不锈钢制品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:144<br>入户方式:原已入户';
NH497.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH497info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH497.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH498=new BMap.Polygon([new BMap.Point(113.009241,23.236062),
new BMap.Point(113.010733,23.239111),
new BMap.Point(113.012667,23.238673),
new BMap.Point(113.011334,23.235472),
new BMap.Point(113.009241,23.236062),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH498);  
var  NH498info='松岗官窑区域狮山凯利讯工业园<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:100<br>入户方式:其他';
NH498.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH498info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH498.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH499=new BMap.Polygon([new BMap.Point(113.004151,23.209517),
new BMap.Point(113.004068,23.214203),
new BMap.Point(113.008048,23.215142),
new BMap.Point(113.007908,23.209658),
new BMap.Point(113.004151,23.209517),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH499);  
var  NH499info='松岗官窑区域徽彤电器有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:67<br>入户方式:其他';
NH499.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH499info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH499.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH500=new BMap.Polygon([new BMap.Point(112.999097,23.202551),
new BMap.Point(113.002774,23.205049),
new BMap.Point(113.003116,23.204583),
new BMap.Point(113.003094,23.204237),
new BMap.Point(113.00354,23.203645),
new BMap.Point(113.002862,23.203379),
new BMap.Point(113.002452,23.202975),
new BMap.Point(113.001831,23.202365),
new BMap.Point(113.000892,23.201643),
new BMap.Point(113.000349,23.200829),
new BMap.Point(112.99938,23.201397),
new BMap.Point(112.999111,23.201678),
new BMap.Point(112.999097,23.202551),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH500);  
var  NH500info='松岗官窑区域狮山红星沙头村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:400<br>覆盖户数:850<br>入户方式:穿孔';
NH500.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH500info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH500.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH501=new BMap.Polygon([new BMap.Point(113.08257,23.219996),
new BMap.Point(113.083152,23.22199),
new BMap.Point(113.084778,23.22146),
new BMap.Point(113.084965,23.22182),
new BMap.Point(113.086913,23.220909),
new BMap.Point(113.086252,23.219971),
new BMap.Point(113.084259,23.219789),
new BMap.Point(113.08257,23.219996),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH501);  
var  NH501info='松岗官窑区域佛山市南海区新和新美玩具厂<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:94<br>入户方式:穿孔';
NH501.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH501info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH501.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH502=new BMap.Polygon([new BMap.Point(113.069324,23.231842),
new BMap.Point(113.069644,23.228821),
new BMap.Point(113.067994,23.228555),
new BMap.Point(113.067801,23.231226),
new BMap.Point(113.069324,23.231842),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH502);  
var  NH502info='松岗官窑区域南海万兴材料科技有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:70<br>入户方式:穿孔';
NH502.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH502info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH502.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH503=new BMap.Polygon([new BMap.Point(113.067017,23.164332),
new BMap.Point(113.067469,23.163819),
new BMap.Point(113.066588,23.163228),
new BMap.Point(113.066181,23.163787),
new BMap.Point(113.067017,23.164332),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH503);  
var  NH503info='松岗官窑区域燕京啤酒厂<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:462<br>入户方式:穿孔';
NH503.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH503info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH503.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH504=new BMap.Polygon([new BMap.Point(113.009512,23.083025),
new BMap.Point(113.008334,23.086488),
new BMap.Point(113.01288,23.087803),
new BMap.Point(113.013565,23.084833),
new BMap.Point(113.013331,23.081798),
new BMap.Point(113.009512,23.083025),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH504);  
var  NH504info='松岗官窑区域中恒海晖城二期<br>楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:21<br>覆盖户数:1967<br>入户方式:暗管';
NH504.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH504info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH504.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH505=new BMap.Polygon([new BMap.Point(112.999591,23.21952),
new BMap.Point(113.000538,23.218845),
new BMap.Point(113.000308,23.218661),
new BMap.Point(112.999853,23.218644),
new BMap.Point(112.999387,23.21872),
new BMap.Point(112.999098,23.218798),
new BMap.Point(112.998376,23.219108),
new BMap.Point(112.998215,23.219244),
new BMap.Point(112.999591,23.21952),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH505);  
var  NH505info='松岗官窑区域水上沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:90<br>覆盖户数:200<br>入户方式:其他';
NH505.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH505info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH505.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH506=new BMap.Polygon([new BMap.Point(113.001636,23.217927),
new BMap.Point(113.002705,23.217494),
new BMap.Point(113.002551,23.217093),
new BMap.Point(113.002365,23.216977),
new BMap.Point(113.002662,23.216539),
new BMap.Point(113.002705,23.216196),
new BMap.Point(113.001784,23.21615),
new BMap.Point(113.001767,23.216614),
new BMap.Point(113.002101,23.21686),
new BMap.Point(113.001381,23.21697),
new BMap.Point(113.001038,23.217037),
new BMap.Point(113.00108,23.217614),
new BMap.Point(113.001504,23.217595),
new BMap.Point(113.001636,23.217927),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH506);  
var  NH506info='松岗官窑区域沥下沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:66<br>覆盖户数:395<br>入户方式:其他';
NH506.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH506info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH506.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH507=new BMap.Polygon([new BMap.Point(113.004845,23.216743),
new BMap.Point(113.003949,23.216608),
new BMap.Point(113.003946,23.216684),
new BMap.Point(113.003922,23.216881),
new BMap.Point(113.003543,23.216893),
new BMap.Point(113.00337,23.216771),
new BMap.Point(113.003079,23.21665),
new BMap.Point(113.003126,23.216926),
new BMap.Point(113.003238,23.217249),
new BMap.Point(113.003162,23.21741),
new BMap.Point(113.002963,23.217556),
new BMap.Point(113.002927,23.217704),
new BMap.Point(113.003252,23.217729),
new BMap.Point(113.003897,23.217841),
new BMap.Point(113.004723,23.218032),
new BMap.Point(113.004845,23.216743),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH507);  
var  NH507info='松岗官窑区域下西沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:123<br>覆盖户数:406<br>入户方式:其他';
NH507.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH507info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH507.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH508=new BMap.Polygon([new BMap.Point(113.00578,23.217282),
new BMap.Point(113.005975,23.216937),
new BMap.Point(113.004962,23.216764),
new BMap.Point(113.004792,23.218082),
new BMap.Point(113.005438,23.218117),
new BMap.Point(113.005761,23.21754),
new BMap.Point(113.00578,23.217282),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH508);  
var  NH508info='松岗官窑区域下沙沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:76<br>覆盖户数:125<br>入户方式:其他';
NH508.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH508info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH508.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH509=new BMap.Polygon([new BMap.Point(113.009535,23.21936),
new BMap.Point(113.009795,23.218882),
new BMap.Point(113.009679,23.218764),
new BMap.Point(113.009769,23.218126),
new BMap.Point(113.010107,23.218125),
new BMap.Point(113.009955,23.217673),
new BMap.Point(113.009768,23.21767),
new BMap.Point(113.009591,23.217992),
new BMap.Point(113.008987,23.217882),
new BMap.Point(113.008578,23.217711),
new BMap.Point(113.008392,23.218748),
new BMap.Point(113.008721,23.219011),
new BMap.Point(113.008962,23.219205),
new BMap.Point(113.009535,23.21936),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH509);  
var  NH509info='松岗官窑区域竹园头沙头居委<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:117<br>覆盖户数:308<br>入户方式:其他';
NH509.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH509info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH509.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH510=new BMap.Polygon([new BMap.Point(113.077177,23.179982),
new BMap.Point(113.078472,23.180309),
new BMap.Point(113.078771,23.179432),
new BMap.Point(113.078626,23.179393),
new BMap.Point(113.078593,23.179131),
new BMap.Point(113.07877,23.178337),
new BMap.Point(113.07764,23.178133),
new BMap.Point(113.077177,23.179982),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH510);  
var  NH510info='松岗官窑区域佛山市南海华达高木模具有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:120<br>入户方式:穿孔';
NH510.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH510info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH510.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH511=new BMap.Polygon([new BMap.Point(113.082998,23.179538),
new BMap.Point(113.082503,23.181166),
new BMap.Point(113.083848,23.181549),
new BMap.Point(113.084405,23.179911),
new BMap.Point(113.082998,23.179538),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH511);  
var  NH511info='松岗官窑区域新丰复合材料有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:102<br>入户方式:穿孔';
NH511.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH511info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH511.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH512=new BMap.Polygon([new BMap.Point(113.085283,23.177703),
new BMap.Point(113.084947,23.179079),
new BMap.Point(113.085983,23.179307),
new BMap.Point(113.086326,23.177918),
new BMap.Point(113.085283,23.177703),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH512);  
var  NH512info='松岗官窑区域佛山市爱庭电器有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:273<br>入户方式:穿孔';
NH512.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH512info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH512.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH513=new BMap.Polygon([new BMap.Point(113.079094,23.17295),
new BMap.Point(113.078884,23.173821),
new BMap.Point(113.081565,23.174361),
new BMap.Point(113.081799,23.173551),
new BMap.Point(113.079094,23.17295),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH513);  
var  NH513info='松岗官窑区域东方澳龙制药有限公司宿舍<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:140<br>入户方式:穿孔';
NH513.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH513info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH513.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH514=new BMap.Polygon([new BMap.Point(113.014461,23.172054),
new BMap.Point(113.015946,23.173349),
new BMap.Point(113.017022,23.172704),
new BMap.Point(113.015758,23.171325),
new BMap.Point(113.014461,23.172054),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH514);  
var  NH514info='松岗官窑区域佛山市科皓燃烧设备制造有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:4<br>覆盖户数:75<br>入户方式:穿孔';
NH514.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH514info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH514.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH515=new BMap.Polygon([new BMap.Point(113.004738,23.190771),
new BMap.Point(113.005039,23.19091),
new BMap.Point(113.00542,23.190763),
new BMap.Point(113.00551,23.190437),
new BMap.Point(113.005163,23.190008),
new BMap.Point(113.004504,23.190254),
new BMap.Point(113.004738,23.190771),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH515);  
var  NH515info='松岗官窑区域佛山市铭丰仓储服务有限公司宿舍2区<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:123<br>入户方式:穿孔';
NH515.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH515info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH515.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH516=new BMap.Polygon([new BMap.Point(113.079474,23.228991),
new BMap.Point(113.076216,23.228842),
new BMap.Point(113.0737,23.229115),
new BMap.Point(113.073976,23.230795),
new BMap.Point(113.074858,23.231507),
new BMap.Point(113.076744,23.231608),
new BMap.Point(113.077341,23.230731),
new BMap.Point(113.079638,23.230422),
new BMap.Point(113.079474,23.228991),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH516);  
var  NH516info='松岗官窑区域大榄村<br>楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:500<br>覆盖户数:500<br>入户方式:其他';
NH516.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH516info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH516.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH517=new BMap.Polygon([new BMap.Point(113.025594,23.215689),
new BMap.Point(113.026803,23.215621),
new BMap.Point(113.026728,23.213408),
new BMap.Point(113.026058,23.213224),
new BMap.Point(113.025233,23.213147),
new BMap.Point(113.025594,23.215689),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH517);  
var  NH517info='松岗官窑区域佛山市区南海永生金属制品有限公司<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:4<br>覆盖户数:153<br>入户方式:穿孔';
NH517.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH517info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH517.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH518=new BMap.Polygon([new BMap.Point(113.023153,22.924996),
new BMap.Point(113.023192,22.924695),
new BMap.Point(113.023076,22.924693),
new BMap.Point(113.02305,22.924856),
new BMap.Point(113.022801,22.924819),
new BMap.Point(113.022751,22.924648),
new BMap.Point(113.022626,22.924647),
new BMap.Point(113.022687,22.924968),
new BMap.Point(113.023153,22.924996),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH518);  
var  NH518info='九江区域沙头西入口公寓<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 350<br>已覆盖楼盘入户方式:明线+线槽、穿孔';
NH518.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH518info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH518.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH519=new BMap.Polygon([new BMap.Point(113.021113,22.919395),
new BMap.Point(113.020843,22.919621),
new BMap.Point(113.021243,22.920145),
new BMap.Point(113.021677,22.919804),
new BMap.Point(113.021292,22.919296),
new BMap.Point(113.021113,22.919395),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH519);  
var  NH519info='九江区域铂思广场<br>区域内楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数:131<br>已覆盖楼盘入户方式：穿管';
NH519.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH519info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH519.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH520=new BMap.Polygon([new BMap.Point(113.018804,22.919488),
new BMap.Point(113.018564,22.919278),
new BMap.Point(113.01841,22.919466),
new BMap.Point(113.01864,22.919632),
new BMap.Point(113.018804,22.919488),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH520);  
var  NH520info='九江区域NO.1宿舍<br>区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数:100<br>已覆盖楼盘入户方式:穿孔';
NH520.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH520info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH520.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH521=new BMap.Polygon([new BMap.Point(113.031808,22.917016),
new BMap.Point(113.032068,22.917385),
new BMap.Point(113.032587,22.917036),
new BMap.Point(113.032274,22.916675),
new BMap.Point(113.031833,22.916989),
new BMap.Point(113.031808,22.917016),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH521);  
var  NH521info='九江区域沙龙名轩<br>微区域内楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 2<br>覆盖户数:168<br>已覆盖楼盘入户方式:穿管';
NH521.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH521info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH521.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH522=new BMap.Polygon([new BMap.Point(113.038054,22.919544),
new BMap.Point(113.036785,22.920106),
new BMap.Point(113.03515,22.920945),
new BMap.Point(113.032755,22.922666),
new BMap.Point(113.034002,22.924259),
new BMap.Point(113.034611,22.924017),
new BMap.Point(113.033842,22.922918),
new BMap.Point(113.034467,22.922562),
new BMap.Point(113.034265,22.922279),
new BMap.Point(113.035246,22.921695),
new BMap.Point(113.036322,22.920936),
new BMap.Point(113.038205,22.920012),
new BMap.Point(113.038054,22.919544),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH522);  
var  NH522info='九江区域水南社区<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 300<br>覆盖户数: 1500<br>已覆盖楼盘入户方式:穿管、穿孔';
NH522.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH522info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH522.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH523=new BMap.Polygon([new BMap.Point(113.034732,22.918391),
new BMap.Point(113.035919,22.919946),
new BMap.Point(113.038489,22.918795),
new BMap.Point(113.037373,22.917321),
new BMap.Point(113.036655,22.917487),
new BMap.Point(113.03565,22.91813),
new BMap.Point(113.034732,22.918391),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH523);  
var  NH523info='九江区域万安社区<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 100<br>覆盖户数: 1000<br>已覆盖楼盘入户方式:穿孔';
NH523.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH523info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH523.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH524=new BMap.Polygon([new BMap.Point(113.032962,22.919302),
new BMap.Point(113.034365,22.918205),
new BMap.Point(113.034068,22.917871),
new BMap.Point(113.032303,22.919059),
new BMap.Point(113.032353,22.919123),
new BMap.Point(113.032649,22.91894),
new BMap.Point(113.032962,22.919302),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH524);  
var  NH524info='九江区域青平市场出租屋<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 5<br>覆盖户数:100<br>已覆盖楼盘入户方式:穿孔';
NH524.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH524info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH524.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH525=new BMap.Polygon([new BMap.Point(113.038202,22.918061),
new BMap.Point(113.038782,22.918753),
new BMap.Point(113.039437,22.918267),
new BMap.Point(113.03885,22.917614),
new BMap.Point(113.038202,22.918061),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH525);  
var  NH525info='九江区域泓信华府<br>微区域内楼盘类型:城中村<br>楼盘结构:中层<br>覆盖栋数: 4<br>覆盖户数: 180<br>已覆盖楼盘入户方式:穿管';
NH525.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH525info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH525.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH526=new BMap.Polygon([new BMap.Point(113.031948,22.918474),
new BMap.Point(113.032114,22.918902),
new BMap.Point(113.032295,22.918778),
new BMap.Point(113.032019,22.91844),
new BMap.Point(113.032484,22.918042),
new BMap.Point(113.032374,22.917906),
new BMap.Point(113.031932,22.918208),
new BMap.Point(113.032009,22.918367),
new BMap.Point(113.031948,22.918474),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH526);  
var  NH526info='九江区域龙行天下大酒店<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数:91<br>已覆盖楼盘入户方式:穿孔';
NH526.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH526info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH526.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH527=new BMap.Polygon([new BMap.Point(113.036405,22.921365),
new BMap.Point(113.036725,22.921787),
new BMap.Point(113.037117,22.921517),
new BMap.Point(113.036972,22.921403),
new BMap.Point(113.036743,22.921566),
new BMap.Point(113.036519,22.921274),
new BMap.Point(113.036405,22.921365),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH527);  
var  NH527info='九江区域九江沙头中心小学<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 36<br>已覆盖楼盘入户方式:原已入户、穿孔';
NH527.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH527info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH527.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH528=new BMap.Polygon([new BMap.Point(113.016164,22.910412),
new BMap.Point(113.017009,22.908805),
new BMap.Point(113.017513,22.905801),
new BMap.Point(113.016354,22.905425),
new BMap.Point(113.016003,22.905864),
new BMap.Point(113.014653,22.909525),
new BMap.Point(113.016164,22.910412),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH528);  
var  NH528info='九江区域南海沙头石江南边村<br>区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 600<br>覆盖户数:2200<br>已覆盖楼盘入户方式:明线+穿孔';
NH528.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH528info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH528.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH529=new BMap.Polygon([new BMap.Point(113.015643,22.905151),
new BMap.Point(113.015678,22.905351),
new BMap.Point(113.016126,22.905018),
new BMap.Point(113.015928,22.904897),
new BMap.Point(113.015919,22.904759),
new BMap.Point(113.016014,22.904352),
new BMap.Point(113.014075,22.90401),
new BMap.Point(113.013965,22.904474),
new BMap.Point(113.014481,22.904549),
new BMap.Point(113.014416,22.904976),
new BMap.Point(113.015447,22.905126),
new BMap.Point(113.015613,22.905112),
new BMap.Point(113.015632,22.905161),
new BMap.Point(113.015643,22.905151),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH529);  
var  NH529info='九江区域南海九江沙头外来工村<br>区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 16<br>覆盖户数:1200<br>已覆盖楼盘入户方式：明线+线槽、穿孔、穿管';
NH529.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH529info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH529.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH530=new BMap.Polygon([new BMap.Point(113.033871,22.913876),
new BMap.Point(113.034186,22.913553),
new BMap.Point(113.033625,22.913003),
new BMap.Point(113.033501,22.913121),
new BMap.Point(113.033199,22.912894),
new BMap.Point(113.032964,22.913177),
new BMap.Point(113.033871,22.913876),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH530);  
var  NH530info='九江区域南海沙头保障房<br>区域内楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数:300<br>已覆盖楼盘入户方式:穿管';
NH530.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH530info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH530.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH531=new BMap.Polygon([new BMap.Point(113.034412,22.913421),
new BMap.Point(113.034711,22.913093),
new BMap.Point(113.03449,22.913029),
new BMap.Point(113.03425,22.913303),
new BMap.Point(113.034412,22.913421),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH531);  
var  NH531info='九江区域南海沙头盈朝轩公寓<br>区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:161<br>已覆盖楼盘入户方式:原已入户';
NH531.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH531info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH531.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH532=new BMap.Polygon([new BMap.Point(113.034316,22.911458),
new BMap.Point(113.034549,22.911219),
new BMap.Point(113.034197,22.910899),
new BMap.Point(113.033946,22.911147),
new BMap.Point(113.034316,22.911458),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH532);  
var  NH532info='九江区域南海沙头域诗花园公寓<br>区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:100<br>已覆盖楼盘入户方式:穿孔';
NH532.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH532info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH532.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH533=new BMap.Polygon([new BMap.Point(113.033755,22.908948),
new BMap.Point(113.033999,22.908713),
new BMap.Point(113.033694,22.908664),
new BMap.Point(113.033573,22.908807),
new BMap.Point(113.033755,22.908948),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH533);  
var  NH533info='九江区域南海沙头雅兰皇庭家具有限公司<br>区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:92<br>已覆盖楼盘入户方式:穿孔';
NH533.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH533info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH533.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH534=new BMap.Polygon([new BMap.Point(113.02868,22.911435),
new BMap.Point(113.028847,22.911316),
new BMap.Point(113.028495,22.91068),
new BMap.Point(113.028342,22.910749),
new BMap.Point(113.02868,22.911435),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH534);  
var  NH534info='九江区域南海沙头青平南路公寓<br>区域内楼盘名称南海沙头青平南路公寓<br>楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:139<br>已覆盖楼盘入户方式：明线+线槽、穿孔';
NH534.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH534info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH534.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH535=new BMap.Polygon([new BMap.Point(113.023935,22.917925),
new BMap.Point(113.023222,22.916765),
new BMap.Point(113.022766,22.916924),
new BMap.Point(113.023534,22.918034),
new BMap.Point(113.023935,22.917925),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH535);  
var  NH535info='九江区域保捷广场<br>区域内楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数: 3<br>覆盖户数:300<br>已覆盖楼盘入户方式:原已入户';
NH535.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH535info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH535.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH536=new BMap.Polygon([new BMap.Point(113.038561,22.924656),
new BMap.Point(113.039132,22.924262),
new BMap.Point(113.038579,22.923573),
new BMap.Point(113.037976,22.923783),
new BMap.Point(113.038561,22.924656),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH536);  
var  NH536info='九江区域九江沙头一中宿舍<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 60<br>已覆盖楼盘入户方式:原已入户、穿孔';
NH536.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH536info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH536.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH537=new BMap.Polygon([new BMap.Point(113.039401,22.925057),
new BMap.Point(113.042717,22.924136),
new BMap.Point(113.042431,22.923006),
new BMap.Point(113.039119,22.923932),
new BMap.Point(113.039401,22.925057),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH537);  
var  NH537info='九江区域九江沙头北村<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:200<br>覆盖户数: 253<br>已覆盖楼盘入户方式:穿孔';
NH537.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH537info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH537.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH538=new BMap.Polygon([new BMap.Point(113.04011,22.901058),
new BMap.Point(113.04007,22.901192),
new BMap.Point(113.040469,22.901265),
new BMap.Point(113.040495,22.901156),
new BMap.Point(113.04011,22.901058),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH538);  
var  NH538info='九江区域海马家具<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 63<br>已覆盖楼盘入户方式:穿孔';
NH538.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH538info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH538.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH539=new BMap.Polygon([new BMap.Point(113.041495,22.904396),
new BMap.Point(113.043307,22.905782),
new BMap.Point(113.044092,22.904929),
new BMap.Point(113.043541,22.904488),
new BMap.Point(113.045898,22.90065),
new BMap.Point(113.04342,22.899332),
new BMap.Point(113.042534,22.901783),
new BMap.Point(113.042112,22.902907),
new BMap.Point(113.041495,22.904396),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH539);  
var  NH539info='九江区域南金社区明星村<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 966<br>覆盖户数:3430<br>已覆盖楼盘入户方式:穿孔';
NH539.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH539info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH539.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH540=new BMap.Polygon([new BMap.Point(112.963107,22.875413),
new BMap.Point(112.963097,22.875609),
new BMap.Point(112.963808,22.875545),
new BMap.Point(112.963817,22.87584),
new BMap.Point(112.963964,22.876048),
new BMap.Point(112.964176,22.876102),
new BMap.Point(112.964192,22.875949),
new BMap.Point(112.964277,22.875906),
new BMap.Point(112.964234,22.875347),
new BMap.Point(112.963107,22.875413),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH540);  
var  NH540info='九江区域烟南市场综合楼<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 272<br>已覆盖楼盘入户方式:穿孔';
NH540.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH540info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH540.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH541=new BMap.Polygon([new BMap.Point(113.042968,22.910014),
new BMap.Point(113.043257,22.91019),
new BMap.Point(113.043353,22.910052),
new BMap.Point(113.042897,22.909828),
new BMap.Point(113.042968,22.910014),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH541);  
var  NH541info='九江区域景锋五金宿舍<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:132<br>已覆盖楼盘入户方式:穿孔';
NH541.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH541info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH541.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH542=new BMap.Polygon([new BMap.Point(112.966206,22.866733),
new BMap.Point(112.966057,22.86741),
new BMap.Point(112.966224,22.867412),
new BMap.Point(112.966437,22.866556),
new BMap.Point(112.966347,22.866544),
new BMap.Point(112.966307,22.866598),
new BMap.Point(112.966158,22.866525),
new BMap.Point(112.966099,22.866672),
new BMap.Point(112.966206,22.866733),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH542);  
var  NH542info='九江区域佛山市大明家具有限公司<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 92<br>已覆盖楼盘入户方式:';
NH542.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH542info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH542.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH543=new BMap.Polygon([new BMap.Point(113.048176,22.903251),
new BMap.Point(113.048309,22.903333),
new BMap.Point(113.048472,22.903048),
new BMap.Point(113.048328,22.902985),
new BMap.Point(113.048176,22.903251),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH543);  
var  NH543info='九江区域仙琪家具厂<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:48<br>已覆盖楼盘入户方式:穿孔';
NH543.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH543info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH543.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH544=new BMap.Polygon([new BMap.Point(112.966206,22.866733),
new BMap.Point(112.966057,22.86741),
new BMap.Point(112.966224,22.867412),
new BMap.Point(112.966437,22.866556),
new BMap.Point(112.966347,22.866544),
new BMap.Point(112.966307,22.866598),
new BMap.Point(112.966158,22.866525),
new BMap.Point(112.966099,22.866672),
new BMap.Point(112.966206,22.866733),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH544);  
var  NH544info='九江区域佛山市大明家具有限公司<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 92<br>已覆盖楼盘入户方式:穿孔';
NH544.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH544info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH544.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH545=new BMap.Polygon([new BMap.Point(113.048159,22.912289),
new BMap.Point(113.048947,22.913252),
new BMap.Point(113.049088,22.913156),
new BMap.Point(113.048283,22.912162),
new BMap.Point(113.048159,22.912289),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH545);  
var  NH545info='九江区域沙头工业园公寓<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数:228<br>已覆盖楼盘入户方式:明线+线槽、穿孔、';
NH545.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH545info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH545.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH546=new BMap.Polygon([new BMap.Point(112.960819,22.869422),
new BMap.Point(112.960815,22.869501),
new BMap.Point(112.962119,22.869392),
new BMap.Point(112.962094,22.869312),
new BMap.Point(112.960819,22.869422),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH546);  
var  NH546info='九江区域中国铁物华冶佛山钢材加工有限公司<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 218<br>已覆盖楼盘入户方式:穿孔';
NH546.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH546info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH546.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH547=new BMap.Polygon([new BMap.Point(112.954839,22.877553),
new BMap.Point(112.954777,22.877769),
new BMap.Point(112.955194,22.87785),
new BMap.Point(112.955311,22.877433),
new BMap.Point(112.955029,22.877395),
new BMap.Point(112.954839,22.877553),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH547);  
var  NH547info='九江区域南海永恒头盔制造有限公司<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 190<br>已覆盖楼盘入户方式:原已入户';
NH547.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH547info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH547.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH548=new BMap.Polygon([new BMap.Point(112.936683,22.87883),
new BMap.Point(112.936696,22.878943),
new BMap.Point(112.938081,22.878568),
new BMap.Point(112.938016,22.87847),
new BMap.Point(112.936683,22.87883),
new BMap.Point(112.936739,22.880863),
new BMap.Point(112.936778,22.881073),
new BMap.Point(112.93798,22.880748),
new BMap.Point(112.937906,22.88052),
new BMap.Point(112.936739,22.880863),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH548);  
var  NH548info='九江区域佛山市伽蓝洁具有限公司<br>佛山市伽蓝洁具有限公司<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数: 350<br>已覆盖楼盘入户方式:原已入户、穿孔';
NH548.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH548info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH548.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH549=new BMap.Polygon([new BMap.Point(112.945096,22.873821),
new BMap.Point(112.945355,22.87373),
new BMap.Point(112.945218,22.87332),
new BMap.Point(112.94496,22.873407),
new BMap.Point(112.945096,22.873821),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH549);  
var  NH549info='九江区域丽星家居宿舍楼<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 225<br>已覆盖楼盘入户方式:穿孔';
NH549.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH549info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH549.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH550=new BMap.Polygon([new BMap.Point(112.946314,22.881926),
new BMap.Point(112.946482,22.882354),
new BMap.Point(112.94707,22.882252),
new BMap.Point(112.946937,22.881795),
new BMap.Point(112.946314,22.881926),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH550);  
var  NH550info='九江区域施华洛五金家具厂宿舍楼<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 3<br>覆盖户数: 126<br>已覆盖楼盘入户方式:原已入户、明线+线槽、穿孔';
NH550.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH550info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH550.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH551=new BMap.Polygon([new BMap.Point(112.985455,22.842049),
new BMap.Point(112.985671,22.842556),
new BMap.Point(112.987619,22.842024),
new BMap.Point(112.986797,22.839349),
new BMap.Point(112.986361,22.839528),
new BMap.Point(112.986711,22.841554),
new BMap.Point(112.985455,22.842049),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH551);  
var  NH551info='九江区域九江誉江华府<br>微区域内楼盘类型:封闭式楼盘<br>楼盘结构:中层<br>覆盖栋数:8<br>覆盖户数:846<br>已覆盖楼盘入户方式:穿孔';
NH551.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH551info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH551.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH552=new BMap.Polygon([new BMap.Point(113.056175,22.92098),
new BMap.Point(113.05631,22.920885),
new BMap.Point(113.056039,22.920557),
new BMap.Point(113.055903,22.920652),
new BMap.Point(113.056175,22.92098),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH552);  
var  NH552info='九江区域佛山市顺德区华友物流有限公司<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:256<br>已覆盖楼盘入户方式:穿孔';
NH552.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH552info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH552.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH553=new BMap.Polygon([new BMap.Point(113.015281,22.874979),
new BMap.Point(113.015408,22.875796),
new BMap.Point(113.016092,22.875278),
new BMap.Point(113.017366,22.873844),
new BMap.Point(113.016991,22.873431),
new BMap.Point(113.015678,22.875244),
new BMap.Point(113.015281,22.874979),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH553);  
var  NH553info='九江区域广佛壹号商贸物流城<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 290<br>已覆盖楼盘入户方式:原已入户、穿孔';
NH553.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH553info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH553.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH554=new BMap.Polygon([new BMap.Point(113.008397,22.86147),
new BMap.Point(113.008214,22.862404),
new BMap.Point(113.009137,22.862556),
new BMap.Point(113.009236,22.862005),
new BMap.Point(113.011931,22.861934),
new BMap.Point(113.011913,22.860296),
new BMap.Point(113.011865,22.860053),
new BMap.Point(113.010176,22.859839),
new BMap.Point(113.009828,22.860926),
new BMap.Point(113.009652,22.861531),
new BMap.Point(113.009226,22.861636),
new BMap.Point(113.008397,22.86147),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH554);  
var  NH554info='九江区域九江上北市场<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 45<br>覆盖户数: 645<br>已覆盖楼盘入户方式:穿孔';
NH554.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH554info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH554.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH555=new BMap.Polygon([new BMap.Point(113.007289,22.864494),
new BMap.Point(113.007347,22.865135),
new BMap.Point(113.00907,22.865198),
new BMap.Point(113.009071,22.864834),
new BMap.Point(113.009485,22.86483),
new BMap.Point(113.009427,22.863243),
new BMap.Point(113.009217,22.863217),
new BMap.Point(113.009126,22.864505),
new BMap.Point(113.007289,22.864494),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH555);  
var  NH555info='九江区域九江梅圳社区<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 7<br>覆盖户数: 440<br>已覆盖楼盘入户方式:穿孔';
NH555.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH555info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH555.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH556=new BMap.Polygon([new BMap.Point(113.014019,22.856546),
new BMap.Point(113.013955,22.856765),
new BMap.Point(113.014162,22.856807),
new BMap.Point(113.014208,22.856591),
new BMap.Point(113.014019,22.856546),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH556);  
var  NH556info='九江区域佛山市南海丽景酒店<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数: 45<br>已覆盖楼盘入户方式:穿孔';
NH556.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH556info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH556.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH557=new BMap.Polygon([new BMap.Point(113.039822,22.824536),
new BMap.Point(113.042474,22.821786),
new BMap.Point(113.043628,22.821188),
new BMap.Point(113.043915,22.820839),
new BMap.Point(113.044873,22.820886),
new BMap.Point(113.044832,22.820563),
new BMap.Point(113.044377,22.82045),
new BMap.Point(113.044454,22.819918),
new BMap.Point(113.04267,22.819887),
new BMap.Point(113.042656,22.820033),
new BMap.Point(113.042446,22.820654),
new BMap.Point(113.041115,22.822205),
new BMap.Point(113.039387,22.824261),
new BMap.Point(113.039822,22.824536),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH557);  
var  NH557info='九江区域九江上东下东电器市场<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:300<br>覆盖户数:1711<br>已覆盖楼盘入户方式:穿孔';
NH557.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH557info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH557.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH558=new BMap.Polygon([new BMap.Point(113.014745,22.842817),
new BMap.Point(113.015155,22.843133),
new BMap.Point(113.017384,22.840165),
new BMap.Point(113.020676,22.837328),
new BMap.Point(113.021548,22.836789),
new BMap.Point(113.021047,22.835974),
new BMap.Point(113.019782,22.836859),
new BMap.Point(113.017842,22.838756),
new BMap.Point(113.016646,22.83976),
new BMap.Point(113.015485,22.841386),
new BMap.Point(113.015319,22.841979),
new BMap.Point(113.014745,22.842817),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH558);  
var  NH558info='九江区域九江太平社区<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:220<br>覆盖户数:1600<br>已覆盖楼盘入户方式:穿孔';
NH558.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH558info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH558.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH559=new BMap.Polygon([new BMap.Point(113.015793,22.842576),
new BMap.Point(113.016863,22.843197),
new BMap.Point(113.021873,22.837754),
new BMap.Point(113.021566,22.83729),
new BMap.Point(113.019748,22.838423),
new BMap.Point(113.018466,22.839751),
new BMap.Point(113.017351,22.840812),
new BMap.Point(113.016921,22.841149),
new BMap.Point(113.015972,22.842354),
new BMap.Point(113.015793,22.842576),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH559);  
var  NH559info='九江区域九江儒林社区<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:150<br>覆盖户数:1511<br>已覆盖楼盘入户方式:穿孔';
NH559.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH559info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH559.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH560=new BMap.Polygon([new BMap.Point(113.006639,22.838448),
new BMap.Point(113.007434,22.838977),
new BMap.Point(113.007511,22.838845),
new BMap.Point(113.006718,22.838354),
new BMap.Point(113.006639,22.838448),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH560);  
var  NH560info='九江区域九江上西洛浦路<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:192<br>已覆盖楼盘入户方式:穿孔';
NH560.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH560info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH560.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH561=new BMap.Polygon([new BMap.Point(113.00529,22.837625),
new BMap.Point(113.005879,22.838041),
new BMap.Point(113.006085,22.837755),
new BMap.Point(113.005522,22.837391),
new BMap.Point(113.00529,22.837625),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH561);  
var  NH561info='九江区域金辉名居<br>微区域内楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:3<br>覆盖户数:230<br>已覆盖楼盘入户方式:穿孔';
NH561.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH561info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH561.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH562=new BMap.Polygon([new BMap.Point(112.996649,22.839851),
new BMap.Point(112.996749,22.840188),
new BMap.Point(112.997529,22.83998),
new BMap.Point(112.997402,22.83959),
new BMap.Point(112.996649,22.839851),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH562);  
var  NH562info='九江区域盈信御海名筑<br>微区域内楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:111<br>已覆盖楼盘入户方式:原已入户';
NH562.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH562info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH562.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH563=new BMap.Polygon([new BMap.Point(112.993631,22.841407),
new BMap.Point(112.993911,22.842096),
new BMap.Point(112.994317,22.841982),
new BMap.Point(112.994136,22.841234),
new BMap.Point(112.993631,22.841407),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH563);  
var  NH563info='九江区域九江高逸华府<br>微区域内楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:2<br>覆盖户数:222<br>已覆盖楼盘入户方式:穿孔';
NH563.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH563info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH563.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH564=new BMap.Polygon([new BMap.Point(113.001216,22.837222),
new BMap.Point(113.000456,22.837504),
new BMap.Point(113.000737,22.838358),
new BMap.Point(113.001549,22.838045),
new BMap.Point(113.001216,22.837222),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH564);  
var  NH564info='九江区域江丰名苑<br>微区域内楼盘类型:封闭式楼盘<br>楼盘结构:低层<br>覆盖栋数:10<br>覆盖户数:100<br>已覆盖楼盘入户方式:穿孔';
NH564.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH564info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH564.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH565=new BMap.Polygon([new BMap.Point(112.996374,22.839127),
new BMap.Point(112.996274,22.838898),
new BMap.Point(112.995986,22.838998),
new BMap.Point(112.996091,22.839215),
new BMap.Point(112.996374,22.839127),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH565);  
var  NH565info='九江区域九江江滨社区出租屋<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数:1<br>覆盖户数:60<br>已覆盖楼盘入户方式:穿孔';
NH565.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH565info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH565.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH566=new BMap.Polygon([new BMap.Point(113.014299,22.841047),
new BMap.Point(113.015539,22.839488),
new BMap.Point(113.016001,22.837909),
new BMap.Point(113.014757,22.837088),
new BMap.Point(113.013624,22.837647),
new BMap.Point(113.012405,22.839351),
new BMap.Point(113.014299,22.841047),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH566);  
var  NH566info='九江区域佛山市南海区九江下西村委<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:500<br>覆盖户数:1200<br>已覆盖楼盘入户方式:原已入户';
NH566.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH566info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH566.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH567=new BMap.Polygon([new BMap.Point(113.02043,22.834892),
new BMap.Point(113.021922,22.836548),
new BMap.Point(113.02424,22.835046),
new BMap.Point(113.023642,22.834129),
new BMap.Point(113.022945,22.83427),
new BMap.Point(113.022583,22.833806),
new BMap.Point(113.022332,22.833495),
new BMap.Point(113.021617,22.833665),
new BMap.Point(113.021857,22.834193),
new BMap.Point(113.022234,22.834152),
new BMap.Point(113.022088,22.834429),
new BMap.Point(113.021242,22.83456),
new BMap.Point(113.02043,22.834892),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH567);  
var  NH567info='九江区域九江下西万寿村<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:180<br>覆盖户数:915<br>已覆盖楼盘入户方式:';
NH567.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH567info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH567.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH568=new BMap.Polygon([new BMap.Point(113.03365,22.921068),
new BMap.Point(113.034437,22.920516),
new BMap.Point(113.033745,22.919432),
new BMap.Point(113.033232,22.919632),
new BMap.Point(113.032665,22.919989),
new BMap.Point(113.032059,22.92071),
new BMap.Point(113.032447,22.921263),
new BMap.Point(113.032838,22.921154),
new BMap.Point(113.033066,22.921294),
new BMap.Point(113.03365,22.921068),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH568);  
var  NH568info='九江区域沙头青叟新村<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 50<br>覆盖户数: 314<br>已覆盖楼盘入户方式:';
NH568.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH568info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH568.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH569=new BMap.Polygon([new BMap.Point(113.031765,22.923631),
new BMap.Point(113.032803,22.92301),
new BMap.Point(113.032639,22.92277),
new BMap.Point(113.032424,22.922916),
new BMap.Point(113.031668,22.923356),
new BMap.Point(113.031765,22.923631),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH569);  
var  NH569info='九江区域沙头向荣楼<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数: 2<br>覆盖户数: 50<br>已覆盖楼盘入户方式:';
NH569.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH569info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH569.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH570=new BMap.Polygon([new BMap.Point(113.048903,22.902886),
new BMap.Point(113.048337,22.903875),
new BMap.Point(113.048528,22.903982),
new BMap.Point(113.049077,22.903001),
new BMap.Point(113.048903,22.902886),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH570);  
var  NH570info='九江区域志涛家具厂<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:80<br>已覆盖楼盘入户方式:穿孔';
NH570.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH570info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH570.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH571=new BMap.Polygon([new BMap.Point(113.021452,22.828965),
new BMap.Point(113.020412,22.829875),
new BMap.Point(113.020685,22.830122),
new BMap.Point(113.021354,22.830125),
new BMap.Point(113.022207,22.830052),
new BMap.Point(113.022417,22.829884),
new BMap.Point(113.023343,22.829387),
new BMap.Point(113.023309,22.828879),
new BMap.Point(113.022562,22.828519),
new BMap.Point(113.021846,22.829002),
new BMap.Point(113.021452,22.828965),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH571);  
var  NH571info='九江区域九江职业技术学院<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 4<br>覆盖户数: 684<br>已覆盖楼盘入户方式:穿孔';
NH571.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH571info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH571.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH572=new BMap.Polygon([new BMap.Point(113.015513,22.898455),
new BMap.Point(113.015875,22.898452),
new BMap.Point(113.016028,22.897697),
new BMap.Point(113.016401,22.897696),
new BMap.Point(113.016368,22.896564),
new BMap.Point(113.015481,22.896535),
new BMap.Point(113.015513,22.898455),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH572);  
var  NH572info='九江区域金龙恒家具有限公司<br>微区域内楼盘类型:集团宿舍<br>楼盘结构:低层<br>覆盖栋数: 1<br>覆盖户数:150<br>已覆盖楼盘入户方式:穿孔、明线+线槽';
NH572.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH572info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH572.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH573=new BMap.Polygon([new BMap.Point(113.046463,22.896295),
new BMap.Point(113.044069,22.899385),
new BMap.Point(113.045314,22.899925),
new BMap.Point(113.045449,22.899739),
new BMap.Point(113.045144,22.89933),
new BMap.Point(113.045663,22.898948),
new BMap.Point(113.046741,22.899694),
new BMap.Point(113.047149,22.898978),
new BMap.Point(113.046985,22.89808),
new BMap.Point(113.047284,22.897511),
new BMap.Point(113.047457,22.896556),
new BMap.Point(113.046982,22.896296),
new BMap.Point(113.046463,22.896295),],  {strokeColor:'green', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'green'});
map.addOverlay(NH573);  
var  NH573info='九江区域九江沙头南金社区明星村<br>微区域内楼盘类型:城中村<br>楼盘结构:低层<br>覆盖栋数:996<br>覆盖户数:3430<br>已覆盖楼盘入户方式:穿孔、明线+其他';
NH573.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH573info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH573.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH574=new BMap.Polygon([new BMap.Point(113.131888,23.260929),
new BMap.Point(113.133412,23.262049),
new BMap.Point(113.134413,23.261228),
new BMap.Point(113.132449,23.260177),
new BMap.Point(113.131936,23.260903),
new BMap.Point(113.131888,23.260929),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH574);  
var  NH574info='里水区域海畔花园<br>暂无';
NH574.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH574info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH574.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH575=new BMap.Polygon([new BMap.Point(113.163236,23.204497),
new BMap.Point(113.1639,23.204734),
new BMap.Point(113.164226,23.204138),
new BMap.Point(113.163516,23.203859),
new BMap.Point(113.163246,23.204467),
new BMap.Point(113.163236,23.204497),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH575);  
var  NH575info='里水区域里水钻石苑<br>暂无';
NH575.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH575info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH575.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH576=new BMap.Polygon([new BMap.Point(113.163828,23.203091),
new BMap.Point(113.164537,23.203337),
new BMap.Point(113.164879,23.202674),
new BMap.Point(113.164166,23.202458),
new BMap.Point(113.163828,23.203091),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH576);  
var  NH576info='里水区域里水星辉苑<br>暂无';
NH576.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH576info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH576.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH577=new BMap.Polygon([new BMap.Point(113.198677,23.196127),
new BMap.Point(113.20057,23.194152),
new BMap.Point(113.199436,23.193442),
new BMap.Point(113.197788,23.19456),
new BMap.Point(113.198662,23.196115),
new BMap.Point(113.198677,23.196127),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH577);  
var  NH577info='里水区域时代糖果二期雅苑<br>暂无';
NH577.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH577info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH577.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH578=new BMap.Polygon([new BMap.Point(113.147178,23.176334),
new BMap.Point(113.148796,23.174843),
new BMap.Point(113.15205,23.175877),
new BMap.Point(113.152512,23.173451),
new BMap.Point(113.151141,23.172454),
new BMap.Point(113.150128,23.173909),
new BMap.Point(113.147512,23.173004),
new BMap.Point(113.14576,23.175613),
new BMap.Point(113.147178,23.176334),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH578);  
var  NH578info='里水区域甘蕉上街村<br>暂无';
NH578.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH578info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH578.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH579=new BMap.Polygon([new BMap.Point(113.1541,23.186281),
new BMap.Point(113.155371,23.186014),
new BMap.Point(113.155607,23.183057),
new BMap.Point(113.154338,23.181905),
new BMap.Point(113.153031,23.18267),
new BMap.Point(113.1541,23.186281),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH579);  
var  NH579info='里水区域甘焦建星村<br>暂无';
NH579.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH579info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH579.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH580=new BMap.Polygon([new BMap.Point(113.146654,23.180077),
new BMap.Point(113.151554,23.178965),
new BMap.Point(113.152541,23.176242),
new BMap.Point(113.149063,23.174924),
new BMap.Point(113.147447,23.17629),
new BMap.Point(113.146654,23.180077),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH580);  
var  NH580info='里水区域甘蕉和同村<br>暂无';
NH580.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH580info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH580.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH581=new BMap.Polygon([new BMap.Point(113.177679,23.166109),
new BMap.Point(113.178867,23.165223),
new BMap.Point(113.17803,23.164592),
new BMap.Point(113.177393,23.165154),
new BMap.Point(113.177369,23.165171),
new BMap.Point(113.177358,23.165193),
new BMap.Point(113.177679,23.166109),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH581);  
var  NH581info='里水区域发电厂<br>暂无';
NH581.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH581info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH581.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH582=new BMap.Polygon([new BMap.Point(113.172542,23.181898),
new BMap.Point(113.174587,23.182068),
new BMap.Point(113.174884,23.179824),
new BMap.Point(113.172828,23.179622),
new BMap.Point(113.172542,23.181865),
new BMap.Point(113.172542,23.181898),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH582);  
var  NH582info='里水区域合亿宿舍二期<br>暂无';
NH582.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH582info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH582.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH583=new BMap.Polygon([new BMap.Point(113.12259,23.222762),
new BMap.Point(113.12543,23.223734),
new BMap.Point(113.131756,23.223405),
new BMap.Point(113.131215,23.221024),
new BMap.Point(113.131884,23.217113),
new BMap.Point(113.129488,23.217666),
new BMap.Point(113.127218,23.216427),
new BMap.Point(113.122737,23.217999),
new BMap.Point(113.122103,23.220385),
new BMap.Point(113.12259,23.222762),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH583);  
var  NH583info='里水区域麻奢村<br>暂无';
NH583.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH583info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH583.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH584=new BMap.Polygon([new BMap.Point(113.167483,23.206112),
new BMap.Point(113.170285,23.204955),
new BMap.Point(113.170694,23.202884),
new BMap.Point(113.167559,23.202956),
new BMap.Point(113.167504,23.206012),
new BMap.Point(113.167483,23.206072),
new BMap.Point(113.167483,23.206112),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH584);  
var  NH584info='里水区域里水新兴社区<br>暂无';
NH584.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH584info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH584.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH585=new BMap.Polygon([new BMap.Point(113.163106,23.205589),
new BMap.Point(113.163708,23.20559),
new BMap.Point(113.164033,23.204938),
new BMap.Point(113.163006,23.204635),
new BMap.Point(113.162679,23.205433),
new BMap.Point(113.162679,23.205463),
new BMap.Point(113.163106,23.205589),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH585);  
var  NH585info='里水区域星御名都<br>暂无';
NH585.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH585info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH585.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH586=new BMap.Polygon([new BMap.Point(113.143953,23.252564),
new BMap.Point(113.145889,23.252676),
new BMap.Point(113.145931,23.250814),
new BMap.Point(113.145088,23.250689),
new BMap.Point(113.143999,23.252465),
new BMap.Point(113.143953,23.252564),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH586);  
var  NH586info='里水区域嘉怡名居<br>暂无';
NH586.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH586info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH586.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH587=new BMap.Polygon([new BMap.Point(113.196916,23.116427),
new BMap.Point(113.197049,23.11646),
new BMap.Point(113.197117,23.116058),
new BMap.Point(113.196634,23.11607),
new BMap.Point(113.196604,23.116254),
new BMap.Point(113.196916,23.116427),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH587);  
var  NH587info='黄岐区域中南金珀顿<br>暂无';
NH587.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH587info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH587.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH588=new BMap.Polygon([new BMap.Point(113.200406,23.125957),
new BMap.Point(113.20398,23.125601),
new BMap.Point(113.203882,23.121811),
new BMap.Point(113.199598,23.122485),
new BMap.Point(113.200406,23.125957),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH588);  
var  NH588info='黄岐区域黄岐岐东村<br>暂无';
NH588.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH588info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH588.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH589=new BMap.Polygon([new BMap.Point(113.204953,23.123523),
new BMap.Point(113.209011,23.124236),
new BMap.Point(113.209044,23.123022),
new BMap.Point(113.206229,23.121968),
new BMap.Point(113.204979,23.122007),
new BMap.Point(113.204953,23.123523),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH589);  
var  NH589info='黄岐区域黄岐罗村村<br>暂无';
NH589.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH589info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH589.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH590=new BMap.Polygon([new BMap.Point(113.174852,23.127125),
new BMap.Point(113.177801,23.126722),
new BMap.Point(113.178329,23.122979),
new BMap.Point(113.176122,23.121297),
new BMap.Point(113.174208,23.121669),
new BMap.Point(113.174852,23.127125),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH590);  
var  NH590info='黄岐区域江心新村<br>暂无';
NH590.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH590info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH590.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH591=new BMap.Polygon([new BMap.Point(113.19724,23.122166),
new BMap.Point(113.198316,23.122136),
new BMap.Point(113.197872,23.120087),
new BMap.Point(113.197872,23.120059),
new BMap.Point(113.196781,23.120295),
new BMap.Point(113.19724,23.122166),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH591);  
var  NH591info='黄岐区域岐南新村<br>暂无';
NH591.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH591info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH591.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH592=new BMap.Polygon([new BMap.Point(113.187169,23.116206),
new BMap.Point(113.189555,23.116215),
new BMap.Point(113.189178,23.111663),
new BMap.Point(113.186844,23.112309),
new BMap.Point(113.187169,23.116206),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH592);  
var  NH592info='黄岐区域黄岐茶博城<br>暂无';
NH592.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH592info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH592.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH593=new BMap.Polygon([new BMap.Point(113.183386,23.139746),
new BMap.Point(113.186598,23.139615),
new BMap.Point(113.189511,23.135509),
new BMap.Point(113.187056,23.136065),
new BMap.Point(113.18632,23.1367),
new BMap.Point(113.183535,23.137589),
new BMap.Point(113.183475,23.137634),
new BMap.Point(113.183427,23.137657),
new BMap.Point(113.183386,23.13968),
new BMap.Point(113.183386,23.139746),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH593);  
var  NH593info='黄岐区域黄岐渔业村<br>暂无';
NH593.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH593info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH593.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH594=new BMap.Polygon([new BMap.Point(113.180102,23.139635),
new BMap.Point(113.180964,23.139627),
new BMap.Point(113.180974,23.13958),
new BMap.Point(113.183109,23.137467),
new BMap.Point(113.183165,23.136233),
new BMap.Point(113.182316,23.135594),
new BMap.Point(113.178978,23.136709),
new BMap.Point(113.180102,23.139635),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH594);  
var  NH594info='黄岐区域名雅花园<br>暂无';
NH594.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH594info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH594.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH595=new BMap.Polygon([new BMap.Point(113.189665,23.110828),
new BMap.Point(113.190336,23.110804),
new BMap.Point(113.190301,23.10981),
new BMap.Point(113.189593,23.109888),
new BMap.Point(113.189665,23.110828),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH595);  
var  NH595info='黄岐区域大转湾装饰材料商贸大厦<br>暂无';
NH595.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH595info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH595.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH596=new BMap.Polygon([new BMap.Point(113.184732,23.097282),
new BMap.Point(113.184094,23.095242),
new BMap.Point(113.184008,23.095148),
new BMap.Point(113.18148,23.092655),
new BMap.Point(113.180025,23.094253),
new BMap.Point(113.179106,23.096227),
new BMap.Point(113.180743,23.096682),
new BMap.Point(113.180931,23.097893),
new BMap.Point(113.182947,23.098717),
new BMap.Point(113.184732,23.097282),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH596);  
var  NH596info='盐步区域六村社区<br>暂无';
NH596.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH596info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH596.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH597=new BMap.Polygon([new BMap.Point(113.199847,23.097032),
new BMap.Point(113.200369,23.097105),
new BMap.Point(113.200427,23.096634),
new BMap.Point(113.199967,23.096616),
new BMap.Point(113.199851,23.096978),
new BMap.Point(113.199847,23.097032),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH597);  
var  NH597info='盐步区域雅翠学校<br>暂无';
NH597.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH597info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH597.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH598=new BMap.Polygon([new BMap.Point(113.185553,23.099888),
new BMap.Point(113.186336,23.099993),
new BMap.Point(113.186321,23.099104),
new BMap.Point(113.185659,23.098938),
new BMap.Point(113.185553,23.099888),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH598);  
var  NH598info='盐步区域晖景楼<br>暂无';
NH598.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH598info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH598.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH599=new BMap.Polygon([new BMap.Point(113.213266,23.100257),
new BMap.Point(113.215469,23.100034),
new BMap.Point(113.215507,23.099543),
new BMap.Point(113.21328,23.099842),
new BMap.Point(113.213272,23.100244),
new BMap.Point(113.213266,23.100257),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH599);  
var  NH599info='盐步区域碧翠苑<br>暂无';
NH599.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH599info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH599.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH600=new BMap.Polygon([new BMap.Point(113.210344,23.103178),
new BMap.Point(113.213285,23.102963),
new BMap.Point(113.213195,23.10055),
new BMap.Point(113.213195,23.100527),
new BMap.Point(113.210259,23.101104),
new BMap.Point(113.210341,23.103051),
new BMap.Point(113.210344,23.103178),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH600);  
var  NH600info='盐步区域东秀北<br>暂无';
NH600.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH600info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH600.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH601=new BMap.Polygon([new BMap.Point(113.214301,23.099569),
new BMap.Point(113.21821,23.099363),
new BMap.Point(113.218729,23.097658),
new BMap.Point(113.215125,23.096935),
new BMap.Point(113.214301,23.099569),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH601);  
var  NH601info='盐步区域东秀南<br>暂无';
NH601.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH601info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH601.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH602=new BMap.Polygon([new BMap.Point(113.196783,23.092579),
new BMap.Point(113.199656,23.092912),
new BMap.Point(113.19874,23.09143),
new BMap.Point(113.197213,23.090903),
new BMap.Point(113.196783,23.09253),
new BMap.Point(113.196783,23.092579),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH602);  
var  NH602info='盐步区域河东南井<br>暂无';
NH602.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH602info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH602.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH603=new BMap.Polygon([new BMap.Point(113.196793,23.098234),
new BMap.Point(113.200074,23.098639),
new BMap.Point(113.199357,23.096789),
new BMap.Point(113.19938,23.095795),
new BMap.Point(113.197274,23.095716),
new BMap.Point(113.196793,23.098234),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH603);  
var  NH603info='盐步区域河东社区<br>暂无';
NH603.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH603info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH603.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH604=new BMap.Polygon([new BMap.Point(113.18634,23.105836),
new BMap.Point(113.188364,23.105751),
new BMap.Point(113.191435,23.10382),
new BMap.Point(113.189274,23.102053),
new BMap.Point(113.187196,23.101817),
new BMap.Point(113.184264,23.10522),
new BMap.Point(113.18634,23.105836),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH604);  
var  NH604info='盐步区域虎榜社区<br>暂无';
NH604.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH604info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH604.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH605=new BMap.Polygon([new BMap.Point(113.183562,23.090286),
new BMap.Point(113.185919,23.089909),
new BMap.Point(113.18689,23.087416),
new BMap.Point(113.185526,23.085673),
new BMap.Point(113.183733,23.086756),
new BMap.Point(113.183083,23.085478),
new BMap.Point(113.181507,23.088077),
new BMap.Point(113.183562,23.090286),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH605);  
var  NH605info='盐步区域华圣新村<br>暂无';
NH605.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH605info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH605.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH606=new BMap.Polygon([new BMap.Point(113.17338,23.105577),
new BMap.Point(113.177274,23.107317),
new BMap.Point(113.178178,23.104439),
new BMap.Point(113.174225,23.10295),
new BMap.Point(113.17338,23.105524),
new BMap.Point(113.17338,23.105577),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH606);  
var  NH606info='盐步区域联安隔海<br>暂无';
NH606.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH606info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH606.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH607=new BMap.Polygon([new BMap.Point(113.164552,23.115125),
new BMap.Point(113.168341,23.116053),
new BMap.Point(113.167626,23.112925),
new BMap.Point(113.164895,23.112661),
new BMap.Point(113.164552,23.115125),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH607);  
var  NH607info='盐步区域联安关边<br>暂无';
NH607.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH607info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH607.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH608=new BMap.Polygon([new BMap.Point(113.166518,23.106425),
new BMap.Point(113.169824,23.107163),
new BMap.Point(113.17234,23.104861),
new BMap.Point(113.172496,23.102588),
new BMap.Point(113.167689,23.102186),
new BMap.Point(113.166518,23.106425),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH608);  
var  NH608info='盐步区域联安汇龙<br>暂无';
NH608.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH608info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH608.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH609=new BMap.Polygon([new BMap.Point(113.174337,23.097527),
new BMap.Point(113.179426,23.096454),
new BMap.Point(113.180243,23.0943),
new BMap.Point(113.179257,23.093065),
new BMap.Point(113.174505,23.094287),
new BMap.Point(113.174336,23.09741),
new BMap.Point(113.174337,23.097527),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH609);  
var  NH609info='盐步区域沙涌社区<br>暂无';
NH609.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH609info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH609.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH610=new BMap.Polygon([new BMap.Point(113.158709,23.099285),
new BMap.Point(113.160115,23.099758),
new BMap.Point(113.162592,23.098591),
new BMap.Point(113.161913,23.09726),
new BMap.Point(113.16362,23.094293),
new BMap.Point(113.16153,23.093771),
new BMap.Point(113.158385,23.094893),
new BMap.Point(113.159044,23.096578),
new BMap.Point(113.158709,23.099285),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH610);  
var  NH610info='盐步区域颜边社区<br>暂无';
NH610.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH610info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH610.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH611=new BMap.Polygon([new BMap.Point(113.174047,23.120532),
new BMap.Point(113.177898,23.119593),
new BMap.Point(113.177421,23.118307),
new BMap.Point(113.176971,23.116323),
new BMap.Point(113.173514,23.116945),
new BMap.Point(113.174047,23.120532),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH611);  
var  NH611info='盐步区域横江旧村<br>暂无';
NH611.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH611info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH611.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH612=new BMap.Polygon([new BMap.Point(113.173059,23.113746),
new BMap.Point(113.174495,23.113088),
new BMap.Point(113.173891,23.112291),
new BMap.Point(113.172723,23.112656),
new BMap.Point(113.173059,23.113746),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH612);  
var  NH612info='盐步区域横江上白泥村<br>暂无';
NH612.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH612info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH612.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH613=new BMap.Polygon([new BMap.Point(113.169834,23.114689),
new BMap.Point(113.170711,23.115093),
new BMap.Point(113.172287,23.113969),
new BMap.Point(113.171911,23.112703),
new BMap.Point(113.170021,23.11285),
new BMap.Point(113.168906,23.11334),
new BMap.Point(113.169245,23.114391),
new BMap.Point(113.169834,23.114689),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH613);  
var  NH613info='盐步区域横江下白泥村<br>暂无';
NH613.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH613info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH613.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH614=new BMap.Polygon([new BMap.Point(113.171085,23.120657),
new BMap.Point(113.173064,23.12044),
new BMap.Point(113.172702,23.117334),
new BMap.Point(113.170976,23.117657),
new BMap.Point(113.170795,23.119975),
new BMap.Point(113.171085,23.120657),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH614);  
var  NH614info='盐步区域横江瑶珍村<br>暂无';
NH614.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH614info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH614.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH615=new BMap.Polygon([new BMap.Point(113.180615,23.103724),
new BMap.Point(113.181358,23.103738),
new BMap.Point(113.181629,23.102951),
new BMap.Point(113.180928,23.10279),
new BMap.Point(113.180615,23.103724),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH615);  
var  NH615info='盐步区域雅居轩<br>暂无';
NH615.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH615info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH615.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH616=new BMap.Polygon([new BMap.Point(113.183699,23.099752),
new BMap.Point(113.184505,23.099818),
new BMap.Point(113.18487,23.098662),
new BMap.Point(113.183949,23.098667),
new BMap.Point(113.183699,23.099752),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH616);  
var  NH616info='盐步区域富裕景花园<br>暂无';
NH616.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH616info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH616.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH617=new BMap.Polygon([new BMap.Point(113.182532,23.101784),
new BMap.Point(113.183428,23.101966),
new BMap.Point(113.183555,23.101607),
new BMap.Point(113.182695,23.101381),
new BMap.Point(113.182532,23.101784),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH617);  
var  NH617info='盐步区域百利大厦<br>暂无';
NH617.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH617info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH617.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH618=new BMap.Polygon([new BMap.Point(113.18453,23.102785),
new BMap.Point(113.185539,23.102938),
new BMap.Point(113.185675,23.102711),
new BMap.Point(113.184712,23.102415),
new BMap.Point(113.18453,23.102785),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH618);  
var  NH618info='盐步区域嘉禾居<br>暂无';
NH618.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH618info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH618.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH619=new BMap.Polygon([new BMap.Point(113.182768,23.104635),
new BMap.Point(113.183429,23.104743),
new BMap.Point(113.183561,23.104293),
new BMap.Point(113.183564,23.104293),
new BMap.Point(113.182927,23.104164),
new BMap.Point(113.182768,23.104635),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH619);  
var  NH619info='盐步区域骏逸居<br>暂无';
NH619.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH619info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH619.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH620=new BMap.Polygon([new BMap.Point(113.186387,23.095274),
new BMap.Point(113.186946,23.095097),
new BMap.Point(113.186762,23.0945),
new BMap.Point(113.18627,23.094633),
new BMap.Point(113.186387,23.095274),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH620);  
var  NH620info='盐步区域富逸居<br>暂无';
NH620.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH620info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH620.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH621=new BMap.Polygon([new BMap.Point(113.18291,23.101374),
new BMap.Point(113.183534,23.101531),
new BMap.Point(113.183644,23.101236),
new BMap.Point(113.183018,23.101091),
new BMap.Point(113.18291,23.101374),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH621);  
var  NH621info='盐步区域骏颖居<br>暂无';
NH621.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH621info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH621.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH622=new BMap.Polygon([new BMap.Point(113.186976,23.095039),
new BMap.Point(113.187402,23.094876),
new BMap.Point(113.187231,23.094336),
new BMap.Point(113.186821,23.0945),
new BMap.Point(113.186976,23.095039),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH622);  
var  NH622info='盐步区域骏怡居<br>暂无';
NH622.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH622info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH622.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH623=new BMap.Polygon([new BMap.Point(113.18496,23.100525),
new BMap.Point(113.185729,23.100676),
new BMap.Point(113.185983,23.100078),
new BMap.Point(113.185155,23.099937),
new BMap.Point(113.18496,23.100525),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH623);  
var  NH623info='盐步区域三河中心<br>暂无';
NH623.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH623info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH623.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH624=new BMap.Polygon([new BMap.Point(113.217092,23.026813),
new BMap.Point(113.217487,23.026882),
new BMap.Point(113.217554,23.026415),
new BMap.Point(113.217166,23.026331),
new BMap.Point(113.217092,23.026813),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH624);  
var  NH624info='平洲区域平洲玉器片料大楼<br>暂无';
NH624.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH624info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH624.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH625=new BMap.Polygon([new BMap.Point(113.200151,23.039983),
new BMap.Point(113.201371,23.040308),
new BMap.Point(113.201741,23.03903),
new BMap.Point(113.200629,23.038784),
new BMap.Point(113.200165,23.039943),
new BMap.Point(113.200151,23.039983),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH625);  
var  NH625info='平洲区域大德居委<br>暂无';
NH625.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH625info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH625.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH626=new BMap.Polygon([new BMap.Point(113.199135,23.053642),
new BMap.Point(113.195543,23.045999),
new BMap.Point(113.193478,23.046603),
new BMap.Point(113.195806,23.051913),
new BMap.Point(113.19729,23.054444),
new BMap.Point(113.196103,23.054929),
new BMap.Point(113.192334,23.053544),
new BMap.Point(113.189115,23.054369),
new BMap.Point(113.189115,23.054402),
new BMap.Point(113.191538,23.056187),
new BMap.Point(113.196678,23.056484),
new BMap.Point(113.198052,23.056292),
new BMap.Point(113.197329,23.060839),
new BMap.Point(113.199974,23.060416),
new BMap.Point(113.200153,23.058514),
new BMap.Point(113.203989,23.057676),
new BMap.Point(113.202971,23.054036),
new BMap.Point(113.199135,23.053642),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH626);  
var  NH626info='平洲区域夏东社区<br>暂无';
NH626.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH626info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH626.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH627=new BMap.Polygon([new BMap.Point(113.212765,23.037947),
new BMap.Point(113.210168,23.03579),
new BMap.Point(113.208929,23.035678),
new BMap.Point(113.208734,23.037608),
new BMap.Point(113.207169,23.043072),
new BMap.Point(113.209269,23.043879),
new BMap.Point(113.210965,23.043078),
new BMap.Point(113.211178,23.041109),
new BMap.Point(113.211099,23.041037),
new BMap.Point(113.212765,23.037947),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH627);  
var  NH627info='平洲区域大圩社区<br>暂无';
NH627.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH627info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH627.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH628=new BMap.Polygon([new BMap.Point(113.214369,23.050139),
new BMap.Point(113.216005,23.049375),
new BMap.Point(113.21544,23.047702),
new BMap.Point(113.213557,23.048324),
new BMap.Point(113.214369,23.050139),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH628);  
var  NH628info='平洲区域御水岸社区<br>暂无';
NH628.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH628info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH628.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH629=new BMap.Polygon([new BMap.Point(113.220176,23.042144),
new BMap.Point(113.221211,23.041895),
new BMap.Point(113.221078,23.041476),
new BMap.Point(113.220018,23.041671),
new BMap.Point(113.220176,23.042144),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH629);  
var  NH629info='平洲区域广东昭信平洲电子有限公司<br>暂无';
NH629.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH629info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH629.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH630=new BMap.Polygon([new BMap.Point(113.252841,23.035408),
new BMap.Point(113.255075,23.036018),
new BMap.Point(113.255121,23.03441),
new BMap.Point(113.254327,23.03406),
new BMap.Point(113.25283,23.034025),
new BMap.Point(113.252841,23.035408),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH630);  
var  NH630info='平洲区域国际创智园<br>暂无';
NH630.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH630info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH630.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH631=new BMap.Polygon([new BMap.Point(113.189655,23.044516),
new BMap.Point(113.19038,23.044265),
new BMap.Point(113.189961,23.043404),
new BMap.Point(113.189257,23.043787),
new BMap.Point(113.189638,23.044502),
new BMap.Point(113.189655,23.044516),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH631);  
var  NH631info='平洲区域海龙大厦二期<br>暂无';
NH631.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH631info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH631.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH632=new BMap.Polygon([new BMap.Point(113.180267,23.003),
new BMap.Point(113.186043,23.005787),
new BMap.Point(113.186464,23.002517),
new BMap.Point(113.181347,22.999822),
new BMap.Point(113.180267,23.003),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH632);  
var  NH632info='平洲区域平胜村生龙<br>暂无';
NH632.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH632info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH632.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH633=new BMap.Polygon([new BMap.Point(113.215633,23.033619),
new BMap.Point(113.215816,23.033611),
new BMap.Point(113.215904,23.033284),
new BMap.Point(113.21591,23.03326),
new BMap.Point(113.215347,23.033372),
new BMap.Point(113.215633,23.033619),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH633);  
var  NH633info='平洲区域南海平洲油料厂宿舍<br>暂无';
NH633.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH633info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH633.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH634=new BMap.Polygon([new BMap.Point(113.208474,23.047846),
new BMap.Point(113.21147,23.048199),
new BMap.Point(113.211779,23.045245),
new BMap.Point(113.211047,23.0452),
new BMap.Point(113.210202,23.046477),
new BMap.Point(113.208273,23.046418),
new BMap.Point(113.208474,23.047846),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH634);  
var  NH634info='平洲区域平北村新胜<br>暂无';
NH634.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH634info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH634.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH635=new BMap.Polygon([new BMap.Point(113.184034,23.046607),
new BMap.Point(113.184898,23.046163),
new BMap.Point(113.184834,23.044747),
new BMap.Point(113.184834,23.044731),
new BMap.Point(113.183891,23.04483),
new BMap.Point(113.184034,23.046607),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH635);  
var  NH635info='平洲区域方舟一号<br>暂无';
NH635.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH635info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH635.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH636=new BMap.Polygon([new BMap.Point(113.117652,23.121707),
new BMap.Point(113.121146,23.12149),
new BMap.Point(113.124786,23.120126),
new BMap.Point(113.128702,23.117146),
new BMap.Point(113.125669,23.1162),
new BMap.Point(113.119708,23.115146),
new BMap.Point(113.118251,23.11719),
new BMap.Point(113.117652,23.121707),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH636);  
var  NH636info='大沥区域大沥大镇社区居民委员会<br>暂无';
NH636.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH636info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH636.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH637=new BMap.Polygon([new BMap.Point(113.121146,23.121464),
new BMap.Point(113.12299,23.121165),
new BMap.Point(113.123403,23.120174),
new BMap.Point(113.121435,23.119941),
new BMap.Point(113.121059,23.120233),
new BMap.Point(113.121146,23.121464),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH637);  
var  NH637info='大沥区域嘉怡花园<br>暂无';
NH637.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH637info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH637.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH638=new BMap.Polygon([new BMap.Point(113.114907,23.122193),
new BMap.Point(113.116644,23.12209),
new BMap.Point(113.116815,23.121001),
new BMap.Point(113.115556,23.120832),
new BMap.Point(113.114907,23.122193),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH638);  
var  NH638info='大沥区域华星华府<br>暂无';
NH638.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH638info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH638.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH639=new BMap.Polygon([new BMap.Point(113.119861,23.121213),
new BMap.Point(113.120367,23.121188),
new BMap.Point(113.120365,23.120931),
new BMap.Point(113.119858,23.120944),
new BMap.Point(113.119861,23.121213),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH639);  
var  NH639info='大沥区域大沥巡警宿舍楼<br>暂无';
NH639.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH639info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH639.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH640=new BMap.Polygon([new BMap.Point(113.125509,23.139806),
new BMap.Point(113.130361,23.140135),
new BMap.Point(113.130917,23.135335),
new BMap.Point(113.134383,23.132049),
new BMap.Point(113.133867,23.128495),
new BMap.Point(113.13135,23.127939),
new BMap.Point(113.126264,23.128765),
new BMap.Point(113.124643,23.134571),
new BMap.Point(113.125509,23.139806),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH640);  
var  NH640info='大沥区域大沥沥北社区<br>暂无';
NH640.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH640info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH640.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH641=new BMap.Polygon([new BMap.Point(113.136127,23.113282),
new BMap.Point(113.137506,23.112574),
new BMap.Point(113.136724,23.111023),
new BMap.Point(113.135826,23.110698),
new BMap.Point(113.135799,23.110698),
new BMap.Point(113.135594,23.111073),
new BMap.Point(113.13538,23.112374),
new BMap.Point(113.136127,23.113282),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH641);  
var  NH641info='大沥区域大沥大发市场<br>暂无';
NH641.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH641info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH641.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH642=new BMap.Polygon([new BMap.Point(113.147494,23.156085),
new BMap.Point(113.150264,23.155981),
new BMap.Point(113.150335,23.153596),
new BMap.Point(113.147385,23.153763),
new BMap.Point(113.147494,23.156085),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH642);  
var  NH642info='大沥区域南海山水桃园<br>暂无';
NH642.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH642info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH642.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH643=new BMap.Polygon([new BMap.Point(113.146974,23.149373),
new BMap.Point(113.149101,23.151294),
new BMap.Point(113.152214,23.150292),
new BMap.Point(113.153654,23.149022),
new BMap.Point(113.153985,23.147584),
new BMap.Point(113.152407,23.145149),
new BMap.Point(113.151351,23.145656),
new BMap.Point(113.146947,23.145448),
new BMap.Point(113.144191,23.146074),
new BMap.Point(113.144363,23.146687),
new BMap.Point(113.146974,23.149373),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH643);  
var  NH643info='大沥区域南海碧桂园<br>暂无';
NH643.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH643info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH643.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH644=new BMap.Polygon([new BMap.Point(113.162519,23.070259),
new BMap.Point(113.165904,23.07019),
new BMap.Point(113.165931,23.069175),
new BMap.Point(113.162497,23.069279),
new BMap.Point(113.16252,23.070234),
new BMap.Point(113.162519,23.070259),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH644);  
var  NH644info='桂城区域万达广场写字楼公寓<br>暂无';
NH644.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH644info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH644.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH645=new BMap.Polygon([new BMap.Point(113.162616,23.071052),
new BMap.Point(113.165886,23.071038),
new BMap.Point(113.165891,23.070276),
new BMap.Point(113.162625,23.070326),
new BMap.Point(113.162616,23.071052),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH645);  
var  NH645info='桂城区域万达华府<br>暂无';
NH645.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH645info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH645.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH646=new BMap.Polygon([new BMap.Point(113.143785,23.059589),
new BMap.Point(113.145859,23.059607),
new BMap.Point(113.145848,23.05872),
new BMap.Point(113.143766,23.058985),
new BMap.Point(113.143785,23.059569),
new BMap.Point(113.143785,23.059589),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH646);  
var  NH646info='桂城区域安翠小区<br>暂无';
NH646.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH646info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH646.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH647=new BMap.Polygon([new BMap.Point(113.161549,23.014421),
new BMap.Point(113.162482,23.014383),
new BMap.Point(113.163731,23.011316),
new BMap.Point(113.160709,23.010703),
new BMap.Point(113.161549,23.014421),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH647);  
var  NH647info='桂城区域石石肯三村股份合作经济社<br>暂无';
NH647.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH647info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH647.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH648=new BMap.Polygon([new BMap.Point(113.140891,23.052412),
new BMap.Point(113.141696,23.052353),
new BMap.Point(113.141754,23.051897),
new BMap.Point(113.140888,23.051916),
new BMap.Point(113.140891,23.052412),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH648);  
var  NH648info='桂城区域南一路住宅<br>暂无';
NH648.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH648info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH648.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH649=new BMap.Polygon([new BMap.Point(113.005272,22.945807),
new BMap.Point(113.00634,22.947064),
new BMap.Point(113.007022,22.946688),
new BMap.Point(113.005622,22.945509),
new BMap.Point(113.005272,22.945807),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH649);  
var  NH649info='西樵区域西樵河溪村<br>暂无';
NH649.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH649info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH649.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH650=new BMap.Polygon([new BMap.Point(113.006991,22.945646),
new BMap.Point(113.006592,22.945682),
new BMap.Point(113.006884,22.946425),
new BMap.Point(113.007296,22.946343),
new BMap.Point(113.006991,22.945646),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH650);  
var  NH650info='西樵区域西樵第一小学<br>暂无';
NH650.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH650info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH650.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH651=new BMap.Polygon([new BMap.Point(112.990114,22.946662),
new BMap.Point(112.989746,22.947314),
new BMap.Point(112.9901,22.947462),
new BMap.Point(112.990468,22.946829),
new BMap.Point(112.990144,22.946672),
new BMap.Point(112.990114,22.946662),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH651);  
var  NH651info='西樵区域旧金花街二期<br>暂无';
NH651.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH651info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH651.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH652=new BMap.Polygon([new BMap.Point(112.989805,22.947484),
new BMap.Point(112.989613,22.948052),
new BMap.Point(112.991362,22.949709),
new BMap.Point(112.991656,22.948881),
new BMap.Point(112.989799,22.947509),
new BMap.Point(112.989805,22.947484),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH652);  
var  NH652info='西樵区域翔发大厦<br>暂无';
NH652.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH652info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH652.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH653=new BMap.Polygon([new BMap.Point(112.984762,22.945636),
new BMap.Point(112.982695,22.945779),
new BMap.Point(112.982703,22.945831),
new BMap.Point(112.982938,22.94726),
new BMap.Point(112.984825,22.946762),
new BMap.Point(112.984762,22.945636),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH653);  
var  NH653info='西樵区域樵生综合市场<br>暂无';
NH653.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH653info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH653.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH654=new BMap.Polygon([new BMap.Point(112.98703,22.945912),
new BMap.Point(112.984945,22.945601),
new BMap.Point(112.985026,22.946672),
new BMap.Point(112.986943,22.946315),
new BMap.Point(112.98703,22.945912),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH654);  
var  NH654info='西樵区域西樵海边大街<br>暂无';
NH654.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH654info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH654.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH655=new BMap.Polygon([new BMap.Point(112.935422,22.91288),
new BMap.Point(112.935203,22.914997),
new BMap.Point(112.938426,22.915409),
new BMap.Point(112.938442,22.91396),
new BMap.Point(112.935422,22.91288),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH655);  
var  NH655info='西樵区域海舟开发区<br>暂无';
NH655.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH655info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH655.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH656=new BMap.Polygon([new BMap.Point(112.927353,22.920295),
new BMap.Point(112.92547,22.919396),
new BMap.Point(112.924841,22.920831),
new BMap.Point(112.926861,22.921388),
new BMap.Point(112.927353,22.920295),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH656);  
var  NH656info='西樵区域西樵新田村<br>暂无';
NH656.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH656info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH656.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH657=new BMap.Polygon([new BMap.Point(112.941355,22.994729),
new BMap.Point(112.925147,22.993962),
new BMap.Point(112.928573,23.007618),
new BMap.Point(112.939967,23.004244),
new BMap.Point(112.941385,22.996131),
new BMap.Point(112.941355,22.994729),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH657);  
var  NH657info='西樵区域上金瓯社区<br>暂无';
NH657.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH657info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH657.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH658=new BMap.Polygon([new BMap.Point(112.995245,22.95443),
new BMap.Point(112.994517,22.954089),
new BMap.Point(112.994496,22.95413),
new BMap.Point(112.993763,22.955659),
new BMap.Point(112.994871,22.95598),
new BMap.Point(112.995245,22.95443),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH658);  
var  NH658info='西樵区域解放村商务宽带<br>暂无';
NH658.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH658info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH658.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH659=new BMap.Polygon([new BMap.Point(112.987756,22.946021),
new BMap.Point(112.987215,22.94591),
new BMap.Point(112.987175,22.94627),
new BMap.Point(112.987685,22.946328),
new BMap.Point(112.987756,22.946021),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH659);  
var  NH659info='西樵区域景泰楼<br>暂无';
NH659.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH659info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH659.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH660=new BMap.Polygon([new BMap.Point(112.907561,22.969092),
new BMap.Point(112.90787,22.969442),
new BMap.Point(112.908177,22.969214),
new BMap.Point(112.907927,22.968864),
new BMap.Point(112.907561,22.969092),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH660);  
var  NH660info='西樵区域佛山市宝利美童车有限公司<br>暂无';
NH660.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH660info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH660.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH661=new BMap.Polygon([new BMap.Point(112.986503,22.962878),
new BMap.Point(112.987,22.964604),
new BMap.Point(112.98869,22.964384),
new BMap.Point(112.987396,22.962878),
new BMap.Point(112.986503,22.962878),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH661);  
var  NH661info='西樵区域西樵崇南碧霞村<br>暂无';
NH661.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH661info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH661.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH662=new BMap.Polygon([new BMap.Point(112.936567,22.933784),
new BMap.Point(112.936925,22.935177),
new BMap.Point(112.937729,22.935043),
new BMap.Point(112.936701,22.933744),
new BMap.Point(112.936567,22.933784),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH662);  
var  NH662info='西樵区域大墩村二期<br>暂无';
NH662.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH662info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH662.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH663=new BMap.Polygon([new BMap.Point(112.971669,22.945282),
new BMap.Point(112.972468,22.945998),
new BMap.Point(112.972638,22.945562),
new BMap.Point(112.971938,22.945194),
new BMap.Point(112.971669,22.945282),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH663);  
var  NH663info='西樵区域西樵樵山明珠公馆<br>暂无';
NH663.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH663info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH663.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH664=new BMap.Polygon([new BMap.Point(113.010389,22.935961),
new BMap.Point(113.00669,22.935826),
new BMap.Point(113.006772,22.937413),
new BMap.Point(113.010369,22.937548),
new BMap.Point(113.010389,22.935961),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH664);  
var  NH664info='西樵区域丽湖名轩<br>暂无';
NH664.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH664info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH664.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH665=new BMap.Polygon([new BMap.Point(113.065529,23.22874),
new BMap.Point(113.065998,23.231112),
new BMap.Point(113.066073,23.231103),
new BMap.Point(113.068052,23.231081),
new BMap.Point(113.067845,23.228696),
new BMap.Point(113.065529,23.22874),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH665);  
var  NH665info='松岗区域佛山市南海新南炊具有限公司<br>暂无';
NH665.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH665info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH665.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH666=new BMap.Polygon([new BMap.Point(113.081916,23.173604),
new BMap.Point(113.079776,23.173091),
new BMap.Point(113.079561,23.173904),
new BMap.Point(113.081604,23.174251),
new BMap.Point(113.081916,23.173604),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH666);  
var  NH666info='松岗区域东方澳龙制药有限公司宿舍<br>暂无';
NH666.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH666info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH666.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH667=new BMap.Polygon([new BMap.Point(113.073474,23.241247),
new BMap.Point(113.07347,23.242168),
new BMap.Point(113.07529,23.242591),
new BMap.Point(113.075355,23.242075),
new BMap.Point(113.073514,23.241255),
new BMap.Point(113.073474,23.241247),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH667);  
var  NH667info='松岗区域象岭工业园宿舍<br>暂无';
NH667.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH667info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH667.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH668=new BMap.Polygon([new BMap.Point(113.085002,23.172241),
new BMap.Point(113.084509,23.173983),
new BMap.Point(113.086186,23.174185),
new BMap.Point(113.086486,23.172555),
new BMap.Point(113.085002,23.172241),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH668);  
var  NH668info='松岗区域佛山市毅佳实业有限公司员工宿舍楼<br>暂无';
NH668.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH668info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH668.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH669=new BMap.Polygon([new BMap.Point(113.022923,23.216046),
new BMap.Point(113.022942,23.217864),
new BMap.Point(113.024295,23.217521),
new BMap.Point(113.024371,23.215944),
new BMap.Point(113.022923,23.216046),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH669);  
var  NH669info='松岗区域诚尚家私厂宿舍<br>暂无';
NH669.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH669info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH669.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH670=new BMap.Polygon([new BMap.Point(113.106813,23.161406),
new BMap.Point(113.107065,23.161358),
new BMap.Point(113.10863,23.160705),
new BMap.Point(113.108652,23.160286),
new BMap.Point(113.108176,23.160035),
new BMap.Point(113.107799,23.159593),
new BMap.Point(113.107431,23.159622),
new BMap.Point(113.107418,23.15963),
new BMap.Point(113.10707,23.160254),
new BMap.Point(113.106811,23.160585),
new BMap.Point(113.106654,23.161204),
new BMap.Point(113.106658,23.161229),
new BMap.Point(113.106813,23.161406),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH670);  
var  NH670info='松岗区域名澳汇锦桃园<br>暂无';
NH670.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH670info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH670.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH671=new BMap.Polygon([new BMap.Point(113.07273,23.169817),
new BMap.Point(113.075068,23.17056),
new BMap.Point(113.076879,23.170416),
new BMap.Point(113.076643,23.169385),
new BMap.Point(113.07483,23.167075),
new BMap.Point(113.07238,23.168794),
new BMap.Point(113.07273,23.169817),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH671);  
var  NH671info='松岗区域海逸桃源国际花园<br>暂无';
NH671.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH671info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH671.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH672=new BMap.Polygon([new BMap.Point(113.100385,23.135592),
new BMap.Point(113.099735,23.137092),
new BMap.Point(113.099815,23.137108),
new BMap.Point(113.100394,23.137458),
new BMap.Point(113.101236,23.136976),
new BMap.Point(113.101473,23.136803),
new BMap.Point(113.102097,23.137349),
new BMap.Point(113.102123,23.137379),
new BMap.Point(113.102935,23.137814),
new BMap.Point(113.102977,23.13784),
new BMap.Point(113.103144,23.137875),
new BMap.Point(113.103777,23.137022),
new BMap.Point(113.103449,23.136706),
new BMap.Point(113.103419,23.136699),
new BMap.Point(113.10272,23.136361),
new BMap.Point(113.102754,23.136268),
new BMap.Point(113.102777,23.136242),
new BMap.Point(113.10272,23.1359),
new BMap.Point(113.1027,23.135901),
new BMap.Point(113.101884,23.13619),
new BMap.Point(113.101285,23.136082),
new BMap.Point(113.100749,23.13576),
new BMap.Point(113.100735,23.135735),
new BMap.Point(113.100385,23.135592),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH672);  
var  NH672info='松岗区域绿杨村<br>暂无';
NH672.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH672info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH672.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH673=new BMap.Polygon([new BMap.Point(113.097934,23.135493),
new BMap.Point(113.098683,23.136433),
new BMap.Point(113.099176,23.135366),
new BMap.Point(113.09842,23.135043),
new BMap.Point(113.098417,23.135067),
new BMap.Point(113.097947,23.135448),
new BMap.Point(113.097934,23.135493),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH673);  
var  NH673info='松岗区域佛山市南海松岗显纲友和五金喷涂厂宿舍<br>暂无';
NH673.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH673info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH673.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH674=new BMap.Polygon([new BMap.Point(113.125936,23.148031),
new BMap.Point(113.1256,23.15008),
new BMap.Point(113.125638,23.150074),
new BMap.Point(113.126397,23.150133),
new BMap.Point(113.126477,23.148119),
new BMap.Point(113.125936,23.148031),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH674);  
var  NH674info='松岗区域南海市亚泰服装有限公司<br>暂无';
NH674.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH674info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH674.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH675=new BMap.Polygon([new BMap.Point(113.07069,23.10488),
new BMap.Point(113.070368,23.10612),
new BMap.Point(113.070369,23.106132),
new BMap.Point(113.070429,23.106212),
new BMap.Point(113.071941,23.107136),
new BMap.Point(113.072531,23.106891),
new BMap.Point(113.072475,23.106386),
new BMap.Point(113.072268,23.105664),
new BMap.Point(113.071879,23.104343),
new BMap.Point(113.07069,23.10488),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH675);  
var  NH675info='狮山区域金棕榈园二期<br>暂无';
NH675.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH675info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH675.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH676=new BMap.Polygon([new BMap.Point(113.010547,23.083036),
new BMap.Point(113.010957,23.084319),
new BMap.Point(113.010959,23.084341),
new BMap.Point(113.013131,23.084913),
new BMap.Point(113.013322,23.083184),
new BMap.Point(113.013162,23.082176),
new BMap.Point(113.010547,23.083036),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH676);  
var  NH676info='狮山区域中恒海晖城二期<br>暂无';
NH676.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH676info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH676.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH677=new BMap.Polygon([new BMap.Point(113.035917,23.122185),
new BMap.Point(113.035958,23.122958),
new BMap.Point(113.036466,23.123145),
new BMap.Point(113.036445,23.122393),
new BMap.Point(113.036146,23.122163),
new BMap.Point(113.035917,23.122185),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH677);  
var  NH677info='狮山区域佛山市南海禾合高新材料有限公司<br>暂无';
NH677.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH677info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH677.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH678=new BMap.Polygon([new BMap.Point(112.990524,23.100063),
new BMap.Point(112.990555,23.100262),
new BMap.Point(112.990606,23.100286),
new BMap.Point(112.99174,23.100708),
new BMap.Point(112.99277,23.099713),
new BMap.Point(112.993042,23.098895),
new BMap.Point(112.992146,23.098361),
new BMap.Point(112.991546,23.09862),
new BMap.Point(112.990524,23.100063),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH678);  
var  NH678info='狮山区域嘉庆花园<br>暂无';
NH678.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH678info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH678.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH679=new BMap.Polygon([new BMap.Point(112.966821,23.14145),
new BMap.Point(112.966844,23.141627),
new BMap.Point(112.966845,23.141639),
new BMap.Point(112.967024,23.142072),
new BMap.Point(112.967037,23.142071),
new BMap.Point(112.968652,23.141396),
new BMap.Point(112.968826,23.141223),
new BMap.Point(112.968538,23.140676),
new BMap.Point(112.968536,23.140657),
new BMap.Point(112.968547,23.140381),
new BMap.Point(112.966821,23.14145),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH679);  
var  NH679info='狮山区域汇星苑<br>暂无';
NH679.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH679info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH679.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH680=new BMap.Polygon([new BMap.Point(113.065694,23.162672),
new BMap.Point(113.06508,23.163202),
new BMap.Point(113.065114,23.163221),
new BMap.Point(113.065165,23.16326),
new BMap.Point(113.067963,23.164798),
new BMap.Point(113.068819,23.164981),
new BMap.Point(113.069094,23.164524),
new BMap.Point(113.065694,23.162672),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH680);  
var  NH680info='狮山区域广东燕京啤酒有限公司宿舍<br>暂无';
NH680.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH680info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH680.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH681=new BMap.Polygon([new BMap.Point(112.983081,23.097067),
new BMap.Point(112.982904,23.097258),
new BMap.Point(112.983,23.097252),
new BMap.Point(112.983139,23.097241),
new BMap.Point(112.988118,23.097125),
new BMap.Point(112.988719,23.095968),
new BMap.Point(112.988387,23.095468),
new BMap.Point(112.988004,23.09451),
new BMap.Point(112.987764,23.094128),
new BMap.Point(112.983081,23.097067),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH681);  
var  NH681info='狮山区域小塘塘中社区<br>暂无';
NH681.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH681info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH681.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH682=new BMap.Polygon([new BMap.Point(113.064073,23.163254),
new BMap.Point(113.063264,23.164021),
new BMap.Point(113.063942,23.165039),
new BMap.Point(113.063985,23.165036),
new BMap.Point(113.064771,23.165116),
new BMap.Point(113.064867,23.165069),
new BMap.Point(113.065445,23.164527),
new BMap.Point(113.065471,23.164498),
new BMap.Point(113.06558,23.164269),
new BMap.Point(113.06517,23.16381),
new BMap.Point(113.064529,23.163294),
new BMap.Point(113.064073,23.163254),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH682);  
var  NH682info='狮山区域佛山市翊嘉工艺设计制品有限公司<br>暂无';
NH682.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH682info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH682.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH683=new BMap.Polygon([new BMap.Point(112.969541,23.140287),
new BMap.Point(112.969687,23.140726),
new BMap.Point(112.97008,23.140697),
new BMap.Point(112.970275,23.140561),
new BMap.Point(112.970189,23.140327),
new BMap.Point(112.97003,23.140145),
new BMap.Point(112.969608,23.140259),
new BMap.Point(112.969541,23.140287),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH683);  
var  NH683info='狮山区域锦绣花苑<br>暂无';
NH683.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH683info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH683.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH684=new BMap.Polygon([new BMap.Point(112.960687,23.144757),
new BMap.Point(112.960664,23.144932),
new BMap.Point(112.961021,23.145599),
new BMap.Point(112.961083,23.145588),
new BMap.Point(112.961145,23.145565),
new BMap.Point(112.962093,23.145134),
new BMap.Point(112.962137,23.144922),
new BMap.Point(112.962136,23.144911),
new BMap.Point(112.962007,23.144534),
new BMap.Point(112.961939,23.144401),
new BMap.Point(112.960687,23.144757),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH684);  
var  NH684info='狮山区域佛山市南海九洲普惠风机有限公司员工宿舍楼<br>暂无';
NH684.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH684info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH684.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH685=new BMap.Polygon([new BMap.Point(112.993287,23.177815),
new BMap.Point(112.993549,23.17891),
new BMap.Point(112.994507,23.178775),
new BMap.Point(112.994825,23.17858),
new BMap.Point(112.994474,23.177963),
new BMap.Point(112.994473,23.177952),
new BMap.Point(112.99412,23.177733),
new BMap.Point(112.994095,23.177722),
new BMap.Point(112.993507,23.177714),
new BMap.Point(112.993287,23.177815),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH685);  
var  NH685info='狮山区域佛山市溢钜鼎丰珠宝有限公司员工宿舍楼<br>暂无';
NH685.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH685info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH685.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH686=new BMap.Polygon([new BMap.Point(112.993044,23.156984),
new BMap.Point(112.993057,23.157305),
new BMap.Point(112.993488,23.157259),
new BMap.Point(112.993416,23.156917),
new BMap.Point(112.993044,23.156984),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH686);  
var  NH686info='狮山区域佛山市南海卓尔文仪家具有限公司员工宿舍楼<br>暂无';
NH686.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH686info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH686.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH687=new BMap.Polygon([new BMap.Point(113.022444,23.089052),
new BMap.Point(113.022257,23.090534),
new BMap.Point(113.022322,23.090588),
new BMap.Point(113.024206,23.091763),
new BMap.Point(113.026103,23.091113),
new BMap.Point(113.026567,23.090064),
new BMap.Point(113.026557,23.089952),
new BMap.Point(113.026541,23.089499),
new BMap.Point(113.026537,23.089441),
new BMap.Point(113.026217,23.089062),
new BMap.Point(113.026151,23.089009),
new BMap.Point(113.026022,23.088959),
new BMap.Point(113.024308,23.088823),
new BMap.Point(113.024306,23.088804),
new BMap.Point(113.023443,23.088774),
new BMap.Point(113.022749,23.088773),
new BMap.Point(113.022444,23.089052),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH687);  
var  NH687info='狮山区域狮山白沙桥村<br>暂无';
NH687.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH687info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH687.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH688=new BMap.Polygon([new BMap.Point(112.994481,23.179404),
new BMap.Point(112.99467,23.179818),
new BMap.Point(112.996734,23.178957),
new BMap.Point(112.996652,23.178487),
new BMap.Point(112.995624,23.17881),
new BMap.Point(112.99459,23.179293),
new BMap.Point(112.994481,23.179404),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH688);  
var  NH688info='狮山区域狮北广场公寓<br>暂无';
NH688.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH688info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH688.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH689=new BMap.Polygon([new BMap.Point(113.043417,23.165653),
new BMap.Point(113.043452,23.168721),
new BMap.Point(113.044322,23.169709),
new BMap.Point(113.044396,23.169703),
new BMap.Point(113.045926,23.169001),
new BMap.Point(113.045977,23.168945),
new BMap.Point(113.046578,23.168113),
new BMap.Point(113.046573,23.168045),
new BMap.Point(113.046565,23.166656),
new BMap.Point(113.045512,23.165974),
new BMap.Point(113.044838,23.165728),
new BMap.Point(113.044348,23.165233),
new BMap.Point(113.043417,23.165653),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH689);  
var  NH689info='狮山区域广东轻工职业技术学院南海分校学生宿舍楼<br>暂无';
NH689.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH689info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH689.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH690=new BMap.Polygon([new BMap.Point(112.993948,23.173918),
new BMap.Point(112.993956,23.174367),
new BMap.Point(112.99422,23.17435),
new BMap.Point(112.994166,23.173943),
new BMap.Point(112.994054,23.17382),
new BMap.Point(112.993948,23.173918),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH690);  
var  NH690info='狮山区域佛山赛因迪环保科技有限公司宿舍楼<br>暂无';
NH690.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH690info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH690.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH691=new BMap.Polygon([new BMap.Point(112.981471,23.115948),
new BMap.Point(112.981446,23.116165),
new BMap.Point(112.981467,23.116176),
new BMap.Point(112.981504,23.116199),
new BMap.Point(112.982005,23.116404),
new BMap.Point(112.982221,23.116368),
new BMap.Point(112.982217,23.116336),
new BMap.Point(112.982018,23.116051),
new BMap.Point(112.982003,23.116033),
new BMap.Point(112.981662,23.115933),
new BMap.Point(112.981641,23.115935),
new BMap.Point(112.981594,23.115938),
new BMap.Point(112.981471,23.115948),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH691);  
var  NH691info='狮山区域广东赛因迪科技股份有限公司宿舍楼<br>暂无';
NH691.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH691info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH691.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH692=new BMap.Polygon([new BMap.Point(113.007157,23.100928),
new BMap.Point(113.007063,23.10136),
new BMap.Point(113.007072,23.101359),
new BMap.Point(113.007085,23.101367),
new BMap.Point(113.007411,23.101439),
new BMap.Point(113.007551,23.10117),
new BMap.Point(113.007502,23.101009),
new BMap.Point(113.007494,23.101),
new BMap.Point(113.007232,23.100935),
new BMap.Point(113.007157,23.100928),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH692);  
var  NH692info='狮山区域佛山市小灵通电器有限公司<br>暂无';
NH692.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH692info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH692.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH693=new BMap.Polygon([new BMap.Point(113.00112,23.125493),
new BMap.Point(113.001331,23.126337),
new BMap.Point(113.00142,23.126345),
new BMap.Point(113.004011,23.126297),
new BMap.Point(113.004038,23.126295),
new BMap.Point(113.004581,23.126256),
new BMap.Point(113.004708,23.125415),
new BMap.Point(113.004702,23.124537),
new BMap.Point(113.004679,23.12396),
new BMap.Point(113.004323,23.123837),
new BMap.Point(113.004022,23.123858),
new BMap.Point(113.002287,23.125149),
new BMap.Point(113.001404,23.125203),
new BMap.Point(113.00112,23.125493),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH693);  
var  NH693info='狮山区域依云曦城<br>暂无';
NH693.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH693info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH693.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH694=new BMap.Polygon([new BMap.Point(113.02767,22.923171),
new BMap.Point(113.027842,22.923584),
new BMap.Point(113.029117,22.922756),
new BMap.Point(113.031456,22.922795),
new BMap.Point(113.031773,22.922547),
new BMap.Point(113.030531,22.92073),
new BMap.Point(113.029861,22.919935),
new BMap.Point(113.029336,22.920071),
new BMap.Point(113.028794,22.920977),
new BMap.Point(113.028135,22.921018),
new BMap.Point(113.027981,22.921006),
new BMap.Point(113.02807,22.922442),
new BMap.Point(113.028114,22.92244),
new BMap.Point(113.02767,22.923171),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH694);  
var  NH694info='九江区域九江沙头西桥社区<br>暂无';
NH694.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH694info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH694.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH695=new BMap.Polygon([new BMap.Point(113.009473,22.839757),
new BMap.Point(113.009227,22.8401),
new BMap.Point(113.010396,22.840757),
new BMap.Point(113.010566,22.840414),
new BMap.Point(113.009473,22.839757),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH695);  
var  NH695info='九江区域九江下西洛月楼<br>暂无';
NH695.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH695info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH695.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH696=new BMap.Polygon([new BMap.Point(113.022455,22.828381),
new BMap.Point(113.021799,22.829001),
new BMap.Point(113.022579,22.829798),
new BMap.Point(113.023299,22.829204),
new BMap.Point(113.023234,22.828719),
new BMap.Point(113.022455,22.828381),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH696);  
var  NH696info='九江区域九江职业技术学校<br>暂无';
NH696.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH696info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH696.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH697=new BMap.Polygon([new BMap.Point(113.053386,23.066761),
new BMap.Point(113.056024,23.066785),
new BMap.Point(113.056077,23.06557),
new BMap.Point(113.053749,23.065589),
new BMap.Point(113.053386,23.066761),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH697);  
var  NH697info='罗村区域怡佳名苑<br>暂无';
NH697.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH697info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH697.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH698=new BMap.Polygon([new BMap.Point(113.017094,23.05798),
new BMap.Point(113.017066,23.058346),
new BMap.Point(113.017522,23.058351),
new BMap.Point(113.017511,23.057994),
new BMap.Point(113.017094,23.05798),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH698);  
var  NH698info='罗村区域兴华五金厂宿舍<br>暂无';
NH698.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH698info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH698.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH699=new BMap.Polygon([new BMap.Point(113.009684,23.039886),
new BMap.Point(113.009595,23.040094),
new BMap.Point(113.010245,23.040178),
new BMap.Point(113.010346,23.039998),
new BMap.Point(113.009684,23.039886),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH699);  
var  NH699info='罗村区域南海皮厂宿舍<br>暂无';
NH699.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH699info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH699.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH700=new BMap.Polygon([new BMap.Point(113.009556,23.039342),
new BMap.Point(113.009356,23.039504),
new BMap.Point(113.010328,23.039941),
new BMap.Point(113.010546,23.039737),
new BMap.Point(113.010138,23.039422),
new BMap.Point(113.009556,23.039342),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH700);  
var  NH700info='罗村区域五星出租屋<br>暂无';
NH700.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH700info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH700.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH701=new BMap.Polygon([new BMap.Point(113.053334,23.047091),
new BMap.Point(113.052943,23.047413),
new BMap.Point(113.053426,23.047986),
new BMap.Point(113.053748,23.047549),
new BMap.Point(113.053334,23.047091),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH701);  
var  NH701info='罗村区域新光源产业基地E2<br>暂无';
NH701.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH701info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH701.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH702=new BMap.Polygon([new BMap.Point(113.054625,23.051998),
new BMap.Point(113.054654,23.05219),
new BMap.Point(113.05627,23.052022),
new BMap.Point(113.05625,23.05198),
new BMap.Point(113.056245,23.051955),
new BMap.Point(113.056173,23.051747),
new BMap.Point(113.054625,23.051998),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH702);  
var  NH702info='罗村区域奔达汽车城<br>暂无';
NH702.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH702info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH702.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH703=new BMap.Polygon([new BMap.Point(113.042576,23.067706),
new BMap.Point(113.043586,23.067146),
new BMap.Point(113.04314,23.066534),
new BMap.Point(113.0428,23.066678),
new BMap.Point(113.042972,23.066882),
new BMap.Point(113.042372,23.067291),
new BMap.Point(113.042576,23.067706),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH703);  
var  NH703info='罗村区域中布一队综合楼<br>暂无';
NH703.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH703info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH703.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH704=new BMap.Polygon([new BMap.Point(113.024426,23.049604),
new BMap.Point(113.024252,23.050608),
new BMap.Point(113.024918,23.050724),
new BMap.Point(113.02545,23.050279),
new BMap.Point(113.026107,23.050518),
new BMap.Point(113.026321,23.049823),
new BMap.Point(113.025218,23.049682),
new BMap.Point(113.024732,23.049556),
new BMap.Point(113.024426,23.049604),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH704);  
var  NH704info='罗村区域华兴公司家属区<br>暂无';
NH704.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH704info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH704.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH705=new BMap.Polygon([new BMap.Point(113.061346,23.061858),
new BMap.Point(113.060764,23.06022),
new BMap.Point(113.059354,23.06039),
new BMap.Point(113.059215,23.060402),
new BMap.Point(113.059146,23.060408),
new BMap.Point(113.059097,23.060411),
new BMap.Point(113.058413,23.06104),
new BMap.Point(113.060614,23.062603),
new BMap.Point(113.061346,23.061858),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH705);  
var  NH705info='罗村区域罗村风度花园<br>暂无';
NH705.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH705info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH705.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH706=new BMap.Polygon([new BMap.Point(113.0275,23.066765),
new BMap.Point(113.027591,23.06706),
new BMap.Point(113.029884,23.066628),
new BMap.Point(113.030288,23.066362),
new BMap.Point(113.030134,23.066001),
new BMap.Point(113.028871,23.065773),
new BMap.Point(113.028849,23.065774),
new BMap.Point(113.027888,23.0659),
new BMap.Point(113.027618,23.065834),
new BMap.Point(113.027538,23.066326),
new BMap.Point(113.0275,23.066765),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH706);  
var  NH706info='罗村区域下柏南区村<br>暂无';
NH706.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH706info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH706.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH707=new BMap.Polygon([new BMap.Point(113.027218,23.068283),
new BMap.Point(113.024625,23.068597),
new BMap.Point(113.024764,23.069213),
new BMap.Point(113.025663,23.069136),
new BMap.Point(113.026087,23.070698),
new BMap.Point(113.026429,23.071742),
new BMap.Point(113.02751,23.071523),
new BMap.Point(113.028661,23.071227),
new BMap.Point(113.029252,23.071703),
new BMap.Point(113.029618,23.071462),
new BMap.Point(113.029902,23.069888),
new BMap.Point(113.030343,23.069288),
new BMap.Point(113.030323,23.068017),
new BMap.Point(113.029024,23.068059),
new BMap.Point(113.028819,23.069203),
new BMap.Point(113.028202,23.069353),
new BMap.Point(113.027851,23.069044),
new BMap.Point(113.027218,23.068283),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH707);  
var  NH707info='罗村区域下柏村<br>暂无';
NH707.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH707info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH707.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH708=new BMap.Polygon([new BMap.Point(113.026412,23.181563),
new BMap.Point(113.026381,23.182891),
new BMap.Point(113.026424,23.182891),
new BMap.Point(113.027239,23.182922),
new BMap.Point(113.027452,23.18159),
new BMap.Point(113.026412,23.181563),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH708);  
var  NH708info='官窑区域佛山市科皓燃烧设备制造有限公司<br>暂无';
NH708.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH708info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH708.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH709=new BMap.Polygon([new BMap.Point(113.087828,23.234239),
new BMap.Point(113.086795,23.235631),
new BMap.Point(113.08955,23.236729),
new BMap.Point(113.090428,23.236755),
new BMap.Point(113.090701,23.236029),
new BMap.Point(113.09029,23.235507),
new BMap.Point(113.089918,23.235412),
new BMap.Point(113.089472,23.23524),
new BMap.Point(113.08869,23.234833),
new BMap.Point(113.088494,23.234718),
new BMap.Point(113.088662,23.234401),
new BMap.Point(113.087828,23.234239),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH709);  
var  NH709info='官窑区域官窑新街<br>暂无';
NH709.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH709info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH709.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH710=new BMap.Polygon([new BMap.Point(113.089511,23.238654),
new BMap.Point(113.090387,23.236839),
new BMap.Point(113.089551,23.236855),
new BMap.Point(113.086687,23.235747),
new BMap.Point(113.08628,23.236247),
new BMap.Point(113.086013,23.23679),
new BMap.Point(113.086348,23.237005),
new BMap.Point(113.086302,23.237231),
new BMap.Point(113.086715,23.237365),
new BMap.Point(113.08664,23.237692),
new BMap.Point(113.089511,23.238654),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH710);  
var  NH710info='官窑区域官窑旧墟<br>暂无';
NH710.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH710info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH710.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH711=new BMap.Polygon([new BMap.Point(113.083032,23.236921),
new BMap.Point(113.082953,23.237135),
new BMap.Point(113.085073,23.237989),
new BMap.Point(113.08511,23.237736),
new BMap.Point(113.083032,23.236921),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH711);  
var  NH711info='官窑区域官窑公安分局大楼宿舍<br>暂无';
NH711.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH711info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH711.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH712=new BMap.Polygon([new BMap.Point(113.087237,23.239013),
new BMap.Point(113.084955,23.238611),
new BMap.Point(113.084917,23.238802),
new BMap.Point(113.085264,23.238929),
new BMap.Point(113.085305,23.239339),
new BMap.Point(113.087292,23.239877),
new BMap.Point(113.088848,23.240505),
new BMap.Point(113.090544,23.240808),
new BMap.Point(113.090834,23.240418),
new BMap.Point(113.089281,23.239486),
new BMap.Point(113.087237,23.239013),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH712);  
var  NH712info='官窑区域三洲村<br>暂无';
NH712.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH712info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH712.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH713=new BMap.Polygon([new BMap.Point(113.080952,23.234803),
new BMap.Point(113.080983,23.235053),
new BMap.Point(113.085134,23.236111),
new BMap.Point(113.085315,23.23574),
new BMap.Point(113.083593,23.235162),
new BMap.Point(113.08136,23.234584),
new BMap.Point(113.080952,23.234803),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH713);  
var  NH713info='官窑区域官窑医院宿舍<br>暂无';
NH713.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH713info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH713.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH714=new BMap.Polygon([new BMap.Point(113.086071,23.236887),
new BMap.Point(113.085859,23.237419),
new BMap.Point(113.086566,23.237718),
new BMap.Point(113.086651,23.237373),
new BMap.Point(113.08617,23.237268),
new BMap.Point(113.086281,23.236982),
new BMap.Point(113.086071,23.236887),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH714);  
var  NH714info='官窑区域海滨花园<br>暂无';
NH714.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH714info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH714.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH715=new BMap.Polygon([new BMap.Point(113.02615,23.213491),
new BMap.Point(113.026256,23.214915),
new BMap.Point(113.026716,23.214765),
new BMap.Point(113.026704,23.213561),
new BMap.Point(113.02615,23.213491),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH715);  
var  NH715info='官窑区域佛山市区南海永生金属制品有限公司<br>暂无';
NH715.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH715info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH715.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH716=new BMap.Polygon([new BMap.Point(113.024049,23.213331),
new BMap.Point(113.024418,23.21521),
new BMap.Point(113.025439,23.215072),
new BMap.Point(113.025273,23.213259),
new BMap.Point(113.024049,23.213331),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH716);  
var  NH716info='官窑区域佛山五合机械设备有限公司<br>暂无';
NH716.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH716info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH716.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH717=new BMap.Polygon([new BMap.Point(113.01134,23.197662),
new BMap.Point(113.012499,23.20265),
new BMap.Point(113.01393,23.202171),
new BMap.Point(113.012579,23.197356),
new BMap.Point(113.01134,23.197662),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH717);  
var  NH717info='官窑区域佛山市南海区业欣纤维制品有限公司宿舍<br>暂无';
NH717.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH717info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH717.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH718=new BMap.Polygon([new BMap.Point(113.004283,23.20948),
new BMap.Point(113.004138,23.214016),
new BMap.Point(113.004224,23.213981),
new BMap.Point(113.004321,23.214005),
new BMap.Point(113.008283,23.214621),
new BMap.Point(113.008062,23.209521),
new BMap.Point(113.004283,23.20948),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH718);  
var  NH718info='官窑区域广东华洋电缆厂<br>暂无';
NH718.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH718info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH718.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH719=new BMap.Polygon([new BMap.Point(112.919302,23.046563),
new BMap.Point(112.918426,23.048629),
new BMap.Point(112.919333,23.048886),
new BMap.Point(112.920183,23.046883),
new BMap.Point(112.919302,23.046563),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH719);  
var  NH719info='丹灶区域云山峰境二期<br>暂无';
NH719.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH719info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH719.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH720=new BMap.Polygon([new BMap.Point(113.008594,22.938989),
new BMap.Point(113.008467,22.941943),
new BMap.Point(113.012498,22.942),
new BMap.Point(113.012033,22.941376),
new BMap.Point(113.011919,22.940816),
new BMap.Point(113.011359,22.940626),
new BMap.Point(113.011223,22.940333),
new BMap.Point(113.010284,22.940241),
new BMap.Point(113.010272,22.939032),
new BMap.Point(113.008594,22.938989),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH720);  
var  NH720info='丹灶区域聚豪花园<br>暂无';
NH720.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH720info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH720.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH721=new BMap.Polygon([new BMap.Point(113.006694,22.934501),
new BMap.Point(113.006704,22.935611),
new BMap.Point(113.008534,22.935693),
new BMap.Point(113.008639,22.934826),
new BMap.Point(113.009444,22.934876),
new BMap.Point(113.009576,22.93378),
new BMap.Point(113.008897,22.933508),
new BMap.Point(113.008275,22.933283),
new BMap.Point(113.008445,22.933516),
new BMap.Point(113.007724,22.933699),
new BMap.Point(113.007563,22.934233),
new BMap.Point(113.006694,22.934501),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH721);  
var  NH721info='丹灶区域丽湖名轩<br>暂无';
NH721.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH721info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH721.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH722=new BMap.Polygon([new BMap.Point(112.886904,23.104196),
new BMap.Point(112.886893,23.10434),
new BMap.Point(112.887424,23.104252),
new BMap.Point(112.887421,23.104077),
new BMap.Point(112.886904,23.104196),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH722);  
var  NH722info='丹灶区域佛山泰铝新材料有限公司员工宿舍<br>暂无';
NH722.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH722info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH722.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH723=new BMap.Polygon([new BMap.Point(112.888983,23.112457),
new BMap.Point(112.888985,23.112557),
new BMap.Point(112.889736,23.112523),
new BMap.Point(112.889734,23.112426),
new BMap.Point(112.889048,23.112449),
new BMap.Point(112.888983,23.112457),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH723);  
var  NH723info='丹灶区域丹灶生态工业园金石员工村G座<br>暂无';
NH723.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH723info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH723.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH724=new BMap.Polygon([new BMap.Point(112.970704,23.007433),
new BMap.Point(112.97069,23.010674),
new BMap.Point(112.977381,23.011289),
new BMap.Point(112.980855,23.005771),
new BMap.Point(112.980884,23.005718),
new BMap.Point(112.981504,23.004162),
new BMap.Point(112.978859,23.00421),
new BMap.Point(112.977489,23.004236),
new BMap.Point(112.976882,23.00359),
new BMap.Point(112.976894,23.00349),
new BMap.Point(112.976906,23.003391),
new BMap.Point(112.976921,23.003267),
new BMap.Point(112.976899,23.003019),
new BMap.Point(112.976673,23.000988),
new BMap.Point(112.974864,23.000323),
new BMap.Point(112.973774,23.000995),
new BMap.Point(112.973732,23.001086),
new BMap.Point(112.972662,23.00309),
new BMap.Point(112.972634,23.003237),
new BMap.Point(112.971685,23.004937),
new BMap.Point(112.971614,23.005014),
new BMap.Point(112.971538,23.005118),
new BMap.Point(112.970512,23.006398),
new BMap.Point(112.970505,23.006425),
new BMap.Point(112.970704,23.007433),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH724);  
var  NH724info='丹灶区域丹灶罗行村<br>暂无';
NH724.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH724info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH724.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH725=new BMap.Polygon([new BMap.Point(112.948215,23.094136),
new BMap.Point(112.946792,23.093063),
new BMap.Point(112.946683,23.093081),
new BMap.Point(112.946414,23.093409),
new BMap.Point(112.946408,23.093432),
new BMap.Point(112.946397,23.093473),
new BMap.Point(112.946393,23.093491),
new BMap.Point(112.946378,23.093525),
new BMap.Point(112.945849,23.094231),
new BMap.Point(112.945794,23.094256),
new BMap.Point(112.945443,23.094821),
new BMap.Point(112.945961,23.095327),
new BMap.Point(112.946008,23.095345),
new BMap.Point(112.946052,23.095354),
new BMap.Point(112.946068,23.095378),
new BMap.Point(112.946057,23.095747),
new BMap.Point(112.945844,23.096435),
new BMap.Point(112.94591,23.097083),
new BMap.Point(112.948215,23.094136),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH725);  
var  NH725info='丹灶区域金沙西联康和综合市场<br>暂无';
NH725.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH725info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH725.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH726=new BMap.Polygon([new BMap.Point(112.927932,23.013643),
new BMap.Point(112.927666,23.015996),
new BMap.Point(112.929376,23.016111),
new BMap.Point(112.929657,23.013912),
new BMap.Point(112.927932,23.013643),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH726);  
var  NH726info='丹灶区域佛山市南海超利金刚石工具有限公司<br>暂无';
NH726.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH726info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH726.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH727=new BMap.Polygon([new BMap.Point(112.89797,23.093895),
new BMap.Point(112.898115,23.094584),
new BMap.Point(112.89914,23.094377),
new BMap.Point(112.899,23.093726),
new BMap.Point(112.89797,23.093895),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH727);  
var  NH727info='丹灶区域丹灶生态工业园出租公寓<br>暂无';
NH727.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH727info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH727.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH728=new BMap.Polygon([new BMap.Point(112.984922,22.945341),
new BMap.Point(112.984889,22.94683),
new BMap.Point(112.986056,22.946469),
new BMap.Point(112.986098,22.945577),
new BMap.Point(112.984922,22.945341),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH728);  
var  NH728info='丹灶区域西樵樵园社区<br>暂无';
NH728.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH728info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH728.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH729=new BMap.Polygon([new BMap.Point(112.915297,23.032864),
new BMap.Point(112.915291,23.032988),
new BMap.Point(112.916833,23.033418),
new BMap.Point(112.916901,23.033226),
new BMap.Point(112.915297,23.032864),],  {strokeColor:'#FFCC33', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'#FFCC33'});
map.addOverlay(NH729);  
var  NH729info='丹灶区域苏村和康富楼<br>暂无';
NH729.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH729info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH729.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH730=new BMap.Polygon([new BMap.Point(113.208714,23.208087),
new BMap.Point(113.209249,23.20766),
new BMap.Point(113.212022,23.203058),
new BMap.Point(113.214717,23.196975),
new BMap.Point(113.212179,23.190859),
new BMap.Point(113.210589,23.195657),
new BMap.Point(113.209175,23.199634),
new BMap.Point(113.210365,23.202906),
new BMap.Point(113.208714,23.208087),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH730);  
var  NH730info='里水区域恒大御景半岛；恒大御景湾<br>暂无';
NH730.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH730info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH730.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH731=new BMap.Polygon([new BMap.Point(113.212849,23.183488),
new BMap.Point(113.21547,23.18335),
new BMap.Point(113.215764,23.182027),
new BMap.Point(113.213469,23.181543),
new BMap.Point(113.212849,23.183488),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH731);  
var  NH731info='里水区域金名都红花园在建<br>暂无';
NH731.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH731info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH731.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH732=new BMap.Polygon([new BMap.Point(113.160034,23.167637),
new BMap.Point(113.161894,23.16582),
new BMap.Point(113.161452,23.165409),
new BMap.Point(113.160168,23.165997),
new BMap.Point(113.159497,23.167097),
new BMap.Point(113.15946,23.167165),
new BMap.Point(113.160034,23.167637),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH732);  
var  NH732info='里水区域珠江峰景湾<br>暂无';
NH732.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH732info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH732.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH733=new BMap.Polygon([new BMap.Point(113.162738,23.164782),
new BMap.Point(113.167826,23.159007),
new BMap.Point(113.166478,23.157267),
new BMap.Point(113.165575,23.156999),
new BMap.Point(113.164494,23.15838),
new BMap.Point(113.16419,23.160923),
new BMap.Point(113.160909,23.161071),
new BMap.Point(113.162738,23.164782),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH733);  
var  NH733info='里水区域里水班芙小城<br>暂无';
NH733.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH733info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH733.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH734=new BMap.Polygon([new BMap.Point(113.136107,23.254336),
new BMap.Point(113.138447,23.254453),
new BMap.Point(113.138585,23.253369),
new BMap.Point(113.136217,23.252949),
new BMap.Point(113.136107,23.254336),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH734);  
var  NH734info='里水区域金溪蓝湾<br>暂无';
NH734.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH734info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH734.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH735=new BMap.Polygon([new BMap.Point(113.1708,23.204466),
new BMap.Point(113.171502,23.204443),
new BMap.Point(113.171581,23.203787),
new BMap.Point(113.170889,23.203806),
new BMap.Point(113.1708,23.204466),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH735);  
var  NH735info='里水区域里水镇政府<br>暂无';
NH735.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH735info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH735.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH736=new BMap.Polygon([new BMap.Point(113.166343,23.206042),
new BMap.Point(113.167393,23.205977),
new BMap.Point(113.167503,23.205116),
new BMap.Point(113.166333,23.205112),
new BMap.Point(113.166343,23.206042),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH736);  
var  NH736info='里水区域南海第三人民医院<br>暂无';
NH736.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH736info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH736.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH737=new BMap.Polygon([new BMap.Point(113.178427,23.178249),
new BMap.Point(113.178957,23.177872),
new BMap.Point(113.178716,23.171433),
new BMap.Point(113.17606,23.171471),
new BMap.Point(113.175065,23.172866),
new BMap.Point(113.178427,23.178249),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH737);  
var  NH737info='里水区域里水镇南海管业城一期<br>暂无';
NH737.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH737info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH737.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH738=new BMap.Polygon([new BMap.Point(113.184747,23.215448),
new BMap.Point(113.187863,23.215467),
new BMap.Point(113.187863,23.215403),
new BMap.Point(113.18735,23.213248),
new BMap.Point(113.184559,23.213505),
new BMap.Point(113.184747,23.215448),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH738);  
var  NH738info='里水区域中企绿色总部中心在建<br>暂无';
NH738.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH738info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH738.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH739=new BMap.Polygon([new BMap.Point(113.177618,23.239303),
new BMap.Point(113.179392,23.238011),
new BMap.Point(113.17823,23.236534),
new BMap.Point(113.176315,23.237477),
new BMap.Point(113.177618,23.239303),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH739);  
var  NH739info='里水区域金叶村<br>暂无';
NH739.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH739info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH739.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH740=new BMap.Polygon([new BMap.Point(113.169217,23.248883),
new BMap.Point(113.174598,23.241954),
new BMap.Point(113.171167,23.239888),
new BMap.Point(113.166132,23.245368),
new BMap.Point(113.169217,23.248883),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH740);  
var  NH740info='里水区域海元物流<br>暂无';
NH740.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH740info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH740.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH741=new BMap.Polygon([new BMap.Point(113.165088,23.272026),
new BMap.Point(113.16501,23.273526),
new BMap.Point(113.167008,23.273629),
new BMap.Point(113.167104,23.272157),
new BMap.Point(113.165088,23.272026),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH741);  
var  NH741info='里水区域鲁岗村<br>暂无';
NH741.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH741info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH741.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH742=new BMap.Polygon([new BMap.Point(113.185052,23.191866),
new BMap.Point(113.190626,23.191304),
new BMap.Point(113.190567,23.188705),
new BMap.Point(113.184935,23.189932),
new BMap.Point(113.185052,23.191866),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH742);  
var  NH742info='里水区域流潮村<br>暂无';
NH742.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH742info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH742.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH743=new BMap.Polygon([new BMap.Point(113.187512,23.200666),
new BMap.Point(113.188167,23.204402),
new BMap.Point(113.190822,23.20365),
new BMap.Point(113.190798,23.200268),
new BMap.Point(113.187512,23.200666),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH743);  
var  NH743info='里水区域五一村<br>暂无';
NH743.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH743info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH743.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH744=new BMap.Polygon([new BMap.Point(113.176764,23.143127),
new BMap.Point(113.180143,23.140098),
new BMap.Point(113.179812,23.139562),
new BMap.Point(113.17923,23.139182),
new BMap.Point(113.178631,23.138802),
new BMap.Point(113.176259,23.139146),
new BMap.Point(113.176072,23.139671),
new BMap.Point(113.1764,23.140586),
new BMap.Point(113.176344,23.141981),
new BMap.Point(113.176764,23.143127),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH744);  
var  NH744info='黄岐区域合生君景湾<br>暂无';
NH744.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH744info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH744.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH745=new BMap.Polygon([new BMap.Point(113.20147,23.11845),
new BMap.Point(113.200643,23.118445),
new BMap.Point(113.200568,23.118612),
new BMap.Point(113.201419,23.118992),
new BMap.Point(113.201683,23.118548),
new BMap.Point(113.20147,23.11845),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH745);  
var  NH745info='黄岐区域荔盈大厦<br>暂无';
NH745.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH745info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH745.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH746=new BMap.Polygon([new BMap.Point(113.198942,23.121725),
new BMap.Point(113.198282,23.12181),
new BMap.Point(113.198316,23.122147),
new BMap.Point(113.198859,23.122064),
new BMap.Point(113.198961,23.121819),
new BMap.Point(113.198942,23.121725),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH746);  
var  NH746info='黄岐区域和丰天地<br>暂无';
NH746.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH746info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH746.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH747=new BMap.Polygon([new BMap.Point(113.196296,23.114081),
new BMap.Point(113.194616,23.114105),
new BMap.Point(113.194616,23.114116),
new BMap.Point(113.194632,23.114344),
new BMap.Point(113.195955,23.115538),
new BMap.Point(113.196218,23.115421),
new BMap.Point(113.196296,23.114081),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH747);  
var  NH747info='黄岐区域嘉洲广场<br>暂无';
NH747.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH747info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH747.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH748=new BMap.Polygon([new BMap.Point(113.202944,23.124951),
new BMap.Point(113.202414,23.125108),
new BMap.Point(113.202616,23.12563),
new BMap.Point(113.202838,23.12557),
new BMap.Point(113.202899,23.125283),
new BMap.Point(113.202944,23.124951),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH748);  
var  NH748info='黄岐区域黄岐顺景花园<br>暂无';
NH748.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH748info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH748.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH749=new BMap.Polygon([new BMap.Point(113.197749,23.117453),
new BMap.Point(113.198291,23.117616),
new BMap.Point(113.198377,23.117147),
new BMap.Point(113.197968,23.116956),
new BMap.Point(113.197749,23.117453),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH749);  
var  NH749info='黄岐区域黄岐北苑大厦<br>暂无';
NH749.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH749info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH749.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH750=new BMap.Polygon([new BMap.Point(113.197874,23.118136),
new BMap.Point(113.196966,23.117377),
new BMap.Point(113.196908,23.11772),
new BMap.Point(113.197487,23.118161),
new BMap.Point(113.197874,23.118171),
new BMap.Point(113.197874,23.118136),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH750);  
var  NH750info='黄岐区域黄岐岐城大厦<br>暂无';
NH750.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH750info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH750.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH751=new BMap.Polygon([new BMap.Point(113.198938,23.122378),
new BMap.Point(113.196476,23.122561),
new BMap.Point(113.196509,23.12276),
new BMap.Point(113.198929,23.122509),
new BMap.Point(113.198938,23.122378),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH751);  
var  NH751info='黄岐区域黄岐岐苑大厦<br>暂无';
NH751.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH751info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH751.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH752=new BMap.Polygon([new BMap.Point(113.190759,23.113137),
new BMap.Point(113.191385,23.113119),
new BMap.Point(113.191773,23.112693),
new BMap.Point(113.190841,23.111953),
new BMap.Point(113.190706,23.11199),
new BMap.Point(113.190759,23.113137),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH752);  
var  NH752info='黄岐区域城际大厦<br>暂无';
NH752.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH752info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH752.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH753=new BMap.Polygon([new BMap.Point(113.1936,23.114566),
new BMap.Point(113.193212,23.114585),
new BMap.Point(113.19327,23.11615),
new BMap.Point(113.19415,23.116129),
new BMap.Point(113.194186,23.115752),
new BMap.Point(113.193672,23.115264),
new BMap.Point(113.193811,23.114739),
new BMap.Point(113.1936,23.114566),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH753);  
var  NH753info='黄岐区域风度国际名苑<br>暂无';
NH753.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH753info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH753.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH754=new BMap.Polygon([new BMap.Point(113.183627,23.135284),
new BMap.Point(113.182509,23.135645),
new BMap.Point(113.183204,23.136088),
new BMap.Point(113.184333,23.136173),
new BMap.Point(113.185307,23.136251),
new BMap.Point(113.185693,23.136119),
new BMap.Point(113.18594,23.135576),
new BMap.Point(113.185755,23.135075),
new BMap.Point(113.185359,23.134904),
new BMap.Point(113.183627,23.135284),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH754);  
var  NH754info='黄岐区域碧水湾<br>暂无';
NH754.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH754info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH754.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH755=new BMap.Polygon([new BMap.Point(113.194962,23.116417),
new BMap.Point(113.194263,23.115892),
new BMap.Point(113.19427,23.116169),
new BMap.Point(113.194009,23.116275),
new BMap.Point(113.194012,23.116636),
new BMap.Point(113.194888,23.116786),
new BMap.Point(113.194962,23.116417),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH755);  
var  NH755info='黄岐区域黄岐怡和新村<br>暂无';
NH755.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH755info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH755.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH756=new BMap.Polygon([new BMap.Point(113.198593,23.12956),
new BMap.Point(113.196894,23.130216),
new BMap.Point(113.198479,23.132402),
new BMap.Point(113.200913,23.132417),
new BMap.Point(113.200851,23.13101),
new BMap.Point(113.200002,23.130869),
new BMap.Point(113.200074,23.130275),
new BMap.Point(113.199247,23.130341),
new BMap.Point(113.198593,23.12956),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH756);  
var  NH756info='黄岐区域白天鹅花园<br>暂无';
NH756.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH756info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH756.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH757=new BMap.Polygon([new BMap.Point(113.196244,23.137739),
new BMap.Point(113.194894,23.137694),
new BMap.Point(113.194857,23.138501),
new BMap.Point(113.194954,23.138631),
new BMap.Point(113.196159,23.138595),
new BMap.Point(113.196244,23.137739),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH757);  
var  NH757info='黄岐区域海北广场<br>暂无';
NH757.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH757info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH757.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH758=new BMap.Polygon([new BMap.Point(113.187409,23.156887),
new BMap.Point(113.186347,23.157163),
new BMap.Point(113.18638,23.158204),
new BMap.Point(113.188294,23.161487),
new BMap.Point(113.190095,23.161787),
new BMap.Point(113.191708,23.162346),
new BMap.Point(113.192674,23.161656),
new BMap.Point(113.192556,23.160527),
new BMap.Point(113.192776,23.15858),
new BMap.Point(113.193433,23.157727),
new BMap.Point(113.190687,23.155632),
new BMap.Point(113.19196,23.15395),
new BMap.Point(113.192766,23.154452),
new BMap.Point(113.192952,23.154168),
new BMap.Point(113.19233,23.153641),
new BMap.Point(113.192384,23.153119),
new BMap.Point(113.190712,23.152272),
new BMap.Point(113.189943,23.153314),
new BMap.Point(113.190429,23.154105),
new BMap.Point(113.189846,23.155277),
new BMap.Point(113.18863,23.154599),
new BMap.Point(113.187076,23.155704),
new BMap.Point(113.187409,23.156887),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH758);  
var  NH758info='黄岐区域万科四季花城<br>暂无';
NH758.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH758info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH758.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH759=new BMap.Polygon([new BMap.Point(113.190407,23.111727),
new BMap.Point(113.18998,23.111688),
new BMap.Point(113.190018,23.112256),
new BMap.Point(113.1904,23.112275),
new BMap.Point(113.190407,23.111727),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH759);  
var  NH759info='黄岐区域怡苑大厦<br>暂无';
NH759.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH759info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH759.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH760=new BMap.Polygon([new BMap.Point(113.193169,23.121258),
new BMap.Point(113.193179,23.12189),
new BMap.Point(113.193659,23.121931),
new BMap.Point(113.193541,23.121221),
new BMap.Point(113.193169,23.121258),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH760);  
var  NH760info='黄岐区域怡安阁<br>暂无';
NH760.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH760info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH760.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH761=new BMap.Polygon([new BMap.Point(113.17887,23.0891),
new BMap.Point(113.178257,23.08886),
new BMap.Point(113.17814,23.089105),
new BMap.Point(113.178437,23.089241),
new BMap.Point(113.178348,23.089763),
new BMap.Point(113.179234,23.089957),
new BMap.Point(113.179559,23.089426),
new BMap.Point(113.179142,23.089142),
new BMap.Point(113.179214,23.088993),
new BMap.Point(113.178994,23.08887),
new BMap.Point(113.17887,23.0891),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH761);  
var  NH761info='盐步区域聚龙花园<br>暂无';
NH761.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH761info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH761.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH762=new BMap.Polygon([new BMap.Point(113.181455,23.090874),
new BMap.Point(113.181322,23.090955),
new BMap.Point(113.181396,23.091262),
new BMap.Point(113.181526,23.091137),
new BMap.Point(113.181455,23.090874),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH762);  
var  NH762info='盐步区域怡乐居<br>暂无';
NH762.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH762info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH762.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH763=new BMap.Polygon([new BMap.Point(113.217878,23.100396),
new BMap.Point(113.216037,23.100368),
new BMap.Point(113.216024,23.100392),
new BMap.Point(113.215934,23.101134),
new BMap.Point(113.217963,23.101706),
new BMap.Point(113.218398,23.100844),
new BMap.Point(113.218203,23.100459),
new BMap.Point(113.218879,23.099694),
new BMap.Point(113.21971,23.099961),
new BMap.Point(113.221451,23.099579),
new BMap.Point(113.220808,23.098566),
new BMap.Point(113.219964,23.098824),
new BMap.Point(113.21964,23.098797),
new BMap.Point(113.219197,23.09947),
new BMap.Point(113.218762,23.099635),
new BMap.Point(113.217878,23.100396),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH763);  
var  NH763info='盐步区域景裕嘉园<br>暂无';
NH763.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH763info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH763.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH764=new BMap.Polygon([new BMap.Point(113.183067,23.095615),
new BMap.Point(113.183325,23.095629),
new BMap.Point(113.183649,23.09546),
new BMap.Point(113.183494,23.095171),
new BMap.Point(113.183168,23.095283),
new BMap.Point(113.183014,23.094886),
new BMap.Point(113.182923,23.094878),
new BMap.Point(113.18286,23.094585),
new BMap.Point(113.182646,23.094597),
new BMap.Point(113.18261,23.094506),
new BMap.Point(113.182396,23.094522),
new BMap.Point(113.182384,23.09432),
new BMap.Point(113.182196,23.094339),
new BMap.Point(113.182176,23.094706),
new BMap.Point(113.182345,23.09507),
new BMap.Point(113.182433,23.095425),
new BMap.Point(113.182925,23.095389),
new BMap.Point(113.183067,23.095615),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH764);  
var  NH764info='盐步区域雅居尚筑<br>暂无';
NH764.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH764info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH764.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH765=new BMap.Polygon([new BMap.Point(113.179247,23.093413),
new BMap.Point(113.179673,23.094344),
new BMap.Point(113.180205,23.094198),
new BMap.Point(113.180064,23.093809),
new BMap.Point(113.180312,23.093781),
new BMap.Point(113.180215,23.093446),
new BMap.Point(113.179953,23.093469),
new BMap.Point(113.179546,23.092799),
new BMap.Point(113.179053,23.092942),
new BMap.Point(113.178914,23.093227),
new BMap.Point(113.179247,23.093413),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH765);  
var  NH765info='盐步区域怡雅苑<br>暂无';
NH765.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH765info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH765.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH766=new BMap.Polygon([new BMap.Point(113.178151,23.11553),
new BMap.Point(113.179447,23.115372),
new BMap.Point(113.179358,23.114744),
new BMap.Point(113.179139,23.114391),
new BMap.Point(113.179114,23.11405),
new BMap.Point(113.178049,23.114351),
new BMap.Point(113.178151,23.11553),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH766);  
var  NH766info='盐步区域冠曦苑<br>暂无';
NH766.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH766info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH766.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH767=new BMap.Polygon([new BMap.Point(113.151474,23.107119),
new BMap.Point(113.15148,23.111117),
new BMap.Point(113.15288,23.111166),
new BMap.Point(113.152973,23.107183),
new BMap.Point(113.151474,23.107119),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH767);  
var  NH767info='盐步区域九龙小商品批发城<br>暂无';
NH767.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH767info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH767.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH768=new BMap.Polygon([new BMap.Point(113.177691,23.109336),
new BMap.Point(113.175356,23.109244),
new BMap.Point(113.175356,23.109273),
new BMap.Point(113.175508,23.110549),
new BMap.Point(113.177358,23.110433),
new BMap.Point(113.177364,23.110327),
new BMap.Point(113.1783,23.110362),
new BMap.Point(113.178949,23.110592),
new BMap.Point(113.179219,23.109844),
new BMap.Point(113.18016,23.110029),
new BMap.Point(113.180321,23.109458),
new BMap.Point(113.177876,23.109266),
new BMap.Point(113.177691,23.109336),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH768);  
var  NH768info='盐步区域荟景豪庭<br>暂无';
NH768.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH768info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH768.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH769=new BMap.Polygon([new BMap.Point(113.174285,23.11325),
new BMap.Point(113.174633,23.114472),
new BMap.Point(113.176371,23.114008),
new BMap.Point(113.175948,23.112758),
new BMap.Point(113.174285,23.11325),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH769);  
var  NH769info='盐步区域银丰花园南区<br>暂无';
NH769.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH769info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH769.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH770=new BMap.Polygon([new BMap.Point(113.176673,23.11393),
new BMap.Point(113.177701,23.113742),
new BMap.Point(113.17786,23.113199),
new BMap.Point(113.177786,23.112676),
new BMap.Point(113.177915,23.112023),
new BMap.Point(113.177187,23.11203),
new BMap.Point(113.176985,23.112691),
new BMap.Point(113.176278,23.112814),
new BMap.Point(113.176673,23.11393),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH770);  
var  NH770info='盐步区域银丰花园南区二期<br>暂无';
NH770.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH770info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH770.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH771=new BMap.Polygon([new BMap.Point(113.178609,23.097694),
new BMap.Point(113.178259,23.098725),
new BMap.Point(113.178634,23.098801),
new BMap.Point(113.178596,23.09897),
new BMap.Point(113.180013,23.099302),
new BMap.Point(113.180735,23.098195),
new BMap.Point(113.179667,23.097774),
new BMap.Point(113.178609,23.097694),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH771);  
var  NH771info='盐步区域骏雅豪庭<br>暂无';
NH771.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH771info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH771.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH772=new BMap.Polygon([new BMap.Point(113.174973,23.09041),
new BMap.Point(113.175975,23.091623),
new BMap.Point(113.176211,23.091569),
new BMap.Point(113.176414,23.090498),
new BMap.Point(113.176164,23.090373),
new BMap.Point(113.176197,23.09007),
new BMap.Point(113.17503,23.08977),
new BMap.Point(113.174997,23.09003),
new BMap.Point(113.174973,23.09041),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH772);  
var  NH772info='盐步区域河西花园<br>暂无';
NH772.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH772info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH772.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH773=new BMap.Polygon([new BMap.Point(113.183279,23.102947),
new BMap.Point(113.183048,23.103958),
new BMap.Point(113.183334,23.104034),
new BMap.Point(113.183625,23.103033),
new BMap.Point(113.183279,23.102947),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH773);  
var  NH773info='盐步区域华厦花园<br>暂无';
NH773.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH773info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH773.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH774=new BMap.Polygon([new BMap.Point(113.17384,23.115848),
new BMap.Point(113.174009,23.116365),
new BMap.Point(113.174616,23.116207),
new BMap.Point(113.174579,23.116047),
new BMap.Point(113.174979,23.115956),
new BMap.Point(113.174917,23.115602),
new BMap.Point(113.17384,23.115848),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH774);  
var  NH774info='盐步区域华丽花园<br>暂无';
NH774.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH774info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH774.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH775=new BMap.Polygon([new BMap.Point(113.257978,23.042219),
new BMap.Point(113.259894,23.042192),
new BMap.Point(113.260862,23.040623),
new BMap.Point(113.260529,23.03977),
new BMap.Point(113.259319,23.039668),
new BMap.Point(113.2578,23.040298),
new BMap.Point(113.257978,23.042219),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH775);  
var  NH775info='平洲区域中海万锦熙岸<br>暂无';
NH775.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH775info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH775.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH776=new BMap.Polygon([new BMap.Point(113.252696,23.041699),
new BMap.Point(113.255858,23.041991),
new BMap.Point(113.255821,23.040321),
new BMap.Point(113.254808,23.039574),
new BMap.Point(113.254733,23.037617),
new BMap.Point(113.252658,23.037683),
new BMap.Point(113.252696,23.041699),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH776);  
var  NH776info='平洲区域保利西雅图<br>暂无';
NH776.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH776info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH776.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH777=new BMap.Polygon([new BMap.Point(113.242345,23.037956),
new BMap.Point(113.242356,23.039392),
new BMap.Point(113.244344,23.039651),
new BMap.Point(113.244586,23.040424),
new BMap.Point(113.245969,23.040447),
new BMap.Point(113.245832,23.038741),
new BMap.Point(113.246314,23.037796),
new BMap.Point(113.247814,23.037854),
new BMap.Point(113.248247,23.039275),
new BMap.Point(113.24983,23.04153),
new BMap.Point(113.251744,23.041675),
new BMap.Point(113.251937,23.037176),
new BMap.Point(113.249766,23.035699),
new BMap.Point(113.248233,23.035353),
new BMap.Point(113.247332,23.036036),
new BMap.Point(113.245236,23.036029),
new BMap.Point(113.2447,23.03642),
new BMap.Point(113.244689,23.037934),
new BMap.Point(113.242345,23.037956),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH777);  
var  NH777info='平洲区域三山南村&禾仰村&正街村&奕东村<br>暂无';
NH777.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH777info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH777.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH778=new BMap.Polygon([new BMap.Point(113.255212,23.030307),
new BMap.Point(113.252703,23.029762),
new BMap.Point(113.252647,23.031194),
new BMap.Point(113.255046,23.031374),
new BMap.Point(113.255212,23.030307),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH778);  
var  NH778info='平洲区域三山科技创业产业园<br>暂无';
NH778.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH778info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH778.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH779=new BMap.Polygon([new BMap.Point(113.232573,23.004466),
new BMap.Point(113.231202,23.007336),
new BMap.Point(113.233699,23.005684),
new BMap.Point(113.235239,23.005291),
new BMap.Point(113.237242,23.007343),
new BMap.Point(113.23933,23.007601),
new BMap.Point(113.239994,23.006024),
new BMap.Point(113.24285,23.005194),
new BMap.Point(113.246796,23.006321),
new BMap.Point(113.250971,23.008409),
new BMap.Point(113.254178,23.008082),
new BMap.Point(113.25581,23.007405),
new BMap.Point(113.257806,23.003799),
new BMap.Point(113.256074,23.003277),
new BMap.Point(113.25428,23.004326),
new BMap.Point(113.250368,23.003951),
new BMap.Point(113.248807,23.002386),
new BMap.Point(113.245901,23.001602),
new BMap.Point(113.241059,23.002866),
new BMap.Point(113.23919,23.001983),
new BMap.Point(113.237452,23.001227),
new BMap.Point(113.233878,23.003639),
new BMap.Point(113.232573,23.004466),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH779);  
var  NH779info='平洲区域林岳西一村&西二村&西三村&街头村&西埗村&南福村&林岳村&东沙村<br>暂无';
NH779.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH779info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH779.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH780=new BMap.Polygon([new BMap.Point(113.221786,23.016116),
new BMap.Point(113.224662,23.018317),
new BMap.Point(113.226299,23.017559),
new BMap.Point(113.22682,23.016627),
new BMap.Point(113.229051,23.019614),
new BMap.Point(113.231922,23.018383),
new BMap.Point(113.230147,23.014572),
new BMap.Point(113.229171,23.013896),
new BMap.Point(113.226229,23.014605),
new BMap.Point(113.225707,23.015506),
new BMap.Point(113.222588,23.01465),
new BMap.Point(113.221786,23.016116),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH780);  
var  NH780info='平洲区域平南社区祥罗村&五斗村&罗冲村&顺利村<br>暂无';
NH780.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH780info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH780.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH781=new BMap.Polygon([new BMap.Point(113.185134,23.022894),
new BMap.Point(113.185265,23.024044),
new BMap.Point(113.18804,23.025201),
new BMap.Point(113.189117,23.023957),
new BMap.Point(113.186934,23.022659),
new BMap.Point(113.185134,23.022894),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH781);  
var  NH781info='平洲区域金穗花园<br>暂无';
NH781.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH781info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH781.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH782=new BMap.Polygon([new BMap.Point(113.193793,23.026707),
new BMap.Point(113.191266,23.027642),
new BMap.Point(113.190904,23.029201),
new BMap.Point(113.191373,23.030226),
new BMap.Point(113.195458,23.030211),
new BMap.Point(113.196216,23.028238),
new BMap.Point(113.196317,23.02764),
new BMap.Point(113.19636,23.026765),
new BMap.Point(113.193793,23.026707),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH782);  
var  NH782info='平洲区域平西社区上良村&聚贤村&坑边村&马根村&隔涌村&兴仁村&蓬涌村&聚龙村&深涌村<br>暂无';
NH782.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH782info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH782.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH783=new BMap.Polygon([new BMap.Point(113.185684,23.007028),
new BMap.Point(113.186665,23.019523),
new BMap.Point(113.187907,23.020298),
new BMap.Point(113.188976,23.019776),
new BMap.Point(113.188773,23.016856),
new BMap.Point(113.188571,23.013193),
new BMap.Point(113.194261,23.013508),
new BMap.Point(113.194234,23.012103),
new BMap.Point(113.188629,23.011305),
new BMap.Point(113.188312,23.006371),
new BMap.Point(113.186868,23.005972),
new BMap.Point(113.185684,23.007028),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH783);  
var  NH783info='平洲区域麻洪村及平胜村及西龙村及瓜步村<br>暂无';
NH783.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH783info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH783.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH784=new BMap.Polygon([new BMap.Point(113.180226,23.031546),
new BMap.Point(113.180293,23.035081),
new BMap.Point(113.183298,23.035174),
new BMap.Point(113.183277,23.032221),
new BMap.Point(113.18096,23.031417),
new BMap.Point(113.180226,23.031546),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH784);  
var  NH784info='平洲区域瀚天科技城<br>暂无';
NH784.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH784info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH784.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH785=new BMap.Polygon([new BMap.Point(113.194586,23.035538),
new BMap.Point(113.193925,23.038131),
new BMap.Point(113.195528,23.039422),
new BMap.Point(113.196019,23.039286),
new BMap.Point(113.196778,23.038369),
new BMap.Point(113.194586,23.035538),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH785);  
var  NH785info='平洲区域富丰铂丽锦麟<br>暂无';
NH785.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH785info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH785.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH786=new BMap.Polygon([new BMap.Point(113.189064,23.038523),
new BMap.Point(113.18913,23.040088),
new BMap.Point(113.191079,23.040109),
new BMap.Point(113.190911,23.03855),
new BMap.Point(113.189064,23.038523),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH786);  
var  NH786info='平洲区域海伦堡海汇广场<br>暂无';
NH786.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH786info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH786.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH787=new BMap.Polygon([new BMap.Point(113.182634,23.030501),
new BMap.Point(113.181895,23.030738),
new BMap.Point(113.181887,23.031085),
new BMap.Point(113.183442,23.031799),
new BMap.Point(113.18344,23.030912),
new BMap.Point(113.182634,23.030501),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH787);  
var  NH787info='平洲区域瀚天科技城宿舍<br>暂无';
NH787.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH787info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH787.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH788=new BMap.Polygon([new BMap.Point(113.197532,23.047215),
new BMap.Point(113.196837,23.047259),
new BMap.Point(113.196923,23.047842),
new BMap.Point(113.19766,23.047759),
new BMap.Point(113.197532,23.047215),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH788);  
var  NH788info='平洲区域丽和苑<br>暂无';
NH788.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH788info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH788.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH789=new BMap.Polygon([new BMap.Point(113.225638,23.03378),
new BMap.Point(113.224331,23.033376),
new BMap.Point(113.222694,23.035389),
new BMap.Point(113.222803,23.035953),
new BMap.Point(113.22437,23.03656),
new BMap.Point(113.225638,23.03378),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH789);  
var  NH789info='平洲区域基业花园<br>暂无';
NH789.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH789info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH789.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH790=new BMap.Polygon([new BMap.Point(113.221022,23.041265),
new BMap.Point(113.219998,23.041566),
new BMap.Point(113.220177,23.042282),
new BMap.Point(113.221231,23.042016),
new BMap.Point(113.221022,23.041265),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH790);  
var  NH790info='平洲区域平洲集团宿舍<br>暂无';
NH790.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH790info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH790.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH791=new BMap.Polygon([new BMap.Point(113.239854,23.016455),
new BMap.Point(113.238046,23.012547),
new BMap.Point(113.236166,23.0124),
new BMap.Point(113.236046,23.016338),
new BMap.Point(113.239854,23.016455),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH791);  
var  NH791info='平洲区域林岳工业区<br>暂无';
NH791.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH791info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH791.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH792=new BMap.Polygon([new BMap.Point(113.186674,23.030927),
new BMap.Point(113.189183,23.029821),
new BMap.Point(113.188775,23.028696),
new BMap.Point(113.186057,23.029397),
new BMap.Point(113.186674,23.030927),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH792);  
var  NH792info='平洲区域平洲工业园<br>暂无';
NH792.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH792info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH792.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH793=new BMap.Polygon([new BMap.Point(113.252014,23.036194),
new BMap.Point(113.251964,23.035427),
new BMap.Point(113.249878,23.034767),
new BMap.Point(113.24997,23.036131),
new BMap.Point(113.252014,23.036194),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH793);  
var  NH793info='平洲区域东区工业区<br>暂无';
NH793.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH793info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH793.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH794=new BMap.Polygon([new BMap.Point(113.246804,23.034625),
new BMap.Point(113.246651,23.034966),
new BMap.Point(113.248047,23.035153),
new BMap.Point(113.248139,23.034426),
new BMap.Point(113.246804,23.034625),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH794);  
var  NH794info='平洲区域奕东市场商场<br>暂无';
NH794.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH794info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH794.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH795=new BMap.Polygon([new BMap.Point(113.147166,23.109758),
new BMap.Point(113.148075,23.109738),
new BMap.Point(113.148052,23.109356),
new BMap.Point(113.147133,23.109398),
new BMap.Point(113.147166,23.109758),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH795);  
var  NH795info='大沥区域好景楼<br>暂无';
NH795.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH795info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH795.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH796=new BMap.Polygon([new BMap.Point(113.133926,23.115961),
new BMap.Point(113.133085,23.116107),
new BMap.Point(113.133108,23.11645),
new BMap.Point(113.134274,23.116454),
new BMap.Point(113.134231,23.115978),
new BMap.Point(113.133926,23.115961),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH796);  
var  NH796info='大沥区域德明大厦<br>暂无';
NH796.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH796info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH796.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH797=new BMap.Polygon([new BMap.Point(113.051769,23.135463),
new BMap.Point(113.051022,23.135529),
new BMap.Point(113.051333,23.136564),
new BMap.Point(113.051973,23.136425),
new BMap.Point(113.051769,23.135463),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH797);  
var  NH797info='大沥区域有色金属宿舍楼<br>暂无';
NH797.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH797info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH797.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH798=new BMap.Polygon([new BMap.Point(113.128594,23.118403),
new BMap.Point(113.128596,23.118772),
new BMap.Point(113.129382,23.118821),
new BMap.Point(113.129407,23.118329),
new BMap.Point(113.128594,23.118403),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH798);  
var  NH798info='大沥区域兴隆大厦<br>暂无';
NH798.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH798info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH798.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH799=new BMap.Polygon([new BMap.Point(113.147126,23.109866),
new BMap.Point(113.146644,23.109896),
new BMap.Point(113.146669,23.110025),
new BMap.Point(113.14715,23.109981),
new BMap.Point(113.147126,23.109866),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH799);  
var  NH799info='大沥区域荣阳大厦<br>暂无';
NH799.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH799info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH799.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH800=new BMap.Polygon([new BMap.Point(113.109273,23.10968),
new BMap.Point(113.10853,23.109702),
new BMap.Point(113.108572,23.11003),
new BMap.Point(113.108704,23.110184),
new BMap.Point(113.109338,23.11028),
new BMap.Point(113.109273,23.10968),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH800);  
var  NH800info='大沥区域太平保障房<br>暂无';
NH800.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH800info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH800.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH801=new BMap.Polygon([new BMap.Point(113.064868,23.137014),
new BMap.Point(113.062151,23.136971),
new BMap.Point(113.0618,23.138198),
new BMap.Point(113.062878,23.138847),
new BMap.Point(113.064952,23.140024),
new BMap.Point(113.066637,23.140271),
new BMap.Point(113.065391,23.139567),
new BMap.Point(113.065707,23.138336),
new BMap.Point(113.068763,23.138961),
new BMap.Point(113.068894,23.138411),
new BMap.Point(113.067882,23.138074),
new BMap.Point(113.068177,23.137612),
new BMap.Point(113.064868,23.137014),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH801);  
var  NH801info='大沥区域佛山市南海区大沥佛大北院<br>暂无';
NH801.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH801info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH801.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH802=new BMap.Polygon([new BMap.Point(113.130513,23.118062),
new BMap.Point(113.13104,23.118103),
new BMap.Point(113.131073,23.11676),
new BMap.Point(113.130444,23.117084),
new BMap.Point(113.130513,23.118062),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH802);  
var  NH802info='大沥区域名汇苑<br>暂无';
NH802.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH802info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH802.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH803=new BMap.Polygon([new BMap.Point(113.120958,23.109909),
new BMap.Point(113.119352,23.109697),
new BMap.Point(113.119039,23.111092),
new BMap.Point(113.120694,23.111399),
new BMap.Point(113.120958,23.109909),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH803);  
var  NH803info='大沥区域名汇城市花园<br>暂无';
NH803.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH803info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH803.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH804=new BMap.Polygon([new BMap.Point(113.146573,23.110757),
new BMap.Point(113.146185,23.110762),
new BMap.Point(113.146199,23.110946),
new BMap.Point(113.146595,23.110953),
new BMap.Point(113.146573,23.110757),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH804);  
var  NH804info='大沥区域新业大厦<br>暂无';
NH804.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH804info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH804.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH805=new BMap.Polygon([new BMap.Point(113.146168,23.111282),
new BMap.Point(113.145903,23.111258),
new BMap.Point(113.145895,23.111388),
new BMap.Point(113.146176,23.11137),
new BMap.Point(113.146168,23.111282),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH805);  
var  NH805info='大沥区域硫都大厦<br>暂无';
NH805.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH805info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH805.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH806=new BMap.Polygon([new BMap.Point(113.122696,23.111427),
new BMap.Point(113.121997,23.111338),
new BMap.Point(113.12195,23.111614),
new BMap.Point(113.12264,23.111743),
new BMap.Point(113.122696,23.111427),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH806);  
var  NH806info='大沥区域金雅轩<br>暂无';
NH806.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH806info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH806.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH807=new BMap.Polygon([new BMap.Point(113.131925,23.114559),
new BMap.Point(113.13191,23.114991),
new BMap.Point(113.132111,23.115015),
new BMap.Point(113.132116,23.114562),
new BMap.Point(113.131925,23.114559),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH807);  
var  NH807info='大沥区域金逸轩<br>暂无';
NH807.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH807info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH807.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH808=new BMap.Polygon([new BMap.Point(113.14711,23.110752),
new BMap.Point(113.147222,23.110936),
new BMap.Point(113.147547,23.110724),
new BMap.Point(113.147411,23.110562),
new BMap.Point(113.14711,23.110752),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH808);  
var  NH808info='大沥区域金名商厦<br>暂无';
NH808.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH808info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH808.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH809=new BMap.Polygon([new BMap.Point(113.14557,23.111127),
new BMap.Point(113.145276,23.111093),
new BMap.Point(113.145353,23.111376),
new BMap.Point(113.145369,23.111377),
new BMap.Point(113.145562,23.111379),
new BMap.Point(113.14557,23.111127),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH809);  
var  NH809info='大沥区域金碧商城<br>暂无';
NH809.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH809info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH809.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH810=new BMap.Polygon([new BMap.Point(113.061622,23.108011),
new BMap.Point(113.061217,23.108903),
new BMap.Point(113.06233,23.108999),
new BMap.Point(113.063062,23.107038),
new BMap.Point(113.062425,23.10664),
new BMap.Point(113.061777,23.105943),
new BMap.Point(113.061576,23.103076),
new BMap.Point(113.061033,23.100644),
new BMap.Point(113.060531,23.10061),
new BMap.Point(113.061472,23.105346),
new BMap.Point(113.061692,23.106316),
new BMap.Point(113.058428,23.106344),
new BMap.Point(113.057243,23.105429),
new BMap.Point(113.057195,23.104002),
new BMap.Point(113.055407,23.10409),
new BMap.Point(113.05532,23.104534),
new BMap.Point(113.057127,23.105628),
new BMap.Point(113.058645,23.106558),
new BMap.Point(113.06169,23.106526),
new BMap.Point(113.062063,23.106911),
new BMap.Point(113.062316,23.10748),
new BMap.Point(113.061622,23.108011),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH810);  
var  NH810info='大沥区域雍怡雅居  骏景豪苑  晓峰豪庭<br>暂无';
NH810.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH810info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH810.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH811=new BMap.Polygon([new BMap.Point(113.068118,23.106754),
new BMap.Point(113.068025,23.107102),
new BMap.Point(113.068132,23.107108),
new BMap.Point(113.068331,23.107094),
new BMap.Point(113.068716,23.106757),
new BMap.Point(113.068737,23.106558),
new BMap.Point(113.068118,23.106754),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH811);  
var  NH811info='大沥区域金棕榈湾会所<br>暂无';
NH811.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH811info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH811.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH812=new BMap.Polygon([new BMap.Point(113.164432,23.118425),
new BMap.Point(113.164941,23.118387),
new BMap.Point(113.164911,23.117202),
new BMap.Point(113.164372,23.117186),
new BMap.Point(113.164432,23.118425),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH812);  
var  NH812info='大沥区域华辉花园<br>暂无';
NH812.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH812info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH812.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH813=new BMap.Polygon([new BMap.Point(113.180041,23.099321),
new BMap.Point(113.180777,23.098215),
new BMap.Point(113.178589,23.09762),
new BMap.Point(113.178327,23.098772),
new BMap.Point(113.180041,23.099321),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH813);  
var  NH813info='大沥区域骏雅豪园<br>暂无';
NH813.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH813info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH813.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH814=new BMap.Polygon([new BMap.Point(113.180093,23.037144),
new BMap.Point(113.179929,23.03968),
new BMap.Point(113.181283,23.039688),
new BMap.Point(113.181295,23.037001),
new BMap.Point(113.180093,23.037144),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH814);  
var  NH814info='桂城区域鸿晖都市产业新城<br>暂无';
NH814.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH814info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH814.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH815=new BMap.Polygon([new BMap.Point(113.179168,23.050814),
new BMap.Point(113.17907,23.051513),
new BMap.Point(113.17899,23.053364),
new BMap.Point(113.180226,23.055614),
new BMap.Point(113.18127,23.054993),
new BMap.Point(113.181425,23.054241),
new BMap.Point(113.182699,23.054043),
new BMap.Point(113.185436,23.053675),
new BMap.Point(113.185783,23.053328),
new BMap.Point(113.185705,23.052619),
new BMap.Point(113.186731,23.052411),
new BMap.Point(113.187893,23.052547),
new BMap.Point(113.187949,23.051601),
new BMap.Point(113.18519,23.05167),
new BMap.Point(113.184896,23.050989),
new BMap.Point(113.183878,23.050923),
new BMap.Point(113.183735,23.048583),
new BMap.Point(113.182513,23.048577),
new BMap.Point(113.181938,23.050303),
new BMap.Point(113.181925,23.050882),
new BMap.Point(113.179168,23.050814),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH815);  
var  NH815info='桂城区域夏南一社区高一村&高二村&环二村&环三村&环四村&市后村&捌间村&新田地村<br>暂无';
NH815.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH815info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH815.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH816=new BMap.Polygon([new BMap.Point(113.176767,23.042014),
new BMap.Point(113.178552,23.041727),
new BMap.Point(113.178644,23.040693),
new BMap.Point(113.178466,23.039741),
new BMap.Point(113.178315,23.038227),
new BMap.Point(113.176719,23.038557),
new BMap.Point(113.176673,23.038755),
new BMap.Point(113.175273,23.038933),
new BMap.Point(113.175591,23.040081),
new BMap.Point(113.176068,23.040901),
new BMap.Point(113.176583,23.040894),
new BMap.Point(113.176767,23.042014),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH816);  
var  NH816info='桂城区域夏西社区罗芳村&三联村&联西村&良溪村&简池村&平稳村<br>暂无';
NH816.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH816info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH816.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH817=new BMap.Polygon([new BMap.Point(113.174568,23.048034),
new BMap.Point(113.175426,23.048031),
new BMap.Point(113.175593,23.047601),
new BMap.Point(113.177668,23.047389),
new BMap.Point(113.178282,23.046406),
new BMap.Point(113.178431,23.044775),
new BMap.Point(113.178242,23.043578),
new BMap.Point(113.178027,23.042671),
new BMap.Point(113.176798,23.042842),
new BMap.Point(113.176483,23.043036),
new BMap.Point(113.175815,23.044327),
new BMap.Point(113.175843,23.045285),
new BMap.Point(113.174933,23.045533),
new BMap.Point(113.175047,23.046303),
new BMap.Point(113.174509,23.046474),
new BMap.Point(113.174568,23.048034),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH817);  
var  NH817info='桂城区域夏南二社区上元南村&石溪村&滘口村&石岸村<br>暂无';
NH817.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH817info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH817.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH818=new BMap.Polygon([new BMap.Point(113.166949,23.046579),
new BMap.Point(113.168872,23.046513),
new BMap.Point(113.16884,23.044429),
new BMap.Point(113.167319,23.044422),
new BMap.Point(113.166906,23.044791),
new BMap.Point(113.166949,23.046579),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH818);  
var  NH818info='桂城区域中海万锦东苑<br>暂无';
NH818.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH818info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH818.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH819=new BMap.Polygon([new BMap.Point(113.1495,23.034266),
new BMap.Point(113.149122,23.035894),
new BMap.Point(113.149855,23.03592),
new BMap.Point(113.150329,23.034296),
new BMap.Point(113.1495,23.034266),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH819);  
var  NH819info='桂城区域南海区政府<br>暂无';
NH819.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH819info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH819.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH820=new BMap.Polygon([new BMap.Point(113.151227,23.034506),
new BMap.Point(113.15171,23.034501),
new BMap.Point(113.151741,23.034257),
new BMap.Point(113.151228,23.034249),
new BMap.Point(113.151227,23.034506),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH820);  
var  NH820info='桂城区域南海区信访局<br>暂无';
NH820.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH820info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH820.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH821=new BMap.Polygon([new BMap.Point(113.147482,23.048722),
new BMap.Point(113.148602,23.048845),
new BMap.Point(113.148635,23.047083),
new BMap.Point(113.14753,23.047013),
new BMap.Point(113.147482,23.048722),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH821);  
var  NH821info='桂城区域南海创鸿城<br>暂无';
NH821.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH821info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH821.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH822=new BMap.Polygon([new BMap.Point(113.142171,23.067493),
new BMap.Point(113.143176,23.067466),
new BMap.Point(113.143176,23.067443),
new BMap.Point(113.143201,23.067238),
new BMap.Point(113.146122,23.067217),
new BMap.Point(113.146072,23.066074),
new BMap.Point(113.146072,23.06606),
new BMap.Point(113.145657,23.066071),
new BMap.Point(113.145649,23.066647),
new BMap.Point(113.142177,23.066745),
new BMap.Point(113.142171,23.067493),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH822);  
var  NH822info='桂城区域翠湖新村<br>暂无';
NH822.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH822info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH822.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH823=new BMap.Polygon([new BMap.Point(113.146657,23.064728),
new BMap.Point(113.14686,23.068605),
new BMap.Point(113.146915,23.068766),
new BMap.Point(113.147381,23.068654),
new BMap.Point(113.147338,23.067178),
new BMap.Point(113.148507,23.065887),
new BMap.Point(113.148452,23.064619),
new BMap.Point(113.146657,23.064728),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH823);  
var  NH823info='桂城区域中建灯湖领秀<br>暂无';
NH823.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH823info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH823.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH824=new BMap.Polygon([new BMap.Point(113.150322,23.030874),
new BMap.Point(113.151198,23.031131),
new BMap.Point(113.151481,23.030255),
new BMap.Point(113.150501,23.030109),
new BMap.Point(113.150322,23.030854),
new BMap.Point(113.150322,23.030874),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH824);  
var  NH824info='桂城区域南海出入境检验检疫局检测中心<br>暂无';
NH824.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH824info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH824.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH825=new BMap.Polygon([new BMap.Point(113.151507,23.030875),
new BMap.Point(113.152081,23.030999),
new BMap.Point(113.152247,23.030449),
new BMap.Point(113.151679,23.030303),
new BMap.Point(113.151507,23.030875),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH825);  
var  NH825info='桂城区域检测大楼<br>暂无';
NH825.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH825info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH825.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH826=new BMap.Polygon([new BMap.Point(113.153549,23.033905),
new BMap.Point(113.154347,23.033909),
new BMap.Point(113.154436,23.033462),
new BMap.Point(113.153582,23.03338),
new BMap.Point(113.153549,23.033905),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH826);  
var  NH826info='桂城区域南海区财政局<br>暂无';
NH826.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH826info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH826.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH827=new BMap.Polygon([new BMap.Point(113.151408,23.031719),
new BMap.Point(113.152414,23.031948),
new BMap.Point(113.152549,23.031528),
new BMap.Point(113.151508,23.031306),
new BMap.Point(113.151369,23.031736),
new BMap.Point(113.151408,23.031719),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH827);  
var  NH827info='桂城区域南海海关科教楼<br>暂无';
NH827.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH827info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH827.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH828=new BMap.Polygon([new BMap.Point(113.153105,23.032877),
new BMap.Point(113.153569,23.032935),
new BMap.Point(113.153573,23.032949),
new BMap.Point(113.153739,23.032276),
new BMap.Point(113.153265,23.032208),
new BMap.Point(113.153105,23.032877),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH828);  
var  NH828info='桂城区域家兴阁<br>暂无';
NH828.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH828info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH828.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH829=new BMap.Polygon([new BMap.Point(113.150846,23.033683),
new BMap.Point(113.151815,23.033797),
new BMap.Point(113.152129,23.032875),
new BMap.Point(113.151134,23.032646),
new BMap.Point(113.150846,23.033683),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH829);  
var  NH829info='桂城区域南海区委政法委<br>暂无';
NH829.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH829info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH829.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH830=new BMap.Polygon([new BMap.Point(113.156682,23.028862),
new BMap.Point(113.157496,23.028913),
new BMap.Point(113.157598,23.027775),
new BMap.Point(113.156795,23.027335),
new BMap.Point(113.156682,23.028862),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH830);  
var  NH830info='桂城区域桂华中学<br>暂无';
NH830.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH830info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH830.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH831=new BMap.Polygon([new BMap.Point(113.174486,23.021641),
new BMap.Point(113.17672,23.022473),
new BMap.Point(113.1774,23.022318),
new BMap.Point(113.177407,23.021738),
new BMap.Point(113.177407,23.021711),
new BMap.Point(113.174395,23.020475),
new BMap.Point(113.174486,23.021641),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH831);  
var  NH831info='桂城区域天安中心<br>暂无';
NH831.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH831info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH831.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH832=new BMap.Polygon([new BMap.Point(113.156401,23.018218),
new BMap.Point(113.157893,23.018217),
new BMap.Point(113.157863,23.017038),
new BMap.Point(113.156469,23.017028),
new BMap.Point(113.156401,23.0182),
new BMap.Point(113.156401,23.018218),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH832);  
var  NH832info='桂城区域金地珑悦<br>暂无';
NH832.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH832info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH832.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH833=new BMap.Polygon([new BMap.Point(113.172592,23.02644),
new BMap.Point(113.174683,23.027342),
new BMap.Point(113.174898,23.024537),
new BMap.Point(113.172695,23.024989),
new BMap.Point(113.172592,23.02644),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH833);  
var  NH833info='桂城区域天安数码城<br>暂无';
NH833.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH833info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH833.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH834=new BMap.Polygon([new BMap.Point(113.175138,23.029623),
new BMap.Point(113.176406,23.029697),
new BMap.Point(113.176442,23.028199),
new BMap.Point(113.17522,23.028327),
new BMap.Point(113.175138,23.029623),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH834);  
var  NH834info='桂城区域桂城员工村<br>暂无';
NH834.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH834info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH834.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH835=new BMap.Polygon([new BMap.Point(113.180769,23.022288),
new BMap.Point(113.18264,23.021844),
new BMap.Point(113.18344,23.02115),
new BMap.Point(113.180849,23.019623),
new BMap.Point(113.180769,23.022271),
new BMap.Point(113.180769,23.022288),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH835);  
var  NH835info='桂城区域利海尖东半岛<br>暂无';
NH835.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH835info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH835.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH836=new BMap.Polygon([new BMap.Point(113.162487,23.051247),
new BMap.Point(113.166068,23.051304),
new BMap.Point(113.166113,23.04909),
new BMap.Point(113.164773,23.049148),
new BMap.Point(113.164538,23.048649),
new BMap.Point(113.162523,23.04845),
new BMap.Point(113.162487,23.051247),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH836);  
var  NH836info='桂城区域中海寰宇天下花园<br>暂无';
NH836.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH836info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH836.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH837=new BMap.Polygon([new BMap.Point(113.162659,23.046592),
new BMap.Point(113.162632,23.047714),
new BMap.Point(113.164674,23.047673),
new BMap.Point(113.164678,23.045013),
new BMap.Point(113.164261,23.045061),
new BMap.Point(113.164254,23.045085),
new BMap.Point(113.162659,23.046592),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH837);  
var  NH837info='桂城区域阳光国际金融广场<br>暂无';
NH837.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH837info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH837.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH838=new BMap.Polygon([new BMap.Point(113.14254,23.050014),
new BMap.Point(113.142116,23.050017),
new BMap.Point(113.14209,23.050988),
new BMap.Point(113.142805,23.051004),
new BMap.Point(113.14285,23.05033),
new BMap.Point(113.142529,23.050195),
new BMap.Point(113.14254,23.050014),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH838);  
var  NH838info='桂城区域嘉俊苑<br>暂无';
NH838.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH838info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH838.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH839=new BMap.Polygon([new BMap.Point(113.131189,23.05764),
new BMap.Point(113.131662,23.057701),
new BMap.Point(113.131536,23.057219),
new BMap.Point(113.132205,23.057078),
new BMap.Point(113.131723,23.055636),
new BMap.Point(113.130877,23.055434),
new BMap.Point(113.130707,23.055883),
new BMap.Point(113.131052,23.056229),
new BMap.Point(113.130866,23.056799),
new BMap.Point(113.130922,23.057299),
new BMap.Point(113.131077,23.057418),
new BMap.Point(113.131189,23.05764),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH839);  
var  NH839info='桂城区域德宝花园<br>暂无';
NH839.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH839info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH839.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH840=new BMap.Polygon([new BMap.Point(113.163583,23.02441),
new BMap.Point(113.161778,23.024416),
new BMap.Point(113.161788,23.024488),
new BMap.Point(113.161788,23.024534),
new BMap.Point(113.161935,23.026543),
new BMap.Point(113.163427,23.026832),
new BMap.Point(113.166021,23.025075),
new BMap.Point(113.165745,23.023801),
new BMap.Point(113.163583,23.02441),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH840);  
var  NH840info='桂城区域桂海花园<br>暂无';
NH840.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH840info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH840.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH841=new BMap.Polygon([new BMap.Point(113.134254,23.054019),
new BMap.Point(113.140826,23.053946),
new BMap.Point(113.140828,23.05347),
new BMap.Point(113.134988,23.053572),
new BMap.Point(113.135004,23.053773),
new BMap.Point(113.134309,23.053786),
new BMap.Point(113.134254,23.054019),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH841);  
var  NH841info='桂城区域翠逸庭苑<br>暂无';
NH841.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH841info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH841.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH842=new BMap.Polygon([new BMap.Point(113.143741,23.057468),
new BMap.Point(113.142781,23.057442),
new BMap.Point(113.142753,23.058839),
new BMap.Point(113.145733,23.058445),
new BMap.Point(113.145986,23.055425),
new BMap.Point(113.14613,23.053123),
new BMap.Point(113.143488,23.052999),
new BMap.Point(113.143192,23.055862),
new BMap.Point(113.143705,23.05604),
new BMap.Point(113.143741,23.057468),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH842);  
var  NH842info='桂城区域丽雅苑<br>暂无';
NH842.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH842info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH842.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH843=new BMap.Polygon([new BMap.Point(113.160952,23.04143),
new BMap.Point(113.159639,23.041242),
new BMap.Point(113.159639,23.041264),
new BMap.Point(113.15966,23.044654),
new BMap.Point(113.1604,23.04442),
new BMap.Point(113.161092,23.043647),
new BMap.Point(113.161272,23.041867),
new BMap.Point(113.160952,23.04143),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH843);  
var  NH843info='桂城区域南海万科广场<br>暂无';
NH843.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH843info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH843.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH844=new BMap.Polygon([new BMap.Point(113.133648,23.072649),
new BMap.Point(113.138988,23.073117),
new BMap.Point(113.13935,23.067941),
new BMap.Point(113.141759,23.068096),
new BMap.Point(113.142159,23.067245),
new BMap.Point(113.146037,23.06673),
new BMap.Point(113.145877,23.064722),
new BMap.Point(113.142,23.064922),
new BMap.Point(113.141638,23.061587),
new BMap.Point(113.138607,23.062065),
new BMap.Point(113.136946,23.063362),
new BMap.Point(113.135829,23.065144),
new BMap.Point(113.134267,23.06341),
new BMap.Point(113.132103,23.063539),
new BMap.Point(113.132115,23.065202),
new BMap.Point(113.134297,23.065743),
new BMap.Point(113.134429,23.068916),
new BMap.Point(113.131875,23.068753),
new BMap.Point(113.132477,23.071573),
new BMap.Point(113.133511,23.071737),
new BMap.Point(113.133648,23.072649),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH844);  
var  NH844info='桂城区域叠北社区庆云村&村头村&澳边村&东胜村&潭头村&新约村 <br>暂无';
NH844.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH844info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH844.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH845=new BMap.Polygon([new BMap.Point(113.13249,23.060166),
new BMap.Point(113.133872,23.06017),
new BMap.Point(113.13623,23.060149),
new BMap.Point(113.137482,23.06173),
new BMap.Point(113.140704,23.061209),
new BMap.Point(113.14053,23.059906),
new BMap.Point(113.138755,23.059213),
new BMap.Point(113.139165,23.057381),
new BMap.Point(113.139055,23.054857),
new BMap.Point(113.135642,23.054784),
new BMap.Point(113.134709,23.055626),
new BMap.Point(113.134688,23.055726),
new BMap.Point(113.132662,23.058111),
new BMap.Point(113.13249,23.060166),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH845);  
var  NH845info='桂城区域叠南社区陈丰村&洙泗村&圣堂村&乐庆村&东风村&江头村&漖边村&宁聚村<br>暂无';
NH845.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH845info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH845.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH846=new BMap.Polygon([new BMap.Point(113.132812,23.056937),
new BMap.Point(113.133357,23.056934),
new BMap.Point(113.133517,23.056329),
new BMap.Point(113.132767,23.056349),
new BMap.Point(113.132812,23.056937),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH846);  
var  NH846info='桂城区域烟草大厦<br>暂无';
NH846.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH846info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH846.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH847=new BMap.Polygon([new BMap.Point(113.132857,23.056171),
new BMap.Point(113.133665,23.056216),
new BMap.Point(113.133753,23.055172),
new BMap.Point(113.132894,23.055149),
new BMap.Point(113.132857,23.056171),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH847);  
var  NH847info='桂城区域叠翠花园<br>暂无';
NH847.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH847info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH847.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH848=new BMap.Polygon([new BMap.Point(113.134325,23.052915),
new BMap.Point(113.135273,23.052963),
new BMap.Point(113.135349,23.051777),
new BMap.Point(113.134398,23.051737),
new BMap.Point(113.134331,23.05288),
new BMap.Point(113.134325,23.052915),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH848);  
var  NH848info='桂城区域豪贤花园<br>暂无';
NH848.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH848info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH848.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH849=new BMap.Polygon([new BMap.Point(113.141864,23.056998),
new BMap.Point(113.143647,23.056943),
new BMap.Point(113.143628,23.056178),
new BMap.Point(113.143112,23.055812),
new BMap.Point(113.143255,23.054349),
new BMap.Point(113.142,23.0542),
new BMap.Point(113.141793,23.056925),
new BMap.Point(113.141864,23.056998),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH849);  
var  NH849info='桂城区域金桂花园<br>暂无';
NH849.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH849info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH849.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH850=new BMap.Polygon([new BMap.Point(113.141024,23.050249),
new BMap.Point(113.141866,23.050208),
new BMap.Point(113.141927,23.048156),
new BMap.Point(113.141553,23.047959),
new BMap.Point(113.140317,23.048736),
new BMap.Point(113.141024,23.050249),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH850);  
var  NH850info='桂城区域桂乐新村<br>暂无';
NH850.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH850info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH850.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH851=new BMap.Polygon([new BMap.Point(113.142164,23.049761),
new BMap.Point(113.142577,23.049764),
new BMap.Point(113.142554,23.048962),
new BMap.Point(113.142189,23.048899),
new BMap.Point(113.142164,23.049761),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH851);  
var  NH851info='桂城区域格二工业大楼<br>暂无';
NH851.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH851info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH851.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH852=new BMap.Polygon([new BMap.Point(113.163744,23.034314),
new BMap.Point(113.163656,23.033859),
new BMap.Point(113.16276,23.033936),
new BMap.Point(113.162807,23.034428),
new BMap.Point(113.163744,23.034314),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH852);  
var  NH852info='桂城区域宏基花园<br>暂无';
NH852.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH852info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH852.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH853=new BMap.Polygon([new BMap.Point(113.053386,23.066761),
new BMap.Point(113.056024,23.066785),
new BMap.Point(113.056077,23.06557),
new BMap.Point(113.053749,23.065589),
new BMap.Point(113.053386,23.066761),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH853);  
var  NH853info='罗村区域怡佳名苑<br>暂无';
NH853.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH853info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH853.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH854=new BMap.Polygon([new BMap.Point(113.090339,23.074901),
new BMap.Point(113.090299,23.0772),
new BMap.Point(113.092515,23.077221),
new BMap.Point(113.092416,23.074978),
new BMap.Point(113.090339,23.074901),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH854);  
var  NH854info='罗村区域嘉禾新城&美丽家园<br>暂无';
NH854.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH854info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH854.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH855=new BMap.Polygon([new BMap.Point(113.046658,23.066027),
new BMap.Point(113.043812,23.068641),
new BMap.Point(113.044608,23.069449),
new BMap.Point(113.047876,23.067202),
new BMap.Point(113.046658,23.066027),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH855);  
var  NH855info='罗村区域翠湖绿洲花园<br>暂无';
NH855.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH855info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH855.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH856=new BMap.Polygon([new BMap.Point(113.06423,23.068749),
new BMap.Point(113.064115,23.070019),
new BMap.Point(113.065502,23.06999),
new BMap.Point(113.06553,23.068743),
new BMap.Point(113.06423,23.068749),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH856);  
var  NH856info='罗村区域海星居<br>暂无';
NH856.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH856info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH856.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH857=new BMap.Polygon([new BMap.Point(113.058502,23.075268),
new BMap.Point(113.058559,23.076361),
new BMap.Point(113.060366,23.076442),
new BMap.Point(113.060278,23.075188),
new BMap.Point(113.058502,23.075268),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH857);  
var  NH857info='罗村区域圣地广场<br>暂无';
NH857.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH857info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH857.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH858=new BMap.Polygon([new BMap.Point(113.021052,23.0478),
new BMap.Point(113.020595,23.049095),
new BMap.Point(113.021426,23.049921),
new BMap.Point(113.022507,23.049327),
new BMap.Point(113.02411,23.049585),
new BMap.Point(113.025561,23.049518),
new BMap.Point(113.026482,23.048079),
new BMap.Point(113.026124,23.047645),
new BMap.Point(113.025392,23.048306),
new BMap.Point(113.024106,23.049172),
new BMap.Point(113.022998,23.048694),
new BMap.Point(113.023041,23.047276),
new BMap.Point(113.021052,23.0478),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH858);  
var  NH858info='罗村区域务庄荣星新村<br>暂无';
NH858.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH858info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH858.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH859=new BMap.Polygon([new BMap.Point(113.041424,23.054735),
new BMap.Point(113.040691,23.056097),
new BMap.Point(113.043586,23.057549),
new BMap.Point(113.045203,23.056693),
new BMap.Point(113.041424,23.054735),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH859);  
var  NH859info='罗村区域君悦龙庭<br>暂无';
NH859.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH859info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH859.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH860=new BMap.Polygon([new BMap.Point(113.053386,23.066761),
new BMap.Point(113.056024,23.066785),
new BMap.Point(113.056077,23.06557),
new BMap.Point(113.053749,23.065589),
new BMap.Point(113.053386,23.066761),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH860);  
var  NH860info='罗村区域怡佳名苑<br>暂无';
NH860.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH860info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH860.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH861=new BMap.Polygon([new BMap.Point(113.090339,23.074901),
new BMap.Point(113.090299,23.0772),
new BMap.Point(113.092515,23.077221),
new BMap.Point(113.092416,23.074978),
new BMap.Point(113.090339,23.074901),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH861);  
var  NH861info='罗村区域嘉禾新城&美丽家园<br>暂无';
NH861.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH861info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH861.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH862=new BMap.Polygon([new BMap.Point(113.046658,23.066027),
new BMap.Point(113.043812,23.068641),
new BMap.Point(113.044608,23.069449),
new BMap.Point(113.047876,23.067202),
new BMap.Point(113.046658,23.066027),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH862);  
var  NH862info='罗村区域翠湖绿洲花园<br>暂无';
NH862.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH862info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH862.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH863=new BMap.Polygon([new BMap.Point(113.058691,23.076565),
new BMap.Point(113.058319,23.078502),
new BMap.Point(113.061984,23.078264),
new BMap.Point(113.062641,23.077425),
new BMap.Point(113.062629,23.07654),
new BMap.Point(113.058691,23.076565),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH863);  
var  NH863info='罗村区域尚观御园<br>暂无';
NH863.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH863info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH863.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH864=new BMap.Polygon([new BMap.Point(113.06423,23.068749),
new BMap.Point(113.064115,23.070019),
new BMap.Point(113.065502,23.06999),
new BMap.Point(113.06553,23.068743),
new BMap.Point(113.06423,23.068749),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH864);  
var  NH864info='罗村区域海星居<br>暂无';
NH864.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH864info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH864.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH865=new BMap.Polygon([new BMap.Point(113.058502,23.075268),
new BMap.Point(113.058559,23.076361),
new BMap.Point(113.060366,23.076442),
new BMap.Point(113.060278,23.075188),
new BMap.Point(113.058502,23.075268),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH865);  
var  NH865info='罗村区域圣地广场<br>暂无';
NH865.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH865info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH865.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH866=new BMap.Polygon([new BMap.Point(113.040005,23.061834),
new BMap.Point(113.039662,23.062576),
new BMap.Point(113.040839,23.062797),
new BMap.Point(113.041038,23.062298),
new BMap.Point(113.040005,23.061834),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH866);  
var  NH866info='罗村区域广东炬申物流有限公司<br>暂无';
NH866.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH866info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH866.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH867=new BMap.Polygon([new BMap.Point(113.040779,23.062815),
new BMap.Point(113.039635,23.062598),
new BMap.Point(113.039386,23.063445),
new BMap.Point(113.04058,23.063633),
new BMap.Point(113.040779,23.062815),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH867);  
var  NH867info='罗村区域佛山市海瑞嘉精密挤出机械有限公司<br>暂无';
NH867.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH867info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH867.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH868=new BMap.Polygon([new BMap.Point(113.090297,23.072504),
new BMap.Point(113.090134,23.074598),
new BMap.Point(113.092456,23.074645),
new BMap.Point(113.092374,23.0733),
new BMap.Point(113.090297,23.072504),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH868);  
var  NH868info='罗村区域芳菲苑<br>暂无';
NH868.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH868info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH868.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH869=new BMap.Polygon([new BMap.Point(113.058502,23.080531),
new BMap.Point(113.058465,23.082888),
new BMap.Point(113.062619,23.082698),
new BMap.Point(113.062332,23.080696),
new BMap.Point(113.058502,23.080531),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH869);  
var  NH869info='罗村区域依云华府<br>暂无';
NH869.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH869info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH869.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH870=new BMap.Polygon([new BMap.Point(113.050354,23.075184),
new BMap.Point(113.050067,23.075949),
new BMap.Point(113.050138,23.076847),
new BMap.Point(113.050975,23.077575),
new BMap.Point(113.052183,23.077605),
new BMap.Point(113.052518,23.075236),
new BMap.Point(113.051769,23.07457),
new BMap.Point(113.051725,23.074503),
new BMap.Point(113.051138,23.074167),
new BMap.Point(113.050354,23.075184),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH870);  
var  NH870info='罗村区域芦塘城中村<br>暂无';
NH870.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH870info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH870.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH871=new BMap.Polygon([new BMap.Point(113.022899,23.075397),
new BMap.Point(113.023073,23.077274),
new BMap.Point(113.022555,23.078675),
new BMap.Point(113.023374,23.079458),
new BMap.Point(113.02579,23.081202),
new BMap.Point(113.027507,23.080978),
new BMap.Point(113.026347,23.079516),
new BMap.Point(113.026297,23.079459),
new BMap.Point(113.025802,23.078432),
new BMap.Point(113.025116,23.076851),
new BMap.Point(113.024939,23.07541),
new BMap.Point(113.022899,23.075397),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH871);  
var  NH871info='罗村区域上柏村<br>暂无';
NH871.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH871info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH871.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH872=new BMap.Polygon([new BMap.Point(113.077215,23.229514),
new BMap.Point(113.077331,23.230589),
new BMap.Point(113.078425,23.230075),
new BMap.Point(113.078484,23.230403),
new BMap.Point(113.07947,23.230381),
new BMap.Point(113.07948,23.229687),
new BMap.Point(113.079417,23.229233),
new BMap.Point(113.078099,23.229377),
new BMap.Point(113.078081,23.229389),
new BMap.Point(113.077215,23.229514),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH872);  
var  NH872info='官窑区域豪景雅苑<br>暂无';
NH872.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH872info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH872.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH873=new BMap.Polygon([new BMap.Point(113.082018,23.226737),
new BMap.Point(113.082219,23.228832),
new BMap.Point(113.083549,23.228652),
new BMap.Point(113.083297,23.226832),
new BMap.Point(113.082018,23.226737),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH873);  
var  NH873info='官窑区域官窑俊景花园<br>暂无';
NH873.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH873info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH873.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH874=new BMap.Polygon([new BMap.Point(113.080556,23.241759),
new BMap.Point(113.079662,23.243131),
new BMap.Point(113.08423,23.245314),
new BMap.Point(113.085683,23.24561),
new BMap.Point(113.085697,23.245595),
new BMap.Point(113.085846,23.244377),
new BMap.Point(113.085121,23.243491),
new BMap.Point(113.085034,23.243478),
new BMap.Point(113.084937,23.243464),
new BMap.Point(113.084766,23.243439),
new BMap.Point(113.080556,23.241759),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH874);  
var  NH874info='官窑区域颐和盛世<br>暂无';
NH874.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH874info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH874.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH875=new BMap.Polygon([new BMap.Point(113.020743,22.846657),
new BMap.Point(113.021317,22.845523),
new BMap.Point(113.020597,22.845154),
new BMap.Point(113.019953,22.846203),
new BMap.Point(113.020743,22.846657),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH875);  
var  NH875info='九江区域嘉裕豪庭小区<br>暂无';
NH875.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH875info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH875.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH876=new BMap.Polygon([new BMap.Point(112.997763,22.839261),
new BMap.Point(113.000684,22.838403),
new BMap.Point(113.000305,22.837589),
new BMap.Point(112.998988,22.837865),
new BMap.Point(112.998653,22.836957),
new BMap.Point(112.997132,22.837383),
new BMap.Point(112.99745,22.838251),
new BMap.Point(112.997763,22.839261),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH876);  
var  NH876info='九江区域阳光海岸花园<br>暂无';
NH876.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH876info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH876.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH877=new BMap.Polygon([new BMap.Point(112.997518,22.839539),
new BMap.Point(112.997668,22.839887),
new BMap.Point(112.998901,22.839458),
new BMap.Point(112.998766,22.839128),
new BMap.Point(112.997576,22.839502),
new BMap.Point(112.997542,22.839525),
new BMap.Point(112.997522,22.839553),
new BMap.Point(112.997518,22.839539),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH877);  
var  NH877info='九江区域金港湾<br>暂无';
NH877.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH877info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH877.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH878=new BMap.Polygon([new BMap.Point(113.017454,22.847354),
new BMap.Point(113.01647,22.849135),
new BMap.Point(113.017429,22.849621),
new BMap.Point(113.018499,22.847713),
new BMap.Point(113.017454,22.847354),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH878);  
var  NH878info='九江区域洛浦园<br>暂无';
NH878.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH878info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH878.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH879=new BMap.Polygon([new BMap.Point(113.008404,22.839122),
new BMap.Point(113.008142,22.839416),
new BMap.Point(113.009045,22.839944),
new BMap.Point(113.009263,22.839565),
new BMap.Point(113.008387,22.839117),
new BMap.Point(113.008404,22.839122),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH879);  
var  NH879info='九江区域洛阳楼<br>暂无';
NH879.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH879info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH879.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH880=new BMap.Polygon([new BMap.Point(113.011716,22.841415),
new BMap.Point(113.011859,22.841112),
new BMap.Point(113.010709,22.840452),
new BMap.Point(113.010532,22.84071),
new BMap.Point(113.011716,22.841415),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH880);  
var  NH880info='九江区域洛明楼<br>暂无';
NH880.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH880info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH880.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH881=new BMap.Polygon([new BMap.Point(113.007341,22.839916),
new BMap.Point(113.007557,22.84012),
new BMap.Point(113.008037,22.839765),
new BMap.Point(113.007845,22.839608),
new BMap.Point(113.007341,22.839916),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH881);  
var  NH881info='九江区域洛昊楼<br>暂无';
NH881.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH881info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH881.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH882=new BMap.Polygon([new BMap.Point(113.005132,22.838204),
new BMap.Point(113.005931,22.838886),
new BMap.Point(113.006222,22.83855),
new BMap.Point(113.005286,22.83797),
new BMap.Point(113.005132,22.838204),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH882);  
var  NH882info='九江区域洛昌楼<br>暂无';
NH882.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH882info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH882.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH883=new BMap.Polygon([new BMap.Point(113.035885,22.924734),
new BMap.Point(113.036643,22.925474),
new BMap.Point(113.038511,22.92467),
new BMap.Point(113.037934,22.923856),
new BMap.Point(113.035885,22.924734),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH883);  
var  NH883info='九江区域向明苑<br>暂无';
NH883.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH883info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH883.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH884=new BMap.Polygon([new BMap.Point(113.037734,22.917465),
new BMap.Point(113.038155,22.917941),
new BMap.Point(113.038668,22.917578),
new BMap.Point(113.038275,22.917041),
new BMap.Point(113.037734,22.917465),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH884);  
var  NH884info='九江区域雅景华轩<br>暂无';
NH884.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH884info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH884.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH885=new BMap.Polygon([new BMap.Point(112.993436,22.841026),
new BMap.Point(112.993529,22.841312),
new BMap.Point(112.99472,22.84085),
new BMap.Point(112.994599,22.840577),
new BMap.Point(112.993436,22.841026),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH885);  
var  NH885info='九江区域高逸华轩<br>暂无';
NH885.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH885info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH885.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH886=new BMap.Polygon([new BMap.Point(112.989932,22.838508),
new BMap.Point(112.990158,22.840313),
new BMap.Point(112.997082,22.838613),
new BMap.Point(112.996169,22.837416),
new BMap.Point(112.992029,22.838077),
new BMap.Point(112.989932,22.838508),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH886);  
var  NH886info='九江区域江滨社区别墅区<br>暂无';
NH886.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH886info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH886.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH887=new BMap.Polygon([new BMap.Point(112.984699,22.84001),
new BMap.Point(112.9855,22.842058),
new BMap.Point(112.986453,22.841766),
new BMap.Point(112.986522,22.84047),
new BMap.Point(112.986146,22.839675),
new BMap.Point(112.986019,22.839559),
new BMap.Point(112.984737,22.840026),
new BMap.Point(112.984699,22.84001),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH887);  
var  NH887info='九江区域誉江华府别墅区<br>暂无';
NH887.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH887info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH887.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH888=new BMap.Polygon([new BMap.Point(113.020503,22.834896),
new BMap.Point(113.021826,22.836405),
new BMap.Point(113.024141,22.834967),
new BMap.Point(113.023586,22.834257),
new BMap.Point(113.022804,22.834397),
new BMap.Point(113.022517,22.833948),
new BMap.Point(113.020503,22.834896),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH888);  
var  NH888info='九江区域万寿村一带<br>暂无';
NH888.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH888info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH888.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH889=new BMap.Polygon([new BMap.Point(113.034171,22.81948),
new BMap.Point(113.033928,22.820093),
new BMap.Point(113.034693,22.820387),
new BMap.Point(113.034142,22.821781),
new BMap.Point(113.03583,22.82228),
new BMap.Point(113.037036,22.820329),
new BMap.Point(113.036204,22.820014),
new BMap.Point(113.036118,22.820006),
new BMap.Point(113.034171,22.81948),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH889);  
var  NH889info='九江区域南方社区九江酒厂附近<br>暂无';
NH889.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH889info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH889.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH890=new BMap.Polygon([new BMap.Point(112.983028,22.844232),
new BMap.Point(112.976978,22.847606),
new BMap.Point(112.980061,22.847868),
new BMap.Point(112.983677,22.845432),
new BMap.Point(112.983496,22.844668),
new BMap.Point(112.983028,22.844232),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH890);  
var  NH890info='九江区域上西工业园<br>暂无';
NH890.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH890info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH890.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH891=new BMap.Polygon([new BMap.Point(113.012756,22.853279),
new BMap.Point(113.012513,22.855123),
new BMap.Point(113.014122,22.855208),
new BMap.Point(113.014407,22.851984),
new BMap.Point(113.013213,22.851716),
new BMap.Point(113.012756,22.853279),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH891);  
var  NH891info='九江区域樵江路东侧丽景酒店一带<br>暂无';
NH891.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH891info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH891.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH892=new BMap.Polygon([new BMap.Point(113.004483,22.875735),
new BMap.Point(113.004595,22.878027),
new BMap.Point(113.009923,22.877047),
new BMap.Point(113.009647,22.873869),
new BMap.Point(113.007286,22.874031),
new BMap.Point(113.0074,22.875404),
new BMap.Point(113.004483,22.875735),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH892);  
var  NH892info='九江区域沙咀工业园北区<br>暂无';
NH892.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH892info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH892.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH893=new BMap.Polygon([new BMap.Point(113.006283,22.869518),
new BMap.Point(113.006917,22.873163),
new BMap.Point(113.009787,22.872909),
new BMap.Point(113.007835,22.868252),
new BMap.Point(113.006283,22.869518),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH893);  
var  NH893info='九江区域沙咀工业园南区<br>暂无';
NH893.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH893info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH893.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH894=new BMap.Polygon([new BMap.Point(112.991235,22.869472),
new BMap.Point(112.991487,22.875103),
new BMap.Point(112.993537,22.87468),
new BMap.Point(112.993515,22.874625),
new BMap.Point(112.992249,22.869393),
new BMap.Point(112.991235,22.869472),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH894);  
var  NH894info='九江区域敦上大道工业园片区<br>暂无';
NH894.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH894info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH894.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH895=new BMap.Polygon([new BMap.Point(112.973377,22.863701),
new BMap.Point(112.973519,22.864793),
new BMap.Point(112.978062,22.865122),
new BMap.Point(112.980443,22.864569),
new BMap.Point(112.980428,22.863163),
new BMap.Point(112.979824,22.86301),
new BMap.Point(112.976895,22.863335),
new BMap.Point(112.973377,22.863701),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH895);  
var  NH895info='九江区域璜玑社区<br>暂无';
NH895.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH895info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH895.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH896=new BMap.Polygon([new BMap.Point(112.966887,22.852069),
new BMap.Point(112.960854,22.853677),
new BMap.Point(112.961352,22.854735),
new BMap.Point(112.963976,22.85531),
new BMap.Point(112.966901,22.855141),
new BMap.Point(112.967879,22.854318),
new BMap.Point(112.968933,22.853012),
new BMap.Point(112.966887,22.852069),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH896);  
var  NH896info='九江区域河清村委<br>暂无';
NH896.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH896info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH896.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH897=new BMap.Polygon([new BMap.Point(112.965264,22.876394),
new BMap.Point(112.961151,22.875869),
new BMap.Point(112.961534,22.876837),
new BMap.Point(112.963431,22.877284),
new BMap.Point(112.963112,22.878607),
new BMap.Point(112.964513,22.878627),
new BMap.Point(112.965296,22.876928),
new BMap.Point(112.965264,22.876394),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH897);  
var  NH897info='九江区域烟南村委<br>暂无';
NH897.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH897info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH897.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH898=new BMap.Polygon([new BMap.Point(112.930978,22.88217),
new BMap.Point(112.931327,22.882165),
new BMap.Point(112.933361,22.881547),
new BMap.Point(112.93299,22.877103),
new BMap.Point(112.931767,22.875746),
new BMap.Point(112.931149,22.875662),
new BMap.Point(112.929847,22.878244),
new BMap.Point(112.929846,22.879195),
new BMap.Point(112.930978,22.88217),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH898);  
var  NH898info='九江区域镇南村委<br>暂无';
NH898.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH898info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH898.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH899=new BMap.Polygon([new BMap.Point(112.94939,22.881733),
new BMap.Point(112.949127,22.88251),
new BMap.Point(112.950527,22.88342),
new BMap.Point(112.95358,22.883067),
new BMap.Point(112.953726,22.881701),
new BMap.Point(112.953149,22.880336),
new BMap.Point(112.952143,22.880233),
new BMap.Point(112.950638,22.88077),
new BMap.Point(112.94939,22.881733),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH899);  
var  NH899info='九江区域施华洛五金家具厂附近出租屋<br>暂无';
NH899.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH899info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH899.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH900=new BMap.Polygon([new BMap.Point(113.040951,22.905619),
new BMap.Point(113.039823,22.906731),
new BMap.Point(113.040612,22.908038),
new BMap.Point(113.041747,22.908066),
new BMap.Point(113.042576,22.906872),
new BMap.Point(113.040951,22.905619),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH900);  
var  NH900info='九江区域沙龙路与沙头工业大道北交接东侧<br>暂无';
NH900.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH900info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH900.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH901=new BMap.Polygon([new BMap.Point(113.017098,22.909059),
new BMap.Point(113.016231,22.910765),
new BMap.Point(113.016043,22.911704),
new BMap.Point(113.016639,22.912534),
new BMap.Point(113.016076,22.913355),
new BMap.Point(113.017079,22.91477),
new BMap.Point(113.017743,22.915001),
new BMap.Point(113.018278,22.914476),
new BMap.Point(113.017092,22.913419),
new BMap.Point(113.017654,22.912728),
new BMap.Point(113.019306,22.912453),
new BMap.Point(113.019226,22.911466),
new BMap.Point(113.01871,22.910943),
new BMap.Point(113.018751,22.909742),
new BMap.Point(113.017098,22.909059),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH901);  
var  NH901info='九江区域沙头石江村<br>暂无';
NH901.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH901info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH901.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH902=new BMap.Polygon([new BMap.Point(113.019409,22.920288),
new BMap.Point(113.01948,22.920466),
new BMap.Point(113.019511,22.920451),
new BMap.Point(113.019721,22.920283),
new BMap.Point(113.01955,22.920169),
new BMap.Point(113.019409,22.920288),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH902);  
var  NH902info='九江区域九樵路与沙龙路交界出租屋<br>暂无';
NH902.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH902info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH902.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH903=new BMap.Polygon([new BMap.Point(113.012066,22.913954),
new BMap.Point(113.011512,22.914073),
new BMap.Point(113.011636,22.915051),
new BMap.Point(113.012094,22.914947),
new BMap.Point(113.012119,22.914067),
new BMap.Point(113.012066,22.913954),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH903);  
var  NH903info='九江区域真龙物流园<br>暂无';
NH903.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH903info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH903.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH904=new BMap.Polygon([new BMap.Point(113.02984,22.843579),
new BMap.Point(113.030423,22.843023),
new BMap.Point(113.03024,22.842718),
new BMap.Point(113.029513,22.843189),
new BMap.Point(113.02984,22.843579),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH904);  
var  NH904info='九江区域九江商业大厦<br>暂无';
NH904.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH904info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH904.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH905=new BMap.Polygon([new BMap.Point(113.013019,23.129578),
new BMap.Point(113.013129,23.130902),
new BMap.Point(113.013248,23.131564),
new BMap.Point(113.015247,23.131549),
new BMap.Point(113.015872,23.13138),
new BMap.Point(113.015928,23.130372),
new BMap.Point(113.015927,23.130347),
new BMap.Point(113.015843,23.129631),
new BMap.Point(113.015612,23.129307),
new BMap.Point(113.013371,23.129523),
new BMap.Point(113.013019,23.129578),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH905);  
var  NH905info='狮山区域狮山俊景花园<br>暂无';
NH905.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH905info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH905.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH906=new BMap.Polygon([new BMap.Point(113.006078,23.119701),
new BMap.Point(113.007064,23.12214),
new BMap.Point(113.00935,23.122341),
new BMap.Point(113.009417,23.120883),
new BMap.Point(113.009724,23.119978),
new BMap.Point(113.009944,23.119141),
new BMap.Point(113.009977,23.119093),
new BMap.Point(113.011011,23.117869),
new BMap.Point(113.013123,23.117739),
new BMap.Point(113.014884,23.115039),
new BMap.Point(113.012954,23.113549),
new BMap.Point(113.011354,23.113276),
new BMap.Point(113.009645,23.114224),
new BMap.Point(113.008236,23.11573),
new BMap.Point(113.007249,23.117246),
new BMap.Point(113.006518,23.118272),
new BMap.Point(113.006521,23.118348),
new BMap.Point(113.006078,23.119701),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH906);  
var  NH906info='狮山区域穆天子山庄<br>暂无';
NH906.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH906info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH906.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH907=new BMap.Polygon([new BMap.Point(113.027787,23.092685),
new BMap.Point(113.027867,23.093528),
new BMap.Point(113.028594,23.093463),
new BMap.Point(113.028721,23.092649),
new BMap.Point(113.027787,23.092685),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH907);  
var  NH907info='狮山区域佛山市华信陶瓷机械有限公司<br>暂无';
NH907.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH907info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH907.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH908=new BMap.Polygon([new BMap.Point(113.001247,23.116899),
new BMap.Point(113.0011,23.117776),
new BMap.Point(113.001042,23.11928),
new BMap.Point(113.002317,23.119437),
new BMap.Point(113.00282,23.118675),
new BMap.Point(113.002831,23.118678),
new BMap.Point(113.003412,23.118911),
new BMap.Point(113.003778,23.118593),
new BMap.Point(113.001247,23.116899),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH908);  
var  NH908info='狮山区域美立方<br>暂无';
NH908.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH908info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH908.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH909=new BMap.Polygon([new BMap.Point(113.004338,23.12671),
new BMap.Point(113.002236,23.127081),
new BMap.Point(113.002665,23.129114),
new BMap.Point(113.004789,23.128999),
new BMap.Point(113.004738,23.127239),
new BMap.Point(113.004338,23.12671),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH909);  
var  NH909info='狮山区域凯旋名门<br>暂无';
NH909.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH909info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH909.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH910=new BMap.Polygon([new BMap.Point(112.98619,23.098966),
new BMap.Point(112.985769,23.100358),
new BMap.Point(112.987189,23.101683),
new BMap.Point(112.987954,23.099696),
new BMap.Point(112.98619,23.098966),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH910);  
var  NH910info='狮山区域业翠花苑<br>暂无';
NH910.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH910info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH910.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH911=new BMap.Polygon([new BMap.Point(113.012647,23.133281),
new BMap.Point(113.012971,23.13441),
new BMap.Point(113.013767,23.134373),
new BMap.Point(113.013652,23.133165),
new BMap.Point(113.012647,23.133281),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH911);  
var  NH911info='狮山区域桂南银都<br>暂无';
NH911.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH911info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH911.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH912=new BMap.Polygon([new BMap.Point(112.993199,23.098758),
new BMap.Point(112.992791,23.099741),
new BMap.Point(112.993942,23.100161),
new BMap.Point(112.994566,23.099234),
new BMap.Point(112.993199,23.098758),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH912);  
var  NH912info='狮山区域凯业名都<br>暂无';
NH912.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH912info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH912.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH913=new BMap.Polygon([new BMap.Point(112.969073,23.141076),
new BMap.Point(112.969656,23.142024),
new BMap.Point(112.971401,23.141267),
new BMap.Point(112.971076,23.14033),
new BMap.Point(112.969073,23.141076),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH913);  
var  NH913info='狮山区域月明轩<br>暂无';
NH913.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH913info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH913.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH914=new BMap.Polygon([new BMap.Point(112.970665,23.139323),
new BMap.Point(112.970927,23.140132),
new BMap.Point(112.971382,23.139966),
new BMap.Point(112.971378,23.139278),
new BMap.Point(112.971137,23.139036),
new BMap.Point(112.970782,23.139165),
new BMap.Point(112.970665,23.139323),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH914);  
var  NH914info='狮山区域莲声雅居<br>暂无';
NH914.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH914info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH914.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH915=new BMap.Polygon([new BMap.Point(113.003125,23.120738),
new BMap.Point(113.003429,23.121733),
new BMap.Point(113.005294,23.121878),
new BMap.Point(113.005466,23.120526),
new BMap.Point(113.003501,23.120245),
new BMap.Point(113.003474,23.120248),
new BMap.Point(113.003197,23.12034),
new BMap.Point(113.003125,23.120738),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH915);  
var  NH915info='狮山区域锦绣华庭<br>暂无';
NH915.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH915info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH915.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH916=new BMap.Polygon([new BMap.Point(113.003249,23.12219),
new BMap.Point(113.003139,23.123549),
new BMap.Point(113.005035,23.12354),
new BMap.Point(113.005062,23.121983),
new BMap.Point(113.003489,23.121935),
new BMap.Point(113.003249,23.12219),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH916);  
var  NH916info='狮山区域锦绣北苑<br>暂无';
NH916.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH916info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH916.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH917=new BMap.Polygon([new BMap.Point(113.012739,23.109402),
new BMap.Point(113.009198,23.112161),
new BMap.Point(113.009985,23.113332),
new BMap.Point(113.013454,23.110385),
new BMap.Point(113.012739,23.109402),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH917);  
var  NH917info='狮山区域欧浦城市国际花园<br>暂无';
NH917.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH917info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH917.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH918=new BMap.Polygon([new BMap.Point(113.003743,23.118756),
new BMap.Point(113.002768,23.11997),
new BMap.Point(113.002814,23.119977),
new BMap.Point(113.005431,23.120493),
new BMap.Point(113.005397,23.119893),
new BMap.Point(113.004938,23.119393),
new BMap.Point(113.004911,23.119386),
new BMap.Point(113.004873,23.119343),
new BMap.Point(113.003743,23.118756),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH918);  
var  NH918info='狮山区域和富博湖轩<br>暂无';
NH918.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH918info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH918.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH919=new BMap.Polygon([new BMap.Point(113.109802,23.139361),
new BMap.Point(113.11057,23.139437),
new BMap.Point(113.111327,23.135128),
new BMap.Point(113.109701,23.135721),
new BMap.Point(113.109655,23.136654),
new BMap.Point(113.109706,23.136781),
new BMap.Point(113.109249,23.137596),
new BMap.Point(113.10902,23.138012),
new BMap.Point(113.108975,23.138083),
new BMap.Point(113.109601,23.13888),
new BMap.Point(113.109802,23.139361),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH919);  
var  NH919info='松岗区域金叶阳光新城<br>暂无';
NH919.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH919info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH919.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH920=new BMap.Polygon([new BMap.Point(113.104739,23.176395),
new BMap.Point(113.105294,23.17608),
new BMap.Point(113.105296,23.175885),
new BMap.Point(113.105198,23.175604),
new BMap.Point(113.105166,23.175535),
new BMap.Point(113.105117,23.175432),
new BMap.Point(113.104963,23.174751),
new BMap.Point(113.104901,23.17462),
new BMap.Point(113.104886,23.174555),
new BMap.Point(113.104871,23.17449),
new BMap.Point(113.104672,23.173591),
new BMap.Point(113.104614,23.173439),
new BMap.Point(113.104585,23.173364),
new BMap.Point(113.103922,23.172252),
new BMap.Point(113.103894,23.17221),
new BMap.Point(113.103703,23.171879),
new BMap.Point(113.103685,23.17192),
new BMap.Point(113.103637,23.171974),
new BMap.Point(113.102694,23.1732),
new BMap.Point(113.102193,23.173914),
new BMap.Point(113.102743,23.174215),
new BMap.Point(113.102771,23.174262),
new BMap.Point(113.103036,23.175444),
new BMap.Point(113.103334,23.176456),
new BMap.Point(113.104739,23.176395),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH920);  
var  NH920info='松岗区域汇江假日花园<br>暂无';
NH920.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH920info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH920.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH921=new BMap.Polygon([new BMap.Point(113.113723,23.180198),
new BMap.Point(113.11395,23.179823),
new BMap.Point(113.114246,23.179025),
new BMap.Point(113.114239,23.17894),
new BMap.Point(113.114231,23.178854),
new BMap.Point(113.113593,23.177897),
new BMap.Point(113.113519,23.177858),
new BMap.Point(113.113463,23.177819),
new BMap.Point(113.112838,23.177379),
new BMap.Point(113.112765,23.177322),
new BMap.Point(113.112641,23.177307),
new BMap.Point(113.112569,23.17727),
new BMap.Point(113.112153,23.176812),
new BMap.Point(113.112602,23.176407),
new BMap.Point(113.11309,23.175967),
new BMap.Point(113.11285,23.175893),
new BMap.Point(113.112816,23.175892),
new BMap.Point(113.112568,23.175589),
new BMap.Point(113.1125,23.175554),
new BMap.Point(113.112433,23.175535),
new BMap.Point(113.112241,23.175229),
new BMap.Point(113.11214,23.175132),
new BMap.Point(113.111528,23.174618),
new BMap.Point(113.111446,23.174557),
new BMap.Point(113.111365,23.174512),
new BMap.Point(113.111267,23.174436),
new BMap.Point(113.111697,23.173471),
new BMap.Point(113.111727,23.173367),
new BMap.Point(113.111726,23.173246),
new BMap.Point(113.110894,23.171795),
new BMap.Point(113.11082,23.171739),
new BMap.Point(113.11034,23.171667),
new BMap.Point(113.109191,23.172242),
new BMap.Point(113.109141,23.172313),
new BMap.Point(113.109088,23.172399),
new BMap.Point(113.109051,23.172486),
new BMap.Point(113.109018,23.172515),
new BMap.Point(113.108563,23.17391),
new BMap.Point(113.108509,23.173973),
new BMap.Point(113.108468,23.174083),
new BMap.Point(113.10753,23.174644),
new BMap.Point(113.107426,23.174678),
new BMap.Point(113.107162,23.175243),
new BMap.Point(113.106966,23.176717),
new BMap.Point(113.107672,23.176703),
new BMap.Point(113.107743,23.176703),
new BMap.Point(113.107809,23.17674),
new BMap.Point(113.108524,23.178104),
new BMap.Point(113.108512,23.178247),
new BMap.Point(113.108511,23.178268),
new BMap.Point(113.110511,23.180514),
new BMap.Point(113.112967,23.180934),
new BMap.Point(113.113723,23.180198),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH921);  
var  NH921info='松岗区域香格里拉花园<br>暂无';
NH921.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH921info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH921.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH922=new BMap.Polygon([new BMap.Point(113.119919,23.177964),
new BMap.Point(113.120723,23.17829),
new BMap.Point(113.121673,23.178642),
new BMap.Point(113.122101,23.178965),
new BMap.Point(113.122253,23.180059),
new BMap.Point(113.121764,23.180464),
new BMap.Point(113.121732,23.180497),
new BMap.Point(113.121084,23.181023),
new BMap.Point(113.121054,23.181052),
new BMap.Point(113.120932,23.181098),
new BMap.Point(113.121229,23.181997),
new BMap.Point(113.121947,23.182757),
new BMap.Point(113.121976,23.182855),
new BMap.Point(113.121897,23.18364),
new BMap.Point(113.122153,23.18518),
new BMap.Point(113.123149,23.185684),
new BMap.Point(113.123573,23.186792),
new BMap.Point(113.123982,23.188048),
new BMap.Point(113.12469,23.187552),
new BMap.Point(113.124654,23.187468),
new BMap.Point(113.12476,23.183963),
new BMap.Point(113.124725,23.183822),
new BMap.Point(113.124724,23.183752),
new BMap.Point(113.12463,23.182041),
new BMap.Point(113.124627,23.181896),
new BMap.Point(113.12456,23.181711),
new BMap.Point(113.124558,23.18158),
new BMap.Point(113.124471,23.179976),
new BMap.Point(113.124468,23.179819),
new BMap.Point(113.124436,23.179662),
new BMap.Point(113.124344,23.179503),
new BMap.Point(113.124224,23.176799),
new BMap.Point(113.124222,23.176658),
new BMap.Point(113.124107,23.176487),
new BMap.Point(113.12371,23.176312),
new BMap.Point(113.123597,23.176393),
new BMap.Point(113.122603,23.176598),
new BMap.Point(113.122462,23.176511),
new BMap.Point(113.122132,23.174926),
new BMap.Point(113.122108,23.174795),
new BMap.Point(113.121618,23.17465),
new BMap.Point(113.121501,23.174829),
new BMap.Point(113.121471,23.174908),
new BMap.Point(113.119914,23.17514),
new BMap.Point(113.119748,23.175138),
new BMap.Point(113.119533,23.175053),
new BMap.Point(113.119479,23.17505),
new BMap.Point(113.117488,23.174363),
new BMap.Point(113.117434,23.174363),
new BMap.Point(113.116905,23.176095),
new BMap.Point(113.116892,23.176206),
new BMap.Point(113.116788,23.176347),
new BMap.Point(113.117382,23.179175),
new BMap.Point(113.118514,23.179245),
new BMap.Point(113.119919,23.177964),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH922);  
var  NH922info='松岗区域天安鸿基花园<br>暂无';
NH922.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH922info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH922.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH923=new BMap.Polygon([new BMap.Point(113.077547,23.17886),
new BMap.Point(113.07723,23.179744),
new BMap.Point(113.078662,23.180121),
new BMap.Point(113.078947,23.179138),
new BMap.Point(113.077547,23.17886),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH923);  
var  NH923info='松岗区域佛山市南海华达高木模具有限公司<br>暂无';
NH923.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH923info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH923.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH924=new BMap.Polygon([new BMap.Point(113.066342,23.180591),
new BMap.Point(113.066254,23.181043),
new BMap.Point(113.067202,23.181739),
new BMap.Point(113.067656,23.181182),
new BMap.Point(113.066342,23.180591),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH924);  
var  NH924info='松岗区域伊立浦宿舍<br>暂无';
NH924.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH924info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH924.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH925=new BMap.Polygon([new BMap.Point(113.105756,23.159233),
new BMap.Point(113.105895,23.160613),
new BMap.Point(113.106276,23.160754),
new BMap.Point(113.106691,23.159511),
new BMap.Point(113.105817,23.159221),
new BMap.Point(113.105756,23.159233),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH925);  
var  NH925info='松岗区域御雅轩<br>暂无';
NH925.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH925info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH925.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH926=new BMap.Polygon([new BMap.Point(113.091907,23.191989),
new BMap.Point(113.093363,23.193055),
new BMap.Point(113.094858,23.190941),
new BMap.Point(113.093427,23.189835),
new BMap.Point(113.092419,23.189583),
new BMap.Point(113.092093,23.189576),
new BMap.Point(113.09185,23.190367),
new BMap.Point(113.09161,23.19103),
new BMap.Point(113.091907,23.191989),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH926);  
var  NH926info='松岗区域元岗村<br>暂无';
NH926.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH926info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH926.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH927=new BMap.Polygon([new BMap.Point(113.007274,22.939617),
new BMap.Point(113.005747,22.93936),
new BMap.Point(113.005674,22.941143),
new BMap.Point(113.007055,22.941523),
new BMap.Point(113.007274,22.939617),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH927);  
var  NH927info='西樵区域翠园雅居小区<br>暂无';
NH927.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH927info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH927.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH928=new BMap.Polygon([new BMap.Point(112.995223,22.958319),
new BMap.Point(112.992652,22.957299),
new BMap.Point(112.992045,22.959359),
new BMap.Point(112.994769,22.960496),
new BMap.Point(112.995223,22.958319),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH928);  
var  NH928info='西樵区域四季康城<br>暂无';
NH928.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH928info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH928.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH929=new BMap.Polygon([new BMap.Point(112.976006,22.954865),
new BMap.Point(112.972417,22.954884),
new BMap.Point(112.972215,22.956602),
new BMap.Point(112.976026,22.956066),
new BMap.Point(112.976006,22.954865),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH929);  
var  NH929info='西樵区域盛大阳光花园<br>暂无';
NH929.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH929info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH929.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH930=new BMap.Polygon([new BMap.Point(112.995231,22.947404),
new BMap.Point(112.994723,22.947127),
new BMap.Point(112.994014,22.948641),
new BMap.Point(112.99446,22.948835),
new BMap.Point(112.995231,22.947404),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH930);  
var  NH930info='西樵区域金龙大厦住宅小区<br>暂无';
NH930.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH930info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH930.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH931=new BMap.Polygon([new BMap.Point(113.010214,22.939243),
new BMap.Point(113.008574,22.93897),
new BMap.Point(113.008639,22.940026),
new BMap.Point(113.010284,22.940173),
new BMap.Point(113.010214,22.939243),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH931);  
var  NH931info='西樵区域聚兴花园住宅小区<br>暂无';
NH931.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH931info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH931.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH932=new BMap.Polygon([new BMap.Point(113.008481,22.937721),
new BMap.Point(113.006493,22.937537),
new BMap.Point(113.006656,22.938751),
new BMap.Point(113.00835,22.938828),
new BMap.Point(113.008481,22.937721),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH932);  
var  NH932info='西樵区域聚居乐花苑住宅小区<br>暂无';
NH932.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH932info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH932.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH933=new BMap.Polygon([new BMap.Point(112.998749,22.944236),
new BMap.Point(112.998263,22.944398),
new BMap.Point(112.99829,22.945645),
new BMap.Point(112.998906,22.945538),
new BMap.Point(112.998749,22.944236),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH933);  
var  NH933info='西樵区域碧豪轩住宅小区<br>暂无';
NH933.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH933info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH933.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH934=new BMap.Polygon([new BMap.Point(113.010242,22.934013),
new BMap.Point(113.006659,22.934334),
new BMap.Point(113.006652,22.934371),
new BMap.Point(113.006643,22.935568),
new BMap.Point(113.01029,22.935625),
new BMap.Point(113.010242,22.934013),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH934);  
var  NH934info='西樵区域聚豪花苑住宅小区<br>暂无';
NH934.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH934info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH934.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH935=new BMap.Polygon([new BMap.Point(113.012692,22.935059),
new BMap.Point(113.010597,22.934879),
new BMap.Point(113.010514,22.935749),
new BMap.Point(113.012732,22.935875),
new BMap.Point(113.012692,22.935059),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH935);  
var  NH935info='西樵区域樵晖名苑<br>暂无';
NH935.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH935info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH935.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH936=new BMap.Polygon([new BMap.Point(112.997967,22.945684),
new BMap.Point(112.997736,22.948419),
new BMap.Point(112.999315,22.949576),
new BMap.Point(112.999742,22.948305),
new BMap.Point(112.999548,22.946021),
new BMap.Point(112.997967,22.945684),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH936);  
var  NH936info='西樵区域碧玉豪庭<br>暂无';
NH936.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH936info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH936.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH937=new BMap.Polygon([new BMap.Point(112.991962,22.958609),
new BMap.Point(112.98987,22.95805),
new BMap.Point(112.989469,22.959164),
new BMap.Point(112.991427,22.960105),
new BMap.Point(112.991962,22.958609),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH937);  
var  NH937info='西樵区域康景轩小区<br>暂无';
NH937.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH937info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH937.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH938=new BMap.Polygon([new BMap.Point(112.890207,22.884),
new BMap.Point(112.89494,22.882801),
new BMap.Point(112.893082,22.880822),
new BMap.Point(112.889825,22.882398),
new BMap.Point(112.890207,22.884),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH938);  
var  NH938info='西樵区域山林水语<br>暂无';
NH938.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH938info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH938.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH939=new BMap.Polygon([new BMap.Point(112.994201,22.94647),
new BMap.Point(112.994771,22.946653),
new BMap.Point(112.994948,22.945928),
new BMap.Point(112.994347,22.945829),
new BMap.Point(112.994201,22.94647),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH939);  
var  NH939info='西樵区域金典广场<br>暂无';
NH939.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH939info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH939.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH940=new BMap.Polygon([new BMap.Point(112.991835,22.945903),
new BMap.Point(112.991272,22.945873),
new BMap.Point(112.991308,22.946084),
new BMap.Point(112.991871,22.946064),
new BMap.Point(112.991835,22.945903),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH940);  
var  NH940info='西樵区域西樵房地产大厦<br>暂无';
NH940.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH940info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH940.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH941=new BMap.Polygon([new BMap.Point(112.965522,22.93362),
new BMap.Point(112.964343,22.933729),
new BMap.Point(112.965051,22.935194),
new BMap.Point(112.966174,22.934722),
new BMap.Point(112.965522,22.93362),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH941);  
var  NH941info='西樵区域西樵凤溪山庄<br>暂无';
NH941.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH941info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH941.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH942=new BMap.Polygon([new BMap.Point(112.983191,22.958936),
new BMap.Point(112.985277,22.959725),
new BMap.Point(112.985407,22.959139),
new BMap.Point(112.983619,22.958252),
new BMap.Point(112.983191,22.958936),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH942);  
var  NH942info='西樵区域西樵轻纺城布匹市场<br>暂无';
NH942.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH942info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH942.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH943=new BMap.Polygon([new BMap.Point(112.982079,22.96051),
new BMap.Point(112.983983,22.961604),
new BMap.Point(112.9847,22.95998),
new BMap.Point(112.983003,22.959213),
new BMap.Point(112.982079,22.96051),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH943);  
var  NH943info='西樵区域广东西樵纺织产业基地<br>暂无';
NH943.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH943info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH943.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH944=new BMap.Polygon([new BMap.Point(112.916896,22.932644),
new BMap.Point(112.915758,22.933653),
new BMap.Point(112.916477,22.934736),
new BMap.Point(112.918561,22.935626),
new BMap.Point(112.919997,22.935518),
new BMap.Point(112.918977,22.932241),
new BMap.Point(112.917907,22.932515),
new BMap.Point(112.917868,22.932517),
new BMap.Point(112.916896,22.932644),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH944);  
var  NH944info='西樵区域西樵太平村委一带<br>暂无';
NH944.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH944info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH944.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH945=new BMap.Polygon([new BMap.Point(112.9201,22.936337),
new BMap.Point(112.919931,22.938698),
new BMap.Point(112.922078,22.938924),
new BMap.Point(112.92232,22.936265),
new BMap.Point(112.9201,22.936337),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH945);  
var  NH945info='西樵区域河岗大道一带<br>暂无';
NH945.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH945info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH945.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH946=new BMap.Polygon([new BMap.Point(112.925488,22.944939),
new BMap.Point(112.925754,22.949601),
new BMap.Point(112.931035,22.948156),
new BMap.Point(112.931256,22.946938),
new BMap.Point(112.929075,22.945213),
new BMap.Point(112.929366,22.944993),
new BMap.Point(112.92931,22.944964),
new BMap.Point(112.929233,22.944904),
new BMap.Point(112.927984,22.944612),
new BMap.Point(112.927947,22.944583),
new BMap.Point(112.926184,22.944776),
new BMap.Point(112.925488,22.944939),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH946);  
var  NH946info='西樵区域新河村一带<br>暂无';
NH946.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH946info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH946.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH947=new BMap.Polygon([new BMap.Point(112.917049,22.963989),
new BMap.Point(112.91361,22.968852),
new BMap.Point(112.913752,22.968847),
new BMap.Point(112.917824,22.968948),
new BMap.Point(112.918048,22.964543),
new BMap.Point(112.917049,22.963989),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH947);  
var  NH947info='西樵区域百业大道附近两侧<br>暂无';
NH947.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH947info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH947.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH948=new BMap.Polygon([new BMap.Point(112.930846,22.972403),
new BMap.Point(112.924949,22.979685),
new BMap.Point(112.92657,22.981607),
new BMap.Point(112.932556,22.982209),
new BMap.Point(112.938322,22.981816),
new BMap.Point(112.940837,22.981875),
new BMap.Point(112.939275,22.9768),
new BMap.Point(112.936116,22.972222),
new BMap.Point(112.937947,22.965175),
new BMap.Point(112.934992,22.964473),
new BMap.Point(112.933455,22.964939),
new BMap.Point(112.933052,22.970287),
new BMap.Point(112.930846,22.972403),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH948);  
var  NH948info='西樵区域百西村&吉赞村&王猴村<br>暂无';
NH948.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH948info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH948.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH949=new BMap.Polygon([new BMap.Point(112.939107,22.956356),
new BMap.Point(112.939295,22.957045),
new BMap.Point(112.94002,22.957206),
new BMap.Point(112.941084,22.956779),
new BMap.Point(112.940701,22.955666),
new BMap.Point(112.940432,22.95512),
new BMap.Point(112.939635,22.955274),
new BMap.Point(112.939107,22.956356),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH949);  
var  NH949info='西樵区域致兴路以西一带<br>暂无';
NH949.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH949info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH949.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH950=new BMap.Polygon([new BMap.Point(112.970597,22.986312),
new BMap.Point(112.964917,22.995063),
new BMap.Point(112.966533,22.996324),
new BMap.Point(112.970731,22.994063),
new BMap.Point(112.976769,22.988387),
new BMap.Point(112.976731,22.986753),
new BMap.Point(112.974716,22.987224),
new BMap.Point(112.973274,22.986072),
new BMap.Point(112.972899,22.986105),
new BMap.Point(112.970597,22.986312),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH950);  
var  NH950info='西樵区域大岸村片区<br>暂无';
NH950.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH950info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH950.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH951=new BMap.Polygon([new BMap.Point(112.958144,22.946746),
new BMap.Point(112.954628,22.950442),
new BMap.Point(112.959315,22.954876),
new BMap.Point(112.964572,22.953199),
new BMap.Point(112.961472,22.949558),
new BMap.Point(112.958144,22.946746),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH951);  
var  NH951info='西樵区域简村片区<br>暂无';
NH951.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH951info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH951.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH952=new BMap.Polygon([new BMap.Point(112.967557,22.946706),
new BMap.Point(112.967144,22.950083),
new BMap.Point(112.970471,22.950557),
new BMap.Point(112.971058,22.94673),
new BMap.Point(112.970566,22.946165),
new BMap.Point(112.970153,22.945869),
new BMap.Point(112.970223,22.945609),
new BMap.Point(112.969231,22.945789),
new BMap.Point(112.969109,22.9458),
new BMap.Point(112.968986,22.945813),
new BMap.Point(112.968391,22.946592),
new BMap.Point(112.967557,22.946706),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH952);  
var  NH952info='西樵区域爱国村片区<br>暂无';
NH952.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH952info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH952.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH953=new BMap.Polygon([new BMap.Point(112.979823,22.950708),
new BMap.Point(112.976965,22.953013),
new BMap.Point(112.977583,22.95395),
new BMap.Point(112.980564,22.951807),
new BMap.Point(112.980963,22.952098),
new BMap.Point(112.981048,22.951963),
new BMap.Point(112.981298,22.951591),
new BMap.Point(112.980781,22.951078),
new BMap.Point(112.980358,22.950826),
new BMap.Point(112.980006,22.950855),
new BMap.Point(112.979823,22.950708),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH953);  
var  NH953info='西樵区域吉水村片区<br>暂无';
NH953.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH953info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH953.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH954=new BMap.Polygon([new BMap.Point(112.984222,22.950055),
new BMap.Point(112.984482,22.951084),
new BMap.Point(112.986873,22.951251),
new BMap.Point(112.987445,22.94975),
new BMap.Point(112.9864,22.949285),
new BMap.Point(112.985964,22.949222),
new BMap.Point(112.985281,22.949211),
new BMap.Point(112.985176,22.948858),
new BMap.Point(112.984744,22.948809),
new BMap.Point(112.984734,22.948821),
new BMap.Point(112.984388,22.949475),
new BMap.Point(112.984222,22.950055),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH954);  
var  NH954info='西樵区域轻纺城一带<br>暂无';
NH954.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH954info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH954.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH955=new BMap.Polygon([new BMap.Point(112.988019,22.947928),
new BMap.Point(112.98734,22.949452),
new BMap.Point(112.987742,22.950423),
new BMap.Point(112.989788,22.951566),
new BMap.Point(112.990347,22.95074),
new BMap.Point(112.989618,22.949754),
new BMap.Point(112.989034,22.948868),
new BMap.Point(112.988571,22.94823),
new BMap.Point(112.988019,22.947928),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH955);  
var  NH955info='西樵区域周家村片区<br>暂无';
NH955.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH955info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH955.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH956=new BMap.Polygon([new BMap.Point(112.99185,22.953825),
new BMap.Point(112.991779,22.954427),
new BMap.Point(112.992348,22.955631),
new BMap.Point(112.99386,22.956297),
new BMap.Point(112.994281,22.955091),
new BMap.Point(112.99417,22.954688),
new BMap.Point(112.99185,22.953825),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH956);  
var  NH956info='西樵区域樵金路与樵高路交汇处一带<br>暂无';
NH956.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH956info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH956.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH957=new BMap.Polygon([new BMap.Point(112.996825,22.945253),
new BMap.Point(112.997847,22.945568),
new BMap.Point(112.998183,22.945565),
new BMap.Point(112.998156,22.944866),
new BMap.Point(112.99813,22.944762),
new BMap.Point(112.998115,22.944707),
new BMap.Point(112.997426,22.943867),
new BMap.Point(112.996549,22.943695),
new BMap.Point(112.996062,22.943728),
new BMap.Point(112.996825,22.945253),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH957);  
var  NH957info='西樵区域坑边村片区<br>暂无';
NH957.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH957info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH957.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH958=new BMap.Polygon([new BMap.Point(112.994634,22.960537),
new BMap.Point(112.996207,22.961056),
new BMap.Point(112.996948,22.95858),
new BMap.Point(112.995498,22.958233),
new BMap.Point(112.994634,22.960537),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH958);  
var  NH958info='西樵区域大德市场<br>暂无';
NH958.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH958info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH958.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH959=new BMap.Polygon([new BMap.Point(112.921878,22.960802),
new BMap.Point(112.921059,22.961658),
new BMap.Point(112.921587,22.965425),
new BMap.Point(112.924727,22.966514),
new BMap.Point(112.927574,22.965579),
new BMap.Point(112.93041,22.962859),
new BMap.Point(112.929152,22.960268),
new BMap.Point(112.922792,22.960564),
new BMap.Point(112.921878,22.960802),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH959);  
var  NH959info='西樵区域岗边村及水边村<br>暂无';
NH959.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH959info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH959.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH960=new BMap.Polygon([new BMap.Point(113.002593,22.954567),
new BMap.Point(113.001063,22.957003),
new BMap.Point(113.002287,22.957907),
new BMap.Point(113.002306,22.95874),
new BMap.Point(113.004124,22.959308),
new BMap.Point(113.005434,22.95717),
new BMap.Point(113.005844,22.955685),
new BMap.Point(113.005464,22.955139),
new BMap.Point(113.003889,22.954932),
new BMap.Point(113.00385,22.954921),
new BMap.Point(113.003782,22.9549),
new BMap.Point(113.002593,22.954567),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH960);  
var  NH960info='西樵区域江滨花园<br>暂无';
NH960.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH960info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH960.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH961=new BMap.Polygon([new BMap.Point(113.007218,22.949443),
new BMap.Point(113.007498,22.947547),
new BMap.Point(113.006009,22.947068),
new BMap.Point(113.005345,22.949012),
new BMap.Point(113.007218,22.949443),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH961);  
var  NH961info='西樵区域汇丰花园<br>暂无';
NH961.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH961info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH961.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH962=new BMap.Polygon([new BMap.Point(113.00802,22.947857),
new BMap.Point(113.008903,22.950237),
new BMap.Point(113.010108,22.949322),
new BMap.Point(113.009982,22.947176),
new BMap.Point(113.00802,22.947857),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH962);  
var  NH962info='西樵区域迳边城中村<br>暂无';
NH962.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH962info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH962.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH963=new BMap.Polygon([new BMap.Point(112.918793,22.926378),
new BMap.Point(112.914374,22.931416),
new BMap.Point(112.914879,22.931723),
new BMap.Point(112.919259,22.928992),
new BMap.Point(112.918793,22.926378),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH963);  
var  NH963info='西樵区域太平南片区<br>暂无';
NH963.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH963info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH963.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH964=new BMap.Polygon([new BMap.Point(112.991263,22.946209),
new BMap.Point(112.993469,22.945487),
new BMap.Point(112.992008,22.944277),
new BMap.Point(112.990032,22.945099),
new BMap.Point(112.991263,22.946209),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH964);  
var  NH964info='西樵区域西樵樵岭国际楼盘<br>暂无';
NH964.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH964info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH964.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH965=new BMap.Polygon([new BMap.Point(112.998518,22.945673),
new BMap.Point(112.998386,22.942222),
new BMap.Point(112.99477,22.941183),
new BMap.Point(112.99416,22.943823),
new BMap.Point(112.998518,22.945673),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH965);  
var  NH965info='西樵区域西樵第一城<br>暂无';
NH965.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH965info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH965.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH966=new BMap.Polygon([new BMap.Point(112.88535,23.063021),
new BMap.Point(112.887211,23.064196),
new BMap.Point(112.888964,23.062366),
new BMap.Point(112.889346,23.061492),
new BMap.Point(112.888399,23.061179),
new BMap.Point(112.888358,23.061188),
new BMap.Point(112.886789,23.061399),
new BMap.Point(112.885,23.061636),
new BMap.Point(112.884741,23.062154),
new BMap.Point(112.884775,23.062213),
new BMap.Point(112.88535,23.063021),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH966);  
var  NH966info='丹灶区域名都畔山华庭<br>暂无';
NH966.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH966info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH966.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH967=new BMap.Polygon([new BMap.Point(112.966249,23.069097),
new BMap.Point(112.966123,23.069613),
new BMap.Point(112.966155,23.06962),
new BMap.Point(112.96779,23.070102),
new BMap.Point(112.96795,23.069321),
new BMap.Point(112.966249,23.069097),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH967);  
var  NH967info='丹灶区域金莎南湾<br>暂无';
NH967.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH967info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH967.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH968=new BMap.Polygon([new BMap.Point(112.92129,23.040977),
new BMap.Point(112.920278,23.043259),
new BMap.Point(112.921323,23.043433),
new BMap.Point(112.922003,23.041361),
new BMap.Point(112.92129,23.040977),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH968);  
var  NH968info='丹灶区域和丰名苑<br>暂无';
NH968.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH968info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH968.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH969=new BMap.Polygon([new BMap.Point(112.917323,23.043569),
new BMap.Point(112.917115,23.044255),
new BMap.Point(112.921775,23.044663),
new BMap.Point(112.921886,23.043507),
new BMap.Point(112.920237,23.043458),
new BMap.Point(112.920188,23.043925),
new BMap.Point(112.917323,23.043569),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH969);  
var  NH969info='丹灶区域都市晴园<br>暂无';
NH969.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH969info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH969.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH970=new BMap.Polygon([new BMap.Point(112.893761,23.053384),
new BMap.Point(112.893148,23.055499),
new BMap.Point(112.894264,23.055649),
new BMap.Point(112.894788,23.053632),
new BMap.Point(112.893761,23.053384),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH970);  
var  NH970info='丹灶区域和丰颖苑<br>暂无';
NH970.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH970info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH970.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH971=new BMap.Polygon([new BMap.Point(112.969191,23.064009),
new BMap.Point(112.969029,23.065663),
new BMap.Point(112.970576,23.065814),
new BMap.Point(112.970909,23.064306),
new BMap.Point(112.969191,23.064009),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH971);  
var  NH971info='丹灶区域怡雅名苑<br>暂无';
NH971.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH971info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH971.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH972=new BMap.Polygon([new BMap.Point(112.966825,23.065529),
new BMap.Point(112.966685,23.066336),
new BMap.Point(112.967636,23.066459),
new BMap.Point(112.967576,23.067074),
new BMap.Point(112.96823,23.067154),
new BMap.Point(112.968539,23.065793),
new BMap.Point(112.966825,23.065529),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH972);  
var  NH972info='丹灶区域宏怡雅花园<br>暂无';
NH972.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH972info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH972.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH973=new BMap.Polygon([new BMap.Point(112.922231,23.054622),
new BMap.Point(112.920988,23.055542),
new BMap.Point(112.922255,23.056187),
new BMap.Point(112.923042,23.055009),
new BMap.Point(112.922231,23.054622),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH973);  
var  NH973info='丹灶区域汇尚华庭<br>暂无';
NH973.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH973info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH973.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH974=new BMap.Polygon([new BMap.Point(112.966714,23.06642),
new BMap.Point(112.966602,23.067048),
new BMap.Point(112.967455,23.067074),
new BMap.Point(112.967555,23.066521),
new BMap.Point(112.966714,23.06642),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH974);  
var  NH974info='丹灶区域时尚名居<br>暂无';
NH974.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH974info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH974.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH975=new BMap.Polygon([new BMap.Point(112.970179,23.069597),
new BMap.Point(112.970091,23.070666),
new BMap.Point(112.971782,23.07094),
new BMap.Point(112.971879,23.069808),
new BMap.Point(112.970179,23.069597),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH975);  
var  NH975info='丹灶区域理想家园<br>暂无';
NH975.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH975info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH975.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH976=new BMap.Polygon([new BMap.Point(112.928755,23.112888),
new BMap.Point(112.929538,23.113491),
new BMap.Point(112.932559,23.112701),
new BMap.Point(112.932343,23.111904),
new BMap.Point(112.930843,23.112302),
new BMap.Point(112.929013,23.112638),
new BMap.Point(112.928755,23.112888),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH976);  
var  NH976info='丹灶区域东海广场<br>暂无';
NH976.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH976info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH976.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH977=new BMap.Polygon([new BMap.Point(112.929308,23.112223),
new BMap.Point(112.929194,23.112398),
new BMap.Point(112.931398,23.111846),
new BMap.Point(112.93081,23.111398),
new BMap.Point(112.930899,23.110902),
new BMap.Point(112.930629,23.110695),
new BMap.Point(112.929818,23.111411),
new BMap.Point(112.929308,23.112223),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH977);  
var  NH977info='丹灶区域东海名都花园<br>暂无';
NH977.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH977info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH977.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH978=new BMap.Polygon([new BMap.Point(112.982618,23.044407),
new BMap.Point(112.981574,23.047193),
new BMap.Point(112.982232,23.047846),
new BMap.Point(112.986255,23.043752),
new BMap.Point(112.985278,23.043033),
new BMap.Point(112.983762,23.043643),
new BMap.Point(112.982618,23.044407),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH978);  
var  NH978info='丹灶区域下滘工业区一带<br>暂无';
NH978.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH978info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH978.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH979=new BMap.Polygon([new BMap.Point(112.96174,23.044114),
new BMap.Point(112.958745,23.044373),
new BMap.Point(112.960271,23.04952),
new BMap.Point(112.961805,23.050049),
new BMap.Point(112.961783,23.04732),
new BMap.Point(112.96174,23.044114),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH979);  
var  NH979info='丹灶区域罗行工业区一带<br>暂无';
NH979.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH979info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH979.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH980=new BMap.Polygon([new BMap.Point(112.956356,23.053858),
new BMap.Point(112.954284,23.053492),
new BMap.Point(112.953735,23.057948),
new BMap.Point(112.957792,23.059162),
new BMap.Point(112.956356,23.053858),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH980);  
var  NH980info='丹灶区域下沙滘村一带<br>暂无';
NH980.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH980info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH980.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH981=new BMap.Polygon([new BMap.Point(112.947794,23.075158),
new BMap.Point(112.950529,23.066835),
new BMap.Point(112.949178,23.067102),
new BMap.Point(112.947267,23.06925),
new BMap.Point(112.946757,23.073473),
new BMap.Point(112.947794,23.075158),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH981);  
var  NH981info='丹灶区域上沙滘村一带<br>暂无';
NH981.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH981info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH981.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH982=new BMap.Polygon([new BMap.Point(112.95179,23.060134),
new BMap.Point(112.951477,23.061431),
new BMap.Point(112.953431,23.06316),
new BMap.Point(112.954425,23.061878),
new BMap.Point(112.954827,23.059946),
new BMap.Point(112.953582,23.058768),
new BMap.Point(112.953088,23.058836),
new BMap.Point(112.953066,23.060205),
new BMap.Point(112.95179,23.060134),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH982);  
var  NH982info='丹灶区域沙水村一带<br>暂无';
NH982.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH982info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH982.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH983=new BMap.Polygon([new BMap.Point(112.955299,23.10054),
new BMap.Point(112.951576,23.097653),
new BMap.Point(112.951271,23.099042),
new BMap.Point(112.952341,23.100573),
new BMap.Point(112.954432,23.101091),
new BMap.Point(112.955299,23.10054),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH983);  
var  NH983info='丹灶区域东联村 金城工业区一带<br>暂无';
NH983.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH983info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH983.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH984=new BMap.Polygon([new BMap.Point(112.91139,23.134317),
new BMap.Point(112.910553,23.135638),
new BMap.Point(112.91178,23.136408),
new BMap.Point(112.910278,23.138596),
new BMap.Point(112.910997,23.138989),
new BMap.Point(112.914503,23.135621),
new BMap.Point(112.916633,23.133367),
new BMap.Point(112.916674,23.133283),
new BMap.Point(112.917206,23.13217),
new BMap.Point(112.915031,23.131721),
new BMap.Point(112.914615,23.131284),
new BMap.Point(112.91453,23.131267),
new BMap.Point(112.914359,23.131272),
new BMap.Point(112.91291,23.133644),
new BMap.Point(112.912363,23.134695),
new BMap.Point(112.91139,23.134317),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH984);  
var  NH984info='丹灶区域南沙村一带<br>暂无';
NH984.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH984info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH984.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH985=new BMap.Polygon([new BMap.Point(112.922182,23.110624),
new BMap.Point(112.921797,23.111478),
new BMap.Point(112.925563,23.113019),
new BMap.Point(112.927805,23.110658),
new BMap.Point(112.92573,23.10876),
new BMap.Point(112.924727,23.108761),
new BMap.Point(112.923078,23.109987),
new BMap.Point(112.922182,23.110624),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH985);  
var  NH985info='丹灶区域新村工业园一带<br>暂无';
NH985.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH985info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH985.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH986=new BMap.Polygon([new BMap.Point(112.898612,23.097784),
new BMap.Point(112.895392,23.10117),
new BMap.Point(112.896815,23.103862),
new BMap.Point(112.900327,23.10351),
new BMap.Point(112.901134,23.099515),
new BMap.Point(112.898612,23.097784),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH986);  
var  NH986info='丹灶区域生态工业园一带<br>暂无';
NH986.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH986info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH986.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH987=new BMap.Polygon([new BMap.Point(112.899898,23.088099),
new BMap.Point(112.899674,23.090862),
new BMap.Point(112.903597,23.09179),
new BMap.Point(112.903854,23.088611),
new BMap.Point(112.899898,23.088099),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH987);  
var  NH987info='丹灶区域石东大街及石涌道路两侧区域<br>暂无';
NH987.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH987info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH987.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH988=new BMap.Polygon([new BMap.Point(112.921776,23.062111),
new BMap.Point(112.921787,23.062325),
new BMap.Point(112.923041,23.058933),
new BMap.Point(112.922561,23.058846),
new BMap.Point(112.922086,23.060499),
new BMap.Point(112.921776,23.062111),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH988);  
var  NH988info='丹灶区域祥旺工业园<br>暂无';
NH988.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH988info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH988.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH989=new BMap.Polygon([new BMap.Point(112.889803,23.061506),
new BMap.Point(112.887666,23.064174),
new BMap.Point(112.888244,23.065534),
new BMap.Point(112.891382,23.064136),
new BMap.Point(112.890939,23.062749),
new BMap.Point(112.890893,23.061662),
new BMap.Point(112.889803,23.061506),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH989);  
var  NH989info='丹灶区域仙湖别墅<br>暂无';
NH989.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH989info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH989.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH990=new BMap.Polygon([new BMap.Point(112.888533,23.059739),
new BMap.Point(112.887131,23.060186),
new BMap.Point(112.887718,23.060826),
new BMap.Point(112.889533,23.061256),
new BMap.Point(112.888533,23.059739),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH990);  
var  NH990info='丹灶区域祈福仙湖度假村<br>暂无';
NH990.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH990info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH990.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH991=new BMap.Polygon([new BMap.Point(112.906857,23.059473),
new BMap.Point(112.906657,23.059878),
new BMap.Point(112.905593,23.060064),
new BMap.Point(112.905222,23.059673),
new BMap.Point(112.904426,23.058373),
new BMap.Point(112.903589,23.058571),
new BMap.Point(112.903519,23.059217),
new BMap.Point(112.904096,23.06064),
new BMap.Point(112.902852,23.061742),
new BMap.Point(112.902911,23.062739),
new BMap.Point(112.903658,23.064318),
new BMap.Point(112.904809,23.064623),
new BMap.Point(112.90671,23.065463),
new BMap.Point(112.907873,23.064122),
new BMap.Point(112.907336,23.063576),
new BMap.Point(112.906976,23.061677),
new BMap.Point(112.908128,23.060005),
new BMap.Point(112.906857,23.059473),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH991);  
var  NH991info='丹灶区域祈福南湾半岛<br>暂无';
NH991.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH991info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH991.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });
var NH992=new BMap.Polygon([new BMap.Point(112.897425,23.065014),
new BMap.Point(112.895279,23.065695),
new BMap.Point(112.895841,23.067091),
new BMap.Point(112.896538,23.067979),
new BMap.Point(112.895469,23.068769),
new BMap.Point(112.896009,23.069167),
new BMap.Point(112.896791,23.068263),
new BMap.Point(112.898387,23.067654),
new BMap.Point(112.900694,23.068114),
new BMap.Point(112.901272,23.06766),
new BMap.Point(112.90051,23.067155),
new BMap.Point(112.897425,23.065014),],  {strokeColor:'red', strokeWeight:2, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'red'});
map.addOverlay(NH992);  
var  NH992info='丹灶区域湖畔豪庭<br>暂无';
NH992.addEventListener('click', function(e){  
 var infoWindow = new BMap.InfoWindow(NH992info); 
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat)); 
 });
NH992.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
  });


</script>