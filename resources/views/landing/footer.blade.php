<footer class="site-footer" id="site-footer">
  <div class="shell">
    <div class="footer-grid">
      <div>
        <a href="{{ route('home') }}" class="wordmark" aria-label="NMS Softwares home">
          <img src="{{ $landingLogo ?? asset('logo.png') }}" alt="" width="46" height="38">
          <span>NMS Softwares</span>
        </a>
        <p>NMS Softwares and Innovation India Pvt. Ltd.</p>
        <div class="footer-social">
          <a href="https://www.linkedin.com/company/nms-softwares-and-innovation-india-pvt-ltd/" target="_blank" rel="noopener">LinkedIn <x-landing-icon name="arrow-up-right" /></a>
          <a href="https://www.instagram.com/nmssoftwares" target="_blank" rel="noopener">Instagram <x-landing-icon name="arrow-up-right" /></a>
        </div>
      </div>
      <div>
        <h2>Company</h2>
        <ul>
          <li><a href="#about">About</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="{{ route('team') }}">Team</a></li>
          <li><a href="{{ route('blog.index') }}">Blog</a></li>
          <li><a href="#testimonials">Testimonials</a></li>
        </ul>
      </div>
      <div>
        <h2>Services</h2>
        <ul>
          <li><a href="#service-1" data-show-service="0">Custom Software</a></li>
          <li><a href="#service-2" data-show-service="1">Web Development</a></li>
          <li><a href="#service-3" data-show-service="2">Mobile Apps</a></li>
          <li><a href="#service-5" data-show-service="4">Data Analytics &amp; BI</a></li>
          <li><a href="#service-7" data-show-service="6">AI &amp; Machine Learning</a></li>
        </ul>
      </div>
      <div>
        <h2>Get in touch</h2>
        <ul>
          <li><a href="mailto:info@nmssoftwares.com">info@nmssoftwares.com</a></li>
          <li><a href="tel:+919558488409">+91 95584 88409</a></li>
          <li><a href="#contact">Contact us</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <small>&copy; {{ date('Y') }} NMS Softwares and Innovation India Pvt. Ltd. All rights reserved.</small>
      <a href="#top">Back to top <x-landing-icon name="arrow-up" /></a>
    </div>
  </div>
</footer>
