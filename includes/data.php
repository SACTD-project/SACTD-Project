<?php
/**
 * SACTD content data.
 * Edit the arrays below to update courses, events, staff and testimonials.
 */

/* ------------------------------------------------------------------
 |  Headline numbers (homepage stats)
 * ------------------------------------------------------------------ */
$STATS = [
    ['value' => 'UNESCO', 'label' => 'Category 2 Centre'],
    ['value' => '8',      'label' => 'Member Countries'],
    ['value' => '10+',    'label' => 'Years of expertise'],
    ['value' => '12.9M+', 'label' => 'Teachers in SAARC region'],
];

/* ------------------------------------------------------------------
 |  Member countries
 * ------------------------------------------------------------------ */
$COUNTRIES = [
    'Afghanistan', 'Bangladesh', 'Bhutan', 'India',
    'Maldives', 'Nepal', 'Pakistan', 'Sri Lanka',
];

/* ------------------------------------------------------------------
 |  Training areas / departments
 * ------------------------------------------------------------------ */
$DEPARTMENTS = [
    'inclusive'  => [
        'name'  => 'Inclusive Education',
        'blurb' => 'Equip every teacher to support diverse learners, including children with special educational needs.',
        'icon'  => 'heart',
    ],
    'digital'    => [
        'name'  => 'Digital &amp; Blended Learning',
        'blurb' => 'Build competence in online, offline and multilingual digital learning resources.',
        'icon'  => 'monitor',
    ],
    'pedagogy'   => [
        'name'  => 'Pedagogy &amp; Curriculum',
        'blurb' => 'Modern, learner-centred teaching methods, assessment and curriculum design.',
        'icon'  => 'book',
    ],
    'leadership' => [
        'name'  => 'Teacher Leadership &amp; Policy',
        'blurb' => 'Prepare educators for school leadership, mentoring and education policy roles.',
        'icon'  => 'users',
    ],
    'health'     => [
        'name'  => 'Health &amp; Wellbeing Education',
        'blurb' => 'Comprehensive sexuality, health and wellbeing education for schools.',
        'icon'  => 'shield',
    ],
    'research'   => [
        'name'  => 'Research &amp; Innovation',
        'blurb' => 'Evidence-based educational research, innovation and knowledge sharing.',
        'icon'  => 'flask',
    ],
];

/* ------------------------------------------------------------------
 |  Courses / programmes
 * ------------------------------------------------------------------ */
$COURSES = [
    [
        'no'         => 'SCT-TD01',
        'title'      => 'Certificate in Inclusive Education for Teachers',
        'level'      => 'Certificate',
        'mode'       => 'Blended',
        'duration'   => '6 months',
        'dept'       => 'inclusive',
        'featured'   => true,
        'modes'      => 'Blended (online + residential)',
        'summary'    => 'Develop the knowledge and classroom strategies needed to include learners with special educational needs in mainstream teaching.',
        'overview'   => 'This programme prepares practicing teachers to identify, support and include learners with diverse needs. It draws on inclusive pedagogy, universal design for learning and practical classroom accommodations relevant to South Asian schools.',
        'objectives' => [
            'Identify barriers to learning and participation in the classroom.',
            'Apply universal design for learning (UDL) principles to lesson planning.',
            'Adapt assessment and materials for learners with special educational needs.',
            'Work effectively with parents, specialists and support services.',
        ],
        'modules'    => [
            'Foundations of inclusive education',
            'Screening, identification and referral',
            'Differentiated instruction and UDL',
            'Working with families and multi-disciplinary teams',
            'Practicum and portfolio assessment',
        ],
        'entry'      => [
            'A recognised teaching qualification or equivalent.',
            'Currently serving in a school or education institution.',
            'Basic English literacy (course materials are bilingual).',
        ],
        'image'      => asset('img/course-1.jpg'),
    ],
    [
        'no'         => 'SCT-TD02',
        'title'      => 'Diploma in Digital & Blended Learning',
        'level'      => 'Diploma',
        'mode'       => 'Online',
        'duration'   => '12 months',
        'dept'       => 'digital',
        'featured'   => true,
        'modes'      => 'Online (self-paced with live sessions)',
        'summary'    => 'Design, deliver and evaluate effective digital and blended lessons using low-cost, multilingual tools.',
        'overview'   => 'A practice-oriented diploma for teachers and trainers who want to move confidently into digital and blended delivery. Participants build reusable digital resources and a full blended learning plan for their own subject.',
        'objectives' => [
            'Select and use appropriate digital tools for teaching and assessment.',
            'Design blended learning sequences aligned to the curriculum.',
            'Create accessible, multilingual digital resources.',
            'Evaluate learning outcomes in online and blended settings.',
        ],
        'modules'    => [
            'Learning technologies and platforms',
            'Instructional design for blended learning',
            'Multilingual and offline content authoring',
            'Online assessment and feedback',
            'Capstone blended-learning project',
        ],
        'entry'      => [
            'Teaching qualification, diploma or relevant work experience.',
            'Access to a computer and reliable internet connection.',
            'Basic computer literacy.',
        ],
        'image'      => asset('img/course-2.jpg'),
    ],
    [
        'no'         => 'SCT-TD03',
        'title'      => 'Certificate in Problem-Based Learning Pedagogy',
        'level'      => 'Certificate',
        'mode'       => 'Blended',
        'duration'   => '4 months',
        'dept'       => 'pedagogy',
        'featured'   => true,
        'modes'      => 'Blended',
        'summary'    => 'Move from textbook-first teaching to authentic, problem-based classroom learning.',
        'overview'   => 'Based on SACTD&rsquo;s UNESCO seminar series on problem-based learning, this certificate helps teachers design rich problems that develop critical thinking and collaboration.',
        'objectives' => [
            'Design authentic problems connected to curriculum outcomes.',
            'Facilitate collaborative student inquiry.',
            'Assess process skills alongside content knowledge.',
            'Reflect on and refine classroom practice.',
        ],
        'modules'    => [
            'Principles of problem-based learning',
            'Designing driving questions and scenarios',
            'Facilitating group inquiry',
            'Assessment for thinking skills',
            'Classroom showcase',
        ],
        'entry'      => [
            'Teaching qualification or at least two years of teaching experience.',
            'Support of the school principal to trial activities in class.',
        ],
        'image'      => asset('img/course-3.jpg'),
    ],
    [
        'no'         => 'SCT-TD04',
        'title'      => 'Certificate in Teacher Leadership &amp; Education Policy',
        'level'      => 'Certificate',
        'mode'       => 'Blended',
        'duration'   => '6 months',
        'dept'       => 'leadership',
        'featured'   => false,
        'modes'      => 'Blended (mix of online and residential workshops)',
        'summary'    => 'Prepare experienced teachers for mentoring, middle leadership and policy engagement roles.',
        'overview'   => 'This programme develops the leadership capabilities of senior teachers, heads of department and aspiring school leaders, with a focus on mentoring colleagues and influencing education policy.',
        'objectives' => [
            'Lead professional learning communities in school.',
            'Mentor and coach colleagues effectively.',
            'Understand education policy processes and evidence use.',
            'Lead a school improvement initiative.',
        ],
        'modules'    => [
            'Foundations of educational leadership',
            'Mentoring and coaching',
            'Data and evidence for improvement',
            'Education policy and advocacy',
            'School improvement project',
        ],
        'entry'      => [
            'At least five years of teaching experience.',
            'Current or aspiring leadership role.',
        ],
        'image'      => asset('img/course-4.jpg'),
    ],
    [
        'no'         => 'SCT-TD05',
        'title'      => 'Certificate in Health &amp; Wellbeing Education',
        'level'      => 'Certificate',
        'mode'       => 'Blended',
        'duration'   => '4 months',
        'dept'       => 'health',
        'featured'   => false,
        'modes'      => 'Blended',
        'summary'    => 'Deliver age-appropriate health, sexuality and wellbeing education with confidence and sensitivity.',
        'overview'   => 'Developed with partners including SLFPA, this certificate supports teachers to deliver comprehensive sexuality and health education that is age-appropriate, inclusive and rights-based.',
        'objectives' => [
            'Plan age-appropriate health and wellbeing lessons.',
            'Respond sensitively to learner questions and concerns.',
            'Create a safe and inclusive classroom climate.',
            'Engage parents and the school community.',
        ],
        'modules'    => [
            'Adolescent health and development',
            'Comprehensive sexuality education approaches',
            'Creating safe classrooms',
            'Working with parents and community',
            'Lesson design and micro-teaching',
        ],
        'entry'      => [
            'Teaching qualification or relevant experience.',
            'Commitment to delivering health education in school.',
        ],
        'image'      => asset('img/course-5.jpg'),
    ],
    [
        'no'         => 'SCT-TD06',
        'title'      => 'Certificate in Educational Research &amp; Innovation',
        'level'      => 'Certificate',
        'mode'       => 'Online',
        'duration'   => '6 months',
        'dept'       => 'research',
        'featured'   => false,
        'modes'      => 'Online',
        'summary'    => 'Learn practical classroom research methods to test and share innovations in your own teaching.',
        'overview'   => 'This certificate introduces action research and classroom inquiry, helping teachers generate evidence about what works and share findings across the SACTD regional network.',
        'objectives' => [
            'Frame a classroom research question.',
            'Collect and analyse simple qualitative and quantitative data.',
            'Write a clear research report.',
            'Present findings to colleagues and the wider community.',
        ],
        'modules'    => [
            'Introduction to action research',
            'Research design and ethics',
            'Data collection tools',
            'Analysing classroom evidence',
            'Reporting and knowledge sharing',
        ],
        'entry'      => [
            'Teaching qualification or relevant experience.',
            'A current classroom or school setting for the inquiry.',
        ],
        'image'      => asset('img/course-6.jpg'),
    ],
    [
        'no'         => 'SCT-TD07',
        'title'      => 'Diploma in Early Childhood Teacher Development',
        'level'      => 'Diploma',
        'mode'       => 'Full-time',
        'duration'   => '12 months',
        'dept'       => 'pedagogy',
        'featured'   => false,
        'modes'      => 'Full-time (with supervised placement)',
        'summary'    => 'A comprehensive foundation for teachers and caregivers working with children in the early years.',
        'overview'   => 'This diploma builds strong foundations in child development, play-based learning and early literacy and numeracy for pre-primary teachers and caregivers.',
        'objectives' => [
            'Understand child development from birth to eight years.',
            'Plan play-based, child-centred learning experiences.',
            'Support early literacy and numeracy development.',
            'Work in partnership with families and communities.',
        ],
        'modules'    => [
            'Child development and learning',
            'Play-based pedagogy',
            'Early literacy and numeracy',
            'Health, nutrition and wellbeing',
            'Supervised teaching placement',
        ],
        'entry'      => [
            'Pass in G.C.E. Ordinary Level or equivalent.',
            'Interest in early childhood education.',
        ],
        'image'      => asset('img/course-7.jpg'),
    ],
    [
        'no'         => 'SCT-TD08',
        'title'      => 'Certificate in Multilingual Classroom Practice',
        'level'      => 'Certificate',
        'mode'       => 'Blended',
        'duration'   => '4 months',
        'dept'       => 'digital',
        'featured'   => false,
        'modes'      => 'Blended',
        'summary'    => 'Support learning in multilingual classrooms across South Asia with practical language strategies.',
        'overview'   => 'Designed for the region&rsquo;s multilingual classrooms, this certificate equips teachers with strategies to support learners who learn in a language other than their mother tongue.',
        'objectives' => [
            'Understand multilingualism and second-language learning.',
            'Use translanguaging strategies in the classroom.',
            'Develop bilingual learning materials.',
            'Assess content learning fairly in a second language.',
        ],
        'modules'    => [
            'Multilingualism in South Asian classrooms',
            'Language across the curriculum',
            'Translanguaging in practice',
            'Creating bilingual resources',
            'Assessment and support',
        ],
        'entry'      => [
            'Teaching qualification or relevant experience.',
            'Working in a multilingual or second-language setting.',
        ],
        'image'      => asset('img/course-8.jpg'),
    ],
];

/* ------------------------------------------------------------------
 |  Events (based on SACTD news &amp; activities)
 * ------------------------------------------------------------------ */
$EVENTS = [
    [
        'id'      => 'unesco-c2c-renewal',
        'date'    => '2026-01-22',
        'title'   => 'SACTD UNESCO Category 2 Centre Renewal &amp; Endowed Chair Ceremony',
        'place'   => 'SACTD, Meepe, Sri Lanka',
        'image'   => asset('img/event-1.jpg'),
        'excerpt' => 'SACTD celebrated the renewal of its UNESCO Category 2 status and the establishment of an endowed chair, reaffirming its mandate for teacher development in South Asia.',
        'body'    => [
            'The South Asian Centre for Teacher Development (SACTD) marked a significant milestone with the renewal of its recognition as a UNESCO Category 2 Centre and the establishment of an endowed chair.',
            'The event brought together senior officials, UNESCO representatives, partner institutions and educators from across the region, reaffirming SACTD&rsquo;s mandate to strengthen teacher professional development in South Asia.',
            'The renewal enables SACTD to continue delivering regional training, research and advisory services to member countries in pursuit of Sustainable Development Goal 4.',
        ],
    ],
    [
        'id'      => 'pbl-seminar-2025',
        'date'    => '2025-11-14',
        'title'   => 'Unlocking the Power of Problem-Based Learning &ndash; UNESCO Seminar &amp; Workshop 2025',
        'place'   => 'SACTD, Meepe, Sri Lanka',
        'image'   => asset('img/event-2.jpg'),
        'excerpt' => 'A regional seminar and hands-on workshop that introduced teachers and teacher educators to problem-based learning as an approach to develop critical thinking.',
        'body'    => [
            'SACTD hosted a UNESCO seminar and workshop on problem-based learning (PBL), bringing together teachers, teacher educators and curriculum specialists.',
            'Participants explored how authentic problems can drive deep learning, and worked in teams to design PBL activities for their own subjects and grade levels.',
            'The workshop formed part of SACTD&rsquo;s ongoing programme to promote learner-centred pedagogy across the region.',
        ],
    ],
    [
        'id'      => 'sersa-workshop-2025',
        'date'    => '2025-12-20',
        'title'   => 'SERSA Workshop &ndash; 20 December 2025',
        'place'   => 'SACTD, Meepe, Sri Lanka',
        'image'   => asset('img/event-3.jpg'),
        'excerpt' => 'A workshop with the South East Asia Regional Standards for teaching and learning, focusing on professional standards for teachers.',
        'body'    => [
            'SACTD convened a workshop on the regional standards for teaching and learning, engaging participants from member countries.',
            'The session examined how professional teaching standards can be used to guide teacher development and support quality assurance.',
            'Discussions focused on contextualising regional standards to national systems across South Asia.',
        ],
    ],
    [
        'id'      => 'inruled-delegation',
        'date'    => '2025-10-08',
        'title'   => 'Strengthening Global Partnerships &ndash; SACTD Welcomes INRuLED Delegation',
        'place'   => 'SACTD, Meepe, Sri Lanka',
        'image'   => asset('img/event-4.jpg'),
        'excerpt' => 'SACTD hosted the INRuLED delegation to explore collaboration on teacher capacity and institutional development.',
        'body'    => [
            'SACTD welcomed a delegation from INRuLED to discuss opportunities for joint work on teacher development and institutional strengthening.',
            'The visit explored areas of mutual interest, including teacher training, research collaboration and the exchange of expertise.',
            'Both parties agreed to continue the dialogue towards a formal partnership.',
        ],
    ],
    [
        'id'      => 'pakistan-institutions',
        'date'    => '2025-09-18',
        'title'   => 'Nine Pakistani Education Institutions Engage with SACTD',
        'place'   => 'SACTD, Meepe, Sri Lanka',
        'image'   => asset('img/event-5.jpg'),
        'excerpt' => 'Representatives from nine Pakistani education institutions engaged with SACTD to explore regional collaboration in teacher development.',
        'body'    => [
            'SACTD hosted an engagement session with representatives from nine education institutions in Pakistan.',
            'The meeting explored avenues for collaboration in teacher training, research and the sharing of good practice across the region.',
            'Participants discussed how regional cooperation can accelerate progress towards inclusive, equitable, quality education.',
        ],
    ],
    [
        'id'      => 'slfpa-partnership',
        'date'    => '2025-08-11',
        'title'   => 'SACTD Signs Partnership with SLFPA for Inclusive Health Education',
        'place'   => 'Colombo, Sri Lanka',
        'image'   => asset('img/event-6.jpg'),
        'excerpt' => 'SACTD entered a partnership with SLFPA to strengthen the skills of teachers in inclusive health and sexuality education.',
        'body'    => [
            'SACTD and the SLFPA concluded a partnership aimed at strengthening the competencies of specialised teachers in inclusive health and sexuality education.',
            'The collaboration will support the design and delivery of training for teachers working with learners with diverse needs.',
            'The partnership reflects SACTD&rsquo;s commitment to cross-sector collaboration for teacher development.',
        ],
    ],
    [
        'id'      => 'zikura-maldives',
        'date'    => '2025-07-30',
        'title'   => 'SACTD &amp; Zikura International College, Maldives &ndash; Strategic Partnership',
        'place'   => 'SACTD, Meepe, Sri Lanka',
        'image'   => asset('img/event-7.jpg'),
        'excerpt' => 'SACTD and Zikura International College explored a strategic partnership for teacher capacity and institutional development.',
        'body'    => [
            'SACTD and Zikura International College, Maldives, held discussions on a strategic partnership for teacher capacity building and institutional development.',
            'The collaboration aims to expand professional development opportunities for teachers in the Maldives.',
            'Both institutions agreed to work towards joint programmes and resource sharing.',
        ],
    ],
];

/* ------------------------------------------------------------------
 |  Staff / leadership
 * ------------------------------------------------------------------ */
$STAFF = [
    [
        'name'  => 'Mr. H.T. Kamal Pathmasiri',
        'role'  => 'Director General',
        'image' => asset('img/staff-1.jpg'),
        'bio'   => 'A senior member of the Sri Lanka Administrative Service with 32 years of experience in senior management, including service as Cabinet Secretary, Government Agent/District Secretary and Director General of SLIATE.',
        'lead'  => true,
    ],
    [
        'name'  => 'Mr. H.M. Saliya Dharmawardane',
        'role'  => 'Deputy Director General (Admin / Finance)',
        'image' => asset('img/staff-2.jpg'),
        'bio'   => 'An experienced administrator with an MPA and professional qualifications in public financial management and procurement, with appointments to boards of several state institutions.',
        'lead'  => true,
    ],
    [
        'name'  => 'Dr. Jayantha Wattavidanage',
        'role'  => 'Deputy Director General (Academic Affairs)',
        'image' => asset('img/staff-3.jpg'),
        'bio'   => 'B.Sc., M.Phil., Ph.D., Fi. Biol., EDTV. A former Director of the Centre for Educational Technology and Media at the Open University of Sri Lanka, with wide experience in science education and STEAM.',
        'lead'  => true,
    ],
    [
        'name'  => 'Dr. Dharmathilake Wijekoon',
        'role'  => 'Director (Academic Affairs)',
        'image' => asset('img/staff-4.jpg'),
        'bio'   => 'BA (Hons), MSc Urban Environmental Management, PhD in Project Risk Management. Former Additional Director General (Research and Development) at SLIDA with 31 years of experience as a trainer.',
        'lead'  => false,
    ],
    [
        'name'  => 'Mrs. Samantha K. Jayasuriya',
        'role'  => 'Deputy Director General (International Relations)',
        'image' => asset('img/staff-5.jpg'),
        'bio'   => 'A retired Ambassador and consultant in international affairs with over 22 years in the Sri Lanka Foreign Service, with expertise in multilateral diplomacy and sustainable development.',
        'lead'  => false,
    ],
    [
        'name'  => 'Mr. Dhammika Karangoda',
        'role'  => 'Director (Digital Transformation)',
        'image' => asset('img/staff-6.jpg'),
        'bio'   => 'A member of the Information and Communication Technology Service in Sri Lanka, with a Master&rsquo;s in IT &amp; Management (UK) and training in e-Governance, data warehousing and open-source web technologies.',
        'lead'  => false,
    ],
];

/* ------------------------------------------------------------------
 |  Testimonials (sample content - replace with real feedback)
 * ------------------------------------------------------------------ */
$TESTIMONIALS = [
    [
        'quote' => 'The problem-based learning workshop completely changed how I plan my lessons. My students now ask better questions and work together far more than before.',
        'name'  => 'Participant, PBL Seminar 2025',
        'meta'  => 'Secondary school teacher',
        'stars' => 5,
    ],
    [
        'quote' => 'The inclusive education programme gave me practical strategies I could use in class the very next day. The trainers were knowledgeable and supportive.',
        'name'  => 'Participant, Inclusive Education',
        'meta'  => 'Primary school teacher',
        'stars' => 5,
    ],
    [
        'quote' => 'As a teacher educator, the digital and blended learning diploma helped me redesign my own courses and support teachers in my district.',
        'name'  => 'Participant, Digital &amp; Blended Learning',
        'meta'  => 'Teacher educator',
        'stars' => 5,
    ],
];

/* ------------------------------------------------------------------
 |  Prospectus / downloads
 * ------------------------------------------------------------------ */
$DOWNLOADS = [
    ['title' => 'SACTD Prospectus 2026', 'file' => PROSPECTUS_URL, 'type' => 'PDF'],
];

/* ------------------------------------------------------------------ Helpers * ------------------------------------------------------------------ */
function find_course(string $no): ?array
{
    global $COURSES;
    foreach ($COURSES as $course) {
        if ($course['no'] === $no) {
            return $course;
        }
    }
    return null;
}

function find_event(string $id): ?array
{
    global $EVENTS;
    foreach ($EVENTS as $event) {
        if ($event['id'] === $id) {
            return $event;
        }
    }
    return null;
}

function courses_by_dept(string $slug): array
{
    global $COURSES;
    return array_values(array_filter($COURSES, fn($c) => $c['dept'] === $slug));
}

function department_name(string $slug): string
{
    global $DEPARTMENTS;
    return $DEPARTMENTS[$slug]['name'] ?? $slug;
}

function featured_courses(int $limit = 6): array
{
    global $COURSES;
    $featured = array_values(array_filter($COURSES, fn($c) => !empty($c['featured'])));
    if (count($featured) < $limit) {
        foreach ($COURSES as $c) {
            if (!in_array($c, $featured, true)) {
                $featured[] = $c;
            }
            if (count($featured) >= $limit) {
                break;
            }
        }
    }
    return array_slice($featured, 0, $limit);
}

function recent_events(int $limit = 3): array
{
    global $EVENTS;
    $events = $EVENTS;
    usort($events, fn($a, $b) => strcmp($b['date'], $a['date']));
    return array_slice($events, 0, $limit);
}
