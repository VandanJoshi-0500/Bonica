@extends('admin.layouts.app')

@section('content')
    <div class="gc_row">
        <div class="card mt-md-3 mb-3">
            <div class="card-body d-flex align-items-center p-lg-3 p-2 staff_header">
                <div class="pe-4 fs-5">Add Product</div>
                <div class="ms-auto">
                    <a href="{{ route('admin.products') }}" class="btn gc_btn">Go Back</a>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.add.product.data') }}" method="post" enctype="multipart/form-data"
                    class="row g-3">
                    @csrf
                    <div class="col-md-6 ">
                        <label for="Name" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="Name" value="{{ old('name') }}"
                            placeholder="" autofocus />
                        @if ($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6 ">
                        <label for="Sku" class="form-label">Product SKU <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="sku" id="Sku" value="{{ old('sku') }}"
                            placeholder="" />
                        @if ($errors->has('sku'))
                            <span class="text-danger">{{ $errors->first('sku') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="Slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="slug" id="Slug" value="{{ old('slug') }}"
                            placeholder="">
                        @if ($errors->has('slug'))
                            <span class="text-danger">{{ $errors->first('slug') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="orderNo" class="form-label">Order No </label>
                        <input type="text" class="form-control" name="order_no" id="orderNo"
                            value="{{ old('order_no') }}" placeholder="" />

                        @if ($errors->has('order_no'))
                            <span class="text-danger">{{ $errors->first('order_no') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label">Price <span class="text-danger">*</span> </label>
                        <input type="text" class="form-control" name="price" id="price"
                            value="{{ old('price') }}" placeholder="" />

                        @if ($errors->has('price'))
                            <span class="text-danger">{{ $errors->first('price') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="specialprice" class="form-label">Special Price</label>
                        <input type="text" class="form-control" name="special_price" id="specialprice"
                            value="{{ old('special_price') }}" placeholder="" />

                        @if ($errors->has('special_price'))
                            <span class="text-danger">{{ $errors->first('special_price') }}</span>
                        @endif
                    </div>



                    {{-- <div class="col-md-6 ">
                        <label for="Category" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-control" name="category" id="Category">
                            <option value="0">Select Category</option>
                            @if (count($parent_categories) > 0)
                                @foreach ($parent_categories as $item)
                                    <?php
                                    $childs = DB::table('categories')->where('parent', $item->id)->get();
                                    ?>
                                    @if (count($childs) > 0)
                                        <optgroup label="{{ $item->name }}">
                                            @foreach ($childs as $child)
                                                <option value="{{ $child->id }}">{{ $child->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @else
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('category'))
                            <span class="text-danger">{{ $errors->first('category') }}</span>
                        @endif
                    </div> --}}

                    <div class="form-group col-md-6">
                        <label for="category">Parent Category</label>
                        <select name="category" id="category" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($parent_categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-6">
                        <label for="subcategory">Subcategory</label>
                        <select name="subcategory" id="subcategory" class="form-control">
                            <option value="">Select Subcategory</option>
                            @foreach($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" data-parent="{{ $subcategory->parent }}">{{ $subcategory->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 ">
                        <label for="Collection" class="form-label">Collection</label>
                        <select class="form-control" name="collection" id="Collection">
                            <option value="0">Select Collection</option>
                            @if (!blank($collections))
                                @foreach ($collections as $collection)
                                    <option value="{{ $collection->id }}">{{ $collection->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('collection'))
                            <span class="text-danger">{{ $errors->first('collection') }}</span>
                        @endif
                    </div>

                    {{-- occassion code remaining / master is not created --}}
                    <div class="col-md-6 ">
                        <label for="Occassions" class="form-label">Occassions</label>
                        <select class="form-control" name="occassion" id="Occassions">
                            <option value="0">Select Occassion</option>
                            @if (!blank($occassions))
                                @foreach ($occassions as $occassion)
                                    <option value="{{ $occassion->id }}">{{ $occassion->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('occassion'))
                            <span class="text-danger">{{ $errors->first('occassion') }}</span>
                        @endif
                    </div>

                    {{-- ---------------------------------------------------------------------- --}}


                    {{-- Gender code remaining / master is not created --}}
                    <div class="col-md-6 ">
                        <label for="Gender" class="form-label">Gender <span class="text-danger">*</span></label>
                        <select class="form-control" name="gender" id="Gender">
                            <option value="0">Select Gender</option>
                            @if (!blank($genders))
                                @foreach ($genders as $gender)
                                    <option value="{{ $gender->id }}">{{ $gender->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('gender'))
                            <span class="text-danger">{{ $errors->first('gender') }}</span>
                        @endif
                    </div>

                    {{-- ---------------------------------------------------------------------- --}}

                    {{-- Type of Material code remaining / master is not created --}}
                    <div class="col-md-6 ">
                        <label for="Material" class="form-label">Type of Material <span
                                class="text-danger">*</span></label>
                        <select class="form-control" name="material" id="Material">
                            <option value="0">Select Type of Material</option>
                            @if (!blank($materials))
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}">{{ $material->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('material'))
                            <span class="text-danger">{{ $errors->first('material') }}</span>
                        @endif
                    </div>

                    {{-- ---------------------------------------------------------------------- --}}

                    {{-- Purity of Gold code remaining / master is not created --}}
                    <div class="col-md-6 ">
                        <label for="Purity" class="form-label">Purity of Gold <span
                                class="text-danger">*</span></label>
                        <select class="form-control" name="purity" id="Purity">
                            <option value="0">Select Purity of Gold</option>
                            @if (!blank($purities))
                                @foreach ($purities as $purity)
                                    <option value="{{ $purity->id }}">{{ $purity->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('purity'))
                            <span class="text-danger">{{ $errors->first('purity') }}</span>
                        @endif
                    </div>

                    {{-- ---------------------------------------------------------------------- --}}

                    <div class="col-md-6">
                        <label for="Grossweight" class="form-label">Gross Weight  <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="gross_weight" id="Grossweight"
                            value="{{ old('gross_weight') }}" placeholder="" />
                        @if ($errors->has('gross_weight'))
                            <span class="text-danger">{{ $errors->first('gross_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Netweight" class="form-label">Net Weight  <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="net_weight" id="Netweight"
                            value="{{ old('net_weight') }}" placeholder="" />
                        @if ($errors->has('net_weight'))
                            <span class="text-danger">{{ $errors->first('net_weight') }}</span>
                        @endif
                    </div>



                    <div class="col-md-6">
                        <label for="NumberofDiamond" class="form-label">No. of Diamond</label>
                        <input type="text" class="form-control" name="no_of_diamond" id="NumberofDiamond"
                            value="{{ old('no_of_diamond') }}" placeholder="" />
                        @if ($errors->has('no_of_diamond'))
                            <span class="text-danger">{{ $errors->first('no_of_diamond') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Diamondweight" class="form-label">Diamond Weight</label>
                        <input type="text" class="form-control" name="diamond_weight" id="Diamondweight"
                            value="{{ old('diamond_weight') }}" placeholder="" />
                        @if ($errors->has('diamond_weight'))
                            <span class="text-danger">{{ $errors->first('diamond_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="NumberofStone" class="form-label">No. of Stone</label>
                        <input type="text" class="form-control" name="no_of_stone" id="NumberofStone"
                            value="{{ old('no_of_stone') }}" placeholder="" />
                        @if ($errors->has('no_of_stone'))
                            <span class="text-danger">{{ $errors->first('no_of_stone') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Stoneweight" class="form-label">Stone Weight</label>
                        <input type="text" class="form-control" name="stone_weight" id="Stoneweight"
                            value="{{ old('stone_weight') }}" placeholder="" />
                        @if ($errors->has('stone_weight'))
                            <span class="text-danger">{{ $errors->first('stone_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Goldweight" class="form-label">Gold Weight</label>
                        <input type="text" class="form-control" name="gold_weight" id="Goldweight"
                            value="{{ old('gold_weight') }}" placeholder="" />
                        @if ($errors->has('gold_weight'))
                            <span class="text-danger">{{ $errors->first('gold_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Pendantweight" class="form-label">Pendant Weight</label>
                        <input type="text" class="form-control" name="pendant_weight" id="Pendantweight"
                            value="{{ old('pendant_weight') }}" placeholder="" />
                        @if ($errors->has('pendant_weight'))
                            <span class="text-danger">{{ $errors->first('pendant_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Earringweight" class="form-label">Earrings Weight</label>
                        <input type="text" class="form-control" name="earring_weight" id="Earringweight"
                            value="{{ old('earring_weight') }}" placeholder="" />
                        @if ($errors->has('earring_weight'))
                            <span class="text-danger">{{ $errors->first('earring_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Diamondcut" class="form-label">Diamond Cut</label>
                        <input type="text" class="form-control" name="diamond_cut" id="Diamondcut"
                            value="{{ old('diamond_cut') }}" placeholder="" />
                        @if ($errors->has('diamond_cut'))
                            <span class="text-danger">{{ $errors->first('diamond_cut') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Diamondclarity" class="form-label">Diamond Clarity</label>
                        <input type="text" class="form-control" name="diamond_clarity" id="Diamondclarity"
                            value="{{ old('diamond_clarity') }}" placeholder="" />
                        @if ($errors->has('diamond_clarity'))
                            <span class="text-danger">{{ $errors->first('diamond_clarity') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6 ">
                        <label for="Color" class="form-label">Diamond Color</label>
                        <input type="text" class="form-control" name="color" id="Color"
                            value="{{ old('color') }}" placeholder="" />
                        @if ($errors->has('color'))
                            <span class="text-danger">{{ $errors->first('color') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="MetaTitle" class="form-label">Meta_Title</label>
                        <input type="text" class="form-control" name="meta_title" id="MetaTitle"
                            value="{{ old('meta_title') }}" placeholder="" />
                        @if ($errors->has('meta_title'))
                            <span class="text-danger">{{ $errors->first('meta_title') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="MetaDescription" class="form-label">Meta_Description</label>
                        <input type="text" class="form-control" name="meta_description" id="MetaDescription"
                            value="{{ old('meta_description') }}" placeholder="" />
                        @if ($errors->has('meta_description'))
                            <span class="text-danger">{{ $errors->first('meta_description') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="Keyword" class="form-label">Keywords</label>
                        <input type="text" class="form-control" name="keyword" id="Keyword"
                            value="{{ old('keyword') }}" placeholder="" />
                        @if ($errors->has('keyword'))
                            <span class="text-danger">{{ $errors->first('keyword') }}</span>
                        @endif
                    </div>



                    <div class="col-md-12">
                        <label for="description" class="form-label">Description <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="ckplot1" name="long_description" rows="5" id="description"
                            value="{{ old('long_description') }}" placeholder="">{{ old('long_description') }}</textarea>
                        @if ($errors->has('long_description'))
                            <span class="text-danger">{{ $errors->first('long_description') }}</span>
                        @endif
                    </div>

                    <div class="col-md-12">
                        <label for="short_description" class="form-label">Short Description</label>
                        <textarea class="form-control" name="short_description" rows="5" id="description1"
                            value="{{ old('short_description') }}" placeholder="">{{ old('short_description') }}</textarea>
                        @if ($errors->has('short_description'))
                            <span class="text-danger">{{ $errors->first('short_description') }}</span>
                        @endif
                    </div>



                    <div class="col-md-12">
                        <label for="Image" class="form-label">Image Type</label>
                        <select name="image_type" id="ImageType" class="form-control">
                            <option value="1" selected>Upload Image</option>
                            <option value="2">Image Link</option>
                        </select>
                        @if ($errors->has('parent'))
                            <span class="text-danger">{{ $errors->first('parent') }}</span>
                        @endif
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="gallery_images" class="form-label">Product Gallery Images (Max 15)</label>
                        <input type="file" class="form-control" name="gallery_images[]" id="gallery_images" multiple
                            accept="image/*">
                        @if ($errors->has('gallery_images'))
                            <span class="text-danger">{{ $errors->first('gallery_images') }}</span>
                        @endif

                        <div class="row mt-3" id="gallery_preview"></div>
                    </div>

                    <input type="hidden" name="image_order" id="image_order" value="">
                    <input type="hidden" name="thumbnail_index" id="thumbnail_index" value="">



                    <div class="col-md-6">
                        <label for="Status" class="">Status <span class="text-danger">*</span></label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckChecked"
                                checked />
                            <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                        </div>
                    </div>

                    <div class="col-12">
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
        CKEDITOR.replace("ckplot1");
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
    </script>
    {{-- <script>
        $(document).ready(function() {
            // Auto-generate slug from product name
            $('#Name').on('input', function() {
                let name = $(this).val();
                let slug = name.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9_]/g, '');
                $('#Slug').val(slug);
            });
        });
    </script> --}}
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

    <script>
        $(document).ready(function() {
            for (let i = 1; i <= 5; i++) {
                $('#Image' + i).change(function() {
                    let reader = new FileReader();
                    reader.onload = (e) => {
                        $('#product_image' + i).attr('src', e.target.result);
                    }
                    reader.readAsDataURL(this.files[0]);
                });
            }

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
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        let selectedFiles = [];

        document.getElementById('gallery_images').addEventListener('change', function(event) {
            selectedFiles = Array.from(event.target.files);
            renderGalleryPreview();
        });

        function renderGalleryPreview() {
            const previewContainer = document.getElementById('gallery_preview');
            previewContainer.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-md-2 position-relative mb-3 text-center gallery-item';
                    col.dataset.index = index; // IMPORTANT: keep track of original index
                    col.innerHTML = `
                <img src="${e.target.result}" class="img-fluid border mb-1" style="height: 100px; object-fit: cover;" />
                <div>
                    <input type="radio" name="thumbnail_select" value="${index}" onclick="document.getElementById('thumbnail_index').value = ${index}">
                    <label class="form-label small">Set as Thumbnail</label>
                </div>
                <button type="button" class="btn btn-sm btn-danger mt-1" onclick="deleteImage(${index})">Delete</button>
            `;
                    previewContainer.appendChild(col);
                };
                reader.readAsDataURL(file);
            });

            initSortable();
            updateFileInput();
        }

        // Enable drag & drop sorting
        function initSortable() {
            const previewContainer = document.getElementById('gallery_preview');
            Sortable.create(previewContainer, {
                animation: 150,
                onEnd: function() {
                    saveImageOrder();
                }
            });
        }

        function saveImageOrder() {
            let order = [];
            document.querySelectorAll('#gallery_preview .gallery-item').forEach(item => {
                order.push(item.dataset.index);
            });
            document.getElementById('image_order').value = order.join(',');
        }

        function deleteImage(index) {
            selectedFiles.splice(index, 1);
            renderGalleryPreview();
        }

        function updateFileInput() {
            const dataTransfer = new DataTransfer();
            selectedFiles.forEach(file => dataTransfer.items.add(file));
            document.getElementById('gallery_images').files = dataTransfer.files;
            saveImageOrder();
        }
    </script>


    {{-- fetch subcategories --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#category').on('change', function () {
                let categoryId = $(this).val();
                let subcategorySelect = $('#subcategory');

                subcategorySelect.html('<option value="">Select Subcategory</option>'); // reset first

                if (categoryId) {
                    $.ajax({
                        url: "{{ url('/admin/get-subcategories') }}/" + categoryId,
                        type: 'GET',
                        success: function (response) {
                            if (response.length > 0) {
                                $.each(response, function (index, subcategory) {
                                    subcategorySelect.append(
                                        '<option value="' + subcategory.id + '">' + subcategory.name + '</option>'
                                    );
                                });
                            } else {
                                subcategorySelect.html('<option value="">No subcategories found</option>');
                            }
                        },
                        error: function () {
                            alert('Something went wrong while fetching subcategories.');
                        }
                    });
                }
            });
        });
    </script>

@endsection
