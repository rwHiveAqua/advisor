# Dead Code Removal Guide

This guide provides procedures for identifying and safely removing unused code from the Advisor project.

## Overview

Dead code refers to:
- **Unused variables**: Defined but never read
- **Commented code**: Old code left in comments
- **Unreachable code**: Code that can never execute
- **Duplicate code**: Same code in multiple places
- **Orphaned functions**: Functions defined but never called
- **Unused files**: Files that are never included/required

## Detection Methods

### Method 1: Static Analysis

#### Find Unused Variables

**Manual Search**:
```bash
# Search for variable assignments
grep -n '\$[a-zA-Z_][a-zA-Z0-9_]*\s*=' *.php

# Then manually verify each variable is used
```

**PHP Analysis Tools** (future):
- PHPStan
- Psalm
- PHP_CodeSniffer

#### Find Commented Code

```bash
# Find PHP comment blocks
grep -n '/\*\|//\|#' *.php _fun/*.php _inc/*.php

# Review each to determine if it's dead code or documentation
```

### Method 2: Code Review Checklist

Review each file for:

#### Unused Variables
- [ ] Variables assigned but never referenced
- [ ] Loop variables not used in loop body
- [ ] Function parameters never used
- [ ] Global variables imported but unused

#### Commented Code
- [ ] Large blocks of commented PHP code
- [ ] Old implementations left as comments
- [ ] Debug statements commented out
- [ ] TODO items that are completed

#### Unreachable Code
- [ ] Code after `return` statements
- [ ] Code in `if (false)` blocks
- [ ] Code after `exit()` or `die()`
- [ ] Dead branches in conditionals

#### Duplicate Code
- [ ] Same CSS rules in multiple files
- [ ] Identical functions in different files
- [ ] Copy-pasted code blocks
- [ ] Similar logic that could be abstracted

## Current Codebase Analysis

### login.php

**Findings**:

1. **Unused variable** (line 12):
```php
$google_redirect_uri = 'http://localhost/advisor/login.php';
// Used in line 333 href, but could be a constant
```

2. **TODO comment** (line 16):
```php
// TODO: Exchange code for access token and get user info
// For now, simulate successful login
```
**Action**: Mark for implementation, not dead code

3. **Placeholder code** (lines 17-22):
```php
// This is development simulation code
// Should be replaced with actual OAuth implementation
if (isset($_GET['code'])) {
    // TODO: Exchange code for access token and get user info
    // For now, simulate successful login
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Demo User';
    $_SESSION['user_email'] = 'demo@example.com';
    header('Location: index.php');
    exit();
}
```
**Action**: Keep for now (functional placeholder), mark for future implementation

4. **Incorrect link reference** (line 38):
```php
<link rel="stylesheet" href="_inc/style.css">
// Should be: href="_css/style.css"
```
**Action**: Fix incorrect path

### index.php

**Findings**:

1. **Inline onclick handlers**:
```html
<button class="btn">Connect</button>
<!-- No onclick, buttons are non-functional -->
```
**Action**: Note for future implementation, not dead code

2. **Unused CSS** (after extraction):
```html
<style>
    /* All these styles should move to _css/dashboard.css */
</style>
```
**Action**: Extract to CSS file

### General Issues

1. **Hardcoded values** that should be constants
2. **Inline event handlers** that could be JavaScript
3. **Mixed concerns** (HTML, CSS, PHP in same files)

## Removal Procedure

### Step 1: Backup

Always backup before removing code:

```bash
# Create git commit before cleanup
git add .
git commit -m "Backup before cleanup"

# Or create manual backup
cp -r . ../advisor_backup_$(date +%Y%m%d)
```

### Step 2: Identify Safe Removals

Mark code as safe to remove when:
- ✅ Variable assigned but never read in entire file
- ✅ Function defined but never called (check all files)
- ✅ Commented code older than 30 days (check git history)
- ✅ Duplicate code with no behavioral differences
- ✅ Debug code (console.log, var_dump, print_r) not needed

Mark as **unsafe** (keep) when:
- ❌ TODO comments for planned features
- ❌ Commented code less than 30 days old
- ❌ Code that might be needed for debugging
- ❌ Feature flags or conditional code
- ❌ Uncertainty about usage

### Step 3: Create Removal Report

Before removing, document what will be removed:

```markdown
# Code Removal Report
Date: 2026-01-06

## Files to Modify

### login.php
- Line 38: Fix incorrect CSS path (not removal, but correction)
- No dead code found

### index.php
- Lines 18-204: Move inline CSS to _css/dashboard.css (extraction)
- No dead code found

### _fun/function_logs.php
- Currently empty, keep for future implementation

### _inc/include_log.php
- Currently empty, keep for future implementation

## Recommended Actions

1. Fix login.php CSS path
2. Extract inline CSS from both files
3. Implement TODO items or remove if abandoned
4. Add function implementations

## Not Removing

- TODO comments (feature planning)
- Placeholder OAuth code (functional development code)
- Empty function files (will be populated)
```

### Step 4: Remove Code Safely

#### Example 1: Remove Unused Variable

**Before**:
```php
<?php
$unused_var = "This is never used";
$user_name = $_SESSION['user_name'] ?? 'User';
echo $user_name;
```

**After**:
```php
<?php
$user_name = $_SESSION['user_name'] ?? 'User';
echo $user_name;
```

#### Example 2: Remove Commented Code

**Before**:
```php
// Old way of doing authentication
// if (isset($_POST['username']) && isset($_POST['password'])) {
//     // Authenticate user
//     $user = authenticate($_POST['username'], $_POST['password']);
//     if ($user) {
//         $_SESSION['user'] = $user;
//     }
// }

// New OAuth way
if (isset($_GET['code'])) {
    // Handle OAuth
}
```

**After**:
```php
<?php
// Handle OAuth authentication
if (isset($_GET['code'])) {
    // Handle OAuth
}
```

#### Example 3: Consolidate Duplicate CSS

**Before** (_css/style.css + inline styles):
```css
/* In style.css */
.btn {
    padding: 16px 42px;
    border-radius: 50px;
}

/* Inline in login.php */
<style>
.btn {
    padding: 16px 42px;
    border-radius: 50px;
    /* Exact duplicate */
}
</style>
```

**After**:
```css
/* Only in _css/style.css */
.btn {
    padding: 16px 42px;
    border-radius: 50px;
}
```

### Step 5: Test After Removal

After removing code, test:

1. **Functionality Test**
   - All pages load without errors
   - All features still work
   - No PHP errors or warnings

2. **Visual Test**
   - UI renders correctly
   - No missing styles
   - Responsive design intact

3. **Error Log Check**
   ```bash
   # Check PHP error log
   tail -f /var/log/php_errors.log

   # Check browser console
   # Open DevTools → Console → Check for errors
   ```

## Specific Removals for Advisor Project

### Category 1: Fix Incorrect References

**login.php:38**
```php
<!-- Wrong -->
<link rel="stylesheet" href="_inc/style.css">

<!-- Correct -->
<link rel="stylesheet" href="_css/style.css">
```

### Category 2: Extract Inline CSS (Not Removal, Relocation)

**index.php lines 18-204**: Move to `_css/dashboard.css`
**login.php lines 39-307**: Move to `_css/login.css`

### Category 3: TODO Items Review

**Review each TODO**:

```php
// TODO: Exchange code for access token and get user info
```
**Decision**: Keep (planned feature)

```php
// TODO: Implement actual OAuth token exchange
```
**Decision**: Keep (in progress)

### Category 4: Empty Function Files

**_fun/function_logs.php** (currently 1 line)
**Decision**: Keep, will be populated

**_inc/include_log.php** (currently 1 line)
**Decision**: Keep, will be populated

### Category 5: Development Placeholders

**Simulated OAuth** (login.php:17-22)
```php
// For now, simulate successful login
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Demo User';
```
**Decision**: Keep (functional placeholder for development)

## Common Patterns to Remove

### Pattern 1: Debug Statements

```php
// Remove these in production:
var_dump($data);
print_r($array);
echo "Debug: here";
error_log("Testing");
```

Keep during development, remove before production deployment.

### Pattern 2: Old Implementations

```php
// Old way - remove if new way is proven working
// function oldAuthenticate() { ... }

// New way
function authenticate() { ... }
```

### Pattern 3: Commented-Out Features

```php
// Removed feature - delete if not coming back
// function removedFeature() {
//     // 50 lines of code
// }
```

### Pattern 4: Copy-Paste Duplicates

```php
// File 1
function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}

// File 2 - duplicate, remove and use from File 1
function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}
```

## Safety Rules

### Always Keep:

1. **Active TODOs** - Planned features
2. **Functional placeholders** - Working development code
3. **Empty files in structure** - Will be populated
4. **Recent comments** - Less than 30 days old
5. **Error handling** - Even if rarely triggered
6. **Feature flags** - Conditional code for different environments
7. **Documentation comments** - PHPDoc, inline explanations

### Always Remove:

1. **Proven unused variables** - Never read
2. **Old commented code** - Over 90 days with no revisit
3. **Debug statements** - In production builds
4. **Duplicate code** - Exact copies
5. **Unreachable code** - After return/exit
6. **Abandoned experiments** - Confirmed not needed

### Investigate Before Removing:

1. **Unclear purpose** - Code without comments
2. **Complex logic** - Might have subtle usage
3. **Generated code** - Might be auto-recreated
4. **Third-party code** - Might be used by library
5. **Legacy compatibility** - Might be needed for old data

## Documentation of Removed Code

Keep record of removed code in case it's needed later:

```markdown
# Removed Code Archive
Date: 2026-01-06

## login.php

### Removed: Old CSS path reference
**Line**: 38
**Reason**: Incorrect path, should be _css not _inc
**Code**:
```html
<link rel="stylesheet" href="_inc/style.css">
```
**Replaced with**:
```html
<link rel="stylesheet" href="_css/style.css">
```

### Removed: Inline CSS block
**Lines**: 39-307
**Reason**: Extracted to _css/login.css for better organization
**Code**: [See _css/login.css for relocated code]
```

## Metrics to Track

After cleanup, measure:

### Code Reduction
- Total lines removed
- Files modified
- Files deleted
- Average file size reduction

### Quality Improvement
- Number of TODOs addressed
- Duplicate code instances removed
- Dead code blocks removed
- Unreachable code sections fixed

### Example Report
```
Code Cleanup Metrics
====================
Files Modified: 2 (login.php, index.php)
Lines Removed: 454 (CSS extraction)
Dead Code Removed: 0 (none found)
TODOs Reviewed: 2 (kept for future)
Incorrect References Fixed: 1 (CSS path)

Code Quality Improvement:
- Separation of concerns: Moved CSS to external files
- File size reduction: 32% average reduction in PHP files
- Maintainability: CSS now centralized and reusable
```

## Automated Tools (Future)

Consider implementing:

1. **PHP_CodeSniffer**: Detect code style issues
2. **PHPStan**: Static analysis for unused code
3. **Psalm**: Find bugs and potential issues
4. **PHPMD**: Detect messy code
5. **Coverage analysis**: Find unused functions

```bash
# Example: Install and run PHPStan
composer require --dev phpstan/phpstan
vendor/bin/phpstan analyse *.php _fun/*.php
```

## Maintenance Schedule

### Weekly
- Review new code for inline CSS
- Check for new TODO items
- Remove debug statements

### Monthly
- Scan for unused variables
- Review commented code (remove if >30 days old)
- Check for duplicate code patterns

### Quarterly
- Full dead code analysis
- Review all function files for unused functions
- Consolidate duplicate logic

## Best Practices

### DO:
✅ Backup before removing anything
✅ Document what you remove and why
✅ Test after each removal
✅ Use version control (git)
✅ Remove incrementally, not all at once
✅ Keep removal reports for reference
✅ Verify code is truly unused before removing

### DON'T:
❌ Remove code you don't understand
❌ Delete without checking all references
❌ Remove commented code less than 30 days old
❌ Delete TODO items without team discussion
❌ Remove error handling "because it never runs"
❌ Delete all at once without testing
❌ Skip documentation of removed code

## Reverting Removals

If code was removed by mistake:

```bash
# View what was removed in last commit
git show HEAD

# Restore specific file
git checkout HEAD~1 -- path/to/file.php

# Revert entire commit
git revert HEAD

# Create new branch with old code
git checkout -b restore-removed-code HEAD~1
```

## Checklist: Before Removing Code

- [ ] Code is confirmed unused in all files
- [ ] No external dependencies on this code
- [ ] Tests pass without this code
- [ ] Git backup created
- [ ] Removal documented in report
- [ ] Team notified (if applicable)
- [ ] Alternative implementation exists (if replacing)

## Checklist: After Removing Code

- [ ] All pages load without errors
- [ ] Functionality tests pass
- [ ] No PHP warnings/errors in logs
- [ ] Visual regression test passed
- [ ] Performance not degraded
- [ ] Git commit with clear message
- [ ] Update documentation (CLAUDE.md)

---

**Conclusion**: The Advisor project currently has minimal dead code. Main cleanup tasks are:
1. Extract inline CSS (relocation, not removal)
2. Fix incorrect CSS path reference
3. Populate empty function files
4. Implement TODO items

No actual dead code removal needed at this stage. Focus on **organization** rather than **deletion**.
