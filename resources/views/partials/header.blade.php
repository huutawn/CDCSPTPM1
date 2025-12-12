<header class="bg-white border-b shadow-sm sticky top-0 z-30">
    <div class="max-w-7xl mx-auto flex items-center py-4 px-6 gap-6">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-purple-700 text-2xl">
            PurpleDuck
        </a>

        {{-- Search --}}
        <form class="flex-1 mx-6" action="{{ route('products.index') }}">
            <input type="text" name="search" value="{{ request('search') }}" class="w-full border rounded-lg px-4 py-2" placeholder="Tìm kiếm sản phẩm...">
        </form>

        {{-- Right Navigation --}}
        <nav class="flex items-center gap-4">
           
            
            {{-- Cart Icon with Badge --}}
            <a href="{{ route('cart.index') }}" class="text-purple-700 w-[30px] hover:text-purple-900 relative">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="ml-1"></span>
                @if(session('cart') && count(session('cart')) > 0)
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                    {{ count(session('cart')) }}
                </span>
                @endif
            </a>

            {{-- User Dropdown or Login/Register --}}
            @auth
            <div class="relative">
                <button onclick="toggleUserDropdown()" class="flex items-center gap-2 text-purple-700 hover:text-purple-900">
                    <div class="w-9 h-9 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-purple-600"></i>
                    </div>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>

                {{-- Dropdown Menu --}}
                <div id="userDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg py-2 border border-gray-100">
                    <div class="px-4 py-3 border-b border-gray-100">
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>

                    <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-shopping-bag w-4"></i>
                        <span>Đơn hàng của tôi</span>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-purple-50">
                        <i class="fas fa-user-edit w-4"></i>
                        <span>Tài khoản</span>
                    </a>

                    @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-purple-700 hover:bg-purple-50">
                        <i class="fas fa-cog w-4"></i>
                        <span>Quản trị</span>
                    </a>
                    @endif

                    <hr class="my-2">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt w-4"></i>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
            @else
            {{-- Login & Register Buttons --}}
            <a href="{{ route('login') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                Đăng nhập
            </a>
            <a href="{{ route('register') }}" class="bg-purple-200 text-black px-4 py-2 rounded-lg hover:bg-purple-300">
                Đăng ký
            </a>
            @endauth
        </nav>
    </div>
</header>

{{-- JavaScript for Dropdown --}}
<script>
function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('userDropdown');
    if (dropdown && !e.target.closest('button[onclick="toggleUserDropdown()"]') && !e.target.closest('#userDropdown')) {
        dropdown.classList.add('hidden');
    }
});
</script>
