<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">

    <meta name="theme-color" content="#2d7a4f">
    <meta name="msapplication-TileColor" content="#2d7a4f">
    <meta name="msapplication-navbutton-color" content="#2d7a4f">
    <meta name="format-detection" content="telephone=no">
    <meta name="HandheldFriendly" content="true">
    <meta name="MobileOptimized" content="width">
    <meta name="description" content="Casa Rafael Hotel Booking & Billing System">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('img/Casa.jpg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('img/Casa.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/Casa.jpg') }}">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    

    
    <title>@yield('title', 'Casa Rafael - Booking & Billing')</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/analog-clock.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom-calendar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom-dropdowns.css') }}" rel="stylesheet">
    <link href="{{ asset('css/guest-theme.css') }}" rel="stylesheet">
    
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_green.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <style>
        :root {
            --primary: #2d7a4f;
            --secondary: #8392ab;
            --success: #82d616;
            --info: #17c1e8;
            --warning: #fbcf33;
            --danger: #ea0606;
            --dark: #344767;
            --light: #e9ecef;
            --casa-green: #2d7a4f;
            --casa-light-green: #7fb892;
            --ios-blue: #007AFF;
            --android-green: #4CAF50;
            --material-blue: #2196F3;
        }
        
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box;
            -webkit-tap-highlight-color: rgba(45, 122, 79, 0.2);
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif; 
            background: #f0f2f5; 
            color: #67748e;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overscroll-behavior: none;
            touch-action: manipulation;
        }
        
        /* Mobile-first responsive design */
        html {
            font-size: 16px;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        
        /* Touch and gesture optimizations */
        .touch-optimized {
            min-height: 44px;
            min-width: 44px;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .touch-optimized:active {
            transform: scale(0.95);
        }
        
        /* Haptic feedback simulation */
        .haptic-light {
            animation: hapticLight 0.1s ease-out;
        }
        
        .haptic-medium {
            animation: hapticMedium 0.15s ease-out;
        }
        
        .haptic-heavy {
            animation: hapticHeavy 0.2s ease-out;
        }
        
        @keyframes hapticLight {
            0% { transform: scale(1); }
            50% { transform: scale(0.98); }
            100% { transform: scale(1); }
        }
        
        @keyframes hapticMedium {
            0% { transform: scale(1); }
            50% { transform: scale(0.95); }
            100% { transform: scale(1); }
        }
        
        @keyframes hapticHeavy {
            0% { transform: scale(1); }
            25% { transform: scale(0.92); }
            50% { transform: scale(0.95); }
            75% { transform: scale(0.98); }
            100% { transform: scale(1); }
        }
        
        /* Material Design ripple effect */
        .ripple {
            position: relative;
            overflow: hidden;
        }
        
        .ripple::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .ripple:active::before {
            width: 300px;
            height: 300px;
        }
        
        /* iOS-style bounce scrolling */
        .ios-scroll {
            -webkit-overflow-scrolling: touch;
            overscroll-behavior: contain;
        }
        
        /* Android Material Design shadows */
        .elevation-1 { box-shadow: 0 2px 4px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24); }
        .elevation-2 { box-shadow: 0 4px 8px rgba(0,0,0,0.12), 0 2px 4px rgba(0,0,0,0.24); }
        .elevation-3 { box-shadow: 0 8px 16px rgba(0,0,0,0.12), 0 4px 8px rgba(0,0,0,0.24); }
        .elevation-4 { box-shadow: 0 16px 32px rgba(0,0,0,0.12), 0 8px 16px rgba(0,0,0,0.24); }
        
        /* Enhanced Sidebar */
        .sidebar { 
            position: fixed; 
            top: 0; 
            left: 0; 
            height: 100vh; 
            width: 260px; 
            background: linear-gradient(180deg, #1a5c38 0%, #2d7a4f 50%, #1a5c38 100%); 
            padding: 0; 
            z-index: 1000; 
            box-shadow: 4px 0 24px rgba(0,0,0,.15);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.3) transparent;
        }
        
        .sidebar .logo { 
            padding: 1.5rem 1rem; 
            text-align: center; 
            border-bottom: 2px solid rgba(255,255,255,.15); 
            background: linear-gradient(135deg, rgba(255,255,255,.98) 0%, rgba(255,255,255,1) 100%);
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
            margin-bottom: 0.5rem;
        }
        
        .sidebar .logo::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, #2d7a4f, transparent);
            border-radius: 2px;
        }
        
        .sidebar .logo img { 
            max-width: 160px; 
            height: auto;
            max-height: 80px;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,.12));
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        
        .sidebar .logo:hover img {
            transform: scale(1.03);
            filter: drop-shadow(0 4px 8px rgba(0,0,0,.15));
        }
        
        .sidebar .logo h6 { 
            color: #2d7a4f; 
            font-size: 0.75rem; 
            font-weight: 600; 
            margin: 0.5rem 0 0 0;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            opacity: 0.8;
        }
        
        .sidebar .logo .logo-container {
            margin-bottom: 0.75rem;
        }
        
        .sidebar .logo .logo-text {
            text-align: center;
        }
        
        .sidebar .logo .brand-name {
            display: block;
            color: #2d7a4f;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }
        
        .sidebar .logo .brand-subtitle {
            display: block;
            color: #5a6c57;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            opacity: 0.8;
        }
        
        .sidebar .nav { 
            list-style: none; 
            padding: 1rem 0.75rem;
            margin: 0;
            display: block;
            width: 100%;
        }
        
        .sidebar .nav-item { 
            margin-bottom: 0.125rem;
            position: relative;
            display: block;
            width: 100%;
        }
        
        .sidebar .nav-link { 
            display: flex; 
            align-items: center; 
            padding: 0.875rem 1rem; 
            color: rgba(255,255,255,.9); 
            text-decoration: none; 
            border-radius: 0.75rem; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-weight: 500;
            margin-bottom: 0.25rem;
            border: 1px solid transparent;
            min-height: 48px;
            width: 100%;
            box-sizing: border-box;
        }
        
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: white;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link:active {
            background: rgba(255,255,255,.2);
            color: white;
            transform: translateX(6px);
            box-shadow: 0 6px 16px rgba(0,0,0,.25);
            border-color: rgba(255,255,255,.3);
        }
        
        .sidebar .nav-link:active {
            transform: translateX(6px) scale(0.98);
        }
        
        .sidebar .nav-link:hover::before {
            transform: scaleY(1);
        }
        
        .sidebar .nav-link.active { 
            background: linear-gradient(135deg, rgba(255,255,255,.3) 0%, rgba(255,255,255,.2) 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(0,0,0,.3);
            font-weight: 600;
            border-color: rgba(255,255,255,.4);
            transform: translateX(4px);
        }
        
        .sidebar .nav-link.active::before {
            transform: scaleY(1);
        }
        
        .sidebar .nav-link i { 
            margin-right: 0.875rem; 
            font-size: 1rem;
            width: 20px;
            text-align: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .sidebar .nav-link:hover i {
            transform: scale(1.2) rotate(5deg);
        }
        

        
        .sidebar .nav-link.active i {
            transform: scale(1.1);
        }
        
        .sidebar .nav-link span { 
            font-size: 0.875rem;
            letter-spacing: 0.3px;
            line-height: 1.4;
            flex: 1;
        }
        
        /* Force proper layout for nav items */
        .sidebar .nav-item,
        .sidebar .nav-item * {
            box-sizing: border-box;
        }
        
        .sidebar .nav-item:after {
            content: "";
            display: table;
            clear: both;
        }
        
        /* Sidebar Section Headers */
        .sidebar .nav-section {
            padding: 1.25rem 1rem 0.5rem 1rem;
            color: rgba(255,255,255,.6);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            position: relative;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            display: block;
            width: 100%;
            clear: both;
        }
        
        .sidebar .nav-section:first-child {
            margin-top: 0;
        }
        
        /* Fix alignment for specific icons */
        .sidebar .nav-link i.fa-users,
        .sidebar .nav-link i.fa-door-open,
        .sidebar .nav-link i.fa-ban,
        .sidebar .nav-link i.fa-file-invoice,
        .sidebar .nav-link i.fa-chart-line,
        .sidebar .nav-link i.fa-heart-pulse,
        .sidebar .nav-link i.fa-history,
        .sidebar .nav-link i.fa-sign-out-alt {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .sidebar .nav-section::after {
            content: '';
            position: absolute;
            bottom: -0.25rem;
            left: 1rem;
            right: 1rem;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.15), transparent);
        }
        

        
        /* Main Content */
        .main-content { 
            margin-left: 260px; 
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        
        /* Navbar */
        .navbar {
            background: #fff;
            padding: 0 2rem;
            height: 68px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            border-bottom: 1px solid #f0f2f5;
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 1rem;
        }
        .navbar-left {
            display: flex;
            align-items: center;
            gap: .875rem;
            min-width: 0;
        }
        .navbar-page-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, #2d7a4f, #1a5c38);
            border-radius: .75rem;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .95rem;
            flex-shrink: 0;
        }
        .navbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: #344767;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .navbar-date {
            font-size: .72rem;
            color: #8392ab;
            margin-top: .1rem;
            font-weight: 500;
        }
        .navbar-right {
            display: flex;
            align-items: center;
            gap: .75rem;
            flex-shrink: 0;
        }
        .navbar-user {
            display: flex;
            align-items: center;
            gap: .625rem;
            background: #f8f9fa;
            border: 1.5px solid #f0f2f5;
            border-radius: 2rem;
            padding: .375rem .875rem .375rem .375rem;
            transition: background .2s;
        }
        .navbar-user:hover { background: #f0f2f5; }
        .navbar-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2d7a4f, #1a5c38);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: .8rem; font-weight: 700;
            flex-shrink: 0;
        }
        .navbar-user-text { line-height: 1.2; }
        .navbar-user-name {
            font-size: .8rem;
            font-weight: 700;
            color: #344767;
            display: block;
        }
        .navbar-user-role {
            font-size: .68rem;
            color: #8392ab;
            display: block;
        }
        @media(max-width: 640px) {
            .navbar { padding: 0 1rem; }
            .navbar-date { display: none; }
            .navbar-user-role { display: none; }
        }
        
        /* Container */
        .container-fluid { padding: 0 2rem 2rem 2rem; }
        
        /* Cards */
        .card { background: white; border-radius: 1rem; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 20px 27px 0 rgba(0,0,0,.05); border: 0; }
        .card-header { background: transparent; border: 0; padding: 0 0 1rem 0; margin-bottom: 1rem; border-bottom: 1px solid #f0f2f5; }
        .card-header h6 { color: #344767; font-size: 1rem; font-weight: 700; margin: 0; }
        .card-body { padding: 0; }
        
        /* Stats Cards */
        .stats-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: #fff; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 2px 12px rgba(0,0,0,.07); border: 1px solid #f0f2f5; }
        .stat-card.gradient-success { background: linear-gradient(195deg, #66BB6A 0%, #43A047 100%); }
        .stat-card.gradient-danger { background: linear-gradient(195deg, #EF5350 0%, #E53935 100%); }
        .stat-card.gradient-warning { background: linear-gradient(195deg, #FFA726 0%, #FB8C00 100%); }
        .stat-card.gradient-info { background: linear-gradient(195deg, #26C6DA 0%, #00ACC1 100%); }
        .stat-card.gradient-primary { background: linear-gradient(195deg, #EC407A 0%, #D81B60 100%); }
        .stat-card h3 { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; }
        .stat-card p { font-size: 0.875rem; opacity: 0.8; margin: 0; }
        
        /* Enhanced Mobile-Friendly Buttons */
        .btn { 
            padding: 0.75rem 1.5rem;
            border: none; 
            border-radius: 0.75rem;
            cursor: pointer; 
            text-decoration: none; 
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.875rem; 
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            min-height: 44px;
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
            white-space: nowrap;
        }
        
        /* iOS-style button press effect */
        .btn:active {
            transform: scale(0.96);
            transition: transform 0.1s;
        }
        
        /* Primary Button - Casa Rafael Green */
        .btn-primary { 
            background: linear-gradient(180deg, #2d7a4f 0%, #1a5c38 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(45,122,79,.3), 0 1px 3px rgba(0,0,0,.1);
            border: 1px solid rgba(255,255,255,.1);
        }
        .btn-primary:hover { 
            background: linear-gradient(180deg, #35905d 0%, #1f6b42 100%);
            box-shadow: 0 4px 12px rgba(45,122,79,.4), 0 2px 6px rgba(0,0,0,.15);
            transform: translateY(-1px);
        }
        .btn-primary:active {
            box-shadow: 0 1px 4px rgba(45,122,79,.3);
        }
        
        /* Success Button */
        .btn-success { 
            background: linear-gradient(180deg, #66BB6A 0%, #43A047 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(102,187,106,.3), 0 1px 3px rgba(0,0,0,.1);
            border: 1px solid rgba(255,255,255,.1);
        }
        .btn-success:hover {
            background: linear-gradient(180deg, #75c979 0%, #4caf50 100%);
            box-shadow: 0 4px 12px rgba(102,187,106,.4), 0 2px 6px rgba(0,0,0,.15);
            transform: translateY(-1px);
        }
        
        /* Danger Button */
        .btn-danger { 
            background: linear-gradient(180deg, #EF5350 0%, #E53935 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(239,83,80,.3), 0 1px 3px rgba(0,0,0,.1);
            border: 1px solid rgba(255,255,255,.1);
        }
        .btn-danger:hover {
            background: linear-gradient(180deg, #f44336 0%, #d32f2f 100%);
            box-shadow: 0 4px 12px rgba(239,83,80,.4), 0 2px 6px rgba(0,0,0,.15);
            transform: translateY(-1px);
        }
        
        /* Info Button */
        .btn-info { 
            background: linear-gradient(180deg, #49a3f1 0%, #1A73E8 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(73,163,241,.3), 0 1px 3px rgba(0,0,0,.1);
            border: 1px solid rgba(255,255,255,.1);
        }
        .btn-info:hover {
            background: linear-gradient(180deg, #5aaefc 0%, #2979ff 100%);
            box-shadow: 0 4px 12px rgba(73,163,241,.4), 0 2px 6px rgba(0,0,0,.15);
            transform: translateY(-1px);
        }
        
        /* Warning Button */
        .btn-warning {
            background: linear-gradient(180deg, #FFA726 0%, #FB8C00 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(255,167,38,.3), 0 1px 3px rgba(0,0,0,.1);
            border: 1px solid rgba(255,255,255,.1);
        }
        .btn-warning:hover {
            background: linear-gradient(180deg, #ffb74d 0%, #ff9800 100%);
            box-shadow: 0 4px 12px rgba(255,167,38,.4), 0 2px 6px rgba(0,0,0,.15);
            transform: translateY(-1px);
        }
        
        /* Secondary Button */
        .btn-secondary {
            background: linear-gradient(180deg, #8392ab 0%, #67748e 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(131,146,171,.3), 0 1px 3px rgba(0,0,0,.1);
            border: 1px solid rgba(255,255,255,.1);
        }
        .btn-secondary:hover {
            background: linear-gradient(180deg, #92a1b8 0%, #74819b 100%);
            box-shadow: 0 4px 12px rgba(131,146,171,.4), 0 2px 6px rgba(0,0,0,.15);
            transform: translateY(-1px);
        }
        
        /* Outline Buttons (iOS-style) */
        .btn-outline-primary {
            background: white;
            color: #2d7a4f;
            border: 2px solid #2d7a4f;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }
        .btn-outline-primary:hover {
            background: #2d7a4f;
            color: white;
            box-shadow: 0 2px 8px rgba(45,122,79,.3);
        }
        
        /* Small Button */
        .btn-sm { 
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
            min-height: 36px;
            border-radius: 0.625rem;
        }
        
        /* Large Button */
        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1rem;
            min-height: 52px;
            border-radius: 0.875rem;
        }
        
        /* Block Button (Full Width) */
        .btn-block {
            display: flex;
            width: 100%;
        }
        
        /* Icon-only Button */
        .btn-icon {
            width: 44px;
            height: 44px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        .btn-icon.btn-sm {
            width: 36px;
            height: 36px;
            min-height: 36px;
        }
        
        /* Button Group */
        .btn-group {
            display: inline-flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        /* Disabled Button */
        .btn:disabled,
        .btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
        
        /* Loading Button */
        .btn.loading {
            position: relative;
            color: transparent;
            pointer-events: none;
        }
        .btn.loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }
        
        /* Table */
        .table { width: 100%; border-collapse: collapse; }
        .table thead th { padding: 0.75rem; text-align: left; border-bottom: 1px solid #f0f2f5; color: #67748e; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; }
        .table tbody td { padding: 0.75rem; border-bottom: 1px solid #f0f2f5; color: #67748e; font-size: 0.875rem; }
        .table tbody tr:hover { background: #f8f9fa; }
        
        /* Enhanced Mobile-Friendly Forms */
        .form-group { 
            margin-bottom: 1.5rem;
        }
        
        .form-group label { 
            display: block;
            margin-bottom: 0.625rem;
            color: #344767;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 0.2px;
        }
        
        .form-control { 
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 0.75rem;
            font-size: 16px; /* Prevents iOS zoom */
            line-height: 1.5;
            color: #344767;
            background: #f8f9fa;
            transition: all 0.2s ease;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            min-height: 44px;
        }
        
        .form-control:focus { 
            outline: none;
            border-color: #2d7a4f;
            background: white;
            box-shadow: 0 0 0 4px rgba(45,122,79,.1), 0 2px 8px rgba(0,0,0,.08);
            transform: translateY(-1px);
        }
        
        .form-control::placeholder {
            color: #adb5bd;
            opacity: 1;
        }
        
        /* iOS-style Select */
        select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23344767' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 12px;
            padding-right: 3rem;
        }
        
        /* iOS-style Checkbox */
        .form-check {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0;
            min-height: 44px;
        }
        
        .form-check-input {
            width: 24px;
            height: 24px;
            border: 2px solid #d2d6da;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s ease;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background: white;
            position: relative;
        }
        
        .form-check-input:checked {
            background: #2d7a4f;
            border-color: #2d7a4f;
        }
        
        .form-check-input:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 14px;
            font-weight: bold;
        }
        
        .form-check-label {
            font-size: 0.9375rem;
            color: #344767;
            cursor: pointer;
            user-select: none;
        }
        
        /* iOS-style Switch */
        .form-switch {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-height: 44px;
        }
        
        .form-switch-input {
            width: 52px;
            height: 32px;
            border-radius: 16px;
            background: #e9ecef;
            border: none;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        
        .form-switch-input::after {
            content: '';
            position: absolute;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: white;
            top: 2px;
            left: 2px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 4px rgba(0,0,0,.2);
        }
        
        .form-switch-input:checked {
            background: #2d7a4f;
        }
        
        .form-switch-input:checked::after {
            left: 22px;
        }
        
        /* Textarea */
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        /* Input with Icon */
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-group-icon {
            position: absolute;
            left: 1rem;
            color: #67748e;
            pointer-events: none;
            z-index: 1;
        }
        
        .input-group .form-control {
            padding-left: 3rem;
        }
        
        /* Form Validation */
        .form-control.is-valid {
            border-color: #66BB6A;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2366BB6A' viewBox='0 0 16 16'%3E%3Cpath d='M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px;
            padding-right: 3rem;
        }
        
        .form-control.is-invalid {
            border-color: #EF5350;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23EF5350' viewBox='0 0 16 16'%3E%3Cpath d='M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z'/%3E%3Cpath d='M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px;
            padding-right: 3rem;
        }
        
        .valid-feedback {
            display: block;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #66BB6A;
        }
        
        .invalid-feedback {
            display: block;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #EF5350;
        }
        
        /* Alerts */
        .alert { padding: 1rem 1.5rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-size: 0.875rem; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-danger { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        
        /* Badges */
        .badge { padding: 0.35rem 0.65rem; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .badge-pending { background: #FFF3CD; color: #856404; }
        .badge-confirmed { background: #D1ECF1; color: #0C5460; }
        .badge-checked_in { background: #D4EDDA; color: #155724; }
        .badge-checked_out { background: #E2E3E5; color: #383D41; }
        .badge-cancelled { background: #F8D7DA; color: #721C24; }
        .badge-paid { background: #D4EDDA; color: #155724; }
        .badge-unpaid { background: #F8D7DA; color: #721C24; }
        .badge-partial { background: #FFF3CD; color: #856404; }
        
        /* Page Header */
        .page-header { margin-bottom: 2rem; }
        .page-header h4 { color: #344767; font-size: 1.5rem; font-weight: 700; margin: 0; }
        .page-header p { color: #67748e; font-size: 0.875rem; margin: 0.5rem 0 0 0; }
        
        /* Avatar */
        .avatar { display: inline-flex; align-items: center; justify-content: center; }
        .avatar-xxl { width: 120px; height: 120px; }
        
        /* Profile Styles */
        .d-flex { display: flex; }
        .gap-2 { gap: 0.5rem; }
        .justify-content-between { justify-content: space-between; }
        .align-items-center { align-items: center; }
        .text-center { text-align: center; }
        .text-muted { color: #67748e !important; }
        .mb-0 { margin-bottom: 0 !important; }
        .mb-1 { margin-bottom: 0.25rem !important; }
        .mb-2 { margin-bottom: 0.5rem !important; }
        .mb-3 { margin-bottom: 1rem !important; }
        .mt-3 { margin-top: 1rem !important; }
        .small { font-size: 0.875rem; }
        .row { display: flex; flex-wrap: wrap; margin: 0 -0.75rem; }
        .col-md-4 { flex: 0 0 33.333333%; max-width: 33.333333%; padding: 0 0.75rem; }
        .col-md-6 { flex: 0 0 50%; max-width: 50%; padding: 0 0.75rem; }
        .col-md-8 { flex: 0 0 66.666667%; max-width: 66.666667%; padding: 0 0.75rem; }
        .col-md-12 { flex: 0 0 100%; max-width: 100%; padding: 0 0.75rem; }
        .form-label { display: block; margin-bottom: 0.5rem; color: #344767; font-size: 0.875rem; font-weight: 600; }
        .text-danger { color: #dc3545 !important; }
        .is-invalid { border-color: #dc3545; }
        .invalid-feedback { color: #dc3545; font-size: 0.875rem; margin-top: 0.25rem; display: block; }
        .btn-secondary { background: linear-gradient(195deg, #8392ab 0%, #67748e 100%); color: white; }
        .badge-regular { background: #D1ECF1; color: #0C5460; }
        .badge-vip { background: #FFE5B4; color: #856404; }
        .badge-corporate { background: #E3F2FD; color: #1976D2; }
        .alert-dismissible { position: relative; padding-right: 3rem; }
        .btn-close { position: absolute; top: 0.5rem; right: 0.5rem; background: transparent; border: none; font-size: 1.5rem; cursor: pointer; opacity: 0.5; }
        .btn-close:hover { opacity: 1; }
        .fade.show { opacity: 1; }
        
        /* Enhanced Search Styles */
        .search-container { position: relative; margin-bottom: 1.5rem; }
        .search-wrapper { display: flex; gap: 0.5rem; position: relative; }
        .search-input { 
            flex: 1; 
            padding: 0.75rem 1rem 0.75rem 3rem; 
            border: 2px solid #e9ecef; 
            border-radius: 0.75rem; 
            font-size: 0.875rem; 
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        .search-input:focus { 
            outline: none; 
            border-color: #2d7a4f; 
            box-shadow: 0 0 0 4px rgba(45,122,79,.1);
            background: white;
            transform: translateY(-2px);
        }
        .search-icon { 
            position: absolute; 
            left: 1rem; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #67748e;
            pointer-events: none;
            transition: all 0.3s ease;
        }
        .search-input:focus + .search-icon { color: #2d7a4f; }
        .search-btn { 
            padding: 0.75rem 1.5rem; 
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            transform: translateY(0);
        }
        .search-btn:hover { 
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(45,122,79,.3);
        }
        .clear-btn {
            background: linear-gradient(195deg, #8392ab 0%, #67748e 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        .clear-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(131,146,171,.3);
        }
        
        /* Enhanced Table Styles */
        .table-container { 
            overflow-x: auto; 
            border-radius: 0.75rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }
        .table tbody tr { 
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .table tbody tr:hover { 
            background: linear-gradient(90deg, #f8f9fa 0%, #ffffff 100%);
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
        }
        
        /* Animated Cards */
        .card { 
            transition: all 0.3s ease;
            animation: fadeInUp 0.5s ease;
        }
        .card:hover { 
            transform: translateY(-4px);
            box-shadow: 0 24px 38px 0 rgba(0,0,0,.08);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Enhanced Badges */
        .badge {
            transition: all 0.2s ease;
            cursor: default;
        }
        .badge:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0,0,0,.15);
        }
        
        /* Button Ripple Effect */
        .btn {
            position: relative;
            overflow: hidden;
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .btn:active::before {
            width: 300px;
            height: 300px;
        }
        
        /* Smooth Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #2d7a4f; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #1a5c38; }
        
        /* Tooltip */
        [data-tooltip] {
            position: relative;
            cursor: pointer;
        }
        [data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(-8px);
            padding: 0.5rem 0.75rem;
            background: #344767;
            color: white;
            font-size: 0.75rem;
            border-radius: 0.5rem;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
        }
        [data-tooltip]:hover::after {
            opacity: 1;
            transform: translateX(-50%) translateY(-4px);
        }
        
        /* Stats Card Animation */
        .stat-card {
            animation: slideInRight 0.5s ease;
            transition: all 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,.11);
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Page Header Animation */
        .page-header {
            animation: fadeIn 0.6s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* Form Focus Effects */
        .form-control {
            transition: all 0.3s ease;
        }
        .form-control:focus {
            transform: translateY(-2px);
        }
        
        /* Alert Animation */
        .alert {
            animation: slideDown 0.4s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Skeleton Loading */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Pulse Animation for New Items */
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        /* Floating Action Button */
        .fab {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(180deg, #2d7a4f 0%, #1a5c38 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 16px rgba(45,122,79,.4);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 999;
            border: none;
            -webkit-tap-highlight-color: transparent;
        }
        .fab:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 24px rgba(45,122,79,.6);
        }
        .fab:active {
            transform: scale(0.95);
        }
        
        /* iOS-style Action Sheet */
        .action-sheet {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-radius: 1rem 1rem 0 0;
            padding: 1rem;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1050;
            box-shadow: 0 -4px 24px rgba(0,0,0,.15);
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .action-sheet.show {
            transform: translateY(0);
        }
        
        .action-sheet-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0 1rem 0;
            border-bottom: 1px solid #f0f2f5;
            margin-bottom: 1rem;
        }
        
        .action-sheet-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #344767;
        }
        
        .action-sheet-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #67748e;
            cursor: pointer;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.2s;
        }
        
        .action-sheet-close:hover {
            background: #f0f2f5;
        }
        
        .action-sheet-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: background 0.2s;
            min-height: 56px;
            border: none;
            width: 100%;
            text-align: left;
            background: none;
            color: #344767;
            font-size: 1rem;
        }
        
        .action-sheet-item:hover {
            background: #f8f9fa;
        }
        
        .action-sheet-item:active {
            background: #e9ecef;
        }
        
        .action-sheet-item i {
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
        }
        
        .action-sheet-item.danger {
            color: #EF5350;
        }
        
        /* Bottom Navigation (Mobile) */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e9ecef;
            display: none;
            padding: 0.5rem;
            z-index: 1000;
            box-shadow: 0 -2px 8px rgba(0,0,0,.08);
        }
        
        .bottom-nav-items {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }
        
        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            padding: 0.5rem;
            color: #67748e;
            text-decoration: none;
            font-size: 0.75rem;
            min-width: 64px;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        
        .bottom-nav-item i {
            font-size: 1.25rem;
        }
        
        .bottom-nav-item.active {
            color: #2d7a4f;
            background: rgba(45,122,79,.1);
        }
        
        .bottom-nav-item:active {
            transform: scale(0.95);
        }
        
        /* iOS-style Modal */
        .modal-ios {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,.4);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1060;
            padding: 1rem;
        }
        
        .modal-ios.show {
            display: flex;
        }
        
        .modal-ios-content {
            background: white;
            border-radius: 1rem;
            max-width: 400px;
            width: 100%;
            overflow: hidden;
            animation: modalSlideUp 0.3s ease;
        }
        
        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .modal-ios-header {
            padding: 1.5rem;
            border-bottom: 1px solid #f0f2f5;
        }
        
        .modal-ios-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #344767;
            margin: 0;
        }
        
        .modal-ios-body {
            padding: 1.5rem;
            color: #67748e;
            line-height: 1.6;
        }
        
        .modal-ios-footer {
            padding: 1rem 1.5rem;
            display: flex;
            gap: 0.75rem;
            border-top: 1px solid #f0f2f5;
        }
        
        .modal-ios-footer .btn {
            flex: 1;
        }
        
        /* Toast Notification (iOS-style) */
        .toast {
            position: fixed;
            top: 1rem;
            left: 50%;
            transform: translateX(-50%) translateY(-100px);
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 16px rgba(0,0,0,.15);
            z-index: 1070;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 300px;
            max-width: 90vw;
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
        
        .toast-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .toast-success .toast-icon {
            background: #66BB6A;
            color: white;
        }
        
        .toast-error .toast-icon {
            background: #EF5350;
            color: white;
        }
        
        .toast-info .toast-icon {
            background: #49a3f1;
            color: white;
        }
        
        .toast-message {
            flex: 1;
            color: #344767;
            font-size: 0.9375rem;
        }
        
        /* Sidebar Toggle Button (Mobile) */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1002;
            background: linear-gradient(180deg, #2d7a4f 0%, #1a5c38 100%);
            color: white;
            border: none;
            width: 48px;
            height: 48px;
            border-radius: 0.75rem;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(0,0,0,.3);
            transition: all 0.3s ease;
            align-items: center;
            justify-content: center;
            -webkit-tap-highlight-color: transparent;
        }
        
        .sidebar-toggle:active {
            transform: scale(0.95);
        }
        
        .sidebar-toggle i {
            font-size: 1.25rem;
        }
        
        /* Sidebar Overlay (Mobile) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,.6);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        
        .sidebar-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }
        
        /* Mobile Touch Optimizations */
        @supports (-webkit-touch-callout: none) {
            /* iOS specific styles */
            body {
                -webkit-tap-highlight-color: rgba(45, 122, 79, 0.2);
                -webkit-touch-callout: none;
            }
        }
        
        /* Prevent text selection on buttons */
        .btn, .nav-link, .badge {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        /* Smooth scrolling for mobile */
        * {
            -webkit-overflow-scrolling: touch;
        }
        
        /* Safe area for notched devices */
        @supports (padding: max(0px)) {
            body {
                padding-left: max(0px, env(safe-area-inset-left));
                padding-right: max(0px, env(safe-area-inset-right));
            }
            
            .sidebar {
                padding-left: max(0px, env(safe-area-inset-left));
            }
            
            .navbar {
                padding-left: max(2rem, calc(2rem + env(safe-area-inset-left)));
                padding-right: max(2rem, calc(2rem + env(safe-area-inset-right)));
            }
        }
        
        /* Responsive Design */
        /* Enhanced Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar { 
                transform: translateX(-100%);
                transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                width: 85%;
                max-width: 320px;
                z-index: 1001;
                backdrop-filter: blur(10px);
            }
            .sidebar.active {
                transform: translateX(0);
                box-shadow: 8px 0 32px rgba(0,0,0,.4);
            }
            .main-content { 
                margin-left: 0;
                padding: 0;
                padding-top: env(safe-area-inset-top);
                padding-bottom: env(safe-area-inset-bottom);
            }
            .container-fluid {
                padding: 1rem;
                padding-top: calc(5rem + env(safe-area-inset-top));
            }
            .search-wrapper { 
                flex-direction: column;
                gap: 1rem;
            }
            .search-btn, .clear-btn {
                width: 100%;
                padding: 1rem;
                border-radius: 12px;
            }
            .stats-cards { 
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .sidebar-toggle { 
                display: flex;
                top: calc(1rem + env(safe-area-inset-top));
            }
            .sidebar-overlay { 
                display: block;
            }
            
            /* Mobile logo optimizations */
            .sidebar .logo {
                padding: 1rem 0.75rem;
                margin-bottom: 0.25rem;
            }
            
            .sidebar .logo img {
                max-width: 140px;
                max-height: 60px;
            }
            
            .sidebar .logo .brand-name {
                font-size: 0.9rem;
            }
            
            .sidebar .logo .brand-subtitle {
                font-size: 0.65rem;
            }
            
            /* Enhanced touch targets */
            .btn {
                min-height: 48px;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                font-size: 1rem;
            }
            .btn-sm {
                min-height: 40px;
                padding: 0.75rem 1rem;
                border-radius: 10px;
            }
            .btn-lg {
                min-height: 56px;
                padding: 1.25rem 2rem;
                border-radius: 14px;
                font-size: 1.1rem;
            }
            .nav-link {
                min-height: 52px;
                padding: 1rem;
                border-radius: 12px;
            }
            .form-control {
                min-height: 48px;
                font-size: 16px; /* Prevents zoom on iOS */
                border-radius: 12px;
                padding: 1rem;
            }
            
            /* Enhanced table for mobile */
            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            }
            
            /* Card enhancements */
            .card {
                border-radius: 16px;
                box-shadow: 0 8px 24px rgba(0,0,0,0.12);
                margin-bottom: 1.5rem;
            }
            
            /* Alert enhancements */
            .alert {
                border-radius: 12px;
                padding: 1.25rem;
                margin-bottom: 1.5rem;
            }
            
            /* Badge enhancements */
            .badge {
                padding: 0.5rem 0.75rem;
                border-radius: 8px;
                font-size: 0.8rem;
            }
        }
        
        /* Tablet optimizations */
        @media (min-width: 769px) and (max-width: 1024px) {
            .sidebar {
                width: 280px;
            }
            .main-content {
                margin-left: 280px;
            }
            .btn {
                min-height: 44px;
            }
        }
        
        /* Large screen optimizations */
        @media (min-width: 1025px) {
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            }
        }
        
        /* Landscape mobile optimizations */
        @media (max-width: 768px) and (orientation: landscape) {
            .container-fluid {
                padding-top: 4rem;
            }
            .sidebar-toggle {
                top: 0.5rem;
            }
        }
            }
            .table {
                min-width: 600px;
            }
            
            /* Card spacing */
            .card {
                margin-bottom: 1rem;
                border-radius: 0.75rem;
            }
            
            /* Navbar adjustments */
            .navbar {
                padding: 1rem;
                flex-wrap: wrap;
            }
            .navbar h6 {
                font-size: 0.8rem;
            }
            .navbar .user-info {
                font-size: 0.75rem;
            }
            
            /* Page header */
            .page-header h4 {
                font-size: 1.25rem;
            }
            .page-header p {
                font-size: 0.8rem;
            }
        }
        
        /* Small mobile devices */
        @media (max-width: 480px) {
            .sidebar {
                width: 100%;
            }
            .stat-card h3 {
                font-size: 1.5rem;
            }
            .table {
                font-size: 0.8rem;
            }
            .badge {
                font-size: 0.65rem;
                padding: 0.25rem 0.5rem;
            }
        }
        
        /* Landscape mode */
        @media (max-width: 768px) and (orientation: landscape) {
            .sidebar {
                width: 260px;
            }
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        /* Pull to refresh indicator */
        @media (max-width: 768px) {
            body {
                overscroll-behavior-y: contain;
            }
        }
        
        /* Sidebar Animations */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .sidebar .nav-item {
            animation: slideInLeft 0.3s ease forwards;
            opacity: 0;
        }
        
        .sidebar .nav-item:nth-child(1) { animation-delay: 0.05s; }
        .sidebar .nav-item:nth-child(2) { animation-delay: 0.1s; }
        .sidebar .nav-item:nth-child(3) { animation-delay: 0.15s; }
        .sidebar .nav-item:nth-child(4) { animation-delay: 0.2s; }
        .sidebar .nav-item:nth-child(5) { animation-delay: 0.25s; }
        .sidebar .nav-item:nth-child(6) { animation-delay: 0.3s; }
        .sidebar .nav-item:nth-child(7) { animation-delay: 0.35s; }
        .sidebar .nav-item:nth-child(8) { animation-delay: 0.4s; }
        .sidebar .nav-item:nth-child(9) { animation-delay: 0.45s; }
        .sidebar .nav-item:nth-child(10) { animation-delay: 0.5s; }
        
        /* Global Pagination Styles - Fix Large Arrows */
        nav[role="navigation"] .pagination,
        .pagination {
            display: flex !important;
            gap: 0.5rem !important;
            align-items: center !important;
            justify-content: center !important;
            flex-wrap: wrap !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        nav[role="navigation"] .pagination .page-item,
        .pagination .page-item {
            list-style: none !important;
            margin: 0 !important;
        }

        nav[role="navigation"] .pagination .page-link,
        .pagination .page-link {
            padding: 0.5rem 0.75rem !important;
            font-size: 0.875rem !important;
            border: 2px solid #e2e8f0 !important;
            border-radius: 0.5rem !important;
            color: #64748b !important;
            background: white !important;
            text-decoration: none !important;
            transition: all 0.3s !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 2.5rem !important;
            height: 2.5rem !important;
            position: relative !important;
        }

        nav[role="navigation"] .pagination .page-link:hover,
        .pagination .page-link:hover {
            background: #f8fafc !important;
            border-color: #2d7a4f !important;
            color: #2d7a4f !important;
        }

        nav[role="navigation"] .pagination .page-item.active .page-link,
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #2d7a4f 0%, #1e5a37 100%) !important;
            border-color: #2d7a4f !important;
            color: white !important;
            font-weight: 600 !important;
        }

        nav[role="navigation"] .pagination .page-item.disabled .page-link,
        .pagination .page-item.disabled .page-link {
            opacity: 0.5 !important;
            cursor: not-allowed !important;
            pointer-events: none !important;
        }

        /* CRITICAL: Hide all SVG arrows */
        nav[role="navigation"] .pagination svg,
        .pagination svg,
        nav[role="navigation"] .pagination .page-link svg,
        .pagination .page-link svg {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
            opacity: 0 !important;
            visibility: hidden !important;
        }

        /* Replace with text arrows for prev/next */
        nav[role="navigation"] .pagination .page-item:first-child .page-link,
        .pagination .page-item:first-child .page-link,
        nav[role="navigation"] .pagination .page-item:last-child .page-link,
        .pagination .page-item:last-child .page-link {
            font-size: 0 !important;
        }

        nav[role="navigation"] .pagination .page-item:first-child .page-link::after,
        .pagination .page-item:first-child .page-link::after {
            content: "‹" !important;
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            line-height: 1 !important;
        }

        nav[role="navigation"] .pagination .page-item:last-child .page-link::after,
        .pagination .page-item:last-child .page-link::after {
            content: "›" !important;
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            line-height: 1 !important;
        }
    </style>
    @stack('styles')
</head>
<body data-user-role="{{ auth()->user()->role ?? 'guest' }}" class="@stack('body-class')">
    <!-- Sidebar Toggle Button (Mobile) -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <!-- Enhanced Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <div class="logo-container">
                <img src="{{ asset('img/Casa.jpg') }}" alt="Casa Rafael Business Inn" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <h6 style="display: none;">CASA RAFAEL</h6>
            </div>
            <div class="logo-text">
                <span class="brand-name">Casa Rafael</span>
                <span class="brand-subtitle">Business Inn & Events</span>
            </div>
        </div>
        <ul class="nav">
            <!-- Main Navigation -->
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" data-tooltip="View Dashboard">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            @if((auth()->guard('web')->check() && (auth()->guard('web')->user()->isSystemAdmin() || auth()->guard('web')->user()->isAdmin() || auth()->guard('web')->user()->isFrontDesk())))
            <!-- Operations Section -->
            <div class="nav-section">Operations</div>

            {{-- Rooming Chart: all staff roles, view-only for admin --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('rooming-chart.*') ? 'active' : '' }}" href="{{ route('rooming-chart.index') }}" data-tooltip="Rooming Chart">
                    <i class="fas fa-chart-bar"></i>
                    <span>Rooming Chart</span>
                </a>
            </li>
            
            @if(auth()->guard('web')->user()->isFrontDesk() || auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('bookings.*') && !request()->routeIs('guest.bookings.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}" data-tooltip="Manage Bookings">
                    <i class="fas fa-calendar-check"></i>
                    <span>Booking Management</span>
                </a>
            </li>
            @endif
            
            @if(auth()->guard('web')->user()->isFrontDesk() || auth()->guard('web')->user()->isSystemAdmin() || auth()->guard('web')->user()->isAdmin())
            <!-- Management Section -->
            <div class="nav-section">Management</div>

            {{-- Guests: front desk + system admin only --}}
            @if(auth()->guard('web')->user()->isFrontDesk() || auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('guests.*') ? 'active' : '' }}" href="{{ route('guests.index') }}" data-tooltip="Manage Guests">
                    <i class="fas fa-users"></i>
                    <span>Guests</span>
                </a>
            </li>
            @endif

            {{-- Rooms: admin + system admin only --}}
            @if(auth()->guard('web')->user()->isAdmin() || auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('rooms.index') || request()->routeIs('rooms.create') || request()->routeIs('rooms.edit') || request()->routeIs('rooms.show') ? 'active' : '' }}" href="{{ route('rooms.index') }}" data-tooltip="Manage Rooms">
                    <i class="fas fa-door-open"></i>
                    <span>Rooms</span>
                </a>
            </li>
            @endif

            {{-- Room Blocking: system admin only --}}
            @if(auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('rooms.blocking.*') || request()->routeIs('rooms.blocked') ? 'active' : '' }}" href="{{ route('rooms.blocking.index') }}" data-tooltip="Block/Unblock Rooms">
                    <i class="fas fa-ban"></i>
                    <span>Room Blocking</span>
                </a>
            </li>
            @endif

            {{-- Amenities & Services Catalog: admin + system admin only --}}
            @if(auth()->guard('web')->user()->isAdmin() || auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}" data-tooltip="Amenities & Services Catalog">
                    <i class="fas fa-concierge-bell"></i>
                    <span>Amenities &amp; Services</span>
                </a>
            </li>
            @endif

            {{-- Bills + Service Requests: front desk + system admin only --}}
            @if(auth()->guard('web')->user()->isFrontDesk() || auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('bills.*') ? 'active' : '' }}" href="{{ route('bills.index') }}" data-tooltip="Manage Bills">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Bills</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('service-requests.index') ? 'active' : '' }}" href="{{ route('service-requests.index') }}" data-tooltip="Amenities & Service Requests">
                    <i class="fas fa-concierge-bell"></i>
                    <span>Amenities &amp; Service Requests</span>
                </a>
            </li>
            @endif

            {{-- Reports: admin + system admin only --}}
            @if(auth()->guard('web')->user()->isAdmin() || auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}" data-tooltip="View Reports">
                    <i class="fas fa-chart-line"></i>
                    <span>Reports</span>
                </a>
            </li>
            @endif
            @endif
            {{-- /Operations+Management block --}}
            @endif
            
            @if(auth()->guard('guest')->check() && !auth()->guard('web')->check())
            <!-- Guest Section -->
            <div class="nav-section">My Account</div>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('guest.bills.*') ? 'active' : '' }}" href="{{ route('guest.bills.index') }}" data-tooltip="My Bills">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>My Billings</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('guest.service-requests.*') ? 'active' : '' }}" href="{{ route('guest.service-requests.index') }}" data-tooltip="Amenities & Service Requests">
                    <i class="fas fa-concierge-bell"></i>
                    <span>Amenities &amp; Service Requests</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('guest.profile.*') ? 'active' : '' }}" href="{{ route('guest.profile.index') }}" data-tooltip="My Profile">
                    <i class="fas fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('checkout.*') ? 'active' : '' }}" href="{{ route('checkout.index') }}" data-tooltip="Checkout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Checkout</span>
                </a>
            </li>
            @endif
            
            @if(auth()->guard('web')->check() && auth()->guard('web')->user()->canAccessAdminFeatures())
            <!-- System Section -->
            <div class="nav-section">System</div>
            
            @if(auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}" data-tooltip="User Management">
                    <i class="fas fa-users-cog"></i>
                    <span>User Management</span>
                </a>
            </li>
            @endif
            
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.payment-settings.*') ? 'active' : '' }}" href="{{ route('admin.payment-settings.index') }}" data-tooltip="Payment Settings">
                    <i class="fas fa-credit-card"></i>
                    <span>Payment Settings</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" href="{{ route('activity-logs.index') }}" data-tooltip="Activity Logs">
                    <i class="fas fa-history"></i>
                    <span>Activity Logs</span>
                </a>
            </li>
            
            @if(auth()->guard('web')->user()->isSystemAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('monitoring.*') ? 'active' : '' }}" href="{{ route('monitoring.index') }}" data-tooltip="System Monitoring">
                    <i class="fas fa-server"></i>
                    <span>System Monitoring</span>
                </a>
            </li>
            @endif
            @endif
            
            <!-- Logout Section for All Users -->
            <div class="nav-section">Account</div>
            
            <li class="nav-item">
                <a href="#" class="nav-link" data-tooltip="Logout" onclick="handleLogout(event);">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbar-left">
                <div class="navbar-page-icon">
                    <i class="fas fa-home"></i>
                </div>
                <div>
                    <div class="navbar-title">@yield('page-title', 'Dashboard')</div>
                    <div class="navbar-date">{{ now()->format('l, F d Y') }}</div>
                </div>
            </div>

            <div class="navbar-right">
                {{-- Notification Bell --}}
                <div class="notif-wrap" id="notifWrap">
                    <button class="notif-bell" id="notifBell" onclick="toggleNotifPanel()" aria-label="Notifications">
                        <i class="fas fa-bell"></i>
                        <span class="notif-badge" id="notifBadge" style="display:none;">0</span>
                    </button>
                    <div class="notif-backdrop" id="notifBackdrop" onclick="closeNotifPanel()"></div>
                    <div class="notif-panel" id="notifPanel">
                        <div class="notif-drag-handle" id="notifDragHandle"><div class="notif-drag-pill"></div></div>
                        <div class="notif-header">
                            <div style="display:flex;align-items:center;gap:.75rem;">
                                <div class="notif-header-icon"><i class="fas fa-bell"></i></div>
                                <div>
                                    <div class="notif-header-title">Notifications</div>
                                    <div class="notif-header-sub" id="notifCount">Loading...</div>
                                </div>
                            </div>
                            <div style="display:flex;align-items:center;gap:.5rem;">
                                <button onclick="markAllRead()" id="markReadBtn"
                                        style="display:none;font-size:.72rem;font-weight:600;color:#2d7a4f;background:none;border:1px solid #c8e6d4;border-radius:.4rem;padding:.25rem .6rem;cursor:pointer;">
                                    Mark all read
                                </button>
                                <button class="notif-close" onclick="closeNotifPanel()" aria-label="Close"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                        <div class="notif-list" id="notifList">
                            <div class="notif-loading">
                                <div class="notif-spinner"></div>
                                <span>Loading notifications...</span>
                            </div>
                        </div>
                        <div class="notif-footer">
                            <button onclick="loadNotifications()" class="notif-refresh-btn">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>

                {{-- User pill --}}
                @if(auth()->guard('web')->check())
                @php $u = auth()->guard('web')->user(); @endphp
                <div class="navbar-user">
                    <div class="navbar-avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                    <div class="navbar-user-text">
                        <span class="navbar-user-name">{{ $u->name }}</span>
                        <span class="navbar-user-role">{{ ucfirst(str_replace('_', ' ', $u->role)) }}</span>
                    </div>
                </div>
                @elseif(auth()->guard('guest')->check())
                @php $g = auth()->guard('guest')->user(); @endphp
                <div class="navbar-user">
                    <div class="navbar-avatar">{{ strtoupper(substr($g->first_name, 0, 1)) }}</div>
                    <div class="navbar-user-text">
                        <span class="navbar-user-name">{{ $g->first_name }} {{ $g->last_name }}</span>
                        <span class="navbar-user-role">Guest</span>
                    </div>
                </div>
                @endif
            </div>
        </nav>

        <!-- Content -->
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </div>
    </main>
    
    <!-- Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            const toggleBtn = document.querySelector('.sidebar-toggle');
            
            const isActive = sidebar.classList.contains('active');
            
            if (isActive) {
                // Close sidebar
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                if (toggleBtn) {
                    toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                }
                // Re-enable body scroll
                document.body.style.overflow = '';
            } else {
                // Open sidebar
                sidebar.classList.add('active');
                overlay.classList.add('active');
                if (toggleBtn) {
                    toggleBtn.innerHTML = '<i class="fas fa-times"></i>';
                }
                // Disable body scroll when sidebar is open
                document.body.style.overflow = 'hidden';
            }
            
            // Haptic feedback
            if ('vibrate' in navigator) {
                navigator.vibrate(10);
            }
        }
        
        // Close sidebar when clicking on a link (mobile)
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            // Check if mobile
            function isMobile() {
                return window.innerWidth <= 768;
            }
            
            // Close sidebar on link click (mobile only)
            if (isMobile()) {
                sidebarLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        // Small delay for visual feedback
                        setTimeout(() => {
                            if (sidebar.classList.contains('active')) {
                                toggleSidebar();
                            }
                        }, 150);
                    });
                });
            }
            
            // Add smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';
            
            // Highlight current page in sidebar
            const currentPath = window.location.pathname;
            sidebarLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
            
            // PWA features removed to prevent icon loading errors
            
            // Prevent pull-to-refresh on mobile
            let touchStartY = 0;
            document.addEventListener('touchstart', (e) => {
                touchStartY = e.touches[0].clientY;
            }, { passive: true });
            
            document.addEventListener('touchmove', (e) => {
                const touchY = e.touches[0].clientY;
                const touchDiff = touchY - touchStartY;
                
                if (touchDiff > 0 && window.scrollY === 0) {
                    e.preventDefault();
                }
            }, { passive: false });
        });
        
        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.querySelector('.sidebar-overlay');
                const toggleBtn = document.querySelector('.sidebar-toggle');
                
                if (window.innerWidth > 768) {
                    // Desktop mode
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                    if (toggleBtn) {
                        toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
                    }
                } else {
                    // Mobile mode - ensure sidebar is closed by default
                    if (!sidebar.classList.contains('active')) {
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                    }
                }
            }, 250);
        });
        
        // Prevent body scroll when sidebar is open on mobile
        document.addEventListener('touchmove', function(e) {
            const sidebar = document.getElementById('sidebar');
            if (sidebar && sidebar.classList.contains('active') && !sidebar.contains(e.target)) {
                e.preventDefault();
            }
        }, { passive: false });
        
        // Swipe gesture support for sidebar
        let touchStartX = 0;
        let touchEndX = 0;
        let touchStartY = 0;
        let touchEndY = 0;
        
        document.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });
        
        document.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            touchEndY = e.changedTouches[0].screenY;
            handleSwipe();
        }, { passive: true });
        
        function handleSwipe() {
            const sidebar = document.getElementById('sidebar');
            const swipeThreshold = 50;
            const horizontalSwipe = Math.abs(touchEndX - touchStartX);
            const verticalSwipe = Math.abs(touchEndY - touchStartY);
            
            // Only handle horizontal swipes (not vertical scrolling)
            if (horizontalSwipe > verticalSwipe && horizontalSwipe > swipeThreshold) {
                if (window.innerWidth <= 768) {
                    // Swipe right from left edge - open sidebar
                    if (touchStartX < 50 && touchEndX > touchStartX) {
                        if (!sidebar.classList.contains('active')) {
                            toggleSidebar();
                        }
                    }
                    // Swipe left - close sidebar
                    else if (touchEndX < touchStartX && sidebar.classList.contains('active')) {
                        toggleSidebar();
                    }
                }
            }
        }
        
        // Haptic feedback for mobile (if supported)
        function vibrate(pattern = [10]) {
            if ('vibrate' in navigator) {
                navigator.vibrate(pattern);
            }
        }
        
        // Enhanced Mobile Interactions
        
        // Haptic feedback system
        function triggerHaptic(type = 'light', element = null) {
            // Visual feedback
            if (element) {
                element.classList.add(`haptic-${type}`);
                setTimeout(() => element.classList.remove(`haptic-${type}`), type === 'heavy' ? 200 : type === 'medium' ? 150 : 100);
            }
            
            // Actual haptic feedback
            if (navigator.vibrate) {
                const patterns = {
                    light: [10],
                    medium: [20],
                    heavy: [30, 10, 20]
                };
                navigator.vibrate(patterns[type] || patterns.light);
            }
        }
        
        // Enhanced touch interactions
        document.addEventListener('touchstart', function(e) {
            const target = e.target.closest('.btn, .nav-link, .card, .touch-optimized');
            if (target) {
                target.style.transform = 'scale(0.95)';
                triggerHaptic('light', target);
            }
        }, { passive: true });
        
        document.addEventListener('touchend', function(e) {
            const target = e.target.closest('.btn, .nav-link, .card, .touch-optimized');
            if (target) {
                setTimeout(() => {
                    target.style.transform = '';
                }, 100);
            }
        }, { passive: true });
        
        // Click/tap feedback
        document.addEventListener('click', function(e) {
            const target = e.target.closest('.btn, .nav-link');
            if (target) {
                triggerHaptic('medium', target);
                
                // Add ripple effect
                if (!target.querySelector('.ripple-effect')) {
                    const ripple = document.createElement('span');
                    ripple.className = 'ripple-effect';
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255,255,255,0.6);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        pointer-events: none;
                    `;
                    
                    const rect = target.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    
                    target.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                }
            }
        });
        
        // Swipe gestures for sidebar
        let startX = 0;
        let startY = 0;
        let isSwipeGesture = false;
        
        document.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            isSwipeGesture = false;
        }, { passive: true });
        
        document.addEventListener('touchmove', function(e) {
            if (!startX || !startY) return;
            
            const currentX = e.touches[0].clientX;
            const currentY = e.touches[0].clientY;
            const diffX = startX - currentX;
            const diffY = startY - currentY;
            
            if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                isSwipeGesture = true;
                
                if (diffX > 0 && startX < 50) {
                    // Swipe right from left edge - close sidebar
                    closeSidebar();
                } else if (diffX < 0 && startX < 100) {
                    // Swipe left from left area - open sidebar
                    openSidebar();
                }
            }
        }, { passive: true });
        
        // Enhanced sidebar functions
        function openSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            if (sidebar && overlay) {
                sidebar.classList.add('active');
                overlay.classList.add('active');
                triggerHaptic('medium');
            }
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            if (sidebar && overlay) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                triggerHaptic('light');
            }
        }
        
        // Double tap to refresh (like mobile apps)
        let lastTap = 0;
        document.addEventListener('touchend', function(e) {
            const currentTime = new Date().getTime();
            const tapLength = currentTime - lastTap;
            if (tapLength < 500 && tapLength > 0) {
                // Double tap detected
                if (e.target.closest('.refresh-zone, .page-header')) {
                    triggerHaptic('heavy');
                    location.reload();
                }
            }
            lastTap = currentTime;
        });
        
        // Pull to refresh simulation
        let startY_refresh = 0;
        let isPulling = false;
        
        document.addEventListener('touchstart', function(e) {
            if (window.scrollY === 0) {
                startY_refresh = e.touches[0].clientY;
            }
        }, { passive: true });
        
        document.addEventListener('touchmove', function(e) {
            if (window.scrollY === 0 && startY_refresh) {
                const currentY = e.touches[0].clientY;
                const pullDistance = currentY - startY_refresh;
                
                if (pullDistance > 100 && !isPulling) {
                    isPulling = true;
                    triggerHaptic('medium');
                    
                    // Show pull to refresh indicator
                    const indicator = document.createElement('div');
                    indicator.className = 'pull-refresh-indicator';
                    indicator.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Release to refresh';
                    indicator.style.cssText = `
                        position: fixed;
                        top: 20px;
                        left: 50%;
                        transform: translateX(-50%);
                        background: var(--casa-green);
                        color: white;
                        padding: 0.5rem 1rem;
                        border-radius: 20px;
                        z-index: 9999;
                        font-size: 0.8rem;
                        animation: slideDown 0.3s ease;
                    `;
                    document.body.appendChild(indicator);
                    
                    setTimeout(() => indicator.remove(), 2000);
                }
            }
        }, { passive: true });
        
        document.addEventListener('touchend', function(e) {
            if (isPulling) {
                isPulling = false;
                triggerHaptic('heavy');
                setTimeout(() => location.reload(), 500);
            }
            startY_refresh = 0;
        });
        
        // Add CSS animations for mobile interactions
        const mobileStyles = document.createElement('style');
        mobileStyles.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            @keyframes slideDown {
                from {
                    transform: translateX(-50%) translateY(-100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(-50%) translateY(0);
                    opacity: 1;
                }
            }
            
            .touch-feedback {
                transition: transform 0.1s ease;
            }
            
            .touch-feedback:active {
                transform: scale(0.95);
            }
            
            /* iOS-style momentum scrolling */
            * {
                -webkit-overflow-scrolling: touch;
            }
            
            /* Android-style overscroll */
            body {
                overscroll-behavior: contain;
            }
            
            /* Enhanced focus states for accessibility */
            .btn:focus,
            .nav-link:focus {
                outline: 2px solid var(--casa-green);
                outline-offset: 2px;
            }
        `;
        document.head.appendChild(mobileStyles);
        
        // iOS-style Action Sheet
        function showActionSheet(options) {
            const sheet = document.createElement('div');
            sheet.className = 'action-sheet';
            sheet.innerHTML = `
                <div class="action-sheet-header">
                    <div class="action-sheet-title">${options.title || 'Actions'}</div>
                    <button class="action-sheet-close" onclick="closeActionSheet(this)">×</button>
                </div>
                ${options.items.map(item => `
                    <button class="action-sheet-item ${item.danger ? 'danger' : ''}" onclick="${item.action}; closeActionSheet(this);">
                        ${item.icon ? `<i class="${item.icon}"></i>` : ''}
                        <span>${item.label}</span>
                    </button>
                `).join('')}
            `;
            
            document.body.appendChild(sheet);
            setTimeout(() => sheet.classList.add('show'), 10);
            
            // Close on backdrop click
            const backdrop = document.createElement('div');
            backdrop.className = 'sidebar-overlay active';
            backdrop.onclick = () => closeActionSheet(sheet);
            document.body.appendChild(backdrop);
        }
        
        function closeActionSheet(element) {
            const sheet = element.closest('.action-sheet');
            const backdrop = document.querySelector('.sidebar-overlay.active');
            
            if (sheet) {
                sheet.classList.remove('show');
                setTimeout(() => sheet.remove(), 300);
            }
            if (backdrop) {
                backdrop.classList.remove('active');
                setTimeout(() => backdrop.remove(), 300);
            }
        }
        
        // Handle logout function
        function handleLogout(event) {
            event.preventDefault();
            
            try {
                const form = document.getElementById('logout-form');
                if (form) {
                    // Show loading state
                    const logoutLink = event.target.closest('a');
                    const originalContent = logoutLink.innerHTML;
                    logoutLink.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Logging out...</span>';
                    logoutLink.style.pointerEvents = 'none';
                    
                    // Submit the form
                    form.submit();
                } else {
                    console.error('Logout form not found');
                    alert('Logout form not found. Please refresh the page and try again.');
                }
            } catch (error) {
                console.error('Logout error:', error);
                alert('An error occurred during logout. Please refresh the page and try again.');
            }
        }

        // iOS-style Toast Notification
        function showToast(message, type = 'info', duration = 3000) {
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <div class="toast-icon">
                    <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : 'info-circle'}"></i>
                </div>
                <div class="toast-message">${message}</div>
            `;
            
            document.body.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 10);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }
        
        // iOS-style Modal
        function showModal(options) {
            const modal = document.createElement('div');
            modal.className = 'modal-ios show';
            modal.innerHTML = `
                <div class="modal-ios-content">
                    <div class="modal-ios-header">
                        <h5 class="modal-ios-title">${options.title}</h5>
                    </div>
                    <div class="modal-ios-body">
                        ${options.message}
                    </div>
                    <div class="modal-ios-footer">
                        ${options.cancel ? `<button class="btn btn-secondary" onclick="closeModal(this)">${options.cancel}</button>` : ''}
                        <button class="btn btn-primary" onclick="${options.confirm}; closeModal(this);">${options.confirmText || 'OK'}</button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            modal.onclick = (e) => {
                if (e.target === modal) closeModal(modal);
            };
        }
        
        function closeModal(element) {
            const modal = element.closest('.modal-ios');
            if (modal) {
                modal.classList.remove('show');
                setTimeout(() => modal.remove(), 300);
            }
        }
        
        // Button Loading State
        function setButtonLoading(button, loading = true) {
            if (loading) {
                button.classList.add('loading');
                button.disabled = true;
                button.dataset.originalText = button.innerHTML;
            } else {
                button.classList.remove('loading');
                button.disabled = false;
                if (button.dataset.originalText) {
                    button.innerHTML = button.dataset.originalText;
                }
            }
        }
        
        // Confirm Dialog (iOS-style)
        function confirmAction(message, callback) {
            showModal({
                title: 'Confirm Action',
                message: message,
                cancel: 'Cancel',
                confirmText: 'Confirm',
                confirm: callback
            });
        }
        
        // Show bottom navigation on mobile
        if (window.innerWidth <= 768) {
            const bottomNav = document.querySelector('.bottom-nav');
            if (bottomNav) {
                bottomNav.style.display = 'block';
            }
        }
        
        // Handle form submission with loading state
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            
            if (submitBtn && !submitBtn.classList.contains('no-loading')) {
                setButtonLoading(submitBtn, true);
                
                // Reset after 5 seconds as fallback
                setTimeout(() => {
                    setButtonLoading(submitBtn, false);
                }, 5000);
            }
        });
        
        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });
        
        // Smooth scroll to top button
        const scrollTopBtn = document.createElement('button');
        scrollTopBtn.className = 'fab';
        scrollTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
        scrollTopBtn.style.display = 'none';
        scrollTopBtn.onclick = () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            vibrate([10]);
        };
        
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollTopBtn.style.display = 'flex';
            } else {
                scrollTopBtn.style.display = 'none';
            }
        });
        
        if (window.innerWidth <= 768) {
            document.body.appendChild(scrollTopBtn);
        }

        // ── Notification Panel ──────────────────────────────────────
        function openNotifPanel() {
            const panel    = document.getElementById('notifPanel');
            const backdrop = document.getElementById('notifBackdrop');
            if (!panel) return;
            panel.classList.add('open');
            if (backdrop) backdrop.classList.add('open');
            loadNotifications();
        }

        function closeNotifPanel() {
            const panel    = document.getElementById('notifPanel');
            const backdrop = document.getElementById('notifBackdrop');
            if (!panel) return;
            panel.classList.remove('open');
            if (backdrop) backdrop.classList.remove('open');
        }

        function toggleNotifPanel() {
            const panel = document.getElementById('notifPanel');
            if (!panel) return;
            panel.classList.contains('open') ? closeNotifPanel() : openNotifPanel();
        }

        let _notifReadIds = JSON.parse(sessionStorage.getItem('notif_read') || '[]');
        let _allNotifIds  = [];

        function markAllRead() {
            _notifReadIds = [..._allNotifIds];
            sessionStorage.setItem('notif_read', JSON.stringify(_notifReadIds));
            fetch('{{ route("notifications.mark-read") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '', 'Content-Type': 'application/json' },
                body: JSON.stringify({ ids: _notifReadIds })
            });
            // Re-render with all read
            const badge = document.getElementById('notifBadge');
            const count = document.getElementById('notifCount');
            if (badge) { badge.textContent = '0'; badge.style.display = 'none'; }
            if (count) count.textContent = 'All caught up';
            document.getElementById('markReadBtn').style.display = 'none';
            // Dim unread items
            document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
        }

        function loadNotifications() {
            const list  = document.getElementById('notifList');
            const count = document.getElementById('notifCount');
            const badge = document.getElementById('notifBadge');
            if (!list) return;

            list.innerHTML = '<div class="notif-loading"><div class="notif-spinner"></div><span>Loading...</span></div>';

            fetch('{{ route("notifications.feed") }}', {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
            .then(r => r.json())
            .then(data => {
                const items  = data.notifications ?? [];
                _allNotifIds = data.all_ids ?? items.map(n => n.id);
                const unread = items.filter(n => !_notifReadIds.includes(n.id)).length;

                if (badge) {
                    badge.textContent = unread;
                    badge.style.display = unread > 0 ? 'flex' : 'none';
                }
                if (count) count.textContent = unread > 0 ? `${unread} new` : 'All caught up';

                const markBtn = document.getElementById('markReadBtn');
                if (markBtn) markBtn.style.display = unread > 0 ? 'inline-block' : 'none';

                if (!items.length) {
                    list.innerHTML = '<div class="notif-empty"><i class="fas fa-bell-slash"></i><span>No notifications</span></div>';
                    return;
                }

                // Split into Latest (unread) and History (read)
                const latest  = items.filter(n => !_notifReadIds.includes(n.id));
                const history = items.filter(n =>  _notifReadIds.includes(n.id));

                const renderItem = (n) => `
                    <a href="${n.link ?? '#'}" class="notif-item ${!_notifReadIds.includes(n.id) ? 'unread' : ''}"
                       data-id="${n.id}" style="text-decoration:none;color:inherit;"
                       onclick="markOneRead('${n.id}')">
                        <div class="notif-item-icon" style="background:${n.bg ?? '#f3f4f6'};color:${n.color ?? '#374151'};">
                            <i class="fas fa-${n.icon ?? 'bell'}"></i>
                        </div>
                        <div class="notif-item-body">
                            <div class="notif-item-title">${n.title ?? 'Notification'}</div>
                            <div class="notif-item-msg">${n.message ?? ''}</div>
                            <div class="notif-item-time"><i class="fas fa-clock" style="font-size:.65rem;opacity:.6;margin-right:3px;"></i>${n.time ?? ''}</div>
                        </div>
                        ${n.badge ? `<span class="notif-item-badge" style="background:${n.badge_color ?? '#6b7280'}20;color:${n.badge_color ?? '#6b7280'}">${n.badge}</span>` : ''}
                    </a>`;

                let html = '';

                if (latest.length) {
                    html += `<div style="padding:.5rem 1rem .25rem;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#2d7a4f;background:#f0fdf4;border-bottom:1px solid #c8e6d4;">
                        <i class="fas fa-circle" style="font-size:.45rem;vertical-align:middle;margin-right:4px;"></i> Latest
                    </div>`;
                    html += latest.map(renderItem).join('');
                }

                if (history.length) {
                    html += `<div style="padding:.5rem 1rem .25rem;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;background:#f8fafc;border-bottom:1px solid #e2e8f0;${latest.length ? 'border-top:2px solid #e2e8f0;' : ''}">
                        <i class="fas fa-history" style="font-size:.7rem;margin-right:4px;"></i> History
                    </div>`;
                    html += history.map(renderItem).join('');
                }

                list.innerHTML = html;
            })
            .catch(() => {
                list.innerHTML = '<div class="notif-empty"><i class="fas fa-exclamation-circle"></i><span>Could not load notifications</span></div>';
            });
        }

        function markOneRead(id) {
            if (!_notifReadIds.includes(id)) {
                _notifReadIds.push(id);
                sessionStorage.setItem('notif_read', JSON.stringify(_notifReadIds));
            }
        }

        // Close panel when clicking outside
        document.addEventListener('click', function(e) {
            const wrap = document.getElementById('notifWrap');
            if (wrap && !wrap.contains(e.target)) closeNotifPanel();
        });
    </script>
    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Mobile Enhancements Script -->
    <script src="{{ asset('js/mobile-enhancements.js') }}"></script>
    
    <!-- Analog Clock Script -->
    <script src="{{ asset('js/analog-clock.js') }}"></script>
    
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <!-- Custom Calendar Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Flatpickr on all date inputs
            const dateInputs = document.querySelectorAll('input[type="date"]');
            
            dateInputs.forEach(function(input) {
                flatpickr(input, {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "F j, Y",
                    theme: "material_green",
                    disableMobile: false,
                    allowInput: true,
                    clickOpens: true,
                    // Custom styling
                    onReady: function(selectedDates, dateStr, instance) {
                        // Add custom class to calendar
                        if (instance && instance.calendarContainer) {
                            instance.calendarContainer.classList.add('casa-rafael-calendar');
                        }
                    }
                });
            });
            
            // Initialize Flatpickr on datetime inputs
            const datetimeInputs = document.querySelectorAll('input[type="datetime-local"]');
            
            datetimeInputs.forEach(function(input) {
                flatpickr(input, {
                    enableTime: true,
                    dateFormat: "Y-m-d H:i",
                    altInput: true,
                    altFormat: "F j, Y at h:i K",
                    theme: "material_green",
                    time_24hr: false,
                    disableMobile: false,
                    allowInput: true,
                    onReady: function(selectedDates, dateStr, instance) {
                        if (instance && instance.calendarContainer) {
                            instance.calendarContainer.classList.add('casa-rafael-calendar');
                        }
                    }
                });
            });
        });
    </script>
    
    <!-- Custom Calendar Styling -->
    <style>
        /* Casa Rafael Custom Calendar Theme */
        .flatpickr-calendar.casa-rafael-calendar {
            box-shadow: 0 8px 24px rgba(45, 122, 79, 0.25) !important;
            border-radius: 0.75rem !important;
            border: 1px solid #e9ecef !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-months {
            background: linear-gradient(135deg, #2d7a4f 0%, #1e5a37 100%) !important;
            border-radius: 0.75rem 0.75rem 0 0 !important;
            padding: 0.75rem !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-current-month {
            color: white !important;
            font-weight: 700 !important;
            font-size: 1.125rem !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-month {
            color: white !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-prev-month,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-next-month {
            fill: white !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-prev-month:hover,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-next-month:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            border-radius: 0.5rem !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-weekday {
            color: #2d7a4f !important;
            font-weight: 700 !important;
            font-size: 0.875rem !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day {
            color: #344767 !important;
            font-weight: 600 !important;
            border-radius: 0.5rem !important;
            transition: all 0.3s ease !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day:hover {
            background: rgba(45, 122, 79, 0.1) !important;
            border-color: #2d7a4f !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.selected,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.startRange,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.endRange {
            background: #2d7a4f !important;
            border-color: #2d7a4f !important;
            color: white !important;
            font-weight: 700 !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.today {
            border-color: #2d7a4f !important;
            background: rgba(45, 122, 79, 0.1) !important;
            color: #2d7a4f !important;
            font-weight: 700 !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.today:hover {
            background: rgba(45, 122, 79, 0.2) !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.disabled,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.prevMonthDay,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-day.nextMonthDay {
            color: #cbd5e1 !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-time {
            border-top: 1px solid #e9ecef !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-time input {
            color: #344767 !important;
            font-weight: 700 !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-time input:hover,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-time input:focus {
            background: rgba(45, 122, 79, 0.1) !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-am-pm {
            color: #2d7a4f !important;
            font-weight: 700 !important;
        }
        
        /* Clear and Today buttons */
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-clear,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-today {
            background: #2d7a4f !important;
            color: white !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }
        
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-clear:hover,
        .flatpickr-calendar.casa-rafael-calendar .flatpickr-today:hover {
            background: #1e5a37 !important;
        }
        
        /* Animation */
        .flatpickr-calendar.casa-rafael-calendar.open {
            animation: calendarSlideIn 0.3s ease;
        }
        
        @keyframes calendarSlideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Override Material Green Theme with Casa Rafael Business Green */
        .flatpickr-calendar {
            background: white !important;
            border-radius: 12px !important;
            box-shadow: 0 8px 24px rgba(45, 122, 79, 0.25) !important;
            border: 2px solid #2d7a4f !important;
        }

        .flatpickr-months {
            background: linear-gradient(135deg, #3d9970 0%, #2d7a4f 100%) !important;
            border-radius: 12px 12px 0 0 !important;
            padding: 16px 20px !important;
        }

        .flatpickr-current-month {
            color: white !important;
            padding: 0 !important;
            height: auto !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 12px !important;
        }

        .flatpickr-current-month .flatpickr-monthDropdown-months {
            background: rgba(0, 0, 0, 0.3) !important;
            color: white !important;
            font-size: 18px !important;
            font-weight: 600 !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
            border: none !important;
            margin-right: 0 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
        }

        .flatpickr-current-month .flatpickr-monthDropdown-months:hover {
            background: rgba(0, 0, 0, 0.4) !important;
        }

        .flatpickr-current-month .numInputWrapper {
            width: 80px !important;
        }

        .flatpickr-current-month .numInputWrapper input {
            color: white !important;
            font-size: 18px !important;
            font-weight: 600 !important;
            background: transparent !important;
        }

        .flatpickr-current-month .numInputWrapper:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            border-radius: 6px !important;
        }

        .flatpickr-current-month .numInputWrapper span {
            border-color: rgba(255, 255, 255, 0.5) !important;
        }

        .flatpickr-current-month .numInputWrapper span:hover {
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .flatpickr-current-month .numInputWrapper span.arrowUp:after {
            border-bottom-color: white !important;
        }

        .flatpickr-current-month .numInputWrapper span.arrowDown:after {
            border-top-color: white !important;
        }

        .flatpickr-months .flatpickr-prev-month,
        .flatpickr-months .flatpickr-next-month {
            fill: white !important;
            padding: 10px !important;
            transition: all 0.3s ease !important;
        }

        .flatpickr-months .flatpickr-prev-month:hover,
        .flatpickr-months .flatpickr-next-month:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.2) !important;
            border-radius: 8px !important;
        }

        .flatpickr-months .flatpickr-prev-month:hover svg,
        .flatpickr-months .flatpickr-next-month:hover svg {
            fill: white !important;
        }

        .flatpickr-weekdays {
            background: #3d9970 !important;
            padding: 8px 0 !important;
        }

        .flatpickr-weekday {
            color: white !important;
            font-weight: 600 !important;
            font-size: 14px !important;
        }

        .flatpickr-days {
            border: none !important;
        }

        .flatpickr-day {
            color: #5a6c7d !important;
            border-radius: 50% !important;
            font-weight: 500 !important;
        }

        .flatpickr-day.today {
            border: 2px solid #2d7a4f !important;
            background: transparent !important;
            color: #2d7a4f !important;
            font-weight: 600 !important;
        }

        .flatpickr-day.today:hover {
            background: rgba(45, 122, 79, 0.1) !important;
            border-color: #2d7a4f !important;
            color: #2d7a4f !important;
        }

        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange {
            background: #2d7a4f !important;
            border-color: #2d7a4f !important;
            color: white !important;
            font-weight: 600 !important;
        }

        .flatpickr-day.selected:hover,
        .flatpickr-day.startRange:hover,
        .flatpickr-day.endRange:hover {
            background: #1e5a37 !important;
            border-color: #1e5a37 !important;
            color: white !important;
        }

        .flatpickr-day:hover {
            background: rgba(45, 122, 79, 0.1) !important;
            border-color: transparent !important;
            color: #2d7a4f !important;
        }

        .flatpickr-day.inRange {
            background: rgba(45, 122, 79, 0.15) !important;
            border-color: rgba(45, 122, 79, 0.3) !important;
            box-shadow: -5px 0 0 rgba(45, 122, 79, 0.15), 5px 0 0 rgba(45, 122, 79, 0.15) !important;
        }

        .flatpickr-day.disabled,
        .flatpickr-day.disabled:hover {
            color: rgba(90, 108, 125, 0.3) !important;
            background: transparent !important;
            border-color: transparent !important;
            cursor: not-allowed !important;
        }

        .flatpickr-day.prevMonthDay,
        .flatpickr-day.nextMonthDay {
            color: rgba(90, 108, 125, 0.3) !important;
        }

        .flatpickr-time {
            border-top: 1px solid #e9ecef !important;
        }

        .flatpickr-time input {
            color: #344767 !important;
        }

        .flatpickr-time input:hover,
        .flatpickr-time input:focus {
            background: rgba(45, 122, 79, 0.1) !important;
        }

        .flatpickr-am-pm {
            color: #344767 !important;
        }

        .flatpickr-am-pm:hover,
        .flatpickr-am-pm:focus {
            background: rgba(45, 122, 79, 0.1) !important;
        }

        /* Global Smooth Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Apply animations to common elements */
        .page-header {
            animation: fadeInDown 0.6s ease-out;
        }

        .card {
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }

        /* Stagger animation for multiple cards */
        .card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .card:nth-child(5) {
            animation-delay: 0.5s;
        }

        /* Table animations */
        table {
            animation: fadeIn 0.8s ease-out;
        }

        tbody tr {
            animation: fadeInUp 0.4s ease-out;
            animation-fill-mode: both;
        }

        tbody tr:nth-child(1) { animation-delay: 0.05s; }
        tbody tr:nth-child(2) { animation-delay: 0.1s; }
        tbody tr:nth-child(3) { animation-delay: 0.15s; }
        tbody tr:nth-child(4) { animation-delay: 0.2s; }
        tbody tr:nth-child(5) { animation-delay: 0.25s; }
        tbody tr:nth-child(6) { animation-delay: 0.3s; }
        tbody tr:nth-child(7) { animation-delay: 0.35s; }
        tbody tr:nth-child(8) { animation-delay: 0.4s; }
        tbody tr:nth-child(9) { animation-delay: 0.45s; }
        tbody tr:nth-child(10) { animation-delay: 0.5s; }

        /* Button hover animations */
        .btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Form animations */
        .form-control, .form-select {
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            transform: scale(1.01);
        }

        /* Badge animations */
        .badge {
            transition: all 0.3s ease;
        }

        .badge:hover {
            transform: scale(1.05);
        }

        /* Modal animations */
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
            transform: scale(0.9);
        }

        .modal.show .modal-dialog {
            transform: scale(1);
        }

        /* Alert animations */
        .alert {
            animation: slideInRight 0.5s ease-out;
        }

        /* Sidebar animations */
        .sidebar {
            animation: slideInLeft 0.5s ease-out;
        }

        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Loading state animation */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        .loading {
            animation: pulse 1.5s ease-in-out infinite;
        }

        /* Hover effects for interactive elements */
        a, button, .clickable {
            transition: all 0.3s ease;
        }

        /* Card hover effect */
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        /* Statistics card specific animations */
        .card[style*="linear-gradient"] {
            position: relative;
            overflow: hidden;
        }

        .card[style*="linear-gradient"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .card[style*="linear-gradient"]:hover::before {
            left: 100%;
        }

        /* Tab animations */
        .nav-tabs .nav-link, .status-tab {
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover, .status-tab:hover {
            transform: translateY(-2px);
        }

        /* Pagination animations */
        .pagination .page-link {
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            transform: scale(1.1);
        }

        /* Icon animations */
        i, .fas, .far, .fab {
            transition: all 0.3s ease;
        }

        .btn:hover i {
            transform: scale(1.1);
        }

        /* Reduce motion for users who prefer it */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        /* Disable printing on all pages except receipt */
        @media print {
            body:not(.print-allowed) * {
                display: none !important;
            }
            
            body:not(.print-allowed)::after {
                content: "Printing is not allowed on this page. Please use the View Receipt button to print.";
                display: block !important;
                padding: 50px;
                text-align: center;
                font-size: 18px;
                color: #000;
            }
        }
    </style>
    
    <script>
        // Disable Ctrl+P on all pages except receipt and for specific roles
        document.addEventListener('keydown', function(e) {
            // Check if Ctrl+P or Cmd+P is pressed
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                // Get user role from body data attribute
                const userRole = document.body.getAttribute('data-user-role');
                
                // Allow printing for admin, sysadmin, frontdesk, or on receipt pages
                if (document.body.classList.contains('print-allowed') || 
                    userRole === 'admin' || 
                    userRole === 'system_admin' || 
                    userRole === 'sysadmin' || 
                    userRole === 'front_desk' || 
                    userRole === 'frontdesk') {
                    return true; // Allow printing
                }
                
                e.preventDefault();
                e.stopPropagation();
                alert('Printing is disabled on this page. Please use the "View Receipt" button to print receipts.');
                return false;
            }
        }, true);
        
        // Disable browser print menu for unauthorized users
        window.addEventListener('beforeprint', function(e) {
            const userRole = document.body.getAttribute('data-user-role');
            
            if (!document.body.classList.contains('print-allowed') && 
                userRole !== 'admin' && 
                userRole !== 'system_admin' && 
                userRole !== 'sysadmin' && 
                userRole !== 'front_desk' && 
                userRole !== 'frontdesk') {
                // Replace page content with message
                document.body.innerHTML = '<div style="display: flex; align-items: center; justify-content: center; height: 100vh; font-family: Arial, sans-serif;"><div style="text-align: center;"><h2>Printing is not allowed on this page.</h2><p>Please use the View Receipt button to print.</p></div></div>';
            }
        });
        
        window.addEventListener('afterprint', function(e) {
            const userRole = document.body.getAttribute('data-user-role');
            
            if (!document.body.classList.contains('print-allowed') && 
                userRole !== 'admin' && 
                userRole !== 'system_admin' && 
                userRole !== 'sysadmin' && 
                userRole !== 'front_desk' && 
                userRole !== 'frontdesk') {
                // Reload page after print dialog closes
                location.reload();
            }
        });
    </script>

    <!-- Global ESC Key Handler for Modals -->
    <script>
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                // Find all visible modals (common patterns)
                const modals = document.querySelectorAll('[id*="Modal"]:not([style*="display: none"]), [id*="modal"]:not([style*="display: none"]), .modal.show, .modal[style*="display: flex"], .modal[style*="display: block"]');
                
                modals.forEach(function(modal) {
                    // Skip the booking modal on rooming chart page (handled locally)
                    if (modal.id === 'bookingModal') {
                        return;
                    }
                    
                    // Check if modal is actually visible
                    const style = window.getComputedStyle(modal);
                    if (style.display !== 'none' && modal.style.display !== 'none') {
                        modal.style.display = 'none';
                        
                        // Also trigger Bootstrap modal close if it's a Bootstrap modal
                        if (modal.classList.contains('modal')) {
                            const bsModal = bootstrap.Modal.getInstance(modal);
                            if (bsModal) {
                                bsModal.hide();
                            }
                        }
                    }
                });
            }
        });
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')

<style>
/* ── Notification Bell ─────────────────────────── */
.notif-wrap { position: relative; }
.notif-bell {
    position: relative;
    background: #f0f7f3;
    border: 1.5px solid #c8e6d4;
    cursor: pointer;
    width: 40px; height: 40px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: #2d7a4f; font-size: 1rem;
    transition: all .2s;
    box-shadow: 0 1px 4px rgba(45,122,79,.1);
}
.notif-bell:hover { background:#2d7a4f;border-color:#2d7a4f;color:#fff;box-shadow:0 4px 12px rgba(45,122,79,.3);transform:translateY(-1px); }
.notif-bell.has-notif { animation: bellWiggle 2.5s ease infinite; }
.notif-badge {
    position: absolute; top: -5px; right: -5px;
    background: linear-gradient(135deg,#e53935,#c62828);
    color: #fff; font-size: .6rem; font-weight: 800;
    min-width: 18px; height: 18px; border-radius: 999px;
    display: flex; align-items: center; justify-content: center;
    padding: 0 4px; border: 2px solid #fff;
    box-shadow: 0 2px 6px rgba(229,57,53,.4); line-height: 1;
}

/* ── Notification Panel ────────────────────────── */
.notif-panel {
    display: none;
    position: absolute; top: calc(100% + 10px); right: 0;
    width: 400px; max-height: 560px;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 24px 64px rgba(0,0,0,.14), 0 4px 16px rgba(0,0,0,.06);
    border: 1px solid #e2e8f0;
    z-index: 9999; overflow: hidden;
    flex-direction: column;
    animation: notifSlideIn .2s cubic-bezier(.34,1.56,.64,1);
}
.notif-panel.open { display: flex; }
@keyframes notifSlideIn {
    from { opacity:0; transform:translateY(-10px) scale(.97); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}

/* Header */
.notif-header {
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg,#0d3d22,#1e5a37);
    display: flex; align-items: center; justify-content: space-between;
    flex-shrink: 0;
}
.notif-header-icon {
    width: 34px; height: 34px; background: rgba(255,255,255,.15);
    border-radius: 9px; display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: .9rem;
}
.notif-header-title { font-size: .9rem; font-weight: 700; color: #fff; }
.notif-header-sub   { font-size: .72rem; color: rgba(255,255,255,.6); margin-top: 1px; }
.notif-close {
    background: rgba(255,255,255,.12); border: none; cursor: pointer;
    color: #fff; font-size: .8rem; width: 28px; height: 28px;
    border-radius: 7px; display: flex; align-items: center; justify-content: center;
    transition: background .15s;
}
.notif-close:hover { background: rgba(255,255,255,.25); }

/* List */
.notif-list { overflow-y: auto; flex: 1; }
.notif-list::-webkit-scrollbar { width: 3px; }
.notif-list::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }

/* Loading */
.notif-loading {
    padding: 3rem 1.5rem; text-align: center; color: #94a3b8; font-size: .8rem;
    display: flex; flex-direction: column; align-items: center; gap: .75rem;
}
.notif-spinner {
    width: 28px; height: 28px; border: 3px solid #e8f5ee;
    border-top-color: #2d7a4f; border-radius: 50%;
    animation: spin .7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Empty */
.notif-empty { padding: 3rem 1.5rem; text-align: center; }

/* Group label */
.notif-group-label {
    padding: .6rem 1.25rem .35rem;
    font-size: .65rem; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: .7px;
    background: #f8fafc; border-bottom: 1px solid #f1f5f9;
    position: sticky; top: 0; z-index: 1;
}

/* Items */
.notif-item {
    display: flex; align-items: flex-start; gap: .875rem;
    padding: .875rem 1.25rem;
    border-bottom: 1px solid #f8fafc;
    text-decoration: none; color: inherit;
    transition: background .12s; cursor: pointer;
}
.notif-item:hover { background: #f8fffe; }
.notif-item:last-child { border-bottom: none; }
.notif-item.unread { background: #f0fdf4; border-left: 3px solid #2d7a4f; }
.notif-item.unread:hover { background: #e8f5ee; }
.notif-icon-wrap {
    width: 38px; height: 38px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; flex-shrink: 0;
}
.notif-body { flex: 1; min-width: 0; }
.notif-title-row { display: flex; align-items: center; gap: .4rem; margin-bottom: .2rem; flex-wrap: wrap; }
.notif-title { font-size: .8rem; font-weight: 700; color: #1e293b; line-height: 1.3; }
.notif-item-badge {
    font-size: .6rem; font-weight: 700; padding: 1px 7px;
    border-radius: 20px; text-transform: uppercase; letter-spacing: .3px; white-space: nowrap;
}
.notif-msg  { font-size: .76rem; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.notif-time { font-size: .68rem; color: #94a3b8; margin-top: .3rem; display: flex; align-items: center; gap: .3rem; }

/* Footer */
.notif-footer {
    padding: .75rem 1.25rem; border-top: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; background: #fafbfc;
}
.notif-refresh-btn {
    background: none; border: none; cursor: pointer;
    color: #2d7a4f; font-size: .78rem; font-weight: 600;
    display: flex; align-items: center; gap: .4rem;
    padding: .35rem .875rem; border-radius: 7px; transition: background .15s;
}
.notif-refresh-btn:hover { background: #e8f5ee; }

@media(max-width:480px) { .notif-panel { width:calc(100vw - 2rem); right:-1rem; } }
</style>

<script>
(function() {
    const FEED_URL      = '{{ route("notifications.feed") }}';
    const MARK_READ_URL = '{{ route("notifications.mark-read") }}';
    const CSRF          = document.querySelector('meta[name="csrf-token"]')?.content || '';
    let panelOpen = false;
    let lastHash  = null;
    let lastCount = 0;
    let currentIds = [];

    function renderItems(items) {
        if (!items || !items.length) {
            return `<div class="notif-empty">
                <div style="width:56px;height:56px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <i class="fas fa-check" style="font-size:1.5rem;color:#2d7a4f;"></i>
                </div>
                <div style="font-weight:700;color:#344767;margin-bottom:.25rem;">All caught up!</div>
                <div style="font-size:.8rem;color:#94a3b8;">No new notifications right now.</div>
            </div>`;
        }

        const typeGroups = {
            proof:           { label: '⚡ Action Required',       items: [] },
            check_in:        { label: '🏨 Check-ins Today',        items: [] },
            check_out:       { label: '🚪 Check-outs Today',       items: [] },
            unassigned:      { label: '📍 Room Assignment Needed', items: [] },
            new_booking:     { label: '🆕 New Bookings',           items: [] },
            service_request: { label: '🛎 Service Requests',       items: [] },
            bill:            { label: '💳 Billing',                items: [] },
            upcoming_soon:   { label: '📅 Upcoming',               items: [] },
        };

        items.forEach(n => { if (typeGroups[n.type]) typeGroups[n.type].items.push(n); });

        let html = '';
        Object.values(typeGroups).forEach(g => {
            if (!g.items.length) return;
            html += `<div class="notif-group-label">${g.label}</div>`;
            g.items.forEach(n => {
                const tag  = n.link && n.link !== '#' ? 'a' : 'div';
                const href = n.link && n.link !== '#' ? `href="${n.link}"` : '';
                const badge = n.badge ? `<span class="notif-item-badge" style="background:${n.badge_color}15;color:${n.badge_color};border:1px solid ${n.badge_color}30;">${n.badge}</span>` : '';
                html += `<${tag} class="notif-item" ${href}>
                    <div class="notif-icon-wrap" style="background:${n.bg};">
                        <i class="fas fa-${n.icon}" style="color:${n.color};"></i>
                    </div>
                    <div class="notif-body">
                        <div class="notif-title-row">
                            <span class="notif-title">${n.title}</span>
                            ${badge}
                        </div>
                        <div class="notif-msg">${n.message}</div>
                        <div class="notif-time"><i class="fas fa-clock" style="font-size:.6rem;opacity:.6;"></i> ${n.time}</div>
                    </div>
                </${tag}>`;
            });
        });
        return html;
    }

    function applyData(data) {
        const badge = document.getElementById('notifBadge');
        const bell  = document.getElementById('notifBell');
        const count = data.count || 0;
        const hash  = JSON.stringify(data.notifications);
        if (hash === lastHash) return;
        lastHash = hash;

        if (count > lastCount) {
            bell.classList.add('notif-bell-ring');
            setTimeout(() => bell.classList.remove('notif-bell-ring'), 600);
            if ('Notification' in window && Notification.permission === 'granted') {
                const n = (data.notifications || [])[0];
                if (n) new Notification('Casa Rafael — ' + n.title, { body: n.message, icon: '/favicon.ico' });
            }
        }
        lastCount = count;

        // Badge
        badge.textContent = count > 99 ? '99+' : count;
        badge.style.display = count > 0 ? 'flex' : 'none';

        // Bell wiggle when there are unread
        if (count > 0) bell.classList.add('has-notif');
        else bell.classList.remove('has-notif');

        // Subtitle count
        const sub = document.getElementById('notifCount');
        if (sub) sub.textContent = count > 0 ? count + ' notification' + (count !== 1 ? 's' : '') : 'No new notifications';

        if (panelOpen) document.getElementById('notifList').innerHTML = renderItems(data.notifications);

        // Store current IDs for mark-read
        currentIds = (data.all_ids || []);
    }

    function poll() {
        fetch(FEED_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, cache: 'no-store' })
            .then(r => r.ok ? r.json() : null)
            .then(d => { if (d) applyData(d); })
            .catch(() => {});
    }

    window.toggleNotifPanel = function() {
        const panel = document.getElementById('notifPanel');
        panelOpen = !panelOpen;
        panel.classList.toggle('open', panelOpen);
        if (panelOpen) {
            document.getElementById('notifList').innerHTML = '<div class="notif-loading"><div class="notif-spinner"></div><span>Loading notifications...</span></div>';
            poll();
            // Mark all current notifications as read
            markAllRead();
        }
    };

    window.loadNotifications = poll;

    function markAllRead() {
        fetch(MARK_READ_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ ids: currentIds }),
        })
        .then(r => r.json())
        .then(() => {
            // Immediately clear badge and wiggle
            const badge = document.getElementById('notifBadge');
            const bell  = document.getElementById('notifBell');
            if (badge) { badge.textContent = '0'; badge.style.display = 'none'; }
            if (bell)  { bell.classList.remove('has-notif'); }
            const sub = document.getElementById('notifCount');
            if (sub) sub.textContent = 'No new notifications';
        })
        .catch(() => {});
    }

    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('notifWrap');
        if (wrap && !wrap.contains(e.target) && panelOpen) {
            panelOpen = false;
            document.getElementById('notifPanel').classList.remove('open');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        if ('Notification' in window && Notification.permission === 'default') Notification.requestPermission();
        poll();
        setInterval(poll, 30 * 60 * 1000); // refresh every 30 minutes
    });
})();
</script>

<style>
@keyframes notifRing {
    0%,100% { transform: rotate(0); }
    20%      { transform: rotate(-20deg); }
    40%      { transform: rotate(20deg); }
    60%      { transform: rotate(-12deg); }
    80%      { transform: rotate(12deg); }
}
.notif-bell-ring i { animation: notifRing .6s ease; display: inline-block; }
</style>
</body>
</html>
