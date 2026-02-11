<!-- <section class='reviews-section'>
    <div class='purple-circles-3 purple-circles-buttom'>
        <img src='assets/images/purple-circle-3.png' alt=''>
    </div>
    <div class='container'>
        <div class='reviews-contents row'>
            <div class='reviews-slider-wrapper offset-lg-1 col-lg-7'>
                <div class='reviews-title'>
                    <div class='section-title'>
                        <h2>Reviews</h2>
                    </div>

                </div>

                <div class='reviews-slider'>
                    @foreach($reviews as $review)
                    <div class='slider-contents'>
                        <div class='review-image'>
                            <img src='{{asset("storage/").$review->image}}' width="200" height="200" >

                        </div>
                        <div class='review-details'>
                            @php
                            $later_string = strip_tags(substr($review->description,348));
                            @endphp
                            <p>{{strip_tags(substr($review->description, 0, 348))}}<em class="remaining" style="display:none">{!!$later_string!!}</em><pre></pre>
                                @if(!empty($later_string))
                               
                                <em class="readmoreorless">Readmore</em>
                                @endif
                            </p>
                            <div class='rating-images'>
                                <ul>
                                @for($i=0;$i<$review->rating;$i++)
                                    <li><img src='{{ asset("assets/images/full-star.svg") }}' alt=''></li>
                                @endfor
                                @for($j=$i;$j < 5;$j++)
                                <li><img src='{{ asset("assets/images/half-star.svg") }}' alt=''></li>
                                @endfor
                                </ul>
                            </div>

                            <span>{{$review->name}}</span>
                            <div class='post'>
                                <p>{{$review->designation}}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                   
                 

                </div>
            </div>

            <div class="col-lg-3 col-md-4">
                <div id="TA_selfserveprop656" class="TA_selfserveprop"><ul id="xqQmyfgPw51" class="TA_links 4014UAoo"><li id="HXxl8aDhW" class="i5UaaEz"><a target="_blank" href="https://www.tripadvisor.com/"><img src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%200%200'%3E%3C/svg%3E" alt="TripAdvisor" data-lazy-src="https://www.tripadvisor.com/img/cdsi/img2/branding/150_logo-11900-2.png"/><noscript><img src="https://www.tripadvisor.com/img/cdsi/img2/branding/150_logo-11900-2.png" alt="TripAdvisor"/></noscript></a></li></ul></div><script async src="https://www.jscache.com/wejs?wtype=selfserveprop&amp;uniq=656&amp;locationId=13869511&amp;lang=en_US&amp;rating=true&amp;nreviews=3&amp;writereviewlink=true&amp;popIdx=false&amp;iswide=false&amp;border=true&amp;display_version=2" data-loadtrk onload="this.loadtrk=true"></script>		
                </div>
            </div>
        </div>

    </div>

</section> -->

<section class='reviews-section'>
    <div class='purple-circles-3 purple-circles-buttom'>
        <img src='assets/images/purple-circle-3.png' alt=''>
    </div>
    <div class='container'>
        <div class='reviews-contents row'>
            <div class='reviews-slider-wrapper  col-lg-8'>
                <div class='reviews-title'>
                    <div class='section-title'>
                        <h2>Reviews</h2>
                    </div>

                </div>



                <div class='reviews-slider'>
                @foreach($reviews as $review)
                    <div class='slider-contents'>
                        <div class='review-image'>
                            <img src='{{asset("storage/").$review->image}}' alt='image'>

                        </div>
                        <div class='review-details'>
                           @php
                            $later_string = strip_tags(substr($review->description,348));
                            @endphp
                            <p>{{strip_tags(substr($review->description, 0, 348))}}<em class="remaining" style="display:none">{!!$later_string!!}</em><pre></pre>
                                @if(!empty($later_string))
                               
                                <em class="readmoreorless">Readmore</em>
                                @endif
                            </p>
                            <div class='rating-images'>
                                <ul>
                                @for($i=0;$i<$review->rating;$i++)
                                    <li><img src='{{ asset("assets/images/full-star.svg") }}' alt=''></li>
                                @endfor
                                @for($j=$i;$j < 5;$j++)
                                <li><img src='{{ asset("assets/images/half-star.svg") }}' alt=''></li>
                                @endfor

                                </ul>
                            </div>

                            <span>{{$review->name}}</span>
                            <div class='post'>
                                <p>{{$review->designation}}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                </div>
            </div>

            <div class='company-review col-lg-4'>
                
                <div id="TA_selfserveprop656" class="TA_selfserveprop company-logo"><ul id="xqQmyfgPw51" class="TA_links 4014UAoo"><li id="HXxl8aDhW" class="i5UaaEz"><a target="_blank" href="https://www.tripadvisor.com/"><img src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%200%200'%3E%3C/svg%3E" alt="TripAdvisor" data-lazy-src="https://www.tripadvisor.com/img/cdsi/img2/branding/150_logo-11900-2.png"/><noscript><img src="https://www.tripadvisor.com/img/cdsi/img2/branding/150_logo-11900-2.png" alt="TripAdvisor"/></noscript></a></li></ul></div><script async src="https://www.jscache.com/wejs?wtype=selfserveprop&amp;uniq=656&amp;locationId=13869511&amp;lang=en_US&amp;rating=true&amp;nreviews=3&amp;writereviewlink=true&amp;popIdx=false&amp;iswide=false&amp;border=true&amp;display_version=2" data-loadtrk onload="this.loadtrk=true"></script>		
                
                </div>

            </div>
        </div>

    </div>

</section>

@push('scripts')
    <script>
        $('.readmoreorless').click(function(){
            // var remaining = @php echo json_encode($later_string); @endphp;
           
            $(this).closest('div').find('.remaining').toggle();
            var text = $(this).html() == 'Readmore' ? 'Readless' : 'Readmore';
          
            $(this).text(text);
           
        })
    </script>
@endpush