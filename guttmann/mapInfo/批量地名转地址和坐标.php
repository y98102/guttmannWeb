<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<title>批量地址</title>
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#l-map{height:100%;width:80%;position:absolute; top:0; left:21%;}
		#r-result{width:20%;height:100%; font-size:14px;line-height:20px;position:absolute; top:0; left:0;}
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
</head>
<body>
    <div id="r-result">
		<input type="button" value="批量地址解析" onclick="bdGEO()" />
		<div id="result"></div>
	</div>
	<div id="l-map"></div>
	
</body>
</html>
<script type="text/javascript">
	var map = new BMap.Map("l-map");        
    map.centerAndZoom(new BMap.Point(113.187338,23.091999), 11);



    var k = 0;
    var str = "穆院联队工业园,汀圃工业区,凤秀岗工业区";
    var arr= new Array(); 
    arr = str.split("，");

    var options = {
        onSearchComplete: function(results){
            // 判断状态是否正确
            if (local.getStatus() == BMAP_STATUS_SUCCESS){
                var s = [];
                for (var i = 0; i < results.getCurrentNumPois(); i ++){
                    s.push(results.getPoi(i).title + " 地址是： " + results.getPoi(i).address);
                }
                document.getElementById("r-result").innerHTML += "<br/>"+s.join("<br/>");
            }
            //local.search(arr[k]);
        }
    };
    var local = new BMap.LocalSearch(map, options);
        //alert(arr[k]);
        local.search(arr[k]);
    function hello(){
        if(k>arr.length-1){
            window.clearTimeout(id);
        }
        //var local = new BMap.LocalSearch(map, options);
        //alert(arr[k]);
        local.search(arr[k]);
        k++;
    }
    window.setInterval(hello,10000);
</script>
