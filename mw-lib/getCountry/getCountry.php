<?php

function getCountryCode() {
    $ip = $_SERVER['REMOTE_ADDR'];
    // Gratis GeoIP API service gebruiken om landgegevens op te halen
    $url = "http://ip-api.com/json/{$ip}?fields=countryCode";
    
    // Het IP-adres opvragen en JSON-response decoderen
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    // Controleren of de response geldig is en een landcode bevat
    if ($data && isset($data['countryCode'])) {
        return $data['countryCode'];
    } else {
        return "Niet beschikbaar";
    }
}

// Voorbeeldgebruik

# -- cz ip to test with 
#$ip = '45.84.122.27';
//echo "De landcode van het IP-adres {$ip} is: {$countryCode}";
?>
