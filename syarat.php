<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - SayurBowl</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
        }
        .nav-link.active {
            background-color: #dcfce7; /* green-100 */
            color: #00AA5B; /* green-700 */
            font-weight: 600;
        }
        .nav-link.active .nav-icon {
            color: #00AA5B; /* green-700 */
        }
        .content-section {
            display: none;
        }
        .content-section.active {
            display: block;
        }
    </style>
</head>
<body class="text-stone-800">

    <div class="container mx-auto p-4 md:p-8">
        <header class="text-center mb-8 relative">
            <a href="profile.php" class="absolute top-0 left-0 flex items-center p-2 text-green-700 hover:text-green-900 transition-colors duration-200">
                <span class="mr-1 text-xl">←</span> Kembali
            </a>
            <h1 class="text-4xl font-bold text-green-700">SayurBowl</h1>
            <p class="text-lg text-stone-600 mt-2">Syarat & Ketentuan Layanan</p>
        </header>

        <div class="flex flex-col md:flex-row gap-8">
            
            <!-- Navigation -->
            <aside class="w-full md:w-1/4">
                <nav id="desktop-nav" class="hidden md:block bg-white p-4 rounded-xl shadow-lg">
                    <ul class="space-y-2">
                        <!-- Navigation items will be injected by JS -->
                    </ul>
                </nav>
                <div id="mobile-nav" class="md:hidden relative">
                    <select id="mobile-nav-select" class="w-full p-3 bg-white border border-stone-300 rounded-lg shadow-sm appearance-none focus:outline-none focus:ring-2 focus:ring-green-500">
                        <!-- Options will be injected by JS -->
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-stone-700">
                        <span class="text-xl">▼</span>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main id="main-content" class="w-full md:w-3/4 bg-white p-6 md:p-8 rounded-xl shadow-lg min-h-[400px]">
                <!-- Content sections will be injected by JS -->
            </main>
        </div>

        <footer class="text-center mt-12 text-stone-500 text-sm">
            <p>Dengan menggunakan layanan kami, Anda mengakui bahwa Anda telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan ini.</p>
            <p class="mt-2">Ada pertanyaan? Hubungi <a href="#" class="text-green-700 hover:underline">tim layanan pelanggan kami</a>.</p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contentData = [
                {
                    id: 'penggunaan',
                    title: 'Penggunaan Layanan',
                    icon: '👤',
                    content: `
                        <p class="mb-6 text-stone-600">Bagian ini menjelaskan aturan dasar saat Anda menggunakan layanan SayurBowl, mulai dari tanggung jawab akun hingga proses pembelian produk.</p>
                        <div class="space-y-4">
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Akun Pengguna</h3>
                                <p class="text-stone-600 mt-1">Anda bertanggung jawab untuk menjaga kerahasiaan informasi akun dan kata sandi Anda. Semua aktivitas yang terjadi di bawah akun Anda adalah tanggung jawab Anda sepenuhnya.</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Pembelian</h3>
                                <p class="text-stone-600 mt-1">Semua pesanan dan pembelian yang dilakukan melalui situs kami dianggap sebagai penawaran dari Anda untuk membeli produk. SayurBowl berhak menolak atau membatalkan pesanan kapan saja dengan alasan apa pun.</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Ketersediaan Produk</h3>
                                <p class="text-stone-600 mt-1">Ketersediaan produk dapat berubah sewaktu-waktu. Kami akan melakukan yang terbaik untuk memastikan informasi stok selalu akurat, namun kami tidak menjamin semua produk selalu tersedia.</p>
                            </div>
                        </div>
                    `
                },
                {
                    id: 'pembayaran',
                    title: 'Pembayaran',
                    icon: '💳',
                    content: `
                        <p class="mb-6 text-stone-600">Informasi mengenai metode pembayaran yang kami terima dan bagaimana kami menjaga keamanan transaksi Anda.</p>
                        <div class="space-y-4">
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Metode Pembayaran</h3>
                                <p class="text-stone-600 mt-1">Kami menerima berbagai metode pembayaran yang sah. Detail pembayaran akan diminta saat Anda menyelesaikan pesanan.</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Keamanan Transaksi</h3>
                                <p class="text-stone-600 mt-1">Kami menggunakan teknologi enkripsi untuk melindungi data pembayaran Anda. Meskipun begitu, SayurBowl tidak bertanggung jawab atas kerugian atau kerusakan yang mungkin terjadi akibat kebocoran data pembayaran yang tidak disengaja.</p>
                            </div>
                        </div>
                    `
                },
                {
                    id: 'pengiriman',
                    title: 'Pengiriman & Pengembalian',
                    icon: '🚚',
                    content: `
                        <p class="mb-6 text-stone-600">Kebijakan kami terkait area pengiriman, biaya, serta prosedur pengembalian produk jika terjadi masalah.</p>
                        <div class="space-y-4">
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Area Pengiriman</h3>
                                <p class="text-stone-600 mt-1">Layanan pengiriman kami terbatas pada area-area tertentu. Pastikan alamat Anda termasuk dalam jangkauan pengiriman kami sebelum melakukan pemesanan.</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Biaya Pengiriman</h3>
                                <p class="text-stone-600 mt-1">Biaya pengiriman akan dihitung dan ditampilkan saat proses checkout.</p>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg text-stone-800">Kebijakan Pengembalian</h3>
                                <p class="text-stone-600 mt-1">Kami tidak menerima pengembalian produk kecuali produk yang dikirimkan dalam kondisi rusak atau tidak sesuai pesanan. Klaim harus diajukan dalam waktu 24 jam setelah produk diterima dengan menyertakan bukti foto yang jelas.</p>
                            </div>
                        </div>
                    `
                },
                {
                    id: 'hki',
                    title: 'Hak Kekayaan Intelektual',
                    icon: '©️',
                    content: `
                        <p class="mb-6 text-stone-600">Penjelasan mengenai kepemilikan konten yang ada di situs web SayurBowl.</p>
                        <div class="space-y-4">
                            <div>
                                <p class="text-stone-600 mt-1">Beberapa konten di situs SayurBowl, termasuk teks, grafis, dan gambar, mungkin bukan milik SayurBowl dan memiliki hak cipta dari pihak lain. Konten yang kami produksi sendiri dilindungi oleh undang-undang hak cipta. Penggunaan, reproduksi, atau distribusi konten tanpa izin tertulis dari pemiliknya sangat dilarang.</p>
                            </div>
                        </div>
                    `
                },
                {
                    id: 'tanggungjawab',
                    title: 'Batasan Tanggung Jawab',
                    icon: '⚠️',
                    content: `
                        <p class="mb-6 text-stone-600">Penting untuk memahami batasan tanggung jawab kami terkait penggunaan layanan dan produk SayurBowl.</p>
                        <div class="space-y-4">
                             <div>
                                <p class="text-stone-600 mt-1">SayurBowl tidak bertanggung jawab atas kerugian langsung, tidak langsung, insidental, atau konsekuensial yang timbul dari penggunaan atau ketidakmampuan untuk menggunakan situs atau produk kami.</p>
                            </div>
                        </div>
                    `
                },
                {
                    id: 'perubahan',
                    title: 'Perubahan Syarat & Ketentuan',
                    icon: '🔄',
                    content: `
                        <p class="mb-6 text-stone-600">Kami mungkin memperbarui syarat dan ketentuan ini dari waktu ke waktu. Berikut informasinya.</p>
                        <div class="space-y-4">
                            <div>
                                <p class="text-stone-600 mt-1">SayurBowl berhak untuk mengubah syarat dan ketentuan ini kapan saja. Perubahan akan berlaku segera setelah dipublikasikan di situs ini. Dengan terus menggunakan layanan kami, Anda dianggap telah menyetujui perubahan tersebut.</p>
                            </div>
                        </div>
                    `
                }
            ];

            const desktopNavEl = document.querySelector('#desktop-nav ul');
            const mobileNavSelectEl = document.getElementById('mobile-nav-select');
            const mainContentEl = document.getElementById('main-content');

            let desktopNavHTML = '';
            let mobileNavOptionsHTML = '';
            let mainContentHTML = '';

            contentData.forEach((item, index) => {
                const isActive = index === 0 ? 'active' : '';
                
                desktopNavHTML += `
                    <li>
                        <a href="#" class="nav-link flex items-center p-3 rounded-md transition-colors duration-200 hover:bg-stone-100 ${isActive}" data-target="${item.id}">
                            <span class="nav-icon mr-3 text-xl text-stone-500">${item.icon}</span>
                            <span>${item.title}</span>
                        </a>
                    </li>
                `;

                mobileNavOptionsHTML += `<option value="${item.id}" ${index === 0 ? 'selected' : ''}>${item.title}</option>`;

                mainContentHTML += `
                    <section id="${item.id}" class="content-section ${isActive}">
                        <h2 class="text-3xl font-bold mb-4 text-stone-900">${item.title}</h2>
                        ${item.content}
                    </section>
                `;
            });

            desktopNavEl.innerHTML = desktopNavHTML;
            mobileNavSelectEl.innerHTML = mobileNavOptionsHTML;
            mainContentEl.innerHTML = mainContentHTML;

            function switchContent(targetId) {
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.remove('active');
                    if (link.dataset.target === targetId) {
                        link.classList.add('active');
                    }
                });

                document.querySelectorAll('.content-section').forEach(section => {
                    section.classList.remove('active');
                    if (section.id === targetId) {
                        section.classList.add('active');
                    }
                });

                mobileNavSelectEl.value = targetId;
            }

            desktopNavEl.addEventListener('click', function(e) {
                e.preventDefault();
                const link = e.target.closest('.nav-link');
                if (link) {
                    switchContent(link.dataset.target);
                }
            });

            mobileNavSelectEl.addEventListener('change', function(e) {
                switchContent(e.target.value);
            });
        });
    </script>

</body>
</html>
