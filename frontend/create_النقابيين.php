**create_النقابيين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    // Check if fields are not empty
    if (!empty($name) && !empty($description)) {
        // Insert data into database
        $query = "INSERT INTO النقابيين (name, description) VALUES ('$name', '$description')";
        $result = mysqli_query($conn, $query);

        // Check if data has been inserted successfully
        if ($result) {
            // Redirect back to list_{mod_slug}.php
            header('Location: list_النقابيين.php');
            exit;
        } else {
            // Display error message
            echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">';
            echo '<strong class="font-bold">Error!</strong> <span class="block sm:inline">Failed to create record.</span>';
            echo '</div>';
        }
    } else {
        // Display error message
        echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">';
        echo '<strong class="font-bold">Error!</strong> <span class="block sm:inline">Please fill in all fields.</span>';
        echo '</div>';
    }
}

// Include header
require_once '../backend/header.php';

?>

<!-- Create record form -->
<div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
    <h2 class="text-slate-900 font-bold text-lg mb-4">Create New النقابيين Record</h2>
    <form id="create-record-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-slate-900 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-slate-900 text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required></textarea>
        </div>
        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Record</button>
    </form>
</div>

<!-- Include footer -->
<?php require_once '../backend/footer.php'; ?>

<script>
    // AJAX form submission
    document.getElementById('create-record-form').addEventListener('submit', function(event) {
        event.preventDefault();
        var formData = new FormData(this);
        fetch('../backend/النقابيين.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'list_النقابيين.php';
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error(error));
    });
</script>

**backend/النقابيين.php**

<?php
// Include database connection
require_once '../db.php';

// Check if form data has been sent
if (isset($_POST['name']) && isset($_POST['description'])) {
    // Insert data into database
    $query = "INSERT INTO النقابيين (name, description) VALUES ('".$_POST['name']."', '".$_POST['description']."')";
    $result = mysqli_query($conn, $query);

    // Check if data has been inserted successfully
    if ($result) {
        // Return success message
        echo json_encode(array('success' => true, 'message' => 'Record created successfully.'));
    } else {
        // Return error message
        echo json_encode(array('success' => false, 'message' => 'Failed to create record.'));
    }
}
?>