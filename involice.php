<?php
// Include the main TCPDF library (search for installation path).
require_once('TCPDF-main/tcpdf.php');

// Extend TCPDF with custom functions
class MYPDF extends TCPDF {

    // Load order data from the database
    public function LoadOrderData($order_id) {
        include 'connection.php';

        // Query to get the order details
        $order_query = "SELECT ordt.order_id, ordt.order_date, ordt.user_id, 
                ordt.total_amt, pt.payment_id, pt.payment_method, pt.payment_date, pt.payment_status, pt.order_status,
                umt.user_fname, umt.user_lname, umt.user_email_id
                FROM order_table ordt
                JOIN payment_table pt ON ordt.order_id = pt.order_id
                JOIN user_master_table umt ON ordt.user_id = umt.user_id
                WHERE ordt.order_id = ?";
        $stmt = $conn->prepare($order_query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order_data = $stmt->get_result()->fetch_assoc();

        // Query to get the order items
        $items_query = "SELECT oi.product_id, p.product_name, oi.quantity, oi.price
                        FROM order_item_table oi
                        JOIN product_table p ON oi.product_id = p.product_id
                        WHERE oi.order_id = ?";
        $stmt = $conn->prepare($items_query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $items_data = $stmt->get_result();

        return ['order' => $order_data, 'items' => $items_data];
    }

    // Generate the invoice table
    public function GenerateInvoice($order_data, $items_data) {
        // Set up invoice title and user information
        $this->SetFont('helvetica', 'B', 20);
        $this->Cell(0, 10, 'Invoice', 0, 1, 'C');
        $this->SetFont('helvetica', '', 12);
        $this->Ln(10);
        $this->Cell(100, 10, 'Order ID: ' . $order_data['order_id'], 0, 0);
        $this->Cell(100, 10, 'Order Date: ' . $order_data['order_date'], 0, 1);
        $this->Cell(100, 10, 'Customer Name: ' . $order_data['user_fname'] . ' ' . $order_data['user_lname'], 0, 1);
        $this->Cell(100, 10, 'Customer Email: ' . $order_data['user_email_id'], 0, 1);
        $this->Ln(10);

        // Table header
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(80, 10, 'Product Name', 1);
        $this->Cell(30, 10, 'Quantity', 1, 0, 'C');
        $this->Cell(30, 10, 'Price', 1, 0, 'C');
        $this->Cell(30, 10, 'Total', 1, 1, 'C');

        // Table rows
        $this->SetFont('helvetica', '', 12);
        $total_amount = 0;
        foreach($items_data as $item) {
            $this->Cell(80, 10, $item['product_name'], 1);
            $this->Cell(30, 10, $item['quantity'], 1, 0, 'C');
            $this->Cell(30, 10, $item['price'], 1, 0, 'C');
            $line_total = $item['quantity'] * $item['price'];
            $this->Cell(30, 10, number_format($line_total, 2), 1, 1, 'C');
            $total_amount += $line_total;
        }

        // Total amount
        $this->SetFont('helvetica', 'B', 12);
        $this->Cell(140, 10, 'Total Amount', 1);
        $this->Cell(30, 10, number_format($total_amount, 2), 1, 1, 'C');

        // Add report generated date and time
        $this->Ln(10); // Add some space before the date and time
        $this->SetFont('helvetica', '', 10);
    }
}

// Fetch the form data
$order_id = $_GET['order_id'];

// Create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('HENAL BAG');
$pdf->SetTitle('Invoice - Order ID: ' . $order_id);
$pdf->SetSubject('Invoice');
$pdf->SetKeywords('TCPDF, PDF, invoice, orders');

// Disable default TCPDF header and PNG logo
$pdf->SetPrintHeader(false);

// Keep footer enabled
$pdf->SetPrintFooter(true);

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(15, 15, 15);
$pdf->SetHeaderMargin(0);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
    require_once(dirname(__FILE__).'/lang/eng.php');
    $pdf->setLanguageArray($l);
}

// Set font
$pdf->SetFont('helvetica', '', 12);

// Add a page
$pdf->AddPage();

// Set the report generation date to the current date and time
$reportDate = date('jS F Y h:i A');
$pdf->Cell(0, 10, 'Report generated on: ' . $reportDate, 0, 1, 'C');
$pdf->Ln(10); // Add some space after the title

// Load order data
$order_data = $pdf->LoadOrderData($order_id);

// Generate the invoice
$pdf->GenerateInvoice($order_data['order'], $order_data['items']);

// Close and output PDF document
$pdf->Output('invoice_order_' . $order_id . '.pdf', 'I');
?>