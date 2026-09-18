<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Lead Enquiry - DigitalCoders</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F4F7FF; font-family: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">

    <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #F4F7FF; padding: 40px 15px;">
        <tr>
            <td align="center">
                
                <!-- Main Email Card Container -->
                <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="max-w: 600px; width: 100%; max-width: 600px; background-color: #ffffff; border-radius: 24px; box-shadow: 0 20px 50px rgba(29, 99, 254, 0.1); border: 1px solid #E2E8F0; overflow: hidden;">
                    
                    <!-- Header Section with Blue Gradient -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); padding: 32px 30px; text-align: center; border-bottom: 3px solid #1D63FE;">
                            <!-- Logo Brand -->
                            <table role="presentation" align="center" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="background-color: #1D63FE; width: 36px; height: 36px; border-radius: 10px; text-align: center; vertical-align: middle;">
                                        <span style="color: #ffffff; font-weight: 900; font-size: 18px; line-height: 36px;">&lt;&gt;</span>
                                    </td>
                                    <td style="padding-left: 10px;">
                                        <span style="color: #ffffff; font-size: 22px; font-weight: 900; letter-spacing: -0.5px;">Digital<span style="color: #1D63FE;">Coders</span></span>
                                    </td>
                                </tr>
                            </table>
                            <p style="color: #94A3B8; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin: 12px 0 0 0;">
                                Software Development & Consultancy Desk
                            </p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 35px 30px;">

                            <!-- Badge -->
                            <table role="presentation" border="0" cellspacing="0" cellpadding="0" style="margin-bottom: 20px;">
                                <tr>
                                    <td style="background-color: #EBF3FF; border: 1px solid #C6DCFF; border-radius: 50px; padding: 6px 16px;">
                                        <span style="color: #1D63FE; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px;">
                                            ⚡ New Instant Lead Notification
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <h2 style="color: #0F172A; font-size: 24px; font-weight: 900; margin: 0 0 10px 0; letter-spacing: -0.5px;">
                                You Have a New Lead Enquiry!
                            </h2>
                            <p style="color: #64748B; font-size: 14px; line-height: 1.6; margin: 0 0 25px 0; font-weight: 500;">
                                A customer has submitted their contact details on <strong>DigitalCoders Website</strong>. Please connect with them immediately to discuss their requirement.
                            </p>

                            <!-- Lead Details Box -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #F8FAFC; border-radius: 16px; border: 1px solid #E2E8F0; padding: 20px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding-bottom: 14px; border-bottom: 1px solid #E2E8F0;">
                                        <span style="color: #64748B; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; display: block;">CUSTOMER NAME</span>
                                        <span style="color: #0F172A; font-size: 18px; font-weight: 900; display: block; margin-top: 4px;">{{ $name }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 0; border-bottom: 1px solid #E2E8F0;">
                                        <span style="color: #64748B; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; display: block;">MOBILE NUMBER</span>
                                        <a href="tel:{{ $phone }}" style="color: #1D63FE; font-size: 20px; font-weight: 900; text-decoration: none; display: block; margin-top: 4px; letter-spacing: 0.5px;">
                                            +91 {{ $phone }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 0; border-bottom: 1px solid #E2E8F0;">
                                        <span style="color: #64748B; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; display: block;">INQUIRY SOURCE</span>
                                        <span style="color: #0F172A; font-size: 14px; font-weight: 700; display: block; margin-top: 4px;">{{ $source }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 14px;">
                                        <span style="color: #64748B; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; display: block;">SUBMISSION TIME</span>
                                        <span style="color: #334155; font-size: 13px; font-weight: 600; display: block; margin-top: 4px;">{{ $submittedAt }}</span>
                                    </td>
                                </tr>
                            </table>

                            <!-- Quick Action Buttons -->
                            <table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td width="48%" align="center">
                                        <a href="tel:{{ $phone }}" style="display: block; background-color: #1D63FE; color: #ffffff; text-decoration: none; font-weight: 800; font-size: 14px; padding: 14px 20px; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(29, 99, 254, 0.3);">
                                            📞 Call
                                        </a>
                                    </td>
                                    <td width="4%"></td>
                                    <td width="48%" align="center">
                                        <a href="https://wa.me/91{{ $phone }}?text=Hello%20{{ urlencode($name) }},%20thank%20you%20for%20contacting%20DigitalCoders.%20How%20can%20we%20help%20you?" target="_blank" style="display: block; background-color: #25D366; color: #ffffff; text-decoration: none; font-weight: 800; font-size: 14px; padding: 14px 20px; border-radius: 12px; text-align: center; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);">
                                            💬 WhatsApp
                                        </a>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Footer Section -->
                    <tr>
                        <td style="background-color: #F8FAFC; padding: 20px 30px; text-align: center; border-top: 1px solid #E2E8F0;">
                            <p style="color: #94A3B8; font-size: 12px; margin: 0; font-weight: 500;">
                                This is an automated email notification from <strong>DigitalCoders Web Portal</strong>.
                            </p>
                            <p style="color: #CBD5E1; font-size: 11px; margin: 6px 0 0 0;">
                                &copy; {{ date('Y') }} DigitalCoders. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
