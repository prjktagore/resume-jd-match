<?php

use Smalot\PdfParser\Parser;

class ResumeParser {

    public function extractText($fileTmp, $fileType)
    {

        if ($fileType === "text/plain") {
            return file_get_contents($fileTmp);
        }

        if ($fileType === "application/pdf") {

            $parser = new Parser();

            $pdf = $parser->parseFile($fileTmp);

            return $pdf->getText();
        }

        throw new Exception("Unsupported file format.");
    }

    public function isResumeContent($text)
    {

        $keywords = [
            "experience",
            "skills",
            "education",
            "projects",
            "developer",
            "engineer",
            "technologies"
        ];

        $text = strtolower($text);

        $count = 0;

        foreach ($keywords as $word) {

            if (strpos($text, $word) !== false) {
                $count++;
            }

        }

        return $count >= 2;
    }

}