<?php
require __DIR__ . '/includes/auth.php';
requireLogin();

$ministries = rgcLoadJson('ministries.json', []);
$projects = rgcLoadJson('projects.json', []);
$testimonials = rgcLoadJson('testimonials.json', []);
$gallery = rgcLoadJson('gallery.json', []);
$error = '';

function rgcNormalizeIds(array $rows): array {
  $next = 1;
  foreach ($rows as &$row) {
    if (!isset($row['id']) || (int)$row['id'] <= 0) {
      $row['id'] = $next++;
    } else {
      $next = max($next, ((int)$row['id']) + 1);
    }
  }
  unset($row);
  return $rows;
}

function rgcFindIndexById(array $rows, int $id): int {
  foreach ($rows as $index => $row) {
    if ((int)($row['id'] ?? 0) === $id) return $index;
  }
  return -1;
}

$ministries = rgcNormalizeIds($ministries);
$projects = rgcNormalizeIds($projects);
$testimonials = rgcNormalizeIds($testimonials);
$gallery = rgcNormalizeIds($gallery);
rgcSaveJson('ministries.json', $ministries);
rgcSaveJson('projects.json', $projects);
rgcSaveJson('testimonials.json', $testimonials);
rgcSaveJson('gallery.json', $gallery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  rgcRequireCsrf('admin_content');
  $type = $_POST['type'] ?? '';
  $action = $_POST['action'] ?? '';
  $id = (int)($_POST['id'] ?? 0);

  if ($type === 'ministry') {
    if ($action === 'add') {
      $name = trim($_POST['name'] ?? '');
      $description = trim($_POST['description'] ?? '');
      if ($name !== '') {
        $ministries[] = ['id' => rgcNextId($ministries), 'name' => $name, 'description' => $description];
        rgcSaveJson('ministries.json', $ministries);
      }
    } elseif ($action === 'update') {
      $index = rgcFindIndexById($ministries, $id);
      if ($index >= 0) {
        $ministries[$index]['name'] = trim($_POST['name'] ?? '');
        $ministries[$index]['description'] = trim($_POST['description'] ?? '');
        rgcSaveJson('ministries.json', $ministries);
      }
    } elseif ($action === 'delete') {
      $ministries = array_values(array_filter($ministries, static fn($row) => (int)($row['id'] ?? 0) !== $id));
      rgcSaveJson('ministries.json', $ministries);
    }
  }

  if ($type === 'project') {
    if ($action === 'add') {
      $title = trim($_POST['title'] ?? '');
      $description = trim($_POST['description'] ?? '');
      if ($title !== '') {
        $projects[] = ['id' => rgcNextId($projects), 'title' => $title, 'description' => $description];
        rgcSaveJson('projects.json', $projects);
      }
    } elseif ($action === 'update') {
      $index = rgcFindIndexById($projects, $id);
      if ($index >= 0) {
        $projects[$index]['title'] = trim($_POST['title'] ?? '');
        $projects[$index]['description'] = trim($_POST['description'] ?? '');
        rgcSaveJson('projects.json', $projects);
      }
    } elseif ($action === 'delete') {
      $projects = array_values(array_filter($projects, static fn($row) => (int)($row['id'] ?? 0) !== $id));
      rgcSaveJson('projects.json', $projects);
    }
  }

  if ($type === 'testimonial') {
    if ($action === 'add') {
      $name = trim($_POST['name'] ?? '');
      $message = trim($_POST['message'] ?? '');
      if ($name !== '' && $message !== '') {
        $testimonials[] = ['id' => rgcNextId($testimonials), 'name' => $name, 'message' => $message];
        rgcSaveJson('testimonials.json', $testimonials);
      }
    } elseif ($action === 'update') {
      $index = rgcFindIndexById($testimonials, $id);
      if ($index >= 0) {
        $testimonials[$index]['name'] = trim($_POST['name'] ?? '');
        $testimonials[$index]['message'] = trim($_POST['message'] ?? '');
        rgcSaveJson('testimonials.json', $testimonials);
      }
    } elseif ($action === 'delete') {
      $testimonials = array_values(array_filter($testimonials, static fn($row) => (int)($row['id'] ?? 0) !== $id));
      rgcSaveJson('testimonials.json', $testimonials);
    }
  }

  if ($type === 'gallery') {
    if ($action === 'add') {
      $image = trim($_POST['image'] ?? '');
      $caption = trim($_POST['caption'] ?? '');

      if (!empty($_FILES['image_file']['name'] ?? '')) {
        $file = $_FILES['image_file'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
          $tmp = $file['tmp_name'] ?? '';
          $original = strtolower((string)($file['name'] ?? ''));
          $ext = pathinfo($original, PATHINFO_EXTENSION);
          $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
          if (in_array($ext, $allowed, true)) {
            $uploadDir = dirname(__DIR__) . '/assets/uploads';
            if (!is_dir($uploadDir)) {
              @mkdir($uploadDir, 0777, true);
            }
            $fileName = 'gallery_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            $target = $uploadDir . '/' . $fileName;
            if (@move_uploaded_file($tmp, $target)) {
              $image = '/redeemed-gospel-church/assets/uploads/' . $fileName;
            } else {
              $error = 'Image upload failed. Please check folder permissions.';
            }
          } else {
            $error = 'Invalid image type. Use jpg, png, webp, or gif.';
          }
        } else {
          $error = 'Image upload failed. Please try again.';
        }
      }

      if ($error === '' && $image !== '') {
        $gallery[] = ['id' => rgcNextId($gallery), 'image' => $image, 'caption' => $caption];
        rgcSaveJson('gallery.json', $gallery);
      }
    } elseif ($action === 'update') {
      $index = rgcFindIndexById($gallery, $id);
      if ($index >= 0) {
        $gallery[$index]['image'] = trim($_POST['image'] ?? '');
        $gallery[$index]['caption'] = trim($_POST['caption'] ?? '');
        rgcSaveJson('gallery.json', $gallery);
      }
    } elseif ($action === 'delete') {
      $gallery = array_values(array_filter($gallery, static fn($row) => (int)($row['id'] ?? 0) !== $id));
      rgcSaveJson('gallery.json', $gallery);
    }
  }

  if ($error === '') {
    header('Location: /redeemed-gospel-church/admin/content.php?saved=1');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Site Content</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
  <?php require __DIR__ . '/includes/nav.php'; ?>
  <main class="max-w-7xl mx-auto px-4 py-8 space-y-6">
    <section class="rounded-2xl bg-gradient-to-r from-violet-700 via-fuchsia-600 to-pink-600 text-white p-6 shadow-lg">
      <h1 class="text-2xl font-bold">Site Content Manager</h1>
      <p class="text-fuchsia-100 mt-2">Add, edit, and delete ministries, projects, testimonials, and gallery assets.</p>
    </section>

    <section class="bg-white rounded-xl shadow border border-slate-200 p-6">
      <h1 class="text-xl font-bold">Content Workspace</h1>
      <p class="text-sm text-slate-500 mt-1">You can now edit records inline and upload gallery images directly.</p>
      <?php if (isset($_GET['saved'])): ?>
      <p class="mt-3 text-sm rounded bg-emerald-50 text-emerald-700 px-3 py-2">Content saved.</p>
      <?php endif; ?>
      <?php if ($error !== ''): ?>
      <p class="mt-3 text-sm rounded bg-red-50 text-red-700 px-3 py-2"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>
    </section>

    <section class="grid xl:grid-cols-2 gap-6">
      <div class="bg-white rounded-xl shadow border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-3">Ministries</h2>
        <form method="post" class="space-y-2 mb-4 rounded-lg border border-slate-200 p-3 bg-slate-50">
          <?php echo rgcCsrfField('admin_content'); ?>
          <input type="hidden" name="type" value="ministry">
          <input type="hidden" name="action" value="add">
          <input name="name" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" placeholder="Ministry name" required>
          <textarea name="description" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" rows="2" placeholder="Description"></textarea>
          <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Add Ministry</button>
        </form>
        <div class="space-y-2 max-h-[360px] overflow-y-auto">
          <?php foreach ($ministries as $m): ?>
          <form method="post" class="border rounded-lg p-3 space-y-2 bg-white">
            <?php echo rgcCsrfField('admin_content'); ?>
            <input type="hidden" name="type" value="ministry">
            <input type="hidden" name="id" value="<?php echo (int)($m['id'] ?? 0); ?>">
            <input name="name" value="<?php echo htmlspecialchars($m['name'] ?? ''); ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <textarea name="description" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" rows="2"><?php echo htmlspecialchars($m['description'] ?? ''); ?></textarea>
            <div class="flex gap-2">
              <button name="action" value="update" class="text-xs px-3 py-1 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">Save</button>
              <button name="action" value="delete" class="text-xs px-3 py-1 rounded bg-red-50 text-red-700 border border-red-200">Delete</button>
            </div>
          </form>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-3">Missions Projects</h2>
        <form method="post" class="space-y-2 mb-4 rounded-lg border border-slate-200 p-3 bg-slate-50">
          <?php echo rgcCsrfField('admin_content'); ?>
          <input type="hidden" name="type" value="project">
          <input type="hidden" name="action" value="add">
          <input name="title" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" placeholder="Project title" required>
          <textarea name="description" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" rows="2" placeholder="Description"></textarea>
          <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Add Project</button>
        </form>
        <div class="space-y-2 max-h-[360px] overflow-y-auto">
          <?php foreach ($projects as $p): ?>
          <form method="post" class="border rounded-lg p-3 space-y-2 bg-white">
            <?php echo rgcCsrfField('admin_content'); ?>
            <input type="hidden" name="type" value="project">
            <input type="hidden" name="id" value="<?php echo (int)($p['id'] ?? 0); ?>">
            <input name="title" value="<?php echo htmlspecialchars($p['title'] ?? ''); ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <textarea name="description" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" rows="2"><?php echo htmlspecialchars($p['description'] ?? ''); ?></textarea>
            <div class="flex gap-2">
              <button name="action" value="update" class="text-xs px-3 py-1 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">Save</button>
              <button name="action" value="delete" class="text-xs px-3 py-1 rounded bg-red-50 text-red-700 border border-red-200">Delete</button>
            </div>
          </form>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-3">Testimonials</h2>
        <form method="post" class="space-y-2 mb-4 rounded-lg border border-slate-200 p-3 bg-slate-50">
          <?php echo rgcCsrfField('admin_content'); ?>
          <input type="hidden" name="type" value="testimonial">
          <input type="hidden" name="action" value="add">
          <input name="name" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" placeholder="Name" required>
          <textarea name="message" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" rows="2" placeholder="Message" required></textarea>
          <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Add Testimony</button>
        </form>
        <div class="space-y-2 max-h-[360px] overflow-y-auto">
          <?php foreach ($testimonials as $t): ?>
          <form method="post" class="border rounded-lg p-3 space-y-2 bg-white">
            <?php echo rgcCsrfField('admin_content'); ?>
            <input type="hidden" name="type" value="testimonial">
            <input type="hidden" name="id" value="<?php echo (int)($t['id'] ?? 0); ?>">
            <input name="name" value="<?php echo htmlspecialchars($t['name'] ?? ''); ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <textarea name="message" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" rows="2"><?php echo htmlspecialchars($t['message'] ?? ''); ?></textarea>
            <div class="flex gap-2">
              <button name="action" value="update" class="text-xs px-3 py-1 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">Save</button>
              <button name="action" value="delete" class="text-xs px-3 py-1 rounded bg-red-50 text-red-700 border border-red-200">Delete</button>
            </div>
          </form>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow border border-slate-200 p-6">
        <h2 class="font-semibold text-slate-900 mb-3">Gallery</h2>
        <form method="post" enctype="multipart/form-data" class="space-y-2 mb-4 rounded-lg border border-slate-200 p-3 bg-slate-50">
          <?php echo rgcCsrfField('admin_content'); ?>
          <input type="hidden" name="type" value="gallery">
          <input type="hidden" name="action" value="add">
          <input name="image" type="url" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" placeholder="Image URL (or upload below)">
          <input name="image_file" type="file" accept="image/*" class="w-full text-sm border border-slate-300 rounded-lg px-3 py-2 bg-white">
          <input name="caption" class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-fuchsia-300" placeholder="Caption">
          <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm">Add Image</button>
        </form>
        <div class="space-y-2 max-h-[360px] overflow-y-auto">
          <?php foreach ($gallery as $g): ?>
          <form method="post" class="border rounded-lg p-3 space-y-2 bg-white">
            <?php echo rgcCsrfField('admin_content'); ?>
            <input type="hidden" name="type" value="gallery">
            <input type="hidden" name="id" value="<?php echo (int)($g['id'] ?? 0); ?>">
            <div class="flex items-center gap-3">
              <img src="<?php echo htmlspecialchars($g['image'] ?? ''); ?>" alt="Gallery image" class="w-14 h-14 rounded-lg object-cover border">
              <div class="flex-1">
                <input name="image" value="<?php echo htmlspecialchars($g['image'] ?? ''); ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
              </div>
            </div>
            <input name="caption" value="<?php echo htmlspecialchars($g['caption'] ?? ''); ?>" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            <div class="flex gap-2">
              <button name="action" value="update" class="text-xs px-3 py-1 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">Save</button>
              <button name="action" value="delete" class="text-xs px-3 py-1 rounded bg-red-50 text-red-700 border border-red-200">Delete</button>
            </div>
          </form>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
