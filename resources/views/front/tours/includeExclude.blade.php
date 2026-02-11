@php
                                    
$includes = !empty($singledata->includes) ? json_decode($singledata->includes) : '';
$excludes = !empty($singledata->excludes) ? json_decode($singledata->excludes) : '';
$shortcuts = json_decode($singledata->shortcuts);
@endphp
<div class="trip-dtl tap-section" id="tab-4">
<div class="dtl-ds">
    @if (isset($includes[0]) && !empty($includes[0]))
        <div class="what-include mb-40" id="tripserviceincluded">
            <h3 class="tt-title">Price Includes</h3>
            <hr class="mb-3">
            <ul>
                @foreach ($includes as $includes)
                    <li>
                        <i class="fas fa-check-circle"></i>
                        {{ $includes }}
                    </li>
                @endforeach


            </ul>
        </div>
    @endif

    @if (isset($excludes[0]) && !empty($excludes[0]))
        <div class="what-include what-exclude mb-40">
            <h3 class="tt-title">Price Excludes</h3>
            <hr class="mb-3">
            <ul>
                @foreach ($excludes as $exclude)
                    <li>
                        <i class="fa fa-times-circle"></i>
                        {{ $exclude }}
                    </li>
                @endforeach

            </ul>
        </div>
    @endif

</div>
</div>