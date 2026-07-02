<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use App\Repositories\TokenRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|TokenRepository
     */
    protected $tokenRepository;

    /**
     * @var LegacyMockInterface|UserRepository
     */
    protected $userRepository;

    protected function setUp(): void
    {
        $this->tokenRepository = Mockery::mock(TokenRepository::class);
        $this->userRepository = Mockery::mock(UserRepository::class);
    }

    public function testLoginSuccess()
    {
        $authService = new AuthService($this->userRepository, $this->tokenRepository);

        $user = [
            'username' => 'test_user',
            'password' => 'test_password',
        ];

        $this->userRepository->shouldReceive('getUserByUsername')->with($user['username'])->andReturn($user);
        $this->tokenRepository->shouldReceive('generateToken')->andReturn('test_token');

        $result = $authService->login($user);

        $this->assertTrue($result);
        $this->assertEquals('test_token', $authService->getToken());
    }

    public function testLoginFailure()
    {
        $authService = new AuthService($this->userRepository, $this->tokenRepository);

        $user = [
            'username' => 'test_user',
            'password' => 'test_password',
        ];

        $this->userRepository->shouldReceive('getUserByUsername')->with($user['username'])->andReturn(null);

        $result = $authService->login($user);

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $authService = new AuthService($this->userRepository, $this->tokenRepository);

        $user = [
            'username' => 'test_user',
            'password' => 'test_password',
        ];

        $this->userRepository->shouldReceive('getUserByUsername')->with($user['username'])->andReturn(null);
        $this->userRepository->shouldReceive('saveUser')->with($user)->andReturn(true);
        $this->tokenRepository->shouldReceive('generateToken')->andReturn('test_token');

        $result = $authService->register($user);

        $this->assertTrue($result);
        $this->assertEquals('test_token', $authService->getToken());
    }

    public function testRegisterFailure()
    {
        $authService = new AuthService($this->userRepository, $this->tokenRepository);

        $user = [
            'username' => 'test_user',
            'password' => 'test_password',
        ];

        $this->userRepository->shouldReceive('getUserByUsername')->with($user['username'])->andReturn($user);

        $result = $authService->register($user);

        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests successful login with a valid username and password.
- `testLoginFailure`: Tests failed login with an invalid username or password.
- `testRegisterSuccess`: Tests successful registration with a new username and password.
- `testRegisterFailure`: Tests failed registration with a username that already exists.

The `setUp` method is used to create mock objects for the `TokenRepository` and `UserRepository` classes. The `shouldReceive` method is used to define the expected behavior of these mock objects. The `login` and `register` methods of the `AuthService` class are then tested with various scenarios.