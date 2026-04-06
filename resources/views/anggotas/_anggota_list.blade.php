<div class="overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-400 text-[11px] uppercase tracking-widest border-b border-gray-100">
                <th class="p-4 pl-6">ID Anggota</th>
                <th class="p-4">Nama Lengkap</th>
                <th class="p-4">Username</th>
                <th class="p-4">Email</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggotas as $anggota)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition group">
                {{-- Kolom 1: ID Anggota --}}
                <td class="p-4 pl-6">
                    <span class="bg-yellow-50 text-yellow-700 font-mono font-bold px-3 py-1.5 rounded-lg border border-yellow-200 text-xs shadow-sm">
                        {{ $anggota->nomor_anggota ?? 'NO-ID' }}
                    </span>
                </td>

                {{-- Kolom 2: Nama Lengkap (Klik untuk Detail) --}}
                <td class="p-4">
                    <div class="flex items-center gap-3 cursor-pointer" 
                         onclick="showDetail('{{ $anggota->id }}', '{{ $anggota->name }}', '{{ $anggota->nomor_anggota }}', '{{ $anggota->email }}', '{{ $anggota->username }}')">
                        <div class="w-10 h-10 bg-yellow-400 rounded-xl flex items-center justify-center text-white font-black shadow-md group-hover:scale-110 transition-transform">
                            {{ strtoupper(substr($anggota->name, 0, 1)) }}
                        </div>
                        <span class="font-bold text-gray-800 hover:text-yellow-600 transition">{{ $anggota->name }}</span>
                    </div>
                </td>

                {{-- Kolom 3: Username --}}
                <td class="p-4">
                    <span class="text-gray-500 font-medium text-sm">@ {{ $anggota->username }}</span>
                </td>

                {{-- Kolom 4: Email --}}
                <td class="p-4 text-gray-600 text-sm italic">{{ $anggota->email }}</td>

                {{-- Kolom 5: Status --}}
                <td class="p-4">
                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter">
                        User Active
                    </span>
                </td>

                {{-- Kolom 6: Aksi --}}
                <td class="p-4 text-center">
                    <div class="flex justify-center gap-2">
                        {{-- Tombol Detail --}}
                        <button onclick="showDetail('{{ $anggota->id }}', '{{ $anggota->name }}', '{{ $anggota->nomor_anggota }}', '{{ $anggota->email }}', '{{ $anggota->username }}')" 
                                class="p-2 text-blue-400 hover:bg-blue-50 rounded-xl transition" title="Lihat Histori">
                            <i class="fas fa-eye"></i>
                        </button>

                        {{-- Tombol Edit --}}
                        <a href="{{ route('anggotas.edit', $anggota->id) }}" 
                           class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-xl transition" title="Edit Data">
                            <i class="fas fa-edit"></i>
                        </a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('anggotas.destroy', $anggota->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus anggota {{ $anggota->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-red-400 hover:bg-red-50 rounded-xl transition" title="Hapus Anggota">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-10 text-center">
                    <div class="flex flex-col items-center justify-center text-gray-400 italic">
                        <i class="fas fa-user-slash text-4xl mb-3 opacity-20"></i>
                        <p>Tidak ada anggota yang ditemukan.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>