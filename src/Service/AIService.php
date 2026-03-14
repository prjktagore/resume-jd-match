<?php

class AIService {

    private $apiKey;
    private $model;

    public function __construct($apiKey, $model)
    {
        $this->apiKey = $apiKey;
        $this->model = $model;
    }

   public function evaluateMatch($resume, $jd)
{

    $prompt = "
You are an AI technical recruiter.

Compare the candidate resume with the job description.

Return the result in this format:

Match Score: <number between 0 and 100>

Explanation:
Explain why the candidate matches or not.

Suggestions:
Suggest how the candidate can improve the resume.

Resume:
$resume

Job Description:
$jd
";

    $data = [

        "model" => $this->model,

        "messages" => [
            [
                "role" => "user",
                "content" => $prompt
            ]
        ]

    ];

    $ch = curl_init();

    curl_setopt_array($ch, [

        CURLOPT_URL => "https://api.openai.com/v1/chat/completions",

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_TIMEOUT => 30,

        CURLOPT_CONNECTTIMEOUT => 10,

        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->apiKey
        ],

        CURLOPT_POSTFIELDS => json_encode($data)

    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        throw new Exception("AI request failed: " . curl_error($ch));
    }

    curl_close($ch);

    $json = json_decode($response, true);

    if (!isset($json["choices"][0]["message"]["content"])) {
        throw new Exception("Invalid AI response.");
    }

    return $json["choices"][0]["message"]["content"];
}
    public function extractCandidateName($resume)
{

    $prompt = "
Extract the candidate's full name from this resume.

Return only the name.

Resume:
$resume
";

    $data = [

        "model" => $this->model,

        "messages" => [
            [
                "role" => "user",
                "content" => $prompt
            ]
        ]

    ];

    $ch = curl_init();

    curl_setopt_array($ch, [

        CURLOPT_URL => "https://api.openai.com/v1/chat/completions",

        CURLOPT_RETURNTRANSFER => true,

        CURLOPT_POST => true,

        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->apiKey
        ],

        CURLOPT_POSTFIELDS => json_encode($data)

    ]);

    $response = curl_exec($ch);

    curl_close($ch);

    $json = json_decode($response, true);

    return trim($json["choices"][0]["message"]["content"] ?? "Candidate");

}

}