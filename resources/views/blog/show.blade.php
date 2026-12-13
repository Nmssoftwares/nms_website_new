@extends('layouts.app')

@section('landing', 'true')
@section('title', $post->title . ' | ' . config('branding.name'))
@section('meta_description', $post->excerpt)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog-landing.css') }}?v={{ @filemtime(public_path('css/blog-landing.css')) }}">
@endpush

@php
  $postMeta = trim(($post->published_at?->format('F j, Y') ?? '') . ' · by ' . ($post->author ?? 'NMS Softwares'), ' ·');
@endphp

@section('content')
<main id="main-content" tabindex="-1">
  @include('landing.page-banner', [
    'title' => 'Blog',
    'heading' => $post->title,
    'lead' => $postMeta,
  ])

  <section class="band">
    <div class="shell">
      <article class="post-layout">
        @if($post->featuredImageUrl())
          <img class="post-cover" src="{{ $post->featuredImageUrl() }}" alt="{{ $post->title }}">
        @endif
        <div class="post-body">
          {!! $post->body_html !!}
        </div>
        <a href="{{ route('blog.index') }}" class="text-link post-back">← Back to all posts</a>
      </article>
    </div>
  </section>

  @if($relatedPosts->isNotEmpty())
  <section class="band band-muted" aria-labelledby="more-posts-title">
    <div class="shell">
      <div class="section-heading">
        <h2 id="more-posts-title">More posts</h2>
      </div>
      <div class="three-grid blog-grid">
        @foreach($relatedPosts as $related)
          <article class="content-card blog-card">
            @if($related->featuredImageUrl())
              <img class="blog-card-img" src="{{ $related->featuredImageUrl() }}" alt="{{ $related->title }}" loading="lazy">
            @endif
            @if($related->published_at)
              <time datetime="{{ $related->published_at->toDateString() }}">{{ $related->published_at->format('M j, Y') }}</time>
            @endif
            <h3>{{ $related->title }}</h3>
            @if($related->excerpt)<p>{{ $related->excerpt }}</p>@endif
            <a href="{{ route('blog.show', $related->slug) }}" class="text-link" aria-label="Read {{ $related->title }}">Read post <x-landing-icon name="arrow-right" /></a>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @include('landing.callout')
</main>
@endsection