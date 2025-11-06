@extends('layouts.app')
@section('calibration')

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="bg-breadcrumb-single"></div>
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Calibration & Services</h4>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item"><i class="bi bi-arrow-right" style="color: aliceblue;"></i></li>
            <li class="breadcrumb-item active text-primary">Calibration</li>
        </ol>
    </div>
</div>
<!-- Header End -->

<!-- callibration Start -->
<div class="container-fluid faq py-5">
    <div class="container">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h4 class="text-primary">Calibration & Services</h4>
            <h1 class="display-4">Calibration Process for Best Aparattus Safety Products</h1>
        </div>
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="pb-5">
                    <p style="text-align: justify;"><b>At Best Aparattus</b>, safety is our top priority. To ensure the
                        highest standards in the
                        performance of our products, we have established a rigorous calibration process. This ensures
                        that every device and equipment manufactured meets or exceeds industry standards for reliability
                        and precision.</p>
                </div>
                <div class="pb-3 wow fadeInLeft" data-wow-delay="0.3s">
                    <h4 class="cali mb-3"><i class="fa fa-balance-scale "></i>&nbsp;Importance of Calibration</h4>
                    <p><b>Calibration ensures that our safety products operate accurately and provide the
                            intended protection. Regular calibration is crucial to:</b></p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Maintain the accuracy of safety instruments.
                    </p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Ensure compliance with industry regulations and
                        certifications.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Minimize the risk of malfunction, which could
                        compromise
                        user safety.</p>
                </div>
                <div class="pb-3 wow fadeInLeft" data-wow-delay="0.5s">
                    <h4 class="cali mb-3"><i class="bi bi-stopwatch "></i>&nbsp;Calibration Schedule</h4>
                    <p><b>Our products are calibrated at two critical points:</b></p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Before Shipment: Each safety product undergoes
                        calibration
                        before leaving our facility to ensure it meets the prescribed standards.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Regular Maintenance: We recommend recalibration
                        at intervals
                        specified in the product manual to maintain optimal performance over time.</p>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="faq-img RotateMoveRight rounded">
                    <div class="imagess">
                        <img src="/assets/img/calli.jpg" alt="Older Image"
                            class="older-image img-fluid w-100 rounded" />
                        <img src="/assets/img/A1.jpg" alt="Improved Image" class="overlay " />
                        <div class="divider"></div>
                        <div class="handle"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-5 align-items-center">
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="pb-5 mt-5">
                    <h4 class="cali mb-3"><i class="fa fa-wrench "></i>&nbsp;Calibration Procedure</h4>
                    <p><b>For each type of product, we follow a precise calibration procedure:</b></p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Initial Setup: The product is placed in a
                        controlled
                        environment where external factors such as temperature and humidity are monitored.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Reference Check: We use industry-standard
                        reference devices
                        to compare and adjust the measurements from the product being calibrated.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Adjustment: If any discrepancies are detected,
                        fine
                        adjustments are made to bring the product into the acceptable accuracy range.</p>
                    <!-- <p><i class="bi bi-dot" style="font-size: 25px;"></i>Verification: The product is tested multiple times to ensure
                    consistent accuracy after calibration.</p> -->
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="pb-5">
                    <h4 class="cali mb-3"><i class="bi bi-file-earmark-check "></i>&nbsp;Calibration Certification</h4>
                    <p><b>Once calibrated, each product receives a Calibration Certificate, which includes:</b></p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Product model and serial number.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Date of calibration.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Technician's name and qualifications.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Calibration results and accuracy data. This
                        certificate
                        serves as proof that the product is ready for safe use.</p>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="1s">
                <div class="pb-5">
                    <h4 class="cali mb-3"><i class="fa fa-clipboard "></i>&nbsp;User Responsibilities</h4>
                    <p><b>Users should ensure that:</b></p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Products are recalibrated according to the
                        recommended
                        schedule.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Calibration is performed by certified
                        professionals or
                        returned to Best Apparattus for servicing.</p>
                    <p><i class="bi bi-dot" style="font-size: 25px;"></i>Any product showing signs of inaccuracy is
                        immediately
                        checked and recalibrated.</p>
                    <!-- <p><i class="bi bi-dot" style="font-size: 25px;"></i>Calibration results and accuracy data. This certificate
                    serves as proof that the product is ready for safe use.</p> -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- callibration End -->
@endsection