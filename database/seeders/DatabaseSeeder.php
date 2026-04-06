<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@crm.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $user1 = User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@crm.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $user2 = User::create([
            'name' => 'María López',
            'email' => 'maria@crm.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        $companies = [
            ['name' => 'TechCorp Solutions', 'industry' => 'Tecnología', 'phone' => '+1 555-0101', 'email' => 'contact@techcorp.com', 'website' => 'https://techcorp.com', 'assigned_user_id' => $admin->id],
            ['name' => 'Global Industries', 'industry' => 'Manufactura', 'phone' => '+1 555-0102', 'email' => 'info@globalind.com', 'website' => 'https://globalind.com', 'assigned_user_id' => $user1->id],
            ['name' => 'Marketing Pro', 'industry' => 'Marketing', 'phone' => '+1 555-0103', 'email' => 'hello@marketingpro.com', 'website' => 'https://marketingpro.com', 'assigned_user_id' => $user2->id],
            ['name' => 'Finance Hub', 'industry' => 'Finanzas', 'phone' => '+1 555-0104', 'email' => 'admin@financehub.com', 'website' => 'https://financehub.com', 'assigned_user_id' => $admin->id],
            ['name' => 'Health Plus', 'industry' => 'Salud', 'phone' => '+1 555-0105', 'email' => 'contact@healthplus.com', 'website' => 'https://healthplus.com', 'assigned_user_id' => $user1->id],
        ];

        foreach ($companies as $c) {
            Company::create($c);
        }

        $contacts = [
            ['first_name' => 'Carlos', 'last_name' => 'García', 'email' => 'carlos@techcorp.com', 'phone' => '+1 555-1001', 'job_title' => 'CTO', 'company_id' => 1, 'assigned_user_id' => $admin->id, 'status' => 'activo'],
            ['first_name' => 'Ana', 'last_name' => 'Martínez', 'email' => 'ana@techcorp.com', 'phone' => '+1 555-1002', 'job_title' => 'Gerente de Ventas', 'company_id' => 1, 'assigned_user_id' => $admin->id, 'status' => 'activo'],
            ['first_name' => 'Roberto', 'last_name' => 'Sánchez', 'email' => 'roberto@globalind.com', 'phone' => '+1 555-1003', 'job_title' => 'Director de Operaciones', 'company_id' => 2, 'assigned_user_id' => $user1->id, 'status' => 'activo'],
            ['first_name' => 'Laura', 'last_name' => 'Fernández', 'email' => 'laura@marketingpro.com', 'phone' => '+1 555-1004', 'job_title' => 'Directora de Marketing', 'company_id' => 3, 'assigned_user_id' => $user2->id, 'status' => 'nuevo'],
            ['first_name' => 'Miguel', 'last_name' => 'Torres', 'email' => 'miguel@financehub.com', 'phone' => '+1 555-1005', 'job_title' => 'CFO', 'company_id' => 4, 'assigned_user_id' => $admin->id, 'status' => 'activo'],
            ['first_name' => 'Sofia', 'last_name' => 'Ramírez', 'email' => 'sofia@healthplus.com', 'phone' => '+1 555-1006', 'job_title' => 'Directora Médica', 'company_id' => 5, 'assigned_user_id' => $user1->id, 'status' => 'inactivo'],
            ['first_name' => 'Diego', 'last_name' => 'López', 'email' => 'diego@techcorp.com', 'phone' => '+1 555-1007', 'job_title' => 'Desarrollador Senior', 'company_id' => 1, 'assigned_user_id' => $admin->id, 'status' => 'nuevo'],
            ['first_name' => 'Elena', 'last_name' => 'Gómez', 'email' => 'elena@globalind.com', 'phone' => '+1 555-1008', 'job_title' => 'Ingeniera de Producción', 'company_id' => 2, 'assigned_user_id' => $user1->id, 'status' => 'activo'],
        ];

        foreach ($contacts as $c) {
            Contact::create($c);
        }

        $leads = [
            ['title' => 'Implementación ERP', 'contact_id' => 1, 'company_id' => 1, 'estimated_value' => 25000, 'stage' => 'propuesta', 'status' => 'abierto', 'expected_close_date' => now()->addDays(30), 'assigned_user_id' => $admin->id],
            ['title' => 'Consultoría Marketing Digital', 'contact_id' => 4, 'company_id' => 3, 'estimated_value' => 8000, 'stage' => 'negociacion', 'status' => 'abierto', 'expected_close_date' => now()->addDays(15), 'assigned_user_id' => $user2->id],
            ['title' => 'Sistema de Facturación', 'contact_id' => 5, 'company_id' => 4, 'estimated_value' => 15000, 'stage' => 'contactado', 'status' => 'abierto', 'expected_close_date' => now()->addDays(45), 'assigned_user_id' => $admin->id],
            ['title' => 'Desarrollo App Móvil', 'contact_id' => 7, 'company_id' => 1, 'estimated_value' => 35000, 'stage' => 'nuevo', 'status' => 'abierto', 'expected_close_date' => now()->addDays(60), 'assigned_user_id' => $admin->id],
            ['title' => 'Optimización Procesos', 'contact_id' => 3, 'company_id' => 2, 'estimated_value' => 12000, 'stage' => 'propuesta', 'status' => 'abierto', 'expected_close_date' => now()->addDays(20), 'assigned_user_id' => $user1->id],
            ['title' => 'Proyecto CRM', 'contact_id' => 1, 'company_id' => 1, 'estimated_value' => 18000, 'stage' => 'ganado', 'status' => 'ganado', 'expected_close_date' => now()->subDays(5), 'assigned_user_id' => $admin->id],
            ['title' => 'Auditoría Financiera', 'contact_id' => 5, 'company_id' => 4, 'estimated_value' => 5000, 'stage' => 'perdido', 'status' => 'perdido', 'assigned_user_id' => $admin->id],
        ];

        foreach ($leads as $l) {
            Lead::create($l);
        }

        $activities = [
            ['type' => 'llamada', 'subject' => 'Llamada de seguimiento', 'description' => 'Discuss project requirements', 'scheduled_at' => now()->addDays(1), 'contact_id' => 1, 'lead_id' => 1, 'user_id' => $admin->id, 'is_completed' => false],
            ['type' => 'reunion', 'subject' => 'Reunión de presentación', 'description' => 'Present proposal to stakeholders', 'scheduled_at' => now()->addDays(3), 'contact_id' => 4, 'lead_id' => 2, 'user_id' => $user2->id, 'is_completed' => false],
            ['type' => 'email', 'subject' => 'Enviar propuesta', 'description' => 'Send revised proposal', 'scheduled_at' => now()->addDays(2), 'contact_id' => 3, 'lead_id' => 5, 'user_id' => $user1->id, 'is_completed' => false],
            ['type' => 'tarea', 'subject' => 'Preparar demo', 'description' => 'Prepare product demo', 'scheduled_at' => now()->addDays(5), 'contact_id' => 7, 'lead_id' => 4, 'user_id' => $admin->id, 'is_completed' => false],
            ['type' => 'nota', 'subject' => 'Notas de reunión', 'description' => 'Meeting went well, client interested', 'scheduled_at' => now()->subDays(1), 'contact_id' => 1, 'lead_id' => 6, 'user_id' => $admin->id, 'is_completed' => true],
            ['type' => 'llamada', 'subject' => 'Llamada inicial', 'description' => 'Initial call with client', 'scheduled_at' => now()->subDays(3), 'contact_id' => 4, 'lead_id' => 2, 'user_id' => $user2->id, 'is_completed' => true],
        ];

        foreach ($activities as $a) {
            Activity::create($a);
        }
    }
}
