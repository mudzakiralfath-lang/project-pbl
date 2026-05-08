/* =====================================================
   APP.JS - E-AKREDITASI PROGRAM STUDI
   ===================================================== */

document.addEventListener('DOMContentLoaded', () => {
    console.log("Dashboard siap digunakan!");

    /* =====================================
       1. LOAD KONTEN DINAMIS (SIDEBAR / CARD)
       ===================================== */
    const featureButtons = document.querySelectorAll('.btn[data-feature], .btn-load');

    featureButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();

            const feature = button.dataset.feature;
            const contentDiv = document.getElementById('dynamic-content');

            if (!feature || !contentDiv) return;

            fetch(`pages/${feature}.php`)
                .then(res => res.text())
                .then(html => {
                    contentDiv.innerHTML = html;
                    contentDiv.scrollIntoView({ behavior: 'smooth' });
                })
                .catch(err => {
                    contentDiv.innerHTML = "<p>Gagal memuat konten.</p>";
                    console.error(err);
                });

            // Active menu sidebar
            document.querySelectorAll('.sidebar-nav ul li')
                .forEach(li => li.classList.remove('active'));

            button.closest('li')?.classList.add('active');
        });
    });

    /* =========================
       2. HOVER EFEK SIDEBAR
       ========================= */
    const navItems = document.querySelectorAll('.sidebar-nav ul li');

    navItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            if (!item.classList.contains('active')) {
                item.style.backgroundColor = '#3e4054';
            }
        });

        item.addEventListener('mouseleave', () => {
            if (!item.classList.contains('active')) {
                item.style.backgroundColor = 'transparent';
            }
        });
    });
});

/* =====================================
   3. TAB BORANG (9 POIN AKREDITASI)
   ===================================== */
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('tab')) {

        // Reset semua tab
        document.querySelectorAll('.tab')
            .forEach(tab => tab.classList.remove('active'));

        document.querySelectorAll('.tab-content')
            .forEach(content => content.classList.remove('active'));

        // Aktifkan tab terpilih
        e.target.classList.add('active');

        document
            .getElementById(e.target.dataset.tab)
            ?.classList.add('active');
    }
});
