<?php
  require('header.php');
  require('menu.php');
?>
<div
    class="jumbotron p-5 d-flex align-items-center"
    style="background-image: url('images/dps_services_hub_banner.png');min-height: 140px;"
  >
  <div class="header-content container">
    <div class="row">
      <h1 class="text-banner">Services Catalog</h1>
    </div>
  </div>
</div>

    <section class="p-0">
      <div class="container-fluid">
        <div class="row">
          <!-- Left Side - Filters -->
          <div class="col-lg-3 col-md-4">
            <div class="filter-section">
              <div class="search-container">
                  <div class="input-group">
                    <input type="text" id="search" name="search" class="form-control search" placeholder="Search Keyword">
                    <button class="btn btn-search" type="button">
                      <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                  </div>
              </div>
              <h4><b>Filter By</b></h4>
              <button id="clear-filters" class="btn btn-sm btn-outline-secondary mt-2 mb-2">Clear All Filters</button>
              <hr>
              <form id="filter-form">
                <div class="filter-group">
                  <h3 class="filter-head">Service Group</h3>
                  <?php foreach ($service_group as $each_sg) { ?>
                    <div class="form-check">
                      <input class="form-check-input filter-checkbox" type="checkbox" value="<?php echo $each_sg['service_id']; ?>" name="service[]">
                      <label class="form-check-label">
                        <?php echo $each_sg['service_name']; ?>
                      </label>
                    </div>
                  <?php }?>
                </div>
                
                <div class="filter-group mt-4">
                  <h3 class="filter-head">Product</h3>
                  <?php foreach ($products as $each_p) { ?>
                    <div class="form-check">
                      <input class="form-check-input filter-checkbox" type="checkbox" value="<?php echo $each_p['product_id']; ?>" name="product[]">
                      <label class="form-check-label">
                        <?php echo $each_p['product_name']; ?>
                      </label>
                    </div>
                  <?php }?>
                </div>
                
                <div class="filter-group mt-4">
                  <h3 class="filter-head">Type</h3>
                  <?php foreach ($brands as $each_b) { ?>
                    <div class="form-check">
                      <input class="form-check-input filter-checkbox" type="checkbox" value="<?php echo $each_b['brand_id']; ?>" name="brand[]">
                      <label class="form-check-label">
                        <?php echo $each_b['brand_name']; ?>
                      </label>
                    </div>
                  <?php }?>
                </div>
              </form>
            </div>
          </div>
          
          <!-- Right Side - Filter Content -->
          <div class="col-lg-9 col-md-8">
            <div class="filter-content">
              <div id="loader" class="text-center my-4" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </div>
              <div id="package-container" class="row"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Modals -->
<?php require('footer.php'); ?>
<script>
let debounceTimer;

// Get URL parameters as an object
function getUrlParams() {
  const params = {};
  window.location.search.substring(1).split("&").forEach(function (item) {
    const [key, value] = item.split("=");
    if (!key) return;
    const decodedKey = decodeURIComponent(key.replace(/\[\]$/, '')); // remove [] for arrays
    const decodedValue = decodeURIComponent(value || '');
    if (key.includes('[]')) {
      if (!params[decodedKey]) {
        params[decodedKey] = [];
      }
      params[decodedKey].push(decodedValue);
    } else {
      params[decodedKey] = decodedValue;
    }
  });
  return params;
}

// Update URL without reloading
function updateUrl(params) {
  const searchParams = new URLSearchParams();

  // Add filters to URL
  for (const key in params) {
    const values = Array.isArray(params[key]) ? params[key] : [params[key]];
    values.forEach(value => {
      searchParams.append(key + '[]', value);
    });
  }

  // If search exists
  if (params.searchTerm) {
    searchParams.set('search', params.searchTerm);
  }

  const newUrl = window.location.pathname + '?' + searchParams.toString();
  history.replaceState({}, '', newUrl);
}

// Load content via AJAX
function loadPage(page = 1, search = '') {
  const formArray = $("#filter-form").serializeArray();

  const brandSelections = formArray.filter(item => item.name === 'brand[]');
  const serviceSelections = formArray.filter(item => item.name === 'service[]');
  const productSelections = formArray.filter(item => item.name === 'product[]');

  const selectedBrandValues = brandSelections.map(item => item.value);
  const selectedServiceValues = serviceSelections.map(item => item.value);

  const hasBrand2or9 = selectedBrandValues.includes('2') || selectedBrandValues.includes('9');
  const hasService2 = selectedServiceValues.includes('1');
  const hasProductSelected = productSelections.length > 0;
  const noCheckboxesSelected = formArray.length === 0;

  // New rule: only products selected and nothing else counts as "show"
  const onlyProductSelected = hasProductSelected && brandSelections.length === 0 && serviceSelections.length === 0;

  let shouldShowHardcodedHTML =
    hasService2 ||
    hasBrand2or9;

  const formData = $("#filter-form").serialize() + '&search=' + search + '&page=' + page;

  $("#loader-overlay").show();
  $("#package-container").hide();

  $.get("fetch-packages.php", formData, function (data) {
    let finalHTML = data;

    if (shouldShowHardcodedHTML) {
      const hardcodedHTML = `
          <a href="overview.php" class="text-decoration-none overview package-card"><img src="images/chevron.png" /> Click here to see the overview of our Quick Launch and Power Launch packages</a>
      `;
      finalHTML = hardcodedHTML + finalHTML;
    }

    $("#package-container").empty().append(finalHTML).fadeIn();
    $("#loader-overlay").hide();

    if (search) {
      $("#package-container").find(".highlightable").each(function () {
        const original = $(this).text();
        const highlighted = highlightText(original, search);
        $(this).html(highlighted);
      });
    }
  });
}

// Highlight search keywords
function highlightText(text, keyword) {
  if (!keyword) return text;
  const escaped = keyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  const pattern = new RegExp(`(${escaped})`, 'gi');
  return text.replace(pattern, '<mark>$1</mark>');
}

$(document).ready(function () {
  const params = getUrlParams();

  // Pre-check checkboxes from URL params
  for (const key in params) {
    const values = Array.isArray(params[key]) ? params[key] : [params[key]];
    values.forEach(value => {
      $(`input[name="${key}[]"][value="${value}"]`).prop('checked', true);
    });
  }

  if (params.search) {
    $("#search").val(params.search);
  }

  loadPage();

  // When filters change
  $(document).on("change", ".filter-checkbox", function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      const currentFilters = {};
      
      $("#filter-form").serializeArray().forEach(item => {
        if (item.name.endsWith('[]')) {
          const key = item.name.replace('[]', '');
          if (!currentFilters[key]) {
            currentFilters[key] = [];
          }
          currentFilters[key].push(item.value);
        }
      });

      const searchTerm = $("#search").val();
      if (searchTerm) {
        currentFilters.searchTerm = searchTerm;
      }

      updateUrl(currentFilters);
      loadPage(1, searchTerm);
    }, 400);
  });

  // When search input changes
  $("#search").on("input", function () {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      const searchTerm = $("#search").val();

      const currentFilters = {};
      $("#filter-form").serializeArray().forEach(item => {
        if (item.name.endsWith('[]')) {
          const key = item.name.replace('[]', '');
          if (!currentFilters[key]) {
            currentFilters[key] = [];
          }
          currentFilters[key].push(item.value);
        }
      });

      if (searchTerm) {
        currentFilters.searchTerm = searchTerm;
      }

      updateUrl(currentFilters);
      loadPage(1, searchTerm);
    }, 400);
  });

  // Pagination click
  $(document).on("click", ".page-link", function (e) {
    e.preventDefault();
    const page = $(this).data("page");
    const searchTerm = $("#search").val();
    loadPage(page, searchTerm);
  });

  // Clear all filters button
  $("#clear-filters").on("click", function() {
    // Uncheck all checkboxes
    $(".filter-checkbox").prop("checked", false);
    // Clear search input
    $("#search").val("");
    // Update URL and reload
    updateUrl({});
    loadPage();
  });
});
</script>
