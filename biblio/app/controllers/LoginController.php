<?php

class LoginController
{
    public function verifyLogin()
    {
        try {
            $pdo = Flight::db();
            $repo = new UserRepository($pdo);

            $req = Flight::request();

            $repo->login($req->data->email , $req->data->password);
        } catch (Throwable $e) {
            throw $e;
        }
    }
}
