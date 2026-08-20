<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function getFlightRulesFromExamType($examType) {
	if (stripos($examType, 'IFR') !== false) {
		return 'IFR';
	}

	if (stripos($examType, 'VFR') !== false) {
		return 'VFR';
	}

	return null;
}

require('website/pages/checkout/classes/event.class.php');
require('website/pages/checkout/classes/candidate.class.php');


$requestedStartTime = $_POST['startTime'];
$requestedEndTime = $_POST['endTime'];

$candidates = array();

// if eventype is reservation, only 1 appointment has to be inserted into the database
//  there is no need to deleted anyting as the appointment will be inserted next to the existing reservation
if ($_COOKIE['eventType'] == 'reservation') {
	
	// Get the existing event at this timeslot to inherit flight_rules_lock
	$query = "SELECT flight_rules_lock FROM events 
	          WHERE start_event = ? 
	          AND (type='available' OR type='reservation')
	          LIMIT 1";
	$existingEvent = $connect->prepare($query);
	$existingEvent->execute(array(date('Y-m-d H:i', $requestedStartTime)));
	$eventData = $existingEvent->fetch(PDO::FETCH_ASSOC);
	$flightRulesLock = $eventData['flight_rules_lock'] ?? null;

	//customer dummy id flightschool dummy = 159
	$newReservation = new Event($connect);
	//$newReservation->setTitle($flightschool->getName());
	$newReservation->setTitle($_POST['name'][1]);
	$newReservation->setCustomerId('159');
	$newReservation->setStartEvent(date('Y-m-d H:i', $requestedStartTime));
	$newReservation->setEndEvent(date('Y-m-d H:i', $requestedEndTime));
	$newReservation->setType('reservation');
	$newReservation->setFlightRules(getFlightRulesFromExamType($_POST['examType'][1] ?? ''));
	$newReservation->setFlightRulesLock($flightRulesLock);
	$newReservation->insert();

	$candidate = new Candidate($connect);
	$candidate->setFirstName($_POST['first_name'][1]);
	$candidate->setLastName($_POST['last_name'][1]);
    //$candidate->setDob($_POST['year'][1].'-'.$_POST['month'][1].'-'.$_POST['day'][1]);
    $candidate->setDob($_POST['dob'][$i]);
    $candidate->setEmail('maxvanwijnen@gmail.com');
	$candidate->setFlightSchoolId('159');
	$candidate->insertToDB();
	$candidate->setStartTime($_POST['startTimeForCandidate'][$i]);

	$candidates[] = $candidate;


}
elseif ($_COOKIE['eventType'] == 'available') {


	// create object from existing availabilityBlock
	$availabilityEvent = new Event($connect);
	$availabilityEvent->setFromDBById($_POST['timeBlock']);




	$lowestStartTime = min($_POST['startTimeForCandidate']);
	$highestEndTime = max($_POST['startTimeForCandidate'])+1800;
	// check if entire timeframe is booked, in that case remove the original availability
	if ($lowestStartTime == $availabilityEvent->getStartEvent('timestamp') & $highestEndTime == $availabilityEvent->getEndEvent('timestamp')) {
		//$availabilityEvent->setTitle($flightschool->getName());
		//$availabilityEvent->setCustomerId($_SESSION['userId']);
		//$availabilityEvent->setType('reservation');
		//$availabilityEvent->save();
		$availabilityEvent->remove();
		
	}
	/*otherwise create new availability blocks*/
	else {

		/*Create new availabilityblock before new event*/
		if ($lowestStartTime > $availabilityEvent->getStartEvent('timestamp')) {
			$beforeEvent = new Event($connect);
			$beforeEvent->setTitle('Beschikbaar');
			$beforeEvent->setCustomerId(0);
			$beforeEvent->setType('available');
			$beforeEvent->setFlightRules($availabilityEvent->getFlightRules());
			$beforeEvent->setFlightRulesLock($availabilityEvent->getFlightRules());
			$beforeEvent->setStartEvent($availabilityEvent->getStartEvent());
			$beforeEvent->setEndEvent(date('Y-m-d H:i', $lowestStartTime));
			$beforeEvent->insert();

		}
		/*Create new availabilityblock after new event*/
		if ($highestEndTime < $availabilityEvent->getEndEvent('timestamp')) {
			$afterEvent = new Event($connect);
			$afterEvent->setTitle('Beschikbaar');
			$afterEvent->setCustomerId(0);
			$afterEvent->setType('available');
			$afterEvent->setFlightRules($availabilityEvent->getFlightRules());
			$afterEvent->setFlightRulesLock($availabilityEvent->getFlightRules());
			$afterEvent->setStartEvent(date('Y-m-d H:i', $highestEndTime));
			$afterEvent->setEndEvent($availabilityEvent->getEndEvent());
			$afterEvent->insert();
		}
		$availabilityEvent->remove();

	}


	// loop through all candidates and insert the reservations

	for ($i=1; $i <= count($_POST['first_name']); $i++) { 
		

		//$reservationTimes[$i]['starttime'] = $_POST['startTimeForCandidate'][$i];
		//$reservationTimes[$i]['endtime'] = $_POST['startTimeForCandidate'][$i]+1800;


		if (!empty($_POST['first_name'][$i]) && !empty($_POST['last_name'][$i])) {
			$newReservation = new Event($connect);
			$newReservation->setTitle($_POST['first_name'][$i] . ' ' . $_POST['last_name'][$i]);
			$newReservation->setCustomerId('159');
			$newReservation->setStartEvent(date('Y-m-d H:i', $_POST['startTimeForCandidate'][$i]));
			$newReservation->setEndEvent(date('Y-m-d H:i', $_POST['startTimeForCandidate'][$i]+1800));
			$newReservation->setType('reservation');
			$newReservation->setFlightRules(getFlightRulesFromExamType($_POST['examType'][$i] ?? ''));
			$newReservation->setFlightRulesLock($availabilityEvent->getFlightRules());
			$newReservation->insert();


			$candidate = new Candidate($connect);
			$candidate->setFirstName($_POST['first_name'][$i]);
			$candidate->setLastName($_POST['last_name'][$i]);
			//$candidate->setDob($_POST['year'][$i].'-'.$_POST['month'][$i].'-'.$_POST['day'][$i]);
            $candidate->setDob($_POST['dob'][$i]);
            $candidate->setEmail('maxvanwijnen@gmail.com');
			$candidate->setFlightSchoolId('159');
			$candidate->insertToDB();
			$candidate->setStartTime($_POST['startTimeForCandidate'][$i]);

			$candidates[$i] = $candidate;

		}	


		
		

	}





}

include('sendBookingConfirmation.php');

header('Location:'.$base_url.'/confirm');





?>