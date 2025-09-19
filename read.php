<?php
if (isset($_GET["studid"]) && !empty(trim($_GET["studid"]))) {
    require_once "config.php";
    
    $sql = "SELECT * FROM studentrecord_tbl WHERE studid = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_studid);
        $param_studid = trim($_GET["studid"]);
        
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                $lastname = $row["lastname"];
                $firstname = $row["firstname"];
                $prelim = $row["prelim"];
                $midterm = $row["midterm"];
                $finals = $row["finals"];
            } else {
                header("location: error.php");
                exit();
            }
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($link);
} else {
    header("location: error.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .wrapper {
            width: 600px;
            margin: 0 auto;
        }
        body {
            background-image: url("https://png.pngtree.com/background/20210716/original/pngtree-white-abstract-vector-web-background-design-picture-image_1354906.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .btn-cl {
            background-color: #134074;
            border-color: #134074;
        }
        .btn-cl:hover {
            background-color: #134074;
            border-color: #134074;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="mt-5 mb-3">View Record</h1>
                    <div class="form-group">
                        <label>Last Name</label>
                        <p><b><?php echo $row["lastname"]; ?></b></p>
                    </div>
                    <div class="form-group">
                        <label>First Name</label>
                        <p><b><?php echo $row["firstname"]; ?></b></p>
                    </div>
                    <div class="form-group">
                        <label>Prelim Grade</label>
                        <p><b><?php echo $row["prelim"]; ?></b></p>
                    </div>
                    <div class="form-group">
                        <label>Midterm Grade</label>
                        <p><b><?php echo $row["midterm"]; ?></b></p>
                    </div>
                    <div class="form-group">
                        <label>Finals Grade</label>
                        <p><b><?php echo $row["finals"]; ?></b></p>
                    </div>
                    <p><a href="index.php" class="btn btn-primary btn-cl">Back</a></p>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>
