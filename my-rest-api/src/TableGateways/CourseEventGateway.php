<?php
namespace Src\TableGateways;

use PDO;

class CourseEventGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query("
            SELECT id, user_id, event_name, event_id
            FROM eventcourse
        ");

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $statement = $this->db->prepare("
            SELECT id, user_id, event_name, event_id
            FROM eventcourse
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(array $input)
    {
        $statement = $this->db->prepare("
            INSERT INTO eventcourse (user_id, event_name, event_id)
            VALUES (:user_id, :event_name, :event_id)
        ");
        $statement->execute([
            'user_id' => $input['user_id'],
            'event_name' => $input['event_name'],
            'event_id' => $input['event_id'],
        ]);

        return $statement->rowCount();
    }

    public function update($id, array $input)
    {
        $statement = $this->db->prepare("
            UPDATE eventcourse
            SET user_id = :user_id, event_name = :event_name, event_id = :event_id
            WHERE id = :id
        ");
        $statement->execute([
            'id' => (int) $id,
            'user_id' => $input['user_id'],
            'event_name' => $input['event_name'],
            'event_id' => $input['event_id'],
        ]);

        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare("
            DELETE FROM eventcourse
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->rowCount();
    }
}