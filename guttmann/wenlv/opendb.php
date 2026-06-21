<?php
$ladyData="";
$manData="";
// 创建连接
$conn = new mysqli("localhost", "root", "Yy139231", "gf");


/*---------------------------------------------每日数据---------------------------*/
$rizhi="select * from rizhi order by dat desc";
$rs_rz=mysqli_query($conn,$rizhi);

/*---------------------------------------------来源地---------------------------*/
$lyd="select * from (select source, sum(per) as per from lydcnt group by source)a order by per desc";
$rs_lyd=mysqli_query($conn,$lyd);


//-------------------------------------------------年龄性别
 $gdr="SELECT age,gdr,sum(per) FROM `imagecnt` group by age,gdr";

   $gdrsql = mysqli_query($conn,$gdr);

//-------------------------------------------------性格比例
 $xg="SELECT xg, color1, color2, sum(per) FROM `xgcnt` group by xg, color1, color2 ";
   $xg1 = mysqli_query($conn,$xg);
   
//-------------------------------------------------头像
 $hdi="select * from (SELECT hdimg, sum(per) as per FROM `hdimgcnt` group by hdimg)a order by per desc";
   $hdi1 = mysqli_query($conn,$hdi);

//-------------------------------------------------刷卡
 $sk="SELECT sk, sum(per) FROM `skcnt` group by sk";
   $sk1 = mysqli_query($conn,$sk);	
   
//-------------------------------------------------身份
 $sf="SELECT sf, sum(per) FROM `sfcnt` group by sf";
   $sf1 = mysqli_query($conn,$sf);	   
?>