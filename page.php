<?php include 'connection.php'; ?>
<?php
$componentsData = mysqli_fetch_all($cquery, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add components</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        .grid-setup {
            display: grid;
            align-content: start;
        }

        .sidebar {
            position: absolute;
            background-color: yellowgreen;
            height: 100vh;
            padding: 0;
            margin-top: 0;
            #hi a #addtop{
                margin-top: 30vh;
            }
            #hi a h3 {
                margin-top: 50px;
                cursor: pointer;
            }
        }

        .formp, .selp, .delp, .upd{
            display: flex;
            align-items: center;
            flex-direction: column;
            justify-content: center;
            height: 100vh;
        }

        form {
           display: flex;
           flex-direction: column;
        }

        label {
            margin: 0;
            padding: 0;
            line-height: 1;
        }

        input {
            margin-top: -15px;
        }

        table {
            border: solid 1px black;
            border-collapse: collapse;
        }

        tr, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <div class="grid-setup">
    <div class="formp" id="frm">
    <h1>Add components</h1>
    <form action="add.php" method="post">
        <label for='pname'>Part Name:</label><br>
        <input type='text' id='pname' name='pname'><br>
        <label for ='category'>Category:</label><br>
        <input type='text' id='category' name='category'><br>
        <label for ='tstock'>Total Stock:</label><br>
        <input type='number' id='tstock' name='tstock'><br>
        <button type='submit'>Submit</button>
    </form><br>
    <h1>New Project</h1>
    <form action="newproj.php" method="post">
        <label for='projname'>Project Name:</label><br>
        <input type='text' id='projname' name='projname'><br>
        <label for="lr">Lead Researcher:</label><br>
        <input type="text" id="lr" name="lr"></input><br>
        <button type='submit'>Submit</button>
    </form>
    </div>

    <div class="selp" id="sel" style="display: none">
        <h1>View/Update Components</h1>
        <table>
            <tr>   
                <td>Part Name</td>
                <td>Quantity</td>
                <td>Stock Status</td>
            </tr>
               <?php
foreach ($componentsData as $row) {
    echo "<tr>";
    echo "<td>{$row['part_name']}</td>";
    echo "<td>{$row['total_stock']}</td>";

    if ($row['total_stock'] < 5) {
        echo "<td>Low Stock</td>";
        echo "<script>alert('{$row['part_name']} Low Stock')</script>";
    } else {
        echo "<td>In Stock</td>";
    }
    echo "</tr>";
}
?>
        </table>
        <br><br>
        <h2>Low Stocks.</h2>
        <?php
        $lowStockQuery = $conn->query("SELECT part_name, total_stock FROM components WHERE total_stock < 5");
        while ($row = mysqli_fetch_assoc($lowStockQuery)) {
            echo "<p>{$row['part_name']} — Stock: <span style=\"color: red;\">{$row['total_stock']}</span></p>";
        }
        ?>
        
    </div>

    <div class="delp" id="del" style="display: none">
        <h1>Delete Project<h1>
            <form action="del.php" method="POST">
            <label for ="delproj">Project Name: </label><br>
            <select id=delproj name="delproj">
            <?php
                $alloc = "SELECT a.alloc_id, p.project_name FROM allocations a
                JOIN projects p ON a.project_id = p.project_id";
                $allocq = $conn->query($alloc);
                $all = mysqli_fetch_all($allocq, MYSQLI_ASSOC);
                if ($all) {
                    foreach ($all as $row) {
                        echo "<option value='{$row['alloc_id']}'>{$row['project_name']}</option>";
                    }
                }
            ?>
            </select><br>
            <input type="submit"></input>
</form>
</div>

    <div class="upd" id="upd" style="display: none">
        <h1 style= "margin-bottom: 50px;">Configure Project</h1>
        <form action="configproj.php" method="post">
        <label for="comops">Component: </label><br>
            <select id="cp" name="cp">
                <?php
                foreach ($componentsData as $row) {
                    echo "<option value='{$row['comp_id']}'>{$row['part_name']}</option>";
                }
                ?>
            </select><br>
            <label for = "q">Quantity: </label><br>
            <input type="number" id="q" name="q"><br>
            <label for="pd">Project: </label><br>
             <select id="pd" name="pd">
                <?php 
                $projects = "SELECT * FROM projects";
                $pdata = $conn -> query($projects);
                $projdata = mysqli_fetch_all($pdata, MYSQLI_ASSOC);
                foreach ($projdata as $row) {
                    echo "<option value='{$row['project_id']}'>{$row['project_name']}</option>";
                }
                ?>
             </select>
            <button type="submit" style="padding: 10px 10px; margin-left: auto; margin-right: auto; display: block;">Submit</button>
        </form>
    </div>

    <div class="sidebar">
        <div id="hi">
        <a onclick="showActive('frm')"><h3 id="addtop">Add Components/Project</h3></a>
        <a onclick="showActive('sel')"><h3>View Available Components</h3></a>
        <a onclick="showActive('upd')"><h3>Update Project</h3></a>
        <a onclick="showActive('del')"><h3>Delete Project</h3></a>
    </div>
    </div>

    <script>
        function showActive(id) {
            if (id === "frm") {
                document.getElementById('sel').style.display = "none";
                document.getElementById('del').style.display = "none";
                document.getElementById('frm').style.display = "flex";
                document.getElementById('upd').style.display = "none";
            }
            else if (id === "sel") {
                document.getElementById('sel').style.display = "flex";
                document.getElementById('del').style.display = "none";
                document.getElementById('frm').style.display = "none";
                document.getElementById('upd').style.display = "none";
            }
            else if (id === "del") {
                document.getElementById('sel').style.display = "none";
                document.getElementById('del').style.display = "flex";
                document.getElementById('frm').style.display = "none";
                document.getElementById('upd').style.display = "none";
            }
            else if (id === "upd") {
                document.getElementById('sel').style.display = "none";
                document.getElementById('del').style.display = "none";
                document.getElementById('frm').style.display = "none";
                document.getElementById('upd').style.display = "flex";
            }
            
            document.getElementById(id).style.display = "flex";
        }
    </script>
</body>
</html>
