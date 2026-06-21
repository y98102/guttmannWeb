<!DOCTYPE html>
<!--百度相关类参考见：http://lbsyun.baidu.com/cms/jsapi/reference/jsapi_reference.html-->
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>数据接口</title>
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <script src="http://fc.0372.cn/js/jquery-1.9.1.js" type="text/javascript"></script>
</head>
<body>
    <div style="width: 520px; height: 340px; border: 1px solid gray" id="container">
    </div>
    <div id="d">
    </div>
    <div id="results" style="font-size: 13px; margin-top: 10px;">
    </div>
    
</body>
</html>
<script type="text/javascript">
    var map = new BMap.Map("container");
    var options = {
        onSearchComplete: function (results) {
            // 判断状态是否正确



            if (local.getStatus() == BMAP_STATUS_SUCCESS) {
                for (var i = 0; i < results.getNumPages(); i++) {
                   
                    var s = [];
                    var n = results.getCurrentNumPois();
                    for (var i = 0; i < n; i++) {
                        var title = results.getPoi(i).title;
                        var address = results.getPoi(i).address;
                        var phoneNumber = results.getPoi(i).phoneNumber;
                        var x = results.getPoi(i).point.lat;
                        var y = results.getPoi(i).point.lng;
                        
                          ajaxSend(title,address,phoneNumber,x,y)
                        $.post("GetGardenFromMap.ashx", { "title": title, "address": address,  "x": x, "y": y }, function (data,status) {
                            if (status == "success") {
                             //ajaxSend("1","1","1","1","1")
                            }
                            else {
                                alert("error");
                            }

                        });
                              
                    }
                  // alert("第"+results.getPageIndex() + "页，总页数" + results.getNumPages() + "页" );
                     document.getElementById("results").innerHTML = "总记录数："+results.getNumPois()+"个,总页数" + results.getNumPages() + "页";
                }
            }
        },
        renderOptions: {
            map: map,
            panel: "d"

        }

    };
    var local = new BMap.LocalSearch("佛山", options);
    local.setPageCapacity(100);
    local.search("桂城+酒店");
    
     function ajaxSend(name,addr,phoneNumber,lat,lng){
		 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
     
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