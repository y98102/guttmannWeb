<?@session_start();
if( $_SESSION['man']<>""){?>
        <script>window.location = 'index.php'</script>;

       <?exit;}?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>登录系统</title>
</head>

<body>
<?
if($_POST['user']=="" or $_POST['pass']==""){

?>



  
    
 请输入帐户名称和密码
<form id="form1" name="form1" method="post" action="1auth.php">
  <p>
    <label for="user">请输入账号</label>
    <input type="text" name="user" id="user" />
  </p>
  <p>
    <label for="pass">请输入密码</label>
    <input type="password" name="pass" id="pass" />
  </p>
  <p>
    <input type="submit" name="summit" id="summit" value="登录系统" /> <a href="1changPass.php">更改密码</a>
      
  </p>
    
</form>
   
</body>
</html>
<?
}else{
 include '../../opendb.php';

$rs=mysql_query("select * from mapUsers where mob='".$_POST['user']."' and pass='".$_POST['pass']."'",$link);
$rows=mysql_fetch_row($rs);
    if($rows[1]<>""){
         
         $_SESSION['man']=$rows[1];
?>
        <script>window.location = 'index.php'</script>;
<?}else{?>密码错误，请<a href='index.php'>返回</a>，谢谢<?;}
}?>
