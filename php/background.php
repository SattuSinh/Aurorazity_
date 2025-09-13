<?php
include __DIR__ . '/../db/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {

    // ====== UPDATE BACKGROUND ======
    case 'update':
        $type = $_POST['type'] ?? '';
        $value = '';

        // Handle file upload
        if($type === 'file' && isset($_FILES['background'])){
            $file = $_FILES['background'];
            if($file['error'] === UPLOAD_ERR_OK){
                $uploadDir = __DIR__ . '/../uploads/';
                if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = 'bg_' . uniqid() . '.' . $ext;
                move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName);
                $value = $newFileName;
            } else {
                echo json_encode(['status'=>'error','message'=>'Failed to upload file']);
                exit;
            }
        }
        // URL or preset
        elseif($type === 'url'){
            $value = $_POST['value'] ?? '';
        }
        elseif($type === 'preset'){
            $value = $_POST['value'] ?? '';
        } else {
            echo json_encode(['status'=>'error','message'=>'Invalid type']);
            exit;
        }

        // Check if a background row exists
        $result = $conn->query("SELECT id FROM background LIMIT 1");
        if($result->num_rows > 0){
            $stmt = $conn->prepare("UPDATE background SET type=?, value=? WHERE id=(SELECT id FROM background LIMIT 1)");
        } else {
            $stmt = $conn->prepare("INSERT INTO background (type,value) VALUES (?,?)");
        }
        $stmt->bind_param("ss",$type,$value);
        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Background updated successfully']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to update background']);
        }
        $stmt->close();
        break;

    // ====== GET CURRENT BACKGROUND ======
    case 'get':
        $result = $conn->query("SELECT * FROM background LIMIT 1");
        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            echo json_encode($row);
        } else {
            echo json_encode(null);
        }
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Invalid action']);
        break;
}

$conn->close();
?>
