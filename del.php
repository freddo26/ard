<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proj = $_POST['delproj'];

    $res = $conn->query("SELECT comp_id, project_id, quantity_used FROM allocations WHERE alloc_id = '$proj'");
    $row = mysqli_fetch_assoc($res);

    $q = $row['quantity_used'];
    $cid = $row['comp_id'];
    $p = $row['project_id'];

    $que = $conn->query("UPDATE components 
                         SET total_stock = total_stock + '$q' 
                         WHERE comp_id = '$cid'");



    $delstmt = $conn->query("DELETE FROM allocations WHERE alloc_id = '$proj'");

        $de = $conn->query("DELETE FROM projects WHERE project_id = '$p'");

    

    if ($que && $delstmt && $de) {
        echo "<script>
                alert('Successfully Deleted');
                window.location.href = 'page.php';
              </script>";
    }
}
?>