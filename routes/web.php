<?php



use Illuminate\Support\Facades\Route;



/*

|--------------------------------------------------------------------------

| Web Routes

|--------------------------------------------------------------------------

|

| Here is where you can register web routes for your application. These

| routes are loaded by the RouteServiceProvider within a group which

| contains the "web" middleware group. Now create something great!

|

*/



Route::get('/', function () {

    return view('welcome');

})->name('home');



Route::get('/signup', function () {

    return view('signup');

});



Route::get('/signup_benef', function () {

    return view('signup_benef');

})->name('signup_benef');



Route::get('/login', function () {

    return view('login');

})->name('login');





Route::get('/logout', 'AuthController@logout')->name('logout');





Route::post('/login', 'AuthController@login');



Route::get('/signup_donateur', function () {

    return view('signup_donateur');

})->name('signup_donateur');



Route::get('/signup_prestataire', function () {

    return view('signup_prestataire');

})->name('signup_prestataire');



Route::get('/donate', function () {

    return view('donate');

})->name('donate')->middleware('auth:custom');



Route::get('/contact', function () {

    return view('contact');

})->name('contact');



Route::get('/dons_libres', function () {

    return view('dons_libres');

})->name('dons_libres');



Route::get('/about', function () {

    return view('about');

})->name('about');



Route::get('/prod_serv', function () {

    return view('prod_serv');

})->name('prod_serv');



Route::get('/cmt_ca_marche', function () {

    return view('cmt_ca_marche');

})->name('cmt_ca_marche');







Route::post('/signup', 'InscriptionController@signup');

Route::post('/signup_presta', 'InscriptionController@signup_presta');

Route::post('/command', 'CommandController@getCommand')->middleware('auth:custom');

Route::post('/confirm_command', 'CommandController@confirm')->middleware('auth:custom');

Route::post('/proposition_benef', 'InscriptionController@proposition_benef');


Route::get('/mail', 'MailController@basic_email');



Route::post('/mail_contact', 'MailController@mail_contact');

Route::post('/mail_dons_libres', 'MailController@mail_dons_libres');



Route::get('/facture', function () {

    return view('facture');

});







Route::get('/dash-prestataire', 'DashPrestataireController@showDash')->name('presta-dash')->middleware('auth:prestataire');

Route::get('/dash-prestataire-valid', 'DashPrestataireController@showvalidBon')->name('presta-valid-bon')->middleware('auth:prestataire');

Route::get('/dash-prestataire-list-bon', 'DashPrestataireController@showlistBon')->name('presta-list-bon')->middleware('auth:prestataire');

Route::post('/validbon', 'DashPrestataireController@validBon');

Route::post('/consommerbon', 'DashPrestataireController@consommer');



Route::get('/list_communes', function () {

    $communes = ['Abobo', 'Adjamé', 'Atécoubé',

    'Cocody', 'Koumassi', 'Marcory',

    'Plateau', 'Port-bouet', 'Treichville', 'Yopougon', 'Autre commune'];

    return $communes;

});

Route::get('/list_country', function () {

    $country = [
            "AC"=>"Île de l'Ascension",
            "AD"=>"Andorre",
            "AE"=>"Émirats arabes unis",
            "AF"=>"Afghanistan",
            "AG"=>"Antigua-et-Barbuda",
            "AI"=>"Anguilla",
            "AL"=>"Albanie",
            "AM"=>"Arménie",
            "AN"=>"Antilles néerlandaises",
            "AO"=>"Angola",
            "AQ"=>"Antarctique",
            "AR"=>"Argentine",
            "AS"=>"Samoa américaines",
            "AT"=>"Autriche",
            "AU"=>"Australie",
            "AW"=>"Aruba",
            "AX"=>"Åland",
            "AZ"=>"Azerbaïdjan",
            "BA"=>"Serbie-et-Monténégro",
            "BB"=>"Barbade",
            "BD"=>"Bangladesh",
            "BE"=>"Belgique",
            "BF"=>"Burkina Faso",
            "BG"=>"Bulgarie",
            "BH"=>"Bahreïn",
            "BI"=>"Burundi",
            "BJ"=>"Bénin",
            "BM"=>"Bermudes",
            "BN"=>"Brunei Darussalam",
            "BO"=>"Bolivie",
            "BR"=>"Brésil",
            "BS"=>"Bahamas",
            "BT"=>"Bhoutan",
            "BV"=>"Île Bouvet",
            "BW"=>"Botswana",
            "BY"=>"Biélorussie",
            "BZ"=>"Bélize",
            "CA"=>"Canada",
            "CC"=>"Îles Cocos",
            "CD"=>"République démocratique du Congo",
            "CF"=>"République centrafricaine",
            "CG"=>"République du Congo",
            "CH"=>"Suisse",
            "CI"=>"Côte d'Ivoire",
            "CK"=>"Îles Cook",
            "CL"=>"Chili",
            "CM"=>"Cameroun",
            "CN"=>"Chine",
            "CO"=>"Colombie",
            "CR"=>"Costa Rica",
            "CU"=>"Cuba",
            "CV"=>"Cap-Vert",
            "CX"=>"Île Christmas",
            "CY"=>"Chypre",
            "CZ"=>"République tchèque",
            "DE"=>"Allemagne",
            "DJ"=>"Djibouti",
            "DK"=>"Danemark",
            "DM"=>"Dominique",
            "DO"=>"République dominicaine",
            "DZ"=>"Algérie",
            "EC"=>"Équateur",
            "EE"=>"Estonie",
            "EG"=>"Égypte",
            "EH"=>"Sahara occidental",
            "ER"=>"Érythrée",
            "ES"=>"Espagne",
            "ET"=>"Éthiopie",
            "FI"=>"Finlande",
            "FJ"=>"Fidji",
            "FK"=>"Îles Malouines",
            "FM"=>"Micronésie",
            "FO"=>"Îles Féroé",
            "FR"=>"France",
            "FX"=>"France métropolitaine",
            "GA"=>"Gabon",
            "GB"=>"Royaume-Uni",
            "GD"=>"Grenade",
            "GE"=>"Géorgie",
            "GF"=>"Guyane",
            "GG"=>"Guernesey",
            "GH"=>"Ghana",
            "GI"=>"Gibraltar",
            "GL"=>"Groenland",
            "GM"=>"Gambie",
            "GN"=>"Guinée",
            "GP"=>"Guadeloupe",
            "GQ"=>"Guinée équatoriale",
            "GR"=>"Grèce",
            "GS"=>"Géorgie du Sud-et-les Îles Sandwich du Sud",
            "GT"=>"Guatemala",
            "GU"=>"Guam",
            "GW"=>"Guinée-Bissau",
            "GY"=>"Guyana",
            "HK"=>"Hong Kong",
            "HM"=>"Îles Heard-et-MacDonald",
            "HN"=>"Honduras",
            "HR"=>"Croatie",
            "HT"=>"Haïti",
            "HU"=>"Hongrie",
            "ID"=>"Indonésie",
            "IE"=>"Irlande",
            "IL"=>"Israël",
            "IM"=>"Île de Man",
            "IN"=>"Inde",
            "IO"=>"Territoire britannique de l'océan Indien",
            "IQ"=>"Irak",
            "IR"=>"Iran",
            "IS"=>"Islande",
            "IT"=>"Italie",
            "JE"=>"Jersey",
            "JM"=>"Jamaïque",
            "JO"=>"Jordanie",
            "JP"=>"Japon",
            "KE"=>"Kenya",
            "KG"=>"Kirghizistan",
            "KH"=>"Cambodge",
            "KI"=>"Kiribati",
            "KM"=>"Comores",
            "KN"=>"Saint-Christophe-et-Niévès",
            "KP"=>"Corée du Nord",
            "KR"=>"Corée du Sud",
            "KW"=>"Koweït",
            "KY"=>"Îles Caïmans",
            "KZ"=>"Kazakhstan",
            "LA"=>"Laos",
            "LB"=>"Liban",
            "LC"=>"Sainte-Lucie",
            "LI"=>"Liechtenstein",
            "LK"=>"Sri Lanka",
            "LR"=>"Libéria",
            "LS"=>"Lesotho",
            "LT"=>"Lituanie",
            "LU"=>"Luxembourg",
            "LV"=>"Lettonie",
            "LY"=>"Libye",
            "MA"=>"Maroc",
            "MC"=>"Monaco",
            "MD"=>"Moldavie",
            "ME"=>"Monténégro",
            "MF"=>"Saint-Martin",
            "MG"=>"Madagascar",
            "MH"=>"Îles Marshall",
            "MK"=>"Macédoine",
            "ML"=>"Mali",
            "MM"=>"Myanmar (Birmanie)",
            "MN"=>"Mongolie",
            "MO"=>"Macau",
            "MP"=>"Îles Mariannes du Nord",
            "MQ"=>"Martinique",
            "MR"=>"Mauritanie",
            "MS"=>"Montserrat",
            "MT"=>"Malte",
            "MU"=>"Maurice",
            "MV"=>"Maldives",
            "MW"=>"Malawi",
            "MX"=>"Mexico",
            "MY"=>"Malaisie",
            "MZ"=>"Mozambique",
            "NA"=>"Namibie",
            "NC"=>"Nouvelle-Calédonie",
            "NE"=>"Niger",
            "NF"=>"Île Norfolk",
            "NG"=>"Nigéria",
            "NI"=>"Nicaragua",
            "NL"=>"Pays-Bas",
            "NO"=>"Norvège",
            "NP"=>"Népal",
            "NR"=>"Nauru",
            "NU"=>"Niue",
            "NZ"=>"Nouvelle-Zélande",
            "OM"=>"Oman",
            "PA"=>"Panamá",
            "PE"=>"Pérou",
            "PF"=>"Tahïti (Polynésie française)",
            "PG"=>"Papouasie-Nouvelle-Guinée",
            "PH"=>"Philippines",
            "PK"=>"Pakistan",
            "PL"=>"Pologne",
            "PM"=>"Saint-Pierre-et-Miquelon",
            "PN"=>"Îles Pitcairn",
            "PR"=>"Porto Rico",
            "PS"=>"Territoires palestiniens occupés",
            "PT"=>"Portugal",
            "PW"=>"Palaos",
            "PY"=>"Paraguay",
            "QA"=>"Qatar",
            "RE"=>"La Réunion",
            "RO"=>"Roumanie",
            "RS"=>"Serbie (Yougoslavie)",
            "RU"=>"Russie",
            "RW"=>"Rwanda",
            "SA"=>"Arabie saoudite",
            "SB"=>"Îles Salomon",
            "SC"=>"Seychelles",
            "SD"=>"Soudan",
            "SE"=>"Suède",
            "SG"=>"Singapour",
            "SH"=>"Sainte-Hélène",
            "SI"=>"Slovénie",
            "SJ"=>"Svalbard et Jan Mayen",
            "SK"=>"Slovaquie",
            "SL"=>"Sierra Leone",
            "SM"=>"Saint-Marin",
            "SN"=>"Sénégal",
            "SO"=>"Somalie",
            "SR"=>"Suriname",
            "ST"=>"Sao Tomé-et-Principe",
            "SV"=>"Salvador",
            "SY"=>"Syrie",
            "SZ"=>"Swaziland",
            "TC"=>"Îles Turques-et-Caïques",
            "TD"=>"Tchad",
            "TF"=>"Terres australes et antarctiques françaises",
            "TG"=>"Togo",
            "TH"=>"Thaïlande",
            "TJ"=>"Tadjikistan",
            "TK"=>"Tokelau",
            "TL"=>"Timor oriental",
            "TM"=>"Turkménistan",
            "TN"=>"Tunisie",
            "TO"=>"Tonga",
            "TR"=>"Turquie",
            "TT"=>"Trinité-et-Tobago",
            "TV"=>"Tuvalu",
            "TW"=>"Taïwan",
            "TZ"=>"Tanzanie",
            "UA"=>"Ukraine",
            "UG"=>"Ouganda",
            "UM"=>"Îles mineures éloignées des États-Unis",
            "US"=>"États-Unis(USA)",
            "UY"=>"Uruguay",
            "UZ"=>"Ouzbékistan",
            "VA"=>"Cité du Vatican",
            "VC"=>"Saint-Vincent-et-les-Grenadines",
            "VE"=>"Venezuela",
            "VG"=>"Îles Vierges britanniques",
            "VI"=>"Îles Vierges(US)",
            "VN"=>"Viêt Nam",
            "VU"=>"Vanuatu",
            "WF"=>"Wallis-et-Futuna",
            "WS"=>"Samoa",
            "XK"=>"République du Kosovo",
            "YE"=>"Yémen",
            "YT"=>"Mayotte",
            "YU"=>"Serbia and Montenegro",
            "ZA"=>"Afrique du Sud",
            "ZM"=>"Zambie",
            "ZW"=>"Zimbabwe"
    ];

    return $country;
});



Route::get('/dash-donateur', 'DonateurController@home')->name('dona-dash')->middleware('auth:custom');


//Route::get('/dash-donateur', 'DashDonateurController@home')->name('dona-dash')->middleware('auth:custom');

Route::get('/details-commande/{cmde}', 'DonateurController@detail_commande')->middleware('auth:custom');
