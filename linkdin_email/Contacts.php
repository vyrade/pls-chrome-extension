<?php
$data = json_decode(file_get_contents('php://input'), true);
$person_id = (isset($data['person_id'])) ? $data['person_id'] : null;
$linkedin_url = (isset($data['linkedin_url'])) ? $data['linkedin_url'] : null;

if($person_id == null || $linkedin_url == null){
	echo json_encode(['success' => false, 'message' => 'Error: All Field is Required' ]);
	die();
}

$url = 'https://app.apollo.io/api/v1/contacts';
$data = [
    'id' => '6745b8967e8a4201b0cc6df9',
    'linkedin_url' => $linkedin_url,
    'person_id' => $person_id,
    'source' => "chrome_extension_linkedin",
		'email_status' => 'verified',
		'email_source' => 'crm_csv',
		'existence_level' => 'none',
		'typed_custom_fields' => [],
		'custom_field_errors' => [],
		'email_true_status' => 'Unavailable',
		'updated_email_true_status' => false,
		'contact_stage' => ['id' => null, 'name' => 'No Stage'],
		'account_phone_number' => ['status' => 'no_status', 'type' => 'work_hq_account'],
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