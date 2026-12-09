<?php
// Include the main TCPDF library (search for installation path).
require_once('TCPDF-main/tcpdf.php');

// Extend TCPF with custom functions
class MYPDF extends TCPDF {

    // Load table data from file
    public function LoadData($start_date, $end_date) {
        // Read file lines
        include 'connection.php';

        // Prepare the query with date filtering
        $query = "SELECT ordt.order_id, ordt.order_date, ordt.user_id, 
                ordt.total_amt, pt.payment_id, pt.payment_method, pt.payment_date, pt.payment_status, pt.order_status
                FROM order_table ordt
                JOIN payment_table pt ON ordt.order_id = pt.order_id
                WHERE ordt.order_date BETWEEN ? AND ?";
        
        // Prepare and execute the statement
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $data = $stmt->get_result();
        
        return $data;
    }

    // Colored table
    public function ColoredTable($header, $data) {
        // Colors, line width and bold font
        $this->SetFillColor(190, 153, 129); 
        $this->SetTextColor(255);
        $this->SetDrawColor(128, 0, 0);
        $this->SetLineWidth(0.3);
        $this->SetFont('', 'B');
        
        // Header
        $w = array(23, 21, 37, 45, 28, 45, 40, 30);
        $num_headers = count($header);
        for($i = 0; $i < $num_headers; ++$i) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $this->Ln();
        
        
        // Color and font restoration
        $this->SetFillColor(222, 204, 192);
        $this->SetTextColor(0);
        $this->SetFont('');
        
        // Data
        $fill = 0;
        foreach($data as $row) {
            $this->Cell($w[0], 6, $row['order_id'], 'LR', 0, 'L', $fill);
            $this->Cell($w[1], 6, $row['user_id'], 'LR', 0, 'L', $fill);
            $this->Cell($w[2], 6, $row['total_amt'], 'LR', 0, 'L', $fill);
            $this->Cell($w[3], 6, $row['order_date'], 'LR', 0, 'L', $fill);
            $this->Cell($w[4], 6, $row['payment_id'], 'LR', 0, 'L', $fill);
            $this->Cell($w[5], 6, $row['payment_date'], 'LR', 0, 'L', $fill);
            $this->Cell($w[6], 6, $row['payment_status'], 'LR', 0, 'L', $fill);
            $this->Cell($w[7], 6, $row['order_status'], 'LR', 0, 'L', $fill);
            $this->Ln();
            $fill = !$fill;
        }
        $this->Cell(array_sum($w), 0, '', 'T');
    }
}

// Fetch the form data
$name = $_GET['id1']; // This is your report title, e.g., "Orders June - July 2024"
$start_date = $_GET['start_date'];
$end_date = $_GET['end_date'];

// Create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Your Company');
$pdf->SetTitle($name);
$pdf->SetSubject('Report');
$pdf->SetKeywords('TCPDF, PDF, report, orders');

// Set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, $name, PDF_HEADER_STRING);

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', 14));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', 10));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Set font for the title
$pdf->SetFont('helvetica', 'B', 16);

// Add a page
$pdf->AddPage();

// Set the report generation date to the current date and time
$reportDate = date('jS F Y h:i A');
$pdf->Cell(0, 10, 'Report generated on: ' . $reportDate, 0, 1, 'C');
$pdf->Ln(10); // Add some space after the title

// **Set the table title**
$pdf->Cell(0, 10, $name, 0, 1, 'C');
$pdf->Ln(5); // Add some space after the table title

// Column titles (ensure these match your actual database columns)
$header = array('Order Id', 'User ID', 'Total Amount', 'Order Date', 'Payment ID', 'Payment Date', 'Payment Status', 'Order Status');

// Set font for the table data
$pdf->SetFont('helvetica', '', 10);

// Data loading
$data = $pdf->LoadData($start_date, $end_date);

// Print colored table
$pdf->ColoredTable($header, $data);

// Close and output PDF document
$pdf->Output('report.pdf', 'I');

?>
