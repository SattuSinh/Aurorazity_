<?php
include __DIR__ . '/../db/db.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch($action) {

    // ====== REGISTER BUYER ======
    case 'register':
        $firstName = $_POST['firstName'] ?? '';
        $lastName  = $_POST['lastName'] ?? '';
        $email     = $_POST['email'] ?? '';
        $phone     = $_POST['phone'] ?? '';
        $username  = $_POST['username'] ?? '';
        $password  = $_POST['password'] ?? '';
        $budgetMin = $_POST['budgetMin'] ?? 0;
        $budgetMax = $_POST['budgetMax'] ?? 0;
        $propertyTypes = $_POST['propertyTypes'] ?? '';
        $locations = $_POST['locations'] ?? '';

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check duplicates
        $stmt = $conn->prepare("SELECT * FROM buyers WHERE email=? OR username=?");
        $stmt->bind_param("ss", $email, $username);
        $stmt->execute();
        if($stmt->get_result()->num_rows > 0){
            echo json_encode(['status'=>'error','message'=>'Email or Username already exists']);
            exit;
        }
        $stmt->close();

        // Insert buyer
        $stmt = $conn->prepare("INSERT INTO buyers (first_name,last_name,email,phone,username,password,budget_min,budget_max,property_types,locations) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssiiss",$firstName,$lastName,$email,$phone,$username,$hashedPassword,$budgetMin,$budgetMax,$propertyTypes,$locations);
        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Registration successful']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Registration failed']);
        }
        $stmt->close();
        break;

    // ====== LOGIN BUYER ======
    case 'login':
        $usernameOrEmail = $_POST['usernameOrEmail'] ?? '';
        $password = $_POST['password'] ?? '';

        $stmt = $conn->prepare("SELECT * FROM buyers WHERE username=? OR email=?");
        $stmt->bind_param("ss",$usernameOrEmail,$usernameOrEmail);
        $stmt->execute();
        $buyer = $stmt->get_result()->fetch_assoc();

        if($buyer && password_verify($password, $buyer['password'])){
            unset($buyer['password']);
            echo json_encode(['status'=>'success','buyer'=>$buyer]);
        } else {
            echo json_encode(['status'=>'error','message'=>'Invalid credentials']);
        }
        $stmt->close();
        break;

    // ====== FETCH BUYER PROFILE ======
    case 'profile':
        $buyerId = $_GET['buyerId'] ?? 0;
        $stmt = $conn->prepare("SELECT id,first_name,last_name,email,phone,username,budget_min,budget_max,property_types,locations FROM buyers WHERE id=?");
        $stmt->bind_param("i",$buyerId);
        $stmt->execute();
        $buyer = $stmt->get_result()->fetch_assoc();
        echo json_encode($buyer ?: []);
        $stmt->close();
        break;

    // ====== UPDATE BUYER PROFILE ======
    case 'updateProfile':
        $id = $_POST['id'] ?? 0;
        $firstName = $_POST['firstName'] ?? '';
        $lastName  = $_POST['lastName'] ?? '';
        $email     = $_POST['email'] ?? '';
        $phone     = $_POST['phone'] ?? '';
        $budgetMin = $_POST['budgetMin'] ?? 0;
        $budgetMax = $_POST['budgetMax'] ?? 0;
        $propertyTypes = $_POST['propertyTypes'] ?? '';
        $locations = $_POST['locations'] ?? '';

        $stmt = $conn->prepare("UPDATE buyers SET first_name=?, last_name=?, email=?, phone=?, budget_min=?, budget_max=?, property_types=?, locations=? WHERE id=?");
        $stmt->bind_param("ssssiissi",$firstName,$lastName,$email,$phone,$budgetMin,$budgetMax,$propertyTypes,$locations,$id);

        if($stmt->execute()){
            // Fetch updated buyer
            $res = $conn->query("SELECT id,first_name,last_name,email,phone,username,budget_min,budget_max,property_types,locations FROM buyers WHERE id=".$id);
            $userData = $res->fetch_assoc();
            echo json_encode(['status'=>'success','message'=>'Profile updated','userData'=>$userData]);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to update profile']);
        }
        $stmt->close();
        break;

    // ====== BUYER INTERESTED PROPERTIES ======
    case 'interests':
        $buyerId = $_GET['buyerId'] ?? 0;
        $stmt = $conn->prepare("
            SELECT p.* 
            FROM properties p
            INNER JOIN buyer_interests bi ON p.id = bi.property_id
            WHERE bi.buyer_id=?
        ");
        $stmt->bind_param("i",$buyerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $properties = [];
        while($row = $result->fetch_assoc()){
            $row['media'] = $row['media'] ? explode(',',$row['media']) : [];
            $properties[] = $row;
        }
        echo json_encode($properties);
        $stmt->close();
        break;

    // ====== ADD INTERESTED PROPERTY ======
    case 'addInterest':
        $buyerId = $_POST['buyerId'] ?? 0;
        $propertyId = $_POST['propertyId'] ?? 0;

        $stmt = $conn->prepare("INSERT INTO buyer_interests (buyer_id,property_id) VALUES (?,?)");
        $stmt->bind_param("ii",$buyerId,$propertyId);
        if($stmt->execute()){
            echo json_encode(['status'=>'success','message'=>'Property added to interests']);
        } else {
            echo json_encode(['status'=>'error','message'=>'Failed to add interest']);
        }
        $stmt->close();
        break;

    default:
        echo json_encode(['status'=>'error','message'=>'Invalid action']);
        break;
}

$conn->close();
?>
