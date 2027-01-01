<!doctype html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', setting('store.name'))</title>
<meta name="description" content="@yield('description', '')">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#14532D">
@yield('head')
@include('partials.gtm')
{{-- CSS is written into the page: no extra request before the first paint. Edit public/css/store.css as usual. --}}
<style>{!! inline_css('css/store.css') !!}</style>
@yield('styles')
{{-- Fonts (self-hosted): Hind Siliguri (Bangla + English), Poppins (English headings / numbers), and Noto Sans Bengali for "1" / "১" only.
     They load without blocking the first paint (system font shows until they arrive). --}}
<link href="{{ asset('fonts/fonts.css') }}?v={{ filemtime(public_path('fonts/fonts.css')) }}" rel="stylesheet" media="print" onload="this.media='all'">
<noscript><link href="{{ asset('fonts/fonts.css') }}?v={{ filemtime(public_path('fonts/fonts.css')) }}" rel="stylesheet"></noscript>
<link rel="icon" href="{{ asset(ltrim((string) setting('store.logo', 'images/hedaaya-logo.png'), '/')) }}">
</head>
<body>
@if($gtmNoscript = \App\Support\Gtm::id(request()))<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmNoscript }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
@yield('body')

<footer class="ftr">
  <div class="wrap">
    <nav class="ftr-links">
      <a href="{{ route('page', 'privacy') }}">Privacy Policy</a>
      <a href="{{ route('page', 'terms') }}">Terms</a>
      <a href="{{ route('page', 'refund') }}">Refund Policy</a>
    </nav>
    <p>Copyright © Hedaaya. All Rights Reserved.</p>
    <p class="tag">HEDAAYA <b>SCALP CARE</b> · BANGLADESH</p>
  </div>
</footer>
@yield('scripts')
</body>
</html>
