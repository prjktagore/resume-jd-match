<?php

class ErrorHandler {

    public static function handleException($e)
    {
        http_response_code(500);

        echo "<h3>Error</h3>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";

        exit;
    }

}
?>