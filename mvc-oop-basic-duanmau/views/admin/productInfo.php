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
            <a href="<?= BASE_URL ?>?action=product_management" class="font-label text-label-lg text-light-primary border-b-2 border-light-primary pb-1">Quản lý sản phẩm</a>
          </nav>
        </div>

        <form method="post" action="<?= BASE_URL ?>?action=logout">
          <button type="submit" class="inline-flex items-center gap-gutter-xs rounded-full border border-light-primary px-gutter-md py-gutter-xs font-label text-label-md text-light-primary hover:bg-light-primary hover:text-light-on-primary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
            <span>Đăng xuất</span>
          </button>
        </form>
      </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl">
      <nav aria-label="Breadcrumb" class="mb-gutter-lg flex items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant">
        <a href="<?= BASE_URL ?>?action=product_management" class="hover:text-light-primary">Quản lý sản phẩm</a>
        <span>/</span>
        <span class="text-light-on-surface">Chi tiết SP-<?= (int) $product['id'] ?></span>
      </nav>

      <?php if (isset($_GET['created'])): ?>
        <p class="mb-gutter-md rounded border border-light-tertiary bg-light-tertiary-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-tertiary-container">Đã thêm sản phẩm mới.</p>
      <?php elseif (isset($_GET['updated'])): ?>
        <p class="mb-gutter-md rounded border border-light-tertiary bg-light-tertiary-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-tertiary-container">Đã cập nhật thông tin sản phẩm.</p>
      <?php elseif (isset($_GET['comment_created'])): ?>
        <p class="mb-gutter-md rounded border border-light-tertiary bg-light-tertiary-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-tertiary-container">Đã đăng bình luận với tài khoản quản trị.</p>
      <?php elseif (isset($_GET['comment_deleted'])): ?>
        <p class="mb-gutter-md rounded border border-light-tertiary bg-light-tertiary-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-tertiary-container">Đã xóa bình luận.</p>
      <?php endif; ?>

      <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl pb-section border-b border-light-outline-variant">
        <div class="lg:col-span-5">
          <?php if (!empty($product['image'])): ?>
            <img src="<?= htmlspecialchars(BASE_ASSETS_UPLOADS . ltrim($product['image'], '/\\'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" class="w-full max-h-[640px] rounded-lg border border-light-outline-variant bg-light-surface-container object-contain">
          <?php else: ?>
            <div class="flex aspect-[4/5] items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container text-light-on-surface-variant">Chưa có ảnh sản phẩm</div>
          <?php endif; ?>
        </div>

        <div class="lg:col-span-7">
          <div class="mb-gutter-md">
            <span class="font-mono text-mono-md text-light-on-surface-variant">Mã sản phẩm: SP-<?= (int) $product['id'] ?></span>
            <h1 class="mt-gutter-xs font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Sửa thông tin sản phẩm</h1>
          </div>

          <form method="post" action="<?= BASE_URL ?>?action=admin_product_update" enctype="multipart/form-data" class="flex flex-col gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md">Tên sản phẩm</span>
              <input type="text" name="name" required maxlength="255" value="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded border border-light-outline-variant px-gutter-md py-gutter-sm">
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md">Mô tả</span>
              <textarea name="description" rows="5" class="w-full rounded border border-light-outline-variant px-gutter-md py-gutter-sm"><?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </label>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">Giá bán (₫)</span>
                <input type="number" name="price" min="0" step="0.01" required value="<?= htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8') ?>" class="w-full rounded border border-light-outline-variant px-gutter-md py-gutter-sm">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md">Tồn kho</span>
                <input type="number" name="quantity" min="0" step="1" required value="<?= (int) $product['quantity'] ?>" class="w-full rounded border border-light-outline-variant px-gutter-md py-gutter-sm">
              </label>
            </div>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md">Danh mục</span>
              <select name="id_cate" required class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm">
                <?php foreach ($categories as $category): ?>
                  <option value="<?= (int) $category['id'] ?>" <?= (int) $product['id_cate'] === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </label>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md">Ảnh sản phẩm (không bắt buộc thay ảnh)</span>
              <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant px-gutter-md py-gutter-sm">
              <span class="font-body text-body-md text-light-on-surface-variant">Chấp nhận JPG, PNG hoặc WebP, tối đa 5 MB.</span>
            </label>

            <div class="flex flex-wrap gap-gutter-sm pt-gutter-xs">
              <button type="submit" class="rounded bg-light-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Lưu thay đổi</button>
              <a href="<?= BASE_URL ?>?action=product_management" class="rounded border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-surface hover:border-light-primary">Quay lại danh sách</a>
            </div>
          </form>
          <form method="post" action="<?= BASE_URL ?>?action=admin_product_delete" class="mt-gutter-md" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này? Các bình luận và sản phẩm trong giỏ hàng liên quan cũng sẽ bị xóa.')">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <button type="submit" class="rounded bg-light-error-container px-gutter-lg py-gutter-sm font-label text-label-lg text-light-on-error-container hover:bg-light-error hover:text-light-on-error">Xóa sản phẩm</button>
          </form>
        </div>
      </section>

      <section class="pt-section" id="product-comments">
        <div class="mb-gutter-md flex flex-wrap items-end justify-between gap-gutter-sm">
          <div>
            <p class="font-label text-label-md text-light-primary">Quản trị sản phẩm</p>
            <h2 class="font-headline text-headline-md text-light-on-surface">Quản lý bình luận (<?= count($comments) ?>)</h2>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">Có thể đăng bình luận với tài khoản quản trị hoặc xóa bình luận không phù hợp.</p>
        </div>

        <form method="post" action="<?= BASE_URL ?>?action=admin_product_comment_create" class="mb-gutter-md flex flex-col gap-gutter-sm rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
          <label for="admin-product-comment" class="font-label text-label-md text-light-on-surface">Viết bình luận với tài khoản quản trị</label>
          <textarea id="admin-product-comment" name="content" rows="3" maxlength="3000" required placeholder="Nhập nội dung bình luận..." class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest p-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
          <button type="submit" class="self-start rounded bg-light-primary px-gutter-md py-gutter-xs font-label text-label-md text-light-on-primary hover:bg-light-primary-container">Đăng bình luận</button>
        </form>

        <?php if (empty($comments)): ?>
          <p class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md font-body text-body-md text-light-on-surface-variant">Sản phẩm chưa có bình luận.</p>
        <?php else: ?>
          <div class="flex flex-col gap-gutter-sm">
            <?php foreach ($comments as $comment): ?>
              <article class="flex flex-wrap items-start justify-between gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
                <div class="min-w-0 flex-1">
                  <div class="mb-gutter-xs flex flex-wrap items-center gap-gutter-sm">
                    <span class="font-title text-title-md text-light-on-surface"><?= htmlspecialchars($comment['username'] ?? 'Người dùng', ENT_QUOTES, 'UTF-8') ?></span>
                    <?php if (($comment['user_role'] ?? '') === 'admin'): ?>
                      <span class="rounded-full bg-light-primary-container px-gutter-xs py-0.5 font-label text-label-md text-light-on-primary-container">Quản trị viên</span>
                    <?php endif; ?>
                    <time class="font-label text-label-md text-light-on-surface-variant"><?= htmlspecialchars($comment['date'], ENT_QUOTES, 'UTF-8') ?></time>
                  </div>
                  <p class="whitespace-pre-wrap break-words font-body text-body-md text-light-on-surface-variant"><?= htmlspecialchars($comment['content'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <form method="post" action="<?= BASE_URL ?>?action=admin_product_comment_delete" onsubmit="return confirm('Bạn có chắc muốn xóa bình luận này?')">
                  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                  <input type="hidden" name="comment_id" value="<?= (int) $comment['id'] ?>">
                  <button type="submit" class="rounded bg-light-error-container px-gutter-md py-gutter-xs font-label text-label-md text-light-on-error-container hover:bg-light-error hover:text-light-on-error">Xóa bình luận</button>
                </form>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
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
          <h3 class="font-title text-title-md text-light-on-surface">Danh mục sản phẩm</h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <?php foreach ($categories as $category): ?>
              <li><a href="<?= BASE_URL ?>?action=product_management&id=<?= (int) $category['id'] ?>" class="hover:text-light-primary"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-on-surface">Điều hướng</h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-surface-variant">
            <li><a href="<?= BASE_URL ?>?action=admin_home" class="hover:text-light-primary">Trang chủ quản trị</a></li>
            <li><a href="<?= BASE_URL ?>?action=product_management" class="hover:text-light-primary">Quản lý sản phẩm</a></li>
            <li><a href="#product-comments" class="hover:text-light-primary">Quản lý bình luận</a></li>
          </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
          <h3 class="font-title text-title-md text-light-on-surface">Thông tin cửa hàng</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">42 Đồng Khởi, Quận 1, TP. Hồ Chí Minh</p>
          <p class="font-mono text-mono-md text-light-on-surface-variant">cskh@logg.vn • 1900 6868</p>
        </div>
      </div>
    </footer>
  </div>

</body></html>