@if (count($singledata->multiple_images) > 0)
<section class="dtlgalery pb-50">
    <div class="container">
        <div class="details_gallery">
            <h3 class="tt-title font-32 text-center mb-20">Gallery</h3>

            <div class="gallery-slider owl-carousel owl-theme">
                @foreach ($singledata->multiple_images as $multi_img)
                    <div class="content-wrap mb-3">
                        <div class="images-holder">
                            <a class="spotlight content-image popular-img" href="{{ asset('storage/' . $multi_img->image_path) }}">
                                <img src="{{ asset('storage/' . $multi_img->image_path) }}" class="img-fluid"
                                    alt="...">
                            </a>
                            <figcaption class="content-holder">
                                <h3 class="title-text text-center text-uppercase font-20">{{ $singledata->title }}
                                </h3>
                            </figcaption>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>
    </div>
</section>
@endif


