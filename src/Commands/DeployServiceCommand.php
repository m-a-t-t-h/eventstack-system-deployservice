<?php namespace Matth\EventStack\System\Deploy\Service\Commands;

use Illuminate\Console\Command;
use Matth\EventStack\Models\Host;
use Matth\EventStack\Services\Common\EventStack\EventStack;
use Matth\EventStack\System\Deploy\Service\DeployServiceGuids;
use Matth\EventStack\System\Deploy\Service\DTO\DeployServiceDTO;
use Matth\EventStack\System\Deploy\Service\Jobs\DeployServiceJob;

class DeployServiceCommand extends Command
{
    public const SERVICE_GUID = DeployServiceGuids::COMPONENT_GUID;

    protected $signature = "eventstack:deploy:service {service} {to} {--job-id=}";
    //
    public string $service_name = "eventstack:deployer:service";
    //
    public string $hostname;

    public function handle()
    {
        try {

            // ---- Check the host exists
            //
            $hostname = $this->argument("to");
            $host     = Host::where("hostname", $hostname)->first();
            if (!$host) {
                $this->warn("Host [$hostname] does not exist");
                exit(1);
            }

            // ---- Check the service exists
            //
            $servicename = $this->argument("service");
//            $service = Service::where("service", $servicename)->first();
//            if (!$service) {
//                $this->warn("Service [$servicename] does not exist");
//                exit(1);
//            }

            $job_id = $this->option("job-id");
            $job_id = $job_id ?: EventStack::generateJobId();

            $dto = new DeployServiceDTO($job_id, $servicename, $hostname);
            EventStack::logServiceStartup(DeployServiceGuids::SERVICE_STARTUP, $this->service_name, EventStack::SERVICESTARTUP_INIT, $hostname, $dto->toArray());

            // ---- Send the job to RabbitMQ.
            //
            //      The following things will happen:
            //
            //      1.  DeployServiceJob sends a properly structured message to the eventstack commands exchange
            //      2.  This request is received by all drone supervisors and discard by all except the intended target
            //      3.  That drone supervisor
            //
            DeployServiceJob::dispatch($dto);

            $this->info("Request to deploy $servicename on $hostname has been dispatched with job_id $job_id");
        }
        catch (\Throwable $e) {
            $this->warn($e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
            EventStack::logServiceStartupFailure(DeployServiceGuids::SERVICE_STARTUP_FAILURE, $this->service_name, $e, $hostname);
        }
    }

}
