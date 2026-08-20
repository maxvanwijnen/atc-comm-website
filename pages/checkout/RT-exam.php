
<link rel="stylesheet" href="<?=$base_url?>/website/styles/rt-exam-booking.css" media="screen">

<?php 
if ($_GET['step'] == 1) {
    $active_step[1] = 'active';
    $active_step[2] = '';
}
elseif ($_GET['step'] == 2) {
    $active_step[1] = 'active';
    $active_step[2] = 'active';
}


$connect = new PDO('mysql:host=localhost;dbname=mwwebdev_atc', 'mwwebdev', 'h0YcRTb1rSf7');
$data = array();

$query = "SELECT * FROM events WHERE type='available' ORDER BY id AND start_event > NOW()";
$statement = $connect->prepare($query);
$statement->execute();
$result = $statement->fetchAll();

$query = "SELECT start_event,end_event, count(*)
			 FROM events 
			 WHERE type='available' 
    		OR type='reservation' 
			GROUP BY start_event HAVING 
    COUNT(*) < 2
			AND start_event > NOW()
			 ORDER BY id";


$statement = $connect->prepare($query);
$statement->execute();
//$reservation_timeslots = $statement->fetchAll(PDO::FETCH_ASSOC);
$reservation_timeslots = $statement->fetchAll();
//print_r($result);
//echo '<br>--------------<br>';
//print_r($reservation_timeslots);

$result = $reservation_timeslots;


$availableYears = array();


foreach($result as $row)
{
	 $data[] = array(
	  'id'   => $row["id"],
	  'title'   => $row["title"],
	  'start'   => $row["start_event"],
	  'end'   => $row["end_event"]
	 );

	// $datetime is something like: 2014-01-31 13:05:59
	$time = strtotime($row["start_event"]);
	$year = date("Y", $time);

    //loop through years, for each event check if the already exists in array if not add
	if (!in_array($year, $availableYears)) {
		$availableYears[] = $year;
	}

}

$yearOptions = '';
foreach ($availableYears as $key => $value) {

    if ($value == ($_POST['year'] ?? '')){
        $yearOptions .= '<option id="'.$row['id'].'" value="'.$value.'" selected>'.$value.'</option>';
    }
    else {
        $yearOptions .= '<option id="'.$row['id'].'" value="'.$value.'">'.$value.'</option>';
    }

}

$errorLabels = array();
//after book button press, validate candidate form
if (!empty($_POST['submit-form']) AND ($_GET['page'] ?? '') == 'book') {

	// check the filled candidate forms except for the last  one.
	// because that one is optional
	// therefore -1
	$canditesFormsToCheck = ($_POST['amountOfExams'] ?? 0) - 1;

	//loop through the candidate forms
	for ($i=1; $i <= $canditesFormsToCheck; $i++) { 
		//echo 'lala';
		if (empty($_POST['name'][$i] ?? '')) {
			$errorLabels['name'][$i] = 'Name may not be empty';
		}
		if (empty($_POST['year'][$i] ?? '')) {
			$errorLabels['year'][$i] = 'Year may not be empty';
		}
		if (empty($_POST['month'][$i] ?? '')) {
			$errorLabels['month'][$i] = 'Month may not be empty';
		}
		if (empty($_POST['day'][$i] ?? '')) {
			$errorLabels['day'][$i] = 'Day may not be empty';
		}
		
	}
}

if ($_GET['step'] == 3) {

	require('website/pages/checkout/booking.php');
}





 ?>

 <script>


	$(document).ready(function(){
	    $('#year').on('change', function(){
	    	
	        var yearId = $(this).val();
	        //console.log("sdasd"+yearId);
	        if(yearId){
	            $.ajax({
	                type:'POST',
	                url:'/website/pages/checkout/ajaxData.php',
	                data:'step=1&year_id='+yearId,
	                success:function(html){
	                    $('#month').html(html);
	                    $('#day').html('<option value="">Select month first</option>'); 
	                }
	            }); 
	        }else{
	            $('#month').html('<option value="">Select year first</option>');
	            $('#day').html('<option value="">Select month first</option>'); 
	        }
	    });
	    
	    $('#month').on('change', function(){
	        var monthId = $(this).val();
	        var yearId = $('#year').val();
	        //console.log(yearId);
	        if(monthId){
	            $.ajax({
	                type:'POST',
	                url:'/website/pages/checkout/ajaxData.php',
	                data:'step=2&month_id='+monthId+'&year_id='+yearId,
	                success:function(html){
	                    $('#day').html(html);
	                }
	            }); 
	        }else{
	            $('#day').html('<option value="">Select month first</option>'); 
	        }
	    });
	    $('#day').on('change', function(){
	        var eventId = $(this).val();
	        //var yearId = $('#year').val();
	        //console.log(yearId);
	        if(eventId){
	            $.ajax({
	                type:'POST',
	                url:'/website/pages/checkout/ajaxData.php',
	                data:'step=3&event_id='+eventId,
	                success:function(html){
	                    $('#startTime').html(html);
	                }
	            }); 
	        }else{
	            $('#startTime').html('<option value="">Select day first</option>'); 
	        }
	    });
	    $('#startTime').on('change', function(){
	        var startTimeId = $(this).val();
	        var eventId = $('#day').val();
	        //console.log(yearId);
	        if(startTimeId){
	            $.ajax({
	                type:'POST',
	                url:'/website/pages/checkout/ajaxData.php',
	                data:'step=4&start_time_id='+startTimeId+'&event_id='+eventId,
	                success:function(html){
	                    $('#endTime').html(html);
	                }
	            }); 
	        }else{
	            $('#exams').html('<div>Select day first</div>'); 
	        }
	    });
	});
	</script>

<div class="checkout-progress-bar-wrapper">
    <div class="step " id="step1">
        <div class="step-id <?=$active_step[1]?>">
            1
        </div>
        <span>Date & Time</span>
    </div>
    <div class="step" id="step2" >
        <div class="step-id <?=$active_step[2]?>">
            2
        </div>
        <span>personal information</span>
    </div>
    <div class="bar"></div>
</div>
 <div class="row" style="">
	<div class="col-1">&nbsp;</div>
	<div class="col-10 content">
		<h2>Book your RT exam</h2>



<?php

		if ($_GET['step'] == 1 OR !empty($errorLabelsEvent)) {

		?>
		<div class="formWrapper">
			<div class="bookingFormWrapper">
				<form action="<?=$base_url?>/en/checkout/rt-exam/2" method="POST" id="event-form">
					<h2>Select your RT exam date & time</h2>
                    <div id="errorMessage"></div>
					<div class="inputFieldWrap">
						<label>Year</label>
                        <?=$errorLabelsEvent['year']?>
						<select id="year" name="year">
							<option>Select a year</option>
							<?=$yearOptions?>
						</select>
					</div>
					<div class="inputFieldWrap">
						<label>Month</label>
                        <?=$errorLabelsEvent['month']?>
						<select id="month" name="month">
						</select>
					</div>
					<div class="inputFieldWrap">
						<label>Day & Timeframe</label>
                        <?=$errorLabelsEvent['timeBlock']?>
						<select id="day" name="timeBlock">
						</select>
					</div>
					<div class="inputFieldWrap">
						<label>Start time</label>
                        <?=$errorLabelsEvent['startTime']?>
						<select id="startTime" name="startTime">
						</select>
					</div>
					<div class="inputFieldWrap" id="endTime">
						<label>End time</label>
						
					</div>
					<div class="inputFieldWrap">
						<input type="submit" name="submit-form" value="next">
					</div>
				</form>
				<div>
				</div>
			</div>
		</div>
		<?php

		}
		//2e pagina, candidaat gegevens
		else if(($_GET['step'] ?? '') == 2 OR ($_GET['page'] ?? '') == 'book') {
            //($_POST);
            //put posted data in session array, to preserve them in case of  f5

            if (!empty($_POST['startTime'])){
                $_SESSION['rt-exam-form']['year'] = $_POST['year'] ?? '';
                $_SESSION['rt-exam-form']['month'] = $_POST['month'] ?? '';
                $_SESSION['rt-exam-form']['timeBlock'] = $_POST['timeBlock'] ?? '';
                $_SESSION['rt-exam-form']['startTime'] = $_POST['startTime'] ?? '';
                $_SESSION['rt-exam-form']['endTime'] = $_POST['endTime'] ?? '';
            }








		$bookedTimeSeconds = ($_POST['endTime'] ?? 0) - ($_POST['startTime'] ?? 0);
		$amount_of_exams = $bookedTimeSeconds/1800;

		//check if selected timeframe was an availabilty block or a reservation
		//if reservation -> only 1 candidate can be booked
		//if availbalityblock -> still room for multiple candidates


		if($_COOKIE['eventType'] == 'reservation'){
			$amount_of_exams = 1;
		}
		else {
			
			$amount_of_exams = $amount_of_exams * 2;
		}



		//$statement = $connect->prepare($query);
		//$statement->execute();
		//$available_timeslots = $statement->fetchAll(PDO::FETCH_ASSOC);





            $candidateFormFields = '

			<div class="candidate">
			    <h3>Candidate information</h3>
				<h4>Please fill in your details</h4>
				<input type="hidden" name="startTimeForCandidate[1]" value="'.$_SESSION['rt-exam-form']['startTime'].'">
				<div class="form-item-wrapper">
					<label>Name</label>
					<div class="form-field-description">Your full name</div>
					<div>'.$errorLabels['name'][1].'</div>
					<input id="name_1" name="name[1]"  class="name" value="'.$_POST['name'][1].'">
				</div>
				
				<div class="form-item-wrapper">
				    <label>Email</label>
					<div>' . $errorLabels['email'][1] . '</div>
					<input id="email_1" name="email[1]"  class="email" value="' . $_POST['email'][1] . '">
				</div>			
				<div class="form-item-wrapper">
				    <label for="address_1">Address</label>
					<div>'.$errorLabels['address'][1].'</div>
					<input id="address_1" name="address[1]"  class="address" value="'.$_POST['address'][1].'">
			    </div>
			    <div class="form-item-wrapper">
			    	<label for="zipCode_1">Postcode/ZIP code*</label>
			    	<div>'.$errorLabels['zipCode'][1].'</div>
			        <input id="zipCode_1" name="zipCode[1]"  class="zipCode" value="'.$_POST['zipCode'][1].'">
			    </div>
			    <div class="form-item-wrapper">
			    	<label for="city_1">City</label>
			    	<div>'.$errorLabels['city'][1].'</div>
			    	<input id="city_1" name="city[1]"  class="city" value="'.$_POST['city'][1].'">
			    </div>
				<div class="form-item-wrapper">
				    <label for="country_1">Country</label>
				    <div class="form-field-description">The country where your  license is or will be registered</div>
					<div>'.$errorLabels['country'][1].'</div>
					<select name="country_1" name="country[1]" id="country_1">
					<option value="Germany">Germany</option>
					<option value="Czech Republic">Czech Republic</option>
					<option value="Switzerland">Switzerland</option>
					<option value="Austria">Austria</option>
                    </select>
				</div>
				<div class="form-item-wrapper">
					<label for="dob">Date of Birth</label>
					<input type="date" name="dob[1]" id="dob">
				</div>
            
			</div>';
		?>

			<div class="bookingFormWrapper2">
                <div class="step-1-info">
                    <h3>Selected Date & Time</h3>
                    <label>Exam date</label>
                    <div><strong><?=gmdate('Y-m-d', $_SESSION['rt-exam-form']['startTime'])?></strong></div>
                    <label>Exam timeslot</label>
                    <div><strong><?=gmdate('H:i', $_SESSION['rt-exam-form']['startTime']).' - '.gmdate('H:i', $_SESSION['rt-exam-form']['startTime']+1800)?></strong></div>
                </div>
                    <form action="<?=$base_url?>/en/checkout/rt-exam/3" method="POST" class="candidateForm">
                    <div class="g-recaptcha" data-sitekey="Y4YOqvV63oCyl8CCbMY47iRJ0"></div>

					<?=$candidateFormFields?>

					<div class="submitWrapper">
                        <a href="https://www.atc-comm.com/en/checkout/rt-exam/1" id="back-button"><i class="fa-solid fa-angle-left"></i> Back</a>
                        <button type="submit" name="book" value="Book your exam" class="submitButton">Book your exam <i class="fa-solid fa-angle-right"></i></button>
					</div>
					<input type="hidden" name="startTime" value="<?=$_SESSION['rt-exam-form']['startTime']?>">
					<input type="hidden" name="endTime" value="<?=$_SESSION['rt-exam-form']['endTime']?>">
					<input type="hidden" name="timeBlock" value="<?=$_SESSION['rt-exam-form']['timeBlock']?>">
					<input type="hidden" name="amountOfExams" value="<?=$amount_of_exams?>">
				</form>
				<div>
				</div>
			</div>
		<?php
		}
		?>

		<?php
//echo 'blabla <br>';

//echo date("I",1635622789);
		?>
	</div>
	<div class="col-1">&nbsp;</div>
</div>



<script type="text/javascript">

    //var element = document.querySelector('#year');
    //element.value = '2022';
    //element.onchange();


    // var event = new Event('change');


    //console.log(element);
    //element.dispatchEvent(event);

    $( document ).ready(function() {

        //$('#year').val('2022').change();
        $('#event-form').submit(function( event ) {

            var eventFormError = '';
            if ($('#year').val() == 'Select a year'){
                eventFormError = 'Please select a year';
                event.preventDefault();
            }
            else if ($('#month').val() == '' || $('#month').val() == null){
                eventFormError = 'Please select a month';
                event.preventDefault();
            }
            else if ($('#day').val() == ''|| $('#day').val() == null ){
                eventFormError = 'Please select a day & timeframe';
                event.preventDefault();
            }
            else if ($('#startTime').val() == '' || $('#startTime').val() == null){
                eventFormError = 'Please select a starttime';
                event.preventDefault();
            }
            else {

            }
            $('#errorMessage').html('<span class="errorLabel">'+eventFormError+'</span>');
            //console.log(eventFormErrors);

        });


    });

</script>