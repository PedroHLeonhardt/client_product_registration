<?php

class Cliente
{
    private int $id;
    private string $name;
    private string $email;

    public function __construct(int $id, string $name, string $email)
    {
        $this->setID($id);
        $this->setName($name);
        $this->setEmail($email);
    }

    public function getID(): int
    {
        return $this->id;
    }

    public function setID(int $id): void
    {
        if ($id <= 0)
        {
            throw new InvalidArgumentException("O ID deve ser um número inteiro positivo maior que zero.");
        }

        $this->id = $id; 
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {   
        $name = trim($name);

        if ($name === "")
        {
            throw new InvalidArgumentException("O nome não pode estar vazio.");
        }
        elseif (strlen($name) < 3)
        {
            throw new InvalidArgumentException("O nome deve ter pelo menos 3 caracteres.");
        }
        elseif (strlen($name) > 100)
        {
            throw new InvalidArgumentException("O nome não pode ultrapassar 100 caracteres.");
        }

        $this->name = $name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {   
        if (empty($email))
        {
            throw new InvalidArgumentException("O e-mail não pode estar vazio.");
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            throw new InvalidArgumentException("O e-mail informado não é válido.");
        }
        elseif (strlen($email) > 150)
        {
            throw new InvalidArgumentException("O e-mail não pode ultrapassar 150 caracteres.");
        }

        $this->email = $email;
    }
}