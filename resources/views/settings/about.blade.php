<x-adminlte-card theme="info" theme-mode="outline">
<x-adminlte-text-editor Label="About Description" name="about_description" :config="$config" >@if(isset($arrangeddata['about_description'])) {{ $arrangeddata['about_description'] }} @endif</x-adminlte-text-editor>

<x-adminlte-text-editor Label="CSR Description" name="csr_description" :config="$config" >@if(isset($arrangeddata['csr_description'])) {{ $arrangeddata['csr_description'] }} @endif</x-adminlte-text-editor>

</x-adminlte-card>
<x-adminlte-card theme="info" theme-mode="outline">
    <x-adminlte-input-file name="breadcrumbs_image" igroup-size="sm" placeholder="Choose a file..." label="About image">
        <x-slot name="prependSlot">
            <div class="input-group-text bg-lightblue">
                <i class="fas fa-upload"></i>
            </div>
        </x-slot>
    </x-adminlte-input-file>
    @if (isset($arrangeddata['breadcrumbs_image']) && !empty($arrangeddata['breadcrumbs_image']))
        <input type="hidden" class="previous_breadcrumbs_image" name="previous_breadcrumbs_image"
            value="{{ $arrangeddata['breadcrumbs_image'] }}">
        <img class="imagecontactbanner" src="{{ asset('/storage/') . $arrangeddata['breadcrumbs_image'] }}" height="100"
            width="100">
        <a title="delete" href="" class="col-md-1 deletcontactimage"><i class="fa fa-trash alert alert-danger"
                height="50" width="50"></i></a>
        <br>
    @endif


</x-adminlte-card>


@section('js')
    <script>

        $('.deletcontactimage').click(function(e) {
            e.preventDefault();
            $('.imagecontactbanner').remove();
            $('.previous_breadcrumbs_image').val('');
            $(this).remove();
        })
    </script>
@stop
