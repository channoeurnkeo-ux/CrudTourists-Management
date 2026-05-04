<?php
//name of file is edit.php
include 'connect-database.php'; //load connection from file
date_default_timezone_set("Asia/Phnom_Penh");
$id = ""; $name = ""; $gender = ""; $email = "";
$phone = ""; $country = ""; $errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    //GET Method: [Edit take data to display in textbox]
    //Get value from get method - 
    if (!isset($_GET["id"])) { //if no value return to index
        header("location: index-tourists.php");
        exit;
    }

    $id = $_GET["id"];
    $sql = "SELECT * FROM tourists WHERE tourist_id = $id";
    $record = $conn->query($sql);
    $row = $record->fetch_assoc(); //$row is Associative Array
    if (!$row) { //if no row return to index
        header("location: index-tourists.php");
        exit;
    }

    $name = $row["tourist_name"];
    $gender = $row["gender"];
    $email = $row["email"];
    $phone = $row["phone"];
    $country = $row["country"];
} else {
    // POST: Update data to database
    //Get value from controls of form
    $name = $_POST["ctr_name"];
    $gender = $_POST["ctr_gender"];
    $email = $_POST["ctr_email"];
    $phone = $_POST["ctr_phone"];
    $country = $_POST["ctr_country"];
    $id = $_POST["ctr_id"];
    $update_at = date('Y-m-d H:i:s'); //get current datetime

    //update data to database
    $sql = "UPDATE tourists SET tourist_name='$name', gender='$gender', 
            email='$email', phone='$phone', country='$country', 
            update_at='$update_at' WHERE tourist_id=$id";
    
    $is_updated = $conn->query($sql);
    //check if is not updated
    if (!$is_updated) {
        die("Invalid query" . $conn->error);
    }
    $successMessage = "Data updated";
    //redirect to index.php
    header("location: index-tourists.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Tourist</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <main class="container my-5">
        <h2>Update Tourist</h2>
        <?php
        if (!empty($errorMessage)) {
            echo "
            <div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>$errorMessage</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        }
        ?>
        <form method="POST">
            <input type="text" name="ctr_id" hidden value="<?php echo $id ?>">
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="ctr_name" value="<?php echo $name ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Gender</label>
                <div class="col-sm-6">
                    <select class="form-control" name="ctr_gender" required>
                        <option value="" disabled selected>Select Gender</option>
                        <option value="Male" <?php echo ($gender == "Male") ? "selected" : ""; ?>>Male</option>
                        <option value="Female" <?php echo ($gender == "Female") ? "selected" : ""; ?>>Female</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-6">
                    <input type="email" class="form-control" name="ctr_email" value="<?php echo $email ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Phone</label>
                <div class="col-sm-6">
                    <input type="tel" class="form-control" name="ctr_phone" value="<?php echo $phone ?>">
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Country</label>
                <div class="col-sm-6">
                    <input type="text" class="form-control" name="ctr_country" value="<?php echo $country ?>">
                </div>
            </div>

            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-3 d-grid">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                <div class="col-sm-3 d-grid">
                    <a class="btn btn-outline-primary" href="index.php" role="button">Canel</a>
                </div>
            </div>
        </form>
    </main>
</body>
</html>