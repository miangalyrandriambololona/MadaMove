<?php

class AuthController
{
    public static function hello(): void
    {
        $service = new UserService();
        echo $service->sayHello();
    }
}