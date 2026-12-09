@props(['roots', 'members'])

<div
    x-data="{
        selectedBranch: '',
        zoom: 100,
        activeTouches: new Map(),
        lastPinchDistance: null,
        setZoom(value) {
            this.zoom = Math.max(5, Math.min(100, value));
        },
        getPinchDistance() {
            const touches = Array.from(this.activeTouches.values());

            if (touches.length !== 2) {
                return null;
            }

            return Math.hypot(touches[0].x - touches[1].x, touches[0].y - touches[1].y);
        },
        startPinch(event) {
            if (event.pointerType !== 'touch') {
                return;
            }

            this.activeTouches.set(event.pointerId, { x: event.clientX, y: event.clientY });
            this.lastPinchDistance = this.getPinchDistance();
        },
        movePinch(event) {
            if (!this.activeTouches.has(event.pointerId)) {
                return;
            }

            this.activeTouches.set(event.pointerId, { x: event.clientX, y: event.clientY });

            const distance = this.getPinchDistance();

            if (distance && this.lastPinchDistance) {
                this.setZoom(this.zoom * (distance / this.lastPinchDistance));
                this.lastPinchDistance = distance;
            }
        },
        endPinch(event) {
            this.activeTouches.delete(event.pointerId);
            this.lastPinchDistance = this.getPinchDistance();
        },
        handleWheel(event) {
            if (!event.ctrlKey || event.deltaY === 0) {
                return;
            }

            event.preventDefault();
            this.setZoom(this.zoom + (event.deltaY < 0 ? 5 : -5));
        },
        focusBranch() {
            const memberId = this.selectedBranch.startsWith('member:')
                ? this.selectedBranch.slice('member:'.length)
                : null;
            const categoryId = this.selectedBranch.startsWith('category:')
                ? this.selectedBranch.slice('category:'.length)
                : null;
            const target = memberId
                ? Array.from(this.$refs.tree.querySelectorAll('[data-org-node]'))
                    .find(node => node.dataset.orgNodeId === memberId)
                : null;
            const targetGroup = categoryId
                ? Array.from(this.$refs.tree.querySelectorAll('[data-branch-group]'))
                    .find(group => group.dataset.branchGroupId === categoryId)
                : null;
            const categoryOwner = targetGroup
                ? targetGroup.closest('[data-org-node]')
                : null;

            const branchItems = Array.from(this.$refs.tree.querySelectorAll('[data-branch-item]'));

            branchItems.forEach(item => {
                const node = item.querySelector('[data-org-node]');
                const isMemberBranch = target
                    && (node === target || node.contains(target) || target.contains(node));
                const isCategoryBranch = targetGroup
                    && (targetGroup.contains(item) || (categoryOwner && node.contains(categoryOwner)));

                item.hidden = Boolean(target || targetGroup) && !isMemberBranch && !isCategoryBranch;
            });

            this.$refs.tree.querySelectorAll('[data-branch-group]').forEach(group => {
                group.hidden = Boolean(target || targetGroup)
                    && !Array.from(group.querySelectorAll('[data-branch-item]')).some(item => !item.hidden);
            });

            this.fitTree();
        },
        fitTree() {
            this.zoom = 100;
            this.$nextTick(() => {
                const contentWidth = this.$refs.tree.scrollWidth;
                const availableWidth = this.$refs.viewport.clientWidth;

                if (contentWidth > 0 && availableWidth > 0) {
                    this.zoom = Math.max(5, Math.min(100, Math.floor((availableWidth / contentWidth) * 100)));
                }
            });
        }
    }"
    class="space-y-4"
>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="w-full sm:max-w-sm">
            <label for="org-chart-branch" class="block text-xs font-semibold text-slate-700 mb-1">
                Focus on a branch or category
            </label>
            <select
                id="org-chart-branch"
                x-model="selectedBranch"
                @change="focusBranch()"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
            >
                <option value="">Entire organization</option>
                <optgroup label="Branch categories">
                    @foreach($boardCategories as $category)
                        <option value="category:{{ $category['id'] }}">{{ $category['label'] }} — {{ $category['parent_name'] }} ({{ $category['member_count'] }})</option>
                    @endforeach
                </optgroup>
                <optgroup label="Member branches">
                @foreach($members->where('children_count', '>', 0) as $member)
                    <option value="member:{{ $member->id }}">{{ $member->name }} — {{ $member->role }}</option>
                @endforeach
                </optgroup>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="setZoom(zoom - 10)"
                aria-label="Zoom out"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
            >
                −
            </button>
            <span class="min-w-12 text-center text-xs font-semibold text-slate-600" x-text="`${zoom}%`" aria-live="polite"></span>
            <button
                type="button"
                @click="setZoom(zoom + 10)"
                aria-label="Zoom in"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
            >
                +
            </button>
            <button
                type="button"
                @click="fitTree()"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100"
            >
                Fit view
            </button>
        </div>
    </div>

    <div
        x-ref="viewport"
        @pointerdown="startPinch($event)"
        @pointermove="movePinch($event)"
        @pointerup="endPinch($event)"
        @pointercancel="endPinch($event)"
        @wheel="handleWheel($event)"
        class="max-h-[75vh] overflow-auto touch-pan-x touch-pan-y rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-6"
    >
        <div :style="'zoom: ' + zoom + '%'">
            <div x-ref="tree" class="flex w-max min-w-full items-start justify-center gap-10">
                @foreach($roots as $root)
                    <x-org-node :node="$root" />
                @endforeach
            </div>
        </div>
    </div>
</div>
