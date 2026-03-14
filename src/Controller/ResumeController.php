<?php

class ResumeController
{

    private $parser;
    private $aiService;
    private $repo;
    private $config;

    public function __construct($parser, $aiService, $repo, $config)
    {
        $this->parser = $parser;
        $this->aiService = $aiService;
        $this->repo = $repo;
        $this->config = $config;
    }

    public function process()
    {

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            return "";
        }

        $jd = trim($_POST["jd"]);

        if (strlen($jd) < 20) {
            throw new Exception("Job description too short.");
        }

        $file = $_FILES["resume"];

        if ($file["error"] !== UPLOAD_ERR_OK) {
            throw new Exception("File upload failed.");
        }

        if ($file["size"] > $this->config["MAX_FILE_SIZE"]) {

            throw new Exception("File too large.");
        }

        $allowedTypes = ["text/plain", "application/pdf"];

        if (!in_array($file["type"], $allowedTypes)) {
            throw new Exception("Only TXT or PDF resumes allowed.");
        }

        /* generate hash for duplicate resume detection */
        $fileHash = hash_file("sha256", $file["tmp_name"]);

        /* check if this resume already exists */
        if ($this->repo->existsByHash($fileHash)) {

            throw new Exception("This resume has already been evaluated.");
        }

        $resumeText = $this->parser->extractText($file["tmp_name"], $file["type"]);
        /* limit resume text size to avoid large AI requests */
        $maxLength = 8000;

        if (strlen($resumeText) > $maxLength) {
            $resumeText = substr($resumeText, 0, $maxLength);
        }

        if (!$this->parser->isResumeContent($resumeText)) {
            throw new Exception("Uploaded document does not appear to be a resume.");
        }

        $result = $this->aiService->evaluateMatch($resumeText, $jd);

        /* improved regex to extract score */
        /* extract score from AI response */
        preg_match('/match\s*score[^0-9]*([0-9]{1,3})/i', $result, $matches);

        $score = isset($matches[1]) ? (int)$matches[1] : 0;

        /* explanation and suggestions remain in full text */
        $explanation = $result;

        /* extract candidate name from resume */
        $name = $this->aiService->extractCandidateName($resumeText);

        /* save result in database */
        $this->repo->saveScore($name, $score, $explanation, $fileHash);

        /* prepare result text for UI */
        $cleanResult = preg_replace('/Match Score\s*[:\-]?\s*\d+\s*(\/\s*100)?/i', '', $result);

        $resultText = "Match Score: " . $score . "/100\n\n";

        $resultText .= trim($cleanResult);

        /* store result temporarily */
        $_SESSION["result"] = $resultText;

        /* return result to UI */
        return $resultText;

        /* redirect logic kept (not executed because of return, but preserved as requested) */
        header("Location: /");
        exit;
    }
}
