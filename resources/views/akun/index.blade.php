@extends('layouts.app')

@section('content')
<div class="p-4 md:p-0 space-y-5">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-[#1B2A4A]">Kelola Akun</h2>
            <p class="text-xs md:text-sm text-slate-500">Tambah & atur akses karyawan atau owner</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="bg-[#1B2A4A] hover:bg-[#142038] text-white text-xs md:text-sm font-semibold px-4 py-2.5 rounded-xl flex items-center gap-2 shadow-sm active:scale-95 transition">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Akun</span>
        </button>
    </div>

    <!-- Alert Pesan -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-xl">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Daftar Akun -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach ($users as $user)
            <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full {{ $user->role === 'owner' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }} flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $user->role === 'owner' ? 'shield' : 'user' }}" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-[#1B2A4A] truncate">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold uppercase px-2.5 py-1 rounded-full shrink-0 {{ $user->role === 'owner' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $user->role }}
                    </span>
                </div>

                <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
                    <button type="button"
                        onclick="bukaModalEdit({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}')"
                        class="flex-1 bg-slate-100 hover:bg-slate-200 text-[#1B2A4A] text-xs font-semibold py-2 rounded-xl flex items-center justify-center gap-1.5 transition">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                        Edit / Reset Sandi
                    </button>

                    @if ($user->id !== auth()->id())
                        <form action="{{ route('akun.destroy', $user->id) }}" method="POST"
                            onsubmit="return confirm('Yakin mau hapus akun {{ addslashes($user->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-rose-50 hover:bg-rose-100 text-rose-600 p-2 rounded-xl transition"
                                title="Hapus Akun">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Tambah Akun -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md p-5 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-base text-[#1B2A4A]">Tambah Akun Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('akun.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="text-xs font-semibold text-slate-600">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Contoh: Budi"
                    class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-600">Email Login</label>
                <input type="email" name="email" required placeholder="Contoh: budi@toko.com"
                    class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-600">Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                    class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-600">Role / Jabatan</label>
                <select name="role" class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                    <option value="karyawan">Karyawan</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                    class="flex-1 bg-slate-100 text-slate-600 font-semibold text-sm py-2.5 rounded-xl">Batal</button>
                <button type="submit"
                    class="flex-1 bg-[#1B2A4A] text-white font-semibold text-sm py-2.5 rounded-xl">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit / Reset Password -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md p-5 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-base text-[#1B2A4A]">Edit Akun</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form id="formEdit" method="POST" class="space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="text-xs font-semibold text-slate-600">Nama Lengkap</label>
                <input type="text" name="name" id="editName" required
                    class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-600">Email Login</label>
                <input type="email" name="email" id="editEmail" required
                    class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-600">Password Baru <span class="text-slate-400 font-normal">(kosongkan jika tidak diganti)</span></label>
                <input type="password" name="password" minlength="6" placeholder="Isi jika mau ganti password"
                    class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-600">Role / Jabatan</label>
                <select name="role" id="editRole" class="w-full mt-1 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                    <option value="karyawan">Karyawan</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                    class="flex-1 bg-slate-100 text-slate-600 font-semibold text-sm py-2.5 rounded-xl">Batal</button>
                <button type="submit"
                    class="flex-1 bg-[#1B2A4A] text-white font-semibold text-sm py-2.5 rounded-xl">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalEdit(id, name, email, role) {
        document.getElementById('formEdit').action = '/akun/' + id;
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editRole').value = role;
        document.getElementById('modalEdit').classList.remove('hidden');
    }
</script>
@endsection