<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a href="{{ route('home') }}"
               class="logo"
               style="display: inline-flex; align-items: flex-start; margin-bottom: 8px;">
                <img
                    src="{{ asset('admin/assets/brand-logo.png') }}"
                    alt="Maison Mocha Pâtisserie"
                    width="155"
                    style="display: block; width: 155px; height: auto;
                           filter: brightness(0) saturate(100%) invert(34%) sepia(17%)
                                   saturate(1125%) hue-rotate(339deg) brightness(95%) contrast(92%);"
                >
            </a>

            <p>
                “Ngọt ngào vừa đủ, tinh tế đến từng lớp bánh.”
                Maison Mocha mang đến những chiếc bánh thủ công
                được chăm chút cho từng khoảnh khắc đáng nhớ.
            </p>
        </div>

        <div>
            <h4>Danh mục chính</h4>
            <a href="{{ route('menu') }}">Bánh kem sinh nhật</a>
            <a href="{{ route('menu') }}">Bánh mousse</a>
            <a href="{{ route('menu') }}">Bánh quy thủ công</a>
            <a href="{{ route('menu') }}">Bánh su kem &amp; tart</a>
        </div>

        <div>
            <h4>Chăm sóc khách hàng</h4>
            <a href="{{ route('about') }}">Về Maison Mocha</a>
            <a href="{{ route('menu') }}">Khám phá thực đơn</a>
            <a href="{{ route('contact') }}">Hỗ trợ đặt bánh</a>
            <a href="{{ route('contact') }}">Liên hệ cửa hàng</a>
        </div>

        <div>
            <h4>Liên hệ &amp; Ghé thăm</h4>
            <p>
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                140 Lê Trọng Tấn, Tân Phú, TP. Hồ Chí Minh
            </p>
            <p>
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                +84 967 766 472
            </p>
            <p>
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                thanhtunguyen020050@gmail.com
            </p>
        </div>
    </div>

    <div class="container footer-bottom">
        <span>
            Maison Mocha Pâtisserie
            <span style="margin: 0 8px;">•</span>
            Since 2026
        </span>

        <div class="footer-socials" aria-label="Mạng xã hội">
            <a href="https://www.facebook.com/chau.bella.52"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Facebook của Minh Châu"
            title="Facebook của Minh Châu">
                <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
            </a>

            <a href="https://www.instagram.com/minchaau_21/"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Instagram của Minh Châu"
            title="Instagram của Minh Châu">
                <i class="fa-brands fa-instagram" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</footer>