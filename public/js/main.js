
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (entry.isIntersecting) {
        entry.target.classList.remove('reveal-pending');
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    }
  });

  document.querySelectorAll('.reveal').forEach(section => {
    if (section.getBoundingClientRect().top >= window.innerHeight) {
      section.classList.add('reveal-pending');
    }
    observer.observe(section);
  });
}

const menuButton = document.querySelector('.burger');
const navLinks = document.getElementById('navlinks');

if (menuButton && navLinks) {
  const setMenuOpen = open => {
    navLinks.classList.toggle('open', open);
    menuButton.setAttribute('aria-expanded', String(open));
  };

  menuButton.addEventListener('click', () => setMenuOpen(!navLinks.classList.contains('open')));
  menuButton.closest('nav').addEventListener('keydown', event => {
    if (event.key === 'Escape' && navLinks.classList.contains('open')) {
      setMenuOpen(false);
      menuButton.focus();
    }
  });
  navLinks.addEventListener('click', event => {
    const link = event.target.closest('a');
    if (!link || !navLinks.classList.contains('open')) return;

    setMenuOpen(false);
    if (link.origin === location.origin && link.pathname === location.pathname && link.hash) {
      const section = document.getElementById(link.hash.slice(1));
      if (section) {
        section.setAttribute('tabindex', '-1');
        section.focus({preventScroll: true});
        return;
      }
    }
    menuButton.focus();
  });
  matchMedia('(max-width: 860px)').addEventListener?.('change', () => setMenuOpen(false));
  navLinks.closest('nav').classList.add('nav-enhanced');
}

(function () {
  const form = document.getElementById('contact-form');
  if (!form || !window.fetch || !window.FormData) return;

  const status = document.getElementById('cf-status');
  const button = form.querySelector('button[type="submit"]');
  const submitLabel = button.textContent;

  function showStatus(message, isError) {
    status.textContent = message;
    status.classList.toggle('is-error', isError);
    status.hidden = false;
    status.scrollIntoView({block: 'nearest'});
  }

  function clearMessages() {
    status.hidden = true;
    status.textContent = '';
    form.querySelectorAll('.contact-ok:not(#cf-status)').forEach(message => message.remove());
    form.querySelectorAll('[data-contact-error]').forEach(message => {
      const field = document.getElementById(message.id.replace(/-error$/, ''));
      field.removeAttribute('aria-invalid');
      field.removeAttribute('aria-describedby');
      message.remove();
    });
  }

  function showFieldErrors(errors) {
    let firstInvalid;
    for (const [name, messages] of Object.entries(errors)) {
      const field = form.elements.namedItem(name);
      if (!field?.id || !Array.isArray(messages) || typeof messages[0] !== 'string') continue;

      const error = document.createElement('div');
      error.id = field.id + '-error';
      error.className = 'err';
      error.dataset.contactError = '';
      error.textContent = messages[0];
      field.setAttribute('aria-invalid', 'true');
      field.setAttribute('aria-describedby', error.id);
      field.insertAdjacentElement('afterend', error);
      firstInvalid ??= field;
    }

    showStatus('Please correct the fields below and try again.', true);
    firstInvalid?.focus();
  }

  async function readJson(response) {
    return response.headers.get('Content-Type')?.includes('application/json')
      ? response.json().catch(() => null)
      : null;
  }

  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (button.disabled) return;

    clearMessages();
    const body = new FormData(form);
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 15000);
    const options = {
      headers: {Accept: 'application/json'},
      credentials: 'same-origin',
      signal: controller.signal,
    };

    button.disabled = true;
    button.textContent = 'Sending?';

    try {
      let response = await fetch(form.action, {...options, method: 'POST', body});
      if (response.status === 419) {
        const refresh = await fetch(form.dataset.tokenUrl, {...options, cache: 'no-store'});
        const data = await readJson(refresh);
        if (refresh.ok && typeof data?.token === 'string' && data.token) {
          form.elements.namedItem('_token').defaultValue = data.token;
          form.elements.namedItem('_token').value = data.token;
          body.set('_token', data.token);
          response = await fetch(form.action, {...options, method: 'POST', body});
        }
      }

      const data = await readJson(response);
      if (response.ok && data?.sent === true && typeof data.message === 'string') {
        const current = new FormData(form);
        const changed = [...body].some(([name, value]) => current.get(name) !== value);
        if (!changed) form.reset();
        showStatus(data.message + (changed ? ' Your latest edits are still in the form.' : ''), false);
      } else if (response.status === 422 && data?.errors) {
        showFieldErrors(data.errors);
      } else if (response.status === 419) {
        showStatus('Your session could not be refreshed. Try sending again.', true);
      } else if (response.status === 429) {
        showStatus('Too many attempts. Wait a minute and try again.', true);
      } else {
        showStatus('We could not confirm your message was sent. Your draft is still in the form.', true);
      }
    } catch {
      showStatus('We could not confirm your message was sent. Check your connection and try again.', true);
    } finally {
      clearTimeout(timeout);
      button.disabled = false;
      button.textContent = submitLabel;
    }
  });
})();
