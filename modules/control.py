from colorama import Fore, Back, Style
import subprocess, json, time, hashlib, os

def kill_php_proc():
    if not os.path.exists("click-web/Settings.json"):
        return
    with open("click-web/Settings.json", "r") as jsonFile:
        data = json.load(jsonFile)
        pid = data.get("pid", [])

    try:
        import psutil
        for i in pid:
            try:
                p = psutil.Process(i)
                p.kill()
            except psutil.NoSuchProcess:
                pass
        pid.clear()
        data["pid"] = []
        with open("click-web/Settings.json", "w") as jsonFile:
            json.dump(data, jsonFile)

    except Exception:
        pass


def md5_hash():
    str2hash = time.strftime("%Y-%m-%d-%H:%M", time.gmtime())
    result = hashlib.md5(str2hash.encode())
    return result


def run_php_server(port):
    os.makedirs("click-web/log", exist_ok=True)
    log_file = f"click-web/log/php-{md5_hash().hexdigest()}.log"
    with open(log_file, "w") as php_log:
        proc_info = subprocess.Popen(("php", "-S", f"localhost:{port}", "-t", "click-web"), stderr=php_log, stdout=php_log).pid

    with open("click-web/Settings.json", "r") as jsonFile:
        data = json.load(jsonFile)
        data["pid"].append(proc_info)

    with open("click-web/Settings.json", "w") as jsonFile:
        json.dump(data, jsonFile)

    print(Fore.RED + " [+] " + Fore.GREEN + "Click Breaker Web Panel: " + Fore.WHITE + f"http://localhost:{port}")
    cmd_name = ".\\cloudflared" if os.name == "nt" else "cloudflared"
    print(Fore.RED + "\n [+] " + Fore.LIGHTCYAN_EX + f"To forward port {port} over tunnel: " + Fore.YELLOW + Back.BLACK + f"{cmd_name} tunnel --url http://localhost:{port}\n" + Style.RESET_ALL)



