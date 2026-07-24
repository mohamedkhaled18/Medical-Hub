@extends("layouts.app")

@section("title") course_detail @endsection

@section("content")

  <div class="course-hero" id="courseHero">
    <div class="container course-hero-inner">
      <div class="breadcrumb">
        <a href="{{ route('home') }}">الرئيسية</a>
        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        <a href="{{ route('courses.index') }}">الكورسات</a>
        <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        <span id="heroSpecialty">الكورس</span>
      </div>
      <div class="course-hero-layout">
        <div>
          <div class="course-specialty-pill" id="heroSpecialtyPill">{{$course -> specialization}}</div>
          <h1 class="course-hero-title" id="heroTitle">{{$course -> name}}</h1>
          <p class="course-hero-desc" id="heroDesc">
            {{$course -> description}}
          </p>
          <div class="course-hero-meta">
            <div class="hero-meta-item" id="heroRating">
              <span style="color:rgba(255,255,255,0.6);font-size:0.85rem;">لم يُقيَّم بعد</span>
            </div>
            <div class="hero-meta-item" id="heroLevel">
              <svg viewBox="0 0 24 24" style="stroke:rgba(255,255,255,0.7);fill:none;stroke-width:2"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
              <span id="heroLevelText">{{$course -> level}}</span>
            </div>
            <div class="hero-meta-item" id="heroLectures" style="display:none;">
              <svg viewBox="0 0 24 24" style="fill:rgba(255,255,255,0.7)"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <span id="heroLecturesText">—</span>
            </div>
          </div>
          <div id="heroInstructor" style="color:rgba(255,255,255,0.7);font-size:0.88rem;font-family:var(--font-display);display:flex;align-items:center;gap:7px;">
            <svg viewBox="0 0 24 24" style="width:15px;height:15px;fill:rgba(255,255,255,0.6);flex-shrink:0;"><path d="M12 2a5 5 0 1 1 0 10A5 5 0 0 1 12 2zm0 12c5.33 0 8 2.67 8 4v2H4v-2c0-1.33 2.67-4 8-4z"/></svg>
            <span id="heroInstructorText">{{$course -> tutor -> user -> name}}</span>
          </div>
        </div>
        <!-- Purchase card appears here on desktop -->
        <div id="purchaseCardHero"></div>
      </div>
    </div>
  </div>

  <!-- DETAIL PAGE -->
  <section class="detail-page">
    <div class="container">
      <div class="detail-layout">

        <!-- MAIN -->
        <div class="detail-main">

          <!-- Progress (enrolled only) -->
          <div id="progressBlock" style="display:none;">
            <div class="progress-overview">
              <div class="progress-overview-title">تقدمك في الكورس</div>
              <div class="progress-big">
                <div class="progress-big-label"><span>اكتملت</span><span id="progressPct">0%</span></div>
                <div class="progress-bar-big"><div class="progress-fill-big" id="progressFill" style="width:0%"></div></div>
              </div>
              <div class="progress-stats">
                <span class="prog-stat"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>المحاضرات المكتملة: <strong id="progLecturesDone">0</strong></span>
                <span class="prog-stat"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>الوقت المستغرق: <strong id="progTime">0 دقيقة</strong></span>
              </div>
            </div>
          </div>

          <!-- Tabs -->
          <div class="detail-tabs" role="tablist">
            <button class="detail-tab active" data-tab="overview" role="tab">نظرة عامة</button>
            <button class="detail-tab" data-tab="curriculum" role="tab">المنهج</button>
            <button class="detail-tab" data-tab="materials" role="tab" id="materialsTab">المواد التعليمية</button>
            <button class="detail-tab" data-tab="payment" role="tab" id="paymentTab">الاشتراك والدفع</button>
          </div>

          <!-- OVERVIEW -->
          <div class="tab-panel active" id="panel-overview">
            <div class="section-block">
              <div class="section-block-title">ما الذي ستتعلمه؟</div>
              <div class="learn-grid" id="learnGrid">
                <div class="learn-item"><div class="learn-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>سيتم إضافة تفاصيل المحتوى قريبًا</span></div>
              </div>
            </div>
            <div class="section-block">
              <div class="section-block-title">المتطلبات المسبقة</div>
              <div class="req-list" id="reqList">
                <div class="req-item">
                  <div class="req-dot"></div>
                  @if ($course->prerequisites)
                    <span>{{$course->prerequisites}}</span>
                  @else
                    <span>لا يوجد</span>
                  @endif
                  </div>
              </div>
            </div>
            <div class="section-block">
              <div class="section-block-title">لمن هذا الكورس؟</div>
              <p id="audienceText" style="font-size:0.9rem;color:var(--color-text-muted);line-height:1.8;">سيتم إضافة وصف الجمهور المستهدف قريبًا.</p>
            </div>
          </div>

          <!-- CURRICULUM -->
          <div class="tab-panel" id="panel-curriculum">
            <div class="curriculum-stats">
              <span class="curr-stat"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>الأقسام: <strong id="sectionsCount">—</strong></span>
              <span class="curr-stat"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>المحاضرات: <strong id="lecturesCount">—</strong></span>
            </div>
            <div id="curriculumList">
              <!-- Rendered by JS -->
            </div>
            <div id="curriculumLocked" class="locked-notice" style="display:none;">
              <div class="locked-notice-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
              <div class="locked-notice-title">سجّل في الكورس للوصول إلى جميع المحاضرات</div>
              <div class="locked-notice-desc">يمكنك مشاهدة المحاضرات المجانية أعلاه بدون اشتراك.</div>
              <a href="#" onclick="switchTab('payment')" class="btn btn-primary">اشترك الآن</a>
            </div>
          </div>

          <!-- MATERIALS -->
          <div class="tab-panel" id="panel-materials">
            <div id="materialsLocked" class="locked-notice">
              <div class="locked-notice-icon"><svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
              <div class="locked-notice-title">المواد التعليمية حصرية للمشتركين</div>
              <div class="locked-notice-desc">اشترك في الكورس للوصول إلى ملفات PDF والمواد التعليمية الإضافية.</div>
              <a href="#" onclick="switchTab('payment')" class="btn btn-primary">اشترك الآن</a>
            </div>
            <div id="materialsList" style="display:none;">
              <!-- shown when enrolled -->
            </div>
          </div>

          <!-- PAYMENT -->
          <div class="tab-panel" id="panel-payment">
            <div id="alreadyEnrolled" style="display:none;">
              <div class="locked-notice" style="background:linear-gradient(135deg,#D1FAE5,#A7F3D0);">
                <div class="locked-notice-icon" style="background:#10B981;"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12" stroke="white" stroke-width="2.5" fill="none" stroke-linecap="round"/></svg></div>
                <div class="locked-notice-title">أنت مشترك بالفعل في هذا الكورس!</div>
                <div class="locked-notice-desc">يمكنك الوصول إلى جميع المحتويات والمواد التعليمية.</div>
                <a href="#" onclick="switchTab('curriculum')" class="btn btn-success">انتقل إلى المنهج</a>
              </div>
            </div>
            <div id="paymentForm">
              <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:800;color:var(--color-text);margin-bottom:20px;">اختر طريقة الدفع</h3>
              <div class="payment-methods" id="paymentMethods">
                <label class="payment-method" onclick="selectPayment(this)">
                  <input type="radio" name="payment" value="vodafone" style="display:none;" />
                  <div class="payment-method-icon pm-vodafone">📱</div>
                  <div>
                    <div class="payment-method-name">فودافون كاش</div>
                    <div class="payment-method-desc">ادفع عبر محفظة فودافون كاش</div>
                  </div>
                </label>
                <label class="payment-method" onclick="selectPayment(this)">
                  <input type="radio" name="payment" value="instapay" style="display:none;" />
                  <div class="payment-method-icon pm-instapay">💳</div>
                  <div>
                    <div class="payment-method-name">إنستاباي</div>
                    <div class="payment-method-desc">تحويل فوري عبر إنستاباي</div>
                  </div>
                </label>
                <label class="payment-method" onclick="selectPayment(this)">
                  <input type="radio" name="payment" value="fawry" style="display:none;" />
                  <div class="payment-method-icon pm-fawry">🏪</div>
                  <div>
                    <div class="payment-method-name">فوري</div>
                    <div class="payment-method-desc">ادفع في أي نقطة فوري</div>
                  </div>
                </label>
                <label class="payment-method" onclick="selectPayment(this)">
                  <input type="radio" name="payment" value="card" style="display:none;" />
                  <div class="payment-method-icon pm-card">💳</div>
                  <div>
                    <div class="payment-method-name">بطاقة بنكية</div>
                    <div class="payment-method-desc">Visa / Mastercard</div>
                  </div>
                </label>
              </div>
              <div id="paymentInstructions" style="display:none;"></div>
              <button class="btn btn-primary btn-block btn-lg" id="proceedPayBtn" onclick="handlePayment()" style="margin-top:16px;">
                <svg viewBox="0 0 24 24" style="width:18px;height:18px;fill:white;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.64 0 .84.65 1.39 2.67 1.91s4.18 1.39 4.18 3.91c-.01 1.83-1.38 2.83-3.12 3.16z"/></svg>
                تأكيد الاشتراك والدفع
              </button>
              <p class="payment-note">بالضغط على "تأكيد الاشتراك" أنت توافق على <a href="#">شروط الاستخدام</a> وسياسة الاسترداد.</p>
            </div>
          </div>
        </div>

        <!-- SIDEBAR -->
        <div class="detail-sidebar" id="detailSidebar">
          <!-- Purchase card on mobile appears here -->
          <div id="purchaseCardMobile" style="display:none;"></div>

          <div class="sidebar-info-card">
            <div style="font-family:var(--font-display);font-size:0.82rem;font-weight:700;color:var(--color-text-muted);letter-spacing:0.08em;text-transform:uppercase;margin-bottom:14px;">تفاصيل الكورس</div>
            <div class="info-row">
              <span class="info-label"><svg viewBox="0 0 24 24"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>المستوى</span>
              <span class="info-val" id="infoLevel">{{$course -> level}}</span>
            </div>
            <div class="info-row">
              <span class="info-label"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>المحاضرات</span>
              <span class="info-val" id="infoLectures"></span>
            </div>
            <div class="info-row">
              <span class="info-label"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>المدة الإجمالية</span>
              <span class="info-val" id="infoHours">{{$course -> duration_hours}} ساعة</span>
            </div>
            <div class="info-row">
              <span class="info-label"><svg viewBox="0 0 24 24"><path d="M21 21l-4.35-4.35M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16z" stroke="var(--color-text-muted)" stroke-width="2" fill="none" stroke-linecap="round"/></svg>التخصص</span>
              <span class="info-val" id="infoSpecialty">{{$course -> specialization}}</span>
            </div>
            <div class="info-row">
              <span class="info-label"><svg viewBox="0 0 24 24"><path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/></svg>آخر تحديث</span>
              <span class="info-val" id="infoUpdated">{{$course -> created_at->format('Y-m-d')}}</span>
            </div>
            <div class="info-row">
              <span class="info-label"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>المدرب</span>
              <span class="info-val" id="infoInstructor" style="font-size:0.82rem;">{{$course -> tutor -> user -> name}}</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <button id="scroll-top" aria-label="العودة إلى الأعلى">
    <svg viewBox="0 0 24 24"><polyline points="18 15 12 9 6 15"/></svg>
  </button>

@endsection