<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="./dashboard.php" class="app-brand-link">
      <span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase">Data BMKG</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>
  <div class="menu-inner-shadow"></div>
  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item">
      <a href="dashboard.php" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">Dashboard</div>
      </a>
    </li>

    <!-- Surat BMKG -->
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Surat BMKG</span></li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-detail"></i>
        <div data-i18n="Posts">Pengarsipan Data</div>
      </a>

      <ul class="menu-sub">
        <li class="menu-item">
          <a href="posts.php" class="menu-link">
            <i class="menu-icon bx bx-folder"></i>
            <div data-i18n="Basic Inputs">Data Surat</div>
          </a>
        </li>
        <li class="menu-item">
          <a href="kategori.php" class="menu-link">
            <i class="menu-icon bx bx-edit"></i>
            <div data-i18n="Input groups">Post Surat</div>
          </a>
        </li>
        <li class="menu-item">
          <a href="kirim.php" class="menu-link">
            <i class="menu-icon bx bx-send"></i>
            <div data-i18n="Input groups">Kirim Surat</div>
          </a>
        </li>
      </ul>
    </li>
  </ul>
</aside>
<!-- / Menu -->
