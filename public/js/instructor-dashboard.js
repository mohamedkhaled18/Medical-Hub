/**
 * Instructor Dashboard Navigation and Modal Handlers
 */

document.addEventListener('DOMContentLoaded', function() {
    // Mobile hamburger menu toggle
    const hamburger = document.getElementById('hamburger');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    if (hamburger && sidebar) {
        hamburger.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    // Toggle custom price field in add course modal
    const priceType = document.getElementById('nc_price_type');
    if (priceType) {
        priceType.addEventListener('change', function() {
            const priceWrap = document.getElementById('nc_price_wrap');
            if (this.value === 'paid') {
                priceWrap.style.display = 'block';
            } else {
                priceWrap.style.display = 'none';
            }
        });
    }
});

// Navigation function called by onclick in HTML
window.navigate = function(sectionId) {
    const sections = document.querySelectorAll('.page-section');
    sections.forEach(sec => sec.classList.remove('active'));

    const targetSec = document.getElementById('sec-' + sectionId);
    if (targetSec) {
        targetSec.classList.add('active');
    }

    // Toggle active class on sidebar links
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    sidebarLinks.forEach(link => link.classList.remove('active'));

    const clickedLink = Array.from(sidebarLinks).find(link => {
        const onClickAttr = link.getAttribute('onclick');
        return onClickAttr && onClickAttr.includes(`navigate('${sectionId}')`);
    });
    if (clickedLink) {
        clickedLink.classList.add('active');
    }

    // Close mobile sidebar on navigate
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('active');
};

window.closeSidebar = function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('active');
};

// Add Course Modal handlers
window.openAddCourse = function() {
    const modal = document.getElementById('addCourseModal');
    if (modal) {
        modal.style.display = 'flex';
    }
};

window.closeAddCourse = function() {
    const modal = document.getElementById('addCourseModal');
    if (modal) {
        modal.style.display = 'none';
    }
};

window.togglePriceField = function() {
    const priceType = document.getElementById('nc_price_type').value;
    const priceWrap = document.getElementById('nc_price_wrap');
    if (priceWrap) {
        priceWrap.style.display = priceType === 'paid' ? 'block' : 'none';
    }
};

window.submitAddCourse = function() {
    const name = document.getElementById('nc_name').value.trim();
    const spec = document.getElementById('nc_spec').value;
    const level = document.getElementById('nc_level').value;
    const priceType = document.getElementById('nc_price_type').value;
    const priceVal = document.getElementById('nc_price').value;
    const desc = document.getElementById('nc_desc').value.trim();
    const status = document.getElementById('nc_status').value;
    const errorDiv = document.getElementById('nc_error');

    if (errorDiv) {
        errorDiv.style.display = 'none';
        errorDiv.textContent = '';
    }

    if (!name) {
        if (errorDiv) {
            errorDiv.textContent = 'يرجى كتابة اسم الكورس.';
            errorDiv.style.display = 'block';
        }
        return;
    }

    alert('سيتم إتاحة ميزة إنشاء الكورسات بالكامل قريباً. تم استلام تفاصيل الكورس بنجاح.');
    window.closeAddCourse();
};
