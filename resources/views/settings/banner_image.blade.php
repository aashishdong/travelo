<x-adminlte-card theme="info" theme-mode="outline">
    <x-adminlte-input-file name="team_banner_image" igroup-size="sm" placeholder="Choose a file..."
        label="Upload Team Banner">
        <x-slot name="prependSlot">
            <div class="input-group-text bg-lightblue">
                <i class="fas fa-upload"></i>
            </div>
        </x-slot>
    </x-adminlte-input-file>
    @if (isset($arrangeddata['team_banner_image']) && !empty($arrangeddata['team_banner_image']))
        <input type="hidden" class="previous_team_banner" name="previous_team_banner"
            value="{{ $arrangeddata['team_banner_image'] }}">
        <img class="imageteambanner" src="{{ asset('/storage/') . $arrangeddata['team_banner_image'] }}" height="100"
            width="100">
        <a title="delete" href="" class="col-md-1 deleteteamimage"><i class="fa fa-trash alert alert-danger"
                height="50" width="50"></i></a>
        <br>
    @endif

    <x-adminlte-text-editor Label="Team Banner Descrption" name="team_banner_description" :config="$config">
        @if (isset($arrangeddata['team_banner_description']))
            {{ $arrangeddata['team_banner_description'] }}
        @endif
    </x-adminlte-text-editor>

</x-adminlte-card>



@section('js')
    <script>
        $('.deleteteamimage').click(function(e) {
            e.preventDefault();
            $('.imageteambanner').hide();
            $('.previous_team_banner').val('');
            $(this).hide();
        })

        $('.deletcontactimage').click(function(e) {
            e.preventDefault();
            $('.imagecontactbanner').remove();
            $('.previous_breadcrumbs_image').val('');
            $(this).remove();
        })
    </script>
@stop
