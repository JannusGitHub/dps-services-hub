<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPS Services Hub</title>
    <link rel="shortcut icon" href="https://www.deltek.com/favicon.ico">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/plupload@2.3.9/src/jquery.plupload.queue/css/jquery.plupload.queue.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
    <link rel="stylesheet" href="../dist/styles.min.css"  />
    <style>
    /* Enhanced Select2 styling for email group selections */
    .email-groups-select2.select2-container--default .select2-selection--multiple {
        border: 1px solid #dee2e6 !important;
        border-radius: 0.5rem !important;
        min-height: 20px !important;
        height: 20px !important;
        max-height: 20px !important;
        padding: 1px 3px !important;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1) !important;
        transition: all 0.2s ease !important;
        overflow: hidden !important;
    }

    .email-groups-select2.select2-container--default .select2-selection--multiple:focus,
    .email-groups-select2.select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #0d6efd !important;
        outline: 0 !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15), 0 2px 8px rgba(0, 0, 0, 0.1) !important;
        transform: translateY(-1px) !important;
    }

    .email-groups-select2.select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: linear-gradient(135deg, #0d6efd 0%, #0856d0 100%) !important;
        border: 1px solid #0d6efd !important;
        color: white !important;
        border-radius: 0.35rem !important;
        padding: 4px 10px 4px 22px !important;
        margin: 3px !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2) !important;
        transition: all 0.2s ease !important;
    }

    .email-groups-select2.select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3) !important;
    }

    .email-groups-select2.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: rgba(255, 255, 255, 0.8) !important;
        margin-right: 8px !important;
        font-weight: bold !important;
        font-size: 14px !important;
        transition: color 0.2s ease !important;
    }

    .email-groups-select2.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #f8d7da !important;
        background: rgba(255, 255, 255, 0.1) !important;
        border-radius: 50% !important;
    }

    .email-groups-select2 .select2-dropdown {
        border: 1px solid #dee2e6 !important;
        border-radius: 0.5rem !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15) !important;
        border-top: none !important;
        margin-top: -1px !important;
    }

    .email-groups-select2.select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: linear-gradient(135deg, #0d6efd 0%, #0856d0 100%) !important;
        color: white !important;
    }

    .email-groups-select2.select2-container--default .select2-search--inline .select2-search__field {
        margin-top: 1px !important;
        margin-bottom: 1px !important;
        font-size: 0.8rem !important;
        height: 18px !important;
        line-height: 18px !important;
        padding: 0 !important;
    }

    .email-groups-select2.select2-container--default .select2-selection--multiple .select2-selection__placeholder {
        color: #6c757d !important;
        font-style: italic !important;
        margin-top: 1px !important;
        margin-left: 4px !important;
        font-size: 0.8rem !important;
        line-height: 18px !important;
    }

    /* Email group card styling enhancement */
    .email-groups-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .email-groups-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .email-groups-header {
        color: #495057;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .email-groups-header i {
        color: #0d6efd;
        font-size: 1.1em;
    }

    .email-groups-help-text {
        color: #6c757d;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
    }

    .email-groups-help-text i {
        color: #17a2b8;
    }
    </style>
</head>