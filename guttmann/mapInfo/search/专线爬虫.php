<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> 
    
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
   <script type="text/javascript" src="../../jqurey/jquery-2.1.1.min.js"></script>
    <title>百度地图爬虫1</title>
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
       <div><a id='save'  style="height:20px;font-size: 13px; margin-top:10px;" href="javascript:void(0)">另存为txt</a></div>
    
    </div>

    
<div id="log"  style="position:absolute;top:380px;width:100%"></div>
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
    // 百度地图API功能

var point = [];

var s = [];
var k=0;

var options = {  
    onSearchComplete: function(results){  
        //if(results.getNumPois()>=760){alert("记录数大于760条，超出百度限制，唔该缩窄搜索范围。")};
        
        if (local.getStatus() == BMAP_STATUS_SUCCESS){     // 判断状态是否正确
            
             document.getElementById("rsus").innerHTML = "总记录数："+results.getNumPois()+"个" ;
                for (var i = 0; i < results.getCurrentNumPois(); i ++){  
                    //输出tile名称、经度、纬度、地址、联系方式、地图详情网址、标签tag等等 #查看LocalResultPoi可添加更多详细信息          
                    s.push((k+1)+"|"+results.getPoi(i).title + "|"+  results.getPoi(i).address+ "| "+ results.getPoi(i).phoneNumber+"|"+results.getPoi(i).url+"|"+results.getPoi(i).tags+"|"+results.getPoi(i).point.lat+"|"+ results.getPoi(i).point.lng+ "|");
                     document.getElementById("log").innerHTML = s.join("<br>");  
                    k++;
                    point[i] = new BMap.Point(results.getPoi(i).point.lng,results.getPoi(i).point.lat);
	                map.centerAndZoom(point[i], 12);
	                var marker = new BMap.Marker(point[i]);// 创建标注
	                map.addOverlay(marker);             // 将标注添加到地图中
                   
                }         
        }  
        // 判断是否到最后一页，如果是则不再搜索页面输出结果 
        if (results.getPageIndex() < results.getNumPages() - 1) {
            local.gotoPage(results.getPageIndex() + 1);  
        } 
    } 

};   

    var local = new BMap.LocalSearch("佛山市南海区", options); //待输入的搜索的范围     
    local.setPageCapacity(48); 
     local.search("南海+" + $("#zhenqu option:selected").text() + "+" + $("#gjc").val());//待输入的搜索的内容
        
    }
    
   
    
    save.onclick = function() {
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
        a.download = "百度地图爬虫记录.xlsx";
                };

</script>
</body>
</html>
