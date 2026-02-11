<x-adminlte-card theme="info" theme-mode="outline">
	<div class="form-group">
		<label for="meta_title">
			Meta Title
		</label>
		<div class="input-group">
			<input type="text" name="meta_title" class="form-control" @if(isset($arrangeddata['meta_title'])) value="{{ $arrangeddata['meta_title'] }}" @endif> 
		</div>
	</div>
	<div class="form-group">
		<label for="meta_keyword">
			Meta Keyword
		</label>
		<div class="input-group">
			<input type="text" name="meta_keyword" class="form-control" @if(isset($arrangeddata['meta_keyword'])) value="{{ $arrangeddata['meta_keyword'] }}" @endif> 
		</div>
	</div>

	
	<div class="form-group">
		<label for="og_url">
			Meta Description
		</label>
		<div class="input-group">
			<textarea class="form-control" name="meta_description">@if(isset($arrangeddata['meta_description'])) {{ $arrangeddata['meta_description'] }} @endif</textarea>
		</div>
	</div>
	<div class="form-group">
		<label for="og_url">
			Og Url
		</label>
		<div class="input-group">
			<input type="text" name="og_url" class="form-control" @if(isset($arrangeddata['og_url'])) value="{{ $arrangeddata['og_url'] }}" @endif> 
		</div>
	</div>
	<div class="form-group">
		<label for="og_type">
			Og Type
		</label>
		<div class="input-group">
			<input type="text" name="og_type" class="form-control" @if(isset($arrangeddata['og_type'])) value="{{ $arrangeddata['og_type'] }}" @endif> 
		</div>
	</div>
	<div class="form-group">
		<label for="og_title">
			Og Title
		</label>
		<div class="input-group">
			<input type="text" name="og_title" class="form-control" @if(isset($arrangeddata['og_title'])) value="{{ $arrangeddata['og_title'] }}" @endif> 
		</div>
	</div>
	<!-- <x-adminlte-text-editor Label="Og Description" name="og_description" :config="$config" >
		@if(isset($arrangeddata['og_description'])) {{ $arrangeddata['og_description'] }} @endif
	</x-adminlte-text-editor> -->
	<x-adminlte-input-file name="og_image" igroup-size="sm" placeholder="Choose a og image" label="Upload Og Image">
	    <x-slot name="prependSlot">
	        <div class="input-group-text bg-lightblue">
	            <i class="fas fa-upload"></i>
	        </div>
	    </x-slot>
	</x-adminlte-input-file>
	@if(isset($arrangeddata['og_image']) && !empty($arrangeddata['og_image']))
	
	<img class="imageshow" src="{{ asset('/storage/').$arrangeddata['og_image'] }}" height="100" width="100">
	<a title="delete" href="" class="col-md-1 deleteimage"><i class="fa fa-trash alert alert-danger" height="50" width="50"></i></a>
	<br>
	@endif
	<div class="form-group">
		<label for="twitter_card">
			Twitter Card
		</label>
		<div class="input-group">
			<input type="text" name="twitter_card" class="form-control" @if(isset($arrangeddata['twitter_card'])) value="{{ $arrangeddata['twitter_card'] }}" @endif> 
		</div>
	</div>
	<div class="form-group">
		<label for="twitter_site">
			Twitter Site
		</label>
		<div class="input-group">
			<input type="text" name="twitter_site" class="form-control" @if(isset($arrangeddata['twitter_site'])) value="{{ $arrangeddata['twitter_site'] }}" @endif> 
		</div>
	</div>

</x-adminlte-card>