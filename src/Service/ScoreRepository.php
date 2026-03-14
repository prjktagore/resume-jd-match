<?php

class ScoreRepository {

    private $db;

    public function __construct($dbPath)
    {
        $this->db = new PDO("sqlite:" . $dbPath);
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /* Save score in database */
    public function saveScore($name, $score, $explanation, $fileHash)
    {
        $stmt = $this->db->prepare("
            INSERT INTO resume_scores (candidate_name, score, explanation, file_hash)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([$name, $score, $explanation, $fileHash]);
    }

    /* Get ranking list */
    public function getRankings()
    {
        $stmt = $this->db->query("
            SELECT * FROM resume_scores
            ORDER BY score DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* Check if resume hash already exists */
    public function existsByHash($hash)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM resume_scores
            WHERE file_hash = ?
        ");

        $stmt->execute([$hash]);

        return $stmt->fetchColumn() > 0;
    }

}