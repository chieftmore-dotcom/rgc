<?php
require __DIR__ . '/includes/app.php';
rgcEnforcePublicAccess();
$pageTitle = 'Prayer Request | Redeemed Gospel Church Eldoret';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  rgcRequireCsrf('public_prayer');
  if (!rgcPublicUser()) {
    rgcPublicRequireLogin('/redeemed-gospel-church/contact.php');
  }
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $request = trim($_POST['request'] ?? '');
  
  if ($name !== '' && $request !== '') {
    $rows = rgcLoadJson('prayer_requests.json', []);
    $rows[] = [
      'id' => rgcNextId($rows),
      'name' => $name,
      'email' => $email,
      'request' => $request,
      'created_at' => date('Y-m-d H:i:s')
    ];
    rgcSaveJson('prayer_requests.json', $rows);
    $success = 'Your prayer request has been submitted successfully. Our prayer team will stand with you in faith.';
  }
}

require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-pattern relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 text-white">
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-brand-600/10 rounded-full blur-3xl"></div>
  </div>
  
  <div class="max-w-4xl mx-auto px-4 py-16 relative z-10 text-center">
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-500/25 border border-brand-300/60 text-white text-sm font-semibold mb-6">
      <span class="w-2 h-2 rounded-full bg-brand-400 animate-pulse"></span>
      We're here to pray
    </div>
    
    <h1 class="font-display text-3xl md:text-5xl font-bold mb-4 text-white drop-shadow-[0_3px_12px_rgba(0,0,0,0.45)]">Prayer Requests</h1>
    <p class="text-white text-lg font-semibold max-w-2xl mx-auto bg-black/40 px-4 py-2 rounded-xl drop-shadow-[0_2px_10px_rgba(0,0,0,0.45)]">We believe in the power of prayer. Share your prayer needs with us and our team will stand with you in faith.</p>
  </div>
</section>

<!-- Contact Section -->
<section class="section-padding bg-slate-50">
  <div class="max-w-5xl mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-8">
      <!-- Contact Info -->
      <div class="card p-8 animate-fade-in-up">
        <h2 class="font-display text-2xl font-bold mb-6">Get In Touch</h2>
        
        <div class="space-y-6">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
              <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-slate-800">Location</h3>
              <p class="text-slate-600 mt-1">Eldoret, Kenya</p>
            </div>
          </div>
          
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
              <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-slate-800">Phone</h3>
              <p class="text-slate-600 mt-1">+254 700 000 000</p>
            </div>
          </div>
          
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-brand-100 flex items-center justify-center shrink-0">
              <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-slate-800">Email</h3>
              <p class="text-slate-600 mt-1">info@redeemedgospel.org</p>
            </div>
          </div>
        </div>
        
        <div class="mt-8 pt-6 border-t border-slate-100">
          <h3 class="font-semibold text-slate-800 mb-3">Service Times</h3>
          <ul class="space-y-2 text-slate-600">
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
              Sunday Service: 9:00 AM
            </li>
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
              Wednesday Bible Study: 6:00 PM
            </li>
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
              Friday Prayer Meeting: 7:00 PM
            </li>
          </ul>
        </div>
      </div>

      <!-- Prayer Request Form -->
      <div class="card p-8 animate-fade-in-up delay-100">
        <h2 class="font-display text-2xl font-bold mb-2">Send Prayer Request</h2>
        <p class="text-slate-500 mb-6">We would love to pray for you.</p>
        
        <?php if ($success): ?>
        <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200">
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <div>
              <p class="font-medium text-green-800">Thank you!</p>
              <p class="text-sm text-green-700 mt-1"><?php echo htmlspecialchars($success); ?></p>
            </div>
          </div>
        </div>
        <?php endif; ?>
        
        <form method="post" class="space-y-5">
          <?php echo rgcCsrfField('public_prayer'); ?>
          <div>
            <label for="name" class="form-label">Your Name *</label>
            <input type="text" id="name" name="name" class="form-input" placeholder="Enter your name" required>
          </div>
          
          <div>
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-input" placeholder="your@email.com (optional)">
          </div>
          
          <div>
            <label for="request" class="form-label">Prayer Request *</label>
            <textarea id="request" name="request" class="form-input form-textarea" placeholder="Share your prayer request with us..." required></textarea>
          </div>
          
          <button type="submit" class="btn btn-primary w-full py-3.5 text-base">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            Submit Prayer Request
          </button>
        </form>
        
        <p class="text-xs text-slate-400 mt-4 text-center">
          Your prayer request is kept confidential and will be prayed over by our team.
        </p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
