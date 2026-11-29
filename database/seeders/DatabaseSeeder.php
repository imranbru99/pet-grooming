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
                'phone' => '(512) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@whiskerwellgrooming.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'salon@whiskerwellgrooming.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Whiskerwell Grooming',
            'company_phone' => '(512) 555-0191',
            'company_email' => 'hello@whiskerwellgrooming.example',
            'whatsapp' => '15125550191',
            'service_area' => 'South Austin, Zilker, Barton Hills & nearby neighborhoods',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full Groom Visit', 'sku' => 'GR-FULL', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Bath & Brush', 'sku' => 'GR-BATH', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Breed Cut Add-On', 'sku' => 'GR-BREED', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 30, 'stock_qty' => 999],
            ['name' => 'Deshed Package', 'sku' => 'GR-DESH', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Nail Trim', 'sku' => 'GR-NAIL', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Puppy Intro', 'sku' => 'GR-PUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 40, 'stock_qty' => 999],
            ['name' => 'Hypo Shampoo Bottle', 'sku' => 'RTL-SHAM', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 70],
            ['name' => 'Ear Cleaner Pack', 'sku' => 'RTL-EAR', 'category' => 'retail', 'unit_cost' => 3, 'unit_price' => 12, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Lamar Blvd'],
            ['name' => 'Derek Holt', 'email' => 'derek@zilkerdogs.com', 'phone' => '(512) 555-3310', 'company' => 'Zilker Dog Club', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2100 Barton Springs Rd'],
            ['name' => 'Amira Hassan', 'email' => 'ops@bartonhillspets.org', 'phone' => '(512) 555-3399', 'company' => 'Barton Hills Pets', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1200 Barton Hills Dr'],
            ['name' => 'Leo Martinez', 'email' => 'leo.martinez@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4400 S 1st St'],
            ['name' => 'Grace Kim', 'email' => 'grace@southaustinvets.com', 'phone' => '(512) 555-3177', 'company' => 'South Austin Vets', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4200 Manchaca Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full groom — Sofia doodle', 'service_type' => 'full_groom', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 1, 'title' => 'Deshed — Zilker husky', 'service_type' => 'deshed', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 55],
            ['customer' => 2, 'title' => 'Breed cut — Barton Hills terrier', 'service_type' => 'breed_cut', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'Puppy intro — Martinez', 'service_type' => 'puppy', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 40, 'final_amount' => 40],
            ['customer' => 4, 'title' => 'Bath & nails — clinic foster', 'service_type' => 'bath_brush', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 90, 'final_amount' => 88],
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
                    'notes' => 'Seeded demo job for Whiskerwell ERP.',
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
            ['title' => 'Groom — Sofia Nguyen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'groom',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Deshed — Derek Holt'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'deshed',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Often Double Coats Need Deshed Help',
                'excerpt' => 'Brushing at home still leaves undercoat.',
                'cover' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Whiskerwell sets deshed intervals from coat density and Austin season — not a generic calendar.",
            ],
            [
                'title' => 'Puppy First Visits Without Overwhelm',
                'excerpt' => 'Short blocks beat marathon first grooms.',
                'cover' => 'https://images.unsplash.com/photo-1535294435445-d7249524ef2e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Intro sessions teach dryer sound and table manners before a full cut.",
            ],
            [
                'title' => 'Reading Your Pet\'s Groom Notes',
                'excerpt' => 'Sensitivity and style preferences should travel with every booking.',
                'cover' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We save coat photos and anxiety flags so rematches start informed.",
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
            ['category' => 'issues', 'title' => 'Pet overheated during dryer time', 'body' => "1. Pause and cool down.
2. Note dryer sensitivity on the record.
3. Switch to lower velocity next visit.
4. Inform the owner at pickup."],
            ['category' => 'issues', 'title' => 'Cut shorter than expected', 'body' => "Review prior photos with the owner, document preference, and schedule a free tidy if agreed."],
            ['category' => 'guides', 'title' => 'Prep for a full groom appointment', 'body' => "1. Note mat locations.
2. Share vaccine status.
3. Confirm style photo.
4. Arrive on time with leash."],
            ['category' => 'guides', 'title' => 'From booking to pickup', 'body' => "Book.
Intake notes.
Bath.
Cut.
Finish.
Photo.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients/pets.
2. Create a groom job.
3. Schedule appointments.
4. Track shampoo stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: grooms, inventory, invoices, scheduling.
Staff: table notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Double booking on same groomer slot', 'body' => "Check the calendar resource, move one appointment, and confirm with both owners."],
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
