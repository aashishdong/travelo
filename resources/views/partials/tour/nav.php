<nav id="main-nav"
class="navbar navbar-expand-lg navbar-light bg-light bg-transparent fixed-top wrapper nav-wrap2 fixed-top">


    <!-- <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button> -->
                <div class="collapse navbar-collapse tour-sticky-header" id="navbarSupportedContent">

                    <ul class="navbar-nav nav">
                        <?php 
                        if(!empty($singledata->over_view )){
                         ?>

                         <li class="nav-item ">
                            <a class="nav-link" href="#section-overview">
                                Overview
                            </a>
                        </li>
                    <?php } ?>
                    <li class="nav-item ">
                        <a class="nav-link" href="#review">
                            Reviews
                        </a>
                    </li>
                    <?php
                    $itnery = json_decode($singledata->itineray);

                    $shortcuts = json_decode($singledata->shortcuts);
                    if(!empty($itnery) || !empty($itnery[0]) || !empty($shortcuts->itenery)){
                        ?>
                        <li class="nav-item ">
                            <a class="nav-link" href="#section-itenary">
                                Outline Itinerary
                            </a>
                        </li>


                        <?php
                    }
                    if(!empty($singledata->map_image)){
                        ?>
                        <li class="nav-item ">
                            <a class="nav-link" href="#section-map">
                                Map
                            </a>
                        </li>
                        <?php
                    }

                    $includes = json_decode( $singledata->includes );
                    $excludes = json_decode( $singledata->excludes );

                    $shortcuts = json_decode( $singledata->shortcuts );


                    if(isset($includes[0]) && !empty($includes[0]) || isset($excudes[0]) && !empty($excudes[0]) || !empty($shortcuts->includes) || !empty($shortcuts->excludes)){
                        ?>
                        <li class="nav-item ">
                            <a class="nav-link" href="#section-incExl">
                                Include&Exclude
                            </a>
                        </li>
                    <?php }  

                    $departures = App\Models\Fixeddeparture::where('tour_id',$singledata->id)->get();
                    if(isset($departures[0])){
                      ?>
                      <li class="nav-item ">
                            <a class="nav-link" href="#tripbooking">
                                Dates
                            </a>
                        </li>
                    <?php

                    }
                    $questions = json_decode($singledata->faq);
                    $answer = json_decode($singledata->faq_description);
                    if($questions && count($questions)>0 && !empty($questions[0])){
                        ?>

                        <li class="nav-item ">
                            <a class="nav-link" href="#section-faqs">
                                Some FAQs
                            </a>
                        </li>
                        <?php
                    }
                    if(count($related_products)>0){
                        ?>

                        <li class="nav-item ">
                            <a class="nav-link" href="#section-tours">
                                Related Trips
                            </a>
                        </li>
                    <?php } ?>

            <!--   <li class="nav-item active">
                <a class="nav-link" href="#section-subscribe">
                    Subscribe
                </a>
            </li> -->
        </ul>


        <ul class="tours-btns">
            <li>

                <button type="button " class=" btn btn-warning  " data-toggle="modal" data-target="#exampleModal">
                    Make an Inquiry
                </button>
            </li>
            <li>
                <button class="btn btn-primary"> <a href="#tripbooking">Check
                Availability</a> </button>





            </li>

        </ul>
    </div>

</nav>