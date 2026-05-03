@extends('main')

@section('dynamic_page')
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <!-- Main Content -->
    <div id="content">
        <!-- Topbar -->
        @include('layouts.topbar')
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            {{-- <h1 class="h3 mb-4 text-gray-800">{{__('messages.GPS Tracking')}}</h1> --}}

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Vehicle Location Tracker')}}</h6>
                        </div>
                        <div class="card-body">
                            <!-- Filter Section -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card border-left-primary">
                                        <div class="card-body py-3">
                                            <h6 class="font-weight-bold text-primary mb-3">
                                                <i class="fas fa-filter"></i> Quick Filter
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="circleSelect">{{__('messages.Circle')}}:</label>
                                                        <select class="form-control" id="circleSelect">
                                                            <option value="">Select Circle</option>
                                                            <!-- Options will be populated via AJAX -->
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="divisionSelect">{{__('messages.Division')}}:</label>
                                                        <select class="form-control" id="divisionSelect" disabled>
                                                            <option value="">Select Division</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="subdivisionSelect">{{__('messages.Sub-Division')}}:</label>
                                                        <select class="form-control" id="subdivisionSelect" disabled>
                                                            <option value="">Select Subdivision</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>&nbsp;</label>
                                                        <button type="button" 
                                                                class="btn btn-success btn-block" 
                                                                id="applyFilterBtn" 
                                                                disabled>
                                                            <i class="fas fa-check"></i> Apply Filter
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Search Form -->
                            <div class="row mb-4">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="vehicleRegNo">{{__('messages.Vehicle Registration Number')}}:</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="vehicleRegNo" 
                                               placeholder="{{ __('messages.EnterVehicleNumberPlaceholder') }}"
                                               style="text-transform: uppercase;">
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> 
                                            You can either select filters above or directly enter vehicle number here
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div class="d-flex gap-2">
                                            <button type="button" 
                                                    class="btn btn-primary w-50 ml-2 mr-2" 
                                                    id="searchBtn">
                                                <i class="fas fa-search"></i> Search Vehicle
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-secondary w-50" 
                                                    id="clearBtn">
                                                <i class="fas fa-times"></i> Clear All
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Loading Spinner -->
                            <div id="loadingSpinner" class="text-center" style="display: none;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <p class="mt-2">Searching for vehicle...</p>
                            </div>

                            <!-- Filter Loading Spinner -->
                            <div id="filterLoadingSpinner" class="text-center" style="display: none;">
                                <div class="spinner-border spinner-border-sm text-success" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <span class="ml-2">Applying filter...</span>
                            </div>

                            <!-- Error Message -->
                            <div id="errorMessage" class="alert alert-danger" style="display: none;">
                                <i class="fas fa-exclamation-triangle"></i> <span id="errorText"></span>
                            </div>

                            <!-- Vehicle Info -->
                            <div id="vehicleInfo" class="alert alert-info" style="display: none;">
                                <h5><i class="fas fa-car"></i> Vehicle Information</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Vehicle Name:</strong> <span id="vehicleName"></span></p>
                                        <p><strong>Registration No:</strong> <span id="regNo"></span></p>
                                        <p><strong>Status:</strong> <span id="vehicleState"></span></p>
                                        <p><strong>Speed:</strong> <span id="speed"></span> km/h</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Last Update:</strong> <span id="lastUpdate"></span></p>
                                        <p><strong>Battery Voltage:</strong> <span id="batteryVoltage"></span>V</p>
                                        <p><strong>GPS Status:</strong> <span id="gpsStatus"></span></p>
                                        <p><strong>Ignition:</strong> <span id="ignitionStatus"></span></p>
                                    </div>
                                </div>
                            </div>


                            <!-- Google Map Iframe -->
                            <div id="mapContainer" style="display: none;">
                                <h5 class="mb-3"><i class="fas fa-map-marker-alt"></i> Live Location</h5>
                                <div class="map-wrapper">
                                    <iframe id="googleMapIframe" 
                                            width="100%" 
                                            height="500" 
                                            style="border: 1px solid #ddd; border-radius: 5px;"
                                            allowfullscreen="" 
                                            loading="lazy" 
                                            referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Coordinates: <span id="coordinates"></span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->
</div>
<!-- End of Content Wrapper -->

<script>
$(document).ready(function() {
    // Load circles on page load
    loadCircles();

    // Search button click event
    $('#searchBtn').click(function() {
        searchVehicle();
    });

    // Enter key press on input
    $('#vehicleRegNo').keypress(function(e) {
        if (e.which == 13) {
            searchVehicle();
        }
    });

    // Auto uppercase input
    $('#vehicleRegNo').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Circle change event
    $('#circleSelect').change(function() {
        const circleCode = $(this).val();
        if (circleCode) {
            loadDivisions(circleCode);
            $('#divisionSelect').prop('disabled', false);
        } else {
            resetDivisionAndSubdivision();
        }
        checkFilterComplete();
    });

    // Division change event
    $('#divisionSelect').change(function() {
        const circleCode = $('#circleSelect').val();
        const divisionCode = $(this).val();
        if (divisionCode) {
            loadSubdivisions(circleCode, divisionCode);
            $('#subdivisionSelect').prop('disabled', false);
        } else {
            resetSubdivision();
        }
        checkFilterComplete();
    });

    // Subdivision change event
    $('#subdivisionSelect').change(function() {
        checkFilterComplete();
    });

    // Apply filter button click
    $('#applyFilterBtn').click(function() {
        applyFilter();
    });

    // Clear button click
    $('#clearBtn').click(function() {
        clearAll();
    });
});

// Load circles from server
function loadCircles() {
    $.ajax({
        url: '/api/get-co-names',
        method: 'GET',
        success: function(response) {
            const circles = Object.entries(response); // Convert object to array of [key, value] pairs

            $('#circleSelect').empty().append('<option value="">Select Circle</option>');
            
            circles.forEach(function([id, name]) {
                $('#circleSelect').append(`<option value="${id}">${name}</option>`);
            });
        },
        error: function() {
            showError('Failed to load circles');
        }
    });
}


// Load divisions based on circle
function loadDivisions(circleCode) {
    $.ajax({
        url: `/api/get-do-names/${circleCode}`, //  fixed string template
        method: 'GET',
        success: function(response) {
            $('#divisionSelect').empty().append('<option value="">Select Division</option>');

            const divisions = Object.entries(response); //  handle object response
            divisions.forEach(function([code, name]) {
                $('#divisionSelect').append(`<option value="${code}">${name}</option>`);
            });
        },
        error: function() {
            showError('Failed to load divisions');
        }
    });
}


// Load subdivisions based on circle and division
function loadSubdivisions(circleCode, divisionCode) {
    $.ajax({
        url: `/api/get-sdo-names/${circleCode}/${divisionCode}`, //  fixed string template
        method: 'GET',
        success: function(response) {
            $('#subdivisionSelect').empty().append('<option value="">Select Subdivision</option>');

            const subdivisions = Object.entries(response); //  handle object response
            subdivisions.forEach(function([code, name]) {
                $('#subdivisionSelect').append(`<option value="${code}">${name}</option>`);
            });
        },
        error: function() {
            showError('Failed to load subdivisions');
        }
    });
}


// Check if all filters are selected to enable apply button
function checkFilterComplete() {
    const circle = $('#circleSelect').val();
    const division = $('#divisionSelect').val();
    const subdivision = $('#subdivisionSelect').val();
    
    if (circle && division && subdivision) {
        $('#applyFilterBtn').prop('disabled', false);
    } else {
        $('#applyFilterBtn').prop('disabled', true);
    }
}

// Apply filter to get vehicle number
function applyFilter() {
    const circleCode = $('#circleSelect').val();
    const divisionCode = $('#divisionSelect').val();
    const subdivisionCode = $('#subdivisionSelect').val();
    
    if (!circleCode || !divisionCode || !subdivisionCode) {
        showError('Please select all filters (Circle, Division, Subdivision)');
        return;
    }

    // Show filter loading
    $('#filterLoadingSpinner').show();
    $('#applyFilterBtn').prop('disabled', true);
    // Make AJAX request to get vehicle number from users table
    $.ajax({
        url: '{{ route("gps.get-vehicle-by-user") }}', 
        method: 'GET',
        data: { 
                circle_code: circleCode,
                division_code: divisionCode,
                subdivision_code: subdivisionCode
         },
        success: function(response) {
            $('#filterLoadingSpinner').hide();
            $('#applyFilterBtn').prop('disabled', false);

            if (response.success) {
                // Fill the search box with vehicle number
                $('#vehicleRegNo').val(response.data.vehicle_no);
                
                // Automatically search for the vehicle
                searchVehicle();
                
                // Show success message
                showSuccess('Vehicle number loaded successfully!');
            } else {
                showError(response.message || 'No vehicle found for selected area');
            }
        },
        error: function(xhr, status, error) {
            $('#filterLoadingSpinner').hide();
            $('#applyFilterBtn').prop('disabled', false);
            showError('Failed to load vehicle number: ' + error);
        }
    });
}

// Reset division and subdivision
function resetDivisionAndSubdivision() {
    $('#divisionSelect').empty().append('<option value="">Select Division</option>').prop('disabled', true);
    resetSubdivision();
}

// Reset subdivision
function resetSubdivision() {
    $('#subdivisionSelect').empty().append('<option value="">Select Subdivision</option>').prop('disabled', true);
}

// Clear all filters and search
function clearAll() {
    $('#circleSelect').val('');
    resetDivisionAndSubdivision();
    $('#vehicleRegNo').val('');
    $('#vehicleInfo').hide();
    $('#errorMessage').hide();
    $('#mapContainer').hide();
    $('#applyFilterBtn').prop('disabled', true);
}

// Search vehicle function (existing)
function searchVehicle() {
    const vehicleRegNo = $('#vehicleRegNo').val().trim();
    
    if (!vehicleRegNo) {
        showError('Please enter a vehicle number or use filters to select one');
        return;
    }

    // const vehicleFormat = /^[A-Z]{2}\d{1,2}[A-Z]{0,3}\d{3,4}$/i; // Two uppercase letters (state),1–2 digit RTO code (can include leading 0),Optional 1–3 uppercase letters (series),3–4 digit number
    const vehicleFormat = /^[A-Za-z]{2}/;
    if (!vehicleFormat.test(vehicleRegNo)) {
        showError('Please enter a valid vehicle number. For Eg: GJ10AB1234');
        return;
    }
    // Show loading
    $('#loadingSpinner').show();
    $('#vehicleInfo').hide();
    $('#errorMessage').hide();
    $('#mapContainer').hide();
    $('#searchBtn').prop('disabled', true);

    // Make AJAX request
    $.ajax({
        url: '{{ route("gps.search") }}',
        method: 'GET',
        data: {
            vehicle_reg_no: vehicleRegNo
        },
        success: function(response) {
            $('#loadingSpinner').hide();
            $('#searchBtn').prop('disabled', false);
            if (response.success) {
                if(response.data.gps_status == false)
                {
                    gpsStatus('Unable to fetch live location as GPS is inactive for this vehicle');
                }
                displayVehicleInfo(response.data);
                updateMapIframe(response.data.latitude, response.data.longitude, response.data);
            } else {
                showError(response.message);
            }
        },
        error: function(xhr, status, error) {
            $('#loadingSpinner').hide();
            $('#searchBtn').prop('disabled', false);
            showError('Network error: ' + error);
        }
    });
}

// Display vehicle info (existing)
function displayVehicleInfo(data) {
    $('#vehicleName').text(data.vehicle_name);
    $('#regNo').text(data.reg_no);
    $('#vehicleState').text(data.vehicle_state);
    $('#speed').text(data.speed);
    $('#lastUpdate').text(data.last_update);
    $('#batteryVoltage').text(data.battery_voltage);
    $('#gpsStatus').text(data.gps_status ? 'Active' : 'Inactive');
    $('#ignitionStatus').text(data.ignition_on ? 'On' : 'Off');
    
    $('#vehicleInfo').show();
}

// Update map iframe (existing)
function updateMapIframe(latitude, longitude, vehicleData) {
    const mapUrl = `https://maps.google.com/maps?q=${latitude},${longitude}&hl=en&z=15&output=embed`;
    $('#googleMapIframe').attr('src', mapUrl);
    $('#coordinates').text(`Lat: ${latitude}, Lng: ${longitude}`);
    $('#mapContainer').show();
}

// Show error message
function showError(message) {
    $('#errorText').text(message);
    $('#errorMessage').show();
    $('#vehicleInfo').hide();
    $('#mapContainer').hide();
    
    // Hide success message if visible
    $('#successMessage').hide();
}

function gpsStatus(message)
{
    $('#errorText').text(message);
    $('#errorMessage').show();
    $('#vehicleInfo').show();
    $('#mapContainer').show();
    
    // Hide success message if visible
    $('#successMessage').hide();

}

// Show success message
function showSuccess(message) {
    // Create success message element if it doesn't exist
    if ($('#successMessage').length === 0) {
        $('#errorMessage').after(`
            <div id="successMessage" class="alert alert-success" style="display: none;">
                <i class="fas fa-check-circle"></i> <span id="successText"></span>
            </div>
        `);
    }
    
    $('#successText').text(message);
    $('#successMessage').show();
    $('#errorMessage').hide();
    
    // Auto hide after 3 seconds
    setTimeout(function() {
        $('#successMessage').fadeOut();
    }, 3000);
}
</script>

<style>
.card {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
}

.alert {
    border-radius: 0.35rem;
}

#vehicleRegNo {
    font-weight: bold;
}

.spinner-border {
    width: 3rem;
    height: 3rem;
}

.map-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.map-wrapper iframe {
    border-radius: 5px;
}

.btn:disabled {
    opacity: 0.6;
}

.form-group label {
    font-weight: 600;
    color: #5a5c69;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.card-body.py-3 {
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
}

#filterLoadingSpinner {
    padding: 10px;
    background-color: #f8f9fc;
    border-radius: 5px;
    border: 1px solid #e3e6f0;
    margin-bottom: 15px;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}
</style>
@endsection