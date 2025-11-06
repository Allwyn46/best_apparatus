<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Best Aparrattus</title>
    <link rel="shortcut icon" href="/assets/logo/c-logo.png">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="/assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="/assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- sweetalert -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.3/dist/sweetalert2.min.css">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<style>
    .loader {
        position: relative;
        display: -webkit-box;
        display: -ms-flexbox;
        /* background-color: #080808; */
        /** Loader BG Color **/
        display: flex;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        -webkit-box-pack: center;
        -ms-flex-pack: center;
        justify-content: center;
        width: 100px;
        height: 100px;
        margin: 130px 0;
        -webkit-perspective: 780px;
        perspective: 780px;
        opacity: 1;
        /* Initially visible */
        transition: opacity 0.5s ease;
        /* Smooth transition for opacity */
    }

    /* Hide loading container when opacity is 0 */
    .loader.hide {
        opacity: 0;
        pointer-events: none;
        /* Disable pointer events when hidden */
    }


    .loader-text {
        font-family: serif;
        font-style: italic;
        letter-spacing: 1.5px;
        font-size: 20px;
        font-weight: bold;
        color: #cecece;
        /** Color of "Loading" text **/
        z-index: 10;
        /** Show on top **/
        /*display: none;*/
        /** Remove or Show "Loading" text **/

    }

    .load-inner {
        position: absolute;
        width: 100%;
        height: 100%;
        -webkit-box-sizing: border-box;
        box-sizing: border-box;
        border-radius: 50%;
    }

    .load-inner.load-one {
        left: 0%;
        top: 0%;
        border-bottom: 3px solid #5c5edc;
        -webkit-animation: rotate1 1.15s linear infinite;
        animation: rotate1 1.15s linear infinite;
    }

    .load-inner.load-two {
        right: 0%;
        top: 0%;
        border-right: 3px solid #9147ff;
        -webkit-animation: rotate2 10.15s 10.1s linear infinite;
        animation: rotate2 1.15s 0.1s linear infinite;
    }

    .load-inner.load-three {
        right: 0%;
        bottom: 0%;
        border-top: 3px solid #3b82f6;
        -webkit-animation: rotate3 10.15s 10.15s linear infinite;
        animation: rotate3 1.15s 0.15s linear infinite;
    }

    #content {
        opacity: 0;
        /* Initially hidden */
        transition: opacity 1.5s ease;
        /* Smooth transition for opacity */
    }

    /* Show content with fade-in effect */
    #content.show {
        opacity: 1;
        transition: opacity 1.5s ease;
        color: #EEEEEE;
        align-content: center;
    }


    @-webkit-keyframes rotate1 {
        0% {
            -webkit-transform: rotateX(45deg) rotateY(-45deg) rotateZ(0deg);
            transform: rotateX(45deg) rotateY(-45deg) rotateZ(0deg);
        }

        100% {
            -webkit-transform: rotateX(45deg) rotateY(-45deg) rotateZ(360deg);
            transform: rotateX(45deg) rotateY(-45deg) rotateZ(360deg);
        }
    }

    @keyframes rotate1 {
        0% {
            -webkit-transform: rotateX(45deg) rotateY(-45deg) rotateZ(0deg);
            transform: rotateX(45deg) rotateY(-45deg) rotateZ(0deg);
        }

        100% {
            -webkit-transform: rotateX(45deg) rotateY(-45deg) rotateZ(360deg);
            transform: rotateX(45deg) rotateY(-45deg) rotateZ(360deg);
        }
    }

    @-webkit-keyframes rotate2 {
        0% {
            -webkit-transform: rotateX(45deg) rotateY(45deg) rotateZ(0deg);
            transform: rotateX(45deg) rotateY(45deg) rotateZ(0deg);
        }

        100% {
            -webkit-transform: rotateX(45deg) rotateY(45deg) rotateZ(360deg);
            transform: rotateX(45deg) rotateY(45deg) rotateZ(360deg);
        }
    }

    @keyframes rotate2 {
        0% {
            -webkit-transform: rotateX(45deg) rotateY(45deg) rotateZ(0deg);
            transform: rotateX(45deg) rotateY(45deg) rotateZ(0deg);
        }

        100% {
            -webkit-transform: rotateX(45deg) rotateY(45deg) rotateZ(360deg);
            transform: rotateX(45deg) rotateY(45deg) rotateZ(360deg);
        }
    }

    @-webkit-keyframes rotate3 {
        0% {
            -webkit-transform: rotateX(-60deg) rotateY(0deg) rotateZ(0deg);
            transform: rotateX(-60deg) rotateY(0deg) rotateZ(0deg);
        }

        100% {
            -webkit-transform: rotateX(-60deg) rotateY(0deg) rotateZ(360deg);
            transform: rotateX(-60deg) rotateY(0deg) rotateZ(360deg);
        }
    }

    @keyframes rotate3 {
        0% {
            -webkit-transform: rotateX(-60deg) rotateY(0deg) rotateZ(0deg);
            transform: rotateX(-60deg) rotateY(0deg) rotateZ(0deg);
        }

        100% {
            -webkit-transform: rotateX(-60deg) rotateY(0deg) rotateZ(360deg);
            transform: rotateX(-60deg) rotateY(0deg) rotateZ(360deg);
        }
    }

    .swal2-popup {
        opacity: 0;
        transform: translateY(-100px);
        transition: opacity 0.5s, transform 0.5s;
    }

    .swal2-popup.show {
        opacity: 1;
        transform: translateY(0);
    }

    .swal2-popup.fadeout {
        opacity: 0;
        transform: translateY(100px);
        transition: opacity 0.5s, transform 0.5s;
    }

    /* Custom styles for decreasing the height */
    .custom-swal {
        padding: 10px !important;
        /* Decrease padding to reduce overall height */
    }

    .custom-swal .swal2-title {
        font-size: 18px !important;
        /* Adjust title font size */
        margin-bottom: 5px !important;
        /* Reduce space below title */
    }

    .custom-swal .swal2-content {
        font-size: 14px !important;
        /* Adjust content font size */
        margin: 5px 0 !important;
        /* Reduce content margins */
    }

    .custom-swal .swal2-actions {
        margin-top: 10px !important;
        /* Reduce space above the buttons */
    }

    .custom-swal .swal2-confirm {
        padding: 5px 10px !important;
        /* Reduce button padding */
        font-size: 14px !important;
        /* Adjust button font size */
    }
</style>

<body>

    <!-- Spinner Start -->
    <!-- <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="loader" style="width: 3rem; height: 3rem;" role="status">
            
        </div>
    </div> -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <!-- <div class="loader" style="width: 3rem; height: 3rem;" role="status"></div> -->
        <div class="loader">
            <div class="load-inner load-one"></div>
            <div class="load-inner load-two"></div>
            <div class="load-inner load-three"></div>
            <img src="/assets/logo/Blogo.png" alt="Loading..." class="loader-image" />
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Social Media Button Start -->
    <div class="floating_btn">
        <a target="_blank" href="https://wa.me/1234567890?text=Hello%20there!">
            <div class="contact_icon">
                <i class="fab fa-whatsapp my-float"></i>
            </div>
        </a>
    </div>
    <div class="pfloating_btn">
        <a target="_blank" href="tel:919876543210">
            <div class="contact_icons">
                <i class="fa fa-phone my-float"></i>
            </div>
        </a>
    </div>
    <!-- Social Media Button End -->

    <!-- Sticky Bar Start -->
    <div class="icon-bar">
        <a href="#" class="get-quote" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">Get
            Quote</a>
    </div>
    <!-- Sticky Bar End -->

    @include('layouts.header')

    <div class="home">
        @yield('home')
    </div>

    <div class="about">
        @yield('about')
    </div>

    <div class="service">
        @yield('service')
    </div>

    <div class="calibration">
        @yield('calibration')
    </div>

    <div class="R&D">
        @yield('R&D')
    </div>

    <div class="document">
        @yield('document')
    </div>

    <div class="product">
        @yield('product')
    </div>

    <div class="product_view">
        @yield('product_view')
    </div>

    @include('layouts.footer')
    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/lib/wow/wow.min.js"></script>
    <script src="/assets/lib/easing/easing.min.js"></script>
    <script src="/assets/lib/waypoints/waypoints.min.js"></script>
    <script src="/assets/lib/counterup/counterup.min.js"></script>
    <script src="/assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="/assets/lib/lightbox/js/lightbox.min.js"></script>


    <!-- Template Javascript -->
    <script src="/assets/js/main.js"></script>
    <script src="/assets/js/divider.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.3/dist/sweetalert2.all.min.js"></script>

    <script>
        // Wait until document is fully loaded
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                // Display success alert with custom thumbs-up icon
                Swal.fire({
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    background: '#dff0d8',  // Light green background for success
                    customClass: {
                        popup: 'custom-swal'  // Apply custom class for reduced height
                    },
                    showClass: {
                        popup: 'show'
                    },
                    hideClass: {
                        popup: 'fadeout'
                    }
                });

            @elseif(session('error'))
                // Display error alert with default icon or any other custom settings
                Swal.fire({
                    title: 'Error!',
                    text: '{{ session('error') }}',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    background: '#f2dede',  // Light red background for error
                    customClass: {
                        popup: 'custom-swal'  // Apply custom class for reduced height
                    },
                    showClass: {
                        popup: 'show'
                    },
                    hideClass: {
                        popup: 'fadeout'
                    }
                });
            @endif

            // Handle click on OK to fade out
            document.addEventListener('click', function (event) {
                if (event.target.classList.contains('swal2-confirm')) {
                    Swal.getPopup().classList.add('fadeout');
                }
            });
        });
    </script>
    <!-- <script>
        @if(session('success'))
            Swal.fire({
                title: 'Custom animation with Animate.css',
                text: '{{session('success')}}',
                icon: 'success',
                confirmButtonText: 'OK'
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            });
        @elseif(session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonText: 'OK'
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            });
        @endif
    </script> -->
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                document.querySelector('.loader').classList.add('hide');
                // Show content
                document.getElementById('content').classList.add('show');
            }, 2000);
        });
    </script>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    @yield('script')
</body>

</html>