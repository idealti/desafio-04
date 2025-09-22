<?php
require_once __DIR__ . '/../models/User.php';
class AuthService{
    private UserRepository $repository;
    public function __construct(UserRepository $repository){
        $this->repository = $repository;
    }

    public function register(string $name, string $email, string $password): bool{
        if($this->repository->findByEmail($email)){
            throw new Exception("O e-mail informado já está registrado.");
        }
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $user = new User(null, $name, $email, $hashedPassword);
        return $this->repository->save($user);
    }
}