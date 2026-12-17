<?php namespace Matth\EventStack\System\Deploy\Service\Commands;

use Illuminate\Console\Command;
use Matth\EventStack\Services\Common\EventStack\EventStack;
use Matth\EventStack\System\Deploy\Service\DeployServiceGuids;
use Matth\EventStack\System\Deploy\Service\DTO\DeployServiceDTO;
use Matth\EventStack\System\Deploy\Service\Jobs\DeployServiceJob;

class DeployServiceCommand extends Command
{
    public const SERVICE_GUID = DeployServiceGuids::COMPONENT_GUID;

    protected $signature = "eventstack:deploy:service {service} {to}";
    //
    public string $service_name = "eventstack:deployer:service";
    //
    public string $hostname;

    public function handle()
    {
        try {
            $dto = new DeployServiceDTO(EventStack::generateJobId(), $this->argument("service"), $this->argument("to"));
            EventStack::logServiceStartup(DeployServiceGuids::SERVICE_STARTUP, $this->service_name, EventStack::SERVICESTARTUP_INIT, $dto->toArray());

            // ---- Send the job to RabbitMQ.
            //
            //      The following things will happen:
            //
            //      1.  DeployServiceJob sends a properly structured message to the eventstack commands exchange
            //      2.  This request is received by all drone supervisors and discard by all except the intended target
            //      3.  That drone supervisor
            //
            DeployServiceJob::dispatch($dto);
        }
        catch (\Throwable $e) {
            EventStack::logServiceStartupFailure(DeployServiceGuids::SERVICE_STARTUP_FAILURE, $this->service_name, $e);
        }
    }

}
