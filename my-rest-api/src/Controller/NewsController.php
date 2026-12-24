<?php
namespace Src\Controller;
use Src\TableGateways\NewsGateway;

class NewsController
{
    private $db;
    private $requestMethod;
    private $newsId;
    private $newsGateway;
    public function __construct($db, $requestMethod, $newsId)
    {
        $this->db = $db;
        $this->newsGateway = new NewsGateway($this->db);
        $this->requestMethod = $requestMethod;
        $this->newsId = $newsId;
    }
    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                if ($this->newsId) {
                    $response = $this->getNews($this->newsId);
                } else {
                    $response = $this->getAllNews();
                }
                break;
            case 'POST':
                $response = $this->createNewsFromRequest();
                break;
            case 'PUT':
                $response = $this->updateNewsFromRequest($this->newsId);
                break;
            case 'DELETE':
                $response = $this->deleteNews($this->newsId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }
        header($response['status_code_header']);
        echo $response['body'];
    }
    private function getAllNews()
    {
        $result = $this->newsGateway->findAll();
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function getNews($id)
    {
        $result = $this->newsGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $response['body'] = json_encode($result);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        return $response;
    }
    private function createNewsFromRequest()
    {
        $title = $_POST["title"];
        $description = $_POST["description"];
        $picture = $_FILES["picture"];

        $input = [
            'title' => $title,
            'description' => $description,
            'picture' => $picture
        ];
        if (!$this->validateNews($input)) {
            return $this->unprocessableEntityResponse();
        }
        $pathstoredb = $this->processimg($input['picture']);
        $input['picture'] = $pathstoredb;

        $this->newsGateway->insert($input);
        $response['status_code_header'] = 'HTTP/1.1 201 Created';
        $response['body'] = json_encode([
            'message' => 'News created successfully'
        ]);
        return $response;
    }
    private function updateNewsFromRequest($id)
    {
        $result = $this->newsGateway->find($id);

        if (!$result) {
            return $this->notFoundResponse();
        }

        $title = $_POST["title"];
        $description = $_POST["description"];
        $picture = $_FILES["picture"];

        $input = [
            'title' => $title,
            'description' => $description,
            'picture' => $picture
        ];
        if (!$this->validateNews($input)) {
            return $this->unprocessableEntityResponse();
        }
        $pathstoredb = $this->processimg($input['picture']);
        $input['picture'] = $pathstoredb;



        $this->newsGateway->update($id, $input);
        $this->deleteOldImg($result['picture']);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode(['msg' => 'update']);

        return $response;
    }
    private function deleteNews($id)
    {
        $result = $this->newsGateway->find($id);
        if (!$result) {
            return $this->notFoundResponse();
        }
        $this->newsGateway->delete($id);
        $this->deleteOldImg($result['picture']);
        $response['status_code_header'] = 'HTTP/1.1 200 OK';
        $response['body'] = json_encode([
            'message' => 'News deleted successfully'
        ]);
        return $response;
    }
    private function validateNews($input)
    {
        if (!isset($input['title']) || empty($input['title'])) {
            return false;
        }

        if (!isset($input['description']) || empty($input['description'])) {
            return false;
        }

        if (!isset($input['picture']) || $input['picture']['error'] !== UPLOAD_ERR_OK) {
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
}