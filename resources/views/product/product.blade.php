@extends('layouts.app')

@section('product')

<style>
    /* Sidebar Styling */
    .sidebar {
        position: sticky;
        top: 20px;
        background-color: #fff;
        border-radius: 10px;
        padding: 20px;
        height: 65%;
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
        border-bottom: 1px solid;
        font-weight: 500;
    }

    .sidebar ul li a:hover {
        text-shadow: 1px 1px 2px #ec9492;
    }

    .sidebar ul li a i {
        margin-left: auto;
        color: #000;
        transition: color 0.3s;
    }

    .sidebar ul li a:hover i {
        color: #0056b3;
    }

    .product-card {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .product-card.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 .125rem .25rem rgb(9 16 27) !important;
    }

    .product-card .card-title {
        font-size: 1.1rem;
        font-weight: 600;
    }

    .product-card .card-text {
        font-size: 0.9rem;
    }

    .product-card .btn {
        border-radius: 20px;
        padding: 5px 15px;
        transition: background-color 0.3s ease;
    }

    .product-card .btn:hover {
        background-color: #0056b3;
        color: #fff;
    }

    .card {
        border: none;
    }

    .for {
        border-radius: 15px;
    }

    /* Search bar styling */
    #search {
        margin-bottom: 20px;
        padding: 10px;
        width: 100%;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 16px;
    }
</style>

<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Product</h4>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{url('home')}}">Home</a></li>
            <li class="breadcrumb-item active text-primary">Product</li>
        </ol>
    </div>
</div>

<div class="container  py-5">
    <div class="row">
        <!-- Sidebar -->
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

        <!-- Products Grid -->
        <div class="col-md-8">
            <!-- Search Input -->
            <input type="text" id="search" placeholder="Search products..." />

            <div class="row" id="productGrid">
                <!-- Static Product 1 -->
                @if($products->isEmpty())
                    <p>No products available in this category.</p>
                @else
                    @foreach ($products as $product)
                        <div class="col-md-4 product-item">
                            <div class="product-card card mb-4 shadow-sm">
                            <img src="{{ asset('/images/prodimages/' . ($product->prod_img ?? 'default.jpg')) }}"
    class="card-img-top product-img" width="100" height="200"
    alt="{{ $product->prod_name ?? 'Product Image' }}">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $product->prod_name ?? 'Product Name' }}</h5>
                                    <a href="{{ url('/products-view', $product->id) }}" class="btn btn-primary w-100">View
                                        Product</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif


                <!-- <div class="col-md-4 product-item">
                    <div class="product-card card mb-4 shadow-sm">
                        <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200" alt="Product 2">
                        <div class="card-body text-center">
                            <h5 class="card-title">Product 2</h5>
                            <a href="{{url('products-view')}}" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 product-item">
                    <div class="product-card card mb-4 shadow-sm">
                        <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200" alt="Product 3">
                        <div class="card-body text-center">
                            <h5 class="card-title">Product 3</h5>                            
                            <a href="{{url('products-view')}}" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 product-item">
                    <div class="product-card card mb-4 shadow-sm">
                        <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200" alt="Product 4">
                        <div class="card-body text-center">
                            <h5 class="card-title">Product 4</h5>                            
                            <a href="{{url('products-view')}}" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 product-item">
                    <div class="product-card card mb-4 shadow-sm">
                        <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200" alt="Product 5">
                        <div class="card-body text-center">
                            <h5 class="card-title">Product 5</h5>
                            <a href="{{url('products-view')}}" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 product-item">
                    <div class="product-card card mb-4 shadow-sm">
                        <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200" alt="Product 6">
                        <div class="card-body text-center">
                            <h5 class="card-title">Product 6</h5>                           
                            <a href="{{url('products-view')}}" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 product-item">
                    <div class="product-card card mb-4 shadow-sm">
                        <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200" alt="Product 7">
                        <div class="card-body text-center">
                            <h5 class="card-title">Product 7</h5>                           
                            <a href="{{url('products-view')}}" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 product-item">
                    <div class="product-card card mb-4 shadow-sm">
                        <img src="/assets/img/logo2.jpg" class="card-img-top product-img" width="100" height="200" alt="Product 8">
                        <div class="card-body text-center">
                            <h5 class="card-title">Product 8</h5>
                            <a href="{{url('products-view')}}" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sidebar = document.querySelector('.sidebar');
        const productCards = document.querySelectorAll('.product-card');

        // Make sidebar visible
        sidebar.classList.add('visible');

        // Make product cards visible with a delay for animation
        productCards.forEach((card, index) => {
            setTimeout(() => {
                card.classList.add('visible');
            }, index * 100); // staggered effect
        });

        // Search functionality
        const searchInput = document.getElementById('search');
        const productItems = document.querySelectorAll('.product-item');

        searchInput.addEventListener('input', function () {
            const searchValue = searchInput.value.toLowerCase();

            productItems.forEach(item => {
                const title = item.querySelector('.card-title').textContent.toLowerCase();
                const price = item.querySelector('.card-text').textContent.toLowerCase();

                if (title.includes(searchValue) || price.includes(searchValue)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>

@endsection