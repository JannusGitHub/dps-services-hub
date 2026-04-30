<div id="main-menu" class="d-flex flex-column flex-shrink-0 p-3 bg-body-tertiary" style="width: 280px;overflow-y: scroll;">
    <a href="index.php?action=packages" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none">
      <span class="fs-4"><img src="../images/deltek_logo.png" class="img-fluid" style="padding: 8px 4px;"></span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
    <?php if ($_SESSION['user']['usertype'] === 'admin'){ ?>
        <!--<li class="nav-item">
          <a href="#" class="nav-link" aria-current="page">
          <i class="bi bi-speedometer2"></i>
              Dashboard
          </a>
        </li>-->
        <li>
          <a href="index.php?action=products" class="nav-link">
          <i class="bi bi-plugin"></i>
              Product
          </a>
        </li>
        <li>
          <a href="index.php?action=brands" class="nav-link">
          <i class="bi bi-list-task"></i>
              Brand
          </a>
        </li>
    <?php } ?>
      <li>
        <a href="index.php?action=packages" class="nav-link">
        <i class="bi bi-box-seam"></i>
            Package
        </a>
      </li>
    <?php if ($_SESSION['user']['usertype'] === 'admin'){ ?>
      <li>
        <a href="index.php?action=service_group" class="nav-link">
            <i class="bi bi-collection"></i>
            Service Group
        </a>
      </li>
      <li>
          <a href="index.php?action=users" class="nav-link">
              <i class="bi bi-person-circle"></i>
              Users
          </a>
      </li>
      <li>
          <a href="index.php?action=email_groups" class="nav-link">
              <i class="bi bi-envelope-at"></i>
              Resource Group
          </a>
      </li>
      <li>
          <a href="index.php?action=monthly_digest" class="nav-link">
              <i class="bi bi-envelope-paper"></i>
              Monthly Digest
          </a>
      </li>
      <li class="mt-3">
        <h5>Pages</h5>
      </li>
      <li class="mb-1">
        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed p-0" data-bs-toggle="collapse" data-bs-target="#homepage-collapse" aria-expanded="true">
          Homepage
        </button>
        <div class="collapse show" id="homepage-collapse" style="">
          <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
            <li><a href="index.php?action=home" class="link-body-emphasis d-inline-flex text-decoration-none rounded">Banner Section</a></li>
            <li><a href="index.php?action=news" class="link-body-emphasis d-inline-flex text-decoration-none rounded">News and Announcements</a></li>
            <li><a href="index.php?action=services" class="link-body-emphasis d-inline-flex text-decoration-none rounded">Services Catalog</a></li>
            <li><a href="index.php?action=references" class="link-body-emphasis d-inline-flex text-decoration-none rounded">Explore More</a></li>
          </ul>
        </div>
      </li>
      <li>
        <a href="index.php?action=overview" class="nav-link">
        <i class="bi bi-table"></i>
          Overview
        </a>
      </li>
    <?php } ?>
    </ul>
    <hr>
    <div class="dropdown">
      <a href="#" class="d-flex align-items-center link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="https://api.dicebear.com/9.x/initials/svg?seed=<?php echo $_SESSION['user']['username']; ?>" alt="" width="32" height="32" class="rounded-circle me-2">
        <strong>Hi, <?php echo $_SESSION['user']['username']; ?></strong>
      </a>
      <ul class="dropdown-menu text-small shadow">
        <?php if ($_SESSION['user']['usertype'] === 'admin'): ?>
          <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">Profile</a></li>
          <li><hr class="dropdown-divider"></li>
        <?php endif; ?>
        <li><a class="dropdown-item" href="index.php?action=logout">Sign out</a></li>
      </ul>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="profileModalLabel">My Profile</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <?php if (isset($_SESSION['user'])): ?>
              <div class="text-center mb-3">
                <img src="https://api.dicebear.com/9.x/initials/svg?seed=<?php echo $_SESSION['user']['username']; ?>" 
                    alt="Profile" width="100" height="100" class="rounded-circle">
                <h4 class="mt-2"><?php echo $_SESSION['user']['username']; ?></h4>
                <span class="badge bg-primary"><?php echo ucfirst($_SESSION['user']['usertype'] ?? 'user'); ?></span>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="<?php echo $_SESSION['user']['username']; ?>" readonly>
              </div>
              
              <div class="mb-3">
                <label class="form-label">User Type</label>
                <input type="text" class="form-control" value="<?php echo ucfirst($_SESSION['user']['usertype'] ?? 'user'); ?>" readonly>
              </div>
              
              <?php if (isset($_SESSION['user']['last_login'])): ?>
                <div class="mb-3">
                  <label class="form-label">Last Login</label>
                  <input type="text" class="form-control" 
                        value="<?php echo date('M j, Y g:i a', strtotime($_SESSION['user']['last_login'])); ?>" readonly>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <a href="index.php?action=editUser&id=<?php echo $_SESSION['user']['uuid']; ?>" class="btn btn-info text-white" style="padding: 6px 12px !important;">Edit Profile</a>
          </div>
        </div>
      </div>
    </div>
</div>