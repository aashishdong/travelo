@extends('adminlte::page')

@section('title')

@section('content_header')
<h1>{{ __('Edit ') }}</h1>
@stop

@section('content')
@if(Session::has('success'))
<x-adminlte-callout theme="success" title="Success">
	{{ Session::get('success') }}
</x-adminlte-callout>
@endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body { background: #f4f7fb; }
        .form-container { max-width: 560px; margin: 40px auto; }
        .card { border: none; border-radius: 1.5rem; box-shadow: 0 20px 35px -8px rgba(0,20,40,0.2); }
        .form-label { font-weight: 500; color: #1e2f4e; }
        .bg-soft { background-color: #f9fcff; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container form-container">
        <div class="card p-4 p-md-5 bg-soft">
            <h3 class="mb-4 fw-semibold text-primary-emphasis"> Edit </h3>
            <!-- the form – defaults: parent_id = 2, is_active = 1 (active) -->
            <form action="{{route('admin.flights.update',$flight_edit->id)}}" method="post" class="row g-4 needs-validation" id="flight_form">
                @csrf
                <!-- name (text) -->
                <div class="col-12">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="{{$flight_edit->name}}" required>
                    <div class="invalid-feedback">Please provide a name.</div>
                </div>

                <!-- url (text) -->
                <div class="col-12">
                    <label for="url" class="form-label">URL</label>
                    <input type="text" class="form-control form-control-lg" id="url" name="url" placeholder="{{$flight_edit->url}}">
                    <div class="form-text">Optional full URL or slug</div>
                </div>

                <!-- parent_id (default 2) -->
                <div class="col-md-6">
                    <label for="parent_id" class="form-label">Parent ID</label>
                    <input type="number" class="form-control form-control-lg" id="parent_id" name="parent_id" value="2" min="2" max="2" step="1">
                    <div class="form-text">Default = 2</div>
                </div>
              

                <!-- is_active (default 1, represented as select with Active preselected) -->
                <div class="col-md-6">
                    <label for="is_active" class="form-label">Is active</label>
                    <select class="form-select form-select-lg" id="is_active" name="is_active">
                        <option value="1" selected> Active (1)</option>
                    </select>
                </div>

                <!-- icon (text, e.g. FontAwesome class or emoji) -->
                <div class="col-12">
                    <label for="icon" class="form-label">Icon</label>
                    <input type="text" class="form-control form-control-lg" id="icon" name="icon" placeholder="{{$flight_edit->icon}}">
                </div>

                <!-- hidden field to emphasise parent_id default (already visible) – not needed, but we can also include a note -->
                <!-- submit button -->
                <div class="col-12 mt-4 d-flex gap-3">
                    <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill">Update entry</button>
                    <button type="reset" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">Reset</button>
                </div>
            </form>
        </div>
    </div>
</body>

@stop