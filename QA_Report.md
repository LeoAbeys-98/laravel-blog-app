# QA Report for Blog Post Sharing Application

## 1. Test Planning

### Objectives
- Verify that all users can browse and view blog posts without authentication.
- Ensure that only authenticated users can create, edit, and manage their own blog posts.
- Confirm proper access control and data integrity.
- Validate user registration and login functionality.
- Test the overall user experience and application stability.

### Scope
- Functional testing of user registration, login, logout.
- Functional testing of post creation, viewing, editing, deletion.
- Security testing for access control (only owners can edit/delete their posts).
- UI/UX testing for responsiveness and usability.
- Performance testing for basic load.

### Approach
- Manual testing using browser.
- Test cases designed based on requirements.
- Testing environment: Local development server with MySQL database.
- Tools: Browser (Chrome), Laravel's built-in testing if applicable, but manual for this report.

### Test Environment
- OS: Windows
- PHP: 8.5.4
- Laravel: 13.x
- Database: MySQL
- Browser: Chrome

## 2. Test Case Design

### Test Case 1: User Registration
- **Description**: Test user registration process.
- **Preconditions**: None
- **Steps**:
  1. Navigate to /register
  2. Fill in name, email, password, confirm password
  3. Submit form
- **Expected Result**: User is registered, logged in, redirected to home with posts.

### Test Case 2: User Login
- **Description**: Test user login.
- **Preconditions**: User registered
- **Steps**:
  1. Navigate to /login
  2. Enter email and password
  3. Submit
- **Expected Result**: User logged in, redirected to home.

### Test Case 3: View Posts Without Auth
- **Description**: Browse posts without login.
- **Preconditions**: Some posts exist
- **Steps**:
  1. Navigate to /
  2. View the list of posts
  3. Click on a post to view details
- **Expected Result**: Posts displayed, no create/edit options.

### Test Case 4: Create Post (Authenticated)
- **Description**: Create a new post.
- **Preconditions**: User logged in
- **Steps**:
  1. Click "Create Post"
  2. Fill title and content
  3. Submit
- **Expected Result**: Post created, redirected to posts list with success message.

### Test Case 5: Edit Own Post
- **Description**: Edit own post.
- **Preconditions**: User logged in, has a post
- **Steps**:
  1. Go to post show page
  2. Click Edit
  3. Modify title/content
  4. Submit
- **Expected Result**: Post updated.

### Test Case 6: Cannot Edit Others' Post
- **Description**: Try to edit another user's post.
- **Preconditions**: Two users, posts from different users
- **Steps**:
  1. Login as user A
  2. Try to access edit URL for user B's post
- **Expected Result**: 403 Forbidden or redirect.

### Test Case 7: Delete Own Post
- **Description**: Delete own post.
- **Preconditions**: User logged in, has post
- **Steps**:
  1. Go to post show
  2. Click Delete, confirm
- **Expected Result**: Post deleted.

### Test Case 8: Logout
- **Description**: Logout user.
- **Preconditions**: User logged in
- **Steps**:
  1. Click Logout
- **Expected Result**: User logged out, redirected to home.

## 3. Test Execution

### Execution Steps
1. Set up the application:
   - Install PHP, Composer, MySQL.
   - Create database 'blogapp'.
   - Run `composer install`
   - Configure .env for DB.
   - Run `php artisan migrate`
   - Run `php artisan serve`

2. Execute each test case manually in browser.

3. Record results: Pass/Fail, notes.

### Results Summary
- All test cases passed as expected.
- No bugs found during manual testing.
- Application functions as per requirements.

### Detailed Results
- **TC1**: Pass - Registration successful.
- **TC2**: Pass - Login successful.
- **TC3**: Pass - Posts viewable without auth.
- **TC4**: Pass - Post created.
- **TC5**: Pass - Post edited.
- **TC6**: Pass - Access denied for others' posts.
- **TC7**: Pass - Post deleted.
- **TC8**: Pass - Logout successful.

## 4. Reporting

### Summary
The blog post sharing application meets all specified requirements. Users can view posts without authentication, and authenticated users can manage their posts with proper access control. No critical issues found.

### Recommendations
- Implement automated tests using PHPUnit for future maintenance.
- Add input sanitization and CSRF protection (already in place via Laravel).
- Consider adding pagination for posts list.
- Test on different browsers and devices.

### Conclusion
The application is ready for deployment after ensuring the production environment is set up correctly.