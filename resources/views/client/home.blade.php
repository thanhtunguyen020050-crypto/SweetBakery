@extends('layouts.app')
@section('title', 'Maison Mocha Pâtisserie - Tiệm Bánh Ngọt Thủ Công')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        .simple-hero { padding: 24px 0 40px; }
        .simple-hero__title { text-align: center; font-family: 'Cormorant Garamond', serif; font-size: clamp(40px, 8vw, 110px); font-weight: 500; line-height: 1.1; color: #88654E; margin: 0 0 24px; }
        .simple-hero__grid { display: grid; grid-template-columns: 1fr 1.3fr 1fr; gap: 32px; align-items: center; }
        .simple-hero__eyebrow { letter-spacing: 2px; font-size: 13px; }
        .simple-hero h1 { font-size: clamp(22px, 2vw, 28px); line-height: 1.3; margin: 12px 0 16px; }
        .simple-hero .btn { display: inline-block; margin-top: 24px; }
        .simple-hero__photos { width: 100%; max-width: 420px; margin: 0 auto; }
        .simple-hero__main { width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 16px; }
        .simple-hero__thumbs { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 14px; }
        .simple-hero__thumbs button { padding: 4px; border: 2px solid transparent; border-radius: 12px; background: none; cursor: pointer; font: inherit; font-size: 12px; }
        .simple-hero__thumbs button.active { border-color: #88654E; background: #fff; }
        .simple-hero__thumbs img { display: block; width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: 8px; margin-bottom: 4px; }
        .simple-hero__detail { display: flex; gap: 14px; margin-bottom: 20px; }
        .simple-hero__detail h2 { font-size: 16px; margin: 0 0 4px; }
        .simple-hero__detail p { font-size: 14px; margin: 0; }
        @media (max-width: 900px) { .simple-hero__grid { grid-template-columns: 1fr; } }
    </style>
@endsection

@section('content')
<main>
    <!-- HERO SECTION -->
    @php
        $heroCakes = [
            ['file' => 'strawberry', 'name' => 'Bánh kem dâu', 'title' => 'SWEET MOMENTS', 'details' => [
                ['Dâu & kem', 'Vị dâu chín ngọt hòa cùng lớp kem mềm mịn.'],
                ['Từng lớp bánh', 'Cốt bánh mềm ẩm xen kẽ kem mịn đầy tinh tế.'],
                ['Khoảnh khắc ngọt ngào', 'Một chút dịu dàng cho ngày thêm đáng nhớ.'],
            ]],
            ['file' => 'chocolate', 'name' => 'Bánh chocolate', 'title' => 'CHOCOLATE DREAMS', 'details' => [
                ['Chocolate', 'Lớp phủ óng mượt, sắc nâu ấm áp.'],
                ['Tầng bánh mềm', 'Kết cấu nhiều lớp đầy cuốn hút.'],
                ['Khoảnh khắc sẻ chia', 'Một chiếc bánh cho những người thương.'],
            ]],
            ['file' => 'donut', 'name' => 'Donut hồng', 'title' => 'LITTLE DELIGHTS', 'details' => [
                ['Sắc hồng dịu ngọt', 'Lớp phủ hồng cùng những hạt cốm màu.'],
                ['Nhỏ xinh, vui mắt', 'Những vòng bánh tròn đầy đáng yêu.'],
                ['Niềm vui bé nhỏ', 'Thêm một chút ngọt ngào cho buổi trà.'],
            ]],
            ['file' => 'handcrafted', 'name' => 'Bánh cuộn thủ công', 'title' => 'MADE WITH LOVE', 'details' => [
                ['Caramel & hạnh nhân', 'Lớp phủ vàng nâu cùng hạt hạnh nhân.'],
                ['Dấu ấn thủ công', 'Những đường kem mềm, tự nhiên.'],
                ['Làm bằng yêu thương', 'Một chút chăm chút trong từng chiếc bánh.'],
            ]],
        ];
    @endphp
    <section class="simple-hero">
        <div class="container">
            @foreach($heroCakes as $i => $cake)
                <div class="simple-hero__title" data-hero-text="{{ $i }}" @if($i !== 0) hidden @endif>{{ $cake['title'] }}</div>
            @endforeach

            <div class="simple-hero__grid">
                <div>
                    <p class="simple-hero__eyebrow">BÁNH NGỌT THỦ CÔNG KIỂU PHÁP</p>
                    <h1>Ngọt ngào vừa đủ,<br>tinh tế đến từng lớp bánh.</h1>
                    <p>Những chiếc bánh thủ công được chuẩn bị mỗi ngày với sự chỉn chu trong hương vị và hình thức. Maison Mocha mang đến những khoảnh khắc nhẹ nhàng, ấm áp và đầy cảm hứng.</p>
                    <a href="{{ route('menu') }}" class="btn btn-primary">Khám phá bộ sưu tập</a>
                   
                </div>

                <div class="simple-hero__photos">
                    <img class="simple-hero__main" id="heroMainImage" src="{{ asset('assets/hero_1/strawberry.webp') }}" alt="Bánh kem dâu">
                    <div class="simple-hero__thumbs">
                        @foreach($heroCakes as $i => $cake)
                            <button type="button" class="{{ $i === 0 ? 'active' : '' }}" data-hero-button="{{ $i }}">
                                <img src="{{ asset('assets/hero_1/' . $cake['file'] . '.webp') }}" alt="{{ $cake['name'] }}">
                                {{ $cake['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div>
                    @foreach($heroCakes as $i => $cake)
                        <div data-hero-text="{{ $i }}" @if($i !== 0) hidden @endif>
                            @foreach($cake['details'] as $j => $detail)
                                <div class="simple-hero__detail">
                                    <span>0{{ $j + 1 }}</span>
                                    <div>
                                        <h2>{{ $detail[0] }}</h2>
                                        <p>{{ $detail[1] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED CATEGORIES SECTION -->
    <section class="categories section" id="categories">
        <div class="container">
            <div class="section-heading">
                <h2>Danh mục được yêu thích</h2>
                <p>Từ bánh kem, mousse đến bánh quy thủ công, mỗi danh mục đều dành cho những dịp ngọt ngào và đáng nhớ.</p>
            </div>

            <div class="category-grid" id="categoryContainer">
                <div class="loading-spinner">
                    <div class="spinner"></div>
                    <p>Đang tải danh mục bánh...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED PRODUCTS SECTION -->
    <section class="products section">
        <div class="container">
            <div class="section-heading product-heading">
                <div>
                    <p class="eyebrow">NGỌT NGÀO MỖI NGÀY</p>
                    <h2>Những lựa chọn nổi bật hôm nay</h2>
                    <p>Tuyển chọn những chiếc bánh với hương vị tinh tế, để mỗi phút giây thưởng thức thêm trọn vẹn.</p>
                </div>
                <a href="{{ route("menu") }}" class="btn btn-outline btn-sm">Xem toàn bộ sản phẩm <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="product-grid" id="productContainer">
                <div class="loading-spinner" style="grid-column: 1 / -1;">
                    <div class="spinner"></div>
                    <p>Đang tải danh sách bánh tươi mới...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BRAND STORY SECTION -->
    <section class="story section" id="story">
        <div class="container story-grid">
            <div class="story-image image-frame">
                
            <img src="{{ asset('assets/theShop.png') }}"
     alt="Cửa hàng bánh ngọt Maison Mocha Pâtisserie">

            </div>
            
        <div class="story-copy">
        <p class="eyebrow">VỀ CHÚNG TÔI</p>

        <h2>
            <b>Một góc nhỏ,</b><br>
            <b style="color: #88654E;">ngàn khoảnh khắc ngọt ngào</b>
        </h2>

        <p>
            Maison Mocha ra đời từ niềm yêu thích những chiếc bánh làm thủ công.
            Chúng mình muốn mang đến một góc nhỏ ấm áp để bạn thưởng thức
            chiếc bánh yêu thích và chia sẻ niềm vui cùng người thân.
        </p>

        <p>
            Lấy cảm hứng từ bánh ngọt Pháp, Maison Mocha chăm chút từ lớp cốt bánh
            đến phần kem và cách trang trí. Bạn có thể chọn một chiếc bánh cho
            ngày sinh nhật, hoặc đơn giản là cho một buổi chiều muốn ăn chút gì ngọt.
        </p>

        <a href="{{ route('about') }}" class="btn btn-primary">
            Khám phá Maison Mocha
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

        </div>
    </section>

    <!-- COLLECTION BANNER -->
    <section class="feature-banner">
        <div class="container feature-grid">
            <div>
                <p class="eyebrow">BỘ SƯU TẬP MÙA THU</p>
                <h2><b>Mùa Trung Thu – Trọn Vẹn Hương Vị Đoàn Viên</b></h2>
                <p>Trung Thu – mùa của trăng tròn, sum vầy và những khoảnh khắc ấm áp bên gia đình. Khám phá bộ sưu tập bánh Trung Thu đặc biệt với lớp vỏ mềm thơm, nhân bánh tinh tế và hương vị đậm đà, được chăm chút để trao gửi những lời chúc đoàn viên, yêu thương và hạnh phúc đến những người thân yêu.</p>
                <a href="{{ route("menu") }}" class="btn btn-dark">Thưởng thức ngay</a>
            </div>
            <div class="feature-image image-frame">
                <img src="{{ asset("assets/") }}/bttt02_3.png" alt="Tiệc trà chiều Hoàng Gia">
            </div>
        </div>
    </section>

    <!-- QUALITY COMMITMENTS -->
    <section class="quality section">
        <div class="container">
            <div class="title-line">
                <h2><b>Bảo chứng chất lượng vàng</b></h2>
                <span></span>
            </div>

            <div class="quality-list">
                <div class="quality-item">
                    <span>1</span>
                    <div>
                        <strong><b>Nguyên liệu tuyển chọn 100%</b></strong>
                        <p>Bơ Pháp cao cấp, socola Bỉ và trái cây tươi được nhập khẩu chính ngạch mỗi ngày.</p>
                    </div>
                </div>
                <div class="quality-item">
                    <span>2</span>
                    <div>
                        <strong><b>Mẻ bánh tươi nướng mới mỗi sáng</b></strong>
                        <p>Không bánh cũ, không chất bảo quản, giữ trọn hương vị nguyên bản thơm ngon nhất.</p>
                    </div>
                </div>
                <div class="quality-item">
                    <span>3</span>
                    <div>
                        <strong><b>Thợ làm bánh lành nghề &amp; Tâm huyết</b></strong>
                        <p>Đội ngũ nghệ nhân bánh được đào tạo bài bản, nâng niu từng chi tiết nhỏ nhất.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="why-us section">
        <div class="container">
            <div class="section-heading">
                <h2>Vì sao chọn Maison Mocha?</h2>
                <p><i>Quy trình làm bánh bằng cả trái tim, chú trọng nhất trải nghiệm của bạn.</i></p>
            </div>

            <div class="why-grid">
                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-hand-sparkles"></i></span>
                    <h3>Nghệ thuật thủ công</h3>
                    <p>Mỗi chiếc bánh là một tác phẩm được nhào nặn tỉ mỉ, đong đầy tâm huyết.</p>
                </div>

                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-leaf"></i></span>
                    <h3>Nguyên vị tự nhiên</h3>
                    <p>Độ ngọt thanh nhẹ, không ngấy, bảo vệ sức khỏe và hương vị tự nhiên.</p>
                </div>

                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-truck-fast"></i></span>
                    <h3>Giao hàng an toàn</h3>
                    <p>Đội ngũ giao hàng chuyên nghiệp, bảo quản lạnh giữ nguyên dáng bánh.</p>
                </div>

                <div class="why-card">
                    <span class="why-icon"><i class="fa-solid fa-gift"></i></span>
                    <h3>Hộp quà sang trọng</h3>
                    <p>Bao bì tinh tế, lãng mạn thích hợp làm quà tặng cho những người thân yêu.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter">
        <div class="container">
            <h2><b>Nhận tin ngọt ngào</b></h2>
            <p><i>Đăng ký email để nhận thông báo sớm nhất về các đợt bánh giới hạn và ưu đãi đặc biệt!</i></p>
            <form id="newsletterForm">
                <input type="email" placeholder="Nhập email của bạn tại đây..." required>
                <button type="submit" class="btn btn-primary"><b>Đăng ký nhận tin</b></button>
            </form>
        </div>
    </section>
</main>


@endsection

@section('scripts')
    <script src="{{ asset('js/home.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mainImage = document.getElementById('heroMainImage');
            const buttons = [...document.querySelectorAll('[data-hero-button]')];
            const descriptions = document.querySelectorAll('[data-hero-text]');

            if (!mainImage || buttons.length === 0) return;

            let activeIndex = Math.max(0, buttons.findIndex(
                button => button.classList.contains('active')
            ));
            let startX = null;

            function showCake(index) {
                activeIndex = (index + buttons.length) % buttons.length;

                const selectedButton = buttons[activeIndex];
                const selectedImage = selectedButton.querySelector('img');

                mainImage.src = selectedImage.src;
                mainImage.alt = selectedImage.alt;

                descriptions.forEach(description => {
                    description.hidden =
                        description.dataset.heroText !== selectedButton.dataset.heroButton;
                });

                buttons.forEach(button => {
                    const selected = button === selectedButton;
                    button.classList.toggle('active', selected);
                    button.setAttribute('aria-pressed', String(selected));
                });

                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    mainImage.getAnimations().forEach(animation => animation.cancel());
                    mainImage.animate(
                        [
                            { opacity: 0.55, transform: 'translateY(5px)' },
                            { opacity: 1, transform: 'translateY(0)' }
                        ],
                        { duration: 200, easing: 'ease-out' }
                    );
                }
            }

            buttons.forEach((button, index) => {
                button.setAttribute('aria-pressed', String(index === activeIndex));

                button.addEventListener('click', () => showCake(index));

                button.addEventListener('pointerenter', event => {
                    if (event.pointerType === 'mouse' && index !== activeIndex) {
                        showCake(index);
                    }
                });
            });

            mainImage.draggable = false;

            mainImage.addEventListener('pointerdown', event => {
                if (!event.isPrimary || event.button !== 0) return;
                startX = event.clientX;
                mainImage.setPointerCapture(event.pointerId);
            });

            mainImage.addEventListener('pointerup', event => {
                if (!event.isPrimary || startX === null) return;

                const distance = event.clientX - startX;
                startX = null;

                if (Math.abs(distance) >= 45) {
                    showCake(activeIndex + (distance < 0 ? 1 : -1));
                }
            });

            mainImage.addEventListener('pointercancel', () => {
                startX = null;
            });
        });
    </script>
@endsection
