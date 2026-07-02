<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Connection;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(Connection::class);
        $this->repository = $this->createMock(طلابRepository::class);
        $this->controller = new طلابController($this->repository);
    }

    public function testGetAll()
    {
        $expectedData = [
            ['id' => 1, 'name' => 'Student 1'],
            ['id' => 2, 'name' => 'Student 2'],
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedData);

        $response = $this->controller->getAll();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testGetById()
    {
        $expectedData = ['id' => 1, 'name' => 'Student 1'];

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedData);

        $response = $this->controller->getById(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedData), $response->getContent());
    }

    public function testGetByIdNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getById(1);
    }

    public function testCreate()
    {
        $data = ['name' => 'Student 3'];

        $this->pdo->expects($this->once())
            ->method('insert')
            ->with('طلاب', $data)
            ->willReturn(1);

        $response = $this->controller->create($data);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $data = ['name' => 'Updated Student 1'];

        $this->pdo->expects($this->once())
            ->method('update')
            ->with('طلاب', $data, ['id' => 1])
            ->willReturn(1);

        $response = $this->controller->update(1, $data);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $data = ['name' => 'Updated Student 1'];

        $this->pdo->expects($this->once())
            ->method('update')
            ->with('طلاب', $data, ['id' => 1])
            ->willReturn(0);

        $this->controller->update(1, $data);
    }

    public function testDelete()
    {
        $this->pdo->expects($this->once())
            ->method('delete')
            ->with('طلاب', ['id' => 1])
            ->willReturn(1);

        $response = $this->controller->delete(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->pdo->expects($this->once())
            ->method('delete')
            ->with('طلاب', ['id' => 1])
            ->willReturn(0);

        $this->controller->delete(1);
    }
}


Note: This test file assumes that the `طلابController` class has methods for CRUD operations, and that the `طلابRepository` class has methods for interacting with the database. The `طلاب` entity is also assumed to exist. The test file uses PHPUnit's mocking functionality to simulate the behavior of the database and repository.