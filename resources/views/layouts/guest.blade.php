{{--
  Layout halaman tamu (login / lupa password): form di kiri, panel animasi di kanan.
  Teks & chip panel kanan diatur di config/ui.php → 'hero'.
    @extends('layouts.guest')  @section('title','Masuk')  @section('content') ...form... @endsection
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <x-ui.head :title="trim($__env->yieldContent('title', config('ui.name')))" :charts="false" />
    <style>
        .hero{background:
            radial-gradient(800px 480px at 85% 8%, color-mix(in srgb,var(--b400) 22%,transparent), transparent 60%),
            radial-gradient(700px 500px at 5% 95%, rgba(163,230,53,.10), transparent 60%),
            linear-gradient(180deg,var(--b800) 0%,var(--b900) 55%,var(--b950) 100%);}
        .hero::before{content:"";position:absolute;inset:0;
            background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px);
            background-size:44px 44px;mask-image:radial-gradient(circle at 50% 45%,#000 0%,transparent 70%);}
        .ghost{position:absolute;bottom:-120px;width:54px;height:70px;border-radius:8px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);animation:rise linear infinite;opacity:0}
        .ghost::before,.ghost::after{content:"";position:absolute;left:9px;right:9px;height:4px;border-radius:3px;background:rgba(255,255,255,.25)}
        .ghost::before{top:14px}.ghost::after{top:26px;right:20px}
        @keyframes rise{0%{transform:translateY(0) rotate(0);opacity:0}12%{opacity:.9}100%{transform:translateY(-115vh) rotate(38deg);opacity:0}}
        .scene{position:relative;width:310px;height:400px}
        .page{position:absolute;inset:0;border-radius:22px;background:#fff;box-shadow:0 40px 80px -30px rgba(0,0,0,.7)}
        .pg-back{translate:-38px 20px;rotate:-9deg;background:var(--b300);opacity:.55;animation:fly 1s .1s cubic-bezier(.2,.8,.2,1) both,bob 7s 1.2s ease-in-out infinite}
        .pg-mid{translate:30px 10px;rotate:6deg;background:var(--b200);opacity:.8;animation:fly 1s .25s cubic-bezier(.2,.8,.2,1) both,bob 6s 1.3s ease-in-out infinite reverse}
        .pg-front{padding:26px;overflow:hidden;animation:fly 1s .4s cubic-bezier(.2,.8,.2,1) both,bob 6.5s 1.4s ease-in-out infinite}
        @keyframes fly{from{opacity:0;transform:translateY(90px) scale(.88)}}
        @keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
        .pg-head{display:flex;align-items:center;gap:10px;margin-bottom:18px}
        .pg-logo{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--b500),#22c55e);display:grid;place-items:center;color:#fff}
        .ln{height:9px;border-radius:6px;background:#e2e8f0;margin-top:13px;transform-origin:left;animation:write 7s ease-in-out infinite;animation-delay:calc(var(--i)*.14s)}
        .ln.strong{background:var(--b500);height:12px}
        .ln.soft{background:var(--b200)}
        @keyframes write{0%{transform:scaleX(0)}28%,92%{transform:scaleX(1)}100%{transform:scaleX(0)}}
        .beam{position:absolute;left:0;right:0;height:70px;top:-70px;z-index:3;pointer-events:none;background:linear-gradient(to bottom,transparent,color-mix(in srgb,var(--b500) 22%,transparent));border-bottom:2px solid color-mix(in srgb,var(--b500) 80%,transparent);animation:scan 7s ease-in-out infinite}
        @keyframes scan{0%{top:-70px;opacity:0}4%{opacity:1}36%{top:100%;opacity:1}40%,100%{top:100%;opacity:0}}
        .sig{position:absolute;left:26px;bottom:38px;width:130px}
        .sig path{fill:none;stroke:var(--b600);stroke-width:3;stroke-linecap:round;stroke-dasharray:280;stroke-dashoffset:280;animation:sign 7s ease-in-out infinite}
        .sig-line{position:absolute;left:26px;bottom:30px;width:140px;height:2px;background:#cbd5e1}
        @keyframes sign{0%,42%{stroke-dashoffset:280}56%,92%{stroke-dashoffset:0}100%{stroke-dashoffset:280}}
        .stamp{position:absolute;right:16px;bottom:26px;width:118px;height:118px;border:4px solid #10b981;border-radius:50%;color:#059669;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;text-align:center;font-weight:800;font-size:10px;letter-spacing:.1em;background:rgba(16,185,129,.07);rotate:-14deg;opacity:0;animation:stamp 7s ease-in infinite}
        .stamp::before{content:"";position:absolute;inset:6px;border:1.5px dashed #10b981;border-radius:50%}
        @keyframes stamp{0%,60%{opacity:0;transform:scale(2.6)}66%{opacity:1;transform:scale(.9)}69%{transform:scale(1.05)}72%,92%{opacity:.95;transform:scale(1)}100%{opacity:0;transform:scale(1)}}
        .chip{position:absolute;display:flex;align-items:center;gap:8px;padding:9px 14px;border-radius:14px;color:#fff;font-size:12px;font-weight:600;background:rgba(255,255,255,.1);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.22);box-shadow:0 12px 30px -12px rgba(0,0,0,.5);animation:float 6s ease-in-out infinite;white-space:nowrap}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
        .form-in{animation:formin .8s .2s cubic-bezier(.2,.8,.2,1) both}
        @keyframes formin{from{opacity:0;transform:translateY(18px)}}
        @media (prefers-reduced-motion:reduce){*{animation:none!important}.stamp{opacity:.95}.ln{transform:none}.sig path{stroke-dashoffset:0}}
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
<div class="min-h-screen lg:grid lg:grid-cols-[1fr_1.1fr]">

    {{-- PANEL KIRI: FORM --}}
    <main class="relative flex min-h-screen items-center justify-center px-6 py-10 sm:px-12"
          style="background:radial-gradient(600px 300px at 100% 0%,color-mix(in srgb,var(--b500) 10%,transparent),transparent 70%),radial-gradient(500px 300px at 0% 100%,rgba(16,185,129,.08),transparent 70%)">
        <div class="form-in w-full max-w-md">
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <div class="grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-brand-700 to-brand-500 text-white"><i data-lucide="{{ config('ui.icon') }}" class="h-6 w-6"></i></div>
                <div class="text-xl font-extrabold">{{ config('ui.name') }}</div>
                <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-bold text-brand-600 ring-1 ring-brand-200">{{ config('ui.version') }}</span>
            </div>
            @yield('content')
            <p class="mt-10 text-center text-xs text-slate-400">{{ config('ui.name') }} {{ config('ui.version') }} · © {{ date('Y') }}</p>
        </div>
    </main>

    {{-- PANEL KANAN: ANIMASI --}}
    <section class="hero relative hidden flex-col justify-between overflow-hidden p-12 text-white lg:flex">
        @foreach ([[8,16,0],[22,21,5],[38,14,2],[55,19,8],[70,23,3],[85,17,10],[93,20,6]] as [$left, $dur, $delay])
            <span class="ghost" style="left:{{ $left }}%;animation-duration:{{ $dur }}s;animation-delay:-{{ $delay }}s"></span>
        @endforeach

        <header class="relative z-10 flex items-center gap-3">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-white/15 ring-1 ring-white/30 backdrop-blur"><i data-lucide="{{ config('ui.icon') }}" class="h-6 w-6"></i></div>
            <div class="leading-tight">
                <div class="text-xl font-extrabold tracking-wide">{{ config('ui.name') }}</div>
                <div class="text-[11px] text-brand-200">{{ config('ui.tagline') }}</div>
            </div>
            <span class="ml-3 inline-flex items-center gap-2 rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-300 ring-1 ring-emerald-300/40">
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-300"></span></span>
                {{ config('ui.version') }}
            </span>
        </header>

        <div class="relative z-10 flex flex-1 items-center justify-center">
            <div class="scene">
                <div class="page pg-back"></div>
                <div class="page pg-mid"></div>
                <div class="page pg-front">
                    <div class="beam"></div>
                    <div class="pg-head">
                        <div class="pg-logo"><i data-lucide="file-text" class="h-5 w-5"></i></div>
                        <div><div class="ln strong" style="--i:0;width:120px;margin:0"></div><div class="ln soft" style="--i:1;width:70px;margin-top:7px;height:7px"></div></div>
                    </div>
                    <div class="ln" style="--i:2;width:100%"></div><div class="ln" style="--i:3;width:92%"></div><div class="ln" style="--i:4;width:97%"></div><div class="ln soft" style="--i:5;width:60%"></div>
                    <div class="ln" style="--i:6;width:100%;margin-top:24px"></div><div class="ln" style="--i:7;width:88%"></div><div class="ln" style="--i:8;width:94%"></div><div class="ln soft" style="--i:9;width:45%"></div>
                    <div class="sig-line"></div>
                    <svg class="sig" viewBox="0 0 130 44"><path d="M4 32 C 14 4, 26 4, 30 26 S 46 38, 56 16 S 78 10, 84 30 S 106 34, 124 12"/></svg>
                    <div class="stamp"><i data-lucide="badge-check" class="h-6 w-6"></i><span>{{ config('ui.hero.stamp') }}</span><span class="text-[8px] opacity-70">{{ config('ui.name') }}</span></div>
                </div>
                @foreach (config('ui.hero.chips', []) as $i => $c)
                    <div class="chip" style="{{ $c['pos'] }};animation-delay:-{{ $i * 1.5 }}s"><i data-lucide="{{ $c['icon'] }}" class="h-4 w-4 {{ $c['color'] }}"></i>{{ $c['label'] }}</div>
                @endforeach
            </div>
        </div>

        <footer class="relative z-10 max-w-md">
            <h2 class="text-3xl font-extrabold leading-tight">{!! config('ui.hero.title') !!}</h2>
            <p class="mt-3 text-sm leading-relaxed text-brand-200">{{ config('ui.hero.text') }}</p>
        </footer>
    </section>
</div>
<x-ui.dialogs />
<script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
@stack('scripts')
</body>
</html>
