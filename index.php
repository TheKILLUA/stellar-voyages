<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stellar Voyages | Explore the Universe</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Rajdhani', sans-serif;
            overflow-x: hidden;
            background: #0a0a1a;
            color: #fff;
        }

        /* ===== ENTRY SECTION ===== */
        .entry-section {
            height: 100vh;
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 50%, #0d0d2b 100%);
            position: relative;
            overflow: hidden;
        }

        /* Animated Stars Background */
        .stars {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(2px 2px at 20px 30px, #fff, transparent),
                radial-gradient(2px 2px at 40px 70px, rgba(255,255,255,0.8), transparent),
                radial-gradient(1px 1px at 90px 40px, #fff, transparent),
                radial-gradient(2px 2px at 160px 120px, rgba(255,255,255,0.9), transparent),
                radial-gradient(1px 1px at 230px 80px, #fff, transparent),
                radial-gradient(2px 2px at 300px 150px, rgba(255,255,255,0.7), transparent),
                radial-gradient(1px 1px at 350px 200px, #fff, transparent),
                radial-gradient(2px 2px at 400px 50px, rgba(255,255,255,0.8), transparent);
            background-size: 500px 500px;
            animation: twinkle 5s ease-in-out infinite;
        }

        .stars:nth-child(2) {
            background-size: 700px 700px;
            animation-delay: 1s;
            opacity: 0.5;
        }

        .stars:nth-child(3) {
            background-size: 300px 300px;
            animation-delay: 2s;
            opacity: 0.7;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Floating Planet */
        .planet {
            position: absolute;
            right: 10%;
            top: 50%;
            transform: translateY(-50%);
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            box-shadow:
                inset -30px -30px 60px rgba(0,0,0,0.5),
                0 0 60px rgba(102, 126, 234, 0.5),
                0 0 120px rgba(118, 75, 162, 0.3);
            animation: float 6s ease-in-out infinite;
        }

        .planet::before {
            content: '';
            position: absolute;
            top: 50%;
            left: -50px;
            right: -50px;
            height: 20px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: rotateX(75deg);
            border-radius: 50%;
        }

        @keyframes float {
            0%, 100% { transform: translateY(-50%) rotate(0deg); }
            50% { transform: translateY(-55%) rotate(5deg); }
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 25px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        header.scrolled {
            background: rgba(10, 10, 26, 0.95);
            backdrop-filter: blur(20px);
            padding: 15px 50px;
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
        }

        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: #fff;
            text-decoration: none;
            letter-spacing: 3px;
            text-shadow: 0 0 20px rgba(102, 126, 234, 0.8);
        }

        .logo span {
            color: #667eea;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 40px;
        }

        nav a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            position: relative;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        nav a:hover {
            color: #fff;
            text-shadow: 0 0 10px rgba(102, 126, 234, 0.8);
        }

        nav a:hover::after {
            width: 100%;
        }

        /* Mobile Menu */
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
            z-index: 1001;
        }

        .menu-toggle span {
            width: 30px;
            height: 2px;
            background: #fff;
            transition: all 0.3s ease;
        }

        /* Hero Content */
        .hero-content {
            position: absolute;
            left: 10%;
            top: 50%;
            transform: translateY(-50%);
            max-width: 600px;
            z-index: 10;
        }

        .hero-content h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 4rem;
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 20px;
            text-shadow: 0 0 40px rgba(102, 126, 234, 0.5);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards;
        }

        .hero-content h1 span {
            display: block;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.7);
            line-height: 1.8;
            margin-bottom: 40px;
            letter-spacing: 1px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease 0.3s forwards;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease 0.6s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn {
            padding: 15px 40px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: #fff;
            border: none;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
        }

        .btn-secondary {
            background: transparent;
            color: #fff;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .btn-secondary:hover {
            border-color: #667eea;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.4);
        }

        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .scroll-indicator .mouse {
            width: 25px;
            height: 40px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 15px;
            position: relative;
        }

        .scroll-indicator .mouse::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 8px;
            background: #667eea;
            border-radius: 2px;
            animation: scroll 2s ease-in-out infinite;
        }

        @keyframes scroll {
            0%, 100% { opacity: 1; top: 8px; }
            50% { opacity: 0.3; top: 20px; }
        }

        /* ===== SECTION STYLES ===== */
        section {
            padding: 120px 10%;
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-header h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 20px;
            background: linear-gradient(90deg, #fff, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-header p {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.6);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .section-header .line {
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            margin: 30px auto 0;
            border-radius: 2px;
        }

        /* ===== FEATURES SECTION ===== */
        .features-section {
            background: linear-gradient(180deg, #0d0d2b 0%, #0a0a1a 100%);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.05));
            border: 1px solid rgba(102, 126, 234, 0.2);
            border-radius: 20px;
            padding: 40px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: rgba(102, 126, 234, 0.5);
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.2);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 2rem;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .feature-card h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #fff;
        }

        .feature-card p {
            color: rgba(255,255,255,0.6);
            line-height: 1.8;
        }

        /* ===== MISSIONS SECTION ===== */
        .missions-section {
            background: #0a0a1a;
            overflow: hidden;
        }

        .missions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .mission-card {
            position: relative;
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            group: mission;
        }

        .mission-card .mission-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: transform 0.5s ease;
        }

        .mission-card:nth-child(1) .mission-bg {
            background: linear-gradient(135deg, #1a1a3e, #2d1b4e);
        }

        .mission-card:nth-child(2) .mission-bg {
            background: linear-gradient(135deg, #0d2b3e, #1a3a4a);
        }

        .mission-card:nth-child(3) .mission-bg {
            background: linear-gradient(135deg, #2b1a1a, #3e2d2d);
        }

        .mission-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 100%);
            z-index: 1;
        }

        .mission-card:hover .mission-bg {
            transform: scale(1.1);
        }

        .mission-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 40px;
            z-index: 2;
            transform: translateY(20px);
            transition: transform 0.4s ease;
        }

        .mission-card:hover .mission-content {
            transform: translateY(0);
        }

        .mission-status {
            display: inline-block;
            padding: 5px 15px;
            background: rgba(102, 126, 234, 0.3);
            border: 1px solid #667eea;
            border-radius: 20px;
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .mission-status.active {
            background: rgba(102, 234, 130, 0.3);
            border-color: #66ea82;
            color: #66ea82;
        }

        .mission-content h3 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .mission-content p {
            color: rgba(255,255,255,0.7);
            line-height: 1.6;
            margin-bottom: 20px;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .mission-card:hover .mission-content p {
            opacity: 1;
        }

        .mission-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .mission-card:hover .mission-link {
            opacity: 1;
        }

        .mission-link span {
            transition: transform 0.3s ease;
        }

        .mission-link:hover span {
            transform: translateX(5px);
        }

        /* Planet decorations for missions */
        .mission-card .mini-planet {
            position: absolute;
            border-radius: 50%;
            z-index: 0;
        }

        .mission-card:nth-child(1) .mini-planet {
            width: 120px;
            height: 120px;
            top: 20px;
            right: -30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            box-shadow: 0 0 40px rgba(102, 126, 234, 0.5);
        }

        .mission-card:nth-child(2) .mini-planet {
            width: 80px;
            height: 80px;
            top: 40px;
            right: 20px;
            background: linear-gradient(135deg, #43cea2, #185a9d);
            box-shadow: 0 0 30px rgba(67, 206, 162, 0.5);
        }

        .mission-card:nth-child(3) .mini-planet {
            width: 100px;
            height: 100px;
            top: 30px;
            right: -20px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            box-shadow: 0 0 35px rgba(255, 107, 107, 0.5);
        }

        /* ===== STATS SECTION ===== */
        .stats-section {
            background: linear-gradient(135deg, #1a1a3e 0%, #0d0d2b 100%);
            position: relative;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23667eea' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            position: relative;
            z-index: 1;
        }

        .stat-item {
            text-align: center;
            padding: 40px;
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(102, 126, 234, 0.1);
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            background: rgba(102, 126, 234, 0.1);
            border-color: rgba(102, 126, 234, 0.3);
            transform: scale(1.05);
        }

        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(90deg, #667eea, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1rem;
            color: rgba(255,255,255,0.6);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* ===== GALLERY SECTION ===== */
        .gallery-section {
            background: #0a0a1a;
            padding-bottom: 0;
        }

        .gallery-container {
            display: flex;
            gap: 20px;
            overflow: hidden;
        }

        .gallery-track {
            display: flex;
            gap: 20px;
            animation: scrollGallery 30s linear infinite;
        }

        @keyframes scrollGallery {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .gallery-item {
            flex-shrink: 0;
            width: 350px;
            height: 250px;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
        }

        .gallery-item::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, #667eea, #764ba2);
            opacity: 0.7;
        }

        .gallery-item:nth-child(1)::before { background: linear-gradient(45deg, #667eea, #764ba2); }
        .gallery-item:nth-child(2)::before { background: linear-gradient(45deg, #43cea2, #185a9d); }
        .gallery-item:nth-child(3)::before { background: linear-gradient(45deg, #ff6b6b, #ee5a24); }
        .gallery-item:nth-child(4)::before { background: linear-gradient(45deg, #a8edea, #fed6e3); opacity: 0.5; }
        .gallery-item:nth-child(5)::before { background: linear-gradient(45deg, #667eea, #f093fb); }
        .gallery-item:nth-child(6)::before { background: linear-gradient(45deg, #11998e, #38ef7d); }

        .gallery-item span {
            position: absolute;
            bottom: 20px;
            left: 20px;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            z-index: 1;
        }

        /* ===== TESTIMONIALS SECTION ===== */
        .testimonials-section {
            background: linear-gradient(180deg, #0d0d2b 0%, #0a0a1a 100%);
        }

        .testimonials-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        .testimonial-card {
            text-align: center;
            padding: 60px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.03));
            border: 1px solid rgba(102, 126, 234, 0.15);
            border-radius: 30px;
            position: relative;
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: 30px;
            left: 50px;
            font-size: 8rem;
            font-family: Georgia, serif;
            color: rgba(102, 126, 234, 0.2);
            line-height: 1;
        }

        .testimonial-text {
            font-size: 1.5rem;
            line-height: 1.8;
            color: rgba(255,255,255,0.8);
            margin-bottom: 40px;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .author-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .author-info h4 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .author-info p {
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-content h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .cta-content p {
            font-size: 1.3rem;
            opacity: 0.9;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-form {
            display: flex;
            gap: 15px;
            max-width: 500px;
            margin: 0 auto;
        }

        .cta-form input {
            flex: 1;
            padding: 18px 25px;
            border: none;
            border-radius: 50px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            background: rgba(255,255,255,0.2);
            color: #fff;
            outline: none;
            transition: background 0.3s ease;
        }

        .cta-form input::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .cta-form input:focus {
            background: rgba(255,255,255,0.3);
        }

        .cta-form button {
            padding: 18px 40px;
            background: #fff;
            color: #764ba2;
            border: none;
            border-radius: 50px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cta-form button:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        /* ===== FOOTER ===== */
        footer {
            background: #050510;
            padding: 80px 10% 40px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-brand .logo {
            display: inline-block;
            margin-bottom: 20px;
        }

        .footer-brand p {
            color: rgba(255,255,255,0.5);
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .social-links a:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-color: transparent;
            transform: translateY(-3px);
        }

        .footer-column h4 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1rem;
            margin-bottom: 25px;
            color: #fff;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column li {
            margin-bottom: 12px;
        }

        .footer-column a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-column a:hover {
            color: #667eea;
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: rgba(255,255,255,0.4);
            font-size: 0.9rem;
        }

        .footer-bottom a {
            color: rgba(255,255,255,0.4);
            text-decoration: none;
            margin-left: 30px;
            transition: color 0.3s ease;
        }

        .footer-bottom a:hover {
            color: #667eea;
        }

        /* ===== SCROLL ANIMATIONS ===== */
        .fade-in {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .missions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .planet {
                width: 200px;
                height: 200px;
                right: 5%;
            }

            .hero-content h1 {
                font-size: 3rem;
            }

            .section-header h2 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 20px 30px;
            }

            nav {
                position: fixed;
                top: 0;
                right: -100%;
                width: 80%;
                height: 100vh;
                background: rgba(10, 10, 26, 0.98);
                backdrop-filter: blur(20px);
                padding: 100px 50px;
                transition: right 0.4s ease;
            }

            nav.active {
                right: 0;
            }

            nav ul {
                flex-direction: column;
                gap: 30px;
            }

            .menu-toggle {
                display: flex;
            }

            .planet {
                width: 150px;
                height: 150px;
                top: 20%;
                right: 10%;
            }

            .hero-content {
                left: 5%;
                right: 5%;
                max-width: none;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .cta-buttons {
                flex-direction: column;
            }

            section {
                padding: 80px 5%;
            }

            .missions-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .cta-form {
                flex-direction: column;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            .footer-bottom div:last-child {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .footer-bottom a {
                margin-left: 0;
            }
        }

        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .testimonial-text {
                font-size: 1.2rem;
            }

            .cta-content h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Entry Section -->
    <section class="entry-section" id="home">
        <div class="stars"></div>
        <div class="stars"></div>
        <div class="stars"></div>
        <div class="planet"></div>

        <header id="header">
            <a href="#" class="logo">STELLAR<span>.</span></a>
            <nav id="nav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#missions">Missions</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </header>

        <div class="hero-content">
            <h1>
                Discover the
                <span>Infinite Universe</span>
            </h1>
            <p>
                Embark on an extraordinary journey through the cosmos.
                Experience the wonders of space exploration and unlock
                the mysteries that lie beyond our atmosphere.
            </p>
            <div class="cta-buttons">
                <a href="#missions" class="btn btn-primary">Begin Journey</a>
                <a href="#features" class="btn btn-secondary">Learn More</a>
            </div>
        </div>

        <div class="scroll-indicator">
            <div class="mouse"></div>
            <span>Scroll</span>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="section-header fade-in">
            <h2>Why Choose Stellar</h2>
            <p>Experience space exploration like never before with our cutting-edge technology and expert guidance.</p>
            <div class="line"></div>
        </div>

        <div class="features-grid">
            <div class="feature-card fade-in">
                <div class="feature-icon">&#127756;</div>
                <h3>Advanced Navigation</h3>
                <p>State-of-the-art navigation systems powered by quantum computing for precise trajectory calculations across the solar system.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">&#128640;</div>
                <h3>Hyperspeed Travel</h3>
                <p>Revolutionary propulsion technology enabling faster-than-light travel, reducing journey times from years to mere days.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">&#129516;</div>
                <h3>Life Support</h3>
                <p>Self-sustaining ecosystems and advanced life support systems ensuring comfort and safety throughout your voyage.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">&#128225;</div>
                <h3>Quantum Communication</h3>
                <p>Instantaneous communication with Earth using entangled particles, keeping you connected across any distance.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">&#128302;</div>
                <h3>AI Companions</h3>
                <p>Intelligent AI assistants trained in xenobiology, astrophysics, and emergency protocols to guide your expedition.</p>
            </div>
            <div class="feature-card fade-in">
                <div class="feature-icon">&#127776;</div>
                <h3>Celestial Mapping</h3>
                <p>Real-time mapping of unexplored territories with advanced sensors detecting planets, resources, and potential hazards.</p>
            </div>
        </div>
    </section>

    <!-- Missions Section -->
    <section class="missions-section" id="missions">
        <div class="section-header fade-in">
            <h2>Active Missions</h2>
            <p>Join our ongoing expeditions to the most fascinating destinations in the known universe.</p>
            <div class="line"></div>
        </div>

        <div class="missions-grid">
            <div class="mission-card fade-in">
                <div class="mission-bg"></div>
                <div class="mini-planet"></div>
                <div class="mission-content">
                    <span class="mission-status active">Active</span>
                    <h3>Europa Deep Dive</h3>
                    <p>Explore the subsurface ocean of Jupiter's moon Europa in search of extraterrestrial life.</p>
                    <a href="#" class="mission-link">Learn More <span>&#8594;</span></a>
                </div>
            </div>
            <div class="mission-card fade-in">
                <div class="mission-bg"></div>
                <div class="mini-planet"></div>
                <div class="mission-content">
                    <span class="mission-status">Launching Soon</span>
                    <h3>Titan Colony</h3>
                    <p>Establish the first permanent human settlement on Saturn's largest moon.</p>
                    <a href="#" class="mission-link">Learn More <span>&#8594;</span></a>
                </div>
            </div>
            <div class="mission-card fade-in">
                <div class="mission-bg"></div>
                <div class="mini-planet"></div>
                <div class="mission-content">
                    <span class="mission-status">Planning</span>
                    <h3>Proxima Expedition</h3>
                    <p>The first interstellar journey to Proxima Centauri b, our closest potentially habitable exoplanet.</p>
                    <a href="#" class="mission-link">Learn More <span>&#8594;</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item fade-in">
                <div class="stat-number" data-target="156">0</div>
                <div class="stat-label">Missions Completed</div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-number" data-target="2847">0</div>
                <div class="stat-label">Crew Members</div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-number" data-target="12">0</div>
                <div class="stat-label">Planets Explored</div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-number" data-target="847">0</div>
                <div class="stat-label">Light Years Traveled</div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="section-header fade-in">
            <h2>Cosmic Gallery</h2>
            <p>Breathtaking captures from our voyages across the universe.</p>
            <div class="line"></div>
        </div>

        <div class="gallery-container">
            <div class="gallery-track">
                <div class="gallery-item"><span>Andromeda Nebula</span></div>
                <div class="gallery-item"><span>Saturn Rings</span></div>
                <div class="gallery-item"><span>Mars Sunrise</span></div>
                <div class="gallery-item"><span>Europa Surface</span></div>
                <div class="gallery-item"><span>Orion Belt</span></div>
                <div class="gallery-item"><span>Titan Lakes</span></div>
                <div class="gallery-item"><span>Andromeda Nebula</span></div>
                <div class="gallery-item"><span>Saturn Rings</span></div>
                <div class="gallery-item"><span>Mars Sunrise</span></div>
                <div class="gallery-item"><span>Europa Surface</span></div>
                <div class="gallery-item"><span>Orion Belt</span></div>
                <div class="gallery-item"><span>Titan Lakes</span></div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="section-header fade-in">
            <h2>Explorer Stories</h2>
            <p>Hear from those who have ventured beyond.</p>
            <div class="line"></div>
        </div>

        <div class="testimonials-container fade-in">
            <div class="testimonial-card">
                <p class="testimonial-text">
                    "Traveling to Europa changed my perspective on life forever. Seeing Earth as a pale blue dot
                    from 390 million miles away makes you realize how precious and fragile our home truly is."
                </p>
                <div class="testimonial-author">
                    <div class="author-avatar">DR</div>
                    <div class="author-info">
                        <h4>Dr. Elena Rodriguez</h4>
                        <p>Lead Astrobiologist, Europa Mission</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="contact">
        <div class="cta-content fade-in">
            <h2>Ready for Your Journey?</h2>
            <p>Subscribe to receive updates on upcoming missions and be the first to reserve your seat among the stars.</p>
            <form class="cta-form" onsubmit="return handleSubmit(event)">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#" class="logo">STELLAR<span>.</span></a>
                <p>Pioneering humanity's journey to the stars since 2035. We believe that the future of our species lies among the cosmos.</p>
                <div class="social-links">
                    <a href="#">&#9733;</a>
                    <a href="#">&#9790;</a>
                    <a href="#">&#9788;</a>
                    <a href="#">&#9794;</a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Explore</h4>
                <ul>
                    <li><a href="#">Our Missions</a></li>
                    <li><a href="#">Technology</a></li>
                    <li><a href="#">Destinations</a></li>
                    <li><a href="#">Research</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press Kit</a></li>
                    <li><a href="#">Partners</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Support</h4>
                <ul>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Training</a></li>
                    <li><a href="#">Safety</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Stellar Voyages. All rights reserved.</p>
            <div>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Settings</a>
            </div>
        </div>
    </footer>

    <script>
        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const nav = document.getElementById('nav');
        menuToggle.addEventListener('click', () => {
            nav.classList.toggle('active');
        });

        // Close menu on link click
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('active');
            });
        });

        // Scroll animations
        const fadeElements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        fadeElements.forEach(el => observer.observe(el));

        // Counter animation
        const statNumbers = document.querySelectorAll('.stat-number');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.getAttribute('data-target'));
                    animateCounter(entry.target, target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(num => counterObserver.observe(num));

        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 60;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toLocaleString();
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current).toLocaleString();
                }
            }, 30);
        }

        // Form submission
        function handleSubmit(e) {
            e.preventDefault();
            const email = e.target.querySelector('input').value;
            alert('Thank you for subscribing! You will receive updates at: ' + email);
            e.target.reset();
            return false;
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Parallax effect for planet
        window.addEventListener('scroll', () => {
            const planet = document.querySelector('.planet');
            const scrolled = window.scrollY;
            if (scrolled < window.innerHeight) {
                planet.style.transform = `translateY(calc(-50% + ${scrolled * 0.3}px))`;
            }
        });
    </script>
</body>
</html>
