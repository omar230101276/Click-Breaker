from colorama import Fore, Back, Style
import platform, os

OsName = platform.uname()[0]

def banner():
    print(Fore.CYAN + Style.BRIGHT + r"""
   ____ _     ___   ____ _  __    ____  ____  _____    _    _  _____ ____  
  / ___| |   |_ _| / ___| |/ /   | __ )|  _ \| ____|  / \  | |/ / ____|  _ \ 
 | |   | |    | | ||    | ' /    |  _ \| |_) |  _|   / _ \ | ' /|  _| | |_) |
 | |___| |___ | | ||___ | . \    | |_) |  _ <| |___ / ___ \| . \| |___|  _ < 
  \____|_____|___| \____|_|\_\   |____/|_| \_\_____/_/   \_\_|\_\_____|_| \_\
                                  v1.0.0 (Telemetry & Audit)
""" + Style.RESET_ALL)
    print(Fore.RED + " [+] " + Fore.GREEN + "Click Breaker Project is running locally on Port " + Fore.WHITE + "2525")
    print(Fore.RED + " [+] " + Fore.GREEN + "Use Cloudflare Tunnel or Ngrok for hosting")
    cmd_name = ".\\cloudflared" if OsName == "Windows" else "cloudflared"
    print(Fore.RED + " [+] " + Fore.LIGHTCYAN_EX + "Cloudflare: " + Fore.YELLOW + Back.BLACK + f"{cmd_name} tunnel --url localhost:2525" + Style.RESET_ALL)
    print(Style.RESET_ALL)

if __name__ == "__main__":
    banner()