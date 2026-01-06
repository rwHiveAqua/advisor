# CSS Extraction Guide

This guide provides detailed procedures for extracting inline CSS to external files in the Advisor project.

## Overview

Inline CSS in PHP files creates maintenance issues:
- Difficult to reuse styles across pages
- Hard to debug and modify
- Increases file size and complexity
- Prevents browser caching of styles
- Mixes concerns (presentation with logic)

## Extraction Strategy

### Step 1: Audit Inline CSS

Scan each PHP file for `<style>` blocks:

```bash
# Find all files with inline styles
grep -r "<style>" *.php
```

**Current Status**:
- [login.php](login.php): ~268 lines of inline CSS
- [index.php](index.php): ~186 lines of inline CSS

### Step 2: Categorize Styles

Classify each style block:

**Global Styles** → [_css/style.css](_css/style.css)
- Already defined in main stylesheet
- Used across multiple pages
- Foundation styles (resets, typography, containers)

**Page-Specific Styles** → Create new CSS file
- Used only on one page
- Page-unique layouts
- Specific component variations

**Component Styles** → Consider creating component CSS
- Reusable UI components
- Card variations, buttons, forms
- Could be separated for modularity

### Step 3: Create Page-Specific CSS Files

#### Login Page CSS

**File**: [_css/login.css](_css/login.css)

**Contents from login.php**:
```css
/**
 * Login Page Specific Styles
 * Includes authentication page layout and components
 */

/* ============================================
   LOGIN PAGE LAYOUT
   ============================================ */

/* Page-specific body styles */
body {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}

/* Container specific to login page */
.container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 110px 42px;
    position: relative;
    z-index: 1;
}

/* ============================================
   LOGIN CARD
   ============================================ */

.login-card {
    background: #FEFBF3;
    border-radius: 4px;
    padding: 68px;
    max-width: 618px;
    margin: 0 auto;
    box-shadow:
        0 2px 4px rgba(0,0,0,0.08),
        0 8px 16px rgba(0,0,0,0.06);
    transform: rotate(-0.3deg);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
}

.login-card:hover {
    transform: rotate(0deg);
    box-shadow:
        0 4px 8px rgba(0,0,0,0.1),
        0 12px 24px rgba(0,0,0,0.08);
}

/* Paper fold effect at top */
.login-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 30px;
    background: linear-gradient(to bottom, rgba(0,0,0,0.02), transparent);
    border-radius: 4px 4px 0 0;
}

/* ============================================
   BRAND HEADER
   ============================================ */

.brand-header {
    text-align: center;
    margin-bottom: 68px;
}

.brand-logo {
    display: inline-flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 42px;
}

.brand-logo-icon {
    width: 68px;
    height: 68px;
    background: #3D5A80;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: rotate(-2deg);
    box-shadow: 0 4px 12px rgba(61, 90, 128, 0.2);
}

.brand-logo-text {
    font-size: 42px;
    font-weight: 300;
    color: #2B2D42;
    letter-spacing: -0.02em;
}

/* ============================================
   LOGIN FORM ELEMENTS
   ============================================ */

.login-title {
    font-size: 42px;
    font-weight: 300;
    color: #2B2D42;
    margin-bottom: 16px;
    letter-spacing: -0.01em;
    position: relative;
    display: inline-block;
}

/* Highlighter mark behind title */
.login-title::before {
    content: '';
    position: absolute;
    left: -8px;
    right: -8px;
    top: 50%;
    height: 45%;
    background: #FFEB3B;
    opacity: 0.3;
    z-index: -1;
    transform: rotate(-1deg);
    border-radius: 2px;
}

.login-subtitle {
    font-size: 16px;
    line-height: 1.618;
    color: rgba(43, 45, 66, 0.75);
    font-weight: 300;
    margin-bottom: 68px;
}

/* ============================================
   GOOGLE SIGNIN BUTTON
   ============================================ */

.google-btn {
    background: white;
    border: 2px solid #2E5EAA;
    border-radius: 50px;
    padding: 18px 42px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    width: 100%;
    text-decoration: none;
    color: #2E5EAA;
    transform: rotate(-0.5deg);
    box-shadow: 0 4px 12px rgba(46, 94, 170, 0.15);
    margin-bottom: 42px;
}

.google-btn:hover {
    background: #2E5EAA;
    color: white;
    transform: rotate(0deg) translateY(-2px);
    box-shadow: 0 8px 20px rgba(46, 94, 170, 0.25);
}

.google-btn:hover .google-icon path {
    fill: white;
}

.google-icon {
    width: 20px;
    height: 20px;
}

/* ============================================
   FEATURES SECTION
   ============================================ */

.features-section {
    margin-top: 68px;
    padding-top: 42px;
    border-top: 1px solid rgba(43, 45, 66, 0.1);
}

.features-title {
    font-size: 14px;
    font-weight: 600;
    color: rgba(43, 45, 66, 0.6);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 26px;
    text-align: center;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 26px;
}

.feature-card {
    background: #D4E4FF;
    padding: 20px;
    border-radius: 2px;
    transform: rotate(-1deg);
    box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.feature-card:nth-child(2) {
    transform: rotate(0.5deg);
    background: #DFFFDF;
}

.feature-card:nth-child(3) {
    transform: rotate(0.8deg);
    background: #FFE4CC;
}

.feature-card:nth-child(4) {
    transform: rotate(-0.7deg);
    background: #FFD0E0;
}

.feature-card:hover {
    transform: rotate(0deg) translateY(-4px);
    box-shadow:
        0 8px 16px rgba(0,0,0,0.12),
        0 12px 24px rgba(0,0,0,0.08);
}

.feature-icon {
    font-size: 24px;
    margin-bottom: 12px;
}

.feature-text {
    font-size: 14px;
    line-height: 1.5;
    color: rgba(43, 45, 66, 0.85);
    font-weight: 500;
}

/* ============================================
   FOOTER NOTE
   ============================================ */

.footer-note {
    text-align: center;
    margin-top: 42px;
    color: rgba(43, 45, 66, 0.5);
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.security-icon {
    width: 14px;
    height: 14px;
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

@media (max-width: 768px) {
    .container {
        padding: 68px 26px;
    }

    .login-card {
        padding: 42px 26px;
    }

    .login-title {
        font-size: 32px;
    }

    .brand-logo-text {
        font-size: 32px;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }
}
```

#### Dashboard CSS

**File**: [_css/dashboard.css](_css/dashboard.css)

**Contents from index.php**:
```css
/**
 * Dashboard Page Specific Styles
 * Main application dashboard layout and components
 */

/* ============================================
   DASHBOARD LAYOUT
   ============================================ */

/* Page-specific body styles */
body {
    background: #f5f7fa;
}

/* ============================================
   HEADER
   ============================================ */

.header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.header h1 {
    font-size: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-name {
    font-weight: 500;
}

.logout-btn {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 8px 20px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

.logout-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* ============================================
   DASHBOARD CONTAINER
   ============================================ */

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

/* ============================================
   WELCOME SECTION
   ============================================ */

.welcome {
    background: white;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.welcome h2 {
    color: #667eea;
    margin-bottom: 10px;
}

.welcome p {
    color: #666;
    line-height: 1.6;
}

/* ============================================
   DASHBOARD GRID
   ============================================ */

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

/* ============================================
   CARDS
   ============================================ */

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    cursor: pointer;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.card-icon {
    font-size: 40px;
    margin-bottom: 15px;
}

.card h3 {
    color: #333;
    margin-bottom: 10px;
    font-size: 20px;
}

.card p {
    color: #666;
    line-height: 1.5;
    font-size: 14px;
}

/* ============================================
   SECTIONS
   ============================================ */

.section {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
}

.section h3 {
    color: #667eea;
    margin-bottom: 20px;
    font-size: 22px;
}

/* ============================================
   MENTOR & HELPER LISTS
   ============================================ */

.mentor-list,
.helper-list {
    display: grid;
    gap: 15px;
}

.mentor-item,
.helper-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.mentor-avatar,
.helper-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.mentor-info,
.helper-info {
    flex: 1;
}

.mentor-name,
.helper-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 3px;
}

.mentor-specialty,
.helper-description {
    font-size: 13px;
    color: #666;
}

/* ============================================
   BUTTONS
   ============================================ */

.btn {
    background: #667eea;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.3s ease;
}

.btn:hover {
    background: #5568d3;
}
```

### Step 4: Update PHP Files

#### Update login.php

**Before**:
```php
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Advisor</title>
    <link rel="stylesheet" href="_inc/style.css">
    <style>
        /* 268 lines of inline CSS */
    </style>
</head>
```

**After**:
```php
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Advisor</title>
    <link rel="stylesheet" href="_css/style.css">
    <link rel="stylesheet" href="_css/login.css">
</head>
```

#### Update index.php

**Before**:
```php
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Personal Advisor</title>
    <style>
        /* 186 lines of inline CSS */
    </style>
</head>
```

**After**:
```php
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Personal Advisor</title>
    <link rel="stylesheet" href="_css/style.css">
    <link rel="stylesheet" href="_css/dashboard.css">
</head>
```

## CSS Organization Best Practices

### Load Order Matters

Always load CSS in this order:
1. **Reset/Base** ([_css/style.css](_css/style.css)) - Foundation styles
2. **Page-Specific** - Overrides and additions
3. **Component-Specific** - If using component architecture

```html
<!-- Correct order -->
<link rel="stylesheet" href="_css/style.css">     <!-- Global first -->
<link rel="stylesheet" href="_css/login.css">     <!-- Page-specific second -->
```

### Use CSS Variables

**Don't hardcode values**:
```css
/* ❌ Wrong */
.card {
    padding: 42px;
    color: #2B2D42;
}

/* ✅ Right */
.card {
    padding: var(--spacing-lg);
    color: var(--color-charcoal);
}
```

### Organize with Comments

Use section headers to organize CSS:
```css
/* ============================================
   SECTION NAME
   ============================================ */
```

### Avoid Duplication

Check if style already exists in [_css/style.css](_css/style.css) before adding:
- Container classes
- Typography styles
- Button variations
- Grid systems
- Utility classes

## Verification Checklist

After extraction, verify:

- [ ] All pages load without visual changes
- [ ] No 404 errors for CSS files
- [ ] Styles cascade correctly
- [ ] Hover effects still work
- [ ] Responsive design intact
- [ ] Cross-browser compatibility maintained
- [ ] Page load time not significantly increased
- [ ] No duplicate CSS rules
- [ ] CSS validates (W3C)
- [ ] All CSS variables used correctly

## Common Issues & Solutions

### Issue 1: Specificity Problems

**Problem**: Styles not applying after extraction

**Cause**: CSS specificity changed due to file order

**Solution**:
```css
/* Add specificity if needed */
.login-page .container { /* page-specific */ }
.container { /* global */ }
```

### Issue 2: Missing Variables

**Problem**: `var(--spacing-lg)` not working

**Cause**: Variables defined in different file loaded later

**Solution**: Ensure [_css/style.css](_css/style.css) loads first

### Issue 3: Override Conflicts

**Problem**: Page styles overridden by global

**Cause**: Incorrect load order or specificity

**Solution**: Load page-specific CSS after global

### Issue 4: Duplicate Selectors

**Problem**: Same class in multiple files

**Cause**: Not checking existing styles

**Solution**: Use unique page-prefixed classes or merge

## Testing Procedure

1. **Visual Regression Test**
   - Compare before/after screenshots
   - Check all breakpoints (mobile, tablet, desktop)

2. **Functional Test**
   - Test all interactive elements
   - Verify hover states
   - Check transitions and animations

3. **Performance Test**
   - Measure page load time
   - Check CSS file sizes
   - Verify browser caching

4. **Cross-browser Test**
   - Chrome, Firefox, Safari, Edge
   - Check for vendor prefix issues

## Maintenance

After extraction:
- Update [CLAUDE.md](CLAUDE.md) if structure changed
- Document new CSS files
- Add to version control
- Consider CSS minification for production
- Set up CSS linting (stylelint)

---

**Next Steps**: See [FUNCTION-ORGANIZATION-GUIDE.md](FUNCTION-ORGANIZATION-GUIDE.md) for PHP function cleanup.
