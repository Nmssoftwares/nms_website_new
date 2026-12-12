<section class="band band-muted" id="about" aria-labelledby="about-title">
  <div class="shell split-layout">
    <div class="about-copy">
      <p class="eyebrow">About Us</p>
      <h2 id="about-title">Who We Are</h2>
      <p class="section-lead">NMS Softwares and Innovation India Pvt. Ltd. helps businesses build software, modernize systems, and turn survey data into reports they can act on.</p>
      <p>Our designers, engineers, and data specialists can own delivery from discovery through launch or work alongside your in-house team.</p>
      <ul class="check-list about-list">
        @foreach(['Custom Software Development', 'Websites & Web Applications', 'AI, Machine Learning & Data Science', 'End-to-End Digital Transformation'] as $capability)
          <li><x-landing-icon name="check" />{{ $capability }}</li>
        @endforeach
      </ul>
    </div>
    <div class="preview-surface analytics-surface">
      <figure class="mock-window">
        <figcaption class="mock-toolbar">
          <span class="window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
          <span>Survey Analytics</span>
          <span class="mock-label">Sample data</span>
        </figcaption>
        <div class="analytics-body">
          <div class="mock-metrics">
            <div><span>Responses</span><strong>1,248</strong></div>
            <div><span>Completion</span><strong>84%</strong></div>
            <div><span>Avg. rating</span><strong>4.6/5</strong></div>
          </div>
          <div class="mock-chart">
            <p>Response trend</p>
            <svg viewBox="0 0 360 118" preserveAspectRatio="none" role="img" aria-label="Illustrative survey responses trending upward over six weeks">
              <path d="M0 20h360M0 50h360M0 80h360M0 110h360" stroke="var(--border)" fill="none"/>
              <path d="m0 91 36-11 36 5 36-23 36 5 36-15 36 9 36-23 36 5 36-21 36-12v100H0Z" fill="var(--accent-soft)"/>
              <path d="m0 91 36-11 36 5 36-23 36 5 36-15 36 9 36-23 36 5 36-21 36-12" stroke="var(--accent)" stroke-width="2.5" vector-effect="non-scaling-stroke" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="chart-axis" aria-hidden="true"><span>Week 1</span><span>Week 3</span><span>Week 6</span></div>
          </div>
        </div>
      </figure>
    </div>
  </div>
</section>
