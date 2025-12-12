<footer class="bg-gray-900 text-gray-200 py-10 mt-12">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 px-6">
        <div>
            <div class="flex items-center gap-2 mb-2 font-bold text-purple-300 text-xl">
                PurpleDuck
            </div>
            <p class="mb-3">Điểm đến số 1 của bạn cho sản phẩm chất lượng và trải nghiệm mua sắm tuyệt vời.</p>
            <div class="flex gap-3 text-purple-300 text-xl">
                <a href="#"><i class="fab fa-facebook-square"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div>
            <h3 class="font-semibold mb-2 text-white">Liên kết nhanh</h3>
            <ul>
                <li><a href="/" class="hover:text-purple-400">Trang chủ</a></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-purple-400">Sản phẩm</a></li>
                <li><a href="#" class="hover:text-purple-400">Hàng mới về</a></li>
                <li><a href="#" class="hover:text-purple-400">Danh mục</a></li>
                <li><a href="#" class="hover:text-purple-400">Liên hệ</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-semibold mb-2 text-white">Hỗ trợ khách hàng</h3>
            <ul>
                <li><a href="#" class="hover:text-purple-400">Trung tâm trợ giúp</a></li>
                <li><a href="#" class="hover:text-purple-400">Vận chuyển</a></li>
                <li><a href="#" class="hover:text-purple-400">Đổi trả & hoàn tiền</a></li>
                <li><a href="#" class="hover:text-purple-400">Theo dõi đơn hàng</a></li>
                <li><a href="#" class="hover:text-purple-400">FAQ</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-semibold mb-2 text-white">Liên hệ chúng tôi</h3>
            <ul>
                <li><i class="fas fa-map-marker-alt"></i> 123 Đường ABC, Quận 1, TP.HCM</li>
                <li><i class="fas fa-phone-alt"></i> 0123-456-789</li>
                <li><i class="fas fa-envelope"></i> support@purpleduck.com</li>
            </ul>
        </div>
    </div>
    <div class="text-center text-gray-400 pt-8 mt-6 border-t border-gray-700 text-sm">
        &copy; {{ date('Y') }} PurpleDuck. Đã đăng ký bản quyền. | Chính sách riêng tư | Điều khoản
    </div>
</footer>
