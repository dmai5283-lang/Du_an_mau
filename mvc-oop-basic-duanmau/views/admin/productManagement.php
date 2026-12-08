<!DOCTYPE html><html lang="vi"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý sản phẩm Admin — LogG Fashion</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config" data-stitch-original-src="75d8fd948821a193===../../tailwind.config.js">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'accent': '#B85C4B',
        'success': '#186963',
        'warning': '#9C6B62',
        'light-primary': '#6D2417',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#8B3A2B',
        'light-on-primary-container': '#FFB6A7',
        'light-secondary': '#80534A',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FFC4B8',
        'light-on-secondary-container': '#7B4E46',
        'light-tertiary': '#004440',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#005E58',
        'light-on-tertiary-container': '#8CD5CD',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FFF8F6',
        'light-on-background': '#221A18',
        'light-surface': '#FFF8F6',
        'light-surface-dim': '#E7D6D3',
        'light-surface-bright': '#FFF8F6',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#FFF0EE',
        'light-surface-container': '#FCEAE7',
        'light-surface-container-high': '#F6E4E1',
        'light-surface-container-highest': '#F0DFDB',
        'light-on-surface': '#221A18',
        'light-surface-variant': '#F8DCD7',
        'light-on-surface-variant': '#55423F',
        'light-outline': '#88726E',
        'light-outline-variant': '#DBC1BC',
        'light-inverse-surface': '#382E2C',
        'light-inverse-on-surface': '#FFEDEA',
        'light-inverse-primary': '#FFB4A6',
        'dark-primary': '#FFB4A6',
        'dark-on-primary': '#5D180C',
        'dark-primary-container': '#8B3A2B',
        'dark-on-primary-container': '#FFB6A7',
        'dark-secondary': '#F3B9AD',
        'dark-on-secondary': '#4B261F',
        'dark-secondary-container': '#683E36',
        'dark-on-secondary-container': '#E4ABA0',
        'dark-tertiary': '#8BD4CC',
        'dark-on-tertiary': '#003733',
        'dark-tertiary-container': '#005E58',
        'dark-on-tertiary-container': '#8CD5CD',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#1A1110',
        'dark-on-background': '#F0DFDB',
        'dark-surface': '#1A1110',
        'dark-surface-dim': '#1A1110',
        'dark-surface-bright': '#413735',
        'dark-surface-container-lowest': '#140C0B',
        'dark-surface-container-low': '#221A18',
        'dark-surface-container': '#271D1C',
        'dark-surface-container-high': '#312826',
        'dark-surface-container-highest': '#3D3230',
        'dark-on-surface': '#F0DFDB',
        'dark-surface-variant': '#55423F',
        'dark-on-surface-variant': '#DBC1BC',
        'dark-outline': '#A38B87',
        'dark-outline-variant': '#55423F',
        'dark-inverse-surface': '#F0DFDB',
        'dark-inverse-on-surface': '#382E2C',
        'dark-inverse-primary': '#994535',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"STIX Two Text"', 'sans-serif'],
        'headline': ['"STIX Two Text"', 'sans-serif'],
        'title': ['"Commissioner"', 'sans-serif'],
        'body': ['"Commissioner"', 'sans-serif'],
        'label': ['"Commissioner"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.5px', fontWeight: '600' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-lg': ['34px', { lineHeight: '42px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '21px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '500' }],
        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '160ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600;700&amp;family=STIX+Two+Text:wght@500;600;700&amp;family=Source+Code+Pro:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Admin Header -->
    <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-xl">
          <a href="<?= BASE_URL ?>?action=admin_home" class="flex items-center gap-gutter-sm text-light-on-surface hover:text-light-primary transition-colors duration-state-change">
            <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <rect width="36" height="36" rx="8" fill="#6D2417"></rect>
              <path d="M11 10V25H19" stroke="#FFF8F6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M25 14.5C23.8 13.2 22 12.5 20.2 12.5C16.8 12.5 14.2 15.1 14.2 18.5C14.2 21.9 16.8 24.5 20.2 24.5C23.1 24.5 25.2 22.7 25.5 19.5H20.5" stroke="#FFB4A6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-headline text-headline-md tracking-tight">LogG</span>
            <span class="px-gutter-sm py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md">Admin</span>
          </a>

          <nav class="hidden md:flex items-center gap-gutter-lg" aria-label="Điều hướng quản trị">
            <a href="<?= BASE_URL ?>?action=admin_home" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Trang chủ</a>
            <a href="<?= BASE_URL ?>?action=admin_home#admin-categories" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Quản lý danh mục</a>
            <a href="<?= BASE_URL ?>?action=product_management" class="font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-1">Quản lý sản phẩm</a>
          </nav>
        </div>

        <div class="flex items-center gap-gutter-md flex-1 justify-end max-w-xl">
          <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="relative flex items-center flex-1 max-w-xs">
            <span class="sr-only">Tìm kiếm sản phẩm hoặc mã SKU</span>
            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-outline text-[18px]">search</span>
            <input type="search" placeholder="Tìm mã SP, tên sản phẩm..." class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-gutter-xs font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </label>

          <form method="post" action="<?= BASE_URL ?>?action=logout">
            <button type="submit" class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-xs rounded-full border border-light-primary bg-light-primary-container text-light-on-primary-container hover:bg-light-primary hover:text-light-on-primary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
              <span class="font-label text-label-lg">Đăng xuất</span>
            </button>
          </form>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl">
      <!-- Breadcrumb -->
      <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant mb-gutter-md">
        <a href="<?= BASE_URL ?>?action=admin_home" class="hover:text-light-primary">Trang chủ Admin</a>
        <span>/</span>
        <span class="text-light-on-surface">Quản lý sản phẩm</span>
      </nav>

      <?php if (isset($_GET['product_deleted'])): ?>
        <p class="mb-gutter-md rounded border border-light-tertiary bg-light-tertiary-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-tertiary-container">Đã xóa sản phẩm và dữ liệu liên quan.</p>
      <?php endif; ?>

      <!-- Page Header with Dedicated Add Product Button -->
      <div class="flex flex-wrap items-end justify-between gap-gutter-md mb-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
          <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Quản lý sản phẩm</h1>
          <p class="font-body text-body-md text-light-on-surface-variant">Theo dõi danh sách toàn bộ sản phẩm LogG và thao tác xem, sửa, xóa từng mặt hàng.</p>
        </div>

        <a href="<?= BASE_URL ?>?action=admin_product_new" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-12 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
          <span data-design-text-token="label-lg">Thêm sản phẩm</span>
        </a>
      </div>

      <!-- Filter Strip -->
      <div class="p-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low flex flex-wrap items-center justify-between gap-gutter-md mb-gutter-lg">
        <div class="flex flex-wrap items-center gap-gutter-md">
          <form method="get" action="<?= BASE_URL ?>" class="flex flex-wrap items-center gap-gutter-md">
            <input type="hidden" name="action" value="product_management">
            <label class="flex items-center gap-gutter-sm font-label text-label-md text-light-on-surface-variant">
              <span>Danh mục:</span>
              <select name="id" onchange="this.form.submit()" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-xs font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?= (int) $category['id'] ?>" <?= (string) $categoryId === (string) $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </label>
            <label class="flex items-center gap-gutter-sm font-label text-label-md text-light-on-surface-variant">
              <span>Tồn kho:</span>
              <select name="status" onchange="this.form.submit()" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-xs font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="all" <?= $stockStatus === 'all' ? 'selected' : '' ?>>Tất cả</option>
                <option value="in_stock" <?= $stockStatus === 'in_stock' ? 'selected' : '' ?>>Còn hàng</option>
                <option value="low_stock" <?= $stockStatus === 'low_stock' ? 'selected' : '' ?>>Sắp hết</option>
                <option value="out_of_stock" <?= $stockStatus === 'out_of_stock' ? 'selected' : '' ?>>Hết hàng</option>
              </select>
            </label>
          </form>
        </div>
        <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">Hiển thị <?= count($products) ?> sản phẩm</span>
      </div>

      <!-- Product Management Table -->
      <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-label-md text-light-on-surface-variant">
              <th class="py-gutter-sm px-gutter-md">Sản phẩm</th>
              <th class="py-gutter-sm px-gutter-md">Mã SP</th>
              <th class="py-gutter-sm px-gutter-md">Danh mục</th>
              <th class="py-gutter-sm px-gutter-md">Giá bán</th>
              <th class="py-gutter-sm px-gutter-md">Trạng thái</th>
              <th class="py-gutter-sm px-gutter-md text-right">Thao tác</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
            <?php if (empty($products)): ?>
              <tr>
                <td colspan="6" class="py-gutter-lg px-gutter-md text-center text-light-on-surface-variant">
                  Không có sản phẩm phù hợp với bộ lọc.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($products as $product): ?>
                <?php
                  $stock = (int) $product['quantity'];
                  if ($stock > 5) {
                      $stockLabel = 'Còn hàng';
                      $stockClass = 'bg-light-tertiary-container text-light-on-tertiary-container';
                  } elseif ($stock > 0) {
                      $stockLabel = 'Sắp hết';
                      $stockClass = 'bg-light-error-container text-light-on-error-container';
                  } else {
                      $stockLabel = 'Hết hàng';
                      $stockClass = 'bg-light-surface-container text-light-on-surface-variant';
                  }
                  $productName = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
                  $productImage = htmlspecialchars(
                      BASE_ASSETS_UPLOADS . ltrim($product['image'] ?? '', '/\\'),
                      ENT_QUOTES,
                      'UTF-8'
                  );
                ?>
                <tr
                  class="cursor-pointer hover:bg-light-surface-container-low transition-colors duration-state-change"
                  role="link"
                  tabindex="0"
                  aria-label="Mở chi tiết <?= $productName ?>"
                  onclick="window.location.href='<?= BASE_URL ?>?action=admin_product_info&id=<?= (int) $product['id'] ?>'"
                  onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); window.location.href='<?= BASE_URL ?>?action=admin_product_info&id=<?= (int) $product['id'] ?>'; }"
                >
                  <td class="py-gutter-md px-gutter-md">
                    <div class="flex items-center gap-gutter-md">
                      <?php if (!empty($product['image'])): ?>
                        <img src="<?= $productImage ?>" alt="<?= $productName ?>" class="w-12 h-16 rounded object-cover bg-light-surface-container shrink-0">
                      <?php endif; ?>
                      <span class="font-title text-title-md text-light-on-surface"><?= $productName ?></span>
                    </div>
                  </td>
                  <td class="py-gutter-md px-gutter-md font-mono text-mono-md text-light-on-surface-variant">SP-<?= (int) $product['id'] ?></td>
                  <td class="py-gutter-md px-gutter-md text-light-on-surface-variant"><?= htmlspecialchars($product['name_cate'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td class="py-gutter-md px-gutter-md font-title text-title-md text-light-primary tabular-nums"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</td>
                  <td class="py-gutter-md px-gutter-md">
                    <span class="px-gutter-sm py-0.5 rounded-full <?= $stockClass ?> font-label text-label-md"><?= $stockLabel ?></span>
                  </td>
                  <td class="py-gutter-md px-gutter-md">
                    <div class="flex items-center justify-end gap-gutter-xs">
                      <span class="px-gutter-sm py-gutter-xs rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-md">Chi tiết</span>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </main>

    <!-- Admin Footer -->
    <footer class="bg-light-surface-container-low border-t border-light-outline-variant mt-auto">
      <div class="max-w-7xl mx-auto px-page-margin py-section grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-4 flex flex-col gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <svg width="28" height="28" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <rect width="36" height="36" rx="8" fill="#6D2417"></rect>
              <path d="M11 10V25H19" stroke="#FFF8F6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M25 14.5C23.8 13.2 22 12.5 20.2 12.5C16.8 12.5 14.2 15.1 14.2 18.5C14.2 21.9 16.8 24.5 20.2 24.5C23.1 24.5 25.2 22.7 25.5 19.5H20.5" stroke="#FFB4A6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-headline text-headline-md text-light-on-surface">LogG</span>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-xs">
            Thời trang thiết kế tối giản, chất liệu thân thiện và trải nghiệm mua sắm tinh gọn tại Việt Nam.
          </p>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-on-surface">Danh mục</h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li><a href="../logg-category-products-admin/DanhMucSanPhamAdmin.html" class="hover:text-light-primary">Áo Sơ Mi &amp; Blazer</a></li>
            <li><a href="../logg-category-products-admin/DanhMucSanPhamAdmin.html" class="hover:text-light-primary">Đầm &amp; Váy Thiết Kế</a></li>
            <li><a href="../logg-category-products-admin/DanhMucSanPhamAdmin.html" class="hover:text-light-primary">Quần Âu &amp; Chân Váy</a></li>
            <li><a href="../logg-category-products-admin/DanhMucSanPhamAdmin.html" class="hover:text-light-primary">Phụ Kiện Da &amp; Khăn</a></li>
          </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-on-surface">Thông tin cửa hàng</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">42 Đồng Khởi, Quận 1, TP. Hồ Chí Minh</p>
          <p class="font-mono text-mono-md text-light-on-surface-variant">cskh@logg.vn • 1900 6868</p>
        </div>
      </div>
    </footer>
  </div>

  <div id="admin-toast" class="hidden fixed bottom-6 right-6 z-50 rounded-md bg-light-inverse-surface text-light-inverse-on-surface px-gutter-lg py-gutter-md font-label text-label-lg border border-light-outline"></div>

  <script>
    window.openAdminToast = function (msg) {
      var t = document.getElementById('admin-toast');
      if (!t) return;
      t.textContent = '[Admin] ' + msg;
      t.classList.remove('hidden');
      clearTimeout(window.__toastTimer);
      window.__toastTimer = setTimeout(function () { t.classList.add('hidden'); }, 2600);
    };
  </script>


</body></html>