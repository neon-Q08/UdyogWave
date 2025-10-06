<?php
// Universal Award-Winning Theme for UdyogWave
// This file contains the consistent design system used across all pages
?>

<style>
    :root {
        --course-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --course-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --course-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --course-dark: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
        --course-surface: rgba(255, 255, 255, 0.05);
        --course-surface-hover: rgba(255, 255, 255, 0.1);
        --course-border: rgba(255, 255, 255, 0.1);
        --course-text-primary: #ffffff;
        --course-text-secondary: rgba(255, 255, 255, 0.8);
        --course-text-muted: rgba(255, 255, 255, 0.6);
        --course-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        --course-shadow-hover: 0 16px 48px rgba(0, 0, 0, 0.4);
        --course-glow: 0 0 20px rgba(102, 126, 234, 0.3);
    }

    body {
        background: var(--course-dark);
        color: var(--course-text-primary);
        min-height: 100vh;
        position: relative;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        line-height: 1.6;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* Page Hero Sections */
    .page-hero {
        background: var(--course-dark);
        padding: 10rem 0 6rem 0;
        position: relative;
        overflow: hidden;
        margin-top: 4rem;
    }

    .page-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            linear-gradient(45deg, transparent 30%, rgba(102, 126, 234, 0.1) 50%, transparent 70%),
            linear-gradient(-45deg, transparent 30%, rgba(240, 147, 251, 0.1) 50%, transparent 70%);
        animation: heroShimmer 8s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes heroShimmer {
        0%, 100% { opacity: 0.3; transform: translateX(-100%); }
        50% { opacity: 0.6; transform: translateX(100%); }
    }

    .page-hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        background: var(--course-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: 0 0 30px rgba(102, 126, 234, 0.5);
        animation: titleGlow 3s ease-in-out infinite alternate;
    }

    @keyframes titleGlow {
        0% { filter: brightness(1); }
        100% { filter: brightness(1.2); }
    }

    .page-hero p {
        color: var(--course-text-secondary);
        font-size: 1.25rem;
        line-height: 1.8;
        margin-bottom: 2rem;
        font-weight: 300;
    }

    /* Universal Card System */
    .card {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: var(--course-shadow);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--course-secondary);
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: var(--course-shadow-hover);
        border-color: rgba(240, 147, 251, 0.3);
    }

    .card h2, .card h3 {
        color: var(--course-text-primary);
        font-weight: 700;
        margin-bottom: 1.5rem;
        background: var(--course-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .card p {
        color: var(--course-text-secondary);
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    /* Button System */
    .btn {
        padding: 1rem 2rem;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        display: inline-block;
        text-align: center;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s ease;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn-primary {
        background: var(--course-primary);
        color: white;
        box-shadow: var(--course-shadow);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: var(--course-glow);
        text-decoration: none;
        color: white;
    }

    .btn-secondary {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        color: var(--course-text-primary);
    }

    .btn-secondary:hover {
        background: var(--course-surface-hover);
        transform: translateY(-2px);
        text-decoration: none;
        color: var(--course-text-primary);
    }

    /* Form Elements */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--course-text-primary);
        font-weight: 500;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 1rem 1.5rem;
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        border-radius: 12px;
        color: var(--course-text-primary);
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: rgba(102, 126, 234, 0.5);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background: var(--course-surface-hover);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: var(--course-text-muted);
    }

    /* List Styles */
    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .feature-list li {
        padding: 1rem 0;
        color: var(--course-text-secondary);
        display: flex;
        align-items: center;
        gap: 1rem;
        border-bottom: 1px solid var(--course-border);
        transition: all 0.3s ease;
        font-weight: 400;
    }

    .feature-list li:last-child {
        border-bottom: none;
    }

    .feature-list li:hover {
        color: var(--course-text-primary);
        transform: translateX(10px);
    }

    .feature-list li::before {
        content: '✓';
        color: #10b981;
        font-weight: bold;
        font-size: 18px;
        background: var(--course-surface);
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(16, 185, 129, 0.3);
        box-shadow: 0 0 10px rgba(16, 185, 129, 0.2);
    }

    /* Grid Systems */
    .grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
    }

    .grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }

    .grid-auto {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    /* Section Spacing */
    .section {
        padding: 6rem 0;
        position: relative;
    }

    .section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--course-border), transparent);
    }

    /* Floating Hero Animations */
    .hero-title {
        animation: heroFloat 4s ease-in-out infinite;
        will-change: transform;
    }

    @keyframes heroFloat {
        0%, 100% { 
            transform: translateY(0px) scale(1); 
            filter: brightness(1);
        }
        25% { 
            transform: translateY(-8px) scale(1.02); 
            filter: brightness(1.1);
        }
        50% { 
            transform: translateY(-12px) scale(1.03); 
            filter: brightness(1.2);
        }
        75% { 
            transform: translateY(-6px) scale(1.01); 
            filter: brightness(1.1);
        }
    }

    .hero-subtitle {
        animation: subtitleFloat 5s ease-in-out infinite;
        animation-delay: 0.5s;
    }

    @keyframes subtitleFloat {
        0%, 100% { 
            transform: translateY(0px); 
            opacity: 0.9;
        }
        50% { 
            transform: translateY(-5px); 
            opacity: 1;
        }
    }

    .hero-actions {
        animation: actionsFloat 6s ease-in-out infinite;
        animation-delay: 1s;
    }

    @keyframes actionsFloat {
        0%, 100% { 
            transform: translateY(0px) scale(1); 
        }
        50% { 
            transform: translateY(-3px) scale(1.02); 
        }
    }

    /* Badge System */
    .badge {
        background: var(--course-surface);
        backdrop-filter: blur(20px);
        border: 1px solid var(--course-border);
        color: var(--course-text-primary);
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        display: inline-block;
    }

    .badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .badge:hover::before {
        left: 100%;
    }

    .badge:hover {
        background: var(--course-surface-hover);
        transform: translateY(-2px);
        box-shadow: var(--course-glow);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-hero {
            padding: 3rem 0;
        }

        .page-hero h1 {
            font-size: 2.5rem;
        }

        .grid-2,
        .grid-3 {
            grid-template-columns: 1fr;
        }

        .section {
            padding: 3rem 0;
        }

        .card {
            padding: 2rem;
        }
    }

    /* Animation Classes */
    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }

    .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Smooth Scrolling */
    html {
        scroll-behavior: smooth;
    }
</style>
