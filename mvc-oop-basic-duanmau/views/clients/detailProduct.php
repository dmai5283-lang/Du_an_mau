<?php
$homeUrl = $isClient ? BASE_URL . '?action=clients_home' : BASE_URL;
?>
<!DOCTYPE html><html lang="vi"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chi tiết sản phẩm — LogG Fashion</title>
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
    <!-- Shared Header -->
    <header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex items-center justify-between gap-gutter-lg">
        <div class="flex items-center gap-gutter-xl">
          <a href="<?= $homeUrl ?>" class="flex items-center gap-gutter-sm text-light-on-surface hover:text-light-primary transition-colors duration-state-change">
            <svg width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <rect width="36" height="36" rx="8" fill="#6D2417"></rect>
              <path d="M11 10V25H19" stroke="#FFF8F6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M25 14.5C23.8 13.2 22 12.5 20.2 12.5C16.8 12.5 14.2 15.1 14.2 18.5C14.2 21.9 16.8 24.5 20.2 24.5C23.1 24.5 25.2 22.7 25.5 19.5H20.5" stroke="#FFB4A6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-headline text-headline-md tracking-tight">LogG</span>
          </a>

          <nav class="hidden md:flex items-center gap-gutter-lg" aria-label="Điều hướng chính">
            <a href="<?= $homeUrl ?>" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Trang chủ</a>
            <a href="<?= $homeUrl ?>#categories" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Danh mục</a>
            <a href="<?= $homeUrl ?>#featured-products" class="font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-1">Sản phẩm nổi bật</a>
          </nav>
        </div>

        <div class="flex items-center gap-gutter-md flex-1 justify-end max-w-xl">
          <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="relative flex items-center flex-1 max-w-xs">
            <span class="sr-only">Tìm kiếm sản phẩm</span>
            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-outline text-[18px]">search</span>
            <input type="search" placeholder="Tìm áo blazer, đầm linen..." class="w-full rounded-full border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-gutter-xs font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          </label>

          <?php if ($isClient): ?>
          <a href="<?= BASE_URL ?>?action=cart_page" aria-label="Giỏ hàng<?= $cartItemCount > 0 ? ', ' . (int) $cartItemCount . ' sản phẩm' : '' ?>" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">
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
          <?php else: ?>
          <a href="<?= BASE_URL ?>?action=login_page" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-xs font-label text-label-md text-light-on-surface hover:bg-light-surface-container">Đăng nhập</a>
          <a href="<?= BASE_URL ?>?action=register_page" class="rounded bg-light-primary px-gutter-md py-gutter-xs font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Đăng ký</a>
          <?php endif; ?>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl">

      <!-- Product Detail Grid -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl pb-section border-b border-light-outline-variant">
        <!-- Gallery -->
        <div class="lg:col-span-6 aspect-[4/5] rounded-lg border border-light-outline-variant overflow-hidden bg-light-surface-container">
            <?php if (!empty($product['image'])): ?>
              <img src="<?= htmlspecialchars(BASE_ASSETS_UPLOADS . ltrim($product['image'], '/\\'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" class="block w-full h-full object-cover object-center">
            <?php else: ?>
              <span class="flex h-full items-center justify-center font-body text-body-md text-light-on-surface-variant">Chưa có hình ảnh</span>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
              <span class="font-mono text-mono-md text-light-on-surface-variant">Mã sản phẩm: SP-<?= (int) $product['id'] ?></span>
              <span data-component-id="badge-status" data-component-type="badge" data-component-variant="status" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-tertiary-container text-light-on-tertiary-container font-label text-label-md">
                <span data-design-text-token="label-md">
                    <?php if($product['quantity'] > 5):?>
                        Còn hàng
                    <?php elseif($product['quantity'] > 0 && $product['quantity'] <= 5):?>
                        Sắp hết hàng
                    <?php else:?>
                        Hết hàng
                    <?php endif;?>
                </span>
              </span>
            </div>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="font-title text-title-lg text-light-primary tabular-nums"><?=number_format($product['price'])?> ₫</p>
          </div>

          <div class="p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-xs">
            <h2 class="font-title text-title-md text-light-on-surface">Mô tả sản phẩm</h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
              <?= nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8')) ?>
            </p>
          </div>

          <?php if ($isClient): ?>
          <!-- Size & Quantity -->
          <div class="flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-lg text-light-on-surface">Kích thước</span>
              <div class="flex items-center gap-gutter-sm" role="group" aria-label="Chọn kích thước">
                <button type="button" data-product-size aria-pressed="false" class="w-11 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-lg hover:border-light-primary">S</button>
                <button type="button" data-product-size aria-pressed="true" class="w-11 h-10 rounded border-2 border-light-primary bg-light-surface-container-low font-label text-label-lg text-light-primary">M</button>
                <button type="button" data-product-size aria-pressed="false" class="w-11 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-lg hover:border-light-primary">L</button>
                <button type="button" data-product-size aria-pressed="false" class="w-11 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-lg hover:border-light-primary">XL</button>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
              <form method="post" action="<?= BASE_URL ?>?action=addToCart" class="flex-1">
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <input type="hidden" name="size" id="selected-size" value="M">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-12 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">shopping_bag</span>
                  <span data-design-text-token="label-lg">Thêm vào giỏ hàng</span>
                </button>
              </form>
            </div>
          </div>
          <?php else: ?>
          <p class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md font-body text-body-md text-light-on-surface-variant">
            <a href="<?= BASE_URL ?>?action=login_page" class="text-light-primary underline">Đăng nhập</a> để thêm sản phẩm vào giỏ hàng.
          </p>
          <?php endif; ?>
        </div>
      </section>

      <!-- Product Comments Section -->
      <?php if ($isClient): ?>
      <section class="pt-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-5 flex flex-col gap-gutter-md">
          <h2 class="font-headline text-headline-md text-light-on-surface">Bình luận sản phẩm (<?= count($comments) ?>)</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Chia sẻ cảm nhận về chất liệu và phom dáng sản phẩm.</p>

          <?php if (!empty($_SESSION['user_id'])): ?>
            <form id="comment-member-form" method="post" action="<?= BASE_URL ?>?action=add_comment" class="p-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest flex flex-col gap-gutter-md">
              <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-light-on-surface">Viết bình luận của bạn</span>
                <textarea name="content" rows="3" maxlength="3000" required placeholder="Chất vải thoáng mát, phom áo chuẩn..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest p-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
              </label>
              <button type="submit" class="self-start px-gutter-lg py-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Gửi bình luận</button>
            </form>
          <?php else: ?>
            <p class="font-body text-body-md text-light-on-surface-variant">
              <a href="<?= BASE_URL ?>?action=login_page" class="text-light-primary underline">Đăng nhập</a> để viết bình luận.
            </p>
          <?php endif; ?>
        </div>

        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
          <?php if (empty($comments)): ?>
            <p class="p-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest font-body text-body-md text-light-on-surface-variant">
              Hiện chưa có bình luận nào
            </p>
          <?php else: ?>
            <?php foreach($comments as $comment):?>
                <article class="p-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest flex flex-col gap-gutter-xs">
                    <div class="flex items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="font-title text-title-md text-light-on-surface"><?= htmlspecialchars($comment['username'] ?? 'Người dùng', ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if (($comment['user_role'] ?? '') === 'admin'): ?>
                          <span class="rounded-full bg-light-primary-container px-gutter-xs py-0.5 font-label text-label-md text-light-on-primary-container">Quản trị viên</span>
                        <?php else: ?>
                          <span class="px-gutter-xs py-0.5 rounded-full bg-light-tertiary-container text-light-on-tertiary-container font-label text-label-md">Đã mua hàng</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-gutter-sm">
                        <span class="font-label text-label-md text-light-on-surface-variant"><?= htmlspecialchars($comment['date'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant"><?= htmlspecialchars($comment['content'], ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endforeach;?>
          <?php endif;?>
        </div>
      </section>
      <?php endif; ?>
    </main>

    <!-- Shared Footer -->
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
          <div class="flex items-center justify-between gap-gutter-sm">
            <h3 class="font-title text-title-md text-light-on-surface">Danh mục</h3>
          </div>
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
            <li>
              <?php if ($isClient): ?>
                <a href="<?= BASE_URL ?>?action=cart_page" class="hover:text-light-primary">Giỏ hàng &amp; Giao nhận</a>
              <?php else: ?>
                <a href="<?= BASE_URL ?>?action=login_page" class="hover:text-light-primary">Đăng nhập để mua hàng</a>
              <?php endif; ?>
            </li>
            <li><a href="#" class="hover:text-light-primary">Chính sách đổi trả</a></li>
            <li><a href="#" class="hover:text-light-primary">Hướng dẫn chọn size</a></li>
          </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between gap-gutter-sm">
            <h3 class="font-title text-title-md text-light-on-surface">Cửa hàng</h3>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">42 Đồng Khởi, Quận 1, TP. Hồ Chí Minh</p>
          <p class="font-mono text-mono-md text-light-on-surface-variant">cskh@logg.vn • 1900 6868</p>
        </div>
      </div>
    </footer>
  </div>

  <script>
    (function () {
      var sizeButtons = document.querySelectorAll('[data-product-size]');
      var selectedSizeInput = document.getElementById('selected-size');
      sizeButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          sizeButtons.forEach(function (sizeButton) {
            sizeButton.setAttribute('aria-pressed', 'false');
            sizeButton.classList.remove('border-2', 'border-light-primary', 'bg-light-surface-container-low', 'text-light-primary');
            sizeButton.classList.add('border', 'border-light-outline-variant', 'bg-light-surface-container-lowest');
          });

          button.setAttribute('aria-pressed', 'true');
          button.classList.remove('border', 'border-light-outline-variant', 'bg-light-surface-container-lowest');
          button.classList.add('border-2', 'border-light-primary', 'bg-light-surface-container-low', 'text-light-primary');
          if (selectedSizeInput) {
            selectedSizeInput.value = button.textContent.trim();
          }
        });
      });

    })();
  </script>


</body></html>