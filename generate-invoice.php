<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$registrationId = (int)($_GET['registration_id'] ?? 0);
if (!$registrationId) {
    redirect('my-tournaments.php');
}

// Get registration details
$stmt = $pdo->prepare("
    SELECT r.*, u.name as user_name, u.email as user_email,
           t.title as tournament_title, t.start_date, t.prize_pool, t.description,
           g.name as game_name
    FROM registrations r
    JOIN users u ON r.user_id = u.id
    JOIN tournaments t ON r.tournament_id = t.id
    LEFT JOIN games g ON t.game_id = g.id
    WHERE r.id = ? AND r.user_id = ?
");
$stmt->execute([$registrationId, $_SESSION['user_id']]);
$registration = $stmt->fetch();

if (!$registration) {
    redirect('my-tournaments.php');
}

$paymentDetails = json_decode($registration['payment_details'], true);

// Generate PDF
require_once 'includes/tcpdf/tcpdf.php';

class InvoicePDF extends TCPDF {
    public function Header() {
        // Logo
        $this->SetFont('helvetica', 'B', 20);
        $this->SetTextColor(59, 130, 246); // Primary blue
        $this->Cell(0, 10, 'Esports Hub', 0, 1, 'L');
        
        $this->SetFont('helvetica', '', 10);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 5, 'Premier Tournament Management Platform', 0, 1, 'L');
        $this->Cell(0, 5, 'Email: support@esportify.com | Phone: +1 (555) 123-4567', 0, 1, 'L');
        
        $this->Ln(10);
        
        // Invoice title
        $this->SetFont('helvetica', 'B', 16);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 10, 'INVOICE', 0, 1, 'C');
        
        $this->Ln(5);
    }
    
    public function Footer() {
        $this->SetY(-25);
        $this->SetFont('helvetica', '', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 5, 'Thank you for choosing Esports Hub!', 0, 1, 'C');
        $this->Cell(0, 5, 'This is a computer-generated invoice.', 0, 1, 'C');
        $this->Cell(0, 5, 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages(), 0, 1, 'C');
    }
}

// Create new PDF document
$pdf = new InvoicePDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('Esports Hub');
$pdf->SetAuthor('Esports Hub');
$pdf->SetTitle('Tournament Registration Invoice');
$pdf->SetSubject('Invoice for Tournament Registration');

// Set margins
$pdf->SetMargins(15, 30, 15);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);

// Add a page
$pdf->AddPage();

// Invoice details
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);

// Invoice number and date
$pdf->Cell(0, 8, 'Invoice #: ' . $registration['payment_id'], 0, 1, 'R');
$pdf->Cell(0, 8, 'Date: ' . date('M d, Y', strtotime($registration['payment_date'])), 0, 1, 'R');
$pdf->Cell(0, 8, 'Due Date: ' . date('M d, Y', strtotime($registration['payment_date'])), 0, 1, 'R');

$pdf->Ln(10);

// Bill to section
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 8, 'Bill To:', 0, 1, 'L');

$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, $registration['user_name'], 0, 1, 'L');
$pdf->Cell(0, 5, $registration['user_email'], 0, 1, 'L');

$pdf->Ln(10);

// Tournament details
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 8, 'Tournament Details:', 0, 1, 'L');

$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, 'Tournament: ' . $registration['tournament_title'], 0, 1, 'L');
$pdf->Cell(0, 5, 'Game: ' . $registration['game_name'], 0, 1, 'L');
$pdf->Cell(0, 5, 'Start Date: ' . date('M d, Y H:i', strtotime($registration['start_date'])), 0, 1, 'L');
$pdf->Cell(0, 5, 'Prize Pool: ' . formatCurrency($registration['prize_pool']), 0, 1, 'L');
$pdf->Cell(0, 5, 'Registration Type: ' . ucfirst($registration['registration_type']), 0, 1, 'L');

$pdf->Ln(15);

// Payment details table
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 8, 'Payment Details:', 0, 1, 'L');

$pdf->Ln(5);

// Table header
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetFillColor(240, 240, 240);
$pdf->SetTextColor(0, 0, 0);

$pdf->Cell(60, 8, 'Description', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Amount', 1, 0, 'R', true);
$pdf->Cell(30, 8, 'Tax (5%)', 1, 0, 'R', true);
$pdf->Cell(30, 8, 'Total', 1, 1, 'R', true);

// Table content
$pdf->SetFont('helvetica', '', 10);
$pdf->SetFillColor(255, 255, 255);

$entryFee = (float)$registration['amount_paid'] / 1.05; // Remove tax to get base amount
$taxAmount = $entryFee * 0.05;

$pdf->Cell(60, 8, 'Tournament Entry Fee', 1, 0, 'L', true);
$pdf->Cell(30, 8, formatCurrency($entryFee), 1, 0, 'R', true);
$pdf->Cell(30, 8, formatCurrency($taxAmount), 1, 0, 'R', true);
$pdf->Cell(30, 8, formatCurrency($registration['amount_paid']), 1, 1, 'R', true);

$pdf->Ln(10);

// Payment method details
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 8, 'Payment Method: ' . ucfirst($registration['payment_method']), 0, 1, 'L');
$pdf->Cell(0, 8, 'Transaction ID: ' . $registration['payment_id'], 0, 1, 'L');
$pdf->Cell(0, 8, 'Payment Status: ' . ucfirst($registration['payment_status']), 0, 1, 'L');

if ($paymentDetails) {
    $pdf->Ln(5);
    $pdf->SetFont('helvetica', 'B', 10);
    $pdf->Cell(0, 8, 'Payment Information:', 0, 1, 'L');
    
    $pdf->SetFont('helvetica', '', 9);
    foreach ($paymentDetails as $key => $value) {
        $pdf->Cell(0, 5, ucfirst(str_replace('_', ' ', $key)) . ': ' . $value, 0, 1, 'L');
    }
}

$pdf->Ln(15);

// Terms and conditions
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 8, 'Terms & Conditions:', 0, 1, 'L');

$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(0, 0, 0);
$terms = [
    '• Registration is non-refundable once payment is processed.',
    '• Tournament schedule may be subject to change with prior notice.',
    '• Participants must follow all tournament rules and regulations.',
    '• Prize distribution will be done within 7 days after tournament completion.',
    '• Any disputes will be resolved by tournament organizers.',
    '• By participating, you agree to our terms of service.'
];

foreach ($terms as $term) {
    $pdf->Cell(0, 4, $term, 0, 1, 'L');
}

$pdf->Ln(10);

// Thank you message
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(59, 130, 246);
$pdf->Cell(0, 8, 'Thank you for your registration!', 0, 1, 'C');

$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, 'Good luck in the tournament!', 0, 1, 'C');

// Output PDF
$filename = 'Invoice_' . $registration['payment_id'] . '.pdf';
$pdf->Output($filename, 'D'); // 'D' for download
?>
