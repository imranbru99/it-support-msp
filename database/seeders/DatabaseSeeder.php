<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(214) 555-0464',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stacknest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(214) 555-0464',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'noc@stacknest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(214) 555-0464',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stacknest MSP',
            'company_phone' => '(214) 555-0464',
            'company_email' => 'hello@stacknest.example',
            'whatsapp' => '12145550464',
            'service_area' => 'Dallas, Plano, Irving, Arlington & DFW metro',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Helpdesk Seat / Month', 'sku' => 'SN-HD', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Endpoint Management Seat', 'sku' => 'SN-EP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Backup Monitor Seat', 'sku' => 'SN-BK', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Security Hardening Project', 'sku' => 'SN-SEC', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 3200, 'stock_qty' => 999],
            ['name' => 'Onsite Project Day', 'sku' => 'SN-ONS', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Network Cable Kit', 'sku' => 'SUP-CAB', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 80],
            ['name' => 'Spare Laptop Loaner', 'sku' => 'EQ-LAP', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Firewall Appliance Credit', 'sku' => 'SUP-FW', 'category' => 'supplies', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Taylor Brooks', 'email' => 'taylor@example.com', 'phone' => '(214) 555-3301', 'company' => null, 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75201', 'address' => '1801 N Lamar St'],
            ['name' => 'Morgan Ellis', 'email' => 'morgan@planolegal.example', 'phone' => '(214) 555-3310', 'company' => 'Plano Legal Group', 'city' => 'Plano', 'state' => 'TX', 'zip' => '75024', 'address' => '5700 Granite Pkwy'],
            ['name' => 'Chris Diaz', 'email' => 'ops@irvinglogistics.example', 'phone' => '(214) 555-3399', 'company' => 'Irving Logistics', 'city' => 'Irving', 'state' => 'TX', 'zip' => '75038', 'address' => '220 E Las Colinas'],
            ['name' => 'Jamie Park', 'email' => 'jamie.park@example.com', 'phone' => '(214) 555-3188', 'company' => null, 'city' => 'Arlington', 'state' => 'TX', 'zip' => '76010', 'address' => '100 Center St'],
            ['name' => 'Riley Nguyen', 'email' => 'riley@dfwclinic.example', 'phone' => '(214) 555-3177', 'company' => 'DFW Clinic Network', 'city' => 'Dallas', 'state' => 'TX', 'zip' => '75231', 'address' => '8300 Douglas Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Helpdesk onboard — Brooks', 'service_type' => 'helpdesk', 'status' => 'scheduled', 'sq_ft' => 22, 'quoted_amount' => 990],
            ['customer' => 1, 'title' => 'Endpoint rollout — Plano Legal', 'service_type' => 'endpoint', 'status' => 'in_progress', 'sq_ft' => 48, 'quoted_amount' => 1344],
            ['customer' => 2, 'title' => 'Backup monitor — Irving Logistics', 'service_type' => 'backup', 'status' => 'quoted', 'sq_ft' => 35, 'quoted_amount' => 630],
            ['customer' => 3, 'title' => 'Security hardening — Park', 'service_type' => 'security', 'status' => 'completed', 'sq_ft' => 15, 'quoted_amount' => 3200, 'final_amount' => 3150],
            ['customer' => 4, 'title' => 'Office move IT — DFW Clinic', 'service_type' => 'project', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 4800, 'final_amount' => 4800],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Stacknest ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Assessment — Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'assessment',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Patch window — Plano Legal'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'maintenance',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(20, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Tickets Without Root Cause Are Just Delay',
                'excerpt' => 'Reboots are not documentation.',
                'cover' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stacknest requires notes and next steps on every ticket so patterns become visible.",
            ],
            [
                'title' => 'Backups That Have Never Been Restored Are Fiction',
                'excerpt' => 'Test restores beat hope.',
                'cover' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule restore drills and log results on the client record.",
            ],
            [
                'title' => 'MFA Rollouts That Respect Front-Desk Reality',
                'excerpt' => 'Security that breaks clinics fails.',
                'cover' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hardening projects include user timing and exception lists.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Recurring printer / Wi-Fi tickets', 'body' => "Review network notes on the job. Check DHCP and driver inventory. Schedule a network support visit."],
            ['category' => 'issues', 'title' => 'Backup job failed overnight', 'body' => "Check monitor alerts. Verify storage quota. Run a test restore. Update the ticket."],
            ['category' => 'guides', 'title' => 'Prep for an IT assessment', 'body' => "1. List critical apps.
2. Share admin contacts.
3. Note after-hours needs.
4. Inventory approximate device count."],
            ['category' => 'guides', 'title' => 'From assessment to managed onboarding', 'body' => "Assess.
Quote.
Onboard agents.
Baseline.
SLA kickoff.
First month review."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a ticket/job.
3. Schedule maintenance.
4. Track endpoints and kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Loaner laptop stock shows zero', 'body' => "Check open projects holding equipment. Return loaners after close. Adjust inventory."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
