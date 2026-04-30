$(document).ready(function () {
  $("#menuPackageList").hide();

  $(window).on("click", function (event) {
    // If the click target is not inside #megaMenu or .navbar
    if (
      !$(event.target).closest("#megaMenu").length &&
      !$(event.target).closest(".navbar").length
    ) {
      $("#megaMenu").hide();
    }
  });

  $(document).on("click", ".nav-link", function (event) {
    event.preventDefault();
    var service_id = $(this).attr("data-service-id");
    var service_name = $(this).attr("data-service-title");
    $("#megaMenu").show();

    $("#firstFilter").hide();
    $("#secondFilter").hide();
    $("#menuPackageList").hide();

    $(".blue-box .dropdown-item").removeClass("active");

    $(".blue-box .dropdown-title").text(service_name);
    $(".blue-box .type-filter").attr("data-service-id", service_id);
  });

  $(document).on("click", ".type-filter", function (event) {
    event.preventDefault();

    $("#menuPackageList .large-box-content").html("");

    var service_id = $(this).attr("data-service-id");
    var filter_type = $(this).attr("data-target");
    $("#firstFilter").show();
    $("#secondFilter").hide();
    $("#firstFilter .dropdown-category").text(filter_type);

    $(".blue-box .dropdown-item").removeClass("active");
    $(this).addClass("active");

    $.ajax({
      url: "get-data.php",
      type: "POST",
      dataType: "html",
      data: {
        action: "get_secondFilter",
        service_id: service_id,
        filter_type: filter_type,
      },
      success: function (data) {
        $("#firstFilterLinks").html(data);
      },
    });
  });

  $(document).on("click", "#firstFilterLinks .dropdown-item", function (event) {
    event.preventDefault();

    $("#menuPackageList .large-box-content").html("");

    var service_id = $(this).attr("data-service-id");
    var filter_type = $(this).attr("data-filter");
    var filter_id = $(this).attr("data-filter-id");
    $("#secondFilter").show();
    $("#secondFilter .dropdown-category").text(filter_type);

    $("#firstFilterLinks .dropdown-item").removeClass("active");
    $(this).addClass("active");

    $.ajax({
      url: "get-data.php",
      type: "POST",
      dataType: "html",
      data: {
        action: "get_thirdFilter",
        service_id: service_id,
        filter_type: filter_type,
        filter_id: filter_id,
      },
      success: function (data) {
        $("#secondFilterLinks").html(data);
      },
    });
  });

  $(document).on(
    "click",
    "#secondFilterLinks .dropdown-item",
    function (event) {
      event.preventDefault();
      var service_id = $(this).attr("data-service-id");
      var product_id = $(this).attr("data-product-id");
      var type_id = $(this).attr("data-type-id");

      $("#menuPackageList").show();

      $("#secondFilterLinks .dropdown-item").removeClass("active");
      $(this).addClass("active");

      $.ajax({
        url: "get-data.php",
        type: "POST",
        dataType: "html",
        data: {
          action: "get_packageList",
          service_id: service_id,
          product_id: product_id,
          type_id: type_id,
        },
        success: function (data) {
          $("#menuPackageList .large-box-content").html(data);
        },
      });
    }
  );

  $(".close-dropdown").click(function () {
    $(".dropdown-container").hide().removeClass("active");
  });

  // Back to Top functionality
  $(window).scroll(function () {
    if ($(this).scrollTop() > 50) {
      $("#back-to-top").fadeIn();
    } else {
      $("#back-to-top").fadeOut();
    }
  });

  $("#back-to-top").click(function () {
    $("html, body").animate({ scrollTop: 0 }, 800);
    return false;
  });

  // Search functionality
  const $searchWrapper = $(".search-wrapper");
  const $searchIcon = $(".fa-magnifying-glass");
  const $searchInput = $(".search-input");
  const $closeSearch = $(".close-search");

  // Show search wrapper
  $searchIcon.on("click", function (e) {
    e.stopPropagation();
    $searchWrapper.addClass("active");
    $searchInput.focus();
  });

  // Hide search wrapper
  $closeSearch.on("click", function (e) {
    e.stopPropagation();
    $searchWrapper.removeClass("active");
  });

  // Close when clicking outside
  $(document).on("click", function (e) {
    if (
      !$searchWrapper.is(e.target) &&
      $searchWrapper.has(e.target).length === 0
    ) {
      $searchWrapper.removeClass("active");
    }
  });

  // Prevent closing when clicking inside
  $searchWrapper.on("click", function (e) {
    e.stopPropagation();
  });

  // Initialize modals only if elements exist
  function initModals() {
    // Video Modal
    if (document.getElementById("videoModal")) {
      const videoModal = new bootstrap.Modal(
        document.getElementById("videoModal")
      );
      const textModal = new bootstrap.Modal(
        document.getElementById("textModal")
      );

      $(".news-card").on("click", function () {
        const type = $(this).data("type");
        const src = $(this).data("src");
        const title = $(this).find(".tile-title").text();

        if (type === "video") {
          // Handle video content
          $("#videoFrame").attr("src", src);
          $("#videoModalTitle").text(title);
          videoModal.show();
          textModal.hide();
        } else if (type === "link") {
          // Links are handled by the anchor tag wrapping the card
          return;
        } else if (type === "news") {
          // News cards now navigate via anchor tag to news-hub.php
          return;
        }
      });

      // Reset video when modal closes
      $("#videoModal").on("hidden.bs.modal", function () {
        $("#videoFrame").attr("src", "");
      });

      // Clear text content when text modal closes
      $("#textModal").on("hidden.bs.modal", function () {
        $("#textModal .modal-body").html("");
      });
    }
  }

  // Initialize modals after ensuring Bootstrap is loaded
  if (typeof bootstrap !== "undefined" && bootstrap.Modal) {
    initModals();
  } else {
    // Fallback in case Bootstrap isn't loaded yet
    $(window).on("load", function () {
      initModals();
    });
  }

  // Phone number formatting
  $("#phone").on("input", function () {
    // Remove all non-digit characters
    let phoneNumber = this.value.replace(/\D/g, "");

    // Format as (123) 456-7890
    if (phoneNumber.length > 0) {
      phoneNumber = phoneNumber.match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
      phoneNumber = !phoneNumber[2]
        ? phoneNumber[1]
        : "(" +
          phoneNumber[1] +
          ") " +
          phoneNumber[2] +
          (phoneNumber[3] ? "-" + phoneNumber[3] : "");
    }

    this.value = phoneNumber;
  });

  document
    .getElementById("artefact-iframe")
    .addEventListener("load", function () {
      try {
        // Only proceed if iframe is from allowed domain
        if (this.src.includes("services-hub.deltek.com")) {
          const iframeDoc = this.contentDocument || this.contentWindow.document;

          // Create style element with our dynamic accordion styles
          const style = iframeDoc.createElement("style");
          style.id = "dynamic-accordion-styles";
          style.textContent = `
          .accordion {
            --bs-accordion-btn-icon: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            --bs-accordion-btn-active-icon: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
          }
        `;

          // Remove existing style if it exists
          const existingStyle = iframeDoc.getElementById(
            "dynamic-accordion-styles"
          );
          if (existingStyle) existingStyle.remove();

          // Add new style
          iframeDoc.head.appendChild(style);
        }
      } catch (e) {
        console.log("Styling could not be applied to iframe:", e);
      }
    });
});
