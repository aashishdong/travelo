<?php
use App\Models\Blog;
use App\Models\Destination;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Tour;
use App\Models\Tour_multiple_image;
use Illuminate\Http\Request;

if (!function_exists('upload_image_category')) {
    function upload_image_category($file)
    {
        $folder_name = 'category';
        $name        = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

if (!function_exists('upload_image_team')) {
    function upload_image_team($file)
    {
        $folder_name = 'team';
        $name        = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

if (!function_exists('upload_image_destination')) {
    function upload_image_destination($file)
    {
        $folder_name = 'destination';

        $name = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

if (!function_exists('upload_image_testimonial')) {
    function upload_image_testimonial($file)
    {
        $folder_name = 'testimonial';

        $name = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

if (!function_exists('upload_image_review')) {
    function upload_image_review($file)
    {
        $folder_name = 'review';

        $name = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

if (!function_exists('upload_image_tour')) {
    function upload_image_tour($file)
    {
        
        $folder_name = 'tour';

        $name = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

if (!function_exists('upload_image_blog')) {
    function upload_image_blog($file)
    {
        $folder_name = 'blog';

        $name = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

if (!function_exists('upload_logo')) {
    function upload_logo($file)
    {
        $folder_name = 'logo';

        $name = $file->getClientOriginalName();

        $extension = $file->getClientOriginalExtension();

        $filename = return_slug(str_replace('.' . $extension, '', $name)) . '-' . date('YmdHis') . '.' . $extension;

        $file->move(get_file_path_category($folder_name), $filename);
        return '/uploads/' . $folder_name . '/' . $filename;
    }

}

function return_slug($text)
{
    return strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $text));
}

function get_file_path_category($folder_name)
{

    $path = storage_path('app/public/uploads/'). $folder_name;

    \File::makeDirectory($path, $mode = 0777, true, true);

    return $path;
}

function getDestinationByTour($id)
{
    $tour = App\Models\Tour::find($id);
    if (!$tour) {
        return '';
    }
    $destinations_id = json_decode($tour->destinations_id);
    if (isset($destinations_id[0])) {
        $destination = App\Models\Destination::find($destinations_id[0]);
        if ($destination) {
            return $destination->title;
        } else {
            return '';
        }
    }
    return '';

}

function getImage($path)
{
  
    if (Storage::disk('public')->exists($path)) {
        $path = asset('storage/' . $path);
        return $path;
    }
    return asset('img/placeholder.png');
}

function priceformat($price){
    if(!empty($price)){
        return '$'.number_format($price,2);
    }else {
        return '0';
    }
    
}

function metadata($name)
{
    $setting = Setting::where('name', $name)->first();
    $segment = request()->segment(1);
    $value   = '';
    if ($segment == 'tours') {
        $tour = Tour::where('slug', request()->segment(2))->first();
        $ogimage = '';
        if(!empty($tour->multiple_image_id)){
            $multi_image = json_decode($tour->multiple_image_id);
            $ogimage = Tour_multiple_image::where('id',current($multi_image))->first();
            $ogimage = $ogimage->image_path;

        }
        if (!empty($tour)) {
            if ($name == "logo") {
                $value = $ogimage;
            }else if($name == "twitter_card"){
            	 $value = $setting->value;
            }else if($name == "twitter_site"){
            	 $value = $setting->value;
            }else {
                $value = $tour->$name;
            }
        }

    } else if($segment == 'activities'){
    	 $category = Category::where('slug', request()->segment(2))->first();

        if (!empty($category)) {
            if ($name == "logo") {
                $value = $category->image;
            }else if($name == "twitter_card"){
            	 $value = $setting->value;
            }else if($name == "twitter_site"){
            	 $value = $setting->value;
            }else {
                $value = $category->$name;
            }
        }
    }else if ($segment == 'blog') {
        $blog = Blog::where('slug', request()->segment(2))->first();
        // dd($blog);
        if (!empty($blog)) {
             if ($name == "meta_keyword") {
                $value = $blog->meta_keyword;
            }
            if ($name == "meta_title") {
                $value = $blog->meta_title;
            }
            if ($name == "meta_description") {
                $value = $blog->meta_description;
            }
            if ($name == "logo") {
                $value =$blog->image;
            }
            if($name == "twitter_card"){
            	 $value = $setting->value;
            }
            if($name == "twitter_site"){
            	 $value = $setting->value;
            }
        }

    }else if($segment == 'destinations'){
         $destination = Destination::where('slug', request()->segment(2))->first();

        if (!empty($destination)) {
            if ($name == "logo") {
                $value = $destination->image;
            }else if($name == "twitter_card"){
                 $value = $setting->value;
            }else if($name == "twitter_site"){
                 $value = $setting->value;
            }else {
                $value = $destination->$name;
            }
        }
    } else {

        if (!empty($setting)) {
            $value = $setting->value;
        }
    }
    return $value;

}


function settingsdata($name){
     $setting = Setting::where('name', $name)->first();
     $value="";
      if (!empty($setting)) {
            $value = $setting->value;
        }
        return $value;
}

// function getDestinations(){
//     $destinations = Destination::with(['activities'=>function($q){
//         return $q->with('childCategories')->where('parent_id',null);
//     }])->orderBy('order_by','asc')->get();
  
//     return $destinations;
// }

function getDestinations(){
    $destinations = Destination::with(['activities'=>function($q){
        return $q->with('childCategories')->where('parent_id',null);
    }, 'tours'])->where('show_on_menu',1)->orderBy('order_by','asc')->get();
    dd($destinations->toArray());
    return $destinations;
}


// function storeSummernote($content){
//     // $content = $request->description;
//     $dom = new \DomDocument();
//     $dom->loadHtml($content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
//     $imageFile = $dom->getElementsByTagName('img');
//     foreach($imageFile as $item => $image){
//         $data = $image->getAttribute('src');
//         list($type, $data) = explode(';', $data);
//         list(, $data)      = explode(',', $data);
//         $imgeData = base64_decode($data);
//         // $image_name= "/uploads/category/" . time().$item.'.png';
//         $image_name= "/assets/images/" . time().$item.'.png';
    
//         $path = public_path() . $image_name;
//         file_put_contents($path, $imgeData);
        
//         $image->removeAttribute('src');
//         $image->setAttribute('src', $image_name);
//      }
//     $content = $dom->saveHTML();
//     return $content;

// }

function get_navigation() {
    $html = '';
    $html .= '<a href="'. URL::to('/') .'">';
    $html .= 'Home';
    $html .= '</a>';
    return $html;
}


if (!function_exists('get_all_states_front')) {
    function get_all_country()
    {
        $states = [
            
            "AF" => "Afghanistan",
            "AL" => "Albania",
            "DZ" => "Algeria",
            "AS" => "American Samoa",
            "AD" => "Andorra",
            "AO" => "Angola",
            "AI" => "Anguilla",
            "AQ" => "Antarctica",
            "AG" => "Antigua and Barbuda",
            "AR" => "Argentina",
            "AM" => "Armenia",
            "AW" => "Aruba",
            "AU" => "Australia",
            "AT" => "Austria",
            "AZ" => "Azerbaijan",
            "BS" => "Bahamas",
            "BH" => "Bahrain",
            "BD" => "Bangladesh",
            "BB" => "Barbados",
            "BY" => "Belarus",
            "BE" => "Belgium",
            "BZ" => "Belize",
            "BJ" => "Benin",
            "BM" => "Bermuda",
            "BT" => "Bhutan",
            "BO" => "Bolivia",
            "BA" => "Bosnia and Herzegovina",
            "BW" => "Botswana",
            "BV" => "Bouvet Island",
            "BR" => "Brazil",
            "BQ" => "British Antarctic Territory",
            "IO" => "British Indian Ocean Territory",
            "VG" => "British Virgin Islands",
            "BN" => "Brunei",
            "BG" => "Bulgaria",
            "BF" => "Burkina Faso",
            "BI" => "Burundi",
            "KH" => "Cambodia",
            "CM" => "Cameroon",
            "CA" => "Canada",
            "CT" => "Canton and Enderbury Islands",
            "CV" => "Cape Verde",
            "KY" => "Cayman Islands",
            "CF" => "Central African Republic",
            "TD" => "Chad",
            "CL" => "Chile",
            "CN" => "China",
            "CX" => "Christmas Island",
            "CC" => "Cocos [Keeling] Islands",
            "CO" => "Colombia",
            "KM" => "Comoros",
            "CG" => "Congo - Brazzaville",
            "CD" => "Congo - Kinshasa",
            "CK" => "Cook Islands",
            "CR" => "Costa Rica",
            "HR" => "Croatia",
            "CU" => "Cuba",
            "CY" => "Cyprus",
            "CZ" => "Czech Republic",
            "CI" => "Côte d’Ivoire",
            "DK" => "Denmark",
            "DJ" => "Djibouti",
            "DM" => "Dominica",
            "DO" => "Dominican Republic",
            "NQ" => "Dronning Maud Land",
            "DD" => "East Germany",
            "EC" => "Ecuador",
            "EG" => "Egypt",
            "SV" => "El Salvador",
            "GQ" => "Equatorial Guinea",
            "ER" => "Eritrea",
            "EE" => "Estonia",
            "ET" => "Ethiopia",
            "FK" => "Falkland Islands",
            "FO" => "Faroe Islands",
            "FJ" => "Fiji",
            "FI" => "Finland",
            "FR" => "France",
            "GF" => "French Guiana",
            "PF" => "French Polynesia",
            "TF" => "French Southern Territories",
            "FQ" => "French Southern and Antarctic Territories",
            "GA" => "Gabon",
            "GM" => "Gambia",
            "GE" => "Georgia",
            "DE" => "Germany",
            "GH" => "Ghana",
            "GI" => "Gibraltar",
            "GR" => "Greece",
            "GL" => "Greenland",
            "GD" => "Grenada",
            "GP" => "Guadeloupe",
            "GU" => "Guam",
            "GT" => "Guatemala",
            "GG" => "Guernsey",
            "GN" => "Guinea",
            "GW" => "Guinea-Bissau",
            "GY" => "Guyana",
            "HT" => "Haiti",
            "HM" => "Heard Island and McDonald Islands",
            "HN" => "Honduras",
            "HK" => "Hong Kong SAR China",
            "HU" => "Hungary",
            "IS" => "Iceland",
            "IN" => "India",
            "ID" => "Indonesia",
            "IR" => "Iran",
            "IQ" => "Iraq",
            "IE" => "Ireland",
            "IM" => "Isle of Man",
            "IL" => "Israel",
            "IT" => "Italy",
            "JM" => "Jamaica",
            "JP" => "Japan",
            "JE" => "Jersey",
            "JT" => "Johnston Island",
            "JO" => "Jordan",
            "KZ" => "Kazakhstan",
            "KE" => "Kenya",
            "KI" => "Kiribati",
            "KW" => "Kuwait",
            "KG" => "Kyrgyzstan",
            "LA" => "Laos",
            "LV" => "Latvia",
            "LB" => "Lebanon",
            "LS" => "Lesotho",
            "LR" => "Liberia",
            "LY" => "Libya",
            "LI" => "Liechtenstein",
            "LT" => "Lithuania",
            "LU" => "Luxembourg",
            "MO" => "Macau SAR China",
            "MK" => "Macedonia",
            "MG" => "Madagascar",
            "MW" => "Malawi",
            "MY" => "Malaysia",
            "MV" => "Maldives",
            "ML" => "Mali",
            "MT" => "Malta",
            "MH" => "Marshall Islands",
            "MQ" => "Martinique",
            "MR" => "Mauritania",
            "MU" => "Mauritius",
            "YT" => "Mayotte",
            "FX" => "Metropolitan France",
            "MX" => "Mexico",
            "FM" => "Micronesia",
            "MI" => "Midway Islands",
            "MD" => "Moldova",
            "MC" => "Monaco",
            "MN" => "Mongolia",
            "ME" => "Montenegro",
            "MS" => "Montserrat",
            "MA" => "Morocco",
            "MZ" => "Mozambique",
            "MM" => "Myanmar [Burma]",
            "NA" => "Namibia",
            "NR" => "Nauru",
            "NP" => "Nepal",
            "NL" => "Netherlands",
            "AN" => "Netherlands Antilles",
            "NT" => "Neutral Zone",
            "NC" => "New Caledonia",
            "NZ" => "New Zealand",
            "NI" => "Nicaragua",
            "NE" => "Niger",
            "NG" => "Nigeria",
            "NU" => "Niue",
            "NF" => "Norfolk Island",
            "KP" => "North Korea",
            "VD" => "North Vietnam",
            "MP" => "Northern Mariana Islands",
            "NO" => "Norway",
            "OM" => "Oman",
            "PC" => "Pacific Islands Trust Territory",
            "PK" => "Pakistan",
            "PW" => "Palau",
            "PS" => "Palestinian Territories",
            "PA" => "Panama",
            "PZ" => "Panama Canal Zone",
            "PG" => "Papua New Guinea",
            "PY" => "Paraguay",
            "YD" => "People's Democratic Republic of Yemen",
            "PE" => "Peru",
            "PH" => "Philippines",
            "PN" => "Pitcairn Islands",
            "PL" => "Poland",
            "PT" => "Portugal",
            "PR" => "Puerto Rico",
            "QA" => "Qatar",
            "RO" => "Romania",
            "RU" => "Russia",
            "RW" => "Rwanda",
            "RE" => "Réunion",
            "BL" => "Saint Barthélemy",
            "SH" => "Saint Helena",
            "KN" => "Saint Kitts and Nevis",
            "LC" => "Saint Lucia",
            "MF" => "Saint Martin",
            "PM" => "Saint Pierre and Miquelon",
            "VC" => "Saint Vincent and the Grenadines",
            "WS" => "Samoa",
            "SM" => "San Marino",
            "SA" => "Saudi Arabia",
            "SN" => "Senegal",
            "RS" => "Serbia",
            "CS" => "Serbia and Montenegro",
            "SC" => "Seychelles",
            "SL" => "Sierra Leone",
            "SG" => "Singapore",
            "SK" => "Slovakia",
            "SI" => "Slovenia",
            "SB" => "Solomon Islands",
            "SO" => "Somalia",
            "ZA" => "South Africa",
            "GS" => "South Georgia and the South Sandwich Islands",
            "KR" => "South Korea",
            "ES" => "Spain",
            "LK" => "Sri Lanka",
            "SD" => "Sudan",
            "SR" => "Suriname",
            "SJ" => "Svalbard and Jan Mayen",
            "SZ" => "Swaziland",
            "SE" => "Sweden",
            "CH" => "Switzerland",
            "SY" => "Syria",
            "ST" => "São Tomé and Príncipe",
            "TW" => "Taiwan",
            "TJ" => "Tajikistan",
            "TZ" => "Tanzania",
            "TH" => "Thailand",
            "TL" => "Timor-Leste",
            "TG" => "Togo",
            "TK" => "Tokelau",
            "TO" => "Tonga",
            "TT" => "Trinidad and Tobago",
            "TN" => "Tunisia",
            "TR" => "Turkey",
            "TM" => "Turkmenistan",
            "TC" => "Turks and Caicos Islands",
            "TV" => "Tuvalu",
            "UM" => "U.S. Minor Outlying Islands",
            "PU" => "U.S. Miscellaneous Pacific Islands",
            "VI" => "U.S. Virgin Islands",
            "UG" => "Uganda",
            "UA" => "Ukraine",
            "SU" => "Union of Soviet Socialist Republics",
            "AE" => "United Arab Emirates",
            "GB" => "United Kingdom",
            "US" => "United States",
            "ZZ" => "Unknown or Invalid Region",
            "UY" => "Uruguay",
            "UZ" => "Uzbekistan",
            "VU" => "Vanuatu",
            "VA" => "Vatican City",
            "VE" => "Venezuela",
            "VN" => "Vietnam",
            "WK" => "Wake Island",
            "WF" => "Wallis and Futuna",
            "EH" => "Western Sahara",
            "YE" => "Yemen",
            "ZM" => "Zambia",
            "ZW" => "Zimbabwe",
            "AX" => "Åland Islands",
        
        ];
        return $states;
    }
}