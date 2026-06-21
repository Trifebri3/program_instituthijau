{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    
    <div class="bg-amber-50 border-b border-amber-200 py-3.5 px-4 text-center">
        <div class="max-w-4xl mx-auto flex items-center justify-center gap-2.5 text-amber-900 text-xs sm:text-sm font-semibold">
            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <p class="leading-relaxed">
                <span class="font-black uppercase tracking-wider bg-amber-200/60 px-1.5 py-0.5 rounded text-[10px] text-amber-950 mr-1.5">Informasi Penting</span> 
                Mohon maaf, saat ini kami sedang dalam proses **optimalisasi sistem dan pemindahan data**. Jika Anda mengalami kendala saat *login* (tidak langsung masuk), mohon kesediaannya untuk menunggu proses sinkronisasi selesai secara berkala.
            </p>
        </div>
    </div>
    
    @if (session('status'))
        <div class="mb-4 text-sm font-medium text-green-700 bg-green-50 p-3 rounded-xl border-l-4 border-green-600">
            {{ session('status') }}
        </div>
    @endif

    @if (session('verification_sent'))
        <div class="mb-4 text-sm font-medium text-blue-700 bg-blue-50 p-3 rounded-xl border-l-4 border-blue-500">
            {{ session('verification_sent') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <div class="input-group">
            <label class="form-label" for="email">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="input-field" placeholder="nama@instituthijau.id">
            @error('email')
                <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="input-group">
            <label class="form-label" for="password">Kata Sandi</label>
            <input id="password" type="password" name="password" required
                   class="input-field" placeholder="masukkan kata sandi">
            @error('password')
                <div class="text-red-600 text-xs mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-3 mb-6">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" name="remember" class="checkbox-custom">
                <span class="text-sm text-gray-600 ml-2">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="link-green text-sm">Lupa kata sandi?</a>
            @endif
        </div>

        <button type="submit" class="btn-green">Masuk ke Akun</button>

        <div class="text-center mt-6 pt-4 border-t border-gray-100">
            <p class="text-sm text-gray-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="link-green font-semibold">Daftar sebagai anggota</a>
            </p>
        </div>
    </form>

    <div class="info-badge mt-5">
        <div class="font-semibold text-sm mb-1">Akses Ekosistem Hijau</div>
        <div class="text-xs leading-relaxed">
            Setelah login, Anda dapat mengakses materi pelatihan, sertifikasi ramah lingkungan, forum diskusi, dan peluang kolaborasi dengan mitra hijau Institut Hijau Indonesia.
        </div>
    </div>

    <div class="mt-3 text-center">
        <p class="text-[11px] text-gray-400">
            Belum menerima email verifikasi? <a href="{{ route('verification.send') }}" class="link-green">Kirim ulang</a>
        </p>
    </div>

    <div class="mt-6">
    <div class="relative mb-6">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
        <div class="relative flex justify-center text-sm"><span class="bg-white px-4 text-gray-400">Atau masuk dengan</span></div>
    </div>

<div
   class="flex w-full cursor-not-allowed items-center justify-center gap-3 rounded-2xl border border-gray-200 bg-gray-100 p-3 font-semibold text-gray-500 opacity-70">
    <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="20" alt="Google Logo">
    <span>Google Account</span>
</div>
</div>

</x-guest-layout>
