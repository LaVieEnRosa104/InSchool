<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InSchool')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gold-pale': '#F5E8C7', // Warna emas pucat sesuai permintaan
                    }
                }
            }
        }
    </script>
    <style>
        /* Untuk efek burem di mobile saat sidebar aktif */
        .sidebar-mobile-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 40;
        }
        .sidebar-mobile-overlay.active {
            display: block;
        }
        /* Transisi untuk sidebar di mobile */
        @media (max-width: 768px) {
            .sidebar-container {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar-container.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="h-full bg-gray-50">
    <!-- Overlay untuk mobile -->
    <div class="sidebar-mobile-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <div class="flex h-full">
        <!-- Sidebar -->
        <div class="sidebar-container fixed md:relative h-full w-64 bg-white shadow-lg z-50 md:z-auto" id="sidebar">
            <!-- Logo Sekolah -->
            <div class="p-5 border-b">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gold-pale flex items-center justify-center">
                        <span class="text-lg">🏫</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-gray-800">IN SCHOOL</h1>
                        <p class="text-xs text-gray-500">Observasi Siswa</p>
                    </div>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="p-4">
                <ul class="space-y-1">
                    @if(auth()->user()->role == 'admin')
                        <!-- Menu Admin -->
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition {{ Request::routeIs('admin.dashboard') ? 'bg-gold-pale' : '' }}">
                                <span class="mr-3">📊</span> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition">
                                <span class="mr-3">👥</span> Manajemen Pengguna
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.siswas.index') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition">
                                <span class="mr-3">📚</span> Manajemen Siswa
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.nilais.index') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition">
                                <span class="mr-3">📝</span> Manajemen Nilai
                            </a>
                        </li>
                        <li>

                            <a href="{{ route('admin.monitoring.index') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition">
                                <span class="mr-3">📊</span> Monitoring Observasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.analisis-prediktif.index') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition">
                                <span class="mr-3">📈</span> Analisis Prediktif
                            </a>
                        </li>
                    @elseif(auth()->user()->role == 'guru')
                        <!-- Menu Guru -->
                        <li>
                            <a href="{{ route('guru.dashboard') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition {{ Request::routeIs('guru.dashboard') ? 'bg-gold-pale' : '' }}">
                                <span class="mr-3">📊</span> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('guru.observasi-minat-bakat.index') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition">
                                <span class="mr-3">🔍</span> Observasi Minat & Bakat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('guru.observasi-metode.index') }}" class="flex items-center p-3 text-gray-700 hover:bg-gold-pale rounded-lg transition">
                                <span class="mr-3">📋</span> Observasi Metode
                            </a>
                        </li>
                    @endif
                    <li class="pt-4 border-t">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center w-full p-3 text-red-600 hover:bg-red-50 rounded-lg transition">
                                <span class="mr-3">🚪</span> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Konten Utama -->
        <div class="flex-1 overflow-auto" id="mainContent">
            <!-- Tombol hamburger untuk mobile -->
            <div class="md:hidden p-4">
                <button onclick="toggleSidebar()" class="p-2 rounded-md text-gray-700 bg-white shadow">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Isi Halaman -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        }
        // Tutup sidebar saat memilih menu di mobile
        document.querySelectorAll('#sidebar nav a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    toggleSidebar();
                }
            });
        });
    </script>
</body>
</html>