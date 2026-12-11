@props([
    'roots',
    'members',
    'categories' => [],
])

@php
    $buildTreePayload = function ($node) use (&$buildTreePayload) {
        $children = collect($node->children ?? []);
        $grouped = $children->groupBy(fn($child) => trim((string) ($child->group_label ?? '')));

        $groups = [];
        foreach ($grouped as $label => $groupMembers) {
            $cleanLabel = trim((string) $label);
            $groups[] = [
                'label' => $cleanLabel,
                'key' => $node->id . '|' . $cleanLabel,
                'members' => $groupMembers->map(fn($child) => $buildTreePayload($child))->values()->all(),
            ];
        }

        $nameParts = collect(preg_split('/\s+/', trim((string) $node->name)))
            ->filter()
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('');

        return [
            'id' => (string) $node->id,
            'name' => (string) $node->name,
            'role' => (string) $node->role,
            'department' => $node->department ? (string) $node->department : null,
            'photo' => $node->photo ? asset($node->photo) : null,
            'initials' => $nameParts ?: 'NA',
            'group_label' => trim((string) ($node->group_label ?? '')),
            'children_count' => $children->count(),
            'groups' => $groups,
        ];
    };

    $treeRoots = collect($roots ?? [])->map(fn($root) => $buildTreePayload($root))->values()->all();
@endphp

<div
    x-data="orgDrilldownChart({
        roots: @js($treeRoots),
        categories: @js($categories ?? []),
    })"
    class="space-y-6"
>
    <!-- Top Bar: Root Switcher + Jump-To Dropdown -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-wrap items-center gap-2" x-show="roots.length > 1">
            <template x-for="root in roots" :key="root.id">
                <button
                    type="button"
                    @click="selectRoot(root.id)"
                    :class="activeRootId === root.id
                        ? 'bg-[#0b381b] text-white border-[#0b381b] shadow-2xs'
                        : 'bg-white text-slate-700 border-slate-200 hover:border-[#0b381b] hover:text-[#0b381b]'"
                    class="px-3.5 py-2 rounded-xl border text-xs sm:text-sm font-bold transition-colors duration-150 cursor-pointer"
                    x-text="root.name"
                ></button>
            </template>
        </div>

        <div class="w-full sm:max-w-sm flex items-end gap-2 ml-auto">
            <div class="flex-1">
                <label for="org-drilldown-jump" class="block text-xs font-semibold text-slate-700 mb-1">
                    Jump to leader or branch
                </label>
                <select
                    id="org-drilldown-jump"
                    x-model="jumpTarget"
                    @change="handleJump()"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 shadow-2xs focus:border-[#0b381b] focus:outline-none focus:ring-2 focus:ring-[#0b381b]/20"
                >
                    <option value="">Select a leader or group...</option>
                    @if(!empty($categories))
                        <optgroup label="Branch categories">
                            @foreach($categories as $category)
                                <option value="category:{{ $category['id'] }}">
                                    {{ $category['label'] }} — {{ $category['parent_name'] }} ({{ $category['member_count'] }})
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                    <optgroup label="Leaders with teams">
                        @foreach($members->where('children_count', '>', 0) as $member)
                            <option value="member:{{ $member->id }}">
                                {{ $member->name }} — {{ $member->role }}
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <button
                type="button"
                x-show="path.length > 1 || activeGroupFilter !== ''"
                x-cloak
                x-transition.opacity.duration.150ms
                @click="resetToTop()"
                class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:border-[#0b381b] hover:text-[#0b381b] transition-colors duration-150 cursor-pointer shrink-0"
            >
                Top
            </button>
        </div>
    </div>

    <!-- Breadcrumb Trail -->
    <nav
        aria-label="Organizational hierarchy path"
        class="flex flex-wrap items-center gap-1.5 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-xs sm:text-sm shadow-2xs"
    >
        <template x-for="(crumb, index) in path" :key="`${crumb.id}-${index}`">
            <div class="flex items-center gap-1.5 org-crumb-in">
                <button
                    type="button"
                    @click="goToBreadcrumb(index)"
                    :class="index === path.length - 1
                        ? 'font-extrabold text-[#0b381b] bg-emerald-50/90 px-2.5 py-1 rounded-lg'
                        : 'font-semibold text-slate-600 hover:text-[#0b381b] hover:bg-slate-100 px-2 py-1 rounded-lg transition-colors duration-150 cursor-pointer'"
                    x-text="crumb.name"
                ></button>
                <span
                    x-show="index < path.length - 1"
                    class="text-slate-400 select-none"
                    aria-hidden="true"
                >/</span>
            </div>
        </template>
    </nav>

    <!-- Focused Leader Spotlight Card -->
    <template x-if="currentNode">
        <div
            :key="`spotlight-${viewKey}`"
            class="org-panel-enter rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-2xs flex flex-col sm:flex-row items-center sm:items-start gap-5"
        >
            <template x-if="currentNode.photo">
                <img
                    :src="currentNode.photo"
                    :alt="currentNode.name"
                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover object-top shrink-0 border-2 border-[#0b381b]/25 shadow-2xs"
                >
            </template>
            <template x-if="!currentNode.photo">
                <div
                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-emerald-50 text-[#0b381b] font-extrabold text-xl flex items-center justify-center shrink-0 border-2 border-[#0b381b]/25"
                    x-text="currentNode.initials"
                ></div>
            </template>

            <div class="flex-1 min-w-0 text-center sm:text-left space-y-1.5">
                <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#0b381b] text-[11px] font-bold uppercase tracking-wider">
                    <span>Current Position</span>
                </div>

                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug" x-text="currentNode.name"></h3>
                <p class="text-sm font-bold text-[#0b381b]" x-text="currentNode.role"></p>
                <p x-show="currentNode.department" class="text-xs sm:text-sm text-slate-500" x-text="currentNode.department"></p>
            </div>

            <div class="flex items-center gap-2 shrink-0" x-show="path.length > 1">
                <button
                    type="button"
                    @click="stepUp()"
                    class="rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-700 hover:border-[#0b381b] hover:text-[#0b381b] transition-colors duration-150 cursor-pointer"
                >
                    ← Back to <span x-text="parentNode ? parentNode.name : 'Parent'"></span>
                </button>
            </div>
        </div>
    </template>

    <!-- Group Filter Pills (When Current Node Has Named Umbrella Groups) -->
    <template x-if="currentNode && namedGroups.length > 1">
        <div
            :key="`pills-${currentNode.id}`"
            class="org-panel-enter flex flex-wrap items-center gap-2"
        >
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 mr-1">Filter Group:</span>
            <button
                type="button"
                @click="selectGroupFilter('')"
                :class="activeGroupFilter === ''
                    ? 'bg-[#0b381b] text-white'
                    : 'bg-white text-slate-600 border border-slate-200 hover:border-[#0b381b] hover:text-[#0b381b]'"
                class="px-3 py-1.5 rounded-full text-xs font-bold transition-colors duration-150 cursor-pointer"
            >
                All Groups
            </button>
            <template x-for="grp in currentNode.groups" :key="grp.key">
                <button
                    type="button"
                    @click="selectGroupFilter(grp.key)"
                    :class="activeGroupFilter === grp.key
                        ? 'bg-[#0b381b] text-white'
                        : 'bg-white text-slate-600 border border-slate-200 hover:border-[#0b381b] hover:text-[#0b381b]'"
                    class="px-3 py-1.5 rounded-full text-xs font-bold transition-colors duration-150 cursor-pointer"
                    x-text="grp.label || 'Direct Reports'"
                ></button>
            </template>
        </div>
    </template>

    <!-- Direct Reports / Sub-Branches Grid -->
    <template x-if="currentNode">
        <div
            :key="`branches-${viewKey}-${activeGroupFilter}`"
            class="space-y-8"
        >
            <template x-if="visibleGroups.length === 0">
                <div class="org-panel-enter rounded-2xl border border-dashed border-slate-300 bg-white/70 p-8 text-center text-sm text-slate-500">
                    No direct subordinates listed under <span class="font-semibold text-slate-700" x-text="currentNode.name"></span>.
                </div>
            </template>

            <template x-for="(group, gIdx) in visibleGroups" :key="group.key">
                <div
                    :style="`animation-delay: ${Math.min(gIdx * 60, 240)}ms`"
                    class="org-panel-enter rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-2xs space-y-5"
                >
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#0b381b]"></span>
                            <h4
                                class="text-sm sm:text-base font-extrabold text-slate-900"
                                x-text="group.label || 'Direct Reports'"
                            ></h4>
                        </div>
                        <span
                            class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-full"
                            x-text="`${group.members.length} ${group.members.length === 1 ? 'member' : 'members'}`"
                        ></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <template x-for="(member, mIdx) in group.members" :key="member.id">
                            <div
                                :style="`animation-delay: ${Math.min(mIdx * 45, 320)}ms`"
                                @click="member.children_count > 0 ? drillInto(member) : null"
                                :class="member.children_count > 0
                                    ? 'cursor-pointer hover:border-[#0b381b]/50 hover:shadow-md'
                                    : ''"
                                class="org-card-stagger rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex items-center gap-4 transition-shadow duration-200"
                            >
                                <template x-if="member.photo">
                                    <img
                                        :src="member.photo"
                                        :alt="member.name"
                                        loading="lazy"
                                        class="w-14 h-14 rounded-full object-cover object-top shrink-0 border-2 border-[#0b381b]/20"
                                    >
                                </template>
                                <template x-if="!member.photo">
                                    <div
                                        class="w-14 h-14 rounded-full bg-emerald-50 text-[#0b381b] font-extrabold text-base flex items-center justify-center shrink-0 border-2 border-[#0b381b]/20"
                                        x-text="member.initials"
                                    ></div>
                                </template>

                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="text-sm font-bold text-slate-900 leading-snug truncate" x-text="member.name"></div>
                                    <div class="text-xs font-semibold text-[#0b381b] leading-tight" x-text="member.role"></div>
                                    <div x-show="member.department" class="text-[11px] text-slate-500 truncate" x-text="member.department"></div>

                                    <div x-show="member.children_count > 0" class="pt-1">
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#0b381b]">
                                            <span>View Team (<span x-text="member.children_count"></span>)</span>
                                            <span aria-hidden="true">→</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>

<style>
    @keyframes orgPanelIn {
        0% {
            opacity: 0;
            transform: translate3d(0, 10px, 0);
        }
        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes orgCardIn {
        0% {
            opacity: 0;
            transform: translate3d(0, 12px, 0);
        }
        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @keyframes orgCrumbIn {
        0% {
            opacity: 0;
            transform: translate3d(-6px, 0, 0);
        }
        100% {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    .org-panel-enter {
        opacity: 0;
        backface-visibility: hidden;
        animation: orgPanelIn 0.26s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .org-card-stagger {
        opacity: 0;
        backface-visibility: hidden;
        animation: orgCardIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .org-crumb-in {
        opacity: 0;
        backface-visibility: hidden;
        animation: orgCrumbIn 0.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .org-panel-enter,
        .org-card-stagger,
        .org-crumb-in {
            opacity: 1 !important;
            transform: none !important;
            animation: none !important;
            transition: none !important;
        }
    }
</style>

<script>
    function orgDrilldownChart(config) {
        const roots = Array.isArray(config?.roots) ? config.roots : [];
        const initialRoot = roots[0] || null;

        function findPathToNode(nodes, targetId, trail = []) {
            for (const node of nodes) {
                const nextTrail = [...trail, node];
                if (String(node.id) === String(targetId)) {
                    return nextTrail;
                }
                for (const grp of (node.groups || [])) {
                    const found = findPathToNode(grp.members || [], targetId, nextTrail);
                    if (found) return found;
                }
            }
            return null;
        }

        function findPathToGroup(nodes, targetGroupKey, trail = []) {
            for (const node of nodes) {
                const nextTrail = [...trail, node];
                for (const grp of (node.groups || [])) {
                    if (String(grp.key) === String(targetGroupKey)) {
                        return { trail: nextTrail, groupKey: grp.key };
                    }
                    const found = findPathToGroup(grp.members || [], targetGroupKey, nextTrail);
                    if (found) return found;
                }
            }
            return null;
        }

        return {
            roots,
            activeRootId: initialRoot ? initialRoot.id : null,
            path: initialRoot ? [initialRoot] : [],
            activeGroupFilter: '',
            jumpTarget: '',
            viewKey: 0,

            get currentNode() {
                return this.path.length > 0 ? this.path[this.path.length - 1] : null;
            },

            get parentNode() {
                return this.path.length > 1 ? this.path[this.path.length - 2] : null;
            },

            get namedGroups() {
                if (!this.currentNode || !Array.isArray(this.currentNode.groups)) return [];
                return this.currentNode.groups.filter(g => g.label !== '');
            },

            get visibleGroups() {
                if (!this.currentNode || !Array.isArray(this.currentNode.groups)) return [];
                if (!this.activeGroupFilter) return this.currentNode.groups;
                return this.currentNode.groups.filter(g => g.key === this.activeGroupFilter);
            },

            bumpView() {
                this.viewKey += 1;
            },

            selectRoot(rootId) {
                const found = this.roots.find(r => String(r.id) === String(rootId));
                if (!found) return;
                this.activeRootId = found.id;
                this.path = [found];
                this.activeGroupFilter = '';
                this.jumpTarget = '';
                this.bumpView();
            },

            drillInto(node) {
                if (!node || !node.children_count) return;
                this.path = [...this.path, node];
                this.activeGroupFilter = '';
                this.bumpView();
            },

            goToBreadcrumb(index) {
                if (index < 0 || index >= this.path.length) return;
                this.path = this.path.slice(0, index + 1);
                this.activeGroupFilter = '';
                this.bumpView();
            },

            stepUp() {
                if (this.path.length > 1) {
                    this.path = this.path.slice(0, -1);
                    this.activeGroupFilter = '';
                    this.bumpView();
                }
            },

            selectGroupFilter(key) {
                this.activeGroupFilter = key;
            },

            resetToTop() {
                const currentRoot = this.roots.find(r => String(r.id) === String(this.activeRootId)) || this.roots[0];
                if (currentRoot) {
                    this.activeRootId = currentRoot.id;
                    this.path = [currentRoot];
                }
                this.activeGroupFilter = '';
                this.jumpTarget = '';
                this.bumpView();
            },

            handleJump() {
                if (!this.jumpTarget) return;

                if (this.jumpTarget.startsWith('member:')) {
                    const memberId = this.jumpTarget.slice('member:'.length);
                    const foundTrail = findPathToNode(this.roots, memberId);
                    if (foundTrail && foundTrail.length > 0) {
                        this.activeRootId = foundTrail[0].id;
                        this.path = foundTrail;
                        this.activeGroupFilter = '';
                        this.bumpView();
                    }
                } else if (this.jumpTarget.startsWith('category:')) {
                    const categoryKey = this.jumpTarget.slice('category:'.length);
                    const found = findPathToGroup(this.roots, categoryKey);
                    if (found && found.trail.length > 0) {
                        this.activeRootId = found.trail[0].id;
                        this.path = found.trail;
                        this.activeGroupFilter = found.groupKey;
                        this.bumpView();
                    }
                }
            }
        };
    }
</script>