<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiftSwift | Premium Gifting</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="glass sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 group">
                    <span class="text-3xl transition-transform group-hover:scale-110">🎁</span>
                    <span class="text-2xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-violet-500 tracking-tight">GiftSwift</span>
                </a>

                <!-- Links -->
                <div class="flex items-center gap-6">
                    <a href="/" class="font-medium text-gray-600 hover:text-pink-500 transition-colors">Home</a>
                    
                    @auth
                        @if(!auth()->user()->is_admin)
                        <a href="/cart" class="relative text-gray-600 hover:text-pink-500 transition-colors flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                            <span class="font-medium">Cart</span>
                        </a>
                        @endif

                        <div class="relative ml-2">
                            <button onclick="toggleDropdown()" class="flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-full shadow-sm hover:shadow-md transition-all font-medium text-gray-700">
                                <span>Hi, {{ explode(' ', auth()->user()->name)[0] }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>

                            <div id="dropdownMenu" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-xl ring-1 ring-black ring-opacity-5 py-2 z-50 transition-all origin-top-right">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm text-gray-500">Signed in as</p>
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ auth()->user()->is_admin ? '/admin/orders' : '/orders' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-pink-50 hover:text-pink-600">
                                    {{ auth()->user()->is_admin ? 'Manage Orders' : 'My Orders' }}
                                </a>
                                @if(auth()->user()->is_admin)
                                <a href="/admin/users" class="block px-4 py-2 text-sm text-gray-700 hover:bg-pink-50 hover:text-pink-600">
                                    Manage Users
                                </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="font-medium text-gray-600 hover:text-pink-500 transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-pink-500 to-violet-500 text-white px-5 py-2.5 rounded-full font-medium shadow-md hover:shadow-lg hover:opacity-90 transition-all transform hover:-translate-y-0.5">
                            Sign up
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- NOTIFICATIONS -->
    @if(session('success'))
        <div class="max-w-4xl mx-auto mt-4 px-4">
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl shadow-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700 font-bold">&times;</button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-4xl mx-auto mt-4 px-4">
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl shadow-sm flex justify-between items-center">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 font-bold">&times;</button>
            </div>
        </div>
    @endif

    <!-- CONTENT -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-100 mt-20 py-10 text-center text-gray-500">
        <p class="font-medium">&copy; {{ date('Y') }} GiftSwift. Spreading happiness.</p>
    </footer>

    <script>
    function toggleDropdown() {
        const menu = document.getElementById('dropdownMenu');
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownMenu');
        const button = event.target.closest('button');
        if (!button || !button.getAttribute('onclick') || !button.getAttribute('onclick').includes('toggleDropdown')) {
            if(dropdown && !dropdown.classList.contains('hidden')){
                 dropdown.classList.add('hidden');
            }
        }
    });

    async function updateQuantity(id, action) {
        try {
            const response = await fetch(`/cart/${action}/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                const data = await response.json();
                alert(data.error || 'Something went wrong');
                return;
            }

            const data = await response.json();
            
            // Update UI
            document.getElementById(`qty-${id}`).innerText = data.quantity;
            document.getElementById(`price-${id}`).innerText = data.itemTotal.toFixed(2);
            
            // Recalculate Total
            let total = 0;
            document.querySelectorAll('[id^="price-"]').forEach(el => {
                total += parseFloat(el.innerText);
            });
            document.getElementById('cart-total').innerText = total.toFixed(2);

        } catch (error) {
            console.error('Error updating quantity:', error);
            alert('Failed to update quantity');
        }
    }
    </script>
</body>
</html>