<?php
  require('header.php');
  if (isset($_GET['id'])) {
    $package = $p->getPackageModel()->getPackageByUUId($_GET['id']); 
  } else {
    header('Location: index.php');
  }
  require('menu.php');
  function extractMemberNames($details) {
      $selected_names = [];
      if (!empty($details)) {
          $members = explode(", ", $details);
          foreach ($members as $member) {
              $parts = explode(' - ', $member);
              if (isset($parts[0])) {
                  $selected_names[] = $parts[0]; 
              }
          }
          $selected_names = array_unique($selected_names);
      }
      
      return $selected_names;
  }
  $selected_leader = extractMemberNames($package['accountable_leader_details']);
  $selected_pm = extractMemberNames($package['pm_details']);
  $selected_pmo = extractMemberNames($package['pmo_owner_details']);
  $selected_consultant = extractMemberNames($package['consulting_owner_details']);

  $leader_names = implode(", ", $selected_leader);
  $pm_names = implode(", ", $selected_pm);
  $pmo_names = implode(", ", $selected_pmo);
  $consultant_names = implode(", ", $selected_consultant);
?>
    <div
      class="jumbotron p-5 d-flex align-items-center"
      style="background-image: url('images/dps_services_hub_banner.png');min-height: 140px;"
    >
      <div class="header-content container">
          <h1 class="text-banner"><?php echo $package['brand_name']; ?></h1>
          <p><?php echo $package['brand_description']; ?></p>
      </div>
    </div>
    <section style="background: #f4f4f4">
      <div class="container">
        <div class="package-img-container">
          <img src="logos/<?php echo $package['logo']; ?>" class="img-fluid package-img" width="500" />
        </div>
        <p class="package-title mt-3"><?php echo $package['package_name']; ?></p>
        <div class="package-info">
          <?php if(!empty($pmo_names)){ echo '<p>PM (POC): <span>' . $pmo_names . '</span></p>'; } ?>
          <?php if(!empty($consultant_names)){ echo '<p>Consulting Owner (Lead SME): <span>' . $consultant_names . '</span></p>'; } ?>
          <?php if(!empty($leader_names)){ echo '<p>Accountable Leader: <span>' . $leader_names . '</span></p>'; } ?>
        </div>
        <?php if($package['package_flyer']) { ?>
          <a class="btn sales-btn me-2 text-white" href="<?php echo $package['package_flyer']; ?>" target="_blank">View Customer Flyer <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        <?php } ?>
        <?php if($package['package_id'] == 14) { ?>
          <a class="btn sales-btn" href="https://education.deltek.com/web/maconomypl/" target="_blank">MAC PS Power Launch Sales Website <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        <?php }elseif($package['package_product'] == 6 && $package['package_brand'] == 9){ ?>
          <a class="btn sales-btn" href="
          https://education.deltek.com/web/vantagepointPL/" target="_blank">VP Power Launch Sales Website <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        <?php }elseif($package['package_product'] == 7 && $package['package_brand'] == 9){ ?>
          <a class="btn sales-btn" href="
          https://enablement.deltek.com/resource-center/WorkBook" target="_blank">WorkBook Resource Center <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        <?php } ?>
      </div>
    </section>
    <?php
      if (empty($package['package_artefact'])) {
        $packageLink = '404-missing-content.html';
      } else {
        $packageLink = $package['package_artefact'];
      }
    ?>
    <section>
      <div class="container">
        <h3 class="section-header">Services Artefacts by stages</h3>
        <hr class="section-divider" />
        <iframe id="artefact-iframe" class="w-100" style="height: 100vh;" 
        src="https://services-hub.deltek.com/iframe/<?php echo $packageLink; ?>?theme=white-accordion"></iframe>
      </div>
    </section>
<?php require('footer.php'); ?>
