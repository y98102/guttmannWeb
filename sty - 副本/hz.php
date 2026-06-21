<?php
@session_start();

include '../opendb.php';
// 检查 $_GET['pg'] 是否存在，如果不存在则赋予默认值
$pg = isset($_GET['pg']) ? $_GET['pg'] : 1;  // 默认值为 1

// 获取 number 参数（如果有的话）
$selectedNumber = isset($_GET['number']) ? $_GET['number'] : null;
$rg=50;       
?>
<html lang="zh">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>零售拟真营销员账单平台</title>  
     <link rel="stylesheet" href="css.css">  
</head>  
<body>  
    <header>  
        <h1>零售拟真营销员账单平台</h1>  
        <p class="email">账号：中国移动</p>  
    </header> 
    <nav>  
        <a href="./zd.php">明细账单</a>  
        <a href="./hz.php">汇总账单</a>      
		<a href="#"> 统计时间：</a>  <!-- 下拉选项框 -->  
      <select name="number" id="number" onchange="location.href='hz.php?number=' + this.value;">
            <?php
            // 查询月份
            $mon = $conn->query("SELECT DISTINCT 月份 FROM (SELECT SUBSTRING(开始日期时间, 1, 6) AS 月份 FROM sty月对账单) a ORDER BY 月份 DESC");
            $latestMonth = null;

            // 获取最新的月份
            if ($mon1 = mysqli_fetch_array($mon)) {
                $latestMonth = $mon1[0];
                // 如果没有传入number参数，使用最新月份
                $selectedNumber = $selectedNumber ? $selectedNumber : $latestMonth;
            }

            mysqli_data_seek($mon, 0); // 重置指针，重新遍历
            while ($mon1 = mysqli_fetch_array($mon)) {
            ?>
                <option value="<?php echo $mon1[0]; ?>" <?php if ($mon1[0] == $selectedNumber) echo 'selected'; ?>>
                    <?php echo $mon1[0]; ?>
                </option>
            <?php
            }
            ?>
        </select>
    </nav>  
    <main>  
       <br>
        <table>  
      			<tbody> 

                <tr>  
                    <th  style='width:5%'>序号</th>
                    <th style='width:5%'>实例型号</th>
                		<th style='width:5%'>月份</th>
                    <th style='width:5%'>单价(元）</th> 
                    <th style='width:5%'>数量</th>
                    <th style='width:5%'>总价(元）</th>  
                </tr>  
            </thead>  
           
						<?php
						$qysql="SELECT 实例型号,`单价(元)`,count(并发ID),sum(`单价(元)`) FROM sty月对账单 where 开始日期时间 like '".$selectedNumber."%' group by 实例型号,`单价(元)` 
						order by FIELD(实例型号, '定制版营销员实例', '高级版营销员实例', '标准版营销员实例')";
						$rs =$conn->query($qysql);
						$xh=1;            
						 while ($rs1 = mysqli_fetch_array($rs)) {   
						?>
						                <tr>  
						                    <td><?php echo $xh;?></td>
						                    <td><?php echo $rs1[0];?></td>  
						                    <td><?php echo $selectedNumber;?></td>  
						                    <td><?php echo $rs1[1];?></td> 
						                    <td><?php echo $rs1[2];?></td>
						                    <td><?php echo $rs1[3];?></td>
						
						                </tr>  
						<?php
						 // 获取总记录数
                    $totalResult = $conn->query("SELECT COUNT( `并发ID` ) , SUM( `单价(元)`) FROM sty月对账单 WHERE 开始日期时间 LIKE '".$selectedNumber."%'");
                    $row = mysqli_fetch_array($totalResult);
                    $totalRow = $row[0]; // 总记录数
										$sumMoney =  $row[1];
						$xh+=1;
						 }              
						?>
						<h3 style="display: inline;">共有 <?php echo $totalRow; ?> 条记录，合计金额 <?php echo $sumMoney; ?> 元。</h3><br>
						            </tbody>  
						        </table>  
						        <div class="button-group">  
						            <button class="button">导出数据</button>  
						            <button class="button">刷新数据</button>  
						        </div>  
						    </main>  
</body>  
</html>