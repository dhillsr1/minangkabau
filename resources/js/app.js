import Alpine from 'alpinejs';
import { registerWindowManager } from './window-manager';
import './shortcuts';
import './notifications';

document.addEventListener('alpine:init', () => {
    Alpine.store('ws', {
        current: 1,
        switch(n) {
            const next = Number(n);
            if (Number.isNaN(next) || next < 1 || next > 9) return;
            this.current = next;
            window.dispatchEvent(new CustomEvent('workspace:changed', {
                detail: { current: this.current },
            }));
        },
    });

    registerWindowManager(Alpine);
});

window.Alpine = Alpine;
Alpine.start();
