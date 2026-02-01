<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan</title>
    @vite('resources/css/app.css')
</head>

<body>
    <header class="bg-white sticky top-0 z-10 shadow-sm lg:shadow-none lg:border-b lg:border-gray-200">
        <div class="p-4 lg:p-6 flex items-center">
            <h1 class="text-xl lg:text-2xl font-bold text-gray-900">Pengaturan</h1>
        </div>
    </header>

    <main class="p-4 sm:p-6 lg:p-8 lg:grid lg:grid-cols-1 lg:gap-8">
        <div class="mt-12">
            <button id="logoutBtn" type="button" class="w-full text-left flex items-center p-4 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 mr-4">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span class="font-semibold">Keluar</span>
            </button>
            <a href="{{ route('home') }}">Home</a>
        </div>
    </main>

    <div id="logoutModal" class="fixed inset-0 z-50 flex items-center justify-center bg-white/20 backdrop-blur-sm hidden">
        <div class="bg-white max-w-sm w-full rounded-lg shadow-xl p-6 mx-4">
            <div class="flex flex-col items-center">
                <div class="mt-3 text-center">
                    <h3 class="text-lg font-semibold leading-6 text-gray-900">
                        Konfirmasi Keluar
                    </h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500">
                            Apakah Anda yakin ingin keluar dari akun ini?
                        </p>
                    </div>
                </div>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <button id="logoutCancel" type="button" class="w-full rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                    Batal
                </button>
                <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="w-full rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const logoutBtn = document.getElementById('logoutBtn')
            const logoutModal = document.getElementById('logoutModal')
            const logoutCancel = document.getElementById('logoutCancel')

            if (logoutBtn && logoutModal && logoutCancel) {
                logoutBtn.addEventListener('click', () => {
                    logoutModal.classList.remove('hidden')
                })
                logoutCancel.addEventListener('click', () => {
                    logoutModal.classList.add('hidden')
                })
                logoutModal.addEventListener('click', (e) => {
                    if (e.target === logoutModal) {
                        logoutModal.classList.add('hidden')
                    }
                })
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !logoutModal.classList.contains('hidden')) {
                        logoutModal.classList.add('hidden')
                    }
                })
            }
        })
    </script>
</body>

</html>