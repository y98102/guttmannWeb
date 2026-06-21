<?@session_start();

/**-----------------------------------sample.php----------------------------------------------------------


由于微信jssdk文档经常升级变动，不保证本实例能正常运行，只供参考。


必须是在微信内页打开才有用，也可以用火狐页面二维码功能，然后在微信扫一扫打开。

请开启PHP的扩展
extension=php_curl.dll
extension=php_openssl.dll


yourAppID  填写你自己的
yourAppSecret   填写你自己的
**/
//设置报错级别，忽略警告，设置字符
error_reporting(E_ALL || ~E_NOTICE);
header("Content-type:text/html; charset=utf-8");
require_once "../jssdk.php";
$jssdk = new JSSDK("wxf44335611c51b173", "e8ff8850bc866039eaa00b33a0f7d7c8");
$signPackage = $jssdk->GetSignPackage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!--因为在手机中，所以添加viewport-->
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <title>上传靓照抢流量</title>
    <link href="../css/activity-style.css" rel="stylesheet" type="text/css"> 

    </head>
<body>   
 <img src="http://guttmann-pic.stor.sinaapp.com/201603%2Frunaway.jpg" width=100% >
    <h3>您好，<?=$_SESSION['nickname'];?></h3><center>
    <button id="weixin" class="pxbtn" style="width:80%">打开图片</button>
<button id="upload" class="pxbtn" style="width:80%">上传图片</button>
  
        <button id="seephoto" class="pxbtn" style="width:80%"  onclick="javascript:window.location.href='1showmyphoto.php'" >查看我的图片</button>
    </center>
<script src="http://res.wx.qq.com/open/js/jweixin-1.0.0.js"></script>
<script src="http://libs.baidu.com/jquery/1.9.1/jquery.min.js"></script>
<script>
$(document).ready(function(){

  wx.config({
    debug: false, //调试阶段建议开启
    appId: '<?php echo $signPackage["appId"];?>',
    timestamp: <?php echo $signPackage["timestamp"];?>,
    nonceStr: '<?php echo $signPackage["nonceStr"];?>',
    signature: '<?php echo $signPackage["signature"];?>',
    jsApiList: [
           /*
            * 所有要调用的 API 都要加到这个列表中
            * 这里以图像接口为例
            */
          "chooseImage",
          "previewImage",
          "uploadImage",
          "downloadImage",
          'checkJsApi',
        'openLocation',
        'getLocation',
    ]
  });
    
    //----------------------------------------
    wx.checkJsApi({
    jsApiList: [
        'getLocation'
    ],
    success: function (res) {
        // alert(JSON.stringify(res));
        // alert(JSON.stringify(res.checkResult.getLocation));
        if (res.checkResult.getLocation == false) {
            alert('你的微信版本太低，不支持微信JS接口，请升级到最新的微信版本！');
            return;
        }
    }
});
    
    
   //----------------------------------------
    
    wx.getLocation({
    success: function (res) {
        var latitude = res.latitude; // 纬度，浮点数，范围为90 ~ -90
        var longitude = res.longitude; // 经度，浮点数，范围为180 ~ -180。
        var speed = res.speed; // 速度，以米/每秒计
        var accuracy = res.accuracy; // 位置精度
    },
    cancel: function (res) {
        alert('用户拒绝授权获取地理位置');
    }
});
    
//--------------------------------------------------------------------打开图片---------------------------------------------------------   
  var btn = document.getElementById('weixin');
  //定义images用来保存选择的本地图片ID，和上传后的服务器图片ID
  var images = {
      localId: [],
      serverId: []
  };
  wx.ready(function () {
    // 在这里调用 API
    btn.onclick = function(){
        wx.chooseImage ({
            success : function(res){
                images.localId = res.localIds;  //保存到images
                //alert(images.localId.length);
                for (i = 0; i<images.localId.length; i++){
                    //var tbwh = $(document.body).width()*30% 
                document.getElementById('img'+i).style.width="100%";
               
                document.getElementById('img'+i).src=images.localId[i];
                // 返回选定照片的本地ID列表，localId可以作为img标签的src属性显示图片
              }
            }
        });
    }
    
//--------------------------------------------------------------------上传图片---------------------------------------------------------
    document.getElementById('upload').onclick = function(){
    
   
        var i = 0, len = images.localId.length;
  
        function wxUpload(){
            wx.uploadImage({
                localId: images.localId[i], // 需要上传的图片的本地ID，由chooseImage接口获得
                isShowProgressTips: 1, // 默认为1，显示进度提示
                success: function (res) {
                    i++;
                    //将上传成功后的serverId保存到serverid
                    images.serverId.push(res.serverId);
                    
                    
                    //(serverId 即 media_id,公众号此后可根据该media_id来获取多媒体)将上传的图片通过AJAX远程提交给php下载到本地服务器
                    $.get("upload.php", { media_id: res.serverId, time: "2pm"},
                    function(data){
                       document.getElementById("jindu").innerHTML="已完成第"+i+"幅图片上传";
                                         
                    });                 

                    if(i < len){
                        wxUpload();
                    }
                    
                   
                    
                }
            });
        }


                    

        wxUpload();
        
    }
    
    
    /*
    document.getElementById('getServices').onclick = function(){

        //alert(images.serverId);
         
         
         //images.serverId   不能直接通过src读取,images.localId才可以直接赋值给img src
         var a=document.getElementById ("a");
        a.innerHTML = "images.serverId:"+images.serverId+"<br>localId:"+images.localId;
        
    }*/
  });

});
</script>

<div id="jindu"></div>

<BR />
预览本地图片
    <center>
<table width="100%"><tr>
<td width="300px" height="300px"><img src="" id="img0" ></td>
<td width="300px" height="300px"><img src="" id="img1" ></td>
<td width="300px" height="300px"><img src="" id="img2" ></td></tr><tr>
<td width="300px" height="300px"><img src="" id="img3" ></td>
<td width="300px" height="300px"><img src="" id="img4" ></td>
<td width="300px" height="300px"><img src="" id="img5" ></td></tr><tr>
<td width="300px" height="300px"><img src="" id="img6" ></td>
<td width="300px" height="300px"><img src="" id="img7" ></td>
<td width="300px" height="300px"><img src="" id="img8" ></td></tr></table>
    </center>
</body>
</html>