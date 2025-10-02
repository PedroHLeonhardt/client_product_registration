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

    public function setID(int $id)
    {
        if ($id <= 0)
        {
            throw new InvalidArgumentException("Este campo não pode conter numeros negativos nem estar vazio.");
        }
        $this->id = $id; 
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name)
    {   
        $name = trim($name);

        if ($name === "")
        {
            throw new InvalidArgumentException("Este campo está vazio");
        }

        $this->name = $name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email)
    {
        $this->email = $email;
    }
}