<?php

namespace Sterisma\Flashlite\Console\Generators;

use Sterisma\Flashlite\Console\Generators\ApiRouteGenerator;

final class ApiGenerator
{
    public function __construct(
        private readonly ControllerGenerator $controllerGenerator,
        private readonly RepositoryGenerator $repositoryGenerator,
        private readonly DtoGenerator $dtoGenerator,
        private readonly ApiRouteGenerator $routeGenerator
    ) {
    }

    public function generate(
        string $resource
    ): array {

        $dto = $this->dtoGenerator->generate(
            "{$resource}Dto"
        );

        $repository = $this->repositoryGenerator->generate(
            "{$resource}Repository"
        );

        $controller = $this->controllerGenerator->generate(
            "{$resource}Controller"
        );

        $route = $this->routeGenerator->generate(
            $resource
        );

        return [
            'dto' => $dto,
            'repository' => $repository,
            'controller' => $controller,
            'route' => $route,
        ];
    }
}