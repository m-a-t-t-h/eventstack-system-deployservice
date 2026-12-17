<?php namespace Matth\EventStack\System\Deploy\Service\DTO;

class DeployServiceDTO extends \Matth\EventStack\DTOs\DTO
{
    public string $job_id;
    public string $service;
    public string $target;

    public function __construct(string $job_id, string $service, string $target)
    {
        $this->job_id  = $job_id;
        $this->service = $service;
        $this->target  = $target;
    }
}
