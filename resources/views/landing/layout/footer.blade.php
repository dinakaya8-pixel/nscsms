    <!-- Multi-Column Dark Green Footer -->
    <footer id="contact" class="bg-[#0b381b] text-emerald-100 pt-12 sm:pt-16 pb-8 border-t border-emerald-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 sm:gap-10 pb-12 border-b border-emerald-900/60">
                
                <!-- Column 1: Brand / Real Logo Image Area -->
                <div class="sm:col-span-2 lg:col-span-1 flex flex-col items-center sm:items-start text-center sm:text-left">
                    <img src="{{ asset('images/nsc-logo.png') }}" alt="NSC Footer Logo" class="nsc-logo-backdrop w-16 h-16 sm:w-20 sm:h-20 rounded-full object-contain p-2 mb-4">
                    <h4 class="font-bold text-white tracking-wide text-sm">NSC SYSTEM</h4>
                    <p class="text-xs text-emerald-200/80 mt-1">Official Management Portal</p>
                </div>

                <!-- Column 2: General Use Links -->
                <div>
                    <h3 class="text-white font-semibold text-sm mb-4 tracking-wide uppercase">General Use</h3>
                    <ul class="space-y-2.5 text-xs">
                        <li>
                            <a href="/" @click.prevent="activeTab = 'home'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hover:text-white transition">
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="#vision" @click.prevent="activeTab = 'about-vision'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hover:text-white transition">
                                Vision &amp; Mission
                            </a>
                        </li>
                        <li>
                            <a href="#programs" @click.prevent="activeTab = 'academics-programs'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hover:text-white transition">
                                Academics
                            </a>
                        </li>
                        <li>
                            <a href="#enrollment" @click.prevent="activeTab = 'admissions-enrollment'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hover:text-white transition">
                                Admissions
                            </a>
                        </li>
                        <li>
                            <a href="#news" @click.prevent="activeTab = 'more-news'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hover:text-white transition">
                                News and Events
                            </a>
                        </li>
                        <li>
                            <a href="#portal" @click.prevent="activeTab = 'studentLife-portal'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hover:text-white transition">
                                Student Resources
                            </a>
                        </li>
                        <li>
                            <a href="#directory" @click.prevent="activeTab = 'more-directory'; window.scrollTo({top: 0, behavior: 'smooth'})" class="hover:text-white transition">
                                Careers at Portal
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Column 3: Contact Us -->
                <div>
                    <h3 class="text-white font-semibold text-sm mb-4 tracking-wide uppercase">Contact Us</h3>
                    <ul class="space-y-3 text-xs">
                        <li class="flex items-start space-x-2">
                            <span class="mt-0.5 text-amber-400">📍</span>
                            <span class="text-emerald-100/90 leading-relaxed">Barangay Dalakit, Catarman, Northern Samar</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-amber-400">📞</span>
                            <span class="text-emerald-100/90">+63 900 000 0000</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-amber-400">✉️</span>
                            <span class="text-emerald-100/90">support@nscsms.edu.ph</span>
                        </li>
                    </ul>
                </div>

                <!-- Column 4: Connect with Us -->
                <div>
                    <h3 class="text-white font-semibold text-sm mb-4 tracking-wide uppercase">Connect with Us</h3>
                    <p class="text-xs text-emerald-200/80 mb-4 leading-relaxed">
                        Follow us on social media for updates and news.
                    </p>
                    <ul class="space-y-2.5 text-xs">
                        <li>
                            <a href="#" class="flex items-center space-x-2 hover:text-white transition">
                                <span class="text-amber-400 font-bold">f</span>
                                <span>NSC Official Page</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center space-x-2 hover:text-white transition">
                                <span class="text-amber-400">🌐</span>
                                <span>www.nscsms.edu.ph</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Column 5: For Faculty / Staff -->
                <div>
                    <h3 class="text-white font-semibold text-sm mb-4 tracking-wide uppercase">For Faculty/Staff</h3>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="#" class="hover:text-white transition">HR Portal</a></li>
                        <li><a href="#" class="hover:text-white transition">Facilities Requests</a></li>
                        <li><a href="#" class="hover:text-white transition">Professional Development</a></li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-6 text-center text-xs text-emerald-300/70">
                <p>&copy; {{ date('Y') }} Northern Samar Colleges. All rights reserved.</p>
            </div>
        </div>
    </footer>