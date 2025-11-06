@extends('layouts.app')
@section('home')

<!-- Modal Search Start -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content rounded-0">
            <div class="modal-header">
                <h4 class="modal-title mb-0" id="exampleModalLabel">Search by keyword</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex align-items-center">
                <div class="input-group w-75 mx-auto d-flex">
                    <input type="search" class="form-control p-3" placeholder="keywords"
                        aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Search End -->

<!-- Carousel Start -->
<div class="header-carousel owl-carousel">
    <div class="header-carousel-item">
        <div class="header-carousel-item-img-1">
            <img src="/assets/img/banner-1.jpg" class="img-fluid w-100" alt="Image">
        </div>
        <div class="carousel-caption">
            <div class="carousel-caption-inner text-start p-3">
                <h1 class="display-1 text-capitalize text-white mb-4 fadeInUp animate__animated"
                    data-animation="fadeInUp" data-delay="1.3s" style="animation-delay: 1.3s;">Fabric Busting Strength
                    Tester.</h1>
                <p class="mb-5 fs-5 fadeInUp animate__animated" data-animation="fadeInUp" data-delay="1.5s"
                    style="animation-delay: 1.5s;">A fabric bursting strength tester measures the force needed to
                    rupture textiles, ensuring durability and quality for various applications.
                </p>
                <a class="btn btn-primary rounded-pill py-3 px-5 mb-4 me-4 fadeInUp animate__animated"
                    data-animation="fadeInUp" data-delay="1.5s" style="animation-delay: 1.7s;" href="{{url('contact')}}">Get Quote</a>
                    
            </div>
        </div>
    </div>
    <div class="header-carousel-item mx-auto">
        <div class="header-carousel-item-img-2">
            <img src="/assets/img/banner-2.jpg" class="img-fluid w-100" alt="Image">
        </div>
        <div class="carousel-caption">
            <div class="carousel-caption-inner text-center p-3">
                <h1 class="display-1 text-capitalize text-white mb-4">Fabric Busting Strength
                    Tester.</h1>
                <p class="mb-5 fs-5">A fabric bursting strength tester measures the force needed to
                    rupture textiles, ensuring durability and quality for various applications.
                </p>
                <a class="btn btn-primary rounded-pill py-3 px-5 mb-4 me-4" href="{{url('contact')}}">Get Quote</a>
            </div>
        </div>
    </div>
    <div class="header-carousel-item">
        <div class="header-carousel-item-img-3">
            <img src="/assets/img/banner-3.jpg" class="img-fluid w-100" alt="Image">
        </div>
        <div class="carousel-caption">
            <div class="carousel-caption-inner text-end p-3">
                <h1 class="display-1 text-capitalize text-white mb-4">Fabric Busting Strength
                    Tester.</h1>
                <p class="mb-5 fs-5">A fabric bursting strength tester measures the force needed to
                    rupture textiles, ensuring durability and quality for various applications.
                </p>
                <a class="btn btn-primary rounded-pill py-3 px-5 mb-4 me-4" href="{{url('contact')}}">Get Quote</a>
            </div>
        </div>
    </div>
</div>
<!-- Carousel End -->

<!-- About Start -->
<div class="container-fluid about bg-light py-5">
    <div class="container-fluid py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-8 col-xl-8 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="about-img">
                    <img src="/assets/img/A1.jpg" class="img-fluid w-100 rounded-bottom" alt="Image">
                </div>
            </div>
            <div class="col-lg-4 col-xl-4 wow fadeInRight" data-wow-delay="0.3s">
                <h4 class="text-primary">About Us</h4>
                <h1 class="display-5 mb-4">An Exceptionally Unique Experience Tailored To You.</h1>
                <p class="text ps-4 mb-4">Best Aparrattus has been a Major presence in Lab Testing Equipments of
                    technological leadership, achieved through own manufacturing and tie-ups with international
                    technology leaders and through vigorous in-house methods and highly R&D(Research and Development)
                    focused.
                </p>
                <p class="text ps-4 mb-4">Best Aparrattus has been a Major presence in Lab Testing Equipments of
                    technological leadership, achieved through own manufacturing and tie-ups with international
                    technology leaders and through vigorous in-house methods and highly R&D(Research and Development)
                    focused.
                </p>
                
                <div class="row g-4 text-center align-items-center justify-content-center">
                    <div class="col-sm-4">
                        <div class="bg-primary rounded p-4">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="counter-value fs-1 fw-bold text-dark" data-toggle="counter-up">32</span>
                                <h4 class="text-dark fs-1 mb-0" style="font-weight: 600; font-size: 25px;">k+</h4>
                            </div>
                            <div class="w-100 d-flex align-items-center justify-content-center">
                                <p class="text-white mb-0">Project Complete</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="bg-dark rounded p-4">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="counter-value fs-1 fw-bold text-white" data-toggle="counter-up">21</span>
                                <h4 class="text-white fs-1 mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
                            </div>
                            <div class="w-100 d-flex align-items-center justify-content-center">
                                <p class="mb-0">Years Of Experience</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="bg-primary rounded p-4">
                            <div class="d-flex align-items-center justify-content-center">
                                <span class="counter-value fs-1 fw-bold text-dark" data-toggle="counter-up">97</span>
                                <h4 class="text-dark fs-1 mb-0" style="font-weight: 600; font-size: 25px;">+</h4>
                            </div>
                            <div class="w-100 d-flex align-items-center justify-content-center">
                                <p class="text-white mb-0">Team Members</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <a class="btn btn-primary rounded-pill py-3 px-5 mb-4 me-4" style="margin-top: 30px;"
                        href="#">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- product Start -->
<div class="container-fluid blog pb-5 mt-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h4 class="text-primary">Our Products</h4>
            <h1 class="display-4">Our Best And High Quality Products</h1>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Snap Test Equipment</h4>
                        <!-- <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">On</span> Mar 14, 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">By</span> Mark D. Brock</p>
                        </div> -->
                    </div>
                    <div class="project-img">
                        <img src="/assets/img/blog-1.jpg" class="img-fluid w-100 rounded" alt="Image">
                        <div class="blog-plus-icon">
                            <a href="/assets/img/blog-1.jpg" data-lightbox="blog-1"></a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a class="h5">Reliable snap test equipment for efficient and accurate product testing.</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{url('contact')}}">Enquire Now</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Color Fastners</h4>
                        <!-- <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">On</span> Mar 14, 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">By</span> Mark D. Brock</p>
                        </div> -->
                    </div>
                    <div class="project-img">
                        <img src="/assets/img/blog-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                        <div class="blog-plus-icon">
                            <a href="/assets/img/blog-2.jpg" data-lightbox="blog-2"></a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a class="h5">Vibrant and durable fasteners designed for lasting color retention.</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{url('contact')}}">Enquire Now</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Spirallity Test</h4>
                        <!-- <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">On</span> Mar 14, 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">By</span> Mark D. Brock</p>
                        </div> -->
                    </div>
                    <div class="project-img">
                        <img src="/assets/img/blog-3.jpg" class="img-fluid w-100 rounded" alt="Image">
                        <div class="blog-plus-icon">
                            <a href="/assets/img/blog-3.jpg" data-lightbox="blog-3"></a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a class="h5">Spirallity Test evaluates product safety and performance for reliability.</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{url('contact')}}">Enquire Now</a>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-3 justify-content-center">
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Yarn Test</h4>
                        <!-- <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">On</span> Mar 14, 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">By</span> Mark D. Brock</p>
                        </div> -->
                    </div>
                    <div class="project-img">
                        <img src="/assets/img/blog-1.jpg" class="img-fluid w-100 rounded" alt="Image">
                        <div class="blog-plus-icon">
                            <a href="/assets/img/blog-1.jpg" data-lightbox="blog-1"></a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a class="h5">Evaluating yarn strength and quality through rigorous testing methods.</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{url('contact')}}">Enquire Now</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Consumables</h4>
                        <!-- <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">On</span> Mar 14, 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">By</span> Mark D. Brock</p>
                        </div> -->
                    </div>
                    <div class="project-img">
                        <img src="/assets/img/blog-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                        <div class="blog-plus-icon">
                            <a href="/assets/img/blog-2.jpg" data-lightbox="blog-2"></a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a class="h5">High-quality consumables tailored for enhanced performance and reliability.</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{url('contact')}}">Enquire Now</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="blog-item bg-light rounded p-4" style="background-image: url(img/bg.png);">
                    <div class="mb-4">
                        <h4 class="text-primary mb-2">Instruments</h4>
                        <!-- <div class="d-flex justify-content-between">
                            <p class="mb-0"><span class="text-dark fw-bold">On</span> Mar 14, 2024</p>
                            <p class="mb-0"><span class="text-dark fw-bold">By</span> Mark D. Brock</p>
                        </div> -->
                    </div>
                    <div class="project-img">
                        <img src="/assets/img/blog-3.jpg" class="img-fluid w-100 rounded" alt="Image">
                        <div class="blog-plus-icon">
                            <a href="/assets/img/blog-3.jpg" data-lightbox="blog-3"></a>
                        </div>
                    </div>
                    <div class="my-4">
                        <a class="h5">High-quality instruments designed for accuracy and reliability in testing.</a>
                    </div>
                    <a class="btn btn-primary rounded-pill py-2 px-4" href="{{url('contact')}}">Enquire Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- product End -->

<!-- callibration Start -->
<div class="container-fluid faq py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="pb-5">
                    <h4 class="text-primary">Research and Development</h4>
                    <h1 class="display-4">Innovating safety products through advanced research and testing.</h1>
                    <p style="text-align: justify;">At Best Apparatus, our Research and Development (R&D) team drives innovation in safety products. We focus on enhancing durability and reliability through advanced technologies, rigorous testing, and real-world simulations, ensuring that our products meet the highest industry standards for optimal protection.</p>
                </div>
                <div class="accordion bg-light rounded p-4" id="accordionExample">
                    <div class="accordion-item border-0 mb-4">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button text-dark fs-5 fw-bold rounded-top" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true"
                                aria-controls="collapseTOne"><i class="fa fa-balance-scale"></i>&nbsp;
                                Problem Identification and Concept Development
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <!-- <h5>Calibration ensures that our safety products operate accurately and provide the
                                    intended protection. Regular calibration is crucial to:</h5> -->
                                <p><i class="bi bi-dot"></i>Market Research: Analyze market trends, gather customer feedback, and identify gaps in existing safety products.</p>
                                <p><i class="bi bi-dot"></i>Brainstorming: Generate ideas and outline objectives for new products or improvements.</p>
                                <!-- <p><i class="bi bi-dot"></i>Minimize the risk of malfunction, which could compromise
                                    user safety.</p> -->
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-4">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed text-dark fs-5 fw-bold rounded-top" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo"><i class="bi bi-stopwatch"></i>&nbsp;
                                Design and Prototyping
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <!-- <h5>Our products are calibrated at two critical points:</h5> -->
                                <p><i class="bi bi-dot"></i>Research: Investigate new technologies and materials to enhance product performance.</p>
                                <p><i class="bi bi-dot"></i>Prototype Development: Create functional prototypes based on detailed designs and specifications.</p>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-4">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed text-dark fs-5 fw-bold rounded-top" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree"><i class="fa fa-wrench"></i>&nbsp;
                                Testing and Validation
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <!-- <h5>For each type of product, we follow a precise calibration procedure:</h5> -->
                                <p><i class="bi bi-dot"></i>Rigorous Testing: Conduct real-world simulations and safety assessments to evaluate prototype performance.
                                </p>
                                <p><i class="bi bi-dot"></i>User Testing: Collect feedback from users to assess usability and effectiveness.</p>
                                <!-- <p><i class="bi bi-dot"></i>Adjustment: If any discrepancies are detected, fine
                                    adjustments are made to bring the product into the acceptable accuracy range.</p>
                                <p><i class="bi bi-dot"></i>Verification: The product is tested multiple times to ensure
                                    consistent accuracy after calibration.</p> -->
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-4">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed text-dark fs-5 fw-bold rounded-top" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour"><i class="bi bi-file-earmark-check"></i>&nbsp;
                                Final Adjustments and Production Planning
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <!-- <h5>Once calibrated, each product receives a Calibration Certificate, which includes:
                                </h5> -->
                                <p><i class="bi bi-dot"></i>Refinement: Make necessary adjustments based on testing results and feedback.</p>
                                <p><i class="bi bi-dot"></i>Manufacturing Process Design: Plan efficient production processes, select suppliers, and analyze costs.</p>
                                <!-- <p><i class="bi bi-dot"></i>Technician's name and qualifications.</p>
                                <p><i class="bi bi-dot"></i>Calibration results and accuracy data. This certificate
                                    serves as proof that the product is ready for safe use.</p> -->
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 mb-0">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed text-dark fs-5 fw-bold rounded-top" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false"
                                aria-controls="collapseFour"><i class="fa fa-clipboard" aria-hidden="true"></i>&nbsp;
                                Launch and Post-Launch Evaluation
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body my-2">
                                <!-- <h5>Users should ensure that:</h5> -->
                                <p><i class="bi bi-dot"></i>Product Launch: Implement marketing strategies, train support teams, and introduce the product to the market.</p>
                                <p><i class="bi bi-dot"></i>Performance Monitoring: Track product performance, gather customer insights, and use feedback for continuous improvement.</p>
                                <!-- <p><i class="bi bi-dot"></i>Any product showing signs of inaccuracy is immediately
                                    checked and recalibrated.</p> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="faq-img RotateMoveRight rounded">
                    <img src="/assets/img/calli.jpg" class="img-fluid rounded w-100" alt="Image">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- callibration End -->

<!-- Project Start -->
<div class="container-fluid project">
    <div class="container">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h4 class="text-primary mt-5">Other Services</h4>
            <h1 class="display-4">Explore Our Featured Services</h1>
        </div>
        <div class="project-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">
            <div class="project-item h-100 wow fadeInUp" data-wow-delay="0.1s">
                <div class="project-img">
                    <img src="/assets/img/techpro.jpg" class="img-fluid w-100 rounded" alt="Image">
                </div>
                <div class="project-content bg-light rounded p-4">
                    <div class="project-content-inner">
                        <div class="project-icon mb-3"><i class="fa fa-laptop-code fa-4x text-primary"></i></div>
                        <p class="h4 text-dark fs-5 mb-3"> TECHNICAL PROGRAM</p>
                        <p style="text-align: justify;">Calibration certificate for Snap Pull-Push
                            gauge and 10 Kg calibration dead weight,
                            With one-day technical training programme,
                            training certificate also provided for attended
                            persons.</p>
                    </div>
                </div>
            </div>
            <div class="project-item h-100 wow fadeInUp" data-wow-delay="0.3s">
                <div class="project-img">
                    <img src="/assets/img/r&d.jpg" class="img-fluid w-100 rounded" alt="Image">
                </div>
                <div class="project-content bg-light rounded p-4">
                    <div class="project-content-inner">
                        <div class="project-icon mb-3"><i class="fa fa-flask fa-4x text-primary"></i></div>
                        <p class="h4 text-dark fs-5 mb-3">CALIBRATION</p>
                        <p style="text-align: justify;"><b>Best Apparatus</b> delivers precise, reliable calibration services using advanced technologies, ensuring accurate measurements, compliance, and optimal performance for various industries worldwide.</p>
                    </div>
                </div>
            </div>
            <div class="project-item h-100">
                <div class="project-img">
                    <img src="/assets/img/compliance.jpg" class="img-fluid w-100 rounded" alt="Image">
                </div>
                <div class="project-content bg-light rounded p-4">
                    <div class="project-content-inner">
                        <div class="project-icon mb-3"><i class="fa fa-check-circle fa-4x text-primary"></i></div>
                        <p class="h4 text-dark fs-5 mb-3">COMPLIANCE SOLUTIONS</p>
                        <p style="text-align: justify;"><b>Best Apparatus</b> offers comprehensive compliance solutions,
                            ensuring
                            safety products meet industry standards and regulatory requirements for optimal protection
                            and reliability.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Project End -->
 
@endsection