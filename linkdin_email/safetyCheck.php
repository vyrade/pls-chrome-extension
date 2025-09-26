<?php
$data = json_decode(file_get_contents('php://input'), true);
$person_id = (isset($data['person_id'])) ? $data['person_id'] : null;
$linkedin_url = (isset($data['linkedin_url'])) ? $data['linkedin_url'] : null;

if($person_id == null || $linkedin_url == null){
	echo json_encode(['success' => false, 'message' => 'Error: All Field is Required' ]);
	die();
}

$url = 'https://app.apollo.io/api/v1/mixed_people/safety_check';
$data = [
    'entity_ids' => [$person_id],
    'analytics_context' => "Extension - Linkedin: ".$linkedin_url,
    'skip_fetching_people' => true,
    'cta_name' => "Access email address",
		'source' => 'chrome_extension_linkedin',
		'prefer_new_deployment_safety_check' => true,
		'use_new_deployment_safety_check' => true,
		'cacheKey' => 1732622536701
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Client-origin: linkedin',
    'Content-Type: application/json',
    'Cookie: remember_token_leadgenie_v2=eyJfcmFpbHMiOnsibWVzc2FnZSI6IklqWTNORFU1TXpZeFpEazVORGxoTURGaU1UZ3hZbUl6T0Y5c1pXRmtaMlZ1YVdWamIyOXJhV1ZvWVhOb0lnPT0iLCJleHAiOiIyMDI0LTEyLTI2VDA5OjIzOjEyLjQwMFoiLCJwdXIiOiJjb29raWUucmVtZW1iZXJfdG9rZW5fbGVhZGdlbmllX3YyIn19--0d6874cfee20ad4ada29f1c868e6a769abab1962;',
    'Extension-version: 8.4.9',
    'Origin: chrome-extension://alhgpfoeiimagjlnfekdhkjlkiomcapa'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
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