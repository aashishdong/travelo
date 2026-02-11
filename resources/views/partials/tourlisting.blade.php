 @foreach($c_tours as $tours)

 <div class="col-lg-4 col-md-6">
     <div class="tour-img">
         @if(!empty($tours['regular_price']) || $tours['regular_price'] !=0 )
         <div class="perOff">
             {{ number_format((($tours['regular_price'] -$tours['offer_price'])/($tours['regular_price'])) * 100,2) }}%
             Off</div>
         @endif
         <a href="{{ route('singletour',$tours['slug']) }}">
             <img src="{{ getImage($tours['image']) }}" alt="">
         </a>
     </div>
     <div class="tour-body">
         <div class="tb-top">
             <div class="left">
                 <h5 class="h5 mb-0"> {{ getDestinationByTour($tours['id']) }}</h5>
                 @if(!empty($tours['no_reviews']))
                 <!-- <img class="mx-1 ml-3" src="img/5stars.png" alt="5 Stars"> -->
                 <div id="full-stars-example-two">
                     <div class="rating-group">
                         <input disabled checked class="rating__input rating__input--none" name="rating3"
                             id="rating3-none" value="0" type="radio">
                         <label aria-label="1 star" class="rating__label" for="rating3-1"><i
                                 class="rating__icon rating__icon--star fa fa-star"></i></label>
                         <input class="rating__input" name="rating3" id="rating3-1" value="1" type="radio">
                         <label aria-label="2 stars" class="rating__label" for="rating3-2"><i
                                 class="rating__icon rating__icon--star fa fa-star"></i></label>
                         <input class="rating__input" name="rating3" id="rating3-2" value="2" type="radio">
                         <label aria-label="3 stars" class="rating__label" for="rating3-3"><i
                                 class="rating__icon rating__icon--star fa fa-star"></i></label>
                         <input class="rating__input" name="rating3" id="rating3-3" value="3" type="radio">
                         <label aria-label="4 stars" class="rating__label" for="rating3-4"><i
                                 class="rating__icon rating__icon--star fa fa-star"></i></label>
                         <input class="rating__input" name="rating3" id="rating3-4" value="4" type="radio">
                         <label aria-label="5 stars" class="rating__label" for="rating3-5"><i
                                 class="rating__icon rating__icon--star fa fa-star"></i></label>
                         <input class="rating__input" name="rating3" id="rating3-5" value="5" type="radio">
                     </div>

                 </div>
                 <span>({{$tours['no_reviews']}} reviews)</span>
                 @endif
             </div>

             @if(!empty($tours['days']))
             <div class="right">

                 <img class="mx-1" src="{{asset('img/days.png')}}" alt="Days Icon">
                 <span>{{ $tours['days'] }} Days</span>
             </div>
             @endif
         </div>
         <div class="tb-middle mt-3 d-flex justify-content-between">
             <div class="title font-weight-bold">
                 <h4 class="h5 font-weight-bold"><a href="{{ route('singletour',$tours['slug']) }}">
                         {{ $tours['title'] }} </a></h4>
             </div>
             <div class="wholeRs h4">
                 @if(!empty($tours['offer_price'])) US ${{ $tours['offer_price'] }} @endif
             </div>
         </div>

         <div class="tb-middle">
             <div class="title">
                 <div class="perRs">
                     @if(!empty($tours['offer_price']))
                     @if($tours['days'] != 0 && is_numeric($tours['days']))
                     <span class="h4">US
                         ${{ number_format($tours['offer_price']/$tours['days'],2) }}</span>
                     <span class="h6">(per day)</span>
                     @endif
                     @else
                     @if($tours['days'] != 0 && is_numeric($tours['days']))
                     <span class="h4">US
                         ${{ number_format($tours['regular_price']/$tours['days'],2) }}</span>
                     <span class="h6">(per day)</span>
                     @endif
                     @endif

                 </div>
                 <div class="whole font-weight-bold">
                     <span class="o-price"><span>@if(!empty($tours['regular_price'])) US
                             ${{ ($tours['regular_price'])}} @endif</span></span>
                     <!-- <div class="wholeRs h4">
                         @if(!empty($tours['offer_price'])) US ${{ $tours['offer_price'] }} @endif
                     </div> -->
                 </div>
             </div>
         </div>

     </div>
 </div>
 <!-- ------------------ Card Closed ---------------------- -->
 @endforeach