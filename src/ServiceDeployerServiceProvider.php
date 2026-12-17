<?php namespace Matth\EventStack\System\Deploy\Service;

use Illuminate\Support\ServiceProvider;
use Matth\EventStack\System\Deploy\Service\Commands\DeployServiceCommand;

class ServiceDeployerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                DeployServiceCommand::class,
            ]);
        }
    }
}
