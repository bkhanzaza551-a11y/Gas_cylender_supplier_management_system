<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Work Schedule</title>
    <style>
        /* ... sab kuch wahi jaise tumne rakha tha ... */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2b2d42;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .email-header {
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .email-header p {
            color: rgba(255,255,255,0.9);
            margin: 10px 0 0;
            font-size: 14px;
        }
        .email-body {
            padding: 30px;
        }
        .greeting {
            font-size: 18px;
            color: #2b2d42;
            margin-bottom: 20px;
        }
        .greeting strong {
            color: #4361ee;
        }
        .schedule-card {
            background: linear-gradient(135deg, #eef2ff 0%, #ffffff 100%);
            border-radius: 16px;
            padding: 25px;
            margin: 20px 0;
            border: 1px solid rgba(67, 97, 238, 0.1);
        }
        .schedule-title {
            color: #4361ee;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eef2ff;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .schedule-detail {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed #e9ecef;
        }
        .schedule-detail:last-child {
            border-bottom: none;
        }
        .detail-icon {
            width: 35px;
            height: 35px;
            background: #eef2ff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        .detail-icon i {
            color: #4361ee;
            font-size: 16px;
        }
        .detail-content {
            flex: 1;
        }
        .detail-label {
            font-size: 12px;
            color: #8d99ae;
            margin-bottom: 2px;
        }
        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #2b2d42;
        }
        .info-box {
            background: #eef2ff;
            border-radius: 12px;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #4361ee;
        }
        .info-box p {
            margin: 0;
            color: #2b2d42;
        }
        .info-box i {
            color: #4361ee;
            margin-right: 8px;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            margin: 20px 0;
            box-shadow: 0 4px 10px rgba(67, 97, 238, 0.2);
        }
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            border-top: 1px solid #eef2ff;
        }
        .footer p {
            color: #8d99ae;
            font-size: 12px;
            margin: 5px 0;
        }
        .company-info {
            color: #2b2d42;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #06d6a0;
            color: white;
        }
        /* New style for the reply box */
        .reply-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>{{ config('app.name') }}</h1>
            <p>New Work Schedule Assignment</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <div class="greeting">
                <i class="fas fa-user-circle" style="color: #4361ee;"></i>
                Dear <strong>{{ $employee->full_name }}</strong>,
            </div>

            <p>You have been assigned a new work schedule. Please find the details below:</p>

            <!-- Schedule Card -->
            <div class="schedule-card">
                <div class="schedule-title">
                    <i class="fas fa-calendar-check"></i>
                    Schedule Details
                </div>

                <div class="schedule-detail">
                    <div class="detail-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Client</div>
                        <div class="detail-value">{{ $client->client_name ?? $requirement->client_name }}</div>
                    </div>
                </div>

                <div class="schedule-detail">
                    <div class="detail-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Work Type</div>
                        <div class="detail-value">{{ $requirement->work_type }}</div>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Location/ place</div>
                        <div class="detail-value">{{ $requirement->location }}</div>
                    </div>
                </div>

                <div class="schedule-detail">
                    <div class="detail-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Schedule Date</div>
                        <div class="detail-value">{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('l, F d, Y') }}</div>
                    </div>
                </div>

                <div class="schedule-detail">
                    <div class="detail-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Time</div>
                        <div class="detail-value">
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - 
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                            <span class="badge" style="margin-left: 10px;">{{ $schedule->total_hours }} hours</span>
                        </div>
                    </div>
                </div>

                @if($requirement->special_requirements)
                <div class="schedule-detail">
                    <div class="detail-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="detail-content">
                        <div class="detail-label">Special Requirements</div>
                        <div class="detail-value">{{ $requirement->special_requirements }}</div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Important Information -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <p><strong>Please Note:</strong></p>
                <ul style="margin: 10px 0 0 20px; color: #2b2d42;">
                    <li>Please arrive 10 minutes before your scheduled time</li>
                    <li>Report to the client's location on time</li>
                    <li>Carry your ID card and necessary documents</li>
                    <li>Contact your supervisor if you have any questions</li>
                </ul>
            </div>

            <!-- ✅ NEW: Availability confirmation request -->
            <div class="info-box reply-box">
                <i class="fas fa-reply" style="color:#ffc107;"></i>
                <p><strong>Action Required:</strong></p>
                <p>
                    Please reply to this email with <strong>YES</strong> if you are available for this schedule, 
                    or <strong>NO</strong> if you cannot attend. Your timely confirmation helps us finalize the schedule.
                </p>
            </div>

            <p style="font-size: 14px; color: #8d99ae;">
                If you are unable to attend this schedule, please contact your supervisor immediately.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="company-info">{{ config('app.name') }}</div>
            <p>
                <i class="fas fa-map-marker-alt"></i> {{ config('app.address') ?? 'Your Company Address' }}<br>
                <i class="fas fa-phone"></i> {{ config('app.phone') ?? '+1 234 567 890' }}<br>
                <i class="fas fa-envelope"></i> {{ config('app.email') ?? 'hr@company.com' }}
            </p>
            <p>
                This is an automated message from the scheduling system.<br>
                Please do not reply to this email.
            </p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>