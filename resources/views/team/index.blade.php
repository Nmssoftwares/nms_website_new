@extends('layouts.app')

@section('landing', 'true')
@section('title', 'Our Team | ' . config('branding.name'))
@section('meta_description', 'Meet the project management, backend development and application development team at NMS Softwares.')

@php
  $groups = $categories->map(fn ($category) => [
      'key' => $category->slug,
      'name' => $category->name,
      'featured' => $category->is_featured,
      'members' => $category->employees,
  ]);
  if ($others->isNotEmpty()) {
      $groups->push([
          'key' => $categories->contains('slug', 'others') ? 'uncategorized' : 'others',
          'name' => $categories->isEmpty() ? 'Our Team' : 'More of Our Team',
          'featured' => false,
          'members' => $others,
      ]);
  }
@endphp

@section('content')
<main class="team-page" id="main-content" tabindex="-1">
  <section class="team-hero" aria-labelledby="team-page-title">
    <div class="shell">
      <nav class="team-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <x-landing-icon name="chevron-right" />
        <span aria-current="page">Team</span>
      </nav>
      <h1 id="team-page-title">Meet our team</h1>
      <p>The people who manage projects and build software at {{ config('branding.name') }}</p>
      <div class="actions hero-actions">
        @if($groups->isNotEmpty())
          <a href="#ourExperts" class="button button-primary">Explore the team <x-landing-icon name="arrow-right" /></a>
        @endif
        <a href="{{ route('home') }}#contact-form" class="button button-outline">Get in touch</a>
      </div>
    </div>
  </section>

  <section class="band band-muted team-directory" id="ourExperts" aria-labelledby="nextSection">
    <div class="shell">
      <div class="section-heading heading-with-link">
        <h2 id="nextSection">Team directory</h2>
        @if($groups->count() > 1)
          <nav class="team-directory-nav" aria-label="Team groups">
            @foreach($groups as $group)
              <a class="button button-outline" href="#team-{{ $group['key'] }}{{ $group['featured'] ? '' : '-members' }}">{{ $group['name'] }}</a>
            @endforeach
          </nav>
        @endif
      </div>

      @forelse($groups as $group)
        @php
          $lead = $group['featured'] ? $group['members']->first() : null;
          $members = $lead ? $group['members']->slice(1) : $group['members'];
        @endphp
        <section class="team-directory-group" aria-labelledby="team-group-title-{{ $group['key'] }}"
          id="team-{{ $group['key'] }}{{ $lead ? '' : '-members' }}">
          <h3 id="team-group-title-{{ $group['key'] }}">{{ $group['name'] }}</h3>
          @if($lead)
            @include('team._card', ['m' => $lead, 'directory' => true, 'featured' => true])
          @endif
          @if($members->isNotEmpty())
            <div class="team-profile-grid" @if($lead) id="team-{{ $group['key'] }}-members" @endif>
              @foreach($members as $m)
                @include('team._card', ['m' => $m, 'directory' => true])
              @endforeach
            </div>
          @endif
        </section>
      @empty
        <p>Team profiles will be available here soon.</p>
      @endforelse
    </div>
  </section>

  <section class="band" aria-labelledby="team-contact-title">
    <div class="shell closing-banner">
      <div>
        <h2 id="team-contact-title">Talk to our team</h2>
        <p>Tell us what you’re building and where you need support.</p>
      </div>
      <div class="actions">
        <a href="{{ route('home') }}#contact-form" class="button button-white">Discuss a project <x-landing-icon name="arrow-right" /></a>
        <a href="mailto:info@nmssoftwares.com" class="button button-on-blue"><x-landing-icon name="mail" /> Email us</a>
      </div>
    </div>
  </section>
</main>
@endsection
