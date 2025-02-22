<?php

$files = [
    'app/admin_helper.php',
    'app/Http/helpers.php',
    'app/Http/helpers-backup-27-10-2022.php',
    'app/Models/PaymentTransaction.php',
    'app/Http/Controllers/UserController.php',
    'app/Http/Controllers/ApiController.php',
    'app/Http/Controllers/ProjectController.php',
    'app/Http/Controllers/LocationController.php',
    'app/Http/Controllers/PropertiesController.php',
    'app/Http/Controllers/InternationlProperties.php',
    'app/Http/Controllers/Auth/AuthController.php',
    'app/Http/Controllers/Auth/backup/RegisterController.php',
    'app/Http/Controllers/BlogController.php',
    'app/Http/Controllers/ProjectsController.php',
    'app/Http/Controllers/Admin/AdminController.php',
    'app/Http/Controllers/Admin/SliderController.php',
    'app/Http/Controllers/Admin/LocationController.php',
    'app/Http/Controllers/Admin/PropertiesController.php',
    'app/Http/Controllers/Admin/TestimonialsController.php',
    'app/Http/Controllers/Admin/MenuController.php',
    'app/Http/Controllers/Admin/UsersController.php',
    'app/Http/Controllers/Admin/DashboardController.php',
    'app/Http/Controllers/Admin/ProjectsController.php',
    'app/Http/Controllers/Admin/InquiriesController.php',
    'app/Http/Controllers/Admin/ImportController.php',
    'app/Console/Commands/ContactUserCron.php',
    'app/Console/Commands/SwaggerApiCron.php'
];

$replacements = [
    'use App\Agents' => 'use App\Models\Agents',
    'use App\Agency' => 'use App\Models\Agency',
    'use App\Agent' => 'use App\Models\Agent',
    'use App\Areas' => 'use App\Models\Areas',
    'use App\Models\Blog' => 'use App\Models\Blog',
    'use App\Block_email' => 'use App\Models\Block_email',
    'use App\Blockcontrol' => 'use App\Models\Blockcontrol',
    'use App\Buildingstyle' => 'use App\Models\Buildingstyle',
    'use App\Category' => 'use App\Models\Category',
    'use App\Chat' => 'use App\Models\Chat',
    'use App\Chatanswer' => 'use App\Models\Chatanswer',
    'use App\Chatquestion' => 'use App\Models\Chatquestion',
    'use App\Cities' => 'use App\Models\Cities',
    'use App\City' => 'use App\Models\City',
    'use App\City_data' => 'use App\Models\City_data',
    'use App\Column_action' => 'use App\Models\Column_action',
    'use App\Comments' => 'use App\Models\Comments',
    'use App\Commercialamenities' => 'use App\Models\Commercialamenities',
    'use App\Community' => 'use App\Models\Community',
    'use App\Community_data' => 'use App\Models\Community_data',
    'use App\ContactUs' => 'use App\Models\ContactUs',
    'use App\Contact_documents' => 'use App\Models\Contact_documents',
    'use App\Constructiontype' => 'use App\Models\Constructiontype',
    'use App\Country' => 'use App\Models\Country',
    'use App\Cron' => 'use App\Models\Cron',
    'use App\CsvData' => 'use App\Models\CsvData',
    'use App\Currency' => 'use App\Models\Currency',
    'use App\Deals' => 'use App\Models\Deals',
    'use App\Developers' => 'use App\Models\Developers',
    'use App\Emailer' => 'use App\Models\Emailer',
    'use App\Emailertemplate' => 'use App\Models\Emailertemplate',
    'use App\Employee' => 'use App\Models\Employee',
    'use App\Enquire' => 'use App\Models\Enquire',
    'use App\Facilities' => 'use App\Models\Facilities',
    'use App\Floortype' => 'use App\Models\Floortype',
    'use App\HeatingType' => 'use App\Models\HeatingType',
    'use App\Indiapropertymeta' => 'use App\Models\Indiapropertymeta',
    'use App\Internationaldevelopers' => 'use App\Models\Internationaldevelopers',
    'use App\Jobs' => 'use App\Models\Jobs',
    'use App\Lead_comments' => 'use App\Models\Lead_comments',
    'use App\Leads' => 'use App\Models\Leads',
    'use App\Lifestyle' => 'use App\Models\Lifestyle',
    'use App\Location' => 'use App\Models\Location',
    'use App\Maxareaunit' => 'use App\Models\Maxareaunit',
    'use App\Models\Media' => 'use App\Models\Media',
    'use App\MenuItems' => 'use App\Models\MenuItems',
    'use App\Models\Menus' => 'use App\Models\Menus',
    'use App\Minareaunit' => 'use App\Models\Minareaunit',
    'use App\Notice' => 'use App\Models\Notice',
    'use App\Partners' => 'use App\Models\Partners',
    'use App\PaymentTransaction' => 'use App\Models\PaymentTransaction',
    'use App\Permission_individual' => 'use App\Models\Permission_individual',
    'use App\Payment_plan' => 'use App\Models\Payment_plan',
    'use App\PropertieType' => 'use App\Models\PropertieType',
    'use App\Properties' => 'use App\Models\Properties',
    'use App\PropertiesInternational' => 'use App\Models\PropertiesInternational',
    'use App\Propertiesaddress' => 'use App\Models\Propertiesaddress',
    'use App\Propertiesage' => 'use App\Models\Propertiesage',
    'use App\Propertiescity' => 'use App\Models\Propertiescity',
    'use App\Propertiesfee' => 'use App\Models\Propertiesfee',
    'use App\Propertiesmetadata' => 'use App\Models\Propertiesmetadata',
    'use App\Propertiespricerooms' => 'use App\Models\Propertiespricerooms',
    'use App\Propertiesprices' => 'use App\Models\Propertiesprices',
    'use App\Propertiesspec' => 'use App\Models\Propertiesspec',
    'use App\Models\Projects' => 'use App\Models\Projects',
    'use App\Project_data' => 'use App\Models\Project_data',
    'use App\Project_gallery' => 'use App\Models\Project_gallery',
    'use App\Project_specs' => 'use App\Models\Project_specs',
    'use App\PropertyGallery' => 'use App\Models\PropertyGallery',
    'use App\Property_locations' => 'use App\Models\Property_locations',
    'use App\Property_sub_type' => 'use App\Models\Property_sub_type',
    'use App\SavedProperty' => 'use App\Models\SavedProperty',
    'use App\Settings' => 'use App\Models\Settings',
    'use App\Slider' => 'use App\Models\Slider',
    'use App\Specification' => 'use App\Models\Specification',
    'use App\State' => 'use App\Models\State',
    'use App\Models\Submenu' => 'use App\Models\Submenu',
    'use App\SubCommunity' => 'use App\Models\SubCommunity',
    'use App\Sub_community_data' => 'use App\Models\Sub_community_data',
    'use App\Subscriber' => 'use App\Models\Subscriber',
    'use App\Target' => 'use App\Models\Target',
    'use App\Task' => 'use App\Models\Task',
    'use App\Template' => 'use App\Models\Template',
    'use App\Testimonials' => 'use App\Models\Testimonials',
    'use App\Tour' => 'use App\Models\Tour',
    'use App\Types' => 'use App\Models\Types',
    'use App\Units' => 'use App\Models\Units',
    'use App\User' => 'use App\Models\User',
    'use App\User_documents' => 'use App\Models\User_documents',
    'use App\User_permission' => 'use App\Models\User_permission',
    'use App\Webcontrol' => 'use App\Models\Webcontrol'
];

// Backup directory
$backupDir = 'namespace_updates_backup_' . date('Y_m_d_H_i_s');
mkdir($backupDir);

foreach ($files as $file) {
    if (file_exists($file)) {
        // Create backup
        $backupFile = $backupDir . '/' . basename($file);
        copy($file, $backupFile);

        // Read file content
        $content = file_get_contents($file);
        
        // Perform replacements
        $newContent = str_replace(array_keys($replacements), array_values($replacements), $content);
        
        // Write updated content
        if ($content !== $newContent) {
            file_put_contents($file, $newContent);
            echo "Updated: $file\n";
        } else {
            echo "No changes needed in: $file\n";
        }
    } else {
        echo "File not found: $file\n";
    }
}

echo "\nBackups created in: $backupDir\n";
echo "Namespace updates completed!\n";