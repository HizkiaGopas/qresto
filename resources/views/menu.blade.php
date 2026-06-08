<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QResto - Menu Cafe</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <header class="bg-amber-600 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-md mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold tracking-wide">QResto Cafe</h1>
                <p class="text-xs text-amber-100">Selamat menikmati hidangan kami</p>
            </div>
            <span class="bg-amber-700 text-xs font-semibold px-3 py-1.5 rounded-full shadow-sm">
                 Meja {{ $nomor_meja }}
            </span>
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 py-6 space-y-6 pb-24">
        
        <h2 class="text-lg font-bold text-gray-800 border-b pb-2 border-gray-200">Daftar Menu Hidangan</h2>

        <div class="grid grid-cols-1 gap-4">
            @foreach($daftar_menu as $menu)
                <div class="bg-white p-4 rounded-xl shadow-xs border border-gray-100 flex justify-between items-start transition-all hover:shadow-md">
                    <div class="space-y-1 pr-4">
                        <span class="inline-block text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-sm 
                            {{ $menu->kategori == 'makanan' ? 'bg-orange-100 text-orange-700' : ($menu->kategori == 'minuman' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700') }}">
                            {{ $menu->kategori }}
                        </span>
                        <h3 class="font-semibold text-gray-900 text-base">{{ $menu->nama_menu }}</h3>
                        <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">{{ $menu->deskripsi }}</p>
                        <div class="flex items-center space-x-3 pt-1">
                            <p class="text-sm font-bold text-amber-600">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                            <span class="text-[11px] {{ $menu->stok > 0 ? 'text-gray-400' : 'text-red-500 font-semibold' }}">
                                {{ $menu->stok > 0 ? 'Stok: ' . $menu->stok : 'Habis' }}
                            </span>
                        </div>
                    </div>
                    
                    @if($menu->stok > 0)
                        <button 
                            class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-3 py-2 rounded-lg shadow-xs transition-colors cursor-pointer shrink-0 btn-tambah"
                            data-id="{{ $menu->id }}"
                            data-nama="{{ $menu->nama_menu }}"
                            data-harga="{{ $menu->harga }}"
                            data-stok="{{ $menu->stok }}">
                            Tambah
                        </button>
                    @else
                        <button 
                            class="bg-gray-200 text-gray-400 text-xs font-bold px-3 py-2 rounded-lg shrink-0 cursor-not-allowed" 
                            disabled>
                            Habis
                        </button>
                    @endif
                </div>
            @endforeach
        </div>

    </main>

    <div class="fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 shadow-xl py-3 px-4 z-50">
        <div class="max-w-md mx-auto flex justify-between items-center">
            <p class="text-xs text-gray-400">Total Pesanan</p>
            <p id="total-harga-display" class="text-base font-bold text-gray-800">Rp 0</p>
            <button class="bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm px-6 py-2.5 rounded-xl shadow-md transition-colors cursor-pointer">
                Lihat Keranjang
            </button>
        </div>
    </div>

    <script>
        // Tempat menyimpan item yang dipesan (Keranjang Belanja)
        let keranjang = [];
        let totalHarga = 0;

        // Ambil semua tombol yang memiliki kelas 'btn-tambah'
        const tombolTambah = document.querySelectorAll('.btn-tambah');
        const displayTotal = document.getElementById('total-harga-display');

        // Berikan fungsi klik untuk setiap tombol
        tombolTambah.forEach(tombol => {
            tombol.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const harga = parseInt(this.getAttribute('data-harga'));
                const maksimalStok = parseInt(this.getAttribute('data-stok')); // Ambil batasan stok

                const menuSama = keranjang.find(item => item.id === id);

                if (menuSama) {
                    // Cek apakah jumlah yang dipesan sudah mentok dengan stok di dapur?
                    if (menuSama.qty >= maksimalStok) {
                        alert('Maaf, Anda tidak bisa memesan lebih dari ' + maksimalStok + ' porsi. Stok di dapur terbatas!');
                        return; // Batalkan proses penambahan
                    }
                    menuSama.qty += 1;
                } else {
                    keranjang.push({ id: id, nama: nama, harga: harga, qty: 1 });
                }

                hitungTotal();
                
                const teksAsli = this.innerText;
                this.innerText = '✓';
                this.classList.replace('bg-amber-600', 'bg-green-600');
                setTimeout(() => {
                    this.innerText = teksAsli;
                    this.classList.replace('bg-green-600', 'bg-amber-600');
                }, 600);
            });
        });

        // Fungsi untuk menghitung total belanjaan
        function hitungTotal() {
            totalHarga = keranjang.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            
            // Update tampilan total harga di bar bawah dengan format rupiah
            displayTotal.innerText = 'Rp ' + totalHarga.toLocaleString('id-ID');
        }
    </script>
</body>
</html>