<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $settings['company_name'] }} — Battery Sales, Exchange & Warranty</title>
<meta name="description" content="{{ $settings['company_name'] }} — new batteries, old battery exchange and warranty support in Peshawar.">
<link rel="icon" href="{{ \App\Models\Setting::faviconUrl() }}" type="{{ \App\Models\Setting::faviconType() }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased">
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 sm:px-6">
    <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
      <img src="{{ \App\Models\Setting::logoUrl() }}" alt="{{ $settings['company_name'] }}" class="h-14 w-24 shrink-0 object-contain">
      <span class="hidden min-w-0 sm:block">
        <span class="block truncate text-base font-extrabold tracking-wide text-[#071f4d]">SANAN BATTERY TRADERS</span>
        <span class="block text-xs font-medium text-emerald-700">Sales • Exchange • Warranty</span>
      </span>
    </a>
    <nav class="hidden items-center gap-6 text-sm font-semibold text-slate-700 md:flex">
      <a href="#batteries" class="hover:text-emerald-700">Batteries</a>
      <a href="#services" class="hover:text-emerald-700">Services</a>
      <a href="#exchange" class="hover:text-emerald-700">Exchange</a>
      <a href="#warranty" class="hover:text-emerald-700">Warranty</a>
      <a href="#contact" class="hover:text-emerald-700">Contact</a>
    </nav>
    @auth
      <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
    @else
      <a href="{{ route('login') }}" class="btn-primary">Login</a>
    @endauth
  </div>
</header>

<section class="overflow-hidden bg-[#071f4d]">
  <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 py-12 sm:px-6 lg:grid-cols-2 lg:py-16">
    <div class="text-white">
      <span class="inline-flex rounded-full bg-emerald-600/20 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-300 ring-1 ring-emerald-400/40">Peshawar</span>
      <h1 class="mt-5 text-4xl font-extrabold leading-tight sm:text-5xl">New Battery,<br><span class="text-emerald-400">Old Battery Exchange</span><br>aur Warranty — ek hi jagah.</h1>
      <p class="mt-5 max-w-xl text-base leading-7 text-blue-100">Car, UPS aur solar ke liye battery khariden, purani battery exchange mein dein, aur warranty card ke sath sukoon se ghar jayen.</p>
      <div class="mt-7 flex flex-wrap gap-3">
        <a href="#contact" class="btn-primary px-6 py-3">Shop par ayen</a>
        <a href="#exchange" class="inline-flex items-center rounded-xl border border-white/30 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">Exchange kaise hota hai?</a>
      </div>
      <div class="mt-8 grid max-w-lg grid-cols-3 gap-3 text-center">
        <div class="rounded-2xl bg-white/10 p-3"><p class="text-lg font-extrabold">Retail</p><p class="text-xs text-blue-200">aur Wholesale</p></div>
        <div class="rounded-2xl bg-white/10 p-3"><p class="text-lg font-extrabold">Exchange</p><p class="text-xs text-blue-200">purani battery</p></div>
        <div class="rounded-2xl bg-white/10 p-3"><p class="text-lg font-extrabold">Warranty</p><p class="text-xs text-blue-200">card ke sath</p></div>
      </div>
    </div>
    <div class="rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
      <img src="{{ \App\Support\BatteryPhotos::PHOTOS['car'] }}" alt="Pronix car battery — {{ $settings['company_name'] }}" style="height:20rem;width:100%;object-fit:contain">
      <div class="mt-4 flex items-center justify-center gap-3 border-t border-slate-100 pt-4">
        <img src="{{ \App\Models\Setting::logoUrl() }}" alt="{{ $settings['company_name'] }}" class="h-10 w-16 object-contain">
        @if(\App\Models\Setting::companyAddress())<p dir="auto" style="unicode-bidi:isolate" class="text-sm font-semibold text-slate-600">{{ \App\Models\Setting::companyAddress() }}</p>@endif
      </div>
    </div>
  </div>
</section>

<section id="batteries" class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
  <h2 class="text-center text-3xl font-extrabold text-[#071f4d]">Har Type Ki Battery</h2>
  <p class="mx-auto mt-2 max-w-2xl text-center text-sm text-slate-600">Car se solar tak — har kaam ke liye sahi battery, retail aur wholesale rates par, warranty card ke sath.</p>
  <div class="mt-8" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1.25rem">
    @foreach([
      ['car','Pronix Car Battery','Pronix — har car model ke liye sahi size aur power.'],
      ['ups','UPS / Inverter Battery','Tubular battery lambi backup ke liye — ghar aur dukaan dono ke liye.'],
      ['solar','Solar Battery','Solar system ke liye deep-cycle tubular battery, zyada plates, lambi life.'],
      ['motorcycle','Motorcycle Battery','Bike ke liye maintenance-free battery — foran start, lambi warranty.'],
      ['truck','Truck / Commercial Battery','Truck, bus aur commercial gariyon ke liye heavy-duty battery.'],
      ['generator','Generator Battery','Generator start ke liye mazboot battery, har size mein dastiyab.'],
      ['dry','Dry / Maintenance Free','AGM dry battery — pani dalne ki tension nahi, sealed aur safe.'],
      ['lithium','Lithium Battery','LiFePO4 lithium battery — halki, tez charge aur sab se lambi life.'],
    ] as [$key,$title,$text])
    <div class="card overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
      <div class="bg-white p-4"><img src="{{ \App\Support\BatteryPhotos::PHOTOS[$key] }}" alt="{{ $title }} — {{ $settings['company_name'] }}" loading="lazy" style="height:11rem;width:100%;object-fit:contain"></div>
      <div class="border-t border-slate-100 p-5">
        <h3 class="text-base font-bold text-[#071f4d]">{{ $title }}</h3>
        <p class="mt-1 text-sm leading-6 text-slate-600">{{ $text }}</p>
      </div>
    </div>
    @endforeach
  </div>
</section>

<section id="services" class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
  <h2 class="text-center text-3xl font-extrabold text-[#071f4d]">Hamari Services</h2>
  <p class="mx-auto mt-2 max-w-2xl text-center text-sm text-slate-600">Har battery ke sath sahi mashwara, saaf bill aur warranty record.</p>
  <div class="mt-8 grid gap-5 md:grid-cols-3">
    @foreach([
      ['🔋','New Batteries','Car, UPS, solar aur generator batteries — mukhtalif brands aur sizes, retail aur wholesale rates par.'],
      ['♻️','Old Battery Exchange','Purani battery ki qeemat new battery mein adjust — sirf baqi raqam ada karen.'],
      ['🛡️','Warranty Support','Warranty card, serial number record aur claim mein mukammal rehnumai.'],
    ] as [$icon,$title,$text])
    <div class="card p-6 transition hover:-translate-y-1 hover:shadow-lg">
      <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-2xl">{{ $icon }}</div>
      <h3 class="mt-4 text-lg font-bold text-[#071f4d]">{{ $title }}</h3>
      <p class="mt-2 text-sm leading-6 text-slate-600">{{ $text }}</p>
    </div>
    @endforeach
  </div>
</section>

<section id="exchange" class="bg-slate-50 py-14">
  <div class="mx-auto grid max-w-7xl items-center gap-8 px-4 sm:px-6 lg:grid-cols-2">
    <div>
      <h2 class="text-3xl font-extrabold text-[#071f4d]">Exchange Example</h2>
      <p class="mt-3 text-sm leading-6 text-slate-600">Purani battery layen, us ki qeemat new battery se minus ho jati hai.</p>
      <ul class="mt-5 space-y-2 text-sm font-medium text-slate-700">
        <li>✓ Purani battery ki condition check</li>
        <li>✓ Exchange value bill par saaf likhi hui</li>
        <li>✓ Baqi raqam cash, bank ya udhar</li>
      </ul>
    </div>
    <div class="card overflow-hidden">
      <div class="bg-[#071f4d] px-6 py-4 text-white"><p class="font-bold">Exchange Bill — Example</p></div>
      <dl class="space-y-3 px-6 py-5 text-sm">
        <div class="flex justify-between"><dt>New Battery Price</dt><dd class="font-bold">Rs. 25,000</dd></div>
        <div class="flex justify-between text-emerald-700"><dt>Old Battery Exchange Value</dt><dd class="font-bold">− Rs. 5,000</dd></div>
        <div class="flex justify-between border-t border-slate-200 pt-3 text-base"><dt class="font-bold">Customer Payable</dt><dd class="font-extrabold text-[#071f4d]">Rs. 20,000</dd></div>
      </dl>
    </div>
  </div>
</section>

<section id="warranty" class="mx-auto max-w-7xl px-4 py-14 sm:px-6">
  <div class="rounded-3xl bg-gradient-to-r from-[#071f4d] to-emerald-800 px-6 py-10 text-center text-white sm:px-10">
    <h2 class="text-3xl font-extrabold">Warranty Card Har Battery Ke Sath</h2>
    <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-blue-100">Invoice number, serial number ya phone number se warranty record foran mil jata hai — claim ke waqt koi pareshani nahi.</p>
  </div>
</section>

<section id="contact" class="mx-auto max-w-7xl px-4 pb-14 sm:px-6">
  <div class="card grid gap-6 p-6 sm:p-8 md:grid-cols-3">
    @if(\App\Models\Setting::companyAddress())<div><h3 class="font-bold text-[#071f4d]">Address</h3><p dir="auto" style="unicode-bidi:isolate" class="mt-2 text-sm leading-6 text-slate-600">{{ \App\Models\Setting::companyAddress() }}</p></div>@endif
    <div><h3 class="font-bold text-[#071f4d]">Phone / WhatsApp</h3>
      @if($settings['company_phone'])<p class="mt-2 text-sm text-slate-600">{{ $settings['company_phone'] }}</p>@endif
      @if($settings['company_whatsapp'])<p class="text-sm text-slate-600">{{ $settings['company_whatsapp'] }}</p>@endif
    </div>
    <div><h3 class="font-bold text-[#071f4d]">Staff Login</h3>
      <p class="mt-2 text-sm text-slate-600">Software sirf shop staff ke liye hai.</p>
      @auth<a href="{{ route('dashboard') }}" class="btn-navy mt-3">Dashboard kholen</a>
      @else<a href="{{ route('login') }}" class="btn-navy mt-3">Login karen</a>@endauth
    </div>
  </div>
</section>

<footer class="bg-[#04122e] py-6 text-center text-sm text-blue-200">
  <p class="font-semibold text-white">{{ $settings['company_name'] }}</p>
  @if(\App\Models\Setting::companyAddress())<p dir="auto" style="unicode-bidi:isolate" class="mt-1">{{ \App\Models\Setting::companyAddress() }}</p>@endif
</footer>
</body></html>
