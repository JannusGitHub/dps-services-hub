<?php
  require('header.php');
  $p = new PageController($db);
  $n = new CardController($db);
  $sec = new SectionController($db);
  $page = $p->getPageModel()->getPageById(1);
  $news = $n->getCardModel()->getAllCard(19, '', true); // Only fetch cards marked for home display
  $news_section = $sec->getSectionModel()->getSectionById(19);
  $services = $n->getCardModel()->getAllCard(18);
  $services_section = $sec->getSectionModel()->getSectionById(18);
  $references = $n->getCardModel()->getAllCard(20);
  $references_section = $sec->getSectionModel()->getSectionById(20);

  // Index filter options by ID for card labels
  $cardModel = $n->getCardModel();
  $products_by_id   = array_column($cardModel->getProductsForFilter(), null, 'product_id');
  $news_group_names = $cardModel->getGroupNamesForCards(array_column($news, 'card_id'));
  $news_product_names = $cardModel->getProductNamesForCards(array_column($news, 'card_id'));

  require('menu.php');
?>
<link rel="stylesheet" href="news-hub.css">
    <!-- Rest of your HTML remains the same -->
    <div class="jumbotron" style="background-image: url('images/dps_services_hub_banner.png')">
      <div class="header-content container">
        <div class="row">
          <div class="col-md-7 py-5">
            <h1 class="text-banner"><?php echo $page['page_title']; ?></h1>
            <?php echo $page['page_description']; ?>
          </div>
          <div class="col-md-5">
            <img src="logos/<?php echo $page['page_banner']; ?>" class="img-fluid" style="height: 200px; object-fit: contain;" />
          </div>
        </div>
      </div>
    </div>

    <section id="news-and-announcements" style="background: #f4f4f4">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
          <h3 class="section-header mb-0"><?php echo $news_section['section_title']; ?></h3>
          <a href="submit-news.php" class="btn btn-sm fw-semibold" style="background:var(--hub-blue); color:#fff; border:none; padding:.4rem 1rem; border-radius:6px; font-size:.875rem;">
            <i class="bi bi-pencil-square me-1"></i>Submit an Article
          </a>
        </div>
        <hr class="section-divider" />
        <?php echo $news_section['section_description']; ?>
        <div class="row g-4 mt-1" id="card-container">
          <?php foreach ($news as $n):
            $target = (($n['content_type'] === 'link' && $n['open_new_tab']) || $n['content_type'] === 'news')
                        ? 'target="_blank" rel="noopener noreferrer"'
                        : '';
            $href   = ($n['content_type'] === 'news')
                        ? 'news-hub.php?id=' . urlencode($n['card_uuid'])
                        : htmlspecialchars($n['card_link']);
            $date   = !empty($n['card_added']) ? date('M j, Y', strtotime($n['card_added'])) : '';
          ?>
            <div class="col-lg-4 col-md-6 col-12">
              <?php if ($n['content_type'] === 'video'): ?>
                <div class="hub-card-link" style="cursor:pointer;">
                  <article class="hub-card news-card"
                    data-type="video"
                    data-src="<?php echo htmlspecialchars($n['card_video']); ?>">
              <?php else: ?>
                <a href="<?php echo $href; ?>" <?php echo $target; ?> class="hub-card-link">
                  <article class="hub-card">
              <?php endif; ?>
                    <?php if (!empty($n['card_image'])): ?>
                      <img class="hub-card-img"
                           src="logos/<?php echo htmlspecialchars($n['card_image']); ?>"
                           alt="<?php echo htmlspecialchars($n['card_title']); ?>">
                    <?php else: ?>
                      <div class="hub-card-img-placeholder">
                        <i class="bi bi-newspaper"></i>
                      </div>
                    <?php endif; ?>
                    <div class="hub-card-body">
                      <h3 class="hub-card-title"><?php echo htmlspecialchars($n['card_title']); ?></h3>
                      <p class="hub-card-desc"><?php echo strip_tags($n['card_description']); ?></p>
                      <div class="hub-card-labels">
                        <?php if ($n['applies_to_all_products']): ?>
                          <span class="hub-card-label product-label">All Products</span>
                        <?php else: ?>
                          <?php foreach ($news_product_names[$n['card_id']] ?? [] as $_pname): ?>
                            <span class="hub-card-label product-label"><?php echo htmlspecialchars($_pname); ?></span>
                          <?php endforeach; ?>
                        <?php endif; ?>

                        <?php foreach ($news_group_names[$n['card_id']] ?? [] as $_gname): ?>
                          <span class="hub-card-label group-label"><?php echo htmlspecialchars($_gname); ?></span>
                        <?php endforeach; ?>
                      </div>
                      <div class="hub-card-meta">
                        <?php if ($date): ?>
                          <span class="hub-card-date"><i class="bi bi-calendar3"></i> <?php echo $date; ?></span>
                        <?php endif; ?>
                        <span class="hub-read-more">
                          <?php echo $n['content_type'] === 'video' ? 'Play Video' : 'Read More'; ?>
                          <i class="bi bi-arrow-right"></i>
                        </span>
                      </div>
                    </div>
                  </article>
              <?php if ($n['content_type'] === 'video'): ?>
                </div>
              <?php else: ?>
                </a>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="d-flex justify-content-center mt-4 pt-1">
          <a href="news-hub.php" class="hub-read-more" style="font-size:.9rem;">
            View all news &amp; announcements <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </section>

    <section id="services-catalog" class="mb-4">
      <div class="container">
        <h3 class="section-header"><?php echo $services_section['section_title']; ?></h3>
        <hr class="section-divider" />
        <div class="row">
          <?php if(!empty($services_section['section_image'])){ ?>
          <div class="col-md-2">
            <img src="logos/<?php echo $services_section['section_image']; ?>" class="img-fluid" width="180" />
          </div>
          <div class="col-md-10 my-auto">
          <?php } ?>
          <?php echo $services_section['section_description']; ?>
          <?php if(!empty($services_section['section_image'])){ ?></div><?php } ?>
        </div>
      </div>

      <div class="container mt-4">
        <div class="row mx-auto">
          <?php
            foreach ($services as $s) {
          ?>
              <div class="col-lg-4 col-xs-12 mt-3 mb-3">
                <div class="box">
                  <a href="<?php echo $s['card_link']; ?>">
                    <img src="logos/<?php echo $s['card_image']; ?>" class="img-fluid" />
                    <div class="box-wrapper">
                      <h3 class="img-title"><?php echo $s['card_title']; ?></h3>
                      <p class="img-text"><?php echo $s['card_description']; ?></p>
                    </div>
                  </a>
                </div>
              </div>
          <?php
            }
          ?>
        </div>
      </div>
    </section>

    <section id="explore-more" style="background: #f4f4f4">
      <div class="container">
          <h3 class="section-header"><?php echo $references_section['section_title']; ?></h3>
          <hr class="section-divider" />
          <?php echo $references_section['section_description']; ?>
          <div class="row mb-3 mx-auto">
              <?php foreach ($references as $r) { 
                  $hasMultipleLinks = $r['enable_multiple_links'] ?? false;
              ?>
                  <div class="col-lg-4 col-xs-12 mt-2 mb-3">
                      <?php if (!$hasMultipleLinks): ?>
                          <a href="<?php echo $r['card_link']; ?>" <?php echo $r['open_new_tab'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                      <?php endif; ?>
                      
                      <div class="single-card">
                          <div class="card-background" style="background: linear-gradient(320deg, #3895ff, #1742f5 71.5%);">
                              <div class="card-content">
                                  <div class="card-text">
                                      <h4><?php echo $r['card_title']; ?></h4>
                                      <div class="ref-desc"><?php echo $r['card_description']; ?></div>
                                  </div>
                                  <?php if (!$hasMultipleLinks): ?>
                                      <div class="card-link">
                                          <span class="learn"> Learn More ></span>
                                      </div>
                                  <?php endif; ?>
                              </div>
                          </div>
                      </div>
                      
                      <?php if (!$hasMultipleLinks): ?>
                          </a>
                      <?php endif; ?>
                  </div>
              <?php } ?>
          </div>
      </div>
    </section>

    <!-- Modals -->
    <!-- Video Modal -->
    <div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="videoModalTitle"></h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="ratio ratio-16x9">
              <video id="videoFrame" src="" allowfullscreen controls></video>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Close
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="textModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="TextModalTitle"></h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            
          </div>
        </div>
      </div>
    </div>

    <?php require('footer.php'); ?>
