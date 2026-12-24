<?php
namespace Src\TableGateways;
require_once __DIR__ . '/../../bootstrap.php';
use PDO;
class CourseGateway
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
                id, user_id, course_name, course_id, payment_method AS payment_state,
                registration_status, action_by
            FROM
                course;
        ";

        $statement = $this->db->query($statement);

        $result = $statement->fetchAll(PDO::FETCH_ASSOC);

        return $result;
    }
    public function find($id)
    {
        $statement = "
            SELECT
                id, user_id, course_name, course_id, payment_method AS payment_state,
                registration_status, action_by
            FROM
                course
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
        $statement = "INSERT INTO course
            (user_id, course_name, course_id, payment_method, registration_status, action_by)
            VALUES (:user_id, :course_name, :course_id, :payment_state, :registration_status, :action_by)";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'user_id' => $input['user_id'],
                'course_name' => $input['course_name'],
                'course_id' => $input['course_id'],
                'payment_state' => $input['payment_state'],
                'registration_status' => $input['registration_status'],
                'action_by' => 'Admin',
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function update($id, array $input)
    {
        $statement = "UPDATE course
            SET user_id = :user_id,
                course_name = :course_name,
                course_id = :course_id,
                payment_method = :payment_state,
                registration_status = :registration_status,
                action_by = :action_by
            WHERE id = :id";
        try {
            $statement = $this->db->prepare($statement);
            $statement->execute(array(
                'id' => (int) $id,
                'user_id' => $input['user_id'],
                'course_name' => $input['course_name'],
                'course_id' => $input['course_id'],
                'payment_state' => $input['payment_state'],
                'registration_status' => $input['registration_status'],
                'action_by' => $input['action_by'],
            ));
            return $statement->rowCount();
        } catch (\PDOException $e) {
            exit($e->getMessage());
        }
    }
    public function delete($id)
    {
        $statement = "
            DELETE FROM course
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
