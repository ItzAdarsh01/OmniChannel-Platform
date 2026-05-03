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
        <h1 class="h3 mb-4 text-gray-800">Change Categories</h1>
         <!-- {{ session('success') ? 'SUCCESS: ' . session('success') : 'NO SUCCESS MESSAGE' }} -->
        <!-- {{-- Error message --}}
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif -->
                    <!-- @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif -->

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form method="GET" action="{{ url('/dashboard/changecategory') }}">
                        <div class="form-group">
                            <label for="complain_no">Complaint Number</label>
                            <div class="d-flex">
                                <input type="text" class="form-control" id="complain_no" name="complain_no" placeholder="Enter complaint number" value="{{ request('complain_no') }}">
                                <button type="submit" class="btn btn-primary ml-4">Search</button> 
                                <button type="button" class="btn btn-secondary ml-2" onclick="window.location.href='{{ url('/dashboard/changecategory') }}'">Reset</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        @if(isset($complaintData))
   <div class="row mt-4 justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header">Update Complaint Category</div>
            <div class="card-body">
                <form method="POST" action="{{ url('/dashboard/changecategory') }}">
                    @csrf
                    <input type="hidden" name="complaint_id" value="{{ $complaintData->id }}">

                    <div class="form-group">
                        <label for="typeofcomplaint_id">Type of Complaint</label>
                        <select name="typeofcomplaint_id" id="typeofcomplaint_id" class="form-control" required>
                            <option value="">Select Type</option>
                            @foreach($typelist as $type)
                                <option value="{{ $type->id }}" {{ $type->id == $complaintData->complain_type_id ? 'selected' : '' }}>
                                    {{ $type->name_en }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <select name="category" id="category" class="form-control" required>
                            <!-- <option value="">Select Category</option>
                            @if($complaintData->category)
                                <option value="{{ $complaintData->category }}" selected>{{ $complaintData->category }}</option>
                            @endif -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="subcategory">Sub Category</label>
                        <select name="subcategory" id="subcategory" class="form-control" required>
                            <!-- <option value="">Select Sub Category</option>
                            @if($complaintData->subcategory)
                                <option value="{{ $complaintData->subcategory }}" selected>{{ $complaintData->subcategory }}</option>
                            @endif -->
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
        @elseif(request('complain_no'))
            <div class="text-center text-danger mt-3">
                Complaint not found.
            </div>
        @endif
        </div>
            <!-- /.container-fluid -->
        </div>
        <!-- End of Main Content -->
        <!-- Footer -->
        @include('layouts.footer')
        <!-- End of Footer -->
    </div>
    <!-- End of Content Wrapper -->
    @endsection
     @section('scripts')
    <script>
            $(document).ready(function() {
                    @if(isset($complaintData))
                            const complaintData = @json($complaintData);
                            const preselectedCategory = complaintData?.category || '';
                            const preselectedSubcategory = complaintData?.subcategory || '';
                    @else
                        const complaintData = null;
                        const preselectedCategory = '';
                        const preselectedSubcategory = '';
                    @endif

                let categoriesData = [];

                // Function to populate subcategories
                function populateSubcategories(categoryName) {
                    $('#subcategory').empty().append('<option value="">Select Sub Category</option>');

                    if (categoryName && categoriesData.length > 0) {
                        const selectedCategory = categoriesData.find(cat => cat.name === categoryName);
                        if (selectedCategory && selectedCategory.subcategories) {
                            $.each(selectedCategory.subcategories, function(index, subcategory) {
                                const isSelected = subcategory.name === preselectedSubcategory ? 'selected' : '';
                                $('#subcategory').append(
                                    '<option value="' + subcategory.name + '" ' + isSelected + '>' + subcategory.name + '</option>'
                                );
                            });
                        }
                    }
                }

                // On Type of Complaint change, fetch categories
                $('#typeofcomplaint_id').on('change', function() {
                    const typeId = $(this).val();
                    if (typeId) {
                        $.ajax({
                            url: '{{ url("api/getcomplaint_category") }}?toc=' + typeId + '&platform=crm',
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                categoriesData = data;
                                $('#category').empty().append('<option value="">Select Category</option>');
                                $('#subcategory').empty().append('<option value="">Select Sub Category</option>');

                                $.each(data, function(index, category) {
                                    const isSelected = category.name === preselectedCategory ? 'selected' : '';
                                    $('#category').append(
                                        '<option value="' + category.name + '" ' + isSelected + '>' + category.name + '</option>'
                                    );
                                });

                                // Populate subcategories only if category matched
                                populateSubcategories(preselectedCategory);
                            },
                            error: function(xhr, status, error) {
                                console.error('Error fetching categories:', error);
                                $('#category').empty().append('<option value="">Select Category</option>');
                                $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
                            }
                        });
                    } else {
                        $('#category').empty().append('<option value="">Select Category</option>');
                        $('#subcategory').empty().append('<option value="">Select Sub Category</option>');
                        categoriesData = [];
                    }
                });

                // On Category change, update subcategories
                $('#category').on('change', function() {
                    const selectedCategory = $(this).val();
                    // Reset subcategory on manual category change
                    complaintData.subcategory = '';
                    populateSubcategories(selectedCategory);
                });

                // Trigger the type dropdown change if it has a value (initial page load)
                if ($('#typeofcomplaint_id').val()) {
                    $('#typeofcomplaint_id').trigger('change');
                }
            });
    </script>

@endsection