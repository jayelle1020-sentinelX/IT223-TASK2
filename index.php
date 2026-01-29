<?php
include 'database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 50px auto;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f10505;
            color: white;
        }
    </style>
</head>
<body>
    
<h2 style="text-align:center;">User Table</h2>

<table>
    <tr>
        <th>ID</th>
        <th>NAME</th>
        <th>EMAIL</th>
        <th>PASSWORD</th>
        <th>CONTACT</th>
        <th>GENDER</th>
    </tr> 
    
    <?php
		$sql = "SELECT 
			id as id, 
			name as name, 
			email as email, 
			password as password, 
			contact as contact, 
			gender as gender 
			FROM usertbl";
		$result = mysqli_query($conn, $sql); 

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['password']}</td>
                <td>{$row['contact']}</td>
                <td>{$row['gender']}</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No records found</td></tr>";
    }
    ?>
</table>
</body>
</html>

<?php
mysqli_close($conn);
?>