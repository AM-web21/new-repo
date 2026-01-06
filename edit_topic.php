<?php
// include 'navbar.php';

// // $id = $_GET['id'];

// // FETCH DATA
// $sql = "SELECT * FROM about WHERE id = $topic_id";
// $result = $conn->query($sql);
// $topic = $result->fetch_assoc();

// // UPDATE DATA
// if (isset($_POST['save'])) {
//     $name = $_POST['topic_name'];
//     $desc = $_POST['topic_desc'];

//     $sql = "UPDATE about 
//             SET name = '$name', description = '$desc' 
//             WHERE id = $topic_id";

//     if ($conn->query($sql)) {
//         echo "<script>alert('Update Successful'); window.location='edit_topic.php';</script>";
//         exit;
//     } else {
//         echo "<script>alert('Update Failed: {$conn->error}');</script>";
//     }
// }
?>

<?php
include 'navbar.php';
// include 'db.php';

$id = $_GET['id'];


// FETCH
$sql = "SELECT * FROM about WHERE id = $id";
$result = $conn->query($sql);
$topic = $result->fetch_assoc();

// UPDATE
if (isset($_POST['update'])) {
    $name = $_POST['topic_name'];
    $desc = $_POST['topic_desc'];

    $sql = "UPDATE about 
            SET name = '$name', description = '$desc'
            WHERE id = $id";

    if ($conn->query($sql)) {
        echo "<script>alert('Update Successful'); window.location='about_me.php';</script>";
        exit;
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container w-50 mt-5 ">
        <h3 class="mb-4 text-center">Edit Topic</h3>
    <form method="POST" class="mt-3">

        <div class="mb-3">
            <label class="form-label">Topic Name</label>
            <input type="text" name="topic_name" value="<?= $topic['name']; ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="topic_desc" rows="5" class="form-control"><?= $topic['description']; ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-success">
            Update
        </button>
    </form>
    </div>


</body>

</html>