<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TrendMallz Preview</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config={theme:{extend:{colors:{obsidian:{DEFAULT:'#0A0A0A',50:'#1a1a1a',100:'#141414',200:'#0f0f0f'},citrine:{DEFAULT:'#E2FF00',dark:'#c8e000',light:'#f0ff66'},charcoal:{DEFAULT:'#1A1A1A',light:'#262626',lighter:'#333333',border:'#2a2a2a'}},fontFamily:{display:['"Space Grotesk"','sans-serif'],body:['"Inter"','sans-serif']}}}}
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
body{font-family:'Inter',sans-serif;background:#0A0A0A;color:#fff;margin:0}
h1,h2,h3,h4,h5,h6,.font-display{font-family:'Space Grotesk',sans-serif}
::selection{background:#E2FF00;color:#000}
::-webkit-scrollbar{width:8px}
::-webkit-scrollbar-track{background:#0A0A0A}
::-webkit-scrollbar-thumb{background:#262626;border-radius:4px}
.line-clamp-1{overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical}
.line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.hero-gradient{background:linear-gradient(to top,#0A0A0A 0%,rgba(10,10,10,.7) 40%,rgba(10,10,10,.3) 100%)}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
@keyframes slideUp{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)}}
.anim-up{animation:slideUp .7s cubic-bezier(.16,1,.3,1) forwards;opacity:0}
.anim-d1{animation-delay:.1s}.anim-d2{animation-delay:.2s}.anim-d3{animation-delay:.3s}.anim-d4{animation-delay:.4s}.anim-d5{animation-delay:.5s}
.toast{animation:slideIn .3s ease,fadeOut .3s ease 2.7s forwards}
@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}
@keyframes fadeOut{from{opacity:1}to{opacity:0}}
</style>
</head>
<body class="min-h-screen bg-obsidian text-white antialiased">

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-obsidian/80 backdrop-blur-xl border-b border-charcoal-border">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-center justify-between h-16 sm:h-20">
      <a href="#" class="font-display font-bold text-xl sm:text-2xl tracking-tight"><span class="text-citrine">Trend</span><span>Mallz</span></a>
      <div class="hidden md:flex items-center gap-8">
        <a href="#" class="text-sm font-medium text-citrine transition-colors">Home</a>
        <a href="#shop" class="text-sm font-medium text-neutral-400 hover:text-citrine transition-colors">Shop</a>
        <a href="#brands" class="text-sm font-medium text-neutral-400 hover:text-citrine transition-colors">Brands</a>
        <a href="#vendor" class="text-sm font-medium text-neutral-400 hover:text-citrine transition-colors">Sell</a>
      </div>
      <div class="flex items-center gap-2 sm:gap-4">
        <button class="p-2 text-neutral-400 hover:text-white transition-colors"><i data-lucide="search" class="w-5 h-5"></i></button>
        <button class="p-2 text-neutral-400 hover:text-white transition-colors"><i data-lucide="heart" class="w-5 h-5"></i></button>
        <button onclick="showToast('Your bag is empty')" class="p-2 text-neutral-400 hover:text-white transition-colors relative">
          <i data-lucide="shopping-bag" class="w-5 h-5"></i>
          <span class="absolute -top-0.5 -right-0.5 bg-citrine text-black text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">3</span>
        </button>
        <button class="flex items-center gap-2 p-1.5 rounded-full bg-charcoal hover:bg-charcoal-light transition-colors">
          <div class="w-7 h-7 rounded-full bg-citrine/20 text-citrine flex items-center justify-center text-xs font-bold">E</div>
          <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-neutral-500 hidden sm:block"></i>
        </button>
        <button class="md:hidden p-2 text-neutral-400 hover:text-white"><i data-lucide="menu" class="w-5 h-5"></i></button>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="relative h-[85vh] min-h-[600px] flex items-end overflow-hidden">
  <img src="https://picsum.photos/seed/dark-fashion-hero-77/1920/1080" alt="Hero" class="absolute inset-0 w-full h-full object-cover opacity-60 scale-105" style="animation:kenBurns 25s ease-in-out infinite alternate">
  <div class="hero-gradient absolute inset-0"></div>
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_80%,rgba(226,255,0,0.04),transparent_60%)]"></div>
  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 pb-16 sm:pb-24 w-full">
    <div class="max-w-2xl">
      <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/5 backdrop-blur-sm border border-white/10 rounded-full mb-6 anim-up">
        <span class="w-2 h-2 rounded-full bg-citrine animate-pulse"></span>
        <span class="text-xs font-medium text-neutral-300 tracking-wider uppercase">New Season Drop</span>
      </div>
      <h1 class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tighter leading-[0.9] anim-up anim-d1">
        Fashion<br><span class="text-citrine">Without</span><br>Borders
      </h1>
      <p class="mt-6 text-lg text-neutral-400 max-w-md leading-relaxed anim-up anim-d2">Discover unique pieces from Africa's most talented independent fashion brands.</p>
      <div class="flex flex-wrap gap-4 mt-8 anim-up anim-d3">
        <a href="#shop" class="inline-flex items-center gap-2 px-8 py-4 bg-citrine text-obsidian font-semibold rounded-xl hover:bg-citrine-dark transition-colors duration-200 text-sm uppercase tracking-wider">Shop Now <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        <a href="#brands" class="inline-flex items-center gap-2 px-8 py-4 bg-white/5 border border-white/10 text-white font-medium rounded-xl hover:bg-white/10 transition-colors duration-200 text-sm uppercase tracking-wider backdrop-blur-sm">Explore Brands</a>
      </div>
    </div>
  </div>
  <!-- Scroll indicator -->
  <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 anim-up anim-d5">
    <span class="text-[10px] uppercase tracking-[0.2em] text-neutral-600">Scroll</span>
    <div class="w-px h-8 bg-gradient-to-b from-neutral-600 to-transparent"></div>
  </div>
</section>
<style>@keyframes kenBurns{0%{transform:scale(1)}100%{transform:scale(1.08)}}</style>

<!-- STATS BAR -->
<section class="border-y border-charcoal-border bg-charcoal/30">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
    <div><div class="text-2xl font-bold font-display text-citrine">200+</div><div class="text-xs text-neutral-500 mt-1 uppercase tracking-wider">Brands</div></div>
    <div><div class="text-2xl font-bold font-display">5K+</div><div class="text-xs text-neutral-500 mt-1 uppercase tracking-wider">Products</div></div>
    <div><div class="text-2xl font-bold font-display">50K+</div><div class="text-xs text-neutral-500 mt-1 uppercase tracking-wider">Customers</div></div>
    <div><div class="text-2xl font-bold font-display">₦250M+</div><div class="text-xs text-neutral-500 mt-1 uppercase tracking-wider">GMV</div></div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="py-20 sm:py-24" id="shop">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-end justify-between mb-10">
      <div>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Shop by Category</h2>
        <p class="text-neutral-500 mt-2">Find your perfect style</p>
      </div>
      <a href="#" class="hidden sm:inline-flex items-center gap-1 text-sm text-citrine hover:text-citrine-light transition-colors">View All <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
      <a href="#" class="group relative aspect-[3/4] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/catstreetwear/400/530" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5"><h3 class="font-display font-semibold text-lg sm:text-xl">Streetwear</h3></div>
      </a>
      <a href="#" class="group relative aspect-[3/4] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/catafricanwear/400/530" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5"><h3 class="font-display font-semibold text-lg sm:text-xl">African Wear</h3></div>
      </a>
      <a href="#" class="group relative aspect-[3/4] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/cateveninggown/400/530" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5"><h3 class="font-display font-semibold text-lg sm:text-xl">Evening Wear</h3></div>
      </a>
      <a href="#" class="group relative aspect-[3/4] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/catfootwear2/400/530" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5"><h3 class="font-display font-semibold text-lg sm:text-xl">Footwear</h3></div>
      </a>
    </div>
  </div>
</section>

<!-- TRENDING PRODUCTS -->
<section class="py-20 sm:py-24 bg-charcoal/30" id="trending">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-end justify-between mb-10">
      <div>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Trending Now</h2>
        <p class="text-neutral-500 mt-2">What everyone's adding to their bag</p>
      </div>
      <a href="#" class="hidden sm:inline-flex items-center gap-1 text-sm text-citrine hover:text-citrine-light transition-colors">See All <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-5" id="product-grid">
    </div>
  </div>
</section>

<!-- FEATURED BRANDS -->
<section class="py-20 sm:py-24" id="brands">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex items-end justify-between mb-10">
      <div>
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight">Featured Brands</h2>
        <p class="text-neutral-500 mt-2">Curated labels shaping African fashion</p>
      </div>
      <a href="#" class="hidden sm:inline-flex items-center gap-1 text-sm text-citrine hover:text-citrine-light transition-colors">All Brands <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <a href="#" class="group relative aspect-[4/5] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/noxbanner/600/750" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-5">
          <div class="flex items-center gap-3 mb-2">
            <img src="https://picsum.photos/seed/noxlogo/80/80" alt="" class="w-10 h-10 rounded-full border-2 border-white/20 object-cover">
            <div><h3 class="font-display font-semibold text-lg">NOX Apparel</h3><p class="text-xs text-neutral-400">45 products</p></div>
          </div>
          <p class="text-xs text-neutral-500 line-clamp-2">Premium streetwear rooted in Lagos culture. Bold cuts, fearless designs.</p>
        </div>
      </a>
      <a href="#" class="group relative aspect-[4/5] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/luxebanner/600/750" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-5">
          <div class="flex items-center gap-3 mb-2">
            <img src="https://picsum.photos/seed/luxelogo/80/80" alt="" class="w-10 h-10 rounded-full border-2 border-white/20 object-cover">
            <div><h3 class="font-display font-semibold text-lg">LuxeAfrika</h3><p class="text-xs text-neutral-400">38 products</p></div>
          </div>
          <p class="text-xs text-neutral-500 line-clamp-2">Contemporary African luxury fashion. Ankara reimagined.</p>
        </div>
      </a>
      <a href="#" class="group relative aspect-[4/5] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/urbanbanner/600/750" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-5">
          <div class="flex items-center gap-3 mb-2">
            <img src="https://picsum.photos/seed/urbanlogo/80/80" alt="" class="w-10 h-10 rounded-full border-2 border-white/20 object-cover">
            <div><h3 class="font-display font-semibold text-lg">Urban Suite</h3><p class="text-xs text-neutral-400">52 products</p></div>
          </div>
          <p class="text-xs text-neutral-500 line-clamp-2">Minimalist essentials for the modern professional.</p>
        </div>
      </a>
      <a href="#" class="group relative aspect-[4/5] rounded-2xl overflow-hidden">
        <img src="https://picsum.photos/seed/velvetbanner/600/750" alt="" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
        <div class="absolute bottom-0 left-0 right-0 p-5">
          <div class="flex items-center gap-3 mb-2">
            <img src="https://picsum.photos/seed/velvetlogo/80/80" alt="" class="w-10 h-10 rounded-full border-2 border-white/20 object-cover">
            <div><h3 class="font-display font-semibold text-lg">Velvet Threads</h3><p class="text-xs text-neutral-400">29 products</p></div>
          </div>
          <p class="text-xs text-neutral-500 line-clamp-2">Elegant evening wear and occasion dresses. Where luxury meets craftsmanship.</p>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-20 sm:py-24" id="vendor">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="relative rounded-3xl overflow-hidden">
      <img src="https://picsum.photos/seed/cta-luxury-dark/1400/500" alt="" class="absolute inset-0 w-full h-full object-cover opacity-40">
      <div class="absolute inset-0 bg-gradient-to-r from-obsidian via-obsidian/80 to-transparent"></div>
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_50%,rgba(226,255,0,0.03),transparent_50%)]"></div>
      <div class="relative z-10 px-8 sm:px-16 py-16 sm:py-20 max-w-xl">
        <h2 class="font-display text-3xl sm:text-4xl font-bold tracking-tight leading-tight">Got a Brand?<br><span class="text-citrine">Start Selling.</span></h2>
        <p class="mt-4 text-neutral-400 leading-relaxed">Join hundreds of African fashion brands reaching thousands of customers on TrendMallz. Low commissions, instant payouts.</p>
        <div class="flex flex-wrap gap-6 mt-6 text-sm text-neutral-500">
          <div class="flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 text-citrine"></i> 10% commission</div>
          <div class="flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 text-citrine"></i> Instant payout</div>
          <div class="flex items-center gap-2"><i data-lucide="check-circle" class="w-4 h-4 text-citrine"></i> Free setup</div>
        </div>
        <a href="#" class="inline-flex items-center gap-2 mt-8 px-8 py-4 bg-citrine text-obsidian font-semibold rounded-xl hover:bg-citrine-dark transition-colors text-sm uppercase tracking-wider">Apply Now <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-obsidian border-t border-charcoal-border mt-24">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">
      <div class="col-span-2 md:col-span-1">
        <a href="#" class="font-display font-bold text-2xl tracking-tight"><span class="text-citrine">Trend</span><span>Mallz</span></a>
        <p class="mt-4 text-sm text-neutral-500 leading-relaxed">Africa's premier multi-vendor fashion marketplace. Discover unique styles from independent brands.</p>
        <div class="flex gap-3 mt-6">
          <a href="#" class="w-9 h-9 rounded-full bg-charcoal hover:bg-charcoal-light flex items-center justify-center text-neutral-500 hover:text-citrine transition-colors"><i data-lucide="instagram" class="w-4 h-4"></i></a>
          <a href="#" class="w-9 h-9 rounded-full bg-charcoal hover:bg-charcoal-light flex items-center justify-center text-neutral-500 hover:text-citrine transition-colors"><i data-lucide="twitter" class="w-4 h-4"></i></a>
          <a href="#" class="w-9 h-9 rounded-full bg-charcoal hover:bg-charcoal-light flex items-center justify-center text-neutral-500 hover:text-citrine transition-colors"><i data-lucide="facebook" class="w-4 h-4"></i></a>
        </div>
      </div>
      <div>
        <h4 class="font-display font-semibold text-sm uppercase tracking-widest text-neutral-400 mb-4">Shop</h4>
        <ul class="space-y-3">
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">All Products</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Streetwear</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">African Wear</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Evening Wear</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Accessories</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-display font-semibold text-sm uppercase tracking-widest text-neutral-400 mb-4">Brands</h4>
        <ul class="space-y-3">
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">All Brands</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">NOX Apparel</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">LuxeAfrika</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Urban Suite</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Velvet Threads</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-display font-semibold text-sm uppercase tracking-widest text-neutral-400 mb-4">Support</h4>
        <ul class="space-y-3">
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Help Center</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Sell on TrendMallz</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Shipping Info</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Returns Policy</a></li>
          <li><a href="#" class="text-sm text-neutral-500 hover:text-citrine transition-colors">Privacy Policy</a></li>
        </ul>
      </div>
    </div>
    <div class="border-t border-charcoal-border mt-12 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p class="text-xs text-neutral-600">&copy; 2025 TrendMallz. All rights reserved.</p>
      <div class="flex items-center gap-4 text-xs text-neutral-600">
        <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-3 h-3"></i> Paystack Secured</span>
        <span class="flex items-center gap-1"><i data-lucide="lock" class="w-3 h-3"></i> SSL Encrypted</span>
      </div>
    </div>
  </div>
</footer>

<!-- Toast Container -->
<div id="toast-container" class="fixed top-24 right-4 z-[100] flex flex-col gap-2"></div>

<script>
lucide.createIcons();

// Products data
const products = [
  { name:'Obsidian Oversized Hoodie', brand:'NOX Apparel', price:18500, compare:22000, rating:4.5, reviews:12, img:'https://picsum.photos/seed/hoodie1/600/800', discount:16 },
  { name:'Midnight Velvet Gown', brand:'Velvet Threads', price:85000, compare:120000, rating:4.9, reviews:22, img:'https://picsum.photos/seed/gown1/600/800', discount:29 },
  { name:'Ankara Reimagined Blazer', brand:'LuxeAfrika', price:35000, compare:45000, rating:4.8, reviews:15, img:'https://picsum.photos/seed/blazer1/600/800', discount:22 },
  { name:'NOX Runner Pro', brand:'NOX Apparel', price:32000, compare:40000, rating:4.4, reviews:11, img:'https://picsum.photos/seed/runner1/600/800', discount:20 },
  { name:'Essential Linen Shirt', brand:'Urban Suite', price:15000, compare:19000, rating:4.3, reviews:20, img:'https://picsum.photos/seed/linen1/600/800', discount:21 },
  { name:'Minimalist Leather Watch', brand:'Urban Suite', price:28000, compare:35000, rating:4.6, reviews:18, img:'https://picsum.photos/seed/watch1/600/800', discount:20 },
  { name:'Adire Maxi Dress', brand:'LuxeAfrika', price:28000, compare:35000, rating:4.6, reviews:10, img:'https://picsum.photos/seed/adire1/600/800', discount:20 },
  { name:'Graphic Print Tee', brand:'NOX Apparel', price:9500, compare:12000, rating:4.2, reviews:25, img:'https://picsum.photos/seed/tee1/600/800', discount:21 },
];

function fmt(n){ return '₦'+n.toLocaleString('en-NG'); }

function stars(r, s='w-3 h-3'){
  let h='';
  for(let i=1;i<=5;i++){
    if(i<=Math.floor(r)) h+=`<svg class="${s} text-yellow-400 fill-yellow-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
    else if(i-0.5<=r) h+=`<svg class="${s} text-yellow-400" viewBox="0 0 20 20"><defs><linearGradient id="h${r}"><stop offset="50%" stop-color="currentColor"/><stop offset="50%" stop-color="#262626"/></linearGradient></defs><path fill="url(#h${r})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
    else h+=`<svg class="${s} text-neutral-700" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
  }
  return h;
}

// Render products
const grid = document.getElementById('product-grid');
grid.innerHTML = products.map(p => `
  <a href="#" class="group" onclick="event.preventDefault(); showToast('Product detail page — available in the PHP build')">
    <div class="relative aspect-[3/4] rounded-2xl overflow-hidden bg-charcoal">
      <img src="${p.img}" alt="${p.name}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
      <span class="absolute top-3 left-3 px-2.5 py-1 bg-citrine text-black text-xs font-bold rounded-lg">-${p.discount}%</span>
      <button onclick="event.preventDefault(); event.stopPropagation(); this.querySelector('svg').classList.toggle('text-red-500'); this.querySelector('svg').classList.toggle('fill-red-500'); showToast('Toggled wishlist','info')"
              class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/50 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
        <svg class="w-4 h-4 text-white transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      </button>
      <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-3">
        <span class="px-5 py-2 bg-citrine text-black text-xs font-bold rounded-lg uppercase tracking-wider">Quick View</span>
      </div>
    </div>
    <div class="mt-3 space-y-1">
      <p class="text-xs text-neutral-500">${p.brand}</p>
      <h3 class="text-sm font-medium line-clamp-1 group-hover:text-citrine transition-colors">${p.name}</h3>
      <div class="flex items-center gap-2">
        <span class="text-sm font-semibold">${fmt(p.price)}</span>
        <span class="text-xs text-neutral-600 line-through">${fmt(p.compare)}</span>
      </div>
      <div class="flex items-center gap-1">${stars(p.rating)}<span class="text-xs text-neutral-600">(${p.reviews})</span></div>
    </div>
  </a>
`).join('');

function showToast(msg, type='success'){
  const c=document.getElementById('toast-container');
  const colors={success:'bg-citrine text-black',error:'bg-red-500 text-white',info:'bg-charcoal-light text-white border border-charcoal-border'};
  const t=document.createElement('div');
  t.className=`toast px-5 py-3 rounded-xl text-sm font-medium shadow-2xl ${colors[type]||colors.info}`;
  t.textContent=msg;
  c.appendChild(t);
  setTimeout(()=>t.remove(),3000);
}

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{
    const t=document.querySelector(a.getAttribute('href'));
    if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'start'});}
  });
});

// Navbar bg on scroll
window.addEventListener('scroll',()=>{
  const nav=document.querySelector('nav');
  if(window.scrollY>50) nav.classList.add('border-b','border-charcoal-border');
});
</script>
</body>
</html>
