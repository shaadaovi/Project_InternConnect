
<?php

require_once __DIR__ . '/../Models/AuthModel.php';

class AuthController
{
    private $authModel;

    public function __construct($db)
    {
        $this->authModel = new AuthModel($db);
    }

    public function login($identifier, $password, $accountType)
    {
        return $this->authModel->authenticate(
            $identifier,
            $password,
            $accountType
        );
    }
}
