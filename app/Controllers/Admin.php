<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function index(){

    $employees = [
    [
        'name' => 'Tiger Nixon',
        'position' => 'System Architect',
        'office' => 'Edinburgh',
        'age' => 61,
        'start_date' => '2011/04/25',
        'salary' => '$320,800'
    ],
    [
        'name' => 'Garrett Winters',
        'position' => 'Accountant',
        'office' => 'Tokyo',
        'age' => 63,
        'start_date' => '2011/07/25',
        'salary' => '$170,750'
    ],
    [
        'name' => 'Ashton Cox',
        'position' => 'Junior Technical Author',
        'office' => 'San Francisco',
        'age' => 66,
        'start_date' => '2009/01/12',
        'salary' => '$86,000'
    ],
    [
        'name' => 'Cedric Kelly',
        'position' => 'Senior Javascript Developer',
        'office' => 'Edinburgh',
        'age' => 22,
        'start_date' => '2012/03/29',
        'salary' => '$433,060'
    ],
    [
        'name' => 'Airi Satou',
        'position' => 'Accountant',
        'office' => 'Tokyo',
        'age' => 33,
        'start_date' => '2008/11/28',
        'salary' => '$162,700'
    ],
    [
        'name' => 'Brielle Williamson',
        'position' => 'Integration Specialist',
        'office' => 'New York',
        'age' => 61,
        'start_date' => '2012/12/02',
        'salary' => '$372,000'
    ],
    [
        'name' => 'Herrod Chandler',
        'position' => 'Sales Assistant',
        'office' => 'San Francisco',
        'age' => 59,
        'start_date' => '2012/08/06',
        'salary' => '$137,500'
    ],
    [
        'name' => 'Rhona Davidson',
        'position' => 'Integration Specialist',
        'office' => 'Tokyo',
        'age' => 55,
        'start_date' => '2010/10/14',
        'salary' => '$327,900'
    ],
    [
        'name' => 'Colleen Hurst',
        'position' => 'Javascript Developer',
        'office' => 'San Francisco',
        'age' => 39,
        'start_date' => '2009/09/15',
        'salary' => '$205,500'
    ],
    [
        'name' => 'Sonya Frost',
        'position' => 'Software Engineer',
        'office' => 'Edinburgh',
        'age' => 23,
        'start_date' => '2008/12/13',
        'salary' => '$103,600'
    ],
    // Continue the same structure for the remaining employees. 
    ];

    $data = [
      'title' => 'this is for emp dashboard',
      'employees' => $employees
    ];

    return view('index', $data);
    }
}

