# Masar School Management System

## 1. Product Overview
Masar is a Laravel-based school management platform that centralizes administration, academic workflows, finance, transportation, and communication for schools. It supports administrators, teachers, parents, and students with role-specific dashboards and workflows.

## 2. Goals & Objectives
- Provide a unified school operations hub for administrators and staff.
- Automate student lifecycle management: enrollment, promotion, and graduation.
- Manage financial operations: fee definitions, invoices, receipts, processing fees, and expenses.
- Track attendance and academic performance.
- Manage transportation and bus monitoring.
- Enable parent/student access to personal and child-related information.
- Support multilingual, localized interfaces.

## 3. User Personas
### Super Admin / School Admin
- Manage schools, settings, academic structures, users, buses, and finances.
- View dashboards and reports.

### Teacher
- Manage classroom assignments and subjects.
- Monitor student academic data.

### Parent
- View child academic and finance reports.
- Access child-related school information.

### Student
- View personal dashboard.
- Access monthly marks and attendance summaries.

## 4. Core Features
### Academic Management
- Schools management.
- Stages, grades, sections, and subject management.
- Student CRUD and enrollment workflows.
- Promotion and graduation processes.
- Graduated student administration.

### Financial Management
- Fee management.
- Fee invoices and student receipts.
- Processing fees and expense tracking.
- Parent fee report access.

### Attendance
- Track student attendance.
- Search and report attendance by section.

### Library
- Manage library resources.
- Download library attachments.

### Transportation
- Manage school buses.
- Assign students to buses.
- View bus locations on maps.

### User & Access Management
- Jetstream-based authentication with Sanctum.
- Role-specific route groups for parents, teachers, and students.
- School settings management.
- Multilingual support with JSON language files.

### Notifications & Events
- Real-time notifications using Pusher and Vonage.
- Event/listener architecture for school events.

## 5. Technical Architecture
### Backend
- Laravel 12.
- Repository pattern in `app/Repositories/`.
- DTOs in `app/DTOs/`.
- Events in `app/Events/`.
- Listeners in `app/Listeners/`.
- Traits in `app/Traits/`.

### Frontend
- Inertia.js + Vue 3.
- TailwindCSS styling.
- Laravel Jetstream authentication scaffolding.
- Vite build system.

### Packages
- `spatie/laravel-translatable`
- `tightenco/ziggy`
- `pusher/pusher-php-server`
- `laravel/vonage-notification-channel`

## 6. Functional Requirements
### Admin / Superadmin
- CRUD for schools, stages, grades, sections, subjects, teachers, and buses.
- Configure school settings.
- Manage fees, invoices, receipts, processing fees, and expenses.
- Execute promotions and rollback operations.
- Manage graduated students.
- Access administrative dashboards.

### Student
- Access student dashboard.
- View monthly academic marks and attendance information.

### Teacher
- Access teacher dashboard.
- Manage and view assigned class data.

### Parent
- Access children management dashboard.
- View fee reports and child progress.

## 7. Non-Functional Requirements
- Compatible with PHP 8.2+.
- Works in Windows/XAMPP and standard PHP stacks.
- Responsive UI with Vue 3 and TailwindCSS.
- Secure authentication via Jetstream and Sanctum.
- Support multilingual localization.
- Maintainable architecture using repositories and DTOs.

## 8. Assumptions
- Jetstream handles authentication and session management.
- Role authorization is enforced via middleware/controllers.
- User data is scoped by school and authenticated user context.
- Bus map features rely on frontend map integration.
- Parent, teacher, and student modules are separated by route definitions.

## 9. Success Metrics
- Admin can manage school entities through the UI.
- Fee and invoice processes work correctly.
- Promotion and graduation workflows complete successfully.
- Attendance reports are accurate.
- Parents can access children and fee reports.
- Students can view monthly marks and academic summaries.

## 10. Recommended Next Steps
- Review controllers and route definitions for exact role capabilities.
- Add a role-capability matrix for admin, teacher, parent, and student users.
- Define MVP scope with epic-level user stories.
- Create UI flow diagrams for dashboard and major workflows.
