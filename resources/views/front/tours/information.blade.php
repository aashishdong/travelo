@if ($singledata->useful_information)
<div class="trip-dtl tap-section mt-50" id="tab-5">
    <div class="dtl-dscp">
        <h3 class="tt-title mb-3">Essential information</h3>
        {!! $singledata->useful_information !!}
    </div>
</div>
@endif