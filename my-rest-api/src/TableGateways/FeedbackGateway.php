<?php
namespace Src\TableGateways;

use PDO;

class FeedbackGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query("
            SELECT id, user_id, feedback
            FROM feedback
        ");

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $statement = $this->db->prepare("
            SELECT id, user_id, feedback
            FROM feedback
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(array $input)
    {
        $statement = $this->db->prepare("
            INSERT INTO feedback (user_id, feedback)
            VALUES (:user_id, :feedback)
        ");
        $statement->execute([
            'user_id' => (int) $input['user_id'],
            'feedback' => $input['feedback'],
        ]);

        return $statement->rowCount();
    }

    public function update($id, array $input)
    {
        $statement = $this->db->prepare("
            UPDATE feedback
            SET user_id = :user_id, feedback = :feedback
            WHERE id = :id
        ");
        $statement->execute([
            'id' => (int) $id,
            'user_id' => (int) $input['user_id'],
            'feedback' => $input['feedback'],
        ]);

        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare("
            DELETE FROM feedback
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->rowCount();
    }
}
