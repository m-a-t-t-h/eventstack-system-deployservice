<?php namespace Matth\EventStack\System\Deploy\Commands\Listeners;

use Illuminate\Console\Command;
use Matth\EventStack\DTOs\MagicGuids;
use Illuminate\Console\Attributes\Signature;
use Matth\EventStack\Services\Common\RabbitMqLog;
use Matth\EventStack\Services\Common\UsesRabbitMq;
use Matth\EventStack\System\Heartbeats\Jobs\HeartbeatReceivedJob;

/**
 * Listen for HEARTBEAT guids on s-eventstack-logs and generate a corresponding HeartbeatReceveivedJob
 */
#[Signature('eventstack:listen:for-heartbeats {--queue=s-eventstack-logs}')]
class ForHeartbeats extends Command
{
    use UsesRabbitMq;

    public function handle()
    {
        $input = $this->option("queue");

        RabbitMqLog::text(guid: MagicGuids::HEARTBEAT_LISTENER_STARTED, msg: "startup: eventstack:heartbeat-listener --queue=$input");

        $this->listenForStreamEvent($input, "next", function ($payload, $headers) {

            if (array_key_exists("guid", $headers) && $headers["guid"] === MagicGuids::HEARTBEAT) {

                $hostname = $headers["hostname"];

                if (!is_array($payload)) {
                    print "ERROR: Invalid payload\n";
                    print "--------------------------------------- START PAYLOAD\n";
                    print_r($payload) . "\n";
                    print "--------------------------------------- END OF PAYLOAD\n";
                    exit;
                }

                if (array_key_exists("payload", $payload)) {
                    $payload = $payload["payload"];
                } else {
                    print "ERROR: No top-level 'payload' key\n";
                    print_r($payload);
                    exit;
                }

                print $headers["timestamp_str"] . ": HeartbeatListener (running on " . trim(`hostname`) . "): got heartbeat for $hostname\n";

                HeartbeatReceivedJob::dispatch($hostname, $payload, $headers["timestamp_str"]);//->onQueue("heartbeats");
            }
        });
    }
}
