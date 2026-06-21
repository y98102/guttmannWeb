
   <script type="text/javascript" src="../jqurey/jquery-2.1.1.min.js"></script>
<input type="text" id="inputgps" style="width:850px;border:1px solid #c5e2f2;overflow:visible;">
               <br> outputX<input type="text" id="outputgpsX" value="1313">
                <br> outputY<input type="text" id="outputgpsY" >
               <div id="callback1" align="center"> </div>
 <label><input type="radio" name="selectT"  id="500"  onclick="ajaxSend(500)"/>5:00</label> 

<script type="text/javascript">
    // document.getElementById('outputgpsY').value ="defadfadef"


function ajaxSend(time){
		 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
     
                $.ajax({ 
         url:"ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
          data:"time="+time,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                    //data: "{bsn:'" + bsn + "',jwd:'" + jwd + "'}", 
           
         success: function(data) 
          { //请求成功时执行操作 
                    
              // ch = new Array;
              //ch = data.split(",");
                            
            document.getElementById('outputgpsY').value =data;
              
          }
              
           });
            }   
</script>