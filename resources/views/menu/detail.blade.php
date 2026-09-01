<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan - {{ $menu->nama }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/nusantaralogo.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen">

    <!-- Header minimal, bukan navbar penuh -->
    <div class="border-b border-stone-200 bg-white">
        <div class="max-w-5xl mx-auto px-6 py-5 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/nusantaralogo.png') }}" alt="Catering Nusantara" class="w-9 h-9 object-contain">
                <span class="font-bold text-stone-900">Catering Nusantara</span>
            </a>
            <a href="{{ route('menu', $menu) }}" class="inline-flex items-center gap-2 text-sm text-stone-500 hover:text-amber-600 transition">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Kembali ke Menu
            </a>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 py-12">

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-5">

            <!-- Kolom kiri: ringkasan menu, sticky -->
            <div class="lg:col-span-2 bg-stone-900 text-white p-8 lg:sticky lg:top-0 lg:h-full">
                <p class="text-amber-400 text-xs font-bold uppercase tracking-wider mb-3">
                    <i class="fa-solid fa-utensils mr-1"></i> Paket {{ ucfirst($menu->paket) }}
                </p>

                <div class="rounded-2xl overflow-hidden mb-6">
                    <img src="{{ $menu->gambar ? asset('storage/'.$menu->gambar) : asset('images/placeholder.jpg') }}"
                         alt="{{ $menu->nama }}"
                         class="w-full h-48 object-cover">
                </div>

                <h1 class="text-2xl font-extrabold leading-snug mb-2">{{ $menu->nama }}</h1>

                <p class="text-amber-400 font-bold text-2xl mb-6">
                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    <span class="text-white/40 font-normal text-sm">/ pcs</span>
                </p>

                @if ($menu->deskripsi)
                    <p class="text-white/70 text-sm leading-relaxed mb-6">
                        {{ $menu->deskripsi }}
                    </p>
                @endif

                <div class="space-y-3 pt-6 border-t border-white/10 text-sm text-white/60">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-leaf text-amber-400 w-4"></i>
                        Bahan segar & berkualitas
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-amber-400 w-4"></i>
                        Higienis & aman
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bell-concierge text-amber-400 w-4"></i>
                        Pengiriman tepat waktu
                    </div>
                </div>

                <!-- Ringkasan total, ikut sticky di kolom ini -->
                <div class="mt-8 pt-6 border-t border-white/10">
                    <p class="text-xs text-white/50 mb-1">Total Sementara</p>
                    <p id="total-pax" class="text-sm text-white/70 mb-1">25 pax</p>
                    <p id="total-harga" class="text-3xl font-extrabold text-amber-400">Rp 0</p>
                </div>
            </div>

            <!-- Kolom kanan: form -->
            <div class="lg:col-span-3 p-8 lg:p-10">

                <h2 class="text-xl font-bold text-stone-900 mb-1">Detail Pesanan</h2>
                <p class="text-sm text-stone-500 mb-8">Isi data di bawah, total pesanan otomatis dihitung di samping.</p>

                <div class="space-y-6">

                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">
                            <i class="fa-regular fa-user text-stone-400 mr-1"></i> Nama Kamu
                        </label>
                        <input type="text" id="nama" placeholder="Nama lengkap"
                               class="w-full border border-stone-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition">
                    </div>

                    <!-- Lokasi -->
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-2">
                            <i class="fa-solid fa-location-dot text-stone-400 mr-1"></i> Lokasi Pengiriman
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-3 border-2 border-stone-200 rounded-xl px-4 py-3 cursor-pointer
                                          has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 transition">
                                <input type="radio" name="lokasi" value="bogor" data-min="25" checked
                                       class="lokasi-radio w-4 h-4 text-amber-500 focus:ring-amber-400">
                                <div>
                                    <p class="font-semibold text-sm text-stone-800">Bogor</p>
                                    <p class="text-xs text-stone-500">Min. 25 pax</p>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 border-2 border-stone-200 rounded-xl px-4 py-3 cursor-pointer
                                          has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50 transition">
                                <input type="radio" name="lokasi" value="luar bogor" data-min="50"
                                       class="lokasi-radio w-4 h-4 text-amber-500 focus:ring-amber-400">
                                <div>
                                    <p class="font-semibold text-sm text-stone-800">Luar Bogor</p>
                                    <p class="text-xs text-stone-500">Min. 50 pax</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Jumlah pax -->
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">
                            <i class="fa-solid fa-users text-stone-400 mr-1"></i> Jumlah Pesanan (pax)
                        </label>
                        <div class="flex items-center border border-stone-300 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-amber-400 focus-within:border-amber-400 transition">
                            <button type="button" id="btn-minus" class="px-4 py-3 text-stone-500 hover:bg-stone-50 transition">
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>
                            <input type="number" id="jumlah" value="25" min="1"
                                   class="w-full text-center border-0 focus:ring-0 text-sm py-3">
                            <button type="button" id="btn-plus" class="px-4 py-3 text-stone-500 hover:bg-stone-50 transition">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                        </div>
                        <p id="min-warning" class="text-red-500 text-xs mt-1.5 hidden"></p>
                    </div>

                    <!-- Alamat detail -->
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">
                            <i class="fa-solid fa-map text-stone-400 mr-1"></i> Alamat Lengkap
                        </label>
                        <textarea id="alamat" rows="3" placeholder="Jalan, nomor, kelurahan, kecamatan, dst."
                                  class="w-full border border-stone-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition"></textarea>
                    </div>

                    <!-- Catatan -->
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1.5">
                            <i class="fa-regular fa-note-sticky text-stone-400 mr-1"></i> Catatan Tambahan (opsional)
                        </label>
                        <textarea id="catatan" rows="2" placeholder="Tanggal acara, waktu pengiriman, permintaan khusus, dll."
                                  class="w-full border border-stone-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition"></textarea>
                    </div>

                    <button type="button" id="btn-pesan"
                            class="w-full inline-flex items-center justify-center gap-3 bg-amber-600 hover:bg-amber-500 text-white font-semibold py-4 rounded-xl transition duration-300">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        Pesan via WhatsApp
                    </button>

                    <p class="text-xs text-stone-400 text-center">
                        Kamu akan diarahkan ke WhatsApp dengan rincian pesanan yang sudah terisi otomatis.
                    </p>

                </div>
            </div>

        </div>
    </div>

    <script>
        const harga    = {{ $menu->harga }};
        const namaMenu = @json($menu->nama);
        const nomorWA  = '6287870306031'; // ganti sesuai nomor WA bisnis kamu

        const jumlahInput   = document.getElementById('jumlah');
        const lokasiRadios  = document.querySelectorAll('.lokasi-radio');
        const minWarning    = document.getElementById('min-warning');
        const totalPaxEl    = document.getElementById('total-pax');
        const totalHargaEl  = document.getElementById('total-harga');
        const btnPesan      = document.getElementById('btn-pesan');
        const btnMinus      = document.getElementById('btn-minus');
        const btnPlus       = document.getElementById('btn-plus');

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function getMinPax() {
            const checked = document.querySelector('.lokasi-radio:checked');
            return checked ? parseInt(checked.dataset.min) : 25;
        }

        function updateTotal() {
            const jumlah = parseInt(jumlahInput.value) || 0;
            const min = getMinPax();
            const total = jumlah * harga;

            totalPaxEl.textContent = jumlah + ' pax';
            totalHargaEl.textContent = formatRupiah(total);

            if (jumlah < min) {
                minWarning.textContent = `Minimal pemesanan untuk lokasi ini adalah ${min} pax.`;
                minWarning.classList.remove('hidden');
                btnPesan.disabled = true;
                btnPesan.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                minWarning.classList.add('hidden');
                btnPesan.disabled = false;
                btnPesan.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        lokasiRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                const min = getMinPax();
                if (parseInt(jumlahInput.value) < min) {
                    jumlahInput.value = min;
                }
                updateTotal();
            });
        });

        btnMinus.addEventListener('click', () => {
            jumlahInput.value = Math.max(1, (parseInt(jumlahInput.value) || 0) - 1);
            updateTotal();
        });

        btnPlus.addEventListener('click', () => {
            jumlahInput.value = (parseInt(jumlahInput.value) || 0) + 1;
            updateTotal();
        });

        jumlahInput.addEventListener('input', updateTotal);

        updateTotal();

        btnPesan.addEventListener('click', () => {
            const nama    = document.getElementById('nama').value.trim() || '-';
            const lokasi  = document.querySelector('.lokasi-radio:checked').value;
            const jumlah  = parseInt(jumlahInput.value) || 0;
            const alamat  = document.getElementById('alamat').value.trim() || '-';
            const catatan = document.getElementById('catatan').value.trim();
            const total   = jumlah * harga;

            let pesan = `Halo Catering Nusantara, saya ingin memesan:\n\n`;
            pesan += `Menu: ${namaMenu}\n`;
            pesan += `Jumlah: ${jumlah} pax\n`;
            pesan += `Harga satuan: ${formatRupiah(harga)}\n`;
            pesan += `Total: ${formatRupiah(total)}\n\n`;
            pesan += `Nama Pemesan: ${nama}\n`;
            pesan += `Lokasi: ${lokasi === 'bogor' ? 'Bogor' : 'Luar Bogor'}\n`;
            pesan += `Alamat: ${alamat}\n`;
            if (catatan) {
                pesan += `Catatan: ${catatan}\n`;
            }

            const url = `https://wa.me/${nomorWA}?text=${encodeURIComponent(pesan)}`;
            window.open(url, '_blank');
        });
    </script>

</body>
</html>