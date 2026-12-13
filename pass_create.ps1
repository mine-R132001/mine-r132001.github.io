# 生成するパスワードの長さ
$length = 16
$charSet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()-_=+'
$randomPassword = -join ((1..$length) | ForEach-Object { $charSet[(Get-Random -Maximum $charSet.Length)] })

# PHPページへ送信（POST）
$phpPageUrl = "http://localhost/web_tool/src/receive.php" # PHPスクリプトのURL
$body = @{ password = $randomPassword }
Invoke-WebRequest -Uri $phpPageUrl -Method Post -Body $body

Write-Output "パスワードを送信しました: $randomPassword"