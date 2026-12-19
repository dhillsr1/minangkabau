/**
 * Window Manager store (Orang 2 - Window System)
 *
 * Contract:
 * - Alpine.store('wm') state: windows [{id, title, url/slot, minimized, z, x, y, w, h}]
 * - methods: open(id), close(id), minimize(id), focus(id), toggle(id)
 * - listens: window event "wm:open" with detail { id }
 *
 * Integration notes (for Orang 1 / app.js owner, DO NOT apply here):
 *   import './window-manager';
 *   // register default window definitions before/after Alpine.start() as needed:
 *   // Alpine.store('wm').register('about', { title: 'About', url: '/pages/about', w: 720, h: 480 });
 */

export function registerWindowManager(Alpine) {
  if (Alpine.store('wm')) return; // idempotent when auto + manual registration both happen
  const MOBILE_QUERY = '(max-width: 767px)';
  const CASCADE_OFFSET = 28;
  const CASCADE_START_X = 72;
  const CASCADE_START_Y = 72;
  const DEFAULT_W = 760;
  const DEFAULT_H = 500;
  const MIN_W = 320;
  const MIN_H = 220;

  Alpine.store('wm', {
    windows: [],
    topZ: 20,
    cascadeIndex: 0,
    isMobile: false,
    // Optional registry so open(id) can resolve title/url/size without breaking contract.
    // Owners of other windows/pages may register definitions.
    registry: {},

    init() {
      this._setupMobile();
      this._setupOpenListener();
      this._setupViewportGuard();
    },

    _setupMobile() {
      const mq = window.matchMedia(MOBILE_QUERY);
      const sync = () => {
        this.isMobile = mq.matches;
        if (this.isMobile) {
          // Mobile: keep only the topmost non-minimized window visible as fullscreen.
          const visible = this._visibleSorted();
          visible.forEach((win, idx) => {
            if (idx < visible.length - 1) {
              win.minimized = true;
            }
          });
          this._applyMobileGeometry();
        } else {
          // Restore desktop geometry when returning from mobile.
          this.windows.forEach((win) => this._restoreDesktopGeometry(win));
        }
      };
      sync();
      if (mq.addEventListener) mq.addEventListener('change', sync);
      else if (mq.addListener) mq.addListener(sync);
    },

    _setupOpenListener() {
      window.addEventListener('wm:open', (e) => {
        const detail = e?.detail || {};
        const id = detail.id;
        if (!id) return;
        // Allow event to pass optional window config without breaking contract.
        this.open(id, detail);
      });
    },

    _setupViewportGuard() {
      window.addEventListener('resize', () => {
        if (this.isMobile) {
          this._applyMobileGeometry();
          return;
        }
        this.windows.forEach((win) => this._clampToViewport(win));
      });
    },

    _currentWorkspace() {
      // Defensive: ws store is owned by another team member and may not exist yet.
      const ws = Alpine.store('ws');
      const current = ws && typeof ws.current !== 'undefined' ? ws.current : 1;
      return current;
    },

    _workspaceOf(win) {
      return typeof win.workspace !== 'undefined' ? win.workspace : 1;
    },

    _isOnCurrentWorkspace(win) {
      return this._workspaceOf(win) === this._currentWorkspace();
    },

    _find(id) {
      return this.windows.find((w) => w.id === id) || null;
    },

    _visibleSorted() {
      return this.windows
        .filter((w) => this._isOnCurrentWorkspace(w) && !w.minimized)
        .sort((a, b) => a.z - b.z);
    },

    _nextZ() {
      this.topZ += 1;
      return this.topZ;
    },

    _cascadePosition(w, h) {
      const area = this._viewportArea();
      const maxOffset = 10;
      const step = this.cascadeIndex % maxOffset;
      this.cascadeIndex += 1;

      let x = CASCADE_START_X + step * CASCADE_OFFSET;
      let y = CASCADE_START_Y + step * CASCADE_OFFSET;

      // Keep cascaded window inside viewport.
      if (x + w > area.width - 16) x = Math.max(16, area.width - w - 16);
      if (y + h > area.height - 16) y = Math.max(16, area.height - h - 16);
      if (x < 8) x = 8;
      if (y < 8) y = 8;
      return { x, y };
    },

    _viewportArea() {
      // Reserve a small margin for desktop chrome (topbar/dock) when present.
      // The layout can expose --wm-top-offset / --wm-bottom-offset; fallback to 0.
      const styles = getComputedStyle(document.documentElement);
      const topOffset = parseInt(styles.getPropertyValue('--wm-top-offset'), 10) || 0;
      const bottomOffset = parseInt(styles.getPropertyValue('--wm-bottom-offset'), 10) || 0;
      const width = window.innerWidth;
      const height = Math.max(240, window.innerHeight - topOffset - bottomOffset);
      return { width, height, topOffset, bottomOffset };
    },

    _clampToViewport(win) {
      const area = this._viewportArea();
      const minW = Math.min(MIN_W, area.width - 16);
      const minH = Math.min(MIN_H, area.height - 16);
      win.w = Math.min(Math.max(win.w || DEFAULT_W, minW), Math.max(minW, area.width - 16));
      win.h = Math.min(Math.max(win.h || DEFAULT_H, minH), Math.max(minH, area.height - 16));
      win.x = Math.min(Math.max(8, win.x || 8), Math.max(8, area.width - win.w - 8));
      win.y = Math.min(Math.max(8, win.y || 8), Math.max(8, area.height - win.h - 8));
    },

    _applyMobileGeometry() {
      const area = this._viewportArea();
      this.windows.forEach((win) => {
        if (!this._isOnCurrentWorkspace(win) || win.minimized) return;
        win._desktopGeometry = win._desktopGeometry || { x: win.x, y: win.y, w: win.w, h: win.h };
        win.x = 0;
        win.y = 0;
        win.w = area.width;
        win.h = area.height;
      });
    },

    _restoreDesktopGeometry(win) {
      if (win._desktopGeometry) {
        win.x = win._desktopGeometry.x;
        win.y = win._desktopGeometry.y;
        win.w = win._desktopGeometry.w;
        win.h = win._desktopGeometry.h;
        win._desktopGeometry = null;
        this._clampToViewport(win);
      }
    },

    _makeWindow(id, opts = {}) {
      const reg = this.registry[id] || {};
      const def = { ...reg, ...opts };
      const w = Number(def.w) || DEFAULT_W;
      const h = Number(def.h) || DEFAULT_H;
      const pos = this.isMobile ? { x: 0, y: 0 } : this._cascadePosition(w, h);
      const area = this._viewportArea();

      const win = {
        id,
        title: def.title || id,
        url: def.url || null,
        slot: def.slot || def.component || null,
        minimized: false,
        z: this._nextZ(),
        x: this.isMobile ? 0 : pos.x,
        y: this.isMobile ? 0 : pos.y,
        w: this.isMobile ? area.width : w,
        h: this.isMobile ? area.height : h,
        workspace: typeof def.workspace !== 'undefined' ? def.workspace : this._currentWorkspace(),
        // Internal UI state (non-contract, safe extra fields)
        maximized: false,
        _closing: false,
        _opening: true,
      };

      if (!this.isMobile) this._clampToViewport(win);
      return win;
    },

    /**
     * Register a window definition (optional helper, non-breaking).
     * Example: wm.register('about', { title: 'About', url: '/pages/about', w: 700, h: 460 })
     */
    register(id, def = {}) {
      if (!id) return;
      this.registry[id] = { ...(this.registry[id] || {}), ...def };
    },

    /**
     * Open a window by id. Accepts (id, opts?) for flexibility while honoring
     * the contract signature open(id).
     */
    open(id, opts = {}) {
      if (id && typeof id === 'object') {
        opts = id;
        id = opts.id;
      }
      if (!id) return null;

      const existing = this._find(id);
      if (existing) {
        // If window belongs to another workspace, switch context by bringing it to current workspace.
        // This keeps the action predictable when opened via launcher/event.
        if (!this._isOnCurrentWorkspace(existing) && !opts.preserveWorkspace) {
          existing.workspace = this._currentWorkspace();
        }
        existing.minimized = false;
        existing._closing = false;
        this.focus(id);
        if (this.isMobile) this._enforceSingleMobileWindow(existing.id);
        return existing;
      }

      if (this.isMobile) {
        // Mobile: one window at a time.
        this.windows.forEach((win) => {
          if (this._isOnCurrentWorkspace(win)) win.minimized = true;
        });
      }

      const win = this._makeWindow(id, opts);
      this.windows.push(win);

      // Allow enter animation to settle.
      window.requestAnimationFrame(() => {
        const current = this._find(id);
        if (current) current._opening = false;
      });

      return win;
    },

    close(id) {
      const win = this._find(id);
      if (!win) return;
      // Mark closing for exit animation; component removes after transition.
      win._closing = true;
      win.minimized = false;
      // Fallback removal in case no transitionend fires.
      window.setTimeout(() => {
        this._remove(id);
      }, 260);
    },

    // Immediate removal (used after exit animation).
    _remove(id) {
      const idx = this.windows.findIndex((w) => w.id === id);
      if (idx === -1) return;
      this.windows.splice(idx, 1);
    },

    minimize(id) {
      const win = this._find(id);
      if (!win) return;
      if (this.isMobile) {
        // On mobile, minimize means close the current fullscreen window.
        this.close(id);
        return;
      }
      win.minimized = !win.minimized;
      win._closing = false;
      if (!win.minimized) {
        this.focus(id);
      }
    },

    focus(id) {
      const win = this._find(id);
      if (!win) return;
      if (win.minimized) win.minimized = false;
      win.z = this._nextZ();
      if (this.isMobile) this._enforceSingleMobileWindow(id);
    },

    toggle(id, opts = {}) {
      const win = this._find(id);
      if (!win) {
        this.open(id, opts);
        return;
      }
      if (win.minimized || !this._isOnCurrentWorkspace(win)) {
        if (!this._isOnCurrentWorkspace(win)) win.workspace = this._currentWorkspace();
        win.minimized = false;
        this.focus(id);
        return;
      }
      // If it's the focused top window on mobile/desktop, minimize; otherwise focus it.
      const top = this._topVisibleWindow();
      if (top && top.id === id) {
        this.minimize(id);
      } else {
        this.focus(id);
      }
    },

    _topVisibleWindow() {
      const visible = this._visibleSorted();
      return visible.length ? visible[visible.length - 1] : null;
    },

    _enforceSingleMobileWindow(keepId) {
      if (!this.isMobile) return;
      this.windows.forEach((win) => {
        if (!this._isOnCurrentWorkspace(win)) return;
        if (win.id !== keepId) win.minimized = true;
      });
      this._applyMobileGeometry();
      const keep = this._find(keepId);
      if (keep) {
        keep.minimized = false;
        keep.z = this._nextZ();
      }
    },

    // Helpers for UI/templates (non-contract)
    isOpen(id) {
      const win = this._find(id);
      return !!win && this._isOnCurrentWorkspace(win) && !win.minimized;
    },

    isActive(id) {
      const top = this._topVisibleWindow();
      return !!top && top.id === id;
    },

    windowsForCurrentWorkspace() {
      return this.windows.filter((w) => this._isOnCurrentWorkspace(w));
    },

    bringToFront(id) {
      this.focus(id);
    },

    // Maximize toggle (optional feature)
    toggleMaximize(id) {
      const win = this._find(id);
      if (!win || this.isMobile) return;
      const area = this._viewportArea();
      if (!win.maximized) {
        win._restoreGeometry = { x: win.x, y: win.y, w: win.w, h: win.h };
        win.x = 8;
        win.y = 8;
        win.w = area.width - 16;
        win.h = area.height - 16;
        win.maximized = true;
      } else {
        if (win._restoreGeometry) {
          win.x = win._restoreGeometry.x;
          win.y = win._restoreGeometry.y;
          win.w = win._restoreGeometry.w;
          win.h = win._restoreGeometry.h;
          win._restoreGeometry = null;
        }
        win.maximized = false;
        this._clampToViewport(win);
      }
      this.focus(id);
    },

    // Drag handling
    startDrag(id, event) {
      const win = this._find(id);
      if (!win || this.isMobile || win.maximized) return;
      if (event.button !== 0) return;

      this.focus(id);

      const startX = event.clientX;
      const startY = event.clientY;
      const originX = win.x;
      const originY = win.y;
      const area = this._viewportArea();

      const onMove = (e) => {
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        const nextX = originX + dx;
        const nextY = originY + dy;
        const maxX = Math.max(8, area.width - win.w - 8);
        const maxY = Math.max(8, area.height - win.h - 8);
        win.x = Math.min(Math.max(8, nextX), maxX);
        win.y = Math.min(Math.max(8, nextY), maxY);
      };

      const onUp = () => {
        window.removeEventListener('pointermove', onMove);
        window.removeEventListener('pointerup', onUp);
      };

      window.addEventListener('pointermove', onMove);
      window.addEventListener('pointerup', onUp);
    },

    // Optional resize handling
    startResize(id, event) {
      const win = this._find(id);
      if (!win || this.isMobile || win.maximized) return;
      if (event.button !== 0) return;
      event.preventDefault();
      event.stopPropagation();
      this.focus(id);

      const startX = event.clientX;
      const startY = event.clientY;
      const originW = win.w;
      const originH = win.h;
      const area = this._viewportArea();

      const onMove = (e) => {
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        const maxW = Math.max(MIN_W, area.width - win.x - 8);
        const maxH = Math.max(MIN_H, area.height - win.y - 8);
        win.w = Math.min(Math.max(MIN_W, originW + dx), maxW);
        win.h = Math.min(Math.max(MIN_H, originH + dy), maxH);
      };

      const onUp = () => {
        window.removeEventListener('pointermove', onMove);
        window.removeEventListener('pointerup', onUp);
      };

      window.addEventListener('pointermove', onMove);
      window.addEventListener('pointerup', onUp);
    },
  });
}

// Auto-register when Alpine is available via the standard alpine:init hook.
document.addEventListener('alpine:init', () => {
  if (window.Alpine && !window.Alpine.store('wm')) {
    registerWindowManager(window.Alpine);
  }
});

// Also export a default for manual registration from app.js (owned by Orang 1).
export default registerWindowManager;
