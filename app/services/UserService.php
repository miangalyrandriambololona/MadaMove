<?php

class UserService
{
    public function __construct(private ?UserRepository $repo = null)
    {
        $this->repo = $repo ?? new UserRepository();
    }

    public function sayHello(): string
    {
        return $this->repo->getGreeting();
    }
}