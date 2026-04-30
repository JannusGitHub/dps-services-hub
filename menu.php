<header>
	<nav class="navbar navbar-expand-lg fixed-top">
		<div class="container">
			<a class="navbar-brand" href="index.php"><img alt="Deltek Logo" class="img-responsive" src="images/deltek_logo.png" width="120"></a> <button aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler" data-bs-target="#navbarNavDropdown" data-bs-toggle="collapse" type="button"><span class="navbar-toggler-icon"></span></button>
			<div class="collapse navbar-collapse" id="navbarNavDropdown">
				<ul class="navbar-nav left-nav">
					<?php foreach ($service_with_package as $each_sg) { ?>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" data-service-id="<?php echo $each_sg['service_id']; ?>" data-service-title="<?php echo $each_sg['service_name']; ?>"><?php echo $each_sg['service_name']; ?></a>
						</li>
					<?php } ?>
				</ul>
				<ul class="navbar-nav right-nav">
					<!--<li class="nav-item me-3"><i class="fa-solid fa-magnifying-glass" style="cursor: pointer"></i></li>-->
					<li class="nav-item mr-1">
						<a class="btn btn-md btn-link search-banner" href="https://services-hub.deltek.com/dps-service-hub/services.php">Search Services Catalog</a>
					</li>
					<li class="nav-item contact">
						<a class="btn btn-md contact-banner" href="https://forms.office.com/r/x1ss1cG1SE" target="_blank">Provide Feedback</a>
					</li>
				</ul>
			</div>
		</div>

		<!-- Dropdown Container -->
		<div class="dropdown-container" id="megaMenu">
			<button class="close-dropdown"><i class="fa-regular fa-circle-xmark"></i></button>
			<div class="dropdown-wrapper">
				<!-- Blue Box -->
				<div class="dropdown-menu blue-box">
					<h3 class="dropdown-title">Implementation Services</h3>
					<p class="dropdown-category">Offerings</p>
					<div class="dropdown-submenu">
						<a class="dropdown-item type-filter" data-target="By product" data-service-id="" href="#">By Product <i class="fas fa-chevron-right"></i></a>
					</div>
					<div class="dropdown-submenu">
						<a class="dropdown-item type-filter" data-target="By type" data-service-id="" href="#">By Type <i class="fas fa-chevron-right"></i></a>
					</div>
				</div>
				<div class="dropdown-menu white-box" id="firstFilter">
					<b class="dropdown-category">By Product</b>
					<div id="firstFilterLinks"></div>
				</div>
				<div class="dropdown-menu white-box" id="secondFilter">
					<b class="dropdown-category">By Type</b>
					<div id="secondFilterLinks"></div>
				</div>
				
				<!-- Contents-->
				<div id="menuPackageList" class="dropdown-menu large-box">
					<div class="large-box-content w-100">
						<div class="title">Integrations</div>
						<div class="description">
							Integrations definition goes here. Standard implementation methodology.
						</div>
						<hr class="dropdown-divider">
						<div class="row items-container">
							<div class="col-md-4">
								<a href="#">
								<div class="link-title">
								</div></a>
								<div class="link-description">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</nav>

	<!-- Search
	<div aria-expanded="false" class="search-wrapper" role="search">
		<div class="h-100 d-flex align-items-center">
			<a class="navbar-brand me-4" href="index.html"><img alt="Deltek Logo" class="img-responsive" src="images/logo.png" width="120"></a>
			<div class="form-outer">
				<div class="form-wrapper">
					<input class="search-input" id="searchInput" placeholder="Search" type="text"> <button id="searchBtn">Search</button>
				</div>
			</div><button class="close-search btn"><i class="fa-regular fa-circle-xmark" style="font-size: 1.5rem"></i></button>
		</div>
	</div> -->
	
	
</header>