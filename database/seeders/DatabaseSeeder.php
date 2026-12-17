<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use App\Models\HeroSection;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\QaPortfolio;
use App\Models\SeoSetting;
use App\Models\SiteSetting;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dewanataaa121@gmail.com'],
            [
                'name' => 'Dewa Kusuma',
                'password' => Hash::make('AdminDewa2026!'),
                'email_verified_at' => now(),
            ]
        );

        Profile::updateOrCreate(
            ['id' => 1],
            [
                'full_name' => 'I Dewa Gede Kusuma Jaya Dinata',
                'display_name' => 'Dewa Kusuma',
                'title_en' => 'IT Professional | Web Developer | Software Quality Assurance',
                'title_id' => 'Profesional IT | Web Developer | Software Quality Assurance',
                'location' => 'Bali, Indonesia',
                'email' => 'dewanataaa121@gmail.com',
                'github_url' => 'https://github.com/DewaKusuma',
                'portrait_path' => 'assets/images/portrait.webp',
                'summary_en' => 'Beyond development, my experience encompasses frontend and backend development, API integration and testing, database management, structured bug reporting, system troubleshooting, and networking. I combine technical knowledge, analytical thinking, and attention to detail to build reliable, efficient, scalable, and maintainable digital solutions.',
                'summary_id' => 'Selain pengembangan aplikasi, pengalaman saya mencakup frontend dan backend development, integrasi dan pengujian API, pengelolaan database, dokumentasi bug, troubleshooting sistem, serta jaringan komputer. Saya menggabungkan kemampuan teknis, pemikiran analitis, dan ketelitian untuk menghasilkan solusi digital yang andal, efisien, terukur, dan mudah dikembangkan.',
                'bio_en' => 'I am an Informatics graduate with experience in Software Development, Quality Assurance, Database Management, and IT Support. I develop applications using HTML, JavaScript, PHP, and Python, along with Laravel, Vue.js, React.js, Bootstrap, and Tailwind CSS to build functional, responsive, and efficient digital solutions.',
                'bio_id' => 'Saya merupakan lulusan Informatika dengan pengalaman di bidang Software Development, Quality Assurance, Database Management, dan IT Support. Saya mengembangkan aplikasi menggunakan HTML, JavaScript, PHP, dan Python, serta teknologi Laravel, Vue.js, React.js, Bootstrap, dan Tailwind CSS untuk membangun sistem yang fungsional, responsif, dan efisien.',
                'values_en' => 'Maintainable architecture, evidence-based quality assurance, clear technical documentation, and reliable user experiences.',
                'values_id' => 'Arsitektur yang mudah dipelihara, penjaminan mutu berbasis bukti, dokumentasi teknis yang jelas, dan pengalaman pengguna yang andal.',
                'show_availability' => false,
            ]
        );

        HeroSection::updateOrCreate(
            ['id' => 1],
            [
                'first_line' => 'DEWA',
                'second_line' => 'KUSUMA.',
                'statement_en' => 'Software. Systems. Quality.',
                'statement_id' => 'Perangkat Lunak. Sistem. Kualitas.',
                'sub_statement_en' => 'Web Development. Software Quality Assurance. IT Support. Building reliable digital systems and improving software quality.',
                'sub_statement_id' => 'Web Development. Software Quality Assurance. IT Support. Membangun sistem digital yang andal dan meningkatkan kualitas perangkat lunak.',
                'cta_label_en' => 'Explore Work',
                'cta_label_id' => 'Lihat Karya',
                'portrait_path' => 'assets/images/portrait.webp',
                'meta_left' => 'BALI, INDONESIA — PORTFOLIO INDEX',
                'meta_right' => 'WEB DEV / QA / IT SUPPORT',
                'is_published' => true,
            ]
        );

        $oudpedia = Experience::updateOrCreate(
            ['company' => 'OUDPEDIA'],
            [
                'position_en' => 'Software Quality Assurance',
                'position_id' => 'Software Quality Assurance',
                'employment_type' => 'full_time',
                'employment_status' => 'former',
                'location' => 'Indonesia',
                'start_date' => null,
                'end_date' => '5 December 2026',
                'is_current' => false,
                'summary_en' => 'Evaluated web, Android, and PWA platforms across knowledge, member/seller, and marketplace modules. Conducted functional, regression, exploratory, and REST API testing while coordinating with development teams.',
                'summary_id' => 'Mengevaluasi platform web, Android, dan PWA pada modul pengetahuan, member/seller, dan marketplace. Melakukan pengujian fungsional, regresi, eksploratif, dan REST API serta berkoordinasi dengan tim pengembang.',
                'technologies' => 'Postman, REST API, ClickUp, Web & Android Testing, SQL',
                'display_order' => 1,
                'is_published' => true,
            ]
        );

        $responsibilities = [
            ['QA', 'Web, Android, and Progressive Web Application functional & regression testing.', 'Pengujian fungsional & regresi pada aplikasi Web, Android, dan PWA.'],
            ['Bug Reporting', 'Structured bug reporting with reproduction steps, expected/actual results, and severity classification.', 'Pelaporan bug terstruktur dengan langkah reproduksi, hasil yang diharapkan/aktual, dan klasifikasi tingkat keparahan.'],
            ['API Testing', 'REST API request/response, status code, JSON payload, and webhook validation using Postman.', 'Validasi request/response REST API, status code, payload JSON, dan webhook menggunakan Postman.'],
            ['Marketplace', 'Checkout, payment flow, shipping integration, order status, and seller/buyer workflow validation.', 'Validasi alur checkout, pembayaran, integrasi pengiriman, status pesanan, dan alur penjual/pembeli.'],
            ['UI/UX & Docs', 'Test case preparation, UAT readiness, and interface/usability improvement recommendations.', 'Penyusunan test case, persiapan UAT, serta rekomendasi perbaikan antarmuka dan kegunaan.'],
        ];

        $oudpedia->responsibilities()->delete();
        foreach ($responsibilities as $idx => $item) {
            $oudpedia->responsibilities()->create([
                'category' => $item[0],
                'description_en' => $item[1],
                'description_id' => $item[2],
                'display_order' => $idx + 1,
            ]);
        }

        $otherExperiences = [
            [
                'company' => 'CV. JAMES PRODUCTIONS',
                'position_en' => 'Admin Accounting',
                'position_id' => 'Admin Accounting',
                'employment_type' => 'full_time',
                'employment_status' => 'former',
                'location' => 'Bali, Indonesia',
                'start_date' => 'September 2023',
                'end_date' => 'Agustus 2026',
                'is_current' => false,
                'summary_en' => 'Handled company accounting administration, including recording company revenue, accounts receivable, and employee attendance.',
                'summary_id' => 'Menangani administrasi akuntansi perusahaan, meliputi pendataan omset perusahaan, pendataan piutang, dan pendataan absensi pegawai.',
                'technologies' => 'Accounting, Excel, Financial Administration',
                'display_order' => 2,
                'responsibilities' => [
                    ['Accounting', 'Recorded and tracked daily/monthly company revenue.', 'Mendata omset perusahaan secara berkala.'],
                    ['Receivables', 'Monitored and recorded customer accounts receivable.', 'Mendata dan memantau piutang perusahaan.'],
                    ['HR Admin', 'Managed and recorded employee attendance.', 'Mendata absen pegawai.'],
                ],
            ],
            [
                'company' => 'Komisi Informasi Provinsi Bali',
                'position_en' => 'Database Management Intern',
                'position_id' => 'Magang Pengelolaan Database',
                'employment_type' => 'internship',
                'employment_status' => 'former',
                'location' => 'Bali, Indonesia',
                'start_date' => 'Agustus 2024',
                'end_date' => 'Oktober 2024',
                'is_current' => false,
                'summary_en' => 'Completed an internship focused on managing, organizing, and maintaining institutional databases.',
                'summary_id' => 'Menjalani program magang dengan fokus pada pengelolaan, pengorganisasian, dan pemeliharaan database.',
                'technologies' => 'Database Management, SQL, Data Entry',
                'display_order' => 3,
                'responsibilities' => [
                    ['Database', 'Managed and maintained institutional database records.', 'Mengelola database instansi.'],
                ],
            ],
            [
                'company' => 'HARRIS HOTEL TUBAN',
                'position_en' => 'IT Engineering',
                'position_id' => 'Engineering IT',
                'employment_type' => 'full_time',
                'employment_status' => 'former',
                'location' => 'Tuban, Bali, Indonesia',
                'start_date' => 'September 2022',
                'end_date' => 'September 2023',
                'is_current' => false,
                'summary_en' => 'Worked as IT Engineering supporting hotel IT infrastructure, hardware, network, and daily technical operations.',
                'summary_id' => 'Bekerja sebagai Engineering IT yang mendukung infrastruktur TI hotel, perangkat keras, jaringan, dan operasional teknis harian.',
                'technologies' => 'IT Support, Networking, Hardware Maintenance',
                'display_order' => 4,
                'responsibilities' => [
                    ['IT Engineering', 'Maintained hotel IT systems, networks, and hardware.', 'Menangani pemeliharaan sistem TI, jaringan, dan perangkat keras hotel.'],
                ],
            ],
            [
                'company' => 'INDIHOME',
                'position_en' => 'WiFi Network Server Intern (PKL)',
                'position_id' => 'PKL Penanganan Server Jaringan WiFi',
                'employment_type' => 'internship',
                'employment_status' => 'former',
                'location' => 'Bali, Indonesia',
                'start_date' => 'Juli 2021',
                'end_date' => 'Juli 2021',
                'is_current' => false,
                'summary_en' => 'Field work practice (PKL) in handling WiFi network servers and connectivity troubleshooting.',
                'summary_id' => 'Praktik Kerja Lapangan (PKL) pada bidang penanganan server jaringan WiFi dan troubleshooting konektivitas.',
                'technologies' => 'WiFi Network Server, Networking, Troubleshooting',
                'display_order' => 5,
                'responsibilities' => [
                    ['Networking', 'Assisted in handling WiFi network servers.', 'Pada bidang penanganan server jaringan WiFi (PKL).'],
                ],
            ],
        ];

        foreach ($otherExperiences as $expData) {
            $resps = $expData['responsibilities'];
            unset($expData['responsibilities']);
            $exp = Experience::updateOrCreate(
                ['company' => $expData['company']],
                array_merge($expData, ['is_published' => true])
            );
            $exp->responsibilities()->delete();
            foreach ($resps as $idx => $item) {
                $exp->responsibilities()->create([
                    'category' => $item[0],
                    'description_en' => $item[1],
                    'description_id' => $item[2],
                    'display_order' => $idx + 1,
                ]);
            }
        }

        $skillCategories = [
            [
                'slug' => 'frontend-development',
                'name_en' => 'Frontend Development',
                'name_id' => 'Pengembangan Frontend',
                'description_en' => 'Semantic markup, responsive layouts, and modern CSS architecture.',
                'description_id' => 'Markup semantik, tata letak responsif, dan arsitektur CSS modern.',
                'skills' => ['HTML5', 'CSS3', 'JavaScript', 'Blade', 'Tailwind CSS', 'Bootstrap', 'Responsive Web Design'],
            ],
            [
                'slug' => 'backend-development',
                'name_en' => 'Backend Development',
                'name_id' => 'Pengembangan Backend',
                'description_en' => 'Server-side MVC architecture, routing, controllers, and API integration.',
                'description_id' => 'Arsitektur MVC sisi server, routing, controller, dan integrasi API.',
                'skills' => ['PHP', 'Laravel', 'MVC Architecture', 'REST API', 'JSON', 'Routing & Controllers'],
            ],
            [
                'slug' => 'software-quality-assurance',
                'name_en' => 'Software Quality Assurance',
                'name_id' => 'Software Quality Assurance',
                'description_en' => 'Structured testing methodologies across web, mobile, and API layers.',
                'description_id' => 'Metodologi pengujian terstruktur pada lapisan web, mobile, dan API.',
                'skills' => ['Manual Testing', 'Functional Testing', 'Regression Testing', 'Smoke & Exploratory Testing', 'API Testing', 'UAT Preparation', 'Bug Reporting', 'Test Case Design'],
            ],
            [
                'slug' => 'database-management',
                'name_en' => 'Database Management',
                'name_id' => 'Manajemen Basis Data',
                'description_en' => 'Relational schema design, SQL querying, and data integrity validation.',
                'description_id' => 'Perancangan skema relasional, kueri SQL, dan validasi integritas data.',
                'skills' => ['MySQL', 'SQL', 'Database Validation', 'WordPress Database'],
            ],
            [
                'slug' => 'it-support-networking',
                'name_en' => 'IT Support & Networking',
                'name_id' => 'IT Support & Jaringan',
                'description_en' => 'Hardware, software, operating system, and network troubleshooting.',
                'description_id' => 'Troubleshooting perangkat keras, perangkat lunak, sistem operasi, dan jaringan.',
                'skills' => ['Hardware Troubleshooting', 'Software Troubleshooting', 'Computer Maintenance', 'Networking Basics'],
            ],
            [
                'slug' => 'development-tools',
                'name_en' => 'Development Tools',
                'name_id' => 'Perangkat Pengembangan',
                'description_en' => 'Version control, API testing, issue tracking, and local environments.',
                'description_id' => 'Kontrol versi, pengujian API, pelacakan isu, dan lingkungan pengembangan lokal.',
                'skills' => ['Git', 'GitHub', 'Postman', 'ClickUp', 'Composer', 'Vite', 'Laragon', 'Visual Studio Code'],
            ],
        ];

        foreach ($skillCategories as $idx => $catData) {
            $category = SkillCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name_en' => $catData['name_en'],
                    'name_id' => $catData['name_id'],
                    'description_en' => $catData['description_en'],
                    'description_id' => $catData['description_id'],
                    'display_order' => $idx + 1,
                    'is_published' => true,
                ]
            );

            $category->skills()->delete();
            foreach ($catData['skills'] as $sIdx => $skillName) {
                $category->skills()->create([
                    'name' => $skillName,
                    'is_verified' => true,
                    'display_order' => $sIdx + 1,
                    'is_published' => true,
                ]);
            }
        }

        $catQa = ProjectCategory::updateOrCreate(['slug' => 'quality-assurance'], ['name_en' => 'Quality Assurance', 'name_id' => 'Quality Assurance', 'display_order' => 1]);
        $catWeb = ProjectCategory::updateOrCreate(['slug' => 'web-development'], ['name_en' => 'Web Development', 'name_id' => 'Pengembangan Web', 'display_order' => 2]);
        $catDb = ProjectCategory::updateOrCreate(['slug' => 'database'], ['name_en' => 'Database & Troubleshooting', 'name_id' => 'Basis Data & Troubleshooting', 'display_order' => 3]);

        $projects = [
            [
                'project_category_id' => $catQa->id,
                'slug' => 'oudpedia-platform',
                'title_en' => 'OUDPEDIA Platform & Marketplace QA',
                'title_id' => 'QA Platform & Marketplace OUDPEDIA',
                'short_description_en' => 'Comprehensive quality assurance across OUDPEDIA Knowledge (Android), Member/Seller portal, and E-Commerce Marketplace.',
                'short_description_id' => 'Penjaminan mutu menyeluruh pada aplikasi OUDPEDIA Knowledge (Android), portal Member/Seller, dan Marketplace E-Commerce.',
                'overview_en' => 'End-to-end software quality assurance for a multi-platform digital ecosystem covering knowledge directory, AI scan/chat features, seller verification, checkout, payment, and shipping webhooks.',
                'overview_id' => 'Penjaminan mutu perangkat lunak menyeluruh untuk ekosistem digital multi-platform yang mencakup direktori pengetahuan, fitur scan/chat, verifikasi penjual, checkout, pembayaran, dan webhook pengiriman.',
                'role_en' => 'Software Quality Assurance',
                'role_id' => 'Software Quality Assurance',
                'technology_stack' => 'Postman, REST API, Web & Android Testing, ClickUp, SQL',
                'status' => 'completed',
                'live_url' => 'https://oudpedia.com/',
                'cover_image' => 'assets/images/projects/oudpedia-platform.png',
                'layout_variant' => 'featured_large',
                'is_featured' => true,
                'display_order' => 1,
            ],
            [
                'project_category_id' => $catWeb->id,
                'slug' => 'website-desa-cemagi',
                'title_en' => 'Website Desa Cemagi (Laravel)',
                'title_id' => 'Website Desa Cemagi (Laravel)',
                'short_description_en' => 'Migration and dynamic development of the Desa Cemagi village profile website using Laravel, Blade, and Vite.',
                'short_description_id' => 'Migrasi dan pengembangan dinamis website profil Desa Cemagi menggunakan Laravel, Blade, dan Vite.',
                'overview_en' => 'Developing a structured Laravel MVC web application for Desa Cemagi, transitioning from static pages to dynamic content management, news, and community aspiration features.',
                'overview_id' => 'Mengembangkan aplikasi web Laravel MVC yang terstruktur untuk Desa Cemagi, beralih dari halaman statis ke pengelolaan konten dinamis, berita, dan aspirasi warga.',
                'role_en' => 'Web Developer',
                'role_id' => 'Web Developer',
                'technology_stack' => 'Laravel, PHP, Blade, Vite, MySQL',
                'status' => 'in_development',
                'cover_image' => 'assets/images/projects/website-desa-cemagi.png',
                'layout_variant' => 'featured_offset',
                'is_featured' => true,
                'display_order' => 2,
            ],
            [
                'project_category_id' => $catWeb->id,
                'slug' => 'bali-biza-website',
                'title_en' => 'Bali Biza Website & CMS',
                'title_id' => 'Website & CMS Bali Biza',
                'short_description_en' => 'Laravel-based website and backoffice CMS featuring dynamic content, promotion management, and responsive layout.',
                'short_description_id' => 'Website berbasis Laravel dan CMS backoffice dengan manajemen konten dinamis, promosi, dan tata letak responsif.',
                'overview_en' => 'Building and maintaining a Laravel web application with an integrated backoffice for managing headers, promotions, and image uploads.',
                'overview_id' => 'Membangun dan memelihara aplikasi web Laravel dengan backoffice terintegrasi untuk mengelola header, promosi, dan unggahan gambar.',
                'role_en' => 'Web Developer',
                'role_id' => 'Web Developer',
                'technology_stack' => 'Laravel, PHP, Tailwind CSS, Vite',
                'status' => 'in_development',
                'cover_image' => 'assets/images/projects/bali-biza-website.png',
                'layout_variant' => 'featured_wide',
                'is_featured' => true,
                'display_order' => 3,
            ],
            [
                'project_category_id' => $catWeb->id,
                'slug' => 'sweet-pastelito',
                'title_en' => 'Sweet Pastelito',
                'title_id' => 'Sweet Pastelito',
                'short_description_en' => 'Responsive static web profile deployed on Netlify.',
                'short_description_id' => 'Website profil statis responsif yang di-deploy di Netlify.',
                'role_en' => 'Web Developer',
                'role_id' => 'Web Developer',
                'technology_stack' => 'HTML, CSS, JavaScript, Netlify',
                'status' => 'completed',
                'live_url' => 'https://main--sweet-pastelito-0b54af.netlify.app/',
                'cover_image' => 'assets/images/projects/sweet-pastelito.png',
                'layout_variant' => 'standard',
                'is_featured' => false,
                'display_order' => 4,
            ],
            [
                'project_category_id' => $catWeb->id,
                'slug' => 'pura-maha-gotra-tirta-harum',
                'title_en' => 'Pura Maha Gotra Tirta Harum',
                'title_id' => 'Pura Maha Gotra Tirta Harum',
                'short_description_en' => 'Public information website for Pura Maha Gotra Tirta Harum.',
                'short_description_id' => 'Website informasi publik resmi untuk Pura Maha Gotra Tirta Harum.',
                'role_en' => 'Web Developer',
                'role_id' => 'Web Developer',
                'technology_stack' => 'HTML, CSS, JavaScript',
                'status' => 'completed',
                'live_url' => 'https://puramahagotratirtaharum.com/',
                'cover_image' => 'assets/images/projects/pura-maha-gotra-tirta-harum.png',
                'layout_variant' => 'standard',
                'is_featured' => false,
                'display_order' => 5,
            ],
            [
                'project_category_id' => $catDb->id,
                'slug' => 'wordpress-database-management',
                'title_en' => 'WordPress Database Management',
                'title_id' => 'Manajemen Basis Data WordPress',
                'short_description_en' => 'MySQL querying, user metadata extraction, author data management, and database troubleshooting.',
                'short_description_id' => 'Kueri MySQL, ekstraksi metadata pengguna, pengelolaan data penulis, dan troubleshooting basis data.',
                'role_en' => 'Database & Technical Support',
                'role_id' => 'Dukungan Teknis & Basis Data',
                'technology_stack' => 'MySQL, SQL, WordPress Schema',
                'status' => 'completed',
                'cover_image' => 'assets/images/projects/wordpress-database-management.png',
                'layout_variant' => 'standard',
                'is_featured' => false,
                'display_order' => 6,
            ],
        ];

        foreach ($projects as $pData) {
            Project::updateOrCreate(
                ['slug' => $pData['slug']],
                array_merge($pData, ['is_published' => true])
            );
        }

        Education::updateOrCreate(
            ['institution' => 'Institut Bisnis dan Teknologi Indonesia (INSTIKI)'],
            [
                'degree_en' => 'Bachelor of Informatics (S1 Informatika)',
                'degree_id' => 'Sarjana Informatika (S1 Informatika)',
                'field_of_study_en' => 'Informatics / Computer Science',
                'field_of_study_id' => 'Teknik Informatika',
                'is_published' => true,
                'display_order' => 1,
            ]
        );

        QaPortfolio::updateOrCreate(
            ['slug' => 'illustrative-marketplace-checkout-webhook'],
            [
                'title_en' => 'Marketplace Checkout & Shipping Webhook Validation',
                'title_id' => 'Validasi Checkout Marketplace & Webhook Pengiriman',
                'context_en' => 'Illustrative QA Case Study — E-Commerce & API Integration',
                'context_id' => 'Studi Kasus QA Ilustratif — E-Commerce & Integrasi API',
                'feature_under_test_en' => 'Order Checkout, Payment Status & Shipping Webhook',
                'feature_under_test_id' => 'Checkout Pesanan, Status Pembayaran & Webhook Pengiriman',
                'objective_en' => 'Verify that order status transitions accurately when payment and shipping provider webhooks are received.',
                'objective_id' => 'Memastikan status pesanan berubah secara akurat ketika webhook pembayaran dan penyedia pengiriman diterima.',
                'test_scenario_en' => '1. Create order via checkout.\n2. Trigger payment confirmation.\n3. Simulate shipping status webhook payload via Postman.\n4. Verify database state and UI order tracking.',
                'test_scenario_id' => '1. Buat pesanan melalui checkout.\n2. Picu konfirmasi pembayaran.\n3. Simulasikan payload webhook status pengiriman via Postman.\n4. Verifikasi status database dan pelacakan pesanan di UI.',
                'expected_result_en' => 'Order status updates to "Shipped" with valid tracking number and HTTP 200 response.',
                'expected_result_id' => 'Status pesanan diperbarui menjadi "Dikirim" dengan nomor resi valid dan respons HTTP 200.',
                'actual_result_en' => 'Verified status synchronization and payload validation.',
                'actual_result_id' => 'Sinkronisasi status dan validasi payload terverifikasi.',
                'severity' => 'Medium',
                'resolution_status' => 'verified',
                'is_example' => true,
                'is_published' => true,
                'display_order' => 1,
            ]
        );

        QaPortfolio::updateOrCreate(
            ['slug' => 'illustrative-mobile-scan-search-flow'],
            [
                'title_en' => 'Mobile Knowledge App — Scan & Global Search Flow',
                'title_id' => 'Aplikasi Pengetahuan Mobile — Alur Scan & Pencarian Global',
                'context_en' => 'Illustrative QA Case Study — Android & PWA',
                'context_id' => 'Studi Kasus QA Ilustratif — Android & PWA',
                'feature_under_test_en' => 'Camera/Gallery Scan & Global Search Navigation',
                'feature_under_test_id' => 'Scan Kamera/Galeri & Navigasi Pencarian Global',
                'objective_en' => 'Validate negative scenarios (unsupported file, empty query, network timeout) and navigation continuity.',
                'objective_id' => 'Memvalidasi skenario negatif (file tidak didukung, kueri kosong, timeout jaringan) dan kontinuitas navigasi.',
                'test_scenario_en' => '1. Submit empty search query.\n2. Upload oversized or invalid image format.\n3. Verify error handling and recovery.',
                'test_scenario_id' => '1. Kirim kueri pencarian kosong.\n2. Unggah gambar berukuran besar atau format tidak valid.\n3. Verifikasi penanganan error dan pemulihan.',
                'expected_result_en' => 'Clear user-facing validation message without application crash.',
                'expected_result_id' => 'Pesan validasi yang jelas bagi pengguna tanpa aplikasi mengalami crash.',
                'actual_result_en' => 'Graceful error handling verified across test cases.',
                'actual_result_id' => 'Penanganan error yang baik terverifikasi di seluruh test case.',
                'severity' => 'Low',
                'resolution_status' => 'verified',
                'is_example' => true,
                'is_published' => true,
                'display_order' => 2,
            ]
        );

        SocialLink::updateOrCreate(
            ['platform' => 'GitHub'],
            ['label' => 'GitHub', 'url' => 'https://github.com/DewaKusuma', 'display_order' => 1, 'is_published' => true]
        );

        SiteSetting::updateOrCreate(['key' => 'site_name'], ['value' => 'Dewa Kusuma — Portfolio', 'group' => 'general']);
        SiteSetting::updateOrCreate(['key' => 'copyright_text'], ['value' => '© '.date('Y').' I Dewa Gede Kusuma Jaya Dinata', 'group' => 'general']);

        SeoSetting::updateOrCreate(
            ['page_key' => 'home'],
            [
                'meta_title_en' => 'Dewa Kusuma — IT Professional, Web Developer & Software QA',
                'meta_title_id' => 'Dewa Kusuma — Profesional IT, Web Developer & Software QA',
                'meta_description_en' => 'Portfolio of I Dewa Gede Kusuma Jaya Dinata (Dewa Kusuma) — Web Development, Software Quality Assurance, and IT Support based in Bali, Indonesia.',
                'meta_description_id' => 'Portofolio I Dewa Gede Kusuma Jaya Dinata (Dewa Kusuma) — Web Development, Software Quality Assurance, dan IT Support di Bali, Indonesia.',
            ]
        );
    }
}
