<div class="dtl-captab clearfix">
    <div id="myHeader">
        <div class="tabs-detail">
            <div class="container">
                <div class="row">
                    <div class="nav nav-tabs navtabs" id="nav-tab" role="tablist">
                        @if ($singledata->over_view)

                        <a class="nav-link active tab-1" id="nav-home-tab" data-bs-toggle="tab" href="#tab-1"
                            type="button" role="tab" aria-controls="nav-home" aria-selected="true">
                            <span><i class="fa fa-eye"></i></span> Overview
                        </a>
                        @endif

                        <a class="nav-link tab-2" id="nav-profile-tab" data-bs-toggle="tab" href="#tab-2"
                            type="button" role="tab" aria-controls="nav-profile" aria-selected="false">
                            <span><i class="fa fa-clock"></i></span> Itinerary
                        </a>
                        @if (count($date) > 0)
                            <a class="nav-link tab-3" id="nav-trekking-tab" data-bs-toggle="tab" href="#tab-3"
                                type="button" role="tab" aria-controls="nav-trekking" aria-selected="false">
                                <span><i class="fa fa-calendar-alt"></i></span> Price & Costs
                            </a>
                        @endif
                        <a class="nav-link tab-4" id="nav-contact-tab" data-bs-toggle="tab" href="#tab-4"
                            type="button" role="tab" aria-controls="nav-contact" aria-selected="false">
                            <span><i class="fa fa-tag"></i></span> Inclusions
                        </a>
                        @if ($singledata->useful_information)
                            <a class="nav-link tab-5" id="nav-eup-tab" data-bs-toggle="tab" href="#tab-5"
                                type="button" role="tab" aria-controls="nav-eup" aria-selected="false">
                                <span><i class="fa fa-comment"></i></span> Details
                            </a>
                        @endif
                        @if (isset($faq[0]) && !empty($faq[0]))
                        <a class="nav-link tab-6" id="nav-tour-tab" data-bs-toggle="tab" href="#tab-6"
                            type="button" role="tab" aria-controls="nav-tour" aria-selected="false">
                            <span><i class="fa fa-question-circle"></i></span> FAQ
                        </a>
                        @endif
                        @if ($singledata->map_image)
                            <a class="nav-link tab-7" id="nav-eup-tab" data-bs-toggle="tab" href="#tab-7"
                                type="button" role="tab" aria-controls="nav-eup" aria-selected="false">
                                <span><i class="bi bi-signpost-2"></i></span> Map
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>