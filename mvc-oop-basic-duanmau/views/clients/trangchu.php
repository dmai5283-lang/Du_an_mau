<!DOCTYPE html><html lang="vi"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Trang chủ Client — LogG Fashion</title>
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
    <!-- Client Header -->
    <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-xl">
          <a href="<?= BASE_URL ?>?action=clients_home" class="flex items-center gap-gutter-sm text-light-on-surface hover:text-light-primary transition-colors duration-state-change">
            <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <rect width="36" height="36" rx="8" fill="#6D2417"></rect>
              <path d="M11 10V25H19" stroke="#FFF8F6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M25 14.5C23.8 13.2 22 12.5 20.2 12.5C16.8 12.5 14.2 15.1 14.2 18.5C14.2 21.9 16.8 24.5 20.2 24.5C23.1 24.5 25.2 22.7 25.5 19.5H20.5" stroke="#FFB4A6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-headline text-headline-md tracking-tight">LogG</span>
          </a>

          <nav class="hidden md:flex items-center gap-gutter-lg" aria-label="Điều hướng chính">
            <a href="<?= BASE_URL ?>?action=clients_home" class="font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-1">Trang chủ</a>
            <a href="<?= BASE_URL ?>?action=clients_home#categories" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Danh mục</a>
            <a href="<?= BASE_URL ?>?action=clients_home#featured-products" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Sản phẩm nổi bật</a>
          </nav>
        </div>

        <div class="flex items-center gap-gutter-md flex-1 justify-end max-w-xl">
          <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="relative flex items-center flex-1 max-w-xs">
            <span class="sr-only">Tìm kiếm sản phẩm</span>
            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-outline text-[18px]">search</span>
            <input type="search" placeholder="Tìm áo blazer, đầm linen..." class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-gutter-xs font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </label>

          <a href="<?=BASE_URL . '?action=cart_page'?>" aria-label="Giỏ hàng<?= $cartItemCount > 0 ? ', ' . (int) $cartItemCount . ' sản phẩm' : '' ?>" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
            <?php if ($cartItemCount > 0): ?>
            <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="numeric" aria-hidden="true" class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-[20px] h-5 px-gutter-xs rounded-full bg-light-primary text-light-on-primary font-label text-label-md tabular-nums">
              <span data-design-text-token="label-md"><?= (int) $cartItemCount ?></span>
            </span>
            <?php endif; ?>
          </a>

          <div class="relative group">
            <button type="button" aria-haspopup="true" class="inline-flex items-center gap-gutter-sm px-gutter-sm py-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-low text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
              <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-light-primary text-light-on-primary">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
              </span>
              <span class="hidden sm:inline font-label text-label-lg"><?= htmlspecialchars($_SESSION['username'] ?? 'Thành viên', ENT_QUOTES, 'UTF-8') ?></span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
            </button>
            <div class="absolute right-0 top-full z-50 hidden w-56 rounded-md border border-light-outline-variant bg-light-surface-container-lowest py-gutter-xs shadow-lg group-hover:block group-focus-within:block">
              <a href="<?= BASE_URL ?>?action=account_info" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">account_circle</span>
                <span>Thông tin tài khoản</span>
              </a>
              <form method="post" action="<?= BASE_URL ?>?action=logout">
                <button type="submit" class="flex w-full items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left font-body text-body-md text-light-error hover:bg-light-error-container">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                  <span>Đăng xuất</span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
      <!-- Hero Banner -->
      <section class="max-w-7xl mx-auto px-page-margin pt-gutter-lg pb-section">
        <div class="relative rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
          <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
            <div class="lg:col-span-5 p-gutter-xl lg:p-section flex flex-col justify-center gap-gutter-lg bg-light-surface-container-low">
              <span class="self-start inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">
                Bộ sưu tập Thu Đông 2026
              </span>
              <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                Thanh lịch tối giản cho nhịp sống hiện đại
              </h1>
              <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                Chất liệu linen tự nhiên, phom dáng cắt may chuẩn xác và bảng màu đất ấm áp dành riêng cho tủ đồ tinh giản.
              </p>
              <div class="flex flex-wrap items-center gap-gutter-md">
                <a href="../logg-category-products/DanhMucSanPham.html" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-12 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Khám phá bộ sưu tập</span>
                </a>
                <a href="../logg-product-detail/ChiTietSanPham.html" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-12 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Xem sản phẩm mới</span>
                </a>
              </div>
            </div>
            <div class="relative lg:col-span-7 min-h-[340px] lg:min-h-[460px] overflow-hidden bg-light-surface-container" aria-live="polite">
              <?php if (!empty($banners)): ?>
                <?php foreach ($banners as $index => $banner): ?>
                  <img
                    src="<?= htmlspecialchars(BASE_ASSETS_UPLOADS . ltrim($banner['link'], '/\\'), ENT_QUOTES, 'UTF-8') ?>"
                    alt="Banner LogG <?= $index + 1 ?>"
                    class="absolute inset-0 block w-full h-full object-cover object-center transition-opacity duration-700 <?= $index === 0 ? 'opacity-100' : 'opacity-0' ?>"
                    data-banner-slide
                    aria-hidden="<?= $index === 0 ? 'false' : 'true' ?>"
                  >
                <?php endforeach; ?>
              <?php else: ?>
                <div class="flex h-full min-h-[340px] items-center justify-center font-body text-body-md text-light-on-surface-variant">
                  Chưa có banner
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- Categories Section (Client View) -->
      <section id="categories" class="max-w-7xl mx-auto px-page-margin pb-section">
        <div class="flex flex-col gap-gutter-xs mb-gutter-lg">
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Danh mục sản phẩm</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Chọn danh mục để xem danh sách thiết kế tương ứng.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            <?php foreach($data as $cate):?>
                <a href="<?=BASE_URL . '?action=cate_list&id=' . $cate['id']?>" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden flex flex-col h-full transition-colors duration-state-change hover:border-light-primary">
                    <div class="aspect-[4/3] bg-light-surface-container overflow-hidden">
                        <?php if(!empty($cate['image'])):?>
                            <img src="<?= htmlspecialchars(BASE_ASSETS_UPLOADS . ltrim($cate['image'], '/\\'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($cate['name'], ENT_QUOTES, 'UTF-8') ?>" class="block w-full h-full object-cover object-center">
                        <?php else:?>
                            Chưa có hình ảnh
                        <?php endif;?>
                    </div>
                    <div class="p-gutter-md flex flex-col gap-gutter-xs">
                        <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface"><?=$cate['name']?></h3>
                        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">24 sản phẩm</p>
                    </div>
                </a>
            <?php endforeach;?>

        </div>
      </section>

      <!-- Featured Products -->
      <section id="featured-products" class="max-w-7xl mx-auto px-page-margin pb-section">
        <div class="flex items-end justify-between gap-gutter-md mb-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Thiết kế bán chạy</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Những sản phẩm được khách hàng LogG yêu thích nhất tuần này.</p>
          </div>
          <a href="../logg-category-products/DanhMucSanPham.html" class="font-label text-label-lg text-light-primary hover:underline">Xem tất cả</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
          <?php if (empty($products)): ?>
            <p class="col-span-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md text-center font-body text-body-md text-light-on-surface-variant">Chưa có sản phẩm.</p>
          <?php else: ?>
            <?php foreach ($products as $product): ?>
              <?php
                $productName = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
                $productImage = trim((string) ($product['image'] ?? ''));
              ?>
              <a href="<?= BASE_URL ?>?action=detail_page&id=<?= (int) $product['id'] ?>" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden flex flex-col h-full hover:border-light-primary transition-colors duration-state-change">
                <div class="aspect-[3/4] bg-light-surface-container overflow-hidden">
                  <?php if ($productImage !== ''): ?>
                    <img src="<?= htmlspecialchars(BASE_ASSETS_UPLOADS . ltrim($productImage, '/\\'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= $productName ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <span class="flex h-full items-center justify-center font-body text-body-md text-light-on-surface-variant">Chưa có hình ảnh</span>
                  <?php endif; ?>
                </div>
                <div class="p-gutter-md flex flex-col gap-gutter-xs flex-1 justify-between">
                  <div>
                    <p class="font-mono text-mono-md text-light-on-surface-variant">SP-<?= (int) $product['id'] ?></p>
                    <h3 class="font-title text-title-md text-light-on-surface"><?= $productName ?></h3>
                  </div>
                  <p class="font-title text-title-md text-light-primary tabular-nums"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</p>
                </div>
              </a>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>
    </main>

    <!-- Client Footer -->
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

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-on-surface">Danh mục</h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li><a href="../logg-category-products/DanhMucSanPham.html" class="hover:text-light-primary">Áo Sơ Mi &amp; Blazer</a></li>
            <li><a href="../logg-category-products/DanhMucSanPham.html" class="hover:text-light-primary">Đầm &amp; Váy Thiết Kế</a></li>
            <li><a href="../logg-category-products/DanhMucSanPham.html" class="hover:text-light-primary">Quần Âu &amp; Chân Váy</a></li>
            <li><a href="../logg-category-products/DanhMucSanPham.html" class="hover:text-light-primary">Phụ Kiện Da &amp; Khăn</a></li>
          </ul>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-on-surface">Hỗ trợ</h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li><a href="../logg-cart/GioHang.html" class="hover:text-light-primary">Giỏ hàng &amp; Giao nhận</a></li>
            <li><a href="#" class="hover:text-light-primary">Chính sách đổi trả</a></li>
            <li><a href="#" class="hover:text-light-primary">Hướng dẫn chọn size</a></li>
          </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-on-surface">Cửa hàng</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">42 Đồng Khởi, Quận 1, TP. Hồ Chí Minh</p>
          <p class="font-mono text-mono-md text-light-on-surface-variant">cskh@logg.vn • 1900 6868</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      var slides = document.querySelectorAll('[data-banner-slide]');
      if (slides.length < 2) return;

      var currentIndex = 0;
      window.setInterval(function () {
        slides[currentIndex].classList.remove('opacity-100');
        slides[currentIndex].classList.add('opacity-0');
        slides[currentIndex].setAttribute('aria-hidden', 'true');

        currentIndex++;
        if (currentIndex >= slides.length) {
          currentIndex = 0;
        }

        slides[currentIndex].classList.remove('opacity-0');
        slides[currentIndex].classList.add('opacity-100');
        slides[currentIndex].setAttribute('aria-hidden', 'false');
      }, 4000);
    })();
  </script>

</body></html>