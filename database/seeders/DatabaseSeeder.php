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
                'phone' => '(928) 555-3302',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@veilspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(928) 555-3302',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tours@veilspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(928) 555-3302',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Veilspan Stargaze Tours',
            'company_phone' => '(928) 555-3302',
            'company_email' => 'hello@veilspan.example',
            'whatsapp' => '19285553302',
            'service_area' => 'Flagstaff, Northern Arizona & U.S. stargazing tour corridors',
            'tax_rate' => '9.18',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Veil Brief', 'sku' => 'VS-BRIEF', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Lodge Match Desk', 'sku' => 'VS-LODGE', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Sky Stack', 'sku' => 'VS-SKY', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'VS-KIT', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'VS-XFER', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Stargaze Credit Pack', 'sku' => 'VS-VEIL', 'category' => 'supplies', 'unit_cost' => 64, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Private Guide Add-On', 'sku' => 'VS-PRIV', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'VS-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 105, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(928) 555-3901', 'company' => null, 'city' => 'Flagstaff', 'state' => 'AZ', 'zip' => '86001', 'address' => '101 W Aspen Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@peakveil.example', 'phone' => '(928) 555-3910', 'company' => 'Peak Veil Collective', 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '100 Brewer Rd'],
            ['name' => 'Maya Quinn', 'email' => 'ops@coconinoserve.example', 'phone' => '(928) 555-3999', 'company' => 'Coconino Serve Collective', 'city' => 'Williams', 'state' => 'AZ', 'zip' => '86046', 'address' => '200 Railroad Ave'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(928) 555-3188', 'company' => null, 'city' => 'Winslow', 'state' => 'AZ', 'zip' => '86047', 'address' => '222 N Kinsley Ave'],
            ['name' => 'Avery Ng', 'email' => 'avery@veilspannet.example', 'phone' => '(928) 555-3177', 'company' => 'Veilspan Network', 'city' => 'Flagstaff', 'state' => 'AZ', 'zip' => '86004', 'address' => '300 S Milton Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 245],
            ['customer' => 1, 'title' => 'Lodge - Peak Veil', 'service_type' => 'lodge', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Sky - Coconino Serve', 'service_type' => 'sky', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 185],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Transfer - Veilspan Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 140, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Veilspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.18/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.18/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.18/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lodge - Peak Veil'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lodge',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Veil Briefs Need Lodge Windows on Day One',
                'excerpt' => 'A vague region list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1483921029232-fee224664db7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Veilspan keeps sky holds and kit counts on one Flagstaff board.",
            ],
            [
                'title' => 'Sky Stacks Fail Without Cloud Backups',
                'excerpt' => 'A pin alone is not a stargazing plan.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sky jobs attach constellation notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose optic counts.',
                'cover' => 'https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per tour.",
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
            ['category' => 'issues', 'title' => 'Lodge cancelled after sky nights locked', 'body' => "Open the lodge desk, hold sky days, then update the tour with alternate cabins."],
            ['category' => 'issues', 'title' => 'Kit short mid-circuit', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First stargazing brief checklist', 'body' => "1. List regions and dates.
2. Note lodge preferences.
3. Share sky windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last constellation night', 'body' => "Brief.
Lodge match.
Sky stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create stargaze tours.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tours, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-tour', 'body' => "Reconcile issued packs against open tours, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
