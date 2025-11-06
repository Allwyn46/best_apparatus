@extends('layouts.app')
@section('calibration')

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="bg-breadcrumb-single"></div>
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Research & Development</h4>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item"><i class="bi bi-arrow-right" style="color: aliceblue;"></i></li>
            <li class="breadcrumb-item active text-primary">R & D</li>
        </ol>
    </div>
</div>
<!-- Header End -->

<!-- product Start -->
<div class="container-fluid faq pb-5 mt-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h4 class="text-primary">Research & Development</h4>
            <h1 class="display-4">Our Research and Development efforts focus on improving our product</h1>
        </div>

        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="R&D">
                <h1 class="display-4 mb-5">Research & Development</h1>
                    <p class="mb-3" style="text-align: justify;"><b>At Best Apparattus</b>, our Research and Development (R&D)
                        department is committed to
                        driving innovation in safety products using the latest advancements in technology. We focus on
                        enhancing product durability, reliability, and overall protection to meet the highest industry
                        standards.</p>
                    <p class="mb-3" style="text-align: justify;">our Research and Development (R&D)
                        department is dedicated to innovating and improving safety products to meet the highest industry
                        standards. We focus on the latest technologies and methodologies to enhance the reliability,
                        durability, and effectiveness of our products. Our R&D efforts involve rigorous testing,
                        prototype development, and real-world simulations to ensure that every safety device we
                        manufacture offers optimal protection.</p>
                    <p class="mb-3" style="text-align: justify;">By continuously exploring new materials, designs, and
                        manufacturing processes, we aim to deliver cutting-edge solutions that address the evolving
                        needs of our customers and industries worldwide.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="faq-img RotateMoveRight rounded">
                    <img src="/assets/img/r&d.jpg" class="img-fluid rounded w-100" alt="Image">
                    <!-- <a class="faq-btn btn btn-primary rounded-pill text-white py-3 px-5" href="#">Read More Q & A <i
                            class="fas fa-arrow-right ms-2"></i></a> -->
                </div>
            </div>
        </div>

    </div>
</div>
<!-- product End -->
@endsection