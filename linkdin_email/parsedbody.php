<?php
$data = json_decode(file_get_contents('php://input'), true);
$linkdinUrl = (isset($data['linkdinUrl'])) ? $data['linkdinUrl'] : null;
$escaped_string = (isset($data['escaped_string'])) ? $data['escaped_string'] : null;

if($linkdinUrl == null || $escaped_string == null){
	echo json_encode(['success' => false, 'message' => 'Error: All Field is Required' ]);
	die();
}



$url = 'https://app.apollo.io/api/v1/linkedin_chrome_extension/parse_profile_page';

$data = [
    'url' => $linkdinUrl,
    'html' => $escaped_string,
    'language_code' => 'en',
    'cacheKey' => 1732620696146
];

// Initialize cURL session
$ch = curl_init($url);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Client-origin: linkedin',
    'Content-Type: application/json',
    'Cookie: remember_token_leadgenie_v2=eyJfcmFpbHMiOnsibWVzc2FnZSI6IklqWTNORFU1TXpZeFpEazVORGxoTURGaU1UZ3hZbUl6T0Y5c1pXRmtaMlZ1YVdWamIyOXJhV1ZvWVhOb0lnPT0iLCJleHAiOiIyMDI0LTEyLTI2VDA5OjIzOjEyLjQwMFoiLCJwdXIiOiJjb29raWUucmVtZW1iZXJfdG9rZW5fbGVhZGdlbmllX3YyIn19--0d6874cfee20ad4ada29f1c868e6a769abab1962;',
    'Extension-version: 8.4.9',
    'Origin: chrome-extension://alhgpfoeiimagjlnfekdhkjlkiomcapa'
]);

// Encode data as JSON and attach to cURL request
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

// Execute the request and get the response
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(['success' => false, 'message' => 'Error:' . curl_error($ch) ]);
}
curl_close($ch);

$responseData = array(
	'success' => true,
	'message' => 'Found Successfully',
	'data' => $response
);
echo json_encode($responseData);

?>