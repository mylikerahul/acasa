<?php
// Our Controller 
namespace App\Http\Controllers;
// This is important to add here. 
use PDF;
use Auth;
use App\User;
use App\Models\Properties;
use App\Models\Projects;
use App\PropertyGallery;
use App\Types;
use App\City;
use App\Country;
use App\State;
use App\SubCommunity;
use App\Community;
use App\Lifestyle;
use App\Facilities;
use App\Payment_plan;
use App\Units;
use App\Property_locations;
use App\Propertiesprices;
use App\Commercialamenities;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Carbon;


  
class CustomerController extends Controller
{
    public function printPDF($id=null)
    {
        $id = (!empty($id))? $id : 93;
        $type = 'project';
        $item = ($type == 'project')? new Projects : new Properties;
        $data = $item->where('id', $id)->first();
       // This  $data array will be passed to our PDF blade
      /*
       $data = [
          'title' => 'First PDF for Medium',
          'heading' => 'Hello from 99Points.info',
          'content' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.'        
            ];
        */
        $pdf = PDF::loadView('htmltopdfview',compact('data'));  
        return $pdf->download('medium.pdf');
        //return view('htmltopdfview', compact('data'));
    }
}