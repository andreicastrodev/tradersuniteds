<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claim Request Confirmation</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #131313; font-size: 24px; margin-bottom: 20px;">Thank You for Your Claim Request</h2>
        
        <p style="color: #131313; font-size: 16px; line-height: 1.6; margin-bottom: 16px;">
            Dear {{ $claimData['user_email'] ?? 'Valued User' }},
        </p>
        
        <p style="color: #131313; font-size: 16px; line-height: 1.6; margin-bottom: 16px;">
            We have received your request to claim the company profile. Our team is currently processing your request and will review it shortly.
        </p>
        
        <p style="color: #131313; font-size: 16px; line-height: 1.6; margin-bottom: 16px;">
            You will receive a follow-up email once your claim request has been reviewed and processed. This typically takes 1-3 business days.
        </p>
        
        <p style="color: #131313; font-size: 16px; line-height: 1.6; margin-bottom: 16px;">
            If you have any questions or need assistance, please don't hesitate to contact our support team.
        </p>
        
        <p style="color: #131313; font-size: 16px; line-height: 1.6; margin-bottom: 24px;">
            Best regards,<br>
            The TradersUnited Team
        </p>
        
        <hr style="border: none; border-top: 1px solid #E6E7E7; margin: 24px 0;">
        
        <div style="text-align: center; margin-top: 24px;">
            <img src="{{ asset('assets/images/footer_logo.webp') }}" alt="TradersUnited Logo" style="max-width: 200px;">
        </div>
    </div>
</body>
</html>

