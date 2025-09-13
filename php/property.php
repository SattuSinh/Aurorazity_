
<?php
include __DIR__ . '/../db/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {

    // ====== ADD PROPERTY ======
    case 'add':
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? 0;
        $location = $_POST['location'] ?? '';
        $category = $_POST['category'] ?? '';
        $type = $_POST['type'] ?? '';
        $area = $_POST['area'] ?? 0;
        $rooms = $_POST['rooms'] ?? 0;
        $kitchens = $_POST['kitchens'] ?? 0;
        $floors = $_POST['floors'] ?? 0;
        $bathrooms = $_POST['bathrooms'] ?? 0;
        $parking = $_POST['parking'] ?? 0;
        $yearBuilt = $_POST['yearBuilt'] ?? 0;
        $description = $_POST['description'] ?? '';
        $mediaFiles = [];

        if(isset($_FILES['media'])){
            $uploadDir = __DIR__ . '/../uploads/';
            if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            foreach($_FILES['media']['tmp_name'] as $key => $tmpName){
                if($_FILES['media']['error'][$key] === UPLOAD_ERR_OK){
                    $fileName = $_FILES['media']['name'][$key];
                    $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                    $newFileName = uniqid() . '.' . $ext;
                    move_uploaded_file($tmpName, $uploadDir . $newFileName);
                    $mediaFiles[] = $newFileName;
                }
            }
        }

        $mediaString = implode(',', $mediaFiles);

        $stmt = $conn->prepare("INSERT INTO properties (name, price, location, category, type, area, rooms, kitchens, floors, bathrooms, parking, year_built, description, media) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sisssiiiiiiiss", $name, $price, $location, $category, $type, $area, $rooms, $kitchens, $floors, $bathrooms, $parking, $yearBuilt, $description, $mediaString);
        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Property added successfully']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to add property']);
        }
        $stmt->close();
        break;

    // ====== GET PROPERTIES ======
    case 'get':
        $result = $conn->query("SELECT * FROM properties ORDER BY created_at DESC");
        $properties = [];
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $row['media'] = $row['media'] ? explode(',', $row['media']) : [];
                $properties[] = $row;
            }
        }
        echo json_encode($properties);
        break;

    // ====== DELETE PROPERTY ======
    case 'delete':
        $id = $_POST['id'] ?? 0;

        // Delete media files
        $stmt = $conn->prepare("SELECT media FROM properties WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $stmt->bind_result($media);
        $stmt->fetch();
        if($media){
            $mediaArr = explode(',',$media);
            foreach($mediaArr as $file){
                $filePath = __DIR__ . '/../uploads/' . $file;
                if(file_exists($filePath)) unlink($filePath);
            }
        }
        $stmt->close();

        // Delete property
        $stmt = $conn->prepare("DELETE FROM properties WHERE id=?");
        $stmt->bind_param("i",$id);
        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Property deleted successfully']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to delete property']);
        }
        $stmt->close();
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Invalid action']);
        break;
}

$conn->close();
?>

