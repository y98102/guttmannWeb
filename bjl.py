import random
import csv

# 预设模拟局数
PRE_SIMULATION_ROUNDS = 100000

# 计算牌的点数（模10）
def calculate_points(cards):
    point = 0
    for card in cards:
        value, _ = card
        if value == 'A':
            point += 1
        elif isinstance(value, int):
            point += value
        else:  # J/Q/K
            point += 0
    return point % 10

def simulate_game_round():
    suits = ['♠', '♥', '♣', '♦']
    values = [2, 3, 4, 5, 6, 7, 8, 9, 10, 'J', 'Q', 'K', 'A']
    deck = [(value, suit) for suit in suits for value in values]
    random.shuffle(deck)

    banker_cards = [deck.pop(), deck.pop()]
    player_cards = [deck.pop(), deck.pop()]

    banker_point = calculate_points(banker_cards)
    player_point = calculate_points(player_cards)

    if player_point in [8, 9] or banker_point in [8, 9]:
        return banker_cards, player_cards, banker_point, player_point

    if player_point <= 5:
        player_new_card = deck.pop()
        player_cards.append(player_new_card)
        player_third_value = calculate_points([player_new_card])
        player_point = calculate_points(player_cards)
    else:
        player_third_value = None

    if banker_point <= 2:
        banker_cards.append(deck.pop())
    elif banker_point == 3 and player_third_value != 8:
        banker_cards.append(deck.pop())
    elif banker_point == 4 and player_third_value not in [1, 8, 9, 10]:
        banker_cards.append(deck.pop())
    elif banker_point == 5 and player_third_value not in [1, 2, 3, 8, 9, 10]:
        banker_cards.append(deck.pop())
    elif banker_point == 6 and player_third_value in [6, 7]:
        banker_cards.append(deck.pop())

    banker_point = calculate_points(banker_cards)
    player_point = calculate_points(player_cards)
    return banker_cards, player_cards, banker_point, player_point

def determine_winner(banker_point, player_point):
    if banker_point > player_point:
        return 'Banker'
    elif banker_point < player_point:
        return 'Player'
    else:
        return 'Tie'

def get_bet_amount_and_target(current_balance):
    while True:
        try:
            print("\n=== 下注 ===")
            user_input = input("请输入你下注的目标（B/P/T），或直接回车跳过下注：").strip().upper()
            if user_input == "":  # 用户直接按回车，跳过下注
                return 0, "N/A"

            target_mapping = {"B": "Banker", "P": "Player", "T": "Tie"}
            if user_input not in target_mapping:
                print("无效的投注目标，请输入 'B'、'P' 或 'T'。")
                continue
            target = target_mapping[user_input]

            bet_amount = int(input(f"当前余额为 {current_balance}，请输入下注金额："))
            if bet_amount > current_balance:
                print(f"余额不足（最大可下注：{current_balance}）。")
            elif bet_amount <= 0:
                print("无效的下注金额，请输入大于0的数字。")
            else:
                return bet_amount, target
        except ValueError:
            print("无效的下注金额格式，请输入整数。")

def save_game_results(all_games):
    with open("bjl.csv", "w", newline="") as file:
        writer = csv.writer(file, delimiter='|')
        writer.writerow(
            ["Game", "Banker Cards", "Player Cards", "Banker Points", "Player Points", "Winner", "Bet Target",
             "Bet Amount", "Balance Change", "Updated Balance"])
        for game in all_games:
            writer.writerow([game[key] for key in game])

player_bank = 1000
all_games = []

# 使用变量控制模拟局数
print(f"\n=== 模拟前 {PRE_SIMULATION_ROUNDS} 局 ===")
for i in range(PRE_SIMULATION_ROUNDS):
    banker_cards, player_cards, banker_points, player_points = simulate_game_round()
    winner = determine_winner(banker_points, player_points)
    print(f" {i + 1} | 庄({banker_points}) {banker_cards} | 闲({player_points}) {player_cards}| {winner}")

print(f"\n=== 第 {PRE_SIMULATION_ROUNDS + 1} 局开始，你可以下注了！ ===")
for game_number in range(PRE_SIMULATION_ROUNDS + 1, PRE_SIMULATION_ROUNDS + 21):
    bet_amount, bet_target = get_bet_amount_and_target(player_bank)
    banker_cards, player_cards, banker_points, player_points = simulate_game_round()
    winner = determine_winner(banker_points, player_points)

    if bet_amount > 0:  # 只有在下注时计算输赢
        balance_change = bet_amount if bet_target == winner else -bet_amount
        if winner == "Tie" and bet_target != "Tie":
            balance_change = 0  # 平局但未下注 Tie，返还本金
        player_bank += balance_change
    else:
        balance_change = 0  # 未下注，不影响余额

    print(f"\n=== 第 {game_number} 局 ===")
    print(f"庄: {banker_cards} → {banker_points} 点")
    print(f"闲: {player_cards} → {player_points} 点")
    print(f"赢家: {winner}")

    if bet_amount > 0:
        if bet_target == winner:
            print(f"✅ 你赢了 {bet_amount}！新余额：{player_bank}")
        else:
            print(f"❌ 你输了 {bet_amount}。新余额：{player_bank}")
    else:
        print("🔄 本局为自动模拟，未下注。")

    all_games.append({
        "Game": game_number,
        "Banker Cards": banker_cards,
        "Player Cards": player_cards,
        "Banker Points": banker_points,
        "Player Points": player_points,
        "Winner": winner,
        "Bet Target": bet_target,
        "Bet Amount": bet_amount,
        "Balance Change": balance_change,
        "Updated Balance": player_bank
    })

save_game_results(all_games)
print("\n=== 游戏结束，所有局结果已保存至 bjl.csv ===")
