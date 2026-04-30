 
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="../dist/bundle.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
            $('#dpsTable tbody').sortable({
                update: function (event, ui) {
                    var order = [];

                    $('#dpsTable tbody tr').each(function (index) {
                        order.push({
                            id: $(this).data('id'), // e.g., <tr data-id="123">
                            position: index + 1
                        });
                    });
                    $.ajax({
                        url: 'index.php',
                        method: 'GET',
                        data: { action: 'sortCard', order: order },
                        success: function (response) {
                            $('#saved-message').text('Order saved!').fadeIn().delay(2000).fadeOut();
                        }
                    });
                }
            });
            function initializeSelect2(selector, action, memberType='', enableTags = false) {
                let options = {
                    ajax: {
                        url: 'index.php',
                        dataType: 'json',
                        type: 'GET',
                        data: function (params) {
                            let requestData = {
                                action: action,
                                searchTerm: params.term,
                                memberType: memberType
                            };
                            return requestData;
                        },
                        processResults: function (response) {
                            return { results: response };
                        },
                        cache: true
                    }
                };
                if (enableTags) {
                    options.tags = true;
                    options.createTag = function (params) {
                        return {
                            id: params.term,
                            text: params.term,
                            newOption: true
                        };
                    };
                    options.templateResult = function (data) {
                        var $result = $('<span></span>');
                        $result.text(data.text);
                        if (data.newOption) {
                            $result.append(' <em>(new)</em>');
                        }
                        return $result;
                    };
                }
                $(selector).select2(options);
            }
    </script>
</body>
</html>
