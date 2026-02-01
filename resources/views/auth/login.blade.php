<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-gray-200 rounded-sm shadow-md">
        <h1 class="text-3xl font-bold text-center my-6">Pengaduan Masyarakat</h1>
        <div class='max-w-md p-6 m-4 bg-white rounded-sm'>
            <h2 class="text-lg text-gray-600 mb-6 text-center">Silakan Login terlebih dahulu</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 mb-2">Username</label>
                    <input id="username" type="username" name="username" required autofocus
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                        value="{{ old('username') }}">
                    @error('username')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 mb-2">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('password')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Login</button>
            </form>
            <div class="mt-4 text-center">
                <p class="text-sm text-gray-700">Belum punya akun ?</p>
                <a href="{{ route('register') }}" class="text-blue-500 hover:underline text-sm">Registrasi</a>
            </div>
        </div>
    </div>
</body>

</html>