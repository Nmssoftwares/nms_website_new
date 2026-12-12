const services = document.querySelector('#services');
const tabs = [...services.querySelectorAll('[role="tab"]')];
const panels = tabs.map(tab => document.getElementById(tab.getAttribute('aria-controls')));
const counter = services.querySelector('[data-service-count]');
let activeIndex = tabs.findIndex(tab => tab.getAttribute('aria-selected') === 'true');

function selectService(index, focusTab = false) {
  activeIndex = (index + tabs.length) % tabs.length;

  tabs.forEach((tab, position) => {
    const selected = position === activeIndex;
    tab.setAttribute('aria-selected', String(selected));
    tab.tabIndex = selected ? 0 : -1;
    panels[position].hidden = !selected;
  });

  counter.textContent = String(activeIndex + 1).padStart(2, '0');
  if (focusTab) tabs[activeIndex].focus();
}

tabs.forEach((tab, index) => tab.addEventListener('click', () => selectService(index)));
services.querySelectorAll('[data-service-step]').forEach(button => {
  button.addEventListener('click', () => selectService(activeIndex + Number(button.dataset.serviceStep)));
});

services.querySelector('[role="tablist"]').addEventListener('keydown', event => {
  const destinations = {
    ArrowLeft: activeIndex - 1,
    ArrowRight: activeIndex + 1,
    Home: 0,
    End: tabs.length - 1,
  };
  if (!Object.hasOwn(destinations, event.key)) return;

  event.preventDefault();
  selectService(destinations[event.key], true);
});

function selectLinkedService() {
  const index = tabs.findIndex(tab => '#' + tab.id === location.hash);
  if (index >= 0) selectService(index);
}

window.addEventListener('hashchange', selectLinkedService);
selectLinkedService();

document.querySelectorAll('[data-show-service]').forEach(link => {
  link.addEventListener('click', event => {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    selectService(Number(link.dataset.showService), true);
  });
});

const contactService = document.getElementById('c-service');
services.querySelectorAll('[data-service-interest]').forEach(link => {
  link.addEventListener('click', event => {
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    contactService.value = link.dataset.serviceInterest;
  });
});

const projectFilters = [...document.querySelectorAll('[data-project-filter]')];
const projectCards = [...document.querySelectorAll('[data-project-type]')];

projectFilters.forEach(button => {
  button.addEventListener('click', () => {
    const filter = button.dataset.projectFilter;
    projectFilters.forEach(option => option.setAttribute('aria-pressed', String(option === button)));
    projectCards.forEach(card => {
      card.hidden = filter !== 'all' && card.dataset.projectType !== filter;
    });
  });
});
