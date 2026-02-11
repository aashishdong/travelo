<section class="all-section popular_all bg-grey pt-50 pb-50">
    <div class="container">
        <div class="content-heading">
            <h1 class="title">Most Popular Flagship Trek</h1>
            <div class="block-note">A Unique Experience For Every Adventurer</div>
        </div>
        <div class="row">
            @include('front.home.popular_list',$popular)

  
        </div>

        <div class="btn-block text-center">
            {{-- <a href="#" class="btn btn-button btn-tertiary mt-50 popular"> Explore All </a> --}}
            <a href="{{route('trekHighlight')}}" class="btn btn-button btn-tertiary mt-50 "> Explore All </a>


            
            
        </div>

    </div>
</section>



@push('scripts')
<script type="text/javascript">
    $(document).ready(function(){
        $(".popular").click(function(){
            $.ajax({
                type: 'get',
                url: '{{route('getPopularFromAjax')}}',
                success: function(data) {
                    console.log(data.html);
                    // $('.all-section').find('row').empty();
                    $('.popular_all').find('.row').html(data.html);
                }
            });
   });
});
</script>
@endpush