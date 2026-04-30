<?php
  require('header.php');

  function resolveVideoEmbed(string $url): array {
      if (str_starts_with($url, 'https://education.deltek.com/web/content/DPS/')) {
          return ['type' => 'video', 'src' => $url];
      }
      return ['type' => 'iframe', 'src' => $url];
  }

  $cardModel  = (new CardController($db))->getCardModel();
  $secModel   = (new SectionController($db))->getSectionModel();
  $section    = $secModel->getSectionById(19);
  $section_id = 19;

  $id        = trim($_GET['id'] ?? '');
  $not_found = !empty($_GET['not_found']);

  if (!empty($id)) {
    // ── DETAIL VIEW ─────────────────────────────────────────────────────────
    if (!preg_match('/^[a-f0-9\-]{36}$/i', $id)) {
      header('Location: news-hub.php?not_found=1'); exit;
    }
    $card = $cardModel->getCardByUUId($id);
    if (is_string($card) || !in_array($card['status'], ['active','inactive']) || (int)$card['section_id'] !== $section_id) {
      header('Location: news-hub.php?not_found=1'); exit;
    }
    $detail_group_names = $cardModel->getGroupNamesForCards([(int)$card['card_id']]);
    $detail_group_names = $detail_group_names[$card['card_id']] ?? [];
    $detail_product_names = $cardModel->getProductNamesForCards([(int)$card['card_id']]);
    $detail_product_names = $detail_product_names[$card['card_id']] ?? [];
    $view = 'detail';

  } else {
    // ── GALLERY VIEW ────────────────────────────────────────────────────────
    $search       = trim($_GET['search'] ?? '');
    $timeframe    = in_array($_GET['timeframe'] ?? '', ['month', 'quarter', 'year'])
                      ? $_GET['timeframe']
                      : '';
    $product_id   = !empty($_GET['product_id']) ? (int)$_GET['product_id'] : null;
    $email_group_id = !empty($_GET['email_group_id']) ? (int)$_GET['email_group_id'] : null;
    $active_filters = ($timeframe ? 1 : 0) + ($product_id ? 1 : 0) + ($email_group_id ? 1 : 0);

    $per_page    = 9;
    $cur_page    = max(1, (int)($_GET['page'] ?? 1));
    $offset      = ($cur_page - 1) * $per_page;
    $cards       = $cardModel->getPaginatedCards($section_id, $per_page, $offset, $search, $timeframe, $product_id, $email_group_id);
    $total       = $cardModel->countCards($section_id, $search, $timeframe, $product_id, $email_group_id);
    $total_pages = (int)ceil($total / $per_page);
    $cards_group_names = $cardModel->getGroupNamesForCards(array_column($cards, 'card_id'));
    $cards_product_names = $cardModel->getProductNamesForCards(array_column($cards, 'card_id'));
    $view        = 'gallery';
  }

  require('menu.php');
?>

<!-- Page-specific stylesheet -->
<link rel="stylesheet" href="news-hub.css">

<?php if ($view === 'gallery'): ?>

  <!-- ── Hero ─────────────────────────────────────────────────────── -->
  <div class="jumbotron" style="background-image: url('images/dps_services_hub_banner.png')">
    <div class="header-content container">
      <div class="row">
        <div class="col-md-8 py-5">
          <h1 class="text-banner"><?php echo htmlspecialchars($section['section_title']); ?></h1>
          <p class="text-white" style="opacity:0.85; font-size:1.05rem; font-weight:400; margin-top:0.5rem;">
            Browse and search the full archive of news and announcements.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- ── Gallery section ──────────────────────────────────────────── -->
  <section class="nh-gallery-section">
    <div class="container">

      <?php if ($not_found): ?>
        <div class="nh-alert alert-dismissible fade show d-flex align-items-start gap-2 mb-3" role="alert">
          <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0"></i>
          <div>
            <strong>Item not found.</strong> The link you followed may have expired or been removed. Browse the archive below.
          </div>
          <button type="button" class="btn-close ms-auto flex-shrink-0" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Toolbar: heading only -->
      <div class="nh-toolbar">
        <div>
          <h2 class="nh-section-header"><?php echo htmlspecialchars($section['section_title']); ?></h2>
          <?php if (!empty($search) || $active_filters > 0): ?>
            <p class="nh-section-sub">
              <?php if (!empty($search)): ?>
                Results for <strong style="color:var(--hub-blue);">"<?php echo htmlspecialchars($search); ?>"</strong>
              <?php endif; ?>
              <?php if ($active_filters > 0): ?>
                <?php if (!empty($search)): ?> &mdash; <?php endif; ?>
                Filters:
                <?php
                  $filter_labels = [];

                  // Add timeframe label
                  if ($timeframe) {
                    $tf_labels = ['month' => 'This Month', 'quarter' => 'This Quarter', 'year' => 'This Year'];
                    $filter_labels[] = $tf_labels[$timeframe];
                  }

                  // Add product label
                  if ($product_id) {
                    foreach ($cardModel->getProductsForFilter() as $product) {
                      if ($product['product_id'] == $product_id) {
                        $filter_labels[] = $product['product_name'];
                        break;
                      }
                    }
                  }

                  // Add email group label
                  if ($email_group_id) {
                    foreach ($cardModel->getEmailGroupsForFilter() as $group) {
                      if ($group['id'] == $email_group_id) {
                        $filter_labels[] = $group['group_name'];
                        break;
                      }
                    }
                  }

                  echo '<strong style="color:var(--hub-blue);">' . implode(', ', $filter_labels) . '</strong>';
                ?>
              <?php endif; ?>
              &mdash; <strong><?php echo $total; ?></strong> <?php echo $total === 1 ? 'item' : 'items'; ?>
            </p>
          <?php else: ?>
            <p class="nh-section-sub"><?php echo $total; ?> <?php echo $total === 1 ? 'item' : 'items'; ?> in the archive</p>
          <?php endif; ?>
        </div>
      </div>
      <hr class="nh-divider">

      <!-- Search bar + actions row -->
      <div class="nh-search-row">
      <form method="GET" action="news-hub.php" class="nh-search-form" id="nh-search-form">
        <?php if (!empty($timeframe)): ?>
          <input type="hidden" name="timeframe" value="<?php echo htmlspecialchars($timeframe); ?>">
        <?php endif; ?>
        <?php if (!empty($product_id)): ?>
          <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">
        <?php endif; ?>
        <?php if (!empty($email_group_id)): ?>
          <input type="hidden" name="email_group_id" value="<?php echo htmlspecialchars($email_group_id); ?>">
        <?php endif; ?>
        <div class="nh-search-wrapper">
          <i class="bi bi-search nh-search-icon"></i>
          <input
            type="text"
            name="search"
            id="nh-search-input"
            class="nh-search-input"
            placeholder="Search news and announcements…"
            value="<?php echo htmlspecialchars($search); ?>"
            autocomplete="off"
          >
          <button type="submit" class="nh-search-btn">Search</button>
          <?php if (!empty($search)): ?>
            <?php
              $clear_params = array_filter(['timeframe' => $timeframe, 'product_id' => $product_id, 'email_group_id' => $email_group_id]);
              $clear_url = 'news-hub.php' . ($clear_params ? '?' . http_build_query($clear_params) : '');
            ?>
            <a href="<?php echo $clear_url; ?>" class="nh-clear-btn">
              <i class="bi bi-x"></i> Clear
            </a>
          <?php endif; ?>
        </div>
      </form>

      <!-- Actions: filter + layout toggle -->
      <div class="nh-toolbar-actions">

        <?php
          $tf_options = ['' => 'All Time', 'month' => 'This Month', 'quarter' => 'This Quarter', 'year' => 'This Year'];
        ?>
        <div class="dropdown">
          <button class="nh-filter-btn <?php echo $active_filters > 0 ? 'has-filter' : ''; ?>"
                  type="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false">
            <i class="bi bi-funnel"></i>
            <span>Filters</span>
            <?php if ($active_filters > 0): ?>
              <span class="nh-filter-badge"><?php echo $active_filters; ?></span>
            <?php endif; ?>
          </button>
          <ul class="dropdown-menu nh-filter-dropdown">
            <!-- Time Period Filter -->
            <li class="nh-filter-group-label">Time Period</li>
            <?php foreach ($tf_options as $val => $lbl):
              $params_tf = array_filter(['search' => $search, 'timeframe' => $val, 'product_id' => $product_id, 'email_group_id' => $email_group_id]);
              $url_tf    = 'news-hub.php' . ($params_tf ? '?' . http_build_query($params_tf) : '');
            ?>
              <li>
                <a class="dropdown-item nh-filter-option <?php echo $timeframe === $val ? 'active' : ''; ?>"
                   href="<?php echo $url_tf; ?>">
                  <?php if ($timeframe === $val): ?>
                    <i class="bi bi-check2"></i>
                  <?php else: ?>
                    <i class="bi bi-circle" style="opacity:.25"></i>
                  <?php endif; ?>
                  <?php echo $lbl; ?>
                </a>
              </li>
            <?php endforeach; ?>

            <!-- Product Filter -->
            <li><hr class="dropdown-divider"></li>
            <li class="nh-filter-group-label">Product</li>
            <?php
              $products = $cardModel->getProductsForFilter();
              // Add "All Products" option
              array_unshift($products, ['product_id' => '', 'product_name' => 'All Products']);
            ?>
            <?php foreach ($products as $prod):
              $params_prod = array_filter(['search' => $search, 'timeframe' => $timeframe, 'product_id' => $prod['product_id'], 'email_group_id' => $email_group_id]);
              $url_prod    = 'news-hub.php' . ($params_prod ? '?' . http_build_query($params_prod) : '');
            ?>
              <li>
                <a class="dropdown-item nh-filter-option <?php echo $product_id == $prod['product_id'] ? 'active' : ''; ?>"
                   href="<?php echo $url_prod; ?>">
                  <?php if ($product_id == $prod['product_id']): ?>
                    <i class="bi bi-check2"></i>
                  <?php else: ?>
                    <i class="bi bi-circle" style="opacity:.25"></i>
                  <?php endif; ?>
                  <?php echo htmlspecialchars($prod['product_name']); ?>
                </a>
              </li>
            <?php endforeach; ?>

            <!-- Email Group Filter -->
            <li><hr class="dropdown-divider"></li>
            <li class="nh-filter-group-label">Email Group</li>
            <?php
              $emailGroups = $cardModel->getEmailGroupsForFilter();
              // Add "All Groups" option
              array_unshift($emailGroups, ['id' => '', 'group_name' => 'All Groups']);
            ?>
            <?php foreach ($emailGroups as $group):
              $params_group = array_filter(['search' => $search, 'timeframe' => $timeframe, 'product_id' => $product_id, 'email_group_id' => $group['id']]);
              $url_group    = 'news-hub.php' . ($params_group ? '?' . http_build_query($params_group) : '');
            ?>
              <li>
                <a class="dropdown-item nh-filter-option <?php echo $email_group_id == $group['id'] ? 'active' : ''; ?>"
                   href="<?php echo $url_group; ?>">
                  <?php if ($email_group_id == $group['id']): ?>
                    <i class="bi bi-check2"></i>
                  <?php else: ?>
                    <i class="bi bi-circle" style="opacity:.25"></i>
                  <?php endif; ?>
                  <?php echo htmlspecialchars($group['group_name']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="nh-layout-toggle" role="group" aria-label="Layout toggle">
          <button class="nh-toggle-btn active" id="btn-grid" title="Grid view" aria-pressed="true">
            <i class="bi bi-grid-3x3-gap-fill"></i>
          </button>
          <button class="nh-toggle-btn" id="btn-list" title="List view" aria-pressed="false">
            <i class="bi bi-list-ul"></i>
          </button>
        </div>

      </div><!-- /.nh-toolbar-actions -->
      </div><!-- /.nh-search-row -->

      <!-- Skeleton (shown on search submission) -->
      <div class="nh-skeleton-wrap layout-grid" id="nh-skeleton">
        <?php for ($s = 0; $s < 9; $s++): ?>
          <div class="nh-skeleton-card">
            <div class="nh-skeleton-body">
              <div class="nh-skeleton-line pill"></div>
              <div class="nh-skeleton-line title"></div>
              <div class="nh-skeleton-line text"></div>
              <div class="nh-skeleton-line text2"></div>
              <div class="nh-skeleton-line meta"></div>
            </div>
          </div>
        <?php endfor; ?>
      </div>

      <!-- Cards -->
      <?php if (!empty($cards)): ?>
        <div class="nh-cards-wrap layout-grid" id="nh-card-grid">
          <?php foreach ($cards as $c):
            $date = !empty($c['card_added']) ? date('M j, Y', strtotime($c['card_added'])) : '';
          ?>
            <a href="news-hub.php?id=<?php echo urlencode($c['card_uuid']); ?>" class="hub-card-link">
              <article class="hub-card">
                <?php if (!empty($c['card_image'])): ?>
                  <img class="hub-card-img"
                       src="logos/<?php echo htmlspecialchars($c['card_image']); ?>"
                       alt="<?php echo htmlspecialchars($c['card_title']); ?>">
                <?php else: ?>
                  <div class="hub-card-img-placeholder">
                    <i class="bi bi-newspaper"></i>
                  </div>
                <?php endif; ?>
                <div class="hub-card-body">
                  <h3 class="hub-card-title"><?php echo htmlspecialchars($c['card_title']); ?></h3>
                  <p class="hub-card-desc"><?php echo strip_tags($c['card_description']); ?></p>
                  <div class="hub-card-labels">
                    <?php if (!empty($c['display_on_home'])): ?>
                      <span class="hub-card-label on-homepage">Featured on Homepage</span>
                    <?php endif; ?>

                    <?php if ($c['applies_to_all_products']): ?>
                      <span class="hub-card-label product-label">All Products</span>
                    <?php else: ?>
                      <?php foreach ($cards_product_names[$c['card_id']] ?? [] as $_pname): ?>
                        <span class="hub-card-label product-label"><?php echo htmlspecialchars($_pname); ?></span>
                      <?php endforeach; ?>
                    <?php endif; ?>

                    <?php foreach ($cards_group_names[$c['card_id']] ?? [] as $_gname): ?>
                      <span class="hub-card-label group-label"><?php echo htmlspecialchars($_gname); ?></span>
                    <?php endforeach; ?>
                  </div>
                  <div class="hub-card-meta">
                    <?php if ($date): ?>
                      <span class="hub-card-date"><i class="bi bi-calendar3"></i> <?php echo $date; ?></span>
                    <?php endif; ?>
                    <span class="hub-read-more">Read More <i class="bi bi-arrow-right"></i></span>
                  </div>
                </div>
              </article>
            </a>
          <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1):
          $base_params = array_filter(['search' => $search, 'timeframe' => $timeframe, 'product_id' => $product_id, 'email_group_id' => $email_group_id]);
        ?>
          <nav aria-label="News pagination" class="mt-4 mb-2">
            <ul class="pagination justify-content-center nh-pagination">
              <li class="page-item <?php echo $cur_page <= 1 ? 'disabled' : ''; ?>">
                <a class="page-link" href="news-hub.php?<?php echo http_build_query($base_params + ['page' => $cur_page - 1]); ?>">
                  <i class="bi bi-chevron-left"></i>
                </a>
              </li>
              <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i === $cur_page ? 'active' : ''; ?>">
                  <a class="page-link" href="news-hub.php?<?php echo http_build_query($base_params + ['page' => $i]); ?>">
                    <?php echo $i; ?>
                  </a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?php echo $cur_page >= $total_pages ? 'disabled' : ''; ?>">
                <a class="page-link" href="news-hub.php?<?php echo http_build_query($base_params + ['page' => $cur_page + 1]); ?>">
                  <i class="bi bi-chevron-right"></i>
                </a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>

      <?php else: ?>
        <!-- Empty state -->
        <div class="nh-empty-state">
          <div class="nh-empty-icon">
            <i class="bi bi-search"></i>
          </div>
          <div class="nh-empty-title">
            <?php echo !empty($search) ? 'No results found' : 'No news items available'; ?>
          </div>
          <p class="nh-empty-sub">
            <?php if (!empty($search)): ?>
              We couldn't find anything matching "<strong><?php echo htmlspecialchars($search); ?></strong>". Try a different keyword.
            <?php else: ?>
              Check back soon for the latest news and announcements.
            <?php endif; ?>
          </p>
          <?php if (!empty($search)): ?>
            <a href="news-hub.php" class="nh-back-pill">
              <i class="bi bi-arrow-left"></i> Clear search
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>
  </section>

<?php elseif ($view === 'detail'): ?>

  <!-- ── Detail Hero ───────────────────────────────────────────────── -->
  <div class="jumbotron" style="background-image: url('<?php echo !empty($card['card_image'])
    ? 'logos/' . htmlspecialchars($card['card_image'])
    : 'images/dps_services_hub_banner.png'; ?>')">
    <div class="header-content container">
      <div class="col-md-8 py-5"></div>
    </div>
  </div>

  <!-- ── Detail body ───────────────────────────────────────────────── -->
  <section class="nh-detail-section">
    <div class="container">

      <!-- Article — editorial single-column layout -->
      <div class="nh-article-wrap">

        <!-- Breadcrumb trail -->
        <nav class="nh-breadcrumb" aria-label="breadcrumb">
          <ol class="nh-breadcrumb-trail">
            <li><a href="news-hub.php">News Hub</a></li>
            <li class="nh-breadcrumb-sep" aria-hidden="true">/</li>
            <li class="nh-breadcrumb-current" aria-current="page"><?php echo htmlspecialchars($card['card_title']); ?></li>
          </ol>
        </nav>

        <!-- Article header -->
        <header class="nh-article-header">
          <div class="nh-article-rule"></div>
          <h1 class="nh-article-title"><?php echo htmlspecialchars($card['card_title']); ?></h1>

          <?php if (!empty($card['card_description'])): ?>
            <p class="nh-article-lead"><?php echo $card['card_description']; ?></p>
          <?php endif; ?>

          <?php
            $has_products = !empty($detail_product_names) || $card['applies_to_all_products'];
            $has_groups   = !empty($detail_group_names);
          ?>
          <?php if ($has_products || $has_groups): ?>
            <div class="hub-card-labels mt-3">
              <?php if ($card['applies_to_all_products']): ?>
                <span class="hub-card-label product-label">All Products</span>
              <?php else: ?>
                <?php foreach ($detail_product_names as $_pname): ?>
                  <span class="hub-card-label product-label"><?php echo htmlspecialchars($_pname); ?></span>
                <?php endforeach; ?>
              <?php endif; ?>
              <?php foreach ($detail_group_names as $_gname): ?>
                <span class="hub-card-label group-label"><?php echo htmlspecialchars($_gname); ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <?php if (!empty($card['card_added'])): ?>
            <div class="hub-card-meta mt-2">
              <span class="hub-card-date">
                <i class="bi bi-calendar3"></i> <?php echo date('F j, Y', strtotime($card['card_added'])); ?>
              </span>
            </div>
          <?php endif; ?>
        </header>

        <!-- Article body / Video player -->
        <?php if ($card['content_type'] === 'video' && !empty($card['card_video'])): ?>
          <?php $embed = resolveVideoEmbed($card['card_video']); ?>
          <div class="nh-video-wrap">
            <?php if ($embed['type'] === 'iframe'): ?>
              <iframe src="<?php echo htmlspecialchars($embed['src']); ?>"
                      frameborder="0" allowfullscreen
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
              </iframe>
            <?php else: ?>
              <video controls>
                <source src="<?php echo htmlspecialchars($embed['src']); ?>">
                Your browser does not support the video tag.
              </video>
            <?php endif; ?>
          </div>
        <?php elseif (!empty($card['card_text'])): ?>
          <div class="nh-article-body">
            <?php echo $card['card_text']; ?>
          </div>
        <?php endif; ?>

        <!-- Article end -->
        <div class="nh-article-end">
          <div class="nh-article-end-rule"></div>
          <div class="nh-article-end-content">
            <span class="nh-article-end-label">
              <?php echo $card['content_type'] === 'video' ? "You've reached the end of this video" : "You've reached the end of this article"; ?>
            </span>
            <a href="news-hub.php" class="nh-back-pill">
              <i class="bi bi-grid-3x3-gap"></i> Browse all news
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

<?php endif; ?>

<script>
  (function () {
    var STORAGE_KEY = 'nh-layout';

    // ── Layout toggle ──────────────────────────────────────────
    var btnGrid   = document.getElementById('btn-grid');
    var btnList   = document.getElementById('btn-list');
    var cardsWrap = document.getElementById('nh-card-grid');
    var skelWrap  = document.getElementById('nh-skeleton');

    function setLayout(layout) {
      if (!cardsWrap) return;
      cardsWrap.classList.toggle('layout-grid', layout === 'grid');
      cardsWrap.classList.toggle('layout-list', layout === 'list');
      if (skelWrap) {
        skelWrap.classList.toggle('layout-grid', layout === 'grid');
        skelWrap.classList.toggle('layout-list', layout === 'list');
      }
      if (btnGrid) { btnGrid.classList.toggle('active', layout === 'grid'); btnGrid.setAttribute('aria-pressed', layout === 'grid'); }
      if (btnList) { btnList.classList.toggle('active', layout === 'list'); btnList.setAttribute('aria-pressed', layout === 'list'); }
      try { localStorage.setItem(STORAGE_KEY, layout); } catch(e) {}
    }

    // Restore saved preference
    var saved = 'grid';
    try { saved = localStorage.getItem(STORAGE_KEY) || 'grid'; } catch(e) {}
    setLayout(saved);

    if (btnGrid) btnGrid.addEventListener('click', function () { setLayout('grid'); });
    if (btnList) btnList.addEventListener('click', function () { setLayout('list'); });

    // ── Skeleton on search submit ──────────────────────────────
    var form = document.getElementById('nh-search-form');
    if (form && skelWrap) {
      form.addEventListener('submit', function () {
        if (cardsWrap) cardsWrap.style.display = 'none';
        skelWrap.style.display = '';
        skelWrap.classList.add('is-loading');
      });
    }
  })();
</script>

<?php require('footer.php'); ?>
