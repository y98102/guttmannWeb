<?php 
include('auth.php');
include("sqls.php");
echo $_SESSION['instance']; 
    updateTimes($pdo, $_SESSION['instance'], 1);

?>