
<?php
include 'db.php';

$search = trim($_GET['search']);


$sql = "SELECT id, name, email 
        FROM user 
        WHERE (name LIKE '%$search%' OR email LIKE '%$search%') AND status = 0";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
    //     echo $row['id'];
    // }
        echo '<a href="search_profile.php?u_id=' . $row['id'] . '" 
                 class="list-group-item list-group-item-action">
                 ' . $row['name'] . ' 
                 <small class="text-muted">' . $row['email'] . '</small>
              </a>';
    }
} else {
    echo '<div class="list-group-item text-muted text-center">
            No users found
          </div>';
}
?>