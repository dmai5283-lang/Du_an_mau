<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý tài khoản — LogG</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#fff8f6] text-[#221a18] font-sans">
  <header class="sticky top-0 z-10 border-b border-[#dbc1bc] bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-4">
      <a href="<?= BASE_URL ?>?action=admin_home" class="flex items-center gap-3 font-semibold text-[#6d2417]">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#6d2417] text-white">L</span>
        <span>LogG <span class="rounded-full bg-[#6d2417] px-2 py-1 text-xs text-white">Admin</span></span>
      </a>
      <nav class="flex flex-wrap items-center gap-5 text-sm font-medium" aria-label="Điều hướng quản trị">
        <a href="<?= BASE_URL ?>?action=admin_home" class="text-[#55423f] hover:text-[#6d2417]">Trang chủ</a>
        <a href="<?= BASE_URL ?>?action=product_management" class="text-[#55423f] hover:text-[#6d2417]">Quản lý sản phẩm</a>
        <a href="<?= BASE_URL ?>?action=user_management" class="border-b-2 border-[#6d2417] pb-1 text-[#6d2417]">Quản lý tài khoản</a>
      </nav>
      <form method="post" action="<?= BASE_URL ?>?action=logout">
        <button type="submit" class="rounded-full border border-[#6d2417] px-4 py-2 text-sm font-medium text-[#6d2417] hover:bg-[#6d2417] hover:text-white">Đăng xuất</button>
      </form>
    </div>
  </header>

  <main class="mx-auto max-w-7xl px-6 py-10">
    <nav aria-label="Breadcrumb" class="mb-5 text-sm text-[#55423f]">
      <a href="<?= BASE_URL ?>?action=admin_home" class="hover:text-[#6d2417]">Trang chủ Admin</a>
      <span class="mx-2">/</span>
      <span class="text-[#221a18]">Quản lý tài khoản</span>
    </nav>

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-3xl font-semibold">Quản lý tài khoản người dùng</h1>
        <p class="mt-2 text-sm text-[#55423f]">Danh sách tài khoản khách hàng đã đăng ký.</p>
      </div>
      <span class="rounded-full bg-[#fceae7] px-4 py-2 text-sm text-[#55423f]">Tổng: <?= count($users) ?> tài khoản</span>
    </div>

    <div class="overflow-x-auto rounded-xl border border-[#dbc1bc] bg-white">
      <table class="w-full border-collapse text-left">
        <thead class="bg-[#fff0ee] text-sm text-[#55423f]">
          <tr>
            <th class="px-5 py-4">Tài khoản</th>
            <th class="px-5 py-4">Email</th>
            <th class="px-5 py-4">Số điện thoại</th>
            <th class="px-5 py-4">Ngày đăng ký</th>
            <th class="px-5 py-4 text-right">Chi tiết</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#eee0dd] text-sm">
          <?php if (empty($users)): ?>
            <tr>
              <td colspan="5" class="px-5 py-10 text-center text-[#55423f]">Chưa có tài khoản người dùng nào.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($users as $user): ?>
              <?php $userId = (int) $user['id']; ?>
              <tr
                class="cursor-pointer hover:bg-[#fff8f6] focus:bg-[#fff8f6]"
                role="link"
                tabindex="0"
                aria-label="Xem tài khoản <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>"
                onclick="window.location.href='<?= BASE_URL ?>?action=admin_user_info&id=<?= $userId ?>'"
                onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='<?= BASE_URL ?>?action=admin_user_info&id=<?= $userId ?>'; }"
              >
                <td class="px-5 py-4 font-medium"><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="px-5 py-4"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="px-5 py-4"><?= htmlspecialchars($user['phonenumber'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td class="px-5 py-4"><?= htmlspecialchars($user['created_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                <td class="px-5 py-4 text-right font-medium text-[#6d2417]">Xem →</td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
