<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table="product";
    protected $fillable=['name','description','price','productiondate','type','picture','cat_id'];

    public function category(){
    return $this->belongsTo(Categories::class, 'cat_id');
}

}
