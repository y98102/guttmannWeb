<!DOCTYPE html>
<!--百度相关类参考见：http://lbsyun.baidu.com/cms/jsapi/reference/jsapi_reference.html-->
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>中小微酒店搜索工具</title>
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <script src="http://fc.0372.cn/js/jquery-1.9.1.js" type="text/javascript"></script>
</head>
<body>
    <div style="position:absolute;top:10px;width: 49%; height: 340px; border: 1px solid gray" id="container">
    </div>
   
      <div style="position:absolute;top:10px;left: 50%;width: 49%; height: 340px; border: 1px solid gray" id="controler">
          <select id="zhenqu">
  <option value ="桂城">桂城</option>
  <option value ="平洲">平洲</option>
  <option value="罗村">罗村</option>
  <option value="大沥">大沥</option>
    <option value ="黄岐">黄岐</option>
  <option value="盐步">盐步</option>
  <option value="里水">里水</option> 
  <option value ="官窑 松岗">官窑松岗</option>
  <option value ="狮山 小塘">狮山小塘</option>
  <option value="丹灶">丹灶</option>
  <option value="西樵">西樵</option>
    <option value ="九江">九江</option>
  </select>
          <br> <br>
          <input type="text" id="gjc" value="酒店" width=50><br> <br>
          <button id="searchIt" onclick="searchBd()"> 搜索 </button>
      <button id="nextPage" onclick="gopg()"> 下一页 </button> 
          <a style="color:#7777cc" href="javascript:void(0)" onclick="local.gotoPage(2);">下一页</a>
    </div>
    
    <div id="results" style="position:absolute;top:350px;height:20px;font-size: 13px; margin-top: 10px;">
    </div>
     <text id="d"  style="position:absolute;top:380px;width:100%">
    </text>
    
</body>
</html>
<script type="text/javascript">
    
 //---------------------------------------------------------------------------------------------------------------------------------
    var map = new BMap.Map("container");
	map.centerAndZoom(new BMap.Point(113.133, 23.045), 5);
	map.enableScrollWheelZoom();

	 
		var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
			map.clearOverlays();        //清除地图覆盖物       
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "#ff0000"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
			}    
			map.setViewport(pointArray);    //调整视野                 
		});  
    
 //---------------------------------------------------------------------------------------------------------------------------------
 

 
function gotoPg(){
    //$("#gjc").val( $("#zhenqu option:selected").text())
    }
  
    
    
   //---------------------------------------------------------------------------------------------------------------------------------  
    function searchBd(){
        
       
    var map = new BMap.Map("container");
    var options = {
        onSearchComplete: function (results) {
            // 判断状态是否正确
				
				document.getElementById("results").innerHTML = "总记录数："+results.getNumPois()+"个,总页数" + results.getNumPages() + "页";
                
            if (local.getStatus() == BMAP_STATUS_SUCCESS) {
          
               for (var j = 0; j < results.getNumPages(); j++) {
                   
                    //var s = [];
                    var n = results.getCurrentNumPois();
                    
                    for (var i = 0; i < n; i++) {
                        var title = results.getPoi(i).title;
                        var address = results.getPoi(i).address;
                        var phoneNumber = results.getPoi(i).phoneNumber;
                        var x = results.getPoi(i).point.lat;
                        var y = results.getPoi(i).point.lng;                        
                         //ajaxSend(title,address,phoneNumber,x,y)
 } //               for (var i = 0; i < n; i++)
                    
                    
                           // alert("第"+ j + "页,共" + results.getNumPages()+"页");
                    
                           // alert("第"+results.getPageIndex() + "页，总页数" + results.getNumPages() + "页" );
                     
}//           for (var j = 0; j < results.getNumPages(); j++) 
        
}//       if (local.getStatus() == BMAP_STATUS_SUCCESS))
},//  onSearchComplete: function (results) 
       
        renderOptions: {
            map: map,
            panel: "d",           
        },// renderOptions:
    
   };//  options = {
    
    var local = new BMap.LocalSearch("佛山市南海区", options);
    local.setPageCapacity(100);
    local.search("南海+" + $("#zhenqu option:selected").text() + "+" + $("#gjc").val());
    
}//function gotoPg(){
    
    
   
 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
        
     function ajaxSend(name,addr,phoneNumber,lat,lng){
		
                $.ajax({ 
         url:"ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
                    data:"name="+name+"&addr="+addr+"&phoneNumber="+phoneNumber+"&lat="+lat+"&lng="+lng, 
                    
                    //Data:"zhizhen=abc&awardCount=101",
         success: function(data) 
          { 
         
             //document.getElementById("results").innerHTML =document.getElementById("results").innerHTML + "<br>"
            
           }  
           });
            }
     
</script>