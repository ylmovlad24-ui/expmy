$categories = @('ceny','diplomy','dosudebnye-dlya-yurfirmy','faq','keysy','kontakty','o-kompanii','oferta','politika','recenzii-dlya-yuristov','recenziya','spasibo','sudebnaya','vnesudebnaya','yuristam')
foreach ($cat in $categories) {
    $src = "C:\Users\Анна\IdeaProjects\expmy\$cat\index.html"
    $archive = "C:\Users\Анна\IdeaProjects\expmy\archive\$cat\index.html"
    $php = "C:\Users\Анна\IdeaProjects\expmy\$cat\index.php"
    
    # Create archive dir and copy original
    New-Item -ItemType Directory -Force -Path "C:\Users\Анна\IdeaProjects\expmy\archive\$cat" | Out-Null
    Copy-Item $src $archive -Force
    
    # Read content
    $content = Get-Content $src -Raw -Encoding UTF8
    
    # Replace header container
    $content = $content -replace '<div id="header-container"></div>', "<?php include __DIR__ . '/components/header.php'; ?>"
    
    # Replace footer container
    $content = $content -replace '<div id="footer-container"></div>', "<?php include __DIR__ . '/components/footer.php'; ?>"
    
    # Remove components.js script line
    $content = $content -replace '\s*<script src="/assets/js/modules/components\.js" defer></script>', ''
    
    # Write PHP file
    [System.IO.File]::WriteAllText($php, $content, [System.Text.UTF8Encoding]::new($false))
    
    # Delete original HTML
    Remove-Item $src -Force
    
    Write-Host "Processed: $cat"
}
Write-Host "DONE - all 15 files processed"
