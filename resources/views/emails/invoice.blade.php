<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2b2d42;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        
        .email-container {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        
        .email-header {
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        
        .email-header .logo {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .email-header h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .email-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 1rem;
        }
        
        .email-body {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 1.2rem;
            color: #2b2d42;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .greeting strong {
            color: #4361ee;
        }
        
        .message {
            color: #8d99ae;
            font-size: 1rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }
        
        .invoice-details {
            background: #f8f9ff;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            border: 2px solid #e9ecef;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 500;
            color: #8d99ae;
        }
        
        .detail-value {
            font-weight: 600;
            color: #2b2d42;
        }
        
        .total-amount {
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .total-amount .label {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .total-amount .amount {
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        
        .status-sent {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #06d6a0 0%, #05b88a 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            margin: 20px 0;
            box-shadow: 0 8px 20px rgba(6, 214, 160, 0.3);
        }
        
        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        
        .email-footer p {
            margin: 5px 0;
            color: #8d99ae;
            font-size: 0.9rem;
        }
        
        .contact-info {
            margin-top: 20px;
        }
        
        .contact-info p {
            margin: 5px 0;
        }
        
        .contact-info i {
            color: #4361ee;
            margin-right: 8px;
        }
        
        @media (max-width: 600px) {
            .email-container {
                border-radius: 0;
            }
            
            .email-body {
                padding: 20px;
            }
            
            .total-amount .amount {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="logo">🏢 Your Company</div>
            <h1>Invoice #{{ $invoice->invoice_number }}</h1>
            <p>Date: {{ $invoice->invoice_date->format('F d, Y') }}</p>
            <span class="status-badge status-sent">
                <i class="fas fa-check-circle"></i> {{ ucfirst($invoice->status) }}
            </span>
        </div>
        
        <!-- Body -->
        <div class="email-body">
            <div class="greeting">
                Dear <strong>{{ $clientName }}</strong>,
            </div>
            
            <div class="message">
                We hope this email finds you well. Please find attached your invoice 
                <strong>#{{ $invoice->invoice_number }}</strong> for the services provided. 
                Below is a summary of the charges.
            </div>
            
            <!-- Invoice Summary -->
            <div class="invoice-details">
                <div class="detail-row">
                    <span class="detail-label">📋 Invoice Number</span>
                    <span class="detail-value">{{ $invoice->invoice_number }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">📅 Invoice Date</span>
                    <span class="detail-value">{{ $invoice->invoice_date->format('F d, Y') }}</span>
                </div>
                @if($invoice->due_date)
                <div class="detail-row">
                    <span class="detail-label">⏰ Due Date</span>
                    <span class="detail-value">{{ $invoice->due_date->format('F d, Y') }}</span>
                </div>
                @endif
                <div class="detail-row">
                    <span class="detail-label">💼 Position</span>
                    <span class="detail-value">{{ $invoice->position->position_name ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">💰 Bill Rate</span>
                    <span class="detail-value">${{ number_format($invoice->bill_rate, 2) }}/hr</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">🕒 Total Hours</span>
                    <span class="detail-value">{{ $invoice->total_hours }} hours</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">📆 Total Days</span>
                    <span class="detail-value">{{ $invoice->total_days }} days</span>
                </div>
            </div>
            
            <!-- Total Amount -->
            <div class="total-amount">
                <div class="label">Total Amount Due</div>
                <div class="amount">${{ number_format($invoice->total_amount, 2) }}</div>
            </div>
            
            @if($invoice->notes)
            <div style="background: #fff3cd; padding: 15px; border-radius: 12px; margin-bottom: 30px; border-left: 4px solid #ffd166;">
                <strong>📝 Notes:</strong><br>
                {{ $invoice->notes }}
            </div>
            @endif
            
            <div class="message">
                If you have any questions or concerns regarding this invoice, please don't hesitate to contact us. 
                We appreciate your business!
            </div>
            
            <center>
                <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="cta-button">
                    📄 View Invoice Online
                </a>
            </center>
        </div>
        
        <!-- Footer -->
        <div class="email-footer">
            <p><strong>Thank you for your business!</strong></p>
            <div class="contact-info">
                <p>📧 support@yourcompany.com</p>
                <p>📞 +1 (555) 123-4567</p>
                <p>🌐 www.yourcompany.com</p>
            </div>
            <p style="margin-top: 20px; font-size: 0.85rem;">
                This is an automated email. Please do not reply directly to this message.
            </p>
        </div>
    </div>
</body>
</html>