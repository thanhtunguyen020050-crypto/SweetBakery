import {
    renderSidebar,
    initSidebar
} from '../../components/sidebar.js';

export function mountShell({ active, title, subtitle }) {
    const role = document.body.dataset.accountRole;
    const roleLabel = role === 'QT' ? 'Admin'
        : role === 'MN' ? 'Nhân viên'
        : 'Tài khoản';
    const roleDescription = role === 'QT' ? 'Quản trị viên' : 'Tài khoản nội bộ';
    const avatarLetter = role === 'QT' ? 'A' : role === 'MN' ? 'N' : 'T';
    const pageTitle = active === 'dashboard' ? `Xin chào, ${roleLabel}` : title;
    const dateLabel = new Date().toLocaleDateString('vi-VN', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    document.body.innerHTML = `
        <div class="admin-layout">
            ${renderSidebar(active)}

            <main class="main">
                <header class="topbar">
                    <button
                        type="button"
                        class="profile account-menu-trigger"
                        id="adminProfileTrigger"
                        aria-label="Menu tài khoản ${roleLabel}"
                    >
                        <div class="avatar">${avatarLetter}</div>

                        <div class="profile-copy">
                            <strong>${roleLabel}</strong>
                            <div class="profile-role">${roleDescription}</div>
                        </div>

                        <svg
                            class="account-menu-chevron"
                            viewBox="0 0 16 16"
                            fill="none"
                            stroke="currentColor"
                            aria-hidden="true"
                        >
                            <path d="m4 6 4 4 4-4"/>
                        </svg>
                    </button>
                </header>

                <section class="content">
                    <div class="hero">
                        <div>
                            <h1>${pageTitle}</h1>
                            <p>${subtitle}</p>
                        </div>

                        <div class="hero-meta">${dateLabel}</div>
                    </div>

                    <div id="pageContent"></div>

                    <div class="footer-note">Maison Mocha Pâtisserie</div>
                </section>
            </main>
        </div>
    `;

    initSidebar();
    window.PatisserieAccountMenu?.(
        document.getElementById('adminProfileTrigger'),
        true
    );
}