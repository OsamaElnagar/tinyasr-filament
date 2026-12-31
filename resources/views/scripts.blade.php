{!! \Tinyasr\Facades\Tinyasr::bootScript([], $configOverrides ?? []) !!}
<script>
(function (global) {
  'use strict';

  if (global.TinyASRFilament) return;

  function findFieldContainer(button) {
    return button.closest('.fi-fo-field, [data-field-wrapper], .fi-input-wrp') || button.parentElement;
  }

  function findInput(container) {
    if (!container) return null;
    return container.querySelector('textarea, input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]), [contenteditable="true"]');
  }

  function ensureStatusBadge(container) {
    if (!container) return null;
    let badge = container.querySelector('[data-tinyasr-filament-status]');
    if (!badge) {
      badge = document.createElement('span');
      badge.setAttribute('data-tinyasr-filament-status', '1');
      badge.style.cssText = 'display:none;font-size:0.75rem;margin-top:0.25rem;opacity:0.8;';
      container.appendChild(badge);
    }
    return badge;
  }

  function appendContentEditable(el, text) {
    if (!text) return;
    const current = el.textContent || '';
    const sep = current && !/\s$/.test(current) ? ' ' : '';
    el.focus();
    if (document.execCommand) {
      document.execCommand('insertText', false, sep + text.trimStart());
    } else {
      el.textContent = current + sep + text.trimStart();
    }
    el.dispatchEvent(new Event('input', { bubbles: true }));
  }

  function toggle(button, options) {
    if (!global.TinyASR) return;
    const container = findFieldContainer(button);
    const input = findInput(container);
    if (!input) return;

    const isContentEditable = input.isContentEditable && input.tagName !== 'INPUT' && input.tagName !== 'TEXTAREA';
    const badge = ensureStatusBadge(container);

    if (!button._tinyasrFilament) {
      button._tinyasrFilament = global.TinyASR.create(Object.assign({}, options || {}, {
        input: isContentEditable ? null : input,
        onTranscript: function (detail) {
          if (isContentEditable && detail && detail.text) {
            appendContentEditable(input, detail.text);
          }
        },
        onPartial: function (detail) {
          if (!badge) return;
          if (detail && detail.text) {
            badge.style.display = 'inline-block';
            badge.textContent = detail.text;
          } else if (button.getAttribute('aria-pressed') !== 'true') {
            badge.style.display = 'none';
            badge.textContent = '';
          }
        },
        onState: function (detail) {
          const listening = detail.state === 'listening';
          button.setAttribute('aria-pressed', String(listening));
          button.style.color = listening ? 'var(--danger-500, #ef4444)' : '';
          if (!badge) return;
          if (detail.state === 'downloading' || detail.state === 'loading') {
            badge.style.display = 'inline-block';
            badge.textContent = detail.state === 'downloading' ? 'Downloading voice model…' : 'Loading voice engine…';
          } else if (detail.state === 'error') {
            badge.style.display = 'inline-block';
            badge.textContent = detail.message || 'Dictation error';
          } else if (detail.state === 'idle') {
            badge.style.display = 'none';
            badge.textContent = '';
          }
        }
      }));
    }

    const instance = button._tinyasrFilament;
    if (instance.listening) {
      instance.stop();
    } else {
      instance.start();
    }
  }

  global.TinyASRFilament = { toggle: toggle };
})(window);
</script>
