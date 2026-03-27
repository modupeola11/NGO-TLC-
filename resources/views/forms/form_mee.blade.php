
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TKP Forms">
    <meta name="author" content="TKP Missions">

    <!-- Favicon -->
    <link rel="shortcut icon" href="http://forms.tkpmission.org/favicon.ico">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="RButDmLyVx6lywL6aJdGUXA89DBlnUIWtxGSXp6F">

    <title>Register for a Program | TKP Forms</title>

    <!-- Styles -->
    <link href="http://forms.tkpmission.org/css/bootstrap.min.css" rel="stylesheet">

            			
		
		<style type="text/css">
			body {
				background: skyblue !important;
				/*background: no-repeat bottom url('http://forms.tkpmission.org/img/bg.png') !important;
				background-size: cover !important;*/
			}
			/*#app {
				background: no-repeat top url('http://forms.tkpmission.org/img/worldmap.jpg') !important;
				background-size: cover;
			}*/
		</style>
	    
    <style type="text/css">
        .table-wrapper {
            overflow-x: scroll;
        }
        textarea {
            resize: vertical;
        }
        .panel-heading a {
            text-decoration: none;
        }
        .card {
            box-shadow: 0px 0px 2px 1px rgba(0,0,0,.45);
            margin: auto 5px;
            border-width: 2px;
        }
        * {
            border-radius: 0px !important;
        }
        .panel, .form-control, .btn, .input-group, .well {
            border-width: 2px;
        }
    </style>
</head>
<body style="background: #333;">
    <div id="app">
                
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                                            
                    
                                            

<div class="clearfix">
	<br>
</div>

<div class="row">
			<div class="col-md-8 col-md-offset-2">
			<div class="row">
				
									<h2 style="padding-left: 3px; padding-right: 2px;">
						MEE 2025
													<span class="badge" style="margin-left: -3px;">
								form closes Thursday, Apr 03 2025
							</span>
											</h2>
								<div class="col-md-12 card" style="background: #f7f7f7;">
											<div class="clearfix"></div>
						<form action="http://forms.tkpmission.org/program/missionary-exposure-experience/register" method="POST">
	<div class="form-group">
		<input type="hidden" name="_token" value="RButDmLyVx6lywL6aJdGUXA89DBlnUIWtxGSXp6F">
	</div>

	

	<div class="form-group">
		<input name="program_id" type="hidden" class="form-control" value="61" >
	</div>

	
				
				
				

	<div class="form-group">
		<label class="text-primary">If you have registered once before enter your email to autoload some fields/data</label>
		<div class="input-group">
			<input id="emailToUse" type="email" class="form-control" placeholder="Enter Email to load data">
	      	<a id="loadViaEmail" href="javascript:void(0);" class="btn btn-primary input-group-addon">Load</a>
	    </div>
	</div>

	        <div class="panel panel-primary">
    <div class="panel-heading">Section 1: Bio Data</div>
    <div class="panel-body">
    	<div class="form-group "> 
    <div id="preview">
        <label for="passport">Passport: <span class="text-danger">*</span></label>
                <img class="thumbnail img-responsive center-block change_passport" src="http://forms.tkpmission.org/img/user.jpg" alt="Avatar" height="150px" width="150px">
        
        
            </div>
    <div class="center-block text-center" style="position:abolute; margin: -30px auto 20px auto; z-index: 9;">
        <a class="change_passport btn btn-xs btn-primary btn-cta">change</a>
    </div>
</div><div class="row">
	<div class="form-group col-md-4">
		<label>Title </label>
		<input type="text" name="title" placeholder="Title" class="form-control" value="">
		<span class="help-block">e.g. (Mr., Mrs., Miss, Chief, Dr., Prof, Rev, etc.)</span>
	</div>
	<div class="form-group col-md-8">
		<label>Name <span class="text-danger">*</span></label>
		<input type="text" name="name" placeholder="Name" class="form-control" value="" required>
		<span class="help-block">Name in full(Firstname Middlename Surname)</span>
	</div>
</div>
<div class="row">
	<div class="form-group col-md-5">
		<label>Telephone <span class="text-danger">*</span></label>
		<input type="text" name="telephone" placeholder="Telephone" class="form-control" value="" minlength="8" maxlength="16" required>
	</div>
	<div class="form-group col-md-7">
		<label>Email </label>
		<input type="email" required name="email" placeholder="Email" class="form-control" value="" >
	</div>
</div>
<div class="row">
	<div class="form-group col-md-4">
		<label>Gender <span class="text-danger">*</span></label>
		<div>
			<label class="radio-inline">
				<div><input class="styled" name="gender" type="radio" value="male" checked></div>
				Male
			</label>
			<br>
			<label class="radio-inline">
				<div><input class="styled" name="gender" type="radio" value="female" ></div>
				Female
			</label>
		</div>
	</div>

			<div class="form-group col-md-8">
			<label>Country (other than Nigeria)</label>
			<select name="country" class="form-control">
				<option value=""></option>
					                <option value="Afghanistan" >Afghanistan</option>
					                <option value="Albania" >Albania</option>
					                <option value="Algeria" >Algeria</option>
					                <option value="American Samoa" >American Samoa</option>
					                <option value="Andorra" >Andorra</option>
					                <option value="Angola" >Angola</option>
					                <option value="Anguilla" >Anguilla</option>
					                <option value="Antarctica" >Antarctica</option>
					                <option value="Antigua and Barbuda" >Antigua and Barbuda</option>
					                <option value="Argentina" >Argentina</option>
					                <option value="Armenia" >Armenia</option>
					                <option value="Aruba" >Aruba</option>
					                <option value="Australia" >Australia</option>
					                <option value="Austria" >Austria</option>
					                <option value="Azerbaijan" >Azerbaijan</option>
					                <option value="Bahamas" >Bahamas</option>
					                <option value="Bahrain" >Bahrain</option>
					                <option value="Bangladesh" >Bangladesh</option>
					                <option value="Barbados" >Barbados</option>
					                <option value="Belarus" >Belarus</option>
					                <option value="Belgium" >Belgium</option>
					                <option value="Belize" >Belize</option>
					                <option value="Benin" >Benin</option>
					                <option value="Bermuda" >Bermuda</option>
					                <option value="Bhutan" >Bhutan</option>
					                <option value="Bolivia" >Bolivia</option>
					                <option value="Bosnia and Herzegowina" >Bosnia and Herzegowina</option>
					                <option value="Botswana" >Botswana</option>
					                <option value="Bouvet Island" >Bouvet Island</option>
					                <option value="Brazil" >Brazil</option>
					                <option value="British Indian Ocean Territory" >British Indian Ocean Territory</option>
					                <option value="Brunei Darussalam" >Brunei Darussalam</option>
					                <option value="Bulgaria" >Bulgaria</option>
					                <option value="Burkina Faso" >Burkina Faso</option>
					                <option value="Burundi" >Burundi</option>
					                <option value="Cambodia" >Cambodia</option>
					                <option value="Cameroon" >Cameroon</option>
					                <option value="Canada" >Canada</option>
					                <option value="Cape Verde" >Cape Verde</option>
					                <option value="Cayman Islands" >Cayman Islands</option>
					                <option value="Central African Republic" >Central African Republic</option>
					                <option value="Chad" >Chad</option>
					                <option value="Chile" >Chile</option>
					                <option value="China" >China</option>
					                <option value="Christmas Island" >Christmas Island</option>
					                <option value="Cocos (Keeling) Islands" >Cocos (Keeling) Islands</option>
					                <option value="Colombia" >Colombia</option>
					                <option value="Comoros" >Comoros</option>
					                <option value="Congo" >Congo</option>
					                <option value="Congo, the Democratic Republic of the" >Congo, the Democratic Republic of the</option>
					                <option value="Cook Islands" >Cook Islands</option>
					                <option value="Costa Rica" >Costa Rica</option>
					                <option value="Cote d&#039;Ivoire" >Cote d&#039;Ivoire</option>
					                <option value="Croatia (Hrvatska)" >Croatia (Hrvatska)</option>
					                <option value="Cuba" >Cuba</option>
					                <option value="Cyprus" >Cyprus</option>
					                <option value="Czech Republic" >Czech Republic</option>
					                <option value="Denmark" >Denmark</option>
					                <option value="Djibouti" >Djibouti</option>
					                <option value="Dominica" >Dominica</option>
					                <option value="Dominican Republic" >Dominican Republic</option>
					                <option value="East Timor" >East Timor</option>
					                <option value="Ecuador" >Ecuador</option>
					                <option value="Egypt" >Egypt</option>
					                <option value="El Salvador" >El Salvador</option>
					                <option value="Equatorial Guinea" >Equatorial Guinea</option>
					                <option value="Eritrea" >Eritrea</option>
					                <option value="Estonia" >Estonia</option>
					                <option value="Ethiopia" >Ethiopia</option>
					                <option value="Falkland Islands (Malvinas)" >Falkland Islands (Malvinas)</option>
					                <option value="Faroe Islands" >Faroe Islands</option>
					                <option value="Fiji" >Fiji</option>
					                <option value="Finland" >Finland</option>
					                <option value="France" >France</option>
					                <option value="France Metropolitan" >France Metropolitan</option>
					                <option value="French Guiana" >French Guiana</option>
					                <option value="French Polynesia" >French Polynesia</option>
					                <option value="French Southern Territories" >French Southern Territories</option>
					                <option value="Gabon" >Gabon</option>
					                <option value="Gambia" >Gambia</option>
					                <option value="Georgia" >Georgia</option>
					                <option value="Germany" >Germany</option>
					                <option value="Ghana" >Ghana</option>
					                <option value="Gibraltar" >Gibraltar</option>
					                <option value="Greece" >Greece</option>
					                <option value="Greenland" >Greenland</option>
					                <option value="Grenada" >Grenada</option>
					                <option value="Guadeloupe" >Guadeloupe</option>
					                <option value="Guam" >Guam</option>
					                <option value="Guatemala" >Guatemala</option>
					                <option value="Guinea" >Guinea</option>
					                <option value="Guinea-Bissau" >Guinea-Bissau</option>
					                <option value="Guyana" >Guyana</option>
					                <option value="Haiti" >Haiti</option>
					                <option value="Heard and Mc Donald Islands" >Heard and Mc Donald Islands</option>
					                <option value="Holy See (Vatican City State)" >Holy See (Vatican City State)</option>
					                <option value="Honduras" >Honduras</option>
					                <option value="Hong Kong" >Hong Kong</option>
					                <option value="Hungary" >Hungary</option>
					                <option value="Iceland" >Iceland</option>
					                <option value="India" >India</option>
					                <option value="Indonesia" >Indonesia</option>
					                <option value="Iran (Islamic Republic of)" >Iran (Islamic Republic of)</option>
					                <option value="Iraq" >Iraq</option>
					                <option value="Ireland" >Ireland</option>
					                <option value="Israel" >Israel</option>
					                <option value="Italy" >Italy</option>
					                <option value="Jamaica" >Jamaica</option>
					                <option value="Japan" >Japan</option>
					                <option value="Jordan" >Jordan</option>
					                <option value="Kazakhstan" >Kazakhstan</option>
					                <option value="Kenya" >Kenya</option>
					                <option value="Kiribati" >Kiribati</option>
					                <option value="Korea, Democratic People&#039;s Republic of" >Korea, Democratic People&#039;s Republic of</option>
					                <option value="Korea, Republic of" >Korea, Republic of</option>
					                <option value="Kuwait" >Kuwait</option>
					                <option value="Kyrgyzstan" >Kyrgyzstan</option>
					                <option value="Lao, People&#039;s Democratic Republic" >Lao, People&#039;s Democratic Republic</option>
					                <option value="Latvia" >Latvia</option>
					                <option value="Lebanon" >Lebanon</option>
					                <option value="Lesotho" >Lesotho</option>
					                <option value="Liberia" >Liberia</option>
					                <option value="Libyan Arab Jamahiriya" >Libyan Arab Jamahiriya</option>
					                <option value="Liechtenstein" >Liechtenstein</option>
					                <option value="Lithuania" >Lithuania</option>
					                <option value="Luxembourg" >Luxembourg</option>
					                <option value="Macau" >Macau</option>
					                <option value="Macedonia, The Former Yugoslav Republic of" >Macedonia, The Former Yugoslav Republic of</option>
					                <option value="Madagascar" >Madagascar</option>
					                <option value="Malawi" >Malawi</option>
					                <option value="Malaysia" >Malaysia</option>
					                <option value="Maldives" >Maldives</option>
					                <option value="Mali" >Mali</option>
					                <option value="Malta" >Malta</option>
					                <option value="Marshall Islands" >Marshall Islands</option>
					                <option value="Martinique" >Martinique</option>
					                <option value="Mauritania" >Mauritania</option>
					                <option value="Mauritius" >Mauritius</option>
					                <option value="Mayotte" >Mayotte</option>
					                <option value="Mexico" >Mexico</option>
					                <option value="Micronesia, Federated States of" >Micronesia, Federated States of</option>
					                <option value="Moldova, Republic of" >Moldova, Republic of</option>
					                <option value="Monaco" >Monaco</option>
					                <option value="Mongolia" >Mongolia</option>
					                <option value="Montserrat" >Montserrat</option>
					                <option value="Morocco" >Morocco</option>
					                <option value="Mozambique" >Mozambique</option>
					                <option value="Myanmar" >Myanmar</option>
					                <option value="Namibia" >Namibia</option>
					                <option value="Nauru" >Nauru</option>
					                <option value="Nepal" >Nepal</option>
					                <option value="Netherlands" >Netherlands</option>
					                <option value="Netherlands Antilles" >Netherlands Antilles</option>
					                <option value="New Caledonia" >New Caledonia</option>
					                <option value="New Zealand" >New Zealand</option>
					                <option value="Nicaragua" >Nicaragua</option>
					                <option value="Niger" >Niger</option>
					                <option value="Nigeria" >Nigeria</option>
					                <option value="Niue" >Niue</option>
					                <option value="Norfolk Island" >Norfolk Island</option>
					                <option value="Northern Mariana Islands" >Northern Mariana Islands</option>
					                <option value="Norway" >Norway</option>
					                <option value="Oman" >Oman</option>
					                <option value="Pakistan" >Pakistan</option>
					                <option value="Palau" >Palau</option>
					                <option value="Panama" >Panama</option>
					                <option value="Papua New Guinea" >Papua New Guinea</option>
					                <option value="Paraguay" >Paraguay</option>
					                <option value="Peru" >Peru</option>
					                <option value="Philippines" >Philippines</option>
					                <option value="Pitcairn" >Pitcairn</option>
					                <option value="Poland" >Poland</option>
					                <option value="Portugal" >Portugal</option>
					                <option value="Puerto Rico" >Puerto Rico</option>
					                <option value="Qatar" >Qatar</option>
					                <option value="Reunion" >Reunion</option>
					                <option value="Romania" >Romania</option>
					                <option value="Russian Federation" >Russian Federation</option>
					                <option value="Rwanda" >Rwanda</option>
					                <option value="Saint Kitts and Nevis" >Saint Kitts and Nevis</option>
					                <option value="Saint Lucia" >Saint Lucia</option>
					                <option value="Saint Vincent and the Grenadines" >Saint Vincent and the Grenadines</option>
					                <option value="Samoa" >Samoa</option>
					                <option value="San Marino" >San Marino</option>
					                <option value="Sao Tome and Principe" >Sao Tome and Principe</option>
					                <option value="Saudi Arabia" >Saudi Arabia</option>
					                <option value="Senegal" >Senegal</option>
					                <option value="Seychelles" >Seychelles</option>
					                <option value="Sierra Leone" >Sierra Leone</option>
					                <option value="Singapore" >Singapore</option>
					                <option value="Slovakia (Slovak Republic)" >Slovakia (Slovak Republic)</option>
					                <option value="Slovenia" >Slovenia</option>
					                <option value="Solomon Islands" >Solomon Islands</option>
					                <option value="Somalia" >Somalia</option>
					                <option value="South Africa" >South Africa</option>
					                <option value="South Georgia and the South Sandwich Islands" >South Georgia and the South Sandwich Islands</option>
					                <option value="Spain" >Spain</option>
					                <option value="Sri Lanka" >Sri Lanka</option>
					                <option value="St. Helena" >St. Helena</option>
					                <option value="St. Pierre and Miquelon" >St. Pierre and Miquelon</option>
					                <option value="Sudan" >Sudan</option>
					                <option value="Suriname" >Suriname</option>
					                <option value="Svalbard and Jan Mayen Islands" >Svalbard and Jan Mayen Islands</option>
					                <option value="Swaziland" >Swaziland</option>
					                <option value="Sweden" >Sweden</option>
					                <option value="Switzerland" >Switzerland</option>
					                <option value="Syrian Arab Republic" >Syrian Arab Republic</option>
					                <option value="Taiwan, Province of China" >Taiwan, Province of China</option>
					                <option value="Tajikistan" >Tajikistan</option>
					                <option value="Tanzania, United Republic of" >Tanzania, United Republic of</option>
					                <option value="Thailand" >Thailand</option>
					                <option value="Togo" >Togo</option>
					                <option value="Tokelau" >Tokelau</option>
					                <option value="Tonga" >Tonga</option>
					                <option value="Trinidad and Tobago" >Trinidad and Tobago</option>
					                <option value="Tunisia" >Tunisia</option>
					                <option value="Turkey" >Turkey</option>
					                <option value="Turkmenistan" >Turkmenistan</option>
					                <option value="Turks and Caicos Islands" >Turks and Caicos Islands</option>
					                <option value="Tuvalu" >Tuvalu</option>
					                <option value="Uganda" >Uganda</option>
					                <option value="Ukraine" >Ukraine</option>
					                <option value="United Arab Emirates" >United Arab Emirates</option>
					                <option value="United Kingdom" >United Kingdom</option>
					                <option value="United States" >United States</option>
					                <option value="United States Minor Outlying Islands" >United States Minor Outlying Islands</option>
					                <option value="Uruguay" >Uruguay</option>
					                <option value="Uzbekistan" >Uzbekistan</option>
					                <option value="Vanuatu" >Vanuatu</option>
					                <option value="Venezuela" >Venezuela</option>
					                <option value="Vietnam" >Vietnam</option>
					                <option value="Virgin Islands (British)" >Virgin Islands (British)</option>
					                <option value="Virgin Islands (U.S.)" >Virgin Islands (U.S.)</option>
					                <option value="Wallis and Futuna Islands" >Wallis and Futuna Islands</option>
					                <option value="Western Sahara" >Western Sahara</option>
					                <option value="Yemen" >Yemen</option>
					                <option value="Yugoslavia" >Yugoslavia</option>
					                <option value="Zambia" >Zambia</option>
					                <option value="Zimbabwe" >Zimbabwe</option>
							</select>
			
		</div>
	</div>    	<div class="row">
    		<div class="form-group col-md-6">
    			<div class="form-group">
					<label>Age <span class="text-danger">*</span></label>
					<input type="text" name="age" placeholder="Age" class="form-control" value="" required>
    			</div>
				<div class="form-group">
					<label>Maital Status <span class="text-danger">*</span></label>
					<div>
						<label class="radio-inline">
							<input class="styled" name="marital_status" type="radio" value="single" checked>
							Single
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="marital_status" type="radio" value="married" >
							Married
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="marital_status" type="radio" value="divorced" >
							Divorced
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="marital_status" type="radio" value="engaged" >
							Engaged
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="marital_status" type="radio" value="widowed" >
							Widowed
						</label>
					</div>
				</div>
				<div class="form-group">
					<label>What language(s) do you speak? <span class="text-danger">*</span></label>
					<input type="text" name="languages_you_speak" class="form-control" placeholder="Languages you speak" required value="" />
				</div>
			</div>
			<div class="form-group col-md-6">
				<div class="form-group">
					<label>Profession <span class="text-danger">*</span></label>
					<input type="text" name="profession" placeholder="Profession" class="form-control" value="">
					<span class="help-block">(write your Department &amp; level if you are a Student)</span>
				</div>
				<div class="form-group">
					<label>Occupation </label>
					<input type="text" name="occupation" placeholder="Occupation" class="form-control" value="">
				</div>
				<div class="form-group">
					<label>Which of the following do you have? </label>
					<div>
						<label class="checkbox-inline">
							<input  class="styled" type="checkbox" name="national_id_card" value="1" > National ID Card
						</label>
						<br>
						<label class="checkbox-inline">
							<input  class="styled" type="checkbox" name="drivers_license" value="1" > Drivers License
						</label>
						<br>
						<label class="checkbox-inline">
							<input  class="styled" type="checkbox" name="international_passport" value="1" > International Passport
						</label>
					</div>
				</div>
			</div>
    	</div>
    </div>
</div>

<div class="panel panel-primary">
    <div class="panel-heading">Section 2: Address</div>
    <div class="panel-body">
    	<div class="form-group">
			<label>Contact Address <span class="text-danger">*</span></label>
			<textarea class="form-control" name="contact_address" rows="2" placeholder="Contact Address" required></textarea>
		</div>
		<div class="form-group">
			<label>Postal Address </label>
			<input type="text" name="postal_address" class="form-control" placeholder="Postal Address" value="" />
		</div>
    </div>
</div>

<div class="panel panel-primary">
    <div class="panel-heading">Section 3: Next of Kin</div>
    <div class="panel-body">
    	<div class="form-group">
			<label>Next of Kin </label>
			<input type="text" name="next_of_kin" class="form-control" placeholder="Next of Kin" value="" />
		</div>
    	<div class="form-group">
			<label>Next of Kin Address </label>
			<textarea class="form-control" name="next_of_kin_address" rows="2" placeholder="Next of Kin Address" ></textarea>
		</div>
    </div>
</div>

<div class="panel panel-primary">
    <div class="panel-heading">Section 4: Spiritual</div>
    <div class="panel-body">
    	<div class="row">
    		<div class="form-group col-md-6">
				<label>Are you born again <span class="text-danger">*</span></label>
				<div>
					<label class="radio-inline">
						<input class="styled" name="born_again" type="radio" value="yes" checked>
						Yes
					</label>
					<br>
					<label class="radio-inline">
						<input class="styled" name="born_again" type="radio" value="no" >
						No
					</label>
					<br>
					<label class="radio-inline">
						<input class="styled" name="born_again" type="radio" value="not sure" >
						Not Sure
					</label>
				</div>
			</div>
	    	<div class="form-group col-md-6">
				<label>When? </label>
				<input type="text" name="when_born_again" class="form-control" placeholder="When?" value="" />
			</div>
    	</div>
    	<div class="form-group">
			<label>Salvation Experience </label>
			<textarea class="form-control" name="salvation_experience" rows="2" placeholder="Salvation Experience"></textarea>
		</div>
    	<div class="form-group">
			<label>Have you been involved in evangelism or outreaches? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="involved_in_evangelism_before" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="involved_in_evangelism_before" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
    	<div class="form-group">
			<label>Have you ever led someone to Christ? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="ever_led_someone_to_christ" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="ever_led_someone_to_christ" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
		<div class="form-group">
			<label>What is/are your expectation(s) from this short-term missionary work? </label>
			<textarea class="form-control" name="expectations" rows="2" placeholder="Expectations"></textarea>
		</div>
		<div class="form-group">
			<label>Do you have tattoo on your body? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="tattoo" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="tattoo" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
    </div>
</div>

<div class="panel panel-primary">
    <div class="panel-heading">Section 5</div>
    <div class="panel-body">
    	<div class="form-group">
			<label>Your Local Church &amp; Denomination <span class="text-danger">*</span></label>
			<input type="text" name="local_church_and_denomination" class="form-control" placeholder="Local Church" required value="" />
		</div>
    	<div class="form-group">
			<label>Campus Fellowship <small>(if a Student)</small></label>
			<input type="text" name="campus_fellowship" class="form-control" placeholder="Campus Fellowship" value="" />
		</div>
    	<div class="row">
    		<div class="form-group col-md-6">
				<label>Pastor's Name </label>
				<input type="text" name="pastors_name" class="form-control" placeholder="Pastors Name" value="" />
			</div>
			<div class="form-group col-md-6">
				<label>Pastor's Address </label>
				<input type="text" name="pastors_address" class="form-control" placeholder="Pastors Address" value="" />
			</div>
    	</div>
    	<div class="form-group">
			<label>What is your role in the Church/Fellowship? </label>
			<input type="text" name="role_in_church" class="form-control" placeholder="Role in Church" value="" />
		</div>
    	<div class="form-group">
			<label>Are your Parents/Spouse/Next of Kin in support of your interest in missions? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="in_support_of_your_interest_in_missions" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="in_support_of_your_interest_in_missions" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
    	<div class="form-group">
			<label>Are you generally in good health? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="are_you_in_good_health" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="are_you_in_good_health" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
    	<div class="form-group">
			<label>Do you have any physical handicap? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="physically_challenged" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="physically_challenged" type="radio" value="1" >
					Yes
				</label>
			</div>
			
		</div>
    	<div class="form-group">
			
			
		</div>
    	<div class="form-group">
			<label>Do you drive? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="do_you_drive" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="do_you_drive" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
    	
    	<div class="form-group">
			<label>Have you been involved in any TKP Programs/outreaches before? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="involved_in_tkp_programs_or_outreaches" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="involved_in_tkp_programs_or_outreaches" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
    	<div class="form-group">
			<label>Which one? </label>
			<input type="text" name="which_one" class="form-control" placeholder="Which one?" value="" />
		</div>
    	
    	<div class="form-group">
			<label>Have you participated in MEE before <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input class="styled" name="participated_in_mee_before" type="radio" value="0" checked>
					No
				</label>
				<br>
				<label class="radio-inline">
					<input class="styled" name="participated_in_mee_before" type="radio" value="1" >
					Yes
				</label>
			</div>
		</div>
		<div class="form-group">
			<label>When you participated in MEE? <small>(tick the editions as appropriate)</small></label>
			<div>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2023" multiple> 2023
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2022" multiple> 2022
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2021" multiple> 2021
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2020" multiple> 2020
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2019" multiple> 2019
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2018" multiple> 2018
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2017" multiple> 2017
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2016" multiple> 2016
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2015" multiple> 2015
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2014" multiple> 2014
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2013" multiple> 2013
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2012" multiple> 2012
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2011" multiple> 2011
					</label>
									<label class="checkbox-inline">
						<input class="styled" type="checkbox" name="when_you_participated_in_mee[]" value="2010" multiple> 2010
					</label>
							</div>
			
		</div>
		<div class="form-group">
			<label>Where do you intend to Participate in this coming MEE? <span class="text-danger">*</span></label>
			<div>
				<label class="radio-inline">
					<input  class="styled" type="radio" name="where_do_you_intend_to_participate" required value="benin republic" checked> Benin Republic
				</label>
				<br>
				<label class="radio-inline">
					<input  class="styled" type="radio" name="where_do_you_intend_to_participate" required value="Nigeria" > Nigeria
				</label>
				<br>
				<label class="radio-inline">
					<input  class="styled" type="radio" name="where_do_you_intend_to_participate" required value="cameroon" > Cameroon
				</label>
				<br>
				<label class="radio-inline">
					<input  class="styled" type="radio" name="where_do_you_intend_to_participate" required value="ghana" > Ghana
				</label>
				<br>
				<label class="radio-inline">
					<input  class="styled" type="radio" name="where_do_you_intend_to_participate" required value="uganda" > Uganda
				</label>
				
			</div>
		</div>
		<div class="form-group">
			<label>Explain briefly what you understand by &ldquo;Local and Global Missions&rdquo;, and cite biblical references: <span class="text-danger">*</span></label>
			<textarea class="form-control" name="understanding_of_local_and_global_missions" rows="2" placeholder="" required></textarea>
		</div>
		<div class="form-group">
			<label>How will you explain Matthew 24:14? <span class="text-danger">*</span></label>
			<textarea class="form-control" name="explain_mathew_24_vs_14" rows="2" placeholder="" required></textarea>
		</div>
		
		        
		        
		        
		        
		        
		        
		
    </div>
</div>

<p>
    <strong><u>IMPORTANT  INFORMATION FOR THE PARTICIPANTS:</u></strong></p>
<ul type="disc">
  <li>The date       of the outreach is: Thursday 28th March to Monday 1st April, 2024.</li>
  <li>Orientation       Kicks off by 7pm Prompt, at TKP Head Office, Ilorin on Wednesday 27th March, 2024.</li>
  <li>You are expected to come with your valid International Passport or ECOWAS Traveling Document. If you need guidance on how to obtain your traveling document, contact us, so we can guide you.</li>
  <li>This       mission outreach will be sandwiched with sessions of biblical teachings on       how you can make impact for God in your generation.</li>
  <li>
      #15,000 participants going to Benin Republic for other locations see details  <a target="_blank" href="https://tkpmission.org/mee-2020-cost-of-participation/">here.</a>
  </li>
  <li>If any       inconsistency is discovered in the information you supplied; TKP authority       has the right to disallow your participation in the outreach.</li>
  <li>The       registration form must be submitted on or before Saturday 21st March, 2024. </li>
</ul>
<p>My signature below indicates the following: <strong><em>(ensure  you have read through all the pages of the FORM before appending your  signature)</em></strong></p>
<ul>
  <li>To the best of my knowledge,  all of the information in this application is true and complete.&nbsp; I also authorize TKP to make such inquiries  into my personal employment, medical history or other related matters as may be  necessary in arriving at an acceptance decision.&nbsp; I hereby release employers, schools or  persons from all liability in responding to inquiries in connection with my  registration.</li>
</ul>
<ol start="2" type="A">
  <li>I have       read and understand and will comply with TKP Statement on Suffering Loss       and Standards of Moral Conduct.</li>
</ol>

<p><strong><u>TKP Statement on Suffering Loss</u></strong></p>
<p>Every MEE participant is expected to have the following  understanding:</p>
<p>1.) That I am led of God to participate in MEE.</p>
<p>2.)&nbsp; That I have informed my  parents/guardian/pastor that am going to the field through TKP.</p>
<p>3.)&nbsp; That there could be  instance of robbery, danger or unforeseen act of violence that may deprive me  of my human right, cause loss of property, injury or death. These may be beyond  the control of TKP</p>
<p>4.)&nbsp; I must depend on God  absolutely even though TKP leaders will do all within their capacity to protect  and defend all participants. </p>
<p>5.) That I will bear the cost for any medical needs I might have  during this travel to and fro.</p>
<p>6.)&nbsp; Therefore, I will not  hold TKP responsible or file a lawsuit against her should I suffer loss; that  may include loss, damage, denial, demise, or trouble. </p>
<p><strong><u>Standards  of Moral Conduct</u></strong><strong><u> </u></strong><br />
  TKP&rsquo;s standard of moral behavior is based on God&rsquo;s word (the Bible).  A lifestyle of faith and morality that is based on the Bible is expected from  all MEE participants.</p>
<ol>
  <li><u>Criminal Acts.</u>&nbsp; An illegal act can make any  participant lose his/her opportunity to participate in MEE.</li>
  <li><u>Other forms of immoral behavior</u>. TKP will  discipline any behavior that contradicts her moral standard. Such behavior as  adultery, fornication, homosexual activity, child molestation and alcohol or  drug abuse. This may involve inter alia, inviting the Law Enforcement Agency to  arrest anybody cut in any of these ungodly acts.</li>
</ol>

<div class="form-group">
	<p class="text-primary text-center">Information supplied will be treated with high confidentiality and will not be released to anyone. They are only meant for further communication with you.</p>
</div>	
	<div class="text-center">
       <button type="submit" class="btn btn-primary">Submit</button>
	</div>
</form>						<br>
									</div>
			</div>
		</div>
	</div>
<br><br><br>
                                    </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="http://forms.tkpmission.org/js/jquery.min.js"></script>
    <script src="http://forms.tkpmission.org/js/bootstrap.min.js"></script>

            			<!-- AJAX Pic Upload - passport n signature -->
	    <form id="passport" name="passport" method="POST" enctype="multipart/form-data" class="center-block text-center" style="opacity: 0; position:absolute; margin-top:-50px; z-index: -1;">
	        <input type="hidden" name="_token" value="RButDmLyVx6lywL6aJdGUXA89DBlnUIWtxGSXp6F">
	        <input type="file" name="passport_temp" class="form-control input-sm" accept="image/gif, image/jpeg, image/png" onchange="$('#passport').submit(); this.value='';" form="passport" hidden>
	    </form>
	    <form id="signature" name="signature" method="POST" enctype="multipart/form-data" class="center-block text-center" style="opacity: 0; position:absolute; margin-top:-50px; z-index: -1;">
	        <input type="hidden" name="_token" value="RButDmLyVx6lywL6aJdGUXA89DBlnUIWtxGSXp6F">
	        <input type="file" name="signature_temp" class="form-control input-sm" accept="image/gif, image/jpeg, image/png" onchange="$('#signature').submit(); this.value='';" form="signature" hidden>
	    </form>
	    <script type='text/javascript'>
	        $('.change_passport').click(function(e) {
	            e.preventDefault();
	            $('input[name="passport_temp"]').click();
	        });

	        $("#passport").on('submit',(function(e) {
	          e.preventDefault();
	          $.ajax({
	            url: "http://forms.tkpmission.org/upload-passport",
	            type: 'POST',
	            data:  new FormData(this),
	            contentType: false,
	            cache: false,
	            processData:false,
	            error:function(err){
	                alert("Passport Upload FAILED!");
		            console.error(err);
		        },
	            success: function(data) {
	                if(data=='invalid file') {
		                alert('Invalid File Format');
	                } else {
		                 // view uploaded file.
		                 // $('#preview').html(data);
		                 $('img.change_passport').attr('src', data);
		                 $('#passport')[0].reset();
		                 alert("Passport Upload SUCCESSFULLY!");
	                }
	              }
	            });
	         }));

	        $('.change_signature').click(function(e) {
	            e.preventDefault();
	            $('input[name="signature_temp"]').click();
	        });

	        $("#signature").on('submit',(function(e) {
	          e.preventDefault();
	          $.ajax({
	            url: "http://forms.tkpmission.org/upload-signature",
	            type: 'POST',
	            data:  new FormData(this),
	            contentType: false,
	            cache: false,
	            processData:false,
	            error:function(err){
	                alert("Passport Upload FAILED!");
		            console.error(err);
		        },
	            success: function(data) {
	                if(data=='invalid file') {
		                alert('Invalid File Format');
	                } else {
		                 // view uploaded file.
		                 // $('#preview').html(data);
		                 $('img.change_signature').attr('src', data);
		                 $('#signature')[0].reset();
		                 alert("Passport Upload SUCCESSFULLY!");
	                }
	              }
	            });
	         }));
	    </script>
	    <!-- /AJAX Pic Upload -->
		
		<script type="text/javascript">
			$.ajaxSetup({
			   headers: {
			       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			   }
			});

			$('#loadViaEmail').click(function() {
				$.ajax({
			    	// async: true,
			        url:"http://forms.tkpmission.org/participant/get" + "/" + $('#emailToUse').val(),
			        data: "email=" + $('#emailToUse').val(),
			        type:"GET",
			        // headers: {'X-CSRF-TOKEN': Laravel.csrfToken },
			        contentType:false,
			        processData:false,
			        cache:false,
			        dataType:"json", // Change this according to your response from the server.
			        error:function(err){
		                alert("Request FAILED!");
			            console.error(err);
			        },
			        success:function(data) {
			            if(data.name == undefined) {
				            alert("No record found!");
			            } else {
				        	$('img.change_passport').attr('src', 'http://forms.tkpmission.org/' + data.passport);
				        	// $('input[name="old_passport"]').val('http://forms.tkpmission.org/' + data.passport);
				        	$('input[name="title"]').val(data.title);
				        	$('input[name="name"]').val(data.name);
				        	$('input[name="telephone"]').val(data.telephone);
				        	$('input[name="email"]').val(data.email);
				        	$('input[value="'+data.gender+'"]').prop('checked', true);
				        	// $('input[name="country"]').val(data.country);
				        	$('select[name="country"]').val(data.country);
				            alert("Record Found!");
			            }
			        },
			        complete:function(){
			        	setTimeout(function() {
				            console.log("Request Done.");
			        	}, 500);
			        }
			    });
			});

			$('input[name="status"]').click(function() {
				if($(this).val().toLowerCase() == 'others') {
					$('input[name="others"]').prop('disabled', false);
					$('input[name="others"]').prop('required', true);
				} else {
					$('input[name="others"]').prop('required', false);
					$('input[name="others"]').prop('disabled', true);
				}
			});
			$('input[name="role"]').click(function() {
				if($(this).val().toLowerCase() == 'others') {
					$('input[name="others"]').prop('disabled', false);
					$('input[name="others"]').prop('required', true);
				} else {
					$('input[name="others"]').prop('required', false);
					$('input[name="others"]').prop('disabled', true);
				}
			});
			// $('input[name="academic_attainment"]').click(function() {
			// 	if($(this).val().toLowerCase() == 'others') {
			// 		$('input[name="others"]').prop('disabled', false);
			// 		$('input[name="others"]').prop('required', true);
			// 	} else {
			// 		$('input[name="others"]').prop('required', false);
			// 		$('input[name="others"]').prop('disabled', true);
			// 	}
			// });
			$('input[name="marital_status"]').click(function() {
				if($(this).val().toLowerCase() != 'single') {
					// $('input[name="spouse_nationality"]').prop('disabled', false);
					// $('input[name="spouse_nationality"]').prop('required', true);
					$('select[name="spouse_nationality"]').prop('disabled', false);
					$('select[name="spouse_nationality"]').prop('required', true);
				} else {
					// $('input[name="spouse_nationality"]').prop('required', false);
					// $('input[name="spouse_nationality"]').prop('disabled', true);
					$('select[name="spouse_nationality"]').prop('required', false);
					$('select[name="spouse_nationality"]').prop('disabled', true);
				}
			});
			$('input[name="i_am_a_christian_professional"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('input[name="christian_profession"]').prop('disabled', false);
					$('input[name="christian_profession"]').prop('required', true);
				} else {
					$('input[name="christian_profession"]').prop('required', false);
					$('input[name="christian_profession"]').prop('disabled', true);
				}
			});
			$('input[name="tattoo"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('input[name="tattoo_since_when"]').prop('disabled', false);
					$('input[name="tattoo_since_when"]').prop('required', true);
				} else {
					$('input[name="tattoo_since_when"]').prop('required', false);
					$('input[name="tattoo_since_when"]').prop('disabled', true);
				}
			});
			$('input[name="born_again"]').click(function() {
				if($(this).val().toLowerCase() == "yes") {
					$('input[name="when_born_again"]').prop('disabled', false);
					$('input[name="when_born_again"]').prop('required', true);
					$('textarea[name="salvation_experience"]').prop('disabled', false);
					$('textarea[name="salvation_experience"]').prop('required', true);
				} else {
					$('input[name="when_born_again"]').prop('required', false);
					$('input[name="when_born_again"]').prop('disabled', true);
					$('textarea[name="salvation_experience"]').prop('required', false);
					$('textarea[name="salvation_experience"]').prop('disabled', true);
				}
			});
			$('input[name="definite_call_into_missions"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('input[name="definite_call_into_missions_how"]').prop('disabled', false);
					$('input[name="definite_call_into_missions_how"]').prop('required', true);
					// $('input[name="what_aspect_of_missions"]').prop('disabled', false);
					// $('input[name="what_aspect_of_missions"]').prop('required', true);
					// $('input[name="field_of_service"]').prop('disabled', false);
					// $('input[name="field_of_service"]').prop('required', true);
				} else {
					$('input[name="definite_call_into_missions_how"]').prop('required', false);
					$('input[name="definite_call_into_missions_how"]').prop('disabled', true);
					// $('input[name="what_aspect_of_missions"]').prop('required', false);
					// $('input[name="what_aspect_of_missions"]').prop('disabled', true);
					// $('input[name="field_of_service"]').prop('required', false);
					// $('input[name="field_of_service"]').prop('disabled', true);
				}
			});
			$('input[name="do_you_drive"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('input[name="grade_of_license"]').prop('disabled', false);
					$('input[name="grade_of_license"]').prop('required', true);
				} else {
					$('input[name="grade_of_license"]').prop('required', false);
					$('input[name="grade_of_license"]').prop('disabled', true);
				}
			});
			$('input[name="involved_in_tkp_programs_or_outreaches"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('input[name="which_one"]').prop('disabled', false);
					$('input[name="which_one"]').prop('required', true);
					$('input[name="when_you_participated"]').prop('disabled', false);
					$('input[name="when_you_participated"]').prop('required', true);
				} else {
					$('input[name="which_one"]').prop('required', false);
					$('input[name="which_one"]').prop('disabled', true);
					$('input[name="when_you_participated"]').prop('required', false);
					$('input[name="when_you_participated"]').prop('disabled', true);
				}
			});
			$('input[name="participated_in_fm_before"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('input[name="when_you_participated_in_fm[]"]').prop('disabled', false);
				} else {
					$('input[name="when_you_participated_in_fm[]"]').prop('disabled', true);
				}
			});
			$('input[name="participated_in_mee_before"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('input[name="when_you_participated_in_mee[]"]').prop('disabled', false);
				} else {
					$('input[name="when_you_participated_in_mee[]"]').prop('disabled', true);
				}
			});

			$('input[name="pray_for_tkp"]').click(function() {
				if($(this).val().toLowerCase() == 1) {
					$('.pray_for_tkp').prop('disabled', false);
				} else {
					$('.pray_for_tkp').prop('disabled', true);
				}
			});

			// for nationality
		    // var options = {
		    //     url: "http://forms.tkpmission.org/countries.json",
		    //     getValue: "name",

		    //     list: {
		    //         match: {
		    //         enabled: true
		    //         },
		    //         maxNumberOfElements: 5
		    //     },

		    //     template: {
		    //         type: "custom",
		    //         method: function(value, item) {
		    //             return "<span class='flag flag-" + (item.code).toLowerCase() + "' ></span>" + value;
		    //         }
		    //     }

		    // };

		    // $('input[name="country"]').easyAutocomplete(options);
		    // $('input[name="spouse_nationality"]').easyAutocomplete(options);
		    // $('input[name="nationality"]').easyAutocomplete(options);
		    // $('input[name="country_of_residence"]').easyAutocomplete(options);
		    // $('input[name="pioneer_country"]').easyAutocomplete(options);
		</script>
	    </body>
</html>
