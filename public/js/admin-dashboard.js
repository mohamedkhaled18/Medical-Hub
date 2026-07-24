/**
 * Admin Dashboard Navigation and Layout Handlers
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

// Toast notification display helper
window.showToast = function(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
};

// Confirmation dialog handles
window.closeConfirm = function() {
    const overlay = document.getElementById('confirmOverlay');
    if (overlay) overlay.style.display = 'none';
};
