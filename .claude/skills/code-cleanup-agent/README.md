# Code Cleanup Agent

A comprehensive skill for organizing and cleaning up the Advisor codebase by extracting inline CSS, organizing PHP functions, and removing unused code.

## Quick Start

**Invoke the skill**:
```bash
# In Claude Code
/code-cleanup-agent
```

**Common commands**:
- "Run full code cleanup"
- "Extract all CSS to external files"
- "Organize PHP functions"
- "Remove unused code"
- "Audit the codebase for cleanup opportunities"

## What This Skill Does

The Code Cleanup Agent helps maintain a clean, organized codebase by:

1. **CSS Extraction**: Moves inline `<style>` blocks to external CSS files
2. **Function Organization**: Relocates PHP functions to the `_fun/` directory
3. **Dead Code Removal**: Identifies and removes unused code
4. **Code Standardization**: Ensures consistent coding standards

## Documentation

### Core Guides

1. **[SKILL.md](SKILL.md)** - Main skill documentation with complete workflow
2. **[CSS-EXTRACTION-GUIDE.md](CSS-EXTRACTION-GUIDE.md)** - Detailed CSS cleanup procedures
3. **[FUNCTION-ORGANIZATION-GUIDE.md](FUNCTION-ORGANIZATION-GUIDE.md)** - PHP function organization
4. **[DEAD-CODE-REMOVAL-GUIDE.md](DEAD-CODE-REMOVAL-GUIDE.md)** - Safe code removal procedures

### Quick Reference

**Project Structure**:
```
advisor/
├── _css/           # All CSS files (target for inline CSS)
├── _fun/           # All PHP functions (target for loose functions)
├── _inc/           # Include files
├── index.php       # Main app (cleanup target)
└── login.php       # Login page (cleanup target)
```

## Current Status

### Files Needing Cleanup

#### login.php
- ✅ **Issue**: ~268 lines of inline CSS
- 📋 **Action**: Extract to `_css/login.css`
- 🔧 **Fix**: Incorrect CSS path reference (line 38)

#### index.php
- ✅ **Issue**: ~186 lines of inline CSS
- 📋 **Action**: Extract to `_css/dashboard.css`

#### Overall
- ✅ **Issue**: Functions mixed with display code
- 📋 **Action**: Extract to appropriate `_fun/` files

### Cleanup Priority

**High Priority**:
1. Extract inline CSS from both PHP files
2. Fix incorrect CSS path in login.php
3. Create page-specific CSS files

**Medium Priority**:
4. Organize functions into `_fun/` directory
5. Implement empty function files
6. Standardize code formatting

**Low Priority**:
7. Review TODO comments
8. Add function documentation
9. Implement autoloader

## Usage Examples

### Example 1: Full Cleanup

**User**: "Run full code cleanup"

**Agent will**:
1. Scan all PHP files for inline CSS
2. Create `_css/login.css` and `_css/dashboard.css`
3. Move styles to appropriate files
4. Update PHP files with `<link>` tags
5. Scan for loose functions
6. Move functions to `_fun/` files
7. Generate cleanup report
8. Ask for review before proceeding

### Example 2: CSS Only

**User**: "Extract CSS from login.php"

**Agent will**:
1. Analyze inline `<style>` in login.php
2. Create `_css/login.css`
3. Move all styles preserving structure
4. Update login.php with proper `<link>` tag
5. Test that styles still apply
6. Generate report

### Example 3: Function Organization

**User**: "Move all functions to _fun directory"

**Agent will**:
1. Identify all function definitions in PHP files
2. Categorize by purpose
3. Create necessary function files in `_fun/`
4. Move functions with documentation
5. Add `require_once` statements
6. Test that functions still work
7. Generate report

## Cleanup Workflow

```
┌─────────────────────────────────────────────┐
│ 1. ANALYZE                                  │
│    - Scan for inline CSS                   │
│    - Find loose functions                  │
│    - Identify dead code                    │
└──────────────────┬──────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────┐
│ 2. PLAN                                     │
│    - Categorize styles (global vs page)    │
│    - Group functions by purpose            │
│    - Mark safe removals                    │
└──────────────────┬──────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────┐
│ 3. BACKUP                                   │
│    - Create git commit                     │
│    - Document current state                │
└──────────────────┬──────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────┐
│ 4. EXECUTE                                  │
│    - Create new CSS files                  │
│    - Extract inline styles                 │
│    - Move functions                        │
│    - Update includes                       │
└──────────────────┬──────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────┐
│ 5. TEST                                     │
│    - Verify pages load                     │
│    - Check styles render                   │
│    - Test functions work                   │
└──────────────────┬──────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────┐
│ 6. REPORT                                   │
│    - Generate cleanup report               │
│    - Document changes                      │
│    - List recommendations                  │
└─────────────────────────────────────────────┘
```

## Safety Features

### Before Cleanup
- ✅ Backup code (git commit or manual)
- ✅ Analyze dependencies
- ✅ Map function usage
- ✅ Identify global vs page-specific styles

### During Cleanup
- ✅ Incremental changes
- ✅ Preserve functionality
- ✅ Keep meaningful comments
- ✅ Document all changes

### After Cleanup
- ✅ Functionality tests
- ✅ Style verification
- ✅ Cross-browser check
- ✅ Performance audit

## Quality Checklist

After cleanup is complete, verify:

### CSS
- [ ] No inline `<style>` tags remain
- [ ] All page-specific CSS in dedicated files
- [ ] Global styles use CSS variables
- [ ] No duplicate CSS rules
- [ ] Proper CSS organization
- [ ] All styles load correctly

### PHP
- [ ] All functions in `_fun/` directory
- [ ] Functions properly categorized
- [ ] All functions documented
- [ ] No duplicate functions
- [ ] Proper `require_once` statements
- [ ] No unused variables

### General
- [ ] Consistent indentation
- [ ] Proper file headers
- [ ] No commented-out code blocks
- [ ] Clear separation of concerns
- [ ] All pages load without errors
- [ ] No console errors
- [ ] Tests pass

## Expected Results

### Before Cleanup
```
login.php (410 lines)
├── PHP: 142 lines
├── HTML: 100 lines
└── CSS: 268 lines (inline)

index.php (322 lines)
├── PHP: 11 lines
├── HTML: 125 lines
└── CSS: 186 lines (inline)
```

### After Cleanup
```
login.php (145 lines)
├── PHP: 20 lines (includes function calls)
├── HTML: 125 lines
└── Links: 2 CSS files

_css/login.css (268 lines)
└── All login-specific styles

index.php (140 lines)
├── PHP: 15 lines (includes function calls)
├── HTML: 125 lines
└── Links: 2 CSS files

_css/dashboard.css (186 lines)
└── All dashboard-specific styles

_fun/function_auth.php
└── Authentication functions

_fun/function_ui.php
└── UI helper functions

_fun/function_logs.php
└── Logging functions
```

### Metrics
- **File size reduction**: ~32% in PHP files
- **Code separation**: 100% CSS externalized
- **Reusability**: Functions can be shared across pages
- **Maintainability**: Easier to find and update styles
- **Performance**: Better browser caching of CSS

## Integration with Project

This skill integrates with the Advisor project structure defined in [CLAUDE.md](../../CLAUDE.md):

- Respects existing `_css/`, `_fun/`, `_inc/` directories
- Follows established naming conventions
- Maintains project architecture
- Compatible with other skills (steve-blank-adviser, lean-startup, etc.)

## Common Issues & Solutions

### Issue: Styles not loading after extraction
**Solution**: Check CSS file paths and load order. Ensure `_css/style.css` loads before page-specific CSS.

### Issue: Functions not found after moving
**Solution**: Verify `require_once` statements are added before function calls.

### Issue: CSS specificity problems
**Solution**: Page-specific CSS should load after global CSS to maintain override capability.

### Issue: Duplicate styles in multiple files
**Solution**: Extract common styles to `_css/style.css`, keep page-specific in page CSS files.

## Best Practices

### DO:
✅ Backup before any cleanup operation
✅ Test after each major change
✅ Use CSS variables from style.css
✅ Document all functions with PHPDoc
✅ Keep page-specific CSS in dedicated files
✅ Follow established project structure
✅ Generate reports for all cleanups

### DON'T:
❌ Delete code without analyzing usage
❌ Break existing functionality
❌ Mix page-specific and global styles
❌ Remove TODO comments without asking
❌ Skip testing after changes
❌ Ignore project conventions
❌ Make all changes at once

## Contributing

When improving this skill:

1. Update relevant guide files
2. Test cleanup procedures thoroughly
3. Document new patterns discovered
4. Add examples to guides
5. Update this README

## Support

For issues or questions about the cleanup agent:

1. Check the relevant guide file first
2. Review examples in SKILL.md
3. Ask Claude Code for help with specific cleanup tasks

## Version History

**v1.0** (2026-01-06)
- Initial cleanup agent skill created
- CSS extraction guide
- Function organization guide
- Dead code removal guide
- Complete documentation

## Next Steps

1. Run initial cleanup on login.php and index.php
2. Extract all inline CSS to dedicated files
3. Organize functions into _fun/ directory
4. Populate empty function files with implementations
5. Implement TODO items or remove if abandoned
6. Set up automated cleanup checks (future)

---

**Ready to clean up the codebase? Just say:** "Run full code cleanup" or "Extract CSS to external files"
