<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Review Submitted</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
        <tr>
            <td align="center">
                <!-- Main Container: 600px width -->
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden;">
                    
                    <!-- Header Section -->
                    <tr>
                        <td style="background-color: #1681C2; padding: 30px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">New Review Submitted</h1>
                        </td>
                    </tr>
                    
                    <!-- Content Section -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 20px 0;">
                                Hello,
                            </p>
                            <p style="font-size: 16px; line-height: 1.6; color: #333333; margin: 0 0 20px 0;">
                                A new review has been submitted for <strong>{{ $companyName }}</strong>.
                            </p>
                            
                            <!-- Review Details Box -->
                            <table width="100%" cellpadding="15" cellspacing="0" style="background-color: #f8f9fa; border-left: 4px solid #1681C2; margin: 20px 0; border-radius: 4px;">
                                <tr>
                                    <td>
                                        <p style="font-size: 14px; line-height: 1.6; color: #333333; margin: 0 0 10px 0;">
                                            <strong>Reviewer:</strong> {{ $reviewerName }}
                                        </p>
                                        <p style="font-size: 14px; line-height: 1.6; color: #333333; margin: 0 0 10px 0;">
                                            <strong>Rating:</strong> 
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $rating)
                                                    ★
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                            ({{ $rating }}/5)
                                        </p>
                                        <p style="font-size: 14px; line-height: 1.6; color: #333333; margin: 0 0 10px 0;">
                                            <strong>Title:</strong> {{ $reviewTitle }}
                                        </p>
                                        <p style="font-size: 14px; line-height: 1.6; color: #333333; margin: 0;">
                                            <strong>Review:</strong><br>
                                            {{ $reviewBody }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Call-to-Action Buttons -->
                            <div style="text-align: center; margin: 30px 0;">
                                <a href="{{ $reviewUrl }}" 
                                   style="display: inline-block; background-color: #1681C2; color: #ffffff; text-decoration: none; padding: 12px 30px; border-radius: 6px; font-size: 16px; font-weight: 600; margin-bottom: 15px;">
                                    View Review
                                </a>
                            </div>
                            
                            <div style="text-align: center; margin: 0 0 20px 0;">
                                <a href="http://192.168.202.72:4000/reviews" 
                                   style="display: inline-block; background-color: #1681C2; color: #ffffff; text-decoration: none; padding: 12px 30px; border-radius: 6px; font-size: 16px; font-weight: 600;">
                                    Reply
                                </a>
                            </div>
                            
                            <!-- Fallback Link -->
                            <p style="font-size: 12px; line-height: 1.6; color: #1681C2; margin: 5px 0 0 0; word-break: break-all; text-align: center;">
                                {{ $reviewUrl }}
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer Section -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px; text-align: center; border-top: 1px solid #e6e7e7;">
                            <p style="font-size: 12px; color: #666666; margin: 0;">
                                This is an automated email. Please do not reply to this message.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

