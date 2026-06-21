import time

while True:
    current_time = time.strftime("%Y-%m-%d %H:%M:%S", time.localtime())
    print("Current time:", current_time)
    time.sleep(1)