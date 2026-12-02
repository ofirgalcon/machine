<div class="col-lg-4">
    <div class="row machine-info_1">
        <div class="col-xs-6" style="padding-bottom: 8px;">
            <img id="apple_hardware_icon" class="img-responsive" style="filter: drop-shadow(2px 4px 5px rgba(0, 0, 0, 0.3));">
        </div>
        <div class="col-xs-6" style="font-size: 1.4em; overflow: hidden">
            <span class="label label-info">macOS <span class="machine-os_version"></span></span><br>
            <span class="label label-info"><span class="machine-physical_memory"></span> GB</span><br>
            <span class="label label-info"><span class="machine-serial_number"></span></span><br>
            <span class="label label-info"><span class="reportdata-remote_ip"></span></span><br>
        </div>
    </div>
    <span class="machine-machine_desc">
      <div class="machine-desc-text" style="position: relative; display: inline-block;">
        <span class="model-text"></span>
        <span id="device-color-circle" style="position: absolute; top: 50%; right: 4px; transform: translateY(-50%);"></span>
      </div>
    </span>
    <a class="machine-refresh-desc" href="" style="margin-left: 4px;"><i class="fa fa-refresh"></i></a>
</div>

<script>
    // Track if we've already loaded an image
    var imageLoaded = false;

    // Function to load fallback image - only called when needed
    function loadFallbackImage() {
        if (imageLoaded) return; // Don't override if we already have an image

        $.getJSON(appUrl + '/module/machine/get_model_icon/' + serialNumber, function(data) {
            if (data && data.url) {
                $('#apple_hardware_icon').attr('src', data.url);
                imageLoaded = true;
            }
        });
    }

    // Initialize image loading when document is ready.
    // Self-contained: use machine.img_url from this module's report (no optional-module calls).
    // Colored Find My art remains owned by the iBridge tab when that module is present.
    $(document).ready(function() {
        $.getJSON(appUrl + '/module/machine/report/' + serialNumber, function(machineData) {
            if (machineData && machineData.machine_desc) {
                var desc = String(machineData.machine_desc).split(' (')[0];
                $('.machine-machine_desc .model-text').text(desc);
            }

            if (machineData && machineData.img_url) {
                $('#apple_hardware_icon').attr('src', machineData.img_url);
                imageLoaded = true;
            } else {
                loadFallbackImage();
            }
        }).fail(function() {
            loadFallbackImage();
        });
    });

    // ------------------------------------ Refresh machine description
    $('.machine-refresh-desc')
        .attr('href', appUrl + '/module/machine/model_lookup/' + serialNumber)
        .click(function(e) {
            e.preventDefault();

            // Add spinning animation to the refresh icon
            const $refreshIcon = $(this).find('i.fa-refresh');
            $refreshIcon.addClass('fa-spin');

            // show that we're doing a lookup
            $('.model-text').text(i18n.t('loading'));

            // Add a short delay for visual feedback
            setTimeout(function() {
                $.getJSON(appUrl + '/module/machine/model_lookup/' + serialNumber, function(data) {
                    if (data['error'] == '') {
                        $('.model-text').text(data['model']);
                    } else {
                        $('.model-text').text(data['error']);
                    }

                    // Remove spinning animation when done
                    $refreshIcon.removeClass('fa-spin');
                }).fail(function() {
                    // Handle failure
                    $('.model-text').text(i18n.t('error'));

                    // Remove spinning animation on error too
                    $refreshIcon.removeClass('fa-spin');
                });
            }, 300); // 300ms delay for visual feedback
        });
</script>
