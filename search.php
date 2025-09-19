<?php
require_once "config.php"; 

$search = "";
$results = [];

if (isset($_POST['search'])) {
    $search = trim($_POST['search']);
    $sql = "SELECT * FROM your_table WHERE column_name LIKE ?";
    if ($stmt = $conn->prepare($sql)) {
        $param = "%" . $search . "%";
        $stmt->bind_param("s", $param);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        $stmt->close();<?php
require_once "config.php";

$search = "";
$filter = isset($_GET['filter']) ? $_GET['filter'] : "";

$sql = "SELECT * FROM studentrecord_tbl";

if (!empty($filter)) {
    if ($filter == "finals82_6") {
        $sql = "SELECT * FROM studentrecord_tbl WHERE finals = 86";
    } elseif ($filter == "prelim75") {
        $sql = "SELECT * FROM studentrecord_tbl WHERE prelim = 73";
    } elseif ($filter == "orderFinal") {
        $sql = "SELECT * FROM studentrecord_tbl ORDER BY final_grade DESC, firstname ASC";
    } elseif ($filter == "finalGrade87") {
        $sql = "SELECT * FROM studentrecord_tbl WHERE final_grade >= 87";
    }

} elseif (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $sql = "SELECT * FROM studentrecord_tbl 
            WHERE studid LIKE ? 
               OR lastname LIKE ? 
               OR firstname LIKE ? 
               OR prelim LIKE ? 
               OR midterm LIKE ? 
               OR finals LIKE ? 
               OR final_grade LIKE ?";
}

if (strpos($sql, '?') !== false) {
    if ($stmt = mysqli_prepare($link, $sql)) {
        $param = "%" . $search . "%";
        mysqli_stmt_bind_param($stmt, "ssssssss", $param, $param, $param, $param, $param, $param, $param);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
} else {
    $result = mysqli_query($link, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .wrapper{
            width: 1000px;
            margin: 30px auto;
        }
        table tr td:last-child{
            width: 160px;
        }
.custom-button{
    padding-top: 0.000005rem;
    padding-bottom: 0.000005rem;
}
body {
    background-image: url("https://png.pngtree.com/background/20210716/original/pngtree-white-abstract-vector-web-background-design-picture-image_1354906.jpg");
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}
.btn-custom{
    padding-left: 2rem;
    padding-right: 2rem;
    padding-top: 0.005rem;
}
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    line-height: 1.2;
    border-radius: 0.2rem;
    height: 31px; 
}
.btn-cl{
    background-color: #134074;
    border-color: #134074;
}
.btn-cl:hover{
    background-color: #134074;
    opacity: 0.9;
}
.btn-clr{
    background-color: #7e97bdff;
    border-color: #7e97bdff;
}
.btn-clr:hover{
    background-color: #7e97bdff;
    opacity: 0.9;
    border-color: #7e97bdff;
}
.btn-clu{
    background-color: #383f64ff;
    border-color: #383f64ff;
}
.btn-clu:hover{
    background-color: #383f64ff;
    opacity: 0.9;
    border-color: #383f64ff;
}
.btn-cld{
    background-color: rgba(41, 41, 82, 1);
    border-color: rgba(41, 41, 82, 1);
}
.btn-cld:hover{
    background-color: rgba(41, 41, 82, 1);
    border-color: rgba(41, 41, 82, 1);
    opacity: 0.9;
}
.table-custom thead th {
    background-color: #0B2545 !important;
    color: #ffffff !important;
    text-align: center;
}
.table-custom tbody tr {
    background-color: #d1edf1ff !important;
}
.table-custom tbody tr:nth-child(even) {
    background-color: #d1edf1ff !important;
}
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    <div class="mt-5 mb-3 clearfix d-flex justify-content-between align-items-center">
                        <h2 class="pull-left">Student Records</h2>
                    </div>

                   <div class="d-flex justify-content-between align-items-center mb-3">
    <form method="get" class="d-flex align-items-center">
        <input type="text" name="search" 
               class="form-control form-control-sm me-2" 
               placeholder="Search..."
               value="<?php echo htmlspecialchars($search); ?>">

        <button type="submit" class="btn btn-primary btn-sm btn-cl me-2">
            Search
        </button>

        <a href="index.php" class="btn btn-secondary btn-sm d-flex align-items-center justify-content-center btn-cl me-2">
    Reset
</a>

        <div class="dropdown">
            <button class="btn btn-secondary btn-sm dropdown-toggle btn-cl" type="button" id="filterDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                Filters
            </button>
            <ul class="dropdown-menu" aria-labelledby="filterDropdown">
                <li><a class="dropdown-item" href="index.php">Show All</a></li>
                <li><a class="dropdown-item" href="index.php?filter=finals82_6">Finals = 86</a></li>
                <li><a class="dropdown-item" href="index.php?filter=prelim75">Prelim = 73</a></li>
                <li><a class="dropdown-item" href="index.php?filter=orderFinal">Order by Final Grade, First Name</a></li>
                <li><a class="dropdown-item" href="index.php?filter=finalGrade87">Final Grade ≥ 87</a></li>
                
            </ul>
        </div>
    </form>

    <a href="create.php" class="btn btn-primary btn-sm btn-cl">
        <i class="fa fa-plus"></i> Add New Student Record
    </a>
</div>

                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        echo '<table class="table table-sm table-hover table-striped table-custom">';
                            echo "<thead>";
                                echo "<tr>";
                                    echo "<th>Student ID</th>";
                                    echo "<th>Last Name</th>";
                                    echo "<th>First Name</th>";
                                    echo "<th>Prelim Grade</th>";
                                    echo "<th>Midterm Grade</th>";
                                    echo "<th>Finals Grade</th>";
                                    echo "<th>Final Grade</th>";
                                    echo "<th> GPA </th>"
                                    echo "<th>Options</th>";
                                echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";
                            while ($row = mysqli_fetch_array($result)) {
                                echo "<tr>";
                                    echo "<td>" . $row['studid'] . "</td>";
                                    echo "<td>" . $row['lastname'] . "</td>";
                                    echo "<td>" . $row['firstname'] . "</td>";
                                    echo "<td>" . $row['prelim'] . "</td>";
                                    echo "<td>" . $row['midterm'] . "</td>";
                                    echo "<td>" . $row['finals'] . "</td>";
                                    echo "<td>" . $row['final_grade'] . "</td>";
                                    echo "<td>" . $row['GPA'] . "</td>";
                                    echo "<td>";
                                        echo '<a href="read.php?studid='. $row['studid'] .'" class="btn btn-info btn-sm btn-clr mr-1" title="Read"><i class="fa fa-eye"></i></a>';
                                        echo '<a href="update.php?studid='. $row['studid'] .'" class="btn btn-warning btn-sm btn-clu mr-1" title="Update"><i class="fa fa-pencil"></i></a>';
                                        echo '<a href="delete.php?studid='. $row['studid'] .'" class="btn btn-danger btn-sm btn-cld" title="Delete"><i class="fa fa-trash"></i></a>';
                                    echo "</td>";
                                echo "</tr>";
                            }
                            echo "</tbody>";                            
                        echo "</table>";
                        mysqli_free_result($result);
                    } else {
                        echo '<div class="alert alert-danger"><em>No records were found.</em></div>';
                    }

                    mysqli_close($link);
                    ?>
                </div>
            </div>        
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

    }
}

$conn->close();
?>

<form method="post">
    <input type="text" name="search" placeholder="Search here..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<?php if (!empty($results)): ?>
    <h3>Search Results:</h3>
    <ul>
        <?php foreach ($results as $row): ?>
            <li><?php echo htmlspecialchars($row['column_name']); ?></li>
        <?php endforeach; ?>
    </ul>
<?php elseif (isset($_POST['search'])): ?>
    <p>No results found.</p>
<?php endif; ?>
