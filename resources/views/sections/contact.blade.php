<section class="band contact-section" id="contact" aria-labelledby="contact-title">
  <img class="contact-backdrop" src="{{ asset('images/backgrounds/contact-engineering-daylight.webp') }}" alt="" width="1774" height="887" loading="lazy" decoding="async">
  <div class="shell contact-layout">
    <div class="contact-copy">
      <h2 id="contact-title">Contact Us</h2>
      <p class="section-lead">Tell us what you’re building, what needs to change, and where you need support.</p>
      <ul class="contact-methods">
        <li><a href="mailto:info@nmssoftwares.com"><span class="icon-tile"><x-landing-icon name="mail" /></span><span><small>Email us</small><strong>info@nmssoftwares.com</strong></span></a></li>
        <li><a href="tel:+919558488409"><span class="icon-tile"><x-landing-icon name="phone" /></span><span><small>Call us</small><strong>+91 95584 88409</strong></span></a></li>
      </ul>
      <div class="delivery-summary">
        <h3>How We Deliver</h3>
        <ol class="delivery-steps">
          <li><strong>Discovery</strong><p>Understand your goals, workflows, and constraints.</p></li>
          <li><strong>Scope</strong><p>Agree on deliverables, milestones, and what success looks like.</p></li>
          <li><strong>Build &amp; Test</strong><p>Deliver in stages and validate against real workflows.</p></li>
          <li><strong>Launch &amp; Handover</strong><p>Deploy, document, and agree on ongoing support.</p></li>
        </ol>
      </div>
    </div>

    <form class="contact-form" id="contact-form" aria-labelledby="contact-form-title" tabindex="-1" method="POST" action="{{ route('contact.store') }}" data-token-url="{{ route('contact.token') }}">
      @csrf
      <h3 id="contact-form-title">Project Inquiry</h3>

      @if(session('contact_success'))
        <div class="contact-ok" role="status">{{ session('contact_success') }}</div>
      @endif

      {{-- Filled in by main.js when the form is sent without reloading the page --}}
      <div class="contact-ok{{ $errors->any() ? ' is-error' : '' }}" id="cf-status" role="status" @if(! $errors->any()) hidden @endif>@if($errors->any()) Please correct the fields below and try again. @endif</div>

      <input type="text" name="company_site_check" class="contact-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

      <div class="row2">
        <div class="field">
          <label for="c-name">Name</label>
          <input id="c-name" maxlength="120" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="c-name-error" @enderror type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required>
          @error('name')<div class="err" id="c-name-error" data-contact-error>{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="c-email">Email</label>
          <input id="c-email" maxlength="190" autocomplete="email" @error('email') aria-invalid="true" aria-describedby="c-email-error" @enderror type="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" required>
          @error('email')<div class="err" id="c-email-error" data-contact-error>{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="row2">
        <div class="field">
          <label for="c-phone">Phone (optional)</label>
          <input id="c-phone" maxlength="40" autocomplete="tel" @error('phone') aria-invalid="true" aria-describedby="c-phone-error" @enderror type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 ...">
          @error('phone')<div class="err" id="c-phone-error" data-contact-error>{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="c-service">Service</label>
          <select id="c-service" @error('service') aria-invalid="true" aria-describedby="c-service-error" @enderror name="service">
            <option value="">Select a service</option>
            <optgroup label="Embedded Systems Engineering">
              @foreach($engineeringServices as $service)
                <option value="{{ $service['title'] }}" @selected(old('service') === $service['title'])>{{ $service['title'] }}</option>
              @endforeach
            </optgroup>
            <optgroup label="Software &amp; Digital Services">
              @foreach($services as [, $svc])
                <option value="{{ $svc }}" @selected(old('service', request('service')) === $svc)>{{ $svc }}</option>
              @endforeach
            </optgroup>
          </select>
          @error('service')<div class="err" id="c-service-error" data-contact-error>{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="field">
        <label for="c-message">Message</label>
        <textarea id="c-message" maxlength="5000" @error('message') aria-invalid="true" aria-describedby="c-message-error" @enderror name="message" placeholder="Tell us about your idea..." required>{{ old('message') }}</textarea>
        @error('message')<div class="err" id="c-message-error" data-contact-error>{{ $message }}</div>@enderror
      </div>

      <button type="submit" class="button button-primary cf-btn">Send message</button>
    </form>
  </div>
</section>
