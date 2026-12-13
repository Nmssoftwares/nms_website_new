@php($home = request()->routeIs('home') ? '' : route('home'))
<footer class="site-footer" id="site-footer">
  <div class="shell">
    <div class="footer-grid">
      <div>
        @include('landing.brand')
        <div class="footer-social">
          <a href="{{ config('branding.linkedin') }}" target="_blank" rel="noopener">LinkedIn <x-landing-icon name="arrow-up-right" /></a>
          <a href="https://www.instagram.com/nmssoftwares" target="_blank" rel="noopener">Instagram <x-landing-icon name="arrow-up-right" /></a>
        </div>
      </div>
      <div>
        <h2>Company</h2>
        <ul>
          <li><a href="{{ $home }}#about">About</a></li>
          <li><a href="{{ $home }}#portfolio">Portfolio</a></li>
          <li><a href="{{ $home }}#team">Team</a></li>
          <li><a href="{{ route('blog.index') }}">Blog</a></li>
          <li><a href="{{ $home }}#testimonials">Testimonials</a></li>
        </ul>
      </div>
      <div>
        <h2>Services</h2>
        <ul>
          <li><a href="{{ $home }}#service-1">Custom Software</a></li>
          <li><a href="{{ $home }}#service-2">Web Development</a></li>
          <li><a href="{{ $home }}#service-3">Mobile Apps</a></li>
          <li><a href="{{ $home }}#service-5">Data Analytics &amp; BI</a></li>
          <li><a href="{{ $home }}#service-7">AI &amp; Machine Learning</a></li>
        </ul>
      </div>
      <div>
        <h2>Get in touch</h2>
        <ul>
          <li><a href="mailto:info@nmssoftwares.com">info@nmssoftwares.com</a></li>
          <li><a href="tel:+919558488409">+91 95584 88409</a></li>
          <li><a href="{{ $home }}#contact">Contact us</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <small>&copy; {{ date('Y') }} {{ config('branding.name') }} All rights reserved.</small>
      <a href="#top">Back to top <x-landing-icon name="arrow-up" /></a>
    </div>
  </div>
</footer>
