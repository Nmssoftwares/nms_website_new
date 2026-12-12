<section class="band" id="portfolio" aria-labelledby="portfolio-title">
  <div class="shell">
    @php($typesInUse = $projects->pluck('type')->unique())
    <div class="section-heading heading-with-link">
      <h2 id="portfolio-title">Selected Work</h2>
      @if($typesInUse->count() > 1)
        <div class="portfolio-filters" role="group" aria-label="Filter projects">
          <button type="button" class="button button-outline" data-project-filter="all" aria-pressed="true">All</button>
          @foreach(\App\Models\Project::TYPES as $value => $label)
            @if($typesInUse->contains($value))
              <button type="button" class="button button-outline" data-project-filter="{{ $value }}" aria-pressed="false">{{ $label }}</button>
            @endif
          @endforeach
        </div>
      @endif
    </div>
    @if($projects->isEmpty())
      <p>Ask us about work relevant to your business.</p>
      <a href="#contact" class="text-link">Discuss a project <x-landing-icon name="arrow-right" /></a>
    @else
      <div class="project-grid">
        @foreach($projects as $project)
          <article class="content-card project-card" data-project-type="{{ $project->type }}">
            @if($image = $project->cardImageUrl())
              <div class="project-media"><img src="{{ $image }}" alt="" width="800" height="450" loading="lazy" decoding="async"></div>
            @endif
            <div class="project-body">
              <p class="eyebrow">{{ $project->typeLabel() }} @if($project->category)&middot; {{ $project->category }}@endif</p>
              <h3>{{ $project->title }}</h3>
              @if($project->description)<p>{{ $project->description }}</p>@endif
              @if($project->techStackList())
                <ul class="project-stack" aria-label="Technologies">
                  @foreach($project->techStackList() as $tech)<li>{{ $tech }}</li>@endforeach
                </ul>
              @endif
              <div class="project-links">
                @if($project->website_url)
                  <a href="{{ $project->website_url }}" class="text-link" target="_blank" rel="noopener" aria-label="Visit {{ $project->title }} website">Visit website <x-landing-icon name="arrow-up-right" /></a>
                @endif
                <a href="#contact" class="text-link">Discuss a similar project <x-landing-icon name="arrow-right" /></a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>
