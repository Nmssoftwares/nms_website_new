@extends('layouts.app')

@section('landing', 'true')
@section('title', 'Blog | ' . config('branding.name'))
@section('meta_description', 'Notes on GenAI, cybersecurity and robotics from the NMS Softwares team.')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog-landing.css') }}?v={{ @filemtime(public_path('css/blog-landing.css')) }}">
@endpush

@section('content')
<main id="main-content" tabindex="-1">
  @include('landing.page-banner', [
    'title' => 'Blog',
    'heading' => 'From the blog',
    'lead' => 'Writing on GenAI, cybersecurity and robotics from the NMS Softwares team.',
  ])

  <section class="band band-muted" aria-label="Blog posts">
    <div class="shell">
      @if($posts->isNotEmpty())
        <div class="three-grid blog-grid">
          @foreach($posts as $post)
            <article class="content-card blog-card">
              @if($post->featuredImageUrl())
                <img class="blog-card-img" src="{{ $post->featuredImageUrl() }}" alt="{{ $post->title }}" loading="lazy">
              @endif
              @if($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>
              @endif
              <h3>{{ $post->title }}</h3>
              @if($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
              <a href="{{ route('blog.show', $post->slug) }}" class="text-link" aria-label="Read {{ $post->title }}">Read post <x-landing-icon name="arrow-right" /></a>
            </article>
          @endforeach
        </div>
        {{ $posts->links('landing.pagination') }}
      @else
        <p class="blog-empty">No posts have been published yet. Please check back soon.</p>
      @endif
    </div>
  </section>

  @include('landing.callout')
</main>
@endsection