<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Diri - SiagaKampus Tel-U</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen">
    <div class="max-w-lg mx-auto px-4 py-8 space-y-5">

        <header>
            <div class="flex items-center gap-4 text-sm font-semibold">
                <a href="{{ route('profil.show') }}" class="text-teal-700 hover:text-teal-800">← Kembali ke Profil</a>
                <a href="{{ route('dashboard') }}" class="text-slate-500 hover:text-slate-700">Dashboard</a>
            </div>
            <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Edit data diri</h1>
            <p class="text-sm text-slate-500">Profil saya / Data pribadi</p>
        </header>
        {{-- Foto profil --}}
        <section class="bg-white rounded-2xl shadow-sm p-5 space-y-4">
            <h2 class="font-bold">Foto profil</h2>

            <div class="flex items-center gap-4">
                @if ($user->photo_path)
                    <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Foto profil"
                         class="h-16 w-16 rounded-full object-cover">
                @else
                    <div class="h-16 w-16 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center text-xl font-bold">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <p class="text-xs text-slate-500">JPG atau PNG, maksimal 2 MB.</p>
            </div>

            <form action="{{ route('profil.photo.update') }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                @csrf
                <input name="photo" type="file" accept="image/png,image/jpeg"
                       class="w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-sky-100 file:px-3 file:py-2 file:text-sm file:font-bold file:text-sky-800">
                @error('photo')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
                <button type="submit"
                        class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold py-2.5 text-sm transition">
                    Unggah foto
                </button>
            </form>

            @if ($user->photo_path)
                <form action="{{ route('profil.photo.destroy') }}" method="POST"
                      onsubmit="return confirm('Hapus foto profil?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-xl bg-red-100 hover:bg-red-200 text-red-700 font-bold py-2 text-sm transition">
                        Hapus foto
                    </button>
                </form>
            @endif
        </section>

        <form action="{{ route('profil.update') }}" method="POST"
              class="bg-white rounded-2xl shadow-sm p-5 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nama lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nim" class="block text-sm font-medium mb-1">NIM</label>
                <input id="nim" name="nim" type="text" value="{{ old('nim', $user->nim) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('nim')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email kampus</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium mb-1">Nomor ponsel pribadi</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('phone')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-sky-700 hover:bg-sky-800 text-white font-bold py-2.5 text-sm transition">
                Simpan perubahan
            </button>
        </form>
        {{-- Ganti password --}}
        <form action="{{ route('profil.password') }}" method="POST"
              class="bg-white rounded-2xl shadow-sm p-5 space-y-4">
            @csrf
            @method('PUT')

            <h2 class="font-bold">Ganti password</h2>

            <div>
                <label for="current_password" class="block text-sm font-medium mb-1">Password lama</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('current_password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Ulangi password baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-300 bg-emerald-50 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 text-sm transition">
                Ganti password
            </button>
        </form>

    </div>
</body>
</html>