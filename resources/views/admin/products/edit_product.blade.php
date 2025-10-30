@extends('admin.layouts.app')

@section('content')
    <div class="gc_row">
        <div class="card mt-md-3 mb-3">
            <div class="card-body d-flex align-items-center p-lg-3 p-2 staff_header">
                <div class="pe-4 fs-5">Edit Product</div>
                <div class="ms-auto">
                    <a href="{{ route('admin.products') }}" class="btn gc_btn">Go Back</a>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.update.product') }}" method="post" enctype="multipart/form-data"
                    class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="Name" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="Name"
                            value="{{ $product->name }}" placeholder="" />
                        @if ($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="Sku" class="form-label">Product SKU <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="sku" id="Sku" value="{{ $product->sku }}"
                            placeholder="" />
                        @if ($errors->has('sku'))
                            <span class="text-danger">{{ $errors->first('sku') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="slug" id="Slug"
                            value="{{ $product->slug }}" placeholder="" />
                        @if ($errors->has('slug'))
                            <span class="text-danger">{{ $errors->first('slug') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="orderNo" class="form-label">Order No</label>
                        <input type="text" class="form-control" name="order_no" id="orderNo"
                            value="{{ $product->order_no }}" placeholder="" />
                        @if ($errors->has('order_no'))
                            <span class="text-danger">{{ $errors->first('order_no') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Price" class="form-label">Price <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="price" id="Price"
                            value="{{ $product->price }}" placeholder="" />
                        @if ($errors->has('price'))
                            <span class="text-danger">{{ $errors->first('price') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="specialprice" class="form-label">Special Price</label>
                        <input type="text" class="form-control" name="special_price" id="specialprice"
                            value="{{ $product->special_price }}" placeholder="" />
                        @if ($errors->has('special_price'))
                            <span class="text-danger">{{ $errors->first('special_price') }}</span>
                        @endif
                    </div>

                    {{-- <div class="col-md-6 ">
                        <label for="Categories" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-control" name="category" id="Category">
                            <option value="0">Select Category</option>
                            @if (!blank($categories))
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('collection'))
                            <span class="text-danger">{{ $errors->first('collection') }}</span>
                        @endif
                    </div> --}}




                    {{-- ===================== CATEGORY & SUBCATEGORY ===================== --}}
                    <div class="form-group col-md-6">
                        <label for="category">Parent Category <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-control">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (old('category', $product->category_id) == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @if ($errors->has('category'))
                            <span class="text-danger">{{ $errors->first('category') }}</span>
                        @endif
                    </div>

                    <div class="form-group col-md-6">
                        <label for="subcategory">Subcategory</label>
                        <select name="subcategory" id="subcategory" class="form-control">
                            <option value="">Select Subcategory</option>
                            {{-- When editing, show current subcategory if exists --}}
                            @if($product->subcategory)
                                <option value="{{ $product->subcategory->id }}" selected>
                                    {{ $product->subcategory->name }}
                                </option>
                            @endif
                        </select>
                        @if ($errors->has('subcategory'))
                            <span class="text-danger">{{ $errors->first('subcategory') }}</span>
                        @endif
                    </div>
                    {{-- ================================================================== --}}




                    <div class="col-md-6 ">
                        <label for="Collection" class="form-label">Collection</label>
                        <select class="form-control" name="collection" id="Collection">
                            <option value="0">Select Collection</option>
                            @if (!blank($collections))
                                @foreach ($collections as $collection)
                                    <option value="{{ $collection->id }}"
                                        {{ $product->collection_id == $collection->id ? 'selected' : '' }}>
                                        {{ $collection->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('collection'))
                            <span class="text-danger">{{ $errors->first('collection') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6 ">
                        <label for="Occassions" class="form-label">Occassions</label>
                        <select class="form-control" name="occassion" id="Occassions">
                            <option value="0">Select Occassions</option>
                            @if (!blank($occassions))
                                @foreach ($occassions as $occassion)
                                    <option value="{{ $occassion->id }}"
                                        {{ $product->occassion_id == $occassion->id ? 'selected' : '' }}>
                                        {{ $occassion->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('occassion'))
                            <span class="text-danger">{{ $errors->first('occassion') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6 ">
                        <label for="Gender" class="form-label">Gender <span class="text-danger">*</span></label>
                        <select class="form-control" name="gender" id="Gender">
                            <option value="0">Select Gender </option>
                            @if (!blank($genders))
                                @foreach ($genders as $gender)
                                    <option value="{{ $gender->id }}"
                                        {{ $product->gender_id == $gender->id ? 'selected' : '' }}>
                                        {{ $gender->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('gender'))
                            <span class="text-danger">{{ $errors->first('gender') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6 ">
                        <label for="Material" class="form-label">Type of Material <span class="text-danger">*</span></label>
                        <select class="form-control" name="material" id="Material">
                            <option value="0">Select Type of Material </option>
                            @if (!blank($materials))
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}"
                                        {{ $product->material_id == $material->id ? 'selected' : '' }}>
                                        {{ $material->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('material'))
                            <span class="text-danger">{{ $errors->first('material') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6 ">
                        <label for="Purity" class="form-label">Purity of Gold <span
                                class="text-danger">*</span></label>
                        <select class="form-control" name="purity" id="Purity">
                            <option value="0">Select Purity of Gold</option>
                            @if (!blank($purities))
                                @foreach ($purities as $purity)
                                    <option value="{{ $purity->id }}"
                                        {{ $product->purity_id == $purity->id ? 'selected' : '' }}>
                                        {{ $purity->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @if ($errors->has('purity'))
                            <span class="text-danger">{{ $errors->first('purity') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Grossweight" class="form-label">Gross Weight <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="gross_weight" id="Grossweight"
                            value="{{ $product->gross_weight }}" placeholder="" />
                        @if ($errors->has('gross_weight'))
                            <span class="text-danger">{{ $errors->first('gross_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Netweight" class="form-label">Net Weight <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="net_weight" id="Netweight"
                            value="{{ $product->net_weight }}" placeholder="" />
                        @if ($errors->has('net_weight'))
                            <span class="text-danger">{{ $errors->first('net_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="NumberofDiamond" class="form-label">No. of Diamond</label>
                        <input type="text" class="form-control" name="no_of_diamond" id="NumberofDiamond"
                            value="{{ $product->no_of_diamond }}" placeholder="" />
                        @if ($errors->has('no_of_diamond'))
                            <span class="text-danger">{{ $errors->first('no_of_diamond') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Diamondweight" class="form-label">Diamond Weight</label>
                        <input type="text" class="form-control" name="diamond_weight" id="Diamondweight"
                            value="{{ $product->diamond_weight }}" placeholder="" />
                        @if ($errors->has('diamond_weight'))
                            <span class="text-danger">{{ $errors->first('diamond_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="NumberofStone" class="form-label">No. of Stone</label>
                        <input type="text" class="form-control" name="no_of_stone" id="NumberofStone"
                            value="{{ $product->no_of_stone }}" placeholder="" />
                        @if ($errors->has('no_of_stone'))
                            <span class="text-danger">{{ $errors->first('no_of_stone') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Stoneweight" class="form-label">Stone Weight</label>
                        <input type="text" class="form-control" name="stone_weight" id="Stoneweight"
                            value="{{ $product->stone_weight }}" placeholder="" />
                        @if ($errors->has('stone_weight'))
                            <span class="text-danger">{{ $errors->first('stone_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Goldweight" class="form-label">Gold Weight</label>
                        <input type="text" class="form-control" name="gold_weight" id="Goldweight"
                            value="{{ $product->gold_weight }}" placeholder="" />
                        @if ($errors->has('gold_weight'))
                            <span class="text-danger">{{ $errors->first('gold_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Earringweight" class="form-label">Earring Weight</label>
                        <input type="text" class="form-control" name="earring_weight" id="Earringweight"
                            value="{{ $product->earring_weight }}" placeholder="" />
                        @if ($errors->has('earring_weight'))
                            <span class="text-danger">{{ $errors->first('earring_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Pendantweight" class="form-label">Pendant Weight</label>
                        <input type="text" class="form-control" name="pendant_weight" id="Pendantweight"
                            value="{{ $product->pendant_weight }}" placeholder="" />
                        @if ($errors->has('pendant_weight'))
                            <span class="text-danger">{{ $errors->first('pendant_weight') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Diamondcut" class="form-label">Diamond Cut</label>
                        <input type="text" class="form-control" name="diamond_cut" id="Diamondcut"
                            value="{{ $product->diamond_cut }}" placeholder="" />
                        @if ($errors->has('diamond_cut'))
                            <span class="text-danger">{{ $errors->first('diamond_cut') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Diamondclarity" class="form-label">Diamond Clarity</label>
                        <input type="text" class="form-control" name="diamond_clarity" id="Diamondclarity"
                            value="{{ $product->diamond_clarity }}" placeholder="" />
                        @if ($errors->has('diamond_clarity'))
                            <span class="text-danger">{{ $errors->first('diamond_clarity') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Color" class="form-label">Diamond Color</label>
                        <input type="text" class="form-control" name="color" id="Color"
                            value="{{ $product->color }}" placeholder="" />
                        @if ($errors->has('color'))
                            <span class="text-danger">{{ $errors->first('color') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="MetaTitle" class="form-label">Meta_Title</label>
                        <input type="text" class="form-control" name="meta_title" id="MetaTitle"
                            value="{{ $product->meta_title }}" placeholder="" />
                        @if ($errors->has('meta_title'))
                            <span class="text-danger">{{ $errors->first('meta_title') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="MetaDescription" class="form-label">Meta_Description</label>
                        <input type="text" class="form-control" name="meta_description" id="MetaDescription"
                            value="{{ $product->meta_description }}" placeholder="" />
                        @if ($errors->has('meta_description'))
                            <span class="text-danger">{{ $errors->first('meta_description') }}</span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="Keyword" class="form-label">Keywords</label>
                        <input type="text" class="form-control" name="keyword" id="Keyword"
                            value="{{ $product->keyword }}" placeholder="" />
                        @if ($errors->has('keyword'))
                            <span class="text-danger">{{ $errors->first('keyword') }}</span>
                        @endif
                    </div>

                    <div class="col-md-12 ">
                        <label for="description" class="form-label">Description <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="ckplot1" name="long_description" rows="5" id="description"
                            placeholder="">{!! $product->long_description !!}</textarea>
                        @if ($errors->has('long_description'))
                            <span class="text-danger">{{ $errors->first('long_description') }}</span>
                        @endif
                    </div>

                    <div class="col-md-12">
                        <label for="short_description" class="form-label">Short Description</label>
                        <textarea class="form-control" name="short_description" rows="5" id="description1" placeholder="">{{ $product->short_description }}</textarea>
                        @if ($errors->has('short_description'))
                            <span class="text-danger">{{ $errors->first('short_description') }}</span>
                        @endif
                    </div>

                    <div class="col-md-12">
                        <label for="Image" class="form-label">Image Type</label>
                        <select name="image_type" id="ImageType" class="form-control">
                            <option value="1" {{ $product->image_type == 1 ? 'selected' : '' }}>Upload Image</option>
                        </select>
                        @if ($errors->has('image_type'))
                            <span class="text-danger">{{ $errors->first('image_type') }}</span>
                        @endif
                    </div>

                    @php
                        $galleryImages = is_string($product->gallery_images)
                            ? json_decode($product->gallery_images, true)
                            : $product->gallery_images ?? [];
                        $currentThumbnail = $product->thumbnail;
                        $currentThumbnailBase = basename($currentThumbnail);
                    @endphp

                    <div class="col-md-12 mt-3">
                        <label for="gallery_images" class="form-label">Product Gallery Images (Max 15)</label>
                        {{-- <input type="file" class="form-control" name="gallery_images[]" id="gallery_images" multiple accept="image/*"> --}}
                        <input type="file" class="form-control" name="gallery_images[]" id="gallery_images" multiple
                            accept="image/*,video/mp4,video/webm,video/ogg">


                        @if ($errors->has('gallery_images'))
                            <span class="text-danger">{{ $errors->first('gallery_images') }}</span>
                        @endif

                        <div class="row mt-3" id="gallery_preview">
                            @foreach ($galleryImages as $index => $img)
                                @php
                                    $ext = pathinfo($img, PATHINFO_EXTENSION);
                                    $isVideo = in_array(strtolower($ext), ['mp4', 'webm', 'ogg']);
                                @endphp

                                <div class="col-md-2 text-center mb-3 position-relative gallery-item"
                                    data-index="{{ $index }}">
                                    @if ($isVideo)
                                        <video controls autoplay loop style="max-height: 136px;width: 100%;height:100%">
                                            <source src="{{ asset($img) }}" type="video/{{ $ext }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    @else
                                        <img src="{{ asset($img) }}" class="img-fluid"
                                            style="max-height:140px;object-fit:contain;">
                                    @endif

                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="radio" name="thumbnail_index"
                                            value="{{ $index }}"
                                            {{ 'thumb_' . basename($img) === $currentThumbnailBase ? 'checked' : '' }}
                                            {{ $isVideo ? 'disabled' : '' }}>
                                        <label class="form-check-label small">Set as Thumbnail</label>
                                    </div>

                                    <input type="hidden" name="existing_images[]" value="{{ $img }}">
                                    <button type="button" class="btn btn-danger btn-sm mt-2"
                                        onclick="removeImage(this)">Delete</button>
                                </div>

                                {{-- <div class="col-md-2 text-center mb-3 position-relative gallery-item"
                                    data-index="{{ $index }}">
                                    <img src="{{ asset($img) }}" class="img-fluid"
                                        style="max-height:140px;object-fit:contain;">
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="radio" name="thumbnail_index"
                                            value="{{ $index }}"
                                            {{ 'thumb_' . basename($img) === $currentThumbnailBase ? 'checked' : '' }}>
                                        <label class="form-check-label small">Set as Thumbnail</label>
                                    </div>

                                    <input type="hidden" name="existing_images[]" value="{{ $img }}">
                                    <button type="button" class="btn btn-danger btn-sm mt-2"
                                        onclick="removeImage(this)">Delete</button>
                                </div> --}}
                            @endforeach
                        </div>

                        <!-- add this hidden field to capture the new order -->
                        <input type="hidden" name="image_order" id="image_order">
                    </div>

                    <div class="col-md-6">
                        <label for="Status" class="">Status <span class="text-danger">*</span></label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="flexSwitchCheckChecked"
                                @if ($product->status == 1) checked @endif />
                            <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                        </div>
                    </div>
                    <div class="col-12">
                        <input type="hidden" name="id" value="{{ $product->id }}">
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
    {{-- Script for Image ordering  --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Make the gallery container sortable
            new Sortable(document.getElementById('gallery_preview'), {
                animation: 150,
                onEnd: function() {
                    // Collect the new order of images after drag
                    const order = [];
                    document.querySelectorAll('#gallery_preview .gallery-item').forEach((el) => {
                        const imgPath = el.querySelector('input[name="existing_images[]"]')
                            .value;
                        order.push(imgPath);
                    });
                    // Store as JSON string in hidden input
                    document.getElementById('image_order').value = JSON.stringify(order);
                }
            });
        });
    </script>
    <script>
        document.getElementById('gallery_images').addEventListener('change', function(event) {
            const files = Array.from(event.target.files);
            const videos = files.filter(file => file.type.startsWith('video/'));
            if (videos.length > 1) {
                alert('Only one video is allowed per product.');
                event.target.value = ''; // Clear selection
            }
        });
    </script>

    {{-- Editor Script --}}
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
    {{-- Slug Script --}}
    <script>
        $(document).ready(function() {
            $('#Name').on('input', function() {
                let name = $(this).val();
                let slug = name
                    .trim()
                    .toLowerCase()
                    .replace(/\s{2,}/g, ' ')
                    .replace(/\s+/g, '-')
                    .replace(/[^a-z0-9\-]/g, '')
                    .replace(/\-+/g, '-')
                    .replace(/^\-+|\-+$/g, '');

                $('#Slug').val(slug);
            })
        });
    </script>

    <script>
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
    </script>

    <script>
        function updateThumbnailIndex(index) {
            document.getElementById('thumbnail_index').value = index;
        }

        function removeImage(button, index) {
            const parent = button.closest('[data-index]');
            parent.remove();

            // Optionally send removal info to backend via hidden inputs
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'delete_images[]';
            input.value = index;
            document.querySelector('form').appendChild(input);
        }

        // Optional: Live preview of selected images
        document.getElementById('gallery_images').addEventListener('change', function(event) {
            const previewContainer = document.getElementById('gallery_preview');
            previewContainer.innerHTML = '';
            Array.from(event.target.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.classList.add('col-md-2', 'text-center', 'position-relative');
                    div.innerHTML = `
                    <img src="${e.target.result}" class="img-fluid border rounded gallery-image-preview mb-2" />
                    <div>
                        <input type="radio" name="thumbnail_radio" value="${index}" onclick="updateThumbnailIndex(${index})">
                        <label>Set as Thumbnail</label>
                    </div>
                `;
                    previewContainer.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
    {{-- Thumbnail image --}}
    <script>
        function selectThumbnail(index) {
            document.getElementById('thumbnail_index').value = index;

            // Remove existing active class
            document.querySelectorAll('.preview-image').forEach(img => {
                img.classList.remove('active-thumb');
            });

            // Add active class to clicked image
            const selected = document.querySelector(`.preview-image[data-index='${index}']`);
            if (selected) {
                selected.classList.add('active-thumb');
            }
        }
    </script>
    <script>
        function removeImage(button) {
            const container = button.closest('.col-md-2');
            if (container) container.remove();
        }
    </script>



    {{-- fetch subcategories --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    $(document).ready(function () {
        let selectedSubcategory = "{{ old('subcategory', $product->subcategory_id ?? '') }}";

        $('#category').on('change', function () {
            let categoryId = $(this).val();
            let subcategorySelect = $('#subcategory');

            subcategorySelect.html('<option value="">Select Subcategory</option>');

            if (categoryId) {
                $.ajax({
                    url: "{{ url('/admin/get-subcategories') }}/" + categoryId,
                    type: 'GET',
                    success: function (response) {
                        if (response.length > 0) {
                            $.each(response, function (index, subcategory) {
                                let selected = (subcategory.id == selectedSubcategory) ? 'selected' : '';
                                subcategorySelect.append(
                                    '<option value="' + subcategory.id + '" ' + selected + '>' + subcategory.name + '</option>'
                                );
                            });
                        } else {
                            subcategorySelect.html('<option value="">No subcategories found</option>');
                        }
                    },
                    error: function () {
                        alert('Error fetching subcategories.');
                    }
                });
            }
        });

        // Trigger once when editing, so subcategory loads automatically
        let initialCategory = $('#category').val();
        if (initialCategory) {
            $('#category').trigger('change');
        }
    });
    </script>

@endsection
