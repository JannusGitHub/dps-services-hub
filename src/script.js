import 'bootstrap-icons/font/bootstrap-icons.css';
import './style.css';
import feather from 'feather-icons';
import plupload from 'plupload';
import 'datatables.net';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';

$(document).ready(function() {
    feather.replace();

    // ── Uploader 1: news / logo images ───────────────────────────────────────
    if (document.getElementById('pick-files')) {
        var basePath = window.APP_BASE_PATH || '.';
        var uploaderPath = basePath + (basePath.endsWith('/') ? '' : '/') + 'a3b185f1-35fd-42d6-b476-028c3b779289/uploader-logo.php';
        var uploader = new plupload.Uploader({
            runtimes: "html5",
            browse_button: "pick-files",
            url: uploaderPath,
            max_file_size: "2mb",
            filters: { mime_types: [{ title: "Image files", extensions: "jpg,jpeg,png" }] },
            init: {
                PostInit: function () {
                    document.getElementById("upload-files").onclick = function () {
                        uploader.start(); return false;
                    };
                },
                FilesAdded: function (up, files) {
                    $('.btn-with-upload').prop('disabled', true);
                    document.getElementById("file-list").innerHTML = "";
                    plupload.each(files, function (file) {
                        document.getElementById("file-list").innerHTML +=
                            "<div class='alert alert-success' id='" + file.id + "'>" +
                            file.name + " (" + plupload.formatSize(file.size) + ")</div>";
                    });
                },
                UploadProgress: function (up, file) {
                    document.getElementById(file.id).innerHTML = file.name + " (" + file.percent + "%)";
                },
                FileUploaded: function (up, file, response) {
                    let res = JSON.parse(response.response);
                    if (res.success) {
                        document.getElementById("uploaded_file").value = res.file;
                        $('.btn-with-upload').prop('disabled', false);
                    } else { alert("Upload failed: " + res.error); }
                },
                Error: function (up, err) { alert("Error: " + err.message); }
            }
        });
        uploader.init();
    }

    // ── Uploader 2: second image slot ────────────────────────────────────────
    if (document.getElementById('pick-files-two')) {
        var basePath = window.APP_BASE_PATH || '.';
        var uploaderPath = basePath + (basePath.endsWith('/') ? '' : '/') + 'a3b185f1-35fd-42d6-b476-028c3b779289/uploader-logo.php';
        var uploader2 = new plupload.Uploader({
            runtimes: "html5",
            browse_button: "pick-files-two",
            url: uploaderPath,
            max_file_size: "2mb",
            filters: { mime_types: [{ title: "Image files", extensions: "jpg,jpeg,png" }] },
            init: {
                PostInit: function () {
                    document.getElementById("upload-files-two").onclick = function () {
                        uploader2.start(); return false;
                    };
                },
                FilesAdded: function (up, files) {
                    $('.btn-with-upload').prop('disabled', true);
                    document.getElementById("file-list-two").innerHTML = "";
                    plupload.each(files, function (file) {
                        document.getElementById("file-list-two").innerHTML +=
                            "<div class='alert alert-success' id='" + file.id + "'>" +
                            file.name + " (" + plupload.formatSize(file.size) + ")</div>";
                    });
                },
                UploadProgress: function (up, file) {
                    document.getElementById(file.id).innerHTML = file.name + " (" + file.percent + "%)";
                },
                FileUploaded: function (up, file, response) {
                    let res = JSON.parse(response.response);
                    if (res.success) {
                        document.getElementById("uploaded_file_two").value = res.file;
                        $('.btn-with-upload').prop('disabled', false);
                    } else { alert("Upload failed: " + res.error); }
                },
                Error: function (up, err) { alert("Error: " + err.message); }
            }
        });
        uploader2.init();
    }

    // ── Uploader 3: monthly digest banner ────────────────────────────────────
    if (document.getElementById('pick-banner-file')) {
        var basePath = window.APP_BASE_PATH || '.';
        var uploaderPath = basePath + (basePath.endsWith('/') ? '' : '/') + 'a3b185f1-35fd-42d6-b476-028c3b779289/uploader-digest-banner.php';
        var uploader3 = new plupload.Uploader({
            runtimes: "html5",
            browse_button: "pick-banner-file",
            url: uploaderPath,
            max_file_size: "2mb",
            filters: { mime_types: [{ title: "Image files", extensions: "jpg,jpeg,png,gif,webp" }] },
            init: {
                PostInit: function () {
                    document.getElementById("upload-banner-file").onclick = function () {
                        uploader3.start(); return false;
                    };
                },
                FilesAdded: function (up, files) {
                    var list = document.getElementById("banner-file-list");
                    list.innerHTML = "";
                    plupload.each(files, function (file) {
                        list.innerHTML +=
                            "<div class='alert alert-info py-1 px-2 mb-1' style='font-size:12px;' id='" + file.id + "'>" +
                            "<i class='bi bi-image me-1'></i>" + file.name +
                            " (" + plupload.formatSize(file.size) + ")</div>";
                    });
                },
                UploadProgress: function (up, file) {
                    var el = document.getElementById(file.id);
                    if (el) el.innerHTML =
                        "<i class='bi bi-arrow-clockwise me-1'></i>" +
                        file.name + " (" + file.percent + "%)";
                },
                FileUploaded: function (up, file, response) {
                    var res = JSON.parse(response.response);
                    var list = document.getElementById("banner-file-list");
                    if (res.success) {
                        var ts      = new Date().getTime();
                        var baseUrl = (document.getElementById('digestAppUrl') || {}).value || '';
                        var newSrc  = baseUrl + '/images/' + encodeURIComponent(res.file) + '?v=' + ts;
                        var img     = document.getElementById('bannerPreviewImg');
                        var imgEml  = document.getElementById('digestBannerEmailPreview');
                        var lbl     = document.getElementById('bannerFilenameLabel');
                        if (img)    img.src  = newSrc;
                        if (imgEml) imgEml.src = newSrc;
                        if (lbl)    lbl.textContent = res.file;
                        list.innerHTML =
                            "<div class='alert alert-success py-1 px-2 mb-0' style='font-size:12px;'>" +
                            "<i class='bi bi-check-circle me-1'></i>Banner updated!</div>";
                    } else {
                        list.innerHTML =
                            "<div class='alert alert-danger py-1 px-2 mb-0' style='font-size:12px;'>" +
                            "<i class='bi bi-exclamation-triangle me-1'></i>" +
                            (res.error || 'Upload failed.') + "</div>";
                    }
                },
                Error: function (up, err) { alert("Upload error: " + err.message); }
            }
        });
        uploader3.init();
    }

    if (document.getElementById('dpsTable')) {
        $('#dpsTable').DataTable({ pageLength: 100 });
    }

    function initializeSelect2(selector, action, memberType='', enableTags = false) {
        let options = {
            ajax: {
                url: 'index.php',
                dataType: 'json',
                type: 'GET',
                data: function (params) {
                    return { action: action, searchTerm: params.term, memberType: memberType };
                },
                processResults: function (response) { return { results: response }; },
                cache: true
            }
        };
        if (enableTags) {
            options.tags = true;
            options.createTag = function (params) {
                return { id: params.term, text: params.term, newOption: true };
            };
            options.templateResult = function (data) {
                var $result = $('<span></span>');
                $result.text(data.text);
                if (data.newOption) { $result.append(' <em>(new)</em>'); }
                return $result;
            };
        }
        $(selector).select2(options);
    }
});
