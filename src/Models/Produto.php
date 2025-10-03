<?php

class Produto
{
    private int $id;
    private string $name;
    private float $price;

    public function __construct(int $id, string $name, string $price)
    {
        $this->setID($id);
        $this->setName($name);
        $this->setPrice($price);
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
        
        if ($name == "")
        {
            throw new InvalidArgumentException("O nome do produto não pode estar vazio.");
        }
        elseif (strlen($name) < 2)
        {
            throw new InvalidArgumentException("O nome do produto deve ter pelo menos 2 caracteres.");
        } 
        elseif (strlen($name) > 150) 
        {
            throw new InvalidArgumentException("O nome do produto não pode ultrapassar 150 caracteres.");
        }

        $this->name = $name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price)
    {
        if ($price <= 0)
        {
            throw new InvalidArgumentException("Preço: deve ser maior que 0.");
        }
        elseif ($price > 999999.99)
        {
            throw new InvalidArgumentException("Preço: excedeu o espaço");
        }

        $this->price = round($price, 2);
    }
}