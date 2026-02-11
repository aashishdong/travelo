@extends('adminlte::page')

@section('title', 'Destination')

@section('content_header')
    <h1>{{ __('Edit Destination') }}</h1>
@stop

@section('content')
    @if (Session::has('success'))
        <x-adminlte-callout theme="success" title="Success">
            {{ Session::get('success') }}
        </x-adminlte-callout>
    @endif
    <x-adminlte-card title="Label marked with * are required" theme="info" icon="fas fa-lg fa-bell" collapsible removable
        maximizable></x-adminlte-card>

    <form method="post" action="{{ route('admin.destination.update', $singledata->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class=" col-md-8">
                <x-adminlte-card theme="info" theme-mode="outline">

                    <x-adminlte-input label="Title*" name="title" value="{{ $singledata->title }}" />
                    @php
                        $config = [
                            'height' => '200',
                        ];
                    @endphp
                    <x-adminlte-text-editor Label="Description" name="description" :config="$config">
                        {{ $singledata->description }}</x-adminlte-text-editor>


                    <x-adminlte-input label="Slug*" name="slug" value="{{ $singledata->slug }}" />
                    <x-adminlte-input label="Order number" name="order_by" id="order_by" type="number"
                        value="{{ $singledata->order_by }}" />
                    <x-adminlte-input-file name="image" igroup-size="sm" placeholder="Choose a file..."
                        label="Upload Destination Image">
                        <x-slot name="prependSlot">
                            <div class="input-group-text bg-lightblue">
                                <i class="fas fa-upload"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input-file>
                    @if (!empty($singledata->image))
                        <input type="hidden" class="previous_image" name="previous_image" value="{{ $singledata->image }}">
                        <img class="imageshow" src="{{ asset('/storage') . $singledata->image }}" height="100"
                            width="100">
                        <a title="delete" href="" class="col-md-1 deleteimage"><i
                                class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
                        <br>
                    @endif
                    <x-adminlte-input label="Meta Title" name="meta_title" value="{{ $singledata->meta_title }}" />
                    <x-adminlte-input label="Meta Keyword" name="meta_keyword" value="{{ $singledata->meta_keyword }}" />
                    <x-adminlte-textarea label="Meta Description" name="meta_description">
                        {{ $singledata->meta_description }}</x-adminlte-textarea>

                </x-adminlte-card>
            </div>
            <div class=" col-md-4">
                <x-adminlte-card theme="info" theme-mode="outline">
                    <label for="status">
                        Status
                    </label>

                    <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="status" value="1"
                        @if ($singledata->status == 1) checked="checked" @endif />
                    <hr>
                    <label for="status">
                        Show On Menu
                    </label>
                    <input id="chkSwitch" type="checkbox" data-toggle="switchbutton" name="show_on_menu" value="1"
                        @if ($singledata->show_on_menu == 1) checked="checked" @endif />
                        <hr>

                    <x-adminlte-button type="submit" label="Update" theme="primary" icon="fas fa-key" />
                </x-adminlte-card>
            </div>
        </div>
    </form>


@stop

@section('js')

<script>
    $('.summernote').summernote('enable');
</script>
    <script>
        $('.deleteimage').click(function(e) {
            e.preventDefault();
            $('.imageshow').hide();
            $('.previous_image').val('');
            $(this).hide();
        })
    </script>
@stop
