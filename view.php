<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "school_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    die("No ID found!");
}

$id = intval($_GET['id']);

$table = "school_applications";
$id_column = "id";

$sql = "SELECT * FROM $table WHERE $id_column = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("No data found!");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Details</title>
    <style>

        body { 
            font-family: Arial; 
            background: #f4f4f4; 
            padding: 20px; 
        }

        .box { 
            background: white; 
            max-width: 700px; 
            margin: auto; 
            padding: 25px; 
            border-radius: 10px; 
            box-shadow: 0 0 10px #ccc; 
        }

        h2 { 
            color: #7b2a8a; 
            text-align: center; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }

        td { 
            padding: 12px; 
            border-bottom: 1px solid #ddd; 
        }

        td:first-child { 
            font-weight: bold; 
            background: #f9f0fb; 
            width: 35%; 
            text-transform: capitalize; 
        }
        
        .back { 
            display: inline-block; 
            margin-top: 20px; 
            background: #7b2a8a; 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 5px; 
        }

        img { 
            max-width: 200px; 
            border-radius: 5px; 
        }

    </style>

</head>
<body>

    <div class="box">
        <h2>Application Details</h2>
        <table>
            <?php foreach ($row as $column_name => $value): ?>

            <tr>
                <td><?php echo str_replace('_', ' ', $column_name); ?></td>
                <td>

                    <?php
                    if (empty($value)) {
                        echo "-";
                    }                     
                    else {
                        echo htmlspecialchars($value);
                    }
                    ?>

                </td>
            </tr>

            <?php endforeach; ?>

        </table>
        <center><a class="back" href="javascript:history.back()">← Back</a></center>

    </div>
    
</body>
</html>