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
                'image' => 'assets/images/ChatGPT Image Jun 21, 2026, 08_17_09 PM.png',
                'role' => 'Web Developer and Web Dsigner',
                'course' => 'BS Information Systems',
                'school' => 'City College of Calapan',
                'year' => '3rd Year College',
                'location' => 'Bucayao, Calapan City, Oriental Mindoro',
                'email' => 'jvcaraig28@gmail.com',
                'phone' => '+639952257299',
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
                    ['name' => 'CSS NCII', 'issuer' => 'Sample Training Organization', 'date' => 'September 2025', 'file' => ''],
                    ['name' => 'Java Programming', 'issuer' => 'Sample Training Organization', 'date' => 'May 2026', 'file' => ''],
                ],
                'achievements' => ['Completed sample academic web development projects', 'Participated in classroom technology activities'],
            ],
            2 => [
                'id' => 2,
                'name' => 'Ylagan, Sandrine B.',
                'initials' => 'SY',
                'image' => 'assets/images/3e40a31c-6e66-4ec2-be9f-d360236dbf1e.jpg',
                'role' => 'Technical Writter',
                'course' => 'BS Information Systems',
                'school' => 'City College of Calapan',
                'year' => '3rd Year College',
                'location' => 'Comunal Calapan City, Oriental Mindoro',
                'email' => 'sylagan@gmail.com',
                'phone' => '+63 945 462 6709',
                'facebook' => 'https://web.facebook.com/drine.ylagan',
                'github' => 'https://github.com/Sandeng27',
                'bio' => 'A passionate Information Systems student interested in technical writing, documentation, and creating clear instructional content. This sample biography is provided as a guide and can be edited anytime.',
                'education' => [
                    ['level' => 'College', 'school' => 'City College of Calapan', 'detail' => 'BS Information Systems • 3rd Year'],
                    ['level' => 'Senior High School', 'school' => 'Sample Senior High School', 'detail' => 'Academic Track'],
                ],
                'skills' => ['Canva', 'Wireframing', 'Prototyping', 'Bootstrap', 'HTML', 'Communication'],
                'certificates' => [
                    ['name' => 'NCII CSS', 'issuer' => 'Computer Systems Servicing', 'date' => 'September 2025', 'file' => ''],
                    ['name' => 'Graphic Design Essentials', 'issuer' => 'Sample Training Organization', 'date' => 'July 2025', 'file' => ''],
                ],
                'achievements' => ['Designed sample academic interface prototypes', 'Recognized for creative contribution in a group activity'],
            ],
            3 => [
                'id' => 3,
                'name' => 'Daived Lance Garcia',
                'initials' => 'DG',
                'image' => 'assets/images/5975b609-a281-42e4-8ff7-41435e788516.jpg',
                'role' => 'Database Administrator',
                'course' => 'BS Information Systems',
                'school' => 'City College of Calapan',
                'year' => '3rd Year College',
                'location' => 'Puerto Galera, Oriental Mindoro',
                'email' => 'daivedgarcia6@gmail.com',
                'phone' => '+639558776091',
                'facebook' => 'https://web.facebook.com/lance.zuu',
                'github' => 'https://github.com/lancezu',
                'bio' => 'An aspiring IT professional interested in database design, data organization, and system analysis.',
                'education' => [
                    ['level' => 'College', 'school' => 'City College of Calapan', 'detail' => 'BS Information Systems • 3rd Year'],
                    ['level' => 'Senior High School', 'school' => 'Sample Senior High School', 'detail' => 'Information and Communications Technology (ICT)'],
                ],
                'skills' => ['MySQL', 'SQL', 'PHP', 'System Analysis', 'Web Design', 'Teamwork'],
                'projects' => [
                    ['name' => 'Library Management System', 'type' => 'Database Application', 'description' => 'A sample system for managing books, borrowers, borrowing records, and returns.'],
                    ['name' => 'Barangay Records System', 'type' => 'Information System', 'description' => 'A sample records application for organizing resident information and basic reports.'],
                    ['name' => 'Appointment Scheduling System', 'type' => 'Web Application', 'description' => 'A sample scheduling tool for creating appointments and monitoring their status.'],
                ],
                'certificates' => [
                    ['name' => 'Java Programming', 'issuer' => 'Sample Learning Provider', 'date' => 'May 2026', 'file' => ''],
                    ['name' => 'Computer Systems Servicing', 'issuer' => 'Sample Training Organization', 'date' => 'September 2025', 'file' => ''],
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
