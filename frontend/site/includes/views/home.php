<?php
/** @var string $pageTitle */
/** @var string $metaDescription */
/** @var string $canonicalPath */

$nonce = $GLOBALS['csp_nonce'] ?? '';
$pageHead = <<<HEAD
<!-- Google Tag Manager (noscript fallback) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N5PTVX8H" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<!-- Schema.org JSON-LD structured data for Dental Clinic -->
<script type="application/ld+json" nonce="{$nonce}">
{
  "@context": "https://schema.org",
  "@type": "DentalClinic",
  "name": "آنادنت - AnaDent",
  "alternateName": "مرکز تخصصی کاشت ایمپلنت آنادنت",
  "url": "https://ana-dental.ir/",
  "logo": "https://ana-dental.ir/assets/media/2025/09/cropped-logo-3-192x192.webp",
  "image": "https://ana-dental.ir/assets/media/2025/09/hero-floating.webp",
  "description": "آنادنت بزرگ ترین مرکز کاشت ایمپلنت در تهران با جدید ترین متد های کاشت دیجیتال",
  "telephone": "+98-21-91300511",
  "priceRange": "$$$",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "جنت آباد مرکزی، روبروی بلوار بعثت رو به رو مسجد جامع، ساختمان بانک شهر، پلاک ۱ طبقه دوم",
    "addressLocality": "تهران",
    "addressCountry": "IR"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 35.7432,
    "longitude": 51.3715
  },
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Saturday"],
      "opens": "09:00",
      "closes": "19:00"
    },
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": "Friday",
      "opens": "09:00",
      "closes": "14:00"
    }
  ],
  "sameAs": [
    "https://www.instagram.com/anadent.ir/",
    "https://t.me/anadent_ir"
  ],
  "hasMap": "https://nshn.ir/embed/v4?lat=35.7432&lng=51.3715&zoom=17&marker=35.7432,51.3715&theme=light&dir=0&traffic=0&poi=0",
  "medicalSpecialty": "DentalImplantology",
  "availableService": [
    {
      "@type": "MedicalProcedure",
      "name": "کاشت ایمپلنت دندان",
      "description": "کاشت ایمپلنت دیجیتال و فوری با تکنولوژی ناوبری سه‌بعدی"
    },
    {
      "@type": "MedicalProcedure",
      "name": "بازسازی استخوان فک",
      "description": "گرافت استخوان و رژنس استخوان برای کاشت ایمپلنت"
    },
    {
      "@type": "MedicalProcedure",
      "name": "لیفت سینوس",
      "description": "جراحی لیفت سینوس باز و بسته برای افزایش ارتفاع استخوان"
    },
    {
      "@type": "MedicalProcedure",
      "name": "پروتز بر پایه ایمپلنت",
      "description": "پروتز ثابت و متحرک implant-supported"
    },
    {
      "@type": "MedicalProcedure",
      "name": "روکش دندان و زیبایی",
      "description": "ونیر، کراون، بریج و táiابتزامی 미소를"
    }
  ],
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "2000",
    "bestRating": "5",
    "worstRating": "1"
  },
  "review": [
    {
      "@type": "Review",
      "author": {"@type": "Person", "name": "مریم رضایی"},
      "datePublished": "2025-11-15",
      "reviewRating": {"@type": "Rating", "ratingValue": "5", "bestRating": "5"},
      "reviewBody": "بهترین تجربه کاشت ایمپلنت را در آنادنت داشتم. کادر پزشکی بسیار حرفه‌ای و مهربان هستند."
    }
  ]
}
</script>

<!-- Page-specific inline styles for hero animations -->
<style nonce="{$nonce}">
  /* Hero background animation */
  @keyframes gradient-shift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  .ana-hero { background: linear-gradient(-45deg, #0d4a6e, #146b9c, #1d8fc9, #2ea7d8); background-size: 400% 400%; animation: gradient-shift 15s ease infinite; }
  .ana-hero__floating { animation: float 6s ease-in-out infinite; }
  @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
  .ana-hero__pulse { animation: pulse 2s infinite; }
  @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(46, 167, 216, 0.7); } 70% { box-shadow: 0 0 0 15px rgba(46, 167, 216, 0); } 100% { box-shadow: 0 0 0 0 rgba(46, 167, 216, 0); } }

  /* Trust bar */
  .ana-trust-bar { background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .ana-trust-item { opacity: 0.7; transition: opacity 0.3s; }
  .ana-trust-item:hover { opacity: 1; }

  /* Stats counter */
  .ana-stat__number { font-variant-numeric: tabular-nums; }

  /* Services grid */
  .ana-service-card { transition: transform 0.3s, box-shadow 0.3s; }
  .ana-service-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }

  /* CTA section */
  .ana-cta { background: linear-gradient(135deg, #0d4a6e 0%, #146b9c 100%); }
  .ana-cta__button { transition: background 0.3s, transform 0.2s; }
  .ana-cta__button:hover { background: #2ea7d8; transform: translateY(-2px); }
</style>
HEAD;