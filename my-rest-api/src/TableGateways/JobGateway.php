<?php
namespace Src\TableGateways;
require_once __DIR__ . '/../../bootstrap.php';
use PDO;
class JobGateway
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
                id, title, experience, pic
            FROM
                job;
        ";

        $statement = $this->db->query($statement);

        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
    public function find($id)
    {
        $statement = "
            SELECT
                id, title, experience, pic
            FROM
                job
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
        $statement = "INSERT INTO job
            (title, experience, pic)
            VALUES (:title, :experience, :pic)";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'title' => $input['title'],
                'experience' => $input['experience'],
                'pic' => $input['pic'],
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function update($id, array $input)
    {
        $statement = "UPDATE job
            SET title = :title, experience = :experience, pic = :pic
            WHERE id = :id";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'id' => (int) $id,
                'title' => $input['title'],
                'experience' => $input['experience'],
                'pic' => $input['pic'],
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function delete($id)
    {
        $statement = "
            DELETE FROM job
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
