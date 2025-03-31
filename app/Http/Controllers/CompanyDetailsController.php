<?php

namespace App\Http\Controllers;

use App\Models\CompanyDetails;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CompanyDetailsController extends Controller
{
    public $title = "Company details";
    function index()
    {
        $pagetitle = 'Manage ' . $this->title;
        $state = State::orderBy('name','asc')->get(['id','name','code']);
        $data = CompanyDetails::find(1);
        return view('company_details.index', ['title' => $pagetitle,'data'=>$data,'state'=>$state]);
    }

    function submit_form(Request $request)
    {
        if ($request->isMethod('POST')) {
            $validator = Validator::make($request->all(), [
                'phone_number' => 'required',
                'email' => 'required|email',
                'address' => 'required',
                'map_address' => 'required',
                'state_id' => 'required',
            ],
            [],[
                'phone_number' => 'contact number',
                'map_address' => 'google map location',
                'state_id' => 'state'
            ]);

            if ($validator->fails()) {
                return self::response('error', 'Validation failed!',$validator->errors(),400);
            }

            $id = $request->ID;
            $post_data = [
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'address' => $request->address,
                'state_id' => $request->state_id,
                'map_address' => $request->map_address,
                'facebook_link' => $request->facebook_link,
                'twitter_link' => $request->twitter_link,
                'linkedin_link' => $request->linkedin_link,
                'youtube_link' => $request->youtube_link,
                'instagram_link' => $request->instagram_link
            ];

            if ($id > 0) {
                $post_data['updated_by'] = Auth::id();
                $model = CompanyDetails::find($id)->update($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' updated successfully.', [], 200,route('company_details.index'));
                } else {
                    return self::response('error', $this->title . ' not updated successfully.', [], 400);
                }
            } else {
                $post_data['created_by'] = Auth::id();
                $model = CompanyDetails::create($post_data);
                if ($model) {
                    return self::response('ok', $this->title . ' added successfully.', [], 200,route('company_details.index'));
                } else {
                    return self::response('error', $this->title . ' not added successfully.', [], 400);
                }
            }
        } else {
            return self::response('error', 'Invalid method', [], 400);
        }
    }
}
