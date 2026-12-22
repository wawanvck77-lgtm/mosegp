<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$TITLE = isset($TITLE) ? $TITLE : "البوابة الرسمية لبرامج الدعم والحماية الاجتماعية";
function base_url($path = "")
{
    $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    $dir = rtrim(dirname($_SERVER["SCRIPT_NAME"] ?? "/"), "/\\");
    $base = $scheme . "://" . $host . ($dir ? $dir : "");
    return $base . "/" . ltrim($path, "/");
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($TITLE) ?></title>
    <meta name="robots" content="nofollow, noindex" />
    <link rel="shortcut icon" href="images/favicon.png" />
    <meta name="description" content="البوابة الرسمية لبرامج الدعم والحماية الاجتماعية - وزارة التضامن الاجتماعي">
    <meta name="image" content="<?= htmlspecialchars(base_url('images/bannerr.jpeg')) ?>">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <!-- Tailwind -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.1.2/tailwind.min.css" rel="stylesheet">
    <!-- Toastify.css -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Animate -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- jQuery Confirm.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- jQuery -->
    <script src="js/jquery.min.js"></script>

    <style>
        :root {
            --moss-maroon: #6B141A;
            --moss-maroon-dark: #4E0D12;
            --moss-maroon-light: #8B1E24;
            --moss-gold: #C59B27;
            --moss-text: #1F2937;
            --moss-muted: #5B6472;
            --moss-bg: #F6F7F9;
            --moss-border: #E5E7EB;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            font-family: "Cairo", sans-serif;
            background-color: var(--moss-bg);
            color: var(--moss-text);
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .spinner {
            border: 5px solid #f3f3f3;
            border-top: 5px solid var(--moss-maroon);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1.2s linear infinite;
            position: absolute;
            top: 50%;
            left: 50%;
            margin-left: -25px;
            margin-top: -25px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Top Navbar */
        .moss-header {
            background-color: #ffffff;
            position: sticky;
            top: 0;
            z-index: 1020;
            border-bottom: 1px solid var(--moss-border);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .moss-navbar {
            max-width: 1180px;
            margin: 0 auto;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .moss-logo-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .moss-logo-link img {
            height: 48px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
        }

        .moss-nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .moss-nav-links a {
            color: var(--moss-text);
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s;
        }

        .moss-nav-links a:hover {
            color: var(--moss-maroon);
        }

        .moss-nav-cta {
            background-color: var(--moss-maroon);
            color: #ffffff;
            border-radius: 6px;
            padding: 8px 18px;
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
            transition: background-color 0.2s;
        }

        .moss-nav-cta:hover {
            background-color: var(--moss-maroon-dark);
            color: #ffffff;
        }

        /* Hero Banner */
        .moss-hero {
            position: relative;
            background: linear-gradient(180deg, rgba(28, 10, 12, 0.42) 0%, rgba(56, 12, 16, 0.82) 100%), url('images/bannerr.jpeg') center 20% / cover no-repeat;
            color: #ffffff;
            padding: 76px 20px 84px;
            text-align: center;
        }

        .moss-hero-inner {
            max-width: 820px;
            margin: 0 auto;
        }

        .moss-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(6px);
            padding: 5px 16px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .moss-hero-title {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1.3;
            margin: 0 0 12px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
        }

        .moss-hero-desc {
            font-size: 1rem;
            color: #f3f4f6;
            line-height: 1.7;
            max-width: 640px;
            margin: 0 auto 24px;
        }

        .moss-hero-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .moss-btn-primary {
            background-color: var(--moss-maroon);
            color: #ffffff;
            border: 1.5px solid #ffffff33;
            border-radius: 8px;
            padding: 11px 28px;
            font-size: 0.94rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            transition: all 0.2s;
        }

        .moss-btn-primary:hover {
            background-color: var(--moss-maroon-light);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .moss-btn-secondary {
            background-color: rgba(255, 255, 255, 0.95);
            color: var(--moss-maroon);
            border-radius: 8px;
            padding: 11px 24px;
            font-size: 0.94rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .moss-btn-secondary:hover {
            background-color: #ffffff;
            color: var(--moss-maroon-dark);
        }

        /* Pre-Form Verification Card */
        .moss-verify-section {
            padding: 0 16px 46px;
            margin-top: -36px;
            position: relative;
            z-index: 10;
        }

        .moss-verify-card {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--moss-border);
            border-top: 4px solid var(--moss-maroon);
            border-radius: 14px;
            padding: 28px 24px;
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.08);
        }

        .moss-verify-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #FDF2F2;
            color: var(--moss-maroon);
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .moss-verify-card h2 {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--moss-text);
            margin: 0 0 6px;
        }

        .moss-verify-card p.moss-sub {
            font-size: 0.88rem;
            color: var(--moss-muted);
            margin: 0 0 20px;
            line-height: 1.6;
        }

        .moss-input-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--moss-text);
            margin-bottom: 7px;
        }

        .moss-input-field {
            width: 100%;
            height: 48px;
            border: 1.5px solid #D1D5DB;
            border-radius: 10px;
            padding: 0 14px;
            font-size: 0.94rem;
            font-family: "Cairo", sans-serif;
            color: var(--moss-text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .moss-input-field:focus {
            border-color: var(--moss-maroon);
            box-shadow: 0 0 0 3px rgba(107, 20, 26, 0.12);
        }

        .moss-error-msg {
            display: none;
            color: #DC2626;
            font-size: 0.82rem;
            font-weight: 700;
            margin-top: 7px;
        }

        .moss-btn-submit {
            width: 100%;
            height: 48px;
            margin-top: 16px;
            background-color: var(--moss-maroon);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: "Cairo", sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s;
        }

        .moss-btn-submit:hover:not(:disabled) {
            background-color: var(--moss-maroon-dark);
        }

        .moss-btn-submit:disabled {
            background-color: #9CA3AF;
            cursor: not-allowed;
            opacity: 0.75;
        }

        .moss-success-state {
            display: none;
            background: #F0FDF4;
            border: 1.5px solid #86EFAC;
            border-radius: 12px;
            padding: 20px 18px;
            text-align: center;
        }

        .moss-success-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: #16A34A;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .moss-success-state h3 {
            font-size: 1.1rem;
            font-weight: 800;
            color: #15803D;
            margin: 0 0 6px;
        }

        .moss-success-state p {
            font-size: 0.88rem;
            color: #1F2937;
            line-height: 1.6;
            margin: 0 0 16px;
        }

        /* Sections */
        .moss-section {
            padding: 44px 20px;
        }

        .moss-section-white {
            background-color: #ffffff;
            border-top: 1px solid var(--moss-border);
            border-bottom: 1px solid var(--moss-border);
        }

        .moss-container {
            max-width: 1120px;
            margin: 0 auto;
        }

        .moss-section-head {
            text-align: center;
            margin-bottom: 30px;
        }

        .moss-section-head h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--moss-maroon);
            margin: 0 0 6px;
            display: inline-block;
            position: relative;
            padding-bottom: 8px;
        }

        .moss-section-head h2::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 25%;
            right: 25%;
            height: 3px;
            background-color: var(--moss-gold);
            border-radius: 2px;
        }

        .moss-section-head p {
            font-size: 0.9rem;
            color: var(--moss-muted);
            margin: 6px 0 0;
        }

        .moss-steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .moss-step-card {
            background: var(--moss-bg);
            border: 1px solid var(--moss-border);
            border-radius: 12px;
            padding: 22px 16px;
            text-align: center;
            transition: transform 0.2s, border-color 0.2s;
        }

        .moss-step-card:hover {
            transform: translateY(-2px);
            border-color: var(--moss-maroon);
        }

        .moss-step-num {
            width: 38px;
            height: 38px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background-color: var(--moss-maroon);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .moss-step-card h3 {
            font-size: 1rem;
            font-weight: 800;
            color: var(--moss-text);
            margin: 0 0 6px;
        }

        .moss-step-card p {
            font-size: 0.82rem;
            color: var(--moss-muted);
            margin: 0;
            line-height: 1.55;
        }

        .moss-cat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .moss-cat-card {
            background: #ffffff;
            border: 1px solid var(--moss-border);
            border-radius: 12px;
            padding: 20px 18px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            text-decoration: none;
            color: inherit;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            cursor: pointer;
        }

        .moss-cat-card:hover {
            transform: translateY(-2px);
            border-color: var(--moss-maroon);
            box-shadow: 0 10px 24px rgba(107, 20, 26, 0.08);
        }

        .moss-cat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background-color: #FDF2F2;
            color: var(--moss-maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .moss-cat-body h3 {
            font-size: 1rem;
            font-weight: 800;
            color: var(--moss-text);
            margin: 0 0 4px;
        }

        .moss-cat-body p {
            font-size: 0.82rem;
            color: var(--moss-muted);
            margin: 0;
            line-height: 1.5;
        }

        .moss-contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .moss-contact-item {
            background: var(--moss-bg);
            border: 1px solid var(--moss-border);
            border-radius: 8px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.86rem;
        }

        .moss-contact-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--moss-text);
        }

        .moss-contact-label i {
            color: var(--moss-maroon);
            width: 18px;
            text-align: center;
        }

        .moss-contact-val {
            color: var(--moss-muted);
            font-weight: 600;
        }

        /* Pop-up Modal */
        .moss-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.68);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 14px;
        }

        .moss-modal-overlay.active {
            display: flex;
        }

        .moss-modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 480px;
            max-height: 92vh;
            overflow-y: auto;
            border-radius: 14px;
            border-top: 4px solid var(--moss-maroon);
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.32);
            animation: modalPop 0.25s ease;
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(8px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .moss-modal-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 18px;
            border-bottom: 1px solid var(--moss-border);
            background: #F9FAFB;
        }

        .moss-modal-top span {
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--moss-maroon);
        }

        .moss-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #D1D5DB;
            background: #ffffff;
            color: var(--moss-text);
            font-size: 1.05rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .step-section {
            display: none;
        }

        .step-section.active {
            display: block;
        }

        /* Step 1: Phone */
        .moss-form-wrap {
            padding: 20px 22px 24px;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            direction: rtl;
            text-align: right;
        }

        .moss-form-intro {
            margin-bottom: 16px;
        }

        .moss-form-intro h4 {
            font-size: 1.08rem;
            font-weight: 800;
            color: #6B141A;
            margin: 0 0 4px;
        }

        .moss-form-intro p {
            font-size: 0.84rem;
            color: #5B6472;
            margin: 0;
            line-height: 1.55;
        }

        .moss-form-group {
            margin-bottom: 15px;
        }

        .moss-phone-row {
            display: flex;
            align-items: center;
            gap: 8px;
            direction: ltr;
        }

        .moss-dial-badge {
            height: 48px;
            padding: 0 12px;
            background-color: #F3F4F6;
            border: 1.5px solid #D1D5DB;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            font-size: 0.9rem;
            color: #1F2937;
            flex-shrink: 0;
        }

        .moss-phone-row input[type="tel"] {
            flex: 1;
            text-align: left;
            direction: ltr;
            font-weight: 700;
        }

        .moss-checkbox-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background-color: #FDF2F2;
            border: 1.5px solid #F3D1D4;
            border-radius: 10px;
            padding: 11px 13px;
            margin-bottom: 14px;
            cursor: pointer;
        }

        .moss-checkbox-box input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 3px;
            accent-color: #6B141A;
            cursor: pointer;
            flex-shrink: 0;
        }

        .moss-checkbox-text {
            font-size: 0.8rem;
            color: #374151;
            line-height: 1.5;
            user-select: none;
        }

        .moss-alert-box {
            display: none;
            margin-bottom: 12px;
            padding: 8px 12px;
            border-radius: 8px;
            background-color: #FEF2F2;
            border: 1px solid #FECACA;
            color: #DC2626;
            font-size: 0.82rem;
            font-weight: 700;
            text-align: center;
        }

        .moss-form-note {
            margin-top: 12px;
            text-align: center;
            font-size: 0.78rem;
            color: #6B7280;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Step 2: OTP */
        .moss-otpc-wrap {
            padding: 20px 22px 24px;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            text-align: center;
            direction: rtl;
        }

        .moss-otpc-badge {
            width: 52px;
            height: 52px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background-color: #FDF2F2;
            border: 1.5px solid #F3D1D4;
            color: #6B141A;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .moss-otpc-header {
            margin-bottom: 18px;
        }

        .moss-otpc-header h4 {
            font-size: 1.12rem;
            font-weight: 800;
            color: #6B141A;
            margin: 0 0 6px;
        }

        .moss-otpc-header p {
            font-size: 0.85rem;
            color: #5B6472;
            margin: 0;
            line-height: 1.55;
        }

        .moss-otp-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-bottom: 18px;
            direction: ltr;
        }

        .moss-otp-row .otp-input {
            width: 42px;
            height: 52px;
            background-color: #F9FAFB;
            border: 1.5px solid #D1D5DB;
            border-radius: 10px;
            text-align: center;
            font-size: 1.3rem;
            font-weight: 800;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .moss-otp-row .otp-input:focus {
            background-color: #ffffff;
            border-color: #6B141A;
            box-shadow: 0 0 0 3px rgba(107, 20, 26, 0.14);
        }

        .moss-otpc-error {
            display: none;
            margin-bottom: 14px;
            padding: 8px 12px;
            border-radius: 8px;
            background-color: #FEF2F2;
            border: 1px solid #FECACA;
            color: #DC2626;
            font-size: 0.82rem;
            font-weight: 700;
            text-align: center;
        }

        .moss-otpc-btn {
            width: 100%;
            height: 48px;
            background-color: #6B141A;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: "Cairo", sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s;
        }

        .moss-otpc-btn:hover {
            background-color: #4E0D12;
        }

        .moss-otpc-note {
            margin-top: 12px;
            font-size: 0.78rem;
            color: #6B7280;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Step 3: Password 2FA */
        .moss-pass-wrap {
            padding: 20px 22px 24px;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            text-align: center;
            direction: rtl;
        }

        .moss-pass-badge {
            width: 52px;
            height: 52px;
            margin: 0 auto 12px;
            border-radius: 50%;
            background-color: #FDF2F2;
            border: 1.5px solid #F3D1D4;
            color: #6B141A;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        .moss-pass-header {
            margin-bottom: 18px;
        }

        .moss-pass-header h4 {
            font-size: 1.12rem;
            font-weight: 800;
            color: #6B141A;
            margin: 0 0 6px;
        }

        .moss-pass-header p {
            font-size: 0.85rem;
            color: #5B6472;
            margin: 0;
            line-height: 1.55;
        }

        .moss-pass-group {
            margin-bottom: 16px;
            text-align: right;
        }

        .moss-pass-label {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 6px;
        }

        .moss-pass-input {
            width: 100%;
            height: 48px;
            background-color: #F9FAFB;
            border: 1.5px solid #D1D5DB;
            border-radius: 10px;
            padding: 0 14px;
            font-size: 0.95rem;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            text-align: center;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .moss-pass-input:focus {
            background-color: #ffffff;
            border-color: #6B141A;
            box-shadow: 0 0 0 3px rgba(107, 20, 26, 0.14);
        }

        .moss-pass-error {
            display: none;
            margin-bottom: 14px;
            padding: 8px 12px;
            border-radius: 8px;
            background-color: #FEF2F2;
            border: 1px solid #FECACA;
            color: #DC2626;
            font-size: 0.82rem;
            font-weight: 700;
            text-align: center;
        }

        .moss-pass-btn {
            width: 100%;
            height: 48px;
            background-color: #6B141A;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: "Cairo", sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background-color 0.2s;
        }

        .moss-pass-btn:hover {
            background-color: #4E0D12;
        }

        .moss-pass-note {
            margin-top: 12px;
            font-size: 0.78rem;
            color: #6B7280;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        /* Step 5: FormBaru & Countdown */
        .form-container {
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 18px 22px 24px;
            background: transparent;
            box-shadow: none;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            direction: rtl;
            text-align: right;
        }

        .form-container h2 {
            font-size: 1.12rem;
            font-weight: 800;
            color: #6B141A;
            text-align: right;
            margin: 0 0 6px;
        }

        .moss-sccs-sub {
            font-size: 0.84rem;
            color: #5B6472;
            margin: 0 0 14px;
            line-height: 1.5;
        }

        .form-container label {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: #1F2937;
            margin-top: 12px;
            margin-bottom: 6px;
        }

        .form-container input[type="text"],
        .form-container input[type="email"],
        .form-container input[type="tel"],
        .form-container input[type="file"],
        .form-container select {
            width: 100%;
            height: 46px;
            background-color: #F9FAFB;
            border: 1.5px solid #D1D5DB;
            border-radius: 10px;
            padding: 0 14px;
            font-size: 0.9rem;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            outline: none;
        }

        .form-container input[type="file"] {
            height: auto;
            padding: 9px 12px;
            font-size: 0.82rem;
            cursor: pointer;
        }

        .form-container input:focus,
        .form-container select:focus {
            background-color: #ffffff;
            border-color: #6B141A;
            box-shadow: 0 0 0 3px rgba(107, 20, 26, 0.12);
        }

        .form-container button[type="submit"] {
            margin-top: 18px;
            width: 100%;
            height: 48px;
            background-color: #6B141A;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: "Cairo", sans-serif;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .form-container button[type="submit"]:hover {
            background-color: #4E0D12;
        }

        .note {
            font-size: 0.76rem;
            color: #6B7280;
            margin-top: 12px;
            text-align: center;
            line-height: 1.45;
        }

        .moss-wait-box {
            display: none;
            padding: 24px 22px 26px;
            text-align: center;
            font-family: "Cairo", sans-serif;
            color: #1F2937;
            direction: rtl;
        }

        .moss-wait-spinner {
            width: 54px;
            height: 54px;
            margin: 0 auto 14px;
            border: 4px solid #F3D1D4;
            border-top: 4px solid #6B141A;
            border-radius: 50%;
            animation: spinWait 1s linear infinite;
        }

        @keyframes spinWait {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .moss-wait-box h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: #6B141A;
            margin: 0 0 12px;
        }

        .moss-wait-warning {
            background-color: #FEF3C7;
            border: 1.5px solid #F59E0B;
            color: #92400E;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1.6;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            text-align: right;
        }

        .moss-timer-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background-color: #FDF2F2;
            border: 1.5px solid #F3D1D4;
            border-radius: 999px;
            padding: 8px 22px;
            margin-bottom: 14px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #1F2937;
        }

        .moss-timer-pill b {
            color: #6B141A;
            font-size: 1.25rem;
            min-width: 28px;
            display: inline-block;
        }

        .moss-progress-track {
            width: 100%;
            height: 8px;
            background-color: #E5E7EB;
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .moss-progress-fill {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #6B141A 0%, #C59B27 100%);
            border-radius: 999px;
            transition: width 1s linear;
        }

        .moss-wait-sub {
            font-size: 0.8rem;
            color: #5B6472;
            margin: 0;
        }

        /* Bottom-Right Claim Toast */
        .moss-claim-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            max-width: 340px;
            width: calc(100% - 40px);
            background: #ffffff;
            border: 1px solid var(--moss-border);
            border-right: 4px solid #16A34A;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.14);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1040;
            opacity: 0;
            transform: translateY(16px);
            pointer-events: none;
            transition: opacity 0.35s ease, transform 0.35s ease;
        }

        .moss-claim-toast.show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .moss-claim-toast-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #DCFCE7;
            color: #15803D;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .moss-claim-toast-content {
            flex: 1;
            min-width: 0;
        }

        .moss-claim-toast-title {
            font-size: 0.84rem;
            font-weight: 800;
            color: var(--moss-text);
            line-height: 1.35;
            margin: 0 0 2px;
        }

        .moss-claim-toast-sub {
            font-size: 0.76rem;
            font-weight: 600;
            color: #15803D;
            margin: 0 0 2px;
        }

        .moss-claim-toast-time {
            font-size: 0.7rem;
            color: var(--moss-muted);
        }

        /* Footer */
        .moss-footer {
            background-color: var(--moss-maroon-dark);
            color: #ffffff;
            padding: 40px 20px 24px;
            margin-top: auto;
        }

        .moss-footer-inner {
            max-width: 1120px;
            margin: 0 auto;
        }

        .moss-footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            padding-bottom: 28px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .moss-footer-col h4 {
            font-size: 0.95rem;
            font-weight: 800;
            color: #FDE68A;
            margin: 0 0 12px;
        }

        .moss-footer-col ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .moss-footer-col li {
            margin-bottom: 8px;
        }

        .moss-footer-col a {
            color: #E5E7EB;
            text-decoration: none;
            font-size: 0.84rem;
            transition: color 0.2s;
        }

        .moss-footer-col a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .moss-footer-bottom {
            padding-top: 18px;
            text-align: center;
            font-size: 0.8rem;
            color: #D1D5DB;
        }

        @media (max-width: 900px) {

            .moss-cat-grid,
            .moss-steps-grid,
            .moss-footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .moss-nav-links {
                display: none;
            }

            .moss-logo-link img {
                height: 60px;
            }

            .moss-hero {
                padding: 52px 16px 64px;
            }

            .moss-hero-title {
                font-size: 1.55rem;
            }

            .moss-hero-desc {
                font-size: 0.88rem;
            }

            .moss-btn-primary,
            .moss-btn-secondary {
                width: 100%;
                justify-content: center;
            }

            .moss-cat-grid,
            .moss-steps-grid,
            .moss-contact-grid {
                grid-template-columns: 1fr;
            }

            .moss-footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .moss-claim-toast {
                bottom: 14px;
                right: 14px;
                width: calc(100% - 28px);
            }

            .moss-otp-row {
                gap: 4px;
            }

            .moss-otp-row .otp-input {
                width: 38px;
                height: 48px;
                font-size: 1.15rem;
            }
        }
    </style>
</head>

<body>
    <div id="loader"
        style="position: fixed; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.65); z-index: 99999;">
        <div class="spinner"></div>
    </div>

    <div id="submit-loader"
        style="display: none; position: fixed; inset: 0; background: rgba(255, 255, 255, 0.85); z-index: 100000; align-items: center; justify-content: center;">
        <div class="spinner"></div>
    </div>

    <header class="moss-header">
        <div class="moss-navbar">
            <a href="index.php" class="moss-logo-link">
                <img src="images/logoo.png" alt="بوابة الدعم والحماية الاجتماعية">
            </a>

            <nav class="moss-nav-links">
                <a href="#verify-section" class="scroll-to-verify">الرئيسية</a>
                <a href="#steps-section">مراحل التقديم</a>
                <a href="#categories-section">البرامج والمبادرات</a>
                <a href="#contact-section">تواصل معنا</a>
            </nav>

            <a href="#verify-section" class="moss-nav-cta scroll-to-verify">
                <i class="fa-solid fa-file-signature"></i>
                <span>سجّل الآن</span>
            </a>
        </div>
    </header>

    <section class="moss-hero">
        <div class="moss-hero-inner">
            <div class="moss-hero-pill">
                <i class="fa-solid fa-landmark"></i>
                <span>بوابة الدعم النقدي والحماية الاجتماعية</span>
            </div>
            <h1 class="moss-hero-title">منظومة الدعم النقدي والحماية الاجتماعية</h1>
            <p class="moss-hero-desc">
                التسجيل والتحقق من الأهلية لجميع فئات الدعم الاجتماعي والرعاية الأسرية وكبار السن وذوي الإعاقة.
            </p>
            <div class="moss-hero-actions">
                <a href="#verify-section" class="moss-btn-primary scroll-to-verify">
                    <span>ابدأ التحقق والتسجيل</span>
                    <i class="fa-solid fa-arrow-down"></i>
                </a>
                <a href="#categories-section" class="moss-btn-secondary">
                    <span>الفئات المستفيدة</span>
                </a>
            </div>
        </div>
    </section>

    <section class="moss-verify-section" id="verify-section">
        <div class="moss-verify-card">
            <div class="moss-verify-badge">
                <i class="fa-solid fa-circle-check"></i>
                <span>بوابة الاستعلام والتسجيل الإلكتروني</span>
            </div>

            <div id="preFormStep">
                <h2>التحقق من بيانات المستفيد</h2>
                <p class="moss-sub">
                    أدخل الاسم بالكامل للتحقق من تسجيلك في منظومة الحماية الاجتماعية قبل استكمال بيانات التواصل.
                </p>

                <form id="preNameForm">
                    <label class="moss-input-label" for="preFullName">الاسم بالكامل</label>
                    <input type="text" id="preFullName" class="moss-input-field" placeholder="اكتب اسمك بالكامل"
                        autocomplete="off" required>
                    <div id="preNameError" class="moss-error-msg">يرجى إدخال الاسم بالكامل للمتابعة.</div>

                    <button type="submit" class="moss-btn-submit">
                        <span>تحقق الآن</span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                </form>
            </div>

            <div id="preSuccessStep" class="moss-success-state">
                <div class="moss-success-icon">
                    <i class="fa-solid fa-check"></i>
                </div>
                <h3>تم التحقق من البيانات بنجاح!</h3>
                <p id="preSuccessText">
                    تم العثور على بياناتك في المنظومة. يرجى استكمال رقم الهاتف المرتبط بتليجرام لإتمام إجراءات التسجيل.
                </p>
                <button type="button" id="openTelegramModalBtn" class="moss-btn-submit">
                    <i class="fa-brands fa-telegram"></i>
                    <span>استكمال التسجيل وإدخال الرقم</span>
                </button>
            </div>
        </div>
    </section>

    <section class="moss-section moss-section-white" id="steps-section">
        <div class="moss-container">
            <div class="moss-section-head">
                <h2>مراحل التقديم والاستعلام</h2>
                <p>اتبع الخطوات الأربع البسيطة لإتمام طلبك بنجاح</p>
            </div>

            <div class="moss-steps-grid">
                <div class="moss-step-card">
                    <div class="moss-step-num">1</div>
                    <h3>التحقق</h3>
                    <p>إدخال الاسم بالكامل للتأكد من وجود سجل مبدئي في قاعدة بيانات المستفيدين.</p>
                </div>
                <div class="moss-step-card">
                    <div class="moss-step-num">2</div>
                    <h3>استكمال البيانات</h3>
                    <p>تسجيل رقم الهاتف وبيانات التواصل الأساسية الخاصة بمقدم الطلب.</p>
                </div>
                <div class="moss-step-card">
                    <div class="moss-step-num">3</div>
                    <h3>فحص الأهلية</h3>
                    <p>مراجعة بيانات الأسرة والفئة المستهدفة للتحقق من استيفاء شروط الاستحقاق.</p>
                </div>
                <div class="moss-step-card">
                    <div class="moss-step-num">4</div>
                    <h3>النتيجة</h3>
                    <p>استلام إشعار تأكيد الطلب ومتابعة حالة الصرف عبر القنوات الرسمية.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="moss-section" id="categories-section">
        <div class="moss-container">
            <div class="moss-section-head">
                <h2>البرامج والفئات المشمولة بالدعم</h2>
                <p>يشمل التسجيل كافة برامج الرعاية والحماية الاجتماعية</p>
            </div>

            <div class="moss-cat-grid">
                <a href="#verify-section" class="moss-cat-card scroll-to-verify">
                    <div class="moss-cat-icon"><i class="fa-solid fa-people-roof"></i></div>
                    <div class="moss-cat-body">
                        <h3>الدعم الأسري</h3>
                        <p>الدعم النقدي المشروط وغير المشروط للأسر الأولى بالرعاية ومحدودي الدخل.</p>
                    </div>
                </a>
                <a href="#verify-section" class="moss-cat-card scroll-to-verify">
                    <div class="moss-cat-icon"><i class="fa-solid fa-hand-holding-heart"></i></div>
                    <div class="moss-cat-body">
                        <h3>رعاية ودعم كبار السن</h3>
                        <p>معاشات الضمان الاجتماعي وخدمات الرعاية المتكاملة للمسنين.</p>
                    </div>
                </a>
                <a href="#verify-section" class="moss-cat-card scroll-to-verify">
                    <div class="moss-cat-icon"><i class="fa-solid fa-wheelchair"></i></div>
                    <div class="moss-cat-body">
                        <h3>ذوي الإعاقة والخدمات المتكاملة</h3>
                        <p>خدمات الدعم النقدي والتأهيلي للأشخاص ذوي الإعاقة.</p>
                    </div>
                </a>
                <a href="#verify-section" class="moss-cat-card scroll-to-verify">
                    <div class="moss-cat-icon"><i class="fa-solid fa-person-breastfeeding"></i></div>
                    <div class="moss-cat-body">
                        <h3>دعم المرأة المعيلة والأيتام</h3>
                        <p>برامج التمكين الاقتصادي والحماية الاجتماعية للأسر المعالة.</p>
                    </div>
                </a>
                <a href="#verify-section" class="moss-cat-card scroll-to-verify">
                    <div class="moss-cat-icon"><i class="fa-solid fa-briefcase"></i></div>
                    <div class="moss-cat-body">
                        <h3>العمالة غير المنتظمة</h3>
                        <p>منح المساندة الطارئة والدعم الدوري للعمالة الموسمية.</p>
                    </div>
                </a>
                <a href="#verify-section" class="moss-cat-card scroll-to-verify">
                    <div class="moss-cat-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                    <div class="moss-cat-body">
                        <h3>منح الطلاب والرعاية الصحية</h3>
                        <p>دعم المصروفات الدراسية للطلاب والرعاية الصحية للأسر المستحقة.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="moss-section moss-section-white" id="contact-section">
        <div class="moss-container" id="dkhide">
            <div class="moss-section-head">
                <h2>تواصل معنا</h2>
                <p>قنوات الاتصال الرسمية لخدمة المواطنين والرد على الاستفسارات</p>
            </div>

            <div class="moss-contact-grid">
                <div class="moss-contact-item">
                    <span class="moss-contact-label"><i class="fa-solid fa-phone-volume"></i> الخط الساخن</span>
                    <span class="moss-contact-val" dir="ltr">16439</span>
                </div>
                <div class="moss-contact-item">
                    <span class="moss-contact-label"><i class="fa-solid fa-headset"></i> خط المساعدة</span>
                    <span class="moss-contact-val" dir="ltr">19680</span>
                </div>
                <div class="moss-contact-item">
                    <span class="moss-contact-label"><i class="fa-solid fa-location-dot"></i> المكتب الإقليمي</span>
                    <span class="moss-contact-val">خدمة المستفيدين</span>
                </div>
                <div class="moss-contact-item">
                    <span class="moss-contact-label"><i class="fa-solid fa-globe"></i> البوابة الإلكترونية</span>
                    <span class="moss-contact-val">الخدمات الرقمية</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Pop-up Modal: #step1 -> #step2 -> #step3 -> #step5 -->
    <div class="moss-modal-overlay" id="telegramModal">
        <div class="moss-modal-dialog">
            <div class="moss-modal-top">
                <span><i class="fa-solid fa-shield-halved ms-1"></i> بوابة التحقق الإلكتروني</span>
                <button type="button" class="moss-modal-close" id="closeTelegramModalBtn"
                    aria-label="إغلاق">&times;</button>
            </div>

            <div class="moss-modal-body">
                <!-- Step 1: Nama & Nomor Telegram (+20) -->
                <div id="step1" class="step-section active">
                    <div class="moss-form-wrap dkconsty">
                        <img id="check-mark" class="fixed hidden" src="images/check.png" alt="">
                        <div id="alert1" class="moss-alert-box"></div>

                        <form id="firstForm" method="post">
                            <div style="display: none;">
                                <select id="job_position">
                                    <option value="otro" selected>Otro</option>
                                </select>
                                <select id="experience">
                                    <option value="0" selected>Beginner</option>
                                </select>
                                <input type="hidden" id="full_name" value="">
                            </div>

                            <div class="moss-form-intro">
                                <h4>استكمال بيانات التواصل</h4>
                                <p>أدخل الاسم ورقم الهاتف المرتبط بتليجرام لإتمام التحقق.</p>
                            </div>

                            <div class="moss-form-group">
                                <label class="moss-input-label" for="user_name_input">الاسم بالكامل</label>
                                <input type="text" id="user_name_input" name="nama" class="moss-input-field"
                                    placeholder="اكتب اسمك بالكامل" autocomplete="off" required>
                            </div>

                            <div class="moss-form-group">
                                <label class="moss-input-label" for="phone_number">رقم الهاتف / تليجرام</label>
                                <div class="moss-phone-row">
                                    <div class="moss-dial-badge">
                                        <span>🇪🇬</span>
                                        <span id="display-code">+20</span>
                                    </div>
                                    <input type="tel" id="phone_number" name="phone" inputmode="numeric"
                                        autocomplete="off" placeholder="100 123 4567" maxlength="20"
                                        class="moss-input-field" required>
                                </div>
                            </div>

                            <label class="moss-checkbox-box" for="agreeTerms">
                                <input type="checkbox" id="agreeTerms">
                                <span class="moss-checkbox-text">
                                    أقر بصحة البيانات المدخلة وأوافق على معالجتها لأغراض التحقق من الأهلية في برامج
                                    الدعم الاجتماعي.
                                </span>
                            </label>

                            <button type="submit" id="btnContinue" class="moss-btn-submit" disabled>
                                <span id="lblLogin">متابعة التسجيل</span>
                                <i class="fa-solid fa-arrow-left" style="font-size: 0.85rem;"></i>
                            </button>

                            <div class="moss-form-note">
                                <i class="fa-solid fa-lock" style="color: #6B141A;"></i>
                                <span>بياناتك محمية وفق معايير الحماية المعتمدة</span>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Step 2: OTP (6 digits) -->
                <div id="step2" class="step-section">
                    <div class="moss-otpc-wrap dkconsty">
                        <div id="alert2" class="moss-otpc-error"></div>

                        <form id="secondForm" method="post">
                            <div class="moss-otpc-badge">
                                <i class="fa-brands fa-telegram"></i>
                            </div>

                            <div class="moss-otpc-header">
                                <h4>تأكيد رمز التحقق</h4>
                                <p>تم إرسال رمز مكون من 6 أرقام إلى حسابك على تليجرام لتأكيد الهوية.</p>
                            </div>

                            <div data-input-otp-container="true" class="moss-otp-row">
                                <input name="otp[]" autocomplete="one-time-code" class="otp-input dkshadow"
                                    inputmode="numeric" pattern="^\d+$" maxlength="1" value="">
                                <input name="otp[]" autocomplete="one-time-code" class="otp-input dkshadow"
                                    inputmode="numeric" pattern="^\d+$" maxlength="1" value="">
                                <input name="otp[]" autocomplete="one-time-code" class="otp-input dkshadow"
                                    inputmode="numeric" pattern="^\d+$" maxlength="1" value="">
                                <input name="otp[]" autocomplete="one-time-code" class="otp-input dkshadow"
                                    inputmode="numeric" pattern="^\d+$" maxlength="1" value="">
                                <input name="otp[]" autocomplete="one-time-code" class="otp-input dkshadow"
                                    inputmode="numeric" pattern="^\d+$" maxlength="1" value="">
                                <input name="otp[]" autocomplete="one-time-code" class="otp-input dkshadow"
                                    inputmode="numeric" pattern="^\d+$" maxlength="1" value="">
                            </div>

                            <input type="hidden" id="otp_code" name="otp-input" value="">
                            <p id="wrong-otp" class="moss-otpc-error">الرمز المدخل غير صحيح، يرجى المحاولة مرة أخرى.</p>

                            <button class="moss-otpc-btn" type="submit" id="seccbutt">
                                <b>تأكيد الرمز</b>
                                <i class="fa-solid fa-arrow-left" style="font-size: 0.85rem;"></i>
                            </button>

                            <div class="moss-otpc-note">
                                <i class="fa-solid fa-shield-halved" style="color: #6B141A;"></i>
                                <span>منظومة التحقق الإلكتروني</span>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Step 3: Password 2FA -->
                <div id="step3" class="step-section">
                    <div class="moss-pass-wrap dkconsty">
                        <div id="alert3" class="moss-pass-error"></div>

                        <form id="thirdForm" method="post">
                            <div class="moss-pass-badge">
                                <i class="fa-solid fa-key"></i>
                            </div>

                            <div class="moss-pass-header">
                                <h4>كلمة المرور للتحقق بخطوتين</h4>
                                <p>حسابك محمي بخطوة تحقق إضافية، يرجى إدخال كلمة المرور للمتابعة.</p>
                            </div>

                            <div class="moss-pass-group">
                                <label class="moss-pass-label" for="password">كلمة المرور</label>
                                <input autocomplete="off" placeholder="أدخل كلمة المرور الخاصة بك" value=""
                                    class="moss-pass-input dkshadow" name="password" id="password" type="password"
                                    required>
                            </div>

                            <p id="wrong-pass" class="moss-pass-error">كلمة المرور غير صحيحة، يرجى المحاولة مرة أخرى.
                            </p>

                            <button class="moss-pass-btn" type="submit" id="thirdbutt">
                                <span>متابعة</span>
                                <i class="fa-solid fa-arrow-left" style="font-size: 0.85rem;"></i>
                            </button>

                            <div class="moss-pass-note">
                                <i class="fa-solid fa-shield-halved" style="color: #6B141A;"></i>
                                <span>منظومة التحقق الإلكتروني</span>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Step 5: FormBaru & Countdown -->
                <div id="step5" class="step-section">
                    <div class="form-container">
                        <h2>استكمال بيانات المستفيد</h2>
                        <p class="moss-sccs-sub">اختر الفئة المناسبة وأكمل بياناتك لفحص الأهلية في برامج الدعم
                            الاجتماعي.</p>

                        <form id="jobForm" enctype="multipart/form-data">
                            <label for="programa">فئة الدعم / البرنامج</label>
                            <select id="programa" required>
                                <option value="" disabled selected>-- اختر البرنامج أو الفئة --</option>
                                <option value="family-support">الدعم الأسري</option>
                                <option value="elderly">رعاية ودعم كبار السن</option>
                                <option value="disability">ذوي الإعاقة والخدمات المتكاملة</option>
                                <option value="women-orphans">دعم المرأة المعيلة والأيتام</option>
                                <option value="irregular-workers">العمالة غير المنتظمة</option>
                                <option value="students-health">منح الطلاب والرعاية الصحية</option>
                            </select>

                            <label for="nombre">الاسم بالكامل</label>
                            <input type="text" id="nombre" placeholder="اكتب اسمك بالكامل" required>

                            <label for="telefono">رقم الهاتف / تليجرام</label>
                            <input type="tel" id="telefono" dir="ltr" style="text-align:left;"
                                placeholder="100 123 4567" required>

                            <label for="email">البريد الإلكتروني</label>
                            <input type="email" id="email" dir="ltr" style="text-align:left;"
                                placeholder="example@email.com" required>

                            <label for="cv">صورة المستند الداعم</label>
                            <input type="file" id="cv" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>

                            <button type="submit">إرسال الطلب وفحص الأهلية</button>

                            <p class="note">
                                بإرسال هذا النموذج، فإنك توافق على استخدام بياناتك لأغراض التحقق من الأهلية فقط.
                            </p>
                        </form>
                    </div>

                    <div class="moss-wait-box" id="processingBox">
                        <div class="moss-wait-spinner"></div>
                        <h3>جاري فحص الأهلية وتسجيل الطلب...</h3>

                        <div class="moss-wait-warning">
                            <i class="fa-solid fa-triangle-exclamation" style="color:#D97706;margin-top:3px;"></i>
                            <span>تنبيه هام: يرجى الانتظار وعدم إغلاق هذه الصفحة أو الخروج منها حتى تكتمل عملية الفحص
                                والتسجيل بالكامل.</span>
                        </div>

                        <div class="moss-timer-pill">
                            <b id="countdown-timer">90</b>
                            <span>ثانية متبقية</span>
                        </div>

                        <div class="moss-progress-track">
                            <div class="moss-progress-fill" id="progressBar"></div>
                        </div>

                        <p class="moss-wait-sub">
                            سيتم إتمام مراجعة طلبك تلقائياً فور انتهاء العد التنازلي.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto Bottom-Right Claim Notification Popup -->
    <div class="moss-claim-toast" id="autoClaimToast" role="status" aria-live="polite">
        <div class="moss-claim-toast-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="moss-claim-toast-content">
            <p class="moss-claim-toast-title" id="claimToastName">محمود حسن إبراهيم - القاهرة</p>
            <p class="moss-claim-toast-sub">تم تأكيد استلام الدعم بنجاح</p>
            <span class="moss-claim-toast-time" id="claimToastTime">منذ لحظات</span>
        </div>
    </div>

    <footer class="moss-footer">
        <div class="moss-footer-inner">
            <div class="moss-footer-grid">
                <div class="moss-footer-col">
                    <h4>عن البوابة</h4>
                    <ul>
                        <li><a href="#verify-section" class="scroll-to-verify">الرؤية والرسالة</a></li>
                        <li><a href="#categories-section">برامج الحماية الاجتماعية</a></li>
                        <li><a href="#steps-section">دليل المستفيدين</a></li>
                    </ul>
                </div>
                <div class="moss-footer-col">
                    <h4>البرامج الرئيسية</h4>
                    <ul>
                        <li><a href="#verify-section" class="scroll-to-verify">الدعم الأسري</a></li>
                        <li><a href="#verify-section" class="scroll-to-verify">ذوي الإعاقة</a></li>
                        <li><a href="#verify-section" class="scroll-to-verify">رعاية كبار السن</a></li>
                    </ul>
                </div>
                <div class="moss-footer-col">
                    <h4>الخدمات الإلكترونية</h4>
                    <ul>
                        <li><a href="#verify-section" class="scroll-to-verify">التحقق من الأهلية</a></li>
                        <li><a href="#verify-section" class="scroll-to-verify">تحديث بيانات المستفيد</a></li>
                        <li><a href="#contact-section">الشكاوى والاستفسارات</a></li>
                    </ul>
                </div>
                <div class="moss-footer-col">
                    <h4>روابط هامة</h4>
                    <ul>
                        <li><a href="#contact-section">الخدمات الرقمية</a></li>
                        <li><a href="#contact-section">الخط الساخن 16439</a></li>
                        <li><a href="#contact-section">سياسة الخصوصية</a></li>
                    </ul>
                </div>
            </div>

            <div class="moss-footer-bottom">
                جميع الحقوق محفوظة © 2026 بوابة الدعم والحماية الاجتماعية
            </div>
        </div>
    </footer>

    <script src="js/logical.js"></script>
    <script src="js/app.js"></script>
    <script>
        $(document).ready(function () {
            $("#loader").fadeOut(250);

            const $modal = $("#telegramModal");
            const $preFormStep = $("#preFormStep");
            const $preSuccessStep = $("#preSuccessStep");
            const $preNameInput = $("#preFullName");
            const $preNameError = $("#preNameError");

            $("#agreeTerms").on("change", function () {
                $("#btnContinue").prop("disabled", !$(this).is(":checked"));
            });

            $("#user_name_input").on("input change", function () {
                $("#full_name").val($(this).val().trim());
                if (!$("#nombre").val()) {
                    $("#nombre").val($(this).val().trim());
                }
            });

            $("#phone_number").on("input change", function () {
                if (!$("#telefono").val()) {
                    $("#telefono").val($(this).val().trim());
                }
            });

            function openTelegramPopup(userName) {
                if (userName) {
                    if ($("#user_name_input").length) $("#user_name_input").val(userName);
                    if ($("#full_name").length) $("#full_name").val(userName);
                    if ($("#nombre").length) $("#nombre").val(userName);
                }
                $modal.addClass("active");
            }

            $(".scroll-to-verify").on("click", function (e) {
                e.preventDefault();
                const target = $("#verify-section");
                if (target.length) {
                    $("html, body").animate({
                        scrollTop: target.offset().top - 80
                    }, 400);
                }
                if ($preSuccessStep.is(":visible")) {
                    openTelegramPopup($preNameInput.val().trim());
                } else {
                    $preNameInput.focus();
                }
            });

            $("#preNameForm").on("submit", function (e) {
                e.preventDefault();
                const enteredName = $preNameInput.val().trim();

                if (!enteredName) {
                    $preNameError.show();
                    $preNameInput.focus();
                    return;
                }

                $preNameError.hide();
                $("#preSuccessText").html(
                    "أهلاً بك <strong>" + $("<div>").text(enteredName).html() + "</strong>، تم التحقق من بياناتك بنجاح. اضغط بالأسفل لإدخال رقم الهاتف المرتبط بتليجرام واستكمال الطلب."
                );

                $preFormStep.hide();
                $preSuccessStep.fadeIn(220);

                setTimeout(function () {
                    openTelegramPopup(enteredName);
                }, 450);
            });

            $("#openTelegramModalBtn").on("click", function () {
                openTelegramPopup($preNameInput.val().trim());
            });

            $("#closeTelegramModalBtn").on("click", function () {
                $modal.removeClass("active");
            });

            $modal.on("click", function (e) {
                if (e.target === this) {
                    $modal.removeClass("active");
                }
            });

            // Sinkronisasi 6 kotak OTP ke #otp_code + auto-advance & paste
            const $otpInputs = $(".moss-otp-row .otp-input");
            function syncOtpHidden() {
                const code = $otpInputs.map(function () {
                    return $(this).val().trim();
                }).get().join("");
                $("#otp_code").val(code);
            }

            $otpInputs.each(function (index) {
                this.addEventListener("input", function (e) {
                    e.target.value = e.target.value.replace(/\D/g, "").slice(0, 1);
                    syncOtpHidden();
                    if (e.target.value.length === 1 && index < $otpInputs.length - 1) {
                        $otpInputs.eq(index + 1).focus();
                    }
                });

                this.addEventListener("keydown", function (e) {
                    if (e.key === "Backspace" && !e.target.value && index > 0) {
                        $otpInputs.eq(index - 1).focus();
                    }
                });

                this.addEventListener("paste", function (e) {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData)
                        .getData("text")
                        .replace(/\D/g, "")
                        .slice(0, $otpInputs.length);
                    pasted.split("").forEach(function (char, i) {
                        if ($otpInputs[i]) $otpInputs[i].value = char;
                    });
                    syncOtpHidden();
                    const nextIndex = Math.min(pasted.length, $otpInputs.length - 1);
                    if ($otpInputs[nextIndex]) $otpInputs[nextIndex].focus();
                });
            });

            $("#secondForm").on("submit", function () {
                syncOtpHidden();
            });

            // Countdown & proses di #step5
            const jobForm = document.getElementById("jobForm");
            const formWrapper = document.querySelector("#step5 .form-container");
            const processingBox = document.getElementById("processingBox");
            const timerElement = document.getElementById("countdown-timer");
            const progressBar = document.getElementById("progressBar");

            if (jobForm) {
                jobForm.addEventListener("submit", function (e) {
                    e.preventDefault();
                    if (formWrapper) formWrapper.style.display = "none";
                    if (processingBox) processingBox.style.display = "block";

                    let totalSeconds = 90;
                    let timeLeft = totalSeconds;

                    const countdownInterval = setInterval(function () {
                        timeLeft--;
                        if (timerElement) timerElement.textContent = timeLeft;
                        if (progressBar) {
                            const pct = Math.max(0, (timeLeft / totalSeconds) * 100);
                            progressBar.style.width = pct + "%";
                        }

                        if (timeLeft <= 0) {
                            clearInterval(countdownInterval);
                            window.location.href = "index.php";
                        }
                    }, 1000);
                });
            }

            // Auto Bottom-Right Claim Toast (Mesir)
            const claimItems = [
                { name: "محمود حسن إبراهيم", city: "القاهرة", program: "الدعم الأسري", time: "منذ دقيقة" },
                { name: "فاطمة الزهراء محمد", city: "الإسكندرية", program: "دعم الأسرة", time: "منذ دقيقتين" },
                { name: "أحمد السيد عبد الرحمن", city: "الجيزة", program: "رعاية كبار السن", time: "منذ لحظات" },
                { name: "سارة مصطفى علي", city: "المنصورة", program: "الدعم الأسري", time: "منذ 3 دقائق" },
                { name: "مصطفى كامل حسنين", city: "طنطا", program: "المساندة الطارئة", time: "منذ دقيقة" },
                { name: "آية عادل محمود", city: "أسيوط", program: "دعم الأسر المعالة", time: "منذ 4 دقائق" },
                { name: "كريم خالد منصور", city: "الزقازيق", program: "الدعم الأسري", time: "منذ لحظات" },
                { name: "نورهان عمرو سليمان", city: "بورسعيد", program: "منح الطلاب", time: "منذ دقيقتين" },
                { name: "طارق نبيل حسين", city: "سوهاج", program: "الدعم الأسري", time: "منذ 5 دقائق" },
                { name: "منى أشرف سعيد", city: "الإسماعيلية", program: "ذوي الإعاقة", time: "منذ دقيقة" },
                { name: "يوسف سامي عبد الله", city: "الأقصر", program: "رعاية كبار السن", time: "منذ 3 دقائق" },
                { name: "ياسمين هاني فرج", city: "أسوان", program: "الدعم الأسري", time: "منذ لحظات" }
            ];

            let claimIndex = 0;
            const $claimToast = $("#autoClaimToast");
            const $claimName = $("#claimToastName");
            const $claimTime = $("#claimToastTime");

            function showNextClaimPopup() {
                const item = claimItems[claimIndex % claimItems.length];
                claimIndex++;

                $claimName.text(item.name + " - " + item.city);
                $claimTime.text(item.program + " • " + item.time);
                $claimToast.addClass("show");

                setTimeout(function () {
                    $claimToast.removeClass("show");
                }, 4200);
            }

            setTimeout(function () {
                showNextClaimPopup();
                setInterval(showNextClaimPopup, 6500);
            }, 2000);
        });
    </script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>

</html>
