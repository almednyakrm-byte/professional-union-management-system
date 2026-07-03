**edit_المنظمات.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$url = '../backend/المنظمات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if record exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنظمات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-slate-900 text-lg font-bold mb-4">تعديل المنظمات</h2>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="text-slate-900 block mb-2">الاسم</label>
                <input type="text" id="name" name="name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md" value="<?= $data['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="text-slate-900 block mb-2">الوصف</label>
                <textarea id="description" name="description" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md"><?= $data['description'] ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المنظمات.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_المنظمات.php';
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**المنظمات.php (backend)**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    echo json_encode(array('success' => false, 'message' => 'Error: ID not found.'));
    exit;
}

// Get id
$id = $_GET['id'];

// Connect to database
$conn = new PDO('mysql:host=localhost;dbname=database_name', 'username', 'password');

// Prepare query
$stmt = $conn->prepare('SELECT * FROM المنظمات WHERE id = :id');
$stmt->bindParam(':id', $id);
$stmt->execute();

// Fetch record
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if record exists
if (empty($data)) {
    echo json_encode(array('success' => false, 'message' => 'Error: Record not found.'));
    exit;
}

// Update record
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare('UPDATE المنظمات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    echo json_encode(array('success' => true, 'message' => 'Record updated successfully.'));
} else {
    echo json_encode($data);
}

$conn = null;
?>

Note: Replace `database_name`, `username`, and `password` with your actual database credentials. Also, make sure to update the `list_المنظمات.php` URL to point to the correct page.