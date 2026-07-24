/**
 * Student Dashboard Navigation and Handlers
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

    // Handle My Courses tabs (all, progress, completed)
    const mcTabs = document.querySelectorAll('#mcTabs .mc-tab');
    if (mcTabs) {
        mcTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                mcTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                // Add filter behavior here if you load courses dynamically
            });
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
