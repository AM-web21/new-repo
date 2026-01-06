    <?php
    include 'navbar.php';
    ?>

    <?php

    $user_id = $_SESSION['user_id'];

    if (isset($_POST['save'])) {

        $topic_name = $_POST['topic_name'];
        $topic_desc = $_POST['topic_desc'];

        for ($i = 0; $i < count($topic_name); $i++) {

            if (!empty($topic_name[$i]) && !empty($topic_desc[$i])) {
                $name = $topic_name[$i];
                $desc = $topic_desc[$i];

                $sql = "INSERT INTO about (name, description, user_id) VALUES ('$name', '$desc', '$user_id')";
                $conn->query($sql);
            } else {
                echo "<script>alert('Topic name cannot be empty'); window.location.href='about_me.php';</script>";
                exit();
            }
        }

        echo "<script>alert('Topics saved successfully'); window.location.href='about_me.php';</script>";
    }

    // $sql = "SELECT * FROM about WHERE user_id = '$user_id'";
    // $result = $conn->query($sql);
    // $topic = $result->fetch_assoc();   

    // $current_topic = $topic['name'];
    ?>


    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>About Me - Bootstrap UI</title>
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
        </style>
    </head>

    <body>

        <!-- Header -->
        <div class="page-header">About Me</div>

        <div class="container-fluid mt-3">
            <div class="row">

                <!-- LEFT SIDE -->
                <div class="col-md-3 bg-white border-end p-3">

                    <button class="btn btn-primary w-100 mb-3" id="addTopicBtn" onclick="addTopicForm()">+ Add
                        Topic</button>

                    <h4 class="text-center mb-3">Topics</h4>

                    <div class="list-group">
                        <?php
                        $sql = "SELECT * FROM about WHERE user_id = '$user_id'";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<a class='list-group-item list-group-item-action topic-item'>" .($row['name']) . "</a>";
                            }
                        }
                        ?>

                        <!-- <a class="list-group-item list-group-item-action topic-item"><?php echo $current_topic ?></a>
                        <a class="list-group-item list-group-item-action topic-item">My Goals</a>
                        <a class="list-group-item list-group-item-action topic-item">My Skills</a> -->

                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="col-md-9 bg-white p-4" id="rightside">

                    <!-- ADD TOPIC FORM -->
                    <!-- <div id="addForm" style="display: none;"> -->
                    <h3>Add New Topic</h3>



                    <form action="" method="POST" class="mt-3">

                        <div id="formContainer">

                            <div class="mb-3">
                                <label class="form-label">Topic Name</label>
                                <input type="text" name="topic_name[]" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea rows="5" name="topic_desc[]" class="form-control"></textarea>
                            </div>

                            <!-- <hr> -->
                        </div>

                        <button type="submit" class="btn btn-success px-4" name="save">Save</button>

                    </form>

                    <!-- <button type="submit" class="btn btn-success px-4">Save</button> -->

                    <!-- </div> -->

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

                document.getElementById("rightside").style.display = "block";
            }
        </script>
    </body>

    </html>