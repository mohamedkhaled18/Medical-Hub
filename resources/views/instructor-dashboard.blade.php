<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ميديكل هاب | داشبورد المدرب</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="{{ asset('css/instructor-dashboard.css') }}" />
</head>
<body>
<!-- NAVBAR -->
<nav id="navbar">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="nav-logo">
      <div class="nav-logo-icon">
        <svg viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 14H8v-2h4v2zm3-4H8v-2h7v2zm0-4H8V7h7v2z"/></svg>
      </div>
      <span class="nav-logo-text">ميديكل<span>هاب</span></span>
    </a>
    <div class="nav-right">
      <div style="position:relative" id="notifWrapper">
        <button class="nav-notif" id="notifBtn" aria-label="الإشعارات">
          <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <span class="nav-notif-badge" id="notifBadge"></span>
        </button>
        <div class="notif-dropdown" id="notifDropdown">
          <div class="notif-header">
            <span class="notif-header-title">الإشعارات</span>
            <button class="notif-mark-all" id="markAllBtn">تحديد الكل كمقروء</button>
          </div>
          <div class="notif-list" id="notifList"></div>
          <div class="notif-footer">
            <button class="notif-footer-btn" onclick="navigate('notifications');document.getElementById('notifDropdown').classList.remove('open')">عرض كل الإشعارات</button>
          </div>
        </div>
      </div>
      <div class="nav-user" onclick="navigate('profile')">
        <div class="nav-avatar">د.{{ mb_substr(auth()->user()->first_name, 0, 1) }}</div>
        <div>
          <div class="nav-user-name">د. {{ auth()->user()->name }}</div>
          <div class="nav-user-role">مدرب</div>
        </div>
      </div>
      <button class="nav-hamburger" id="hamburger" aria-label="القائمة" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>

<div class="mobile-overlay" id="overlay" onclick="closeSidebar()"></div>

<div class="dash-layout">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-inner">
      <span class="sidebar-section-title">الرئيسية</span>
      <div class="sidebar-link active" onclick="navigate('home')">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        لوحة التحكم
      </div>
      <div class="sidebar-link" onclick="navigate('mycourses')">
        <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        كورساتي
        <span class="badge" id="sidebarCoursesBadge">0</span>
      </div>
      <div class="sidebar-link" onclick="navigate('students')">
        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        طلابي
        <span class="badge" id="sidebarStudentsBadge">0</span>
      </div>
      <div class="sidebar-link" onclick="navigate('reviews')">
        <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        التقييمات
        <span class="badge" id="sidebarReviewsBadge">0</span>
      </div>
      <div class="sidebar-link" onclick="navigate('earnings')">
  <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
  الأرباح والسحب
</div>
      <div class="sidebar-link" onclick="navigate('notifications')">
        <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        الإشعارات
        <span class="badge" id="sidebarNotifBadge">0</span>
      </div>
      <span class="sidebar-section-title">الحساب</span>
      <div class="sidebar-link" onclick="navigate('profile')">
        <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        الملف الشخصي
      </div>
      <div class="sidebar-link" onclick="navigate('settings')">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        الإعدادات
      </div>
      <button class="sidebar-logout" onclick="window.location.href='{{ route('logout') }}'">
        <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        تسجيل الخروج
      </button>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="dash-main">

    <!-- HOME -->
    <section class="page-section active" id="sec-home">
      <div class="welcome-bar">
        <div class="welcome-badge"><span class="welcome-badge-dot"></span>لوحة تحكم المدرب</div>
        <h2>أهلاً، د. {{ auth()->user()->first_name }}! 👋</h2>
        <p>تابع أداء كورساتك وتقدم طلابك من هنا</p>
      </div>

      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon stat-icon-blue">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play-icon lucide-play"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/></svg>           </div>
          <div>
            <div class="stat-label">كورسات منشورة</div>
            <div class="stat-value" id="statCourses">0</div>
            <div class="stat-sub" id="statCoursesSub">٠ مسودة</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon stat-icon-green">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div>
            <div class="stat-label">إجمالي الطلاب</div>
            <div class="stat-value" id="statStudents">0</div>
            <div class="stat-sub">عبر كل الكورسات</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon stat-icon-orange">
            <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </div>
          <div>
            <div class="stat-label">متوسط التقييم</div>
            <div class="stat-value" id="statRating">0</div>
            <div class="stat-sub" id="statRatingSub">٠ تقييم</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon stat-icon-teal">
           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-dollar-sign-icon lucide-circle-dollar-sign"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>          </div>
          <div>
            <div class="stat-label">الأرباح الكلية</div>
            <div class="stat-value" id="statRevenue">0</div>
            <div class="stat-sub">جنيه مصري</div>
          </div>
        </div>
      </div>

      <div class="sec-head">
        <span class="sec-title">كورساتي الأخيرة</span>
        <span class="sec-link" onclick="navigate('mycourses')">عرض الكل ←</span>
      </div>
      <div class="courses-row" id="homeCoursesRow"></div>

      <div class="sec-head">
        <span class="sec-title">آخر النشاطات</span>
      </div>
      <div class="activity-list" id="activityList"></div>
    </section>

    <!-- MY COURSES -->
    <section class="page-section" id="sec-mycourses">
      <div class="sec-head" style="margin-bottom:18px">
        <span class="sec-title" style="font-size:1.4rem">كورساتي</span>
        <button class="btn btn-primary btn-sm" onclick="openAddCourse()">+ إضافة كورس جديد</button>
      </div>
      <div class="mc-tabs" id="mcTabs">
        <div class="mc-tab active" data-filter="all">الكل</div>
        <div class="mc-tab" data-filter="published">منشورة</div>
        <div class="mc-tab" data-filter="draft">مسودات</div>
      </div>
      <div class="courses-row" id="myCoursesGrid"></div>
    </section>

    <!-- STUDENTS -->
    <section class="page-section" id="sec-students">
      <div class="sec-head" style="margin-bottom:18px">
        <span class="sec-title" style="font-size:1.4rem">طلابي</span>
      </div>
      <div class="mc-tabs" id="studentsTabs">
        <div class="mc-tab active" data-course="all">كل الكورسات</div>
      </div>
      <div class="students-table-wrap">
        <table class="students-table">
          <thead>
            <tr>
              <th>الطالب</th>
              <th>الكورس</th>
              <th>التقدم</th>
              <th>الحالة</th>
              <th>تاريخ التسجيل</th>
            </tr>
          </thead>
          <tbody id="studentsTableBody"></tbody>
        </table>
      </div>
    </section>

    <!-- REVIEWS -->
    <section class="page-section" id="sec-reviews">
      <div class="sec-head" style="margin-bottom:24px">
        <span class="sec-title" style="font-size:1.4rem">التقييمات</span>
      </div>
      <div class="reviews-list" id="reviewsList"></div>
    </section>

    <!-- NOTIFICATIONS -->
    <section class="page-section" id="sec-notifications">
      <div class="sec-head" style="margin-bottom:24px">
        <span class="sec-title" style="font-size:1.4rem">الإشعارات</span>
        <button class="btn btn-outline" style="font-size:0.8rem;padding:7px 16px" onclick="markAllNotifs()">تحديد الكل كمقروء</button>
      </div>
      <div id="notifPageList" style="display:flex;flex-direction:column;gap:10px"></div>
    </section>
<!-- EARNINGS -->
<section class="page-section" id="sec-earnings">
  <div class="sec-head" style="margin-bottom:24px">
    <span class="sec-title" style="font-size:1.4rem">الأرباح والسحب</span>
  </div>

  <!-- ملخص سريع -->
  <div class="stats-grid" style="margin-bottom:28px">
    <div class="stat-card">
      <div class="stat-icon stat-icon-teal">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-dollar-sign-icon lucide-circle-dollar-sign"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>      </div>
      <div>
        <div class="stat-label">إجمالي الأرباح</div>
        <div class="stat-value" id="earnTotal">0</div>
        <div class="stat-sub">جنيه مصري</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon stat-icon-green">
        <svg viewBox="0 0 24 24"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><path d="M12 22V7m0 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/></svg>
      </div>
      <div>
        <div class="stat-label">متاح للسحب</div>
        <div class="stat-value" id="earnAvail">0</div>
        <div class="stat-sub">جنيه مصري</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon stat-icon-orange">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
      <div>
        <div class="stat-label">قيد المعالجة</div>
        <div class="stat-value" id="earnPending">0</div>
        <div class="stat-sub">جنيه مصري</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon stat-icon-blue">
        <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      </div>
      <div>
        <div class="stat-label">أرباح هذا الشهر</div>
        <div class="stat-value" id="earnMonth">0</div>
        <div class="stat-sub">جنيه مصري</div>
      </div>
    </div>
  </div>

  <!-- تفاصيل لكل كورس -->
  <div class="sec-head"><span class="sec-title">تفاصيل الأرباح لكل كورس</span></div>
  <div class="students-table-wrap" style="margin-bottom:28px">
    <table class="students-table">
      <thead>
        <tr>
          <th>الكورس</th>
          <th>عدد الطلاب</th>
          <th>سعر الاشتراك</th>
          <th>إجمالي الأرباح</th>
          <th>نسبة المنصة</th>
          <th>صافي الربح</th>
        </tr>
      </thead>
      <tbody id="earningsTableBody"></tbody>
    </table>
  </div>

  <!-- فورم السحب -->
  <div class="profile-card">
    <div class="sec-title" style="margin-bottom:18px">طلب سحب الأرباح</div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">المبلغ المراد سحبه (جنيه)</label>
        <input class="form-input" type="number" id="withdrawAmount" placeholder="أدخل المبلغ" min="100"/>
      </div>
      <div class="form-group">
        <label class="form-label">طريقة السحب</label>
        <select class="form-input" id="withdrawMethod" onchange="toggleWithdrawFields()">
          <option value="">-- اختر طريقة السحب --</option>
          <option value="bank">تحويل بنكي</option>
          <option value="vodafone">فودافون كاش</option>
          <option value="instapay">إنستاباي</option>
          <option value="fawry">فوري</option>
        </select>
      </div>

      <!-- حقول التحويل البنكي -->
      <div id="bankFields" style="display:none;grid-column:1/-1">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">اسم البنك</label>
            <input class="form-input" type="text" placeholder="مثال: البنك الأهلي"/>
          </div>
          <div class="form-group">
            <label class="form-label">رقم الحساب / IBAN</label>
            <input class="form-input" type="text" placeholder="EG00 0000 0000 0000"/>
          </div>
          <div class="form-group full">
            <label class="form-label">اسم صاحب الحساب</label>
            <input class="form-input" type="text" placeholder="كما هو مسجل في البنك"/>
          </div>
        </div>
      </div>

      <!-- حقول فودافون / إنستاباي / فوري -->
      <div id="mobileFields" style="display:none;grid-column:1/-1">
        <div class="form-group">
          <label class="form-label" id="mobileFieldLabel">رقم الموبايل</label>
          <input class="form-input" type="tel" id="mobileNumber" placeholder="01X XXXX XXXX"/>
        </div>
      </div>
    </div>

    <div style="margin-top:20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap">
      <button class="btn btn-primary" onclick="submitWithdraw()">تقديم طلب السحب</button>
      <span style="font-size:0.8rem;color:var(--color-text-muted)">⏱ تتم المعالجة خلال ٢-٣ أيام عمل</span>
    </div>
    <div id="withdrawMsg" style="display:none;margin-top:14px;padding:12px 16px;border-radius:var(--radius-md);font-family:var(--font-display);font-size:0.88rem;font-weight:700"></div>
  </div>

  <!-- سجل طلبات السحب -->
  <div class="profile-card" style="margin-top:18px">
    <div class="sec-title" style="margin-bottom:16px">سجل طلبات السحب</div>
    <div class="students-table-wrap" style="margin-bottom:0;border:none">
      <table class="students-table">
        <thead>
          <tr>
            <th>التاريخ</th>
            <th>المبلغ</th>
            <th>الطريقة</th>
            <th>الحالة</th>
          </tr>
        </thead>
        <tbody id="withdrawHistoryBody">
          <tr>
            <td>١٥ مايو ٢٠٢٦</td>
            <td>٥,٠٠٠ جنيه</td>
            <td>فودافون كاش</td>
            <td><span class="pill pill-green">مكتمل</span></td>
          </tr>
          <tr>
            <td>١ أبريل ٢٠٢٦</td>
            <td>٨,٠٠٠ جنيه</td>
            <td>تحويل بنكي</td>
            <td><span class="pill pill-green">مكتمل</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
    <!-- PROFILE -->
    <section class="page-section" id="sec-profile">
      <div class="sec-head" style="margin-bottom:24px">
        <span class="sec-title" style="font-size:1.4rem">الملف الشخصي</span>
      </div>
      <div class="profile-card">
        <div class="profile-header">
          <div class="profile-avatar-big">د.{{ mb_substr(auth()->user()->first_name, 0, 1) }}</div>
          <div class="profile-info">
            <h2>د. {{ auth()->user()->name }}</h2>
            <p>{{ auth()->user()->email }}</p>
            <div class="profile-spec-pill">
              <svg viewBox="0 0 24 24" style="width:13px;height:13px;fill:var(--color-primary)"><path d="M12 2a5 5 0 1 1 0 10A5 5 0 0 1 12 2zm0 12c5.33 0 8 2.67 8 4v2H4v-2c0-1.33 2.67-4 8-4z"/></svg>
              مدرب · {{ auth()->user()->tutor ? auth()->user()->tutor->medical_specialization : 'تخصص غير محدد' }}
            </div>
          </div>
        </div>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">الاسم الأول</label>
            <input class="form-input" value="{{ auth()->user()->first_name }}" type="text"/>
          </div>
          <div class="form-group">
            <label class="form-label">الاسم الثاني</label>
            <input class="form-input" value="{{ auth()->user()->second_name }}" type="text"/>
          </div>
          <div class="form-group">
            <label class="form-label">الاسم الثالث</label>
            <input class="form-input" value="{{ auth()->user()->last_name }}" type="text"/>
          </div>
          <div class="form-group">
            <label class="form-label">رقم الهاتف</label>
            <input class="form-input" value="{{ auth()->user()->phone_number }}" type="tel"/>
          </div>
          <div class="form-group">
            <label class="form-label">التخصص</label>
            <input class="form-input" value="{{ auth()->user()->tutor ? auth()->user()->tutor->medical_specialization : '' }}" type="text"/>
          </div>
          <div class="form-group full">
            <label class="form-label">البريد الإلكتروني</label>
            <input class="form-input" value="{{ auth()->user()->email }}" type="email" readonly/>
          </div>
          <div class="form-group full">
            <label class="form-label">نبذة تعريفية</label>
            <textarea class="form-textarea">{{ auth()->user()->tutor ? auth()->user()->tutor->personal_brief : '' }}</textarea>
          </div>
        </div>
        <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap">
          <button class="btn btn-primary">حفظ التغييرات</button>
          <button class="btn btn-outline">إلغاء</button>
        </div>
      </div>
    </section>

    <!-- SETTINGS -->
    <section class="page-section" id="sec-settings">
      <div class="sec-head" style="margin-bottom:24px">
        <span class="sec-title" style="font-size:1.4rem">الإعدادات</span>
      </div>
      <div class="profile-card">
        <div class="sec-title" style="margin-bottom:18px">تغيير كلمة المرور</div>
        <div class="form-grid">
          <div class="form-group full">
            <label class="form-label">كلمة المرور الحالية</label>
            <input class="form-input" type="password" placeholder="••••••••••"/>
          </div>
          <div class="form-group">
            <label class="form-label">كلمة المرور الجديدة</label>
            <input class="form-input" type="password" placeholder="••••••••••"/>
          </div>
          <div class="form-group">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input class="form-input" type="password" placeholder="••••••••••"/>
          </div>
        </div>
        <div style="margin-top:20px">
          <button class="btn btn-primary">تحديث كلمة المرور</button>
        </div>
      </div>
      <div class="profile-card" style="margin-top:18px">
        <div class="sec-title" style="margin-bottom:18px">إعدادات الإشعارات</div>
        <div style="display:flex;flex-direction:column;gap:14px">
          <label style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
            <span style="font-size:0.9rem;color:var(--color-text)">إشعارات تسجيل طالب جديد</span>
            <input type="checkbox" checked style="width:18px;height:18px;cursor:pointer;accent-color:var(--color-primary)"/>
          </label>
          <label style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
            <span style="font-size:0.9rem;color:var(--color-text)">إشعارات التقييمات الجديدة</span>
            <input type="checkbox" checked style="width:18px;height:18px;cursor:pointer;accent-color:var(--color-primary)"/>
          </label>
          <label style="display:flex;align-items:center;justify-content:space-between;cursor:pointer">
            <span style="font-size:0.9rem;color:var(--color-text)">تقارير الأرباح الأسبوعية</span>
            <input type="checkbox" checked style="width:18px;height:18px;cursor:pointer;accent-color:var(--color-primary)"/>
          </label>
        </div>
      </div>
    </section>

  </main>
</div>

<script src="{{ asset('js/instructor-dashboard.js') }}"></script>
<!-- ADD COURSE MODAL -->
<div id="addCourseModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:3000;align-items:center;justify-content:center;padding:20px">
  <div style="background:white;border-radius:var(--radius-xl);width:100%;max-width:560px;max-height:90vh;overflow-y:auto;padding:36px;position:relative">
    <button onclick="closeAddCourse()" style="position:absolute;top:16px;left:16px;background:var(--color-bg);border:none;width:34px;height:34px;border-radius:50%;cursor:pointer;font-size:1.2rem;display:flex;align-items:center;justify-content:center;color:var(--color-text-muted)">✕</button>
    <div style="font-family:var(--font-display);font-size:1.2rem;font-weight:900;color:var(--color-text);margin-bottom:24px">➕ إضافة كورس جديد</div>
    <div class="form-grid">
      <div class="form-group full">
        <label class="form-label">اسم الكورس *</label>
        <input class="form-input" id="nc_name" type="text" placeholder="مثال: التشريح البشري المتقدم"/>
      </div>
      <div class="form-group">
        <label class="form-label">التخصص *</label>
        <select class="form-input" id="nc_spec">
          <option value="طب بشري">طب بشري</option>
          <option value="صيدلة">صيدلة</option>
          <option value="تمريض">تمريض</option>
          <option value="أسنان">أسنان</option>
          <option value="علاج طبيعي">علاج طبيعي</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">المستوى *</label>
        <select class="form-input" id="nc_level">
          <option value="مبتدئ">مبتدئ</option>
          <option value="متوسط">متوسط</option>
          <option value="متقدم">متقدم</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">عدد الدروس *</label>
        <input class="form-input" id="nc_lessons" type="number" min="1" placeholder="مثال: 12"/>
      </div>
<div class="form-group">
  <label class="form-label">سعر الكورس</label>
  <select class="form-input" id="nc_price_type" onchange="togglePriceField()">
    <option value="free">مجاني</option>
    <option value="paid">مدفوع</option>
  </select>
</div>
<div class="form-group" id="nc_price_wrap" style="display:none">
  <label class="form-label">السعر (جنيه مصري)</label>
  <input class="form-input" id="nc_price" type="number" min="1" placeholder="مثال: 299"/>
</div>
      <div class="form-group">
        <label class="form-label">حالة النشر</label>
        <select class="form-input" id="nc_status">
          <option value="draft">مسودة</option>
          <option value="published">منشور</option>
        </select>
      </div>
      <div class="form-group full">
        <label class="form-label">وصف مختصر</label>
        <textarea class="form-textarea" id="nc_desc" placeholder="اكتب وصفاً مختصراً للكورس..."></textarea>
      </div>
    </div>
    <div id="nc_error" style="display:none;margin-top:14px;padding:10px 14px;background:#FDE8E8;color:#C0392B;border-radius:var(--radius-md);font-family:var(--font-display);font-size:0.85rem;font-weight:700"></div>
    <div style="margin-top:20px;display:flex;gap:12px">
      <button class="btn btn-primary" onclick="submitAddCourse()">إضافة الكورس</button>
      <button class="btn btn-outline" onclick="closeAddCourse()">إلغاء</button>
    </div>
  </div>
</div>
</body>
</html>