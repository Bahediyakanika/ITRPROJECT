<?php
$conn = mysqli_connect("localhost", "root", "", "scholarshipportal");

if (!$conn) {
  die("Connection failed: ".mysqli_connect_error());
}

$fname = $_POST['fname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$address = $_POST['address'];
$cinstitution = $_POST['CInstitution'];
$gpa = $_POST['GPA'];
$fstudy = $_POST['FStudy'];
$egraduation = $_POST['EGraduation'];
$selection = $_POST['selection'];
$pamount = $_POST['pamount'];
$statement = $_POST['Statement'];

$transcript_name = $_FILES['Transcript']['name'];
$transcript_tmp = $_FILES['Transcript']['tmp_name'];
$transcript_path = "uploads/" . $transcript_name;

$otherdoc_name = $_FILES['otherdoc']['name'];
$otherdoc_tmp = $_FILES['otherdoc']['tmp_name'];
$otherdoc_path = "uploads/" . $otherdoc_name;

move_uploaded_file($transcript_tmp, $transcript_path);
move_uploaded_file($otherdoc_tmp, $otherdoc_path);

$sql = "INSERT INTO applications (fname, email, phone, dob, address, CInstitution, GPA, FStudy, EGraduation, selection, pamount, Statement, Transcript, otherdoc) VALUES ('$fname', '$email', '$phone', '$dob', '$address', '$cinstitution', '$gpa', '$fstudy', '$egraduation', '$selection', '$pamount', '$statement', '$transcript_path', '$otherdoc_path')";

if (mysqli_query($conn, $sql)) {
    echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Submitted</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: "success",
                    title: "Submitted!",
                    text: "Application submitted successfully!"
                }).then(() => {
                    window.location.href = "sch_details.html";
                });
            </script>
        </body>
        </html>';
} else {
  echo "Error: " .mysqli_error($conn);
}

mysqli_close($conn);
?>