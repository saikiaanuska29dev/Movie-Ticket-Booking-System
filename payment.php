<?php
    session_start();
    include "connect.php";
    $bid=$_GET["bid"];
    $str="Select * from booking where bookid='$bid'";
    $rec=mysqli_query($con,$str);
    $row=mysqli_fetch_array($rec);
    $sn=$row["seats"];
    $sid=$row["sid"];
    $date=$row["date"];
    $str="Select screen,timing from schedule where id='$sid'";
    $rec=mysqli_query($con,$str);
    $row=mysqli_fetch_array($rec);
    $timing=$row["timing"];
    $screen=$row["screen"];
?>
<html>
    <head>
        <title>MOV, Jorhat</title>
        <link href="css/style.css" type="text/css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="jQueryAssets/jquery-1.8.3.min.js" type="text/javascript"></script>
        <script src="js/jquery.validate.js" type="text/javascript"></script>
        <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <style>
            body {
                font-family: 'Montserrat', sans-serif;
                background-color: #f8f9fa;
            }
            .bg {
                background-color: #FFEE41;
            }
            .ticket-card {
                background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
                border-radius: 15px;
                border: 1px solid #dee2e6;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                max-width: 400px;
                margin: 0 auto;
                overflow: hidden;
                position: relative;
            }
            .ticket-header {
                background: linear-gradient(to right, #ff416c, #ff4b2b);
                color: white;
                padding: 15px;
                text-align: center;
                font-family: 'Oswald', sans-serif;
                font-size: 1.5rem;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .ticket-body {
                padding: 20px;
            }
            .ticket-info {
                margin-bottom: 15px;
            }
            .ticket-info strong {
                color: #6c757d;
                display: inline-block;
                width: 120px;
            }
            .ticket-divider {
                border-top: 2px dashed #dee2e6;
                margin: 20px 0;
                position: relative;
            }
            .ticket-divider:before,
            .ticket-divider:after {
                content: "";
                position: absolute;
                top: -10px;
                width: 20px;
                height: 20px;
                background-color: #FFEE41;
                border-radius: 50%;
            }
            .ticket-divider:before {
                left: -30px;
            }
            .ticket-divider:after {
                right: -30px;
            }
            .ticket-footer {
                text-align: center;
                padding: 15px;
                background-color: #f8f9fa;
                font-style: italic;
                color: #6c757d;
            }
            .btn-download {
                background: linear-gradient(to right, #4CAF50, #2E8B57);
                border: none;
                border-radius: 30px;
                padding: 10px 25px;
                font-weight: bold;
                margin-right: 10px;
            }
            .btn-back {
                background: linear-gradient(to right, #6c757d, #495057);
                border: none;
                border-radius: 30px;
                padding: 10px 25px;
                font-weight: bold;
            }
            .btn-group {
                margin-top: 30px;
            }
            .thank-you-img {
                max-width: 300px;
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body class="bg">
        <div class="container py-5">
            <div class="text-center mb-4">
                <img src="images/Thank-you-for-booking.png" class="thank-you-img">
            </div>
            
            <div class="ticket-card" id="ticket">
                <div class="ticket-header">
                    NAZIRA BOLCHABI, SIVASAGAR
                </div>
                <div class="ticket-body">
                    <div class="ticket-info">
                        <strong>SCREEN NO:</strong> <?php echo $screen; ?>
                    </div>
                    <div class="ticket-info">
                        <strong>SHOW DATE:</strong> <?php echo $date; ?>
                    </div>
                    <div class="ticket-info">
                        <strong>SHOW TIMING:</strong> <?php echo $timing; ?>
                    </div>
                    <div class="ticket-info">
                        <strong>SEAT NUMBER:</strong> <?php echo $sn; ?>
                    </div>
                    <div class="ticket-info">
                        <strong>BOOKING ID:</strong> <?php echo $bid; ?>
                    </div>
                    
                    <div class="ticket-divider"></div>
                    
                    <div class="text-center">
                        <!-- <img src="https://via.placeholder.com/100x40?text=Barcode" alt="Barcode" class="img-fluid mb-3"> -->
                        <!-- <p class="text-muted">Scan at entrance</p> -->
                    </div>
                </div>
                <div class="ticket-footer">
                    Thank you for booking with us!
                </div>
            </div>
            
            <div class="text-center btn-group">
                <button class="btn btn-download text-white" onclick="downloadTicketAsPDF()">
                    <i class="fa fa-file-pdf-o"></i> Download Ticket
                </button>
                <a href="index.php" class="btn btn-back text-white">
                    <i class="fa fa-home"></i> Back to Main Site
                </a>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Initialize jsPDF
            const { jsPDF } = window.jspdf;
            
            function downloadTicketAsPDF() {
                // Get the ticket element
                const ticket = document.getElementById('ticket');
                
                // Use html2canvas to create a canvas from the ticket element
                html2canvas(ticket, {
                    scale: 2,
                    logging: false,
                    useCORS: true
                }).then(canvas => {
                    // Convert canvas to image
                    const imgData = canvas.toDataURL('image/png', 1.0);
                    
                    // Calculate PDF dimensions
                    const imgWidth = 80; // Width in mm
                    const imgHeight = canvas.height * imgWidth / canvas.width;
                    
                    // Create new PDF (portrait, mm units)
                    const pdf = new jsPDF('p', 'mm', [imgWidth, imgHeight + 20]);
                    
                    // Add image to PDF
                    pdf.addImage(imgData, 'PNG', 0, 10, imgWidth, imgHeight);
                    
                    // Download the PDF
                    pdf.save('NAZIRA-BOLCHABI-<?php echo $bid; ?>.pdf');
                });
            }
        </script>
    </body>
</html>