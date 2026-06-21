<?@session_start();
include '../../opendb.php';
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />

<title>公司归集到工业园</title>
<style type="text/css">
body, html{width: 100%;height: 100%;overflow: hidden;margin:0;}
#container {margin-right: 300px;height: 100%;overflow: hidden;}
#result {border-left:1px dotted #999;height:100%;width:295px;position:absolute;top:0px;right:0px;font-size:12px;overflow-y:scroll;}
    </style>    
    
    
<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
<script type="text/javascript" src="http://api.map.baidu.com/library/GeoUtils/1.2/src/GeoUtils_min.js"></script>
<style type="text/css">
    table{
        font-size:14px;
    }
</style>
</head>
<body>
    
<div id="container"></div>
<div  id="result" >
原文链接：https://blog.csdn.net/u011792913/article/details/52527950
    
    
    </div>






</body>
</html>
<script type="text/javascript">


var map = new BMap.Map("container");
var pt = new BMap.Point(113.004775,23.144954);
map.centerAndZoom(pt, 12);


map.enableScrollWheelZoom();//开启滚动缩放
map.enableContinuousZoom();//开启缩放平滑

        
//------------------------------------------------------------------------------画出南海地图---------------------------------------------------------------------        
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
//===============================================================================提取工业园======================================================================    
<?
$rs=mysql_query("select * from `map南海栅格` where updateTime > '2020-03-21'",$link);
//-------------------------------------------------------------提取数据库数据,并处理------------------------------------------------------
    while ($rows = mysql_fetch_array($rs)) {
       
       $arr = explode("|",$rows[5]);    //分解坐标  
       $color = "blue";
	?> 


var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          
                                                                                                                                              
    <? for($i=0;$i<count($arr)-1;$i++){?>                                                                                                     
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'black', strokeWeight:3, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'<?=$color?>'});                                     
    
//---------------------------------------------加快速度，取消渲染工业区----------------------------------     
   map.addOverlay(<?=$rows[0]?>);                                                                                                                        
   
   <?
//----------------------------------------------------提取公司-------------------------------------------
    $bbbb=1;
   $rsEpt=mysql_query("select bsName,cntNo,bdjd,bdwd,qu,zhen from `map南海规上` where cntNo <= 15",$link);
   
    while ($rowEpt = mysql_fetch_array($rsEpt)) {?>
    var pt =new BMap.Point(<?=$rowEpt[2]?>, <?=$rowEpt[3]?>);
    
    
    var inornot = BMapLib.GeoUtils.isPointInPolygon(pt, <?=$rows[0]?>);
   
    if(inornot == true){
       //sendAjax(<=$rowEpt[0]?>,<=$rows[4]?>)
     document.getElementById("result").innerHTML+= "<br><?=$rowEpt[0]?>在<?=$rows[4]?>内";
    }/*else {
    document.getElementById("result").innerHTML+= "<br><=$rowEpt[0]?>公司在<=$rows[4]?>外"
    } */
    
    
//---------------------------------------------加快速度，取消渲染公司位置---------------------------------- 
   var mkr = new BMap.Marker(pt);
  map.addOverlay(mkr);
 
        
    <?}// for ($x=0; $x<=mysql_num_rows($rsEpt)-1; $x++)  ($rows = mysql_fetch_array($rsEpt))
        ?>
        
	<?
	}  //while ($rows = mysql_fetch_array($rs))  
    ?>
    
   
//===============================================================================提取公司====================================================================== 
  //------------------------------------------------------------------------------------ajax传递数据,update企业工业园属性----------------------------------------------------------------------------------------------------------
             
function sendAjax(etp,gyy){
		 
                $.ajax({ 
         url:"0ajax企业归集工业园.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
         data:"etp="+etp,
         //data: "{etp:'" + etp + "',gyy:'" + gyy + "'}", 
        
         success: function(data) 
          { //请求成功时执行操作 
           document.getElementById("result").innerHTML+= "<br>"+etp+"公司在"+gyy+"内";
          }
              
           });
            }     

  
  
    </script>
