<section class="band light-section" id="what-we-do" aria-labelledby="work-title">
  <img class="light-section-photo" src="{{ asset('images/backgrounds/work-delivery-daylight.webp') }}" alt="" width="1774" height="887" loading="lazy" decoding="async">
  <div class="shell">
    <div class="section-heading">
      <h2 id="work-title">What We Do</h2>
    </div>
    <div class="three-grid work-grid">
      @foreach([
        ['layers', 'End-to-End Product Engineering', 'Design, build, test, and launch web and mobile products, with ongoing support after release.'],
        ['workflow', 'Enterprise Digital Transformation', 'Modernize legacy applications, connect data across systems, and automate manual workflows.'],
        ['users', 'Team Augmentation', 'Add engineers, designers, and data specialists who work directly with your delivery team.'],
      ] as [$icon, $title, $description])
        <article class="work-card">
          <span class="icon-tile"><x-landing-icon :name="$icon" /></span>
          <h3>{{ $title }}</h3>
          <p>{{ $description }}</p>
          <a href="{{ route('contact') }}" class="text-link" aria-label="Talk to us about {{ $title }}">Talk to us <x-landing-icon name="arrow-right" /></a>
        </article>
      @endforeach
    </div>
    <ul class="capability-tags" aria-label="Technical capabilities">
      @foreach(['Enterprise Mobility', 'AI & ML', 'Blockchain', 'DevOps', 'UI/UX Design', 'Web Development', 'Cloud Computing', 'Data Science', 'IoT Solutions'] as $tag)
        <li>{{ $tag }}</li>
      @endforeach
    </ul>
  </div>
</section>
