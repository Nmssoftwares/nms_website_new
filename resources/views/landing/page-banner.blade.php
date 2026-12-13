<section class="page-banner" aria-labelledby="page-title">
  <div class="shell">
    <nav class="page-banner-crumbs" aria-label="Breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <x-landing-icon name="chevron-right" />
      <span aria-current="page">{{ $title }}</span>
    </nav>
    <p class="eyebrow">{{ $eyebrow ?? $title }}</p>
    <h1 id="page-title">{{ $heading ?? $title }}</h1>
    @isset($lead)
      <p class="page-banner-lead">{{ $lead }}</p>
    @endisset
  </div>
</section>