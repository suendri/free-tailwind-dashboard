const normalize = value => String(value).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('id-ID');

export default function searchableSelect(placeholder) {
    let observer = null;
    let reposition = null;
    let destroyed = false;

    return {
        open: false,
        search: '',
        value: '',
        options: [],
        activeIndex: 0,
        disabled: false,
        above: false,
        menuHeight: 320,
        get filtered() {
            const query = normalize(this.search.trim());
            return this.options.filter(option => !query || (option.value !== '' && normalize(option.label).includes(query)));
        },
        get selectedLabel() {
            return this.options.find(option => option.value === this.value)?.label || placeholder;
        },
        init() {
            this.$nextTick(() => {
                if (destroyed) return;
                this.refresh();
                observer = new MutationObserver(() => this.refresh());
                observer.observe(this.$refs.native, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ['value', 'selected', 'disabled'] });
            });
            this.$watch('search', () => {
                this.activeIndex = 0;
                this.$nextTick(() => this.scrollActive());
            });
            reposition = () => { if (this.open) this.place(); };
            window.addEventListener('resize', reposition);
            window.visualViewport?.addEventListener('resize', reposition);
        },
        refresh() {
            this.options = Array.from(this.$refs.native.options).filter(option => !option.disabled).map(option => ({ value: option.value, label: option.textContent.trim() }));
            this.disabled = this.$refs.native.disabled;
            this.value = this.$refs.native.value;
        },
        sync(value) {
            this.value = String(value ?? '');
            if (this.$refs.native) this.$refs.native.value = this.value;
        },
        show(last = false) {
            if (this.disabled) return;
            this.search = '';
            this.open = true;
            this.place();
            this.$nextTick(() => {
                if (destroyed) return;
                this.activeIndex = last ? this.filtered.length - 1 : Math.max(0, this.filtered.findIndex(option => option.value === this.value));
                this.$refs.search.focus({ preventScroll: true });
                this.$nextTick(() => this.scrollActive());
            });
        },
        hide(focus = false) {
            this.open = false;
            if (focus) this.$refs.trigger.focus({ preventScroll: true });
        },
        toggle() {
            if (this.open) this.hide();
            else this.show();
        },
        place() {
            const bounds = this.$refs.trigger.getBoundingClientRect();
            const viewport = window.visualViewport;
            const top = viewport?.offsetTop ?? 0;
            const bottom = top + (viewport?.height ?? window.innerHeight);
            const below = bottom - bounds.bottom - 12;
            const above = bounds.top - top - 12;
            this.above = below < 220 && above > below;
            this.menuHeight = Math.max(100, Math.min(320, this.above ? above : below));
        },
        move(direction) {
            const length = this.filtered.length;
            if (!length) return;
            this.activeIndex = (this.activeIndex + direction + length) % length;
            this.$nextTick(() => this.scrollActive());
        },
        scrollActive() {
            const list = this.$refs.list;
            const item = list?.querySelector('[data-active="true"]');
            if (!item) return;
            const top = item.offsetTop - list.offsetTop;
            if (top < list.scrollTop) list.scrollTop = top;
            else if (top + item.offsetHeight > list.scrollTop + list.clientHeight) list.scrollTop = top + item.offsetHeight - list.clientHeight;
        },
        choose(value) {
            if (!this.options.some(option => option.value === value)) return;
            this.value = value;
            this.$refs.native.value = value;
            this.$refs.native.dispatchEvent(new Event('change', { bubbles: true }));
            this.hide(true);
        },
        chooseActive() {
            const option = this.filtered[this.activeIndex];
            if (option) this.choose(option.value);
        },
        destroy() {
            destroyed = true;
            observer?.disconnect();
            window.removeEventListener('resize', reposition);
            window.visualViewport?.removeEventListener('resize', reposition);
        },
    };
}
