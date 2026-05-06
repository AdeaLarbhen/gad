<section class="max-w-3xl mx-auto">

    <!-- WHITE CARD WRAPPER -->
    <div style="
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    ">

        <!-- HEADER -->
        <header style="margin-bottom: 20px;">
            <h2 style="font-size:18px; font-weight:600; color:#111827;">
                Profile Information
            </h2>

            <p style="margin-top:5px; font-size:13px; color:#6b7280;">
                Update your account's profile information and email address.
            </p>
        </header>

        <!-- EMAIL VERIFICATION FORM -->
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <!-- PROFILE FORM -->
        <form method="post" action="{{ route('profile.update') }}" style="display:flex; flex-direction:column; gap:16px;">
            @csrf
            @method('patch')

            <!-- NAME -->
            <div>
                <label for="name" style="font-size:13px; font-weight:500; color:#374151;">
                    Name
                </label>

                <input id="name"
                       name="name"
                       type="text"
                       value="{{ old('name', $user->name) }}"
                       required
                       autofocus
                       autocomplete="name"
                       style="
                           width:100%;
                           margin-top:6px;
                           padding:10px 12px;
                           border:1px solid #d1d5db;
                           border-radius:8px;
                           font-size:14px;
                           outline:none;
                       "
                       onfocus="this.style.borderColor='#4f46e5'"
                       onblur="this.style.borderColor='#d1d5db'">

                @error('name')
                    <p style="color:red; font-size:12px; margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>

            <!-- EMAIL -->
            <div>
                <label for="email" style="font-size:13px; font-weight:500; color:#374151;">
                    Email
                </label>

                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email', $user->email) }}"
                       required
                       autocomplete="username"
                       style="
                           width:100%;
                           margin-top:6px;
                           padding:10px 12px;
                           border:1px solid #d1d5db;
                           border-radius:8px;
                           font-size:14px;
                           outline:none;
                       "
                       onfocus="this.style.borderColor='#4f46e5'"
                       onblur="this.style.borderColor='#d1d5db'">

                @error('email')
                    <p style="color:red; font-size:12px; margin-top:5px;">{{ $message }}</p>
                @enderror

                <!-- EMAIL NOT VERIFIED -->
                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div style="margin-top:10px; font-size:13px; color:#6b7280;">

                        <p>
                            Your email address is unverified.
                        </p>

                        <button form="send-verification"
                                style="
                                    margin-top:6px;
                                    background:none;
                                    border:none;
                                    color:#4f46e5;
                                    text-decoration:underline;
                                    cursor:pointer;
                                    font-size:13px;
                                ">
                            Resend verification email
                        </button>

                        @if (session('status') === 'verification-link-sent')
                            <p style="margin-top:6px; color:#16a34a; font-size:13px;">
                                A new verification link has been sent to your email address.
                            </p>
                        @endif

                    </div>
                @endif
            </div>

            <!-- BUTTON ROW -->
            <div style="display:flex; align-items:center; gap:12px; margin-top:10px;">

                <button type="submit"
                        style="
                            background:#4f46e5;
                            color:white;
                            padding:10px 18px;
                            border:none;
                            border-radius:8px;
                            font-size:14px;
                            cursor:pointer;
                        "
                        onmouseover="this.style.background='#4338ca'"
                        onmouseout="this.style.background='#4f46e5'">
                    Save Changes
                </button>

                @if (session('status') === 'profile-updated')
                    <span style="font-size:13px; color:#16a34a;">
                        Saved successfully.
                    </span>
                @endif

            </div>

        </form>

    </div>

</section>