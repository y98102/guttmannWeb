let selectedChip = null;
let totalBet = 0;
let betRecords = [];// 存储投注记录
let balance = 2000; // 初始余额

document.addEventListener('DOMContentLoaded', () => {
  updateTotalDisplay();
  updateBalanceDisplay();
});


function updateBalanceDisplay() {
  const balanceDisplay = document.querySelector('#brd1');
  if (balanceDisplay) {
    balanceDisplay.innerText = `当前余额：${balance} 元`;
  }
}

// 筹码点击事件，只负责选中，不改变 totalBet
document.querySelectorAll('.chip').forEach(chip => {
  chip.addEventListener('click', () => {
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('selected'));
    chip.classList.add('selected');
    selectedChip = chip.dataset.value;
  });
});

// 投注区域点击事件，下注时才增加 totalBet 和记录
document.querySelectorAll('.bet-area').forEach(area => {
  area.addEventListener('click', () => {
    if (!selectedChip) {
      alert('请先选择筹码');
      return;
    }
    const betAmount = parseInt(selectedChip);
    const betArea = area.innerText;
    betRecords.push(`${betArea}|${betAmount}`);
    totalBet += betAmount;
    selectedChip = null; // 重置选择
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('selected'));
    updateTotalDisplay();
  });
});

function updateTotalDisplay() {
  const display = document.getElementById('total-bet-display');
  const betSummary = betRecords.join('、');
  display.innerHTML = `当前投注：${totalBet}${betSummary ? `<br>投注内容：${betSummary}` : ''} 
    <button onclick="resetTotalBet()" style="margin-left: 10px;">清空投注</button>`;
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
  const value = Math.floor(Math.random() * 13) + 1;
  const suit = suits[Math.floor(Math.random() * suits.length)];
  return { suit, value };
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

function dealCards() {
  const resultDiv = document.getElementById('result');
  //document.getElementById("tld").innerHTML = resultDiv.innerHTML;
  let playerCards = [drawCard(), drawCard()];
  let bankerCards = [drawCard(), drawCard()];

  let playerTotal = getTotal(playerCards);
  let bankerTotal = getTotal(bankerCards);

  let playerDraw = false;
  let bankerDraw = false;

 //自然牌处理
  if (playerTotal >= 8 || bankerTotal >= 8) {
    const isBankerWin = bankerTotal > playerTotal;
    const isPlayerWin = playerTotal > bankerTotal;
    const isTie = playerTotal === bankerTotal;

    const isBankerPair = bankerCards[0].value === bankerCards[1].value;
    const isPlayerPair = playerCards[0].value === playerCards[1].value;

    const isLucky6 = bankerTotal === 6 && bankerCards.length >= 2 && bankerCards.length <= 3;

    const results = [];
    if (isBankerWin) results.push('庄');
    if (isPlayerWin) results.push('闲');
    if (isTie) results.push('和');
    if (isBankerPair) results.push('庄对');
    if (isPlayerPair) results.push('闲对');
    if (isLucky6) results.push('幸运6');

    resultDiv.innerHTML = `
      <div>自然牌，直接结束。</div>
      <div>闲家：${cardsToStr(playerCards)} 总点数: ${playerTotal}</div>
      <div>庄家：${cardsToStr(bankerCards)} 总点数: ${bankerTotal}</div>
      <div><strong>当局结果：</strong> ${results.join('、')}</div>
    `;
    renderCards('player-cards', playerCards);
    renderCards('banker-cards', bankerCards);
  
    let lucky6CardCount = isLucky6 ? bankerCards.length : 0;
    settleBets(results, lucky6CardCount);  // ✅ 添加结算
    resetTotalBet();                       // ✅ 添加清空
    return;
  
  }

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

  // 判断结果  
  const isBankerWin = bankerTotal > playerTotal;
  const isPlayerWin = playerTotal > bankerTotal;
  const isTie = playerTotal === bankerTotal;

  const isBankerPair = bankerCards[0].value === bankerCards[1].value;
  const isPlayerPair = playerCards[0].value === playerCards[1].value;

  const isLucky6 = bankerTotal === 6 && bankerCards.length >= 2 && bankerCards.length <= 3;

  const results = [];
  if (isBankerWin) results.push('庄');
  if (isPlayerWin) results.push('闲');
  if (isTie) results.push('和');
  if (isBankerPair) results.push('庄对');
  if (isPlayerPair) results.push('闲对');
  if (isLucky6) results.push('幸运6');

  resultDiv.innerHTML = `
    <div>发牌完成：</div>
    <div>闲家牌：${cardsToStr(playerCards)} (总点数: ${playerTotal}) ${playerDraw ? '→ 抽第三张牌' : '→ 停牌'}</div>
    <div>庄家牌：${cardsToStr(bankerCards)} (总点数: ${bankerTotal}) ${bankerDraw ? '→ 抽第三张牌' : '→ 停牌'}</div>
    <div><strong>当局结果：</strong> ${results.join('、')}</div>
  `;

  renderCards('player-cards', playerCards);
  renderCards('banker-cards', bankerCards);


  let lucky6CardCount = isLucky6 ? bankerCards.length : 0;
  settleBets(results, lucky6CardCount);
  resetTotalBet(); // 清空投注记录和显示

}

//---------赔率设置------------------------------
function settleBets(results, lucky6CardCount) {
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
      document.getElementById('tld').innerHTML = result+area;
      if (area === result) {
        matched = true;
        let payout = 0;
        switch (result) {
          case '庄':
            payout = betAmount * 1;
            break;
          case '闲':
            payout = betAmount * 1.2;
            break;
          case '庄对':
            payout = betAmount * 1.3;
            break;
          case '闲对':
            payout = betAmount * 1.4;
            break;
          case '和':
            payout = betAmount * 2;
            break;
        }
        winAmount += payout;
        resultText = `买【${area}】中！+ ¥${payout.toFixed(2)}`;
        break;
      }
    }

    // 特殊处理幸运6
    if (area === '幸运6' && results.includes('幸运6')) {
      const lucky6Ratio = lucky6CardCount === 2 ? 3 : 4;
      const payout = betAmount * lucky6Ratio;
      winAmount += payout;
      matched = true;
      resultText = `【幸运6】中！${lucky6CardCount} 张牌，+ ¥${payout.toFixed(2)}`;
    }

    if (!matched) {
      balance -= betAmount;
      resultText = `买【${area}】未中，-${betAmount}`;
    }
    
    detailLines.push(resultText);
  }

  balance += winAmount;
  updateBalanceDisplay();

  // 将结算明细追加到 #result 中
  const resultDiv = document.getElementById('brd');
let detailHtml = '';

if (totalBet === 0) {  // 这里判断应该用 totalBet 不是 betAmount，betAmount 是单条下注金额
  detailHtml = `<div><strong>${getCurrentTimeStr()}:</strong>没有下注,余额：¥${balance.toFixed(2)}</div>`;
} else {
  detailHtml = `
   <div>
    <strong>${getCurrentTimeStr()}:</strong>
    <span>
      ${detailLines.join('，')}，余额：¥${balance.toFixed(2)}
    </span>
  </div>
  `;
}

resultDiv.innerHTML += detailHtml;

  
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
