<!-- Footer Start -->
<div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <div class="footer-item">
                        <a href="{{url('home')}}" class="navbar-brand p-0">
                            <img src="/assets/logo/Blogo.png" alt="Logo">
                        </a>
                        <div class="position-relative mx-auto rounded-pill">
                            <p class="mb-3">We are Best Aparattus –High quality Manufacturer of Textile, Leather & Baby
                                Safety Equipments</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Explore</h4>
                    <a href="{{url('home')}}"><i class="fas fa-angle-right me-2"></i> Home</a>
                    <a href="{{url('about')}}"><i class="fas fa-angle-right me-2"></i> About Us</a>
                    <a href="{{url('calibration')}}"><i class="fas fa-angle-right me-2"></i> Calibration</a>
                    <a href="{{url('R&D')}}"><i class="fas fa-angle-right me-2"></i> R & D</a>
                    <a href="{{url('compliance')}}"><i class="fas fa-angle-right me-2"></i> Compliance Solutions</a>
                    <a href="{{url('service')}}"><i class="fas fa-angle-right me-2"></i> Services</a>
                    <a href="{{url('contact')}}"><i class="fas fa-angle-right me-2"></i> Contact Us</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Products</h4>
                    @php
                    $cate = App\Models\Category::all();
                    @endphp
                    @foreach ($cate as $cat)
                        <a href="{{ url('/Products-view', $cat->id) }}"><i class="fas fa-angle-right me-2"></i> {{$cat->category_name}}</a>
                    @endforeach
                    <div class="footer-btn text-start">
                    <a href="{{ url('/Products-view', ['category_id' => $cat->id]) }}" class="btn btn-light rounded-pill px-4">
                        View All Products <i class="fa fa-arrow-right ms-1"></i>
                    </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-white mb-4">Contact Info</h4>
                    <p href="#" class="text-body">Tirupur, Coimbatore, Chennai & Bangalore.</p>
                    <a href="mailto:info@example.com"><i class="fas fa-envelope me-2"></i> info@example.com</a>
                    <a href="mailto:info@example.com"><i class="fas fa-envelope me-2"></i> info@example.com</a>
                    <a href="tel:+012 345 67890"><i class="fas fa-phone me-2"></i> +012 345 67890</a>
                    <a href="tel:+012 345 67890" class="mb-3"><i class="fas fa-print me-2"></i> +012 345 67890</a>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start -->
<div class="container-fluid copyright py-4">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-start mb-md-0">
                <span class="text-body"><a href="#" class="text-primary"><i
                            class="fas fa-copyright text-light me-2"></i>Best Aparattus 2024</a>, All right reserved.</span>
            </div>
            <div class="col-md-6 text-center text-md-end text-body">
                <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                Developed By <a class="text-primary" href="https://htmlcodex.com">VPoint Solutions</a><a class="border-bottom text-primary" href="https://htmlcodex.com" style="display: none;">HTML Codex</a>
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->