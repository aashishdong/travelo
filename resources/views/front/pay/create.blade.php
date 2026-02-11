<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Online payment</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="icon" type="image/x-icon" href="{{asset('assets/icon.svg')}}">
<style>

.fonttxbl {
    text-transform: uppercase;
    color: #3D506A;
    font-weight: bold;
    letter-spacing: 2px;
    font-size: 1em;
    font-family: "Exo", sans-serif;
}

.card{
    background: #9acd32;
}
.body_color {
    background: #ccc;
}

.input_border {
    border: 2px solid rgba(0,0,0,125);
}
.texttitle{
    background: #ccc;
    font-family: emoji;
    margin-right: 100px;
    margin-left: 100px;
    border-radius: 20px;
    border: 1px solid rgba(0,0,0,126);
    box-shadow: 0px 1px;
}

@media only screen and (max-width: 600px) {
.oncard {
   
    margin-top: 0px;
    padding: 0px 1px;
}

.texttitle{
    background: #ccc;
    font-family: emoji;
    margin-right: 50px;
    margin-left: 60px;
    border-radius: 20px;
}


}
    </style>
</head>

<body class="body_color" > 
    <div class="container">
        <div class="row">
            <div class="col-md-2 ">
            </div>
            <div class="payment-card col-md-8 col-sm-12 ">
                <div class="container oncard">
                    {{-- style="background: #b9e4d6;" --}}
                    <div class="card " >
                        <form method="post">
                            <div class="heading mt-5">
                                <h1 class="text-center texttitle">Pay for Trip</h1>
                            </div>

                            <div class="header-logo" style="text-align: center;">
                                <a href="{{ url('/') }}" target="_blank"> <img
                                        src="{{ asset('storage/' . settingsdata('logo')) }}"></a>
                                {{-- <p class="header-text">Trek<span>Gravity</span></p> --}}
                            </div>
                            <div class="form-group fonttxbl" style="padding: 1px 45px;">
                                <p> Trip Name:</p>
                                <input type="text" class="form-control input_border" id="trip_id" name="trip_id">

                            </div>

                            <div class="form-group fonttxbl" style="padding: 1px 45px;">
                                <p> Amount to Pay:</p>
                                {{-- <select class="form-control " name="currency" id="currency" >
                                    <option selected value="840">USD</option>
                                    <option value="524">NPR</option>
                                </select> --}}
                         
                             
                                <input type="number" name="total" class="form-control mt-2 input_border"
                                    onfocusout="updatePrice(this)" id="total" placeholder="">
                            </div>
                            <div class="form-group fonttxbl" style="padding: 1px 45px;">
                                <label for="email">Email :</label>
                                <input type="email" class="form-control input_border" id="email" name="email"
                                    placeholder="abc@example.com">

                            </div>

                            <div class="form-note " style="padding: 1px 45px;">
                                <p class="note"><span>Note : </span> All payments made via Card is subject to
                                    <b>3.5%</b> bank
                                    service charge. Your card will be processed by Himalayan Bank Limited securely. We
                                    do not
                                    store your credit/debit card information.
                                </p>
                            </div>
                            <div class="clearfix">
                                <div class="payment-load" style="text-align: center;margin-bottom: 30px;">
                                    <img id="img-loader" class="d-none"
                                        src="{{ asset('storage/' . settingsdata('logo')) }}" />
                                    <div class="alert alert-dismissable d-none" id="response">payment error </div>
                                    <!-- <div style = "display:block;"  class = "d-inline alert alert-success-alt alert-dismissable" id = "response" >payment successful </div> -->
                                    <!-- <button type="submit"  class="btn d-inline-flex" id="button-pay-now">Pay Now</button> -->
                                    <input type="submit" class="btn d-inline-flex btn-success" id="button-pay-now"
                                        value="Pay Now">
                                </div>
                            </div>
                            <input type="text" style="display:none" name="ajurlc" id="ajurlc">

                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-2 ">
            </div>
        </div>
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content" style="
                background: #9acd32;
            ">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Please confirm the Trip and Amount</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <label for="ctname">Trip Name :</label>
                        <span class="trip-name">Hello</span>
                        <br>
                        <label for="cost">Cost :</label>
                        <span class="cost-name">220</span>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="continue-payment">Continue
                            payment</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Another form to hold values -->
        <form method="post" action="https://hblpgw.2c2p.com/HBLPGW/Payment/Payment/Payment" id="himalayan_pg_form"
            style="display: none;">

            <input type="text" id="paymentGatewayID" name="paymentGatewayID" value="9103333555" />
            <input type="text" id="invoiceNo" name="invoiceNo" value="0000000000000003725" />
            <input type="text" id="productDesc" name="productDesc" value="Payment for Trek" />
            <input type="text" id="amount" name="amount" value="000000001505" />
            <input type="text" id="currencyCode" name="currencyCode" value="840" />
            <input type="text" id="nonSecure" name="nonSecure" value="Y" />
            <input id="hashValue" name="hashValue" type="text"
                value="8B487EA11434881165AC9FEC9B64925EF3EE7368FFF0A735870EE1243DBB528C" />
            <button type="submit" id="paynow">Submit</button>
        </form>
    </div>

    </div>
</body>

</html>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>

<script>
    jQuery(document).ready(function($) {
        // $("#total").change(function(){
        //   var total=$(this).val();
        //   $("#amount").val(total);
        // });

        $("#continue-payment").click(function() {
            $("#paynow").trigger("click");
        });
    });
</script>
<script type="text/javascript">
    function updatePrice(selectObject) {

        var id = $("#total").val();
        var id1 = id * 0.035;
        var id2 = parseInt(id) + parseInt(id1);
        alert(id2);

        var a = 0;
        var b = 0;
        var z = pad(id2, 10);
        var amount = (z + a + b);
        $("#amount").val(amount);
        //alert(amont);
        console.log(amount);
    }

    function pad(str, max) {
        str = str.toString();
        return str.length < max ? pad("0" + str, max) : str;
    }

    function online_payment_form() {
        // alert("hi");
        // alert();
        // return;
        var ajaxurl = jQuery('#ajurlc').val();

        var fd = new FormData(); //AdultCount
        fd.append('trip_id', jQuery('#trip_id').val());

        fd.append('currency', jQuery('#currency').val());


        fd.append('amount', jQuery('#total').val());

        fd.append('email', jQuery('#email').val());

        fd.append('action', 'process_online_payment_sys');

        // alert(ajaxurl);
        jQuery.ajax({

            type: 'POST',

            dataType: 'json',

            url: ajaxurl,

            data: fd,

            contentType: false,

            processData: false,
            beforeSend: function(xhr) {

                jQuery('#img-loader').removeClass('d-none');
                // alert("hi");

            },

            success: function(response) {
                //alert('success');
                //alert(response);
                jQuery('#img-loader').addClass('d-none');
                if (false === response.success) {


                    jQuery('#response').removeClass('alert-success-alt d-none');

                    jQuery('#response').addClass('alert-danger-alt');

                    jQuery('#response').text(response.data).show();

                    jQuery("#response").fadeOut(10000, function() {
                        jQuery(this).addClass('d-none');
                    });


                } else if (true === response.success)

                {
                    jQuery('#response').removeClass('alert-danger-alt d-none');

                    jQuery('#response').addClass('alert-success-alt');

                    jQuery('#response').text('Redirecting to payment portal ..').show();

                    //now submit another form
                    //populate the next form with the values

                    $('#currencyCode').val(jQuery('#currency').val());
                    var total = parseInt(jQuery('#total').val()) * 100;
                    $('#amount').val(total.toLocaleString('en-US', {
                        minimumIntegerDigits: 12,
                        useGrouping: false
                    }));


                    $("#productDesc").val("Payment for " + encodeURIComponent(response.data));
                    $("#himalayan_pg_form").submit();

                    //jQuery("#response").fadeOut(10000, function() { jQuery(this).hide(); });

                    //jQuery('#bform')[0].reset();

                }

            }

        });
    }
    $(document).ready(function() {
        //$('.js-example-basic-single').select2();

        $("#button-pay-now").on('click', function(e) {
            e.preventDefault();
            // #himalayan_pg_form
            // var currency = $("#currency").val();

            // alert(currency);

            var tripname = $("#trip_id").val();
            $(".trip-name").html(tripname);

            var cost = $("#total").val();

            cost = parseInt(cost);

            //3.5%

            cost = cost + 0.035 * cost;

            $(".cost-name").html(cost);

            $("#exampleModal").modal();

            // $("#currencyCode").val(currency);
            // alert("hy");
        })

        $("#continue-payment").on('click', function() {

            $("#exampleModal").modal('hide');
            online_payment_form();
        })
    });
</script>
{{-- @endpush --}}
