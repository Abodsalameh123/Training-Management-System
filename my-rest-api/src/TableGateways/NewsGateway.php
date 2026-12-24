<?php
namespace Src\TableGateways;
require_once __DIR__ . '/../../bootstrap.php';
use PDO;
class NewsGateway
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
                id, title, description, picture
            FROM
                latest_news;
        ";

        $statement = $this->db->query($statement);

        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
    public function find($id)
    {
        $statement = "
            SELECT
                id, title, description, picture
            FROM
                latest_news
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
        $statement = "INSERT INTO latest_news
            (title, description, picture)
            VALUES (:title, :description, :picture)";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'title' => $input['title'],
                'description' => $input['description'],
                'picture' => $input['picture'],
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function update($id, array $input)
    {
        $statement = "UPDATE latest_news
            SET title = :title, description = :description, picture = :picture
            WHERE id = :id";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'id' => (int) $id,
                'title' => $input['title'],
                'description' => $input['description'],
                'picture' => $input['picture'],
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function delete($id)
    {
        $statement = "
            DELETE FROM latest_news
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
