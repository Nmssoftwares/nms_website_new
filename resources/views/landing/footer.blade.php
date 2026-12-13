@include('sections.ticker', [
  'tickerClass' => 'ticker--dark ticker--big ticker--reverse',
  'tickerItems' => ['Innovation That Delivers', 'Engineering. Software. AI.', 'Let us Build Together', 'Smarter Technology Solutions'],
])
<footer class="site-footer" id="site-footer">
  <div class="shell">
    <div class="footer-grid">
      <div>
        @include('landing.brand', ['variant' => 'white'])
        <div class="footer-social">
          <a href="{{ config('branding.linkedin') }}" target="_blank" rel="noopener">LinkedIn <x-landing-icon name="arrow-up-right" /></a>
          <a href="https://www.instagram.com/nmssoftwares" target="_blank" rel="noopener">Instagram <x-landing-icon name="arrow-up-right" /></a>
        </div>
      </div>
      <div>
        <h2>Company</h2>
        <ul>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
          <li><a href="{{ route('team') }}">Team</a></li>
          <li><a href="{{ route('blog.index') }}">Blog</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </div>
      <div>
        <h2>Services</h2>
        <ul>
          <li><a href="{{ route('services') }}#service-1">Custom Software</a></li>
          <li><a href="{{ route('services') }}#service-2">Web Development</a></li>
          <li><a href="{{ route('services') }}#service-3">Mobile Apps</a></li>
          <li><a href="{{ route('services') }}#service-5">Data Analytics &amp; BI</a></li>
          <li><a href="{{ route('services') }}#service-7">AI &amp; Machine Learning</a></li>
        </ul>
      </div>
      <div>
        <h2>Get in touch</h2>
        <ul>
          <li><a href="mailto:info@nmssoftwares.com">info@nmssoftwares.com</a></li>
          <li><a href="tel:+919558488409">+91 95584 88409</a></li>
          <li><a href="{{ route('contact') }}">Contact us</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <small>&copy; {{ date('Y') }} {{ config('branding.name') }} All rights reserved.</small>
      <a href="#top">Back to top <x-landing-icon name="arrow-up" /></a>
    </div>
  </div>
</footer>
@unless(request()->routeIs('contact'))
<div class="mobile-cta" aria-label="Quick contact">
  <a href="tel:+919558488409" class="button button-outline"><x-landing-icon name="phone" /> Call</a>
  <a href="{{ route('contact') }}" class="button button-primary">Get a quote <x-landing-icon name="arrow-right" /></a>
</div>
@endunless
<a href="#top" class="to-top" data-to-top aria-label="Back to top"><x-landing-icon name="arrow-up" /></a>