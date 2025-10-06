<?php include(".layouts/header.php"); ?>
<!-- Register Card -->
<div class="card">
  <div class="card-body">
    
    <!-- Logo dan Judul -->
    <div class="app-brand justify-content-center align-items-center mb-3 d-flex">
      <a href="index.html" class="app-brand-link d-flex align-items-center gap-2 text-decoration-none">
        <!-- Logo BMKG -->
        <img src="data:image/png;base64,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" alt="assets/img/favicon/image.png" width="45" height="45">
        <span class="app-brand-text demo text-uppercase fw-bolder text-primary fs-4">BMKG</span>
      </a>
    </div>
    <!-- /Logo -->
    <form action="register_process.php" class="mb-3" method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" name="username" placeholder="Masukkan Username" autofocus/>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Nama</label>
        <input type="text" class="form-control" name="name" placeholder="Masukkan Nama" />
      </div>
      <div class="mb-3 form-password-toggle">
        <label class="form-label" for="password">Password</label>
        <div class="input-group input-group-merge">
          <input type="password" class="form-control" name="password"
          placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
          <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
        </div>
      </div>
      <button class="btn btn-primary d-grid w-100">Daftar</button>
    </form>
    <p class="text-center">
      <span>Sudah memiliki akun?</span><a href="login.php"><span> Masuk</span></a>
    </p>
  </div>
</div>
<!-- Register Card -->
<?php include(".layouts/footer.php"); ?>