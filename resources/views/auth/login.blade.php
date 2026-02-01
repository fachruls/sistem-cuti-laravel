\<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Cuti PA Sendawar</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: linear-gradient(135deg, #1a5f35 0%, #2d8a4c 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center;">

    <div class="login-container" style="width: 100%; max-width: 400px; margin: 0 auto; padding: 20px;">
        
        <!-- Logo & Header -->
        <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            
            <div style="text-align: center; margin-bottom: 30px;">
                <div style="background: linear-gradient(135deg, #1a5f35 0%, #2d8a4c 100%); width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h2 style="color: #1a5f35; font-weight: 700; margin-bottom: 5px;">Sistem Cuti</h2>
                <p style="color: #666; font-size: 14px;">Pengadilan Agama Sendawar</p>
            </div>

            <!-- Alert Session -->
            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                        <i class="fas fa-user"></i> NIP Pegawai
                    </label>
                    <input type="text" name="nip" value="{{ old('nip') }}" required autofocus
                        style="width: 100%; padding: 12px 15px; border: 2px solid #ddd; border-radius: 5px; font-size: 15px; transition: all 0.2s;"
                        onfocus="this.style.borderColor='#1a5f35'" 
                        onblur="this.style.borderColor='#ddd'">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" name="password" required
                        style="width: 100%; padding: 12px 15px; border: 2px solid #ddd; border-radius: 5px; font-size: 15px; transition: all 0.2s;"
                        onfocus="this.style.borderColor='#1a5f35'" 
                        onblur="this.style.borderColor='#ddd'">
                </div>

                <button type="submit"
                    style="width: 100%; padding: 14px; background: linear-gradient(135deg, #1a5f35 0%, #2d8a4c 100%); color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(26, 95, 53, 0.4);"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(26, 95, 53, 0.6)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(26, 95, 53, 0.4)'">
                    <i class="fas fa-sign-in-alt"></i> MASUK SISTEM
                </button>

            </form>

            <!-- Info -->
            <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px; border-left: 4px solid #1a5f35;">
                <p style="margin: 0; font-size: 13px; color: #555;">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Informasi:</strong> Gunakan NIP Anda sebagai username dan password yang telah diberikan oleh administrator.
                </p>
            </div>

        </div>

        <!-- Footer Info -->
        <div style="text-align: center; margin-top: 20px; color: rgba(255,255,255,0.8); font-size: 13px;">
            <p style="margin: 5px 0;">
                <i class="fas fa-shield-alt"></i> Sistem Kepegawaian Resmi
            </p>
            <p style="margin: 5px 0;">
                © {{ date('Y') }} Pengadilan Agama Sendawar
            </p>
        </div>

    </div>

    <script>
        // Auto-focus ke field NIP
        document.addEventListener('DOMContentLoaded', function() {
            const nipInput = document.querySelector('input[name="nip"]');
            if (nipInput && !nipInput.value) {
                nipInput.focus();
            }
        });
    </script>

</body>
</html>