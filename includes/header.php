<?php
if (!isset($pageTitle)) { $pageTitle = "Redeemed Gospel Church"; }
$broadcast = rgcBroadcastMessage();
$cssPath = __DIR__ . '/../assets/css/custom.css';
$cssVersion = is_file($cssPath) ? (string) filemtime($cssPath) : '1';
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
function navClass($path, $currentPath) {
  return str_ends_with($currentPath, $path) ? 'nav-link nav-link-active' : 'nav-link';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#f8f7f2',
              100: '#ece7d4',
              200: '#d4c9a3',
              300: '#bcab72',
              400: '#a48d41',
              500: '#d4a843',
              600: '#9b7b36',
              700: '#7d622b',
              800: '#5c4a21',
              900: '#1f2f46'
            }
          },
          fontFamily: {
            'display': ['Playfair Display', 'Georgia', 'serif'],
            'body': ['Inter', '-apple-system', 'Segoe UI', 'sans-serif']
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="/redeemed-gospel-church/assets/css/custom.css?v=<?php echo urlencode($cssVersion); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-stone-50 text-slate-900 font-body page-enter">

<?php if ($broadcast): ?>
<div class="bg-gradient-to-r from-brand-600 via-brand-500 to-brand-600 text-white text-sm py-2 px-4 text-center relative overflow-hidden">
  <div class="absolute inset-0 bg-white/10 animate-pulse"></div>
  <span class="relative font-medium"><?php echo htmlspecialchars($broadcast); ?></span>
</div>
<?php endif; ?>

<header class="bg-brand-900/95 backdrop-blur-md text-white sticky top-0 z-40 shadow-lg border-b border-white/10">
  <div class="max-w-6xl mx-auto px-4 py-3.5 flex items-center justify-between gap-4">
    <a href="/redeemed-gospel-church/index.php" class="flex items-center gap-3 group">
      <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
        </svg>
      </div>
      <div class="hidden sm:block">
        <span class="font-display font-semibold tracking-wide text-lg text-white"><?php echo htmlspecialchars($church['name']); ?></span>
      </div>
    </a>

    <nav class="nav-desktop hidden md:flex items-center gap-2">
      <a href="/redeemed-gospel-church/index.php" class="<?php echo navClass('/index.php', $currentPath); ?>">Home</a>
      <a href="/redeemed-gospel-church/about.php" class="<?php echo navClass('/about.php', $currentPath); ?>">About</a>
      <a href="/redeemed-gospel-church/ministries.php" class="<?php echo navClass('/ministries.php', $currentPath); ?>">Ministries</a>
      <a href="/redeemed-gospel-church/missions.php" class="<?php echo navClass('/missions.php', $currentPath); ?>">Missions</a>
      <a href="/redeemed-gospel-church/events.php" class="<?php echo navClass('/events.php', $currentPath); ?>">Events</a>
      <a href="/redeemed-gospel-church/sermons.php" class="<?php echo navClass('/sermons.php', $currentPath); ?>">Sermons</a>
      <a href="/redeemed-gospel-church/contact.php" class="<?php echo navClass('/contact.php', $currentPath); ?>">Prayer</a>
      <a href="/redeemed-gospel-church/blog.php" class="<?php echo navClass('/blog.php', $currentPath); ?>">Blog</a>
    </nav>

    <div class="flex items-center gap-3">
      <a href="/redeemed-gospel-church/contact.php" class="hidden sm:inline-flex btn btn-primary text-sm">Prayer Request</a>
      <?php $pu = rgcPublicUser(); ?>
      <div class="relative hidden md:block">
        <button id="accountBtn" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white/10 border border-white/20 text-white text-sm">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          <span><?php echo $pu ? htmlspecialchars($pu['name']) : 'Account'; ?></span>
          <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div id="accountMenu" class="absolute right-0 mt-2 w-48 rounded-xl border border-white/20 bg-white/10 backdrop-blur-xl text-white shadow-xl hidden">
          <?php if ($pu): ?>
            <a href="/redeemed-gospel-church/user/dashboard.php" class="block px-3 py-2 hover:bg-white/20">Dashboard</a>
            <a href="/redeemed-gospel-church/user/logout.php?r=<?php echo urlencode($currentPath); ?>" class="block px-3 py-2 hover:bg-white/20">Logout</a>
          <?php else: ?>
            <a href="/redeemed-gospel-church/user/login.php?r=<?php echo urlencode($currentPath); ?>" class="block px-3 py-2 hover:bg-white/20">Login</a>
            <a href="/redeemed-gospel-church/user/register.php?r=<?php echo urlencode($currentPath); ?>" class="block px-3 py-2 hover:bg-white/20">Register</a>
          <?php endif; ?>
        </div>
      </div>
      <button class="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Open menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
  </div>
</header>

<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-menu-close" onclick="toggleMobileMenu()" aria-label="Close menu">&times;</button>
  <a href="/redeemed-gospel-church/index.php" onclick="toggleMobileMenu()">Home</a>
  <a href="/redeemed-gospel-church/about.php" onclick="toggleMobileMenu()">About</a>
  <a href="/redeemed-gospel-church/ministries.php" onclick="toggleMobileMenu()">Ministries</a>
  <a href="/redeemed-gospel-church/missions.php" onclick="toggleMobileMenu()">Missions</a>
  <a href="/redeemed-gospel-church/events.php" onclick="toggleMobileMenu()">Events</a>
  <a href="/redeemed-gospel-church/sermons.php" onclick="toggleMobileMenu()">Sermons</a>
  <a href="/redeemed-gospel-church/contact.php" onclick="toggleMobileMenu()">Prayer Request</a>
  <a href="/redeemed-gospel-church/blog.php" onclick="toggleMobileMenu()">Blog</a>
</div>

<script>
function toggleMobileMenu() {
  const menu = document.getElementById('mobileMenu');
  menu.classList.toggle('active');
  document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
}
const accountBtn = document.getElementById('accountBtn');
const accountMenu = document.getElementById('accountMenu');
if (accountBtn && accountMenu) {
  accountBtn.addEventListener('click', () => {
    accountMenu.classList.toggle('hidden');
  });
  document.addEventListener('click', (e) => {
    if (!accountBtn.contains(e.target) && !accountMenu.contains(e.target)) {
      accountMenu.classList.add('hidden');
    }
  });
}
</script>

<main>
