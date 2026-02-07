# Git Commands for Your Project

## Initial Setup (Run these commands in order)

```bash
# 1. Add all files to staging
git add .

# 2. Make initial commit
git commit -m "Initial commit: Complete Student Result Management System

Features:
- Student portal with result checking
- Complete admin dashboard with CRUD operations
- Students, Results, Subjects, Sessions management
- Responsive design with modern UI
- Security features and validation
- Print/download functionality
- Real-time notifications
- Cache-busting for JavaScript updates"

# 3. Create main branch (if needed)
git branch -M main

# 4. Add remote repository (replace with your GitHub repo URL)
git remote add origin https://github.com/yourusername/student-result-system.git

# 5. Push to GitHub
git push -u origin main
```

## Daily Git Workflow

### Before Making Changes
```bash
# Check current status
git status

# Pull latest changes (if working with others)
git pull origin main
```

### After Making Changes
```bash
# See what changed
git status
git diff

# Add specific files
git add filename.php
# OR add all changes
git add .

# Commit with descriptive message
git commit -m "Add feature: Description of what you changed"

# Push to remote
git push origin main
```

## Useful Git Commands

### Checking History
```bash
# View commit history
git log --oneline

# View changes in last commit
git show

# View changes between commits
git diff HEAD~1 HEAD
```

### Branch Management
```bash
# Create new branch for feature
git checkout -b feature/new-feature

# Switch between branches
git checkout main
git checkout feature/new-feature

# Merge feature branch to main
git checkout main
git merge feature/new-feature

# Delete branch after merge
git branch -d feature/new-feature
```

### Undoing Changes
```bash
# Undo changes to specific file (before commit)
git checkout -- filename.php

# Undo last commit (keep changes)
git reset --soft HEAD~1

# Undo last commit (discard changes)
git reset --hard HEAD~1

# Revert a commit (safe for shared repos)
git revert commit-hash
```

### Remote Management
```bash
# View remotes
git remote -v

# Add remote
git remote add origin https://github.com/username/repo.git

# Change remote URL
git remote set-url origin https://github.com/username/new-repo.git

# Remove remote
git remote remove origin
```

## Recommended Commit Messages

### Format
```
Type: Brief description

Detailed explanation if needed
- List of changes
- Why the change was made
```

### Examples
```bash
# Feature additions
git commit -m "feat: Add student edit functionality with modal form"

# Bug fixes
git commit -m "fix: Resolve JavaScript cache issues with version parameters"

# UI improvements
git commit -m "style: Improve form spacing and responsive design"

# Documentation
git commit -m "docs: Update README with complete setup instructions"

# Configuration
git commit -m "config: Add database sample configuration file"

# Refactoring
git commit -m "refactor: Reorganize CSS files for better maintainability"
```

## GitHub Repository Setup

### 1. Create Repository on GitHub
1. Go to GitHub.com
2. Click "New repository"
3. Name: `student-result-management-system`
4. Description: "Complete student result management system with admin dashboard"
5. Make it Public or Private
6. Don't initialize with README (you already have one)
7. Click "Create repository"

### 2. Connect Local to GitHub
```bash
# Add the remote (replace with your actual URL)
git remote add origin https://github.com/yourusername/student-result-management-system.git

# Push your code
git push -u origin main
```

### 3. Repository Settings
- Add topics: `php`, `mysql`, `student-management`, `result-system`, `admin-dashboard`
- Add description
- Add website URL if deployed
- Enable Issues for bug tracking
- Enable Wiki for documentation

## Collaboration Workflow

### If Working with Others
```bash
# Always pull before starting work
git pull origin main

# Create feature branch
git checkout -b feature/your-feature

# Make changes and commit
git add .
git commit -m "feat: Your feature description"

# Push feature branch
git push origin feature/your-feature

# Create Pull Request on GitHub
# After review and merge, clean up
git checkout main
git pull origin main
git branch -d feature/your-feature
```

## Backup Strategy

### Local Backup
```bash
# Create backup branch
git checkout -b backup/$(date +%Y%m%d)
git push origin backup/$(date +%Y%m%d)
```

### Tag Releases
```bash
# Create version tag
git tag -a v1.0 -m "Version 1.0: Initial release"
git push origin v1.0

# List tags
git tag -l

# Checkout specific version
git checkout v1.0
```

## .gitignore Best Practices

Your `.gitignore` already includes:
- Database configuration files
- IDE files
- OS generated files
- Log files
- Temporary files
- Sensitive information

### Adding to .gitignore
```bash
# Add new patterns
echo "new-folder/" >> .gitignore
echo "*.backup" >> .gitignore

# Commit gitignore changes
git add .gitignore
git commit -m "config: Update gitignore patterns"
```

## Quick Reference

### Most Used Commands
```bash
git status          # Check status
git add .           # Stage all changes
git commit -m "msg" # Commit with message
git push            # Push to remote
git pull            # Pull from remote
git log --oneline   # View history
```

### Emergency Commands
```bash
# Undo last commit (keep changes)
git reset --soft HEAD~1

# Discard all local changes
git reset --hard HEAD

# Force push (use carefully!)
git push --force-with-lease
```

---

**Next Steps:**
1. Run the initial setup commands above
2. Create GitHub repository
3. Push your code
4. Start using the daily workflow for future changes