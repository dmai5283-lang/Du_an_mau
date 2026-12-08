<!DOCTYPE html><html lang="vi"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập — LogG Fashion</title>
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
  <div class="min-h-[1024px] flex flex-col justify-between p-page-margin" data-stitch-vh="min-h-[1024px]===min-h-screen">
    <!-- Minimal Auth Top Bar -->
    <header class="max-w-5xl w-full mx-auto flex items-center justify-between py-gutter-sm">
      <a href="../logg-home/TrangChuLogG.html" class="flex items-center gap-gutter-sm text-light-on-surface hover:text-light-primary transition-colors duration-state-change">
        <svg width="32" height="32" viewBox="0 0 36 36" fill="none" aria-hidden="true">
          <rect width="36" height="36" rx="8" fill="#6D2417"></rect>
          <path d="M11 10V25H19" stroke="#FFF8F6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path d="M25 14.5C23.8 13.2 22 12.5 20.2 12.5C16.8 12.5 14.2 15.1 14.2 18.5C14.2 21.9 16.8 24.5 20.2 24.5C23.1 24.5 25.2 22.7 25.5 19.5H20.5" stroke="#FFB4A6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
        <span class="font-headline text-headline-md tracking-tight">LogG</span>
      </a>
      <a href="<?=BASE_URL?>" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        <span>Quay lại trang chủ</span>
      </a>
    </header>

    <!-- Centered Auth Card -->
    <main class="flex-1 flex items-center justify-center py-gutter-xl">
      <div class="max-w-4xl w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <!-- Editorial Brand Panel -->
        <div class="hidden lg:flex lg:col-span-5 flex-col justify-between bg-light-surface-container-low border-r border-light-outline-variant">
          <div class="p-gutter-xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-md text-light-primary">Thành viên LogG</span>
            <h2 class="font-headline text-headline-md text-light-on-surface text-balance">
              Chào mừng trở lại với thế giới tối giản
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Đăng nhập để theo dõi đơn hàng, lưu địa chỉ giao nhận và bình luận sản phẩm yêu thích.
            </p>
          </div>
          <div class="aspect-[4/3] bg-light-surface-container overflow-hidden">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCL_48pfv7sWvxviYMOv8f7a2txFppm8dEWWAc55JCt38fMHyWAzdZGRGX2rp6IFywp2QvXrL0uab0BedqlrIA4Cya90ECOnvu_NbWDgHAokge-UTdO_oiuOqgLMRQ1tU4clYMMhhJQ6AqGq_2VlOzI-pBh9heN6S-64kvMu0mV08Hrn-iSBTZodOVOMV_Kn3JUx204ar0nPQ13Kl-yz2dLR5jTlJd04QcTKCm8KRs4n5YY6du9fz-4GgfukHR9Sg" alt="Không gian cửa hàng thời trang hiện đại LogG" class="w-full h-full object-cover" data-stitch-original-src="af36b74a77aade5e===../../images/auth_modern_editorial.jpg">
          </div>
        </div>

        <!-- Login Form -->
        <div class="lg:col-span-7 p-gutter-xl md:p-section flex flex-col justify-center gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Đăng nhập</h1>
            <p class="font-body text-body-md text-light-on-surface-variant">Nhập thông tin tài khoản LogG của bạn.</p>
          </div>

          <?php if (!empty($errors)): ?>
            <div role="alert" class="rounded border border-light-error bg-light-error-container px-gutter-md py-gutter-sm text-light-on-error-container">
              <ul class="list-disc pl-5">
                <?php foreach ($errors as $error): ?>
                  <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form id="login-form" class="flex flex-col gap-gutter-md" method="post" action="<?=BASE_URL . '?action=login'?>" autocomplete="off" novalidate>
            <!-- Username / Email -->
            <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
              <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">Tên đăng nhập hoặc Email</span>
              <input id="login-username" type="text" autocomplete="off" placeholder="Nhập username hoặc email" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
              <span style="color: red; display:none;" id='error_email'></span>
            </label>

            <!-- Password with Reveal -->
            <div class="flex flex-col gap-gutter-xs">
              <label for="login-password" class="font-label text-label-md text-light-on-surface">Mật khẩu</label>
              <div class="relative flex items-center">
                <input id="login-password" type="password" autocomplete="off" placeholder="Nhập mật khẩu" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-gutter-md pr-12 py-gutter-sm font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-1 focus:ring-light-primary" name="password">
                <button type="button" id="toggle-password" aria-label="Hiện hoặc ẩn mật khẩu" class="absolute right-3 text-light-outline hover:text-light-on-surface">
                  <span class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
              </div>
            </div>

            <!-- Remember & Forgot Password -->
            <div class="flex items-center justify-between gap-gutter-sm">
              <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                <input type="checkbox" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                <span class="font-body text-body-md text-light-on-surface-variant">Ghi nhớ đăng nhập</span>
              </label>
              <a href="#" class="font-label text-label-md text-light-primary hover:underline">Quên mật khẩu?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-12 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
              <span data-design-text-token="label-lg">Đăng nhập vào LogG</span>
            </button>
          </form>

          <!-- Register Link -->
          <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-md text-light-on-surface-variant">Bạn chưa có tài khoản?</span>
            <a href="<?=BASE_URL . '?action=register_page'?>" class="font-label text-label-lg text-light-primary hover:underline">Đăng ký tài khoản mới</a>
          </div>
        </div>
      </div>
    </main>

    
  </div>

  <div id="login-toast" class="hidden fixed bottom-6 right-6 z-50 rounded-md bg-light-inverse-surface text-light-inverse-on-surface px-gutter-lg py-gutter-md font-label text-label-lg border border-light-outline"></div>

  <script>
    (function () {
      var toggle = document.getElementById('toggle-password');
      var pwd = document.getElementById('login-password');
      if (toggle && pwd) {
        toggle.addEventListener('click', function () {
          var isPwd = pwd.type === 'password';
          pwd.type = isPwd ? 'text' : 'password';
          toggle.querySelector('span').textContent = isPwd ? 'visibility_off' : 'visibility';
        });
      }
      window.showLoginToast = function () {
        var t = document.getElementById('login-toast');
        if (!t) return;
        t.textContent = 'Đăng nhập thành công vào tài khoản LogG';
        t.classList.remove('hidden');
        setTimeout(function () { t.classList.add('hidden'); }, 2600);
      };
      <?php if (isset($_GET['logged_out'])): ?>
      function clearLoginForm() {
        var loginForm = document.getElementById('login-form');
        if (loginForm) loginForm.reset();
      }
      clearLoginForm();
      window.addEventListener('pageshow', clearLoginForm);
      <?php endif; ?>
    })();


  </script>


</body></html>