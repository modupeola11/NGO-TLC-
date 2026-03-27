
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

@if(session()->has('message'))
    <div class="alert alert-success">
        {{ session()->get('message') }}
    </div>
@endif


<div class="row">
			<div class="col-md-8 col-md-offset-2">
			<div class="row">
				
									<h2 style="padding-left: 3px; padding-right: 2px;">
						TLC 2024
													<span class="badge" style="margin-left: -3px;">
								form closes Wednesday, Dec 18 2024
							</span>
											</h2>
								<div class="col-md-12 card" style="background: #f7f7f7;">
											<div class="clearfix"></div>
						<form action="/touching-lives-at-christmas/register" method="POST">
							@csrf
	<!-- <div class="form-group">
		<input type="hidden" name="_token" value="RButDmLyVx6lywL6aJdGUXA89DBlnUIWtxGSXp6F">
	</div>

	-->

	<div class="form-group">
		<input name="program_id" type="hidden" class="form-control" value="58" >
	</div>

	
				
	<div class="form-group">
		<label class="text-primary">If you have registered once before enter your phone number to autoload some fields/data</label>
		<div class="input-group">
			<input id="phone" type="text" class="form-control" placeholder="Enter phone number to load data">
	      	<a id="loadphone" href="javascript:void(0);" class="btn btn-primary input-group-addon">Load</a>
	    </div>
	</div>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
	<script>

		
		$(document).ready(function(){
			$("#loadphone").click(function(){
				var id= document.getElementById("phone").value;
					$.ajax({
						type:	"GET",
						url:	"/autoload/"+ id,
						dataType: "json",
						success:function(res){
							res.name.forEach((item)=>{
								$('#title').val(item.title);
								$('#name').val(item.name);
								$('#email').val(item.email);
								$('#telephone').val(item.telephone);
							})
					}

				});
			});
		});
	</script>
	
<div id="google_translate_element"></div>


<div class="panel panel-primary">
    <div class="panel-heading">Section 1</div>
    <div class="panel-body">
    	<div class="form-group">
			<label class="checkbox-inline">
				<input  class="styled" type="checkbox" name="go_with_tkp_for_tlc" value="1" > Yes, I will go with TKP for TOUCHING LIVES AT CHRISTMAS (TLC) in December
			</label>
			<br>
			<label class="checkbox-inline">
				<input  class="styled" type="checkbox" name="vehicle_will_be_available" value="1" > Yes, my vehicle will be available for use during this year TLC Outreach
			</label>
			<br>
			<label class="checkbox-inline">
				<input  class="styled" type="checkbox" name="like_to_be_a_counselor_during_tlc" value="1" > Indicate here if you will like to be a counsellor during this year TLC Outreach
			</label>
			<br>
			<label class="checkbox-inline">
				<input  class="styled" type="checkbox" name="involved_in_follow_up" value="1" > I will like to be involved in the follow-up of converts of TLC Outreach
			</label>
			<br>
			<label class="checkbox-inline">
				<input  class="styled" type="checkbox" name="know_more_about_missionary_work" value="1" > I want to know more about other missionary activities of THE KINGDOM PROJECTS (TKP)
			</label><br>
			<label class="checkbox-inline">
				<input  class="styled" type="checkbox" name="financial_support" value="1" >Yes, I will support TLC financially with  N / C / $ / cfa __________
			</label>

		</div>

		<!-- <div class="form-group">
    		<label>Financial Support</label>
			<input type="text" name="financial_support" placeholder="Financial Support" class="form-control" value="">
			<span class="help-block">Yes, I will support TLC financially with  N / C / $ / cfa __________</span>
    	</div> -->
		<div class="form-group">
			<label>Is there an additional information you want us to know about you?</label>
			<textarea class="form-control" name="additional_information" rows="2" placeholder="Additional Information"></textarea>
		</div>
    </div>
</div>


<div class="panel panel-primary">
    <div class="panel-heading">Section 2</div>
    <div class="panel-body">
    	<div class="row">
	<div class="form-group col-md-4">
		<label>Title </label>
		<input id="title" type="text" name="title" placeholder="Title" class="form-control" value="">
		<span class="help-block">e.g. (Mr., Mrs., Miss, Chief, Dr., Prof, Rev, etc.)</span>
	</div>
	<div class="form-group col-md-8">
		<label>Name <span class="text-danger">*</span></label>
		<input type="text" id="name" name="name" placeholder="Name" class="form-control" value="" required>
		<span class="help-block">Name in full(Firstname Middlename Surname)</span>
	</div>
</div>
<div class="row">
	<div class="form-group col-md-5">
		<label>Telephone <span class="text-danger">*</span></label>
		<input type="text" id="telephone" name="telephone" placeholder="Telephone" class="form-control" value="" minlength="8" maxlength="16" required>
	</div>
	<div class="form-group col-md-7">
		<label>Email </label>
		<input type="email" required id="email" name="email" placeholder="Email" class="form-control" value="" >
	</div>
</div>
<div class="row">
	<div class="form-group col-md-4">
		<label>Gender <span class="text-danger">*</span></label>
		<div>
			<label class="radio-inline">
				<div><input class="styled" id="gender" name="gender" type="radio" value="male" checked></div>
				Male
			</label>
			<br>
			<label class="radio-inline">
				<div><input class="styled" id="gender" name="gender" type="radio" value="female" ></div>
				Female
			</label>
		</div>
	</div>
</div>  	

		<div class="row">
    		<div class="form-group col-md-12">
    			<div class="form-group">
					<label>Age Bracket <span class="text-danger">*</span></label>
					<div>
						<label class="radio-inline">
							<input class="styled" name="age" type="radio" value="below 16" checked>
							Below 16
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="age" type="radio" value="16 – 21" >
							16 – 21
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="age" type="radio" value="22 – 35" >
							22 – 35
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="age" type="radio" value="36 – 50" >
							36 – 50
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="age" type="radio" value="51 – 65" >
							51 – 65
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="age" type="radio" value="66 – 75" >
							66 – 75
						</label>
						<br>
						<label class="radio-inline">
							<input class="styled" name="age" type="radio" value="above 75" >
							 Above 75
						</label>
						<span class="help-block">(This info is to help us to prepare adequately for your comfort)</span>
					</div>
    			</div>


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
		    	
			</div>
    	</div>
    </div>
</div>

	
<div class="panel panel-primary">

    <div class="panel-heading">Section 3: Center &amp; Location</div>
    <div class="panel-body">

	
<p>Which TLC package are you registering for?<br>
		<span style="color: red">**Check for details about TLC Packages as written in your bronchur and in the TLC website:
		<a href="https://www.touchinglivesatchristmas.com">View Details here.</a>
		</p>
    	<div class="form-group">
			<label class="checkbox-inline">
				<input  class="styled" type="radio" name="tlc_package" value="TLC Mini" id="mini">TLC Mini
			</label>
			<label class="checkbox-inline">
				<input  class="styled" type="radio" name="tlc_package" value="TLC Medium" id="medium"> TLC Medium
			</label>

			<label class="checkbox-inline">
				<input  class="styled" type="radio" name="tlc_package" value="TLC Macro" id="macro"> TLC Macro
			</label>
			<br>
		</div>

		
    	<div class="form-group">
			<div id="city">
				<label>Select City <span class="text-danger">*</span></label>
				<select name="city" class="form-control">
					@foreach($city as $c)
					<option value={{$c->city_name}}>{{$c->city_name}}</option>
					@endforeach
				</select>
			</div><br>

			<label class="checkbox-inline" id="city_n">
				<input  class="styled" type="checkbox" id="city_not" onclick="valid(this)">My city is not listed on the list above
			</label><br><br>

			<label>Specify your city here</label>
			<input type="text" id="city_specify" name="city_specify" class="form-control" placeholder="Specify your city name here" value="" disabled /><br>
			
					<div id="center">
						<label>Select Center <span class="text-danger">*</span></label>
						<select name="center" class="form-control">
			    					<option value="">---Select TCL Centre--</option>
									<option value="Abakaliki,  Ebonyi State" >Abakaliki,  Ebonyi State</option>
									<option value="Abeokuta, Ogun State" >Abeokuta, Ogun State</option>
									<option value="Abidjan, Cote D&#039;Iviore" >Abidjan, Cote D&#039;Iviore</option>
									<option value="Abraka, Delta State" >Abraka, Delta State</option>
									<option value="Abuja, Central – Kubwa, FCT" >Abuja, Central – Kubwa, FCT</option>
									<option value="Abuja, Gwagwalada, FCT" >Abuja, Gwagwalada, FCT</option>
									<option value="Abuja, Nyanyan" >Abuja, Nyanyan</option>
									<option value="Accra II (Kasoa), Ghana" >Accra II (Kasoa), Ghana</option>
									<option value="Accra, Ghana" >Accra, Ghana</option>
									<option value="Ado-Ekiti, Ekiti State" >Ado-Ekiti, Ekiti State</option>
									<option value="Afery, Cote d&#039;Ivoire" >Afery, Cote d&#039;Ivoire</option>
									<option value="Agagu, Uganda" >Agagu, Uganda</option>
									<option value="Agbor, Delta State" >Agbor, Delta State</option>
									<option value="Agboville, Cote d&#039;Ivoire" >Agboville, Cote d&#039;Ivoire</option>
									<option value="Agnibilekrou, Cote d&#039; Ivoire" >Agnibilekrou, Cote d&#039; Ivoire</option>
									<option value="Ago-Iwoye, Ogun State" >Ago-Iwoye, Ogun State</option>
									<option value="Aguo, Cote D&#039;Iviore" >Aguo, Cote D&#039;Iviore</option>
									<option value="Ajase Ipo/Omupo, Kwara State" >Ajase Ipo/Omupo, Kwara State</option>
									<option value="Akure South" >Akure South</option>
									<option value="Akure, Ondo State" >Akure, Ondo State</option>
									<option value="Alepe, Cote D&#039;Iviore" >Alepe, Cote D&#039;Iviore</option>
									<option value="Amélékia, Cote d&#039;Ivoire" >Amélékia, Cote d&#039;Ivoire</option>
									<option value="Ananguié, Cote d&#039;Ivoire" >Ananguié, Cote d&#039;Ivoire</option>
									<option value="Anie, Togo" >Anie, Togo</option>
									<option value="Anyigba, Kogi State" >Anyigba, Kogi State</option>
									<option value="Asaba, Delta State" >Asaba, Delta State</option>
									<option value="Atakpame, Togo" >Atakpame, Togo</option>
									<option value="Auchi" >Auchi</option>
									<option value="Awka, Anambra State" >Awka, Anambra State</option>
									<option value="Bafoussam, Cameroon" >Bafoussam, Cameroon</option>
									<option value="Bamenda, Cameroon" >Bamenda, Cameroon</option>
									<option value="Bangui, Central African Republic" >Bangui, Central African Republic</option>
									<option value="Bassa, Kogi State" >Bassa, Kogi State</option>
									<option value="Bauchi, Bauchi State" >Bauchi, Bauchi State</option>
									<option value="Bechem, Ghana" >Bechem, Ghana</option>
									<option value="Belel, Cameroon" >Belel, Cameroon</option>
									<option value="Bembereke, Benin Republic" >Bembereke, Benin Republic</option>
									<option value="Benin city, Edo State" >Benin city, Edo State</option>
									<option value="Bida, Niger State" >Bida, Niger State</option>
									<option value="Bingerville, Cote D&#039;Iviore" >Bingerville, Cote D&#039;Iviore</option>
									<option value="Bingo, Central African Republic" >Bingo, Central African Republic</option>
									<option value="Blita, Togo" >Blita, Togo</option>
									<option value="Bogo, Cameroon" >Bogo, Cameroon</option>
									<option value="Bolgatanga, Ghana" >Bolgatanga, Ghana</option>
									<option value="Bonahouin, Cote D&#039;Iviore" >Bonahouin, Cote D&#039;Iviore</option>
									<option value="Bondo, Kenya" >Bondo, Kenya</option>
									<option value="Bongor, Chad" >Bongor, Chad</option>
									<option value="Borong, Adamawa State" >Borong, Adamawa State</option>
									<option value="Briard 3, Central African Republic" >Briard 3, Central African Republic</option>
									<option value="Briard 4, Central African Republic" >Briard 4, Central African Republic</option>
									<option value="Buea, Cameroon" >Buea, Cameroon</option>
									<option value="Bugiri, Uganda" >Bugiri, Uganda</option>
									<option value="Bukwo, Uganda" >Bukwo, Uganda</option>
									<option value="Calabar, Cross River State" >Calabar, Cross River State</option>
									<option value="Canada" >Canada</option>
									<option value="Cape Coast, Ghana" >Cape Coast, Ghana</option>
									<option value="Cape Town, South Africa" >Cape Town, South Africa</option>
									<option value="Cobly, Benin Republic" >Cobly, Benin Republic</option>
									<option value="Cotonu, Benin Republic" >Cotonu, Benin Republic</option>
									<option value="Dapaong, Togo" >Dapaong, Togo</option>
									<option value="Demsa, Adamawa State" >Demsa, Adamawa State</option>
									<option value="Diegonefla, Cote d&#039; Ivoire" >Diegonefla, Cote d&#039; Ivoire</option>
									<option value="Djougou, Benin Republic" >Djougou, Benin Republic</option>
									<option value="Doropo, Cote d&#039;Ivoire" >Doropo, Cote d&#039;Ivoire</option>
									<option value="Douala, Cameroon" >Douala, Cameroon</option>
									<option value="Ede, Osun State" >Ede, Osun State</option>
									<option value="Egbe, Kogi State" >Egbe, Kogi State</option>
									<option value="Ehor, Edo State" >Ehor, Edo State</option>
									<option value="Ekpoma, Edo State" >Ekpoma, Edo State</option>
									<option value="Eldoret, Kenya" >Eldoret, Kenya</option>
									<option value="Enugu, Enugu" >Enugu, Enugu</option>
									<option value="Erin-Ile, Kwara State" >Erin-Ile, Kwara State</option>
									<option value="Eruwa, Oyo State" >Eruwa, Oyo State</option>
									<option value="Galmi, Niger Republic" >Galmi, Niger Republic</option>
									<option value="Ganye, Adamawa State" >Ganye, Adamawa State</option>
									<option value="Garoua, Cameroon" >Garoua, Cameroon</option>
									<option value="Gomoa, Ghana" >Gomoa, Ghana</option>
									<option value="Guidiguis, Cameroon" >Guidiguis, Cameroon</option>
									<option value="Gulu, Uganda" >Gulu, Uganda</option>
									<option value="Ho, Ghana" >Ho, Ghana</option>
									<option value="Hohoe, Ghana" >Hohoe, Ghana</option>
									<option value="Ibadan East, Oyo State" >Ibadan East, Oyo State</option>
									<option value="Ibadan North, Oyo State" >Ibadan North, Oyo State</option>
									<option value="Ibadan South, Oyo State" >Ibadan South, Oyo State</option>
									<option value="Ido Ekiti" >Ido Ekiti</option>
									<option value="Igbaja, Kwara State" >Igbaja, Kwara State</option>
									<option value="Igbo Ora, Oyo State" >Igbo Ora, Oyo State</option>
									<option value="Ijebu-Ode, Ogun State" >Ijebu-Ode, Ogun State</option>
									<option value="Ikere Ekiti, Ekiti State" >Ikere Ekiti, Ekiti State</option>
									<option value="Ikire, Osun State" >Ikire, Osun State</option>
									<option value="Ikirun, Osun State" >Ikirun, Osun State</option>
									<option value="Ikom	,Cross Rivers State" >Ikom	,Cross Rivers State</option>
									<option value="Ila, Osun State" >Ila, Osun State</option>
									<option value="Ilaro, Ogun State" >Ilaro, Ogun State</option>
									<option value="Ile-Ife, Osun State" >Ile-Ife, Osun State</option>
									<option value="Ilesha, Osun State" >Ilesha, Osun State</option>
									<option value="Ilorin Main Center, Kwara State" >Ilorin Main Center, Kwara State</option>
									<option value="Ilorin West" >Ilorin West</option>
									<option value="Iseyin Oyo State" >Iseyin Oyo State</option>
									<option value="Iwo, Osun State" >Iwo, Osun State</option>
									<option value="Jos North, Plateau State" >Jos North, Plateau State</option>
									<option value="Jos South, Plateau State" >Jos South, Plateau State</option>
									<option value="Kabala, Sierra Leone" >Kabala, Sierra Leone</option>
									<option value="Kabba, Kogi State" >Kabba, Kogi State</option>
									<option value="Kaduna, Kaduna State" >Kaduna, Kaduna State</option>
									<option value="Kaele, Cameroon" >Kaele, Cameroon</option>
									<option value="Kaiama, Kwara State" >Kaiama, Kwara State</option>
									<option value="Kaikai, Cameroon" >Kaikai, Cameroon</option>
									<option value="Kampala, Uganda" >Kampala, Uganda</option>
									<option value="Kantone, Central African Republic" >Kantone, Central African Republic</option>
									<option value="Kara, Togo" >Kara, Togo</option>
									<option value="Karu, Nassarawa State" >Karu, Nassarawa State</option>
									<option value="Keffi, Nasarrawa State" >Keffi, Nasarrawa State</option>
									<option value="Kigali, Rwanda" >Kigali, Rwanda</option>
									<option value="Kintampo, Ghana" >Kintampo, Ghana</option>
									<option value="Koforidua, Ghana" >Koforidua, Ghana</option>
									<option value="Kousseri, Cameroon" >Kousseri, Cameroon</option>
									<option value="Kpalimé, Togo" >Kpalimé, Togo</option>
									<option value="Kumasi, Ghana" >Kumasi, Ghana</option>
									<option value="Kumi, Uganda" >Kumi, Uganda</option>
									<option value="Lafia, Nassarawa State" >Lafia, Nassarawa State</option>
									<option value="Lagos Island, Lagos State" >Lagos Island, Lagos State</option>
									<option value="Lagos Mainland, Lagos State" >Lagos Mainland, Lagos State</option>
									<option value="Lagos, Badagry, Lagos State" >Lagos, Badagry, Lagos State</option>
									<option value="Lagos, Ibeju Lekki" >Lagos, Ibeju Lekki</option>
									<option value="Lere, Chad" >Lere, Chad</option>
									<option value="Limbe, Cameroon" >Limbe, Cameroon</option>
									<option value="Lira, Uganda" >Lira, Uganda</option>
									<option value="Lokoja, Kogi State" >Lokoja, Kogi State</option>
									<option value="Lome, Togo" >Lome, Togo</option>
									<option value="Makurdi, Benue State" >Makurdi, Benue State</option>
									<option value="Malabo, Equatorial Guinea" >Malabo, Equatorial Guinea</option>
									<option value="Maroua, Cameroon" >Maroua, Cameroon</option>
									<option value="Mbarara, Uganda" >Mbarara, Uganda</option>
									<option value="Meri, Cameroon" >Meri, Cameroon</option>
									<option value="Mindif, Cameroon" >Mindif, Cameroon</option>
									<option value="Minna, Niger State" >Minna, Niger State</option>
									<option value="Mississippi, USA" >Mississippi, USA</option>
									<option value="Mokolo, Cameroon" >Mokolo, Cameroon</option>
									<option value="Monga, Cote D&#039;Iviore" >Monga, Cote D&#039;Iviore</option>
									<option value="Monrovia, Liberia" >Monrovia, Liberia</option>
									<option value="Mora, Cameroon" >Mora, Cameroon</option>
									<option value="Moutourwa, Cameroon" >Moutourwa, Cameroon</option>
									<option value="Nairobi, Kenya" >Nairobi, Kenya</option>
									<option value="Nassian, Cote D&#039;Iviore" >Nassian, Cote D&#039;Iviore</option>
									<option value="Ndjamena, Chad" >Ndjamena, Chad</option>
									<option value="New Jersey, USA" >New Jersey, USA</option>
									<option value="New York, USA" >New York, USA</option>
									<option value="Ngaoundere, Cameroon" >Ngaoundere, Cameroon</option>
									<option value="Niamey, Niger Republic" >Niamey, Niger Republic</option>
									<option value="Nikki, Benin Republic" >Nikki, Benin Republic</option>
									<option value="Nnewi, Anambra State" >Nnewi, Anambra State</option>
									<option value="Numan, Adamawa State" >Numan, Adamawa State</option>
									<option value="Obubra, Cross Rivers State, Nigeria" >Obubra, Cross Rivers State, Nigeria</option>
									<option value="Obudu, Cross Rivers State, Nigeria" >Obudu, Cross Rivers State, Nigeria</option>
									<option value="Offa, Kwara State" >Offa, Kwara State</option>
									<option value="Ogbomoso, Oyo State" >Ogbomoso, Oyo State</option>
									<option value="Ogijo, Ogun State" >Ogijo, Ogun State</option>
									<option value="Ogoja, Cross River State" >Ogoja, Cross River State</option>
									<option value="Okene, Kogi State" >Okene, Kogi State</option>
									<option value="Omu- Aran, Kwara State" >Omu- Aran, Kwara State</option>
									<option value="Ondo, Ondo State" >Ondo, Ondo State</option>
									<option value="Oro, Kwara State" >Oro, Kwara State</option>
									<option value="Osogbo, Osun State" >Osogbo, Osun State</option>
									<option value="Otukpo, Benue State" >Otukpo, Benue State</option>
									<option value="Ouagadougou, Burkina Faso" >Ouagadougou, Burkina Faso</option>
									<option value="Owo, Ondo State" >Owo, Ondo State</option>
									<option value="Oyo, Oyo State" >Oyo, Oyo State</option>
									<option value="Parakou, Benin Republic" >Parakou, Benin Republic</option>
									<option value="Port Harcourt (Obio-Akpor)" >Port Harcourt (Obio-Akpor)</option>
									<option value="Port Harcourt, Rivers State" >Port Harcourt, Rivers State</option>
									<option value="Porto-Novo, Benin Republic" >Porto-Novo, Benin Republic</option>
									<option value="Pretoria, South Africa" >Pretoria, South Africa</option>
									<option value="Sagamu, Ogun State" >Sagamu, Ogun State</option>
									<option value="Saki, Oyo State" >Saki, Oyo State</option>
									<option value="Salaga, Ghana" >Salaga, Ghana</option>
									<option value="Salak, Cameroon" >Salak, Cameroon</option>
									<option value="Sango-Ota, Ogun State" >Sango-Ota, Ogun State</option>
									<option value="Sans Pedro, Cote d&#039;Ivoire" >Sans Pedro, Cote d&#039;Ivoire</option>
									<option value="Save, Benin Republic" >Save, Benin Republic</option>
									<option value="Serere, Uganda" >Serere, Uganda</option>
									<option value="Setingo, Cote d&#039;Ivoire" >Setingo, Cote d&#039;Ivoire</option>
									<option value="Setingo, Cote d&#039;Ivoire" >Setingo, Cote d&#039;Ivoire</option>
									<option value="Sokode, Togo" >Sokode, Togo</option>
									<option value="Sokoto, Sokoto State" >Sokoto, Sokoto State</option>
									<option value="Soroti, Uganda" >Soroti, Uganda</option>
									<option value="Stellenbosch, South Africa" >Stellenbosch, South Africa</option>
									<option value="Suleja, Niger State" >Suleja, Niger State</option>
									<option value="Sunyani, Ghana" >Sunyani, Ghana</option>
									<option value="Takoradi, Ghana" >Takoradi, Ghana</option>
									<option value="Tamale, Ghana" >Tamale, Ghana</option>
									<option value="Tanakpe, Benin Republic" >Tanakpe, Benin Republic</option>
									<option value="Tchaourou, Benin Republic" >Tchaourou, Benin Republic</option>
									<option value="Techiman, Ghana" >Techiman, Ghana</option>
									<option value="Tema, Ghana" >Tema, Ghana</option>
									<option value="Texas, USA" >Texas, USA</option>
									<option value="Tiasso, Cote D&#039; Ivoire" >Tiasso, Cote D&#039; Ivoire</option>
									<option value="Tignere, Cameroon" >Tignere, Cameroon</option>
									<option value="Tokombere, Cameroon" >Tokombere, Cameroon</option>
									<option value="Tororo, Uganda" >Tororo, Uganda</option>
									<option value="Tungan Magajiya, Kebbi State" >Tungan Magajiya, Kebbi State</option>
									<option value="Ugep, Cross Rivers State, Nigeria" >Ugep, Cross Rivers State, Nigeria</option>
									<option value="Uyo, Akwa Ibom State" >Uyo, Akwa Ibom State</option>
									<option value="Virginia, USA" >Virginia, USA</option>
									<option value="Warri, Delta State" >Warri, Delta State</option>
									<option value="Winneba, Ghana" >Winneba, Ghana</option>
									<option value="Yagoua, Cameroon" >Yagoua, Cameroon</option>
									<option value="Yakasseme, Cote D&#039;Iviore" >Yakasseme, Cote D&#039;Iviore</option>
									<option value="Yamoussokro, Cote D&#039;Iviore" >Yamoussokro, Cote D&#039;Iviore</option>
									<option value="Yaounde 1, Cameroon" >Yaounde 1, Cameroon</option>
									<option value="Yaounde 2 Soa, Cameroon" >Yaounde 2 Soa, Cameroon</option>
									<option value="Yenogoa, Bayelsa State" >Yenogoa, Bayelsa State</option>
									<option value="Yola, Adamawa State" >Yola, Adamawa State</option>
									<option value="Zaria, Kaduna State" >Zaria, Kaduna State</option>
									<option value="Zongo, Democratic Republic of Congo" >Zongo, Democratic Republic of Congo</option>
									<option value="Zuru, Kebbi State" >Zuru, Kebbi State</option>
							</select>
				</div>
		</div>
		<div class="form-group">
			<label>City where you want to participate in TLC <span class="text-danger">*</span></label>
			<textarea class="form-control" name="city_participate" rows="2" required></textarea>
		</div>
        <div class="form-group">
			<label>State/Region where the City is located <span class="text-danger">*</span></label>
			<textarea class="form-control" name="city_location" rows="2" required></textarea>
		</div>
        <div class="form-group">
			<label>Country <span class="text-danger">*</span></label>
			<select name="country_location" id="" class="form-control">
				@foreach($country as $c)
				<option value={{$c->country_name}}>{{$c->country_name}}</option>
				@endforeach
			</select>
			<!-- <textarea class="form-control" name="country_location" rows="2" required>Nigeria</textarea> -->
		</div>
    </div>
</div>

<div class="panel panel-primary">
    <div class="panel-heading">Section 4</div>
    <div class="panel-body">
    	<div class="form-group">
			<label>Contact Address <span class="text-danger">*</span></label>
			<textarea class="form-control" name="contact_address" rows="2" placeholder="Contact Address" required></textarea>
		</div>
		<div class="form-group">
			<label>Church Affiliation &amp; Address <span class="text-danger">*</span></label>
			<textarea class="form-control" name="church_affiliation_and_address" rows="2" placeholder="Church Affiliation and Address" required></textarea>
			<span class="help-block">(i.e. place of worship)</span>
		</div>
    </div>
</div> 


<div class="form-group">
	<p class="text-primary text-center">Information supplied will be treated with high confidentiality and will not be released to anyone. They are only meant for further communication with you.</p>
</div>
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>	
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


	    </body>
</html>

<script>
	var mini= document.getElementById("mini");
	var medium= document.getElementById("medium");
	var macro= document.getElementById("macro");
	var city= document.getElementById("city");
	var center= document.getElementById("center");
	var city_n= document.getElementById("city_n");

	mini.addEventListener("change", function(){
		city.style.display="block";
		center.style.display="none";
		city_n.style.display="block";
	})

	medium.addEventListener("change", function(){
		city.style.display="block";
		center.style.display="none";
		city_n.style.display="block";
	})

	macro.addEventListener("change", function(){
		center.style.display="block";
		city.style.display="none";
		city_n.style.display="none";
		
	})



function valid(){
	var city_not= document.getElementById("city_not");
	var city_specify= document.getElementById("city_specify");

	if(city_not.checked){
	city_specify.removeAttribute('disabled')
	}
	else{
	city_specify.setAttibute('disabled')
	}
}

function valid(chkPassport) {
        var city_specify = document.getElementById("city_specify");
        city_specify.disabled = chkPassport.checked ? false : true;
        if (!city_specify.disabled) {
            city_specify.focus();
        }
    }


</script>