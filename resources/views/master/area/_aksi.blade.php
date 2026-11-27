<div class="flex items-center justify-end gap-1">
    <x-ui.icon-button icon="qr-code" color="brand" :href="route('master.area.qr', $a)" title="Lihat / cetak QR" target="_blank" />
    <x-ui.icon-button icon="list-plus" color="slate" :href="route('tugas.index', ['area' => $a->id])" title="Beri tugas khusus" />
    <x-ui.icon-button icon="pencil" color="teal" :href="route('master.area.edit', $a)" title="Ubah" />
    <form method="POST" action="{{ route('master.area.token', $a) }}" data-judul="Ganti token QR?" data-confirm="QR lama yang sudah ditempel di {{ $a->nama }} tidak akan berlaku lagi. Anda harus mencetak ulang QR-nya." data-tombol="Ya, ganti" data-tipe="info">
        @csrf<button class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" title="Ganti token QR"><i data-lucide="refresh-cw" class="h-4 w-4"></i></button>
    </form>
    <form method="POST" action="{{ route('master.area.destroy', $a) }}" data-judul="Hapus ruangan?" data-confirm="{{ $a->nama }} akan dihapus. Ruangan yang sudah punya riwayat tidak bisa dihapus." data-tombol="Ya, hapus">
        @csrf @method('DELETE')<button class="rounded-lg p-2 text-rose-500 hover:bg-rose-50" title="Hapus"><i data-lucide="trash-2" class="h-4 w-4"></i></button>
    </form>
</div>
