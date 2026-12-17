<?php namespace Matth\EventStack\System\Deploy\Service\Jobs;

use Matth\EventStack\Services\Common\UsesRabbitMq;
use Matth\EventStack\System\Deploy\Service\DTO\DeployServiceDTO;

class DeployServiceJob
{
    use UsesRabbitMq;

    public static function dispatch(DeployServiceDTO $dto): void
    {
        self::sendRabbitMqEvent(json_encode([
            "job_id"  => $dto->job_id,
            "command" => "deploy-eventstack-service",
            "params"  => [
                "target"  => $dto->target,
                "service" => $dto->service,
            ],

        ]), "x-eventstack-command-requests", "", [
            "drone" => $dto->target,
        ]);

        \Log::debug("Request sent");
    }
}
