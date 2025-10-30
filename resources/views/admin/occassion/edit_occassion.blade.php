@extends('admin.layouts.app')

@section('content')
    <div class="gc_row">
        <div class="card mt-md-3 mb-3">
            <div class="card-body d-flex align-items-center p-lg-3 p-2 staff_header">
                <div class="pe-4 fs-5">Edit Occassion</div>
                <div class="ms-auto">
                    <a href="{{ route('admin.occassion') }}" class="btn gc_btn">Go Back</a>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.update.occassion') }}" method="post" enctype="multipart/form-data"
                    class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="Name" class="form-label">Occasssion Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="Name"
                            value="{{ $occassion->name }}" placeholder="" />
                        @if ($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Slug" class="form-label">Slug</label>
                        <input type="text" class="form-control" name="slug" id="Slug"
                            value="{{ $occassion->slug }}" placeholder="" />
                        @if ($errors->has('slug'))
                            <span class="text-danger">{{ $errors->first('slug') }}</span>
                        @endif
                    </div>


                    <!-- <div class="col-md-6">
                            <label for="MetaTitle" class="form-label">Meta_Text</label>
                            <input type="text" class="form-control" name="meta_title" id="MetaTitle"
                                value="{{ $occassion->meta_title }}" placeholder="" />
                            @if ($errors->has('meta_title'))
    <span class="text-danger">{{ $errors->first('meta_title') }}</span>
    @endif
                        </div>
                        <div class="col-md-6">
                            <label for="MetaDescription" class="form-label">Meta_Description</label>
                            <input type="text" class="form-control" name="meta_description" id="MetaDescription"
                                value="{{ $occassion->meta_description }}" placeholder="" />
                            @if ($errors->has('meta_description'))
    <span class="text-danger">{{ $errors->first('meta_description') }}</span>
    @endif
                        </div>
                        <div class="col-md-6">
                            <label for="Keyword" class="form-label">Keywords</label>
                            <input type="text" class="form-control" name="keyword" id="Keyword"
                                value="{{ $occassion->keyword }}" placeholder="" />
                            @if ($errors->has('keyword'))
    <span class="text-danger">{{ $errors->first('keyword') }}</span>
    @endif
                        </div> -->


                    <div class="col-md-6">
                        <label for="Status" class="">Status <span class="text-danger">*</span></label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckChecked"
                                @if ($occassion->status == 1) checked @endif />
                            <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                        </div>
                    </div>
                    <div class="col-12">
                        <input type="hidden" name="id" value="{{ $occassion->id }}">
                        <button type="submit" class="btn gc_btn mt-3">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#Name').on('input', function() {
                let name = $(this).val();
                let slug = name
                    .trim()
                    .toLowerCase()
                    .replace(/\s{2,}/g, ' ') // Convert 2+ spaces to 1 space
                    .replace(/\s+/g, '-') // Convert spaces to dash
                    .replace(/[^a-z0-9\-]/g, '') // Remove non-alphanumeric except dashes
                    .replace(/\-+/g, '-') // Replace multiple dashes with single
                    .replace(/^\-+|\-+$/g, ''); // Trim starting and ending dashes

                $('#Slug').val(slug);
            });
        });
    </script>
    <!-- <script>
        $(document).ready(function() {
            // Image Preview Functionality
            for (let i = 1; i <= 5; i++) {
                $('#Image' + i).change(function() {
                    let reader = new FileReader();
                    reader.onload = (e) => {
                        $('#product_image' + i).attr('src', e.target.result);
                    }
                    reader.readAsDataURL(this.files[0]);
                });
            }

            // Image Type Toggle Functionality
            $(document).on('change', '#ImageType', function() {
                var type = $(this).val();
                if (type == 2) {
                    $('.imagelink').removeClass('d-none');
                    $('.upload').addClass('d-none');
                } else {
                    $('.upload').removeClass('d-none');
                    $('.imagelink').addClass('d-none');
                }
            });

            // Category and Subcategory Functionality
            $(document).on('change', '#Category', function() {
                var category_id = $(this).val();
                if (category_id) {
                    $.ajax({
                        url: '/get-subcategories/' + category_id,
                        method: 'GET',
                        success: function(response) {
                            var subcategoryDropdown = $('#Subcategory');
                            subcategoryDropdown.empty();
                            subcategoryDropdown.append(
                                '<option value="0">Select Subcategory</option>');
                            $.each(response.subcategories, function(index, subcategory) {
                                subcategoryDropdown.append('<option value="' +
                                    subcategory.id + '">' + subcategory.name +
                                    '</option>');
                            });
                        }
                    });
                }
            });
        });
    </script> -->
@endsection
