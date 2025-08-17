<?php

    namespace Tanian\MQ\DotEnv;

use Exception;

    class DotEnv{

        public $env_data;

        public function __construct(string $filePath)
            {
                $this->env_data = $this->readFile($filePath);
            }

        public function readFile(string $filePath)
            {
                $data = [];
                $lines = file($filePath);

                foreach($lines as $line)
                    {
                        if(!str_contains($line, "#")){
                            $exp = explode("=", $line);
                            $data[$exp[0]] = $exp[1];
                        }
                    }

                return $data;
            }

        public function getEnv(string $key)
            {
                if(isset($this->env_data[$key])){
                    return $this->env_data[$key];
                }
                throw new Exception("KEY NOT FOUND IN .env FILE");
            }

    }