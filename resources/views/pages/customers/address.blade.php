<script>
    function get_region() {
        $.ajax({
            url: 'api/regions',
            type: 'GET',
            success: function(response) {
                const regionSelect = document.getElementById('inp_region');
                regionSelect.innerHTML =
                    '<option value="">- SELECT REGION -</option>';

                response.forEach(function(region) {
                    const option = document.createElement('option');
                    option.value = region.regCode;
                    option.textContent = region.regDesc;
                    regionSelect.appendChild(option);
                });
            },
            error: function(err) {
                console.error("An error occurred: ", err);
            }
        });
    }

    function get_province(code) {
        $.ajax({
            url: 'api/province/' + code,
            type: 'GET',
            success: function(response) {
                const provinceSelect = document.getElementById('inp_province');
                provinceSelect.innerHTML =
                    '<option value="">- SELECT PROVINCE -</option>'; // Add default placeholder

                response.forEach(function(province) {
                    const option = document.createElement('option');
                    option.value = province.provCode;
                    option.textContent = province.provDesc;
                    provinceSelect.appendChild(option);
                });
            },
            error: function(err) {
                console.error("An error occurred: ", err);
            }
        });
    }

    function get_citymun(code) {
        $.ajax({
            url: 'api/citymun/' + code,
            type: 'GET',
            success: function(response) {
                const citymunSelect = document.getElementById('inp_citymun');
                citymunSelect.innerHTML =
                '<option value="">- SELECT CITY/MUNICIPALITY -</option>'; // Add default placeholder

                response.forEach(function(citymun) {
                    const option = document.createElement('option');
                    option.value = citymun.citymunCode;
                    option.textContent = citymun.citymunDesc;
                    citymunSelect.appendChild(option);
                });
            },
            error: function(err) {
                console.error("An error occurred: ", err);
            }
        });
    }

    function get_brgy(code) {
        $.ajax({
            url: 'api/brgy/' + code,
            type: 'GET',
            success: function(response) {
                const brgySelect = document.getElementById('inp_brgy');
                brgySelect.innerHTML =
                '<option value="">- SELECT BARANGAY -</option>'; // Add default placeholder

                response.forEach(function(brgy) {
                    const option = document.createElement('option');
                    option.value = brgy.brgyCode;
                    option.textContent = brgy.brgyDesc.toUpperCase();
                    brgySelect.appendChild(option);
                });
            },
            error: function(err) {
                console.error("An error occurred: ", err);
            }
        });
    }

    function get_postal_code(code) {
        $.ajax({
            url: 'api/postal/' + code,
            type: 'GET',
            success: function(response) {
                const brgyInput = document.getElementById('inp_postal');
                brgyInput.value = response.postal_code || '';
            },
            error: function(err) {
                console.error("An error occurred: ", err);
            }
        });
    }

    get_region();
</script>
