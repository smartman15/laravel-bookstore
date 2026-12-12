<x-layout :title="(app()->getLocale() === 'en' ? 'Sign Up' : 'Daftar') . ' — RuangBaca'">

    @php
        $isEn = app()->getLocale() === 'en';
    @endphp

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Kartu Kiri Identik & Terkunci Posisinya -->
            <x-auth-banner />

            <!-- Kartu Kanan: Form Daftar -->
            <div class="lg:col-span-6 bg-[#FDFBF7] border border-[#D8D6C4] rounded-2xl p-8 sm:p-10 shadow-[0_2px_10px_rgba(38,59,44,0.04)] lg:min-h-[540px] flex flex-col justify-between">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#586B56] mb-1.5">
                        {{ $isEn ? 'RUANGBACA ACCOUNT' : 'AKUN RUANGBACA' }}
                    </span>

                    <h2 class="font-serif text-3xl font-bold text-[#263B2C] tracking-tight">
                        {{ $isEn ? 'Sign Up' : 'Daftar' }}
                    </h2>

                    <p class="text-xs text-[#586B56] mt-1 mb-6">
                        {{ $isEn ? 'Create an account to start shopping and writing reviews.' : 'Buat akun untuk mulai belanja dan memberi ulasan.' }}
                    </p>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                {{ $isEn ? 'Full name' : 'Nama lengkap' }} <span class="text-red-600">*</span>
                            </label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                                   placeholder="{{ $isEn ? 'Your full name' : 'Nama lengkap kamu' }}"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border @error('name') border-red-400 @else border-[#D8D6C4] @enderror rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">
                            @error('name')
                                <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                {{ $isEn ? 'Email address' : 'Alamat email' }} <span class="text-red-600">*</span>
                            </label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="nama@email.com"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border @error('email') border-red-400 @else border-[#D8D6C4] @enderror rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">
                            @error('email')
                                <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                {{ $isEn ? 'Password' : 'Kata sandi' }} <span class="text-red-600">*</span>
                            </label>
                            <input id="password" type="password" name="password" required
                                   placeholder="{{ $isEn ? 'Enter password' : 'Masukkan kata sandi' }}"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border @error('password') border-red-400 @else border-[#D8D6C4] @enderror rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">
                            @error('password')
                                <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-[#263B2C] mb-1.5">
                                {{ $isEn ? 'Confirm password' : 'Konfirmasi kata sandi' }} <span class="text-red-600">*</span>
                            </label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                   placeholder="{{ $isEn ? 'Repeat password' : 'Ulangi kata sandi' }}"
                                   class="w-full px-3.5 py-2.5 text-xs bg-white border border-[#D8D6C4] rounded-lg text-[#263B2C] placeholder:text-[#59685A]/60 focus:outline-none focus:border-[#24533D] transition">
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 bg-[#24533D] hover:bg-[#142318] text-white text-xs font-semibold py-2.5 px-4 rounded-lg transition mt-2">
                            <span>{{ $isEn ? 'Create account' : 'Buat akun' }}</span>
                            <span>&rarr;</span>
                        </button>
                    </form>
                </div>

                <div class="mt-6 pt-5 border-t border-[#EDE9D9] space-y-1.5">
                    <p class="text-xs font-medium text-[#263B2C]">
                        {{ $isEn ? 'Already have an account?' : 'Sudah punya akun?' }}
                        <a href="{{ route('login') }}" class="font-bold text-[#24533D] hover:underline">
                            {{ $isEn ? 'Sign In' : 'Masuk' }}
                        </a>
                    </p>
                    <p class="text-[11px] text-[#586B56]">
                        {{ $isEn
                            ? 'New accounts are registered as customer.'
                            : 'Akun baru terdaftar sebagai customer.' }}
                    </p>
                </div>
            </div>

        </div>
    </section>

</x-layout>