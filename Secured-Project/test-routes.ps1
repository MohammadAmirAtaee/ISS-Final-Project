$urls = @(
    "http://127.0.0.1:8000/",
    "http://127.0.0.1:8000/properties",
    "http://127.0.0.1:8000/properties/rent",
    "http://127.0.0.1:8000/properties/mortgage",
    "http://127.0.0.1:8000/properties/sale",
    "http://127.0.0.1:8000/properties/1",
    "http://127.0.0.1:8000/register-property",
    "http://127.0.0.1:8000/login"
)

$success = 0
$fail = 0

foreach ($url in $urls) {
    try {
        $response = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 10 -MaximumRedirection 5
        if ($response.StatusCode -eq 200) {
            Write-Host "[OK]   $url" -ForegroundColor Green
            $success++
        } else {
            Write-Host "[WARN] $url (Status: $($response.StatusCode))" -ForegroundColor Yellow
            $fail++
        }
    } catch {
        Write-Host "[FAIL] $url" -ForegroundColor Red
        $fail++
    }
}

Write-Host ""
Write-Host "Success: $success" -ForegroundColor Green
Write-Host "Failed:  $fail" -ForegroundColor Red