/**
 * Interaction layer: nav, search, dropdowns, accordion, tabs, reveal,
 * registration steps, inline validation, result dialog.
 * Everything degrades without JS.
 */
(function () {
  'use strict';

  document.documentElement.classList.add('js');

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- Mobile navigation ---- */
  const navToggle = document.querySelector('[data-nav-toggle]');
  const nav = document.getElementById('site-nav');

  if (navToggle && nav) {
    navToggle.addEventListener('click', function () {
      const open = nav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(open));
    });

    nav.addEventListener('click', function (event) {
      if (event.target.closest('a') && window.innerWidth <= 960) {
        nav.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* ---- Header search: replaces the nav in place ---- */
  const header = document.querySelector('[data-header]');
  const searchToggle = document.querySelector('[data-search-toggle]');
  const headerSearch = document.querySelector('[data-header-search]');
  const searchClose = document.querySelector('[data-search-close]');

  if (header && searchToggle && headerSearch) {
    function setSearching(open) {
      header.classList.toggle('is-searching', open);
      searchToggle.setAttribute('aria-expanded', String(open));
      nav?.classList.remove('is-open');
      navToggle?.setAttribute('aria-expanded', 'false');

      if (open) {
        headerSearch.querySelector('input[type="search"]')?.focus();
      }
    }

    searchToggle.addEventListener('click', function () {
      setSearching(!header.classList.contains('is-searching'));
    });

    searchClose?.addEventListener('click', function () {
      setSearching(false);
      searchToggle.focus();
    });

    headerSearch.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') setSearching(false);
    });
  }

  /* ---- Filter dropdowns ---- */
  const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));

  function closeDropdowns(except) {
    dropdowns.forEach(function (item) {
      if (item !== except) item.removeAttribute('open');
    });
  }

  dropdowns.forEach(function (dropdown) {
    const trigger = dropdown.querySelector('.dropdown__trigger');

    trigger?.addEventListener('click', function (event) {
      event.preventDefault();
      const willOpen = !dropdown.hasAttribute('open');
      closeDropdowns(dropdown);
      dropdown.toggleAttribute('open', willOpen);
    });

    dropdown.addEventListener('change', function () {
      const checked = dropdown.querySelector('.dropdown__radio:checked');
      const label = dropdown.querySelector('.dropdown__label');

      if (checked && label) {
        label.textContent = checked.value === ''
          ? label.dataset.label
          : label.dataset.label + ': ' + checked.parentElement.textContent.trim();
      }

      dropdown.toggleAttribute('data-chosen', Boolean(checked && checked.value !== ''));
      dropdown.removeAttribute('open');
      dropdown.closest('form')?.requestSubmit();
    });
  });

  document.addEventListener('click', function (event) {
    if (!event.target.closest('[data-dropdown]')) closeDropdowns(null);
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeDropdowns(null);
  });

  /* ---- Searchable select (combobox) ---- */
  // The native select stays the source of truth and the no-JS fallback; this
  // replaces its face with a field you can type into.
  document.querySelectorAll('[data-combo]').forEach(function (select) {
    const options = Array.from(select.options).map(function (option) {
      return { value: option.value, label: option.textContent.trim(), disabled: option.disabled };
    });

    const wrapper = document.createElement('div');
    wrapper.className = 'combo';

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'field__input combo__trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');
    trigger.innerHTML = '<span class="combo__value"></span><span class="combo__chevron" aria-hidden="true"></span>';

    const panel = document.createElement('div');
    panel.className = 'combo__panel';
    panel.hidden = true;

    const input = document.createElement('input');
    input.type = 'search';
    input.className = 'combo__input';
    input.placeholder = select.dataset.placeholder || '';
    input.setAttribute('role', 'combobox');
    input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-expanded', 'false');

    const list = document.createElement('ul');
    list.className = 'combo__list';
    list.id = 'combo-list-' + select.id;
    list.setAttribute('role', 'listbox');
    input.setAttribute('aria-controls', list.id);

    const empty = document.createElement('p');
    empty.className = 'combo__empty';
    empty.textContent = 'Belum ada pelatihan.';
    empty.hidden = true;

    panel.append(input, list, empty);
    wrapper.append(trigger, panel);

    select.classList.add('combo__native');
    select.setAttribute('aria-hidden', 'true');
    select.tabIndex = -1;
    select.after(wrapper);

    const valueEl = trigger.querySelector('.combo__value');
    let active = -1;
    let matches = [];

    function labelOf(value) {
      const found = options.find(function (option) {
        return option.value === value;
      });
      return found ? found.label : '';
    }

    function paint() {
      // Empty selection shows the select's own first option ("Pilih pelatihan").
      const label = labelOf(select.value);
      valueEl.textContent = label || '';
      trigger.classList.toggle('is-placeholder', !select.value);
      trigger.classList.toggle('is-chosen', Boolean(select.value));
    }

    function open(showAll) {
      panel.hidden = false;
      trigger.setAttribute('aria-expanded', 'true');
      input.setAttribute('aria-expanded', 'true');
      if (showAll) input.value = '';
      filter();
      input.focus();
    }

    function close() {
      panel.hidden = true;
      trigger.setAttribute('aria-expanded', 'false');
      input.setAttribute('aria-expanded', 'false');
      active = -1;
    }

    function choose(value) {
      select.value = value;
      paint();
      close();
      trigger.focus();
      // Let the existing validation and summary code see the new value.
      select.dispatchEvent(new Event('input', { bubbles: true }));
      select.dispatchEvent(new Event('blur'));
    }

    function filter() {
      const needle = input.value.trim().toLowerCase();
      matches = options.filter(function (option) {
        return option.value !== '' && (!needle || option.label.toLowerCase().includes(needle));
      });

      list.innerHTML = '';
      matches.forEach(function (option, index) {
        const item = document.createElement('li');
        item.className = 'combo__option';
        item.id = list.id + '-opt-' + index;
        item.setAttribute('role', 'option');
        item.dataset.index = String(index);
        item.dataset.value = option.value;
        item.setAttribute('aria-selected', String(option.value === select.value));
        item.textContent = option.label;
        if (option.disabled) item.setAttribute('aria-disabled', 'true');
        list.append(item);
      });

      empty.hidden = matches.length > 0;
      empty.textContent = matches.length === 0 && needle !== ''
        ? 'Tidak ada pelatihan yang cocok dengan "' + input.value.trim() + '".'
        : 'Belum ada pelatihan.';
      active = matches.findIndex(function (option) {
        return option.value === select.value && !option.disabled;
      });
      if (active < 0) active = matches.findIndex(function (option) { return !option.disabled; });
      highlight();
    }

    function highlight() {
      Array.from(list.children).forEach(function (item, index) {
        item.classList.toggle('is-active', index === active);
      });
      list.children[active]?.scrollIntoView({ block: 'nearest' });
      input.setAttribute('aria-activedescendant', active >= 0 ? list.id + '-opt-' + active : '');
    }

    function pickActive() {
      const option = matches[active];
      if (option && !option.disabled) choose(option.value);
    }

    trigger.addEventListener('click', function () {
      if (panel.hidden) open(true);
      else close();
    });

    input.addEventListener('input', filter);

    input.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        if (!matches.length) return;
        const step = event.key === 'ArrowDown' ? 1 : -1;
        let next = active + step;
        while (matches[next] && matches[next].disabled) next += step;
        if (matches[next]) {
          active = next;
          highlight();
        }
      } else if (event.key === 'Enter') {
        event.preventDefault();
        pickActive();
      } else if (event.key === 'Escape') {
        close();
        trigger.focus();
      }
    });

    list.addEventListener('click', function (event) {
      const item = event.target.closest('.combo__option');
      if (!item || item.getAttribute('aria-disabled') === 'true') return;
      choose(item.dataset.value);
    });

    trigger.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' && panel.hidden) {
        event.preventDefault();
        open(true);
      }
    });

    // Focus lands on the hidden select during validation; hand it to the trigger.
    select.addEventListener('focus', function () {
      trigger.focus();
    });

    document.addEventListener('click', function (event) {
      if (!wrapper.contains(event.target)) close();
    });

    paint();
  });

  /* ---- Reveal on scroll ---- */
  const revealTargets = document.querySelectorAll('[data-reveal]');

  function show(el) {
    el.classList.add('is-visible');
  }

  if (revealTargets.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      revealTargets.forEach(show);
    } else {
      const observer = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              show(entry.target);
              observer.unobserve(entry.target);
            }
          });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0.1 }
      );

      revealTargets.forEach(function (el) {
        observer.observe(el);
      });
    }
  }

  /* ---- Accordion ---- */
  document.querySelectorAll('[data-accordion]').forEach(function (accordion) {
    accordion.addEventListener('click', function (event) {
      const header = event.target.closest('.accordion__header');
      if (!header) return;

      const item = header.closest('.accordion__item');
      const isOpen = item.classList.contains('is-open');

      accordion.querySelectorAll('.accordion__item.is-open').forEach(function (openItem) {
        if (openItem !== item) {
          openItem.classList.remove('is-open');
          openItem.querySelector('.accordion__header')?.setAttribute('aria-expanded', 'false');
        }
      });

      item.classList.toggle('is-open', !isOpen);
      header.setAttribute('aria-expanded', String(!isOpen));
    });
  });

  /* ---- Detail tabs ---- */
  const tabBar = document.querySelector('[data-tabs]');

  if (tabBar) {
    const tabs = Array.from(tabBar.querySelectorAll('[data-tab]'));
    const sections = tabs
      .map(function (tab) {
        return document.querySelector(tab.getAttribute('href'));
      })
      .filter(Boolean);

    function activate(tab) {
      tabs.forEach(function (item) {
        const active = item === tab;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-selected', String(active));
      });
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function (event) {
        event.preventDefault();
        const target = document.querySelector(tab.getAttribute('href'));
        if (!target) return;

        activate(tab);
        target.scrollIntoView({
          behavior: reduceMotion ? 'auto' : 'smooth',
          block: 'start',
        });
        history.replaceState(null, '', tab.getAttribute('href'));
      });
    });

    if ('IntersectionObserver' in window && sections.length) {
      const spy = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            const tab = tabs.find(function (item) {
              return item.getAttribute('href') === '#' + entry.target.id;
            });
            if (tab) activate(tab);
          });
        },
        { rootMargin: '-40% 0px -55% 0px' }
      );

      sections.forEach(function (section) {
        spy.observe(section);
      });
    }
  }

  /* ---- Inline validation ---- */
  const messages = {
    email: 'Masukkan alamat email yang valid, contoh nama@perusahaan.com.',
    phone: 'Masukkan nomor HP yang valid (8–15 angka, boleh diawali 0 atau +62).',
    required: 'Field ini wajib diisi.',
  };

  // The registration block sets this so an invalid field on a hidden step can be revealed.
  let revealRegisterStep = null;

  function fieldError(field, message) {
    const holder = field.closest('.field');
    const slot = holder?.querySelector('.field__error');
    field.classList.toggle('is-invalid', Boolean(message));
    field.setAttribute('aria-invalid', String(Boolean(message)));

    // The searchable select is hidden, so its visible trigger carries the red state.
    if (field.hasAttribute('data-combo')) {
      field.nextElementSibling
        ?.querySelector('.combo__trigger')
        ?.classList.toggle('is-invalid', Boolean(message));
    }

    if (slot) {
      slot.textContent = message || '';
      slot.classList.toggle('is-visible', Boolean(message));
    }

    return !message;
  }

  function validateField(field) {
    const value = field.value.trim();

    if (field.hasAttribute('required') && value === '') {
      return fieldError(field, messages.required);
    }

    if (field.type === 'email' && value !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
      return fieldError(field, messages.email);
    }

    if (field.dataset.rule === 'phone' && value !== '') {
      const digits = value.replace(/\D/g, '');
      if (!/^[0-9+()\s.-]+$/.test(value) || digits.length < 8 || digits.length > 15) {
        return fieldError(field, messages.phone);
      }
    }

    return fieldError(field, '');
  }

  document.querySelectorAll('[data-validate]').forEach(function (form) {
    const fields = Array.from(form.querySelectorAll('input, textarea, select')).filter(function (field) {
      return !['hidden', 'radio'].includes(field.type);
    });

    fields.forEach(function (field) {
      field.addEventListener('blur', function () {
        if (field.value.trim() !== '' || field.hasAttribute('required')) validateField(field);
      });

      field.addEventListener('input', function () {
        if (field.classList.contains('is-invalid')) validateField(field);
      });
    });

    form.addEventListener('submit', function (event) {
      const invalid = fields.find(function (field) {
        return !validateField(field);
      });

      if (!invalid) return;

      event.preventDefault();
      event.stopImmediatePropagation();
      revealRegisterStep?.(invalid);
      invalid.focus();
      invalid.reportValidity();
    }, true);
  });

  /* ---- Registration steps ---- */
  const register = document.querySelector('[data-register]');

  if (register) {
    const form = register.querySelector('[data-register-form]');
    const steps = Array.from(register.querySelectorAll('[data-step]'));
    const bars = Array.from(register.querySelectorAll('[data-progress-bar]'));
    const stepLabel = register.querySelector('[data-progress-step]');
    const cue = register.querySelector('[data-progress-cue]');
    const summary = register.querySelector('[data-register-summary]');
    let current = 0;

    function renderSummary() {
      if (!summary || !form) return;
      summary.innerHTML = '';

      form.querySelectorAll('[data-summary]').forEach(function (input) {
        if (!input.value.trim()) return;
        const row = document.createElement('div');
        const term = document.createElement('dt');
        const value = document.createElement('dd');
        term.textContent = input.getAttribute('data-summary');
        value.textContent = input.tagName === 'SELECT' ? input.options[input.selectedIndex].text : input.value.trim();
        row.append(term, value);
        summary.appendChild(row);
      });
    }

    function showStep(index) {
      current = Math.max(0, Math.min(steps.length - 1, index));

      steps.forEach(function (step, i) {
        const active = i === current;
        step.hidden = false;
        step.classList.toggle('is-active', active);
        step.classList.toggle('is-entering', active && !reduceMotion);
      });

      bars.forEach(function (bar, i) {
        bar.classList.toggle('is-done', i <= current);
        bar.classList.toggle('is-active', i === current);
      });

      if (stepLabel) stepLabel.textContent = String(current + 1);
      if (cue) cue.textContent = steps[current]?.querySelector('.register__legend')?.textContent.trim() || '';

      if (current === steps.length - 1) renderSummary();
    }

    function firstInvalid(step) {
      let invalid = null;

      step.querySelectorAll('input, textarea, select').forEach(function (field) {
        if (field.type === 'hidden' || !field.hasAttribute('required')) return;

        const ok = validateField(field);

        if (!ok && !invalid) invalid = field;
      });

      return invalid;
    }

    register.addEventListener('click', function (event) {
      const next = event.target.closest('[data-step-next]');
      const prev = event.target.closest('[data-step-prev]');

      if (next) {
        const invalid = firstInvalid(steps[current]);
        if (invalid) {
          invalid.focus();
          return;
        }
        showStep(current + 1);
      }

      if (prev) {
        showStep(current - 1);
      }
    });

    form?.addEventListener('submit', function (event) {
      const invalidStep = steps.find(function (step) {
        return firstInvalid(step) !== null;
      });

      if (!invalidStep) return;

      event.preventDefault();
      showStep(steps.indexOf(invalidStep));
      firstInvalid(invalidStep)?.focus();
    });

    showStep(0);

    // Jump to the step that holds an invalid field, so the error is visible.
    revealRegisterStep = function (field) {
      const step = field.closest('[data-step]');
      if (step) showStep(steps.indexOf(step));
    };
  }

  /* ---- Result dialog ---- */
  const dialog = document.querySelector('[data-dialog]');

  if (dialog && typeof dialog.showModal === 'function') {
    dialog.showModal();

    // Drop the status from the URL so a refresh doesn't replay the dialog.
    const url = new URL(window.location.href);
    url.searchParams.delete('pendaftaran');
    window.history.replaceState(null, '', url);

    // Keep the page behind the modal from scrolling while it is open.
    dialog.addEventListener('close', function () {
      document.documentElement.style.removeProperty('overflow');
    });
    document.documentElement.style.overflow = 'hidden';

    dialog.querySelector('[data-dialog-close]')?.addEventListener('click', function () {
      dialog.close();
    });

    dialog.addEventListener('click', function (event) {
      if (event.target === dialog) dialog.close();
    });
  }
})();
