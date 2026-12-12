<section class="band band-muted" id="blog" aria-labelledby="blog-title">
  <div class="shell">
    <div class="section-heading heading-with-link">
      <div>
        <h2 id="blog-title">From the Blog</h2>
        @if($latestPosts->isNotEmpty())<p class="section-lead">Notes on software engineering, data systems, and automation.</p>@endif
      </div>
      <a href="{{ route('blog.index') }}" class="text-link">View all posts <x-landing-icon name="arrow-right" /></a>
    </div>
    @if($latestPosts->isNotEmpty())
      <div class="three-grid blog-grid">
        @foreach($latestPosts as $post)
          <article class="content-card blog-card">
            @if($post->published_at)<time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>@endif
            <h3>{{ $post->title }}</h3>
            @if($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
            <a href="{{ route('blog.show', $post->slug) }}" class="text-link" aria-label="Read {{ $post->title }}">Read post <x-landing-icon name="arrow-right" /></a>
          </article>
        @endforeach
      </div>
    @endif
  </div>
</section>
