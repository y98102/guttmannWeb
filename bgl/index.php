<?// 引入 auth.php 文件，进行认证检查
include('auth.php');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <title>百家乐投注与发牌演示</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- 扑克牌显示 -->

    <div class="card-display">
        <div class="card-group">
          <h3>闲家</h3>
          <div id="player-cards" class="card-row">
            <div class="card">
              <img src="./poker/JOKER-A.png" alt="JOKER-A"></img>
            </div>
          </div>
        </div>
        <div class="card-group">
          <h3>庄家</h3><br>
          <div id="banker-cards" class="card-row">
            <div class="card">
              <img src="./poker/JOKER-B.png" alt="JOKER-B"></img>
            </div>
          </div>
        </div>
    </div>
      
    
    <div class="result" id="result">点击筹码选择金额，再点击投注区域下注。</div>

    <div class="table">

        <div id="player-pair" class="bet-area">闲对</div>
        <div id="lucky6" class="bet-area">幸运6</div>
        <div id="banker-pair" class="bet-area">庄对</div>
        <div id="player" class="bet-area">闲</div>
        <div id="tie" class="bet-area">和</div>
        <div id="banker" class="bet-area">庄</div>
       
    </div>
    <div id="total-bet-display" style="color: white; font-size: 1.5vw; margin-bottom: 10px;">
        当前投注：0
       
        
      </div>
      
    <div class="chip-container">

        
        <div class="chip" data-value="10" style="background-color: #ff6666;">10</div>
        <div class="chip" data-value="100" style="background-color: #ffcc00;">100</div>
        <div class="chip" data-value="500" style="background-color: #66ff66;">500</div>
        <div class="chip" data-value="1000" style="background-color: #66ccff;">1000</div>
        <div class="chip" data-value="5000" style="background-color: #cc99ff;">5000</div>
        
        <button class="btn" onclick="dealCards()">开始发牌</button>
        <button class="btn" onclick="resetTotalBet()">清空投注</button>
        <button class="btn" onclick="skipRounds(10)">跳过10铺</button>
      </div>
      

  

    <div class="border-box tld" id="tld">
      <table id="grid_result">
      </table>
    </div>

    <div class="border-box trd" id="trd">trd</div>
    <div class="border-box bld" id="bld">bld</div>
    <div class="border-box brd" id="brd">brd
    <div class="brds" id="brd1">brd1</div>

    </div>

  <script src="script.js"></script>
</body>
</html>
