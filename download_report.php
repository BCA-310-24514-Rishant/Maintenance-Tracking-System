<?php

require('fpdf/fpdf.php');

include('includes/db.php');

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',18);

$pdf->SetTextColor(37,99,235);

$pdf->Cell(
190,
12,
'Maintenance Tracking System Report',
0,
1,
'C'
);

$pdf->Ln(5);

$pdf->SetFont('Arial','',11);

$pdf->SetTextColor(100,100,100);

$pdf->Cell(
190,
8,
'Generated On: '.date('d-m-Y H:i:s'),
0,
1,
'C'
);

$pdf->Ln(8);

/* TABLE HEADER */

$pdf->SetFont('Arial','B',11);

$pdf->SetFillColor(37,99,235);

$pdf->SetTextColor(255,255,255);

$pdf->Cell(15,10,'ID',1,0,'C',true);
$pdf->Cell(55,10,'Title',1,0,'C',true);
$pdf->Cell(35,10,'Category',1,0,'C',true);
$pdf->Cell(30,10,'Priority',1,0,'C',true);
$pdf->Cell(30,10,'Status',1,1,'C',true);

/* TABLE DATA */

$pdf->SetFont('Arial','',10);

$pdf->SetTextColor(0,0,0);

$result = mysqli_query(
$conn,
"SELECT * FROM tickets"
);

while($row = mysqli_fetch_assoc($result)){

$pdf->Cell(15,10,$row['id'],1);

$pdf->Cell(
55,
10,
substr($row['title'],0,25),
1
);

$pdf->Cell(
35,
10,
$row['category'],
1
);

$pdf->Cell(
30,
10,
$row['priority'],
1
);

$pdf->Cell(
30,
10,
$row['status'],
1
);

$pdf->Ln();

}

$pdf->Ln(10);

/* SUMMARY */

$totalTickets = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM tickets")
);

$completedTickets = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM tickets WHERE status='Completed'")
);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(
190,
10,
'Report Summary',
0,
1
);

$pdf->SetFont('Arial','',11);

$pdf->Cell(
190,
8,
'Total Tickets: '.$totalTickets,
0,
1
);

$pdf->Cell(
190,
8,
'Completed Tickets: '.$completedTickets,
0,
1
);

$pdf->Output();
