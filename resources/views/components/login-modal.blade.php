<div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
        <h2 class="text-2xl font-semibold text-center mb-4">Login</h2>

        {{-- Form Login Biasa --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required autofocus
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm p-2" />
            </div>

            <div class="mb-3">
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm p-2" />
            </div>

            <div class="flex justify-between mt-4">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    LOGIN
                </button>
                <button type="button" onclick="document.getElementById('loginModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    TUTUP
                </button>
            </div>
        </form>

        {{-- Divider --}}
        <div class="flex items-center my-4">
            <hr class="flex-grow border-gray-300">
            <span class="px-2 text-gray-500 text-sm">atau</span>
            <hr class="flex-grow border-gray-300">
        </div>

        {{-- Login dengan Google --}}
        <div class="text-center">
            <a href="{{ route('auth.google') }}"
               class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-500 text-white rounded-lg shadow hover:bg-red-600 transition">
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 488 512">
                    <path fill="currentColor"
                          d="M488 261.8c0-17.8-1.6-35.2-4.7-52H249v98.6h134.6c-5.8 31.4-23.5 58-50 75.8v62.8h80.9c47.4-43.7 74.5-108.2 74.5-185.2zM249 492c67.2 0 123.6-22.2 164.7-60.2l-80.9-62.8c-22.5 15.1-51.3 24-83.8 24-64 0-118.1-43.2-137.5-101.3H29v63.5C69.6 437.4 152.6 492 249 492zm-137.5-163.3c-4.9-14.6-7.7-30.2-7.7-46.3s2.8-31.7 7.7-46.3V172.6H29c-15.2 30.4-23.9 64.7-23.9 109.1s8.7 78.7 23.9 109.1l82.5-62.1zm137.5-270c36.6 0 69.4 12.6 95.2 37.3l71.1-71.1C372.4 10.6 316.1-10 249-10 152.6-10 69.6 44.6 29 132.9l82.5 62.1c19.4-58.1 73.5-101.3 137.5-101.3z"/>
                </svg>
                Login dengan Google
            </a>
        </div>
    </div>
</div>
