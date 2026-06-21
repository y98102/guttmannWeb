<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写
@session_start();
include '../../opendb.php';
/*$rs=mysql_query("SELECT map村居262.bsName, 防疫.cntNoFy, map村居262.bdjd, map村居262.bdwd, map村居262.id
FROM  `map村居262` 
JOIN  `防疫` ON map村居262.bsName = 防疫.bsName",$link);*/
if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}
if($_GET['pq']<>""){$pq=$_GET['pq'];}else{$pq="桂城";}


?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <script src="/jqurey/jquery-2.1.1.min.js" type="text/javascript"></script>  
    <script src="//api.map.baidu.com/api?type=webgl&v=1.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <script type="text/javascript" src="http://api.map.baidu.com/library/Heatmap/2.0/src/Heatmap_min.js"></script>
   <!--加载鼠标绘制工具-->
<script type="text/javascript" src="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.css" />

    <title>栅格汇总呈现</title>
    <style type="text/css">
		ul,li{list-style: none;margin:0;padding:0;float:left;}
		html{height:100%}
		body{height:100%;margin:0px;padding:0px;font-family:"微软雅黑";}
        #container{margin-right: 0px;height: 100%;overflow: hidden;}

        #result {border-left:1px dotted #999;height:100%;width:0px;position:absolute;top:0px;right:0px;font-size:12px;overflow-y:scroll;}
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
</head>
<body onload="openHeatmap();">
	<div id="container"></div>
<div id="result">
     <form  id="form1" name="form1" action="栅格新增写入数据.php" method="post">
                    <!--未知原因导致选镇区失败-->
                        区域：<br>
                          <table border='0'><tr><td>
                        <a href='分解南海栅格.php?pq=桂城'>桂城</a></td><td>
                    <a href='分解南海栅格.php?pq=大沥&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='分解南海栅格.php?pq=狮山&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='分解南海栅格.php?pq=里水&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='分解南海栅格.php?pq=西樵&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='分解南海栅格.php?pq=九江&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='分解南海栅格.php?pq=丹灶&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
                        </table>
         
         <textarea id="poit1" name="poit1" style="width:200px;height:100px;margin-right:10px;resize:none;" readonly></textarea ><br>
                         <input type='text' id="poit" name="poit" >
         <dd>
            <ul>
                <li>
                     <label><input type="radio" name="selectTu" id="wx" onclick="xuanTu('wx')"/>卫星图</label>                                                                        
 					 <label><input type="radio" name="selectTu" id="dt" onclick="xuanTu('dt')"/>地图</label>    
                  
                        <br>
                    
                     <input id="region" name="region" type="hidden" value="<?=$pq?>" style="width:200px; margin-right:10px;"  />
                        坐标极位置：<br><input id="estnth" name="estnth" value="" type="text" style="width:200px; margin-right:10px;"  /><br>
                        东西距离：<br><input id="ewst" name="ewst" value=""  type="text" style="width:200px; margin-right:10px;"  /><br>
                    	南北距离：<br><input id="snth" name="snth" value="" type="text" style="width:200px; margin-right:10px;"  /><br>
                        分解东西：<br><input id="spew" name="spew" type="text" style="width:200px; margin-right:10px;"  /><br>
                        分解南北：<br><input id="spsn" name="spsn" type="text" style="width:200px; margin-right:10px;"  /><br>
                    
                    	
                        
		
                       
         
                    <input type="button" value="保存新数据" onclick="submitForm()"/>
                    
                     <!-- <input type="button" value="获取绘制的覆盖物个数" onclick="alert(overlays.length)"/>-->
                        
                </li>
            </ul>
        </dd>
              </form>
</div>
</body>
</html>
<script type="text/javascript">
    
    //-----------------------------------------------------------------------------------初始化地图----------------------------------------------------------------------
    
    var map = new BMapGL.Map("container",{enableMapClick: false});          // 创建地图实例，禁止百度自己的InfoWindow
    
    var point = new BMapGL.Point(<?=$jd;?>,<?=$wd;?>);//
    map.centerAndZoom(point, 12);             // 初始化地图，设置中心点坐标和地图级别
    map.enableScrollWheelZoom(); // 允许滚轮缩放
    

               //-----------------------------------------------------------南海行政区---------------------------------------------------
    var bdary = new BMapGL.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
		
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMapGL.Polygon(rs.boundaries[i], {strokeWeight: 0.5, strokeColor: "blue", fillOpacity: 0, fillColor: ''}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
			}    
			             
		});      
    
  

 <?
    $rs=mysql_query("select `cell`,`disEW`,`disNS`,`lnglat`,`zhen`,`cntNo` from `2022抗疫` ",$link); 
    //$maxmin=mysql_query("select max(`cntNo` ),min(`cntNo` )  from `2022抗疫`",$link);
    //$xn = mysql_fetch_row($maxmin);
    //echo $myrow[0]."|".$myrow[1];
    
    while ($rows = mysql_fetch_array($rs)) { 
        $lglt = explode('|',$rows[3]);
        
        switch ($rows[5])
	{
		case $rows[5]>=10000:
        	$bgc="#CC3300";        	
 		break; 	
		case $rows[5]<9999&&$rows[5]>=5000:
        	$bgc="#6666FF";
 		break;
		case $rows[5]<4999&&$rows[5]>=4000:
        	$bgc="#FFFF99";
 		break;     
 		case $rows[5]<999&&$rows[5]>=100:
        	$bgc="#66FFFF";
 		break;  
 		 		case $rows[5]<100:
        	$bgc="green";
 		break;       
	
	} //switch ($rows[5])
        ?>
         
    var est =  <?= $lglt[0];?>;
    var wst =  <?= $lglt[1];?>;
    var nth =  <?= $lglt[2];?>;
    var sth =  <?= $lglt[3];?>;
  
   //document.getElementById("estnth").value=document.getElementById("estnth").value+ <$myrow[0]."|".$myrow[1]?>  
    //document.getElementById("estnth").value=document.getElementById("estnth").value+est+"|"+wst+"|"+nth+"|"+sth+"|"
    
    
 	var plg<?=$rows[0]?> = new BMapGL.Polygon([
  	  		  new BMapGL.Point(est,nth),
  	  		  new BMapGL.Point(wst,nth),
              new BMapGL.Point(wst,sth),
  	  		  new BMapGL.Point(est,sth)
		  ], {fillOpacity:0.4,fillColor:'<?=$bgc?>',strokeWeight:1,strokeOpacity:1,strokeColor:"white",strokeStyle:'solid'});  //创建多边形
        
	 plg<?=$rows[0]?>.addEventListener('mouseover', function(e){                                                                                                  
     var infoWindow = new BMapGL.InfoWindow(<?=$rows[0]?>info);                                                                                             
     map.openInfoWindow(infoWindow,new BMapGL.Point( <?= $lglt[0];?>,<?= $lglt[2];?>)); });            
  		map.addOverlay(plg<?=$rows[0]?>);   //增加多边形   
    		
    var  <?=$rows[0]?>info='<?="栅格编号：".$rows[0]."<br>归属镇街：".$rows[4]."<br>参考数量：".($rows[5]);?>'

        
    
    
//-------------------------------------------------------------------------------------计算东西南北距离--------------------------------------------------------------------                            
        
    		
   <? }   // while ($rows = mysql_fetch_array($rs))  ?>       
</script>

