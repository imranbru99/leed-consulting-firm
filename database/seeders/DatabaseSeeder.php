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
                'phone' => '(312) 555-0174',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@leafmarkleed.com'],
            [
                'name' => 'Claire Donovan',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0174',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'docs@leafmarkleed.com'],
            [
                'name' => 'Andre Whitman',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0175',
            ]
        )->syncRoles(['staff']);

        $settings = array (
  'company_name' => 'Leafmark LEED Advisors',
  'company_phone' => '(312) 555-0173',
  'company_email' => 'hello@leafmarkleed.com',
  'whatsapp' => '13125550173',
  'service_area' => 'Chicago, Naperville, Milwaukee, Indianapolis & Midwest',
  'tax_rate' => '10.25',
);
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = array (
  0 => 
  array (
    'name' => 'Credit Tracker Workbook Pack',
    'sku' => 'DOC-CT-10',
    'category' => 'templates',
    'unit_cost' => 40,
    'unit_price' => 0,
    'stock_qty' => 25,
    'unit' => 'pack',
  ),
  1 => 
  array (
    'name' => 'Photo Evidence Checklist Kit',
    'sku' => 'DOC-PH-5',
    'category' => 'templates',
    'unit_cost' => 15,
    'unit_price' => 0,
    'stock_qty' => 40,
    'unit' => 'kit',
  ),
  2 => 
  array (
    'name' => 'Workshop Facilitation Kit',
    'sku' => 'KIT-WS-1',
    'category' => 'supplies',
    'unit_cost' => 65,
    'unit_price' => 0,
    'stock_qty' => 8,
    'unit' => 'kit',
  ),
  3 => 
  array (
    'name' => 'BD+C Full Advisory',
    'sku' => 'SVC-BDC-F',
    'category' => 'service',
    'unit_cost' => 1200,
    'unit_price' => 28500,
    'stock_qty' => 999,
    'unit' => 'engagement',
  ),
  4 => 
  array (
    'name' => 'O+M Program Setup',
    'sku' => 'SVC-OM-1',
    'category' => 'service',
    'unit_cost' => 900,
    'unit_price' => 16500,
    'stock_qty' => 999,
    'unit' => 'engagement',
  ),
  5 => 
  array (
    'name' => 'Credit Strategy Workshop',
    'sku' => 'SVC-CS-W',
    'category' => 'service',
    'unit_cost' => 350,
    'unit_price' => 4200,
    'stock_qty' => 999,
    'unit' => 'session',
  ),
  6 => 
  array (
    'name' => 'Documentation Sprint (Mo)',
    'sku' => 'SVC-DOC-M',
    'category' => 'service',
    'unit_cost' => 400,
    'unit_price' => 3800,
    'stock_qty' => 999,
    'unit' => 'month',
  ),
  7 => 
  array (
    'name' => 'Recertification Package',
    'sku' => 'SVC-REC-1',
    'category' => 'service',
    'unit_cost' => 700,
    'unit_price' => 9800,
    'stock_qty' => 999,
    'unit' => 'engagement',
  ),
);
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['is_active' => true]);
        }

        $customerRows = array (
  0 => 
  array (
    'name' => 'Natalie Brooks',
    'email' => 'natalie@lakefrontae.com',
    'phone' => '(312) 555-6601',
    'company' => 'Lakefront Architecture',
    'city' => 'Chicago',
    'state' => 'IL',
    'zip' => '60601',
    'address' => '233 S Wacker Dr',
  ),
  1 => 
  array (
    'name' => 'Omar Hassan',
    'email' => 'omar@midwestoffice.com',
    'phone' => '(630) 555-6610',
    'company' => 'Midwest Office Partners',
    'city' => 'Naperville',
    'state' => 'IL',
    'zip' => '60540',
    'address' => '55 S Main St',
  ),
  2 => 
  array (
    'name' => 'Paige Keller',
    'email' => 'paige@mkeinstitutions.org',
    'phone' => '(414) 555-6699',
    'company' => 'MKE Institutions',
    'city' => 'Milwaukee',
    'state' => 'WI',
    'zip' => '53202',
    'address' => '789 N Water St',
  ),
  3 => 
  array (
    'name' => 'Dev Patel',
    'email' => 'dev.patel@example.com',
    'phone' => '(317) 555-6188',
    'company' => NULL,
    'city' => 'Indianapolis',
    'state' => 'IN',
    'zip' => '46204',
    'address' => '101 W Washington St',
  ),
  4 => 
  array (
    'name' => 'Grace Yoon',
    'email' => 'grace@riverwestfm.com',
    'phone' => '(312) 555-6177',
    'company' => 'River West Facilities',
    'city' => 'Chicago',
    'state' => 'IL',
    'zip' => '60654',
    'address' => '600 W Chicago Ave',
  ),
);
        $customers = collect($customerRows)->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = array (
  0 => 
  array (
    'customer' => 0,
    'title' => 'Loop tower BD+C Gold pursuit',
    'service_type' => 'bdc',
    'status' => 'scheduled',
    'sq_ft' => 420000,
    'quoted_amount' => 32000,
  ),
  1 => 
  array (
    'customer' => 1,
    'title' => 'Naperville office O+M setup',
    'service_type' => 'om',
    'status' => 'in_progress',
    'sq_ft' => 180000,
    'quoted_amount' => 17500,
  ),
  2 => 
  array (
    'customer' => 2,
    'title' => 'Milwaukee campus credit strategy',
    'service_type' => 'strategy',
    'status' => 'quoted',
    'sq_ft' => 260000,
    'quoted_amount' => 6800,
  ),
  3 => 
  array (
    'customer' => 3,
    'title' => 'Indy clinic documentation sprint',
    'service_type' => 'docs',
    'status' => 'completed',
    'sq_ft' => 45000,
    'quoted_amount' => 9200,
    'final_amount' => 9050,
  ),
  4 => 
  array (
    'customer' => 4,
    'title' => 'River West O+M recertification',
    'service_type' => 'recert',
    'status' => 'invoiced',
    'sq_ft' => 210000,
    'quoted_amount' => 11200,
    'final_amount' => 11850,
  ),
);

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
                    'notes' => 'Seeded demo LEED engagement for Leafmark ERP. sq_ft stores project floor area.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.1025, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1 + 0.1025), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1 + 0.1025), 2) : 0,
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
                        'method' => 'ach',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        $appointments = array (
  0 => 
  array (
    'title' => 'BD+C kickoff — Loop tower',
    'customer' => 0,
    'project' => 0,
    'type' => 'workshop',
    'add_days' => 2,
    'start_h' => 9,
    'start_m' => 0,
    'end_h' => 12,
    'end_m' => 0,
    'status' => 'scheduled',
  ),
  1 => 
  array (
    'title' => 'O+M data review — River West',
    'customer' => 4,
    'project' => 4,
    'type' => 'review',
    'add_days' => 5,
    'start_h' => 13,
    'start_m' => 0,
    'end_h' => 15,
    'end_m' => 0,
    'status' => 'confirmed',
  ),
);
        foreach ($appointments as $a) {
            Appointment::query()->updateOrCreate(
                ['title' => $a['title']],
                [
                    'customer_id' => $customers[$a['customer']]->id,
                    'project_id' => $projectModels[$a['project']]->id,
                    'type' => $a['type'],
                    'starts_at' => now()->addDays($a['add_days'])->setTime($a['start_h'], $a['start_m']),
                    'ends_at' => now()->addDays($a['add_days'])->setTime($a['end_h'], $a['end_m']),
                    'status' => $a['status'],
                    'location' => $customers[$a['customer']]->address,
                ]
            );
        }

        $posts = array (
  0 => 
  array (
    'title' => 'Lock Credit Ownership Before Design Development',
    'excerpt' => 'Unowned credits become emergency narratives after drywall.',
    'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1400&q=80',
    'body' => 'Leafmark assigns credit owners in the strategy workshop and mirrors them in the ERP task queue. Designers, Cx, and GCs see deadlines before buyout.

Revisit ownership whenever the target level changes.',
  ),
  1 => 
  array (
    'title' => 'O+M Recertification Without Spreadsheet Chaos',
    'excerpt' => 'Performance periods fail when metering and policies are tribal knowledge.',
    'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=80',
    'body' => 'Build a calendar twelve months out. Assign policy owners. Capture meter reads in one place. Recertification then becomes a refresh — not a scavenger hunt.',
  ),
  2 => 
  array (
    'title' => 'Midwest Climate and High-Risk LEED Credits',
    'excerpt' => 'Some credits look free on national templates and expensive on Lake Michigan winters.',
    'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1400&q=80',
    'body' => 'Pressure-test outdoor strategies, heat island approaches, and energy models against local climate early. Leafmark flags high-risk credits before fees are locked.',
  ),
);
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

        $articles = array (
  0 => 
  array (
    'category' => 'issues',
    'title' => 'GBCI review comment on incomplete calc',
    'body' => '1. Assign an owner within 24 hours.
2. Pull source data and regenerate the calc.
3. Peer-review before resubmission.
4. Log the comment resolution on the credit task.',
  ),
  1 => 
  array (
    'category' => 'issues',
    'title' => 'Credit owner left the project mid-CD',
    'body' => 'Reassign ownership in the tracker the same day. Transfer evidence folders. Brief the replacement in a 30-minute handoff. Update the ERP appointment notes.',
  ),
  2 => 
  array (
    'category' => 'guides',
    'title' => 'How to prepare for a LEED kickoff workshop',
    'body' => 'Bring program, target level, budget, utility context, and decision-makers. Share prior scorecards. Decide who can drop credits in the room.',
  ),
  3 => 
  array (
    'category' => 'guides',
    'title' => 'Certification timeline from registration to review',
    'body' => 'Week 0: Proposal + registration plan.
Early design: Credit strategy workshop.
CD/CA: Documentation sprints.
Closeout: QA + submission.
Review: Comment responses.',
  ),
  4 => 
  array (
    'category' => 'admin',
    'title' => 'Admin ERP quick start',
    'body' => 'Login at /admin with admin@example.com / password.
1. Add clients in CRM.
2. Create a Project with rating system and quote.
3. Schedule workshops and doc sprints.
4. Invoice retainers and milestones.
5. Use AI Studio for drafts.
6. Update Settings for phone, WhatsApp, and tax.',
  ),
  5 => 
  array (
    'category' => 'admin',
    'title' => 'Roles: Admin, Manager, Staff',
    'body' => 'Admin: full ERP + settings + users.
Manager: projects, documentation queues, invoices, scheduling.
Staff: task updates and appointment notes.
Assign roles on the Users resource.',
  ),
  6 => 
  array (
    'category' => 'troubleshoot',
    'title' => 'Documentation sprint blocked on missing Cx report',
    'body' => 'Escalate to the Cx agent and GC. Mark the credit blocked in the tracker. Offer a partial package for other credits. Do not invent Cx conclusions.',
  ),
  7 => 
  array (
    'category' => 'troubleshoot',
    'title' => 'Chatbot giving demo answers only',
    'body' => 'Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache.',
  ),
);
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
