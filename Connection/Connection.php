<?php
    namespace Tanian\MQ\Connection;
    use PhpAmqpLib\Connection\AMQPStreamConnection;

    class Connection{

        public $conn, $channel;

        public function __construct(string $user, string $password, string $host, string $port)
            {
                try{
                    $this->conn = new AMQPStreamConnection(
                        user : $user,
                        password : $password,
                        host : $host,
                        port : $port
                    );

                    $this->channel = $this->conn->channel();

                    echo "Connected To Rabbit MQ";

                }catch(\Exception $e){
                    echo $e;
                }
                

            }
        
        public function __destruct()
            {
                $this->channel->close();
                $this->conn->close();
            }

    }
    