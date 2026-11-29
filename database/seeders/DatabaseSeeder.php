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
                'phone' => '(503) 555-0225',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cheekcanvas.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0225',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'artist@cheekcanvas.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0225',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cheekcanvas Face Art',
            'company_phone' => '(503) 555-0225',
            'company_email' => 'hello@cheekcanvas.example',
            'whatsapp' => '15035550225',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pro Face Paint Kit', 'sku' => 'FP-KIT-1', 'category' => 'paint', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Sponge Pack (50)', 'sku' => 'FP-SPG-50', 'category' => 'hygiene', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Brush Set Pro', 'sku' => 'FP-BRUSH-1', 'category' => 'tools', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Cosmetic Glitter Jar', 'sku' => 'FP-GLIT-1', 'category' => 'glitter', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Gem Sheet Pack', 'sku' => 'FP-GEM-1', 'category' => 'glitter', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Shade Tent (day)', 'sku' => 'FP-TENT-1', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 75, 'stock_qty' => 6],
            ['name' => 'Artist Hour', 'sku' => 'SVC-ART-HR', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Design Menu Custom', 'sku' => 'SVC-MENU-1', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 80, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Torres', 'email' => 'lila@portlandbirthdays.example', 'phone' => '(503) 555-3601', 'company' => 'Portland Birthdays Co', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97227', 'address' => '2200 N Williams Ave'],
            ['name' => 'Owen Park', 'email' => 'owen@beavertonschools.example', 'phone' => '(503) 555-3610', 'company' => 'Beaverton Schools PTA', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '16550 SW Merlo Rd'],
            ['name' => 'Maya Singh', 'email' => 'maya@lakeoswegoparks.example', 'phone' => '(503) 555-3699', 'company' => 'Lake Oswego Parks', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Noah Reed', 'email' => 'noah@willamettefest.example', 'phone' => '(503) 555-3688', 'company' => 'Willamette Fest', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1000 SE Hawthorne Blvd'],
            ['name' => 'Grace Kim', 'email' => 'grace@pearlparties.example', 'phone' => '(503) 555-3677', 'company' => 'Pearl Parties', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Couch St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Birthday full-face — Portland Birthdays', 'service_type' => 'full_face', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'PTA cheek art — Beaverton', 'service_type' => 'cheek', 'status' => 'in_progress', 'sq_ft' => 60, 'quoted_amount' => 780],
            ['customer' => 2, 'title' => 'Parks glitter bar — Lake Oswego', 'service_type' => 'glitter', 'status' => 'quoted', 'sq_ft' => 80, 'quoted_amount' => 960],
            ['customer' => 3, 'title' => 'Festival block — Willamette Fest', 'service_type' => 'festival', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 1450, 'final_amount' => 1420],
            ['customer' => 4, 'title' => 'Adult metallics — Pearl Parties', 'service_type' => 'adult', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 680, 'final_amount' => 680],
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
                    'notes' => 'Seeded demo job for Cheekcanvas ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Artist block — Portland Birthdays'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'party',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(16, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Site check — Willamette Fest'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'survey',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Full-Face vs Cheek Art Timing',
                'excerpt' => 'Match the menu to the guest count.',
                'cover' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cheekcanvas uses boards that keep birthday lines under control.",
            ],
            [
                'title' => 'Hygiene Kits Parents Notice',
                'excerpt' => 'Sponges are inventory.',
                'cover' => 'https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We load wipe and sponge counts against expected faces.",
            ],
            [
                'title' => 'Festival Blocks Without Burnout',
                'excerpt' => 'Breaks are part of the quote.',
                'cover' => 'https://images.unsplash.com/photo-1516627142030-a162ef3f0389?auto=format&fit=crop&w=1200&q=80',
                'body' => "Artist hours include shade and break windows for long events.",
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
            ['category' => 'issues', 'title' => 'Paint drying too fast outdoors', 'body' => "1. Add shade.
2. Mist lightly.
3. Swap to creamier palette.
4. Shorten detailed designs."],
            ['category' => 'issues', 'title' => 'Parent asks about allergies', 'body' => "Share ingredient notes, offer patch test time, avoid glitter near eyes, log sensitivity."],
            ['category' => 'guides', 'title' => 'Prep checklist before party day', 'body' => "1. Confirm design menu.
2. Count sponges and paint.
3. Print travel window.
4. Pack wipe stock."],
            ['category' => 'guides', 'title' => 'From booking to wrap', 'body' => "Deposit.
Menu pick.
Travel.
Paint block.
Wrap.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add party clients.
2. Create an artist booking.
3. Schedule blocks.
4. Track paint and sponges.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: event notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Sponge inventory shows zero', 'body' => "Return unused packs. Adjust after kit count. Check open festival blocks."],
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
