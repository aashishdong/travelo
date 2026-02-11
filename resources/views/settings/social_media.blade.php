<x-adminlte-card theme="info" theme-mode="outline">
	<div class="form-group">
		<label for="name">
			FaceBook
		</label>
		<div class="input-group">
			<input type="text" name="facebook" class="form-control" @if(isset($arrangeddata['facebook'])) value="{{ $arrangeddata['facebook'] }}" @endif> 
		</div>
	</div>
	<div class="form-group">
		<label for="instagram">
			Instagram
		</label>
		<div class="input-group">
			<input type="text" name="instagram" class="form-control" @if(isset($arrangeddata['instagram'])) value="{{ $arrangeddata['instagram'] }}" @endif> 
		</div>
	</div>
	<div class="form-group">
		<label for="twitter">
			Twitter
		</label>
		<div class="input-group">
			<input type="text" name="twitter" class="form-control" @if(isset($arrangeddata['twitter'])) value="{{ $arrangeddata['twitter'] }}" @endif> 
		</div>
	</div>
	<div class="form-group">
		<label for="tiktok">
			Tik Tok
		</label>
		<div class="input-group">
			<input type="text" name="tiktok" class="form-control" @if(isset($arrangeddata['tiktok'])) value="{{ $arrangeddata['tiktok'] }}" @endif> 
		</div>
	</div><div class="form-group">
		<label for="youtube">
			Youtube
		</label>
		<div class="input-group">
			<input type="text" name="youtube" class="form-control" @if(isset($arrangeddata['youtube'])) value="{{ $arrangeddata['youtube'] }}" @endif> 
		</div>
	</div>
</x-adminlte-card>