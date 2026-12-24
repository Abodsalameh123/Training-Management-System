<?php
namespace Src\TableGateways;
require_once __DIR__ . '/../../bootstrap.php';
use PDO;
class PersonGateway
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
                *
            FROM
                users;
        ";

        $statement = $this->db->query($statement);

        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
    public function find($id)
    {
        $statement = "
            SELECT
                *
            FROM
                users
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
        $statement = "INSERT INTO users
            (name, user_name, salary, email, `date`, phone)
            VALUES (:name, :user_name, :salary, :email, :date, :phone)";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'name' => $input['name'],
                'user_name' => $input['user_name'],
                'salary' => $input['salary'] ?? 0.00,
                'email' => $input['email'],
                'date' => $input['date'] ?? null,
                'phone' => $input['phone'] ?? null,
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function update($id, array $input)
    {
        $statement = "UPDATE users
            SET name = :name, user_name = :user_name, salary = :salary,
                email = :email, `date` = :date, phone = :phone
            WHERE id = :id";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'id' => (int) $id,
                'name' => $input['name'],
                'user_name' => $input['user_name'],
                'salary' => $input['salary'] ?? 0.00,
                'email' => $input['email'],
                'date' => $input['date'] ?? null,
                'phone' => $input['phone'] ?? null,
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function delete($id)
    {
        $statement = "
            DELETE FROM users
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
