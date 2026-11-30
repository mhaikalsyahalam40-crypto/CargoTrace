/**
 * CargoTrace EN <-> ID (Bahasa Indonesia) Client-Side Translator.
 * Persists user preference in localStorage ('cargotrace_lang').
 */
(function () {
    const DICT_ID = {
        // Sidebar & Navigation
        'Main Menu': 'Menu Utama',
        'MAIN MENU': 'MENU UTAMA',
        'Management': 'Manajemen',
        'MANAGEMENT': 'MANAJEMEN',
        'Operations': 'Operasional',
        'OPERATIONS': 'OPERASIONAL',
        'Customer Portal': 'Portal Pelanggan',
        'CUSTOMER PORTAL': 'PORTAL PELANGGAN',
        'Account': 'Akun',
        'ACCOUNT': 'AKUN',
        'Dashboard': 'Dasbor',
        'Shipments': 'Pengiriman',
        'My Shipments': 'Pengiriman Saya',
        'Tracking': 'Pelacakan',
        'Track Shipment': 'Lacak Pengiriman',
        'Exceptions': 'Kendala / Eksepsi',
        'Notifications': 'Notifikasi',
        'Carriers': 'Kurir / Ekspedisi',
        'Locations': 'Lokasi',
        'User Management': 'Manajemen Pengguna',
        'Audit Logs': 'Log Audit',
        'Delay Rules': 'Aturan Keterlambatan',
        'Settings': 'Pengaturan',
        'My Profile': 'Profil Saya',
        'Logout': 'Keluar',

        // Welcome Banner & Roles
        'CargoTrace Logistics': 'Logistik CargoTrace',
        'Welcome to': 'Selamat Datang di',
        'Global Shipment Visibility & Tracking Platform': 'Platform Visibilitas & Pelacakan Pengiriman Global',
        'Global Shipment Visibility & Tracking Platform. Track, monitor, and manage your shipments around the world.': 'Platform Visibilitas & Pelacakan Pengiriman Global. Lacak, pantau, dan kelola pengiriman Anda di seluruh dunia.',
        'Customer Portal: Track your active deliveries, check destination weather, and view real-time shipment milestones.': 'Portal Pelanggan: Lacak pengiriman aktif Anda, cek cuaca tujuan, dan pantau tahapan pengiriman secara langsung.',
        'Operations Console: Manage active shipments, update live tracking checkpoints, resolve exceptions, and monitor carriers.': 'Konsol Operasional: Kelola pengiriman aktif, perbarui titik pelacakan, selesaikan kendala, dan pantau kurir.',
        'Track Shipment →': 'Lacak Pengiriman →',
        'Track My Package →': 'Lacak Paket Saya →',
        'Manage Shipments →': 'Kelola Pengiriman →',
        'Handle Exceptions': 'Tangani Kendala',
        'Manage Users': 'Kelola Pengguna',

        // KPI & Stats Cards
        'Total Shipments': 'Total Pengiriman',
        'Delivered': 'Terkirim',
        'In Transit': 'Dalam Perjalanan',
        'Pending': 'Menunggu',
        'Booked': 'Dipesan',
        'Picked Up': 'Diambil',
        'Created': 'Dibuat',
        'Last 7 Days': '7 Hari Terakhir',
        'Last 30 Days': '30 Hari Terakhir',
        'Last 90 Days': '90 Hari Terakhir',
        '↑ +12% from last period': '↑ +12% dari periode lalu',
        '↑ +15% from last period': '↑ +15% dari periode lalu',
        '↑ +8% from last period': '↑ +8% dari periode lalu',
        '↑ +5% from last period': '↑ +5% dari periode lalu',

        // Weather Forecast
        '🌍 Destination Weather Forecast': '🌍 Prediksi Cuaca Tujuan',
        'Destination Weather Forecast': 'Prediksi Cuaca Tujuan',
        'Temperature': 'Suhu',
        'Wind Speed': 'Kecepatan Angin',
        'Condition': 'Kondisi',
        'Clear Sky': 'Cerah',
        'Partly Cloudy': 'Berawan Sebagian',
        'Foggy': 'Berkabut',
        'Rainy': 'Hujan',
        'Snowy': 'Bersalju',
        'Thunderstorm': 'Badai Petir',
        'Variable Conditions': 'Cuaca Berubah-ubah',
        '✅ Optimal for Freight': '✅ Optimal untuk Pengiriman',
        '⚠️ Freight Caution': '⚠️ Waspada Cuaca Pengiriman',
        'Standby': 'Siaga',

        // Route Group A, B, C KPI
        'Route Group Configuration & KPI': 'Konfigurasi & KPI Kelompok Rute',
        'Group A (Europe) • Group B (North America) • Group C (Australia)': 'Grup A (Eropa) • Grup B (Amerika Utara) • Grup C (Australia)',
        'Route:': 'Rute:',
        'Delay Threshold:': 'Batas Keterlambatan:',
        'Main Exception:': 'Kendala Utama:',
        'KPI:': 'KPI:',
        'On-Time Delivery Rate': 'Tingkat Pengiriman Tepat Waktu',
        'Average Delay Duration': 'Rata-Rata Durasi Keterlambatan',
        'Exception Resolution Time': 'Waktu Penyelesaian Kendala',
        'Customs Hold': 'Tertahan Bea Cukai',
        'Weather Delay': 'Keterlambatan Cuaca',
        'Documentation Issue': 'Masalah Dokumentasi',

        // Globe & Route Overview
        'Shipment Route Overview': 'Ringkasan Rute Pengiriman',
        '• Live Tracking': '• Pelacakan Langsung',
        'Origin': 'Asal',
        'Checkpoint': 'Titik Singgah',
        'Destination': 'Tujuan',
        '🚢 Ship • ✈️ Plane • 🚛 Truck': '🚢 Kapal • ✈️ Pesawat • 🚛 Truk',
        '🌐 Back to 3D Globe': '🌐 Kembali ke Bumi 3D',
        '🗺️ OpenStreetMap — zoom for streets, villages, kecamatan & more': '🗺️ OpenStreetMap — zoom untuk jalan, kampung, kecamatan & lainnya',
        'Track': 'Lacak',
        'Reset': 'Reset',

        // Recent Shipments & Tables
        'Recent Shipments': 'Pengiriman Terbaru',
        'View All →': 'Lihat Semua →',
        'View Detail →': 'Lihat Detail →',
        'Shipment Number': 'Nomor Resi',
        'SHIPMENT NUMBER': 'NOMOR RESI',
        'Customer': 'Pelanggan',
        'CUSTOMER': 'PELANGGAN',
        'Carrier': 'Kurir',
        'CARRIER': 'KURIR',
        'ORIGIN': 'ASAL',
        'DESTINATION': 'TUJUAN',
        'Status': 'Status',
        'STATUS': 'STATUS',
        'Actions': 'Aksi',
        'ACTIONS': 'AKSI',
        'Detail': 'Detail',
        'Edit': 'Ubah',
        'Delete': 'Hapus',
        'Save': 'Simpan',
        'Update': 'Perbarui',
        'Cancel': 'Batal',
        'Search': 'Cari',
        'Filter': 'Filter',
        'Create Shipment': 'Buat Pengiriman',
        'New Shipment': 'Pengiriman Baru',

        // Charts
        'Shipment Performance': 'Performa Pengiriman',
        'Shipment Status': 'Status Pengiriman',
        'Total': 'Total',

        // Audit Logs, Carriers, Exceptions, Notifications, Profile, Delay Rules, Users, Shipments
        'Time': 'Waktu',
        'Actor': 'Pelaku',
        'Action': 'Aksi',
        'Entity': 'Entitas',
        'IP': 'Alamat IP',
        'Name': 'Nama',
        'Email / Phone': 'Email / Telepon',
        'Shipment': 'Pengiriman',
        'Type': 'Jenis',
        'Detected At': 'Terdeteksi Pada',
        'Update Status': 'Perbarui Status',
        '🗺️ Hub Locations Map': '🗺️ Peta Lokasi Hub',
        '👤 Account Information': '👤 Informasi Akun',
        '🔒 Change Password': '🔒 Ubah Kata Sandi',
        '⚙️ Delay Severity Thresholds': '⚙️ Batas Tingkat Keterlambatan',
        'Add New Shipment': 'Tambah Pengiriman Baru',
        'Shipment Information': 'Informasi Pengiriman',
        'Shipment Details': 'Detail Pengiriman',
        'Shipping Route': 'Rute Pengiriman',
        'ETA & Destination Weather': 'ETA & Cuaca Tujuan',
        'Shipment Route Map': 'Peta Rute Pengiriman',
        'Add Tracking Update': 'Tambah Pembaruan Pelacakan',
        'Shipment Exceptions': 'Kendala Pengiriman',
        '⏱️ Tracking Timeline': '⏱️ Linimasa Pelacakan',
        '➕ Add New User': '➕ Tambah Pengguna Baru',
        '👥 Users Directory': '👥 Daftar Pengguna',
        'Email': 'Email',
        'Joined': 'Bergabung',
        'Shipment #': 'No. Resi',
        'Origin → Destination': 'Asal → Tujuan',
        'Cargo': 'Kargo',
        'Open': 'Terbuka',
        'Resolved': 'Terselesaikan',
        'High': 'Tinggi',
        'Medium': 'Sedang',
        'Low': 'Rendah',
        'Current Password': 'Kata Sandi Saat Ini',
        'Confirm New Password': 'Konfirmasi Kata Sandi Baru',
        '📥 Export CSV': '📥 Ekspor CSV',
        '🖨️ Export PDF': '🖨️ Ekspor PDF',

        // CargoTrace_BACKUP Navy Theme UI
        'Admin Dashboard': 'Dasbor Admin',
        'Logistics Operator Dashboard': 'Dasbor Operator Logistik',
        'Customer Dashboard': 'Dasbor Pelanggan',
        'SYSTEM ADMINISTRATION': 'ADMINISTRASI SISTEM',
        'LOGISTICS OPERATIONS': 'OPERASIONAL LOGISTIK',
        'CUSTOMER PORTAL': 'PORTAL PELANGGAN',
        'Shipment Management': 'Manajemen Pengiriman',
        'Carrier Management': 'Manajemen Kurir',
        'Location Management': 'Manajemen Lokasi',
        'Tracking Events': 'Riwayat Pelacakan',
        'Shipment Exceptions': 'Kendala Pengiriman',
        'Track a Shipment': 'Lacak Pengiriman',
        'My Recent Shipments': 'Pengiriman Terbaru Saya',
        'Manage users, carriers, locations, shipments, exceptions, and audit logs.': 'Kelola pengguna, kurir, lokasi, pengiriman, kendala, dan log audit.',
        'Manage shipments, record tracking events, and resolve operational exceptions.': 'Kelola pengiriman, catat riwayat pelacakan, dan selesaikan kendala operasional.',
        'Monitor your shipments, ETA, route map, exceptions, and delivery updates.': 'Pantau pengiriman Anda, ETA, peta rute, kendala, dan pembaruan pengiriman.',
        'Monitor the latest shipment records across the system.': 'Pantau catatan pengiriman terbaru di seluruh sistem.',
        'Monitor the latest operational shipment activities.': 'Pantau aktivitas pengiriman operasional terbaru.',
        'Your latest shipment activities.': 'Aktivitas pengiriman terbaru Anda.',
        'Active Carriers:': 'Kurir Aktif:',
        'Customers:': 'Pelanggan:',
        'On Time': 'Tepat Waktu',
        'Cargo Type': 'Jenis Kargo',
        'Delay': 'Keterlambatan',
        'Created': 'Dibuat',
        'Not assigned': 'Belum ditentukan',
        'Not scheduled': 'Belum dijadwalkan',

        // Login Page
        'Welcome Back!': 'Selamat Datang Kembali!',
        'Sign in to your CargoTrace account': 'Masuk ke akun CargoTrace Anda',
        'Global Shipment': 'Pengiriman Global',
        'Tracking Platform': 'Platform Pelacakan',
        'Track your shipments in real-time and manage your logistics with ease.': 'Lacak pengiriman Anda secara langsung dan kelola logistik dengan mudah.',
        'Track • Monitor • Deliver': 'Lacak • Pantau • Antar',
        'Remember Me': 'Ingat Saya',
        'Forgot Password?': 'Lupa Kata Sandi?',
        'Login': 'Masuk',
        'or': 'atau',
        'Continue with Google': 'Lanjutkan dengan Google',
        "Don't have an account?": 'Belum punya akun?',
        'Contact Admin': 'Hubungi Admin',
        'Quick Fill Email (Password Manual)': 'Isi Cepat Email (Kata Sandi Manual)',
        'Choose a CargoTrace Account': 'Pilih Akun CargoTrace',
        'Select your account below, then enter your password to sign in.': 'Pilih akun Anda di bawah ini, lalu masukkan kata sandi untuk masuk.',

        // Tracking, Locations, Carriers, Exceptions, Users, Profile
        'Shipment Tracking': 'Pelacakan Pengiriman',
        'Search by shipment number and inspect live route & timeline': 'Cari berdasarkan nomor resi dan lihat rute & linimasa langsung',
        'Tracking Timeline': 'Linimasa Pelacakan',
        'Hub Locations Map': 'Peta Lokasi Hub',
        'Add Location': 'Tambah Lokasi',
        'Add New Location': 'Tambah Lokasi Baru',
        'Save Location': 'Simpan Lokasi',
        'City': 'Kota',
        'Country': 'Negara',
        'Address': 'Alamat',
        'Coordinates': 'Koordinat',
        'Latitude': 'Lintang',
        'Longitude': 'Bujur',
        'Add Carrier': 'Tambah Kurir',
        'Carrier Name': 'Nama Kurir',
        'Code': 'Kode',
        'Website': 'Situs Web',
        'Report Exception': 'Laporkan Kendala',
        'Exception Type': 'Jenis Kendala',
        'Severity': 'Tingkat Keparahan',
        'Description': 'Deskripsi',
        'Resolve': 'Selesaikan',
        'Mark All Read': 'Tandai Semua Dibaca',
        'Mark as Read': 'Tandai Dibaca',
        'Full Name': 'Nama Lengkap',
        'Email Address': 'Alamat Email',
        'Role': 'Peran',
        'Password': 'Kata Sandi',
        'New Password': 'Kata Sandi Baru',
        'Confirm Password': 'Konfirmasi Kata Sandi',
        'Update Profile': 'Perbarui Profil',
        'Change Password': 'Ubah Kata Sandi',
        'Add User': 'Tambah Pengguna',
        'Low Max Hours': 'Batas Jam Rendah',
        'Medium Max Hours': 'Batas Jam Sedang',
        'Save Rules': 'Simpan Aturan',
        'No shipments yet.': 'Belum ada pengiriman.',
        'No locations found.': 'Lokasi tidak ditemukan.',
        'No notifications found.': 'Tidak ada notifikasi.',
        'No exceptions found.': 'Tidak ada kendala.',
        'No audit logs found.': 'Tidak ada log audit.'
    };

    const REVERSE_EN = {};
    Object.keys(DICT_ID).forEach(k => { REVERSE_EN[DICT_ID[k]] = k; });

    function getLang() {
        return localStorage.getItem('cargotrace_lang') || 'en';
    }

    let isApplying = false;

    function translateTextValue(trimmed, lang) {
        const map = lang === 'id' ? DICT_ID : REVERSE_EN;
        if (map[trimmed]) return map[trimmed];

        // Dynamic prefixes (e.g. weather meta / zoom badge / role subtitle)
        if (lang === 'id') {
            if (trimmed.startsWith('🌐 Drag 360° • Zoom:')) {
                return trimmed
                    .replace('🌐 Drag 360° • Zoom:', '🌐 Putar 360° • Zoom:')
                    .replace('Local Ports & Cities', 'Detail Kota & Pelabuhan')
                    .replace('Regional Detail', 'Detail Wilayah')
                    .replace('Global', 'Global');
            }
            if (trimmed.includes('• Live via Open-Meteo')) {
                let out = trimmed.replace('• Live via Open-Meteo', '• Langsung via Open-Meteo');
                Object.keys(DICT_ID).forEach(k => {
                    if (out.includes(k)) out = out.replace(k, DICT_ID[k]);
                });
                return out;
            }
            if (trimmed.startsWith('Weather Forecast:')) {
                return trimmed.replace('Weather Forecast:', 'Prediksi Cuaca:');
            }
            if (trimmed.startsWith('📦 Shipment List')) {
                return trimmed.replace('📦 Shipment List', '📦 Daftar Pengiriman');
            }
            if (trimmed.startsWith('🔔 All Notifications')) {
                return trimmed.replace('🔔 All Notifications', '🔔 Semua Notifikasi').replace('unread', 'belum dibaca');
            }
            if (trimmed.startsWith('🗺️ Route Map —')) {
                return trimmed.replace('🗺️ Route Map —', '🗺️ Peta Rute —');
            }
        } else {
            if (trimmed.startsWith('🌐 Putar 360° • Zoom:')) {
                return trimmed
                    .replace('🌐 Putar 360° • Zoom:', '🌐 Drag 360° • Zoom:')
                    .replace('Detail Kota & Pelabuhan', 'Local Ports & Cities')
                    .replace('Detail Wilayah', 'Regional Detail');
            }
            if (trimmed.includes('• Langsung via Open-Meteo')) {
                let out = trimmed.replace('• Langsung via Open-Meteo', '• Live via Open-Meteo');
                Object.keys(REVERSE_EN).forEach(k => {
                    if (out.includes(k)) out = out.replace(k, REVERSE_EN[k]);
                });
                return out;
            }
            if (trimmed.startsWith('Prediksi Cuaca:')) {
                return trimmed.replace('Prediksi Cuaca:', 'Weather Forecast:');
            }
            if (trimmed.startsWith('📦 Daftar Pengiriman')) {
                return trimmed.replace('📦 Daftar Pengiriman', '📦 Shipment List');
            }
            if (trimmed.startsWith('🔔 Semua Notifikasi')) {
                return trimmed.replace('🔔 Semua Notifikasi', '🔔 All Notifications').replace('belum dibaca', 'unread');
            }
            if (trimmed.startsWith('🗺️ Peta Rute —')) {
                return trimmed.replace('🗺️ Peta Rute —', '🗺️ Route Map —');
            }
        }
        return null;
    }

    function applyTranslations(lang) {
        if (isApplying) return;
        isApplying = true;
        try {
            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
            let node;
            while ((node = walker.nextNode())) {
                if (!node.parentElement) continue;
                const tag = node.parentElement.tagName;
                if (tag === 'SCRIPT' || tag === 'STYLE') continue;
                const raw = node.nodeValue;
                const trimmed = raw.trim();
                if (!trimmed) continue;
                const translated = translateTextValue(trimmed, lang);
                if (translated && translated !== trimmed) {
                    node.nodeValue = raw.replace(trimmed, translated);
                }
            }

            // Placeholders
            document.querySelectorAll('input[placeholder], textarea[placeholder]').forEach(inp => {
                if (!inp.dataset.origPh) inp.dataset.origPh = inp.placeholder;
                if (lang === 'id') {
                    if (inp.dataset.origPh.includes('Search tracking number')) {
                        inp.placeholder = 'Cari nomor resi... (mis. CT-2026-001)';
                    } else if (inp.dataset.origPh.includes('Search city or country')) {
                        inp.placeholder = 'Cari kota atau negara...';
                    } else if (inp.dataset.origPh.includes('Track country / city')) {
                        inp.placeholder = 'Lacak negara / kota...';
                    } else if (inp.dataset.origPh.includes('Enter Shipment Number')) {
                        inp.placeholder = 'Masukkan Nomor Resi (mis. CT-2026-001)';
                    }
                } else {
                    inp.placeholder = inp.dataset.origPh;
                }
            });

            // Update toggle buttons UI
            document.querySelectorAll('[data-lang-btn]').forEach(btn => {
                const isActive = btn.dataset.langBtn === lang;
                btn.classList.toggle('active', isActive);
            });
            document.documentElement.lang = lang;
        } finally {
            isApplying = false;
        }
    }

    window.setCargoLang = function (lang) {
        localStorage.setItem('cargotrace_lang', lang);
        applyTranslations(lang);
    };

    document.addEventListener('DOMContentLoaded', () => {
        applyTranslations(getLang());

        // Re-apply when dynamic widgets (weather, zoom badge, popups) update DOM text
        if (typeof MutationObserver !== 'undefined') {
            let mutTimer = null;
            const obs = new MutationObserver(() => {
                if (isApplying) return;
                clearTimeout(mutTimer);
                mutTimer = setTimeout(() => applyTranslations(getLang()), 80);
            });
            obs.observe(document.body, { childList: true, subtree: true, characterData: true });
        }
    });
})();
