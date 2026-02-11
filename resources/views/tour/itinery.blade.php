<div class="repeatable">
    <div class="form-group">
        <label>itineray</label>
        <div class="itineary-wrapper">
            <div class="row itineray" id="add_row1">
                <input class="form-control col-md-11" type="text" name="itineray[]"
                    placeholder="write your itineray here">
                <a title="delete row" href="" class="col-md-1 clearitineray" height="50" width="50"><i
                        class="fa fa-trash alert alert-danger"></i></a>
                <textarea class="col-md-11 summernote" placeholder="write itineray description here..."
                    name="itineray_description[]"></textarea>

                <div class="row">
                    <div class="col-md-4 sortableSelect">
                        <select class="form-control col-md-11 select2" name="accommodation[1][]" placeholder="accomodation" multiple="multiple">
                            <option>--select your accomodation here--</option>
                            <option value="one_star">1 star hotel</option>
                            <option value="two_star">2 star hotel</option>
                            <option value="three_star">3 star hotel</option>
                            <option value="four_star">4 star hotel</option>
                            <option value="five_star">5 star hotel</option>
                            <option value="tea_house">Tea house</option>
                            <option value="camping">Camping</option>
                            <option value="monastery">Monastery</option>
                        </select>

                    </div>
                    <div class="col-md-4 sortabldeselectmeal">
                        <select class="form-control col-md-11 select2" name="meal[1][]" placeholder="meal" multiple="multiple">
                            <option>--select your meal here--</option>
                            <option value="no_meal">No meal</option>
                            <option value="breakfast">Breakfast</option>
                            <option value="launch">Launch</option>
                            <option value="dinner">Dinner</option>
                            <option value="tea_coffee">Tea/Coffe</option>

                        </select>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control col-md-11" type="text" name="altitude[]"
                            placeholder="write your max altitude here">
                    </div>
                    <div class="col-md-4">
                        <input class="form-control col-md-11" type="text" name="distance[]"
                            placeholder="write duration">
                    </div>
                    <div class="col-md-4">
                        <input class="form-control col-md-11" type="text" name="location[]"
                            placeholder="Write location">
                    </div>
                    <div class="col-md-4">
                        <input class="form-control col-md-11" type="text" name="grade[]"
                            placeholder="Write Grade">
                    </div>
                </div>



                <!-- <input class="form-control col-md-11"  type="text" name="accommodation[]" placeholder="write your accommodation here"> -->
                 {{-- <input class="form-control col-md-11"  type="text" name="meal[]" placeholder="write your meal here">  --}}



            </div>
        </div>





        <hr>

    </div>
</div>


<x-adminlte-button type="button" class="add_itenery" label="Add Itineray" theme="secondary" icon="" />

@push('js')
<script>
// var row="";
$(".add_itenery").click(function() {
    var $div = $('div[id^="add_row"]:last');

    // Read the Number from that DIV's ID (i.e: 3 from "klon3")
    // And increment that number by 1
    var num = parseInt($div.prop("id").match(/\d+/g), 10) + 1;

    var row =
        '<div style="margin-bottom:20px;" class="row itineray" id="add_row1"><input class="form-control col-md-11"  type="text" name="itineray[]" placeholder="write your itineray here"><a title="delete row" href="" class="col-md-1 clearitineray" height="50" width="50"><i class="fa fa-trash alert alert-danger" ></i></a><textarea class="col-md-11 summernote" placeholder="write itineray description here..." name="itineray_description[]"></textarea><div class="row"><div class="col-md-4 sortableSelect"><select class="form-control col-md-11 select2" name="accommodation[' +
        num +
        '][]" multiple="multiple"><option>--select your accomodation here--</option><option value="two_star">2 star hotel</option><option value="three_star">3 star hotel</option><option value="four_star">4 star hotel</option><option value="five_star">5 star hotel</option><option value="tea_house">Tea house</option><option value="camping">Camping</option><option value="monastery">Monastery</option></select></div><div class="col-md-4 sortabldeselectmeal"><select class="form-control col-md-11 select2" name="meal[' +
        num +
        '][]" multiple="multiple" ><option>--select your meal here--</option><option value="no_meal">No meal</option><option value="breakfast">Breakfast</option><option value="launch">Launch</option><option value="dinner">Dinner</option><option value="tea_coffee">Tea/Coffe</option></select></div><div class="col-md-4"><input class="form-control col-md-11"  type="text" name="altitude[]" placeholder="write your max altitude here"></div><div class="col-md-4"><input class="form-control col-md-11"  type="text" name="distance[]" placeholder="write your duration"></div><div class="col-md-4"><input class="form-control col-md-11"  type="text" name="location[]" placeholder="location"></div><div class="col-md-4"><input class="form-control col-md-11"  type="text" name="grade[]" placeholder="write Grade"></div></div><!-- <input class="form-control col-md-11"  type="text" name="accommodation[]" placeholder="write your accommodation here"> --><!-- <input class="form-control col-md-11"  type="text" name="meal[]" placeholder="write your meal here"> --></div>';

    $('.repeatable').append(row);

    $('.select2').select2();

    $('.summernote').summernote();

});
</script>
@endpush