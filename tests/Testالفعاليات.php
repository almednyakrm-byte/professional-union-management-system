<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ActivitiesController;
use App\Repository\ActivitiesRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testالفعاليات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(ActivitiesRepository::class);
        $this->controller = new ActivitiesController($this->repository);
    }

    public function testGetAllActivities()
    {
        $expectedResponse = ['activities' => []];
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM activities')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedResponse);
        $response = $this->controller->getAllActivities();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateActivity()
    {
        $expectedResponse = ['message' => 'Activity created successfully'];
        $data = ['name' => 'Activity 1', 'description' => 'This is activity 1'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO activities (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedResponse);
        $response = $this->controller->createActivity($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateActivity()
    {
        $expectedResponse = ['message' => 'Activity updated successfully'];
        $data = ['id' => 1, 'name' => 'Activity 1', 'description' => 'This is activity 1'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE activities SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('update')
            ->with($data)
            ->willReturn($expectedResponse);
        $response = $this->controller->updateActivity($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteActivity()
    {
        $expectedResponse = ['message' => 'Activity deleted successfully'];
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM activities WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn($expectedResponse);
        $response = $this->controller->deleteActivity($id);
        $this->assertEquals($expectedResponse, $response);
    }
}


Note: This code assumes that the `ActivitiesController` class has methods `getAllActivities`, `createActivity`, `updateActivity`, and `deleteActivity` which interact with the `ActivitiesRepository` class. The `ActivitiesRepository` class has methods `getAll`, `create`, `update`, and `delete` which interact with the database using PDO. The `PDO` class is mocked in this test to isolate the database interactions.