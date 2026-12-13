<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header is-over-hero" data-landing-header>
  <nav class="shell header-inner" aria-label="Main navigation">
    @include('landing.brand', ['variant' => 'white'])
    <button class="burger icon-button" type="button" aria-label="Toggle menu" aria-controls="navlinks" aria-expanded="false">
      <x-landing-icon name="menu" />
    </button>
    <div class="navlinks" id="navlinks">
      @foreach([
        ['home', 'home', 'Home'],
        ['about', 'about', 'About'],
        ['services', 'services', 'Services'],
        ['portfolio', 'portfolio', 'Portfolio'],
        ['team', 'team', 'Team'],
        ['blog.index', 'blog.*', 'Blog'],
      ] as [$route, $pattern, $label])
        <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($pattern)]) @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
      <a href="{{ route('contact') }}" class="button button-primary mobile-contact">Contact Us</a>
    </div>
    <a href="{{ route('contact') }}" class="button button-primary desktop-contact">Contact Us <x-landing-icon name="arrow-up-right" /></a>
  </nav>
</header>