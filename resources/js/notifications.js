/**
 * Notifications store + global "notify" event listener (Orang 3).
 *
 * Contract event:
 *   window.dispatchEvent(new CustomEvent('notify', {
 *     detail: { title, body, type: 'info'|'success'|'error', timeout }
 *   }))
 *
 * Integration note (for Orang 1 / app.js owner, DO NOT apply here):
 *   import './notifications';
 * This module self-registers on `alpine:init` and also exposes registerNotifications(Alpine).
 */

export function registerNotifications(Alpine) {
  if (Alpine.store('notifications')) return;

  Alpine.store('notifications', {
    items: [],
    history: [],
    counter: 0,
    maxHistory: 50,
    defaultTimeout: 4000,

    init() {
      this._bound = (e) => this._onNotifyEvent(e);
      window.addEventListener('notify', this._bound);
    },

    _onNotifyEvent(e) {
      const detail = e?.detail || {};
      this.push(detail);
    },

    normalize(detail = {}) {
      const type = ['info', 'success', 'error'].includes(detail.type) ? detail.type : 'info';
      const timeout = typeof detail.timeout === 'number' && detail.timeout >= 0
        ? detail.timeout
        : this.defaultTimeout;
      return {
        id: ++this.counter,
        title: detail.title ?? 'Notification',
        body: detail.body ?? '',
        type,
        timeout,
        createdAt: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
        leaving: false,
      };
    },

    push(detail = {}) {
      const item = this.normalize(detail);
      this.items.push(item);
      this.history.unshift({ ...item, leaving: false, read: false });
      if (this.history.length > this.maxHistory) this.history.length = this.maxHistory;

      if (item.timeout > 0) {
        window.setTimeout(() => this.dismiss(item.id), item.timeout);
      }
      return item.id;
    },

    dismiss(id) {
      const item = this.items.find((n) => n.id === id);
      if (!item || item.leaving) return;
      item.leaving = true;
      // Allow leave animation to play before removal.
      window.setTimeout(() => {
        this.items = this.items.filter((n) => n.id !== id);
      }, 220);
    },

    clear() {
      this.items = [];
    },

    clearHistory() {
      this.history = [];
    },

    removeFromHistory(id) {
      this.history = this.history.filter((n) => n.id !== id);
    },
  });
}

// Auto-register when Alpine is available (works when imported before/after Alpine.start()).
document.addEventListener('alpine:init', () => {
  if (window.Alpine) registerNotifications(window.Alpine);
});
if (window.Alpine && typeof window.Alpine.store === 'function') {
  registerNotifications(window.Alpine);
}
