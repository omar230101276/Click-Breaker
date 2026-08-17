from subprocess import getoutput
import requests, json
import shutil
import sys
from modules import control

def dependency():
    if shutil.which("php") is None:
        if sys.platform.startswith("win"):
            exit("Please install PHP and add it to your PATH environment variable.")
        else:
            exit("Please install PHP \n Command > sudo apt install php")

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

