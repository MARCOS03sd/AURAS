<?php

use GuzzleHttp\Client;

global $message, $chatId, $userId, $message_id, $keyboard;

if(strpos($message, "/addr")===0 or strpos($message, "!addr")===0 or strpos($message, ".addr")===0){
sendaction($chatId, typing);
deleteprm($userId);
$Comu = strtolower(trim(substr($message, 6)));
if (empty($Comu)){
        reply_to($chatId, $message_id,$keyboard,'<b>Ingresa un PAIS:</b>');
        exit();
    }
    

$countryCodes = [
    'ar', // Argentina
    'au', // Australia
    'bd', // Bangladesh
    'be', // Belgium
    'br', // Brazil
    'ca', // Canada
    'cn', // China
    'cz', // Czech Republic
    'fr', // France
    'de', // Germany
    'gr', // Greece
    'hu', // Hungary
    'in', // India
    'id', // Indonesia
    'ir', // Iran
    'it', // Italy
    'jp', // Japan
    'my', // Malaysia
    'mx', // Mexico
    'np', // Nepal
    'nl', // Netherlands
    'ng', // Nigeria
    'pe', // Peru
    'ph', // Philippines
    'pl', // Poland
    'pt', // Portugal
    'ro', // Romania
    'ru', // Russia
    'sa', // Saudi Arabia
    'sg', // Singapore
    'za', // South Africa
    'kr', // South Korea
    'es', // Spain
    'se', // Sweden
    'th', // Thailand
    'tr', // Turkey
    'ug', // Uganda
    'ua', // Ukraine
    'uk', // United Kingdom
    'us', // United States
    'vn'  // Vietnam
];

$randomUserNats = ['au', 'br', 'ca', 'ch', 'de', 'dk', 'es', 'fi', 'fr', 'gb', 'ie', 'in', 'ir', 'mx', 'nl', 'no', 'nz', 'rs', 'tr', 'ua', 'us'];
    
if (strlen($Comu) > 2 || !in_array($Comu, $countryCodes)) {
        $validCountries = implode(', ', $countryCodes);
        reply_to($chatId, $message_id, $keyboard, "<b>Invalido. Países válidos: $validCountries</b>");
        exit();
}

$nat = in_array($Comu, $randomUserNats) ? $Comu : 'us';
if ($Comu == 'uk') $nat = 'gb';

$client = new Client([
    'verify' => false,
    'timeout' => 30,
    'connect_timeout' => 10,
]);

$address = null;

try {
    $json = $client->request('GET', "https://randomuser.me/api/?nat=$nat");
    $data = json_decode((string)$json->getBody(), true);
    
    if (isset($data["results"][0])) {
        $user = $data["results"][0];
        $firstname = $user["name"]["first"];
        $lastname = $user["name"]["last"];
        $street = ($user["location"]["street"]["number"] ?? '') . ' ' . ($user["location"]["street"]["name"] ?? '');
        $city = $user["location"]["city"] ?? "N/A";
        $state = $user["location"]["state"] ?? "N/A";
        $zip = $user["location"]["postcode"] ?? "N/A";
        $country = $user["location"]["country"] ?? strtoupper($Comu);
        $phone = $user["phone"] ?? "N/A";
        $address = true;
    }
} catch (Exception $e) {
    error_log("RandomUser API error: " . $e->getMessage());
}

if (!$address) {
    try {
        $res = $client->request('GET', "https://www.fakexy.com/fake-address-generator-$Comu");
        $html = (string) $res->getBody();
        
        $dom = new DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $streetNode = $xpath->query('//td[text()="Street"]/following-sibling::td')->item(0);
        $cityNode = $xpath->query('//td[text()="City/Town"]/following-sibling::td')->item(0);
        $stateNode = $xpath->query('//td[text()="State/Province/Region"]/following-sibling::td')->item(0);
        $zipNode = $xpath->query('//td[text()="Zip/Postal Code"]/following-sibling::td')->item(0);
        $phoneNode = $xpath->query('//td[text()="Phone Number"]/following-sibling::td')->item(0);
        $countryNode = $xpath->query('//td[text()="Country"]/following-sibling::td')->item(0);

        $street = $streetNode ? $streetNode->nodeValue : "N/A";
        $city = $cityNode ? $cityNode->nodeValue : "N/A";
        $state = $stateNode ? $stateNode->nodeValue : "N/A";
        $zip = $zipNode ? $zipNode->nodeValue : "N/A";
        $phone = $phoneNode ? $phoneNode->nodeValue : "N/A";
        $country = $countryNode ? $countryNode->nodeValue : strtoupper($Comu);
        
        $nameJson = $client->request('GET', "https://randomuser.me/api/?nat=us&inc=name");
        $nameData = json_decode((string)$nameJson->getBody(), true);
        $firstname = $nameData["results"][0]["name"]["first"] ?? "John";
        $lastname = $nameData["results"][0]["name"]["last"] ?? "Doe";
        
        $address = true;
    } catch (Exception $e) {
        error_log("Fakexy API error: " . $e->getMessage());
    }
}

if (!$address) {
    $streets = ["123 Main St", "456 Oak Ave", "789 Pine Blvd", "321 Elm Street", "555 Cedar Lane"];
    $cities = ["New York", "Los Angeles", "Chicago", "Houston", "Phoenix"];
    $states = ["NY", "CA", "IL", "TX", "AZ"];
    $firstnames = ["James", "Michael", "Robert", "David", "William", "John", "Richard"];
    $lastnames = ["Smith", "Johnson", "Williams", "Brown", "Jones", "Garcia", "Miller"];
    
    $firstname = $firstnames[array_rand($firstnames)];
    $lastname = $lastnames[array_rand($lastnames)];
    $street = $streets[array_rand($streets)];
    $city = $cities[array_rand($cities)];
    $state = $states[array_rand($states)];
    $zip = str_pad(rand(10000, 99999), 5, '0', STR_PAD_LEFT);
    $country = strtoupper($Comu);
    $phone = sprintf("(%03d) %03d-%04d", rand(200,999), rand(200,999), rand(1000,9999));
}

bot('sendMessage', [
    'chat_id' => $chatId,
    'reply_to_message_id' => $message_id,
    'parse_mode' => 'HTML',
    'text' => "<b>📦 Random Address Details</b>

<strong>First Name:</strong> <code>$firstname</code>
<strong>Last Name:</strong> <code>$lastname</code>
<strong>Address:</strong> <code>$street</code>
<strong>City:</strong> <code>$city</code>
<strong>State:</strong> <code>$state</code>
<strong>Postal Code:</strong> <code>$zip</code>
<strong>Country:</strong> <code>$country</code>
<strong>Phone Number:</strong> <code>$phone</code>

"
]);
exit();
}



?>
