<p
    x-data="{
        overflowing: false,
        resizeObserver: null,
        mutationObserver: null,
        init() {
            this.$nextTick(() => {
                const container = this.$el.parentElement.querySelector('.fi-ta-content-ctn');
                if (! container) return;

                const update = () => {
                    this.overflowing = container.scrollWidth > container.clientWidth + 1;
                };
                const observeTable = () => {
                    this.resizeObserver.disconnect();
                    this.resizeObserver.observe(container);
                    const table = container.querySelector('table');
                    if (table) this.resizeObserver.observe(table);
                    update();
                };

                this.resizeObserver = new ResizeObserver(update);
                this.mutationObserver = new MutationObserver(observeTable);
                this.mutationObserver.observe(container, { childList: true, subtree: true, characterData: true });
                observeTable();
            });
        },
        destroy() {
            this.resizeObserver?.disconnect();
            this.mutationObserver?.disconnect();
        },
    }"
    x-bind:style="overflowing ? 'display: flex' : 'display: none'"
    x-cloak
    class="cosmos-table-scroll-hint"
>
    <x-filament::icon icon="heroicon-o-arrows-right-left" class="h-4 w-4 shrink-0" />
    <span>Geser untuk melihat kolom lainnya</span>
</p>
