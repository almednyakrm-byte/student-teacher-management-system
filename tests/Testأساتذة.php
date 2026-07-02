<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\أساتذةController;
use App\Repository\أساتذةRepository;
use App\Entity\أساتذة;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Tests\KernelTestCase;
use PHPUnit\Framework\MockObject\MockObject;

class Testأساتذة extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $kernel = new Kernel('test', true);
        $kernel->boot();
        $this->entityManager = $kernel->getContainer()->get('doctrine')->getManager();
        $this->repository = $this->entityManager->getRepository(أساتذة::class);
        $this->controller = new أساتذةController($this->repository);
    }

    public function testGetAll()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->controller->getAll($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->controller->getOne($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPost()
    {
        $request = new Request();
        $request->setMethod('POST');
        $request->request->set('name', 'John Doe');
        $request->request->set('email', 'john@example.com');
        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPut()
    {
        $request = new Request();
        $request->setMethod('PUT');
        $request->request->set('id', 1);
        $request->request->set('name', 'Jane Doe');
        $request->request->set('email', 'jane@example.com');
        $response = $this->controller->update($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $request = new Request();
        $request->setMethod('DELETE');
        $response = $this->controller->delete($request, 1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}



// Mocking PDO statements
class MockPDO
{
    public function query($sql)
    {
        // Mock query result
        return new MockPDOStatement();
    }
}

class MockPDOStatement
{
    public function fetch()
    {
        // Mock fetch result
        return array();
    }
}