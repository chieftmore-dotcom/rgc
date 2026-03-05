<?php
require __DIR__ . '/includes/app.php';
rgcEnforcePublicAccess();

$sermons = rgcLoadJson('sermons.json', []);
$comments = rgcLoadJson('comments.json', []);

$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : (int)($sermons[0]['id'] ?? 0);
$selected = null;
foreach ($sermons as $s) {
  if ((int)$s['id'] === $selectedId) {
    $selected = $s;
    break;
  }
}
if (!$selected && !empty($sermons)) {
  $selected = $sermons[0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  rgcRequireCsrf('public_sermon_comment');
  if (!rgcPublicUser()) {
    rgcPublicRequireLogin('/redeemed-gospel-church/sermons.php?id=' . (int)($_POST['sermon_id'] ?? $selectedId));
  }
  $name = trim($_POST['name'] ?? 'Guest');
  $comment = trim($_POST['comment'] ?? '');
  $sermonId = (int)($_POST['sermon_id'] ?? 0);
  if ($comment !== '' && $sermonId > 0) {
    $comments[] = [
      'sermon_id' => $sermonId,
      'name' => $name !== '' ? $name : 'Guest',
      'comment' => $comment,
      'created_at' => date('Y-m-d H:i:s')
    ];
    rgcSaveJson('comments.json', $comments);
    header('Location: /redeemed-gospel-church/sermons.php?id=' . $sermonId);
    exit;
  }
}

$pageTitle = 'Sermons | Redeemed Gospel Church Eldoret';
require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-pattern relative overflow-hidden bg-gradient-to-br from-brand-900 via-brand-800 to-slate-900 text-white">
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-20 right-20 w-64 h-64 bg-brand-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-brand-600/10 rounded-full blur-3xl"></div>
  </div>
  
  <div class="max-w-6xl mx-auto px-4 py-12 relative z-10">
    <div class="mb-6">
      <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-500/25 border border-brand-300/60 text-white text-sm font-semibold">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
        </svg>
        sermons & teachings
      </span>
    </div>
    
    <h1 class="font-display text-3xl md:text-5xl font-bold mb-3 text-white drop-shadow-[0_3px_12px_rgba(0,0,0,0.45)]">Sermons & Messages</h1>
    <p class="text-white text-lg font-semibold max-w-2xl bg-black/40 px-4 py-2 rounded-xl drop-shadow-[0_2px_10px_rgba(0,0,0,0.45)]">Watch, listen, and grow through the Word of God.</p>

    <!-- Featured Slider -->
    <div class="relative mt-8 rounded-2xl overflow-hidden shadow-2xl border border-white/10">
      <div id="sermonSlides" class="flex transition-transform duration-500 ease-out">
        <?php foreach ($sermons as $slide): ?>
          <a href="/redeemed-gospel-church/sermons.php?id=<?php echo (int)$slide['id']; ?>" class="min-w-full block relative">
            <div class="h-56 md:h-80 bg-gradient-to-r from-brand-700 via-brand-800 to-slate-900 p-6 md:p-10 flex flex-col justify-end relative overflow-hidden">
              <div class="absolute inset-0 bg-brand-500/5"></div>
              <div class="absolute top-4 right-4">
                <?php if (!empty($slide['is_live'])): ?>
                <span class="live-badge">Live Now</span>
                <?php endif; ?>
              </div>
              <div class="relative z-10">
                <p class="text-xs uppercase tracking-widest text-brand-200 mb-2 font-medium">Sermon Message</p>
                <h2 class="text-2xl md:text-4xl font-bold"><?php echo htmlspecialchars($slide['title']); ?></h2>
                <p class="text-slate-300 mt-2 text-lg"><?php echo htmlspecialchars($slide['speaker']); ?></p>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
      
      <?php if (count($sermons) > 1): ?>
      <button id="prevSlide" class="absolute left-3 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 backdrop-blur-sm rounded-full w-11 h-11 flex items-center justify-center transition-all border border-white/20">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      </button>
      <button id="nextSlide" class="absolute right-3 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/70 backdrop-blur-sm rounded-full w-11 h-11 flex items-center justify-center transition-all border border-white/20">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </button>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Main Content -->
<section class="section-padding bg-slate-50">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid gap-6 md:grid-cols-[minmax(0,1.6fr)_minmax(280px,0.95fr)] md:items-start">
      <!-- Video Player -->
      <div>
        <?php if ($selected): ?>
        <article class="card overflow-hidden animate-fade-in-up">
          <div class="sermon-player">
            <iframe src="<?php echo htmlspecialchars($selected['facebook_embed']); ?>" class="w-full aspect-video" style="border:none;overflow:hidden" scrolling="no" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
          </div>
          
          <div class="p-6 md:p-8">
            <div class="flex items-start justify-between gap-4 mb-4">
              <div>
                <h2 class="font-display text-2xl md:text-3xl font-bold text-slate-800"><?php echo htmlspecialchars($selected['title']); ?></h2>
                <p class="text-slate-500 mt-2 flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                  Speaker: <?php echo htmlspecialchars($selected['speaker']); ?>
                </p>
              </div>
              <?php if (!empty($selected['is_live'])): ?>
              <span class="live-badge">Live</span>
              <?php endif; ?>
            </div>
          </div>
        </article>

        <!-- Comments Section -->
        <section class="card p-6 md:p-8 mt-6 animate-fade-in-up delay-100">
          <h3 class="font-display font-bold text-xl mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            Comments
            <span class="text-sm font-normal text-slate-400">(<?php 
              $count = 0;
              foreach ($comments as $c) { if ((int)$c['sermon_id'] === (int)$selected['id']) $count++; }
              echo $count;
            ?>)</span>
          </h3>
          
          <form method="post" class="mb-8">
            <?php echo rgcCsrfField('public_sermon_comment'); ?>
            <input type="hidden" name="sermon_id" value="<?php echo (int)$selected['id']; ?>">
            <div class="grid gap-4">
              <input name="name" class="form-input" placeholder="Your name" required>
              <textarea name="comment" class="form-input form-textarea" placeholder="Share your thoughts on this sermon..." required></textarea>
              <button type="submit" class="btn btn-primary self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Post Comment
              </button>
            </div>
          </form>

          <div class="space-y-4">
            <?php $hasComments = false; ?>
            <?php foreach (array_reverse($comments) as $c): ?>
              <?php if ((int)$c['sermon_id'] === (int)$selected['id']): ?>
                <?php $hasComments = true; ?>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                  <div class="flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-semibold text-sm">
                      <?php echo strtoupper(substr($c['name'], 0, 1)); ?>
                    </div>
                    <div>
                      <p class="font-semibold text-slate-800 text-sm"><?php echo htmlspecialchars($c['name']); ?></p>
                      <p class="text-xs text-slate-400"><?php echo date('M j, Y', strtotime($c['created_at'])); ?></p>
                    </div>
                  </div>
                  <p class="text-slate-600 text-sm leading-relaxed"><?php echo htmlspecialchars($c['comment']); ?></p>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
            <?php if (!$hasComments): ?>
              <div class="text-center py-8">
                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
                  <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                  </svg>
                </div>
                <p class="text-slate-500">No comments yet. Be the first to share your thoughts!</p>
              </div>
            <?php endif; ?>
          </div>
        </section>
        <?php endif; ?>
      </div>

      <!-- Sidebar - Sermon List -->
      <aside class="md:sticky md:top-24">
        <div class="card p-5">
          <h3 class="font-display font-bold text-lg mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
            All Sermons
          </h3>
          
          <div class="space-y-2 max-h-[72vh] overflow-y-auto pr-2 custom-scrollbar">
            <?php foreach ($sermons as $s): ?>
              <a href="/redeemed-gospel-church/sermons.php?id=<?php echo (int)$s['id']; ?>" class="sermon-list-item block rounded-xl border-2 p-3 <?php echo ($selected && (int)$s['id'] === (int)$selected['id']) ? 'border-brand-500 bg-brand-50' : 'border-slate-100 bg-white hover:border-brand-200'; ?>">
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-lg <?php echo ($selected && (int)$s['id'] === (int)$selected['id']) ? 'bg-brand-500' : 'bg-slate-100'; ?> flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 <?php echo ($selected && (int)$s['id'] === (int)$selected['id']) ? 'text-white' : 'text-slate-500'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                    </svg>
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm text-slate-800 truncate"><?php echo htmlspecialchars($s['title']); ?></p>
                    <p class="text-xs text-slate-500 mt-0.5"><?php echo htmlspecialchars($s['speaker']); ?></p>
                    <?php if (!empty($s['is_live'])): ?>
                    <span class="inline-block mt-1 text-xs text-red-600 font-medium">● Live</span>
                    <?php endif; ?>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>

<style>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 2px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #d4a843;
  border-radius: 2px;
}
</style>

<script>
(function () {
  const track = document.getElementById('sermonSlides');
  if (!track || track.children.length < 2) return;

  let idx = 0;
  const total = track.children.length;
  
  const go = (next) => {
    idx = (next + total) % total;
    track.style.transform = `translateX(-${idx * 100}%)`;
  };

  document.getElementById('prevSlide').addEventListener('click', () => go(idx - 1));
  document.getElementById('nextSlide').addEventListener('click', () => go(idx + 1));
  setInterval(() => go(idx + 1), 5000);
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
