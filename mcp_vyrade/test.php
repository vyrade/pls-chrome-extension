<?php

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://event.clariongaming.com/api/graphql',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode([
        [
            "operationName" => "EventPersonDetailsQuery",
            "variables" => [
                "skipMeetings" => true,
                "withEvent" => true,
                "personId" => "RXZlbnRQZW9wbGVfMzYzNTIxODk=",
                "userId" => "",
                "eventId" => "RXZlbnRfMjA1OTExMQ=="
            ],
            "extensions" => [
                "persistedQuery" => [
                    "version" => 1,
                    "sha256Hash" => "03e6ab3182b93582753b79d92ee01125bd74c7164986e7870be9dcad9080f048"
                ]
            ]
        ],
        [
            "operationName" => "PersonUserId",
            "variables" => [
                "personId" => "RXZlbnRQZW9wbGVfMzYzNTIxODk="
            ],
            "extensions" => [
                "persistedQuery" => [
                    "version" => 1,
                    "sha256Hash" => "109137c30f77f624ffa4263a20e90a0a4fc9e9e7ddade6a7a5039a935b69e1b0"
                ]
            ]
        ]
    ]),
    CURLOPT_HTTPHEADER => [
        'accept: */*',
        'accept-language: en-US,en;q=0.9',
        'authorization: Bearer eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9.eyJjb3JlQXBpVXNlcklkIjoiVlhObGNsOHlNVGMzTWpjMk9BPT0iLCJwZXJtaXNzaW9ucyI6W10sInNlc3Npb25JZCI6IjY3ODUxYTc1YjlkYWFhNmJhMWEzN2ZmMSIsInR5cGUiOiJhY2Nlc3MtdG9rZW4iLCJ1c2VySWQiOiI2NzMyZmQ1N2NjMWFkMmViOWUyZDRhYTUiLCJlbWFpbFZlcmlmaWVkIjp0cnVlLCJpYXQiOjE3MzY4NjMwNDgsImV4cCI6MTczNjk0OTQ0OCwiaXNzIjoiYXV0aC1hcGkifQ.KXkC4xlbZbsAjoJObcOTHb4WHuE9bRZxYAyFP8oTogHA7sgRElYLTldMQRSHLgznkgIRH3Otlz65889daWZrMbt4SugbXW-quLCYaRQ0IxZBZLEtpdl9ZE3Be_SIfpAm0fiHH23ARQgHSR8ISO0zYhKZkLgpJhbvXxxscIvfHvFXCLw38xnflePPcT-fceG6X9HD6Ajgqvr7DrQR0htA55VdapGERJD6Hse9PuxwuHDdzXjVR6nRdf1VokcROkw7Z0FYyfKMU3V6yAEn_Z67ZBRZCPMBolG3a2G5l3fTNxo_-VM4NvYaJKv_DbkNjgBOOHnJug2OLKE8lZFCoV_N_VF6bD4wTtfCTqIMRoD2ohVQtA4uVwXgcBapuf9-thscBNYX5n6gpLGmEkWRf_jNmpaRvhzOil4JDJ7hZmAyid14Lb9l0jDLvFiaf1v2zSqMpJiLZms6GaPamtVR4YHYd3hogoeUgbQfEgi5YE0stvuLTlQikPaSniZMxmvnNGlJJUoKFkUi7z3vtaupouxdceJS-ZMRz_U-vr59gSV5aiouhbBFrB2173p1DGgi6-gEB21S1WerGzwTGtDHo5RRPc9Pw1cVK_HkQoOtZv1X-gO9E7_TVHSDIl1fdlO92XVZl8HjKGjdgWG20CJFs0JSLXBP3KbadN9ojIHvrcLbH1Y',
        'content-type: application/json',
        'origin: https://event.clariongaming.com',
        'referer: https://event.clariongaming.com/',
    ],
]);

$response = curl_exec($curl);

curl_close($curl);
echo $response;
?>
