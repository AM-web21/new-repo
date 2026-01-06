<?php
include 'navbar.php';
?>

<?php

// $user_id = $_SESSION['user_id'];

// if (isset($_POST['save'])) {
// // echo "save";
//     $topic_name = $_POST['topic_name'];
//     $topic_desc = $_POST['topic_desc'];

//     for ($i = 0; $i < count($topic_name); $i++) {

//         if (!empty($topic_name[$i]) && !empty($topic_desc[$i])) {
//             $name = $topic_name[$i];
//             $desc = $topic_desc[$i];

//             $sql = "INSERT INTO about (name, description, user_id) VALUES ('$name', '$desc', '$user_id')";
//             $conn->query($sql);
//         } else {
//             echo "<script>alert('Topic name cannot be empty'); window.location.href='about_me.php';</script>";
//             exit();
//         }
//     }

//     echo "<script>alert('Topics saved successfully'); window.location.href='about_me.php';</script>";
// }

?>

<?php
$user_id = $_SESSION['user_id'];

if (isset($_POST['save'])) {

    $topic_name = $_POST['topic_name'];
    $topic_desc = $_POST['topic_desc'];

    for ($i = 0; $i < count($topic_name); $i++) {

        $name = trim($topic_name[$i]);
        $desc = trim($topic_desc[$i]);

        if ($name === '' || $desc === '') {
            echo "<script>
                alert('INVALID INPUT! Please enter Topic name and description.');
                window.location.href='about_me.php';
            </script>";
            exit();
        }

        $sql = "INSERT INTO about (name, description, user_id)
                VALUES ('$name', '$desc', '$user_id')";
        $conn->query($sql);
    }

    echo "<script>
        alert('Topics saved successfully');
        window.location.href='about_me.php';
    </script>";
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>About Me</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
        }

        .page-header {
            text-align: center;
            padding: 20px;
            font-size: 28px;
            font-weight: bold;
            background: white;
            border-bottom: 2px solid #ddd;
        }

        .topic-item:hover {
            background: #f0f0f0;
            cursor: pointer;
        }

        .card-custom {
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="page-header">About Me</div>

    <div class="container-fluid mt-3">

        <div class="row">

            <div class="col-lg-6 mb-4">
                <div class="card card-custom p-4">
                    <h3 class="text-center mb-4">Add New Topic</h3>

                    <div class="d-flex justify-content-end mb-3">
                        <button class="btn btn-primary" id="addTopicBtn" onclick="addTopicForm()">+ Add Topic</button>
                    </div>

                    <form action="" method="POST">
                        <div id="formContainer">
                            <div class="mb-3">
                                <label class="form-label">Topic Name</label>
                                <input type="text" name="topic_name[]" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea rows="5" name="topic_desc[]" class="form-control"></textarea>
                            </div>
                        </div>

                        <button type="submit" name="save" class="btn btn-primary px-4">Save</button>
                    </form>
                </div>
            </div>


            <div class="col-lg-6 mb-4">
                <div class="card card-custom p-4">
                    <h3 class="text-center mb-4">Topics</h3>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle ">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Topic</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sql = "SELECT * FROM about WHERE user_id = '$user_id' And is_deleted = 0";
                                $result = $conn->query($sql);
                                while ($topic = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $topic['id'] ?></td>
                                    <td><?= $topic['name'] ?></td>
                                    <td><?= $topic['description'] ?></td>
                                    <?php $topic_id = $topic['id']; ?>
                                    <td class="d-flex justify-content-center gap-2">
                                        <a href="edit_topic.php?id=<?= $topic_id ?>" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>
                                        <a href="delete_topic.php?id=<?= $topic_id ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this topic?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- <div class="page-header"></div> -->

    <div class="container-fluid mt-3 w-50">

        <div class="row ">


            <div class="card card-custom p-4">
                <h3 class="text-center mb-4">Deleted Topics</h3>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle ">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Topic</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $sql = "SELECT * FROM about WHERE user_id = '$user_id' And is_deleted = 1";
                                $result = $conn->query($sql);
                                while ($topic = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $topic['id'] ?></td>
                                <td><?= $topic['name'] ?></td>
                                <td><?= $topic['description'] ?></td>
                                <?php $topic_id = $topic['id']; ?>
                                <td class="d-flex justify-content-center ">
                                    <a href="restore_topic.php?id=<?= $topic_id ?>" onclick="restoretopic(<?= $topic_id ?>)" class="btn btn-sm btn-warning">
                                        Restore
                                    </a>
                                    <!-- <a href="delete_topic.php?id=<?= $topic_id ?>" class="btn btn-sm btn-danger">
                                            Delete
                                        </a> -->
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>


        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function addTopicForm() {
            var container = document.getElementById("formContainer");
            var html = `
                <hr>
                <div class="mb-3">
                    <label class="form-label">Topic Name</label>
                    <input type="text" name="topic_name[]" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea rows="5" name="topic_desc[]" class="form-control"></textarea>
                </div>
            `;
            container.insertAdjacentHTML("beforeend", html);
        }
        function restoretopic(id){
            confirm("Are you sure you want to restore this topic?");
            return;
        }
    </script>
</body>

</html>