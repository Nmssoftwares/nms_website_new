<section class="hero-b" aria-labelledby="hero-title" data-hero-b>
  <div class="hero-b-bg" aria-hidden="true">
    <span class="hb-aurora hb-a1"></span>
    <span class="hb-aurora hb-a2"></span>
    <span class="hb-aurora hb-a3"></span>
    <div class="hb-floor"></div>
    <div class="hb-particles">
      @foreach([[8,2,0],[16,3,2],[24,2,5],[33,4,1],[41,2,7],[50,3,3],[58,2,6],[66,4,2],[74,2,4],[82,3,8],[90,2,1],[12,3,9],[46,2,10],[70,3,11],[28,4,12]] as [$x, $s, $d])
        <i style="--x:{{ $x }}%;--s:{{ $s }}px;--d:{{ $d }}s"></i>
      @endforeach
    </div>
  </div>

  <div class="shell hero-b-layout">
    <div class="hero-b-copy">
      <p class="hero-b-tag">Web · Mobile · AI · Embedded</p>
      <h1 id="hero-title">Transforming Ideas <span>Into Digital Reality</span></h1>
      <p class="hero-b-lead">We develop embedded firmware and software, integrate hardware, and build custom web and mobile applications. We also use data science and AI to turn survey data into reports and insights.</p>
      <div class="actions hero-b-actions">
        <a href="{{ route('contact') }}" class="button button-primary">Start a project <x-landing-icon name="arrow-right" /></a>
        <a href="{{ route('services') }}" class="button button-outline">View our services</a>
        <a href="{{ route('portfolio') }}" class="text-link">See our work <x-landing-icon name="arrow-right" /></a>
      </div>
    </div>

    <div class="hero-b-visual" data-hero-tilt aria-hidden="true">
      <div class="hb-scene">
        <div class="hb-glow"></div>
        <div class="hb-ground"></div>
        <span class="hb-orbit hb-o1"></span>
        <span class="hb-orbit hb-o2"></span>

        <svg class="hb-flow" viewBox="0 0 100 90">
          <path class="hb-flow-line" d="M31 80 C42 92 58 92 71 78"/>
          <circle class="hb-flow-dot" r="1.5"><animateMotion dur="3.2s" repeatCount="indefinite" path="M31 80 C42 92 58 92 71 78"/></circle>
        </svg>

        <div class="hb-layer hb-l-window" style="--z:0px; --depth:8; --in:0s">
          <span class="hb-shadow" style="--d:0s"></span>
          <div class="hb-card hb-window hb-float" style="--d:0s">
            <div class="hb-bar">
              <span class="hb-dots"><i></i><i></i><i></i></span>
              <span class="hb-url">nms.app/dashboard</span>
            </div>
            <div class="hb-win-body">
              <div class="hb-side"><i></i><i></i><i></i><i></i></div>
              <div class="hb-main">
                <div class="hb-kpis">
                  <span><small>Projects</small>15+</span>
                  <span><small>Clients</small>20+</span>
                  <span><small>Partners</small>5+</span>
                </div>
                <div class="hb-chartbox">
                  <svg viewBox="0 0 200 80" preserveAspectRatio="none">
                    <defs>
                      <linearGradient id="hbArea" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#5b9bd5" stop-opacity=".45"/>
                        <stop offset="1" stop-color="#5b9bd5" stop-opacity="0"/>
                      </linearGradient>
                    </defs>
                    <path class="hb-area" fill="url(#hbArea)" d="M0 62 C20 58 30 40 52 44 S86 20 108 26 S150 12 200 6 V80 H0 Z"/>
                    <path class="hb-line" pathLength="100" vector-effect="non-scaling-stroke" d="M0 62 C20 58 30 40 52 44 S86 20 108 26 S150 12 200 6"/>
                  </svg>
                  <span class="hb-dot"></span>
                </div>
                <div class="hb-lines"><i style="width:72%"></i><i style="width:48%"></i></div>
              </div>
            </div>
          </div>
        </div>

        <div class="hb-layer hb-l-phone" style="--z:90px; --depth:22; --in:.15s">
          <span class="hb-shadow" style="--d:.6s"></span>
          <div class="hb-card hb-phone hb-float" style="--d:.6s">
            <span class="hb-notch"></span>
            <div class="hb-app-head"><span class="hb-av"></span><span class="hb-app-lines"><i></i><i></i></span></div>
            <div class="hb-ring">
              <svg viewBox="0 0 36 36"><circle class="hb-ring-bg" cx="18" cy="18" r="15.5"/><circle class="hb-ring-fg" cx="18" cy="18" r="15.5" pathLength="100"/></svg>
              <b>AI</b>
            </div>
            <div class="hb-row"></div>
            <div class="hb-row"></div>
            <div class="hb-btn">Track order</div>
          </div>
        </div>

        <div class="hb-layer hb-l-chip" style="--z:60px; --depth:16; --in:.3s">
          <span class="hb-shadow" style="--d:1.1s"></span>
          <svg class="hb-chipsvg hb-float" style="--d:1.1s" viewBox="0 0 120 120">
            <g class="hb-traces" fill="none" stroke-width="1.5" stroke-linecap="round">
              <path d="M36 48H12V30H0"/><path d="M36 60H4"/><path d="M36 72H12v18H0"/>
              <path d="M84 48h24V30h12"/><path d="M84 60h32"/><path d="M84 72h24v18h12"/>
              <path d="M48 36V12H30V0"/><path d="M60 36V4"/><path d="M72 36V12h18V0"/>
              <path d="M48 84v24H30v12"/><path d="M60 84v32"/><path d="M72 84v24h18v12"/>
            </g>
            <g class="hb-pulses" fill="none" stroke-width="2" stroke-linecap="round">
              <path pathLength="100" d="M36 48H12V30H0"/><path pathLength="100" d="M36 60H4"/><path pathLength="100" d="M36 72H12v18H0"/>
              <path pathLength="100" d="M84 48h24V30h12"/><path pathLength="100" d="M84 60h32"/><path pathLength="100" d="M84 72h24v18h12"/>
              <path pathLength="100" d="M48 36V12H30V0"/><path pathLength="100" d="M60 36V4"/><path pathLength="100" d="M72 36V12h18V0"/>
              <path pathLength="100" d="M48 84v24H30v12"/><path pathLength="100" d="M60 84v32"/><path pathLength="100" d="M72 84v24h18v12"/>
            </g>
            <rect x="36" y="36" width="48" height="48" rx="8" fill="#0a1c32" stroke="#a9d5ff" stroke-width="2"/>
            <rect x="46" y="46" width="28" height="28" rx="4" class="hb-core"/>
          </svg>
        </div>

        <div class="hb-layer hb-l-c1" style="--z:130px; --depth:30; --in:.45s"><span class="hb-chip hb-float" style="--d:.3s; --dur:5s"><x-landing-icon name="bolt" /> AI insights</span></div>
        <div class="hb-layer hb-l-c2" style="--z:120px; --depth:26; --in:.55s"><span class="hb-chip hb-float" style="--d:.9s; --dur:6.5s"><i class="hb-live"></i><x-landing-icon name="globe" /> Web app live</span></div>
        <div class="hb-layer hb-l-c3" style="--z:140px; --depth:34; --in:.65s"><span class="hb-chip hb-float" style="--d:1.4s; --dur:5.5s"><x-landing-icon name="cpu" /> Firmware ready</span></div>
      </div>
    </div>
  </div>
</section>