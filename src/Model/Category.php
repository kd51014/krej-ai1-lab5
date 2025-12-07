<?php

namespace App\Model;

use App\Service\Config;

class Category
{
    private ?int $id = null;
    private ?string $name = null;
    private ?string $description = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): Category
    {
        $this->id = $id;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): Category
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): Category
    {
        $this->description = $description;
        return $this;
    }

    public static function fromArray(array $array): Category
    {
        $category = new self();
        $category->fill($array);
        return $category;
    }

    public function fill(array $array): Category
    {
        if (isset($array['id']) && !$this->getId()) $this->setId($array['id']);
        if (isset($array['name'])) $this->setName($array['name']);
        if (isset($array['description'])) $this->setDescription($array['description']);
        return $this;
    }

    public static function findAll(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $stmt = $pdo->prepare('SELECT * FROM category');
        $stmt->execute();

        $result = [];
        foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) as $row) {
            $result[] = self::fromArray($row);
        }
        return $result;
    }

    public static function find($id): ?Category
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $stmt = $pdo->prepare('SELECT * FROM category WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ? self::fromArray($row) : null;
    }

    public function save(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        if (!$this->getId()) {
            $stmt = $pdo->prepare("INSERT INTO category (name, description) VALUES (:name, :description)");
            $stmt->execute([
                ':name' => $this->getName(),
                ':description' => $this->getDescription(),
            ]);
            $this->setId($pdo->lastInsertId());
        } else {
            $stmt = $pdo->prepare("UPDATE category SET name = :name, description = :description WHERE id = :id");
            $stmt->execute([
                ':name' => $this->getName(),
                ':description' => $this->getDescription(),
                ':id' => $this->getId(),
            ]);
        }
    }

    public function delete(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $stmt = $pdo->prepare("DELETE FROM category WHERE id = :id");
        $stmt->execute([':id' => $this->getId()]);

        $this->setId(null)->setName(null)->setDescription(null);
    }
}
