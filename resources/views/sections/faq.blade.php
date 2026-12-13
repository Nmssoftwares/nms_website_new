@php
  $faqs = $faqs ?? [
    ['What services does NMS Softwares offer?',
      'We do embedded systems engineering (firmware, PCB design, embedded Linux, industrial IoT, EV charging, camera and image processing, motor control and robotics) as well as custom software, websites, mobile apps, IT consulting, data analytics, cloud solutions and AI.'],
    ['How does a project work with you?',
      'Every project follows four steps. We start with discovery to understand your goals and constraints, then agree on scope and milestones. We build and test in stages against your real workflows, and finish with launch, documentation and a handover where we agree on ongoing support.'],
    ['Can you work alongside our in-house team?',
      'Yes. We can own delivery from discovery through launch, or add engineers, designers and data specialists who work directly with your team.'],
    ['Do you build websites and mobile apps as well as embedded systems?',
      'Yes. Alongside embedded firmware and hardware work, we build responsive websites, web applications, e-commerce solutions, and iOS, Android and cross-platform apps.'],
    ['How do I start a project or ask for a quote?',
      'Send us a message from the Contact page and tell us what you are building, what needs to change and where you need support. You can also call or email us. We will get back to you.'],
    ['Do you provide support after launch?',
      'Yes. Handover includes deployment and documentation, and we agree on ongoing support with you. We also offer app maintenance and support as a service.'],
  ];

  $faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($faqs)->map(fn ($faq) => [
      '@type' => 'Question',
      'name' => $faq[0],
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
    ])->all(),
  ];
@endphp
<section class="band faq" id="faq" aria-labelledby="faq-title">
  <div class="shell faq-layout">
    <div class="faq-intro">
      <p class="eyebrow">FAQ</p>
      <h2 id="faq-title">Questions we hear often</h2>
      <p class="section-lead">Quick answers about our services, how we work, and how to get started.</p>
      <div class="faq-help">
        <h3>Still have a question?</h3>
        <p>Send us a message and we will get back to you.</p>
        <a href="{{ route('contact') }}" class="button button-primary">Contact us <x-landing-icon name="arrow-right" /></a>
        <a href="tel:+919558488409" class="text-link"><x-landing-icon name="phone" /> +91 95584 88409</a>
      </div>
    </div>

    <div class="faq-list">
      @foreach($faqs as [$question, $answer])
        <details class="faq-item" name="faq" @if($loop->first) open @endif>
          <summary>
            <span>{{ $question }}</span>
            <span class="faq-icon" aria-hidden="true"></span>
          </summary>
          <div class="faq-body"><p>{{ $answer }}</p></div>
        </details>
      @endforeach
    </div>
  </div>
  <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
</section>a