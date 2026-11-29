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
                'phone' => '(617) 555-4205',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ledgercrest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-4205',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'voyages@ledgercrest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-4205',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ledgercrest Private Voyages',
            'company_phone' => '(617) 555-4205',
            'company_email' => 'hello@ledgercrest.example',
            'whatsapp' => '16175554205',
            'service_area' => 'Boston, New England & U.S. private-banking travel corridors',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Client Brief', 'sku' => 'LC-BRIEF', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Villa Match Desk', 'sku' => 'LC-VILLA', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Voyage Itinerary', 'sku' => 'LC-VOY', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Kit Packet Routing', 'sku' => 'LC-KIT', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Suite Lodging Desk', 'sku' => 'LC-LODGE', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Private Welcome Pack', 'sku' => 'LC-PACK', 'category' => 'supplies', 'unit_cost' => 30, 'unit_price' => 0, 'stock_qty' => 18],
            ['name' => 'Private Advisor Add-On', 'sku' => 'LC-PRIV', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 550, 'stock_qty' => 999],
            ['name' => 'Voyage-Week Support Day', 'sku' => 'LC-SUP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 240, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(617) 555-4305', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02110', 'address' => '100 Federal St'],
            ['name' => 'Evan Brooks', 'email' => 'evan@backbaywealth.example', 'phone' => '(617) 555-4314', 'company' => 'Back Bay Wealth Collective', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '100 Commonwealth Ave'],
            ['name' => 'Maya Quinn', 'email' => 'ops@cambridgeserve.example', 'phone' => '(617) 555-4395', 'company' => 'Cambridge Serve Collective', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '200 Mass Ave'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(617) 555-4284', 'company' => null, 'city' => 'Brookline', 'state' => 'MA', 'zip' => '02445', 'address' => '222 Beacon St'],
            ['name' => 'Avery Ng', 'email' => 'avery@ledgercrestnet.example', 'phone' => '(617) 555-4273', 'company' => 'Ledgercrest Network', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02109', 'address' => '300 State St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 680],
            ['customer' => 1, 'title' => 'Villa - Back Bay Wealth', 'service_type' => 'villa', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 1200],
            ['customer' => 2, 'title' => 'Voyage - Cambridge Serve', 'service_type' => 'voyage', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 185, 'final_amount' => 185],
            ['customer' => 4, 'title' => 'Lodging - Ledgercrest Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 320, 'final_amount' => 320],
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
                    'notes' => 'Seeded demo job for Ledgercrest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Villa - Back Bay Wealth'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'villa',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Client Briefs Need Villa Windows on Day One',
                'excerpt' => 'A vague villa list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ledgercrest keeps suite holds and kit counts on one Boston board.",
            ],
            [
                'title' => 'Voyage Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a private-banking travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1200&q=80',
                'body' => "Voyage jobs attach transfer notes before tickets lock.",
            ],
            [
                'title' => 'Kit Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose welcome counts.',
                'cover' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per voyage.",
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
            ['category' => 'issues', 'title' => 'Villa cancelled after voyage days locked', 'body' => "Open the villa desk, hold voyage days, then update the trip with alternate villas."],
            ['category' => 'issues', 'title' => 'Kit packet short mid-voyage', 'body' => "Pull the kit board, reissue packet notes, then confirm with the suite desk."],
            ['category' => 'guides', 'title' => 'First private-banking travel intake checklist', 'body' => "1. List goals and privacy band.
2. Note villa preferences.
3. Share transfer windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last suite morning', 'body' => "Client brief.
Villa match.
Voyage itinerary.
Kit packet.
Suite lodging.
Voyage-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create voyages.
3. Schedule briefs.
4. Track welcome packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: voyages, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-voyage', 'body' => "Reconcile issued packs against open voyages, restock, and pause add-ons until counts match."],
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
