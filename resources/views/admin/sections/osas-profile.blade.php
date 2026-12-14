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
                <input type="hidden" name="_section" value="{{ $activeSection }}">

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
