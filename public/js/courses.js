// courses.js - Complete file with rating and sorting

import { saveCourses } from './api.js';

document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const coursesGrid = document.getElementById('coursesGrid');
    const courseCountLabel = document.getElementById('courseCountLabel');
    const savedCountSpan = document.getElementById('savedCount');
    let searchTimeout;


    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                filterForm.submit();
            }
        });
    }

    // ============================================
    // 2. SORTING
    // ============================================
    document.getElementById('sortSelect')?.addEventListener('change', function() {
        filterForm.submit();
    });

    // ============================================
    // 3. RESET FILTERS
    // ============================================
    document.getElementById('resetFilters')?.addEventListener('click', function(e) {
        e.preventDefault();
        // Clear search
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.value = '';
        
        // Reset all radio buttons to 'all' or default
        filterForm.querySelectorAll('input[type="radio"]').forEach(radio => {
            if (radio.value === 'all' || radio.value === 'الكل' || radio.value === 'جميع المستويات') {
                radio.checked = true;
            }
        });
        
        // Reset sort select
        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) sortSelect.value = 'default';
        
        // Submit the form
        filterForm.submit();
    });

    // ============================================
    // 4. SAVE COURSE (Heart Icon)
    // ============================================
    document.querySelectorAll('.save-btn').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            const courseId = this.dataset.courseId;
            const heartBtn = this;

            try {
                const res = await saveCourses(courseId);
                if (res.success) {
                    if (res.saved) {
                        heartBtn.classList.add('saved');
                    } else {
                        heartBtn.classList.remove('saved');
                    }
                    // Update saved count if needed
                    updateSavedCount();
                } else if (res.message === 'unauthenticated') {
                    alert('يرجى تسجيل الدخول أولاً كطالب لحفظ الكورسات.');
                    window.location.href = '/login';
                } else {
                    alert(res.message || 'حدث خطأ أثناء حفظ الكورس.');
                }
            } catch (err) {
                console.error('Save error:', err);
                alert('حدث خطأ أثناء حفظ الكورس. يرجى المحاولة مرة أخرى.');
            }
        });
    });

    // ============================================
    // 5. UPDATE SAVED COUNT
    // ============================================
    function updateSavedCount() {
        if (savedCountSpan) {
            const savedBtns = document.querySelectorAll('.save-btn.saved');
            savedCountSpan.textContent = savedBtns.length;
        }
    }

    // Initial saved count
    updateSavedCount();

    // ============================================
    // 6. SCROLL TO TOP BUTTON
    // ============================================
    const scrollBtn = document.getElementById('scroll-top');
    if (scrollBtn) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                scrollBtn.style.display = 'flex';
            } else {
                scrollBtn.style.display = 'none';
            }
        });

        scrollBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ============================================
    // 7. TABS (All / Saved)
    // ============================================
    const tabAll = document.getElementById('tabAll');
    const tabSaved = document.getElementById('tabSaved');

    function filterCoursesByTab(tab) {
        const courseCards = document.querySelectorAll('.course-card');
        let visibleCount = 0;

        courseCards.forEach(card => {
            if (tab === 'all') {
                card.style.display = 'block';
                visibleCount++;
            } else if (tab === 'saved') {
                const saveBtn = card.querySelector('.save-btn');
                if (saveBtn && saveBtn.classList.contains('saved')) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            }
        });

        // Update count
        if (courseCountLabel) {
            courseCountLabel.textContent = visibleCount;
        }

        // Show/hide empty state
        const emptyState = document.getElementById('emptyState');
        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.style.display = 'block';
                const emptyTitle = emptyState.querySelector('.empty-title');
                const emptyDesc = emptyState.querySelector('.empty-desc');
                if (tab === 'saved') {
                    emptyTitle.textContent = 'لا توجد كورسات محفوظة';
                    emptyDesc.textContent = 'لم تقم بحفظ أي كورسات بعد. ابدأ بحفظ الكورسات التي تهمك!';
                } else {
                    emptyTitle.textContent = 'لا توجد كورسات';
                    emptyDesc.textContent = 'لم يتم العثور على كورسات تطابق الفلاتر المحددة.';
                }
            } else {
                emptyState.style.display = 'none';
            }
        }
    }

    if (tabAll) {
        tabAll.addEventListener('click', function() {
            tabAll.classList.add('active');
            tabSaved.classList.remove('active');
            filterCoursesByTab('all');
        });
    }

    if (tabSaved) {
        tabSaved.addEventListener('click', function() {
            tabSaved.classList.add('active');
            tabAll.classList.remove('active');
            filterCoursesByTab('saved');
        });
    }

    // ============================================
    // 8. RATING DISPLAY UPDATE
    // ============================================
    function updateRatingDisplay() {
        const courseCards = document.querySelectorAll('.course-card');
        courseCards.forEach(card => {
            const ratingContainer = card.querySelector('.course-rating');
            if (ratingContainer) {
                const rating = parseFloat(ratingContainer.dataset.rating) || 0;
                const ratingCount = parseInt(ratingContainer.dataset.count) || 0;
                
                // Generate stars
                const fullStars = Math.floor(rating);
                const halfStar = rating - fullStars >= 0.5;
                const emptyStars = 5 - fullStars - (halfStar ? 1 : 0);
                
                let starsHtml = '';
                // Full stars
                for (let i = 0; i < fullStars; i++) {
                    starsHtml += `<span class="star filled">★</span>`;
                }
                // Half star
                if (halfStar) {
                    starsHtml += `<span class="star half">★</span>`;
                }
                // Empty stars
                for (let i = 0; i < emptyStars; i++) {
                    starsHtml += `<span class="star empty">★</span>`;
                }
                
                ratingContainer.innerHTML = `
                    <div class="stars">${starsHtml}</div>
                    <span class="rating-value">${rating.toFixed(1)}</span>
                    <span class="rating-count">(${ratingCount} تقييم)</span>
                `;
            }
        });
    }

    // Update rating display
    updateRatingDisplay();

    // ============================================
    // 9. VIEW TOGGLE (Grid / List)
    // ============================================
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');

    if (gridViewBtn && listViewBtn) {
        gridViewBtn.addEventListener('click', function() {
            coursesGrid.classList.remove('list-view');
            coursesGrid.classList.add('grid-view');
            gridViewBtn.classList.add('active');
            listViewBtn.classList.remove('active');
            localStorage.setItem('courseView', 'grid');
        });

        listViewBtn.addEventListener('click', function() {
            coursesGrid.classList.remove('grid-view');
            coursesGrid.classList.add('list-view');
            listViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
            localStorage.setItem('courseView', 'list');
        });

        // Restore view preference
        const savedView = localStorage.getItem('courseView');
        if (savedView === 'list') {
            listViewBtn.click();
        } else {
            gridViewBtn.click();
        }
    }

    // ============================================
    // 10. PRICE FORMATTING
    // ============================================
    function formatPrice(price) {
        if (price === 0) return 'مجاني';
        return price.toLocaleString('ar-EG', {
            style: 'currency',
            currency: 'EGP',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    }

    // Format all prices
    document.querySelectorAll('.course-price').forEach(el => {
        const price = parseFloat(el.dataset.price) || 0;
        el.textContent = formatPrice(price);
    });

    // ============================================
    // 11. SORTING FUNCTIONALITY (Client-side)
    // ============================================
    function sortCourses(sortBy) {
        const cards = Array.from(document.querySelectorAll('.course-card'));
        const grid = document.getElementById('coursesGrid');
        
        if (!grid || cards.length === 0) return;

        let sortedCards = [];

        switch(sortBy) {
            case 'rating':
                sortedCards = cards.sort((a, b) => {
                    const ratingA = parseFloat(a.querySelector('.course-rating')?.dataset?.rating || 0);
                    const ratingB = parseFloat(b.querySelector('.course-rating')?.dataset?.rating || 0);
                    return ratingB - ratingA;
                });
                break;
                
            case 'price-asc':
                sortedCards = cards.sort((a, b) => {
                    const priceA = parseFloat(a.querySelector('.course-price')?.dataset?.price || 0);
                    const priceB = parseFloat(b.querySelector('.course-price')?.dataset?.price || 0);
                    return priceA - priceB;
                });
                break;
                
            case 'price-desc':
                sortedCards = cards.sort((a, b) => {
                    const priceA = parseFloat(a.querySelector('.course-price')?.dataset?.price || 0);
                    const priceB = parseFloat(b.querySelector('.course-price')?.dataset?.price || 0);
                    return priceB - priceA;
                });
                break;
                
            case 'newest':
                sortedCards = cards.sort((a, b) => {
                    const dateA = new Date(a.dataset.createdAt || 0);
                    const dateB = new Date(b.dataset.createdAt || 0);
                    return dateB - dateA;
                });
                break;
                
            default: // default
                sortedCards = cards;
        }

        // Re-append sorted cards
        sortedCards.forEach(card => grid.appendChild(card));
    }

    // Add data attributes for sorting
    document.querySelectorAll('.course-card').forEach(card => {
        const ratingEl = card.querySelector('.course-rating');
        const priceEl = card.querySelector('.course-price');
        
        if (ratingEl) {
            card.dataset.rating = ratingEl.dataset.rating || 0;
        }
        if (priceEl) {
            card.dataset.price = priceEl.dataset.price || 0;
        }
        if (card.dataset.createdAt === undefined) {
            card.dataset.createdAt = card.querySelector('.course-date')?.dataset?.date || new Date().toISOString();
        }
    });

    // ============================================
    // 12. INFINITE SCROLL (Optional)
    // ============================================
    let loading = false;
    let page = 1;

    function loadMoreCourses() {
        if (loading) return;
        loading = true;
        
        // This would typically make an AJAX call to load more courses
        // Example implementation:
        /*
        fetch(`/courses?page=${page + 1}`)
            .then(response => response.json())
            .then(data => {
                if (data.courses.length > 0) {
                    // Append new courses
                    data.courses.forEach(course => {
                        // Create and append course card
                    });
                    page++;
                }
                loading = false;
            })
            .catch(() => loading = false);
        */
    }

    // Intersection Observer for infinite scroll
    const sentinel = document.createElement('div');
    sentinel.style.height = '1px';
    sentinel.style.visibility = 'hidden';
    document.querySelector('.courses-main')?.appendChild(sentinel);

    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            loadMoreCourses();
        }
    }, { rootMargin: '100px' });

    observer.observe(sentinel);

    // ============================================
    // 13. KEYBOARD SHORTCUTS
    // ============================================
    document.addEventListener('keydown', function(e) {
        // Ctrl+F or / to focus search
        if ((e.ctrlKey && e.key === 'f') || e.key === '/') {
            e.preventDefault();
            searchInput?.focus();
            searchInput?.select();
        }
        
        // Escape to clear search and reset
        if (e.key === 'Escape' && document.activeElement === searchInput) {
            searchInput.value = '';
            filterForm.submit();
        }
    });

    // ============================================
    // 14. TOOLTIP FOR SAVED COURSES
    // ============================================
    document.querySelectorAll('.save-btn').forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            const isSaved = this.classList.contains('saved');
            this.title = isSaved ? 'إزالة من المحفوظات' : 'حفظ الكورس';
        });
    });

    // ============================================
    // 15. AUTO-SUBMIT ON FILTER CHANGE
    // ============================================
    filterForm?.addEventListener('change', function(e) {
        // Don't auto-submit for sort (already handled separately)
        if (e.target.name === 'sort') return;
        // Auto-submit for radio buttons and selects
        if (e.target.type === 'radio' || e.target.tagName === 'SELECT') {
            this.submit();
        }
    });

    console.log('✅ Courses JS loaded successfully');
    console.log(`📊 Found ${document.querySelectorAll('.course-card').length} courses`);
});