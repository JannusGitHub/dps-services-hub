<?php
    require('header.php');
    $id = $_GET['id'] ?? '';
    if (!preg_match('/^[a-f0-9-]{36}$/i', $id)) {
        header('Location: index.php');
        exit;
    }
    $p = new PageController($db);
    $page_list = $p->getPageModel()->getAllPages();
    $page = $p->getPageModel()->getPageByUUId($_GET['id']);
    require('menu.php');

    $page_title = htmlspecialchars($page['page_title'] ?? '', ENT_QUOTES, 'UTF-8');
    $page_leadtext = htmlspecialchars($page['page_leadtext'] ?? '', ENT_QUOTES, 'UTF-8');
    $page_description = strip_tags($page['page_description'] ?? '', '<p><br><b><i><strong><em><ul><ol><li><a>');
    $page_banner = htmlspecialchars($page['page_banner'] ?? '', ENT_QUOTES, 'UTF-8');
    $page_iframe = htmlspecialchars($page['page_iframe'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<div
  class="jumbotron p-5 d-flex align-items-center"
  style="background-image: url('images/dps_services_hub_banner.png')"
>
  <div class="header-content container">
      <h1 class="text-banner"><?php echo $page_title; ?></h1>
      <?php echo $page_leadtext; ?>
  </div>
</div>
<section>
  <div class="container">
    <div class="row g-0">
        <div class="col">
            <?php echo $page_description; ?>
            <?php if (!empty($page_iframe)) { ?>
                <a class="btn btn-primary" href="<?php echo $page_iframe; ?>">Read More</a>
            <?php } ?>
        </div>
        <?php if (!empty($page_banner)) { ?>
            <div class="col-4">
                <img class="img-fluid border border-dark-subtle" src="logos/<?php echo $page_banner; ?>" style="padding: 3px;" />
            </div>
        <?php } ?>
    </div>
  </div>
</section>
<?php if($page['show_list'] == 'yes'){ ?>
    <section style="background: #f4f4f4">
        <div class="container">
        <div class="row mb-3 mx-auto" id="card-container">
            <?php
            foreach ($page_list as $n) {
            ?>
                <div class="col-lg-4 col-xs-12 mt-2">
                <div class="card h-100 news-card">
                    <?php if(!empty($n['page_banner'])){ ?>
                        <img class="card-img-top" src="logos/<?php echo $n['page_banner']; ?>" />
                    <?php } ?>
                    <div class="tile-body d-flex flex-column flex-grow-1">
                    <div class="tile-title"><?php echo $n['page_title']; ?></div>
                    <div class="tile-text"><?php echo $n['page_leadtext']; ?></div>
                    <div class="tile-footer">Read More >></div>
                    </div>
                </div>
                </div>
            <?php
            }
            ?>
        </div>
        </div>
    </section>
<?php } ?>
<?php require('footer.php'); ?>
