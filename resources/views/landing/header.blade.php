<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
  <nav class="shell header-inner" aria-label="Main navigation">
    <a href="{{ route('home') }}" class="wordmark" aria-label="NMS Softwares home">
      <img src="{{ $landingLogo ?? asset('logo.png') }}" alt="" width="46" height="38">
      <span>NMS Softwares</span>
    </a>
    <button class="burger icon-button" type="button" aria-label="Toggle menu" aria-controls="navlinks" aria-expanded="false">
      <x-landing-icon name="menu" />
    </button>
    <div class="navlinks" id="navlinks">
      <a href="#about">About</a>
      <a href="#services">Services</a>
      <a href="#portfolio">Portfolio</a>
      <a href="{{ route('team') }}">Team</a>
      <a href="#blog">Blog</a>
      <a href="#contact" class="button button-primary mobile-contact">Contact Us</a>
    </div>
    <a href="#contact" class="button button-primary desktop-contact">Contact Us <x-landing-icon name="arrow-up-right" /></a>
  </nav>
</header>
