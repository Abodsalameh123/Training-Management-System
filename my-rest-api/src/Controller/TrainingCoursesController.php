<?php
namespace Src\Controller;
use Src\TableGateways\TrainingCoursesGatway;

class TrainingCoursesController
{
    private $db;
    private $requestMethod;
    private $courseId;
    private $trainingCoursesGateway;
    public function __construct($db, $requestMethod, $courseId)
    {
        $this->db = $db;
        $this->trainingCoursesGateway = new TrainingCoursesGatway($this->db);
        $this->requestMethod = $requestMethod;
        $this->courseId = $courseId;
    }
    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                if ($this->courseId) {
                    $response = $this->getTrainingCourses($this->courseId);
                } else {
                    $response = $this->getAllTrainingCourses();
                }
                break;
            case 'POST':
                $response = $this->createTrainingCoursesFromRequest();
                break;
            case 'PUT':
                $response = $this->updateTrainingCoursesFromRequest($this->courseId);
                break;
            case 'DELETE':
                $response = $this->deleteTrainingCourses($this->courseId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }
        header($response['status_code_header']);
        echo $response['body'];
    }
    private function getAllTrainingCourses()
    {
        $result = $this->trainingCoursesGateway->findAll();
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function getTrainingCourses($id)
    {
        $result = $this->trainingCoursesGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function createTrainingCoursesFromRequest()
    {
        $title = $_POST['title'] ?? '';
        $date = $_POST['date'] ?? '';
        $description = $_POST['description'] ?? null;
        $price = $_POST['price'] ?? '';
        $picture = $_FILES['picture'] ?? null;

        $input = [
            'title' => $title,
            'date' => $date,
            'description' => $description,
            'price' => $price,
            'picture' => $picture
        ];
        if (!$this->validateTrainingCourses($input)) {
            return $this->unprocessableEntityResponse();
        }
        $pathstoredb = $this->processimg($input['picture']);
        if (!$pathstoredb) {
            return $this->unprocessableEntityResponseImg();
        }
        $input['picture'] = $pathstoredb;

        $this->trainingCoursesGateway->insert($input);
        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode([
            'message' => 'Training course created successfully'
        ]);
        return $response;
    }
    private function updateTrainingCoursesFromRequest($id)
    {
        $result = $this->trainingCoursesGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $title = $_POST['title'] ?? '';
        $date = $_POST['date'] ?? '';
        $description = $_POST['description'] ?? null;
        $price = $_POST['price'] ?? '';
        $picture = $_FILES['picture'] ?? null;

        $input = [
            'title' => $title,
            'date' => $date,
            'description' => $description,
            'price' => $price,
            'picture' => $picture
        ];
        if (!$this->validateTrainingCourses($input)) {
            return $this->unprocessableEntityResponse();
        }
        $pathstoredb = $this->processimg($input['picture']);
        if (!$pathstoredb) {
            return $this->unprocessableEntityResponse();
        }
        $input['picture'] = $pathstoredb;

        $this->trainingCoursesGateway->update($id, $input);
        $this->deleteOldImg($result['picture']);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Training course updated successfully'
        ]);

        return $response;
    }
    private function deleteTrainingCourses($id)
    {
        $result = $this->trainingCoursesGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $this->trainingCoursesGateway->delete($id);
        $this->deleteOldImg($result['picture']);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'Training course deleted successfully'
        ]);
        return $response;
    }
    private function validateTrainingCourses($input)
    {
        if (!isset($input['title'])) {
            return false;
        }

        if (!isset($input['date'])) {
            return false;
        }

        if (!isset($input['price'])) {
            return false;
        }



        return true;
    }

    private function unprocessableEntityResponse()
    {
        $response['status_code_header'] = 'HTTP/1.1 422 Unprocessable Entity';
        $response['body'] = json_encode([
            'error' => 'Invalid input'
        ]);
        return $response;
    }
    private function notFoundResponse()
    {
        $response['status_code_header'] = 'HTTP/1.1 404 Not Found';
        $response['body'] = json_encode([
            'error' => 'Not Found ROW',

        ]);
        return $response;
    }
    private function processimg($inputImg)
    { {
            // Check upload errors
            if (!isset($inputImg) || $inputImg['error'] !== UPLOAD_ERR_OK) {
                return false;
            }

            // Check image size (5MB)
            if ($inputImg['size'] > 5 * 1024 * 1024) {
                return false;
            }

            // Check actual MIME type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $inputImg['tmp_name']);


            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mimeType])) {
                return false;
            }

            // Verify valid image
            if (getimagesize($inputImg['tmp_name']) === false) {
                return false;
            }

            // Generate random filename
            $extension = $allowedTypes[$mimeType];
            $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

            // Upload directory
            $uploadDir = __DIR__ . '/../../../material-dashboard-dark-edition-v2.1.0/uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $destination = $uploadDir . $fileName;

            // Move image
            if (!move_uploaded_file($inputImg['tmp_name'], $destination)) {
                return false;
            }

            // Return image path
            return 'uploads/' . $fileName;
        }
    }

    private function deleteOldImg($imagePath)
    {
        $fullPath = __DIR__ . '/../../../material-dashboard-dark-edition-v2.1.0/' . $imagePath;

        if (file_exists($fullPath) && is_file($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }
    private function unprocessableEntityResponseImg()
    {
        $response['status_code_header'] = 'HTTP/1.1 404 Not Found';
        $response['body'] = json_encode([
            'error' => 'error img',

        ]);
        return $response;
    }
}