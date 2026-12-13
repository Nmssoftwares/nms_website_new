<section class="band how-work" id="how-we-work" aria-labelledby="how-work-title">
  <div class="shell">
    <div class="section-heading">
      <p class="eyebrow">How We Work</p>
      <h2 id="how-work-title">From first call to launch, a clear path</h2>
      <p class="section-lead">Every project follows the same four steps, so you always know what is happening and what comes next.</p>
    </div>

    <ol class="how-steps">
      @foreach([
        ['compass', 'Discovery', 'We learn your goals, workflows and constraints before writing a single line of code.', ['Workshops', 'Requirements']],
        ['layers', 'Planning', 'We agree on scope, milestones and a technology roadmap, so there are no surprises later.', ['Roadmap', 'Estimates']],
        ['code', 'Build & Test', 'We deliver in stages and check each one against your real workflows.', ['Sprints', 'Quality checks']],
        ['shield', 'Launch & Support', 'We deploy, document and hand over, then stay available for ongoing support.', ['Handover', 'Support']],
      ] as $index => [$icon, $title, $text, $tags])
        <li class="how-step">
          <span class="how-step-marker" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
          <div class="how-step-card">
            <span class="icon-tile"><x-landing-icon :name="$icon" /></span>
            <h3><span class="detail-count-label">Step {{ $index + 1 }}: </span>{{ $title }}</h3>
            <p>{{ $text }}</p>
            <ul class="how-step-tags">
              @foreach($tags as $tag)
                <li>{{ $tag }}</li>
              @endforeach
            </ul>
          </div>
        </li>
      @endforeach
    </ol>

    <div class="actions how-work-actions">
      <a href="{{ route('contact') }}" class="button button-primary">Start a project <x-landing-icon name="arrow-right" /></a>
      <a href="{{ route('services') }}" class="text-link">See what we build <x-landing-icon name="arrow-right" /></a>
    </div>
  </div>
</section>