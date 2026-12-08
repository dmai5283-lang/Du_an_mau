<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm sản phẩm — LogG</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#fff8f6] text-[#221a18] font-sans">
  <header class="sticky top-0 z-10 border-b border-[#dbc1bc] bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-5 px-6 py-4">
      <a href="<?= BASE_URL ?>?action=admin_home" class="flex items-center gap-3 font-semibold text-[#6d2417]">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#6d2417] text-white">L</span>
        <span>LogG <span class="rounded-full bg-[#6d2417] px-2 py-1 text-xs text-white">Admin</span></span>
      </a>
      <nav class="flex flex-wrap items-center gap-5 text-sm font-medium" aria-label="Điều hướng quản trị">
        <a href="<?= BASE_URL ?>?action=admin_home" class="text-[#55423f] hover:text-[#6d2417]">Trang chủ</a>
        <a href="<?= BASE_URL ?>?action=product_management" class="text-[#55423f] hover:text-[#6d2417]">Quản lý sản phẩm</a>
        <a href="<?= BASE_URL ?>?action=user_management" class="text-[#55423f] hover:text-[#6d2417]">Quản lý tài khoản</a>
      </nav>
      <form method="post" action="<?= BASE_URL ?>?action=logout">
        <button type="submit" class="rounded-full border border-[#6d2417] px-4 py-2 text-sm font-medium text-[#6d2417] hover:bg-[#6d2417] hover:text-white">Đăng xuất</button>
      </form>
    </div>
  </header>

  <main class="mx-auto max-w-4xl px-6 py-10">
    <nav aria-label="Breadcrumb" class="mb-5 text-sm text-[#55423f]">
      <a href="<?= BASE_URL ?>?action=product_management" class="hover:text-[#6d2417]">Quản lý sản phẩm</a>
      <span class="mx-2">/</span>
      <span class="text-[#221a18]">Thêm sản phẩm</span>
    </nav>

    <section class="rounded-xl border border-[#dbc1bc] bg-white p-6 sm:p-8">
      <h1 class="text-3xl font-semibold">Thêm sản phẩm mới</h1>
      <p class="mt-2 text-sm text-[#55423f]">Nhập thông tin sản phẩm để lưu vào danh mục đã chọn.</p>

      <?php if (empty($categories)): ?>
        <p class="mt-6 rounded-lg border border-[#dbc1bc] bg-[#fff0ee] p-4 text-sm text-[#55423f]">Chưa có danh mục. Hãy tạo danh mục trước khi thêm sản phẩm.</p>
        <a href="<?= BASE_URL ?>?action=admin_home#admin-categories" class="mt-5 inline-flex rounded-lg bg-[#6d2417] px-5 py-3 font-medium text-white hover:bg-[#8b3a2b]">Đến quản lý danh mục</a>
      <?php else: ?>
        <form method="post" action="<?= BASE_URL ?>?action=admin_product_create" enctype="multipart/form-data" class="mt-6 flex flex-col gap-5">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

          <label class="flex flex-col gap-2 text-sm font-medium">
            Tên sản phẩm
            <input type="text" name="name" required maxlength="255" class="w-full rounded-lg border border-[#dbc1bc] px-4 py-3 font-normal focus:border-[#6d2417] focus:outline-none">
          </label>

          <label class="flex flex-col gap-2 text-sm font-medium">
            Mô tả
            <textarea name="description" rows="5" class="w-full rounded-lg border border-[#dbc1bc] px-4 py-3 font-normal focus:border-[#6d2417] focus:outline-none"></textarea>
          </label>

          <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <label class="flex flex-col gap-2 text-sm font-medium">
              Giá bán (₫)
              <input type="number" name="price" min="0" step="0.01" required class="w-full rounded-lg border border-[#dbc1bc] px-4 py-3 font-normal focus:border-[#6d2417] focus:outline-none">
            </label>
            <label class="flex flex-col gap-2 text-sm font-medium">
              Tồn kho
              <input type="number" name="quantity" min="0" step="1" required class="w-full rounded-lg border border-[#dbc1bc] px-4 py-3 font-normal focus:border-[#6d2417] focus:outline-none">
            </label>
          </div>

          <label class="flex flex-col gap-2 text-sm font-medium">
            Danh mục
            <select name="id_cate" required class="w-full rounded-lg border border-[#dbc1bc] bg-white px-4 py-3 font-normal focus:border-[#6d2417] focus:outline-none">
              <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="flex flex-col gap-2 text-sm font-medium">
            Ảnh sản phẩm
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required class="w-full rounded-lg border border-[#dbc1bc] px-4 py-3 font-normal">
            <span class="font-normal text-[#55423f]">JPG, PNG hoặc WebP; tối đa 5 MB.</span>
          </label>

          <div class="flex flex-wrap gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-[#6d2417] px-5 py-3 font-medium text-white hover:bg-[#8b3a2b]">Lưu sản phẩm</button>
            <a href="<?= BASE_URL ?>?action=product_management" class="rounded-lg border border-[#dbc1bc] px-5 py-3 font-medium text-[#55423f] hover:border-[#6d2417]">Hủy</a>
          </div>
        </form>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
