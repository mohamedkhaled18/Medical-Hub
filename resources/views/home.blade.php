@extends('layouts.app')

@section("title") home @endsection

@section("content")
<section id="hero" aria-label="القسم الرئيسي">
    <div class="hero-container">

      <!-- Text content -->
      <div class="hero-content fade-up">
        <div class="hero-badge">
          <div class="hero-badge-dot"></div>
          منصة تعليمية طبية متخصصة
        </div>
        <h1 class="hero-title">
          طريقك نحو التميز في<br/>
          <em>المجال الطبي</em><br/>
          يبدأ من هنا
        </h1>
        <p class="hero-desc">
          منصة تعليمية متخصصة في تقديم كورسات طبية عالية الجودة تساعد الطلاب والخريجين على تطوير مهاراتهم العملية والعلمية من أي مكان وفي أي وقت.
        </p>
        <div class="hero-cta">
          <a href="{{ route('courses.index') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" class="btn-icon btn-icon-white"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
            تصفح الكورسات
          </a>
        </div>
      </div>

      <!-- Floating cards -->
      <div class="hero-cards-area fade-up delay-2">

        <!-- Central decoration ring -->
        <div class="hero-center-ring">
          <div class="hero-center-ring-inner">
            <svg viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 14H8v-2h4v2zm3-4H8v-2h7v2zm0-4H8V7h7v2z"/></svg>
          </div>
        </div>

        <!-- Card 1 — top right -->
        <div class="f-card">
          <div class="f-card-icon f-card-icon-blue">
            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
          </div>
          <div>
            <div class="f-card-label">تخصصات طبية</div>
            <div class="f-card-value">متنوعة ومتعمقة</div>
          </div>
        </div>

        <!-- Card 2 — bottom right -->
        <div class="f-card">
          <div class="f-card-icon f-card-icon-teal">
            <svg viewBox="0 0 24 24"><path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm1-8h4v2h-6V7h2v7z"/></svg>
          </div>
          <div>
            <div class="f-card-label">وصول فوري</div>
            <div class="f-card-value">بعد التسجيل مباشرة</div>
          </div>
        </div>

        <!-- Card 3 — top left -->
        <div class="f-card">
          <div class="f-card-icon f-card-icon-orange">
            <svg viewBox="0 0 24 24"><path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/></svg>
          </div>
          <div>
            <div class="f-card-label">جدول مرن</div>
            <div class="f-card-value">يناسب وقتك</div>
          </div>
        </div>

        <!-- Card 4 — bottom left -->
        <div class="f-card">
          <div class="f-card-icon f-card-icon-green">
            <svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
          </div>
          <div>
            <div class="f-card-label">تعليم نظري</div>
            <div class="f-card-value">وتطبيقي معاً</div>
          </div>
        </div>

        <!-- Card 5 — right side -->
        <div class="f-card">
          <div class="f-card-icon f-card-icon-pink">
            <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg>
          </div>
          <div>
            <div class="f-card-label">دعم مستمر</div>
            <div class="f-card-value">طوال رحلتك</div>
          </div>
        </div>

        <!-- Card 6 — left side -->
<div class="f-card">
  <div class="f-card-icon f-card-icon-skyblue">
    <svg viewBox="0 0 24 24"><path d="M12 1c-1.1 0-2 .9-2 2v1.07A6.99 6.99 0 0 0 5 11c0 2.21 1.21 4.15 3 5.19V18a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-1.81c1.79-1.04 3-2.98 3-5.19a6.99 6.99 0 0 0-5-6.93V3c0-1.1-.9-2-2-2zm-1 8h2v2h2v2h-2v2h-2v-2H9v-2h2V9zM9 21a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-1H9v1z"/></svg>
  </div>
  <div>
    <div class="f-card-label">سهولة الدفع</div>
    <div class="f-card-value">لكل الكورسات</div>
  </div>
</div>

      </div>
    </div>
  </section>


  <!-- CATEGORIES -->
  <section id="categories" aria-label="التخصصات المتاحة">
    <div class="container">
      <div class="section-head">
        <span class="section-label fade-up">التخصصات</span>
        <h2 class="section-title fade-up delay-1">التخصصات المتاحة</h2>
        <p class="section-subtitle fade-up delay-2">اختر تخصصك وابدأ رحلتك التعليمية مع محتوى طبي متخصص ومنظم.</p>
      </div>
      <div class="categories-grid">
        <div class="cat-card fade-up delay-1">
          <div class="cat-icon cat-icon-1"><svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 1 1 0 10A5 5 0 0 1 12 2zm0 12c5.33 0 8 2.67 8 4v2H4v-2c0-1.33 2.67-4 8-4z"/></svg></div>
          <h3 class="cat-name">الطب البشري</h3>
          <p class="cat-desc">كورسات شاملة تغطي المواد الطبية الأساسية والسريرية للطلاب والخريجين.</p>
        </div>
        <div class="cat-card fade-up delay-2">
          <div class="cat-icon cat-icon-2"><svg viewBox="0 0 24 24"><path d="M12 2c-1.5 0-2.9.4-4 1.1C6.4 2 4.2 2 3 3.7 1.8 5.3 2 7.8 3 9.5c1 1.7 2 3 2 5.5 0 2 .5 5 2 7h2l1-5 1 5h2c1.5-2 2-5 2-7 0-2.5 1-3.8 2-5.5C18 8 18.2 5.4 17 3.7 15.8 2 13.6 2 12 2z"/></svg></div>
          <h3 class="cat-name">طب الأسنان</h3>
          <p class="cat-desc">محتوى تعليمي متخصص في علوم الأسنان من الأساسيات حتى التخصصات الدقيقة.</p>
        </div>
        <div class="cat-card fade-up delay-3">
          <div class="cat-icon cat-icon-3"><svg viewBox="0 0 24 24"><path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.11V5l6 2.11V19z"/></svg></div>
          <h3 class="cat-name">الصيدلة</h3>
          <p class="cat-desc">كورسات في الأدوية والتحليل الكيميائي والتطبيقات الصيدلانية الحديثة.</p>
        </div>
        <div class="cat-card fade-up delay-4">
          <div class="cat-icon cat-icon-4"><svg viewBox="0 0 24 24"><path d="M13.49 5.48c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-3.6 13.9l1-4.4 2.1 2v6h2v-7.5l-2.1-2 .6-3c1.3 1.5 3.3 2.5 5.5 2.5v-2c-1.9 0-3.5-1-4.3-2.4l-1-1.6c-.4-.6-1-1-1.7-1-.3 0-.5.1-.8.1l-5.2 2.2v4.7h2v-3.4l1.8-.7-1.6 8.1-4.9-1-.4 2 7 1.4z"/></svg></div>
          <h3 class="cat-name">العلاج الطبيعي</h3>
          <p class="cat-desc">برامج تعليمية في تقنيات العلاج الطبيعي وإعادة التأهيل والحركة.</p>
        </div>
      </div>
    </div>
  </section>


  <!-- WHY -->
  <section id="why" aria-label="لماذا تتعلم معنا">
    <div class="container">
      <div class="section-head">
        <span class="section-label fade-up">مميزاتنا</span>
        <h2 class="section-title fade-up delay-1">لماذا تتعلم معنا؟</h2>
        <p class="section-subtitle fade-up delay-2">نقدم تجربة تعليمية مصممة خصيصًا لطلاب وخريجي التخصصات الطبية.</p>
      </div>
      <div class="why-grid">
        <div class="why-card fade-up delay-1">
          <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
          <h3 class="why-title">محتوى متخصص في المجال الطبي</h3>
          <p class="why-desc">كل كورس مصمم من قبل متخصصين في مجالهم لضمان أعلى مستويات الدقة والموثوقية العلمية.</p>
        </div>
        <div class="why-card fade-up delay-2">
          <div class="why-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg></div>
          <h3 class="why-title">شرح مبسط ومنظم</h3>
          <p class="why-desc">نعتمد أسلوب شرح تدريجي ومرتب يناسب المبتدئين ويثري معرفة المتقدمين في آن واحد.</p>
        </div>
        <div class="why-card fade-up delay-3">
          <div class="why-icon"><svg viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg></div>
          <h3 class="why-title">متابعة مستمرة وتحديث للمحتوى</h3>
          <p class="why-desc">نحرص على تحديث الكورسات بانتظام لمواكبة أحدث المستجدات والتطورات في العلوم الطبية.</p>
        </div>
        <div class="why-card fade-up delay-4">
          <div class="why-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <h3 class="why-title">إمكانية التعلم في أي وقت ومن أي مكان</h3>
          <p class="why-desc">المنصة متاحة على جميع الأجهزة تتيح لك التعلم متى أردت وأينما كنت دون أي قيود.</p>
        </div>
      </div>
    </div>
  </section>


  <!-- ABOUT -->
  <section id="about" aria-label="نبذة عنا">
    <div class="container">
      <div class="about-inner">
        <div class="about-visual fade-up">
          <div class="about-card-main">
            <h3>رؤيتنا التعليمية</h3>
            <p>نؤمن بأن التعليم الطبي الجيد هو الأساس لبناء كوادر صحية قادرة على الارتقاء بالمنظومة الطبية.</p>
            <div class="about-icon-row">
              <span class="about-pill">🎓 محتوى أكاديمي</span>
              <span class="about-pill">🏥 تطبيقي وعملي</span>
              <span class="about-pill">🌐 عبر الإنترنت</span>
            </div>
          </div>
        </div>
        <div class="about-content fade-up delay-2">
          <span class="section-label">من نحن</span>
          <h2 class="section-title">نبذة عنا</h2>
          <p class="section-subtitle">نسعى إلى توفير محتوى طبي تعليمي موثوق يساعد الطلاب والخريجين على تطوير معارفهم ومهاراتهم المهنية من خلال تجربة تعلم حديثة وسهلة الاستخدام.</p>
          <ul class="about-list">
            <li class="about-list-item"><div class="about-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>محتوى علمي موثوق ومراجَع من متخصصين في مجالاتهم.</span></li>
            <li class="about-list-item"><div class="about-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>تجربة تعليمية حديثة تجمع بين النظري والتطبيقي.</span></li>
            <li class="about-list-item"><div class="about-check"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div><span>واجهة بسيطة وسهلة تتيح للجميع التعلم بكل يسر وراحة.</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>


  <!-- FAQ -->
  <section id="faq" aria-label="الأسئلة الشائعة">
    <div class="container">
      <div class="section-head">
        <span class="section-label fade-up">استفسارات</span>
        <h2 class="section-title fade-up delay-1">الأسئلة الشائعة</h2>
        <p class="section-subtitle fade-up delay-2">إجابات على أكثر الأسئلة التي يطرحها المستخدمون.</p>
      </div>
      <div class="faq-list fade-up delay-1">
        <div class="faq-item">
          <div class="faq-question" role="button" tabindex="0" aria-expanded="false">
            <span class="faq-question-text">هل الكورسات مجانية؟</span>
            <div class="faq-toggle"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
          </div>
          <div class="faq-answer">بعض الكورسات مجانية بينما تتطلب الكورسات المتقدمة اشتراكًا أو شراءً.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" role="button" tabindex="0" aria-expanded="false">
            <span class="faq-question-text">هل يمكنني مشاهدة الدروس أكثر من مرة؟</span>
            <div class="faq-toggle"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
          </div>
          <div class="faq-answer">نعم، يمكنك مشاهدة الدروس عدد مرات غير محدود طوال فترة اشتراكك في الكورس.</div>
        </div>
        <div class="faq-item">
          <div class="faq-question" role="button" tabindex="0" aria-expanded="false">
            <span class="faq-question-text">هل أمتلك الكورس مدى الحياة؟</span>
            <div class="faq-toggle"><svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></div>
          </div>
          <div class="faq-answer">لا، يتم توفير الوصول للكورس لمدة محددة حسب الباقة أو مدة الاشتراك.</div>
        </div>
      </div>
    </div>
  </section>


  <!-- CTA -->
  <section id="cta" aria-label="ابدأ رحلتك">
    <div class="container">
      <div class="cta-inner fade-up">
        <h2 class="cta-title">ابدأ رحلتك التعليمية اليوم</h2>
        <p class="cta-desc">استكشف الكورسات الطبية المتاحة وطور مهاراتك الأكاديمية والمهنية.</p>
        <div class="cta-btn-wrap">
          <a href="{{ route('courses.index') }}" class="btn btn-white">
            <svg viewBox="0 0 24 24" class="btn-icon btn-icon-primary"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
            تصفح الكورسات
          </a>
        </div>
      </div>
    </div>
  </section>

@endsection