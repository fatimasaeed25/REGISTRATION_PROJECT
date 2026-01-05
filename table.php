<!DOCTYPE html>
<html lang=en>
    <head>
        <style>
            html {
                background-color: rgba(255, 255, 255, 0.73);
            }
            h1 {
                text-align: center;
            }
            table{
            border-collapse: collapse;
            margin: 200px;
            margin-top: 0px;
            margin-bottom: 0px;
            }
            th,td{
            border: 2px solid rgba(0, 0, 0, 0.82);
            padding: 15px;
            }
</style>
<title>Registeration</title>
<h1> REGISTERATION USER</h1>
</head>
<body>
    <table>
        <tr>
            <th> Reg.ID </th>
            <th> First Name </th>
            <th> Last Name </th>
            <th> Date of birth </th>
            <th> EmailID </th>
            <th> Mobile Number </th>
        </tr>
    <?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "reg_project";
    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        die("CONNECTION FAILED: ". mysqli_connect_error());
    }
    else {
        $SELECT = "SELECT reg__ID, First_Name, Last_Name, Date_of_Birth, email__ID, mobile_Number FROM registration";
        $result = $conn->query($SELECT);
    }
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
    ?>
        <tr>
            <td><?php echo $row['reg__ID'];?></td>
            <td><?php echo $row['First_Name'];?></td>
            <td><?php echo $row['Last_Name'];?></td>
            <td><?php echo $row['Date_of_Birth'];?></td>
            <td><?php echo $row['email__ID'];?></td>
            <td><?php echo $row['mobile_Number'];?></td>
        </tr>
    <?php
        }
    }
    ?>
    </table>
</body>

</html>