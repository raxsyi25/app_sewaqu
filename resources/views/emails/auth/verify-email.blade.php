<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verifikasi Email</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 20px;
            color: #1f2937;
            line-height: 1.6;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .header {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .title {
            font-size: 20px;
            font-weight: 600;
            margin: 0;
        }
        
        .subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 4px;
        }
        
        .content {
            padding: 32px;
        }
        
        .greeting {
            font-size: 16px;
            margin-bottom: 24px;
            color: #4b5563;
        }
        
        .verification-card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #10b981;
            text-align: center;
        }
        
        .verify-button {
            display: inline-block;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white !important;
            padding: 14px 32px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            margin: 20px 0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);
            border: none;
        }
        
        .verify-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 8px -1px rgba(16, 185, 129, 0.4);
            color: white !important;
        }
        
        .url-box {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            margin: 16px 0;
            word-break: break-all;
            font-size: 14px;
            color: #475569;
        }
        
        .warning-box {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
            text-align: center;
        }
        
        .warning-icon {
            color: #d97706;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        
        .info-box {
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0;
        }
        
        .benefits {
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        
        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            color: #065f46;
        }
        
        .benefit-item:last-child {
            margin-bottom: 0;
        }
        
        .benefit-icon {
            margin-right: 12px;
            font-weight: bold;
        }
        
        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 24px 0;
        }
        
        .footer {
            background: #f9fafb;
            padding: 24px;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }
        
        .footer-logo {
            color: #10b981;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .highlight {
            color: #10b981;
            font-weight: 600;
        }
        
        @media (max-width: 480px) {
            .content {
                padding: 20px;
            }
            
            .verify-button {
                padding: 12px 24px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">SEWAQU</div>
            <h1 class="title">✅ Verifikasi Email</h1>
            <div class="subtitle">Selesaikan Pendaftaran Akun Anda</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                Halo <strong>{{ $user->name }}</strong> 👋,
            </div>

            <div class="verification-card">
                <p>Terima kasih telah mendaftar di <strong>SEWAQU</strong>! Untuk menyelesaikan pendaftaran, silakan verifikasi alamat email Anda.</p>
                
                <a href="{{ $verificationUrl }}" class="verify-button" style="color: white !important; text-decoration: none;">
                    Verifikasi Email
                </a>
                
                <div class="warning-box">
                    <div class="warning-icon">
                        <span>⏰</span>
                        <span>Link verifikasi akan kedaluwarsa dalam 24 jam</span>
                    </div>
                    <p style="margin: 0; color: #92400e; font-size: 14px;">
                        Segera verifikasi email Anda untuk mengaktifkan akun.
                    </p>
                </div>
            </div>

            <div class="info-box">
                <p style="margin: 0 0 12px 0; font-weight: 600; color: #0369a1;">Tidak bisa mengklik tombol?</p>
                <p style="margin: 0 0 8px 0; color: #475569; font-size: 14px;">
                    Salin dan tempel URL berikut ke browser web Anda:
                </p>
                <div class="url-box">
                    {{ $verificationUrl }}
                </div>
            </div>

            <div class="benefits">
                <h3 style="margin-top: 0; color: #065f46; text-align: center;">🎁 Keuntungan Akun Terverifikasi:</h3>
                <div class="benefit-item">
                    <span class="benefit-icon">✓</span>
                    <span>Akses penuh ke semua fitur SEWAQU</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-icon">✓</span>
                    <span>Dapat melakukan transaksi sewa laptop</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-icon">✓</span>
                    <span>Notifikasi real-time status transaksi</span>
                </div>
                <div class="benefit-item">
                    <span class="benefit-icon">✓</span>
                    <span>Keamanan akun yang lebih terjamin</span>
                </div>
            </div>

            <div class="divider"></div>

            <div style="background: #f8fafc; padding: 16px; border-radius: 8px; text-align: center;">
                <p style="margin: 0; color: #6b7280; font-size: 14px;">
                    <strong>⚠️ Penting:</strong> Jika Anda tidak mendaftar di SEWAQU, 
                    <span style="color: #dc2626; font-weight: 600;">abaikan email ini</span>.
                </p>
            </div>

            <div class="divider"></div>

            <p style="color: #4b5563; font-size: 14px; text-align: center;">
                Butuh bantuan? Hubungi kami di 
                <span class="highlight">ptsewa@sewaqu.com</span>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-logo">SEWAQU</div>
            <p>
                Email ini dikirim otomatis oleh sistem. Mohon tidak membalas email ini.<br>
                &copy; {{ date('Y') }} SEWAQU. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>