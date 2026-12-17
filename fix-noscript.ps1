$files = Get-ChildItem -Recurse -Filter "index.html" -Exclude "node_modules","dist",".gigacode_vsc" | Select-Object -ExpandProperty FullName

$noscript = '<noscript><div><img src="https://mc.yandex.ru/watch/103560259" style="position:absolute; left:-9999px;" alt="" /></div></noscript>'

foreach ($f in $files) {
    $content = [System.IO.File]::ReadAllText($f, [System.Text.UTF8Encoding]::new($false))
    if ($content.Contains($noscript)) {
        $content = $content.Replace($noscript, '')
        $content = $content.Replace('<div id="header-container"></div>', '<div id="header-container"></div>' + [System.Environment]::NewLine + '  ' + $noscript)
        [System.IO.File]::WriteAllText($f, $content, [System.Text.UTF8Encoding]::new($false))
        Write-Host "Fixed: $f"
    } else {
        Write-Host "Skip: $f"
    }
}
