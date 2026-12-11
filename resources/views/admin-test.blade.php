<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NSC-SMS | Admin Sandbox</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased pb-20">

    <!-- Top Bar -->
    <header class="bg-[#0b381b] text-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <span class="font-bold text-lg tracking-wide">NSC-SMS</span>
                <span class="text-xs bg-amber-400 text-slate-900 font-bold px-2 py-0.5 rounded">Admin Sandbox</span>
            </div>
            <a href="/" target="_blank" class="text-xs sm:text-sm bg-white text-[#0b381b] font-semibold px-4 py-2 rounded-lg hover:bg-emerald-50 transition">
                View Live Landing Page &rarr;
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-10">

        <!-- Flash Notification -->
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-900 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-900 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ========================================== -->
        <!-- SECTION 1: MANAGE PROGRAMS OFFERED         -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('admin.programs.store') }}',
                code: '',
                title: '',
                description: '',
                startEdit(program) {
                    this.editingId = program.id;
                    this.actionUrl = '/admin-test/programs/' + program.id;
                    this.code = program.code;
                    this.title = program.title;
                    this.description = program.description;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('admin.programs.store') }}';
                    this.code = '';
                    this.title = '';
                    this.description = '';
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Program Card' : 'Add Program Card'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage College degree and Professional Teaching Certificate Program (PTCP) cards in their landing-page sections.</p>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Program Code (e.g., BSIT, BSOA, BSHM, BSED, BEED, PTCP)</label>
                        <input type="text" name="code" x-model="code" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Full Program Title</label>
                        <input type="text" name="title" x-model="title" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Short Description</label>
                        <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Background Image</label>
                        <input type="file" name="image" accept="image/*" :required="!editingId" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition">
                        <span x-text="editingId ? 'Save Program Changes' : '+ Add Program'"></span>
                    </button>
                </form>
            </div>

            <!-- List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">College and PTCP Programs ({{ $programs->count() }})</h2>
                <div class="space-y-3">
                    @forelse($programs as $program)
                        <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset($program->image_path) }}" alt="{{ $program->code }}" class="w-14 h-14 rounded-lg object-cover bg-slate-200">
                                <div>
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">{{ $program->code }}</span>
                                    <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $program->title }}</h3>
                                    <p class="text-xs text-slate-500 line-clamp-1">{{ $program->description }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click='startEdit(@json($program))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Delete this program?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No programs found in the database.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <section id="course-guide-options" class="space-y-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Manage Course Guide Selections</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Create interest options and choose which college programs each option recommends.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <form action="{{ route('course-guide-options.store') }}" method="POST" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-5">
                    @csrf
                    <h3 class="text-base font-bold text-slate-900">Add Selection Option</h3>

                    <div>
                        <label for="course-guide-title" class="mb-1 block text-xs font-semibold text-slate-700">Option Title</label>
                        <input
                            id="course-guide-title"
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            maxlength="255"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label for="course-guide-description" class="mb-1 block text-xs font-semibold text-slate-700">Description</label>
                        <textarea
                            id="course-guide-description"
                            name="description"
                            rows="3"
                            required
                            maxlength="1000"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="course-guide-sort-order" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                        <input
                            id="course-guide-sort-order"
                            type="number"
                            name="sort_order"
                            value="{{ old('sort_order', 0) }}"
                            min="0"
                            required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <fieldset class="space-y-2">
                        <legend class="text-xs font-semibold text-slate-700">Connected College Programs</legend>
                        @forelse($courseGuidePrograms as $program)
                            <label class="flex items-start gap-2 rounded-lg border border-slate-200 p-3 text-sm text-slate-700">
                                <input
                                    type="checkbox"
                                    name="program_ids[]"
                                    value="{{ $program->id }}"
                                    @checked(in_array($program->id, (array) old('program_ids', [])))
                                    class="mt-0.5 rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]"
                                >
                                <span>
                                    <span class="font-semibold">{{ $program->code }}</span>
                                    <span class="block text-xs text-slate-500">{{ $program->title }}</span>
                                </span>
                            </label>
                        @empty
                            <p class="rounded-lg border border-dashed border-slate-300 p-3 text-xs text-slate-500">
                                Add college programs before connecting them to a selection.
                            </p>
                        @endforelse
                    </fieldset>

                    <button type="submit" class="w-full rounded-lg bg-[#0b381b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                        Add Selection Option
                    </button>
                </form>

                <div class="space-y-3 lg:col-span-7">
                    <h3 class="text-base font-bold text-slate-900">Existing Selection Options ({{ $courseGuideOptions->count() }})</h3>
                    @forelse($courseGuideOptions as $option)
                        <details class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                            <summary class="cursor-pointer list-none">
                                <span class="font-semibold text-slate-900">{{ $option->title }}</span>
                                <span class="ml-2 text-xs text-slate-500">Order {{ $option->sort_order }}</span>
                                <span class="mt-1 block text-xs text-slate-500">
                                    Connected programs: {{ $option->programs->pluck('code')->join(', ') ?: 'None' }}
                                </span>
                            </summary>

                            <form action="{{ route('course-guide-options.update', $option) }}" method="POST" class="mt-4 space-y-4 border-t border-slate-100 pt-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label for="course-guide-title-{{ $option->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Option Title</label>
                                    <input
                                        id="course-guide-title-{{ $option->id }}"
                                        type="text"
                                        name="title"
                                        value="{{ $option->title }}"
                                        required
                                        maxlength="255"
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >
                                </div>

                                <div>
                                    <label for="course-guide-description-{{ $option->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Description</label>
                                    <textarea
                                        id="course-guide-description-{{ $option->id }}"
                                        name="description"
                                        rows="3"
                                        required
                                        maxlength="1000"
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >{{ $option->description }}</textarea>
                                </div>

                                <div>
                                    <label for="course-guide-sort-order-{{ $option->id }}" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                                    <input
                                        id="course-guide-sort-order-{{ $option->id }}"
                                        type="number"
                                        name="sort_order"
                                        value="{{ $option->sort_order }}"
                                        min="0"
                                        required
                                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                                    >
                                </div>

                                <fieldset class="space-y-2">
                                    <legend class="text-xs font-semibold text-slate-700">Connected College Programs</legend>
                                    @forelse($courseGuidePrograms as $program)
                                        <label class="flex items-start gap-2 rounded-lg border border-slate-200 p-3 text-sm text-slate-700">
                                            <input
                                                type="checkbox"
                                                name="program_ids[]"
                                                value="{{ $program->id }}"
                                                @checked($option->programs->contains('id', $program->id))
                                                class="mt-0.5 rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]"
                                            >
                                            <span>
                                                <span class="font-semibold">{{ $program->code }}</span>
                                                <span class="block text-xs text-slate-500">{{ $program->title }}</span>
                                            </span>
                                        </label>
                                    @empty
                                        <p class="rounded-lg border border-dashed border-slate-300 p-3 text-xs text-slate-500">
                                            Add college programs before connecting them to a selection.
                                        </p>
                                    @endforelse
                                </fieldset>

                                <button type="submit" class="rounded-lg bg-[#0b381b] px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900">
                                    Save Changes
                                </button>
                            </form>

                            <form action="{{ route('course-guide-options.destroy', $option) }}" method="POST" class="mt-3" onsubmit="return confirm('Delete this course guide selection?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-800">
                                    Delete Selection
                                </button>
                            </form>
                        </details>
                    @empty
                        <p class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500">
                            No course guide selections have been created yet.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- MANAGE DEDICATED PROGRAM PAGES             -->
        <!-- ========================================== -->
        <section
            x-data="{
                actionUrl: '{{ route('program-details.save') }}',
                imageBaseUrl: '{{ rtrim(url('/'), '/') }}/',
                programId: null,
                slug: 'bsit',
                code: 'BSIT',
                title: 'Bachelor of Science in Information Technology',
                bannerSubtitle: '',
                bannerImagePreview: null,
                overview: '',
                majorsCalloutTitle: 'NORTHERN SAMAR COLLEGES (NSC) OFFERS SPECIALIZATIONS UNDER THIS PROGRAM:',
                majors: [],
                nextMajorKey: 0,
                nextFaqKey: 0,
                nextProgramFaqKey: 0,
                nextUpdateKey: 0,
                headName: '',
                headRole: '',
                headPhotoPreview: null,
                contactEmail: '',
                contactPhone: '',
                contactLocation: '',
                programFaqs: [],
                updateCards: [],
                loadDetail(d) {
                    this.$refs.pageForm.querySelectorAll('input[type=file]').forEach((input) => {
                        input.value = '';
                    });
                    this.programId = d.program_id ?? null;
                    this.slug = d.slug ?? '';
                    this.code = d.code ?? '';
                    this.title = d.title ?? '';
                    this.bannerSubtitle = d.banner_subtitle ?? '';
                    this.bannerImagePreview = this.imageUrl(d.banner_image || 'images/nsc-people.jpg');
                    this.overview = d.overview ?? '';
                    this.majorsCalloutTitle = d.majors_callout_title ?? '';
                    this.majors = Array.isArray(d.majors) ? d.majors.map((major, majorIndex) => ({
                        _key: `saved-major-${majorIndex}`,
                        title: major.title ?? '',
                        description: major.description ?? '',
                        faqs: Array.isArray(major.faqs) ? major.faqs.map((faq, faqIndex) => ({
                            _key: `saved-faq-${majorIndex}-${faqIndex}`,
                            question: faq.question ?? '',
                            intro: typeof faq.intro === 'string' && faq.intro !== '' ? faq.intro : (faq.answer ?? ''),
                            bulletsInput: Array.isArray(faq.bullets) ? faq.bullets.join('\n') : '',
                            ...(typeof faq.answer === 'string' ? { answer: faq.answer } : {}),
                        })) : [],
                    })) : [];
                    this.headName = d.head_name ?? '';
                    this.headRole = d.head_role ?? '';
                    this.headPhotoPreview = this.imageUrl(d.head_photo || 'images/placeholder.png');
                    this.contactEmail = d.contact_email ?? '';
                    this.contactPhone = d.contact_phone ?? '';
                    this.contactLocation = d.contact_location ?? '';
                    this.programFaqs = Array.isArray(d.program_faqs) ? d.program_faqs.map((faq, index) => ({
                        _key: `saved-program-faq-${index}`,
                        question: faq.question ?? '',
                        answer: faq.answer ?? '',
                    })) : [];
                    this.updateCards = Array.isArray(d.updates) ? d.updates.map((update, index) => ({
                        ...update,
                        _key: `saved-update-${index}`,
                        _sourceIndex: index,
                    })) : [];
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                addProgramFaq() {
                    this.programFaqs.push({
                        _key: `new-program-faq-${this.nextProgramFaqKey++}`,
                        question: '',
                        answer: '',
                    });
                },
                removeProgramFaq(index) {
                    this.programFaqs.splice(index, 1);
                },
                addUpdate() {
                    this.updateCards.push({
                        _key: `new-update-${this.nextUpdateKey++}`,
                        _sourceIndex: null,
                        badge: '',
                        title: '',
                        author: '',
                        date: '',
                        excerpt: '',
                    });
                },
                removeUpdate(index) {
                    this.updateCards.splice(index, 1);
                },
                addMajor() {
                    this.majors.push({
                        _key: `new-major-${this.nextMajorKey++}`,
                        title: '',
                        description: '',
                        faqs: [],
                    });
                },
                moveMajor(index, direction) {
                    const targetIndex = index + direction;
                    if (targetIndex < 0 || targetIndex >= this.majors.length) {
                        return;
                    }

                    this.majors.splice(targetIndex, 0, this.majors.splice(index, 1)[0]);
                },
                removeMajor(index) {
                    this.majors.splice(index, 1);
                },
                addMajorFaq(majorIndex) {
                    this.majors[majorIndex].faqs.push({
                        _key: `new-faq-${this.nextFaqKey++}`,
                        question: '',
                        intro: '',
                        bulletsInput: '',
                    });
                },
                moveMajorFaq(majorIndex, faqIndex, direction) {
                    const faqs = this.majors[majorIndex].faqs;
                    const targetIndex = faqIndex + direction;
                    if (targetIndex < 0 || targetIndex >= faqs.length) {
                        return;
                    }

                    faqs.splice(targetIndex, 0, faqs.splice(faqIndex, 1)[0]);
                },
                removeMajorFaq(majorIndex, faqIndex) {
                    this.majors[majorIndex].faqs.splice(faqIndex, 1);
                },
                syncLegacyFaqAnswer(faq) {
                    if (typeof faq.answer === 'string') {
                        faq.answer = faq.intro;
                    }
                },
                imageUrl(path) {
                    if (!path) {
                        return null;
                    }

                    return /^https?:\/\//i.test(path) ? path : this.imageBaseUrl + path.replace(/^\/+/, '');
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-1">Manage Program Page</h2>
                <p class="text-xs text-slate-500 mb-5">Select a program to edit its page details, program head, contact information, majors, FAQs, and updates. NSC program codes include BSIT, BSOA, BSHM, BSED, BEED, and PTCP.</p>

                <form x-ref="pageForm" :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="program_id" :value="programId">
                    <input type="hidden" name="majors_submitted" value="1">

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">URL Slug</label>
                            <input type="text" name="slug" x-model="slug" required placeholder="bsit" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Program Code</label>
                            <input type="text" name="code" x-model="code" required placeholder="BSIT" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Program Banner Image</label>
                            <input type="file" name="banner_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                            <p class="mt-1 text-[11px] text-slate-500">Leave blank to keep the current image.</p>
                            <template x-if="bannerImagePreview">
                                <img :src="bannerImagePreview" alt="Current program banner" onerror="this.onerror=null;this.src='{{ asset('images/nsc-people.jpg') }}'" class="mt-2 h-16 w-28 rounded-lg object-cover ring-1 ring-slate-200">
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Full Program Title</label>
                        <input type="text" name="title" x-model="title" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Banner Subtitle</label>
                        <input type="text" name="banner_subtitle" x-model="bannerSubtitle" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Program Overview</label>
                        <textarea name="overview" x-model="overview" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Majors Callout Heading</label>
                            <input type="text" name="majors_callout_title" x-model="majorsCalloutTitle" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <section class="space-y-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-extrabold text-[#0b381b]">Majors &amp; Specializations</h3>
                                <p class="mt-1 text-xs text-slate-500">Build each major and its expandable questions without editing JSON.</p>
                            </div>
                            <button type="button" @click="addMajor()" class="rounded-lg bg-amber-300 px-3 py-2 text-xs font-bold text-slate-900 hover:bg-amber-400">
                                + Add Major
                            </button>
                        </div>

                        <p x-show="majors.length === 0" class="rounded-lg border border-dashed border-slate-300 bg-white p-4 text-center text-xs text-slate-500">
                            No majors added yet. Use “Add Major” to create one.
                        </p>

                        <template x-for="(major, majorIndex) in majors" :key="major._key">
                            <article class="space-y-4 rounded-xl border border-[#0b381b]/20 bg-white p-4 shadow-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                                    <h4 class="text-sm font-extrabold text-[#0b381b]" x-text="`Major ${majorIndex + 1}`"></h4>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="button" @click="moveMajor(majorIndex, -1)" :disabled="majorIndex === 0" :aria-label="`Move major ${majorIndex + 1} up`" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">Move up</button>
                                        <button type="button" @click="moveMajor(majorIndex, 1)" :disabled="majorIndex === majors.length - 1" :aria-label="`Move major ${majorIndex + 1} down`" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-40">Move down</button>
                                        <button type="button" @click="removeMajor(majorIndex)" :aria-label="`Remove major ${majorIndex + 1}`" class="rounded-md px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-50">Remove major</button>
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-700">Major Title</label>
                                    <input type="text" :name="`majors[${majorIndex}][title]`" x-model="major.title" required placeholder="Major in Human Resource Management" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                </div>

                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-700">Major Description</label>
                                    <textarea :name="`majors[${majorIndex}][description]`" x-model="major.description" rows="3" placeholder="Describe this major or specialization." class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                                </div>

                                <div class="space-y-3 border-t border-slate-200 pt-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <h5 class="text-xs font-bold text-slate-800">Questions &amp; Accordions</h5>
                                        <button type="button" @click="addMajorFaq(majorIndex)" class="rounded-lg border border-[#0b381b]/30 px-3 py-1.5 text-xs font-bold text-[#0b381b] hover:bg-emerald-50">
                                            + Add Question / Accordion
                                        </button>
                                    </div>

                                    <p x-show="major.faqs.length === 0" class="text-xs text-slate-500">No accordion questions added to this major.</p>

                                    <template x-for="(faq, faqIndex) in major.faqs" :key="faq._key">
                                        <div class="space-y-3 rounded-lg border border-slate-200 bg-slate-50/70 p-3">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <h6 class="text-xs font-bold text-[#0b381b]" x-text="`Question ${faqIndex + 1}`"></h6>
                                                <div class="flex items-center gap-2">
                                                    <button type="button" @click="moveMajorFaq(majorIndex, faqIndex, -1)" :disabled="faqIndex === 0" :aria-label="`Move question ${faqIndex + 1} up`" class="rounded-md border border-slate-300 px-2 py-1 text-[11px] font-semibold text-slate-700 hover:bg-white disabled:cursor-not-allowed disabled:opacity-40">Move up</button>
                                                    <button type="button" @click="moveMajorFaq(majorIndex, faqIndex, 1)" :disabled="faqIndex === major.faqs.length - 1" :aria-label="`Move question ${faqIndex + 1} down`" class="rounded-md border border-slate-300 px-2 py-1 text-[11px] font-semibold text-slate-700 hover:bg-white disabled:cursor-not-allowed disabled:opacity-40">Move down</button>
                                                    <button type="button" @click="removeMajorFaq(majorIndex, faqIndex)" :aria-label="`Remove question ${faqIndex + 1}`" class="rounded-md px-2 py-1 text-[11px] font-semibold text-red-700 hover:bg-red-50">Remove</button>
                                                </div>
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Question / Header</label>
                                                <input type="text" :name="`majors[${majorIndex}][faqs][${faqIndex}][question]`" x-model="faq.question" required placeholder="What are the core subjects covered in this program?" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Introductory Text <span class="font-normal text-slate-500">(optional)</span></label>
                                                <textarea :name="`majors[${majorIndex}][faqs][${faqIndex}][intro]`" x-model="faq.intro" @input="syncLegacyFaqAnswer(faq)" rows="2" placeholder="Core subjects typically include:" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-semibold text-slate-700">Bulleted List Items <span class="font-normal text-slate-500">(one item per line)</span></label>
                                                <textarea :name="`majors[${majorIndex}][faqs][${faqIndex}][bullets_input]`" x-model="faq.bulletsInput" rows="4" placeholder="Human Resource Management&#10;Organizational Behavior&#10;Labor and Employment Law" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                                            </div>

                                            <template x-if="typeof faq.answer === 'string'">
                                                <input type="hidden" :name="`majors[${majorIndex}][faqs][${faqIndex}][answer]`" :value="faq.answer">
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </article>
                        </template>
                    </section>

                    <div class="border-t border-slate-200 pt-3 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Program Head Name</label>
                            <input type="text" name="head_name" x-model="headName" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Program Head Role</label>
                            <input type="text" name="head_role" x-model="headRole" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Program Head Photo</label>
                            <input type="file" name="head_photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                            <p class="mt-1 text-[11px] text-slate-500">Leave blank to keep the current image.</p>
                            <template x-if="headPhotoPreview">
                                <img :src="headPhotoPreview" alt="Current NSC program head" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'" class="mt-2 h-16 w-16 rounded-lg object-cover ring-1 ring-slate-200">
                            </template>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Contact Email</label>
                            <input type="email" name="contact_email" x-model="contactEmail" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Contact Phone</label>
                            <input type="text" name="contact_phone" x-model="contactPhone" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Office Location</label>
                            <input type="text" name="contact_location" x-model="contactLocation" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <details class="border border-slate-200 rounded-xl bg-slate-50/70">
                        <summary class="cursor-pointer rounded-xl px-4 py-3 text-sm font-bold text-[#0b381b] hover:bg-slate-100">
                            Program FAQs &amp; updates
                            <span class="ml-1 text-xs font-normal text-slate-500">Add and edit items without JSON</span>
                        </summary>
                        <div class="space-y-6 border-t border-slate-200 p-4">
                            <input
                                type="hidden"
                                name="program_faqs_json"
                                :value="JSON.stringify(programFaqs.map(({ _key, ...faq }) => faq))"
                            >
                            <input
                                type="hidden"
                                name="updates_json"
                                :value="JSON.stringify(updateCards.map(({ image, _key, _sourceIndex, ...update }) => ({ ...update, _source_index: _sourceIndex })))"
                            >

                            <section class="space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">Frequently asked questions</h3>
                                        <p class="text-xs text-slate-500">Add a question and its answer for this program.</p>
                                    </div>
                                    <button type="button" @click="addProgramFaq()" class="rounded-lg border border-[#0b381b]/20 bg-white px-3 py-2 text-xs font-semibold text-[#0b381b] hover:bg-emerald-50">
                                        + Add FAQ
                                    </button>
                                </div>

                                <template x-for="(faq, index) in programFaqs" :key="faq._key">
                                    <div class="space-y-3 rounded-xl border border-slate-200 bg-white p-3 sm:p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-xs font-bold uppercase tracking-wide text-slate-500" x-text="`FAQ ${index + 1}`"></span>
                                            <button type="button" @click="removeProgramFaq(index)" class="rounded-md px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50">Remove</button>
                                        </div>
                                        <label class="block text-xs font-semibold text-slate-700">
                                            Question
                                            <input type="text" x-model="faq.question" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                        </label>
                                        <label class="block text-xs font-semibold text-slate-700">
                                            Answer
                                            <textarea x-model="faq.answer" rows="3" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                                        </label>
                                    </div>
                                </template>
                                <p x-show="programFaqs.length === 0" class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-5 text-center text-xs text-slate-500">
                                    No FAQs yet. Add one when you’re ready.
                                </p>
                            </section>

                            <section class="space-y-3 border-t border-slate-200 pt-5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900">Program updates</h3>
                                        <p class="text-xs text-slate-500">Share announcements and news with students.</p>
                                    </div>
                                    <button type="button" @click="addUpdate()" class="rounded-lg border border-[#0b381b]/20 bg-white px-3 py-2 text-xs font-semibold text-[#0b381b] hover:bg-emerald-50">
                                        + Add update
                                    </button>
                                </div>

                                <template x-for="(update, index) in updateCards" :key="update._key">
                                    <article class="space-y-3 rounded-xl border border-slate-200 bg-white p-3 sm:p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-xs font-bold uppercase tracking-wide text-slate-500" x-text="`Update ${index + 1}`"></span>
                                            <button type="button" @click="removeUpdate(index)" class="rounded-md px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50">Remove</button>
                                        </div>
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <label class="block text-xs font-semibold text-slate-700">
                                                Title
                                                <input type="text" x-model="update.title" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                            </label>
                                            <label class="block text-xs font-semibold text-slate-700">
                                                Badge
                                                <input type="text" x-model="update.badge" placeholder="e.g. Announcement" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                            </label>
                                            <label class="block text-xs font-semibold text-slate-700">
                                                Author
                                                <input type="text" x-model="update.author" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                            </label>
                                            <label class="block text-xs font-semibold text-slate-700">
                                                Date
                                                <input type="text" x-model="update.date" placeholder="e.g. December 3, 2026" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                            </label>
                                        </div>
                                        <label class="block text-xs font-semibold text-slate-700">
                                            Short description
                                            <textarea x-model="update.excerpt" rows="3" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                                        </label>
                                        <div class="rounded-lg bg-slate-50 p-3">
                                            <label class="mb-1 block text-xs font-semibold text-slate-700">Update image</label>
                                            <input type="file" :name="`update_images[${index}]`" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-[#0b381b] hover:file:bg-emerald-100">
                                            <template x-if="update.image">
                                                <img :src="imageUrl(update.image)" alt="Current update image" onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}'" class="mt-2 h-14 w-24 rounded-lg object-cover ring-1 ring-slate-200">
                                            </template>
                                            <p class="mt-1 text-[11px] text-slate-500" x-text="update.image ? 'Current image saved. Upload another to replace it.' : 'No image yet; the page will use the NSC fallback image.'"></p>
                                        </div>
                                    </article>
                                </template>
                                <p x-show="updateCards.length === 0" class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-5 text-center text-xs text-slate-500">
                                    No updates yet. Add one to share program news.
                                </p>
                            </section>
                        </div>
                    </details>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        Save Program Page Details
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Program Pages ({{ $programDetails->count() }})</h2>
                <div class="space-y-3">
                    @forelse($programDetails as $pd)
                        <div class="flex items-center justify-between gap-3 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">{{ $pd->code }}</span>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $pd->title }}</h3>
                                <a href="{{ route('programs.show', $pd->slug) }}" target="_blank" class="text-xs text-[#0b381b] hover:underline">/programs/{{ $pd->slug }}</a>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" @click='loadDetail(@json($pd))' class="text-xs font-semibold text-[#0b381b] hover:bg-emerald-50 px-2.5 py-1.5 rounded-lg cursor-pointer">
                                    Edit Page Details
                                </button>
                                <form action="{{ route('program-details.destroy', $pd) }}" method="POST" onsubmit="return confirm('Delete this program detail record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:bg-red-50 px-2.5 py-1.5 rounded-lg cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No dedicated program pages saved yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <section class="space-y-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Manage Basic Education</h2>
                <p class="mt-1 text-sm text-slate-600">Add, edit, reorder, or remove school levels and Senior High School tracks.</p>
            </div>

            <div class="grid grid-cols-1 gap-8 xl:grid-cols-2">
                <div
                    x-data="{
                        editingId: null,
                        actionUrl: '{{ route('admin.basic-education-levels.store') }}',
                        stage: 'early_childhood',
                        name: '',
                        sortOrder: 0,
                        startEdit(level) {
                            this.editingId = level.id;
                            this.actionUrl = '/admin-test/basic-education-levels/' + level.id;
                            this.stage = level.stage;
                            this.name = level.name;
                            this.sortOrder = level.sort_order;
                            window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                        },
                        resetForm() {
                            this.editingId = null;
                            this.actionUrl = '{{ route('admin.basic-education-levels.store') }}';
                            this.stage = 'early_childhood';
                            this.name = '';
                            this.sortOrder = 0;
                        }
                    }"
                    class="space-y-6"
                >
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="mb-1 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900" x-text="editingId ? 'Edit School Level' : 'Add School Level'"></h3>
                            <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Cancel Edit</button>
                        </div>
                        <p class="mb-5 text-xs text-slate-500">The level list is configurable from Nursery through Senior High School.</p>

                        <form :action="actionUrl" method="POST" class="space-y-4">
                            @csrf
                            <template x-if="editingId">
                                <input type="hidden" name="_method" value="PUT">
                            </template>
                            <div>
                                <label for="basic-education-stage" class="mb-1 block text-xs font-semibold text-slate-700">School Stage</label>
                                <select id="basic-education-stage" name="stage" x-model="stage" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    @foreach(\App\Models\BasicEducationLevel::STAGES as $stageValue => $stageLabel)
                                        <option value="{{ $stageValue }}">{{ $stageLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="basic-education-name" class="mb-1 block text-xs font-semibold text-slate-700">Level Name</label>
                                <input id="basic-education-name" type="text" name="name" x-model="name" maxlength="100" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div>
                                <label for="basic-education-sort-order" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                                <input id="basic-education-sort-order" type="number" name="sort_order" x-model.number="sortOrder" min="0" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-[#0b381b] py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                                <span x-text="editingId ? 'Save Level Changes' : '+ Add School Level'"></span>
                            </button>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <h3 class="mb-4 text-lg font-bold text-slate-900">School Levels ({{ $basicEducationLevels->count() }})</h3>
                        <div class="space-y-5">
                            @foreach(\App\Models\BasicEducationLevel::STAGES as $stageValue => $stageLabel)
                                <div class="space-y-2">
                                    <h4 class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $stageLabel }}</h4>
                                    @forelse($basicEducationLevels->where('stage', $stageValue) as $basicEducationLevel)
                                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900">{{ $basicEducationLevel->name }}</p>
                                                <p class="text-xs text-slate-500">Order {{ $basicEducationLevel->sort_order }}</p>
                                            </div>
                                            <div class="flex shrink-0 items-center gap-2">
                                                <button type="button" @click='startEdit(@json($basicEducationLevel))' class="rounded-lg px-3 py-1.5 text-xs font-semibold text-[#0b381b] hover:bg-emerald-50">Edit</button>
                                                <form action="{{ route('admin.basic-education-levels.destroy', $basicEducationLevel) }}" method="POST" onsubmit="return confirm('Delete this school level?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="rounded-xl border border-dashed border-slate-200 p-3 text-xs text-slate-500">No levels in this stage yet.</p>
                                    @endforelse
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div
                    x-data="{
                        editingId: null,
                        actionUrl: '{{ route('admin.senior-high-tracks.store') }}',
                        category: 'academic',
                        name: '',
                        sortOrder: 0,
                        startEdit(track) {
                            this.editingId = track.id;
                            this.actionUrl = '/admin-test/senior-high-tracks/' + track.id;
                            this.category = track.category;
                            this.name = track.name;
                            this.sortOrder = track.sort_order;
                            window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                        },
                        resetForm() {
                            this.editingId = null;
                            this.actionUrl = '{{ route('admin.senior-high-tracks.store') }}';
                            this.category = 'academic';
                            this.name = '';
                            this.sortOrder = 0;
                        }
                    }"
                    class="space-y-6"
                >
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="mb-1 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900" x-text="editingId ? 'Edit Senior High Track' : 'Add Senior High Track'"></h3>
                            <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Cancel Edit</button>
                        </div>
                        <p class="mb-5 text-xs text-slate-500">Manage Academic and Technical Vocational tracks and strands displayed under Senior High School.</p>

                        <form :action="actionUrl" method="POST" class="space-y-4">
                            @csrf
                            <template x-if="editingId">
                                <input type="hidden" name="_method" value="PUT">
                            </template>
                            <div>
                                <label for="senior-high-category" class="mb-1 block text-xs font-semibold text-slate-700">Track Category</label>
                                <select id="senior-high-category" name="category" x-model="category" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    @foreach(\App\Models\SeniorHighTrack::CATEGORIES as $categoryValue => $categoryLabel)
                                        <option value="{{ $categoryValue }}">{{ $categoryLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="senior-high-track-name" class="mb-1 block text-xs font-semibold text-slate-700">Track or Strand Name</label>
                                <input id="senior-high-track-name" type="text" name="name" x-model="name" maxlength="150" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div>
                                <label for="senior-high-track-sort-order" class="mb-1 block text-xs font-semibold text-slate-700">Display Order</label>
                                <input id="senior-high-track-sort-order" type="number" name="sort_order" x-model.number="sortOrder" min="0" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <button type="submit" class="w-full rounded-lg bg-[#0b381b] py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900">
                                <span x-text="editingId ? 'Save Track Changes' : '+ Add Senior High Track'"></span>
                            </button>
                        </form>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <h3 class="mb-4 text-lg font-bold text-slate-900">Senior High Tracks ({{ $seniorHighTracks->count() }})</h3>
                        <div class="space-y-3">
                            @forelse($seniorHighTracks as $seniorHighTrack)
                                <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-bold uppercase text-[#0b381b]">
                                            {{ \App\Models\SeniorHighTrack::CATEGORIES[$seniorHighTrack->category] ?? $seniorHighTrack->category }}
                                        </span>
                                        <p class="text-sm font-semibold text-slate-900">{{ $seniorHighTrack->name }}</p>
                                        <p class="text-xs text-slate-500">Order {{ $seniorHighTrack->sort_order }}</p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <button type="button" @click='startEdit(@json($seniorHighTrack))' class="rounded-lg px-3 py-1.5 text-xs font-semibold text-[#0b381b] hover:bg-emerald-50">Edit</button>
                                        <form action="{{ route('admin.senior-high-tracks.destroy', $seniorHighTrack) }}" method="POST" onsubmit="return confirm('Delete this Senior High track?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p class="py-4 text-center text-sm text-slate-500">No Senior High tracks configured yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

       <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- SECTION 2: MANAGE NEWS & EVENTS            -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('admin.news.store') }}',
                title: '',
                category: 'Announcement',
                publishedDate: '{{ date('Y-m-d') }}',
                expiresAt: '',
                excerpt: '',
                body: '',
                isFeatured: false,
                formatDateInput(val) {
                    if (!val) return '';
                    return String(val).slice(0, 10);
                },
                startEdit(news) {
                    this.editingId = news.id;
                    this.actionUrl = '/admin-test/news/' + news.id;
                    this.title = news.title;
                    this.category = news.category;
                    this.publishedDate = this.formatDateInput(news.published_date);
                    this.expiresAt = this.formatDateInput(news.expires_at);
                    this.excerpt = news.excerpt;
                    this.body = news.body || '';
                    this.isFeatured = Boolean(news.is_featured);
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('admin.news.store') }}';
                    this.title = '';
                    this.category = 'Announcement';
                    this.publishedDate = '{{ date('Y-m-d') }}';
                    this.expiresAt = '';
                    this.excerpt = '';
                    this.body = '';
                    this.isFeatured = false;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit News / Event' : 'Publish News / Event'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Publish or adjust an article in the News & Events section.</p>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Headline / Title</label>
                        <input type="text" name="title" x-model="title" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category</label>
                            <select name="category" x-model="category" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="Announcement">Announcement</option>
                                <option value="News">News</option>
                                <option value="Community Updates">Community Updates</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Publish Date</label>
                            <input type="date" name="published_date" x-model="publishedDate" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Expiration Date</label>
                            <input type="date" name="expires_at" x-model="expiresAt" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500 -mt-2">Leave Expiration Date blank to keep the post active without a deadline.</p>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Excerpt / Summary</label>
                        <textarea name="excerpt" x-model="excerpt" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Detailed Article Body</label>
                        <textarea name="body" x-model="body" rows="7" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                        <p class="text-[11px] text-slate-500 mt-1">Supports blank-line paragraphs, **bold** text, bullet lines, and #hashtags.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Cover Image</label>
                        <input type="file" name="image" accept="image/*" :required="!editingId" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                    </div>
                    <div class="flex items-center space-x-2 pt-1">
                        <input type="checkbox" name="is_featured" id="is_featured" x-model="isFeatured" class="rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]">
                        <label for="is_featured" class="text-xs font-medium text-slate-700">Set as Main Featured Banner (Left Card)</label>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition">
                        <span x-text="editingId ? 'Save News Changes' : '+ Publish News'"></span>
                    </button>
                </form>
            </div>

            <!-- List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Published News ({{ $newsItems->count() }})</h2>
                <div class="space-y-3">
                    @forelse($newsItems as $news)
                        @php
                            $isExpired = $news->expires_at
                                ? \Carbon\Carbon::parse($news->expires_at)->toDateString() < now()->toDateString()
                                : false;
                        @endphp
                        <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset($news->image_path) }}" alt="Thumbnail" class="w-14 h-14 rounded-lg object-cover bg-slate-200">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-slate-200 text-slate-700 rounded">{{ $news->category }}</span>
                                        @if($news->is_featured)
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-200 text-amber-900 rounded">Featured Banner</span>
                                        @endif
                                        @if($isExpired)
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-rose-100 text-rose-700 rounded">Expired (Hidden)</span>
                                        @elseif($news->expires_at)
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded">Active</span>
                                        @else
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-slate-100 text-slate-700 rounded">No expiration</span>
                                        @endif
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $news->title }}</h3>
                                    <p class="text-xs text-slate-500">
                                        Published {{ \Carbon\Carbon::parse($news->published_date)->format('M j, Y') }}
                                        @if($news->expires_at)
                                            · Expires {{ \Carbon\Carbon::parse($news->expires_at)->format('M j, Y') }}
                                        @else
                                            · No expiration
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click='startEdit(@json($news))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('admin.news.destroy', $news) }}" method="POST" onsubmit="return confirm('Delete this news item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No news items found in the database.</p>
                    @endforelse
                </div>
            </div>
        </section>
        
        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- SECTION 3: MANAGE ADMINISTRATION & BOARD   -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('board-members.store') }}',
                parentId: '',
                name: '',
                role: '',
                department: '',
                groupLabel: '',
                sortOrder: 0,
                startEdit(member) {
                    this.editingId = member.id;
                    this.actionUrl = '/board-members/' + member.id;
                    this.parentId = member.parent_id ?? '';
                    this.name = member.name;
                    this.role = member.role;
                    this.department = member.department ?? '';
                    this.groupLabel = member.group_label ?? '';
                    this.sortOrder = member.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('board-members.store') }}';
                    this.parentId = '';
                    this.name = '';
                    this.role = '';
                    this.department = '';
                    this.groupLabel = '';
                    this.sortOrder = 0;
                }
            }"
            class="space-y-8"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Add / Edit Form -->
                <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                    <div class="flex items-center justify-between mb-1">
                        <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Board Member' : 'Add Board Member'"></h2>
                        <button
                            type="button"
                            x-show="editingId"
                            @click="resetForm()"
                            class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                        >
                            Cancel Edit
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mb-5">Build or adjust the Administration &amp; Board hierarchy.</p>

                    <form action="{{ route('board-members.store') }}" :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <template x-if="editingId">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Reports To (Parent Position)</label>
                            <select name="parent_id" x-model="parentId" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="">— Top Level (Root Node) —</option>
                                @foreach($allBoardMembers as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->role }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name</label>
                            <input type="text" name="name" x-model="name" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Position / Role</label>
                            <input type="text" name="role" x-model="role" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Office / Unit (Optional)</label>
                                <input type="text" name="department" x-model="department" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                                <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">
                                Umbrella / Category Label <span class="text-slate-400 font-normal">(Optional)</span>
                            </label>
                            <input
                                type="text"
                                name="group_label"
                                x-model="groupLabel"
                                list="group-label-suggestions"
                                placeholder="e.g. Board of Trustees, Academic Deans"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="group-label-suggestions">
                                @foreach($allBoardMembers->pluck('group_label')->filter()->unique() as $existingLabel)
                                    <option value="{{ $existingLabel }}">
                                @endforeach
                            </datalist>
                            <p class="text-[11px] text-slate-400 mt-1">Members under the same parent with the same label are grouped together.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Portrait Photo</label>
                            <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                            <span x-text="editingId ? 'Save Changes' : '+ Add Board Member'"></span>
                        </button>
                    </form>
                </div>

                <!-- Member Directory List -->
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                    <h2 class="text-xl font-bold text-slate-900 mb-4">Board &amp; Administration Members ({{ $allBoardMembers->count() }})</h2>
                    <div class="space-y-3">
                        @forelse($allBoardMembers as $member)
                            <div class="flex items-center justify-between p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                                <div class="flex items-center space-x-3">
                                    @if($member->photo)
                                        <img src="{{ asset($member->photo) }}" alt="{{ $member->name }}" class="w-12 h-12 rounded-full object-cover object-top bg-slate-200">
                                    @else
                                        <div class="w-12 h-12 rounded-full bg-emerald-100 text-[#0b381b] font-bold text-xs flex items-center justify-center">
                                            {{ collect(explode(' ', $member->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">{{ $member->role }}</span>
                                            @if($member->parent)
                                                <span class="text-[10px] text-slate-500">Reports to: {{ $member->parent->name }}</span>
                                            @else
                                                <span class="text-[10px] font-semibold text-amber-700">Top Level</span>
                                            @endif
                                        </div>
                                        <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $member->name }}</h3>
                                        @if($member->department)
                                            <p class="text-xs text-slate-500">{{ $member->department }}</p>
                                        @endif
                                        @if($member->group_label)
                                            <span class="inline-block mt-1 text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-100 text-amber-900 rounded">
                                                {{ $member->group_label }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2">
                                    <button
                                        type="button"
                                        @click='startEdit(@json($member))'
                                        class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <form action="{{ route('board-members.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 py-4 text-center">No board members found in the database.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Live Tree Preview in Sandbox -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h3 class="text-base font-bold text-slate-900 mb-4">Live Tree Preview</h3>
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6">
                    @if($boardRoots->isEmpty())
                        <p class="text-xs text-slate-500 text-center py-6">Add a board member above to preview the tree.</p>
                    @else
                        <x-org-chart :roots="$boardRoots" :members="$allBoardMembers" />
                    @endif
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- SECTION 4: ACCREDITATION & RECOGNITION     -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('accreditations.store') }}',
                badgeNumber: '01',
                title: '',
                subtitle: '',
                description: '',
                theme: 'forest',
                icon: 'award',
                sortOrder: 0,
                startEdit(card) {
                    this.editingId = card.id;
                    this.actionUrl = '/accreditations/' + card.id;
                    this.badgeNumber = card.badge_number ?? '01';
                    this.title = card.title;
                    this.subtitle = card.subtitle ?? '';
                    this.description = card.description;
                    this.theme = card.theme ?? 'forest';
                    this.icon = card.icon ?? 'award';
                    this.sortOrder = card.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('accreditations.store') }}';
                    this.badgeNumber = '01';
                    this.title = '';
                    this.subtitle = '';
                    this.description = '';
                    this.theme = 'forest';
                    this.icon = 'award';
                    this.sortOrder = 0;
                }
            }"
            class="space-y-8"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Add / Edit Form -->
                <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                    <div class="flex items-center justify-between mb-1">
                        <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Recognition Card' : 'Add Recognition Card'"></h2>
                        <button
                            type="button"
                            x-show="editingId"
                            @click="resetForm()"
                            class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                        >
                            Cancel Edit
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mb-5">Customize accreditation and recognition tiles for the About Us page.</p>

                    <form action="{{ route('accreditations.store') }}" :action="actionUrl" method="POST" class="space-y-4">
                        @csrf
                        <template x-if="editingId">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Number</label>
                                <input type="text" name="badge_number" x-model="badgeNumber" maxlength="10" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Card Title</label>
                                <input type="text" name="title" x-model="title" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle / Body (Optional)</label>
                            <input type="text" name="subtitle" x-model="subtitle" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Details / Description</label>
                            <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Palette Shade</label>
                                <select name="theme" x-model="theme" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    <option value="forest">Forest Green</option>
                                    <option value="gold">Warm Gold</option>
                                    <option value="emerald">Emerald</option>
                                    <option value="pine">Deep Pine</option>
                                    <option value="amber">Rich Amber</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Icon</label>
                                <select name="icon" x-model="icon" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                                    <option value="award">Shield Check</option>
                                    <option value="book">Book</option>
                                    <option value="chart">Growth Bars</option>
                                    <option value="check">Check Circle</option>
                                    <option value="bulb">Lightbulb</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                                <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                            <span x-text="editingId ? 'Save Card Changes' : '+ Add Recognition Card'"></span>
                        </button>
                    </form>
                </div>

                <!-- Saved Cards List -->
                <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                    <h2 class="text-xl font-bold text-slate-900 mb-4">Configured Cards ({{ $accreditations->count() }})</h2>
                    <div class="space-y-3">
                        @forelse($accreditations as $card)
                            <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">#{{ $card->badge_number }}</span>
                                        <span class="text-[10px] font-semibold uppercase px-2 py-0.5 bg-slate-100 text-slate-700 rounded">{{ $card->theme }}</span>
                                        <span class="text-[10px] text-slate-400">Order: {{ $card->sort_order }}</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $card->title }}</h3>
                                    <p class="text-xs text-slate-500 line-clamp-1">{{ $card->description }}</p>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <button
                                        type="button"
                                        @click='startEdit(@json($card))'
                                        class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                    >
                                        Edit
                                    </button>
                                    <form action="{{ route('accreditations.destroy', $card) }}" method="POST" onsubmit="return confirm('Delete this card?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 py-4 text-center">No cards in the database yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Live Grid Preview -->
            <div class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h3 class="text-base font-bold text-slate-900 mb-4">Live Grid Preview</h3>
                <x-accreditation-grid :items="$accreditations" />
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- SECTION 5: MANAGE OFFICE DIRECTORY         -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('office-directories.store') }}',
                name: '',
                category: '',
                phone: '',
                email: '',
                sortOrder: 0,
                startEdit(office) {
                    this.editingId = office.id;
                    this.actionUrl = '/office-directories/' + office.id;
                    this.name = office.name;
                    this.category = office.category;
                    this.phone = office.phone ?? '';
                    this.email = office.email ?? '';
                    this.sortOrder = office.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('office-directories.store') }}';
                    this.name = '';
                    this.category = '';
                    this.phone = '';
                    this.email = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Directory Office' : 'Add Directory Office'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage departments, offices, and contact channels on the Office Directory page.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Office / Department Name</label>
                        <input type="text" name="name" x-model="name" required placeholder="e.g. Office of the Registrar" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category / Group</label>
                            <input
                                type="text"
                                name="category"
                                x-model="category"
                                list="office-category-suggestions"
                                required
                                placeholder="e.g. Colleges, Academics Support"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="office-category-suggestions">
                                @foreach($offices->pluck('category')->filter()->unique() as $existingCategory)
                                    <option value="{{ $existingCategory }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone / Mobile (Optional)</label>
                            <input type="text" name="phone" x-model="phone" placeholder="+63 917 000 0000" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email Address (Optional)</label>
                            <input type="email" name="email" x-model="email" placeholder="office@nsc.edu.ph" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Office Changes' : '+ Add Office'"></span>
                    </button>
                </form>
            </div>

            <!-- Directory List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Directory Offices ({{ $offices->count() }})</h2>
                <div class="space-y-3">
                    @forelse($offices as $office)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-emerald-100 text-[#0b381b] rounded">{{ $office->category }}</span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $office->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $office->name }}</h3>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 mt-0.5">
                                    @if($office->phone)
                                        <span>{{ $office->phone }}</span>
                                    @endif
                                    @if($office->email)
                                        <span>{{ $office->email }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($office))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('office-directories.destroy', $office) }}" method="POST" onsubmit="return confirm('Delete this office?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No directory offices added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- SECTION 6: MANAGE CAMPUS FACILITIES        -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('facilities.store') }}',
                name: '',
                category: '',
                description: '',
                featuresInput: '',
                sortOrder: 0,
                startEdit(facility) {
                    this.editingId = facility.id;
                    this.actionUrl = '/facilities/' + facility.id;
                    this.name = facility.name;
                    this.category = facility.category;
                    this.description = facility.description;
                    this.featuresInput = Array.isArray(facility.features) ? facility.features.join(', ') : '';
                    this.sortOrder = facility.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('facilities.store') }}';
                    this.name = '';
                    this.category = '';
                    this.description = '';
                    this.featuresInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Facility' : 'Add Facility'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage campus rooms, labs, and amenities shown in the Facilities showcase.</p>

                <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Facility Name</label>
                        <input type="text" name="name" x-model="name" required placeholder="e.g. Audio Visual Room" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category Badge</label>
                            <input
                                type="text"
                                name="category"
                                x-model="category"
                                list="facility-category-suggestions"
                                required
                                placeholder="e.g. Academic, Technology"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="facility-category-suggestions">
                                @foreach($facilities->pluck('category')->filter()->unique() as $existingCategory)
                                    <option value="{{ $existingCategory }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
                        <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Equipment / Features <span class="text-slate-400 font-normal">(Comma-separated)</span>
                        </label>
                        <input
                            type="text"
                            name="features_input"
                            x-model="featuresInput"
                            placeholder="e.g. Projector, Sound System, Recording Equipment"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Facility Photo (4:3 Recommended)</label>
                        <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-[#0b381b] hover:file:bg-emerald-100">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Facility Changes' : '+ Add Facility'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved Facilities List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Campus Facilities ({{ $facilities->count() }})</h2>
                <div class="space-y-3">
                    @forelse($facilities as $facility)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($facility->image_path)
                                    <img src="{{ asset($facility->image_path) }}" alt="{{ $facility->name }}" class="w-16 h-12 rounded-lg object-cover bg-slate-200 shrink-0">
                                @else
                                    <div class="w-16 h-12 rounded-lg bg-slate-100 text-slate-400 text-[10px] font-semibold flex items-center justify-center shrink-0">
                                        No Photo
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-300/90 text-slate-900 rounded-full">{{ $facility->category }}</span>
                                        <span class="text-[10px] text-slate-400">Order: {{ $facility->sort_order }}</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $facility->name }}</h3>
                                    @if(!empty($facility->features))
                                        <p class="text-xs text-slate-500 truncate">{{ implode(' • ', $facility->features) }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($facility))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('facilities.destroy', $facility) }}" method="POST" onsubmit="return confirm('Delete this facility?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No facilities added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('academic-calendar.store') }}',
                updateUrl: '{{ route('academic-calendar.update', ['academicCalendarEvent' => '__event_id__']) }}',
                academicTerm: '',
                title: '',
                category: 'Academic',
                startDate: '',
                endDate: '',
                notes: '',
                sortOrder: 0,
                toInputDate(val) {
                    return val ? String(val).slice(0, 10) : '';
                },
                startEdit(entry) {
                    this.editingId = entry.id;
                    this.actionUrl = this.updateUrl.replace('__event_id__', entry.id);
                    this.academicTerm = entry.academic_term ?? '';
                    this.title = entry.title ?? '';
                    this.category = entry.category ?? 'Academic';
                    this.startDate = this.toInputDate(entry.start_date);
                    this.endDate = this.toInputDate(entry.end_date);
                    this.notes = entry.notes ?? '';
                    this.sortOrder = entry.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('academic-calendar.store') }}';
                    this.academicTerm = '';
                    this.title = '';
                    this.category = 'Academic';
                    this.startDate = '';
                    this.endDate = '';
                    this.notes = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Calendar Entry' : 'Add Calendar Entry'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage semester milestones, exams, and school dates for the Academic Calendar.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Academic Term / Semester</label>
                        <input
                            type="text"
                            name="academic_term"
                            x-model="academicTerm"
                            list="calendar-term-suggestions"
                            required
                            placeholder="e.g. 1st Semester SY 2026–2027"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                        <datalist id="calendar-term-suggestions">
                            @foreach($calendarEvents->pluck('academic_term')->filter()->unique() as $existingTerm)
                                <option value="{{ $existingTerm }}">
                            @endforeach
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Event / Milestone Title</label>
                        <input
                            type="text"
                            name="title"
                            x-model="title"
                            required
                            placeholder="e.g. Start of Classes"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Category</label>
                            <input
                                type="text"
                                name="category"
                                x-model="category"
                                list="calendar-category-suggestions"
                                required
                                placeholder="e.g. Enrollment, Exams, Holiday"
                                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                            >
                            <datalist id="calendar-category-suggestions">
                                @foreach($calendarEvents->pluck('category')->filter()->unique() as $existingCat)
                                    <option value="{{ $existingCat }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Start Date</label>
                            <input type="date" name="start_date" x-model="startDate" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">End Date (Optional)</label>
                            <input type="date" name="end_date" x-model="endDate" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Notes (Optional)</label>
                        <textarea name="notes" x-model="notes" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Calendar Changes' : '+ Add Calendar Entry'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Calendar Entries ({{ $calendarEvents->count() }})</h2>
                <div class="space-y-3">
                    @forelse($calendarEvents as $entry)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 bg-amber-300/90 text-slate-900 rounded-full">{{ $entry->category }}</span>
                                    <span class="text-[11px] font-semibold text-[#0b381b]">{{ $entry->academic_term }}</span>
                                    <span class="text-[11px] text-slate-500">
                                        {{ $entry->start_date?->format('M d, Y') }}
                                        @if($entry->end_date && $entry->end_date->ne($entry->start_date))
                                            &ndash; {{ $entry->end_date->format('M d, Y') }}
                                        @endif
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $entry->title }}</h3>
                                @if($entry->notes)
                                    <p class="text-xs text-slate-500 truncate">{{ $entry->notes }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($entry))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('academic-calendar.destroy', $entry) }}" method="POST" onsubmit="return confirm('Delete this calendar entry?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No calendar entries added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- 1. MANAGE ENROLLMENT STEPS                 -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('enrollment-steps.store') }}',
                stepNumber: 1,
                title: '',
                description: '',
                sortOrder: 1,
                startEdit(st) {
                    this.editingId = st.id;
                    this.actionUrl = '/enrollment-steps/' + st.id;
                    this.stepNumber = st.step_number ?? 1;
                    this.title = st.title ?? '';
                    this.description = st.description ?? '';
                    this.sortOrder = st.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('enrollment-steps.store') }}';
                    this.stepNumber = 1;
                    this.title = '';
                    this.description = '';
                    this.sortOrder = 1;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Enrollment Step' : 'Add Enrollment Step'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Configure the numbered steps under "How to Enroll at NSC".</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Step Number</label>
                            <input type="number" name="step_number" x-model="stepNumber" min="1" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Sort Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Step Title</label>
                        <input type="text" name="title" x-model="title" required placeholder="e.g. Student Information Profile" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Step Instructions</label>
                        <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Step Changes' : '+ Add Enrollment Step'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Enrollment Steps ({{ $enrollmentSteps->count() }})</h2>
                <div class="space-y-3">
                    @forelse($enrollmentSteps as $st)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="w-7 h-7 rounded-full bg-[#0b381b] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">{{ $st->step_number }}</span>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ $st->title }}</h3>
                                    <p class="text-xs text-slate-500 line-clamp-2">{{ $st->description }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($st))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('enrollment-steps.destroy', $st) }}" method="POST" onsubmit="return confirm('Delete this enrollment step?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No database steps added yet (public view displays default steps).</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- 2. MANAGE ENROLLMENT DOCUMENT REQUIREMENTS    -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('enrollment-requirements.store') }}',
                studentType: 'freshmen',
                title: '',
                description: '',
                sortOrder: 0,
                filterType: 'all',
                startEdit(req) {
                    this.editingId = req.id;
                    this.actionUrl = '/enrollment-requirements/' + req.id;
                    this.studentType = req.student_type ?? 'freshmen';
                    this.title = req.title ?? '';
                    this.description = req.description ?? '';
                    this.sortOrder = req.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('enrollment-requirements.store') }}';
                    this.studentType = 'freshmen';
                    this.title = '';
                    this.description = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Document Requirement' : 'Add Document Requirement'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage admission document requirements per student category.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Student Type</label>
                            <select name="student_type" x-model="studentType" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                @foreach(\App\Models\EnrollmentRequirement::TYPES as $typeKey => $typeInfo)
                                    <option value="{{ $typeKey }}">{{ $typeInfo['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Document / Requirement Title</label>
                        <input type="text" name="title" x-model="title" required placeholder="e.g. Form 138 (Report Card)" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Details / Instructions (Optional)</label>
                        <textarea name="description" x-model="description" rows="2" placeholder="e.g. Original copy from Senior High School" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Requirement Changes' : '+ Add Document Requirement'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="text-xl font-bold text-slate-900">Document Requirements ({{ $enrollmentRequirements->count() }})</h2>

                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="filterType = 'all'" :class="filterType === 'all' ? 'bg-[#0b381b] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-semibold transition cursor-pointer">All</button>
                        @foreach(\App\Models\EnrollmentRequirement::TYPES as $typeKey => $typeInfo)
                            <button type="button" @click="filterType = '{{ $typeKey }}'" :class="filterType === '{{ $typeKey }}' ? 'bg-[#0b381b] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg text-xs font-semibold transition cursor-pointer">{{ $typeInfo['label'] }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse($enrollmentRequirements as $req)
                        @php
                            $typeLabel = \App\Models\EnrollmentRequirement::TYPES[$req->student_type]['label'] ?? ucfirst($req->student_type);
                        @endphp
                        <div
                            x-show="filterType === 'all' || filterType === '{{ $req->student_type }}'"
                            class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50"
                        >
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">{{ $typeLabel }}</span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $req->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $req->title }}</h3>
                                @if($req->description)
                                    <p class="text-xs text-slate-500 truncate">{{ $req->description }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($req))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('enrollment-requirements.destroy', $req) }}" method="POST" onsubmit="return confirm('Delete this requirement?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No database requirements added yet (public view displays default items).</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- 3. MANAGE ENROLLMENT FAQS                  -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('enrollment-faqs.store') }}',
                question: '',
                answer: '',
                subHeading: '',
                subDescription: '',
                bulletsInput: '',
                sortOrder: 0,
                startEdit(faq) {
                    this.editingId = faq.id;
                    this.actionUrl = '/enrollment-faqs/' + faq.id;
                    this.question = faq.question ?? '';
                    this.answer = faq.answer ?? '';
                    this.subHeading = faq.sub_heading ?? '';
                    this.subDescription = faq.sub_description ?? '';
                    this.bulletsInput = Array.isArray(faq.bullets) ? faq.bullets.join('\n') : '';
                    this.sortOrder = faq.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('enrollment-faqs.store') }}';
                    this.question = '';
                    this.answer = '';
                    this.subHeading = '';
                    this.subDescription = '';
                    this.bulletsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Enrollment FAQ' : 'Add Enrollment FAQ'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage admission questions, sub-headings, and bullet guidelines.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-4 gap-3">
                        <div class="col-span-3">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Question</label>
                            <input type="text" name="question" x-model="question" required placeholder="e.g. What if I am a former student who wants to be readmitted?" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Answer Paragraph (Optional)</label>
                        <textarea name="answer" x-model="answer" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sub-heading (Optional)</label>
                        <input type="text" name="sub_heading" x-model="subHeading" placeholder="e.g. Categories of International Student Applicants" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sub-heading Note (Optional)</label>
                        <textarea name="sub_description" x-model="subDescription" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Bullet Items <span class="text-slate-400 font-normal">(1 per line)</span></label>
                        <textarea name="bullets_input" x-model="bulletsInput" rows="4" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save FAQ Changes' : '+ Add Enrollment FAQ'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Enrollment FAQs ({{ $enrollmentFaqs->count() }})</h2>
                <div class="space-y-3">
                    @forelse($enrollmentFaqs as $faq)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <span class="text-[10px] text-slate-400">Order: {{ $faq->sort_order }}</span>
                                <h3 class="text-sm font-bold text-slate-900 truncate">{{ $faq->question }}</h3>
                                <p class="text-xs text-slate-500 truncate">
                                    {{ $faq->answer ?: ($faq->sub_heading ?: 'Bullet list FAQ') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($faq))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('enrollment-faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Delete this FAQ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No database FAQs added yet (public view displays default FAQs).</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- MANAGE SCHOLARSHIPS & FINANCIAL AID        -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('scholarships.store') }}',
                section: 'ched',
                title: '',
                benefitHighlight: '',
                description: '',
                requirementsInput: '',
                stepsInput: '',
                sortOrder: 0,
                startEdit(item) {
                    this.editingId = item.id;
                    this.actionUrl = '/scholarships/' + item.id;
                    this.section = item.section ?? 'ched';
                    this.title = item.title ?? '';
                    this.benefitHighlight = item.benefit_highlight ?? '';
                    this.description = item.description ?? '';
                    this.requirementsInput = Array.isArray(item.requirements) ? item.requirements.join('\n') : '';
                    this.stepsInput = Array.isArray(item.application_steps) ? item.application_steps.join('\n') : '';
                    this.sortOrder = item.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('scholarships.store') }}';
                    this.section = 'ched';
                    this.title = '';
                    this.benefitHighlight = '';
                    this.description = '';
                    this.requirementsInput = '';
                    this.stepsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Scholarship' : 'Add Scholarship'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage CHED and government/partner financial aid accordions.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Section Group</label>
                            <select name="section" x-model="section" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="ched">CHED Scholarship Programs</option>
                                <option value="government">Other / Government Scholarships</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Program Title</label>
                        <input type="text" name="title" x-model="title" required placeholder="e.g. Tertiary Education Subsidy (TES)" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Benefit / Grant Highlight (Optional)</label>
                        <input type="text" name="benefit_highlight" x-model="benefitHighlight" placeholder="e.g. ₱13,500 per semester, or ₱27,000 per school year." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Overview Description</label>
                        <textarea name="description" x-model="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Requirements <span class="text-slate-400 font-normal">(One bullet per line)</span>
                        </label>
                        <textarea name="requirements_input" x-model="requirementsInput" rows="3" placeholder="A bona fide student officially enrolled at NSC." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Application Steps <span class="text-slate-400 font-normal">(One step per line)</span>
                        </label>
                        <textarea name="steps_input" x-model="stepsInput" rows="3" placeholder="Complete enrollment at NSC.&#10;Submit required documents to the Scholarship Office." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Scholarship Changes' : '+ Add Scholarship Program'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved Scholarships List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Scholarship Programs ({{ $scholarships->count() }})</h2>
                <div class="space-y-3">
                    @forelse($scholarships as $item)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $item->section === 'ched' ? 'bg-emerald-100 text-[#0b381b]' : 'bg-amber-300/90 text-slate-900' }}">
                                        {{ $item->section === 'ched' ? 'CHED Program' : 'Government / Other' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $item->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $item->title }}</h3>
                                @if($item->benefit_highlight)
                                    <p class="text-xs font-medium text-[#0b381b] truncate">{{ $item->benefit_highlight }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($item))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('scholarships.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this scholarship program?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No scholarship programs added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- MANAGE EMERGENCY & DISASTER CONTACTS       -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('emergency-contacts.store') }}',
                groupType: 'team',
                name: '',
                roleOrNote: '',
                phone: '',
                sortOrder: 0,
                startEdit(contact) {
                    this.editingId = contact.id;
                    this.actionUrl = '/emergency-contacts/' + contact.id;
                    this.groupType = contact.group_type ?? 'team';
                    this.name = contact.name ?? '';
                    this.roleOrNote = contact.role_or_note ?? '';
                    this.phone = contact.phone ?? '';
                    this.sortOrder = contact.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('emergency-contacts.store') }}';
                    this.groupType = 'team';
                    this.name = '';
                    this.roleOrNote = '';
                    this.phone = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Emergency Contact' : 'Add Emergency Contact'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage campus safety team members and external emergency response hotlines.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Contact Group</label>
                            <select name="group_type" x-model="groupType" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="team">NSC Emergency Response Team</option>
                                <option value="office">Disaster &amp; Emergency Offices</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            <span x-text="groupType === 'team' ? 'Responder Full Name' : 'Agency / Office Name'"></span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            x-model="name"
                            required
                            :placeholder="groupType === 'team' ? 'e.g. Juan Dela Cruz' : 'e.g. MDRRMO / Bureau of Fire Protection'"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Phone / Hotline Number</label>
                        <input
                            type="text"
                            name="phone"
                            x-model="phone"
                            required
                            placeholder="e.g. 0917-123-4567"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Role or Note (Optional)</label>
                        <input
                            type="text"
                            name="role_or_note"
                            x-model="roleOrNote"
                            placeholder="e.g. Safety Officer / 24/7 Dispatch"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Contact Changes' : '+ Add Emergency Contact'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved Contacts List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Emergency Contacts ({{ $emergencyContacts->count() }})</h2>
                <div class="space-y-3">
                    @forelse($emergencyContacts as $contact)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $contact->group_type === 'team' ? 'bg-emerald-100 text-[#0b381b]' : 'bg-amber-300/90 text-slate-900' }}">
                                        {{ $contact->group_type === 'team' ? 'Response Team' : 'Response Office' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $contact->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $contact->name }}</h3>
                                <p class="text-xs font-semibold text-[#0b381b]">
                                    {{ $contact->phone }}
                                    @if($contact->role_or_note)
                                        <span class="text-slate-400 font-normal">&bull; {{ $contact->role_or_note }}</span>
                                    @endif
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($contact))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('emergency-contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Delete this emergency contact?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No emergency contacts added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- MANAGE EMERGENCY PROCEDURES                -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('emergency-procedures.store') }}',
                title: '',
                subtitle: '',
                icon: 'fire',
                stepsInput: '',
                sortOrder: 0,
                formatStepsForTextarea(steps) {
                    if (!Array.isArray(steps)) return '';
                    const lines = [];
                    steps.forEach(step => {
                        if (typeof step === 'string') {
                            lines.push(step);
                        } else {
                            if (step.text) lines.push(step.text);
                            if (Array.isArray(step.sub_items)) {
                                step.sub_items.forEach(sub => lines.push('- ' + sub));
                            }
                        }
                    });
                    return lines.join('\n');
                },
                startEdit(proc) {
                    this.editingId = proc.id;
                    this.actionUrl = '/emergency-procedures/' + proc.id;
                    this.title = proc.title ?? '';
                    this.subtitle = proc.subtitle ?? '';
                    this.icon = proc.icon ?? 'alert';
                    this.stepsInput = this.formatStepsForTextarea(proc.steps);
                    this.sortOrder = proc.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('emergency-procedures.store') }}';
                    this.title = '';
                    this.subtitle = '';
                    this.icon = 'fire';
                    this.stepsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <!-- Add / Edit Form -->
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Emergency Procedure' : 'Add Emergency Procedure'"></h2>
                    <button
                        type="button"
                        x-show="editingId"
                        @click="resetForm()"
                        class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer"
                    >
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Create step-by-step emergency response cards (Fire, Earthquake, Severe Weather, Medical, etc.).</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Procedure Title</label>
                        <input
                            type="text"
                            name="title"
                            x-model="title"
                            required
                            placeholder="e.g. Fire, Earthquake, Severe Weather"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle (Optional)</label>
                        <input
                            type="text"
                            name="subtitle"
                            x-model="subtitle"
                            placeholder="e.g. Suspicious person, package, activity, or bomb threat"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        >
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Card Icon</label>
                            <select name="icon" x-model="icon" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="fire">Fire</option>
                                <option value="medical">Medical Emergency</option>
                                <option value="weather">Severe Weather</option>
                                <option value="earthquake">Earthquake</option>
                                <option value="alert">Urgent Situation (Warning)</option>
                                <option value="shield">Violent Incident (Shield)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Procedure Steps <span class="text-slate-400 font-normal">(1 step per line; start line with <code class="text-slate-600">- </code> for sub-bullets)</span>
                        </label>
                        <textarea
                            name="steps_input"
                            x-model="stepsInput"
                            rows="6"
                            required
                            placeholder="Call the authorities.&#10;- Bureau of Fire Protection: 0917-000-0000&#10;- Municipal Police Station: 0918-000-0000&#10;State who, what, where, when, why, and how the situation occurred."
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"
                        ></textarea>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Procedure Changes' : '+ Add Emergency Procedure'"></span>
                    </button>
                </form>
            </div>

            <!-- Saved Procedures List -->
            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Emergency Procedures ({{ $emergencyProcedures->count() }})</h2>
                <div class="space-y-3">
                    @forelse($emergencyProcedures as $proc)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">
                                        {{ ucfirst($proc->icon) }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">
                                        {{ count($proc->steps ?? []) }} steps &bull; Order: {{ $proc->sort_order }}
                                    </span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $proc->title }}</h3>
                                @if($proc->subtitle)
                                    <p class="text-xs text-slate-500 truncate">{{ $proc->subtitle }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    @click='startEdit(@json($proc))'
                                    class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                >
                                    Edit
                                </button>
                                <form action="{{ route('emergency-procedures.destroy', $proc) }}" method="POST" onsubmit="return confirm('Delete this emergency procedure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No emergency procedures added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- 1. MANAGE OSAS PROFILE & OFFICE CARD       -->
        <!-- ========================================== -->
        <section class="bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
            <div class="mb-5">
                <h2 class="text-xl font-bold text-slate-900">Office of Student Affairs and Services (OSAS) Profile</h2>
                <p class="text-xs text-slate-500 mt-0.5">Edit the OSAS overview, service pills, basic processes, and office contact card.</p>
            </div>

            @php
                $osasCurrentServices = is_array($osasProfile?->services)
                    ? implode("\n", $osasProfile->services)
                    : '';
            @endphp

            <form action="{{ route('osas-profile.save') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Eyebrow Label</label>
                        <input type="text" name="eyebrow" value="{{ old('eyebrow', $osasProfile->eyebrow ?? 'About') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Main Heading</label>
                        <input type="text" name="heading" value="{{ old('heading', $osasProfile->heading ?? 'Who We Are') }}" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Overview Description</label>
                    <textarea name="description" rows="3" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">{{ old('description', $osasProfile->description ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Services Section Label</label>
                        <input type="text" name="services_label" value="{{ old('services_label', $osasProfile->services_label ?? 'Services Offered') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Services Offered Pills <span class="text-slate-400 font-normal">(One service per line)</span>
                        </label>
                        <textarea name="services_input" rows="4" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">{{ old('services_input', $osasCurrentServices) }}</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Processes Label</label>
                        <input type="text" name="processes_label" value="{{ old('processes_label', $osasProfile->processes_label ?? 'Basic Processes') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Basic Processes Line</label>
                        <input type="text" name="basic_processes" value="{{ old('basic_processes', $osasProfile->basic_processes ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-4">
                    <h3 class="text-sm font-bold text-slate-900 mb-3">OSAS Office Contact Card</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Card Header Title</label>
                            <input type="text" name="office_title" value="{{ old('office_title', $osasProfile->office_title ?? 'OSAS Office') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Location</label>
                            <input type="text" name="location" value="{{ old('location', $osasProfile->location ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Office Hours</label>
                            <input type="text" name="office_hours" value="{{ old('office_hours', $osasProfile->office_hours ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $osasProfile->phone ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                            <input type="text" name="email" value="{{ old('email', $osasProfile->email ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Facebook Display Text / Handle</label>
                            <input type="text" name="facebook_label" value="{{ old('facebook_label', $osasProfile->facebook_label ?? '') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div class="md:col-span-2 lg:col-span-3">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Facebook URL (Optional)</label>
                            <input type="text" name="facebook_url" value="{{ old('facebook_url', $osasProfile->facebook_url ?? '') }}" placeholder="https://facebook.com/nscosas" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        Save OSAS Profile
                    </button>
                </div>
            </form>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- 2. MANAGE OSAS STUDENT ORGANIZATIONS       -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('osas-organizations.store') }}',
                name: '',
                specialization: '',
                facultyAdviser: '',
                presidentHead: '',
                sortOrder: 0,
                startEdit(org) {
                    this.editingId = org.id;
                    this.actionUrl = '/osas-organizations/' + org.id;
                    this.name = org.name ?? '';
                    this.specialization = org.specialization ?? '';
                    this.facultyAdviser = org.faculty_adviser ?? '';
                    this.presidentHead = org.president_head ?? '';
                    this.sortOrder = org.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('osas-organizations.store') }}';
                    this.name = '';
                    this.specialization = '';
                    this.facultyAdviser = '';
                    this.presidentHead = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit Student Organization' : 'Add Student Organization'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Manage accredited student organizations, councils, and officers.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Organization Name</label>
                        <input type="text" name="name" x-model="name" required placeholder="e.g. Student Council of Leaders (SCL)" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Specialization</label>
                            <input type="text" name="specialization" x-model="specialization" required placeholder="e.g. Student Government — General" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Faculty Adviser (Optional)</label>
                        <input type="text" name="faculty_adviser" x-model="facultyAdviser" placeholder="e.g. Juan Dela Cruz" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">President / Head (Optional)</label>
                        <input type="text" name="president_head" x-model="presidentHead" placeholder="e.g. Maria Santos" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Organization Changes' : '+ Add Student Organization'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Accredited Organizations ({{ $osasOrganizations->count() }})</h2>
                <div class="space-y-3">
                    @forelse($osasOrganizations as $org)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">{{ $org->specialization }}</span>
                                    <span class="text-[10px] text-slate-400">Order: {{ $org->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $org->name }}</h3>
                                <p class="text-xs text-slate-500 truncate">
                                    Adviser: {{ $org->faculty_adviser ?: '—' }} &bull; Head: {{ $org->president_head ?: '—' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($org))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('osas-organizations.destroy', $org) }}" method="POST" onsubmit="return confirm('Delete this organization?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No student organizations added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <hr class="border-slate-300">

        <!-- ========================================== -->
        <!-- 3. MANAGE OSAS PROGRAM & SERVICE CARDS     -->
        <!-- ========================================== -->
        <section
            x-data="{
                editingId: null,
                actionUrl: '{{ route('osas-service-cards.store') }}',
                title: '',
                subtitle: '',
                summary: '',
                icon: 'users',
                showInOverview: true,
                showInDetails: true,
                detailDescription: '',
                locationNote: '',
                scheduleNote: '',
                contactEmail: '',
                contactPhone: '',
                itemsHeading: 'Services',
                itemsInput: '',
                sortOrder: 0,
                startEdit(card) {
                    this.editingId = card.id;
                    this.actionUrl = '/osas-service-cards/' + card.id;
                    this.title = card.title ?? '';
                    this.subtitle = card.subtitle ?? '';
                    this.summary = card.summary ?? '';
                    this.icon = card.icon ?? 'users';
                    this.showInOverview = Boolean(card.show_in_overview);
                    this.showInDetails = Boolean(card.show_in_details);
                    this.detailDescription = card.detail_description ?? '';
                    this.locationNote = card.location_note ?? '';
                    this.scheduleNote = card.schedule_note ?? '';
                    this.contactEmail = card.contact_email ?? '';
                    this.contactPhone = card.contact_phone ?? '';
                    this.itemsHeading = card.items_heading ?? 'Services';
                    this.itemsInput = Array.isArray(card.items_list) ? card.items_list.join('\n') : '';
                    this.sortOrder = card.sort_order ?? 0;
                    window.scrollTo({ top: this.$el.offsetTop - 24, behavior: 'smooth' });
                },
                resetForm() {
                    this.editingId = null;
                    this.actionUrl = '{{ route('osas-service-cards.store') }}';
                    this.title = '';
                    this.subtitle = '';
                    this.summary = '';
                    this.icon = 'users';
                    this.showInOverview = true;
                    this.showInDetails = true;
                    this.detailDescription = '';
                    this.locationNote = '';
                    this.scheduleNote = '';
                    this.contactEmail = '';
                    this.contactPhone = '';
                    this.itemsHeading = 'Services';
                    this.itemsInput = '';
                    this.sortOrder = 0;
                }
            }"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8"
        >
            <div class="lg:col-span-5 bg-white p-6 rounded-2xl shadow-xs border border-slate-200 h-fit">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="text-xl font-bold text-slate-900" x-text="editingId ? 'Edit OSAS Program Card' : 'Add OSAS Program Card'"></h2>
                    <button type="button" x-show="editingId" @click="resetForm()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
                        Cancel Edit
                    </button>
                </div>
                <p class="text-xs text-slate-500 mb-5">Configure cards for "What We Offer" and the detailed service cards below.</p>

                <form :action="actionUrl" method="POST" class="space-y-4">
                    @csrf
                    <template x-if="editingId">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Card Title</label>
                        <input type="text" name="title" x-model="title" required placeholder="e.g. Sports Development" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle (Detailed Card)</label>
                        <input type="text" name="subtitle" x-model="subtitle" placeholder="e.g. On-campus & off-campus sports programs" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Short Summary ("What We Offer")</label>
                        <textarea name="summary" x-model="summary" rows="2" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Icon</label>
                            <select name="icon" x-model="icon" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:border-[#0b381b] focus:ring-[#0b381b]">
                                <option value="users">Organizations (People)</option>
                                <option value="trophy">Sports (Trophy)</option>
                                <option value="heart">Guidance (Heart)</option>
                                <option value="briefcase">Career (Briefcase)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Order</label>
                            <input type="number" name="sort_order" x-model="sortOrder" min="0" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-5 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="show_in_overview" value="1" x-model="showInOverview" class="rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]">
                            <span>Show in "What We Offer"</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="show_in_details" value="1" x-model="showInDetails" class="rounded border-slate-300 text-[#0b381b] focus:ring-[#0b381b]">
                            <span>Show in Detailed Cards</span>
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Detailed Description (Optional)</label>
                        <textarea name="detail_description" x-model="detailDescription" rows="2" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Location Note (Optional)</label>
                            <input type="text" name="location_note" x-model="locationNote" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Schedule Note (Optional)</label>
                            <input type="text" name="schedule_note" x-model="scheduleNote" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Email (Optional)</label>
                            <input type="text" name="contact_email" x-model="contactEmail" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Phone (Optional)</label>
                            <input type="text" name="contact_phone" x-model="contactPhone" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">List Heading</label>
                            <input type="text" name="items_heading" x-model="itemsHeading" placeholder="e.g. Common Sports" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Bullet Items <span class="text-slate-400 font-normal">(1 per line)</span></label>
                            <textarea name="items_input" x-model="itemsInput" rows="3" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:border-[#0b381b] focus:ring-[#0b381b]"></textarea>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#0b381b] text-white text-sm font-semibold rounded-lg hover:bg-emerald-900 transition cursor-pointer">
                        <span x-text="editingId ? 'Save Card Changes' : '+ Add OSAS Program Card'"></span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-7 bg-white p-6 rounded-2xl shadow-xs border border-slate-200">
                <h2 class="text-xl font-bold text-slate-900 mb-4">OSAS Program Cards ({{ $osasServiceCards->count() }})</h2>
                <div class="space-y-3">
                    @forelse($osasServiceCards as $card)
                        <div class="flex items-center justify-between gap-4 p-3 border border-slate-200 rounded-xl hover:bg-slate-50">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-emerald-100 text-[#0b381b]">{{ ucfirst($card->icon) }}</span>
                                    @if($card->show_in_overview)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-200/80 text-slate-800">Overview</span>
                                    @endif
                                    @if($card->show_in_details)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">Detail Card</span>
                                    @endif
                                    <span class="text-[10px] text-slate-400">Order: {{ $card->sort_order }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $card->title }}</h3>
                                <p class="text-xs text-slate-500 truncate">{{ $card->summary }}</p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click='startEdit(@json($card))' class="text-xs font-semibold text-[#0b381b] hover:text-emerald-900 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                    Edit
                                </button>
                                <form action="{{ route('osas-service-cards.destroy', $card) }}" method="POST" onsubmit="return confirm('Delete this program card?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-3 py-1.5 rounded-lg hover:bg-red-50 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4 text-center">No OSAS program cards added yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
</body>
</html>