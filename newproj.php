<?php

include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projname = $_POST['projname'];
    $lr = $_POST['lr'];

    $selectp = "SELECT project_name FROM projects WHERE project_name = '$projname'";
    $selquery = $conn->query($selectp);

    if ($selquery->num_rows > 0) {
        echo "<script>
                alert('Project already exists!');
                window.location.href = 'page.php';
              </script>";
    } else {
        $sql = "INSERT INTO projects (project_name, lead_researcher) VALUES ('$projname', '$lr')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>
                    alert('Project added successfully!');
                    window.location.href = 'page.php';
                  </script>";
        }
    }
}
?>
