let selectedChip = 0;
let betAmount = 0;
let totalBet = 0;
let betRecords = [];// 存储投注记录
let balance = 2000; // 初始余额
let shoe = [];         // 当前靴牌
let cutCardIndex = 0;  // Cut 牌所在位置
let winner="";
let gridX = 0, gridY = 0;
let lastResult = null;
const maxRows = 20;// 初始化标记数组（可选，防止越界）
const maxCols = 20;
let gridMarks = Array.from({ length: maxCols }, () => Array(maxRows).fill(null));


document.addEventListener('DOMContentLoaded', () => {
  updateTotalDisplay();
  updateBalanceDisplay();
  initializeShoe();
  updateShoeDisplay();
  initGrid();
});

function initGrid() {
  const table = document.getElementById('grid_result');
  for (let row = 0; row < 20; row++) {
    const tr = document.createElement('tr');
    for (let col = 0; col < 20; col++) {
      const td = document.createElement('td');
      td.style.width = '10px';
      td.style.height = '10px';
      td.style.border = '1px solid #ccc';
      td.dataset.index = `${row}-${col}`; // 可选，标记坐标
      tr.appendChild(td);
    }
    table.appendChild(tr);
  }
}

// -------------------------“一靴有8副牌”------------------------
function initializeShoe(decks=8) { 
  shoe = [];
  for (let i = 0; i < decks; i++) {
    for (let suit of suits) {
      for (let value = 1; value <= 13; value++) {
        shoe.push({ suit, value });
      }
    }
  }

  // 洗牌
  shuffleArray(shoe);

  // 设置 cut 牌位置（倒数 52 张到 60 张之间）
  cutCardIndex = shoe.length - (Math.floor(Math.random() * 9) + 52);

  console.log(`Cut 卡位于索引：${cutCardIndex}/${shoe.length}`);
}
//辅助洗牌函数
function shuffleArray(array) {
  for (let i = array.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [array[i], array[j]] = [array[j], array[i]];
  }
}

function updateBalanceDisplay() {
  const balanceDisplay = document.querySelector('#brd1');
  if (balanceDisplay) {
    balanceDisplay.innerText = `当前余额：${balance} 元`;
  }
}

// 筹码点击事件：选中筹码并累加投注金额
document.querySelectorAll('.chip').forEach(chip => {
  chip.addEventListener('click', () => {
    // 清除所有筹码的选中状态
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('selected'));    
    // 当前点击的筹码加上 selected 样式
    chip.classList.add('selected');    
    // 获取筹码数值（字符串转数字）
    const chipValue = parseInt(chip.dataset.value);
    selectedChip = chipValue;
    // 累加到总投注
    betAmount += chipValue;
    // 更新总投注显示
    document.getElementById('total-bet-display').textContent = `新增投注：${betAmount}` ;
  });
});

// 投注区域点击事件，下注时才增加 totalBet 和记录
document.querySelectorAll('.bet-area').forEach(area => {
  area.addEventListener('click', () => {
    if (betAmount === 0) {
      //alert('请先选择筹码');
      document.getElementById('total-bet-display').innerHTML = `请先选择筹码`;
      return;
    }
    const betArea = area.querySelector('.jx')?.innerText;
    betRecords.push(`${betArea}|${betAmount}`);
    totalBet += betAmount;
    selectedChip = null; // 重置选择
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('selected'));
    betAmount = 0;
    updateTotalDisplay();
  });
});


// 更新总投注显示
function updateTotalDisplay() {
  const display = document.getElementById('total-bet-display');
  const betSummary = betRecords.join('、');
  display.innerHTML = `当前投注：${totalBet}${betSummary ? `<br>${betSummary}` : ''}`;
  updateBalanceDisplay();
}

function resetTotalBet() {
  totalBet = 0;
  betRecords = [];
  selectedChip = null;
  document.querySelectorAll('.chip').forEach(c => c.classList.remove('selected'));
  updateTotalDisplay();
}

const suits = ['Spade', 'Heart', 'Club', 'Diamond'];

function drawCard() {
  if (shoe.length === 0) {
    //alert('牌已用尽，请重新洗牌！');
    return null;
  }

  if (shoe.length <= cutCardIndex) {
    //alert('到达 Cut 卡位置，本靴牌结束，将重新洗牌');
    initializeShoe(); // 自动洗牌
    return drawCard(); // 抽第一张新牌
  }

  return shoe.pop();
}

function updateShoeDisplay() {
  const div = document.getElementById('bld');
  if (div) {
    div.innerText = `靴牌剩余：${shoe.length}`;
  }
}


function cardValue(card) {
  return card.value >= 10 ? 0 : card.value;
}

function getTotal(cards) {
  const sum = cards.reduce((acc, card) => acc + cardValue(card), 0);
  return sum % 10;
}

function cardsToStr(cards) {
  return cards.map(c => {
    if (c.value === 1) return 'A';
    if (c.value === 11) return 'J';
    if (c.value === 12) return 'Q';
    if (c.value === 13) return 'K';
    return c.value.toString();
  }).join(', ');
}

function renderCards(containerId, cards) {
  const container = document.getElementById(containerId);
  container.innerHTML = '';
  cards.forEach(card => {
    const cardDiv = document.createElement('div');
    cardDiv.className = 'card';

    let valueStr = '';
    if (card.value === 1) valueStr = 'A';
    else if (card.value === 11) valueStr = 'J';
    else if (card.value === 12) valueStr = 'Q';
    else if (card.value === 13) valueStr = 'K';
    else valueStr = card.value.toString();

    const img = document.createElement('img');
    img.src = `poker/${card.suit}${valueStr}.png`;
    img.alt = `${card.suit} ${valueStr}`;

    cardDiv.appendChild(img);
    container.appendChild(cardDiv);
  });
}

function skipRounds(tms) {
  for (let i = 0; i < tms; i++) {
    dealCards(); // 直接执行 10 次
  }
}

function dealCards() {
  const resultDiv = document.getElementById('result');
  
  let playerCards = [drawCard(), drawCard()];
  let bankerCards = [drawCard(), drawCard()];

  let playerDraw = false;
  let bankerDraw = false;

  let playerTotal = getTotal(playerCards);
  let bankerTotal = getTotal(bankerCards);

  // 判断是否为自然牌
  const isNatural = playerTotal >= 8 || bankerTotal >= 8;

  // 若非自然牌，处理补牌
  if (!isNatural) {
    if (playerTotal <= 5) {
      playerDraw = true;
      playerCards.push(drawCard());
      playerTotal = getTotal(playerCards);
    }

    if (bankerTotal <= 5 || (bankerTotal === 6 && playerDraw)) {
      bankerDraw = true;
      bankerCards.push(drawCard());
      bankerTotal = getTotal(bankerCards);
    }
  }

  // 胜负判断
  let winner = '';
  if (bankerTotal > playerTotal) winner = '庄';
  else if (playerTotal > bankerTotal) winner = '闲';
  else winner = '和';

  // 其他附加结果
  const isBankerPair = bankerCards[0].value === bankerCards[1].value;
  const isPlayerPair = playerCards[0].value === playerCards[1].value;
  const isLucky6 = winner === '庄' && bankerTotal === 6 && bankerCards.length >= 2 && bankerCards.length <= 3;


  const results = [winner];
  if (isBankerPair) results.push('庄对');
  if (isPlayerPair) results.push('闲对');
  if (isLucky6) results.push('幸运6');

  // 输出结果
  resultDiv.innerHTML = isNatural
    ? 
    /*`
      <div>自然牌，直接结束。</div>
      <div>闲家：${cardsToStr(playerCards)} 总点数: ${playerTotal}</div>
      <div>庄家：${cardsToStr(bankerCards)} 总点数: ${bankerTotal}</div>
      <div><strong>当局结果：</strong> ${results.join('、')}</div>
    `*/
    `
    <div style="text-align:center">自然牌<br>庄家${bankerTotal}点，闲家: ${playerTotal}点<br><strong>当局结果：</strong> ${results.join('、')}</div>
    `
    : 
     /*`
     <div>发牌完成：</div>
      <div>闲家牌：${cardsToStr(playerCards)} (总点数: ${playerTotal}) ${playerDraw ? '→ 抽第三张牌' : '→ 停牌'}</div>
      <div>庄家牌：${cardsToStr(bankerCards)} (总点数: ${bankerTotal}) ${bankerDraw ? '→ 抽第三张牌' : '→ 停牌'}</div>
      <div><strong>当局结果：</strong> ${results.join('、')}</div>
    `;*/
    `
    <div style="text-align:center">庄${bankerTotal}点，闲${playerTotal}点<br>
    <strong>当局结果：</strong> ${results.join('、')}</div>
    `
  // 渲染牌面
  renderCards('player-cards', playerCards);
  renderCards('banker-cards', bankerCards);

  // 结算、重置
  settleBets(results, isLucky6 ? bankerCards.length : 0,bankerTotal);
  resetTotalBet();
  updateShoeDisplay();
  markResult(winner);
}
//----------显示开牌历史----------------------
function showdiv(thediv){
    const el = document.getElementById(thediv);
    if (el.style.display === 'block') {
      el.style.display = 'none';
    } else {
      el.style.display = 'block';
    }
}

//---------赔率设置------------------------------
function settleBets(results, lucky6CardCount,bankerTotal) {
  let winAmount = 0;
  const detailLines = [];
  
  for (let record of betRecords) {
    const [area, amountStr] = record.split('|');
    const betAmount = parseInt(amountStr.trim());
    
    if (betAmount > balance) {
      alert(`余额不足，无法结算【${area}】`);
      continue;
    }


    let matched = false;
    let resultText = '';

    for (let result of results) {
      
      if (area === result) {
        matched = true;
        let payout = 0;
        switch (result) {
          case '庄':
            if (bankerTotal === 6) {
              payout = betAmount * 0.5;
              resultText = `庄6点赢，+ ${payout.toFixed(2)}`;
            } else {
              payout = betAmount * 1;
              resultText = `庄赢，+ ${payout.toFixed(2)}`;
            }
            winner = '庄';
            break;
          case '闲':
            payout = betAmount;
            winner = '闲';
            break;
          case '庄对':
            payout = betAmount * 11;
            break;
          case '闲对':
            payout = betAmount * 11;
            break;
          case '和':
            payout = betAmount * 8;
            winner = '和';
            break;
        }
        winAmount += payout;
        resultText = `${area} + ${payout.toFixed(2)}；`;
        break;
      }
    }

    // 特殊处理幸运6
    if (area === '幸运6' && results.includes('幸运6')) {
      const lucky6Ratio = lucky6CardCount === 2 ? 12 : 20;
      const payout = betAmount * lucky6Ratio;
      winAmount += payout;
      matched = true;
      resultText = `【幸运6】,${lucky6CardCount} 张牌，+ ${payout.toFixed(2)}；`;
    }

    if (!matched) {
      balance -= betAmount;
      resultText = `${area}-${betAmount}；`;
    }
    
    detailLines.push(resultText);
  }

  balance += winAmount;
  updateBalanceDisplay();

  // 将结算明细追加到 #result 中
  const resultDiv = document.getElementById('brd');
  let detailHtml = '';

  if (totalBet === 0) {  // 这里判断应该用 totalBet 不是 betAmount，betAmount 是单条下注金额
    detailHtml = `<div><strong>${getCurrentTimeStr()}:</strong>没有下注,余额：${balance.toFixed(2)}</div>`;
  } else {
    detailHtml = `
    <div>
      <strong>${getCurrentTimeStr()}:</strong>
      <span>
        ${detailLines.join('，')}，余额：${balance.toFixed(2)}
      </span>
    </div>
    `;
  }

  resultDiv.innerHTML += detailHtml; 
  resultDiv.scrollTop = resultDiv.scrollHeight; 
}

function getCurrentTimeStr() {
  const now = new Date();
  const YYYY = now.getFullYear();
  const MM = String(now.getMonth() + 1).padStart(2, '0');
  const DD = String(now.getDate()).padStart(2, '0');
  const HH = String(now.getHours()).padStart(2, '0');
  const mm = String(now.getMinutes()).padStart(2, '0');
  const ss = String(now.getSeconds()).padStart(2, '0');
  return `${YYYY}${MM}${DD}${HH}${mm}${ss}`;
}



function markResult(result) {
  const colorMap = {
    '庄': 'red',
    '闲': 'blue',
    '和': 'green'
  };
  const color = colorMap[result];
  if (!color) return;

  console.log(result, lastResult);

  // 处理 gridX 和 gridY 的坐标逻辑
  if (result === lastResult) {
    if (gridY + 1 < maxRows && !gridMarks[gridX][gridY + 1]) {
      gridY++;
    } else {
      gridX++;
      gridY = 0;
    }
  } else {
    if (lastResult===null) {
      gridX = 0;
    }else{
      gridX++;    
    }
    gridY = 0;
  }

  // 超过最大列数时，左移所有列，保持 gridX 在最大列数范围内
  const maxVisibleCols = 20;
  if (gridX >= maxVisibleCols) {
    shiftGridLeft();       // 👈 左移数据和表格
    gridX = maxVisibleCols - 1;
  }

  // 边界保护
  if (gridX >= maxCols || gridY >= maxRows) return;

  // 记录数据
  gridMarks[gridX][gridY] = result;
  lastResult = result;

  // 画圆点
  const table = document.getElementById('grid_result');
  const cell = table.rows[gridY].cells[gridX];
  const dot = document.createElement('div');
  dot.style.width = '80%';
  dot.style.height = '80%';
  dot.style.margin = '10%';
  dot.style.borderRadius = '50%';
  dot.style.backgroundColor = color;
  dot.style.border = '2px solid white';
  cell.appendChild(dot);
}

function shiftGridLeft() {
  // 移除 gridMarks 的第一列
  for (let row = 0; row < maxRows; row++) {
    for (let col = 0; col < maxCols - 1; col++) {
      gridMarks[col][row] = gridMarks[col + 1][row];
    }
    gridMarks[maxCols - 1][row] = null;  // 清空最后一列
  }

  // 从表格中移除第一列，添加一个新空列到最后
  const table = document.getElementById('grid_result');
  for (let row = 0; row < table.rows.length; row++) {
    table.rows[row].deleteCell(0);
    const newCell = table.rows[row].insertCell(-1);
  }
}


