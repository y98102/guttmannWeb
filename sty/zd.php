<?php
@session_start();
include '../opendb.php';

// 获取当前页码，默认为第一页
$pg = isset($_GET['pg']) && is_numeric($_GET['pg']) ? (int)$_GET['pg'] : 1;

// 每页显示的记录数
$rg = 100;

// 计算起始记录
$start = ($pg - 1) * $rg;

// 获取选定月份参数
$selectedNumber = isset($_GET['number']) ? $_GET['number'] : null;

?>

<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>拟真营销员账单</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <header>  
        <h1>拟真营销员账单平台</h1>  
        <p class="email">账号：中国移动</p>  
    </header> 
    <nav>  
        <a href="./zd.php">明细账单</a>  
        <a href="./hz.php">汇总账单</a>      
        <a href="#">统计时间：</a>  
        <select name="number" id="number" onchange="location.href='zd.php?number=' + this.value;">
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
        <table>  
             <tbody>
                <tr >  
                    <th style='width:5%'>序号</th>  
                    <th style='width:20%'>并发ID</th>  
                    <th style='width:10%'> 月份</th>
                    <th style='width:20%'>开始日期时间</th>  
                    <th style='width:20%'>结束日期时间</th>  
                    <th style='width:10%'>时长(秒)</th>  
                    <th style='width:20%'>实例型号</th>  
                    <th style='width:5%'>单价(元）</th>  
                </tr>  

            <?php
            // 查询当前页数据
            $rs = $conn->query("SELECT * FROM sty月对账单 WHERE 开始日期时间 LIKE '".$selectedNumber."%' ORDER BY 开始日期时间 LIMIT $start, $rg");
            $i = $start + 1;
            $sumMoney = 0;

            while ($rs1 = mysqli_fetch_array($rs)) {
            ?>
                <tr>  
                    <td><?php echo $i; ?></td>
                    <td><?php echo $rs1[0]; ?></td> 
                    <td><?php echo $selectedNumber; ?></td> 
                    <td><?php echo $rs1[1]; ?></td> 
                    <td><?php echo $rs1[2]; ?></td>
                    <td><?php echo $rs1[3]; ?></td>
                    <td><?php echo $rs1[4]; ?></td>
                    <td><?php echo $rs1[5]; ?></td>
                </tr>  
            <?php
                $i++;
                
            }
            ?>
           <div class="summary-pagination">
               
               
               
                <label for="pagination" style="margin-left: 20px;">跳转到页码：</label>
                <select name="pagination" id="pagination" onchange="location.href='zd.php?number=<?php echo $selectedNumber; ?>&pg=' + this.value;">
                    <?php
                    // 获取总记录数
                    $totalResult = $conn->query("SELECT COUNT( `并发ID` ) , SUM( `单价(元)`) FROM sty月对账单 WHERE 开始日期时间 LIKE '".$selectedNumber."%'");
                    $row = mysqli_fetch_array($totalResult);
                    $totalRow = $row[0]; // 总记录数
										$sumMoney =  $row[1];
                    // 计算总页数
                    $totalPages = ceil($totalRow / $rg);
					 
                    // 输出分页选项
                    for ($p = 1; $p <= $totalPages; $p++) {
                        $selected = ($p == $pg) ? 'selected' : '';
                        echo "<option value='$p' $selected>第 $p 页</option>";
                    }
                    ?>
                </select>
                <h3 style="display: inline;">, 共有 <?php echo $totalRow; ?> 条记录，合计金额 <?php echo $sumMoney; ?> 元。</h3>
            </div>

            </tbody> 
        </table>  
      

        <div class="button-group">  
            <button class="button">导出数据</button>  
            <button class="button">刷新数据</button>  
        </div>  
    </main>
</body>  
</html>
