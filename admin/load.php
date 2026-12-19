<?php

// GEEN spaties of enters boven deze regel!

require_once __DIR__ . '/auth.php';
requireAdminAuth(true);

header('Content-Type: application/json');

include 'conf/db_connect.php';

function getEventColorByFlightRules($flightRules) {
    if ($flightRules === 'IFR') {
        return '#f59e0b';
    }

    if ($flightRules === 'VFR') {
        return '#10b981';
    }

    return '#2563eb';
}

function buildCandidateFullName($firstName, $lastName) {
    return trim($firstName . ' ' . $lastName);
}

try {

    $data = array();

    $query = "SELECT
        e.*,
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
        ORDER BY e.id";

    $statement = $connect->prepare($query);
    $statement->execute();

    $result = $statement->fetchAll(PDO::FETCH_ASSOC);

    $eventIds = array();
    foreach ($result as $row) {
        $eventIds[] = (int) $row['id'];
    }

    $candidatesByEventId = array();
    if (!empty($eventIds)) {
        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));
        $candidateQuery = "SELECT id, event_id, first_name, last_name, dob, address, city, country_lic_reg, flight_school_id
            FROM flight_school_customers
            WHERE event_id IN ($placeholders)
            ORDER BY event_id ASC, id ASC";
        $candidateStatement = $connect->prepare($candidateQuery);
        $candidateStatement->execute($eventIds);
        $candidates = $candidateStatement->fetchAll(PDO::FETCH_ASSOC);

        foreach ($candidates as $candidate) {
            $eventId = (int) $candidate['event_id'];
            if (!isset($candidatesByEventId[$eventId])) {
                $candidatesByEventId[$eventId] = array();
            }

            $candidatesByEventId[$eventId][] = array(
                'id' => (int) $candidate['id'],
                'first_name' => $candidate['first_name'],
                'last_name' => $candidate['last_name'],
                'full_name' => buildCandidateFullName($candidate['first_name'], $candidate['last_name']),
                'dob' => $candidate['dob'],
                'address' => $candidate['address'],
                'city' => $candidate['city'],
                'country_lic_reg' => $candidate['country_lic_reg'],
                'flight_school_id' => (int) $candidate['flight_school_id']
            );
        }
    }

    foreach($result as $row)
    {
        $flightRules = !empty($row['flight_rules']) ? $row['flight_rules'] : 'IFR/VFR';
        $eventColor = getEventColorByFlightRules($flightRules);
        $eventId = (int) $row['id'];

        $data[] = array(
            'id'    => $row["id"],
            'title' => $row["title"],
            'start' => date('c', strtotime($row["start_event"])),
            'end'   => date('c', strtotime($row["end_event"])),
            'color' => $eventColor,
            'borderColor' => $eventColor,
            'textColor' => '#ffffff',
            'type' => $row['type'],
            'customer_id' => (int) $row['customer_id'],
            'flight_rules' => $flightRules,
            'flight_rules_lock' => !empty($row['flight_rules_lock']) ? $row['flight_rules_lock'] : $flightRules,
            'flight_school' => !empty($row['flight_school_id']) ? array(
                'id' => (int) $row['flight_school_id'],
                'name' => $row['flight_school_name'],
                'phone' => $row['flight_school_phone'],
                'address' => $row['flight_school_address'],
                'city' => $row['flight_school_city'],
                'country' => $row['flight_school_country'],
                'zip_code' => $row['flight_school_zip_code'],
                'first_name' => $row['flight_school_first_name'],
                'last_name' => $row['flight_school_last_name'],
                'email' => $row['flight_school_email'],
                'account_type' => $row['flight_school_account_type']
            ) : null,
            'candidates' => isset($candidatesByEventId[$eventId]) ? $candidatesByEventId[$eventId] : array()
        );
    }

    echo json_encode($data);
    exit;

} catch (PDOException $e) {

    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
    exit;
}