<?php
require __DIR__ . '/includes/app.php';
rgcEnforcePublicAccess();
$pageTitle = 'Home | Redeemed Gospel Church Eldoret';
$sermons = rgcLoadJson('sermons.json', []);
$events = rgcLoadJson('events.json', []);
$ministries = rgcLoadJson('ministries.json', []);
$projects = rgcLoadJson('projects.json', []);
$testimonials = rgcLoadJson('testimonials.json', []);
$gallery = rgcLoadJson('gallery.json', []);
require __DIR__ . '/includes/header.php';
?>

<div id="chatDock" style="position:fixed;top:20px;right:20px;z-index:100000;">
  <button id="chatOpen" style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:9999px;border:1px solid rgba(255,255,255,0.25);background:rgba(255,255,255,0.18);backdrop-filter:blur(10px);color:#fff;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,.25)">
    <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
    <span>Chat</span>
  </button>
  <form id="chatPanel" method="post" action="/redeemed-gospel-church/chat.php" style="display:none;margin-top:10px;width:320px;border-radius:16px;border:1px solid rgba(255,255,255,0.25);background:rgba(255,255,255,0.9);backdrop-filter:blur(12px);box-shadow:0 16px 40px rgba(0,0,0,.25);padding:14px;">
    <?php echo rgcCsrfField('public_chat'); ?>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
      <p style="color:#0f172a;font-weight:700;">Chat with us</p>
      <button id="chatClose" type="button" style="border:0;background:transparent;color:#334155;font-size:18px;line-height:1;">&times;</button>
    </div>
    <?php if (!rgcPublicUser()): ?>
      <input name="name" class="form-input mb-2" placeholder="Your name">
      <input name="email" type="email" class="form-input mb-2" placeholder="Email (optional)">
    <?php endif; ?>
    <textarea name="message" class="form-input form-textarea mb-2" placeholder="Type your message..." required></textarea>
    <div style="display:flex;align-items:center;justify-content:space-between;">
      <button class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Send</button>
      <a id="chatWaLink" class="text-sm text-indigo-700" target="_blank">WhatsApp</a>
    </div>
  </form>
</div>

<!-- Hero Slider Section -->
<section class="relative overflow-hidden bg-brand-900 min-h-[75vh] flex items-center">
  <!-- Slider Container -->
  <div id="heroSlider" class="absolute inset-0">
    <!-- Slide 1 -->
    <div class="hero-slide active absolute inset-0 flex items-center z-30">
      <div class="absolute inset-0 bg-gradient-to-r from-brand-900 via-brand-900/95 to-brand-800/80"></div>
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-brand-500/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-brand-600/20 rounded-full blur-3xl"></div>
      </div>
      <div class="max-w-6xl mx-auto px-4 py-20 relative z-10 w-full">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-black/35 border border-white/35 text-white text-sm font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-brand-400 animate-pulse"></span>
            Welcome to RGC Eldoret
          </div>
          
          <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6 text-white">
            Experience <span class="text-gradient">God's Love</span> <br class="hidden md:block">In Eldoret
          </h1>
          
          <p class="text-lg md:text-xl text-white mb-8 max-w-2xl leading-relaxed drop-shadow-[0_2px_10px_rgba(0,0,0,0.45)]">
            <?php echo htmlspecialchars($church['mission']); ?>
          </p>
          
          <div class="flex flex-wrap gap-4">
            <a href="/redeemed-gospel-church/contact.php" class="btn btn-primary text-base px-8 py-3.5">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
              Send Prayer Request
            </a>
            <a href="/redeemed-gospel-church/sermons.php" class="btn btn-secondary text-base px-8 py-3.5">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
              </svg>
              Watch Sermons
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Slide 2 - About Church -->
    <div class="hero-slide absolute inset-0 flex items-center opacity-0 z-30" style="visibility: hidden;">
      <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-brand-900/90 to-brand-800/80"></div>
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 right-20 w-96 h-96 bg-brand-400/10 rounded-full blur-3xl"></div>
      </div>
      <div class="max-w-6xl mx-auto px-4 py-20 relative z-10 w-full">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-black/35 border border-white/35 text-white text-sm font-semibold mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            Since 1995
          </div>
          
          <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6 text-white">
            A Church Built for <span class="text-brand-200">Christ's Glory</span>
          </h1>
          
          <p class="text-lg md:text-xl text-white mb-8 max-w-2xl leading-relaxed drop-shadow-[0_2px_10px_rgba(0,0,0,0.45)]">
            A beacon of spiritual influence in Eldoret, Kenya - growing through evangelistic crusades and the power of the Gospel.
          </p>
          
          <div class="flex flex-wrap gap-4">
            <a href="/redeemed-gospel-church/about.php" class="btn btn-primary text-base px-8 py-3.5">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              Learn Our History
            </a>
            <a href="/redeemed-gospel-church/ministries.php" class="btn btn-secondary text-base px-8 py-3.5">
              Our Ministries
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Slide 3 - Join Us -->
    <div class="hero-slide absolute inset-0 flex items-center opacity-0 z-30" style="visibility: hidden;">
      <div class="absolute inset-0 bg-gradient-to-r from-brand-800 via-brand-900/95 to-slate-900/90"></div>
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-brand-500/15 rounded-full blur-3xl"></div>
      </div>
      <div class="max-w-6xl mx-auto px-4 py-20 relative z-10 w-full">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-black/35 border border-white/35 text-white text-sm font-semibold mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Sunday Service: 9:00 AM
          </div>
          
          <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6 text-white">
            Join Us for <span class="text-gradient">Worship</span>
          </h1>
          
          <p class="text-lg md:text-xl text-white mb-8 max-w-2xl leading-relaxed drop-shadow-[0_2px_10px_rgba(0,0,0,0.45)]">
            Be part of a community that believes in the Gospel's power to redeem, restore, and renew individuals, families, and communities.
          </p>
          
          <div class="flex flex-wrap gap-4">
            <a href="/redeemed-gospel-church/contact.php" class="btn btn-primary text-base px-8 py-3.5">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
              Contact Us
            </a>
            <a href="/redeemed-gospel-church/events.php" class="btn btn-secondary text-base px-8 py-3.5">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              View Events
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Slider Controls -->
  <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 flex items-center gap-3">
    <button class="hero-dot w-3 h-3 rounded-full bg-brand-400 transition-all" data-slide="0"></button>
    <button class="hero-dot w-3 h-3 rounded-full bg-white/70 transition-all" data-slide="1"></button>
    <button class="hero-dot w-3 h-3 rounded-full bg-white/70 transition-all" data-slide="2"></button>
  </div>

  <button class="hero-prev absolute left-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full bg-black/50 hover:bg-black/70 backdrop-blur-sm flex items-center justify-center transition-all border border-white/20">
    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
  </button>

  <button class="hero-next absolute right-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-full bg-black/50 hover:bg-black/70 backdrop-blur-sm flex items-center justify-center transition-all border border-white/20">
    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
  </button>
</section>

<!-- Stats Bar -->
<section class="bg-brand-900 py-4">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
      <div class="text-white">
        <div class="font-display text-2xl md:text-3xl font-bold text-gradient">25+</div>
        <div class="text-white/70 text-xs md:text-sm">Years of Ministry</div>
      </div>
      <div class="text-white">
        <div class="font-display text-2xl md:text-3xl font-bold text-gradient"><?php echo count($ministries); ?></div>
        <div class="text-white/70 text-xs md:text-sm">Ministries</div>
      </div>
      <div class="text-white">
        <div class="font-display text-2xl md:text-3xl font-bold text-gradient"><?php echo count($projects); ?></div>
        <div class="text-white/70 text-xs md:text-sm">Outreach Projects</div>
      </div>
      <div class="text-white">
        <div class="font-display text-2xl md:text-3xl font-bold text-gradient"><?php echo count($sermons); ?></div>
        <div class="text-white/70 text-xs md:text-sm">Sermons</div>
      </div>
    </div>
  </div>
</section>

<!-- Gallery Section -->
<section class="section-padding bg-pattern">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex items-end justify-between mb-8">
      <div>
        <h2 class="section-heading text-2xl md:text-3xl font-display font-bold text-slate-800">Church Gallery</h2>
        <p class="text-slate-500 mt-2">Moments of worship and fellowship</p>
      </div>
      <span class="hidden md:block text-sm text-slate-400">Swipe to explore →</span>
    </div>
    
    <div class="slider-track flex gap-5 overflow-x-auto pb-4">
      <?php foreach ($gallery as $index => $item): ?>
      <article class="slider-item min-w-[280px] md:min-w-[360px] gallery-item card animate-fade-in-up" style="animation-delay: <?php echo $index * 100; ?>ms">
        <div class="img-zoom-hover">
          <img
            src="<?php echo htmlspecialchars($item['image']); ?>"
            alt="<?php echo htmlspecialchars($item['caption']); ?>"
            class="w-full h-56 md:h-64 object-cover gallery-trigger"
            data-gallery-index="<?php echo $index; ?>"
            data-gallery-src="<?php echo htmlspecialchars($item['image']); ?>"
            data-gallery-caption="<?php echo htmlspecialchars($item['caption']); ?>"
            role="button"
            tabindex="0"
          >
        </div>
        <div class="p-5">
          <div class="flex items-center gap-2 text-brand-600 text-xs font-medium uppercase tracking-wider">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Gallery
          </div>
          <p class="font-medium text-slate-800 mt-2"><?php echo htmlspecialchars($item['caption']); ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div id="galleryLightbox" class="gallery-lightbox" aria-hidden="true" role="dialog" aria-label="Gallery image viewer">
  <div class="gallery-lightbox__backdrop" data-close-lightbox="true"></div>
  <div class="gallery-lightbox__content" role="document">
    <div class="gallery-lightbox__rings" aria-hidden="true"></div>
    <button class="gallery-lightbox__close" type="button" aria-label="Close gallery viewer">
      <span aria-hidden="true">&times;</span>
    </button>
    <div id="galleryLightboxOrbit" class="gallery-lightbox__orbit" aria-hidden="true"></div>
    <figure class="gallery-lightbox__figure">
      <img id="galleryLightboxImage" src="" alt="">
      <figcaption id="galleryLightboxCaption"></figcaption>
    </figure>
    <div id="galleryLightboxThumbs" class="gallery-lightbox__thumbs" aria-label="Gallery thumbnails"></div>
    <div class="gallery-lightbox__controls">
      <button class="gallery-lightbox__nav gallery-lightbox__nav--prev" type="button" aria-label="Previous image">
        <span aria-hidden="true">&#10094;</span>
      </button>
      <button class="gallery-lightbox__nav gallery-lightbox__nav--next" type="button" aria-label="Next image">
        <span aria-hidden="true">&#10095;</span>
      </button>
    </div>
  </div>
</div>

<!-- Ministries Section -->
<section class="section-padding bg-white">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="section-heading inline-block text-2xl md:text-3xl font-display font-bold text-slate-800">Our Ministries</h2>
      <p class="text-slate-500 mt-3 max-w-xl mx-auto">Serving God and the community through various outreach programs and spiritual growth initiatives.</p>
    </div>
    
    <div class="grid md:grid-cols-3 gap-6">
      <?php foreach ($ministries as $index => $m): ?>
      <div class="ministry-card animate-fade-in-up" style="animation-delay: <?php echo $index * 100; ?>ms">
        <div class="ministry-icon">
          <?php if ($index === 0): ?>
          <svg class="w-8 h-8 text-brand-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
          </svg>
          <?php elseif ($index === 1): ?>
          <svg class="w-8 h-8 text-brand-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
          <?php else: ?>
          <svg class="w-8 h-8 text-brand-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <?php endif; ?>
        </div>
        <h3 class="font-display font-semibold text-lg text-slate-800 mb-2"><?php echo htmlspecialchars($m['name']); ?></h3>
        <p class="text-slate-600 text-sm leading-relaxed"><?php echo htmlspecialchars($m['description']); ?></p>
        <a href="/redeemed-gospel-church/ministries.php" class="inline-flex items-center gap-1 text-brand-600 text-sm font-medium mt-4 hover:gap-2 transition-all">
          Learn more <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Sermons & Projects -->
<section class="section-padding bg-slate-50">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid lg:grid-cols-2 gap-8">
      <!-- Featured Sermons -->
      <div class="card p-6 md:p-8 animate-fade-in-up">
        <div class="flex items-center justify-between mb-6">
          <h2 class="font-display text-xl md:text-2xl font-bold text-slate-800">Featured Sermons</h2>
          <a href="/redeemed-gospel-church/sermons.php" class="text-brand-600 text-sm font-medium hover:underline">View all →</a>
        </div>
        
        <div class="space-y-4">
          <?php 
          $featuredCount = 0;
          foreach ($sermons as $s): 
            if (!empty($s['featured']) && $featuredCount < 3):
              $featuredCount++;
          ?>
          <a href="/redeemed-gospel-church/sermons.php?id=<?php echo (int)$s['id']; ?>" class="block group">
            <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-brand-50 transition-colors border border-transparent hover:border-brand-200">
              <div class="w-12 h-12 rounded-lg bg-brand-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 group-hover:text-brand-700 truncate"><?php echo htmlspecialchars($s['title']); ?></p>
                <p class="text-sm text-slate-500"><?php echo htmlspecialchars($s['speaker']); ?></p>
              </div>
              <?php if (!empty($s['is_live'])): ?>
              <span class="live-badge shrink-0">Live</span>
              <?php endif; ?>
            </div>
          </a>
          <?php endif; endforeach; ?>
          
          <?php if ($featuredCount === 0): ?>
          <?php foreach ($sermons as $s): if ($featuredCount < 3): $featuredCount++; ?>
          <a href="/redeemed-gospel-church/sermons.php?id=<?php echo (int)$s['id']; ?>" class="block group">
            <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 hover:bg-brand-50 transition-colors border border-transparent hover:border-brand-200">
              <div class="w-12 h-12 rounded-lg bg-brand-100 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 group-hover:text-brand-700 truncate"><?php echo htmlspecialchars($s['title']); ?></p>
                <p class="text-sm text-slate-500"><?php echo htmlspecialchars($s['speaker']); ?></p>
              </div>
            </div>
          </a>
          <?php endif; endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Projects & Outreach -->
      <div class="card p-6 md:p-8 animate-fade-in-up delay-100">
        <div class="flex items-center justify-between mb-6">
          <h2 class="font-display text-xl md:text-2xl font-bold text-slate-800">Projects & Outreach</h2>
          <a href="/redeemed-gospel-church/missions.php" class="text-brand-600 text-sm font-medium hover:underline">Learn more →</a>
        </div>
        
        <div class="space-y-4">
          <?php foreach ($projects as $p): ?>
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-100 hover:border-brand-200 transition-colors">
            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-400 to-brand-500 flex items-center justify-center shrink-0 shadow-md">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
              </svg>
            </div>
            <div>
              <p class="font-semibold text-slate-800"><?php echo htmlspecialchars($p['title']); ?></p>
              <p class="text-sm text-slate-600 mt-1"><?php echo htmlspecialchars($p['description']); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="section-padding bg-white">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="section-heading inline-block text-2xl md:text-3xl font-display font-bold text-slate-800">Testimonies</h2>
      <p class="text-slate-500 mt-3">What God is doing in our community</p>
    </div>
    
    <div class="grid md:grid-cols-2 gap-6">
      <?php foreach ($testimonials as $index => $t): ?>
      <blockquote class="testimonial-card animate-fade-in-up" style="animation-delay: <?php echo $index * 100; ?>ms">
        <p class="text-slate-700 relative z-10 leading-relaxed">"<?php echo htmlspecialchars($t['message']); ?>"</p>
        <cite class="block mt-5 font-semibold text-brand-800 not-italic">
          — <?php echo htmlspecialchars($t['name']); ?>
        </cite>
      </blockquote>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Upcoming Events -->
<section class="section-padding bg-brand-900 text-white">
  <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
      <h2 class="section-heading inline-block text-2xl md:text-3xl font-display font-bold after:bg-brand-400 text-white">Upcoming Events</h2>
      <p class="text-white/60 mt-3">Join us for worship and fellowship</p>
    </div>
    
    <div class="grid md:grid-cols-2 gap-5">
      <?php foreach ($events as $e): ?>
      <article class="event-card card bg-white/5 backdrop-blur-sm border border-white/10 p-5 animate-fade-in-up">
        <div class="flex items-start justify-between gap-4">
          <img
            src="<?php echo htmlspecialchars(!empty($e['poster']) ? $e['poster'] : 'https://images.unsplash.com/photo-1515162305285-0293e4767cc2?q=80&w=800&auto=format&fit=crop'); ?>"
            alt="<?php echo htmlspecialchars($e['title']); ?>"
            class="w-20 h-20 rounded-xl object-cover border border-white/20 shrink-0"
          >
          <div>
            <h3 class="font-display font-semibold text-lg text-white mb-2"><?php echo htmlspecialchars($e['title']); ?></h3>
            <p class="text-white/60 text-sm mb-1">📍 <?php echo htmlspecialchars($e['location']); ?></p>
            <p class="text-white/60 text-sm mb-1">🗓 <?php echo htmlspecialchars(date('D, M j, Y g:i A', strtotime($e['event_at']))); ?></p>
            <p class="text-white/70 text-sm"><?php echo htmlspecialchars($e['description']); ?></p>
          </div>
          <div class="text-center px-4 py-2 rounded-lg bg-brand-500/20 border border-brand-400/30 shrink-0">
            <p class="text-xs text-brand-300 uppercase tracking-wider">Actual Countdown</p>
            <p class="countdown-display" data-event-at="<?php echo htmlspecialchars($e['event_at']); ?>">Loading...</p>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-8">
      <a href="/redeemed-gospel-church/events.php" class="btn btn-secondary">View All Events</a>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="section-padding bg-gradient-to-br from-brand-50 to-stone-100">
  <div class="max-w-3xl mx-auto px-4 text-center">
    <h2 class="font-display text-2xl md:text-3xl font-bold text-slate-800 mb-4">Need Prayer?</h2>
    <p class="text-slate-600 mb-8 text-lg">We believe in the power of prayer. Share your prayer request with us and our team will stand with you in faith.</p>
    <a href="/redeemed-gospel-church/contact.php" class="btn btn-primary text-base px-10 py-4 shadow-bloom">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
      </svg>
      Send Prayer Request
    </a>
  </div>
</section>

<script>
// Hero Slider
(function() {
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  const prevBtn = document.querySelector('.hero-prev');
  const nextBtn = document.querySelector('.hero-next');
  
  if (slides.length < 2) return;
  
  let current = 0;
  const total = slides.length;
  
  function showSlide(index) {
    slides.forEach((slide, i) => {
      if (i === index) {
        slide.style.opacity = '1';
        slide.style.visibility = 'visible';
        slide.classList.add('active');
      } else {
        slide.style.opacity = '0';
        slide.style.visibility = 'hidden';
        slide.classList.remove('active');
      }
      slide.style.transition = 'opacity 0.5s ease';
    });
    
    dots.forEach((dot, i) => {
      if (i === index) {
        dot.classList.add('active');
        dot.classList.remove('bg-white/70');
        dot.classList.add('bg-brand-400');
      } else {
        dot.classList.remove('active');
        dot.classList.remove('bg-brand-400');
        dot.classList.add('bg-white/70');
      }
    });
  }
  
  function nextSlide() {
    current = (current + 1) % total;
    showSlide(current);
  }
  
  function prevSlide() {
    current = (current - 1 + total) % total;
    showSlide(current);
  }
  
  prevBtn.addEventListener('click', prevSlide);
  nextBtn.addEventListener('click', nextSlide);
  
  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      current = i;
      showSlide(current);
    });
  });
  
  // Initialize first slide
  showSlide(0);
  
  setInterval(nextSlide, 6000);
})();

// Countdown
function formatCountdown(diff) {
  if (diff <= 0) return 'Event Started';
  const d = Math.floor(diff / 86400);
  const h = Math.floor((diff % 86400) / 3600);
  const m = Math.floor((diff % 3600) / 60);
  const s = diff % 60;
  return `${d}d ${String(h).padStart(2, '0')}h ${String(m).padStart(2, '0')}m ${String(s).padStart(2, '0')}s`;
}

function tickCountdowns() {
  const now = Date.now();
  document.querySelectorAll('[data-event-at]').forEach((el) => {
    const target = new Date(el.dataset.eventAt.replace(' ', 'T')).getTime();
    const diff = Math.floor((target - now) / 1000);
    el.textContent = formatCountdown(diff);
  });
}

setInterval(tickCountdowns, 1000);
tickCountdowns();

// Gallery Lightbox
(function() {
  const triggers = Array.from(document.querySelectorAll('.gallery-trigger'));
  const lightbox = document.getElementById('galleryLightbox');
  const lightboxImage = document.getElementById('galleryLightboxImage');
  const lightboxCaption = document.getElementById('galleryLightboxCaption');
  const lightboxOrbit = document.getElementById('galleryLightboxOrbit');
  const lightboxThumbs = document.getElementById('galleryLightboxThumbs');
  const closeBtn = lightbox ? lightbox.querySelector('.gallery-lightbox__close') : null;
  const prevBtn = lightbox ? lightbox.querySelector('.gallery-lightbox__nav--prev') : null;
  const nextBtn = lightbox ? lightbox.querySelector('.gallery-lightbox__nav--next') : null;
  const closeBackdrop = lightbox ? lightbox.querySelector('[data-close-lightbox="true"]') : null;
  let currentIndex = 0;

  if (!lightbox || !lightboxImage || !lightboxCaption || !lightboxOrbit || !lightboxThumbs || !triggers.length) return;

  const orbitSlots = [
    { x: -170, y: -150, size: 'lg' },
    { x: 165, y: -145, size: 'md' },
    { x: -225, y: -10, size: 'sm' },
    { x: 230, y: 20, size: 'lg' },
    { x: -155, y: 160, size: 'md' },
    { x: 170, y: 165, size: 'sm' }
  ];

  function renderImage(index) {
    const item = triggers[index];
    if (!item) return;
    lightboxImage.classList.add('is-loading');
    lightboxImage.src = item.dataset.gallerySrc || '';
    lightboxImage.alt = item.alt || 'Gallery image';
    lightboxCaption.textContent = item.dataset.galleryCaption || '';

    if (lightboxImage.complete) {
      lightboxImage.classList.remove('is-loading');
    } else {
      lightboxImage.onload = () => lightboxImage.classList.remove('is-loading');
      lightboxImage.onerror = () => lightboxImage.classList.remove('is-loading');
    }
  }

  function renderThumbs(index) {
    lightboxThumbs.innerHTML = '';
    triggers.forEach((item, itemIndex) => {
      const thumb = document.createElement('button');
      thumb.type = 'button';
      thumb.className = 'gallery-thumb';
      if (itemIndex === index) thumb.classList.add('is-active');
      thumb.setAttribute('aria-label', item.dataset.galleryCaption || 'Open image');

      const thumbImg = document.createElement('img');
      thumbImg.src = item.dataset.gallerySrc || '';
      thumbImg.alt = item.alt || 'Gallery thumbnail';
      thumb.appendChild(thumbImg);

      thumb.addEventListener('click', () => {
        currentIndex = itemIndex;
        renderImage(currentIndex);
        renderOrbit(currentIndex);
        renderThumbs(currentIndex);
      });

      lightboxThumbs.appendChild(thumb);
    });
  }

  function renderOrbit(index) {
    let sources = triggers
      .map((item, itemIndex) => ({ item, itemIndex }))
      .filter(({ itemIndex }) => itemIndex !== index);
    if (sources.length === 0) {
      sources = Array.from({ length: orbitSlots.length }, () => ({ item: triggers[index], itemIndex: index }));
    }

    lightboxOrbit.innerHTML = '';

    orbitSlots.forEach((slot, slotIndex) => {
      const source = sources[slotIndex % sources.length];
      if (!source) return;

      const orb = document.createElement('button');
      orb.type = 'button';
      orb.className = `gallery-orb gallery-orb--${slot.size}`;
      orb.style.setProperty('--x', `${slot.x}px`);
      orb.style.setProperty('--y', `${slot.y}px`);
      orb.style.setProperty('--spin-delay', `${slotIndex * -1.1}s`);
      orb.style.backgroundImage = `url("${source.item.dataset.gallerySrc || ''}")`;
      orb.setAttribute('aria-label', source.item.dataset.galleryCaption || 'Open gallery image');

      orb.addEventListener('click', () => {
        currentIndex = source.itemIndex;
        renderImage(currentIndex);
        renderOrbit(currentIndex);
      });

      lightboxOrbit.appendChild(orb);
    });
  }

  function openLightbox(index) {
    currentIndex = index;
    renderImage(currentIndex);
    renderOrbit(currentIndex);
    renderThumbs(currentIndex);
    lightbox.style.display = 'grid';
    lightbox.classList.add('is-open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.classList.add('lightbox-open');
  }

  function closeLightbox() {
    lightbox.classList.remove('is-open');
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('lightbox-open');
    window.setTimeout(() => {
      if (!lightbox.classList.contains('is-open')) lightbox.style.display = '';
    }, 350);
  }

  function nextImage() {
    currentIndex = (currentIndex + 1) % triggers.length;
    renderImage(currentIndex);
    renderOrbit(currentIndex);
    renderThumbs(currentIndex);
  }

  function prevImage() {
    currentIndex = (currentIndex - 1 + triggers.length) % triggers.length;
    renderImage(currentIndex);
    renderOrbit(currentIndex);
    renderThumbs(currentIndex);
  }

  triggers.forEach((item, index) => {
    item.addEventListener('click', () => openLightbox(index));
    item.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        openLightbox(index);
      }
    });
  });

  document.querySelectorAll('.gallery-item').forEach((card) => {
    card.addEventListener('click', (event) => {
      if (event.target.closest('button, a')) return;
      const image = card.querySelector('.gallery-trigger');
      if (!image) return;
      const index = triggers.indexOf(image);
      if (index >= 0) openLightbox(index);
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
  if (closeBackdrop) closeBackdrop.addEventListener('click', closeLightbox);
  if (nextBtn) nextBtn.addEventListener('click', nextImage);
  if (prevBtn) prevBtn.addEventListener('click', prevImage);

  document.addEventListener('keydown', (event) => {
    if (!lightbox.classList.contains('is-open')) return;

    if (event.key === 'Escape') closeLightbox();
    if (event.key === 'ArrowRight') nextImage();
    if (event.key === 'ArrowLeft') prevImage();
  });
})();
</script>

<script>
(function(){
  const openBtn = document.getElementById('chatOpen');
  const closeBtn = document.getElementById('chatClose');
  const panel = document.getElementById('chatPanel');
  const msg = panel ? panel.querySelector('textarea[name="message"]') : null;
  const wa = document.getElementById('chatWaLink');
  function showPanel(show) { panel.style.display = show ? 'block' : 'none'; }
  if (openBtn && panel) openBtn.addEventListener('click', () => showPanel(panel.style.display !== 'block'));
  if (closeBtn && panel) closeBtn.addEventListener('click', () => showPanel(false));
  function updateWa() { const text = encodeURIComponent(msg ? (msg.value || '') : ''); wa.href = 'https://wa.me/?text=' + text; }
  if (msg && wa) { msg.addEventListener('input', updateWa); updateWa(); }
  const params = new URLSearchParams(window.location.search);
  if (params.get('chat') === 'sent') {
    const toast = document.createElement('div');
    toast.style.position='fixed';toast.style.bottom='24px';toast.style.left='50%';toast.style.transform='translateX(-50%)';
    toast.style.background='#059669';toast.style.color='#fff';toast.style.padding='8px 16px';toast.style.borderRadius='10px';toast.style.boxShadow='0 8px 24px rgba(0,0,0,.25)';
    toast.textContent='Message sent. Thank you!';document.body.appendChild(toast);setTimeout(()=>toast.remove(),3000);
  }
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
