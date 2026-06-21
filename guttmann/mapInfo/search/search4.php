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
   
          <div id="rsus" style="height:20px;font-size: 13px; margin-top: 10px;">
    </div>
    
    
    </div>
     <text id="d"  style="position:absolute;top:380px;width:100%">
    </text>
    
</body>
</html>
<script type="text/javascript">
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
    
    
   function searchBd(){   
 
var local1 = new BMap.LocalSearch(			"佛山市南海区",
			{
				renderOptions : {
					map : map,
				panel : "d"
				},
				
                 onSearchComplete : function(results) {
                     		
					// 需要获取当前搜索总共有多少条结果
					var totalResults = results.getNumPois();
					var totalPages = results.getNumPages();
					var currPage = results.getPageIndex();// 获取当前是第几页数据
					// alert("totalResults:" + totalResults);
                    document.getElementById("rsus").innerHTML = "总记录数："+results.getNumPois()+"个,总页数" + results.getNumPages() + "页";
					
                 
					if (results.getPageIndex() < results.getNumPages()+1 ) {
                    
                        //alert("这是第"+(results.getPageIndex())+ "页?")
						local1.gotoPage(results.getPageIndex() + 1); // 遍历到最后一页之后不再进行下一页搜索，此时，已经获取到全部的搜索结果，
                        
                       
                        for (i = 0; i < results.getCurrentNumPois(); i++) {
                         var title = results.getPoi(i).title;
                        var address = results.getPoi(i).address;
                        var phoneNumber = results.getPoi(i).phoneNumber;
                        var x = results.getPoi(i).point.lat;
                        var y = results.getPoi(i).point.lng;
                     
                        ajaxSend(title,address,phoneNumber,x,y)
						//resultArray[50 * currPage + i] = results.getPoi(i);//在当前页面下获取页面中的内容
					}
                    
                          
					}   
                   
				},
 
				pageCapacity : 1
			});
	 local1.search("南海+" + $("#zhenqu option:selected").text() + "+" + $("#gjc").val());
    
       
   }
    
      function ajaxSend(name,addr,phoneNumber,lat,lng){
		
                $.ajax({ 
         url:"ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
                    data:"name="+name+"&addr="+addr+"&phoneNumber="+phoneNumber+"&lat="+lat+"&lng="+lng+"&zhenqu="+$("#zhenqu option:selected").text(), 
                    
                    //Data:"zhizhen=abc&awardCount=101",
         success: function(data) 
          { 
         
             //document.getElementById("results").innerHTML =document.getElementById("results").innerHTML + "<br>"
            
           }  
           });
            }
     
 
			
</script>