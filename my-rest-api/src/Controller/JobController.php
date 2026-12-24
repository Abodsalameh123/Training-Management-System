<?php
namespace Src\Controller;

use Src\TableGateways\JobGateway;

class JobController
{
    private $requestMethod;
    private $jobId;
    private $jobGateway;

    public function __construct($db, $requestMethod, $jobId)
    {
        $this->jobGateway = new JobGateway($db);
        $this->requestMethod = $requestMethod;
        $this->jobId = $jobId;
    }

    public function processRequest()
    {
        switch ($this->requestMethod) {
            case 'GET':
                $response = $this->jobId
                    ? $this->getJob($this->jobId)
                    : $this->getAllJobs();
                break;
            case 'POST':
                $response = $this->createJob();
                break;
            case 'PUT':
                $response = $this->updateJob($this->jobId);
                break;
            case 'DELETE':
                $response = $this->deleteJob($this->jobId);
                break;
            default:
                $response = $this->notFoundResponse();
                break;
        }

        header($response['status_code_header']);
        echo $response['body'];
    }

    private function getAllJobs()
    {
        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($this->jobGateway->findAll()),
        ];
    }

    private function getJob($id)
    {
        $job = $this->jobGateway->find($id);
        if (!$job) {
            return $this->notFoundResponse();
        }

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode($job),
        ];
    }

    private function createJob()
    {
        $input = $this->getInput();
        if (!$this->validateJob($input)) {
            return $this->unprocessableEntityResponse();
        }

        $pic = $this->processPic($_FILES['pic'] ?? null);
        if ($pic === false) {
            return $this->unprocessableimgResponse();
        }

        $input['pic'] = $pic;
        $this->jobGateway->insert($input);

        return [
            'status_code_header' => 'HTTP/1.1 201 Created',
            'body' => json_encode(['message' => 'Job created successfully']),
        ];
    }

    private function updateJob($id)
    {
        $job = $this->jobGateway->find($id);
        if (!$job) {
            return $this->notFoundResponse();
        }

        $input = $this->getInput();
        if (!$this->validateJob($input)) {
            return $this->unprocessableEntityResponse();
        }

        $pic = $this->processPic($_FILES['pic'] ?? null);
        if ($pic === false) {
            return $this->unprocessableEntityResponse();
        }

        $input['pic'] = $pic ?? $job['pic'];
        $this->jobGateway->update($id, $input);

        if ($pic !== null && $job['pic'] !== $pic) {
            $this->deleteOldPic($job['pic']);
        }

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode(['message' => 'Job updated successfully']),
        ];
    }

    private function deleteJob($id)
    {
        $job = $this->jobGateway->find($id);
        if (!$job) {
            return $this->notFoundResponse();
        }

        $this->jobGateway->delete($id);
        $this->deleteOldPic($job['pic']);

        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode(['message' => 'Job deleted successfully']),
        ];
    }

    private function getInput()
    {
        return [
            'title' => trim($_POST['title'] ?? ''),
            'experience' => trim($_POST['experience'] ?? '') ?: null,
        ];
    }

    private function validateJob(array $input)
    {
        return $input['title'] !== ''
            && strlen($input['title']) <= 255
            && (
                $input['experience'] === null ||
                strlen($input['experience']) <= 255
            );
    }

    private function processPic($file)
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (
            !is_array($file) ||
            ($file['error'] ?? null) !== UPLOAD_ERR_OK ||
            ($file['size'] ?? 0) > 5 * 1024 * 1024
        ) {
            return false;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo === false) {
            return false;
        }

        $mimeType = finfo_file($finfo, $file['tmp_name']);


        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (
            !isset($allowedTypes[$mimeType]) ||
            getimagesize($file['tmp_name']) === false
        ) {
            return false;
        }

        $uploadDir = __DIR__ . '/../../../material-dashboard-dark-edition-v2.1.0/uploads/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            return false;
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
            return false;
        }

        return 'uploads/' . $fileName;
    }

    private function deleteOldPic($picPath)
    {
        if (!$picPath) {
            return false;
        }

        $fullPath = __DIR__ . '/../../../material-dashboard-dark-edition-v2.1.0/' . $picPath;
        if (is_file($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }

    private function unprocessableEntityResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 422 Unprocessable Entity',
            'body' => json_encode(['error' => 'Invalid job data']),
        ];
    }

    private function notFoundResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 404 Not Found',
            'body' => json_encode(['error' => 'Job not found']),
        ];
    }
    private function unprocessableimgResponse()
    {
        return [
            'status_code_header' => 'HTTP/1.1 200 OK',
            'body' => json_encode("errors picture"),
        ];
    }
}
