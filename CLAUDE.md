# CLAUDE.md

This file provides guidance to Claude Code when working with this repository.

## Project Overview

"Stellar Voyages" - A space exploration themed single-page landing website built with PHP. Features animated backgrounds, interactive elements, and modern CSS animations.

## Technology Stack

- PHP (minimal - only used for dynamic copyright year)
- Vanilla CSS with advanced animations (keyframes, transitions, transforms)
- Vanilla JavaScript for interactivity
- Google Fonts (Orbitron, Rajdhani)

## Architecture

Single-file application (`index.php`) containing:
- Embedded CSS styles (~1100 lines)
- HTML structure with semantic sections
- Embedded JavaScript for interactions

### Page Sections
1. **Entry/Hero** - Animated stars, floating planet, main CTA
2. **Features** - 6 feature cards with hover effects
3. **Missions** - 3 mission cards (Europa, Titan, Proxima)
4. **Stats** - Animated counters (missions, crew, planets, light years)
5. **Gallery** - Auto-scrolling image gallery
6. **Testimonials** - Quote card with author
7. **CTA** - Email subscription form
8. **Footer** - Links and social icons

### JavaScript Features
- Header scroll effect (background on scroll)
- Mobile hamburger menu toggle
- Intersection Observer for fade-in animations
- Counter animation for stats
- Parallax effect on planet
- Smooth scroll for anchor links
- Form submission handler

## Running the Application

Access via Apache:
```
http://localhost/PSS_PHP/test/index.php
```

## Design System

### Colors
- Primary gradient: `#667eea` to `#764ba2`
- Background: `#0a0a1a`, `#0d0d2b`, `#1a1a3e`
- Text: `#fff`, `rgba(255,255,255,0.6-0.8)`

### Fonts
- Headings: 'Orbitron' (futuristic, geometric)
- Body: 'Rajdhani' (clean, technical)

## Potential Improvements

- Extract CSS to separate `styles.css` file
- Extract JS to separate `scripts.js` file
- Add real images to gallery
- Backend for email subscription (database/API)
- Add more testimonials with carousel
- Individual mission detail pages
