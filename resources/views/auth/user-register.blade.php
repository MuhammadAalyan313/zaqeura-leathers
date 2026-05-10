{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account — AURA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400;1,500&family=Syne:wght@400;500;600;700;800&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Playfair Display','serif'],
                        heading: ['Syne','sans-serif'],
                        body: ['Inter','sans-serif'],
                    },
                    colors: {
                        ink:   '#0B0B0F',
                        void:  '#080810',
                        pearl: '#F5F3EF',
                        mist:  '#E8E5DF',
                        warm:  '#C8B89A',
                        ember: '#E8643A',
                        sage:  '#7B9E87',
                        sky:   '#5B8FD4',
                    }
                }
            }
        }
    </script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --ink: #0B0B0F; --pearl: #F5F3EF; --warm: #C8B89A; --ember: #E8643A; }
        html { scroll-behavior: smooth; cursor: none; }
        body { font-family: 'Inter', sans-serif; background: var(--ink); color: var(--pearl); overflow-x: hidden; }

        /* Custom Cursor */
        #cursor {
            position: fixed;
            width: 10px;
            height: 10px;
            background: var(--warm);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            transition: transform .15s ease, width .3s ease, height .3s ease, background .3s ease;
            transform: translate(-50%, -50%);
        }
        #cursor-trail {
            position: fixed;
            width: 36px;
            height: 36px;
            border: 1px solid rgba(200, 184, 154, .35);
            border-radius: 50%;
            pointer-events: none;
            z-index: 9998;
            transition: transform .4s ease;
            transform: translate(-50%, -50%);
        }
        .cursor-expand #cursor {
            width: 50px;
            height: 50px;
            background: rgba(200, 184, 154, .12);
            border: 1px solid var(--warm);
        }
        .cursor-expand #cursor-trail {
            width: 8px;
            height: 8px;
            border: none;
            background: var(--warm);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        @keyframes checkmark {
            0% { opacity: 0; transform: scale(0) rotate(-45deg); }
            50% { transform: scale(1.2) rotate(10deg); }
            100% { opacity: 1; transform: scale(1) rotate(0); }
        }

        .animate-fade-in { animation: fadeIn 0.9s cubic-bezier(0.22,1,.36,1) forwards; }
        .animate-slide-left { animation: slideInLeft 0.9s cubic-bezier(0.22,1,.36,1) forwards; }
        .animate-slide-right { animation: slideInRight 0.9s cubic-bezier(0.22,1,.36,1) forwards; }
        .animate-checkmark { animation: checkmark 0.6s cubic-bezier(0.22,1,.36,1); }

        /* Staggered animations */
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
        .stagger-5 { animation-delay: 0.5s; }

        /* Glass effect */
        .glass { background: rgba(245, 243, 239, .04); backdrop-filter: blur(20px) saturate(1.5); border: 1px solid rgba(245, 243, 239, .08); }
        .glass-warm { background: rgba(200, 184, 154, .06); backdrop-filter: blur(16px); border: 1px solid rgba(200, 184, 154, .15); }

        /* Buttons */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--warm);
            color: var(--ink);
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            padding: 16px 36px;
            cursor: none;
            position: relative;
            overflow: hidden;
            transition: all .4s ease;
            border: none;
            border-radius: 2px;
            width: 100%;
            justify-content: center;
        }
        .btn-primary:hover { background: #D4C5AA; transform: translateY(-2px); box-shadow: 0 20px 40px rgba(200, 184, 154, .25); }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            color: var(--pearl);
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .15em;
            text-transform: uppercase;
            padding: 15px 36px;
            border: 1px solid rgba(245, 243, 239, .18);
            cursor: none;
            transition: all .4s ease;
            border-radius: 2px;
            width: 100%;
            justify-content: center;
        }
        .btn-secondary:hover { border-color: var(--warm); color: var(--warm); transform: translateY(-2px); }

        /* Form inputs */
        .form-input {
            width: 100%;
            background: rgba(245, 243, 239, .04);
            border: 1px solid rgba(245, 243, 239, .1);
            color: var(--pearl);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            padding: 14px 18px;
            outline: none;
            transition: border-color .3s ease, background .3s ease;
            border-radius: 2px;
        }
        .form-input::placeholder { color: rgba(245, 243, 239, .25); }
        .form-input:focus { border-color: var(--warm); background: rgba(200, 184, 154, .04); }

        /* Text gradient */
        .text-gradient {
            background: linear-gradient(135deg, #F5F3EF 0%, #C8B89A 40%, #F5F3EF 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 4s linear infinite;
        }

        /* Links */
        a { color: var(--warm); text-decoration: none; transition: color .3s ease; }
        a:hover { color: #D4C5AA; }

        /* Mesh background */
        .mesh-bg {
            background: radial-gradient(ellipse 80% 60% at 20% 10%, rgba(200, 184, 154, .07) 0%, transparent 60%),
                        radial-gradient(ellipse 60% 80% at 80% 90%, rgba(232, 100, 58, .05) 0%, transparent 60%),
                        #0B0B0F;
        }

        /* Divider */
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(200, 184, 154, .25), transparent);
        }

        /* Error styling */
        .error-box {
            background: rgba(232, 100, 58, .08);
            border: 1px solid rgba(232, 100, 58, .2);
            color: #E8643A;
            padding: 12px 16px;
            border-radius: 2px;
            font-size: 12px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Password strength indicator */
        .strength-bar {
            height: 3px;
            border-radius: 2px;
            background: rgba(245, 243, 239, .1);
            overflow: hidden;
            margin-top: 6px;
        }
        .strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease, background-color 0.3s ease;
        }
    </style>
</head>

<body class="mesh-bg">

<div id="cursor"></div>
<div id="cursor-trail"></div>

<div class="min-h-screen flex items-center justify-center px-6 py-20"
     x-data="{
        showPassword: false,
        passwordStrength: 0,
        agreeTerms: false,
        getPasswordStrength(pass) {
            if (!pass) return 0;
            let strength = 0;
            if (pass.length >= 8) strength++;
            if (/[a-z]/.test(pass) && /[A-Z]/.test(pass)) strength++;
            if (/\d/.test(pass)) strength++;
            if (/[^a-zA-Z0-9]/.test(pass)) strength++;
            return strength;
        },
        checkPassword(e) {
            this.passwordStrength = this.getPasswordStrength(e.target.value);
        }
     }">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="block text-center mb-12 group" style="cursor:none">
            <h1 class="font-display text-5xl font-medium tracking-[.3em] uppercase text-gradient group-hover:scale-105 transition-transform duration-300">AURA</h1>
            <p class="font-heading text-[10px] tracking-[.2em] uppercase mt-3" style="color:rgba(245,243,239,.3)">Redefine Your Style</p>
        </a>

        {{-- Main Container --}}
        <div class="glass-warm p-8 lg:p-10 rounded-sm animate-fade-in">

            {{-- Header --}}
            <div class="mb-8">
                <h2 class="font-display text-[2.5rem] font-light mb-2">Create <em class="italic text-warm">Account</em></h2>
                <p class="font-heading text-[11px] tracking-widest uppercase" style="color:rgba(245,243,239,.4)">
                    Join AURA and start shopping
                </p>
            </div>

            {{-- Flash Messages --}}
            @if($errors->any())
            <div class="error-box animate-slide-left mb-6">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                </svg>
                <div>
                    <p class="font-bold mb-1">Please fix the following errors:</p>
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                        <li class="text-[11px]">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Full Name --}}
                <div class="animate-slide-right stagger-1">
                    <label class="block font-heading font-bold text-[10px] tracking-[.15em] uppercase mb-2" style="color:rgba(245,243,239,.4)">
                        Full Name
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           placeholder="Your full name"
                           class="form-input"
                           required>
                    @error('name')<span class="text-ember text-[10px] mt-1 block">{{ $message }}</span>@enderror
                </div>

                {{-- Email Field --}}
                <div class="animate-slide-right stagger-2">
                    <label class="block font-heading font-bold text-[10px] tracking-[.15em] uppercase mb-2" style="color:rgba(245,243,239,.4)">
                        Email Address
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="you@example.com"
                           class="form-input"
                           required>
                    @error('email')<span class="text-ember text-[10px] mt-1 block">{{ $message }}</span>@enderror
                </div>

                {{-- Password Field --}}
                <div class="animate-slide-right stagger-3">
                    <label class="block font-heading font-bold text-[10px] tracking-[.15em] uppercase mb-2" style="color:rgba(245,243,239,.4)">
                        Password
                    </label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'"
                               name="password"
                               placeholder="••••••••"
                               class="form-input pr-12"
                               @input="checkPassword"
                               required>
                        <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-pearl/50 hover:text-warm transition-colors"
                                style="cursor:none">
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                            </svg>
                            <svg x-show="showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Password strength indicator --}}
                    <div class="strength-bar">
                        <div class="strength-fill" 
                             :style="{
                                width: (passwordStrength * 25) + '%',
                                'background-color': passwordStrength === 0 ? 'transparent' : 
                                                   passwordStrength === 1 ? '#E8643A' :
                                                   passwordStrength === 2 ? '#C8B89A' :
                                                   passwordStrength === 3 ? '#7B9E87' : '#7B9E87'
                             }"></div>
                    </div>
                    <p class="font-heading text-[9px] mt-2" style="color:rgba(245,243,239,.3)">
                        <span x-text="passwordStrength === 0 ? 'Enter a password' : 
                                     passwordStrength === 1 ? 'Weak password' :
                                     passwordStrength === 2 ? 'Fair password' :
                                     passwordStrength === 3 ? 'Good password' : 'Strong password'"></span>
                        (min 8 characters with numbers & symbols)
                    </p>

                    @error('password')<span class="text-ember text-[10px] mt-1 block">{{ $message }}</span>@enderror
                </div>

                {{-- Confirm Password --}}
                <div class="animate-slide-right stagger-4">
                    <label class="block font-heading font-bold text-[10px] tracking-[.15em] uppercase mb-2" style="color:rgba(245,243,239,.4)">
                        Confirm Password
                    </label>
                    <input type="password" name="password_confirmation"
                           placeholder="••••••••"
                           class="form-input"
                           required>
                    @error('password_confirmation')<span class="text-ember text-[10px] mt-1 block">{{ $message }}</span>@enderror
                </div>

                {{-- Terms & Conditions --}}
                <div class="animate-slide-right stagger-5 py-2">
                    <label class="flex items-start gap-3" style="cursor:none">
                        <input type="checkbox" name="agree_terms" x-model="agreeTerms" class="w-4 h-4 accent-warm mt-1" required>
                        <span class="font-heading text-[10px] leading-relaxed" style="color:rgba(245,243,239,.5)">
                            I agree to AURA's
                            <a href="#" class="text-warm hover:text-warm/80" style="cursor:none">Terms of Service</a>
                            and
                            <a href="#" class="text-warm hover:text-warm/80" style="cursor:none">Privacy Policy</a>
                        </span>
                    </label>
                </div>

                {{-- Divider --}}
                <div class="divider my-6"></div>

                {{-- Submit Button --}}
                <button type="submit" class="btn-primary animate-slide-right" :disabled="!agreeTerms" style="cursor:none" :style="{opacity: agreeTerms ? 1 : 0.5}">
                    <span>Create Account</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>

            </form>

            {{-- Divider --}}
            <div class="divider my-6"></div>

            {{-- Login Link --}}
            <div class="text-center">
                <p class="font-heading text-[11px] tracking-wider" style="color:rgba(245,243,239,.4)">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-warm hover:text-warm/80 font-semibold" style="cursor:none">
                        Sign in
                    </a>
                </p>
            </div>

        </div>

        {{-- Footer --}}
        <div class="text-center mt-8">
            <p class="font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.2)">
                Safe & Secure • SSL Encrypted
            </p>
        </div>

    </div>
</div>

<script>
    // Custom cursor
    const cursor = document.getElementById('cursor');
    const trail = document.getElementById('cursor-trail');
    let mx = 0, my = 0, tx = 0, ty = 0;

    document.addEventListener('mousemove', e => {
        mx = e.clientX;
        my = e.clientY;
        cursor.style.left = mx + 'px';
        cursor.style.top = my + 'px';
    });

    (function animate() {
        tx += (mx - tx) * 0.12;
        ty += (my - ty) * 0.12;
        trail.style.left = tx + 'px';
        trail.style.top = ty + 'px';
        requestAnimationFrame(animate);
    })();

    document.querySelectorAll('a,button,[style*="cursor:none"]').forEach(el => {
        el.addEventListener('mouseenter', () => document.body.classList.add('cursor-expand'));
        el.addEventListener('mouseleave', () => document.body.classList.remove('cursor-expand'));
    });
</script>

</body>
</html>