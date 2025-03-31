<?php

namespace App\Jobs;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\MasterAttribute;
use App\Models\MasterAttributeValue;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductBrandModel;
use App\Models\ProductCategory;
use App\Models\ProductMedia;
use App\Models\ProductMediaAttribute;
use App\Models\ProductUploadLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class StockExcelUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // protected $req_data;
    public $exceFileName;
    public $uploadPath;
    public $filePath;
    public $created_by;
    public $log_id;

    /**
     * Create a new job instance.
     */
    public function __construct($req_data)
    {
        $this->log_id = $req_data['logId'];
        $this->uploadPath = $req_data['uploadPath'];
        $this->exceFileName = $req_data['fileName'];
        $this->filePath = getPublicPath($this->uploadPath) . $this->exceFileName;
        $this->created_by = $req_data['created_by'];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Job run - Log ID :- '.$this->log_id.', File Name:- '.$this->filePath);

        $log = ProductUploadLog::find($this->log_id);

        $fileName = 'stock_upload';
        $errorFileName = $fileName . '_failed_'.now()->format('YmdHis').'.xlsx';
        $spreadsheet = IOFactory::load($this->filePath);
        // $product = $spreadsheet->getSheet(0);
        $varinet = $spreadsheet->getSheet(1);
        $media = $spreadsheet->getSheet(2);

        $data = [];
        $error = [];
        foreach (range(0, 2) as $index) {
            if ($spreadsheet->getSheetCount() > $index) { // Ensure the sheet exists
                $sheet = $spreadsheet->getSheet($index);
                $sheetName = $sheet->getTitle(); // Get sheet name
                // echo "Sheet $index ($sheetName): <br>";

                // Get the highest row and column
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

                // Loop through each row
                for ($row = 2; $row <= $highestRow; $row++) {
                    $isRowEmpty = true; // Assume row is empty initially
                    $rowData = [];

                    // Loop through each column in the row
                    for ($col = 1; $col <= $highestColumnIndex; $col++) {
                        $cell = $sheet->getCell(Coordinate::stringFromColumnIndex($col) . $row);
                        $cellValue = trim($cell->getValue());

                        $is_valid = $this->validate_excel_data($cellValue,$col,$index,$rowData);

                        if($is_valid !== true){
                            $error['sheet'.$index][$row][$col] = $is_valid;
                            $cell->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
                            $cell->getStyle()->getFill()->getStartColor()->setRGB(Color::COLOR_RED);
                        }
                        if ($cellValue !== '') {
                            $isRowEmpty = false; // Mark row as non-empty
                        }

                        $rowData[] = $cellValue; // Store cell value
                    }

                    // Print row only if it's not empty
                    if (!$isRowEmpty) {
                        if($index == 0){
                            $data[] = $rowData;
                        }else if($index == 1){
                            $productIndex = array_search($rowData[1], array_column($data, 0));
                            if($productIndex !== false && $productIndex != -1){
                                $data[$productIndex]['varient'][] = $rowData;
                            }else{
                                $error['sheet'.$index][$row][2] = 'Product ID not found.';
                                $cell = $sheet->getCell(Coordinate::stringFromColumnIndex(2) . $row);
                                $cell->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
                                $cell->getStyle()->getFill()->getStartColor()->setRGB(Color::COLOR_RED);
                            }
                        }
                        else if($index == 2){
                            // $collection = collect($data);
                            $sku = explode(',',$rowData[1]);
                            foreach ($sku as $sku_code) {
                                $is_found = false;
                                foreach ($data as $productIndex => $product) {
                                    if (isset($product['varient'])) {
                                        if($is_found == false){
                                            $variantIndex = array_search($sku_code, array_column($product['varient'], 4));
                                            if($variantIndex !== false && $variantIndex != -1){
                                                $data[$productIndex]['varient'][$variantIndex]['media'][] = $rowData;
                                                $is_found = true;
                                            }
                                        }
                                    }
                                }

                                if($is_found == false){
                                    $error['sheet'.$index][$row][2] = $sku_code.' - SKU not found.';
                                    $cell = $sheet->getCell(Coordinate::stringFromColumnIndex(2) . $row);
                                    $cell->getStyle()->getFill()->setFillType(Fill::FILL_SOLID);
                                    $cell->getStyle()->getFill()->getStartColor()->setRGB(Color::COLOR_RED);
                                }
                            }
                        }
                        // echo "Row $row: " . implode(" | ", $rowData) . "<br>";
                    }else{
                        $sheet->getStyle($row . ':' . $row)->getFill()->setFillType(Fill::FILL_NONE);
                        unset($error['sheet'.$index][$row]);
                    }
                }

                if(isset($error['sheet'.$index]) && count($error['sheet'.$index]) > 0){
                    $sheet->getTabColor()->setRGB(Color::COLOR_RED);
                }else if(isset($error['sheet'.$index]) && count($error['sheet'.$index]) == 0){
                    unset($error['sheet'.$index]);
                }
            }
        }
        if(!empty($error) && count($error)>0){
            createDirectory(getConst('FAILED_EXCEL_DIR'));
            $tempFilePath = storage_path('app/public/'.getConst('FAILED_EXCEL_DIR').$errorFileName);
            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($tempFilePath);
            unset($spreadsheet, $writer);
            deleteFile($this->exceFileName,$this->uploadPath);

            $log->error_file_name = $errorFileName;
            $log->status = 'failed';
            $log->errors = $error;
            $log->save();

            Log::error('Uploading failed :- '.getUploadLink(getConst('STORAGE_DIR').getConst('FAILED_EXCEL_DIR')).$errorFileName);
        }else{
            foreach ($data as $productKey => $product) {
                $product_data = [
                    'name' => $product[1],
                    'default_price' => $product[3],
                    'hsncode' => $product[5],
                    'gst_per' => $product[6],
                    'length' => !empty($product[7]) ? $product[7]:0,
                    'width' => !empty($product[8]) ? $product[8]:0,
                    'height' => !empty($product[9]) ? $product[9]:0,
                    'weight' => $product[10],
                    'weight_mou' => $product[11],
                    'is_active' => 1,
                    'display_order' => !empty($product[12]) ? $product[12]:0,
                    'short_description' => $product[13],
                    'description' => $product[14],
                    'product_details' => $product[15],
                    'is_feature' =>  !empty($product[16]) ? $product[16]:0,
                    'is_new' => !empty($product[17]) ? $product[17]:0,
                    'is_warranty' => !empty($product[18]) ? $product[17]:0,
                    'meta_title' => $product[19],
                    'meta_keyword' => $product[20],
                    'meta_description' => $product[21],
                    'created_by' =>  $this->created_by
                ];

                $newProduct = Product::create($product_data);

                $allCategory = explode(',',$product[2]);
                $category = Category::whereIn('code',$allCategory)->get(['id'])->map(function($q) use($newProduct){
                    return [
                        'product_id' => $newProduct->id,
                        'category_id' => $q->id,
                        'created_by' => $newProduct->created_by,
                        'created_at' => date('Y-m-d h:i:s'),
                    ];
                })->toArray();
                ProductCategory::insert($category);
                foreach ($product['varient'] as $variantKey => $varient) {
                    $excelModel = $varient[3];
                    $isModelExist = BrandModel::select('id','name','brand_id')->whereRaw('LOWER(name) = ?', [strtolower($excelModel)])->first();

                    if(!empty($isModelExist)){
                        $model_id = $isModelExist->id;
                        $brand_id = $isModelExist->brand_id;
                    }else{
                        $excelBrand = $varient[2];
                        $isBrandExist = Brand::select('id','name')->whereRaw('LOWER(name) = ?', [strtolower($excelBrand)])->first();
                        if(!empty($isBrandExist)){
                            $brand_id = $isBrandExist->id;
                        }else{
                            $newBrand = Brand::create([
                                'name' => $excelBrand,
                                'display_order' => 0,
                                'created_by' => $this->created_by
                            ]);
                            $brand_id = $newBrand->id;
                        }
                        $newModel = BrandModel::create([
                            'brand_id' => $brand_id,
                            'name' => $excelModel,
                            'display_order' => 0,
                            'created_by' => $this->created_by
                        ]);
                        $model_id = $newModel->id;
                    }

                    $isProductModelExist = ProductBrandModel::where('product_id',$newProduct->id)->where('brand_id',$brand_id)->where('model_id',$model_id)->get(['id'])->first();

                    if(!empty($isProductModelExist)){
                        $brand_model_id = $isProductModelExist->id;
                    }else{
                        $brand_model_data = [
                            'product_id' => $newProduct->id,
                            'price' => $varient[6],
                            'brand_id' => $brand_id,
                            'model_id' => $model_id,
                            'is_active' => 1,
                            'created_by' => $this->created_by,
                        ];
                        $newBrandModel = ProductBrandModel::create($brand_model_data);
                        $brand_model_id = $newBrandModel->id;
                    }

                    $allElement = $varient;
                    if(isset($allElement['media'])){
                        unset($allElement['media']);
                    }
                    $filteredAttribute= array_slice($allElement, 8);
                    $allAttributes = array_chunk($filteredAttribute, 2);

                    $attributeJSON = [];
                    foreach ($allAttributes as $value) {
                        if (isset($value[0]) && is_scalar($value[0]) && $value[0] !== "") {
                            $isAttributeValueExist = MasterAttributeValue::select('id','attribute_id','title')->whereRaw('LOWER(title) = ?', [strtolower($value[1])])->first();

                            if(!empty($isAttributeValueExist)){
                                $attributeJSON[] = [
                                    'id' => (string) $isAttributeValueExist->attribute_id,
                                    'value' => (string) $isAttributeValueExist->id,
                                ];
                            }else{
                                $isAttributeExist = MasterAttribute::select('id','name')->whereRaw('LOWER(name) = ?', [strtolower($value[0])])->first();

                                if(!empty($isAttributeExist)){
                                    $attribute_id = $isAttributeExist->id;
                                }else{
                                    $newAttribute = MasterAttribute::create([
                                        'name' => $value[0],
                                        'created_by' => $this->created_by,
                                    ]);
                                    $attribute_id = $newAttribute->id;
                                }

                                $newAttributeValue = MasterAttributeValue::create([
                                    'attribute_id' => $attribute_id,
                                    'title' => $value[1],
                                    'created_by' => $this->created_by,
                                ]);

                                $attributeJSON[] = [
                                    'id' => (string) $attribute_id,
                                    'value' => (string) $newAttributeValue->id,
                                ];
                            }
                        }
                    }

                    $varient_data = [
                        'product_id' => $newProduct->id,
                        'product_brand_model_id' => $brand_model_id,
                        'sku_code' => $varient[4],
                        'quantity' => $varient[5],
                        'price' => $varient[6],
                        'attributes' => $attributeJSON,
                        'is_default' => $varient[7],
                        'created_by' => $this->created_by,
                    ];

                    $newVarient = ProductAttribute::create($varient_data);
                    if(isset($varient['media'])){
                        foreach ($varient['media'] as $mediaKey => $media) {
                            $media_url = $media[3];
                            if(strtolower($media[2]) == 'video'){
                                $media_url = $media[4];
                            }
                            $isImageExits = ProductMedia::where('media_url',$media_url)->where('media_type',strtolower($media[2]))->get(['id'])->first();

                            if(!empty($isImageExits)){
                                $media_id = $isImageExits->id;
                            }else{
                                $images_data = [
                                    'media_type' => strtolower($media[2]),
                                    'media_url' => $media[3],
                                    'alt_tag' => $media[5],
                                    'created_by' => $this->created_by,
                                ];

                                if($images_data['media_type'] == 'video'){
                                    $images_data['media_url'] = $media[4];
                                    $images_data['video_url'] = $media[3];
                                }
                                $newMedia = ProductMedia::create($images_data);
                                $media_id = $newMedia->id;
                            }

                            if(isset($media[6]) && $media[6]==1){
                                ProductMediaAttribute::where('product_attribute_id',$newVarient->id)->update(['is_default'=>0]);
                            }
                            $media_attribute = [
                                'product_id' => $newVarient->product_id,
                                'product_brand_model_id' => $newVarient->product_brand_model_id,
                                'product_attribute_id' => $newVarient->id,
                                'product_media_id' => $media_id,
                                'is_default' => !empty($media[6]) ? $media[6]:0,
                                'created_by' => $this->created_by
                            ];
                            ProductMediaAttribute::create($media_attribute);
                        }
                    }
                }
            }
            $log->status = 'success';
            $log->save();
            Log::info('Stock uploaded successfully.');
        }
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
}
