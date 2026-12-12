import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import test from 'node:test';
import {runInNewContext} from 'node:vm';

const script = readFileSync(new URL('../../public/js/main.js', import.meta.url), 'utf8');

test('the mobile menu closes on Escape and same-page navigation and moves focus', () => {
  let focused;
  const element = () => {
    const classes = new Set();
    const attributes = new Map();
    const listeners = new Map();
    const node = {
      classList: {
        add: name => classes.add(name),
        contains: name => classes.has(name),
        toggle: (name, enabled) => enabled ? classes.add(name) : classes.delete(name),
      },
      setAttribute: (name, value) => attributes.set(name, value),
      getAttribute: name => attributes.get(name),
      addEventListener: (name, listener) => listeners.set(name, listener),
      dispatch: (name, event) => listeners.get(name)(event),
      focus: () => { focused = node; },
    };
    return node;
  };
  const nav = element();
  const button = element();
  const links = element();
  const section = element();
  button.closest = links.closest = () => nav;
  const location = {origin: 'http://localhost', pathname: '/'};

  runInNewContext(script, {
    window: {},
    document: {
      querySelector: selector => selector === '.burger' ? button : null,
      getElementById: id => ({navlinks: links, contact: section})[id],
    },
    matchMedia: () => ({}),
    location,
  });

  assert.equal(nav.classList.contains('nav-enhanced'), true);
  button.dispatch('click');
  assert.equal(button.getAttribute('aria-expanded'), 'true');
  assert.equal(links.classList.contains('open'), true);

  nav.dispatch('keydown', {key: 'Escape'});
  assert.equal(focused, button);
  assert.equal(button.getAttribute('aria-expanded'), 'false');

  button.dispatch('click');
  links.dispatch('click', {target: {closest: () => ({...location, hash: '#contact'})}});
  assert.equal(button.getAttribute('aria-expanded'), 'false');
  assert.equal(links.classList.contains('open'), false);
  assert.equal(focused, section);
  assert.equal(section.getAttribute('tabindex'), '-1');
});
