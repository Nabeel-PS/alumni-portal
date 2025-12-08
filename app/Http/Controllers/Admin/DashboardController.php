<?php

namespace App\Http\Controllers\Admin;

use App\Contribution;
use App\Mail\Invite;
use App\Mail\Registration;
use App\Popup;
use App\Profile;
use App\SchoolLife;
use Bitfumes\Multiauth\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Validator;
use App\User;

class DashboardController extends AdminController
{
    public function index()
    {
        // Calculate real statistics from database
        $totalUsers = User::count(); // Total users in database
        $registeredAlumni = User::where('is_activated', 1)->count(); // Accepted/Activated users
        $pendingRegistrations = User::where('is_activated', 0)->count(); // Pending users (not activated)
        $newRegistrationsThisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count(); // New users registered this month (regardless of activation status)
        
        // Get pending users for the table (only those with profiles) - newest first
        $pendingUsers = User::with('profile')
            ->where('is_activated', 0)
            ->whereHas('profile') // Only users who have profiles
            ->orderBy('created_at', 'desc') // Newest registrations first
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'registeredAlumni', 
            'pendingRegistrations',
            'newRegistrationsThisMonth',
            'pendingUsers'
        ));
    }

    public function manage()
    {
        return view('admin.manage');
    }

    public function invite()
    {
        return view('admin.invite');
    }

    public function popup()
    {
        $popup = Popup::find(1);
        return view('admin.popup', compact('popup'));
    }

    public function profileUpdate($id, Request $request)
    {
        $profile = Profile::find($id);
        $profile->status = $request->status;
        $profile->save();

        $user = User::find($profile->user_id);
        $user->is_activated = $request->status;
        $user->save();

        // Email functionality removed
        $statusText = [0 => 'Pending', 1 => 'Accepted', 2 => 'Rejected', 3 => 'De-Activated'];
        return redirect()->back()->with(['success' => 'Profile '. $statusText[$request->status]]);
    }

    public function sendInvite(Request $request)
    {
        // $request->validate([
        //    'email' => 'required',
        //    'subject' => 'required',
        //    'message' => 'required',
        // ]);
        // $emails = explode(',', $request->email);
        // foreach ($emails as $email) {
        //     $to = env('EMAIL_TO', $email);
        //     $view = 'emails.invite';
        //     $content = $request->message;
        //     $subject = $request->subject;
        //     Mail::to($to)->send(new Invite($content,$subject,$view));
        // }
        return redirect()->back()->with(['success' => 'Invite email sent successfully!']);
    }

    public function profileView($id)
    {
        $profile = Profile::find($id);
        $contributions = Contribution::all();
        $schoolLives = SchoolLife::all();
        $profile->contributions = $profile->contribution()->pluck('contribution_answer', 'contribution_id');
        $profile->schoolLives = $profile->schoolLife()->pluck('school_life_answer', 'school_life_id');
        $profile->present_address = $profile->presentAddress()->address;
        $profile->permanent_address = $profile->permanentAddress()->address;
        return view('admin.profile_view', compact('profile','contributions','schoolLives'));
    }

    public function updatePopup(Request $request)
    {
        /*$request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required',
        ]);*/
        $data = $request->except(['_token']);
        $popup = Popup::find(1);

        if($request->has('image')) {
            $fileName = time() . '_c.' . $request->image->extension();
            $request->image->move(public_path('popup'), $fileName);
            $data['image'] = $fileName;
        } else {
            $data['image'] = $popup->image;
        }

        $popup->fill($data);
        $popup->save();
        return redirect()->route('admin.popup.show')->with(['success' => 'Popup updated successfully!']);
    }
}
