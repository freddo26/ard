<?php
include 'connection.php';

$alquery = "SELECT * FROM allocations";
$alex = $conn -> query($alquery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($alex-> num_rows > 0) {
        echo "<script>
                alert('Already exists!');
                window.location.href = 'page.php';
              </script>";
    }else {
    $cp = $_POST['cp'];
    $pd = $_POST['pd'];
    $q = $_POST['q'];
    

    $ex = "INSERT INTO allocations (comp_id, project_id, quantity_used) VALUES ('$cp', '$pd', '$q')";

    $l = $conn->query($ex);
    } if ($l === TRUE) {
        $red = "UPDATE components
        SET total_stock = total_stock - '$q'
        WHERE comp_id = '$cp'";

        $conn->query($red);

                echo "<script>
                alert('Project Configuration Successful!');
                window.location.href = 'page.php';
              </script>";
        
    }
}
?>