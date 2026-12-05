<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start" style="min-width: 217px;">
  <div class="p-3 no-print">

    <!-- Brand -->
    <a href="<?= BASE_URL ?>" class="navbar-brand text-white text-decoration-none">
      <h5 class="fw-bold mb-0">ClearVoice Audio</h5>
    </a>
    <hr class="my-3">

    <!-- Menu -->
    <ul class="mynav nav flex-column">
      <li class="nav-item">
        <a href="<?= BASE_URL ?>" class="nav-link text-white px-0 py-2">
          <i class="bi bi-house-fill me-2"></i>Home
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>" class="nav-link text-white px-0 py-2">
          <i class="bi bi-bar-chart-fill me-2"></i>Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>productcontroller/index" class="nav-link text-white px-0 py-2">
          <i class="bi bi-box-fill me-2"></i>Products
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>customercontroller/index" class="nav-link text-white px-0 py-2">
          <i class="bi bi-person-vcard-fill me-2"></i>Customers
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>staffcontroller/index" class="nav-link text-white px-0 py-2">
          <i class="bi bi-person-badge-fill me-2"></i>Staffs
        </a>
      </li>
      <li class="nav-item">
        <a href="<?= BASE_URL ?>ordercontroller/index" class="nav-link text-white px-0 py-2">
          <i class="bi bi-send-fill me-2"></i>Orders
        </a>
      </li>
      <!-- Add more menus -->
    </ul>
    <hr class="my-3">

    <!-- User -->
    <div class="dropdown">
      <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
        <div class="rounded-circle bg-secondary text-center flex-shrink-0" style="width: 50px; height: 50px; line-height: 50px;">
          <i class="bi bi-person-fill text-white fs-4"></i>
        </div>
        <div class="ms-3 me-2 flex-grow-1 text-start">
          <h6 class="mb-0 fw-bold text-nowrap">User</h6>
          <small class="text-white-50 text-nowrap d-block">user@email.com</small>
        </div>
      </a>
      <ul class="dropdown-menu dropdown-menu-dark">
        <li><a class="dropdown-item" href="">Logout</a></li>
      </ul>
    </div>

  </div>
</div>