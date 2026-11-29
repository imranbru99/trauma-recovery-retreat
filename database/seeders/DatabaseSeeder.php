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
                'phone' => '(505) 555-3804',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@anchora.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(505) 555-3804',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@anchora.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(505) 555-3804',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchora Trauma Sanctuaries',
            'company_phone' => '(505) 555-3804',
            'company_email' => 'hello@anchora.example',
            'whatsapp' => '15055553804',
            'service_area' => 'Santa Fe, Northern New Mexico & U.S. trauma recovery retreat corridors',
            'tax_rate' => '8.3125',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'AN-BRIEF', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Grounding Match Desk', 'sku' => 'AN-GROUND', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 560, 'stock_qty' => 999],
            ['name' => 'Sanctuary Calendar', 'sku' => 'AN-CAL', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 235, 'stock_qty' => 999],
            ['name' => 'Care Kit Routing', 'sku' => 'AN-KIT', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 105, 'stock_qty' => 999],
            ['name' => 'Sanctuary Lodging Desk', 'sku' => 'AN-LODGE', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Care Credit Pack', 'sku' => 'AN-CARE', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 22],
            ['name' => 'Private Facilitator Add-On', 'sku' => 'AN-PRIV', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 310, 'stock_qty' => 999],
            ['name' => 'Stay-Week Support Day', 'sku' => 'AN-SUP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 140, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(505) 555-3901', 'company' => null, 'city' => 'Santa Fe', 'state' => 'NM', 'zip' => '87501', 'address' => '150 Washington Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@taosground.example', 'phone' => '(505) 555-3910', 'company' => 'Taos Ground Collective', 'city' => 'Taos', 'state' => 'NM', 'zip' => '87571', 'address' => '100 Paseo del Pueblo'],
            ['name' => 'Maya Quinn', 'email' => 'ops@espanolaserve.example', 'phone' => '(505) 555-3999', 'company' => 'Espanola Serve Collective', 'city' => 'Espanola', 'state' => 'NM', 'zip' => '87532', 'address' => '200 N Riverside Dr'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(505) 555-3188', 'company' => null, 'city' => 'Los Alamos', 'state' => 'NM', 'zip' => '87544', 'address' => '222 Central Ave'],
            ['name' => 'Avery Ng', 'email' => 'avery@anchoranet.example', 'phone' => '(505) 555-3177', 'company' => 'Anchora Network', 'city' => 'Santa Fe', 'state' => 'NM', 'zip' => '87505', 'address' => '300 Cerrillos Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 295],
            ['customer' => 1, 'title' => 'Grounding - Taos Ground', 'service_type' => 'grounding', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 560],
            ['customer' => 2, 'title' => 'Calendar - Espanola Serve', 'service_type' => 'calendar', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 235],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 105, 'final_amount' => 105],
            ['customer' => 4, 'title' => 'Lodging - Anchora Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 195, 'final_amount' => 195],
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
                    'notes' => 'Seeded demo job for Anchora ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.3125/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.3125/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.3125/100), 2) : 0,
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
            ['title' => 'Grounding - Taos Ground'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'grounding',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Grounding Windows on Day One',
                'excerpt' => 'A vague circle list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1200&q=80',
                'body' => "Anchora keeps quiet holds and care counts on one Santa Fe board.",
            ],
            [
                'title' => 'Sanctuary Calendars Fail Without Quieter Backups',
                'excerpt' => 'A pin alone is not a trauma recovery plan.',
                'cover' => 'https://images.unsplash.com/photo-1462536943532-57a6290d0cdb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Calendar jobs attach circle notes before arrival locks.",
            ],
            [
                'title' => 'Care Kits Need Inventory Credits',
                'excerpt' => 'Group chats lose journal counts.',
                'cover' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Grounding cancelled after lodging days locked', 'body' => "Open the grounding desk, hold lodging days, then update the stay with alternate circles."],
            ['category' => 'issues', 'title' => 'Care kit short mid-retreat', 'body' => "Pull the kit board, reissue pack notes, then confirm with the facilitator desk."],
            ['category' => 'guides', 'title' => 'First trauma recovery retreat intake checklist', 'body' => "1. List goals and dates.
2. Note grounding preferences.
3. Share quiet windows.
4. Flag care budget band."],
            ['category' => 'guides', 'title' => 'From intake to last steady morning', 'body' => "Intake.
Grounding match.
Sanctuary calendar.
Care kit routing.
Sanctuary lodging.
Stay-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create sanctuary stays.
3. Schedule intakes.
4. Track care kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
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
