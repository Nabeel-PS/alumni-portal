<?php

namespace App\Http\Controllers;

use App\Contribution;
use App\Mail\Registration;
use App\NewsAndEvents;
use App\Popup;
use App\Profile;
use App\SchoolLife;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $profiles = $profile_count = array();
        $name = '';
        if($request->has('name')) {
            $name = $request->name;
            $profiles = Profile::where('name','LIKE',"%$name%")
                ->orderBy('name','ASC')
                ->limit(16)->get();
            $profile_count = Profile::where('name','LIKE',"%$name%")
                ->count();
        }
        $news_and_events = NewsAndEvents::orderBy('id','desc')->limit(10)->get();
        $popup = Popup::find(1);

        return view('welcome', compact('profiles','name','profile_count','news_and_events','popup'));
    }

// Fetch More Data
    function moreData(Request $request){
        if($request->ajax()) {
            $skip=$request->skip;
            $take=16;
            $name=$request->name;
            $products = Profile::where('name','LIKE',"%$name%")
                ->orderBy('name','ASC')
                ->skip($skip)->take($take)
                ->get();
            foreach ($products as $profile) {
                $profile->encid = encrypt($profile->id);
                $profile->first_photo = explode(',', $profile->photo)[0];
                $profile->profile_profession = $profile->profession->designation ?? '';
            }
            return response()->json($products);
        }else{
            return response()->json('Direct Access Not Allowed!!');
        }
    }


    public function profile($id)
    {
        $id = decrypt($id);
        $profile = Profile::find($id);
        $contributions = Contribution::all();
        $schoolLives = SchoolLife::all();
        $profile->contributions = $profile->contribution()->pluck('contribution_answer', 'contribution_id');
        $profile->schoolLives = $profile->schoolLife()->pluck('school_life_answer', 'school_life_id');
        $profile->present_address = $profile->presentAddress()->address;
        $profile->permanent_address = $profile->permanentAddress()->address;
        //dd($profile->schoolLives);
        return view('my_profile', compact('profile', 'contributions','schoolLives'));
    }

    public function profileEdit($id)
    {
        $id = decrypt($id);
        $profile = Profile::find($id);
        $contributions = Contribution::all();
        $schoolLives = SchoolLife::all();
        $profile->contributions = $profile->contribution()->pluck('contribution_answer', 'contribution_id');
        $profile->schoolLives = $profile->schoolLife()->pluck('school_life_answer', 'school_life_id');
        $profile->present_address = $profile->presentAddress()->address;
        $profile->permanent_address = $profile->permanentAddress()->address;
        //dd($profile->schoolLives);
        return view('my_profile_edit', compact('profile', 'contributions','schoolLives'));
    }

    public function profileView($id)
    {
        $this->middleware('auth');
        $id = decrypt($id);
        $profile = Profile::find($id);

        return view('profile', compact('profile'));
    }

    public function profileUpdate($id, Request $request)
    {
        $id = decrypt($id);
        $data = $request->all();
        $profile = Profile::find($id);
        $this->validate($request, [
            'password' => 'nullable|confirmed',
            'email'    => 'required|unique:users,email,'.$profile->user_id
        ]);
        if($request->has('password')) {
            $userData['password'] = bcrypt($request->password);
        }
        $userData['email'] = $request->email;
        $profile->user()->update($userData);

        $profileData = $request->only('name', 'description', 'contact_number' ,'gr_no','class_year', 'dob', 'gender', 'marital_status', 'nationality', 'std_code', 'phone_no', 'email', 'current_residence');

        $photo = explode(',', $profile['photo']);
        $child_photo = $photo[0];
        $recent_photo = $photo[1];
        if($request->childhood_photo != '') {
            $child_photo = $request->childhood_photo;
        }
        if($request->recent_photo !='') {
            $recent_photo = $request->recent_photo;
        }
        $profileData['photo'] =  $recent_photo. ',' . $child_photo;
        $profileData['status'] = 0;

        $profileUpdate = $profile->update($profileData);
        // $old_qualification_id= $profile->qualification()->pluck('id')->toArray();
        // $new_qualification_id = $request->qualification_id;
        // if(count($old_qualification_id)) {
        //     $removed_qualification_id = array_diff($old_qualification_id, $new_qualification_id);
        //     if ((count($old_qualification_id) || count($removed_qualification_id)) && count($removed_qualification_id)) {
        //         $profile->qualification()->whereIn('id', $removed_qualification_id)->delete();
        //     }
        // }
        // if(count($request->qualification)) {
        //     foreach ($request->qualification as $key => $qualification) {
        //         if ($request->qualification[$key] != '') {
        //             $profile->qualification()->updateOrCreate([
        //                 'id' => $request->qualification_id[$key] ?? ''
        //             ],
        //                 [
        //                     'qualification' => $request->qualification[$key],
        //                     'specialization' => $request->specialization[$key],
        //                     'duration' => $request->duration[$key],
        //                 ]);
        //         }
        //     }
        // }
$old_qualification_id = $profile->qualification()->pluck('id')->toArray();

// NEW FIX: ensure empty arrays instead of null
$new_qualification_id = $request->qualification_id ?? [];
$qualifications = $request->qualification ?? [];

// Remove deleted qualifications
$removed_qualification_id = array_diff($old_qualification_id, $new_qualification_id);
if (count($removed_qualification_id)) {
    $profile->qualification()->whereIn('id', $removed_qualification_id)->delete();
}

// Update or add qualifications
foreach ($qualifications as $key => $qualification) {
    if (!empty($qualification)) {
        $profile->qualification()->updateOrCreate(
            ['id' => $request->qualification_id[$key] ?? null],
            [
                'qualification' => $qualification,
                'specialization' => $request->specialization[$key] ?? '',
                'duration' => $request->duration[$key] ?? '',
            ]
        );
    }
}

        $profile->profession()->update([
            'profession' => $request->profession,
            'industry' => $request->industry,
            'organization' => $request->organization,
            'designation' => $request->designation,
            'location' => $request->location,
        ]);
        foreach($request->contribution_id as $key => $contribution) {
            $profile->contribution()->updateExistingPivot($request->contribution_id[$key]
                ,[
                    'contribution_answer' => isset($request->contribution_answer[$key])?$request->contribution_answer[$key]: 0,
                ]);
        }
        foreach($request->school_life_id as $key => $school_life) {
            $profile->schoolLife()->updateExistingPivot($request->school_life_id[$key]
            ,[
                'school_life_answer' => isset($request->school_life_answer[$key])?$request->school_life_answer[$key]: '',
            ]);
        }
        $contributions = Contribution::all();
        $schoolLives = SchoolLife::all();
        return redirect()->back()->with(['success' => 'Your profile updated successfully!']);
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function register()
    {
        $contributions = Contribution::all();
        $schoolLives = SchoolLife::all();
        return view('alumni_register', compact('contributions','schoolLives'));
    }




        public function registerAlumni(Request $request)
{
    $data = $request->all();
    $this->validate($request, [
        'password' => 'nullable|confirmed',
        'email'    => 'required|email|unique:users|max:255',
        'name' => 'required|string|max:255|regex:/^[a-zA-Z0-9\s\-\.]+$/',
        'phone_no' => 'required|string|max:20|regex:/^[0-9\-\+\(\)\s]+$/',
        'class_year' => 'required|integer|min:1950|max:' . date('Y'),
        'profession' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\s\-\.]+$/',
        'industry' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\s\-\.]+$/',
        'organization' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\s\-\.]+$/',
        'designation' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\s\-\.]+$/',
        'location' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\s\-\.]+$/',
        'description' => 'nullable|string|max:1000',
        'current_residence' => 'nullable|string|max:255',
        'present_address' => 'nullable|string|max:1000',
        'permanent_address' => 'nullable|string|max:1000',
        'gr_no' => 'nullable|string|max:255',
        'contact_number' => 'nullable|string|max:20',

    ]);
    
    // Sanitize input data
    $sanitizedData = [
        'name' => strip_tags(trim($request->name)),
        'email' => filter_var(trim($request->email), FILTER_SANITIZE_EMAIL),
        'password' => bcrypt($request->password)
    ];
    
    $user = User::create($sanitizedData);

    $profileData = [
        'name' => strip_tags(trim($request->name)),
        'description' => strip_tags(trim($request->description)),
        'class_year' => (int) $request->class_year,
        'dob' => $request->dob,
        'gender' => strip_tags(trim($request->gender)),
        'marital_status' => strip_tags(trim($request->marital_status)),
        'nationality' => strip_tags(trim($request->nationality)),
        'std_code' => (int) $request->std_code,
        'phone_no' => preg_replace('/[^0-9\-\+\(\)\s]/', '', $request->phone_no),
        'email' => filter_var(trim($request->email), FILTER_SANITIZE_EMAIL),
        'current_residence' => strip_tags(trim($request->current_residence)),
        'gr_no' => strip_tags(trim($request->gr_no)),
    'contact_number' => strip_tags(trim($request->contact_number))
    ];


    $profileData['photo'] = $request->recent_photo.','.$request->childhood_photo;
    $profileData['status'] = 0;

    $profile = $user->profile()->create($profileData);
    
    foreach($request->qualification as $key => $qualification) {
        if($request->qualification[$key] != '') {
            $profile->qualification()->create([
                'qualification' => $request->qualification[$key],
                'specialization' => $request->specialization[$key],
                'duration' => $request->duration[$key],
            ]);
        }
    }
    
    $profile->address()->create([
        'type' => 1,
        'address' => strip_tags(trim($request->present_address))
    ]);
    $profile->address()->create([
        'type' => 2,
        'address' => strip_tags(trim($request->permanent_address))
    ]);

    $profile->profession()->create([
        'profession' => strip_tags(trim($request->profession)),
        'industry' => strip_tags(trim($request->industry)),
        'organization' => strip_tags(trim($request->organization)),
        'designation' => strip_tags(trim($request->designation)),
        'location' => strip_tags(trim($request->location)),
    ]);
    
    foreach($request->contribution_id as $key => $contribution) {
        $profile->contribution()->attach([
            'contribution_id' => $request->contribution_id[$key]
        ],
            [
            'contribution_answer' => isset($request->contribution_answer[$key])?$request->contribution_answer[$key]: 0,
        ]);
    }
    
    foreach($request->school_life_id as $key => $school_life) {
        $profile->schoolLife()->attach([
            'school_life_id' => $request->school_life_id[$key]
            ],[
            'school_life_answer' => isset($request->school_life_answer[$key])?$request->school_life_answer[$key]: '',
        ]);
    }
    
  
    $contributions = Contribution::all();
    $schoolLives = SchoolLife::all();
    return redirect()->route('alumni.register')->with(['success' => 'Registration Successful!
Please check your email for further details.']);
}

    public function checkEmail(Request $request)
    {
        $email = $request->email;
        $check = User::where('email', $email)->where('is_activated', 1);
        if($request->has('profile_id')) {
            $check = $check->where('id', $request->profile_id);
        }
        $check = $check->count();
        $message = array('Email available', 'Email already registered');
        return response()->json(['status' => $check, 'message' => $message[$check]], 200);
    }

    public function imageUpload(Request $request)
    {
        if($request->has('userImage')) {
            $fileName = time() . '_c.' . $request->userImage->extension();
            $request->userImage->move(public_path('temp_photos'), $fileName);
            $child_photo = $fileName;
            return response()->json(['status' => 1, 'url' => url('temp_photos/'.$fileName)], 200);
        } else {
            return response()->json(['status' => 0, 'url' => 'Please Select Image'], 200);
        }
    }
    // public function imageCrop(Request $request)
    // {
    //     $image_arr = explode('.',$request->img);
    //     if(in_array($image_arr[2],['jpeg','jpg'])) {
    //         $img_r = imagecreatefromjpeg($request->img);
    //     } else if($image_arr[2] == 'png') {
    //         $img_r = imagecreatefrompng($request->img);
    //     }
    //     $dst_r = ImageCreateTrueColor( $request->w, $request->h );
    //     $dst_r1 = ImageCreateTrueColor( 300,300);

    //     imagecopyresampled($dst_r, $img_r, 0, 0, $request->x, $request->y, $request->w, $request->h, $request->w,$request->h);
    //     imagecopyresampled($dst_r1, $dst_r, 0, 0, 0, 0, 300, 300, $request->w,$request->h);

    //     //header('Content-type: image/jpeg');
    //     $name = rand().'.jpeg';
    //     $file_content = imagejpeg($dst_r1,public_path('photos/').$name);
    //    // $image = imagecreatefromjpeg($file_content); // For JPEG
    //   //  $imgResized = imagescale($image , 300, 300); // width=500 and height = 400

    //     return response()->json(['status' => 1, 'url' => url('photos/'.$name),'file' => $name], 200);
    // }

    public function imageCrop(Request $request)
{
    // Convert the image URL to a local filesystem path
    $imgUrl = $request->img;
    $relativePath = str_replace(url('/'), '', $imgUrl);
    $localPath = public_path($relativePath);
// dd($localPath);
    // Get image extension safely
    $ext = strtolower(pathinfo($localPath, PATHINFO_EXTENSION));

    // Create image resource
    if ($ext === 'jpeg' || $ext === 'jpg') {
        $img_r = imagecreatefromjpeg($localPath);
    } elseif ($ext === 'png') {
        $img_r = imagecreatefrompng($localPath);
    } else {
        return response()->json(['status' => 0, 'msg' => 'Invalid image type'], 400);
    }

    // Create destination canvas
    $dst_r = imagecreatetruecolor($request->w, $request->h);
    $dst_r1 = imagecreatetruecolor(300, 300);

    // Crop
    imagecopyresampled($dst_r, $img_r, 0, 0, $request->x, $request->y, 
        $request->w, $request->h, $request->w, $request->h);

    // Resize to 300x300
    imagecopyresampled($dst_r1, $dst_r, 0, 0, 0, 0, 
        300, 300, $request->w, $request->h);

    // Save result
    $name = rand().'.jpeg';
    imagejpeg($dst_r1, public_path('photos/'.$name));

    return response()->json([
        'status' => 1,
        'url' => url('photos/'.$name),
        'file' => $name
    ], 200);
}


    public function events()
    {
        $this->middleware('auth');
        $news_and_events = NewsAndEvents::where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->limit(8)->get();
        $news_and_events_count = NewsAndEvents::where('status',1)->count();
        return view('events', compact('news_and_events', 'news_and_events_count'));
    }

    public function eventView($slug)
    {
        $this->middleware('auth');
        $news_and_event = NewsAndEvents::where('slug', $slug)->first();

        return view('event_view', compact('news_and_event'));
    }
// Fetch More Data
    function newsEventsMoreData(Request $request){
        if($request->ajax()) {
            $skip=$request->skip;
            $take=8;
            $news_and_events = NewsAndEvents::orderBy('name','ASC')
                ->skip($skip)->take($take)
                ->get();
            return response()->json($news_and_events);
        }else{
            return response()->json('Direct Access Not Allowed!!');
        }
    }
}
