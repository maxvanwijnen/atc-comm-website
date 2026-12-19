<?php
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['sessionId'])) {
    http_response_code(403);
    echo json_encode(array(
        'success' => false,
        'message' => 'Niet geautoriseerd.'
    ));
    exit;
}

require('../conf/db_pdo_connect.php');
require_once('classes/customer.class.php');

$eventId = isset($_POST['event_id']) ? (int) $_POST['event_id'] : 0;

if ($eventId <= 0) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Ongeldig event opgegeven.'
    ));
    exit;
}

try {
    $eventQuery = $db->prepare('SELECT id, type, flight_rules, customer_id FROM events WHERE id = ? LIMIT 1');
    $eventQuery->execute(array($eventId));
    $event = $eventQuery->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        http_response_code(404);
        echo json_encode(array(
            'success' => false,
            'message' => 'Event niet gevonden.'
        ));
        exit;
    }

    if ($event['type'] !== 'reservation') {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'message' => 'Alleen reserveringen kunnen naar Moneybird worden gesynchroniseerd.'
        ));
        exit;
    }

    $candidateQuery = $db->prepare('SELECT id, first_name, last_name, address, city, country_lic_reg, flight_school_id FROM flight_school_customers WHERE event_id = ? ORDER BY id ASC');
    $candidateQuery->execute(array($eventId));
    $candidates = $candidateQuery->fetchAll(PDO::FETCH_ASSOC);

    if (empty($candidates)) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'message' => 'Er zijn geen kandidaten gekoppeld aan dit event.'
        ));
        exit;
    }

    $flightSchoolId = (int) ($event['customer_id'] ?? 0);
    if ($flightSchoolId <= 0 && !empty($candidates[0]['flight_school_id'])) {
        $flightSchoolId = (int) $candidates[0]['flight_school_id'];
    }

    $flightSchoolAccountType = '';
    $flightSchoolEmail = '';

    if ($flightSchoolId > 0) {
        $flightSchoolQuery = $db->prepare('SELECT account_type, email FROM flight_schools WHERE id = ? LIMIT 1');
        $flightSchoolQuery->execute(array($flightSchoolId));
        $flightSchool = $flightSchoolQuery->fetch(PDO::FETCH_ASSOC);

        if ($flightSchool) {
            $flightSchoolAccountType = trim((string) ($flightSchool['account_type'] ?? ''));
            $flightSchoolEmail = trim((string) ($flightSchool['email'] ?? ''));
        }
    }

    $note = '';
    if ($event['flight_rules'] === 'IFR' || $event['flight_rules'] === 'VFR') {
        $note = $event['flight_rules'] . ' RT EXAM';
    }

    $results = array();
    $syncedCount = 0;
    $failedCount = 0;

    foreach ($candidates as $candidate) {
        $fullName = trim(($candidate['first_name'] ?? '') . ' ' . ($candidate['last_name'] ?? ''));
        $missingFields = array();

        if (empty(trim((string) ($candidate['address'] ?? '')))) {
            $missingFields[] = 'adres';
        }

        if (empty(trim((string) ($candidate['city'] ?? '')))) {
            $missingFields[] = 'stad';
        }

        if (empty(trim((string) ($candidate['country_lic_reg'] ?? '')))) {
            $missingFields[] = 'country of license registration';
        }

        if (!empty($missingFields)) {
            $failedCount++;
            $results[] = array(
                'candidate_id' => (int) $candidate['id'],
                'candidate_name' => $fullName,
                'success' => false,
                'message' => 'Ontbrekende gegevens: ' . implode(', ', $missingFields)
            );
            continue;
        }

        $customer = new Customer($db);
        $customer->setFirstName($candidate['first_name']);
        $customer->setLastName($candidate['last_name']);
        $customer->setEmail($flightSchoolAccountType === 'student' ? $flightSchoolEmail : null);
        $customer->setAddress($candidate['address']);
        $customer->setCity($candidate['city']);
        $customer->setCountry($candidate['country_lic_reg']);
        $customer->setZipCode('');
        $customer->setPhoneNumber('');

        $syncResult = $customer->syncExamCandidateToMoneyBird('rt-exam-' . $candidate['id'] . '-001', $note);

        if (!empty($syncResult['success'])) {
            $syncedCount++;
        } else {
            $failedCount++;
        }

        $results[] = array(
            'candidate_id' => (int) $candidate['id'],
            'candidate_name' => $fullName,
            'success' => !empty($syncResult['success']),
            'message' => $syncResult['message'] ?? 'Onbekende synchronisatiefout.'
        );
    }

    $summary = $syncedCount . ' kandidaat';
    if ($syncedCount !== 1) {
        $summary .= 'en';
    }
    $summary .= ' gesynchroniseerd';

    if ($failedCount > 0) {
        $summary .= ', ' . $failedCount . ' mislukt';
    }

    echo json_encode(array(
        'success' => $syncedCount > 0 && $failedCount === 0,
        'partial_success' => $syncedCount > 0 && $failedCount > 0,
        'message' => $summary,
        'results' => $results,
        'note' => $note
    ));
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(array(
        'success' => false,
        'message' => $e->getMessage()
    ));
    exit;
}
