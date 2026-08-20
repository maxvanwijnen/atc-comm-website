<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['sessionId'])) {
	http_response_code(401);
	echo json_encode(array(
		'error' => true,
		'message' => 'Not authorized'
	));
	exit;
}

require '../conf/db_pdo_connect.php';

$selectedType = $_GET['type'] ?? '';
$searchQuery = trim($_GET['q'] ?? '');
$startDate = trim($_GET['start_date'] ?? '');
$endDate = trim($_GET['end_date'] ?? '');
$validTypes = array('available', 'reservation');
if (!in_array($selectedType, $validTypes, true)) {
	$selectedType = '';
}

$query = "SELECT
		e.id,
		e.title,
		e.start_event,
		e.end_event,
		e.type,
		e.customer_id,
		fs.id AS flight_school_id,
		fs.name AS flight_school_name,
		fs.phone AS flight_school_phone,
		fs.address AS flight_school_address,
		fs.city AS flight_school_city,
		fs.country AS flight_school_country,
		fs.zip_code AS flight_school_zip_code,
		fs.first_name AS flight_school_first_name,
		fs.last_name AS flight_school_last_name,
		fs.email AS flight_school_email,
		fs.account_type AS flight_school_account_type
	FROM events e
	LEFT JOIN flight_schools fs ON fs.id = e.customer_id
	WHERE 1 = 1";

$params = array();

if ($selectedType !== '') {
	$query .= " AND e.type = ?";
	$params[] = $selectedType;
}

if ($searchQuery !== '') {
	$query .= " AND (
		EXISTS (
			SELECT 1
			FROM flight_school_customers c
			WHERE c.event_id = e.id
			AND (LOWER(c.first_name) LIKE LOWER(?) OR LOWER(c.last_name) LIKE LOWER(?) OR LOWER(CONCAT(c.first_name, ' ', c.last_name)) LIKE LOWER(?))
		)
		OR LOWER(fs.name) LIKE LOWER(?)
		OR LOWER(fs.first_name) LIKE LOWER(?)
		OR LOWER(fs.last_name) LIKE LOWER(?)
	)";
	$params[] = '%' . $searchQuery . '%';
	$params[] = '%' . $searchQuery . '%';
	$params[] = '%' . $searchQuery . '%';
	$params[] = '%' . $searchQuery . '%';
	$params[] = '%' . $searchQuery . '%';
	$params[] = '%' . $searchQuery . '%';
}

if ($startDate !== '') {
	$query .= " AND e.start_event >= ?";
	$params[] = $startDate . ' 00:00:00';
}

if ($endDate !== '') {
	$query .= " AND e.end_event <= ?";
	$params[] = $endDate . ' 23:59:59';
}

$query .= " ORDER BY e.start_event DESC, e.id DESC";

$statement = $db->prepare($query);
$statement->execute($params);
$events = $statement->fetchAll(PDO::FETCH_ASSOC);

$eventIds = array();
foreach ($events as $event) {
	$eventIds[] = (int) $event['id'];
}

$candidatesByEventId = array();
if (!empty($eventIds)) {
	$placeholders = implode(',', array_fill(0, count($eventIds), '?'));
	$candidateQuery = "SELECT id, event_id, first_name, last_name, dob, address, city, country_lic_reg, flight_school_id
		FROM flight_school_customers
		WHERE event_id IN ($placeholders)
		ORDER BY event_id ASC, id ASC";
	$candidateStatement = $db->prepare($candidateQuery);
	$candidateStatement->execute($eventIds);
	$candidates = $candidateStatement->fetchAll(PDO::FETCH_ASSOC);

	foreach ($candidates as $candidate) {
		$eventId = (int) $candidate['event_id'];
		if (!isset($candidatesByEventId[$eventId])) {
			$candidatesByEventId[$eventId] = array();
		}
		$candidatesByEventId[$eventId][] = array(
			'id' => (int) $candidate['id'],
			'firstName' => $candidate['first_name'],
			'lastName' => $candidate['last_name'],
			'dob' => $candidate['dob'],
			'address' => $candidate['address'],
			'city' => $candidate['city'],
			'countryLicReg' => $candidate['country_lic_reg'],
			'flightSchoolId' => (int) $candidate['flight_school_id']
		);
	}
}

$responseEvents = array();
$availableCount = 0;
$reservationCount = 0;

foreach ($events as $event) {
	if ($event['type'] === 'available') {
		$availableCount++;
	}
	if ($event['type'] === 'reservation') {
		$reservationCount++;
	}

	$eventId = (int) $event['id'];
	$responseEvents[] = array(
		'id' => $eventId,
		'title' => $event['title'],
		'startEvent' => $event['start_event'],
		'endEvent' => $event['end_event'],
		'type' => $event['type'],
		'customerId' => (int) $event['customer_id'],
		'flightSchool' => !empty($event['flight_school_id']) ? array(
			'id' => (int) $event['flight_school_id'],
			'name' => $event['flight_school_name'],
			'phone' => $event['flight_school_phone'],
			'address' => $event['flight_school_address'],
			'city' => $event['flight_school_city'],
			'country' => $event['flight_school_country'],
			'zipCode' => $event['flight_school_zip_code'],
			'firstName' => $event['flight_school_first_name'],
			'lastName' => $event['flight_school_last_name'],
			'email' => $event['flight_school_email'],
			'accountType' => $event['flight_school_account_type']
		) : null,
		'candidates' => $candidatesByEventId[$eventId] ?? array()
	);
}

echo json_encode(array(
	'error' => false,
	'meta' => array(
		'total' => count($responseEvents),
		'availableCount' => $availableCount,
		'reservationCount' => $reservationCount,
		'type' => $selectedType,
		'query' => $searchQuery
	),
	'events' => $responseEvents
));
