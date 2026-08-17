from colorama import Fore, Back, Style
import platform, os

OsName = platform.uname()[0]

def banner():
    print(Fore.CYAN + Style.BRIGHT + r"""
   ______ _ _      _      ____                _             
  / ____/| (_)____| |    / __ )_______  ____ _| |_____  _____
 / /     | | / ___/ |   / __  / ___/ / / / __ `/ //_/ _ \/ ___/
/ /___   | | / /__| |__/ /_/ / /  / /_/ / /_/ / ,< /  __/ /    
\____/   |_|_\___/|___/_____/_/   \__,_/\__,_/_/|_|\___/_/     
                                  v1.0.0 (Telemetry & Audit)
""" + Style.RESET_ALL)
    print(Fore.RED + " [+] " + Fore.GREEN + "Click Breaker Project is running locally on Port " + Fore.WHITE + "2525")
    print(Fore.RED + " [+] " + Fore.GREEN + "Use Cloudflare Tunnel or Ngrok for hosting")
    cmd_name = ".\\cloudflared" if OsName == "Windows" else "cloudflared"
    print(Fore.RED + " [+] " + Fore.LIGHTCYAN_EX + "Cloudflare: " + Fore.YELLOW + Back.BLACK + f"{cmd_name} tunnel --url localhost:2525" + Style.RESET_ALL)
    print(Style.RESET_ALL)

if __name__ == "__main__":
    banner()