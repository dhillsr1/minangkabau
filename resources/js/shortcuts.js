/**
 * Global keyboard shortcuts (Orang 3).
 *
 * Contract shortcuts:
 * - Ctrl+K or Meta(Command/Super)+K -> dispatch "launcher:toggle"
 * - Alt+1..9 -> Alpine.store('ws').switch(n)
 * - Esc -> close launcher first; otherwise close focused window via wm store
 *
 * This project (minangkabau copy) already handles shortcuts in app.js desktop().onKey.
 * To avoid double-trigger, this module only activates when the contract stores/events
 * are used (wm/ws) or when no desktop() key handler is detected.
 *
 * Integration note (for Orang 1 / app.js owner, DO NOT apply here):
 *   import './shortcuts';
 */

function isEditableTarget(target) {
  if (!target || !(target instanceof HTMLElement)) return false;
  const tag = target.tagName.toLowerCase();
  if (tag === 'input' || tag === 'textarea' || tag === 'select') return true;
  if (target.isContentEditable) return true;
  return !!target.closest('[contenteditable="true"]');
}

function hasDesktopOnKeyHandler() {
  // app.js desktop() registers its own window keydown handler.
  // Skip to prevent double-toggle/double-close.
  return !!window.__desktopKeyHandlerActive;
}

function getLauncherOpen() {
  const store = window.Alpine?.store?.('launcher');
  if (store && typeof store.open === 'boolean') return store.open;
  const root = document.querySelector('[data-launcher-root]');
  return root?.getAttribute('data-open') === 'true';
}

function closeLauncher() {
  const store = window.Alpine?.store?.('launcher');
  if (store && typeof store.close === 'function') { store.close(); return true; }
  if (getLauncherOpen()) {
    window.dispatchEvent(new CustomEvent('launcher:toggle'));
    return true;
  }
  return false;
}

function toggleLauncher() {
  const store = window.Alpine?.store?.('launcher');
  if (store && typeof store.toggle === 'function') { store.toggle(); return; }
  window.dispatchEvent(new CustomEvent('launcher:toggle'));
}

function switchWorkspace(n) {
  const ws = window.Alpine?.store?.('ws');
  if (ws && typeof ws.switch === 'function') ws.switch(n);
}

function closeFocusedWindow() {
  const wm = window.Alpine?.store?.('wm');
  if (!wm) return false;
  if (typeof wm.activeId === 'string' && wm.activeId && typeof wm.close === 'function') {
    wm.close(wm.activeId);
    return true;
  }
  const wins = Array.isArray(wm.windows) ? wm.windows : [];
  if (!wins.length || typeof wm.close !== 'function') return false;
  const inScope = wins.filter((w) => {
    const onWorkspace = typeof wm._isOnCurrentWorkspace === 'function' ? wm._isOnCurrentWorkspace(w) : true;
    return onWorkspace && !w.minimized && !w._closing;
  });
  if (!inScope.length) return false;
  const top = inScope.reduce((a, b) => ((a?.z ?? 0) >= (b?.z ?? 0) ? a : b), inScope[0]);
  if (top?.id) { wm.close(top.id); return true; }
  return false;
}

export function registerShortcuts() {
  if (window.__desktopShortcutsRegistered) return;
  window.__desktopShortcutsRegistered = true;

  window.addEventListener('keydown', (e) => {
    if (hasDesktopOnKeyHandler()) return;

    const key = e.key?.toLowerCase();
    const typing = isEditableTarget(e.target);

    if (key === 'k' && (e.ctrlKey || e.metaKey)) {
      e.preventDefault();
      toggleLauncher();
      return;
    }

    if (typing) return;

    if (e.altKey && !e.ctrlKey && !e.metaKey && /^[1-9]$/.test(e.key)) {
      const n = Number(e.key);
      if (n >= 1 && n <= 9) {
        e.preventDefault();
        switchWorkspace(n);
        return;
      }
    }

    if (key === 'escape') {
      if (getLauncherOpen()) {
        e.preventDefault();
        closeLauncher();
        return;
      }
      const hasActiveWindowComponent = !!document.querySelector('.wm-window[data-active="true"]');
      if (!hasActiveWindowComponent) {
        closeFocusedWindow();
      }
    }
  });
}

if (typeof window !== 'undefined') {
  registerShortcuts();
}
