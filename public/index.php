<?php

require "../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
session_start();
require "../src/Service/ResumeParser.php";
require "../src/Service/AIService.php";
require "../src/Service/ScoreRepository.php";
require "../src/Controller/ResumeController.php";
require "../src/Utils/ErrorHandler.php";

$config = require "../config/config.php";

set_exception_handler(["ErrorHandler", "handleException"]);

$parser = new ResumeParser();

$aiService = new AIService(
    $config["OPENAI_API_KEY"],
    $config["MODEL"]
);

$repo = new ScoreRepository($config["DB_PATH"]);

$controller = new ResumeController($parser, $aiService, $repo, $config);

$controller->process();

$result = $_SESSION["result"] ?? "";

unset($_SESSION["result"]);

$rankings = $repo->getRankings();

?>

<!DOCTYPE html>
<html>

<head>

<title>AI Resume Matcher</title>

<style>

body { font-family: Arial; padding:40px; }

textarea { width:600px; }

.result { background:#f4f4f4;padding:15px;margin-top:20px; }

table { margin-top:20px; border-collapse: collapse; }

td, th { padding:8px;border:1px solid #ccc }

</style>

</head>

<body>

<h2>AI Resume & JD Matcher</h2>

<form method="POST" enctype="multipart/form-data">

<h3>Upload Resume</h3>

<input type="file" name="resume" required>

<br><br>

<h3>Job Description</h3>

<textarea name="jd" rows="10" required></textarea>

<br><br>

<button id="analyzeBtn" type="submit">Analyze Match</button>

<div id="loading" style="display:none;">Analyzing resume...</div>

</form>

<?php if ($result): ?>

<div class="result">

<?php echo nl2br(htmlspecialchars($result)); ?>

</div>

<?php endif; ?>

<h3>Candidate Rankings</h3>

<table>

<tr>
<th>Rank</th>
<th>Name</th>
<th>Score</th>
</tr>

<?php

$rank = 1;

foreach ($rankings as $row) {

echo "<tr>";

echo "<td>".$rank++."</td>";
echo "<td>".htmlspecialchars($row["candidate_name"])."</td>";
echo "<td>".$row["score"]."</td>";

echo "</tr>";

}

?>

</table>

</body>
</html>

<script>

document.querySelector("form").addEventListener("submit", function(){

    document.getElementById("analyzeBtn").disabled = true;

    document.getElementById("loading").style.display = "block";

});

</script>