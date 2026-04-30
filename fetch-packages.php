<?php
  header("Content-Type: text/html; charset=UTF-8");
  require('header.php'); 
  foreach ($packages as $each_package) {
?>
  <div class="col-md-3 mb-4">
    <a href="package.php?id=<?php echo $each_package['package_uuid']; ?>">
      <div class="card h-100 package-card p-0 mt-4">
        <div class="card-package-title d-flex justify-content-center align-items-center">
            <h5 class="fw-bold highlightable">
              <?php echo $each_package['package_name'];?>
            </h5>
        </div>
        <div class="card-body d-flex flex-column">
          <div class="mt-auto">
            <div class="mx-2 mb-3">
              <div class="tag-wrap">
                <i class="bi bi-collection me-1"></i> <span class="highlightable"><?php echo str_replace("Services", "", $each_package['services']);?></span>
              </div>
              <div class="tag-wrap">
                <i class="bi bi-list-task me-1"></i> <span class="highlightable"><?php echo $each_package['brand_name'];?></span>
              </div>
              <div class="tag-wrap">
                <i class="bi bi-plugin me-1"></i> <b><span class="highlightable"><?php echo $each_package['product_name'];?></span></b>
              </div>
            </div>
          </div>
        </div>
      </div>
    </a>
  </div>
<?php } ?>

<!-- Pagination -->
<div class="col-12 d-flex justify-content-end">
  <nav>
    <ul class="pagination">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
          <a class="page-link" href="#" data-page="<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>
