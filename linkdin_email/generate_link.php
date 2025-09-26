<?php
$data = json_decode(file_get_contents('php://input'), true);
$command = (isset($data['command'])) ? $data['command'] : null;

$apiKey = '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';
$url = 'https://api.openai.com/v1/chat/completions';

$requestBody = [
    'model' => 'gpt-4o-mini',
    'response_format' => ['type' => 'json_object'],
    'messages' => [
        [
            'role' => 'system',
            'content' => "Your Work to Generate Linkdin Profile Url of the given usename. Please make sure the given output json like this {data : {url : '[THE GENERATE LINKEDIN URL]'}}"
        ],
        [
            'role' => 'user',
            'content' => $command .' This is the usename Please Generate Linkdin Profile Url of the username and Return json layout like this {data : {url : "[THE GENERATE LINKEDIN URL]"}}'
        ]
    ],
    'temperature' => 1,
    'max_tokens' => 4095,
    'top_p' => 1,
    'frequency_penalty' => 0,
    'presence_penalty' => 0,
];

$dataCHPT = json_encode($requestBody);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $dataCHPT);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey,
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
if(curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
    curl_close($ch);
    return response()->json(['error' => 'cURL Error: ' . curl_error($ch)], 500);
}
curl_close($ch);
$responseData = json_decode($response, true);
echo json_encode(
[
	'status' => true,
	'message' => 'Generated',
	'data' => $responseData
]
);
die();
?>