<!DOCTYPE html>
<html>
<head>
    <title>Himalayan Recreation</title>
</head>
<body>
    <h1>{{ App\Models\Tour::where('id',$details->tour_id)->first()->title ?? '' }}</h1>
    <div class="row">
    	<div class="col-md-2">
    		<p><b>Name:</b>{{ $details->name }}</p>
    	</div>
    	
    </div>
    <div class="row">
    	<div class="col-md-2">
    		<p><b>Email:</b>{{ $details->email }}</p>
    	</div>
    	
    </div>
     <div class="row">
    	<div class="col-md-2">
    		<p><b>Phone:</b>{{ $details->phone }}</p>
    	</div>
    	
    </div>
    
    <div class="row">
    	<div class="col-md-2">
    		<p><b>Tour Type:</b>{{ ($details->tourtype == 1) ? 'Group' : 'Private' }}</p>
    	</div>
    	
    </div>
    <div class="row">
    	<div class="col-md-2">
    		<p><b>Adults:</b>{{ $details->adult_num }}</p>
    	</div>
    	
    </div>
     <div class="row">
    	<div class="col-md-2">
    		<p><b>Childs:</b>{{ $details->child_num }}</p>
    	</div>
    	
    </div>
     <div class="row">
    	<div class="col-md-2">
    		<p><b>Question:</b>{{ $details->question }}</p>
    	</div>
    	
    </div>
    <div class="row">
    	<div class="col-md-2">
    		<p><b>Date:</b>{{ $details->date }}</p>
    	</div>
    	
    </div>
    
   
   
    <p>Thank you</p>
</body>
</html>