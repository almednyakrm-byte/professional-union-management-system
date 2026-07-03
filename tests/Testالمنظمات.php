<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\OrganizationsController;
use App\Repository\OrganizationsRepository;
use App\Service\OrganizationsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testالمنظمات extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(OrganizationsRepository::class);
        $this->service = $this->createMock(OrganizationsService::class);
        $this->controller = new OrganizationsController($this->repository, $this->service);
    }

    public function testGetAllOrganizations()
    {
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Organization 1'],
                ['id' => 2, 'name' => 'Organization 2'],
            ]);

        $response = $this->controller->getAllOrganizations();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'Organization 1'],
            ['id' => 2, 'name' => 'Organization 2'],
        ], json_decode($response->getContent(), true));
    }

    public function testGetOrganizationById()
    {
        $this->repository->expects($this->once())
            ->method('getById')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Organization 1']);

        $response = $this->controller->getOrganizationById(1);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Organization 1'], json_decode($response->getContent(), true));
    }

    public function testCreateOrganization()
    {
        $this->service->expects($this->once())
            ->method('create')
            ->with(['name' => 'New Organization'])
            ->willReturn(['id' => 3, 'name' => 'New Organization']);

        $response = $this->controller->createOrganization(['name' => 'New Organization']);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(['id' => 3, 'name' => 'New Organization'], json_decode($response->getContent(), true));
    }

    public function testUpdateOrganization()
    {
        $this->service->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Updated Organization'])
            ->willReturn(['id' => 1, 'name' => 'Updated Organization']);

        $response = $this->controller->updateOrganization(1, ['name' => 'Updated Organization']);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'Updated Organization'], json_decode($response->getContent(), true));
    }

    public function testDeleteOrganization()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->controller->deleteOrganization(1);

        $this->assertEquals(204, $response->getStatusCode());
    }
}


Note: This code assumes that the `OrganizationsController`, `OrganizationsRepository`, and `OrganizationsService` classes exist and are properly configured. The `createMock` method is used to create mock objects for the PDO, repository, and service classes. The `expects` method is used to specify the expected behavior of the mock objects. The `willReturn` method is used to specify the return value of the mock objects. The `getStatusCode` and `getContent` methods are used to retrieve the status code and response content of the HTTP response.