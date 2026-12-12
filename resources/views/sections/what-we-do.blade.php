<section class="band" id="what-we-do" aria-labelledby="work-title">
  <div class="shell">
    <div class="section-heading">
      <h2 id="work-title">What We Do</h2>
    </div>
    <div class="three-grid">
      @foreach([
        ['layers', 'End-to-End Product Engineering', 'Design, build, test, and launch web and mobile products, with ongoing support after release.'],
        ['workflow', 'Enterprise Digital Transformation', 'Modernize legacy applications, connect data across systems, and automate manual workflows.'],
        ['users', 'Team Augmentation', 'Add engineers, designers, and data specialists who work directly with your delivery team.'],
      ] as $index => [$icon, $title, $description])
        <article class="content-card work-card">
          <div class="work-card-top">
            <span class="icon-tile"><x-landing-icon :name="$icon" /></span>
            <span class="card-number" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
          </div>
          <h3>{{ $title }}</h3>
          <p>{{ $description }}</p>
          <a href="#contact" class="text-link" aria-label="Talk to us about {{ $title }}">Talk to us <x-landing-icon name="arrow-right" /></a>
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
