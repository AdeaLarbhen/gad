<section class="max-w-3xl mx-auto">

    <!-- WHITE CARD -->
    <div style="
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        margin-top: 20px;
    ">

        <!-- HEADER -->
        <header style="margin-bottom: 20px;">
            <h2 style="font-size:18px; font-weight:600; color:#111827;">
                Update Password
            </h2>

            <p style="margin-top:5px; font-size:13px; color:#6b7280;">
                Ensure your account is using a long, random password to stay secure.
            </p>
        </header>

        <!-- FORM -->
        <form method="post" action="{{ route('password.update') }}"
              style="display:flex; flex-direction:column; gap:16px;">
            @csrf
            @method('put')

            <!-- CURRENT PASSWORD -->
            <div>
                <label style="font-size:13px; font-weight:500; color:#374151;">
                    Current Password
                </label>

                <input id="update_password_current_password"
                       name="current_password"
                       type="password"
                       autocomplete="current-password"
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

                @error('current_password', 'updatePassword')
                    <p style="color:red; font-size:12px; margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- NEW PASSWORD -->
            <div>
                <label style="font-size:13px; font-weight:500; color:#374151;">
                    New Password
                </label>

                <input id="update_password_password"
                       name="password"
                       type="password"
                       autocomplete="new-password"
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

                @error('password', 'updatePassword')
                    <p style="color:red; font-size:12px; margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- CONFIRM PASSWORD -->
            <div>
                <label style="font-size:13px; font-weight:500; color:#374151;">
                    Confirm Password
                </label>

                <input id="update_password_password_confirmation"
                       name="password_confirmation"
                       type="password"
                       autocomplete="new-password"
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

                @error('password_confirmation', 'updatePassword')
                    <p style="color:red; font-size:12px; margin-top:5px;">
                        {{ $message }}
                    </p>
                @enderror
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
                    Update Password
                </button>

                @if (session('status') === 'password-updated')
                    <span style="font-size:13px; color:#16a34a;">
                        Password updated successfully.
                    </span>
                @endif

            </div>

        </form>

    </div>

</section>