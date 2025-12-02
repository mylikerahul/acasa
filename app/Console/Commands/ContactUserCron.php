<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Cron;
use App\Models\ContactUs;
use App\Models\Enquire;
use App\Models\Projects;
use App\Models\Properties;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 
use Mail;
use PDF;

class ContactUserCron extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'contactUser:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
{
    $crons = Cron::where('go_admin', 0)->get();
    if (!empty($crons)) {
        foreach ($crons as $cron) {
            $inputs = json_decode($cron->inputs, true);
            $name   = $inputs['name'] ?? 'No Name';
            $email  = $inputs['email'] ?? '';
            $phone  = $inputs['phone'] ?? '';
            $type   = $inputs['type'] ?? '';
            $message = $inputs['message'] ?? '';
            $property_id = $inputs['property_id'] ?? '';
            $agent_id = $inputs['agent_id'] ?? '';
            $item_type = $inputs['item_type'] ?? '';

            $contact = ContactUs::where('email', $email)->first();

            if (!empty($contact->id)) {
                // Check if identical Enquire already exists
                $enquire = Enquire::where('contact_id', $contact->id)
                    ->where('property_id', $property_id)
                    ->where('agent_id', $agent_id)
                    ->where('item_type', $item_type)
                    ->where('type', $type)
                    ->where('message', $message)
                    ->first();

                if (!$enquire) {
                    $enquire = new Enquire;
                    $enquire->contact_id = $contact->id;
                } else {
                    \Log::info("Duplicate enquire skipped: Cron ID " . $cron->id);
                    Cron::where('id', $cron->id)->update(['status' => 1, 'go_admin' => 1]);
                    continue;
                }
            } else {
                // If no contact found, save it in ContactUs (as fallback)
                $enquire = new ContactUs;
                $enquire->name  = $name;
                $enquire->email = $email;
                $enquire->phone = $phone;
            }

            $enquire->property_id = $property_id;
            $enquire->agent_id = $agent_id;
            $enquire->item_type = $item_type;
            $enquire->source = 'Website Contact Agent';
            $enquire->type = $type;
            $enquire->message = $message;
            $enquire->save();

            $data_email = [
                'property_id' => $property_id,
                'email' => $email,
                'phone' => $phone,
            ];
            if (!empty($name)) {
                $data_email['name'] = $name;
            }
            if (!empty($message)) {
                $data_email['message'] = $message;
            }
            if (!empty($agent_id)) {
                $data_email['agent_id'] = $agent_id;
            }
            if (!empty($item_type)) {
                $data_email['item_type'] = $item_type;
            }

            $id = $property_id ?? '';
            $item = ($item_type == 'project') ? new Projects : new Properties;
            $data = $item->where('id', $id)->first();
            $data_email['data'] = $data;

            if ($item_type == 'project') {
                $data_email['project_name'] = $data->ProjectName ?? '';
            } else {
                $data_email['project_name'] = $data->property_name ?? '';
            }

            ini_set('memory_limit', '-1');
            try {
                if ($type == 'download_broucher') {
                    $pdf = PDF::loadView('htmltopdfview', compact('data'));
                    Mail::send('emails.contact', $data_email, function ($message) use ($inputs, $pdf) {
                        $message->to($inputs['email'], $inputs['name'] ?? '')
                            ->from(getcong('site_email'), getcong('site_name'))
                            ->subject($inputs['subject'] ?? 'Your Brochure - Acasa')
                            ->attachData($pdf->output(), "Brochure.pdf");
                    });

                    Mail::send('emails.contact_owner', $data_email, function ($message) use ($inputs, $pdf) {
                        $message->to(['b@dluxuryhomes.com', 'rajat@acasa.ae', 'findus@acasa.ae'], $inputs['name'] ?? '')
                            ->bcc(getcong('contact_us_email'), getcong('site_name'))
                            ->from(getcong('site_email'), getcong('site_name'))
                            ->subject($inputs['subject'] ?? 'Your Brochure - Acasa')
                            ->attachData($pdf->output(), "Brochure.pdf");
                    });
                } else {
                    Mail::send('emails.contact', $data_email, function ($message) use ($inputs) {
                        $message->to($inputs['email'], $inputs['name'] ?? '')
                            ->cc(['b@dluxuryhomes.com', 'rajat@acasa.ae'])
                            ->bcc(getcong('contact_us_email'), getcong('site_name'))
                            ->from(getcong('site_email'), getcong('site_name'))
                            ->subject($inputs['subject'] ?? 'Enquire - Acasa');
                    });
                }
            } catch (JWTException $exception) {
                $this->serverstatuscode = "0";
                $this->serverstatusdes = $exception->getMessage();
            }
            if (Mail::failures()) {
                Cron::where('id', $cron->id)->update(['status' => 1, 'go_admin' => 1]);
            } else {
                Cron::where('id', $cron->id)->update(['status' => 1, 'sent' => 1, 'go_admin' => 1]);
            }

            \Log::info('Saved Item :' . $cron->id);
        }
    }
}

}
