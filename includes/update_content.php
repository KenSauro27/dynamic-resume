<?php
session_start();
require_once 'config.php';
require_once 'db.php';
require_once 'auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get the type of content to update
$type = $_POST['type'] ?? '';
$id = $_POST['id'] ?? '';
$action = $_POST['action'] ?? 'update';

$response = ['success' => false, 'message' => ''];

try {
    switch ($type) {
        case 'about':
            if ($action === 'update') {
                $stmt = $conn->prepare("
                    INSERT INTO about (id, first_name, last_name, title, address, phone, email, description) 
                    VALUES (1, ?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE 
                    first_name = VALUES(first_name),
                    last_name = VALUES(last_name),
                    title = VALUES(title),
                    address = VALUES(address),
                    phone = VALUES(phone),
                    email = VALUES(email),
                    description = VALUES(description),
                    updated_at = NOW()
                ");
                
                $stmt->bind_param(
                    "sssssss",
                    $_POST['first_name'],
                    $_POST['last_name'],
                    $_POST['title'],
                    $_POST['address'],
                    $_POST['phone'],
                    $_POST['email'],
                    $_POST['description']
                );
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'About section updated successfully';
                } else {
                    $response['message'] = 'Failed to update about section';
                }
                $stmt->close();
            }
            break;
            
        case 'experience':
            if ($action === 'update') {
                if ($id) {
                    // Update existing experience
                    $stmt = $conn->prepare("
                        UPDATE experience SET 
                        job_title = ?,
                        company = ?,
                        description = ?,
                        start_date = ?,
                        end_date = ?
                        WHERE id = ?
                    ");
                    
                    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
                    $stmt->bind_param(
                        "sssssi",
                        $_POST['job_title'],
                        $_POST['company'],
                        $_POST['description'],
                        $_POST['start_date'],
                        $end_date,
                        $id
                    );
                } else {
                    // Insert new experience
                    $stmt = $conn->prepare("
                        INSERT INTO experience (job_title, company, description, start_date, end_date)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    
                    $end_date = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
                    $stmt->bind_param(
                        "sssss",
                        $_POST['job_title'],
                        $_POST['company'],
                        $_POST['description'],
                        $_POST['start_date'],
                        $end_date
                    );
                }
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Experience ' . ($id ? 'updated' : 'added') . ' successfully';
                } else {
                    $response['message'] = 'Failed to ' . ($id ? 'update' : 'add') . ' experience';
                }
                $stmt->close();
            } elseif ($action === 'delete' && $id) {
                // Delete experience
                $stmt = $conn->prepare("DELETE FROM experience WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Experience deleted successfully';
                } else {
                    $response['message'] = 'Failed to delete experience';
                }
                $stmt->close();
            }
            break;
            
        case 'education':
            if ($action === 'update') {
                if ($id) {
                    // Update existing education
                    $stmt = $conn->prepare("
                        UPDATE education SET 
                        institution = ?,
                        degree = ?,
                        field_of_study = ?,
                        gpa = ?,
                        year = ?
                        WHERE id = ?
                    ");
                    
                    $stmt->bind_param(
                        "sssssi",
                        $_POST['institution'],
                        $_POST['degree'],
                        $_POST['field_of_study'],
                        $_POST['gpa'],
                        $_POST['year'],
                        $id
                    );
                } else {
                    // Insert new education
                    $stmt = $conn->prepare("
                        INSERT INTO education (institution, degree, field_of_study, gpa, year)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    
                    $stmt->bind_param(
                        "sssss",
                        $_POST['institution'],
                        $_POST['degree'],
                        $_POST['field_of_study'],
                        $_POST['gpa'],
                        $_POST['year']
                    );
                }
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Education ' . ($id ? 'updated' : 'added') . ' successfully';
                } else {
                    $response['message'] = 'Failed to ' . ($id ? 'update' : 'add') . ' education';
                }
                $stmt->close();
            } elseif ($action === 'delete' && $id) {
                // Delete education
                $stmt = $conn->prepare("DELETE FROM education WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Education deleted successfully';
                } else {
                    $response['message'] = 'Failed to delete education';
                }
                $stmt->close();
            }
            break;
            
        case 'skill':
            if ($action === 'update') {
                if ($id) {
                    // Update existing skill
                    $stmt = $conn->prepare("
                        UPDATE skills SET 
                        skill_name = ?,
                        icon_class = ?,
                        category = ?
                        WHERE id = ?
                    ");
                    
                    $stmt->bind_param(
                        "sssi",
                        $_POST['skill_name'],
                        $_POST['icon_class'],
                        $_POST['category'],
                        $id
                    );
                } else {
                    // Insert new skill
                    $stmt = $conn->prepare("
                        INSERT INTO skills (skill_name, icon_class, category)
                        VALUES (?, ?, ?)
                    ");
                    
                    $stmt->bind_param(
                        "sss",
                        $_POST['skill_name'],
                        $_POST['icon_class'],
                        $_POST['category']
                    );
                }
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Skill ' . ($id ? 'updated' : 'added') . ' successfully';
                } else {
                    $response['message'] = 'Failed to ' . ($id ? 'update' : 'add') . ' skill';
                }
                $stmt->close();
            } elseif ($action === 'delete' && $id) {
                // Delete skill
                $stmt = $conn->prepare("DELETE FROM skills WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Skill deleted successfully';
                } else {
                    $response['message'] = 'Failed to delete skill';
                }
                $stmt->close();
            }
            break;
            
        case 'interests':
            if ($action === 'update') {
                $stmt = $conn->prepare("
                    INSERT INTO interests (id, content) 
                    VALUES (1, ?)
                    ON DUPLICATE KEY UPDATE 
                    content = VALUES(content),
                    updated_at = NOW()
                ");
                
                $stmt->bind_param("s", $_POST['content']);
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Interests updated successfully';
                } else {
                    $response['message'] = 'Failed to update interests';
                }
                $stmt->close();
            }
            break;
            
        case 'award':
            if ($action === 'update') {
                if ($id) {
                    // Update existing award
                    $stmt = $conn->prepare("
                        UPDATE awards SET 
                        title = ?,
                        year = ?
                        WHERE id = ?
                    ");
                    
                    $stmt->bind_param(
                        "ssi",
                        $_POST['title'],
                        $_POST['year'],
                        $id
                    );
                } else {
                    // Insert new award
                    $stmt = $conn->prepare("
                        INSERT INTO awards (title, year)
                        VALUES (?, ?)
                    ");
                    
                    $stmt->bind_param(
                        "ss",
                        $_POST['title'],
                        $_POST['year']
                    );
                }
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Project/Certification ' . ($id ? 'updated' : 'added') . ' successfully';
                } else {
                    $response['message'] = 'Failed to ' . ($id ? 'update' : 'add') . 'Project/Certification';
                }
                $stmt->close();
            } elseif ($action === 'delete' && $id) {
                // Delete award
                $stmt = $conn->prepare("DELETE FROM awards WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $response['success'] = true;
                    $response['message'] = 'Project/Certification deleted successfully';
                } else {
                    $response['message'] = 'Failed to delete Project/Certification';
                }
                $stmt->close();
            }
            break;
            
        default:
            $response['message'] = 'Invalid content type';
    }
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);
?>