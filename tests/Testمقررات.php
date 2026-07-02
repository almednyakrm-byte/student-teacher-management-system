<?php

namespace App\Tests\Controller;

use App\Controller\mqratsController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestmqratsController extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new mqratsController($this->pdoMock);
    }

    public function testGetAllMqrats()
    {
        $stmtMock = $this->createMock(PDOStatement::class);
        $stmtMock->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'mqrat1'],
                ['id' => 2, 'name' => 'mqrat2'],
            ]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($stmtMock);

        $response = $this->controller->getAllMqrats();
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'name' => 'mqrat1'],
            ['id' => 2, 'name' => 'mqrat2'],
        ], json_decode($response->getContent(), true));
    }

    public function testCreateMqrat()
    {
        $stmtMock = $this->createMock(PDOStatement::class);
        $stmtMock->expects($this->once())
            ->method('execute')
            ->with(['name' => 'mqrat3']);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($stmtMock);

        $response = $this->controller->createMqrat(['name' => 'mqrat3']);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testGetMqratById()
    {
        $stmtMock = $this->createMock(PDOStatement::class);
        $stmtMock->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'mqrat1']);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($stmtMock);

        $response = $this->controller->getMqratById(1);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'mqrat1'], json_decode($response->getContent(), true));
    }

    public function testUpdateMqrat()
    {
        $stmtMock = $this->createMock(PDOStatement::class);
        $stmtMock->expects($this->once())
            ->method('execute')
            ->with(['name' => 'mqrat1']);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($stmtMock);

        $response = $this->controller->updateMqrat(1, ['name' => 'mqrat1']);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteMqrat()
    {
        $stmtMock = $this->createMock(PDOStatement::class);
        $stmtMock->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($stmtMock);

        $response = $this->controller->deleteMqrat(1);
        $this->assertEquals(200, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1. `testGetAllMqrats`: Tests the `getAllMqrats` method by mocking the PDO statement to return a list of mqrats.
2. `testCreateMqrat`: Tests the `createMqrat` method by mocking the PDO statement to execute a query with the provided mqrat data.
3. `testGetMqratById`: Tests the `getMqratById` method by mocking the PDO statement to return a single mqrat.
4. `testUpdateMqrat`: Tests the `updateMqrat` method by mocking the PDO statement to execute a query with the updated mqrat data.
5. `testDeleteMqrat`: Tests the `deleteMqrat` method by mocking the PDO statement to execute a query with the mqrat ID.

Each test method uses the `createMock` method to create a mock object for the PDO statement, and then sets up the expected behavior for the mock object using the `expects` method. The test then calls the corresponding method on the controller and asserts that the response status code and content match the expected values.