@php
    $highlights = $singledata->highlights;
    $highlights = !empty($highlights) ? json_decode($highlights) : '';
    //   dd(count($highlights));
@endphp
@if (isset($highlights[0]) && !empty($highlights[0]))

<div class="trip-highlight mt-30">
    <h5 class="font-24 mb-20">Trip Highlight</h5>
    <ul class="list-items">


            @foreach ($highlights as $highlight)
                <li>
                    {{ $highlight }}
                </li>
            @endforeach
    </ul>
</div>
@endif


{{-- imp --}}
@if ($singledata->imp_note)
    <blockquote class="wp-block-quote px-3 mt-30">
        <h5 class="fw-normal mb-3">Important Note (Read Before You Book):</h5>
        <p> <em>” {{ $singledata->imp_note }} ”</em></p>
    </blockquote>
@endif
