@extends('layouts.app')
@section('document')

<!-- Document Start -->
<div class="container-fluid faq py-5 bg-light">
    <div class="container">
        <div class="text-center mx-auto pb-5 wow fadeInDown" data-wow-delay="0.1s" style="max-width: 800px;">
            <h1 class="display-4">Download Product Brochure</h1>
        </div>
            <div class="row mb-5">
                <div class="col-lg-3  wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card" style="align-items: center; filter: drop-shadow(2px 2px 4px rgb(3, 140, 39));">
                        <div class="card-body">
                            <div class="icon mb-2">
                                <i class="fas fa-file-pdf" style="font-size: 250px; color: lightblue; filter: drop-shadow(2px 2px 2px red);"></i>
                                <div class="title mb-2 mt-2"><h4>Product List</h4></div>
                                <div class="doc">
                                    <a href="{{ asset('pdf/product-list.pdf') }}" download="sample-document.pdf"
                                        class="doc-link btn btn-primary">&nbsp;<i class="fas fa-download"></i> &nbsp;&nbsp;Download</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3  wow fadeInUp" data-wow-delay="0.3s">
                    <div class="card" style="align-items: center; filter: drop-shadow(2px 2px 4px rgb(3, 140, 39));">
                        <div class="card-body">
                            <div class="icon mb-2">
                                <i class="fas fa-file-pdf" style="font-size: 250px; color: lightblue; filter: drop-shadow(2px 2px 2px red);"></i>
                                <div class="title mb-2 mt-2"><h4>Product List</h4></div>
                                <div class="doc">
                                    <a href="{{ asset('pdf/product-list.pdf') }}" download="sample-document.pdf"
                                        class="doc-link btn btn-primary">&nbsp;<i class="fas fa-download"></i> &nbsp;&nbsp;Download</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3  wow fadeInUp" data-wow-delay="0.5s">
                    <div class="card" style="align-items: center; filter: drop-shadow(2px 2px 4px rgb(3, 140, 39));">
                        <div class="card-body">
                            <div class="icon mb-2">
                                <i class="fas fa-file-pdf" style="font-size: 250px; color: lightblue; filter: drop-shadow(2px 2px 2px red);"></i>
                                <div class="title mb-2 mt-2"><h4>Product List</h4></div>
                                <div class="doc">
                                    <a href="{{ asset('pdf/product-list.pdf') }}" download="sample-document.pdf"
                                        class="doc-link btn btn-primary">&nbsp;<i class="fas fa-download"></i> &nbsp;&nbsp;Download</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3  wow fadeInUp" data-wow-delay="0.7s">
                    <div class="card" style="align-items: center; filter: drop-shadow(2px 2px 4px rgb(3, 140, 39));">
                        <div class="card-body">
                            <div class="icon mb-2">
                                <i class="fas fa-file-pdf" style="font-size: 250px; color: lightblue; filter: drop-shadow(2px 2px 2px red);"></i>
                                <div class="title mb-2 mt-2"><h4>Product List</h4></div>
                                <div class="doc">
                                    <a href="{{ asset('pdf/product-list.pdf') }}" download="sample-document.pdf"
                                        class="doc-link btn btn-primary">&nbsp;<i class="fas fa-download"></i> &nbsp;&nbsp;Download</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Document End -->

    @endsection