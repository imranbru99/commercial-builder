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
                'phone' => '(312) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@spanwrightcommercial.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@spanwrightcommercial.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Spanwright Commercial',
            'company_phone' => '(312) 555-0142',
            'company_email' => 'hello@spanwrightcommercial.example',
            'whatsapp' => '13125550142',
            'service_area' => 'Chicago Loop, River North, West Loop & Near Suburbs',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'TI Superintendent Day', 'sku' => 'CM-SUP-DAY', 'category' => 'service', 'unit_cost' => 520, 'unit_price' => 1250, 'stock_qty' => 999],
            ['name' => 'Night Shift Premium Day', 'sku' => 'CM-NIGHT', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'RFI / Submittal Admin Pack', 'sku' => 'CM-RFI', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Swing Stage Day', 'sku' => 'EQ-SWING', 'category' => 'equipment', 'unit_cost' => 220, 'unit_price' => 0, 'stock_qty' => 4],
            ['name' => 'Jobsite Office Trailer (wk)', 'sku' => 'EQ-TRAIL', 'category' => 'equipment', 'unit_cost' => 350, 'unit_price' => 900, 'stock_qty' => 3],
            ['name' => 'Firestop Material Kit', 'sku' => 'SUP-FIRE', 'category' => 'supplies', 'unit_cost' => 65, 'unit_price' => 180, 'stock_qty' => 25],
            ['name' => 'Ceiling Tile Carton', 'sku' => 'MAT-CEIL', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Turnover Binder Set', 'sku' => 'DOC-TURN', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 30],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Derek Holt', 'email' => 'derek@loopoffices.example', 'phone' => '(312) 555-4301', 'company' => 'Loop Offices LLC', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '150 N Michigan Ave'],
            ['name' => 'Amelia Cho', 'email' => 'amelia@rivernorthretail.example', 'phone' => '(312) 555-4310', 'company' => 'River North Retail', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '400 W Chicago Ave'],
            ['name' => 'Sam Okonkwo', 'email' => 'ops@westloopworks.example', 'phone' => '(312) 555-4399', 'company' => 'West Loop Works', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60661', 'address' => '900 W Fulton Market'],
            ['name' => 'Helen Park', 'email' => 'helen.park@example.com', 'phone' => '(312) 555-4388', 'company' => null, 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60301', 'address' => '123 N Marion St'],
            ['name' => 'Victor Lang', 'email' => 'victor@nearwestmedical.example', 'phone' => '(312) 555-4377', 'company' => 'Near West Medical', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60612', 'address' => '1740 W Taylor St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Loop office TI — floors 12–13', 'service_type' => 'ti', 'status' => 'scheduled', 'sq_ft' => 18000, 'quoted_amount' => 920000],
            ['customer' => 1, 'title' => 'River North retail shell build-out', 'service_type' => 'shell', 'status' => 'in_progress', 'sq_ft' => 4200, 'quoted_amount' => 410000],
            ['customer' => 2, 'title' => 'West Loop light commercial addition', 'service_type' => 'light_commercial', 'status' => 'quoted', 'sq_ft' => 6500, 'quoted_amount' => 780000],
            ['customer' => 3, 'title' => 'Night TI — Near West clinic', 'service_type' => 'night_ti', 'status' => 'completed', 'sq_ft' => 3100, 'quoted_amount' => 265000, 'final_amount' => 259000],
            ['customer' => 4, 'title' => 'Turnover docs — Oak Park suite', 'service_type' => 'turnover', 'status' => 'invoiced', 'sq_ft' => 2400, 'quoted_amount' => 14500, 'final_amount' => 14200],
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
                    'notes' => 'Seeded demo job for Spanwright ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Landlord walk — Loop Offices TI'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Night shift kickoff — Near West Medical'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'kickoff',
                'starts_at' => now()->addDays(2)->setTime(21, 0),
                'ends_at' => now()->addDays(2)->setTime(22, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Mapping Landlord Rules Before a Chicago TI Bid',
                'excerpt' => 'Freight elevators and noise windows belong in the estimate.',
                'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "Spanwright prices after-hours access and building rules before the first dumpster lands.",
            ],
            [
                'title' => 'RFIs That Do Not Stall Opening Day',
                'excerpt' => 'Submittals need owners, not email chains.',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We keep RFIs on the job record with due dates so finishes are not waiting on forgotten samples.",
            ],
            [
                'title' => 'Night-Shift TI Without Morning Complaints',
                'excerpt' => 'Clean corridors are part of the work.',
                'cover' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Night crews leave public areas ready for 7am tenants — documented every morning.",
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
            ['category' => 'issues', 'title' => 'Freight elevator booking conflict', 'body' => "1. Contact building ops immediately.
2. Reschedule deliveries.
3. Update night plan.
4. Log cost impact if any."],
            ['category' => 'issues', 'title' => 'Firestop inspection failed', 'body' => "Photograph deficiencies, remobilize specialty trade, rebook inspection, hold adjacent finishes."],
            ['category' => 'guides', 'title' => 'Tenant prep before TI start', 'body' => "1. Confirm landlord rules packet.
2. Lock finishes.
3. Share IT/AV vendors.
4. Approve after-hours plan."],
            ['category' => 'guides', 'title' => 'From bid to first demolition', 'body' => "Bid.
Award.
Submittals.
Permits.
Mobilization."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add tenants/landlords.
2. Create a TI job.
3. Schedule walks and night shifts.
4. Track materials and submittals.
5. Invoice pay apps and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Submittal log missing ceiling tiles', 'body' => "Add SKU to job materials, attach product data, update submittal status."],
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
