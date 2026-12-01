@if(session('new_credentials'))
@php
    $cred = session('new_credentials');
    $compName = $cred['company_name'] ?? 'Gas & Cylinder ERP';
    $uName = $cred['user_name'] ?? 'User';
    $uEmail = $cred['email'] ?? '';
    $uPass = $cred['password'] ?? '';
    $uRole = $cred['role'] ?? 'Company Admin';
    $uUrl = $cred['login_url'] ?? url('/login');
    $uPhone = preg_replace('/[^0-9]/', '', $cred['phone'] ?? '');

    // Format message for WhatsApp / Clipboard
    $shareText = "🔥 *Gas & Cylinder ERP - Account Credentials* 🔥\n\n"
               . "🏢 *Company:* " . $compName . "\n"
               . "👤 *User:* " . $uName . " (" . $uRole . ")\n"
               . "📧 *Email:* " . $uEmail . "\n"
               . "🔑 *Password:* " . $uPass . "\n"
               . "🌐 *Login URL:* " . $uUrl . "\n\n"
               . "⚠️ *Note:* Please keep these credentials confidential.";

    $waUrl = $uPhone 
        ? "https://api.whatsapp.com/send?phone=" . $uPhone . "&text=" . rawurlencode($shareText)
        : "https://api.whatsapp.com/send?text=" . rawurlencode($shareText);
@endphp

<!-- Credentials Pop-up Modal -->
<div class="modal fade show" id="credentialsModal" tabindex="-1" aria-labelledby="credentialsModalLabel" aria-modal="true" role="dialog" style="display: block; background-color: rgba(15, 23, 42, 0.65);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar-text avatar-sm bg-white text-primary rounded-circle">
                        <i class="feather-key fs-16"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold mb-0" id="credentialsModalLabel">
                            {{ !empty($cred['is_reset']) ? 'Password Reset Successful' : 'Account Credentials Generated' }}
                        </h5>
                        <small class="text-white-50">Share these login details directly with the company/user</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="closeCredentialsModal()"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Status Alerts -->
                @if(!empty($cred['email_sent']))
                    <div class="alert alert-success d-flex align-items-center mb-3 py-2 px-3 fs-13">
                        <i class="feather-check-circle me-2 fs-16"></i>
                        <span>An automated email with these credentials has been sent to <strong>{{ $uEmail }}</strong>.</span>
                    </div>
                @elseif(!empty($cred['email_error']))
                    <div class="alert alert-warning d-flex align-items-center mb-3 py-2 px-3 fs-13">
                        <i class="feather-alert-triangle me-2 fs-16"></i>
                        <span>Email delivery notice: {{ $cred['email_error'] }}. You can copy and share via WhatsApp below.</span>
                    </div>
                @endif

                <div class="card bg-soft-primary border border-primary-subtle mb-4">
                    <div class="card-body p-3">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="fs-11 text-uppercase text-muted fw-bold mb-1">Company</label>
                                <div class="fw-bold text-dark fs-14">
                                    <i class="feather-briefcase text-primary me-1"></i> {{ $compName }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="fs-11 text-uppercase text-muted fw-bold mb-1">User Name & Role</label>
                                <div class="fw-bold text-dark fs-14">
                                    <i class="feather-user text-primary me-1"></i> {{ $uName }} 
                                    <span class="badge bg-soft-primary text-primary ms-1">{{ $uRole }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="fs-11 text-uppercase text-muted fw-bold mb-1">Login Email / Username</label>
                                <div class="d-flex align-items-center justify-content-between bg-white px-2 py-1 rounded border">
                                    <span class="font-monospace text-dark fw-bold fs-13" id="credEmailText">{{ $uEmail }}</span>
                                    <button type="button" class="btn btn-sm btn-light py-0 px-2 text-muted" onclick="navigator.clipboard.writeText('{{ $uEmail }}'); alert('Email copied!');">
                                        <i class="feather-copy fs-12"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="fs-11 text-uppercase text-muted fw-bold mb-1">Password</label>
                                <div class="d-flex align-items-center justify-content-between bg-white px-2 py-1 rounded border">
                                    <span class="font-monospace text-danger fw-bold fs-14" id="credPasswordText">{{ $uPass }}</span>
                                    <button type="button" class="btn btn-sm btn-light py-0 px-2 text-muted" onclick="navigator.clipboard.writeText('{{ $uPass }}'); alert('Password copied!');">
                                        <i class="feather-copy fs-12"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="fs-11 text-uppercase text-muted fw-bold mb-1">Login URL</label>
                                <div class="d-flex align-items-center justify-content-between bg-white px-2 py-1 rounded border">
                                    <span class="font-monospace text-muted fs-12" id="credUrlText">{{ $uUrl }}</span>
                                    <button type="button" class="btn btn-sm btn-light py-0 px-2 text-muted" onclick="navigator.clipboard.writeText('{{ $uUrl }}'); alert('Login URL copied!');">
                                        <i class="feather-copy fs-12"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hidden Textarea for Copying Full Formatted Block -->
                <textarea id="fullFormattedCreds" style="position: absolute; left: -9999px;">{{ $shareText }}</textarea>

                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center pt-2">
                    <div class="d-flex gap-2">
                        <!-- Copy All Button -->
                        <button type="button" class="btn btn-primary" onclick="copyFullCredentials()">
                            <i class="feather-copy me-1"></i> Copy All Credentials
                        </button>

                        <!-- Share to WhatsApp Button -->
                        <a href="{{ $waUrl }}" target="_blank" class="btn btn-success">
                            <i class="feather-message-circle me-1"></i> Share via WhatsApp
                        </a>
                    </div>

                    <button type="button" class="btn btn-outline-secondary" onclick="closeCredentialsModal()">
                        <i class="feather-check me-1"></i> Done / Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyFullCredentials() {
        const text = document.getElementById('fullFormattedCreds').value;
        navigator.clipboard.writeText(text).then(function() {
            alert("Credentials copied to clipboard! You can now paste and send to the company.");
        }, function(err) {
            alert("Could not copy automatically. Please select the text manually.");
        });
    }

    function closeCredentialsModal() {
        const modal = document.getElementById('credentialsModal');
        if (modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
        }
    }
</script>
@endif
