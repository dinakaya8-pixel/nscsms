<div x-show="activeTab === 'more-calendar'" x-cloak x-transition.opacity.duration.300ms>
    <x-page-banner
        badge="More"
        title="Academic Calendar"
        subtitle="Important semester dates, examinations, enrollment schedules, and institutional milestones."
        image="images/nsc-people.jpg"
    />

    <div x-data="academicCalendarWidget()" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 space-y-6">
        <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mr-1">Term</span>
                <template x-for="term in terms" :key="term">
                    <button
                        type="button"
                        @click="selectedTerm = term"
                        :class="selectedTerm === term
                            ? 'bg-[#0b381b] text-white border-[#0b381b]'
                            : 'bg-white text-slate-700 border-slate-300 hover:border-[#0b381b]/50 hover:text-[#0b381b]'"
                        class="px-3.5 py-2 rounded-lg border text-xs font-semibold transition cursor-pointer"
                        x-text="term"
                    ></button>
                </template>
            </div>

            <div class="flex items-center gap-2">
                <label for="calendar-category" class="text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    Category
                </label>
                <select
                    id="calendar-category"
                    x-model="selectedCategory"
                    class="px-3.5 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-800 bg-white focus:border-[#0b381b] focus:ring-[#0b381b]"
                >
                    <template x-for="category in categories" :key="category">
                        <option :value="category" x-text="category"></option>
                    </template>
                </select>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.35fr)_minmax(18rem,0.65fr)] gap-6 items-start">
            <section aria-label="Academic calendar month" class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="flex items-center justify-between gap-4 p-4 sm:p-5 border-b border-slate-200">
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900" x-text="monthLabel"></h2>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="changeMonth(-1)"
                            aria-label="Previous month"
                            class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-300 text-slate-700 hover:border-[#0b381b] hover:text-[#0b381b] transition cursor-pointer"
                        >
                            <span aria-hidden="true">&larr;</span>
                        </button>
                        <button
                            type="button"
                            @click="goToToday()"
                            class="px-3 h-9 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:border-[#0b381b] hover:text-[#0b381b] transition cursor-pointer"
                        >
                            Today
                        </button>
                        <button
                            type="button"
                            @click="changeMonth(1)"
                            aria-label="Next month"
                            class="w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-300 text-slate-700 hover:border-[#0b381b] hover:text-[#0b381b] transition cursor-pointer"
                        >
                            <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-7 bg-slate-50 border-b border-slate-200">
                    <template x-for="weekday in weekdays" :key="weekday">
                        <div class="py-2 text-center text-[10px] sm:text-xs font-bold uppercase tracking-wide text-slate-500" x-text="weekday"></div>
                    </template>
                </div>

                <div class="grid grid-cols-7 border-l border-slate-200">
                    <template x-for="(day, index) in calendarDays" :key="index">
                        <div class="min-h-[4.5rem] sm:min-h-24 border-r border-b border-slate-200 p-1 sm:p-1.5">
                            <template x-if="day">
                                <button
                                    type="button"
                                    @click="selectDate($event, day.date)"
                                    :aria-label="formatDate(day.date) + ', ' + eventsForDate(day.date).length + ' events'"
                                    :aria-pressed="selectedDate === day.date"
                                    :class="selectedDate === day.date
                                        ? 'bg-[#0b381b] text-white'
                                        : 'text-slate-800 hover:bg-emerald-50'"
                                    class="calendar-day-btn relative overflow-hidden w-full h-full min-h-[4rem] sm:min-h-[5.5rem] rounded-lg p-1.5 sm:p-2 flex flex-col items-start justify-between text-left transition cursor-pointer active:scale-[0.98]"
                                >
                                    <span class="relative z-10 flex w-full items-center justify-between gap-1">
                                        <span class="text-xs sm:text-sm font-semibold" x-text="day.day"></span>
                                        <span
                                            x-show="isToday(day.date)"
                                            :class="selectedDate === day.date ? 'text-emerald-100' : 'text-[#0b381b]'"
                                            class="text-[9px] sm:text-[10px] font-bold"
                                        >Today</span>
                                    </span>
                                    <span
                                        x-show="eventsForDate(day.date).length > 0"
                                        :class="selectedDate === day.date ? 'bg-white/90 text-[#0b381b]' : 'bg-emerald-100 text-[#0b381b]'"
                                        class="relative z-10 inline-flex items-center rounded-full px-1.5 py-0.5 text-[9px] font-bold"
                                        x-text="eventsForDate(day.date).length + (eventsForDate(day.date).length === 1 ? ' event' : ' events')"
                                    ></span>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </section>

            <aside aria-live="polite" class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-200">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#0b381b]">Events</span>
                    <h2
                        :key="selectedDate || 'none'"
                        class="event-slide-in text-lg font-extrabold text-slate-900 mt-1"
                        x-text="selectedDate ? formatDate(selectedDate) : 'Select a date'"
                    ></h2>
                </div>

                <div class="p-5 space-y-4 overflow-hidden">
                    <template x-if="!selectedDate">
                        <p class="text-sm text-slate-500">Choose a date on the calendar to see its events.</p>
                    </template>

                    <template x-if="selectedDate && selectedDayEvents.length === 0">
                        <p :key="'empty-' + selectedDate" class="event-slide-in text-sm text-slate-500">
                            No events are scheduled for this date.
                        </p>
                    </template>

                    <template x-for="(event, idx) in selectedDayEvents" :key="selectedDate + '-' + event.id">
                        <article
                            :style="`animation-delay: ${Math.min(idx * 60, 240)}ms`"
                            class="event-slide-in border-l-4 border-[#0b381b] bg-emerald-50/60 rounded-r-xl p-4 space-y-2"
                        >
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-amber-300/90 text-slate-900" x-text="event.category"></span>
                                <span class="text-[11px] font-semibold text-[#0b381b]" x-text="event.academic_term"></span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900" x-text="event.title"></h3>
                            <p class="text-xs font-semibold text-slate-600" x-text="formatDateRange(event.start_date, event.end_date)"></p>
                            <p x-show="event.notes" class="text-xs text-slate-600 leading-relaxed" x-text="event.notes"></p>
                        </article>
                    </template>
                </div>
            </aside>
        </div>
    </div>
</div>

<style>
    @keyframes calendar-ripple {
        0% {
            transform: translate(-50%, -50%) scale(0);
            opacity: 0.45;
        }
        100% {
            transform: translate(-50%, -50%) scale(3.2);
            opacity: 0;
        }
    }

    .calendar-ripple-wave {
        position: absolute;
        border-radius: 9999px;
        pointer-events: none;
        background-color: currentColor;
        animation: calendar-ripple 550ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
        z-index: 0;
    }

    @keyframes event-card-slide-in {
        0% {
            opacity: 0;
            transform: translateX(18px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .event-slide-in {
        animation: event-card-slide-in 280ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @media (prefers-reduced-motion: reduce) {
        .calendar-ripple-wave,
        .event-slide-in {
            animation: none !important;
        }
    }
</style>

<script>
    function academicCalendarWidget() {
        const events = {{ \Illuminate\Support\Js::from($calendarEvents) }};
        const today = new Date();
        const todayString = thisDateString(today);
        const dateRanges = events
            .map((event) => {
                const startDate = dateOnly(event.start_date);

                return {
                    startDate,
                    endDate: dateOnly(event.end_date) || startDate,
                };
            })
            .filter((range) => range.startDate && range.endDate >= todayString)
            .sort((first, second) => first.startDate.localeCompare(second.startDate));
        const upcomingRange = dateRanges[0];
        const selectedDate = upcomingRange
            ? (upcomingRange.startDate < todayString ? todayString : upcomingRange.startDate)
            : todayString;
        const [year, month] = selectedDate.split('-').map(Number);

        return {
            events: Array.isArray(events) ? events : [],
            weekdays: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
            currentMonth: new Date(year, month - 1, 1),
            selectedDate,
            selectedTerm: 'All',
            selectedCategory: 'All',
            get terms() {
                return ['All', ...new Set(this.events.map((event) => event.academic_term).filter(Boolean))];
            },
            get categories() {
                return ['All', ...new Set(this.events.map((event) => event.category).filter(Boolean))];
            },
            get monthLabel() {
                return this.currentMonth.toLocaleDateString('en-US', {
                    month: 'long',
                    year: 'numeric',
                });
            },
            get calendarDays() {
                const year = this.currentMonth.getFullYear();
                const month = this.currentMonth.getMonth();
                const firstWeekday = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                return Array.from({ length: 42 }, (_, index) => {
                    const day = index - firstWeekday + 1;

                    if (day < 1 || day > daysInMonth) {
                        return null;
                    }

                    return {
                        day,
                        date: thisDateString(new Date(year, month, day)),
                    };
                });
            },
            get filteredEvents() {
                return this.events.filter((event) => {
                    const matchesTerm = this.selectedTerm === 'All' || event.academic_term === this.selectedTerm;
                    const matchesCategory = this.selectedCategory === 'All' || event.category === this.selectedCategory;

                    return matchesTerm && matchesCategory;
                });
            },
            get selectedDayEvents() {
                return this.selectedDate ? this.eventsForDate(this.selectedDate) : [];
            },
            selectDate(clickEvent, date) {
                this.selectedDate = date;

                const button = clickEvent.currentTarget;
                if (!button || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    return;
                }

                const rect = button.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = clickEvent.clientX ? clickEvent.clientX - rect.left : rect.width / 2;
                const y = clickEvent.clientY ? clickEvent.clientY - rect.top : rect.height / 2;

                const ripple = document.createElement('span');
                ripple.className = 'calendar-ripple-wave';
                ripple.style.width = `${size}px`;
                ripple.style.height = `${size}px`;
                ripple.style.left = `${x}px`;
                ripple.style.top = `${y}px`;

                button.appendChild(ripple);
                ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
            },
            eventsForDate(date) {
                return this.filteredEvents.filter((event) => {
                    const startDate = dateOnly(event.start_date);
                    const endDate = dateOnly(event.end_date) || startDate;

                    return startDate && startDate <= date && date <= endDate;
                });
            },
            changeMonth(offset) {
                this.currentMonth = new Date(
                    this.currentMonth.getFullYear(),
                    this.currentMonth.getMonth() + offset,
                    1,
                );

                const firstEventDay = this.calendarDays.find((day) => day && this.eventsForDate(day.date).length > 0);
                this.selectedDate = firstEventDay ? firstEventDay.date : '';
            },
            goToToday() {
                const today = new Date();

                this.currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                this.selectedDate = thisDateString(today);
            },
            isToday(date) {
                return date === thisDateString(new Date());
            },
            formatDate(date) {
                const [year, month, day] = dateOnly(date).split('-').map(Number);

                return new Date(year, month - 1, day).toLocaleDateString('en-US', {
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric',
                });
            },
            formatDateRange(startDate, endDate) {
                const formattedStart = this.formatDate(startDate);

                if (!endDate) {
                    return formattedStart;
                }

                const formattedEnd = this.formatDate(endDate);

                return formattedStart === formattedEnd
                    ? formattedStart
                    : `${formattedStart} – ${formattedEnd}`;
            },
        };
    }

    function dateOnly(value) {
        return value ? String(value).slice(0, 10) : '';
    }

    function thisDateString(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }
</script>