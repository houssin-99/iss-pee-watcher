<?php
// Bestand: api.php
// Doel: Echte ISS Urine data scrapen via een Web Crawler (cURL)

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 

// 1. De target URL (Een externe website die de ISS tank data al toont)
$targetUrl = "https://peeonauts.com/"; 

// 2. CRAWLER: Initialiseer cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Astronaut/1.0'); // Faker een browser, anders worden we geblokkeerd
curl_setopt($ch, CURLOPT_URL, $targetUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 3); // RELIABILITY: Max 3 seconden wachten

// 3. Haal de ruwe HTML-code van de website op
$htmlResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

$liveLevel = null;
$source = "fallback";
$statusMessage = "Echte API down of geblokkeerd. Fallback actief.";

// 4. DATA EXTRACTIE: HTML parsen met Regular Expressions (Regex)
if ($httpCode === 200 && $htmlResponse) {
    // We zoeken in de lap HTML-tekst naar patronen zoals "35% Urine" of "Urine Tank... 35%"
    if (preg_match('/(\d{1,3})%\s*Urine/i', $htmlResponse, $matches) || preg_match('/Urine Tank.*?(\d{1,3})%/is', $htmlResponse, $matches)) {
        $liveLevel = (int)$matches[1];
        $source = "live_crawler";
        $statusMessage = "Live data gescrapet van " . parse_url($targetUrl, PHP_URL_HOST);
    }
}

// 5. RELIABILITY THINKING: Wat als de website verandert?
// Als Peeonauts zijn design aanpast, breekt onze Regex. Of als de site JS gebruikt om in te laden, ziet cURL niets.
// Dan treedt ons veilige fallback-systeem in werking!
if ($liveLevel === null) {
    $liveLevel = rand(15, 65); // Realistische ISS waarden (aangepast na feedback docent!)
}

// 6. JSON PARSER: Data omzetten en naar jouw dashboard sturen
echo json_encode([
    "status" => $source,
    "level" => $liveLevel,
    "message" => $statusMessage,
    "error" => $curlError,
    "time" => date("H:i:s")
]);
?>