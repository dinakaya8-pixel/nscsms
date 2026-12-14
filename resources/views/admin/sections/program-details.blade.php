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
                    <input type="hidden" name="_section" value="{{ $activeSection }}">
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
                                    <input type="hidden" name="_section" value="{{ $activeSection }}">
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
