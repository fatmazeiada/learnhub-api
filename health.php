<?php
require_once __DIR__ . '/config.php';
json_response(["status" => "ok", "time" => date('c')]);
