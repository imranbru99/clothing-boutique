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
                'phone' => '(503) 555-0411',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@threadhaven.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@threadhaven.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0411',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Threadhaven Atelier',
            'company_phone' => '(503) 555-0411',
            'company_email' => 'hello@threadhaven.example',
            'whatsapp' => '15035550411',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Multnomah County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Linen Blend Blazer', 'sku' => 'CL-BLZ-1', 'category' => 'retail', 'unit_cost' => 89, 'unit_price' => 248, 'stock_qty' => 14],
            ['name' => 'Wide-Leg Trouser', 'sku' => 'CL-TR-2', 'category' => 'retail', 'unit_cost' => 54, 'unit_price' => 168, 'stock_qty' => 22],
            ['name' => 'Silk Camisole', 'sku' => 'CL-CAM-3', 'category' => 'retail', 'unit_cost' => 28, 'unit_price' => 92, 'stock_qty' => 30],
            ['name' => 'Merino Crew Sweater', 'sku' => 'CL-MER-4', 'category' => 'retail', 'unit_cost' => 62, 'unit_price' => 188, 'stock_qty' => 18],
            ['name' => 'Alteration Ticket (hem)', 'sku' => 'SVC-HEM-1', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Styling Session (60m)', 'sku' => 'SVC-STY-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Wardrobe Edit Visit', 'sku' => 'SVC-EDIT-1', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Garment Steamer (floor)', 'sku' => 'EQ-STM-1', 'category' => 'equipment', 'unit_cost' => 75, 'unit_price' => 0, 'stock_qty' => 4],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Chen', 'email' => 'ava@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1100 NW Glisan'],
            ['name' => 'Jordan Ellis', 'email' => 'jordan@pearlagency.example', 'phone' => '(503) 555-3310', 'company' => 'Pearl Agency', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '2200 NW Lovejoy'],
            ['name' => 'Mina Park', 'email' => 'mina@lakeoswego.example', 'phone' => '(503) 555-3399', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '400 A Ave'],
            ['name' => 'Sam Rivera', 'email' => 'sam@beavertonstudio.example', 'phone' => '(503) 555-3188', 'company' => 'Beaverton Studio', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '12375 SW Broadway'],
            ['name' => 'Elena Brooks', 'email' => 'elena@example.com', 'phone' => '(503) 555-3177', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1400 SE Hawthorne'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Styling + hem — spring capsule', 'service_type' => 'style', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Agency wardrobe edit', 'service_type' => 'edit', 'status' => 'in_progress', 'sq_ft' => 18, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Bridal party fittings', 'service_type' => 'bridal', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 650],
            ['customer' => 3, 'title' => 'Private shopping — LO client', 'service_type' => 'private', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 740, 'final_amount' => 740],
            ['customer' => 4, 'title' => 'Alterations batch — Rivera', 'service_type' => 'alter', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 180, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Threadhaven ERP.',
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
            ['title' => 'Styling — Ava Chen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'style',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bridal pins — Pearl Agency'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'alter',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Build a Portland Capsule That Survives Rain',
                'excerpt' => 'Layering rules for damp springs without overbuying.',
                'cover' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Threadhaven starts with breathable bases, one structured jacket, and shoes that handle sidewalk spray — then edits the rest.",
            ],
            [
                'title' => 'Why Alterations Belong With the Sale',
                'excerpt' => 'Pins today beat returns next week.',
                'cover' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We ticket hems and take-ins at checkout so fit notes live on the order, not a sticky note.",
            ],
            [
                'title' => 'Private Shopping Without the Pressure',
                'excerpt' => 'Quiet hours for clients who hate crowded racks.',
                'cover' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1200&q=80',
                'body' => "After-hours appointments keep stylists focused and inventory counted accurately.",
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
            ['category' => 'issues', 'title' => 'Wrong size after online hold', 'body' => "Bring the piece in; we re-fit and ticket an exchange or alteration from the order record."],
            ['category' => 'issues', 'title' => 'Hem too short after first wear', 'body' => "Schedule a re-pin. We keep original ticket notes when fabric allows a drop."],
            ['category' => 'guides', 'title' => 'First styling session checklist', 'body' => "Share occasion, size range, and fabric sensitivities. Arrive 5 minutes early for quiet pull time."],
            ['category' => 'guides', 'title' => 'From fitting to pickup', 'body' => "Day 0: Style + pin.
Alteration ticket.
QC on rack.
Pickup SMS."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a fitting order.
3. Schedule styling.
4. Track SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: fittings and appointments."],
            ['category' => 'troubleshoot', 'title' => 'SKU shows in stock but rack empty', 'body' => "Recount and adjust stock_qty. Check open fitting holds."],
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
