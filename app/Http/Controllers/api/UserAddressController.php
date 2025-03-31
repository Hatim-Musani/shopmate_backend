<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserAddressRequest;
use App\Models\Pincode;
use App\Models\UserAddress;
use Illuminate\Http\Request;

class UserAddressController extends Controller
{
    function index($id=''){
        $user_id = apiUser(true);
        $query = UserAddress::where('user_id', $user_id)
        ->select('id', 'first_name', 'last_name', 'address_line1', 'address_line2',
                 'landmark', 'mobile_no', 'is_default','pincode_id', 'postal_code',);
        if (!empty($id)) {
            $address = $query->where('id', $id)->first();
            if (is_null($address)) {
                return $this->apiResponse(404, 'Address data not found.');
            }
            $pincodes = get_pincodes($address->postal_code,$address->pincode_id);
            $address->state = $pincodes['state']??[];
            $address->city = $pincodes['city']??[];
        } else {
            $query->with(['pincode'=>function($q){
                $q->select('id','postofficename','pincode','city_id','state_id');
            },'pincode.city:id,name','pincode.state:id,name,code']);

            $address = $query->orderBy('is_default', 'desc')
                            ->orderBy('created_at', 'desc')
                            ->get()->map(function ($item) {
                                $city_name = $item->pincode->city->name;
                                if($item->pincode->postofficename != $item->pincode->city->name){
                                    $city_name = $item->pincode->postofficename.' - '.$item->pincode->city->name;
                                }
                                return [
                                    'id' => $item->id,
                                    'first_name' => $item->first_name,
                                    'last_name' => $item->last_name,
                                    'address_line1' => $item->address_line1,
                                    'address_line2' => $item->address_line2,
                                    'landmark' => $item->landmark,
                                    'mobile_no' => $item->mobile_no,
                                    'is_default' => $item->is_default,
                                    'state_id' => $item->pincode->state_id,
                                    'city_id' => $item->pincode_id,
                                    'city' => $city_name,
                                    'postal_code' => $item->postal_code,
                                    'state' => $item->pincode->state,
                                ];
                            });

            if ($address->isEmpty()) {
                return $this->apiResponse(404, 'No addresses found for the user.');
            }
        }
        return $this->apiResponse(200,'Address data found.',$address);
    }

    function store(UserAddressRequest $request){
        $id = !empty($request->id) && $request->id != 'null' ?$request->id: 0;

        $pincode = Pincode::find($request->city);
        if(empty($pincode)){
            return $this->apiResponse(400,'Selected city not found.');
        }
        $user_id = apiUser(true);
        $post_data = [
            'user_id' => $user_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2 ?? '',
            'landmark' => $request->landmark ?? '',
            'pincode_id' => $request->city,
            'postal_code' => $request->postal_code,
            'mobile_no' => $request->mobile_no,
            'country' => 'India',
            'is_default' => $request->is_default == 'true' ?1: 0,
        ];
        if($post_data['is_default'] == 1){
            $address = UserAddress::where('user_id', $user_id);
            if($address->count()>0){
                $address->update(['is_default'=>0]);
            }
        }

        if ($id > 0) {
            $post_data['updated_by'] = $user_id;
            $model = UserAddress::find($id)->update($post_data);
            if ($model) {
                return $this->apiResponse(200,'Address details updated successfully.');
            } else {
                return $this->apiResponse(400,'Address details not updated successfully.');
            }
        } else {
            $post_data['created_by'] = $user_id;
            $model = UserAddress::create($post_data);
            if ($model) {
                return $this->apiResponse(200,'Address added successfully.');
            } else {
                return $this->apiResponse(400,'Address not added successfully.');
            }
        }
    }

    function delete($id){
        if(empty($id)){
            return $this->apiResponse(400, 'Address id is required.');
        }
        $user_id = apiUser(true);
        $address = UserAddress::where('user_id', $user_id)->find($id);
        if(empty($address)){
            return $this->apiResponse(404, 'Address not found.');
        }
        $address->delete();
        return $this->apiResponse(200, 'Address deleted successfully.');
    }

    function set_default($id){
        if(empty($id)){
            return $this->apiResponse(400, 'Address id is required.');
        }
        $user_id = apiUser(true);
        $address = UserAddress::where('user_id', $user_id)->find($id);
        if(empty($address)){
            return $this->apiResponse(404, 'Address not found.');
        }
        UserAddress::where('user_id', $user_id)->update(['is_default'=>0]);
        $affectedRows = $address->update(['is_default'=>1]);
        if($affectedRows){
            return $this->apiResponse(200, 'Address set as default successfully.');
        }
        return $this->apiResponse(400, 'Address not set as default.');
    }
}
