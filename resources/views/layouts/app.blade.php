<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'NMS Softwares — GenAI, Cybersecurity & Engineering')</title>
<meta name="description" content="@yield('meta_description', 'NMS Softwares and Innovation India Pvt. Ltd. — GenAI, cybersecurity and engineering solutions for healthcare, robotics and enterprise.')">
@hasSection('landing')
<link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
<link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
<link rel="stylesheet" href="{{ asset('css/landing-b.css') }}?v={{ @filemtime(public_path('css/landing-b.css')) }}">
<link rel="stylesheet" href="{{ asset('css/hero-glass.css') }}?v={{ @filemtime(public_path('css/hero-glass.css')) }}">
@else
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ @filemtime(public_path('css/theme.css')) }}">
<link rel="stylesheet" href="{{ asset('css/footer.css') }}?v={{ @filemtime(public_path('css/footer.css')) }}">
@endif
@stack('styles')
@yield('head')
@sectionMissing('landing')
  @include('partials.theme')
@endif
</head>
<body id="top">
<div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>

@include($__env->hasSection('landing') ? 'landing.header' : 'partials.header')

@yield('content')

@include($__env->hasSection('landing') ? 'landing.footer' : 'partials.footer')

@stack('vendor-scripts')
@hasSection('landing')
<script src="{{ asset('js/landing.js') }}?v={{ filemtime(public_path('js/landing.js')) }}" defer></script>
@endif
<script src="{{ asset('js/main.js') }}?v={{ @filemtime(public_path('js/main.js')) }}" defer></script>
@guest
<script>window.NMS_TRACK={url:"{{ route('track') }}",token:"{{ csrf_token() }}"};</script>
<script src="{{ asset('js/track.js') }}?v={{ @filemtime(public_path('js/track.js')) }}" defer></script>
@endguest
@yield('scripts')
</body>
</html>