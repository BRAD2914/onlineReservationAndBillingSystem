<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5, user-scalable=yes">
    <title>Verify Email - Casa Rafael Business Inn</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); min-height: 100vh;">

<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div style="max-width: 550px; width: 100%; background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(45,122,79,.15); overflow: hidden;">
        
        <!-- Header with Logo Area -->
        <div style="background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); padding: 3rem 2rem; text-align: center; position: relative; overflow: hidden;">
            <!-- Decorative circles -->
            <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -30px; left: -30px; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
            
            <div style="position: relative; z-index: 1;">
                <div style="width: 90px; height: 90px; background: white; border-radius: 50%; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 30px rgba(0,0,0,.2);">
                    <i class="fas fa-envelope-open-text" style="font-size: 2.75rem; color: #2d7a4f;"></i>
                </div>
                <h1 style="color: white; margin: 0 0 0.5rem 0; font-size: 2rem; font-weight: 700; letter-spacing: -0.5px;">Verify Your Email</h1>
                <p style="color: rgba(255,255,255,.95); margin: 0; font-size: 1rem; font-weight: 400;">Casa Rafael Business Inn and Events Place</p>
            </div>
        </div>

        <!-- Content -->
        <div style="padding: 2.5rem 2rem;">
            @if (session('success'))
                <div style="padding: 1.25rem 1.5rem; background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; border-radius: 12px; margin-bottom: 2rem; border-left: 5px solid #28a745; display: flex; align-items: center; gap: 1rem;">
                    <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                    <span style="font-weight: 500;">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Email Sent Confirmation -->
            <div style="text-align: center; margin-bottom: 2rem; padding: 2rem 1rem; background: linear-gradient(135deg, #f1f8f4 0%, #e8f5e9 100%); border-radius: 15px; border: 2px dashed #2d7a4f;">
                <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); border-radius: 50%; margin: 0 auto 1.25rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(45,122,79,.25);">
                    <i class="fas fa-paper-plane" style="font-size: 2rem; color: white;"></i>
                </div>
                <p style="color: #2d7a4f; font-size: 0.95rem; line-height: 1.7; margin: 0 0 0.75rem 0; font-weight: 500;">
                    We've sent a verification link to:
                </p>
                <p style="color: #1a5c38; font-size: 1.1rem; font-weight: 700; margin: 0; word-break: break-word;">
                    {{ auth()->guard('guest')->user()->email }}
                </p>
            </div>

            <!-- Instructions -->
            <div style="background: white; padding: 1.75rem; border-radius: 15px; margin-bottom: 2rem; border: 1px solid #e0e0e0; box-shadow: 0 4px 12px rgba(0,0,0,.05);">
                <h3 style="color: #2d7a4f; font-size: 1rem; font-weight: 700; margin: 0 0 1.25rem 0; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-list-check" style="color: #2d7a4f;"></i>
                    Next Steps
                </h3>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: white; font-weight: 700; font-size: 0.875rem;">1</div>
                        <p style="margin: 0; color: #344767; font-size: 0.95rem; line-height: 1.6; padding-top: 0.25rem;">Check your email inbox</p>
                    </div>
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: white; font-weight: 700; font-size: 0.875rem;">2</div>
                        <p style="margin: 0; color: #344767; font-size: 0.95rem; line-height: 1.6; padding-top: 0.25rem;">Click the verification link in the email</p>
                    </div>
                    <div style="display: flex; align-items: start; gap: 1rem;">
                        <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: white; font-weight: 700; font-size: 0.875rem;">3</div>
                        <p style="margin: 0; color: #344767; font-size: 0.95rem; line-height: 1.6; padding-top: 0.25rem;">Return here to access your account</p>
                    </div>
                </div>
            </div>

            <!-- Resend Section -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <p style="color: #67748e; font-size: 0.95rem; margin: 0 0 1.25rem 0; font-weight: 500;">
                    Didn't receive the email?
                </p>
                <form method="POST" action="{{ route('guest.verification.resend') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-redo"></i>
                        Resend Verification Email
                    </button>
                </form>
            </div>

            <!-- Warning Note -->
            <div style="padding: 1.25rem 1.5rem; background: linear-gradient(135deg, #fff3cd 0%, #ffe69c 100%); border-radius: 12px; border-left: 5px solid #ffc107; display: flex; align-items: start; gap: 1rem;">
                <i class="fas fa-exclamation-triangle" style="color: #856404; font-size: 1.25rem; margin-top: 0.125rem;"></i>
                <p style="margin: 0; color: #856404; font-size: 0.9rem; line-height: 1.6;">
                    <strong>Important:</strong> Check your spam or junk folder if you don't see the email in your inbox within a few minutes.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div style="padding: 2rem; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-top: 1px solid #dee2e6; text-align: center;">
            <form method="POST" action="{{ route('logout') }}" style="margin-bottom: 1.25rem;">
                @csrf
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
            <p style="margin: 0; color: #67748e; font-size: 0.875rem; line-height: 1.6;">
                Need help? Contact us at<br>
                <a href="mailto:support@casarafael.com" style="color: #2d7a4f; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.25rem; margin-top: 0.25rem;">
                    <i class="fas fa-envelope"></i> support@casarafael.com
                </a>
            </p>
        </div>
    </div>
</div>

<style>
    * {
        box-sizing: border-box;
    }
    
    .btn {
        padding: 1rem 2rem;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        font-size: 1rem;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        min-height: 52px;
        letter-spacing: 0.3px;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #2d7a4f 0%, #1a5c38 100%);
        color: white;
        box-shadow: 0 6px 20px rgba(45,122,79,.3);
        width: 100%;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #35905d 0%, #1f6b42 100%);
        box-shadow: 0 8px 25px rgba(45,122,79,.4);
        transform: translateY(-3px);
    }
    
    .btn-primary:active {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(45,122,79,.3);
    }
    
    .btn-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(108,117,125,.25);
        padding: 0.875rem 1.75rem;
    }
    
    .btn-secondary:hover {
        background: linear-gradient(135deg, #5a6268 0%, #4e555b 100%);
        box-shadow: 0 6px 16px rgba(108,117,125,.3);
        transform: translateY(-2px);
    }
    
    @media (max-width: 640px) {
        body > div {
            padding: 1rem;
        }
        
        body > div > div {
            border-radius: 15px;
        }
        
        body > div > div > div:first-child {
            padding: 2rem 1.5rem;
        }
        
        body > div > div > div:nth-child(2) {
            padding: 2rem 1.5rem;
        }
        
        .btn {
            font-size: 0.9375rem;
            padding: 0.875rem 1.5rem;
        }
    }
</style>
</body>
</html>
