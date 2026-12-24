<?php
namespace Src\TableGateways;

use PDO;

class MessagesGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query("
            SELECT id, `message`, receiver_type, user_id
            FROM messages
        ");

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $statement = $this->db->prepare("
            SELECT id, `message`, receiver_type, user_id
            FROM messages
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function insert(array $input)
    {
        $statement = $this->db->prepare("
            INSERT INTO messages (`message`, receiver_type, user_id)
            VALUES (:message, :receiver_type, :user_id)
        ");
        $this->bindMessageValues($statement, $input);
        $statement->execute();

        return $statement->rowCount();
    }

    public function update($id, array $input)
    {
        $statement = $this->db->prepare("
            UPDATE messages
            SET `message` = :message, receiver_type = :receiver_type, user_id = :user_id
            WHERE id = :id
        ");
        $statement->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $this->bindMessageValues($statement, $input);
        $statement->execute();

        return $statement->rowCount();
    }

    public function delete($id)
    {
        $statement = $this->db->prepare("
            DELETE FROM messages
            WHERE id = :id
        ");
        $statement->execute(['id' => (int) $id]);

        return $statement->rowCount();
    }

    private function bindMessageValues($statement, array $input)
    {
        $userId = $input['user_id'] ?? null;

        $statement->bindValue(':message', $input['message'], PDO::PARAM_STR);
        $statement->bindValue(':receiver_type', $input['receiver_type'], PDO::PARAM_STR);
        $statement->bindValue(
            ':user_id',
            $userId,
            $userId === null ? PDO::PARAM_NULL : PDO::PARAM_INT
        );
    }
}
