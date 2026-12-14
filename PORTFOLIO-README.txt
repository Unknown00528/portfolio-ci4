TEAM PORTFOLIO - CODEIGNITER 4

This project uses the existing Bootstrap/SB Admin CSS assets from the supplied CI4 project.
No database is required. Member data is stored in app/Controllers/Portfolio.php in the members() method.

ROUTES
/             Home page
/members      List of three members
/member/1     Member 1 full details only
/member/2     Member 2 full details only
/member/3     Member 3 full details only
/about        About the team
/contact      Contact page

HOW TO EDIT SAMPLE DETAILS
Open app/Controllers/Portfolio.php.
Inside members(), edit each member's:
name, role, course, school, year, location, email, phone, facebook, github,
bio, education, skills, projects, certificates, and achievements.

CERTIFICATE FILES
Certificate entries are currently sample text. To use real certificate scans:
1. Copy JPG/PNG/PDF files into public/assets/certificates/
2. Add the relative file path to the certificate's 'file' value.
3. Add a link in app/Views/portfolio/member_details.php if you want a View Certificate button.
Do not present the sample certificate entries as real credentials.

RUN
1. Extract the ZIP.
2. Open the project folder in VS Code.
3. Configure your .env baseURL if needed.
4. Run: php spark serve
5. Open http://localhost:8080

Note: The project keeps the existing CodeIgniter 4 system, vendor, and public/admin Bootstrap assets.
External Bootstrap and Font Awesome CDN links require internet access.
