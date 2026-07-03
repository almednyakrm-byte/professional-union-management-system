<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use App\Auth\Repository\UserRepository;
use App\Auth\Repository\UserRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;

class TestAuth extends TestCase
{
    private $userRepository;
    private $auth;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->auth = new Auth($this->userRepository);
    }

    public function testLoginSuccess()
    {
        // Mock user data
        $userData = [
            'id' => 1,
            'username' => 'johnDoe',
            'password' => 'password123',
        ];

        // Mock UserRepository to return the user data
        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with('johnDoe')
            ->willReturn(new User($userData));

        // Mock UserRepository to return true for password verification
        $this->userRepository->expects($this->once())
            ->method('verifyPassword')
            ->with('password123')
            ->willReturn(true);

        // Call login method
        $this->auth->login('johnDoe', 'password123');

        // Assert that the user is logged in
        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testLoginFailure()
    {
        // Mock UserRepository to return null for user data
        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with('johnDoe')
            ->willReturn(null);

        // Call login method
        $this->auth->login('johnDoe', 'password123');

        // Assert that the user is not logged in
        $this->assertFalse($this->auth->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        // Mock user data
        $userData = [
            'id' => 1,
            'username' => 'johnDoe',
            'password' => 'password123',
        ];

        // Mock UserRepository to save the user data
        $this->userRepository->expects($this->once())
            ->method('save')
            ->with(new User($userData))
            ->willReturn(new User($userData));

        // Call register method
        $this->auth->register('johnDoe', 'password123');

        // Assert that the user is logged in
        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        // Mock UserRepository to throw an exception
        $this->userRepository->expects($this->once())
            ->method('save')
            ->with(new User(['username' => 'johnDoe', 'password' => 'password123']))
            ->willThrowException(new \Exception('Error saving user'));

        // Call register method
        $this->auth->register('johnDoe', 'password123');

        // Assert that the user is not logged in
        $this->assertFalse($this->auth->isLoggedIn());
    }
}


This test file covers the following scenarios:

1.  **Login Success**: Tests that the user is logged in successfully when the username and password are correct.
2.  **Login Failure**: Tests that the user is not logged in when the username or password is incorrect.
3.  **Register Success**: Tests that the user is logged in successfully after registering with a valid username and password.
4.  **Register Failure**: Tests that the user is not logged in when there is an error saving the user to the database.