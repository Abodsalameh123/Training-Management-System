<?php
namespace Src\TableGateways;
require_once __DIR__ . '/../../bootstrap.php';
use PDO;
class EventGateway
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
                id, Title, PushNotification
            FROM
                events;
        ";

        $statement = $this->db->query($statement);

        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
    public function find($id)
    {
        $statement = "
            SELECT
                id, Title, PushNotification
            FROM
                events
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
        $statement = "INSERT INTO events
            (Title, PushNotification)
            VALUES (:Title, :PushNotification)";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'Title' => $input['Title'],
                'PushNotification' => $input['PushNotification'] ?? 0,
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function update($id, array $input)
    {
        $statement = "UPDATE events
            SET Title = :Title, PushNotification = :PushNotification
            WHERE id = :id";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'id' => (int) $id,
                'Title' => $input['Title'],
                'PushNotification' => $input['PushNotification'] ?? 0,
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function delete($id)
    {
        $statement = "
            DELETE FROM events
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
