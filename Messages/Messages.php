<?php

    namespace Tanian\MQ\Messages;

    use Tanian\MQ\Connection\Connection;
    use PhpAmqpLib\Message\AMQPMessage;

    class Messages extends Connection{
        public function __construct()
            {

            }

        public function setQueue(string $queue_name):string
            {
                try
                    {
                        $this->channel->queue_declare($queue_name, false, true, false, false);
                        return "OK";
                    }
                catch(\Exception $e)
                    {
                        return $e->getMessage() . " at line " . $e->getLine();
                    }

            }

        public function getMessage($queue_name)
            {  

                $callback = function(AMQPMessage $msg)
                    {   
                        return $msg->getBody();
                    };

                $this->channel->basic_consume($queue_name, '', false, true, false, false, $callback);
                
                try
                    {
                        $this->channel->consume();
                    }
                catch(\Exception $e)
                    {
                        return $e->getMessage() . " at line " . $e->getLine();
                    }
            }

        public function setMessage(string $msg, string $exchange_name, string $exchange_type, string $queue_name):string
            {
                try
                    {
                        $this->channel->exchange_declare(
                            exchange : $exchange_name,
                            type : $exchange_type,
                            passive:false,
                            durable : false,
                            auto_delete: false
                        );

                        //to pass only one message to each queue
                        $this->channel->basic_qos(0, 1, false);

                        //directing message into specific exchange
                        $this->channel->basic_publish(
                            msg : new AMQPMessage($msg),
                            exchange: $exchange_name
                        );

                        //bindig exchange into specific queue
                        $this->channel->queue_bind($queue_name, $exchange_name);

                        return "OK";
                    }
                catch(\Exception $e)
                    {
                        return $e->getMessage() . " at line " . $e->getLine();
                    }
            }
    }