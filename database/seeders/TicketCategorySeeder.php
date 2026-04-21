<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Ticket\Models\TicketCategory;
use Modules\Department\Models\Department;

class TicketCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            // IT Department Categories (ID: 1)
            [
                'name' => 'Hardware Issue',
                'description' => 'Computer hardware problems and failures',
                'department_id' => 1, // IT Department
                'is_active' => true,
            ],
            [
                'name' => 'Software Issue',
                'description' => 'Software installation and configuration problems',
                'department_id' => 1, // IT Department
                'is_active' => true,
            ],
            [
                'name' => 'Network Issue',
                'description' => 'Network connectivity and access problems',
                'department_id' => 1, // IT Department
                'is_active' => true,
            ],
            [
                'name' => 'Account Access',
                'description' => 'User account and login problems',
                'department_id' => 1, // IT Department
                'is_active' => true,
            ],
            [
                'name' => 'Email Services',
                'description' => 'Email configuration and access issues',
                'department_id' => 1, // IT Department
                'is_active' => true,
            ],
            [
                'name' => 'Printing Services',
                'description' => 'Printer setup and printing problems',
                'department_id' => 1, // IT Department
                'is_active' => true,
            ],

            // Registry Department Categories (ID: 2)
            [
                'name' => 'Student Records',
                'description' => 'Transcripts, certificates, and academic record requests',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Course Registration',
                'description' => 'Course registration, enrollment, and schedule changes',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Graduation Services',
                'description' => 'Degree applications, graduation clearance, and commencement',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Transcript Request',
                'description' => 'Official transcript requests and verification',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Certificate Issuance',
                'description' => 'Various certificates and completion documents',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'ID Card Services',
                'description' => 'Student and staff ID card issuance and renewal',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Academic Verification',
                'description' => 'Enrollment verification and degree confirmation letters',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Transfer Credits',
                'description' => 'Credit transfer evaluations and processing',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Document Requests',
                'description' => 'Various official document requests and certifications',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],
            [
                'name' => 'Grade Reports',
                'description' => 'Grade report requests and academic standing inquiries',
                'department_id' => 2, // Registry
                'is_active' => true,
            ],

            // Finance Department Categories (ID: 3)
            [
                'name' => 'Tuition Payment',
                'description' => 'Tuition fee payment and billing issues',
                'department_id' => 3, // Finance
                'is_active' => true,
            ],
            [
                'name' => 'Scholarship Inquiry',
                'description' => 'Scholarship applications and financial aid questions',
                'department_id' => 3, // Finance
                'is_active' => true,
            ],
            [
                'name' => 'Student Account',
                'description' => 'Student account balance and payment history',
                'department_id' => 3, // Finance
                'is_active' => true,
            ],
            [
                'name' => 'Refund Request',
                'description' => 'Fee refunds and overpayment processing',
                'department_id' => 3, // Finance
                'is_active' => true,
            ],
            [
                'name' => 'Financial Aid',
                'description' => 'Financial aid applications and disbursement',
                'department_id' => 3, // Finance
                'is_active' => true,
            ],
            [
                'name' => 'Invoice Request',
                'description' => 'Invoice generation and payment receipts',
                'department_id' => 3, // Finance
                'is_active' => true,
            ],

            // Facilities Department Categories (ID: 4)
            [
                'name' => 'Maintenance Request',
                'description' => 'Building and facility maintenance issues',
                'department_id' => 4, // Facilities
                'is_active' => true,
            ],
            [
                'name' => 'Classroom Issues',
                'description' => 'Classroom equipment and environment problems',
                'department_id' => 4, // Facilities
                'is_active' => true,
            ],
            [
                'name' => 'Cleaning Services',
                'description' => 'Cleaning and sanitation requests',
                'department_id' => 4, // Facilities
                'is_active' => true,
            ],
            [
                'name' => 'Security Services',
                'description' => 'Campus security and safety concerns',
                'department_id' => 4, // Facilities
                'is_active' => true,
            ],
            [
                'name' => 'Equipment Rental',
                'description' => 'Audiovisual and equipment rental services',
                'department_id' => 4, // Facilities
                'is_active' => true,
            ],
            [
                'name' => 'Space Reservation',
                'description' => 'Room and facility booking requests',
                'department_id' => 4, // Facilities
                'is_active' => true,
            ],

            // Human Resources Categories (ID: 6)
            [
                'name' => 'HR Inquiry',
                'description' => 'Human resources related questions',
                'department_id' => 6, // Human Resources
                'is_active' => true,
            ],
            [
                'name' => 'Payroll Issue',
                'description' => 'Salary and payment related problems',
                'department_id' => 6, // Human Resources
                'is_active' => true,
            ],
            [
                'name' => 'Employee Benefits',
                'description' => 'Health insurance, retirement, and benefit inquiries',
                'department_id' => 6, // Human Resources
                'is_active' => true,
            ],
            [
                'name' => 'Leave Request',
                'description' => 'Leave applications and time-off requests',
                'department_id' => 6, // Human Resources
                'is_active' => true,
            ],
            [
                'name' => 'Training & Development',
                'description' => 'Employee training and professional development',
                'department_id' => 6, // Human Resources
                'is_active' => true,
            ],
            [
                'name' => 'Performance Review',
                'description' => 'Performance evaluation and appraisal processes',
                'department_id' => 6, // Human Resources
                'is_active' => true,
            ],

            // Computer Science Categories (ID: 7)
            [
                'name' => 'Academic Support',
                'description' => 'Academic and course-related support',
                'department_id' => 7, // Computer Science
                'is_active' => true,
            ],
            [
                'name' => 'Lab Access',
                'description' => 'Computer lab access and equipment issues',
                'department_id' => 7, // Computer Science
                'is_active' => true,
            ],
            [
                'name' => 'Course Advisory',
                'description' => 'Academic advising and course selection',
                'department_id' => 7, // Computer Science
                'is_active' => true,
            ],
            [
                'name' => 'Research Support',
                'description' => 'Research project assistance and resources',
                'department_id' => 7, // Computer Science
                'is_active' => true,
            ],

            // Business Administration Categories (ID: 8)
            [
                'name' => 'Business Inquiry',
                'description' => 'Business program and course inquiries',
                'department_id' => 8, // Business Administration
                'is_active' => true,
            ],
            [
                'name' => 'Internship Request',
                'description' => 'Internship placement and opportunities',
                'department_id' => 8, // Business Administration
                'is_active' => true,
            ],
            [
                'name' => 'Career Services',
                'description' => 'Career counseling and job placement assistance',
                'department_id' => 8, // Business Administration
                'is_active' => true,
            ],
            [
                'name' => 'Business Consultation',
                'description' => 'Business project consultation and mentorship',
                'department_id' => 8, // Business Administration
                'is_active' => true,
            ],

            // Administration Categories (ID: 9)
            [
                'name' => 'General Inquiry',
                'description' => 'General administrative questions',
                'department_id' => 9, // Administration
                'is_active' => true,
            ],
            [
                'name' => 'Policy Inquiry',
                'description' => 'University policies and procedure questions',
                'department_id' => 9, // Administration
                'is_active' => true,
            ],
            [
                'name' => 'Complaint Report',
                'description' => 'Service complaints and feedback submission',
                'department_id' => 9, // Administration
                'is_active' => true,
            ],
            [
                'name' => 'Administrative Forms',
                'description' => 'Form requests and administrative document processing',
                'department_id' => 9, // Administration
                'is_active' => true,
            ],

            // Student Affairs Categories (ID: 10)
            [
                'name' => 'Student Housing',
                'description' => 'Dormitory and student accommodation requests',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],
            [
                'name' => 'Counseling Services',
                'description' => 'Personal and academic counseling support',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],
            [
                'name' => 'Health Services',
                'description' => 'Medical services and health insurance inquiries',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],
            [
                'name' => 'Student Activities',
                'description' => 'Clubs, organizations, and student events',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],
            [
                'name' => 'Disciplinary Issues',
                'description' => 'Student conduct and disciplinary matters',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],
            [
                'name' => 'International Student Services',
                'description' => 'Visa, immigration, and international student support',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],
            [
                'name' => 'Disability Services',
                'description' => 'Accommodations and accessibility support',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],
            [
                'name' => 'Career Development',
                'description' => 'Career planning and job search assistance',
                'department_id' => 10, // Student Affairs
                'is_active' => true,
            ],

            // Procurement Department Categories (ID: 11)
            [
                'name' => 'Purchase Request',
                'description' => 'New purchase requests and procurement inquiries',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Supplier Inquiry',
                'description' => 'Supplier information and vendor questions',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Contract Management',
                'description' => 'Contract review and procurement agreements',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Equipment Procurement',
                'description' => 'Office and laboratory equipment purchasing',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Service Procurement',
                'description' => 'Professional services and consulting contracts',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'IT Procurement',
                'description' => 'Software licenses and IT equipment purchasing',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Facility Procurement',
                'description' => 'Building materials and facility supplies',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Emergency Purchase',
                'description' => 'Urgent and emergency procurement requests',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Procurement Policy',
                'description' => 'Procurement policies and procedure inquiries',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
            [
                'name' => 'Vendor Registration',
                'description' => 'New supplier registration and onboarding',
                'department_id' => 11, // Procurement
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            TicketCategory::firstOrCreate(['name' => $category['name']], $category);
        }
        
        // Relations Department Categories
        $relationsDept = Department::where('code', 'REL')->first();
        if ($relationsDept) {
            $relationsCategories = [
                ['name' => 'Media Inquiry', 'description' => 'Requests from media outlets for information or interviews'],
                ['name' => 'Public Relations', 'description' => 'Public relations and communications support'],
                ['name' => 'Event Coordination', 'description' => 'University events and public functions coordination'],
                ['name' => 'Press Release', 'description' => 'Press releases and media announcements'],
                ['name' => 'Brand Management', 'description' => 'University brand and image management'],
                ['name' => 'Social Media', 'description' => 'Social media management and content'],
                ['name' => 'External Communication', 'description' => 'Communication with external stakeholders'],
                ['name' => 'Crisis Communication', 'description' => 'Emergency and crisis communication'],
            ];
            
            foreach ($relationsCategories as $category) {
                TicketCategory::firstOrCreate([
                    'name' => $category['name'],
                    'department_id' => $relationsDept->id
                ], [
                    'description' => $category['description'],
                    'is_active' => true
                ]);
            }
        }
        
        // Audit Department Categories
        $auditDept = Department::where('code', 'AUD')->first();
        if ($auditDept) {
            $auditCategories = [
                ['name' => 'Financial Audit', 'description' => 'Financial audit and compliance requests'],
                ['name' => 'Internal Controls', 'description' => 'Internal control systems and procedures'],
                ['name' => 'Compliance Review', 'description' => 'Regulatory compliance reviews'],
                ['name' => 'Risk Assessment', 'description' => 'Risk assessment and management'],
                ['name' => 'Audit Report', 'description' => 'Audit reports and findings'],
                ['name' => 'Policy Review', 'description' => 'Policy and procedure reviews'],
                ['name' => 'Investigation', 'description' => 'Internal investigations and reviews'],
                ['name' => 'Audit Planning', 'description' => 'Audit planning and scheduling'],
            ];
            
            foreach ($auditCategories as $category) {
                TicketCategory::firstOrCreate([
                    'name' => $category['name'],
                    'department_id' => $auditDept->id
                ], [
                    'description' => $category['description'],
                    'is_active' => true
                ]);
            }
        }
        
        // Records Department Categories
        $recordsDept = Department::where('code', 'REC')->first();
        if ($recordsDept) {
            $recordsCategories = [
                ['name' => 'Record Management', 'description' => 'Student academic and personal records management'],
                ['name' => 'Document Archive', 'description' => 'Document archiving and retrieval'],
                ['name' => 'Official Records Request', 'description' => 'Requests for official records'],
                ['name' => 'Records Data Security', 'description' => 'Records data management and security'],
                ['name' => 'File Storage Systems', 'description' => 'Physical and digital file storage'],
                ['name' => 'Record Verification Service', 'description' => 'Verification of official records'],
                ['name' => 'Archive Access Request', 'description' => 'Access to archived materials'],
                ['name' => 'Record Retention Policy', 'description' => 'Record retention and disposal policies'],
            ];
            
            foreach ($recordsCategories as $category) {
                TicketCategory::firstOrCreate([
                    'name' => $category['name'],
                    'department_id' => $recordsDept->id
                ], [
                    'description' => $category['description'],
                    'is_active' => true
                ]);
            }
        }
        
        // Transcript Department Categories
        $transcriptDept = Department::where('code', 'TRN')->first();
        if ($transcriptDept) {
            $transcriptCategories = [
                ['name' => 'Official Transcript Request', 'description' => 'Official academic transcript requests'],
                ['name' => 'Transcript Verification Service', 'description' => 'Verification of academic transcripts'],
                ['name' => 'Grade Report Request', 'description' => 'Grade reports and academic summaries'],
                ['name' => 'Academic Certificate', 'description' => 'Academic certificates and documents'],
                ['name' => 'Transcript Delivery Service', 'description' => 'Transcript delivery and shipping'],
                ['name' => 'Credential Verification', 'description' => 'Verification of academic credentials'],
                ['name' => 'Document Translation', 'description' => 'Translation services for academic documents'],
                ['name' => 'Digital Transcript Service', 'description' => 'Electronic transcript services'],
            ];
            
            foreach ($transcriptCategories as $category) {
                TicketCategory::firstOrCreate([
                    'name' => $category['name'],
                    'department_id' => $transcriptDept->id
                ], [
                    'description' => $category['description'],
                    'is_active' => true
                ]);
            }
        }
        
        // Office of Admissions & Financial Aid Department Categories
        $afaDept = Department::where('code', 'AFA')->first();
        if ($afaDept) {
            $afaCategories = [
                // Admissions Categories
                ['name' => 'Undergraduate Admission', 'description' => 'Undergraduate program admission inquiries and applications'],
                ['name' => 'Graduate Admission', 'description' => 'Graduate program admission inquiries and applications'],
                ['name' => 'International Admission', 'description' => 'International student admission and visa support'],
                ['name' => 'Transfer Admission', 'description' => 'Transfer student admission and credit evaluation'],
                ['name' => 'Application Status', 'description' => 'Application status and admission decision inquiries'],
                ['name' => 'Admission Requirements', 'description' => 'Admission requirements and eligibility questions'],
                ['name' => 'Campus Visit Request', 'description' => 'Campus tours and visit arrangements'],
                ['name' => 'Admission Documentation', 'description' => 'Admission documents and submission support'],
                
                // Financial Aid Categories
                ['name' => 'Scholarship Application', 'description' => 'Scholarship applications and eligibility'],
                ['name' => 'Financial Aid Application', 'description' => 'Financial aid applications and processing'],
                ['name' => 'Student Loan Information', 'description' => 'Student loan information and guidance'],
                ['name' => 'Work-Study Program', 'description' => 'Work-study program applications and placement'],
                ['name' => 'Grant Assistance', 'description' => 'Grant applications and eligibility requirements'],
                ['name' => 'Financial Aid Award', 'description' => 'Financial aid award packages and adjustments'],
                ['name' => 'Tuition Assistance', 'description' => 'Tuition assistance and payment plans'],
                ['name' => 'Financial Counseling', 'description' => 'Financial planning and counseling services'],
            ];
            
            foreach ($afaCategories as $category) {
                TicketCategory::firstOrCreate([
                    'name' => $category['name'],
                    'department_id' => $afaDept->id
                ], [
                    'description' => $category['description'],
                    'is_active' => true
                ]);
            }
        }
    }
}
