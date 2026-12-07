document.addEventListener('DOMContentLoaded', function () {
  var marquee = document.querySelector('.fp-marquee');
  var track = marquee ? marquee.querySelector('.fp-track') : null;
  var tabs = document.querySelectorAll('.fp-tab');
  var originals = track ? Array.prototype.slice.call(track.children) : [];
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var SPEED = 35; // pixels per second. Lower number = slower slideshow
  var MIN_TO_MOVE = 3; // slideshow starts moving when this many projects are showing

  function makeClone(card) {
    var c = card.cloneNode(true);
    c.classList.add('is-clone');
    c.setAttribute('aria-hidden', 'true');
    c.querySelectorAll('a').forEach(function (a) { a.setAttribute('tabindex', '-1'); });
    return c;
  }

  function layout() {
    if (!track) return;

    // remove old copies and stop the animation
    track.querySelectorAll('.is-clone').forEach(function (n) { n.remove(); });
    track.classList.remove('is-running');

    var visible = originals.filter(function (c) { return !c.classList.contains('is-hidden'); });

    // fewer than MIN_TO_MOVE projects: keep them still and centered
    var still = visible.length < MIN_TO_MOVE;
    marquee.classList.toggle('is-static', still);
    if (!visible.length || still || reduceMotion) return;

    // repeat the visible cards until they are at least as wide as the screen
    var groupWidth = track.scrollWidth;
    var repeats = Math.max(1, Math.ceil(marquee.clientWidth / groupWidth));
    var group = visible.slice();

    for (var r = 1; r < repeats; r++) {
      visible.forEach(function (c) {
        var cl = makeClone(c);
        track.appendChild(cl);
        group.push(cl);
      });
    }

    // second identical half = seamless endless loop
    group.forEach(function (c) { track.appendChild(makeClone(c)); });

    var seconds = (track.scrollWidth / 2) / SPEED;
    track.style.setProperty('--fp-dur', seconds.toFixed(1) + 's');
    track.classList.add('is-running');
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var filter = tab.dataset.filter;
      tabs.forEach(function (t) { t.classList.toggle('is-active', t === tab); });
      originals.forEach(function (card) {
        card.classList.toggle('is-hidden', filter !== 'all' && card.dataset.type !== filter);
      });
      layout();
    });
  });

  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(layout, 250);
  });

  layout();
});