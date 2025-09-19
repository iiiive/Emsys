<?php
require_once "config.php";

$lastname = $firstname = $prelim = $midterm = $finals = "";
$lastname_err = $firstname_err = $prelim_err = $midterm_err = $finals_err = "";

if (isset($_POST["studid"]) && !empty($_POST["studid"])) {
    $studid = $_POST["studid"];
    
    $input_lastname = trim($_POST["lastname"]);
    if (empty($input_lastname)) {
        $lastname_err = "Please enter a last name.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $input_lastname)) {
        $lastname_err = "Please enter a valid last name.";
    } else {
        $lastname = $input_lastname;
    }
    
    $input_firstname = trim($_POST["firstname"]);
    if (empty($input_firstname)) {
        $firstname_err = "Please enter a first name.";     
    } else {
        $firstname = $input_firstname;
    }
    
    $input_prelim = trim($_POST["prelim"]);
    if ($input_prelim === "") {
        $prelim_err = "Please enter prelim grade.";     
    } elseif (!is_numeric($input_prelim)) {
        $prelim_err = "Please enter a valid number.";
    } else {
        $prelim = $input_prelim;
    }

    $input_midterm = trim($_POST["midterm"]);
    if ($input_midterm === "") {
        $midterm_err = "Please enter midterm grade.";     
    } elseif (!is_numeric($input_midterm)) {
        $midterm_err = "Please enter a valid number.";
    } else {
        $midterm = $input_midterm;
    }

    $input_finals = trim($_POST["finals"]);
    if ($input_finals === "") {
        $finals_err = "Please enter finals grade.";     
    } elseif (!is_numeric($input_finals)) {
        $finals_err = "Please enter a valid number.";
    } else {
        $finals = $input_finals;
    }
    
    if (empty($lastname_err) && empty($firstname_err) && empty($prelim_err) && empty($midterm_err) && empty($finals_err)) {
        $sql = "UPDATE studentrecord_tbl SET lastname=?, firstname=?, prelim=?, midterm=?, finals=? WHERE studid=?";
         
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssdddi", $param_lastname, $param_firstname, $param_prelim, $param_midterm, $param_finals, $param_studid);
            
            $param_lastname = $lastname;
            $param_firstname = $firstname;
            $param_prelim = $prelim;
            $param_midterm = $midterm;
            $param_finals = $finals;
            $param_studid = $studid;
            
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
} else {
    if (isset($_GET["studid"]) && !empty(trim($_GET["studid"]))) {
        $studid = trim($_GET["studid"]);
        
        $sql = "SELECT * FROM studentrecord_tbl WHERE studid = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $param_studid);
            $param_studid = $studid;
            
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
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .wrapper{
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
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mt-5">Update Record</h2>
                    <p>Edit the values and submit to update the student record.</p>
                    <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post">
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
                        <input type="hidden" name="studid" value="<?php echo $studid; ?>"/>
                        <input type="submit" class="btn btn-primary btn-cl" value="Submit">
                        <a href="index.php" class="btn btn-secondary ml-2">Cancel</a>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>
