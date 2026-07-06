# ============================================================
#  CV Auto-Regenerator
#  Jab bhi cv_template.html save ho, PDF automatically update hoga
# ============================================================

$projectFolder = "C:\Users\Hp\OneDrive\Desktop\dotnet\New folder"
$cvTemplate    = "$projectFolder\assets\cv\cv_template.html"
$cvOutput      = "$projectFolder\assets\cv\Harshiddh_Rana_CV.pdf"

# Edge path dhundo
$msedge = "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
if (!(Test-Path $msedge)) {
    $msedge = "C:\Program Files\Microsoft\Edge\Application\msedge.exe"
}

function Generate-PDF {
    Write-Host ""
    Write-Host ">>> CV template change detected! PDF regenerating..." -ForegroundColor Yellow
    Start-Sleep -Milliseconds 500  # File properly save hone ka wait

    $cvTemplateUri = [System.Uri]::new($cvTemplate).AbsoluteUri
    Start-Process -FilePath $msedge `
        -ArgumentList @("--headless", "--disable-gpu", "--print-to-pdf=`"$cvOutput`"", $cvTemplateUri) `
        -Wait

    Write-Host ">>> PDF successfully updated: $cvOutput" -ForegroundColor Green
    Write-Host "    $(Get-Date -Format 'hh:mm:ss tt')" -ForegroundColor Cyan
}

# FileSystemWatcher setup
$watcher = New-Object System.IO.FileSystemWatcher
$watcher.Path   = "$projectFolder\assets\cv"
$watcher.Filter = "cv_template.html"
$watcher.NotifyFilter = [System.IO.NotifyFilters]::LastWrite
$watcher.EnableRaisingEvents = $true

Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  CV Auto-Regenerator is RUNNING" -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  Watching: $cvTemplate" -ForegroundColor White
Write-Host "  Output  : $cvOutput" -ForegroundColor White
Write-Host "--------------------------------------------" -ForegroundColor Cyan
Write-Host "  cv_template.html save karo - PDF apne aap" -ForegroundColor White
Write-Host "  update ho jayega!" -ForegroundColor White
Write-Host "--------------------------------------------" -ForegroundColor Cyan
Write-Host "  Band karne ke liye: Ctrl+C dabao" -ForegroundColor Red
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

# Watch loop
while ($true) {
    $change = $watcher.WaitForChanged([System.IO.WatcherChangeTypes]::Changed, 60000)
    if (!$change.TimedOut) {
        Generate-PDF
    }
}
