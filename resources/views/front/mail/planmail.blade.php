<!DOCTYPE html>
<html>

<head>
    <style>
        table,
        th,
        td {
            border: 1px solid black;
        }
		.di{
			padding: 1px 90px;
		}
    </style>
</head>
<body>
	<center>
		<h2 style="padding: 23px;border: 6px red solid;">
			<a href="">Visit Our Website : YoungHat.com</a>
		</h2>
		</center>
		  

  <div class="di">
    <table>
        <tr>
            <th>Email</th>
            <th>{{$details['email']}}</th>
        </tr>
        <tr>
            <td>Destination</td>
            <td>{{$details['destination']}}</td>
        </tr>
        <tr>
            <td>Phone</td>
            <td>{{$details['contact']}}</td>
        </tr>
		<tr>
            <th>How Are You Traveling?</th>
            <th>{{$details['how_you_travelling']}}</th>
        </tr>
        <tr>
            <td>Arrival Date</td>
            <td>{{$details['arrival_date']}}</td>
        </tr>
        <tr>
            <td>Departure Date</td>
            <td>{{$details['departure-date']}}</td>
        </tr>  
		<tr>
            <th>Approximate Date</th>
            <th>{{$details['approximate-date']}}</th>
        </tr>
        <tr>
            <td>Preferred Accommodation Standard</td>
            <td>{{$details['accommodation']}}</td>
        </tr>
        <tr>
            <td>Are You Flexible For A Current Budget?</td>
            <td>{{$details['budgettype']}}</td>
        </tr> 
		 <tr>
            <th>How did you hear about us?</th>
            <th>{{$details['information_giver']}}</th>
        </tr>
        <tr>
            <td>Current Phase Of Your Trip Planning</td>
            <td>{{$details['currentphase']}}</td>
        </tr>
        <tr>
            <td>Trip You Are Looking For</td>
            <td>{{$details['lookingfor']}}</td>
        </tr>
    </table>
  </div>


</body>

</html>
