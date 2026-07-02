<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bomaswellness</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --green-bg: #eef4ee;
      --green-btn: #4a7c59;
      --green-btn-hover: #3a6347;
      --green-accent: #6aab7a;
      --green-light: #d6eadb;
      --green-text: #2d5a3d;
      --card-shadow: 0 4px 24px rgba(50,100,60,0.10);
    }
    body { background: var(--green-bg); font-family: 'Inter', sans-serif; }
    .font-serif-display { font-family: 'Playfair Display', serif; }
    .hero-img { border-radius: 24px; object-fit: cover; }
    .product-card {
      background: #fff;
      border-radius: 24px;
      box-shadow: var(--card-shadow);
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .product-card:hover { transform: translateY(-3px); box-shadow: 0 8px 32px rgba(50,100,60,0.16); }
    .cta-btn {
      background: var(--green-btn);
      color: #fff;
      border-radius: 14px;
      font-weight: 600;
      font-size: 1.05rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 20px;
      width: 100%;
      border: none;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
    }
    .cta-btn:hover { background: var(--green-btn-hover); transform: scale(1.02); }
    .download-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: var(--green-light);
      border-radius: 20px;
      padding: 5px 14px;
      font-size: 0.82rem;
      color: var(--green-text);
      font-weight: 500;
    }
    .product-thumb { width: 72px; height: 72px; border-radius: 10px; object-fit: cover; flex-shrink: 0; background: var(--green-light); }
    .learn-more { color: var(--green-btn); font-size: 0.92rem; font-weight: 500; text-align: center; display: block; padding-top: 2px; cursor: pointer; }
    .learn-more:hover { text-decoration: underline; }
    /* Modal */
    #modal-overlay {
      display: none;
      position: fixed; inset: 0; z-index: 100;
      background: rgba(20,50,30,0.40);
      backdrop-filter: blur(2px);
      align-items: center; justify-content: center;
    }
    #modal-overlay.active { display: flex; }
    #modal-box {
      background: #fff;
      border-radius: 28px;
      max-width: 480px;
      width: 92%;
      padding: 32px 28px 28px;
      position: relative;
      animation: modalIn 0.22s ease;
      box-shadow: 0 12px 48px rgba(50,100,60,0.18);
    }
    @keyframes modalIn { from { opacity:0; transform:scale(0.95); } to { opacity:1; transform:scale(1); } }
    #modal-close {
      position: absolute; top: 14px; right: 18px;
      background: var(--green-light); border: none; border-radius: 50%; width: 34px; height: 34px;
      font-size: 1.2rem; cursor: pointer; color: var(--green-text); display: flex; align-items: center; justify-content: center;
    }

    /* ── MOBILE: fixed background image behind scrollable content ── */
    @media (max-width: 767px) {
      .mobile-bg-fixed {
        position: fixed;
        inset: 0;
        z-index: 0;
        background-image: url('https://images.unsplash.com/photo-1511895426328-dc8714191011?w=800&q=80');
        background-size: cover;
        background-position: center top;
      }
      .mobile-bg-fixed::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(to bottom,
          rgba(10,40,20,0.50) 0%,
          rgba(10,40,20,0.30) 40%,
          rgba(10,40,20,0.65) 100%);
      }
      .mobile-scroll-layer {
        position: relative;
        z-index: 1;
        min-height: 100vh;
      }
      .mobile-hero-text {
        min-height: 65vw;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        padding-bottom: 28px;
        padding-left: 16px;
        padding-right: 16px;
      }
      .mobile-cards-bg {
        background: var(--green-bg);
        border-radius: 28px 28px 0 0;
        padding: 20px 16px 32px;
        margin-top: 12px;
      }
    }

    .social-icon { color: #fff; font-size: 1.4rem; transition: opacity 0.15s; }
    .social-icon:hover { opacity: 0.75; }
    /* Skeleton loader */
    .skeleton { background: linear-gradient(90deg,#d6eadb 25%,#eef4ee 50%,#d6eadb 75%); background-size: 200% 100%; animation: shimmer 1.3s infinite; border-radius: 12px; }
    @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
    .price-original { text-decoration: line-through; color: #aaa; margin-left: 6px; font-size: 0.95rem; }
  </style>
</head>
<body class="min-h-screen">

<!-- DESKTOP LAYOUT (md+) -->
<div class="hidden md:grid grid-cols-[280px_1fr_1fr] gap-6 max-w-6xl mx-auto px-6 py-10 min-h-screen items-start">

  <!-- LEFT: Hero + Branding -->
  <div class="flex flex-col gap-5 sticky top-8">
    <img id="hero-image-desktop"
      src="https://images.unsplash.com/photo-1511895426328-dc8714191011?w=400&q=80"
      alt="Bomaswellness"
      class="hero-img w-full" style="height:280px;" />
    <div class="text-center">
      <h1 class="font-serif-display font-bold text-4xl leading-tight text-gray-900">
        Bomaswellness
      </h1>
      <p class="mt-3 text-gray-600 text-base leading-relaxed">
        
      </p>
    </div>
  </div>

  <!-- CENTER: Cards 1 & 2 -->
  <div id="col-center" class="flex flex-col gap-5"></div>

  <!-- RIGHT: Cards 3 & 4 -->
  <div id="col-right" class="flex flex-col gap-5"></div>

</div>

<!-- MOBILE LAYOUT -->
<div class="md:hidden">
  <!-- Mobile hero -->
  <div class="mobile-hero">
    <img id="hero-image-mobile"
      src="https://images.unsplash.com/photo-1511895426328-dc8714191011?w=800&q=80"
      alt="Restore Holistic Remedies Family" />
    <div class="mobile-hero-overlay">
      <h1 class="font-serif-display font-bold text-4xl text-white text-center leading-tight mb-2 px-4">
        Restore Holistic<br>Remedies
      </h1>
      <p class="text-white/90 text-base text-center mb-4 px-6">
        God gave us everything we need to heal. I'll show you how to use it.
      </p>
      <!-- Social Icons -->
      <div class="flex gap-5 justify-center">
        <a href="#" class="social-icon" aria-label="Instagram">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="white" stroke="none"/></svg>
        </a>
        <a href="#" class="social-icon" aria-label="TikTok">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.32 6.32 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.77a4.85 4.85 0 0 1-1.01-.08z"/></svg>
        </a>
        <a href="#" class="social-icon" aria-label="Facebook">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
        </a>
        <a href="#" class="social-icon" aria-label="YouTube">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.54C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/></svg>
        </a>
        <a href="#" class="social-icon" aria-label="Link">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        </a>
      </div>
    </div>
  </div>

  <!-- Mobile cards -->
  <div id="col-mobile" class="flex flex-col gap-4 px-4 py-5"></div>
</div>

<!-- MODAL -->
<div id="modal-overlay" role="dialog" aria-modal="true">
  <div id="modal-box">
    <button id="modal-close" aria-label="Close modal">✕</button>
    <div id="modal-content">
      <div class="skeleton h-48 w-full mb-4"></div>
      <div class="skeleton h-6 w-2/3 mb-2"></div>
      <div class="skeleton h-4 w-full mb-4"></div>
      <div class="skeleton h-10 w-full"></div>
    </div>
  </div>
</div>

<script>
const API_URL = './api/products.php';
const PRODUCT_API = './api/product.php';

// Render a product card (HTML string)
function cardHTML(p) {
  const badge = p.downloadable ? `
    <div class="download-badge mb-3">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Ready To Download
    </div>` : '';
  const priceOrig = p.original_price ? `<span class="price-original">$${p.original_price}</span>` : '';
  return `
    <div class="product-card p-5 cursor-pointer" data-id="${p.id}" onclick="window.location.href='product.php?id=${p.id}'"  >
      <div class="flex gap-3 items-start mb-3">
        <img src="${p.image_url || 'https://placehold.co/72x72/e9e7f4/a89de8?text=?'}"
          alt="${p.title}" class="product-thumb" loading="lazy" />
        <div>
          <h2 class="font-semibold text-gray-900 text-base leading-snug">${p.title}</h2>
          <p class="text-gray-500 text-sm mt-0.5">${p.subtitle || ''}</p>
          <p class="font-semibold text-gray-800 mt-2">$${p.price}${priceOrig}</p>
        </div>
      </div>
      ${badge}
      <button class="cta-btn" onclick="event.stopPropagation(); window.location.href='product.php?id=${p.id}'">
        <span>${p.button_text || 'Learn More'}</span>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </button>
      <a class="learn-more mt-2" href="product.php?id=${p.id}">Learn More</a>
    </div>`;
}

// Skeleton placeholder cards
function skeletonCard() {
  return `<div class="product-card p-5"><div class="flex gap-3 mb-3"><div class="skeleton" style="width:72px;height:72px;border-radius:10px;flex-shrink:0"></div><div class="flex-1"><div class="skeleton h-5 w-3/4 mb-2"></div><div class="skeleton h-4 w-1/2 mb-2"></div><div class="skeleton h-4 w-1/4"></div></div></div><div class="skeleton h-12 w-full mt-3"></div></div>`;
}

async function loadProducts() {
  // Show skeletons
  document.getElementById('col-center').innerHTML = skeletonCard() + skeletonCard();
  document.getElementById('col-right').innerHTML = skeletonCard() + skeletonCard();
  document.getElementById('col-mobile').innerHTML = skeletonCard() + skeletonCard() + skeletonCard() + skeletonCard();

  try {
    const res = await fetch(API_URL);
    const products = await res.json();

    // Desktop: col-center gets index 0,1 | col-right gets 2,3
    const center = products.slice(0, 2).map(cardHTML).join('');
    const right = products.slice(2, 4).map(cardHTML).join('');
    document.getElementById('col-center').innerHTML = center || '<p class="text-gray-400 text-center py-10">No products found.</p>';
    document.getElementById('col-right').innerHTML = right || '';

    // Mobile: all cards
    document.getElementById('col-mobile').innerHTML = products.map(cardHTML).join('') || '<p class="text-gray-400 text-center py-10">No products found.</p>';

  } catch(e) {
    // Demo fallback (no PHP backend)
    const demo = [
      { id:1, title:"Master Herbalist: The Beginner's Class (Standard)", subtitle:"Grab a spot in my exclusive webinar! Limited spots available.", price:"87", downloadable:false, button_text:"Claim Your Spot", button_link:"#", image_url:"https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=150&q=80" },
      { id:2, title:"Get the Herbal Blueprint", subtitle:"Learn the 7 healing tinctures every family should have — no pharmacy needed. Instant download.", price:"9.99", original_price:"15", downloadable:true, button_text:"Buy the eBook- $9.99", button_link:"#", image_url:"https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=150&q=80" },
      { id:3, title:"Backyard Herbal Apothecary Guide", subtitle:"UPDATED & EXPANDED (23 Herbs!)", price:"5", downloadable:true, button_text:"Get My Guide", button_link:"#", image_url:"https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=150&q=80" },
      { id:4, title:"God's Healing Garden", subtitle:"Paperback Available for Purchase on Amazon", price:"19.99", downloadable:false, button_text:"Get Your Copy Here", button_link:"#", image_url:"https://images.unsplash.com/photo-1501004318641-b39e6451bec6?w=150&q=80" },
    ];
    document.getElementById('col-center').innerHTML = demo.slice(0,2).map(cardHTML).join('');
    document.getElementById('col-right').innerHTML = demo.slice(2,4).map(cardHTML).join('');
    document.getElementById('col-mobile').innerHTML = demo.map(cardHTML).join('');
  }
}

async function openModal(id) {
  const overlay = document.getElementById('modal-overlay');
  const content = document.getElementById('modal-content');
  overlay.classList.add('active');
  content.innerHTML = `<div class="skeleton h-48 w-full mb-4 rounded-xl"></div><div class="skeleton h-6 w-2/3 mb-2"></div><div class="skeleton h-4 w-full mb-1"></div><div class="skeleton h-4 w-4/5 mb-4"></div><div class="skeleton h-12 w-full"></div>`;

  try {
    const res = await fetch(`${PRODUCT_API}?id=${id}`);
    const p = await res.json();
    renderModal(p);
  } catch {
    // Demo fallback
    const demos = {
      1: { title:"Master Herbalist: The Beginner's Class (Standard)", description:"Join my exclusive webinar and learn the fundamentals of herbalism from a master herbalist. Limited spots available — reserve yours today!", price:"87", button_text:"Claim Your Spot", button_link:"#", image_url:"https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=480&q=80" },
      2: { title:"Get the Herbal Blueprint", description:"Discover the 7 essential healing tinctures every family should have on hand — no pharmacy needed. This instant-download guide walks you through each remedy step by step.", price:"9.99", button_text:"Buy eBook - $9.99", button_link:"#", image_url:"https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=480&q=80" },
      3: { title:"Backyard Herbal Apothecary Guide", description:"The updated and expanded guide covering 23 healing herbs you can grow in your own backyard. Now includes new recipes and expanded dosing information.", price:"5", button_text:"Get My Guide", button_link:"#", image_url:"https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=480&q=80" },
      4: { title:"God's Healing Garden", description:"A beautiful paperback book exploring God's design for natural healing. Available for purchase on Amazon — a perfect gift for any family.", price:"19.99", button_text:"Get Your Copy Here", button_link:"#", image_url:"https://images.unsplash.com/photo-1501004318641-b39e6451bec6?w=480&q=80" },
    };
    renderModal(demos[id] || demos[1]);
  }
}

function renderModal(p) {
  document.getElementById('modal-content').innerHTML = `
    <img src="${p.image_url || 'https://placehold.co/480x220/e9e7f4/a89de8?text=Product'}"
      alt="${p.title}" class="w-full rounded-xl mb-4 object-cover" style="max-height:220px;" />
    <h2 class="font-serif-display font-bold text-2xl text-gray-900 mb-2">${p.title}</h2>
    <p class="text-gray-600 text-sm mb-3 leading-relaxed">${p.description || ''}</p>
    <p class="font-bold text-gray-900 text-xl mb-4">$${p.price}</p>
    <button class="cta-btn" onclick="window.open('${p.button_link || '#'}','_blank')">
      <span>${p.button_text || 'Learn More'}</span>
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
    </button>`;
}

document.getElementById('modal-close').onclick = () => document.getElementById('modal-overlay').classList.remove('active');
document.getElementById('modal-overlay').onclick = (e) => { if(e.target === document.getElementById('modal-overlay')) document.getElementById('modal-overlay').classList.remove('active'); };
document.addEventListener('keydown', e => { if(e.key === 'Escape') document.getElementById('modal-overlay').classList.remove('active'); });

loadProducts();
</script>
</body>
</html>