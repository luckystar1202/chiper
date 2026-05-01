<x-layout>
    <x-slot:title>Selamat Datang di Chirper</x-slot:title>

    @push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        body { font-family: 'DM Sans', sans-serif; }
        .fade-up { opacity: 0; transform: translateY(20px); transition: opacity .6s ease, transform .6s ease; }
        .fade-up.visible { opacity: 1; transform: translateY(0); }
        @keyframes pulse-dot { 0%,100%{opacity:1} 50%{opacity:.4} }
        .dot-pulse { animation: pulse-dot 2s ease-in-out infinite; }
        .feature-card:hover { transform: translateY(-4px); }
        .gold-bar::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:#F5A623; transform:scaleX(0); transform-origin:left; transition:transform .3s ease; border-radius:4px 4px 0 0; }
        .gold-bar:hover::before { transform:scaleX(1); }
    </style>
    @endpush

    {{-- ══════════════════════════════════════════ --}}
    {{-- SECTION 1 · HERO                          --}}
    {{-- ══════════════════════════════════════════ --}}
    <section class="relative min-h-screen flex items-center overflow-hidden" style="background: linear-gradient(135deg,#0D1117 0%,#161e2e 60%,#0D1117 100%);">
        
                <div class="max-w-7xl mx-auto px-6 lg:px-8 pb-24">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($chirps as $chirp)
                    <div class="bg-white/5 border border-white/10 p-6 rounded-2xl backdrop-blur-sm">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-yellow-400 font-semibold">{{ $chirp['author'] }}</span>
                                <p class="text-gray-300 mt-2">{{ $chirp['message'] }}</p>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500 mt-4 italic">
                            {{ $chirp['time'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="absolute top-0 right-0 w-96 h-96 rounded-full pointer-events-none" style="background:radial-gradient(circle,rgba(245,166,35,.12) 0%,transparent 70%); transform:translate(30%,-30%)"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full pointer-events-none" style="background:radial-gradient(circle,rgba(99,102,241,.08) 0%,transparent 70%); transform:translate(-30%,30%)"></div>

        <div class="max-w-7xl mx-auto px-6 w-full py-20">
            <div class="flex flex-col lg:flex-row items-center gap-16">

                {{-- Kiri --}}
                <div class="flex-1 max-w-xl fade-up">
                    <div class="inline-flex items-center gap-2 mb-6 px-4 py-1.5 rounded-full text-xs font-medium" style="background:rgba(245,166,35,.12); border:1px solid rgba(245,166,35,.3); color:#F5A623;">
                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 dot-pulse"></span>
                        Kini dalam beta terbuka — gratis untuk bergabung
                    </div>

                    <h1 class="font-display text-5xl lg:text-6xl font-bold leading-tight text-white mb-6" style="letter-spacing:-.02em;">
                        Ide kamu,<br>bergema <span style="color:#F5A623;">indah.</span>
                    </h1>

                    <p class="text-gray-400 text-lg leading-relaxed mb-10 font-light">
                        Chirper adalah platform modern tempat ide-ide terbang bebas.
                        Bagikan pikiran singkat dan tajam kepada komunitas yang benar-benar mendengarkan.
                    </p>

                    <div class="flex flex-wrap gap-3 mb-12">
                        <a href="#" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-semibold text-sm transition-all duration-200 hover:-translate-y-0.5" style="background:#F5A623; color:#0D1117;" onmouseover="this.style.boxShadow='0 8px 24px rgba(245,166,35,.35)'" onmouseout="this.style.boxShadow='none'">
                            Mulai chirping gratis
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="#" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-medium text-sm text-gray-300 transition-all duration-200 hover:text-white hover:bg-white/5" style="border:1px solid rgba(255,255,255,.12);">
                            Masuk
                        </a>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <div class="px-6 py-4 rounded-xl text-center" style="background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.07);">
                            <p class="font-display text-2xl font-bold text-white">24k+</p>
                            <p class="text-xs text-gray-500 uppercase tracking-widest mt-0.5">Pengguna aktif</p>
                        </div>
                        <div class="px-6 py-4 rounded-xl text-center" style="background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.07);">
                            <p class="font-display text-2xl font-bold text-white">1,2 Jt</p>
                            <p class="text-xs text-gray-500 uppercase tracking-widest mt-0.5">Chirp dikirim</p>
                        </div>
                        <div class="px-6 py-4 rounded-xl text-center" style="background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.07);">
                            <p class="font-display text-2xl font-bold text-white">4,9 ★</p>
                            <p class="text-xs text-gray-500 uppercase tracking-widest mt-0.5">Rating pengguna</p>
                        </div>
                    </div>
                </div>

                {{-- Kanan: preview mock --}}
                <div class="flex-1 w-full max-w-sm fade-up" style="transition-delay:.15s; transform:rotate(1.5deg)">
                    <div class="rounded-2xl p-5" style="background:rgba(255,255,255,.04); border:1px solid rgba(255,255,255,.08); backdrop-filter:blur(12px);">
                        <div class="flex items-center gap-2.5 mb-4 pb-3.5" style="border-bottom:1px solid rgba(255,255,255,.06);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z" stroke="#F5A623" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="font-display font-bold text-sm" style="color:#F5A623;">chirper</span>
                            <span class="ml-auto text-xs px-2.5 py-0.5 rounded-full" style="background:rgba(245,166,35,.1); border:1px solid rgba(245,166,35,.2); color:#F5A623;">Live</span>
                        </div>

                        <div class="flex gap-3 py-3.5" style="border-bottom:1px solid rgba(255,255,255,.06);">
                            <div class="w-9 h-9 rounded-full shrink-0 flex items-center justify-center text-xs font-semibold" style="background:rgba(99,102,241,.15);color:#818cf8;">AK</div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-semibold text-gray-100">Ariana K.</span>
                                    <span class="text-xs text-gray-600">@ariana · 2m</span>
                                </div>
                                <p class="text-xs text-gray-400 leading-relaxed mt-1">Baru saja merilis fitur baru dan tim sangat senang. Inilah kenapa kita membangun. 🚀</p>
                                <div class="flex gap-4 mt-2">
                                    <span class="flex items-center gap-1 text-xs text-gray-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>48</span>
                                    <span class="flex items-center gap-1 text-xs text-gray-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>12</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3 py-3.5" style="border-bottom:1px solid rgba(255,255,255,.06);">
                            <div class="w-9 h-9 rounded-full shrink-0 flex items-center justify-center text-xs font-semibold" style="background:rgba(16,185,129,.12);color:#34d399;">BT</div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-semibold text-gray-100">Ben Torres</span>
                                    <span class="text-xs text-gray-600">@bentorres · 5m</span>
                                </div>
                                <p class="text-xs text-gray-400 leading-relaxed mt-1">Pendapat panas: dokumentasi sama pentingnya dengan kode itu sendiri.</p>
                                <div class="flex gap-4 mt-2">
                                    <span class="flex items-center gap-1 text-xs text-gray-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>91</span>
                                    <span class="flex items-center gap-1 text-xs text-gray-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>34</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3 pt-3.5">
                            <div class="w-9 h-9 rounded-full shrink-0 flex items-center justify-center text-xs font-semibold" style="background:rgba(245,166,35,.12);color:#F5A623;">ML</div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-xs font-semibold text-gray-100">Maya L.</span>
                                    <span class="text-xs text-gray-600">@mayalim · 9m</span>
                                </div>
                                <p class="text-xs text-gray-400 leading-relaxed mt-1">Tiga tahun lalu aku takut berbagi ide secara online. Sekarang itu kekuatanku.</p>
                                <div class="flex gap-4 mt-2">
                                    <span class="flex items-center gap-1 text-xs text-gray-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>207</span>
                                    <span class="flex items-center gap-1 text-xs text-gray-600"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>56</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════ --}}
    {{-- SECTION 2 · FITUR                         --}}
    {{-- ══════════════════════════════════════════ --}}
    <section class="bg-gray-50 py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 fade-up">
                <p class="text-xs font-semibold uppercase tracking-widest mb-3" style="color:#F5A623;">Mengapa Chirper?</p>
                <h2 class="font-display text-4xl font-bold text-gray-900 mb-4" style="letter-spacing:-.02em;">Semua yang kamu butuhkan<br>untuk berbagi suara</h2>
                <p class="text-gray-500 text-base max-w-lg mx-auto leading-relaxed">Dibangun untuk pemikir, kreator, dan pikiran penasaran yang menginginkan lebih banyak sinyal, lebih sedikit kebisingan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <div class="feature-card gold-bar relative bg-white border border-gray-100 rounded-2xl p-8 transition-all duration-300 overflow-hidden fade-up">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-5" style="background:rgba(245,166,35,.1);">⚡</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Super cepat</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Posting chirp dalam hitungan detik. Feed real-time kami langsung diperbarui — tanpa refresh, tanpa jeda.</p>
                </div>

                <div class="feature-card gold-bar relative bg-white border border-gray-100 rounded-2xl p-8 transition-all duration-300 overflow-hidden fade-up" style="transition-delay:.1s">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-5" style="background:rgba(99,102,241,.1);">🔒</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Privat secara default</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Datamu milikmu. Kami tidak pernah menjualnya, tidak pernah membagikannya, dan kamu bisa menghapus segalanya kapan saja.</p>
                </div>

                <div class="feature-card gold-bar relative bg-white border border-gray-100 rounded-2xl p-8 transition-all duration-300 overflow-hidden fade-up" style="transition-delay:.2s">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-5" style="background:rgba(16,185,129,.1);">🤝</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Komunitas yang nyata</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Algoritma sudah ketinggalan zaman. Timeline kronologis dan terkurasi dari orang yang benar-benar kamu ikuti.</p>
                </div>

                <div class="feature-card gold-bar relative bg-white border border-gray-100 rounded-2xl p-8 transition-all duration-300 overflow-hidden fade-up" style="transition-delay:.3s">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-5" style="background:rgba(239,68,68,.1);">❤️</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Reaksi yang bermakna</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Lebih dari sekadar suka. Bereaksi, balas, dan nyalakan percakapan nyata di sekitar ide yang penting.</p>
                </div>

                <div class="feature-card gold-bar relative bg-white border border-gray-100 rounded-2xl p-8 transition-all duration-300 overflow-hidden fade-up" style="transition-delay:.4s">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-5" style="background:rgba(245,166,35,.1);">📱</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Berjalan di mana saja</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Responsif penuh di desktop, tablet, dan HP. Chirp dari mana pun inspirasi muncul.</p>
                </div>

                <div class="feature-card gold-bar relative bg-white border border-gray-100 rounded-2xl p-8 transition-all duration-300 overflow-hidden fade-up" style="transition-delay:.5s">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl mb-5" style="background:rgba(139,92,246,.1);">✨</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Tampilan bersih</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Tanpa iklan, tanpa kekacauan, tanpa pola gelap. Antarmuka indah yang dirancang agar kamu tetap fokus.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════ --}}
    {{-- SECTION 3 · CARA KERJA                    --}}
    {{-- ══════════════════════════════════════════ --}}
    <section class="py-24" style="background:#0D1117;">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 fade-up">
                <p class="text-xs font-semibold uppercase tracking-widest mb-3" style="color:#F5A623;">Sederhana by design</p>
                <h2 class="font-display text-4xl font-bold text-white mb-4" style="letter-spacing:-.02em;">Siap jalan dalam hitungan menit</h2>
                <p class="text-gray-500 text-base max-w-lg mx-auto leading-relaxed">Tanpa pengaturan rumit. Tanpa kurva belajar. Cukup daftar dan mulai chirping.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 max-w-5xl mx-auto">

                <div class="flex gap-4 p-7 rounded-2xl transition-all duration-200 fade-up" style="background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.07);">
                    <div class="w-12 h-12 rounded-xl shrink-0 flex items-center justify-center font-display font-bold" style="background:rgba(245,166,35,.12); border:1px solid rgba(245,166,35,.25); color:#F5A623;">01</div>
                    <div>
                        <h4 class="font-semibold text-white text-sm mb-1.5">Buat akun</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Daftar dalam 30 detik. Tidak perlu kartu kredit — Chirper gratis.</p>
                    </div>
                </div>

                <div class="flex gap-4 p-7 rounded-2xl transition-all duration-200 fade-up" style="background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.07); transition-delay:.1s">
                    <div class="w-12 h-12 rounded-xl shrink-0 flex items-center justify-center font-display font-bold" style="background:rgba(245,166,35,.12); border:1px solid rgba(245,166,35,.25); color:#F5A623;">02</div>
                    <div>
                        <h4 class="font-semibold text-white text-sm mb-1.5">Ikuti orang</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Temukan pemikir dan teman. Feed-mu milikmu — tidak ada algoritma yang memutuskan.</p>
                    </div>
                </div>

                <div class="flex gap-4 p-7 rounded-2xl transition-all duration-200 fade-up" style="background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.07); transition-delay:.2s">
                    <div class="w-12 h-12 rounded-xl shrink-0 flex items-center justify-center font-display font-bold" style="background:rgba(245,166,35,.12); border:1px solid rgba(245,166,35,.25); color:#F5A623;">03</div>
                    <div>
                        <h4 class="font-semibold text-white text-sm mb-1.5">Kirim chirp pertama</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Tulis sesuatu yang singkat dan nyata. Pikiran, kutipan, pertanyaan — semua boleh.</p>
                    </div>
                </div>

                <div class="flex gap-4 p-7 rounded-2xl transition-all duration-200 fade-up" style="background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.07); transition-delay:.3s">
                    <div class="w-12 h-12 rounded-xl shrink-0 flex items-center justify-center font-display font-bold" style="background:rgba(245,166,35,.12); border:1px solid rgba(245,166,35,.25); color:#F5A623;">04</div>
                    <div>
                        <h4 class="font-semibold text-white text-sm mb-1.5">Bergabung dalam percakapan</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Balas, bereaksi, dan terhubung. Ide terbaik tumbuh ketika pikiran-pikiran hebat saling membangun.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════ --}}
    {{-- SECTION 4 · TESTIMONIAL                   --}}
    {{-- ══════════════════════════════════════════ --}}
    <section class="bg-gray-50 py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 fade-up">
                <p class="text-xs font-semibold uppercase tracking-widest mb-3" style="color:#F5A623;">Dicintai para chirper</p>
                <h2 class="font-display text-4xl font-bold text-gray-900" style="letter-spacing:-.02em;">Orang nyata, cerita nyata</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white border border-gray-100 rounded-2xl p-7 fade-up">
                    <p class="text-sm tracking-widest mb-4" style="color:#F5A623;">★★★★★</p>
                    <p class="text-sm text-gray-600 leading-relaxed italic mb-6">"Chirper akhirnya memberiku tempat untuk berbagi ide tanpa kebisingan. Aku terhubung dengan lebih banyak orang menarik di sini dalam sebulan daripada di tempat lain dalam bertahun-tahun."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-semibold" style="background:rgba(99,102,241,.12);color:#818cf8;">SR</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Sofia R.</p>
                            <p class="text-xs text-gray-400">Product Designer</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-100 rounded-2xl p-7 fade-up" style="transition-delay:.1s">
                    <p class="text-sm tracking-widest mb-4" style="color:#F5A623;">★★★★★</p>
                    <p class="text-sm text-gray-600 leading-relaxed italic mb-6">"Tampilannya yang bersih sungguh menyegarkan. Aku benar-benar bisa fokus membaca dan menulis daripada berjuang melawan algoritma."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-semibold" style="background:rgba(16,185,129,.12);color:#34d399;">JP</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">James P.</p>
                            <p class="text-xs text-gray-400">Software Engineer</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-100 rounded-2xl p-7 fade-up" style="transition-delay:.2s">
                    <p class="text-sm tracking-widest mb-4" style="color:#F5A623;">★★★★★</p>
                    <p class="text-sm text-gray-600 leading-relaxed italic mb-6">"Sebagai penulis, aku butuh tempat untuk melatih menuangkan pikiran setiap hari. Chirper sekarang jadi kebiasaan harianku — singkat, penuh niat, dan menyenangkan."</p>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-semibold" style="background:rgba(245,166,35,.12);color:#F5A623;">NW</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Nadia W.</p>
                            <p class="text-xs text-gray-400">Content Creator</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

     {{-- ══════════════════════════════════════════ --}}
{{-- SECTION 5 · USE CASE                       --}}
{{-- ══════════════════════════════════════════ --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Heading --}}
        <div class="text-center mb-16 fade-up">
            <p class="text-xs font-semibold uppercase tracking-widest mb-3" style="color:#F5A623;">
                Dibuat untukmu
            </p>
            <h2 class="font-display text-4xl font-bold text-gray-900 mb-4" style="letter-spacing:-.02em;">
                Siapa yang akan suka Chirper?
            </h2>
            <p class="text-gray-500 text-base max-w-xl mx-auto leading-relaxed">
                Baik kamu seorang kreator, pemikir, atau sekadar ingin berbagi ide kecil setiap hari — Chirper dibuat untuk itu.
            </p>
        </div>

        {{-- Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Developer --}}
            <div class="group rounded-2xl p-8 border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl fade-up">
                <div class="w-14 h-14 flex items-center justify-center rounded-xl text-2xl mb-6"
                     style="background:rgba(99,102,241,.1);">
                    👨‍💻
                </div>

                <h3 class="font-semibold text-gray-900 text-lg mb-2">
                    Developer
                </h3>

                <p class="text-sm text-gray-500 leading-relaxed mb-4">
                    Bagikan insight coding, pelajaran bug aneh, atau opini tentang teknologi tanpa harus menulis artikel panjang.
                </p>

                <span class="text-xs font-medium text-indigo-500">
                    #buildinpublic #devlog
                </span>
            </div>

            {{-- Writer --}}
            <div class="group rounded-2xl p-8 border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl fade-up"
                 style="transition-delay:.1s">

                <div class="w-14 h-14 flex items-center justify-center rounded-xl text-2xl mb-6"
                     style="background:rgba(245,166,35,.1);">
                    ✍️
                </div>

                <h3 class="font-semibold text-gray-900 text-lg mb-2">
                    Writer
                </h3>

                <p class="text-sm text-gray-500 leading-relaxed mb-4">
                    Latih ide setiap hari. Ubah pikiran mentah jadi tulisan tajam dalam format singkat dan konsisten.
                </p>

                <span class="text-xs font-medium" style="color:#F5A623;">
                    #dailywriting #microblog
                </span>
            </div>

            {{-- Thinker --}}
            <div class="group rounded-2xl p-8 border border-gray-100 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl fade-up"
                 style="transition-delay:.2s">

                <div class="w-14 h-14 flex items-center justify-center rounded-xl text-2xl mb-6"
                     style="background:rgba(16,185,129,.1);">
                    🧠
                </div>

                <h3 class="font-semibold text-gray-900 text-lg mb-2">
                    Thinker
                </h3>

                <p class="text-sm text-gray-500 leading-relaxed mb-4">
                    Simpan dan bagikan refleksi harian, opini, atau ide kecil yang biasanya hilang begitu saja.
                </p>

                <span class="text-xs font-medium text-emerald-500">
                    #thoughts #journaling
                </span>
            </div>

        </div>

    </div>
</section>

    {{-- ══════════════════════════════════════════ --}}
    {{-- SECTION 6 · CTA                           --}}
    {{-- ══════════════════════════════════════════ --}}
    <section class="relative py-24 overflow-hidden" style="background:linear-gradient(135deg,#111827 0%,#1e293b 50%,#111827 100%);">
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="w-96 h-96 rounded-full" style="background:radial-gradient(circle,rgba(245,166,35,.1) 0%,transparent 70%)"></div>
        </div>

        <div class="relative max-w-2xl mx-auto px-6 text-center fade-up">
            <p class="text-xs font-semibold uppercase tracking-widest mb-4" style="color:#F5A623;">Siap untuk mulai?</p>
            <h2 class="font-display text-4xl lg:text-5xl font-bold text-white mb-5 leading-tight" style="letter-spacing:-.02em;">
                Chirp pertamamu<br>menunggu untuk terbang.
            </h2>
            <p class="text-gray-400 text-base leading-relaxed mb-10 max-w-md mx-auto">
                Bergabunglah dengan ribuan pikiran penasaran yang sudah berbagi ide di Chirper. Gratis selamanya, tanpa syarat apapun.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 max-w-sm mx-auto mb-3">
                <input type="email" placeholder="Masukkan emailmu…" class="flex-1 px-5 py-3.5 rounded-xl text-sm outline-none text-gray-100 placeholder-gray-600" style="background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.1); font-family:'DM Sans',sans-serif;">
                <a href="#" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-semibold text-sm whitespace-nowrap transition-all duration-200 hover:-translate-y-0.5" style="background:#F5A623; color:#0D1117;">
                    Mulai gratis
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            <p class="text-xs text-gray-600">Tidak ada spam. Berhenti berlangganan kapan saja.</p>

            <div class="flex items-center justify-center gap-10 mt-14 flex-wrap">
                <div class="text-center">
                    <p class="font-display text-2xl font-bold text-white">Gratis</p>
                    <p class="text-xs text-gray-600 uppercase tracking-widest mt-0.5">Selamanya</p>
                </div>
                <div class="w-px h-10 bg-white/5"></div>
                <div class="text-center">
                    <p class="font-display text-2xl font-bold text-white">Open</p>
                    <p class="text-xs text-gray-600 uppercase tracking-widest mt-0.5">Source</p>
                </div>
                <div class="w-px h-10 bg-white/5"></div>
                <div class="text-center">
                    <p class="font-display text-2xl font-bold text-white">Privat</p>
                    <p class="text-xs text-gray-600 uppercase tracking-widest mt-0.5">By design</p>
                </div>
            </div>
        </div>
    </section>


    @push('scripts')
    <script>
        const obs = new IntersectionObserver(
            entries => entries.forEach(e => e.isIntersecting && e.target.classList.add('visible')),
            { threshold: 0.1 }
        );
        document.querySelectorAll('.fade-up').forEach(el => obs.observe(el));
    </script>
    @endpush

</x-layout>