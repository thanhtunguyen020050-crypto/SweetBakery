
<footer class="site-footer">
    <div class="container footer-grid">

        <!-- THƯƠNG HIỆU -->
        <div class="footer-brand">
            <a href="{{ route('home') }}"
               class="logo"
               style="display:inline-flex; align-items:flex-start; margin-bottom:8px; text-decoration:none;">

                <img src="{{ asset('assets/logo.png') }}" alt="The Little Prince Logo" width="80">
            </a>

            <p>
                “Ngọt ngào vừa đủ, tinh tế đến từng lớp bánh.”
                Bộ Tứ Siêu Đẳng mang đến những chiếc bánh thủ công
                được chăm chút cho từng khoảnh khắc đáng nhớ.
            </p>
        </div>

        <!-- DANH MỤC -->
        <div>
            <h4>Danh mục chính</h4>

            <a href="{{ route('menu') }}">
                Bánh kem sinh nhật
            </a>

            <a href="{{ route('menu') }}">
                Bánh mousse
            </a>

            <a href="{{ route('menu') }}">
                Bánh quy thủ công
            </a>

            <a href="{{ route('menu') }}">
                Bánh su kem &amp; tart
            </a>
        </div>

        <!-- CHĂM SÓC KHÁCH HÀNG -->
        <div>
            <h4>Chăm sóc khách hàng</h4>

            <a href="{{ route('about') }}">
                Về Bộ Tứ Siêu Đẳng
            </a>

            <a href="{{ route('menu') }}">
                Khám phá thực đơn
            </a>

            <a href="{{ route('contact') }}">
                Hỗ trợ đặt bánh
            </a>

            <a href="{{ route('contact') }}">
                Liên hệ cửa hàng
            </a>
        </div>

        <!-- THÔNG TIN LIÊN HỆ -->
        <div>
            <h4>Liên hệ &amp; Ghé thăm</h4>

            <p>
                <i class="fa-solid fa-location-dot"></i>
                140 Lê Trọng Tấn, Tân Phú,
                TP. Hồ Chí Minh
            </p>

            <p>
                <i class="fa-solid fa-phone"></i>
                +84 967 766 472
            </p>

            <p>
                <i class="fa-solid fa-envelope"></i>
                botusieudang@gmail.com
            </p>
        </div>

    </div>

    <!-- BẢN QUYỀN VÀ MẠNG XÃ HỘI -->
    <div class="container footer-bottom">
      
    <span>
        Bộ Tứ Siêu Đẳng Pâtisserie
        <span style="margin: 0 8px;">•</span>
        Since 2026
    </span>

        <div class="footer-socials"
             aria-label="Mạng xã hội">

            <a href="#"
               aria-label="Facebook"
               title="Facebook">
                <i class="fa-brands fa-facebook-f"></i>
            </a>

            <a href="#"
               aria-label="Instagram"
               title="Instagram">
                <i class="fa-brands fa-instagram"></i>
            </a>

            <a href="#"
               aria-label="TikTok"
               title="TikTok">
                <i class="fa-brands fa-tiktok"></i>
            </a>

        </div>
    </div>
</footer>
