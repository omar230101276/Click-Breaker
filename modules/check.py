from subprocess import getoutput
import requests, json
import shutil
import sys
from modules import control

import os, glob

def find_windows_php():
    try:
        import winreg
        for hive in (winreg.HKEY_CURRENT_USER, winreg.HKEY_LOCAL_MACHINE):
            try:
                key_path = r"Environment" if hive == winreg.HKEY_CURRENT_USER else r"SYSTEM\CurrentControlSet\Control\Session Manager\Environment"
                with winreg.OpenKey(hive, key_path) as k:
                    path_val, _ = winreg.QueryValueEx(k, "Path")
                    for p in path_val.split(";"):
                        p = p.strip()
                        if p and os.path.exists(os.path.join(p, "php.exe")):
                            return p
            except Exception:
                pass
    except ImportError:
        pass

    local_app_data = os.environ.get("LOCALAPPDATA", "")
    search_patterns = [
        os.path.join(local_app_data, r"Microsoft\WinGet\Packages\PHP.PHP.*\php.exe"),
        os.path.join(local_app_data, r"Programs\php\php.exe"),
        r"C:\php\php.exe",
        r"C:\xampp\php\php.exe",
        r"C:\tools\php\php.exe",
        r"C:\Program Files\php\php.exe",
    ]
    for pattern in search_patterns:
        matches = glob.glob(pattern)
        if matches:
            return os.path.dirname(matches[0])
    return None

def dependency():
    if shutil.which("php") is None:
        if sys.platform.startswith("win"):
            found_dir = find_windows_php()
            if found_dir:
                os.environ["PATH"] = found_dir + os.pathsep + os.environ.get("PATH", "")
            else:
                sys.exit("Please install PHP and add it to your PATH environment variable.")
        else:
            sys.exit("Please install PHP \n Command > sudo apt install php")

    try:
        from colorama import Fore, Style
        import requests, psutil

    except ImportError:
        exit("Please install required libraries \n Command > python3 -m pip install -r requirements.txt")


def check_started():
    with open("click-web/Settings.json", "r") as jsonFile:
        data = json.load(jsonFile)

    if data["is_start"] == False:
        data["is_start"] = True
        with open("click-web/Settings.json", "w") as jsonFile:
            json.dump(data, jsonFile)

    elif data["is_start"] == True:
        control.kill_php_proc()


def check_update():
    # Click Breaker local version check initialization
    with open("click-web/Settings.json", "r") as jsonFile:
        data = json.load(jsonFile)
        version = data.get("version", 1.0)

