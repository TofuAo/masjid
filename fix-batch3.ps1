$proj = "$env:USERPROFILE\Projects\masjid"
Set-Location $proj
$enc = New-Object System.Text.UTF8Encoding($false)

function Patch([string]$rel, [string]$old, [string]$new) {
  $f = Join-Path $proj $rel
  $t = [System.IO.File]::ReadAllText($f)
  $n = ([regex]::Matches($t, [regex]::Escape($old))).Count
  if ($n -ne 1) { Write-Host "[FAIL] $rel : expected 1 match, found $n" -ForegroundColor Red; exit 1 }
  [System.IO.File]::WriteAllText($f, $t.Replace($old, $new), $enc)
  Write-Host "  CHANGED $rel"
}

Patch 'app\Livewire\Fees\Index.php' "'cara' => self::CARA," "'caraOptions' => self::CARA,"
Patch 'resources\views\livewire\fees\admin.blade.php' '@foreach ($cara as $c)' '@foreach ($caraOptions as $c)'
Patch 'tests\Feature\AttendanceTest.php' "->assertDontSee('Sakit');" "->assertViewHas('records', fn (`$r) => `$r->count() === 4);"

php artisan optimize:clear | Out-Null
php artisan view:clear | Out-Null
php artisan test
if ($LASTEXITCODE -eq 0) { Write-Host "[OK] all tests pass" -ForegroundColor Green }
else { Write-Host "[FAIL] paste the output to Claude" -ForegroundColor Red }