<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $admission = trim($_POST["admission"] ?? "");
    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? ""); 
    $gender = trim($_POST["gender"] ?? "");
    $hostel = trim($_POST["hostel"] ?? "");
    $room = trim($_POST["room"] ?? "");

    if (
        empty($admission) || empty($fullname) || empty($email) || empty($gender) || empty($hostel) || empty($room)){
            die("Error:All fields are required.");
        }
    if(!in_array($gender, ["Male", "Female"], true)) {

        die("Error: Invalid gender.");
    }

    if(!in_array($hostel, ["Hostel A", "Hostel B", "Hostel C"], true)) {
        die("Error: Invalid Hostel selected.");
    }

    if(!in_array($room, ["Single", "Double", "Shared"], true)) {
        die("Error: Invalid room type.");
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        die("Error: Invalid email address.");
    }

    require_once "db_connect.php";

    $sql = "INSERT INTO hostel_booking
    (admission, fullname, email, gender, hostel, room)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssss",
        $admission,
        $fullname,
        $email,
        $gender,
        $hostel,
        $room
    );
    if ($stmt->execute()) {
        echo "<h2>Booking Saved Successfully!</h2>";
    }else {
        die("Error saving booking:" . $stmt->error);
    }

    $stmt->close();
    $conn->close();
    
    echo "<h2>Booking Details Received!</h2>";
    echo "Admission Number;" .htmlspecialchars($admission) ."<br>";
    echo "Full Name;" .htmlspecialchars($fullname) ."<br>";
    echo "Email;" .htmlspecialchars($email) ."<br>";
    echo "Gender;" .htmlspecialchars($gender) ."<br>";
    echo "Hostel;" .htmlspecialchars($hostel) ."<br>";
    echo "Room;" .htmlspecialchars($room) ."<br>";
    /*echo "Admission Number: " .$admission ."<br>";
    echo "Full Name: " .$fullname ."<br>";
    echo "Email Address: " .$email ."<br>";
    echo "Gender: " .$gender ."<br>";
    echo "Hostel: " .$hostel ."<br>";
    echo "Room Type: " .$room ."<br>";*/

}else {
    echo"Please submit the booking form first.";
}

?>