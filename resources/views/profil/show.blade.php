<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SiagaKampus Tel-U</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen">
    <div class="max-w-lg mx-auto px-4 py-8 space-y-5">

        <header>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-teal-700 hover:text-teal-800">← Kembali ke Dashboard</a>
            <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Profil saya</h1>
            <p class="text-sm text-slate-500">Identitas yang siap membantu saat dibutuhkan</p>
        </header>

        @if (session('status'))
            <div class="rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        {{-- Kartu identitas --}}
        <section class="bg-white rounded-2xl shadow-sm p-5">
            <div class="flex items-center gap-4">
                @if ($user->photo_path)
                    <img src="{{ asset('storage/' . $user->photo_path) }}" alt="Foto profil"
                         class="h-16 w-16 rounded-full object-cover">
                @else
                    <div class="h-16 w-16 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center text-xl font-bold">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <p class="text-lg font-bold">{{ $user->name }}</p>
                    <p class="text-sm text-slate-500">{{ $user->nim ? 'NIM ' . $user->nim : 'NIM belum diisi' }}</p>
                </div>
            </div>
        </section>

        {{-- Informasi pribadi --}}
        <section class="bg-white rounded-2xl shadow-sm p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">Informasi pribadi</h2>
                <a href="{{ route('profil.edit') }}"
                   class="text-xs font-bold px-3 py-1.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition">
                    Edit data diri
                </a>
            </div>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium text-right">{{ $user->email }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500">Nomor telepon</dt>
                    <dd class="font-medium text-right">{{ $user->phone ?? '-' }}</dd>
                </div>
            </dl>
        </section>

        {{-- Kontak darurat --}}
        <section class="bg-white rounded-2xl shadow-sm p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">Kontak darurat</h2>
                <span class="text-xs text-slate-500">{{ $user->emergencyContacts->count() }} kontak</span>
            </div>

            @if ($errors->getBag('contact')->any())
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs px-4 py-3 space-y-1">
                    @foreach ($errors->getBag('contact')->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            @forelse ($user->emergencyContacts as $contact)
                <details class="rounded-xl bg-emerald-50 p-3">
                    <summary class="flex items-center gap-3 cursor-pointer list-none">
                        <div class="h-10 w-10 rounded-full bg-sky-200 text-sky-900 flex items-center justify-center text-sm font-bold">
                            {{ strtoupper(mb_substr($contact->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold">{{ $contact->name }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $contact->relationship }}{{ $contact->is_primary ? ' · Utama' : '' }} · {{ $contact->phone }}
                            </p>
                        </div>
                        <span class="text-xs font-bold text-sky-700">Ubah</span>
                    </summary>

                    <div class="mt-3 space-y-2">
                        <form action="{{ route('profil.contacts.update', $contact) }}" method="POST" class="space-y-2">
                            @csrf
                            @method('PUT')
                            <input name="name" type="text" value="{{ $contact->name }}" placeholder="Nama kontak"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <input name="relationship" type="text" value="{{ $contact->relationship }}" placeholder="Hubungan (Ibu, Kakak)"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <input name="phone" type="text" value="{{ $contact->phone }}" placeholder="Nomor telepon"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            <label class="flex items-center gap-2 text-xs">
                                <input type="checkbox" name="is_primary" value="1" @checked($contact->is_primary)>
                                Jadikan kontak utama
                            </label>
                            <button type="submit"
                                    class="w-full rounded-lg bg-sky-700 hover:bg-sky-800 text-white font-bold py-2 text-sm transition">
                                Simpan perubahan
                            </button>
                        </form>

                        <form action="{{ route('profil.contacts.destroy', $contact) }}" method="POST"
                              onsubmit="return confirm('Hapus kontak ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full rounded-lg bg-red-100 hover:bg-red-200 text-red-700 font-bold py-2 text-sm transition">
                                Hapus kontak
                            </button>
                        </form>
                    </div>
                </details>
            @empty
                <p class="text-sm text-slate-500">Belum ada kontak darurat.</p>
            @endforelse

            <details class="rounded-xl border border-dashed border-sky-300 p-3" @if ($errors->getBag('contact')->any()) open @endif>
                <summary class="cursor-pointer text-sm font-bold text-sky-700">+ Tambah kontak pribadi</summary>
                <form action="{{ route('profil.contacts.store') }}" method="POST" class="mt-3 space-y-2">
                    @csrf
                    <input name="name" type="text" value="{{ old('name') }}" placeholder="Nama kontak"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <input name="relationship" type="text" value="{{ old('relationship') }}" placeholder="Hubungan (Ibu, Kakak)"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <input name="phone" type="text" value="{{ old('phone') }}" placeholder="Nomor telepon"
                           class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <label class="flex items-center gap-2 text-xs">
                        <input type="checkbox" name="is_primary" value="1">
                        Jadikan kontak utama
                    </label>
                    <button type="submit"
                            class="w-full rounded-lg bg-sky-700 hover:bg-sky-800 text-white font-bold py-2 text-sm transition">
                        Tambah kontak
                    </button>
                </form>
            </details>
        </section>

    </div>
</body>
</html>