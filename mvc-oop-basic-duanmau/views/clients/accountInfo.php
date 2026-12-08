<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thông tin tài khoản — LogG</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#fff8f6] text-[#221a18] font-sans">
  <header class="border-b border-[#dbc1bc] bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-4">
      <a href="<?= BASE_URL ?>?action=clients_home" class="flex items-center gap-3 font-semibold text-[#6d2417]">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#6d2417] text-white">L</span>
        <span>LogG</span>
      </a>
      <nav class="flex flex-wrap items-center gap-5 text-sm font-medium" aria-label="Điều hướng chính">
        <a href="<?= BASE_URL ?>?action=clients_home" class="text-[#55423f] hover:text-[#6d2417]">Trang chủ</a>
        <a href="<?= BASE_URL ?>?action=cart_page" class="text-[#55423f] hover:text-[#6d2417]">Giỏ hàng</a>
        <span class="font-semibold text-[#6d2417]"><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></span>
      </nav>
    </div>
  </header>

  <main class="mx-auto max-w-4xl px-6 py-10">
    <nav aria-label="Breadcrumb" class="mb-5 text-sm text-[#55423f]">
      <a href="<?= BASE_URL ?>?action=clients_home" class="hover:text-[#6d2417]">Trang chủ</a>
      <span class="mx-2">/</span>
      <span class="text-[#221a18]">Thông tin tài khoản</span>
    </nav>

    <section class="overflow-hidden rounded-xl border border-[#dbc1bc] bg-white">
      <div class="bg-[#fff0ee] px-6 py-7">
        <p class="text-sm font-medium text-[#6d2417]">Hồ sơ của bạn</p>
        <h1 class="mt-2 text-3xl font-semibold"><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></h1>
      </div>

      <dl class="grid grid-cols-1 gap-px bg-[#eee0dd] sm:grid-cols-2">
        <div class="bg-white px-6 py-5">
          <dt class="text-sm text-[#55423f]">Tên tài khoản</dt>
          <dd class="mt-1 font-medium"><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div class="bg-white px-6 py-5">
          <dt class="text-sm text-[#55423f]">Email</dt>
          <dd class="mt-1 font-medium"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div class="bg-white px-6 py-5">
          <dt class="text-sm text-[#55423f]">Số điện thoại</dt>
          <dd class="mt-1 font-medium"><?= htmlspecialchars($user['phonenumber'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
        <div class="bg-white px-6 py-5">
          <dt class="text-sm text-[#55423f]">Vai trò</dt>
          <dd class="mt-1 font-medium">Người dùng</dd>
        </div>
        <div class="bg-white px-6 py-5 sm:col-span-2">
          <dt class="text-sm text-[#55423f]">Ngày tạo tài khoản</dt>
          <dd class="mt-1 font-medium"><?= htmlspecialchars($user['created_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></dd>
        </div>
      </dl>

      <div class="border-t border-[#eee0dd] px-6 py-5">
        <p class="mb-4 text-sm text-[#55423f]">Mật khẩu không được hiển thị để bảo vệ thông tin đăng nhập.</p>
        <a href="<?= BASE_URL ?>?action=clients_home" class="inline-flex rounded-lg bg-[#6d2417] px-5 py-3 font-medium text-white hover:bg-[#8b3a2b]">Quay lại trang chủ</a>
      </div>
    </section>
  </main>
</body>
</html>
