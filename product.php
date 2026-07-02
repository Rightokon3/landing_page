<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Product – Bomaswellness</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://js.stripe.com/v3/"></script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --green-bg:#eef4ee; --green-btn:#4a7c59; --green-btn-hover:#3a6347;
      --green-light:#d6eadb; --green-text:#2d5a3d; --green-accent:#6aab7a;
    }
    body { font-family:'Inter',sans-serif; background:var(--green-bg); }
    .font-serif-display { font-family:'Playfair Display',serif; }
    /* Left panel fixed on desktop */
    .left-panel {
      position: sticky; top: 0; height: 100vh;
      display: flex; flex-direction: column; align-items: center;
      justify-content: flex-start; padding: 40px 24px 24px;
      background: var(--green-bg);
    }
    .hero-img { border-radius: 24px; object-fit: cover; width: 100%; max-height: 280px; }
    /* Product image carousel */
    .product-image-wrap { position: relative; border-radius: 20px; overflow: hidden; background: #f0f7f0; }
    .carousel-btn {
      position: absolute; top: 50%; transform: translateY(-50%);
      background: rgba(255,255,255,0.85); border: none; border-radius: 50%;
      width: 36px; height: 36px; cursor: pointer; display: flex; align-items: center; justify-content: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.12); z-index: 2;
    }
    .carousel-btn.left { left: 10px; }
    .carousel-btn.right { right: 10px; }
    /* Payment form */
    .pay-input {
      width: 100%; border: 1.5px solid #e5e7eb; border-radius: 12px;
      padding: 12px 16px; font-size: 0.92rem; outline: none;
      transition: border-color .15s, box-shadow .15s; background: #fff;
    }
    .pay-input:focus { border-color: var(--green-accent); box-shadow: 0 0 0 3px #6aab7a22; }
    .pay-input::placeholder { color: #bbb; }
    #stripe-card-number, #stripe-card-expiry, #stripe-card-cvc {
      background: #fff; border: 1.5px solid #e5e7eb; border-radius: 12px;
      padding: 13px 14px; transition: border-color .15s;
    }
    #stripe-card-number.StripeElement--focus,
    #stripe-card-expiry.StripeElement--focus,
    #stripe-card-cvc.StripeElement--focus { border-color: var(--green-accent); box-shadow: 0 0 0 3px #6aab7a22; }
    .purchase-btn {
      width: 100%; background: #a89de8; color: #fff; font-weight: 700;
      font-size: 1rem; letter-spacing: 0.08em; border: none; border-radius: 14px;
      padding: 16px; cursor: pointer; transition: background .2s, transform .15s;
    }
    .purchase-btn:hover { background: #9488d8; transform: scale(1.01); }
    .purchase-btn:disabled { background: #c9c3f0; cursor: not-allowed; }
    .paypal-btn {
      width: 100%; background: #222; color: #fff; font-weight: 700;
      font-size: 1rem; border: none; border-radius: 14px;
      padding: 16px; cursor: pointer; display: flex; align-items: center;
      justify-content: center; gap: 8px; transition: background .2s;
    }
    .paypal-btn:hover { background: #000; }
    .divider { display: flex; align-items: center; gap: 12px; color: #aaa; font-size: .85rem; }
    .divider::before, .divider::after { content:''; flex:1; height:1px; background:#e5e7eb; }
    .total-row { display: flex; align-items: center; justify-content: space-between; }
    .total-dots { flex: 1; border-bottom: 1.5px dashed #ccc; margin: 0 8px; }
    .checkbox-wrap { display: flex; align-items: flex-start; gap: 10px; }
    .checkbox-wrap input[type=checkbox] { margin-top: 2px; width: 18px; height: 18px; flex-shrink: 0; accent-color: var(--green-btn); cursor: pointer; }
    .card-brands { display: flex; gap: 4px; align-items: center; }
    .back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--green-btn); font-size: .9rem; font-weight: 500; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
    /* Success state */
    #success-banner { display: none; }
    #success-banner.active { display: block; }
    #payment-section.hidden { display: none; }
    /* Mobile hero bg */
    @media (max-width: 767px) {
      .mobile-bg-fixed {
        position: fixed; inset: 0; z-index: 0;
        background-image: url('https://images.unsplash.com/photo-1511895426328-dc8714191011?w=800&q=80');
        background-size: cover; background-position: center top;
      }
      .mobile-bg-fixed::after {
        content:''; position:absolute; inset:0;
        background: linear-gradient(to bottom,rgba(10,40,20,.50) 0%,rgba(10,40,20,.30) 40%,rgba(10,40,20,.65) 100%);
      }
      .mobile-scroll-layer { position: relative; z-index: 1; min-height: 100vh; }
      .mobile-hero-text {
        min-height: 52vw; display: flex; flex-direction: column;
        align-items: center; justify-content: flex-end;
        padding: 0 16px 24px;
      }
      .mobile-cards-bg { background: var(--green-bg); border-radius: 28px 28px 0 0; padding: 24px 16px 40px; }
    }
  </style>
</head>
<body class="min-h-screen">

<?php
require_once __DIR__ . '/includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;

if ($id) {
    $pdo  = getDB();
    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id = :id AND status = 'published' LIMIT 1"
    );
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch();
}

if (!$product) {
    // Not found – redirect home
    header('Location: /');
    exit;
}

$title       = htmlspecialchars($product['title']);
$subtitle    = htmlspecialchars($product['subtitle'] ?? '');
$description = $product['description'] ?? '';
$price       = number_format((float)$product['price'], 2);
$price_cents = (int)round((float)$product['price'] * 100);
$image_url   = htmlspecialchars($product['image_url'] ?? '');
$btn_text    = htmlspecialchars($product['button_text'] ?? 'Get My Guide');
$btn_link    = htmlspecialchars($product['button_link'] ?? '#');
$downloadable = (bool)$product['downloadable'];
?>

<!-- ═══════════════════════════════ DESKTOP ═══════════════════════════════ -->
<div class="hidden md:flex min-h-screen">

  <!-- LEFT: Sticky sidebar -->
  <div class="left-panel w-72 flex-shrink-0">
    <a href="javascript:history.back()" class="back-link mb-5 self-start">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      Back
    </a>
    <img src="https://images.unsplash.com/photo-1511895426328-dc8714191011?w=400&q=80"
      alt="Bomaswellness" class="hero-img mb-5" />
    <div class="text-center">
      <h2 class="font-serif-display font-bold text-3xl leading-tight text-gray-900">
       Bomaswellness
      </h2>
      <p class="mt-2 text-gray-500 text-sm leading-relaxed">
      
      </p>
    </div>
  </div>

  <!-- RIGHT: Product + Payment -->
  <div class="flex-1 overflow-y-auto py-10 px-8 max-w-3xl">

    <!-- Product image -->
    <div class="product-image-wrap mb-6" style="max-height:380px;">
      <?php if ($image_url): ?>
        <img src="<?= $image_url ?>" alt="<?= $title ?>"
          class="w-full object-cover" style="max-height:380px;" />
      <?php else: ?>
        <div class="w-full h-64 flex items-center justify-center text-gray-300 bg-gray-50 text-5xl">🌿</div>
      <?php endif; ?>
    </div>

    <!-- Title & price -->
    <h1 class="font-serif-display font-bold text-3xl text-gray-900 mb-2"><?= $title ?></h1>
    <?php if ($subtitle): ?>
      <p class="text-green-700 font-medium text-sm uppercase tracking-wide mb-3"><?= $subtitle ?></p>
    <?php endif; ?>
    <p class="text-3xl font-bold text-gray-900 mb-5">$<?= $price ?></p>

    <!-- Description -->
    <?php if ($description): ?>
      <div class="text-gray-700 text-sm leading-relaxed mb-8 prose max-w-none">
        <?= nl2br(htmlspecialchars($description)) ?>
      </div>
    <?php endif; ?>

    <!-- ── Payment form ── -->
    <div id="payment-section" class="bg-white rounded-2xl shadow-sm p-8">

      <!-- Success banner -->
      <div id="success-banner" class="bg-green-50 border border-green-200 rounded-xl p-5 mb-6">
        <p class="text-green-800 font-semibold text-lg">🎉 Payment successful!</p>
        <p class="text-green-700 text-sm mt-1">Thank you for your purchase. Check your email for your receipt<?= $downloadable ? ' and download link' : '' ?>.</p>
      </div>

      <h2 class="font-semibold text-gray-900 text-xl text-center mb-6"><?= $btn_text ?></h2>

      <form id="payment-form" autocomplete="on">
        <!-- Name -->
        <div class="mb-4">
          <input type="text" id="buyer-name" name="name" placeholder="Enter your name"
            class="pay-input" required autocomplete="name" />
        </div>
        <!-- Email -->
        <div class="mb-5">
          <input type="email" id="buyer-email" name="email" placeholder="Enter your email"
            class="pay-input" required autocomplete="email" />
        </div>
        <!-- T&C -->
        <div class="checkbox-wrap mb-6">
          <input type="checkbox" id="terms" required />
          <label for="terms" class="text-sm text-gray-600 cursor-pointer">
            I understand and agree to the <a href="/terms.php" class="underline font-semibold text-gray-800">Terms &amp; Conditions</a>.
          </label>
        </div>
        <!-- Total -->
        <div class="total-row mb-5">
          <span class="font-semibold text-gray-900">Total :</span>
          <div class="total-dots"></div>
          <span class="font-bold text-gray-900 text-lg">US$<?= $price ?></span>
        </div>
        <!-- Card number -->
        <div class="mb-3">
          <div class="flex items-center justify-between mb-1">
            <label class="text-sm text-gray-600 font-medium">Card number</label>
            <div class="card-brands">
              <!-- Visa -->
              <svg width="36" height="24" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#1A1F71"/><path d="M14.5 16H12.3L13.8 8H16L14.5 16ZM10.7 8L8.6 13.4L8.3 12L7.4 8.8C7.2 8.2 6.8 8 6.3 8H2.6L2.5 8.2C3.4 8.4 4.5 8.8 5.1 9.2L7 16H9.3L12.9 8H10.7ZM27.4 8H25.5L22.3 16H24.5L24.9 14.9H27.7L27.9 16H30L27.4 8ZM25.5 13.2L26.7 9.9L27.3 13.2H25.5ZM21.5 10.1L21.8 8.2C21.2 8 20.4 7.9 19.5 7.9C17.5 7.9 16.1 9 16.1 10.5C16.1 11.7 17.2 12.3 18 12.8C18.8 13.3 19.1 13.6 19.1 14C19.1 14.7 18.3 15 17.5 15C16.6 15 16 14.9 15.3 14.6L15 16.4C15.7 16.7 16.6 16.8 17.5 16.8C19.7 16.8 21 15.7 21 14.1C21 12.4 19.3 11.8 18.5 11.3C17.8 10.9 17.5 10.7 17.5 10.2C17.5 9.8 17.9 9.4 18.8 9.4C19.5 9.4 20.1 9.5 20.6 9.7L21.5 10.1Z" fill="white"/></svg>
              <!-- MC -->
              <svg width="36" height="24" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#252525"/><circle cx="14" cy="12" r="6" fill="#EB001B"/><circle cx="22" cy="12" r="6" fill="#F79E1B"/><path d="M18 7.8A6 6 0 0 1 20.2 12 6 6 0 0 1 18 16.2 6 6 0 0 1 15.8 12 6 6 0 0 1 18 7.8Z" fill="#FF5F00"/></svg>
              <!-- Amex -->
              <svg width="36" height="24" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#2557D6"/><text x="4" y="17" fill="white" font-size="9" font-family="Arial" font-weight="bold">AMEX</text></svg>
              <!-- Discover -->
              <svg width="36" height="24" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#F76F20"/><text x="3" y="17" fill="white" font-size="7.5" font-family="Arial" font-weight="bold">DISC</text></svg>
            </div>
          </div>
          <div id="stripe-card-number"></div>
        </div>
        <!-- Expiry + CVC -->
        <div class="grid grid-cols-2 gap-3 mb-3">
          <div>
            <label class="text-sm text-gray-600 font-medium mb-1 block">Expiration date</label>
            <div id="stripe-card-expiry"></div>
          </div>
          <div>
            <label class="text-sm text-gray-600 font-medium mb-1 block">Security code</label>
            <div id="stripe-card-cvc"></div>
          </div>
        </div>
        <!-- Country -->
        <div class="mb-6">
          <label class="text-sm text-gray-600 font-medium mb-1 block">Country</label>
          <select id="country" class="pay-input" style="appearance:auto;">
            <option value="NG" selected>Nigeria</option>
            <option value="US">United States</option>
            <option value="GB">United Kingdom</option>
            <option value="CA">Canada</option>
            <option value="AU">Australia</option>
            <option value="GH">Ghana</option>
            <option value="KE">Kenya</option>
            <option value="ZA">South Africa</option>
            <option value="IN">India</option>
            <option value="DE">Germany</option>
            <option value="FR">France</option>
          </select>
        </div>

        <!-- Error message -->
        <div id="payment-error" class="text-red-500 text-sm mb-3" style="display:none;"></div>

        <!-- Purchase button -->
        <button type="submit" class="purchase-btn mb-4" id="submit-btn">PURCHASE</button>

        <div class="divider mb-4">or</div>

        <!-- PayPal -->
        <button type="button" id="paypal-btn" class="paypal-btn mb-6">
          <svg width="80" height="20" viewBox="0 0 80 20" fill="none">
            <text x="0" y="16" fill="white" font-size="15" font-family="Arial" font-weight="bold" font-style="italic">PayPal</text>
          </svg>
        </button>

        <div class="text-center">
          <a href="/privacy.php" class="text-xs text-gray-400 hover:underline border border-gray-200 rounded-full px-4 py-1.5">Privacy Policy</a>
        </div>
      </form>
    </div>
    <!-- end payment section -->

  </div>
</div>

<!-- ═══════════════════════════════ MOBILE ═══════════════════════════════ -->
<div class="md:hidden">
  <div class="mobile-bg-fixed"></div>
  <div class="mobile-scroll-layer">
    <!-- Hero text overlay -->
    <div class="mobile-hero-text">
      <h1 class="font-serif-display font-bold text-3xl text-white text-center leading-tight mb-1">
        Bomaswellness
      </h1>
      <p class="text-white/80 text-sm text-center">
        God gave us everything we need to heal. I'll show you how to use it.
      </p>
    </div>
    <!-- Content sheet -->
    <div class="mobile-cards-bg">
      <a href="javascript:history.back()" class="back-link mb-4 inline-flex">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back
      </a>
      <!-- Product image -->
      <?php if ($image_url): ?>
        <div class="product-image-wrap mb-5 rounded-2xl overflow-hidden">
          <img src="<?= $image_url ?>" alt="<?= $title ?>" class="w-full object-cover" style="max-height:260px;" />
        </div>
      <?php endif; ?>
      <!-- Info -->
      <h1 class="font-serif-display font-bold text-2xl text-gray-900 mb-1"><?= $title ?></h1>
      <?php if ($subtitle): ?>
        <p class="text-green-700 font-medium text-xs uppercase tracking-wide mb-2"><?= $subtitle ?></p>
      <?php endif; ?>
      <p class="text-2xl font-bold text-gray-900 mb-4">$<?= $price ?></p>
      <?php if ($description): ?>
        <div class="text-gray-700 text-sm leading-relaxed mb-6">
          <?= nl2br(htmlspecialchars($description)) ?>
        </div>
      <?php endif; ?>

      <!-- Payment form (same form, mobile clone) -->
      <div class="bg-white rounded-2xl shadow-sm p-6">
        <div id="success-banner-mobile" class="hidden bg-green-50 border border-green-200 rounded-xl p-4 mb-5">
          <p class="text-green-800 font-semibold">🎉 Payment successful!</p>
          <p class="text-green-700 text-sm mt-1">Thank you! Check your email<?= $downloadable ? ' for your download link' : '' ?>.</p>
        </div>
        <h2 class="font-semibold text-gray-900 text-lg text-center mb-5"><?= $btn_text ?></h2>
        <form id="payment-form-mobile" autocomplete="on">
          <input type="text" placeholder="Enter your name" class="pay-input mb-3" id="m-name" required autocomplete="name" />
          <input type="email" placeholder="Enter your email" class="pay-input mb-4" id="m-email" required autocomplete="email" />
          <div class="checkbox-wrap mb-5">
            <input type="checkbox" id="m-terms" required />
            <label for="m-terms" class="text-sm text-gray-600 cursor-pointer">
              I understand and agree to the <a href="/terms.php" class="underline font-semibold text-gray-800">Terms &amp; Conditions</a>.
            </label>
          </div>
          <div class="total-row mb-4">
            <span class="font-semibold text-gray-900">Total :</span>
            <div class="total-dots"></div>
            <span class="font-bold text-gray-900">US$<?= $price ?></span>
          </div>
          <div class="mb-3">
            <div class="flex items-center justify-between mb-1">
              <label class="text-sm text-gray-600 font-medium">Card number</label>
              <div class="card-brands">
                <svg width="32" height="22" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#1A1F71"/><path d="M14.5 16H12.3L13.8 8H16L14.5 16ZM10.7 8L8.6 13.4L8.3 12L7.4 8.8C7.2 8.2 6.8 8 6.3 8H2.6L2.5 8.2C3.4 8.4 4.5 8.8 5.1 9.2L7 16H9.3L12.9 8H10.7ZM27.4 8H25.5L22.3 16H24.5L24.9 14.9H27.7L27.9 16H30L27.4 8ZM25.5 13.2L26.7 9.9L27.3 13.2H25.5ZM21.5 10.1L21.8 8.2C21.2 8 20.4 7.9 19.5 7.9C17.5 7.9 16.1 9 16.1 10.5C16.1 11.7 17.2 12.3 18 12.8C18.8 13.3 19.1 13.6 19.1 14C19.1 14.7 18.3 15 17.5 15C16.6 15 16 14.9 15.3 14.6L15 16.4C15.7 16.7 16.6 16.8 17.5 16.8C19.7 16.8 21 15.7 21 14.1C21 12.4 19.3 11.8 18.5 11.3C17.8 10.9 17.5 10.7 17.5 10.2C17.5 9.8 17.9 9.4 18.8 9.4C19.5 9.4 20.1 9.5 20.6 9.7L21.5 10.1Z" fill="white"/></svg>
                <svg width="32" height="22" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#252525"/><circle cx="14" cy="12" r="6" fill="#EB001B"/><circle cx="22" cy="12" r="6" fill="#F79E1B"/><path d="M18 7.8A6 6 0 0 1 20.2 12 6 6 0 0 1 18 16.2 6 6 0 0 1 15.8 12 6 6 0 0 1 18 7.8Z" fill="#FF5F00"/></svg>
                <svg width="32" height="22" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#2557D6"/><text x="4" y="17" fill="white" font-size="9" font-family="Arial" font-weight="bold">AMEX</text></svg>
                <svg width="32" height="22" viewBox="0 0 36 24" fill="none"><rect width="36" height="24" rx="4" fill="#F76F20"/><text x="3" y="17" fill="white" font-size="7.5" font-family="Arial" font-weight="bold">DISC</text></svg>
              </div>
            </div>
            <div id="stripe-card-number-m"></div>
          </div>
          <div class="grid grid-cols-2 gap-3 mb-3">
            <div>
              <label class="text-xs text-gray-500 mb-1 block">Expiration date</label>
              <div id="stripe-card-expiry-m"></div>
            </div>
            <div>
              <label class="text-xs text-gray-500 mb-1 block">Security code</label>
              <div id="stripe-card-cvc-m"></div>
            </div>
          </div>
          <div class="mb-5">
            <label class="text-xs text-gray-500 mb-1 block">Country</label>
            <select id="m-country" class="pay-input" style="appearance:auto;">
              <option value="NG" selected>Nigeria</option>
              <option value="US">United States</option>
              <option value="GB">United Kingdom</option>
              <option value="CA">Canada</option>
              <option value="AU">Australia</option>
              <option value="GH">Ghana</option>
              <option value="KE">Kenya</option>
              <option value="ZA">South Africa</option>
            </select>
          </div>
          <div id="payment-error-m" class="text-red-500 text-sm mb-3" style="display:none;"></div>
          <button type="submit" class="purchase-btn mb-3" id="submit-btn-m">PURCHASE</button>
          <div class="divider mb-3">or</div>
          <button type="button" id="paypal-btn-m" class="paypal-btn mb-5">
            <svg width="70" height="18" viewBox="0 0 80 20" fill="none">
              <text x="0" y="16" fill="white" font-size="15" font-family="Arial" font-weight="bold" font-style="italic">PayPal</text>
            </svg>
          </button>
          <div class="text-center">
            <a href="/privacy.php" class="text-xs text-gray-400 hover:underline border border-gray-200 rounded-full px-4 py-1.5">Privacy Policy</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// ── Replace with your real Stripe publishable key ──
const STRIPE_PK = 'pk_test_YOUR_STRIPE_PUBLISHABLE_KEY';
const PRODUCT_ID = <?= (int)$product['id'] ?>;
const AMOUNT_CENTS = <?= $price_cents ?>;

const stripe = Stripe(STRIPE_PK);
const appearance = { theme: 'stripe', variables: { colorPrimary: '#4a7c59', borderRadius: '12px', fontFamily: 'Inter, sans-serif' } };

// ── Desktop card elements ──
const elementsD = stripe.elements({ appearance });
const cardNumberD   = elementsD.create('cardNumber', { placeholder: '1234 1234 1234 1234', style: { base: { fontSize: '15px', color: '#1a1a1a', '::placeholder': { color: '#bbb' } } } });
const cardExpiryD   = elementsD.create('cardExpiry', { placeholder: 'MM / YY', style: { base: { fontSize: '15px', color: '#1a1a1a', '::placeholder': { color: '#bbb' } } } });
const cardCvcD      = elementsD.create('cardCvc',    { placeholder: 'CVC',     style: { base: { fontSize: '15px', color: '#1a1a1a', '::placeholder': { color: '#bbb' } } } });
cardNumberD.mount('#stripe-card-number');
cardExpiryD.mount('#stripe-card-expiry');
cardCvcD.mount('#stripe-card-cvc');

// ── Mobile card elements ──
const elementsM = stripe.elements({ appearance });
const cardNumberM   = elementsM.create('cardNumber', { placeholder: '1234 1234 1234 1234', style: { base: { fontSize: '15px', color: '#1a1a1a', '::placeholder': { color: '#bbb' } } } });
const cardExpiryM   = elementsM.create('cardExpiry', { placeholder: 'MM / YY', style: { base: { fontSize: '15px', color: '#1a1a1a', '::placeholder': { color: '#bbb' } } } });
const cardCvcM      = elementsM.create('cardCvc',    { placeholder: 'CVC',     style: { base: { fontSize: '15px', color: '#1a1a1a', '::placeholder': { color: '#bbb' } } } });
cardNumberM.mount('#stripe-card-number-m');
cardExpiryM.mount('#stripe-card-expiry-m');
cardCvcM.mount('#stripe-card-cvc-m');

// ── Submit handler (shared logic) ──
async function handlePayment({ nameEl, emailEl, cardEl, errEl, btnEl, successEl }) {
  const name  = nameEl.value.trim();
  const email = emailEl.value.trim();
  if (!name || !email) { showError(errEl, 'Please fill in your name and email.'); return; }

  btnEl.disabled = true;
  btnEl.textContent = 'Processing…';
  showError(errEl, '');

  try {
    // 1. Create PaymentIntent on server
    const res = await fetch('/api/create-payment-intent.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ product_id: PRODUCT_ID, name, email }),
    });
    const { client_secret, error: serverErr } = await res.json();
    if (serverErr) { showError(errEl, serverErr); btnEl.disabled = false; btnEl.textContent = 'PURCHASE'; return; }

    // 2. Confirm payment
    const { paymentIntent, error } = await stripe.confirmCardPayment(client_secret, {
      payment_method: { card: cardEl, billing_details: { name, email } }
    });

    if (error) {
      showError(errEl, error.message);
      btnEl.disabled = false;
      btnEl.textContent = 'PURCHASE';
    } else if (paymentIntent.status === 'succeeded') {
      successEl.classList.add('active');
      document.getElementById('payment-form')?.classList.add('hidden');
      document.getElementById('payment-form-mobile')?.classList.add('hidden');
      successEl.scrollIntoView({ behavior: 'smooth' });
    }
  } catch (err) {
    showError(errEl, 'Network error. Please try again.');
    btnEl.disabled = false;
    btnEl.textContent = 'PURCHASE';
  }
}

function showError(el, msg) {
  el.textContent = msg;
  el.style.display = msg ? 'block' : 'none';
}

// Desktop form
document.getElementById('payment-form')?.addEventListener('submit', async e => {
  e.preventDefault();
  await handlePayment({
    nameEl: document.getElementById('buyer-name'),
    emailEl: document.getElementById('buyer-email'),
    cardEl: cardNumberD,
    errEl: document.getElementById('payment-error'),
    btnEl: document.getElementById('submit-btn'),
    successEl: document.getElementById('success-banner'),
  });
});

// Mobile form
document.getElementById('payment-form-mobile')?.addEventListener('submit', async e => {
  e.preventDefault();
  await handlePayment({
    nameEl: document.getElementById('m-name'),
    emailEl: document.getElementById('m-email'),
    cardEl: cardNumberM,
    errEl: document.getElementById('payment-error-m'),
    btnEl: document.getElementById('submit-btn-m'),
    successEl: document.getElementById('success-banner-mobile'),
  });
});

// PayPal — redirect to PayPal checkout (replace URL with your PayPal link)
const PAYPAL_URL = '<?= addslashes($btn_link) ?>';
document.getElementById('paypal-btn')?.addEventListener('click', () => window.location.href = PAYPAL_URL);
document.getElementById('paypal-btn-m')?.addEventListener('click', () => window.location.href = PAYPAL_URL);
</script>
</body>
</html>