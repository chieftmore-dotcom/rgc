<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/config.php';

function rgcJsonTableMap(): array {
  static $map = null;
  if ($map !== null) {
    return $map;
  }

  $map = [
    'sermons.json' => [
      'table' => 'sermons',
      'columns' => ['id', 'title', 'speaker', 'facebook_embed', 'scheduled_at', 'is_live', 'featured', 'created_at'],
      'bool_columns' => ['is_live', 'featured'],
    ],
    'events.json' => [
      'table' => 'events',
      'columns' => ['id', 'title', 'description', 'location', 'poster', 'event_at', 'created_at'],
      'bool_columns' => [],
    ],
    'ministries.json' => [
      'table' => 'ministries',
      'columns' => ['id', 'name', 'description', 'created_at'],
      'bool_columns' => [],
    ],
    'projects.json' => [
      'table' => 'projects',
      'columns' => ['id', 'title', 'description', 'created_at'],
      'bool_columns' => [],
    ],
    'testimonials.json' => [
      'table' => 'testimonials',
      'columns' => ['id', 'name', 'message', 'created_at'],
      'bool_columns' => [],
    ],
    'gallery.json' => [
      'table' => 'gallery',
      'columns' => ['id', 'image', 'caption', 'created_at'],
      'bool_columns' => [],
    ],
    'comments.json' => [
      'table' => 'comments',
      'columns' => ['id', 'sermon_id', 'name', 'comment', 'created_at'],
      'bool_columns' => [],
    ],
    'prayer_requests.json' => [
      'table' => 'prayer_requests',
      'columns' => ['id', 'name', 'email', 'request', 'created_at'],
      'bool_columns' => [],
    ],
  ];

  return $map;
}

function rgcDefaultSettings(): array {
  return [
    'maintenance_mode' => false,
    'maintenance_message' => 'We are performing maintenance. Please check back shortly.',
    'broadcast_enabled' => true,
    'broadcast_message' => 'Welcome to Redeemed Gospel Church Eldoret. Sunday Service: 9:00 AM.',
    'force_logout_at' => 0,
    'maintenance_bypass_minutes' => 30,
  ];
}

function rgcLoadSettingsFromDb(array $default): array {
  if (!rgcDbAvailable()) {
    return $default;
  }
  try {
    $stmt = rgcDb()->query('SELECT maintenance_mode, maintenance_message, broadcast_enabled, broadcast_message, force_logout_at, maintenance_bypass_minutes FROM app_settings WHERE id = 1 LIMIT 1');
    $row = $stmt->fetch();
  } catch (Throwable $e) {
    return $default;
  }
  if (!$row) {
    return $default;
  }
  return [
    'maintenance_mode' => !empty($row['maintenance_mode']),
    'maintenance_message' => (string) ($row['maintenance_message'] ?? $default['maintenance_message']),
    'broadcast_enabled' => !empty($row['broadcast_enabled']),
    'broadcast_message' => (string) ($row['broadcast_message'] ?? $default['broadcast_message']),
    'force_logout_at' => (int) ($row['force_logout_at'] ?? 0),
    'maintenance_bypass_minutes' => (int) ($row['maintenance_bypass_minutes'] ?? $default['maintenance_bypass_minutes']),
  ];
}

function rgcSaveSettingsToDb(array $data): void {
  if (!rgcDbAvailable()) {
    return;
  }
  $defaults = rgcDefaultSettings();
  $payload = [
    'maintenance_mode' => !empty($data['maintenance_mode']) ? 1 : 0,
    'maintenance_message' => (string) ($data['maintenance_message'] ?? $defaults['maintenance_message']),
    'broadcast_enabled' => !empty($data['broadcast_enabled']) ? 1 : 0,
    'broadcast_message' => (string) ($data['broadcast_message'] ?? $defaults['broadcast_message']),
    'force_logout_at' => (int) ($data['force_logout_at'] ?? 0),
    'maintenance_bypass_minutes' => (int) ($data['maintenance_bypass_minutes'] ?? $defaults['maintenance_bypass_minutes']),
  ];
  $sql = 'INSERT INTO app_settings (id, maintenance_mode, maintenance_message, broadcast_enabled, broadcast_message, force_logout_at, updated_at)
          VALUES (1, :maintenance_mode, :maintenance_message, :broadcast_enabled, :broadcast_message, :force_logout_at, NOW())
          ON DUPLICATE KEY UPDATE
            maintenance_mode = VALUES(maintenance_mode),
            maintenance_message = VALUES(maintenance_message),
            broadcast_enabled = VALUES(broadcast_enabled),
            broadcast_message = VALUES(broadcast_message),
            force_logout_at = VALUES(force_logout_at),
            maintenance_bypass_minutes = :maintenance_bypass_minutes,
            updated_at = NOW()';
  try {
    $stmt = rgcDb()->prepare($sql);
    $stmt->execute([
      ':maintenance_mode' => $payload['maintenance_mode'],
      ':maintenance_message' => $payload['maintenance_message'],
      ':broadcast_enabled' => $payload['broadcast_enabled'],
      ':broadcast_message' => $payload['broadcast_message'],
      ':force_logout_at' => $payload['force_logout_at'],
      ':maintenance_bypass_minutes' => $payload['maintenance_bypass_minutes'],
    ]);
  } catch (Throwable $e) {
    return;
  }
}

function rgcLoadRowsFromDb(string $file, array $default): array {
  if (!rgcDbAvailable()) {
    return $default;
  }
  $map = rgcJsonTableMap()[$file] ?? null;
  if ($map === null) {
    return $default;
  }
  $columns = implode(', ', $map['columns']);
  $table = $map['table'];
  try {
    $stmt = rgcDb()->query("SELECT {$columns} FROM {$table} ORDER BY id ASC");
    $rows = $stmt->fetchAll();
  } catch (Throwable $e) {
    return $default;
  }
  foreach ($rows as &$row) {
    foreach ($map['bool_columns'] as $boolCol) {
      if (array_key_exists($boolCol, $row)) {
        $row[$boolCol] = !empty($row[$boolCol]);
      }
    }
  }
  unset($row);
  return $rows;
}

function rgcSaveRowsToDb(string $file, array $data): void {
  if (!rgcDbAvailable()) {
    return;
  }
  $map = rgcJsonTableMap()[$file] ?? null;
  if ($map === null) {
    return;
  }

  $table = $map['table'];
  $columns = $map['columns'];
  $boolColumns = $map['bool_columns'];

  try {
    rgcDb()->beginTransaction();
  } catch (Throwable $e) {
    return;
  }
  try {
    rgcDb()->exec("DELETE FROM {$table}");

    foreach ($data as $row) {
      if (!is_array($row)) {
        continue;
      }
      $insertCols = [];
      $params = [];

      foreach ($columns as $column) {
        if ($column === 'id') {
          $idValue = (int) ($row['id'] ?? 0);
          if ($idValue > 0) {
            $insertCols[] = 'id';
            $params[':id'] = $idValue;
          }
          continue;
        }
        if ($column === 'created_at') {
          $createdAt = trim((string) ($row['created_at'] ?? ''));
          if ($createdAt !== '') {
            $insertCols[] = 'created_at';
            $params[':created_at'] = $createdAt;
          }
          continue;
        }
        if (in_array($column, $boolColumns, true)) {
          $insertCols[] = $column;
          $params[':' . $column] = !empty($row[$column]) ? 1 : 0;
          continue;
        }
        $insertCols[] = $column;
        $params[':' . $column] = isset($row[$column]) ? (string) $row[$column] : '';
      }

      if (empty($insertCols)) {
        continue;
      }

      $placeholders = array_map(static fn($col) => ':' . $col, $insertCols);
      $sql = sprintf(
        'INSERT INTO %s (%s) VALUES (%s)',
        $table,
        implode(', ', $insertCols),
        implode(', ', $placeholders)
      );
      $stmt = rgcDb()->prepare($sql);
      $stmt->execute($params);
    }

    rgcDb()->commit();
  } catch (Throwable $e) {
    if (rgcDb()->inTransaction()) {
      rgcDb()->rollBack();
    }
    return;
  }
}

function rgcLoadJson($file, $default) {
  if ($file === 'settings.json') {
    return rgcLoadSettingsFromDb(is_array($default) ? $default : rgcDefaultSettings());
  }
  if (isset(rgcJsonTableMap()[$file])) {
    return rgcLoadRowsFromDb($file, is_array($default) ? $default : []);
  }
  return is_array($default) ? $default : [];
}

function rgcSaveJson($file, $data) {
  if ($file === 'settings.json') {
    rgcSaveSettingsToDb(is_array($data) ? $data : []);
    return;
  }
  if (isset(rgcJsonTableMap()[$file])) {
    rgcSaveRowsToDb($file, is_array($data) ? $data : []);
  }
}

function rgcRecordOutboundEmail(string $mailTo, string $subject, string $body, string $status, ?string $error = null): void {
  if (!rgcDbAvailable()) {
    return;
  }
  try {
    $stmt = rgcDb()->prepare(
      'INSERT INTO outbound_emails (mail_to, subject, body, status, error_message, created_at)
       VALUES (:mail_to, :subject, :body, :status, :error_message, NOW())'
    );
    $stmt->execute([
      ':mail_to' => $mailTo,
      ':subject' => $subject,
      ':body' => $body,
      ':status' => $status,
      ':error_message' => $error,
    ]);
  } catch (Throwable $e) {
    return;
  }
}

function rgcSendMail(string $mailTo, string $subject, string $body): bool {
  $mode = strtolower((string) rgcConfig('mail.mode', 'test'));
  $from = (string) rgcConfig('mail.from', 'no-reply@redeemed.local');

  if ($mode === 'phpmail') {
    $headers = 'From: ' . $from;
    $sent = @mail($mailTo, $subject, $body, $headers);
    rgcRecordOutboundEmail($mailTo, $subject, $body, $sent ? 'sent' : 'failed', $sent ? null : 'mail() returned false');
    return $sent;
  }

  rgcRecordOutboundEmail($mailTo, $subject, $body, 'queued_test', null);
  return true;
}

function rgcCsrfToken(string $scope = 'default'): string {
  if (!isset($_SESSION['csrf_tokens']) || !is_array($_SESSION['csrf_tokens'])) {
    $_SESSION['csrf_tokens'] = [];
  }
  if (empty($_SESSION['csrf_tokens'][$scope])) {
    $_SESSION['csrf_tokens'][$scope] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_tokens'][$scope];
}

function rgcCsrfField(string $scope = 'default'): string {
  $token = rgcCsrfToken($scope);
  return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

function rgcVerifyCsrf(string $scope = 'default'): bool {
  $token = (string) ($_POST['_csrf'] ?? '');
  $expected = $_SESSION['csrf_tokens'][$scope] ?? '';
  return $token !== '' && $expected !== '' && hash_equals($expected, $token);
}

function rgcRequireCsrf(string $scope = 'default'): void {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
  }
  if (rgcVerifyCsrf($scope)) {
    return;
  }
  http_response_code(419);
  echo 'CSRF token mismatch. Refresh and try again.';
  exit;
}

$church = ['name' => 'Redeemed Gospel Church Eldoret', 'mission' => 'We believe in the Gospel\'s power to redeem, restore, and renew individuals, families, and communities.'];
$rgcSettings = rgcLoadJson('settings.json', rgcDefaultSettings());

function rgcMaintenanceOn() {
  global $rgcSettings;
  return !empty($rgcSettings['maintenance_mode']);
}

function rgcBroadcastMessage() {
  global $rgcSettings;
  if (!empty($rgcSettings['broadcast_enabled']) && !empty($rgcSettings['broadcast_message'])) {
    return (string) $rgcSettings['broadcast_message'];
  }
  return '';
}

function rgcNextId($rows) {
  $max = 0;
  foreach ($rows as $row) {
    $id = (int) ($row['id'] ?? 0);
    if ($id > $max) {
      $max = $id;
    }
  }
  return $max + 1;
}

function rgcCurrentUser() {
  return $_SESSION['user'] ?? null;
}

function rgcIsSuperAdmin() {
  $user = rgcCurrentUser();
  return $user && ($user['role'] ?? '') === 'super_admin';
}

function rgcIsAdminUser() {
  $user = rgcCurrentUser();
  return $user && in_array(($user['role'] ?? ''), ['super_admin', 'admin'], true);
}

function rgcEnforcePublicAccess() {
  if (!rgcMaintenanceOn()) {
    return;
  }
  $isAdmin = rgcIsAdminUser();
  $bypassUntil = (int) ($_SESSION['maintenance_bypass_until'] ?? 0);
  $hasBypass = $isAdmin && $bypassUntil > time();
  if (!$hasBypass) {
    header('Location: /redeemed-gospel-church/maintenance.php');
    exit;
  }
}

function rgcPublicUser() {
  return $_SESSION['public_user'] ?? null;
}

function rgcPublicRequireLogin(string $returnTo = '/redeemed-gospel-church/index.php') {
  if (isset($_SESSION['public_user'])) {
    return;
  }
  $r = urlencode($returnTo);
  header('Location: /redeemed-gospel-church/user/login.php?r=' . $r);
  exit;
}

function rgcPublicRegister(string $name, string $email, string $password): array {
  if (!rgcDbAvailable()) {
    return ['ok' => false, 'error' => 'Database unavailable'];
  }
  $name = trim($name);
  $email = strtolower(trim($email));
  $password = trim($password);
  if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    return ['ok' => false, 'error' => 'Provide name, valid email, and 8+ char password'];
  }
  $stmt = rgcDb()->prepare('SELECT id FROM public_users WHERE email = :email LIMIT 1');
  $stmt->execute([':email' => $email]);
  if ($stmt->fetch()) {
    return ['ok' => false, 'error' => 'Email already registered'];
  }
  $stmt = rgcDb()->prepare('INSERT INTO public_users (email, password_hash, full_name, is_verified, created_at, updated_at) VALUES (:email, :hash, :name, 1, NOW(), NOW())');
  $stmt->execute([':email' => $email, ':hash' => password_hash($password, PASSWORD_DEFAULT), ':name' => $name]);
  return ['ok' => true];
}

function rgcPublicLogin(string $email, string $password): array {
  if (!rgcDbAvailable()) {
    return ['ok' => false, 'error' => 'Database unavailable'];
  }
  $email = strtolower(trim($email));
  $password = trim($password);
  $stmt = rgcDb()->prepare('SELECT id, email, full_name, password_hash FROM public_users WHERE email = :email LIMIT 1');
  $stmt->execute([':email' => $email]);
  $row = $stmt->fetch();
  if (!$row || !password_verify($password, (string) ($row['password_hash'] ?? ''))) {
    return ['ok' => false, 'error' => 'Invalid credentials'];
  }
  try {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $up = rgcDb()->prepare('UPDATE public_users SET last_login_at = NOW(), last_active_at = NOW(), updated_at = NOW() WHERE id = :id');
    $up->execute([':id' => (int) $row['id']]);
  } catch (Throwable $e) {}
  $_SESSION['public_user'] = [
    'id' => (int) $row['id'],
    'email' => (string) $row['email'],
    'name' => (string) $row['full_name'],
  ];
  return ['ok' => true];
}

function rgcTouchPublicActivity(): void {
  if (!rgcDbAvailable()) {
    return;
  }
  if (empty($_SESSION['public_user']['id'])) {
    return;
  }
  $last = (int) ($_SESSION['public_last_touch'] ?? 0);
  if (time() - $last < 60) {
    return;
  }
  $_SESSION['public_last_touch'] = time();
  try {
    $stmt = rgcDb()->prepare('UPDATE public_users SET last_active_at = NOW(), updated_at = NOW() WHERE id = :id');
    $stmt->execute([':id' => (int) $_SESSION['public_user']['id']]);
  } catch (Throwable $e) {}
}

if (!empty($_SESSION['public_user']['id'])) {
  rgcTouchPublicActivity();
}
