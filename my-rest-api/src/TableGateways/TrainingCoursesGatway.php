<?php
namespace Src\TableGateways;
require_once __DIR__ . '/../../bootstrap.php';
use PDO;
class TrainingCoursesGatway
{
    private $db = null;
    public function __construct($db)
    {
        $this->db = $db;
    }
    public function findAll()
    {
        $statement = "
            SELECT
                id, picture, title, `date`, description, price, created_at
            FROM
                products;
        ";

        $statement = $this->db->query($statement);

        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
    public function find($id)
    {
        $statement = "
            SELECT
                id, picture, title, `date`, description, price, created_at
            FROM
                products
            WHERE
                id = :id;
        ";

        $statement = $this->db->prepare($statement);
        $statement->bindParam(':id', $id);
        $statement->execute();

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result;
    }
    public function insert(array $input)
    {
        $statement = "INSERT INTO products
            (picture, title, `date`, description, price)
            VALUES (:picture, :title, :date, :description, :price)";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'picture' => $input['picture'],
                'title' => $input['title'],
                'date' => $input['date'],
                'description' => $input['description'] ?? null,
                'price' => $input['price'],
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function update($id, array $input)
    {
        $statement = "UPDATE products
            SET picture = :picture, title = :title, `date` = :date,
                description = :description, price = :price
            WHERE id = :id";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'id' => (int) $id,
                'picture' => $input['picture'],
                'title' => $input['title'],
                'date' => $input['date'],
                'description' => $input['description'] ?? null,
                'price' => $input['price'],
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function delete($id)
    {
        $statement = "
            DELETE FROM products
            WHERE id = :id;
        ";

        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array('id' => $id));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
}
