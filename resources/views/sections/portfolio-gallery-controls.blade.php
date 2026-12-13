<div class="project-gallery-controls" data-gallery-controls role="group" aria-label="{{ $galleryName }} images" hidden>
  <button type="button" class="icon-button" data-gallery-step="-1" aria-label="Previous {{ $galleryName }} image"><x-landing-icon name="chevron-left" /></button>
  <output data-gallery-count aria-label="{{ $galleryName }} image number">1 / {{ $slideCount }}</output>
  <button type="button" class="icon-button" data-gallery-step="1" aria-label="Next {{ $galleryName }} image"><x-landing-icon name="chevron-right" /></button>
</div>
