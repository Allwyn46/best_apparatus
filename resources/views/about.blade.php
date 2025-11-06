@extends('layouts.app')
@section('home')



<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="bg-breadcrumb-single"></div>
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">About Us</h4>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{url('home')}}">Home</a></li>
            <li class="breadcrumb-item"><i class="bi bi-arrow-right" style="color: aliceblue;"></i></li>
            <li class="breadcrumb-item active text-primary">About</li>
        </ol>
    </div>
</div>
<!-- Header End -->

<!-- About Start -->
<div class="container-fluid faq  py-5">
    <div class="container-fluid py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-8 col-xl-8 wow fadeInLeft" data-wow-delay="0.1s">
            <div class="about-img">
                <img src="/assets/img/A3.jpg" alt="about img" class=" img-fluid w-100 rounded-bottom" />
                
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
                <p class="text ps-4 mb-4">Best Aparattus has been a Major presence in Lab Testing Equipments of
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

<!-- Timeline start -->
<div class="container-fluid about bg-white">
    <div class="container-fluid">
        <div class="row">
            <ul class="timeline">

                <!-- Item 1 -->
                <li>
                    <div class="direction-r">
                        <div class="flag-wrapper">
                            <span class="flag">Freelancer</span>
                            <span class="time-wrapper"><span class="time">2013 - present</span></span>
                        </div>
                        <div class="desc">My current employment. Way better than the position before!</div>
                    </div>
                </li>

                <!-- Item 2 -->
                <li>
                    <div class="direction-l">
                        <div class="flag-wrapper">
                            <span class="flag">Apple Inc.</span>
                            <span class="time-wrapper"><span class="time">2011 - 2013</span></span>
                        </div>
                        <div class="desc">My first employer. All the stuff I've learned and projects I've been working
                            on.</div>
                    </div>
                </li>

                <!-- Item 3 -->
                <li>
                    <div class="direction-r">
                        <div class="flag-wrapper">
                            <span class="flag">Harvard University</span>
                            <span class="time-wrapper"><span class="time">2008 - 2011</span></span>
                        </div>
                        <div class="desc">A description of all the lectures and courses I have taken and my final
                            degree?</div>
                    </div>
                </li>

            </ul>

        </div>
    </div>
</div>
<!-- Timeline end -->
@endsection

