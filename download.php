<?php
require_once "config.php";


$sql = "SELECT studid, lastname, firstname, prelim, midterm, finals, final_grade, GPA FROM studentrecord_tbl";
$result = mysqli_query($link, $sql);


header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=studentrecord_tbl.csv');



$output = fopen('php://output', 'w');



fputcsv($output, ['Student ID', 'Last Name', 'First Name', 'Prelim', 'Midterm', 'Finals', 'Final Grade', 'GPA']);


if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, [ 
                                    $row['studid'], 
                                    $row['lastname'],  
                                    $row['firstname'],
                                    $row['prelim'] ,
                                    $row['midterm'] ,
                                    $row['finals'] ,
                                    $row['final_grade'],
                                    $row['GPA'] ]);
    }
}


fclose($output);
mysqli_close($link);
exit;

?>

