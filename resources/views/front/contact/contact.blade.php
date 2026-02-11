@extends('front.layouts.app')
@section('title', 'Contact Us')
@section('content')
    <section>
        <div class="parallax inner-header" data-bg-img="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg)"
            style="background-image:url(./assets/gravity/assets/banner/nepal-banner.jpg);">
            <div class="container">
                <h2 class="title-breadcrumb">Contact us</h2>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact us</li>
                </ol>
            </nav>
        </div>
        <div class="underline"></div>
    </section>
    <main class="all-section pt-20 ">
        <div class="container">
            <div class="contact-content">
                <div class="mt-30">
                    <div class="title-widget">
                        <h6>Talk to us</h6>
                        <h1 class="font-40">Contact Us</h1>
                    </div>
                    <p>
                        {!! settingsdata('contact_description') !!}


                    </p>
                </div>
            </div>
            {{-- @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session()->get('message') }}
                </div>
            @endif --}}
            <div class="cont-form">
                <div class="row">
                    <div class="col-12 col-sm-7 col-md-7">
                        <div class="mt-20">
                            <div class="title-widget">
                                <h1 class="font-28">Drop us a message</h1>
                            </div>
                            <form action="{{ route('contact.store') }}" method="post">
                                @csrf
                                <div class="form-floating mt-20">
                                    <input type="text" class="form-control" name="fullname" id="contactname"
                                        placeholder="Full Name">
                                    <label for="floatingInputGroup1">Full Name</label>
                                </div>
                                <div class="form-floating mt-20">
                                    <input type="text" class="form-control" name="email" id="contactemail"
                                        placeholder="Email">
                                    <label for="floatingInputGroup1">Email</label>
                                </div>
                                <div class="form-floating mt-20">
                                    <input type="text" class="form-control" name="phone" id="contactphone"
                                        placeholder="Phone">
                                    <label for="floatingInputGroup1">Phone</label>
                                </div>
                                <div class="form-floating mt-20">
                                    <input type="text" class="form-control" name="address" id="contactaddress"
                                        placeholder="Address">
                                    <label for="floatingInputGroup1">Address</label>
                                </div>
                                <div class="form-floating mt-20">
                                    <textarea class="form-control" name="comments" placeholder="Leave a comment here" id="contactcomment"
                                        style="height: 100px"></textarea>
                                    <label for="floatingTextarea2">Comments</label>
                                </div>
                                <button type="submit" class="btn btn-button get-btn w-100 mt-20 rounded-3">Sumit
                                    Message</button>
                            </form>

                        </div>

                    </div>
                    <div class="col-12 col-sm-5 col-md-5">
                        <div class="bg-green pt-30 pb-30 px-3 mt-20">

                            <div class="title-widget">
                                <h1 class="font-28 text-white">Get in touch</h1>
                            </div>

                            <div class="contact-info clearfix mt-2">
                                <div class="cnt-icon"> <i class="bi bi-geo-alt"></i> </div>
                                <div class="cont-dtl">
                                    {{ settingsdata('address') }}
                                </div>
                            </div>
                            <div class="contact-info clearfix mt-2">
                                <div class="cnt-icon"> <i class="bi bi-telephone"></i> </div>
                                <div class="cont-dtl">

                                    {{ settingsdata('phone') }}
                                </div>
                            </div>
                            <div class="contact-info clearfix mt-2">
                                <div class="cnt-icon"> <i class="bi bi-envelope"></i> </div>
                                <div class="cont-dtl">
                                    {{ settingsdata('email') }}
                                </div>
                            </div>
                        </div>
                        <div class="map-holder mt-30">
                            <iframe
                            src=" {{ settingsdata('map_url') }}"
                                {{-- src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.0007593210507!2d85.30742305124596!3d27.717262831577212!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18e348e43877%3A0x7d5341b49ab4aa96!2sKathmandu%20Garden%20Home!5e0!3m2!1sen!2snp!4v1662118180144!5m2!1sen!2snp" --}}
                                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      
    @stop
