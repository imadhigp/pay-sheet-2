

<?php
$conn = new mysqli("localhost", "root", "", "payroll");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 1. Fetch all columns and categorize them
$columns = [];
$additions = [];
$deductions = [];
$none_cols = [];

$res = $conn->query("SELECT id, column_name, column_type FROM payroll_columns ORDER BY id ASC");
$index = 0;
while ($row = $res->fetch_assoc()) {
    $col_info = ['name' => $row['column_name'], 'index' => $index];
    $columns[] = $col_info;
    
    if ($row['column_type'] == 'addition') {
        $additions[] = $col_info;
    } elseif ($row['column_type'] == 'deduction') {
        $deductions[] = $col_info;
    } else {
        $none_cols[] = $col_info;
    }
    $index++;
}
$res = $conn->query("SELECT id, column_name, column_type FROM payroll_columns ORDER BY id ASC");
$none_cols = [];
$additions = [];
$deductions = [];
$index = 0;

while ($row = $res->fetch_assoc()) {
    $col_info = ['name' => $row['column_name'], 'index' => $index];
    if ($row['column_type'] == 'addition') { $additions[] = $col_info; }
    elseif ($row['column_type'] == 'deduction') { $deductions[] = $col_info; }
    else { $none_cols[] = $col_info; }
    $index++;
}

$dataResult = $conn->query("SELECT row_data FROM payroll_data_json");

// Define which columns are "Main Info" so they don't repeat in the loop later

// $main_info_names = ['Employee No', 'Employee Name', 'Designation', 'EPF No' , 'NIC', 'Acc:', 'Month', 'Bank', 'Branch', 'Status','Bank Account No', 'EPF Company', 'EPF Member No.', 'EPF Employer', 'ETF (3%)',];
$main_info_names = [
'Employee No',
'EPF Member No.',
'NIC Number',
'Employee Name',
'Bank Account No.',
'Bank',
'Branch',
'Month',
'Status',
'Company',
'Job Category',
'Net Salary',

'Basic Salary',
'BR I',
'BR II',
'Attendance Incentive',
'Off Day Payment',
'Performance Incentive',
'Consultancy Fee',
'Poyaday Payment',
'Salary Adjustments',
'Standard OT Payment',
'Statutory Day Payment',
'Sunday Payment',
'Traveling Incentive',
'Accommodation Allowances',
'Vehicle Allowance',

'EPF 8%',
'Customer Complaints',
'IOU Unsetteled Deduction',
'Late Attendance Dedution',
'Nopay Deduction',
'Over Usage - Phone Bill /Fuel',
'Salary Adjustment',
'Salary Advance',
'Contingency Deposit',
'Welfare Fund',
'Late Attendance Fine',
'Loan/Advance',
'PAYE -',
'Short Leave Fine',
'Total Deductions'
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generated Payslips</title>
    <style>
        /* CSS from your pay-slip1.html template */
        @media print { .page-break { page-break-after: always; } }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .payslip { width: 10.2cm; min-height: 24cm; background: #ffffff; border: 1px solid #ccc; box-sizing: border-box; }
        .header { text-align: center; margin-bottom: 10px; scale: 0.8; }
        .section { margin-top: 10px;   padding-bottom: 5px; padding-left: 10px; padding-right: 10px; }
        .section h4 { margin: 5px 0; text-transform: uppercase; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { text-align: left; font-size: 10px; padding: 3px 0; }
        .right { text-align: right; }
        .footer { font-size: 10px; margin-top: 20px; text-align: center; }
        .wrapper{
            display: flex;
            flex-wrap: wrap;
        }
        .p{
          margin: 5px 0; text-transform: uppercase; font-size: 11px; 
        }
    </style>
</head>
<body>

<div class="wrapper">

 


    <?php

    // Helper function
    function getVal($name, $none_cols, $rowData) {
        foreach ($none_cols as $c) {
            if (trim($c['name']) == $name) {
                return $rowData[$c['index']] ?? '';
            }
        }
        return '';
    }
    ?>
    
    <?php 
    $count = 0;
    while ($row = $dataResult->fetch_assoc()): 
        $rowData = json_decode($row['row_data'], true);
    ?>

    <div class="payslip">
        <div class="header">
        <IMG src="glitz-logo.jpg" alt="COMPANYLogo" style="width: 80px; height: auto;float:left;" >
            <h2 style="float:center ;"><?php echo getVal('EPF Company', $none_cols, $rowData); ?></h2>
            <p style="font-size:11px;float:center ;">280/1 A, Batagolla Road, Yakkala
                <p style="font-size:11px;float:center ;">Gampaha, Sri Lanka</p>
            <hr style=" border-bottom: 1px solid #000;float:center ;">
            <p>Pay Slip - January 2026</p>
        </div>
        
        <!-- Earnings -->
<div class="section">
<table>

<?php
$totalAdd =
    getVal('Basic Salary', $none_cols, $rowData) +
    getVal('BR I', $none_cols, $rowData) +
    getVal('BR II', $none_cols, $rowData) +
    getVal('Attendance Incentive', $none_cols, $rowData) +
    getVal('Off Day Payment', $none_cols, $rowData) +
    getVal('Performance Incentive', $none_cols, $rowData) +
    getVal('Consultancy Fee', $none_cols, $rowData) +
    getVal('Poyaday Payment', $none_cols, $rowData) +
    getVal('Salary Adjustments', $none_cols, $rowData) +
    getVal('Standard OT Payment', $none_cols, $rowData) +
    getVal('Statutory Day Payment', $none_cols, $rowData) +
    getVal('Sunday Payment', $none_cols, $rowData) +
    getVal('Traveling Incentive', $none_cols, $rowData) +
    getVal('Accommodation Allowances', $none_cols, $rowData) +
    getVal('Vehicle Allowance', $none_cols, $rowData);
?>

<tr><td>Basic Salary</td><td class="right"><?php echo getVal('Basic Salary', $none_cols, $rowData); ?></td></tr>
<tr><td>BR I</td><td class="right"><?php echo getVal('BR I', $none_cols, $rowData); ?></td></tr>
<tr><td>BR II</td><td class="right"><?php echo getVal('BR II', $none_cols, $rowData); ?></td></tr>
<tr><td>Attendance Incentive</td><td class="right"><?php echo getVal('Attendance Incentive', $none_cols, $rowData); ?></td></tr>
<tr><td>Off Day Payment</td><td class="right"><?php echo getVal('Off Day Payment', $none_cols, $rowData); ?></td></tr>
<tr><td>Performance Incentive</td><td class="right"><?php echo getVal('Performance Incentive', $none_cols, $rowData); ?></td></tr>
<tr><td>Consultancy Fee</td><td class="right"><?php echo getVal('Consultancy Fee', $none_cols, $rowData); ?></td></tr>
<tr><td>Poyaday Payment</td><td class="right"><?php echo getVal('Poyaday Payment', $none_cols, $rowData); ?></td></tr>
<tr><td>Salary Adjustments</td><td class="right"><?php echo getVal('Salary Adjustments', $none_cols, $rowData); ?></td></tr>
<tr><td>Standard OT Payment</td><td class="right"><?php echo getVal('Standard OT Payment', $none_cols, $rowData); ?></td></tr>
<tr><td>Statutory Day Payment</td><td class="right"><?php echo getVal('Statutory Day Payment', $none_cols, $rowData); ?></td></tr>
<tr><td>Sunday Payment</td><td class="right"><?php echo getVal('Sunday Payment', $none_cols, $rowData); ?></td></tr>
<tr><td>Traveling Incentive</td><td class="right"><?php echo getVal('Traveling Incentive', $none_cols, $rowData); ?></td></tr>
<tr><td>Accommodation Allowances</td><td class="right"><?php echo getVal('Accommodation Allowances', $none_cols, $rowData); ?></td></tr>
<tr><td>Vehicle Allowance</td><td class="right"><?php echo getVal('Vehicle Allowance', $none_cols, $rowData); ?></td></tr>

<tr>
<th>Total Earnings</th>
<th class="right"><?php echo number_format($totalAdd,2); ?></th>
</tr>

</table>
</div>


<!-- Deductions -->
<div class="section">
<h5>Deductions</h5>
<table>

<?php
$totalDed =
    getVal('EPF 8%', $none_cols, $rowData) +
    getVal('Customer Complaints', $none_cols, $rowData) +
    getVal('IOU Unsetteled Deduction', $none_cols, $rowData) +
    getVal('Late Attendance Dedution', $none_cols, $rowData) +
    getVal('Nopay Deduction', $none_cols, $rowData) +
    getVal('Over Usage - Phone Bill /Fuel', $none_cols, $rowData) +
    getVal('Salary Adjustment', $none_cols, $rowData) +
    getVal('Salary Advance', $none_cols, $rowData) +
    getVal('Contingency Deposit', $none_cols, $rowData) +
    getVal('Welfare Fund', $none_cols, $rowData) +
    getVal('Late Attendance Fine', $none_cols, $rowData) +
    getVal('Loan/Advance', $none_cols, $rowData) +
    getVal('PAYE', $none_cols, $rowData) +
    getVal('Short Leave Fine', $none_cols, $rowData);
?>

<tr><td>EPF 8%</td><td class="right"><?php echo getVal('EPF 8%', $none_cols, $rowData); ?></td></tr>
<tr><td>Customer Complaints</td><td class="right"><?php echo getVal('Customer Complaints', $none_cols, $rowData); ?></td></tr>
<tr><td>IOU Unsetteled Deduction</td><td class="right"><?php echo getVal('IOU Unsetteled Deduction', $none_cols, $rowData); ?></td></tr>
<tr><td>Late Attendance Dedution</td><td class="right"><?php echo getVal('Late Attendance Dedution', $none_cols, $rowData); ?></td></tr>
<tr><td>Nopay Deduction</td><td class="right"><?php echo getVal('Nopay Deduction', $none_cols, $rowData); ?></td></tr>
<tr><td>Over Usage - Phone Bill /Fuel</td><td class="right"><?php echo getVal('Over Usage - Phone Bill /Fuel', $none_cols, $rowData); ?></td></tr>
<tr><td>Salary Adjustment</td><td class="right"><?php echo getVal('Salary Adjustment', $none_cols, $rowData); ?></td></tr>
<tr><td>Salary Advance</td><td class="right"><?php echo getVal('Salary Advance', $none_cols, $rowData); ?></td></tr>
<tr><td>Contingency Deposit</td><td class="right"><?php echo getVal('Contingency Deposit', $none_cols, $rowData); ?></td></tr>
<tr><td>Welfare Fund</td><td class="right"><?php echo getVal('Welfare Fund', $none_cols, $rowData); ?></td></tr>
<tr><td>Late Attendance Fine</td><td class="right"><?php echo getVal('Late Attendance Fine', $none_cols, $rowData); ?></td></tr>
<tr><td>Loan/Advance</td><td class="right"><?php echo getVal('Loan/Advance', $none_cols, $rowData); ?></td></tr>
<tr><td>PAYE</td><td class="right"><?php echo getVal('PAYE', $none_cols, $rowData); ?></td></tr>
<tr><td>Short Leave Fine</td><td class="right"><?php echo getVal('Short Leave Fine', $none_cols, $rowData); ?></td></tr>

<tr>
<th>Total Deductions</th>
<th class="right"><?php echo number_format($totalDed,2); ?></th>
</tr>

<tr>
<th>Net Salary</th>
<th class="right"><?php echo number_format($totalAdd - $totalDed,2); ?></th>
</tr>

</table>
</div>
        <div class="section">
            <table>
                <tr>
                    <td><strong>Net Salary</strong></td>
                    <td class="right"><strong><?php echo getVal('Net Salary', $none_cols, $rowData); ?></strong></td>
                </tr>
            </table>
            
        </div>


        <div>

       



        <div style="padding-left: 10px; padding-right: 10px; font-size: 11px;">
            <br>
             <p> EPF Employer: ................................</p>
            <p>  ETF (3%): ....................................</p>
            <br>
        </div>

        <div style=" padding-left: 10px; padding-right: 10px;"><table><tr>
            <td><center>.......................................</center></td>
            <td><center>.......................................</center></td>
                </tr>

            <tr>
            <td><center>Date</center></td>
            <td><center>Signature</center></td>
            </tr>
            </table>
        
                </div>

        <div class="footer">
            <p>Printed on <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
    


    <?php
    $count++;

    if ($count % 2 == 0) {
        echo '<div class="page-break"></div>';
    }
    ?>

    <?php endwhile; ?>
 </div>

</body>
</html>