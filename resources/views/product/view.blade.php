@extends('layouts.app')

@section('product_view')

<style>
    /* Sidebar Styles */
    .sidebar {
        position: sticky;
        top: 20px;
        background-color: #fff;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
        opacity: 0;
        transform: translateX(-20px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .sidebar.visible {
        opacity: 1;
        transform: translateX(0);
    }

    .sidebar h4 {
        color: #333;
        margin-bottom: 20px;
        font-size: 18px;
        font-weight: 600;
    }

    .sidebar ul {
        padding-left: 0;
        list-style: none;
    }

    .sidebar ul li a {
        color: #333;
        text-decoration: none;
        padding: 10px;
        display: flex;
        align-items: center;
        border-radius: 5px;
        transition: background-color 0.3s, color 0.3s;
        font-size: 14px;
        font-weight: 500;
    }

    .sidebar ul li a:hover {
        text-shadow: 1px 1px 2px #ec9492;
        background-color: #f0f0f0;
        /* Optional background change on hover */
    }

    .sidebar ul li a i {
        margin-left: auto;
        color: #000;
        transition: color 0.3s;
    }

    .sidebar ul li a:hover i {
        color: #0056b3;
    }

    /* Product Styles */


    .product-image {
        overflow: hidden;
        border-radius: 10px;
        position: relative;
    }

    .product-image img {
        background-position: 50% 50%;
        background-size: 200%;
        /* Adjust this for desired zoom level */
        position: relative;
        width: 500px;
        transition: transform 0.3s ease;
    }

    .product-image img:hover {
        transform: scale(1.1);
        /* Zoom effect on hover */
    }

    .product-details {
        margin-top: 20px;
    }

    .product-details h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 15px;
        font-family: 'Rajdhani', sans-serif;
    }

    .product-details p {
        font-size: 16px;
        line-height: 1.6;
        color: #666;
        font-family: sans-serif;
    }

    .related-products {
        margin-top: 40px;
    }

    .related-products h4 {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .related-products .card {
        margin-bottom: 20px;
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 .125rem .25rem rgb(231 117 115) !important;

        /* Add transition */
    }



    .related-products .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 .125rem .25rem rgb(9 16 27) !important;
    }


    .related-products .card img {
        width: 100%;
        border-radius: 10px;
    }

    .zoom {
        background-position: 50% 50%;
        background-size: 200%;
        /* Adjust this for desired zoom level */
        position: relative;
        width: 500px;
        overflow: hidden;
        cursor: zoom-in;
    }

    .zoom img:hover {
        opacity: 0;
        /* Consider removing this for testing */
    }

    .zoom img {
        transition: opacity .5s;
        display: block;
        width: 100%;
    }

    .bg-light {
        background-color: #ffffff !important;
    }

    .bs {
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        padding: 20px;
    }
</style>


<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4">Product</h4>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{url('home')}}">Home</a></li>
            <li class="breadcrumb-item active text-primary">Product</li>
        </ol>
    </div>
</div>

<div class="container bg-light py-5">
    <div class="row">
        <!-- Sidebar Section -->
        <div class="col-md-4">
            <div class="sidebar card shadow-sm visible">
                <h4 class="main"> Main Categories</h4>
                @php
                    $cate = App\Models\Category::all();
                @endphp
                @foreach ($cate as $cat)
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a href="{{ url('/Products-view', $cat->id) }}">{{$cat->category_name}}<i
                                    class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        </li>
                        <!-- <li class="list-group-item">
                                    <a href="#">Color Fastners Tester <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                </li>
                                <li class="list-group-item">
                                    <a href="#">Spirality Test <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                </li>
                                <li class="list-group-item">
                                    <a href="#">Yarn Test <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                </li>
                                <li class="list-group-item">
                                    <a href="#">Consumables <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                </li>
                                <li class="list-group-item">
                                    <a href="#">Instruments <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                                </li> -->
                    </ul>
                @endforeach
            </div>
        </div>

        <!-- Single Product Section -->
        <div class="col-md-8 bs">
            <div class="product-container">
                <div class="product-image zoom" onmousemove="zoom(event)"
                    onmouseenter="this.style.backgroundImage='url({{ asset($product->prod_img ?? 'default.jpg') }})'"
                    onmouseleave="this.style.backgroundImage='none'">
                    <img src="/images/prodimages/{{$product->prod_img ?? 'default.jpg' }}"
                        alt="{{ $product->prod_name ?? 'Product Name' }}" height="330">
                </div>
                <div class="product-details">
                    <h1 class="text-primary" style="font-size: 20px;">
                        {{ $product->category->category_name ?? 'Uncategorized' }}
                    </h1>
                    <h2 class="sam">{{ $product->prod_name ?? 'Product Name' }}</h2>
                    <p class="text">{{ $product->prod_desc ?? 'No description available' }}</p>
                </div>
            </div>
        </div>



    </div>
    <div class="container faq py-5">
        <div class="row">
            <!-- Related Products Section -->
            <div class="related-products">
                <h4>Related Products</h4>
                <div class="row">
                    <div class="col-md-3 product-item">
                        <div class="product-card card mb-4 shadow-sm">
                            <img src="/assets/img/logo1.jpg" class="card-img-top product-img" width="100" height="200"
                                alt="Product 2">
                            <div class="card-body text-center">
                                <h5 class="card-title">Product 2</h5>

                                <a href="#" class="btn btn-primary btn-block">View Product</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 product-item">
                        <div class="product-card card mb-4 shadow-sm">
                            <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200"
                                alt="Product 2">
                            <div class="card-body text-center">
                                <h5 class="card-title">Product 2</h5>

                                <a href="#" class="btn btn-primary btn-block">View Product</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 product-item">
                        <div class="product-card card mb-4 shadow-sm">
                            <img src="/assets/img/logo1.jpg" class="card-img-top product-img" width="100" height="200"
                                alt="Product 2">
                            <div class="card-body text-center">
                                <h5 class="card-title">Product 2</h5>

                                <a href="#" class="btn btn-primary btn-block">View Product</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 product-item">
                        <div class="product-card card mb-4 shadow-sm">
                            <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200"
                                alt="Product 2">
                            <div class="card-body text-center">
                                <h5 class="card-title">Product 2</h5>

                                <a href="#" class="btn btn-primary btn-block">View Product</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 product-item">
                        <div class="product-card card mb-4 shadow-sm">
                            <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200"
                                alt="Product 2">
                            <div class="card-body text-center">
                                <h5 class="card-title">Product 2</h5>

                                <a href="#" class="btn btn-primary btn-block">View Product</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 product-item">
                        <div class="product-card card mb-4 shadow-sm">
                            <img src="/assets/img/logo1.jpg" class="card-img-top product-img" width="100" height="200"
                                alt="Product 2">
                            <div class="card-body text-center">
                                <h5 class="card-title">Product 2</h5>

                                <a href="#" class="btn btn-primary btn-block">View Product</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function zoom(e) {
        var zoomer = e.currentTarget;
        var offsetX, offsetY;

        // Get offset for mouse or touch events
        if (e.offsetX) {
            offsetX = e.offsetX;
            offsetY = e.offsetY; // Use offsetY for the Y position
        } else {
            offsetX = e.touches[0].pageX - zoomer.getBoundingClientRect().left;
            offsetY = e.touches[0].pageY - zoomer.getBoundingClientRect().top;
        }

        // Calculate the percentage for background position
        var x = (offsetX / zoomer.offsetWidth) * 100;
        var y = (offsetY / zoomer.offsetHeight) * 100;

        // Set the background position for zoom effect
        zoomer.style.backgroundPosition = x + '% ' + y + '%';
    }
</script>


@endsection