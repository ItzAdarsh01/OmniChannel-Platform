$(document).ready(function () {
    console.log("SLA Report JS Loaded");
    flatpickr("#from_date", {
        dateFormat: "d/m/Y",
        defaultDate: $("#from_date").val() // blade se value already input me hogi
    });

    flatpickr("#to_date", {
        dateFormat: "d/m/Y",
        defaultDate: $("#to_date").val()
    });

    let hoCode = $('#honame').val(); // This will be 1   

    // Load Circle Names 
    $('#coname').empty().append('<option value="">Select Circle</option>');
    $.get("/api/get-co-names/", function(data) {
        $.each(data, function(co_code, co_name) {
            $('#coname').append(`<option value="${co_code}">${co_name}</option>`);
        });
    });

    // Load DO Names on CO selection
        $('#coname').change(function(){
            $('#doname').empty().append('<option value="">Select DO Name</option>');
            $.get("/api/get-do-names/" + $(this).val(), function(data){
                $.each(data, function(do_code, do_name) {
            // Append an option with do_code as value and do_name as the displayed text
            $('#doname').append(`<option value="${do_code}">${do_name}</option>`);
        });
            });
        });

        // Load SDO Names on DO selection
        $('#doname').change(function(){
            $('#sdoname').empty().append('<option value="">Select SDO Name</option>');
            let co_code = $('#coname').val(); // Get selected CO
            let do_code = $(this).val();      // Get selected DO

            if (co_code && do_code) {
                $.get(`/api/get-sdo-names/${co_code}/${do_code}`, function(data) {
                    $.each(data, function(sdo_code, sdo_name) {
                        $('#sdoname').append(`<option value="${sdo_code}">${sdo_name}</option>`);
                    });
                });
            }
        });

        //Load Type of Complaint
        let categoriesData = [];
        window.onload = function() {
            //fetchCategories();
            fetchTypeofComplaint();
        };

        //Fetch Type of Complaint
        function fetchTypeofComplaint() {
            fetch('/api/gettypeof_complaint?platform=crm')  // Replace with the URL for your Category API
                .then(response => response.json())
                .then(data => {
                    categoriesData = data;  // Store categories data globally
                    const typeofcomplaintSelect = document.getElementById("type_of_complaint");
                    // Clear any existing options
                    typeofcomplaintSelect.innerHTML = '<option value="" disabled selected>Select Type of Complaint</option>';
                    data.forEach(dataa => {
                        
                        const option = document.createElement("option");
                        option.value = dataa.id;  // Use "name" as the value
                        option.textContent = dataa.name;  // Display the "name" in the dropdown
                        typeofcomplaintSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error fetching Type of Complaint:', error);
                });
        }

        // Fetch Categories when Type of Complaint changes
        window.fetchCategories = function() {
            const typeofcomplaintName = document.getElementById("type_of_complaint").value;
            fetch('/api/getcomplaint_category?platform=crm&toc='+typeofcomplaintName)  
                .then(response => response.json())
                .then(data => {
                    categoriesData = data;  // Store categories data globally

                    const categorySelect = document.getElementById("complaint_category");

                    // Clear any existing options
                    categorySelect.innerHTML = '<option value="" disabled selected>Select Category</option>';

                    // Populate category dropdown using category "name" as value
                    data.forEach(category => {
                        
                        const option = document.createElement("option");
                        option.value = category.name;  // Use "name" as the value
                        option.textContent = category.name;  // Display the "name" in the dropdown
                        categorySelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error fetching categories:', error);
                });
        }

        // Function to fetch subcategories based on the selected category
        window.fetchSubcategories = function() {
            const categoryName = document.getElementById("complaint_category").value;
            const subcategorySelect = document.getElementById("complaint_subcategory");

            // Clear existing subcategories
            subcategorySelect.innerHTML = '<option value="" disabled selected>Select Subcategory</option>';

            if (categoryName) {
                // Find the selected category from the categoriesData by name
                const selectedCategory = categoriesData.find(category => category.name === categoryName);
                
                if (selectedCategory) {
                    const subcategories = selectedCategory.subcategories;

                    // Populate subcategory dropdown with subcategories of the selected category
                    subcategories.forEach(subcategory => {
                        const option = document.createElement("option");
                        option.value = subcategory.name;  // Use "name" as the value
                        option.textContent = subcategory.name;  // Display the "name" in the dropdown
                        subcategorySelect.appendChild(option);
                    });
                }
            }

        }

        window.resetFilters = function() {
            window.location.href = slaReportIndexUrl; 
        }
        let areaChart;
        loadCharts();
        loadCards();
        // loadTwoHoursComplaintResolved();
        // loadOutsideTwoHoursComplaintResolved();

        // Form submit
        $('#formSubmit').on('submit', function(e){
            e.preventDefault();
            loadCharts();
            loadCards();
        });


        function loadCharts() {
            const params = $('#formSubmit').serialize();
            $('#loader').show(); // loader show

            fetch('/sla-report-data?' + params)
                .then(res => res.json())
                .then(data => {
                    renderAreaChart(data.area); // ab array format aa raha hai
                    renderStatusChart(data.status);
                })
                .catch(err => console.error(err))
                .finally(() => $('#loader').hide()); // loader hide
        }

        function renderAreaChart(areaData) {
            if (!areaData || !Array.isArray(areaData.labels) || !Array.isArray(areaData.counts)) {
                console.error("Invalid areaData format", areaData);
                return;
            }

            const ctx = document.getElementById('areaChart').getContext('2d');
            if (areaChart && typeof areaChart.destroy === 'function') {
                areaChart.destroy();
            }

            areaChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: areaData.labels,
                    datasets: [{
                        label: 'Complaints',
                        data: areaData.counts,
                        backgroundColor: areaData.labels.length === 1
                            ? ['#42a5f5'] // single bar color
                            : ['#36a2eb', '#ffcd56'] // two bars colors
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: { display: true, text: 'Area Type vs Total Complaints' }
                    }
                }
            });
        }

        let statusChart = null;
        function renderStatusChart(statusData) {
            const ctx = document.getElementById('statusChart').getContext('2d');
            if (statusChart) statusChart.destroy();

            statusChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: statusData.labels,
                    datasets: [{
                        label: 'Complaints',
                        data: statusData.counts,
                        backgroundColor: ['#4caf50', '#f44336'] // Closed = green, Pending = red
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: { display: true, text: 'Complaints vs Closed Status' }
                    }
                }
            });
        }

        function loadCards() {
            const params = $('#formSubmit').serialize();
            $('#twoHoursClosed').text('...'); // loader text
            $('#twoHoursNotClosed').text('...'); // loader text
            fetch('/sla-report-data?' + params)
                .then(res => res.json())
                .then(data => {
                    // console.log(data); 
                    $('#twoHoursClosed').text(data.twoHoursComplaintClosed);
                    $('#twoHoursNotClosed').text(data.outsideTwoHoursComplaintClosed);
                    $('#averageDelayTime').text(data.averageDelayTime);
                })
                .catch(err => console.error(err));
        }





});