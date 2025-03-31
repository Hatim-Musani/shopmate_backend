<?php

namespace App\Http\Controllers;

use App\Jobs\ImageZipUploadJob;
use App\Jobs\StockExcelUploadJob;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductUploadLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProductUploadController extends Controller
{
    function upload_stock_form(){
        $title = 'Upload Stock Excel';
        return view('product.upload_form',['title'=>$title]);
    }

    function submit_upload_stock_form(Request $request){
        $validator = Validator::make(
            $request->all(),
            [
                'excel_file' => 'required|mimes:xlsx,xls'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'success' => 'error',
                'message' => 'Validation failed!',
                'errors' => $validator->errors(),
                'data' => [],
                'redirectTo' => '',
            ], 400);
        }

        // Get the uploaded file
        $file = $request->file('excel_file');

        $uploadPath = getConst('TEMP_EXCEL_DIR');
        $originalFileName = $file->getClientOriginalName();

        Storage::disk('public')->put($uploadPath . $originalFileName, file_get_contents($file));

        $log = ProductUploadLog::create([
            'file_name' => $originalFileName,
            'type' => 'stock',
            'uploaded_by' => Auth::id(),
        ]);

        StockExcelUploadJob::dispatch([
            'logId' => $log->id,
            'uploadPath' => $uploadPath,
            'fileName' => $originalFileName,
            'created_by' => Auth::id()
        ])->onQueue('stock_upload');

        return self::response('ok', 'Stock uploading excel added in queue.',[],200,route('uploadLog.index'));
    }

    function validate_excel_data($cellValue,$cell,$sheet,$rowData=[]){
        if($sheet == 0){
            if($cell == 1){
                if(empty($cellValue)){
                    return 'Please enter product id.';
                }else if (!is_numeric($cellValue) || $cellValue< 1){
                    return 'Invalid Product ID.';
                }
            }
            else if($cell == 2){
                if(empty($cellValue)){
                    return 'Please enter product name.';
                }else{
                    $product = Product::select('id','name')->whereRaw('LOWER(name) = ?', [strtolower($cellValue)])->first();
                    if(!empty($product)){
                        return 'Another product with the same name exists.';
                    }
                }
            }
            else if($cell == 3){
                if(empty($cellValue)){
                    return 'Please enter category code.';
                }else{
                    $allCategory = explode(',',$cellValue);
                    $category = Category::whereIn('code',$allCategory)->pluck('code')->toArray();
                    $missingCategories = array_diff($allCategory, $category);

                    if (!empty($missingCategories)) {
                        return implode(', ',$missingCategories).' - Category not found.';
                    }
                }
            }
            else if($cell == 4){
                if(empty($cellValue)){
                    return 'Please enter default price.';
                }
                else if (!is_numeric($cellValue) || $cellValue< 1){
                    return 'Invalid default price.';
                }
            }
            else if($cell == 5){
                if(empty($cellValue)){
                    return 'Please enter default quantity.';
                }
                else if (!is_numeric($cellValue) || $cellValue< 1){
                    return 'Invalid default quantity.';
                }
            }
            else if($cell == 6 && empty($cellValue)){
                return 'Please enter hsn code.';
            }
            else if($cell == 7){
                if(empty($cellValue)){
                    return 'Please enter gst percentage.';
                }
                else if (!is_numeric($cellValue) || $cellValue< 1){
                    return 'Invalid gst percentage.';
                }
            }
            else if($cell == 11){
                if(empty($cellValue)){
                    return 'Please enter weight.';
                }
                else if (!is_numeric($cellValue) || $cellValue< 0){
                    return 'Invalid weight.';
                }
            }
            else if($cell == 12){
                if(empty($cellValue)){
                    return 'Please enter weight mou.';
                }
                else if ($cellValue != 'KGS' && $cellValue != 'GMS'){
                    return 'Invalid weight mou.';
                }
            }
            else if($cell == 14 && empty($cellValue)){
                return 'Please enter short description.';
            }
            else if($cell == 15 && empty($cellValue)){
                return 'Please enter main description.';
            }
            else if($cell == 16 && empty($cellValue)){
                return 'Please enter specification.';
            }
        }
        else if($sheet == 1){
            if($cell == 2){
                if(empty($cellValue)){
                    return 'Please enter product id.';
                }else if (!is_numeric($cellValue) || $cellValue< 1){
                    return 'Invalid Product ID.';
                }
            }
            else if($cell == 3 && empty($cellValue)){
                return 'Please enter brand name.';
            }
            else if($cell == 4 && empty($cellValue)){
                return 'Please enter model name.';
            }
            else if($cell == 5){
                if(empty($cellValue)){
                    return 'Please enter sku code.';
                }else{
                    $sku = ProductAttribute::select('id','sku_code')->whereRaw('LOWER(sku_code) = ?', [strtolower($cellValue)])->first();
                    if(!empty($sku)){
                        return 'Another product with the same sku code exists.';
                    }
                }
            }
            else if($cell == 6 && !empty($cellValue) && (!is_numeric($cellValue) || $cellValue< 0)){
                return 'Please enter valid quantity.';
            }
            else if($cell == 7){
                if(empty($cellValue)){
                    return 'Please enter varient price.';
                }
                else if (!is_numeric($cellValue) || $cellValue< 1){
                    return 'Invalid varient price.';
                }
            }
            else if($cell == 9 && empty($cellValue)){
                return 'Please enter atleast one attribute.';
            }
            else if($cell == 10 && empty($cellValue)){
                return 'Please enter atleast one attribute.';
            }
        }
        else if($sheet == 2){
            if($cell == 2 && empty($cellValue)){
                return 'Please enter sku code.';
            }
            else if($cell == 3){
                if(empty($cellValue)){
                    return 'Please enter media type.';
                }
                else if (strtolower($cellValue) != 'image' && strtolower($cellValue) != 'video'){
                    return 'Please enter valid media type.';
                }
            }
            else if($cell == 4 && empty($cellValue)){
                return 'Please enter valid media url.';
            }
            else if($cell == 5){
                if(!empty($rowData) && $rowData[2] == 'video' && empty($cellValue)){
                    return 'Please enter thumbnail url for video.';
                }
            }
        }
        return true;
    }

    function upload_images_form(){
        $title = 'Upload Images Zip';
        return view('product.upload_images_form',['title'=>$title]);
    }

    function submit_upload_images_form(Request $request){
        $validator = Validator::make(
            $request->all(),
            [
                'zip_file' => 'required|mimes:zip'
            ]
        );

        if($validator->fails()){
            return response()->json([
                'success' => 'error',
                'message' => 'Validation failed!',
                'errors' => $validator->errors(),
                'data' => [],
                'redirectTo' => '',
            ], 400);
        }

        $zipFile = $request->file('zip_file');
        $uploadPath = getConst('TEMP_ZIP_DIR');
        $originalFileName = $zipFile->getClientOriginalName();

        Storage::disk('public')->put($uploadPath . $originalFileName, file_get_contents($zipFile));

        $log = ProductUploadLog::create([
            'file_name' => $originalFileName,
            'type' => 'images',
            'uploaded_by' => Auth::id(),
        ]);

        ImageZipUploadJob::dispatch([
            'logId' => $log->id,
            'uploadPath' => $uploadPath,
            'fileName' => $originalFileName,
            'created_by' => Auth::id()
        ])->onQueue('images_upload');

        return self::response('ok', 'Images uploading added in queue.',[],200,route('uploadLog.index'));
    }
}
