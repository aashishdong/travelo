<div class="site-breadcrumb" style="background: url('{{ asset('assets/website/img/breadcrumb/01.jpg') }}')">

    <div class="container">
        <h2 class="breadcrumb-title">Flight Single</h2>
        <ul class="breadcrumb-menu">
            <li><a href="index.html">Home</a></li>
            <li class="active">Flight Single</li>
        </ul>
    </div>
</div>
<div class="hotel-single py-120">
    <div class="container">
        <div class="listing-wrapper">
            <div class="row">
                <div class="col-lg-8">
                    <div class="listing-content">
                        <div class="listing-slider owl-carousel owl-theme owl-loaded owl-drag">
                            <div class="owl-nav"><button type="button" role="presentation" class="owl-prev"><i
                                        class="far fa-long-arrow-left"></i></button><button type="button"
                                    role="presentation" class="owl-next"><i
                                        class="far fa-long-arrow-right"></i></button></div>
                            <div class="owl-dots disabled"></div>
                        </div>
                        <div class="listing-header">
                            <div class="listing-header-info">
                                <img src="{{ asset('storage/' . $cs->image) }}" alt="thumb">

                                <h4 class="listing-title">{{ $cs->title }}</h4>
                                <p class="listing-stop">One Way Trip <span class="badge">1 Stop</span></p>
                            </div>
                            <div class="listing-rate">
                                <span class="badge"><i class="far fa-star"></i> 5.0</span>
                                <span class="listing-rate-type">Excellent</span>
                                <span class="listing-rate-review">(2.5k Reviews)</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
