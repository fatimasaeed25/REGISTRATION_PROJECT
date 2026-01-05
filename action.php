<?php
$firstname = $_POST["a"];
$lastname = $_POST["b"];
$dateofbirth = $_POST["c"];
$email = $_POST["d"];
$mobile = $_POST["e"];
$host = "localhost";
$user = "root";
$password = "";
$database = "reg_project";
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("CONNECTION FAILED: ". mysqli_connect_error());
}
else {
    $SELECT = "SELECT email__ID, mobile_Number FROM registration WHERE email__ID=? OR mobile_Number=? LIMIT 1";
    $INSERT = "INSERT INTO registration (First_Name, Last_Name, Date_of_Birth, email__ID, mobile_Number) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($SELECT);
    $stmt->bind_param("ss", $email, $mobile);
    $stmt->execute();
    $stmt->store_result();
    $rnum = $stmt->num_rows;
    if ($rnum == 0) {
        $stmt->close();
        $stmt = $conn->prepare($INSERT);
        $stmt->bind_param("sssss", $firstname, $lastname, $dateofbirth, $email, $mobile) ;
        $stmt->execute();
        echo "SUBMITTED SUCCESSFULLLY";
    }
    else {
        echo "THIS EMAIL OR MOBILE NUMBER IS ALREADY REGISTERED";
    }
    $stmt->close();
    $conn->close();
}
?>