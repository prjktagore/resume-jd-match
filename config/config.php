<?php

return [
   "OPENAI_API_KEY" => $_ENV['OPENAI_API_KEY'],
   
    "MODEL" => "gpt-4o-mini",

    "MAX_FILE_SIZE" => 2 * 1024 * 1024,

   "DB_PATH" => __DIR__ . "/../database/database.sqlite"

];