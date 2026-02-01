<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Masyarakat</title>
    @vite('resources/css/app.css')
    <style>
        /* Transisi halus untuk pergerakan sidebar */
        #sidebar { transition: margin-left 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-gray-100 font-sans text-sm text-gray-700">

    <div class="flex h-screen overflow-hidden">
        
        <aside id="sidebar" class="w-64 bg-[#343a40] text-gray-300 flex-shrink-0 z-20">
            <div class="p-4 border-b border-gray-600 flex items-center space-x-3">
                <div class="bg-red-600 p-2 rounded-lg">
                    <i class="fas fa-bullhorn text-white"></i>
                </div>
                <span class="text-lg font-light text-white truncate">PengaduanMasyaraka</span>
            </div>

            <div class="p-4 border-b border-gray-600 flex items-center space-x-3">
                <img src="https://via.placeholder.com/40" class="rounded-full border border-gray-500" alt="User">
                <span class="text-sm">Alexander Pierce</span>
            </div>

            <nav class="p-2 space-y-1">
                <div class="relative px-2 py-2">
                    <input type="text" placeholder="Search" class="w-full bg-[#3f474e] border border-gray-600 rounded px-3 py-1 text-sm focus:outline-none focus:border-gray-400">
                    <i class="fas fa-search absolute right-5 top-4 text-gray-500"></i>
                </div>
                
                <div class="text-xs font-bold text-gray-500 px-3 pt-4 pb-2 uppercase tracking-wider">Main</div>
                
                <a href="#" class="flex items-center justify-between px-3 py-2 rounded hover:bg-white/10 transition">
                    <span class="flex items-center space-x-3">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Start Pages</span>
                    </span>
                    <i class="fas fa-chevron-left text-[10px]"></i>
                </a>

                <a href="#" class="flex items-center justify-between px-3 py-2 rounded hover:bg-white/10 transition">
                    <span class="flex items-center space-x-3">
                        <i class="fas fa-th text-red-500"></i>
                        <span>Simple Link</span>
                    </span>
                    <span class="bg-red-500 text-[10px] text-white px-2 py-0.5 rounded font-bold">New</span>
                </a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b h-14 flex items-center justify-between px-4 z-10">
                <div class="flex items-center space-x-4">
                    <button id="menuBtn" class="text-gray-600 p-2 hover:bg-gray-100 rounded transition">
                        <i class="fas fa-bars"></i>
                    </button>
                    <nav class="hidden md:flex space-x-4 text-gray-500">
                        <a href="#" class="hover:text-black">Home</a>
                        <a href="#" class="hover:text-black">Debug</a>
                        <a href="#" class="hover:text-black">Theme</a>
                    </nav>
                </div>
                <div class="flex items-center space-x-5 text-gray-600">
                    <i class="fas fa-search cursor-pointer"></i>
                    <div class="relative cursor-pointer"><i class="far fa-comments"></i><span class="absolute -top-2 -right-2 bg-red-500 text-[8px] text-white px-1 rounded-full">3</span></div>
                    <div class="relative cursor-pointer"><i class="far fa-bell"></i><span class="absolute -top-2 -right-2 bg-yellow-500 text-[8px] text-white px-1 rounded-full">15</span></div>
                    <i class="fas fa-expand-arrows-alt cursor-pointer"></i>
                    <i class="fas fa-th-large cursor-pointer"></i>
                </div>
            </header>

            <main class="flex-1 overflow-auto p-4">
                <div class="flex justify-between items-center mb-4">
                    <h1 class="text-2xl font-semibold">Pengaduan</h1>
                    <ol class="flex space-x-2 text-blue-500 text-sm">
                        <li>Home</li>
                        <li class="text-gray-400">/</li>
                        <li class="text-gray-400">List Pengaduan</li>
                    </ol>
                </div>

                <div class="bg-white border-t-4 border-blue-500 shadow-sm rounded">
                    <div class="p-4 border-b flex justify-end items-center space-x-2">
                        <select class="border rounded px-2 py-1 text-sm outline-none">
                            <option>20</option>
                            <option>50</option>
                        </select>
                        <button class="bg-blue-600 text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-blue-700 transition">
                            New Pengaduan
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="border-b bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 font-semibold text-blue-500">Id <i class="fas fa-sort text-[10px]"></i></th>
                                    <th class="px-4 py-3 font-semibold text-blue-500">Tg Pengaduan <i class="fas fa-sort text-[10px]"></i></th>
                                    <th class="px-4 py-3 font-semibold text-blue-500">Isi Laporan <i class="fas fa-sort text-[10px]"></i></th>
                                    <th class="px-4 py-3 font-semibold text-blue-500">Foto <i class="fas fa-sort text-[10px]"></i></th>
                                    <th class="px-4 py-3 font-semibold text-blue-500">Status <i class="fas fa-sort text-[10px]"></i></th>
                                    <th class="px-4 py-3 font-semibold text-blue-500">Petugas <i class="fas fa-sort text-[10px]"></i></th>
                                    <th class="px-4 py-3 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-gray-100/50">
                                    <td colspan="7" class="px-4 py-3 text-center text-gray-500 italic">
                                        Page 1 of 1, showing 0 record(s) out of 0 total
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');

        menuBtn.addEventListener('click', () => {
            // Logika: Toggle class -ml-64 (margin left negatif)
            // Di layar desktop, ini akan menyembunyikan sidebar ke kiri
            sidebar.classList.toggle('-ml-64');
        });
    </script>
</body>
</html>