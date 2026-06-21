
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>改密码</title>
</head>

<body>
    <? 
echo $_POST['user'];
if($_POST['user']<>"" and $_POST['pass']<>""){
    include '../../opendb.php';
$update_sql=mysql_query("update mapUsers set mob = '".$_POST['user']."', pass='".$_POST['pass1']."' where mob='".$_POST['user']."' and pass='".$_POST['pass']."'",$link);
        
if(mysql_affected_rows()){
    ?>
    密码更改已成功，请返回<a href="index.php">主页</a>。
    <?
       exit;
         } else {
       ?>密码修改失败
    <?}}
    ?>   
 <p id="tt">请输入帐户名称和密码  </p>
<form id="form1" name="form1" method="post" action="1changPass.php">
  <p>
    <label for="user">请输入账号</label>
    <input type="text" name="user" id="user" />
  </p>
  <p>
    <label for="pass">请输入原密码</label>
    <input type="password" name="pass" id="pass" />
  </p>
  <p>
    <label for="pass1">请输入新密码</label>
    <input type="password" name="pass1" id="pass1" />
  </p>
      <p>
    <label for="pass2">请再输入新密码</label>
    <input type="password" name="pass2" id="pass2" />
  </p>
  <p>
    <input type="button" name="summit" id="summit" value="更改密码" onclick="changePass()"/>
  </p>
    
  
    <script>
        function changePass(){
            var pass1=document.getElementById("pass1").value;
            var pass2=document.getElementById("pass2").value;
            if (pass1!=pass2) {
            document.getElementById("tt").innerHTML="两次密码不同，请重新输入密码";
            }else {document.form1.submit();}
            }
    </script>
</form>
   
</body>
</html>

