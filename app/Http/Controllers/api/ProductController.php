<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\MasterAttribute;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductBrandModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ProductController extends Controller
{
    public $pageLength = 10;
    public $relatedProductLimit = 10;

    function index(Request $request){
        $user_id = apiUser(true);
        $defaultModels = ProductBrandModel::select('id', 'product_id', 'is_default')
            ->where('is_active', 1)
            ->orderBy('product_id')
            ->orderByDesc('is_default')
            ->get()
            ->groupBy('product_id')
            ->map(function ($models) {
                return $models->first();
            })
            ->pluck('id')
            ->toArray();

        // Fetch default attributes
        $defaultAttributes = ProductAttribute::select('id', 'product_brand_model_id', 'is_default')
            ->where('is_active', 1)
            ->whereIn('product_brand_model_id', $defaultModels)
            ->orderBy('product_brand_model_id')
            ->orderByDesc('is_default')
            ->get()
            ->groupBy('product_brand_model_id')
            ->map(function ($attributes) {
                return $attributes->first();
            })
            ->pluck('id')
            ->toArray();
        $categoryIds = [];
        $brandIds = array_filter($request->brand_id??[]);
        $modelIds = array_filter($request->model_id??[]);
        $searchQuery = trim(strtolower($request->search));
        $searchTerms = explode(' ', $searchQuery ??'');

        if(!empty($brandIds) && !empty($modelIds)){
            $allModels = ProductBrandModel::whereIn('model_id',$modelIds)->get(['id','brand_id']);

            $diffBrand = collect($allModels)->pluck('brand_id')->unique()->values()->toArray();

            $brandIds = array_values(array_diff($brandIds, array_map('strval', $diffBrand)));

        }
        $attributeIds = array_filter($request->attribute_value_id??[]);
        $meta_data = [
            'title' => 'Explore The New Arrivals',
            'description' => 'Stay Ahead Of The Curve With Our Newest Arrivals',
        ];
        if(isset($request->category_slug) && !empty($request->category_slug)){
            $subCategory = Category::where('slug',$request->category_slug)->with('childs:id,parent_id,code,name,slug')->get(['id','parent_id','code','name','slug','description']);
            if($subCategory->isEmpty()){
                return $this->apiResponse(404,'category not found.');
            }
            $categoryIds = $subCategory->pluck('id')->merge($subCategory->pluck('childs.*.id')->flatten())->toArray();
            $meta_data['title'] = $subCategory[0]->name;
            $meta_data['description'] = $subCategory[0]->description??'';
        }

        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));

        $query = ProductAttribute::select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active','attributes',DB::raw('(SELECT display_order FROM products WHERE products.id = product_attributes.product_id) as display_order'));
        $query->where('is_active',1);
        if(empty($brandIds) && empty($modelIds) && empty($attributeIds) && empty($searchQuery)){
            $query->whereIn('id',$defaultAttributes);
        }
        $query->orderBy('display_order', 'asc');
        $query->with([
            'product'=>function($q) use($searchTerms){
                $q->select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty')
                ->orderBy('display_order')
                ->where('is_active',1);
                foreach ($searchTerms as $key=> $term) {
                    if($key == 0){
                        $q->where(DB::raw('LOWER(name)'), 'LIKE', '%' . $term . '%');
                    }else{
                        $q->orWhere(DB::raw('LOWER(name)'), 'LIKE', '%' . $term . '%');
                    }
                }
            },
            'product.order_review' =>function($q){
                $q->select('id','user_id','product_id','product_attribute_id','rating');
            },
            'product.categories'=>function($q) use($categoryIds){
                if(!empty($categoryIds)){
                    $q->whereIn('categories.id',$categoryIds);
                }
                $q->select('categories.id','name','parent_id','code','categories.slug')->with('ancestors');
            },
            'model'=>function($q) use($request,$brandIds,$modelIds){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->orWhere('is_default',1)
                ->select('id','id as product_brand_model_id','product_id','price','model_id','brand_id','is_active','is_default');

                if(!empty($brandIds) && !empty($modelIds)){
                    $q->whereIn('brand_id',$brandIds);
                    $q->orWhereIn('model_id',$modelIds);
                }
                else if(!empty($brandIds)){
                    $q->whereIn('brand_id',$brandIds);
                }
                else  if(!empty($modelIds)){
                    $q->whereIn('model_id',$modelIds);
                }
            },
            'model.model'=>function($q){
                $q->select('id','name');
            },
            'model.brands'=>function($q){
                $q->select('id','name');
            },
            'media_list'=>function($q){
                $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
			    ->orderBy('is_default','desc')
                ->limit(1);
            },
            'media_list.media'=>function($q) use($file_path){
                $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
            },
            'cart'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as cart_id','product_attribute_id','quantity as cart_quantity');
            },
            'wishlist'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as wishlist_id','product_attribute_id');
            },
        ]);

        $query->whereHas('product', function ($query) use($searchTerms) {
            $query->where('is_active',1);
            foreach ($searchTerms as $key=> $term) {
                if($key == 0){
                    $query->where(DB::raw('LOWER(name)'), 'LIKE', '%' . $term . '%');
                }else{
                    $query->orWhere(DB::raw('LOWER(name)'), 'LIKE', '%' . $term . '%');
                }
            }
        });
        $query->whereHas('product.categories', function ($query) use($categoryIds) {
            if(!empty($categoryIds)){
                $query->whereIn('categories.id',$categoryIds);
            }
        });

        $query->whereHas('model',function($q) use($brandIds,$modelIds){
            $q->orderBy('is_default','desc')
            ->where('is_active',1);

            if(!empty($brandIds) && !empty($modelIds)){
                $q->whereIn('brand_id',$brandIds);
                $q->orWhereIn('model_id',$modelIds);
            }
            else if(!empty($brandIds)){
                $q->whereIn('brand_id',$brandIds);
            }
            else  if(!empty($modelIds)){
                $q->whereIn('model_id',$modelIds);
            }
        });

        if(!empty($attributeIds)){
            $query->where(function ($q) use ($attributeIds) {
                foreach ($attributeIds as $value) {
                    $q->orWhereJsonContains('attributes', [['value' => $value]]);
                }
            });
        }

        $is_all_data = false;
        $recordsTotal = $query->count();

        $length = $request->length??$this->pageLength;
        $offset = $request->page?$request->page * $length:0;

        $totalPages = ceil($recordsTotal/$length);
        if($totalPages == ($request->page +1)){
            $is_all_data = true;
        }
        $query->offset($offset)->limit($length);
        $data = $query->get();

        $recordsFiltered = count($data);

        if($data->isEmpty()){
            return $this->apiResponse(400,'Product data not found.',['meta_data' => $meta_data]);
        }

        $data->each(function ($sku) {
            $sku->attributes = $sku->getAttributesDetailsOnlyAttribute();
            $averageRating = collect($sku->product->order_review)->avg(function ($review) {
                return (float) $review['rating'];
            });
            $newReviews = [
                'average' => round($averageRating,1),
                'total' => $sku->product->order_review->count()
            ];
            unset($sku->product->order_review);
            $sku->product->setRelation('review',collect($newReviews));
            // $newCategories = $sku->product->categories->map(function ($category) {
            //     // dd($category->toArray());
            //     return $this->reverseHierarchy($category);
            // });
            // dd($newCategories->toArray());
            // $sku->product->categories = $newCategories;
            // $sku->product->setRelation('categories', collect($newCategories));
        });

        $returnData = [
            'meta_data' => $meta_data,
            'records' => arrangeProductList($data),
            'recordsFiltered' => $recordsFiltered,
            'recordsTotal' => $recordsTotal,
            'isAllData' => $is_all_data
        ];
        return $this->apiResponse(200,'Product data found.',$returnData);
    }

    function list_filter(Request $request){
        $categoryIds = [];
        if(isset($request->category_slug) && !empty($request->category_slug)){
            $subCategory = Category::where('slug',$request->category_slug)->with('childs:id,parent_id,code,name,slug')->get(['id','parent_id','code','name','slug','description']);
            if($subCategory->isEmpty()){
                return $this->apiResponse(404,'category not found.');
            }
            $categoryIds = $subCategory->pluck('id')->merge($subCategory->pluck('childs.*.id')->flatten())->toArray();
        }

        $query = ProductAttribute::select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active','attributes');
        $query->where('is_active',1);
        $query->orderBy('is_default', 'desc');

        $query->with([
            'product'=>function($q){
                $q->select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty')
                ->orderBy('display_order')
                ->where('is_active',1);
            },
            'product.categories'=>function($q) use($categoryIds){
                if(!empty($categoryIds)){
                    $q->whereIn('categories.id',$categoryIds);
                }
                $q->select('categories.id','name','parent_id','code','categories.slug')->with('ancestors');
            }
        ]);

        if(!empty($categoryIds)){
            $query->whereHas('product.categories', function ($query) use($categoryIds) {
                $query->whereIn('categories.id',$categoryIds);
            });
        }

        $brandProduct = $query->get();

        if($brandProduct->isEmpty()){
            return $this->apiResponse(400,'Product data not found.');
        }

        $productIds = collect($brandProduct)->pluck('product_id')->unique()->values();

        $attributes = ProductAttribute::whereIn('product_id',$productIds)->get(['id','product_id','product_brand_model_id','attributes']);

        $returnData = [
            'filter_brand' => $this->filterBrands($productIds,''),
            'filter_attributes' => $this->filterAttributes($attributes,'')
        ];

        return $this->apiResponse(200,'Product filter found.',$returnData);
    }

    function details(Request $request){
        $user_id = apiUser(true);
        $validator = Validator::make(
            $request->all(),
            [
                'product_slug' => 'required'
            ]
        );
        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ],400);
        }
        $slug = explode('&', $request->product_slug);
        $product_slug = $slug[0];
        $decodedSku='';
        if(!empty($slug) && count($slug) == 2 && empty($request->attribute_value_id) && empty($request->model_id)){
            $decodedSku = decodeSKU($slug[1]);
        }
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));
        $query = Product::select('*','id as product_id')
        ->orderBy('display_order')
        ->where('is_active',1);
        $query->with([
            'categories'=>function($q){
                $q->select('categories.id','name','parent_id','code','categories.slug');
            },
            'order_review' =>function($q){
                $q->select('id','user_id','product_id','product_attribute_id','rating','review_date','description')->orderBy('review_date','desc')->with('user_data:id,first_name,last_name');
            },
            'product_models'=>function($q) use($request,$decodedSku){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as product_brand_model_id','product_id','price','model_id','brand_id','is_active','is_default')
                ->limit(1);
                if(!empty($request->model_id)){
                    $q->where('model_id',$request->model_id);
                }
                elseif(!empty($filtered_brands)){
                    $q->orWhereIn('brand_id',$filtered_brands);
                }
                $q->whereHas('sku_list', function ($sub) use($request,$decodedSku) {
                    if(!empty($decodedSku)){
                        $sub->where('sku_code',$decodedSku);
                    }
                    $sub->where('is_active', 1);
                    if(!empty($request->attribute_value_id)){
                        foreach ($request->attribute_value_id as $value) {
                            $sub->whereJsonContains('attributes', [['value' => $value]]);
                        }
                    }
                });
            },
            'product_models.brands'=>function($q){
                $q->select('id','name');
            },
            'product_models.model'=>function($q){
                $q->select('id','name');
            },
            'product_models.sku_list'=>function($q) use($request,$decodedSku){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active','attributes')
                ->limit(1);
                if(!empty($decodedSku)){
                    $q->where('sku_code',$decodedSku);
                }
                if(!empty($request->attribute_value_id)){
                    foreach ($request->attribute_value_id as $value) {
                        $q->whereJsonContains('attributes', [['value' => $value]]);
                    }
                }
            },
            'product_models.sku_list.media_list'=>function($q){
                $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
                ->orderBy('is_default','desc');
            },
            'product_models.sku_list.media_list.media'=>function($q) use($file_path){
                $q->select('id','id as media_id','video_url','media_type',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
            },
            'product_models.sku_list.cart'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as cart_id','product_attribute_id','quantity as cart_quantity');
            },
            'product_models.sku_list.wishlist'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as wishlist_id','product_attribute_id');
            },
        ]);
        $query->whereHas('product_models', function ($query) use($request,$decodedSku) {
            $query->where('is_active', 1);
            if(!empty($request->model_id)){
                $query->where('model_id',$request->model_id);
            }
            elseif(!empty($filtered_brands)){
                $query->orWhereIn('brand_id',$filtered_brands);
            }
            $query->whereHas('sku_list', function ($sub) use($request,$decodedSku) {
                if(!empty($decodedSku)){
                    $sub->where('sku_code',$decodedSku);
                }
                $sub->where('is_active', 1);
                if(!empty($request->attribute_value_id)){
                    foreach ($request->attribute_value_id as $value) {
                        $sub->whereJsonContains('attributes', [['value' => $value]]);
                    }
                }
            });
        });
        $query->whereHas('product_models.sku_list', function ($query) use($request,$decodedSku) {
            $query->where('is_active', 1);
            if(!empty($decodedSku)){
                $query->where('sku_code',$decodedSku);
            }
            if(!empty($request->attribute_value_id)){
                foreach ($request->attribute_value_id as $value) {
                    $query->whereJsonContains('attributes', [['value' => $value]]);
                }
            }
        });
        $query->where('slug',$product_slug);
        $data = $query->get();
        if ($data->isEmpty() || $data->first()->product_models->isEmpty() || $data->first()->product_models->first()->sku_list->isEmpty()) {
            return $this->apiResponse(404, 'Product data not found.');
        }

        $data->each(function ($product) {
            $product->product_models->each(function ($model) {
                $model->sku_list->each(function ($sku) {
                    $sku->attributes = $sku->getAttributesDetailsOnlyAttribute();
                });
            });
            $product->order_review->each(function ($review) {
                $reviewDate = Carbon::parse($review->review_date);
                $formattedDate = $reviewDate->isToday() ? 'Today' : $reviewDate->diffForHumans();
                $review->customer_name = $review->user_data->first_name.' '.$review->user_data->last_name;
                $review->image_url = getNoUserURL();
                $review->review_date = $formattedDate;
                $review->original_date = $reviewDate->format('d F, Y');
                unset($review->user_data);
            });
            // $newCategories = $product->categories->map(function ($category) {
            //     return $this->reverseHierarchy($category);
            // });
            // $product->setRelation('categories', collect($newCategories));
        });
        $data = $data->first();
        if(!empty($data->order_review) && count($data->order_review)>0){
            $totalReviews = count($data->order_review);

            // Calculate the average rating
            $averageRating = collect($data->order_review)->avg(function ($review) {
                return (float) $review['rating'];
            });
            $newReviews = [
                'meta' => [
                    'average' => round($averageRating,1),
                    'total' => $totalReviews
                ],
                'list' => $data->order_review
            ];
            $data->setRelation('order_review', collect($newReviews));
        }

        $filter_brand = $this->filterBrands([$data->product_id],$data);

        $attributes = ProductAttribute::where([
            ['product_id',$data->product_id],
            ['product_brand_model_id',$data->product_models->first()->product_brand_model_id]
        ])->get(['id','product_id','product_brand_model_id','attributes']);

        $filter_attributes = $this->filterAttributes($attributes,$data);

        $records = arrangeProductDetails($data);

        $category_id = collect($records['categories'])
        ->pluck('id')
        ->merge(collect($records['categories'])->pluck('children.*.id')->flatten())
        ->unique()
        ->values()
        ->toArray();

        $related_product = $this->relatedProduct($records['product_id'],$category_id);
        $returnData = [
            'records' => $records,
            'filter_brand' => count($filter_brand)>1?$filter_brand:[],
            'filter_attributes' => $filter_attributes,
            'related_product' => arrangeRelatedProductList($related_product),
        ];

        return $this->apiResponse(200,'Product data found.',$returnData);
    }

    function filterBrands($productIds,$data){
        $brands = ProductBrandModel::select('id','product_id','brand_id','model_id')->whereIn('product_id',$productIds)->with(['sku_list'=>function($q){
            $q->select('id','product_id','product_brand_model_id')
            ->where('is_active',1);
        }])->whereHas('sku_list',function($q){
            $q->where('is_active',1);
        })->get();

        $brand_id = collect($brands)->pluck('brand_id')->unique()->values();
        $model_id = collect($brands)->pluck('model_id')->unique()->values();

        $filter_brand = Brand::whereIn('id',$brand_id)
        ->orderBy('name','asc')
        ->where('is_active',1)
        ->select('id','name')
        ->with(['models'=>function($q) use($model_id,$data){
            $selectField = [
                'id',
                'id as model_id',
                'name',
                'brand_id'
            ];
            if(!empty($data)){
                $model = $data->product_models->first()->model_id;
                $selectField[] = DB::raw('IF(id="'.$model.'",1,0) as isSelected');
            }
            $q->orderBy('name','asc')
            ->select($selectField)
            ->where('is_active',1)
            ->whereIn('id',$model_id);
        }])
        ->get();

        return $filter_brand;
    }

    function filterAttributes($attributes,$data){
        $attribute_id = $attributes->pluck('attributes.*.id')->flatten()->unique();
        $attribute_value_id = $attributes->pluck('attributes.*.value')->flatten()->unique();

        $filter_attributes = MasterAttribute::whereIn('id',$attribute_id)
        ->orderBy('name','asc')
        ->select('id','id as attribute_id','name')
        ->with(['values'=>function($q) use($attribute_value_id,$data){
            $selectField = [
                'id',
                'id as attribute_value_id',
                'attribute_id',
                'title',
                'additional'
            ];
            if(!empty($data)){
                $product_attribute = collect($data->product_models->first()->sku_list->first()->attributes)->pluck('attribute_value_id')->unique()->values()->toArray() ?? [];
                $selectField[] = DB::raw("CASE WHEN id IN (" . implode(',', $product_attribute) . ") THEN 1 ELSE 0 END as isSelected");
            }
            $q->select($selectField)
            ->whereIn('id',$attribute_value_id);
        }])
        ->get();

        return $filter_attributes;
    }

    function reverseHierarchy($category)
    {
        // Start with the deepest node
        $result = [
            'id' => $category->id,
            'name' => $category->name,
            'code' => $category->code,
            'slug' => $category->slug,
            'children' => []
        ];

        $current = $category;

        // Traverse up the ancestors, building the hierarchy
        while ($current->ancestors) {
            $ancestor = $current->ancestors;
            $result = [
                'id' => $ancestor['id'],
                'name' => $ancestor['name'],
                'code' => $ancestor['code'],
                'slug' => $ancestor['slug'],
                'children' => [$result]
            ];
            $current = $ancestor;
        }

        return $result;
    }

    function relatedProduct($product_id,$categoryIds){
        $user_id = apiUser(true);
        $file_path = getUploadLink(getConst('STORAGE_DIR') . getConst('PRODUCT_DIR'));
        $query = Product::select('id','id as product_id','code','name','slug','short_description','is_new','is_feature','display_order','is_active','is_warranty')
        ->orderBy('display_order')
        ->where('is_active',1)
        ->where('id','!=',$product_id);
        $query->with([
            'categories'=>function($q) use($categoryIds){
                if(!empty($categoryIds)){
                    $q->whereIn('categories.id',$categoryIds);
                }
                $q->select('categories.id','name','parent_id','code','categories.slug')->with('ancestors');
            },
            'order_review' =>function($q){
                $q->select('id','user_id','product_id','product_attribute_id','rating');
            },
            'product_models'=>function($q){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as product_brand_model_id','product_id','price','model_id','brand_id','is_active','is_default')
                ->limit(1);
                $q->whereHas('sku_list', function ($sub) {
                    $sub->where('is_active', 1);
                });
            },
            'product_models.brands'=>function($q){
                $q->select('id','name');
            },
            'product_models.model'=>function($q){
                $q->select('id','name');
            },
            'product_models.sku_list'=>function($q){
                $q->orderBy('is_default','desc')
                ->where('is_active',1)
                ->select('id','id as sku_id','product_id','product_brand_model_id','sku_code','quantity','price','is_default','is_active','attributes')
                ->limit(1);
            },
            'product_models.sku_list.media_list'=>function($q){
                $q->select('id','id as media_attribute_id','product_id','product_brand_model_id','product_attribute_id','product_media_id','is_default')
                ->orderBy('is_default','desc')
                ->limit(1);
            },
            'product_models.sku_list.media_list.media'=>function($q) use($file_path){
                $q->select('id','id as media_id','media_type','video_url',DB::raw("CASE WHEN is_file_exists = 1 THEN CONCAT('" . $file_path . "', media_url) ELSE '" . getNoImageURL() . "' END as media_url"),'alt_tag');
            },
            'product_models.sku_list.cart'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as cart_id','product_attribute_id','quantity as cart_quantity');
            },
            'product_models.sku_list.wishlist'=>function($q) use($user_id){
                $q->where('user_id',$user_id??0);
                $q->select('id','id as wishlist_id','product_attribute_id');
            },
        ]);
        $query->whereHas('product_models', function ($query) {
            $query->where('is_active', 1)->limit(1);
            $query->whereHas('sku_list', function ($sub) {
                $sub->where('is_active', 1);
            });
        });
        $query->whereHas('categories', function ($query) use($categoryIds) {
            if(!empty($categoryIds)){
                $query->whereIn('categories.id',$categoryIds);
            }
        });
        $query->whereHas('product_models.sku_list', function ($query) {
            $query->where('is_active', 1)->limit(1);
        });

        $data = $query->limit($this->relatedProductLimit)->get();

        if($data->isEmpty()){
            return [];
        }

        $data->each(function ($product) {
            $product->product_models->each(function ($model) {
                $model->sku_list->each(function ($sku) {
                    $sku->attributes = $sku->getAttributesDetailsOnlyAttribute();
                });
            });

            $averageRating = collect($product->order_review)->avg(function ($review) {
                return (float) $review['rating'];
            });
            $newReviews = [
                'average' => round($averageRating,1),
                'total' => count($product->order_review)
            ];
            unset($product->order_review);
            $product->setRelation('review',collect($newReviews));

            // $newCategories = $product->categories->map(function ($category) {
            //     return $this->reverseHierarchy($category);
            // });
            // $product->setRelation('categories', collect($newCategories));
        });

        return $data;
    }
}
