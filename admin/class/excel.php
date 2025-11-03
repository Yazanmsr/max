<?php
/** Set default timezone (will throw a notice otherwise) */
date_default_timezone_set('Asia/Kolkata');

// include PHPExcel
require('excel/PHPExcel.php');

// create new PHPExcel object
$objPHPExcel = new PHPExcel;

// set default font
$objPHPExcel->getDefaultStyle()->getFont()->setName('Calibri');

// set default font size
$objPHPExcel->getDefaultStyle()->getFont()->setSize(10);

// create the writer
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, "Excel2007");



/**

 * Define currency and number format.

 */
// currency format, € with < 0 being in red color
$currencyFormat = '#,#0.## \€;[Red]-#,#0.## \€';

// number format, with thousands separator and two decimal points.
$numberFormat = '#,#0.##;[Red]-#,#0.##';



// writer already created the first sheet for us, let's get it
$objSheet = $objPHPExcel->getActiveSheet();

// rename the sheet
$objSheet->setTitle('Subscibed Emails');



// let's bold and size the header font and write the header
// as you can see, we can specify a range of cells, like here: cells from A1 to A4
$objSheet->getStyle('A1:C1')->getFont()->setBold(true)->setSize(12);



// write header

$objSheet->getCell('A1')->setValue('ID');
$objSheet->getCell('B1')->setValue('Date');
$objSheet->getCell('C1')->setValue('Email');


// we could get this data from database, but here we are writing for simplicity

    function fetchAllEmail() {
        require_once 'database.php';
        $database = new database();
        $database->performQuery("select * from email_subs ORDER BY id DESC");
        $result = $database->fetchAll();
        return !empty($result) ? $result : FALSE;
    }

$emailSet = fetchAllEmail();
if ($emailSet) {
    $i = 1;
    $c = 1;
    foreach ($emailSet as $row) {
        $c++;
        $objSheet->getCell('A' . $c)->setValue($i++);
        $objSheet->getCell('B' . $c)->setValue($row['date']);
        $objSheet->getCell('C' . $c)->setValue($row['email_sub']);
    }
}



// autosize the columns
$objSheet->getColumnDimension('A')->setAutoSize(true);
$objSheet->getColumnDimension('B')->setAutoSize(true);
$objSheet->getColumnDimension('C')->setAutoSize(true);


$file_name = date("d-m-Y").'-email';
//Setting the header type
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$file_name.'.xlsx"');
header('Cache-Control: max-age=0');

$objWriter->save('php://output');
//$objWriter->save($file_name.'.xlsx');



if (isset($_POST['excel_email'])) {

    $emailM = new subscribe();
    $emailSet = $emailM->fetchAllEmail();
    if ($emailSet) {
        $output = '<table>
                    <tr>
                    <th>Id</th>
                        <th>Date</th>
                        <th>Email</th>
                    </tr>';
        $i = 1;
        foreach ($emailSet as $row) {
            $output.= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $row['date'] . '</td>
                                <td>' . $row['email_sub'] . '</td>
                                </tr>';
        }
        $output.= '</table>';
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=email-subscribed.xls");
        header("Pragma: no-cache");
        header("Expires: 0");
        echo $output;
    }
}
if (isset($_POST['excel_mobile'])) {

    $mobileM = new subscribe();
    $mobileSet = $mobileM->fetchAllMobile();
    if ($mobileSet) {
        $output = '<table>
                    <tr>
                    <th>Id</th>
                        <th>Date</th>
                        <th>Email</th>
                    </tr>';
        $i = 1;
        foreach ($mobileSet as $row) {
            $output.= '<tr>
                                <td>' . $i++ . '</td>
                                <td>' . $row['date'] . '</td>
                                <td>' . $row['mobile_num'] . '</td>
                                </tr>';
        }
        $output.= '</table>';
        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename=mobile-subscribed.xls");
        header("Pragma: no-cache");
        header("Expires: 0");
        echo $output;
    }
}

