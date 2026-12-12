@php
  $teamGroups = $employees->filter(fn ($member) => $member->category?->is_visible ?? true)
      ->groupBy(fn ($member) => $member->team_category_id ?? 0)
      ->sortBy(fn ($group) => $group->first()->category?->sort_order ?? 9999);
@endphp

<section class="band" id="team" aria-labelledby="team-title">
  <div class="shell">
    <div class="section-heading heading-with-link">
      <h2 id="team-title">Meet Our Team</h2>
      <a href="{{ route('team') }}" class="text-link">View full team <x-landing-icon name="arrow-right" /></a>
    </div>
    @if($teamGroups->isNotEmpty())
      <div class="team-groups">
        @foreach($teamGroups as $group)
          <div class="team-group">
            @if($category = $group->first()->category)<h3>{{ $category->name }}</h3>@endif
            <div class="team-grid">
              @foreach($group as $m)
                @include('team._card', ['m' => $m])
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>
