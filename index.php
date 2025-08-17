<?php
require_once __DIR__ . '/vendor/autoload.php'; 
    use Tanian\MQ\DotEnv\DotEnv;

    $env = new DotEnv(".env");

    echo $env->getenv("RABBIT_HOST");