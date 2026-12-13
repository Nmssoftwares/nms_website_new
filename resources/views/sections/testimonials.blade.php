@php
$testimonials = [
  ['name' => 'John Smith', 'initials' => 'JS', 'role' => 'Tech Innovations Ltd',
   'text' => 'NMS Softwares transformed our business with their innovative data solutions. Their expertise in AI and machine learning helped us make better decisions.'],
  ['name' => 'Sarah Johnson', 'initials' => 'SJ', 'role' => 'Digital Solutions Inc',
   'text' => 'Working with NMS Softwares was a game-changer. Their custom solutions streamlined our operations and boosted productivity by 40%.'],
  ['name' => 'Michael Chen', 'initials' => 'MC', 'role' => 'Global Systems Corp',
   'text' => 'The team at NMS Softwares is exceptional. Their attention to detail and commitment to delivering quality solutions is outstanding.'],
];
@endphp

<section class="band band-muted light-section" id="testimonials" aria-labelledby="testimonials-title">
  <img class="light-section-photo" src="{{ asset('images/backgrounds/client-feedback-daylight.webp') }}" alt="" width="1774" height="887" loading="lazy" decoding="async">
  <div class="shell">
    <div class="section-heading"><h2 id="testimonials-title">What Our Clients Say</h2></div>
    <div class="testimonials-layout">
      @foreach($testimonials as $testimonial)
        <figure @class(['quote-card', 'content-card quote-featured' => $loop->first, 'quote-secondary' => !$loop->first])>
          <blockquote>{{ $testimonial['text'] }}</blockquote>
          <figcaption>
            <span class="icon-tile" aria-hidden="true">{{ $testimonial['initials'] }}</span>
            <div><strong>{{ $testimonial['name'] }}</strong><span>{{ $testimonial['role'] }}</span></div>
          </figcaption>
        </figure>
      @endforeach
    </div>
  </div>
</section>
