<?php
session_start();
if (empty($_SESSION['id'])) {
  header("Location: auth.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
  exit; 
}
$pdo = new PDO("mysql:host=localhost;dbname=bgl;charset=utf8mb4", "root", "Yy139231");
$sql = "SELECT balance FROM bglbets WHERE usr_id = '".$_SESSION['id']."' ORDER BY game_id DESC LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$data = $stmt->fetch(PDO::FETCH_NUM);  // 返回索引数组而不是关联数组
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <title>百家乐</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styleM.css">
</head>
<body>
<input type="hidden" id="balance" value="<?php echo $data[0];?>">
<input type="hidden" id="usr_id" value="<?php echo $_SESSION['id'];?>">
<input type="hidden" id="img" value="<?php echo $_SESSION['img'];?>">
<input type="hidden" id="auth" value="<?php echo $_SESSION['auth'];?>">

<div class="border-box" id="trd">
  <table id="trd-table" style="width: 100%; border-collapse: collapse; font-size: 14px; color: black;">
        <thead>
          <tr>
            <th>game_id</th><th>结果</th><th>注额</th><th>买入</th><th>收支</th><th>余额</th>
          </tr>
        </thead>
        <tbody id="trd-body"></tbody>
   </table>
</div>

<div class="border-box" id="tld">
      <table id="grid_result">
      </table>
    </div>
<div id="bld">

</div>


  <div id="wrapper">

    <!-- 扑克牌显示 -->
    <div class="card-display">
      <div class="card-group">
        <h3>闲家</h3>
        <div id="player-cards" class="card-row">
          <div class="card">
            <img src="./poker/JOKER-A.png" alt="JOKER-A" />
          </div>
        </div>
      </div>
      <div class="card-group">
        <h3>庄家</h3>
        <div id="banker-cards" class="card-row">
          <div class="card">
            <img src="./poker/JOKER-B.png" alt="JOKER-B" />
          </div>
        </div>
      </div>
    </div>

    <!-- 结果提示 -->
    <div class="result" id="result">点击筹码选择金额，<br>再点击投注区域下注。</div>
    <div class="result" id="total-bet-display"></div>
    <!-- 当前投注 -->
    <div id="brd"></div>

    <!-- 投注区域 -->
    <div class="table">
      <div class="bet-area"><div class="jx" id="player-pair">闲对</div>1陪11</div>
      <div class="bet-area"><div class="jx" id="lucky6" >幸运6</div>两牌1陪12、三牌1陪20</div>
      <div class="bet-area"><div class="jx" id="banker-pair">庄对</div>1陪11</div>
      <div class="bet-area"><div class="jx" id="player">闲</div>1陪1</div>
      <div class="bet-area"><div class="jx" id="tie">和</div>1陪8</div>
      <div class="bet-area"><div class="jx" id="banker">庄</div>1陪1、庄6点1赔0.5</div>
    </div>



    <!-- 筹码与按钮 -->
    <div class="chip-container">
      <div class="chip-row">
        <div class="chip" data-value="10" style="background-color: #ff6666;">10</div>
        <div class="chip" data-value="100" style="background-color: #ffcc00;">100</div>
        <div class="chip" data-value="500" style="background-color: #66ff66;">500</div>
        <div class="chip" data-value="1000" style="background-color: #66ccff;">1000</div>
        <div class="chip" data-value="5000" style="background-color: #cc99ff;">5000</div>
      </div>
      <br>
      <div class="button-row">       
        <button class="btn" onclick="resetTotalBet()">清空投注</button>
        <button class="btn" onclick="skipRounds(10)">跳过10铺</button>
        <button class="btn" onclick="dealCards()">开始发牌</button><br>

      </div>
      <div class="button-row">
      <button class="btn" onclick="showtld()">开牌记录</button>
      <button class="btn" onclick="showtrd()">投注历史</button>
      <button class="btn" onclick="insertbgl('out','','')">退出登录</button>
      </div>
    </div>

  </div>
  <script src="scriptsM.js"></script>
</body>

</html>
