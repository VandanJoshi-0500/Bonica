{{-- @php
    $segments = Request::segments();
    $breadcrumb = '<a href="' . url('/') . '">Home</a>';

    $path = '';
    foreach ($segments as $index => $segment) {
        $path .= '/' . $segment;
        $segmentName = ucwords(str_replace('-', ' ', $segment));
        $breadcrumb .= ' / <a href="' . url($path) . '">' . $segmentName . '</a>';
    }

    // Determine image path
    $defaultImage = URL::asset('frontend/images/breadcrumps-bg.png');
    $imagePath = '';

    if (!empty($category->image)) {
        if (Str::startsWith($category->image, ['http://', 'https://'])) {
            $imagePath = $category->image;
        } else {
            $localPath = public_path('categories/' . $category->image);
            if (file_exists($localPath)) {
                $imagePath = URL::asset('public/categories/' . $category->image);
            } else {
                $imagePath = $defaultImage;
            }
        }
    } else {
        $imagePath = $defaultImage;
    }
@endphp

<div class="container-fluid p-0 m-0">
    <div class="overlay-container">
        <img src="{{ $imagePath }}" class="img-fluid breadcrumb-img" alt="Breadcrumb Image">

    </div>
</div>

<div class="textbreadcrump">
    <p class='breadcrump-link'>{!! $breadcrumb !!}</p>
</div> --}}


@php
    use Illuminate\Support\Str;

    $segments = Request::segments();
    $breadcrumb = '<a href="' . url('/') . '">Home</a>';

    $path = '';
    $filteredSegments = [];

    // Filter out "category" and store the rest
    foreach ($segments as $segment) {
        if (Str::lower($segment) !== 'category') {
            $filteredSegments[] = $segment;
        }
    }

    // Loop through filtered segments
    foreach ($filteredSegments as $index => $segment) {
        $path .= '/' . $segment;
        $segmentName = ucwords(str_replace('-', ' ', $segment));

        // If it's the last segment, make it plain text (not a link)
        if ($index === count($filteredSegments) - 1) {
            $breadcrumb .= ' / ' . $segmentName;
        } else {
            $breadcrumb .= ' / <a href="' . url($path) . '">' . $segmentName . '</a>';
        }
    }

    // Determine image path
    $defaultImage = URL::asset('frontend/images/breadcrumps-bg.png');
    $imagePath = '';

    if (!empty($category->image)) {
        if (Str::startsWith($category->image, ['http://', 'https://'])) {
            $imagePath = $category->image;
        } else {
            $localPath = public_path('categories/' . $category->image);
            if (file_exists($localPath)) {
                $imagePath = URL::asset('public/categories/' . $category->image);
            } else {
                $imagePath = $defaultImage;
            }
        }
    } else {
        $imagePath = $defaultImage;
    }
@endphp

<div class="container-fluid p-0 m-0">
    <div class="overlay-container">
        <img src="{{ $imagePath }}" class="img-fluid breadcrumb-img" alt="Breadcrumb Image">
    </div>
</div>

<div class="textbreadcrump">
    <p class='breadcrump-link'>{!! $breadcrumb !!}</p>
</div>
