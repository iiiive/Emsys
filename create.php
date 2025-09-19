<?php
require_once "config.php"; 

$lastname = $firstname = $prelim = $midterm = $finals = $final_grade = "";
$lastname_err = $firstname_err = $prelim_err = $midterm_err = $finals_err = $final_grade_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_lastname = trim($_POST["lastname"]);
    if (empty($input_lastname)) {
        $lastname_err = "Please enter the last name.";
    } elseif (!filter_var($input_lastname, FILTER_VALIDATE_REGEXP, ["options" => ["regexp" => "/^[a-zA-Z\s]+$/"]])) {
        $lastname_err = "Please enter a valid last name.";
    } else {
        $lastname = $input_lastname;
    }

    $input_firstname = trim($_POST["firstname"]);
    if (empty($input_firstname)) {
        $firstname_err = "Please enter the first name.";     
    } else {
        $firstname = $input_firstname;
    }

    $input_prelim = trim($_POST["prelim"]);
    if (empty($input_prelim)) {
        $prelim_err = "Please enter the prelim grade.";     
    } elseif (!is_numeric($input_prelim)) {
        $prelim_err = "Please enter a valid prelim grade.";
    } else {
        $prelim = $input_prelim;
    }

    $input_midterm = trim($_POST["midterm"]);
    if (empty($input_midterm)) {
        $midterm_err = "Please enter a midterm grade.";
    } elseif (!is_numeric($input_midterm)) {
        $midterm_err = "Please enter a midterm grade.";
    } else {
        $midterm = $input_midterm;
    }

    $input_finals = trim($_POST["finals"]);
    if (empty($input_finals)) {
        $finals_err = "Please enter a finals grade.";
    } elseif (!is_numeric($input_finals)) {
        $finals_err = "Please enter a valid finals grade.";
    } else {
        $finals = $input_finals;
    }

    if (empty($lastname_err) && empty($firstname_err) && empty($prelim_err) && empty($midterm_err) && empty($finals_err)) {
        $sql = "INSERT INTO studentrecord_tbl (lastname, firstname, prelim, midterm, finals) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssddd", $param_lastname, $param_firstname, $param_prelim, $param_midterm, $param_finals);
            $param_lastname = $lastname;
            $param_firstname = $firstname;
            $param_prelim = $prelim;
            $param_midterm = $midterm;
            $param_finals = $finals;

            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php");
                exit();
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Record</title>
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
                    <h2 class="mt-5">Create Record</h2>
                    <p>Please fill this form and submit to add student record to the database.</p>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="lastname" class="form-control <?php echo (!empty($lastname_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $lastname; ?>">
                            <span class="invalid-feedback"><?php echo $lastname_err;?></span>
                        </div>
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="firstname" class="form-control <?php echo (!empty($firstname_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $firstname; ?>">
                            <span class="invalid-feedback"><?php echo $firstname_err;?></span>
                        </div>
                        <div class="form-group">
                            <label>Prelim Grade</label>
                            <input type="text" name="prelim" class="form-control <?php echo (!empty($prelim_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $prelim; ?>">
                            <span class="invalid-feedback"><?php echo $prelim_err;?></span>
                        </div>
                        <div class="form-group">
                            <label>Midterm Grade</label>
                            <input type="text" name="midterm" class="form-control <?php echo (!empty($midterm_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $midterm; ?>">
                            <span class="invalid-feedback"><?php echo $midterm_err;?></span>
                        </div>
                        <div class="form-group">
                            <label>Finals Grade</label>
                            <input type="text" name="finals" class="form-control <?php echo (!empty($finals_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $finals; ?>">
                            <span class="invalid-feedback"><?php echo $finals_err;?></span>
                        </div>
                        <input type="submit" class="btn btn-primary btn-cl" value="Submit">
                        <a href="index.php" class="btn btn-secondary btn-cl ml-2">Cancel</a>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>

