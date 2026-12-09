const items = [
    ['dashboard', 'Tổng quan', '⌂'],
    ['product-recommendations', 'Gợi ý bổ sung bánh', '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16v14H4zM8 7V3h8v4M9 14h6M12 11v6"/></svg>'],
    ['products', 'Sản phẩm', '▥'],
    ['categories', 'Danh mục', '◇'],
    ['orders', 'Đơn hàng', '▤'],
    ['customers', 'Khách hàng', '♙'],
    ['employees', 'Nhân viên', '♜'],
    ['promotions', 'Khuyến mãi', '✦'],
    ['reviews', 'Bình luận', '✉'],
    ['favorites', 'Yêu thích', '♡'],
];

export function renderSidebar(active) {
    const base = '/admin';
    const role = document.body.dataset.accountRole;
    const visibleItems = items.filter(([key]) => key !== 'employees' || role === 'QT');
    return `
        <aside class="sidebar">

            <!-- LOGO -->
            <div class="sidebar-top">

                <a
                    class="brand"
                    href="${base}/dashboard"
                    title="Maison Mocha Pâtisserie"
                >
                    <img
                        src="/admin/assets/brand-logo.png"
                        alt="Maison Mocha Pâtisserie"
                        class="brand-logo"
                    >
                </a>

            </div>

            <!-- MENU -->
            <nav class="nav">

                ${visibleItems.map(([key, label, icon]) => `
                    <a
                        href="${base}/${key}"
                        class="nav-item ${active === key ? 'active' : ''}"
                        title="${label}"
                    >
                        <span class="nav-icon">
                            ${icon}
                        </span>

                        <span class="nav-label">
                            ${label}
                        </span>
                    </a>
                `).join('')}

            </nav>
        </aside>
    `;
}


export function initSidebar() {

    const layout =
        document.querySelector('.admin-layout');

    const button =
        document.getElementById('sidebarToggle');

    if (!layout || !button) {
        return;
    }

    /* Lấy trạng thái đã lưu */
    const collapsed =
        localStorage.getItem('adminSidebarCollapsed')
        === 'true';

    if (collapsed) {
        layout.classList.add('sidebar-collapsed');
        button.textContent = '›';
    }

    button.addEventListener('click', () => {

        layout.classList.toggle(
            'sidebar-collapsed'
        );

        const isCollapsed =
            layout.classList.contains(
                'sidebar-collapsed'
            );

        button.textContent =
            isCollapsed ? '›' : '‹';

        localStorage.setItem(
            'adminSidebarCollapsed',
            String(isCollapsed)
        );

    });
}
