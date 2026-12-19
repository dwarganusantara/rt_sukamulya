param(
    [string]$OutputDirectory = "C:\xampp\htdocs\sukamulya\preview\mobile-terbaru",
    [string]$OutputHtml = "C:\xampp\htdocs\sukamulya\preview\Tampilan-Mobile-HP-Publik-dan-Warga-Terbaru.html"
)

$ErrorActionPreference = 'Stop'
$baseUrl = 'http://localhost/sukamulya'
$chrome = 'C:\Program Files\Google\Chrome\Application\chrome.exe'
$workspace = 'C:\xampp\htdocs\sukamulya'
$sessionDirectory = Join-Path $workspace 'application\cache\sessions'
$profileDirectory = Join-Path $workspace 'preview\.chrome-showcase-profile'
$debugPort = 9338

if (-not (Test-Path -LiteralPath $chrome)) { throw "Google Chrome tidak ditemukan: $chrome" }
New-Item -ItemType Directory -Force -Path $OutputDirectory | Out-Null
New-Item -ItemType Directory -Force -Path (Split-Path -Parent $OutputHtml) | Out-Null
New-Item -ItemType Directory -Force -Path $profileDirectory | Out-Null

$sessionFile = Get-ChildItem -LiteralPath $sessionDirectory -File |
    Where-Object { (Get-Content -LiteralPath $_.FullName -Raw) -match 'citizen_id\|' } |
    Sort-Object LastWriteTime -Descending |
    Select-Object -First 1
if (-not $sessionFile) { throw 'Sesi warga aktif tidak ditemukan. Silakan login ke akun warga terlebih dahulu.' }
# Driver sesi CI menyimpan nama file persis sama dengan nilai cookie sesi.
$sessionId = $sessionFile.Name

$groups = @(
    [pscustomobject]@{Id='g1'; Scope='Publik'; Title='Website Publik'; Items=@(
        @('Beranda Publik','/','publik-beranda',$true,''),
        @('Profil RT/RW','/profil','publik-profil',$true,''),
        @('Pengumuman','/pengumuman','publik-pengumuman',$true,''),
        @('Agenda','/agenda','publik-agenda',$true,''),
        @('Galeri','/galeri','publik-galeri',$true,''),
        @('Informasi','/informasi','publik-informasi',$true,''),
        @('Kas / Keuangan','/keuangan','publik-keuangan',$true,''),
        @('Kontak','/kontak','publik-kontak',$true,'')
    )},
    [pscustomobject]@{Id='g2'; Scope='Publik'; Title='Masuk & Daftar'; Items=@(
        @('Login Warga','/warga/login','login-warga',$true,''),
        @('Daftar Akun','/warga/daftar','daftar-akun',$true,'')
    )},
    [pscustomobject]@{Id='g3'; Scope='Portal Warga'; Title='Beranda'; Items=@(
        @('Beranda Warga','/warga','warga-beranda',$true,''),
        @('Menu "Lainnya" terbuka','/warga','warga-lainnya',$false,'document.querySelector("[data-dm-more-open]")?.click();'),
        @('Chat Admin terbuka','/warga','warga-chat',$false,'document.querySelector("#live-chat-toggle")?.click();')
    )},
    [pscustomobject]@{Id='g4'; Scope='Portal Warga'; Title='Surat'; Items=@(
        @('Layanan Surat','/warga/layanan','warga-layanan',$true,''),
        @('Ajukan Surat','/warga/ajukan','warga-ajukan',$true,''),
        @('Riwayat Pengajuan','/warga/riwayat','warga-riwayat',$true,'')
    )},
    [pscustomobject]@{Id='g5'; Scope='Portal Warga'; Title='Iuran'; Items=,@(
        'Iuran Saya','/warga/iuran','warga-iuran',$true,''
    )},
    [pscustomobject]@{Id='g6'; Scope='Portal Warga'; Title='Keluarga'; Items=@(
        @('Kartu Keluarga','/warga/keluarga','warga-keluarga',$true,''),
        @('Scan KK','/warga/keluarga/scan','warga-scan-kk',$true,''),
        @('Mutasi Warga','/warga/mutasi','warga-mutasi',$true,'')
    )},
    [pscustomobject]@{Id='g7'; Scope='Portal Warga'; Title='Informasi & Kegiatan'; Items=@(
        @('Profil RT (login)','/profil','warga-profil-rt',$true,''),
        @('Pengumuman (login)','/pengumuman','warga-pengumuman',$true,''),
        @('Agenda (login)','/agenda','warga-agenda',$true,''),
        @('Galeri (login)','/galeri','warga-galeri',$true,''),
        @('Kas RT (login)','/keuangan','warga-keuangan',$true,''),
        @('Pengaduan & Aspirasi','/warga/pengaduan','warga-pengaduan',$true,''),
        @('Program Kerja','/warga/program','warga-program',$true,''),
        @('Jadwal Ronda','/warga/ronda','warga-ronda',$true,''),
        @('Kontak Penting','/warga/kontak-penting','warga-kontak',$true,'')
    )},
    [pscustomobject]@{Id='g8'; Scope='Portal Warga'; Title='Akun'; Items=@(
        @('Profil','/warga/profil','warga-profil',$true,''),
        @('Edit Profil','/warga/edit-profil','warga-edit-profil',$true,''),
        @('Ganti Password','/warga/password','warga-password',$true,'')
    )}
)

$chromeArgs = @(
    '--headless=new',
    "--remote-debugging-port=$debugPort",
    '--remote-allow-origins=*',
    "--user-data-dir=$profileDirectory",
    '--disable-gpu',
    '--hide-scrollbars',
    '--no-first-run',
    '--no-default-browser-check',
    '--window-size=390,844',
    'about:blank'
)
$browser = Start-Process -FilePath $chrome -ArgumentList $chromeArgs -WindowStyle Hidden -PassThru

try {
    $deadline = (Get-Date).AddSeconds(20)
    do {
        Start-Sleep -Milliseconds 250
        try { $tabs = Invoke-RestMethod -Uri "http://127.0.0.1:$debugPort/json" -TimeoutSec 2 } catch { $tabs = $null }
    } until ($tabs -or (Get-Date) -gt $deadline)
    if (-not $tabs) { throw 'Chrome DevTools tidak merespons.' }
    $tab = $tabs | Where-Object { $_.type -eq 'page' } | Select-Object -First 1
    if (-not $tab) { throw 'Tab Chrome tidak ditemukan.' }

    $ws = [Net.WebSockets.ClientWebSocket]::new()
    $ws.ConnectAsync([Uri]$tab.webSocketDebuggerUrl,[Threading.CancellationToken]::None).GetAwaiter().GetResult() | Out-Null
    $script:cdpId = 0

    function Invoke-Cdp([string]$Method, $Params = @{}) {
        $script:cdpId++
        $requestId = $script:cdpId
        $json = @{id=$requestId;method=$Method;params=$Params} | ConvertTo-Json -Depth 20 -Compress
        $bytes = [Text.Encoding]::UTF8.GetBytes($json)
        $segment = [ArraySegment[byte]]::new($bytes)
        $ws.SendAsync($segment,[Net.WebSockets.WebSocketMessageType]::Text,$true,[Threading.CancellationToken]::None).GetAwaiter().GetResult() | Out-Null
        while ($true) {
            $stream = [IO.MemoryStream]::new()
            do {
                $buffer = New-Object byte[] 65536
                $receiveSegment = [ArraySegment[byte]]::new($buffer)
                $received = $ws.ReceiveAsync($receiveSegment,[Threading.CancellationToken]::None).GetAwaiter().GetResult()
                if ($received.Count) { $stream.Write($buffer,0,$received.Count) }
            } until ($received.EndOfMessage)
            $message = [Text.Encoding]::UTF8.GetString($stream.ToArray()) | ConvertFrom-Json
            if ($message.id -eq $requestId) {
                if ($message.error) { throw "CDP $Method gagal: $($message.error.message)" }
                return $message.result
            }
        }
    }

    Invoke-Cdp 'Page.enable' | Out-Null
    Invoke-Cdp 'Runtime.enable' | Out-Null
    Invoke-Cdp 'Network.enable' | Out-Null
    Invoke-Cdp 'Emulation.setDeviceMetricsOverride' @{width=390;height=844;deviceScaleFactor=1;mobile=$true;screenWidth=390;screenHeight=844} | Out-Null
    Invoke-Cdp 'Emulation.setTouchEmulationEnabled' @{enabled=$true;maxTouchPoints=5} | Out-Null

    function Wait-Page {
        for ($i=0; $i -lt 80; $i++) {
            Start-Sleep -Milliseconds 125
            $ready = Invoke-Cdp 'Runtime.evaluate' @{expression='document.readyState';returnByValue=$true}
            if ($ready.result.value -eq 'complete') { break }
        }
        $prepare = @'
(async()=>{
 document.querySelectorAll('img[loading="lazy"]').forEach(i=>i.loading='eager');
 window.scrollTo(0,document.documentElement.scrollHeight);
 await new Promise(r=>setTimeout(r,220));
 await Promise.all(Array.from(document.images).map(i=>i.complete?Promise.resolve():new Promise(r=>{i.addEventListener('load',r,{once:true});i.addEventListener('error',r,{once:true});})));
 if(document.fonts&&document.fonts.ready)await document.fonts.ready;
 window.scrollTo(0,0);await new Promise(r=>setTimeout(r,180));return true;
})()
'@
        Invoke-Cdp 'Runtime.evaluate' @{expression=$prepare;awaitPromise=$true;returnByValue=$true} | Out-Null
    }

    function Set-LoginCookie([bool]$Enabled) {
        Invoke-Cdp 'Network.clearBrowserCookies' | Out-Null
        if ($Enabled) {
            Invoke-Cdp 'Network.setCookie' @{name='sukamulya_session';value=$sessionId;url="$baseUrl/";path='/';httpOnly=$true;sameSite='Lax'} | Out-Null
        }
    }

    $captures = @{}
    Set-LoginCookie $false
    foreach ($group in $groups) {
        if ($group.Id -eq 'g3') { Set-LoginCookie $true }
        foreach ($item in $group.Items) {
            $name,$route,$slug,$full,$action = $item
            Write-Host "Mengambil: $name"
            Invoke-Cdp 'Page.navigate' @{url=$baseUrl+$route} | Out-Null
            Wait-Page
            if ($action) {
                Invoke-Cdp 'Runtime.evaluate' @{expression=$action;returnByValue=$true} | Out-Null
                Start-Sleep -Milliseconds 350
            }
            $metrics = Invoke-Cdp 'Runtime.evaluate' @{expression='Math.max(document.body.scrollHeight,document.documentElement.scrollHeight,document.body.offsetHeight,document.documentElement.offsetHeight)';returnByValue=$true}
            $height = if ($full) { [Math]::Max(844,[Math]::Ceiling([double]$metrics.result.value)) } else { 844 }
            $shot = Invoke-Cdp 'Page.captureScreenshot' @{format='jpeg';quality=82;fromSurface=$true;captureBeyondViewport=$true;clip=@{x=0;y=0;width=390;height=$height;scale=1}}
            $imagePath = Join-Path $OutputDirectory ($slug+'.jpg')
            [IO.File]::WriteAllBytes($imagePath,[Convert]::FromBase64String($shot.data))
            $captures[$slug] = [pscustomobject]@{Path=$imagePath;Height=$height;Name=$name;Route=$route}
        }
    }

    $style = @'
:root{--bg:#f6f1ea;--ink:#2a2118;--mut:#7a6d60;--acc:#ef6c1a;--line:#e6dccf}*{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--ink)}header.top{position:sticky;top:0;z-index:5;background:rgba(246,241,234,.95);backdrop-filter:blur(8px);border-bottom:1px solid var(--line);padding:14px 24px}header.top h1{margin:0;font-size:20px}header.top p{margin:2px 0 10px;color:var(--mut);font-size:13px}.nav{display:flex;gap:6px;flex-wrap:wrap;align-items:center}.nav em{font-style:normal;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--mut);margin:0 2px 0 10px}.nav em:first-child{margin-left:0}.nav a{text-decoration:none;color:var(--ink);background:#fff;border:1px solid var(--line);border-radius:999px;padding:5px 11px;font-size:13px}.nav a span{color:var(--acc);font-weight:700;margin-left:2px}.nav a:hover{border-color:var(--acc)}.nav label{margin-left:auto;font-size:13px;display:flex;gap:6px;align-items:center;cursor:pointer}main{padding:8px 24px 60px}.grp{scroll-margin-top:150px}.grp h2{font-size:17px;margin:30px 0 14px;padding-left:10px;border-left:4px solid var(--acc)}.grp h2 small{display:block;font-size:11px;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;font-weight:600}.row{display:flex;gap:34px;flex-wrap:wrap;align-items:flex-start}.phone{margin:0;width:414px}.frame{background:#1d1b1a;border-radius:46px;padding:12px;box-shadow:0 18px 40px rgba(60,40,20,.18)}.screen{width:390px;height:844px;overflow-y:auto;border-radius:34px;background:#fff;scrollbar-width:thin}.screen img{display:block;width:390px;height:auto}body.full .screen{height:auto;overflow:visible}figcaption{padding:12px 6px 0;display:flex;flex-direction:column;gap:3px}figcaption b{font-size:15px}figcaption code{font-size:12px;color:var(--acc)}figcaption small{color:var(--mut);font-size:12px}.note{color:var(--mut);font-size:13px;margin:14px 0 0}@media(max-width:500px){header.top{position:static}main{padding:8px 10px}.phone{width:100%}.frame{padding:6px;border-radius:30px}.screen{width:100%;height:80vh}.screen img{width:100%}}
'@
    $dateLabel = Get-Date -Format 'dd MMM yyyy, HH:mm'
    $html = [Text.StringBuilder]::new()
    [void]$html.Append('<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Seluruh Tampilan Mobile Terbaru - RT Digital</title><style>')
    [void]$html.Append($style)
    [void]$html.Append('</style></head><body><header class="top"><h1>Seluruh Tampilan Versi Mobile (HP) — Publik &amp; Warga (setelah login)</h1>')
    [void]$html.Append('<p>32 layar · lebar 390px · data aplikasi lokal terbaru · dibuat '+$dateLabel+'</p><nav class="nav">')
    foreach ($group in $groups) {
        if ($group.Id -eq 'g1' -or $group.Id -eq 'g3') { [void]$html.Append('<em>'+[Net.WebUtility]::HtmlEncode($group.Scope)+'</em>') }
        [void]$html.Append('<a href="#'+$group.Id+'">'+[Net.WebUtility]::HtmlEncode($group.Title)+' <span>'+[string]$group.Items.Count+'</span></a>')
    }
    [void]$html.Append('<label><input type="checkbox" onchange="document.body.classList.toggle(''full'',this.checked)"> Tampilkan halaman penuh</label></nav></header><main><p class="note">Setiap bingkai HP bisa di-scroll, atau centang “Tampilkan halaman penuh” untuk melihat seluruh halaman.</p>')
    foreach ($group in $groups) {
        [void]$html.Append('<section class="grp" id="'+$group.Id+'"><h2><small>'+[Net.WebUtility]::HtmlEncode($group.Scope)+'</small>'+[Net.WebUtility]::HtmlEncode($group.Title)+'</h2><div class="row">')
        foreach ($item in $group.Items) {
            $capture = $captures[$item[2]]
            $encoded = [Convert]::ToBase64String([IO.File]::ReadAllBytes($capture.Path))
            [void]$html.Append('<figure class="phone"><div class="frame"><div class="screen"><img loading="lazy" src="data:image/jpeg;base64,'+$encoded+'" alt="'+[Net.WebUtility]::HtmlEncode($capture.Name)+'"></div></div><figcaption><b>'+[Net.WebUtility]::HtmlEncode($capture.Name)+'</b><code>'+[Net.WebUtility]::HtmlEncode($capture.Route)+'</code><small>tinggi halaman '+$capture.Height+'px</small></figcaption></figure>')
        }
        [void]$html.Append('</div></section>')
    }
    [void]$html.Append('</main></body></html>')
    [IO.File]::WriteAllText($OutputHtml,$html.ToString(),[Text.UTF8Encoding]::new($false))
    Write-Host "SELESAI: $OutputHtml"
}
finally {
    if ($ws -and $ws.State -eq [Net.WebSockets.WebSocketState]::Open) { $ws.Dispose() }
    if ($browser -and -not $browser.HasExited) { Stop-Process -Id $browser.Id -Force -ErrorAction SilentlyContinue }
}
