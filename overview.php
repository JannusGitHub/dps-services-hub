<?php
  require('header.php');
  $p = new PageController($db);
  $overview = $p->getPageModel()->getPageById(2);
  require('menu.php');
?>
    <div
      class="jumbotron p-5 d-flex align-items-center"
      style="background-image: url('images/dps_services_hub_banner.png')"
    >
      <div class="header-content container">
          <h1 class="text-banner"><?php echo $overview['page_title']; ?></h1>
          <?php echo $overview['page_description']; ?>
      </div>
    </div>
    <section>
      <div class="container">
        <iframe src="<?php echo $overview['page_iframe']; ?>" class="w-100" style="height: 100vh;"></iframe> 
      </div>
    </section>
<?php require('footer.php'); ?>
