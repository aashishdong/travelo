 @if (count($date) > 0)
     <div class="trip-dtl tap-section mt-50" id="tab-3">
         <div class="dateprice">
             <h3 class="tt-title mb-3">Price & Dates</h3>
             <p>Plan to join the adventure journey to the Everest base camp at the
                 elevation of 5364 meters. We have many fixed departure dates for the
                 year 2021 and 2022 to join the group trekking experience. We offer
                 the most inclusive trek package at the best affordable cost.</p>
             <div class="table-responsive mt-30">
                 <table id="example" style="width:100%" class="table table-striped">
                     <thead>
                         <tr>
                             <th>Start date</th>
                             <th>End date</th>
                             <th>Price</th>
                             <th>Status</th>

                             <th></th>
                         </tr>
                     </thead>

                     <tbody>
                         @foreach ($date as $key => $value)
                             @php
                                 $datelist = explode(' ', $value->date_range);
                                 $day = $singledata->days;
                             @endphp
        
                             @foreach ($datelist as $key => $vals)
                             {{-- <form action="" method="get"> --}}

                                 <tr>
                                     <td>
                                         <span class="start-date">{{ date('D', strtotime($vals)) }}</span>
                                         <strong>{{ date('M d,Y', strtotime($vals)) }}</strong>
                                     </td>
                                     <td>
                                         <span class="start-date">{{date('D', strtotime($vals. ' + '. $day. 'days'))}}</span>
                                         <strong>{{date('M d,Y', strtotime($vals. ' +  '. $day . 'days'))}}</strong>
                                     </td>
                                     <td>
                                         <div class="p-info">
                                             <span>{{ $singledata->regular_price }}</span>{{ $singledata->offer_price }}
                                         </div>
                                     </td>
                                     </td>
                                     <td><span class="text-success" data-bs-toggle="tooltip" data-bs-placement="top"
                                             title=""
                                             data-bs-original-title="Trip date is available and open for bookings. go for it!"
                                             aria-describedby="tooltip752508">Available</span>
                                     </td>
                                     <td>
                                        <a href="{{ route('trip_book', ['slug'=>$singledata->slug,'day'=>date('M d,Y', strtotime($vals)),'last'=>date('M d,Y', strtotime($vals. ' +  '. $day . 'days'))] ) }}" class="btn btn-button btn-sm">Book
                                             Now</a>
                                     </td>
                                 </tr>
                                {{-- </form> --}}

                             @endforeach
                         @endforeach
                     </tbody>
                 </table>
             </div>
         </div>
     </div>
 @endif
