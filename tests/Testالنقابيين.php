<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\DomCrawler\Crawler;
use Symfony\Component\Panther\DomCrawler\Form;
use App\Repository\NiqabiyRepository;
use App\Entity\Niqabiy;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

class Testالنقابيين extends PantherTestCase
{
    private $niqabiyRepository;

    protected function setUp(): void
    {
        $this->niqabiyRepository = $this->createMock(NiqabiyRepository::class);
    }

    public function testGetAllNiqabiy(): void
    {
        $this->niqabiyRepository
            ->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new Niqabiy('1', 'Name 1'),
                new Niqabiy('2', 'Name 2'),
            ]);

        $client = static::createClient();
        $crawler = $client->request('GET', '/api/النقابيين');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('table', 'Name 1');
        $this->assertSelectorTextContains('table', 'Name 2');
    }

    public function testGetNiqabiyById(): void
    {
        $this->niqabiyRepository
            ->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn(new Niqabiy('1', 'Name 1'));

        $client = static::createClient();
        $crawler = $client->request('GET', '/api/النقابيين/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('h1', 'Name 1');
    }

    public function testGetNiqabiyByIdNotFound(): void
    {
        $this->niqabiyRepository
            ->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn(null);

        $client = static::createClient();
        $crawler = $client->request('GET', '/api/النقابيين/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    public function testCreateNiqabiy(): void
    {
        $this->niqabiyRepository
            ->expects($this->once())
            ->method('save')
            ->with(new Niqabiy('1', 'Name 1'));

        $client = static::createClient();
        $crawler = $client->request('POST', '/api/النقابيين', [
            'name' => 'Name 1',
        ]);

        $this->assertResponseStatusCodeSame(Response::HTTP_CREATED);
        $this->assertSelectorTextContains('h1', 'Name 1');
    }

    public function testUpdateNiqabiy(): void
    {
        $this->niqabiyRepository
            ->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn(new Niqabiy('1', 'Name 1'));

        $this->niqabiyRepository
            ->expects($this->once())
            ->method('save')
            ->with(new Niqabiy('1', 'Name 2'));

        $client = static::createClient();
        $crawler = $client->request('PUT', '/api/النقابيين/1', [
            'name' => 'Name 2',
        ]);

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('h1', 'Name 2');
    }

    public function testDeleteNiqabiy(): void
    {
        $this->niqabiyRepository
            ->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn(new Niqabiy('1', 'Name 1'));

        $this->niqabiyRepository
            ->expects($this->once())
            ->method('remove')
            ->with(new Niqabiy('1', 'Name 1'));

        $client = static::createClient();
        $crawler = $client->request('DELETE', '/api/النقابيين/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }
}


This test file covers the following scenarios:

- `testGetAllNiqabiy`: Tests the GET request to retrieve all `النقابيين` entities.
- `testGetNiqabiyById`: Tests the GET request to retrieve a single `النقابيين` entity by ID.
- `testGetNiqabiyByIdNotFound`: Tests the GET request to retrieve a single `النقابيين` entity by ID when the entity does not exist.
- `testCreateNiqabiy`: Tests the POST request to create a new `النقابيين` entity.
- `testUpdateNiqabiy`: Tests the PUT request to update an existing `النقابيين` entity.
- `testDeleteNiqabiy`: Tests the DELETE request to delete an existing `النقابيين` entity.

Each test method uses the `createMock` method to create a mock object for the `NiqabiyRepository` class, which is used to simulate the behavior of the repository. The `expects` method is used to specify the expected method calls on the mock object, and the `willReturn` method is used to specify the return value for each method call.