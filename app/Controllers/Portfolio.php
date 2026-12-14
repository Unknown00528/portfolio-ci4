<?php

namespace App\Controllers;

class Portfolio extends BaseController
{
    private function getMembers(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'John Venson Caraig',
                'initials' => 'JC',
                'image' => 'assets/images/member1.jpg',
                'role' => 'Web Developer and Web Dsigner',
                'course' => 'BS Information Systems',
                'school' => 'City College of Calapan',
                'year' => '3rd Year College',
                'location' => 'Bucayao, Calapan City, Oriental Mindoro',
                'email' => 'jvcaraig28@gmail.com',
                'phone' => '+63 9952257299',
                'facebook' => 'https://facebook.com/johnvenson.caraig.9/',
                'github' => 'https://github.com/Unknown00528',
                'bio' => 'A motivated Information Systems student interested in web development, interface design, and building useful digital solutions.',
                'education' => [
                    ['level' => 'College', 'school' => 'City College of Calapan', 'detail' => 'BS Information Systems • 3rd Year'],
                    ['level' => 'Senior High School', 'school' => 'Sample Senior High School', 'detail' => 'Information and Communications Technology (ICT)'],
                ],
                'skills' => ['HTML5', 'CSS3', 'Bootstrap', 'JavaScript', 'PHP', 'MySQL', 'Problem Solving'],
                'projects' => [
                    ['name' => 'Student Information System', 'type' => 'Web Application', 'description' => 'A sample system for managing student profiles, records, and basic reports.'],
                    ['name' => 'Personal Portfolio Website', 'type' => 'Web Design', 'description' => 'A responsive portfolio website presenting personal information, skills, and sample works.'],
                    ['name' => 'Inventory Management System', 'type' => 'CRUD System', 'description' => 'A sample application for recording products, stock-in, stock-out, and inventory levels.'],
                ],
                'certificates' => [
                    ['name' => 'Introduction to Web Development', 'issuer' => 'Sample Learning Provider', 'date' => 'March 2025', 'file' => ''],
                    ['name' => 'Basic Computer Systems and Networking', 'issuer' => 'Sample Training Organization', 'date' => 'August 2025', 'file' => ''],
                ],
                'achievements' => ['Completed sample academic web development projects', 'Participated in classroom technology activities'],
            ],
            2 => [
                'id' => 2,
                'name' => 'Bianca Mae Reyes',
                'initials' => 'BR',
                'image' => 'assets/images/member2.jpg',
                'role' => 'UI/UX Designer',
                'course' => 'BS Information Systems',
                'school' => 'City College of Calapan',
                'year' => '3rd Year College',
                'location' => 'Naujan, Oriental Mindoro',
                'email' => 'bianca.reyes@example.com',
                'phone' => '+63 923 456 7890',
                'facebook' => 'https://facebook.com/',
                'github' => 'https://github.com/',
                'bio' => 'A creative Information Systems student who enjoys designing clean, accessible, and user-friendly interfaces. This sample biography is editable and should be replaced with the member’s real story.',
                'education' => [
                    ['level' => 'College', 'school' => 'City College of Calapan', 'detail' => 'BS Information Systems • 3rd Year'],
                    ['level' => 'Senior High School', 'school' => 'Sample Senior High School', 'detail' => 'Academic Track'],
                ],
                'skills' => ['Figma', 'Canva', 'Wireframing', 'Prototyping', 'Bootstrap', 'HTML', 'Communication'],
                'projects' => [
                    ['name' => 'Mobile App Interface Prototype', 'type' => 'UI/UX Design', 'description' => 'A sample mobile interface prototype with user flow, wireframes, and screen designs.'],
                    ['name' => 'Online Food Ordering UI', 'type' => 'Web Interface', 'description' => 'A sample ordering interface focused on clear navigation and a simple checkout flow.'],
                    ['name' => 'Event Registration Website', 'type' => 'Web Design', 'description' => 'A responsive event registration page with event details and participant form layout.'],
                ],
                'certificates' => [
                    ['name' => 'Fundamentals of User Experience (UX)', 'issuer' => 'Sample Learning Provider', 'date' => 'February 2025', 'file' => ''],
                    ['name' => 'Graphic Design Essentials', 'issuer' => 'Sample Training Organization', 'date' => 'July 2025', 'file' => ''],
                ],
                'achievements' => ['Designed sample academic interface prototypes', 'Recognized for creative contribution in a group activity'],
            ],
            3 => [
                'id' => 3,
                'name' => 'Christian Paolo Dela Cruz',
                'initials' => 'CD',
                'image' => 'assets/images/member3.jpg',
                'role' => 'Database Administrator',
                'course' => 'BS Information Systems',
                'school' => 'City College of Calapan',
                'year' => '3rd Year College',
                'location' => 'San Teodoro, Oriental Mindoro',
                'email' => 'christian.delacruz@example.com',
                'phone' => '+63 934 567 8901',
                'facebook' => 'https://facebook.com/',
                'github' => 'https://github.com/',
                'bio' => 'An aspiring IT professional interested in database design, data organization, and system analysis. This sample biography is provided as a guide and can be edited anytime.',
                'education' => [
                    ['level' => 'College', 'school' => 'City College of Calapan', 'detail' => 'BS Information Systems • 3rd Year'],
                    ['level' => 'Senior High School', 'school' => 'Sample Senior High School', 'detail' => 'Information and Communications Technology (ICT)'],
                ],
                'skills' => ['MySQL', 'Database Design', 'SQL', 'PHP', 'System Analysis', 'Documentation', 'Teamwork'],
                'projects' => [
                    ['name' => 'Library Management System', 'type' => 'Database Application', 'description' => 'A sample system for managing books, borrowers, borrowing records, and returns.'],
                    ['name' => 'Barangay Records System', 'type' => 'Information System', 'description' => 'A sample records application for organizing resident information and basic reports.'],
                    ['name' => 'Appointment Scheduling System', 'type' => 'Web Application', 'description' => 'A sample scheduling tool for creating appointments and monitoring their status.'],
                ],
                'certificates' => [
                    ['name' => 'SQL and Relational Database Basics', 'issuer' => 'Sample Learning Provider', 'date' => 'April 2025', 'file' => ''],
                    ['name' => 'Cybersecurity Awareness', 'issuer' => 'Sample Training Organization', 'date' => 'September 2025', 'file' => ''],
                ],
                'achievements' => ['Created sample database designs for academic activities', 'Completed introductory SQL exercises'],
            ],
        ];
    }

    public function index()
    {
        return view('portfolio/index', ['members' => $this->getMembers()]);
    }

    public function members()
    {
        return view('portfolio/members', ['members' => $this->getMembers()]);
    }

    public function detail($id)
    {
        $members = $this->getMembers();
        $id = (int) $id;

        if (! isset($members[$id])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Member not found.');
        }

        return view('portfolio/member_details', ['member' => $members[$id]]);
    }

    public function about()
    {
        return view('portfolio/about');
    }

    public function contact()
    {
        return view('portfolio/contact');
    }
}
