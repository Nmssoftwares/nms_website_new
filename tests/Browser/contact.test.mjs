import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import test from 'node:test';
import {runInNewContext} from 'node:vm';

const script = readFileSync(new URL('../../public/js/main.js', import.meta.url), 'utf8');
const json = (data, status = 200) => Response.json(data, {status});
const confirmation = () => json({sent: true, message: 'Message sent.'});

function contactForm(...responses) {
  const token = {value: 'old-token', defaultValue: 'old-token'};
  const attributes = new Map();
  const message = {
    id: 'c-message',
    value: 'My inquiry',
    setAttribute: (name, value) => attributes.set(name, value),
    removeAttribute: name => attributes.delete(name),
    insertAdjacentElement(position, element) { this.error = element; },
    focus() { this.focused = true; },
  };
  const fields = {_token: token, message};
  const button = {disabled: false, textContent: 'Send message'};
  const status = {
    classList: {toggle(name, value) { status.isError = value; }},
    scrollIntoView() {},
  };
  const form = {
    action: '/contact',
    dataset: {tokenUrl: '/contact/token'},
    elements: {namedItem: name => fields[name]},
    querySelector: () => button,
    querySelectorAll: () => [],
    reset() { message.value = ''; token.value = token.defaultValue; },
    addEventListener(name, handler) { this.submit = () => handler({preventDefault() {}}); },
  };
  const calls = [];
  const fetch = (url, options) => {
    calls.push({url, body: options.body && Object.fromEntries(options.body)});
    return Promise.resolve(responses.shift());
  };
  class FormData extends Map {
    constructor() {
      super(Object.entries(fields).map(([name, field]) => [name, field.value]));
    }
  }
  runInNewContext(script, {
    window: {fetch, FormData},
    document: {
      querySelector: () => null,
      getElementById: id => ({'contact-form': form, 'cf-status': status})[id],
      createElement: () => ({dataset: {}}),
    },
    fetch,
    FormData,
    AbortController,
    setTimeout,
    clearTimeout,
  });

  return {form, status, button, fields, calls, attributes};
}

test('unexpected HTML leaves the inquiry intact and displays an error', async () => {
  const {form, status, button, fields} = contactForm(new Response('<html>Unexpected page</html>'));
  await form.submit();

  assert.equal(fields.message.value, 'My inquiry');
  assert.match(status.textContent, /could not confirm/);
  assert.equal(status.isError, true);
  assert.equal(button.disabled, false);
});

test('validation errors focus the invalid field and associate its message', async () => {
  const {form, fields, attributes} = contactForm(json({errors: {message: ['Check the message.']}}, 422));
  await form.submit();

  assert.equal(fields.message.value, 'My inquiry');
  assert.equal(fields.message.focused, true);
  assert.equal(attributes.get('aria-invalid'), 'true');
  assert.equal(attributes.get('aria-describedby'), fields.message.error.id);
});

test('an expired session refreshes its token and retries the original draft once', async () => {
  const {form, fields, calls, status} = contactForm(json({}, 419), json({token: 'fresh-token'}), confirmation());
  await form.submit();

  assert.deepEqual(calls, [
    {url: '/contact', body: {_token: 'old-token', message: 'My inquiry'}},
    {url: '/contact/token', body: undefined},
    {url: '/contact', body: {_token: 'fresh-token', message: 'My inquiry'}},
  ]);
  assert.equal(fields.message.value, '');
  assert.equal(fields._token.value, 'fresh-token');
  assert.equal(status.isError, false);
});

test('a second expired response keeps the draft and does not retry again', async () => {
  const {form, fields, calls, status} = contactForm(json({}, 419), json({token: 'fresh-token'}), json({}, 419));
  await form.submit();

  assert.equal(calls.length, 3);
  assert.equal(fields.message.value, 'My inquiry');
  assert.equal(status.isError, true);
});

test('a pending submission blocks duplicates and preserves edits made while sending', async () => {
  let resolve;
  const response = new Promise(done => { resolve = done; });
  const {form, fields, calls, status} = contactForm(response);
  const submission = form.submit();
  fields.message.value = 'A newer draft';
  await form.submit();
  resolve(confirmation());
  await submission;

  assert.equal(calls.length, 1);
  assert.equal(fields.message.value, 'A newer draft');
  assert.match(status.textContent, /latest edits/);
});
