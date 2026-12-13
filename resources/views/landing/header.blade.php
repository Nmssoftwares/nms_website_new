@php($home = request()->routeIs('home') ? '' : route('home'))
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header" data-landing-header>
  <nav class="shell header-inner" aria-label="Main navigation">
    @include('landing.brand')
    <button class="burger icon-button" type="button" aria-label="Toggle menu" aria-controls="navlinks" aria-expanded="false">
      <x-landing-icon name="menu" />
    </button>
    <div class="navlinks" id="navlinks">
      <a href="{{ $home }}#about">About</a>
      <a href="{{ $home }}#services">Services</a>
      <a href="{{ $home }}#portfolio">Portfolio</a>
      <a href="{{ $home }}#team">Team</a>
      <a href="{{ $home }}#blog">Blog</a>
      <a href="{{ $home }}#contact" class="button button-primary mobile-contact">Contact Us</a>
    </div>
    <a href="{{ $home }}#contact" class="button button-primary desktop-contact">Contact Us <x-landing-icon name="arrow-up-right" /></a>
  </nav>
</header>
