from modules import check
check.dependency()
check.check_started()
from colorama import Back,Fore,Style
from modules import banner,control
check.check_update()


PORT = 2525 

while True:
    banner.banner()
    control.run_php_server(PORT)
    try:
        input(" " + Fore.WHITE + Back.RED + " [Press ENTER or CTRL+C to stop Click Breaker server] " + Style.RESET_ALL)

        control.kill_php_proc()
        exit()
    
    except:
        control.kill_php_proc()
        exit()