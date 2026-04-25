<?php

include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pname = $_POST['pname'];
    $category = $_POST['category'];
    $tstock = $_POST['tstock'];

    $selectp = "SELECT part_name FROM components WHERE part_name = '$pname'";
    $selquery = $conn->query($selectp);

    if ($selquery->num_rows > 0) {
        echo "<script>
                alert('Component already exists!');
                window.location.href = 'page.php';
              </script>";
    } else {
        $sql = "INSERT INTO components (part_name, category, total_stock) VALUES ('$pname', '$category', '$tstock')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>
                    alert('Component added successfully!');
                    window.location.href = 'page.php';
                  </script>";
        }
    }
}
?>
