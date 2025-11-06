<!-- Topbar Start -->
<div class="container-fluid topbar px-0 d-none d-lg-block">
    <div class="container px-0">
        <div class="row gx-0 align-items-center" style="height: 45px;">
            <div class="col-lg-8 text-center text-lg-start mb-lg-0">
                <div class="d-flex flex-wrap">
                    
                    <a  class="text-muted me-4">We are Best Aparattus –High quality Manufacturer of Textile, Leather & Baby Safety Equipments</a>
                    
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-flex align-items-center justify-content-end">
                <a href="#"
                class="btn btn-primary rounded-pill text-white py-2 px-4 ms-2 flex-wrap flex-sm-shrink-0 pulse-button" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">Get A Free Quote</a>
                </div>
            </div>                    

        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar & Hero Start -->
<div class="container-fluid sticky-top px-0">
    <div class="position-absolute bg-dark" style="left: 0; top: 0; width: 100%; height: 100%;">
    </div>
    <div class="container px-0">
        <nav class="navbar navbar-expand-lg navbar-dark bg-white py-2 px-2">
            <a href="{{url('home')}}" class="navbar-brand p-0">
                <!-- <h1 class="text-primary m-0"><i class="fas fa-donate me-3"></i>Investa</h1> -->
                <img src="/assets/logo/Blogo.png" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="{{url('/')}}" class="nav-item nav-link {{request()->is('/') || request()->is('home') ? 'active' : ''}}">Home</a>
                    <a href="{{url('about')}}" class="nav-item nav-link {{request()->is('about') ? 'active' : ''}}">About</a>
                    
                    <div class="nav-item dropdown">
                        <a href="{{url('/products')}}" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Products</a>
                        <div class="dropdown-menu m-0" id="productCategories">
                            <!-- <a href="{{url('products')}}" class="dropdown-item"><i class="bi bi-arrow-right-short"></i>&nbsp;Snap Testing Equipments</a>
                            <a href="team.html" class="dropdown-item"><i class="bi bi-arrow-right-short"></i>&nbsp;Color Fastners Tester</a>
                            <a href="testimonial.html" class="dropdown-item"><i class="bi bi-arrow-right-short"></i>&nbsp;Spirality Test</a>
                            <a href="faqs.html" class="dropdown-item"><i class="bi bi-arrow-right-short"></i>&nbsp;Yarn Test</a>
                            <a href="404.html" class="dropdown-item"><i class="bi bi-arrow-right-short"></i>&nbsp;Consumables</a>
                            <a href="404.html" class="dropdown-item"><i class="bi bi-arrow-right-short"></i>&nbsp;Instruments</a> -->
                        </div>
                    </div>
                    <a href="{{url('calibration')}}" class="nav-item nav-link {{request()->is('calibration') ? 'active' : ''}}">Calibration</a>
                    <a href="{{url('R&D')}}" class="nav-item nav-link {{request()->is('R&D') ? 'active' : ''}}">R & D</a>
                    <a href="{{url('compliance')}}" class="nav-item nav-link {{request()->is('compliance') ? 'active' : ''}}">Compliance Solutions</a>
                    <a href="{{url('service')}}" class="nav-item nav-link {{request()->is('service') ? 'active' : ''}}">Services</a>
                    <a href="{{url('contact')}}" class="nav-item nav-link {{request()->is('contact') ? 'active' : ''}}">Contact</a>
                </div>
                <div class="d-flex align-items-center flex-nowrap pt-xl-0">
                    <!-- <button class="btn btn-primary btn-md-square mx-2" data-bs-toggle="modal"
                        data-bs-target="#searchModal"><i class="fas fa-search"></i></button> -->
                        <a href="{{url('document')}}" class="doc-link btn btn-primary">&nbsp;<i class="fas fa-file-pdf"></i>&nbsp;Download</a>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar & Hero End -->

@include('modals.quotemodal')

@section('script')

<script type="text/javascript">
    $(document).ready(function () {
        $.ajax({
            url: "{{ route('get.categories') }}",
            type: "GET",
            dataType: "json",
            success: function (data) {
                let categoriesHtml = '';
                data.forEach(function (category) {
                    categoriesHtml += `
                        <a href="#" class="dropdown-item category-item" data-id="${category.id}">
                            <i class="bi bi-arrow-right-short"></i>&nbsp;${category.category_name}
                        </a>
                    `;
                });
                $('#productCategories').html(categoriesHtml);

                // Add click event listener to the category items
                $('.category-item').on('click', function (e) {
                    e.preventDefault(); // Prevent default anchor behavior
                    const categoryId = $(this).data('id'); // Get the category ID from the data attribute
                    
                    // Redirect to the products page with the category ID
                    window.location.href = `{{ url('products') }}?category_id=${categoryId}`;
                });
            },
            error: function (xhr, status, error) {
                console.error("Error fetching categories:", error);
            }
        });
    });
</script>


@endsection
